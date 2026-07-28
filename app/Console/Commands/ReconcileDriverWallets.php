<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReconcileDriverWallets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * --fix : apply corrections when discrepancies are found
     * --limit= : limit number of drivers to scan (for testing)
     *
     * @var string
     */
    protected $signature = 'wallets:reconcile {--fix : Apply corrections} {--limit= : Limit drivers scanned} {--force : Force applying fixes for large diffs} {--threshold=10000 : Maximum abs(diff) allowed for auto-fix without --force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recompute driver wallet balances from ledger and compare to materialized driver_wallets; optionally fix small drifts.';

    public function handle()
    {
        $this->info('Starting driver wallets reconciliation...');

    $limit = $this->option('limit') ? intval($this->option('limit')) : null;
    $applyFix = $this->option('fix') ? true : false;
    $force = $this->option('force') ? true : false;
    $threshold = is_numeric($this->option('threshold')) ? floatval($this->option('threshold')) : 10000;

        // Query drivers to check. We'll join wallet and driver id list from wallets table for stability.
        $driversQuery = DB::table('driver_wallets')->select('driver_id', 'balance')->orderBy('driver_id');
        if ($limit) $driversQuery->limit($limit);

        $drivers = $driversQuery->get();
        $total = $drivers->count();

        $this->info("Found {$total} driver wallets to check");

        $discrepancies = [];

        foreach ($drivers as $d) {
            $driverId = $d->driver_id;
            $walletBalance = floatval($d->balance ?? 0);

            // Recompute from ledger
            $ledgerSum = DB::table('driver_wallet_transactions')
                ->where('driver_id', $driverId)
                ->selectRaw("COALESCE(SUM(CASE WHEN direction='credit' THEN amount WHEN direction='debit' THEN -amount ELSE 0 END),0) as calc_balance")
                ->value('calc_balance');

            $ledgerBalance = round(floatval($ledgerSum ?? 0), 2);

            if (abs($ledgerBalance - $walletBalance) >= 0.01) {
                $discrepancies[] = [
                    'driver_id' => $driverId,
                    'wallet_balance' => $walletBalance,
                    'ledger_balance' => $ledgerBalance,
                    'diff' => round($ledgerBalance - $walletBalance, 2),
                ];

                $this->line("Driver {$driverId}: wallet={$walletBalance} ledger={$ledgerBalance} diff=" . round($ledgerBalance - $walletBalance, 2));

                if ($applyFix) {
                    $diff = round($ledgerBalance - $walletBalance, 2);
                    if (abs($diff) > $threshold && !$force) {
                        $this->warn("Skipping large discrepancy for driver {$driverId}: diff={$diff} (threshold={$threshold}). Use --force to override");
                    } else {
                        // Emergency direct-update mode: update materialized wallet to ledger balance
                        DB::table('driver_wallets')->where('driver_id', $driverId)->update(['balance' => $ledgerBalance, 'updated_at' => now()]);
                        $this->info("Applied direct update for driver {$driverId}: set wallet balance to {$ledgerBalance} (diff={$diff})");
                    }
                }
            }
        }

        $this->info('Reconciliation complete. Discrepancies found: ' . count($discrepancies));

        if (!empty($discrepancies)) {
            $this->table(['driver_id','wallet_balance','ledger_balance','diff'], $discrepancies);
        }

        return 0;
    }
}
