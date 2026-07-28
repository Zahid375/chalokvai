<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\BonusEvaluator;
use App\Models\DriverBonusProgress;
use Illuminate\Support\Facades\DB;

class BackfillDriverBonusProgress extends Command
{
    protected $signature = 'bonus:backfill {--chunk=100}';
    protected $description = 'Backfill driver_bonus_progress for all drivers';

    public function handle(BonusEvaluator $evaluator)
    {
        $chunk = (int) $this->option('chunk');
        $this->info('Starting backfill of driver bonus progress...');

        User::where('role', 'driver')->chunk($chunk, function ($drivers) use ($evaluator) {
            foreach ($drivers as $driver) {
                $this->line("Processing driver {$driver->id}...");
                try {
                    $bonuses = $evaluator->evaluateForDriver($driver->id);
                } catch (\Throwable $e) {
                    $this->error("Evaluator failed for driver {$driver->id}: " . get_class($e) . ' - ' . $e->getMessage());
                    $this->line("Dumping bonus_rules raw:");
                    $rows = \DB::table('bonus_rules')->get();
                    foreach ($rows as $r) {
                        $this->line("rule {$r->id} expires_at='{$r->expires_at}' activated_at='{$r->activated_at}'");
                    }
                    throw $e;
                }
                foreach ($bonuses as $b) {
                    $percent = 0;
                    if (!empty($b->target) && $b->target > 0) {
                        $percent = (int) min(100, round(($b->current / $b->target) * 100));
                    }

                    DB::transaction(function () use ($driver, $b, $percent) {
                        DriverBonusProgress::updateOrCreate(
                            ['driver_id' => $driver->id, 'bonus_rule_id' => $b->bonus_rule_id ?? null],
                            [
                                'current_value' => $b->current,
                                'percent' => $percent,
                                'meta' => ['amount' => $b->amount ?? 0],
                                'status' => 'active',
                                'expires_at' => $b->expires_at ?? null,
                            ]
                        );
                    });
                }
            }
        });

        $this->info('Backfill complete.');
        return 0;
    }
}


