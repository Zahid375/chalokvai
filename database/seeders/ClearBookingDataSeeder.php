<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClearBookingDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeder truncates booking-related tables. It disables foreign key
     * checks depending on the DB driver (MySQL / SQLite) before truncation.
     */
    public function run()
    {
        $tables = [
            'booking_events',
            'driver_wallet_transactions',
            'driver_wallets',
            'payment_attempts',
            'payments',
            'bookings',
        ];

        $driver = DB::getDriverName();

        // Disable foreign key checks safely depending on driver
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
        }

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                try {
                    DB::table($table)->truncate();
                    $this->command->info("Truncated: {$table}");
                } catch (\Throwable $e) {
                    // Fallback: delete if truncate fails (e.g., special engines)
                    DB::table($table)->delete();
                    $this->command->info("Deleted rows from: {$table} (truncate failed)");
                }
            } else {
                $this->command->info("Table not found, skipping: {$table}");
            }
        }

        // Re-enable foreign key checks
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON');
        }

        $this->command->info('ClearBookingDataSeeder finished.');
    }
}
