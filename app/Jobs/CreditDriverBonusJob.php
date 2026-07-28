<?php

namespace App\Jobs;

use App\Models\DriverBonusProgress;
use App\Services\WalletService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class CreditDriverBonusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $driverId;
    public int $bonusRuleId;
    public float $amount;

    public function __construct(int $driverId, int $bonusRuleId, float $amount)
    {
        $this->driverId = $driverId;
        $this->bonusRuleId = $bonusRuleId;
        $this->amount = $amount;
    }

    public function handle(WalletService $walletService)
    {
        // Perform idempotent credit with DB transaction and idempotency key
        $idempotencyKey = "bonus:driver:{$this->driverId}:rule:{$this->bonusRuleId}";

        try {
            DB::transaction(function () use ($walletService, $idempotencyKey) {
                // Lock progress row
                $progress = DriverBonusProgress::where('driver_id', $this->driverId)
                    ->where('bonus_rule_id', $this->bonusRuleId)
                    ->lockForUpdate()
                    ->first();

                if (! $progress) {
                    return;
                }

                // Ensure completed
                if (floatval($progress->percent ?? 0) < 100) {
                    return;
                }

                // If already credited, nothing to do (but ensure reward_transaction_id present)
                if (!empty($progress->credited_at) && !empty($progress->reward_transaction_id)) {
                    return;
                }

                // Create wallet transaction via WalletService (handles idempotency)
                $tx = $walletService->applyTransaction(
                    $this->driverId,
                    round($this->amount, 2),
                    'credit',
                    'bonus',
                    null,
                    $idempotencyKey,
                    ['bonus_rule_id' => $this->bonusRuleId]
                );

                $txId = is_object($tx) ? ($tx->id ?? ($tx->id ?? null)) : ($tx['id'] ?? null);

                // Update progress row
                $progress->credited_at = now();
                $progress->reward_transaction_id = $txId;
                $progress->status = 'credited';
                $progress->save();
            });
        } catch (\Throwable $e) {
            // Record the failure for monitoring and rethrow so the job can be retried by the queue.
            // If a record exists for this driver+rule, increment attempts and update last_error.
            try {
                $lastError = substr($e->getMessage(), 0, 2000);
                $updated = \DB::table('bonus_credit_failures')
                    ->where('driver_id', $this->driverId)
                    ->where('bonus_rule_id', $this->bonusRuleId)
                    ->update([
                        'last_error' => $lastError,
                        'updated_at' => now(),
                    ]);

                if ($updated) {
                    // increment attempts
                    \DB::table('bonus_credit_failures')
                        ->where('driver_id', $this->driverId)
                        ->where('bonus_rule_id', $this->bonusRuleId)
                        ->increment('attempts');
                } else {
                    \DB::table('bonus_credit_failures')->insert([
                        'driver_id' => $this->driverId,
                        'bonus_rule_id' => $this->bonusRuleId,
                        'error_message' => $lastError,
                        'last_error' => $lastError,
                        'attempts' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } catch (\Throwable $_) {
                // swallow to avoid hiding original error
            }
            throw $e;
        }
    }
}


