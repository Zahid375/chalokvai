<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DriverBonusProgress;
use App\Jobs\CreditDriverBonusJob;
use Carbon\Carbon;

class ReconcileDriverBonusProgress extends Command
{
    protected $signature = 'bonus:reconcile {--age=10} {--dry-run}';
    protected $description = 'Reconcile driver_bonus_progress: retry crediting completed but uncredited bonuses older than --age minutes';

    public function handle()
    {
        $ageMinutes = (int) $this->option('age');
        $dryRun = (bool) $this->option('dry-run');

        $cutoff = Carbon::now()->subMinutes($ageMinutes);
        $this->info("Looking for completed but uncredited bonuses older than {$ageMinutes} minutes (cutoff: {$cutoff})");

        $rows = DriverBonusProgress::where('percent', '>=', 100)
            ->whereNull('credited_at')
            ->where('updated_at', '<=', $cutoff)
            ->get();

        $count = $rows->count();
        $this->info("Found {$count} rows to reconcile.");

        foreach ($rows as $row) {
            $this->line("Driver {$row->driver_id} bonus_rule {$row->bonus_rule_id} percent={$row->percent} updated_at={$row->updated_at}");
            if ($dryRun) continue;

            try {
                // Dispatch credit job (idempotent)
                CreditDriverBonusJob::dispatch($row->driver_id, $row->bonus_rule_id, floatval($row->meta['amount'] ?? 0));
                $this->info("Dispatched CreditDriverBonusJob for driver {$row->driver_id} rule {$row->bonus_rule_id}");
            } catch (\Throwable $e) {
                $this->error("Failed to dispatch credit job for driver {$row->driver_id} rule {$row->bonus_rule_id}: " . $e->getMessage());
            }
        }

        $this->info('Reconciliation run complete.');
        return 0;
    }
}


