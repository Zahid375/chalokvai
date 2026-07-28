<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetBookingData extends Command
{
    /**
     * The name and signature of the console command.
     * Use --force to actually perform destructive action.
     */
    protected $signature = 'dev:reset-booking-data {--force : Actually perform the reset}';

    /**
     * The console command description.
     */
    protected $description = 'Truncate booking, payment and wallet related tables for local testing (use --force)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (! $this->option('force')) {
            $this->error('This command is destructive. Re-run with --force to proceed.');
            return 1;
        }

        $this->info('Resetting booking/payment/wallet related tables...');

        // Truncate tables while temporarily disabling foreign key checks.
        // Note: TRUNCATE performs implicit commits in MySQL/InnoDB, so do not wrap in a transaction.
        $tables = [
            'booking_events',
            'bookings',
            'payments',
            'payment_attempts',
            'driver_commission_dues',
            'driver_wallet_transactions',
            'driver_wallets',
            'withdraw_requests',
        ];

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            foreach ($tables as $t) {
                DB::table($t)->truncate();
                $this->line("Truncated: $t");
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            $this->info('Reset complete.');
            return 0;
        } catch (\Throwable $e) {
            // Make a best-effort to re-enable FK checks
            try { DB::statement('SET FOREIGN_KEY_CHECKS=1'); } catch (\Throwable $__) {}
            $this->error('Reset failed: ' . $e->getMessage());
            return 1;
        }
    }
}
