<?php

namespace App\Jobs;

use App\Models\DriverBonusProgress;
use App\Services\BonusEvaluator;
use App\Jobs\CreditDriverBonusJob;
use Illuminate\Bus\Queueable;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class EvaluateDriverBonusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $driverId;
    public $bookingId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $driverId, $bookingId = null)
    {
        $this->driverId = $driverId;
        $this->bookingId = $bookingId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(BonusEvaluator $evaluator)
    {
        // Evaluate bonuses for driver (controller-independent)
        $bonuses = $evaluator->evaluateForDriver($this->driverId);

        // Upsert into driver_bonus_progress
        foreach ($bonuses as $b) {
            // compute percent
            $percent = 0;
            if (!empty($b->target) && $b->target > 0) {
                $percent = (int) min(100, round(($b->current / $b->target) * 100));
            }

            // Normalize expires_at safely (accept various formats)
            $expiresAtNormalized = null;
            try {
                if (!empty($b->expires_at_iso)) {
                    $expiresAtNormalized = Carbon::parse($b->expires_at_iso)->toDateTimeString();
                } elseif (!empty($b->expires_at)) {
                    $dt = parse_possible_datetime($b->expires_at);
                    if ($dt) $expiresAtNormalized = $dt->toDateTimeString();
                }
            } catch (\Throwable $_) {
                $expiresAtNormalized = null;
            }

            $data = [
                'current_value' => $b->current,
                'percent' => $percent,
                'meta' => json_encode(['amount' => $b->amount]),
                'status' => $percent >= 100 ? 'completed' : 'active',
                'expires_at' => $expiresAtNormalized,
            ];

            DB::transaction(function () use ($b, $data) {
                DriverBonusProgress::updateOrCreate(
                    ['driver_id' => $this->driverId, 'bonus_rule_id' => $b->bonus_rule_id ?? null],
                    $data
                );
            });

            // After upsert, check if progress reached 100% and enqueue credit job if not already credited.
            if ($percent >= 100) {
                $progress = DriverBonusProgress::where('driver_id', $this->driverId)
                    ->where('bonus_rule_id', $b->bonus_rule_id ?? null)
                    ->first();
                if ($progress && empty($progress->credited_at)) {
                    // dispatch credit job
                    CreditDriverBonusJob::dispatch($this->driverId, $b->bonus_rule_id ?? null, floatval($b->amount ?? 0));
                }
            }
        }
    }
}


