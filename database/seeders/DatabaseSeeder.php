<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default example user (idempotent)
        // Create or update the test user to avoid duplicate unique constraint errors on repeated seeds.
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
            'name' => 'Test User',
                'email_verified_at' => now(),
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );

        // Automatically discover and run all Seeder classes in this directory,
        // executing them one by one in alphabetical order. This avoids needing
        // to manually register each seeder as the project grows.
        $seedFiles = glob(__DIR__ . '/*.php');
        sort($seedFiles, SORT_STRING);

        $skips = [
            'DatabaseSeeder', // skip self
        ];
        // First: inspect seeders for any static property named $truncateTables and
        // collect tables that should be truncated before seeding.
        $tablesToTruncate = [];
        foreach ($seedFiles as $file) {
            $base = basename($file, '.php');
            if (in_array($base, $skips, true)) {
                continue;
            }
            $class = __NAMESPACE__ . '\\' . $base;
            if (! class_exists($class)) {
                require_once $file;
            }
            if (class_exists($class) && property_exists($class, 'truncateTables')) {
                $list = $class::$truncateTables;
                if (is_array($list)) {
                    $tablesToTruncate = array_merge($tablesToTruncate, $list);
                }
            }
        }

        $tablesToTruncate = array_values(array_unique($tablesToTruncate));

        // Truncate tables that the seeders will populate (disable FK checks while doing so).
        $driver = DB::getDriverName();
        if (!empty($tablesToTruncate)) {
            if ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
            } elseif ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = OFF');
            }
            foreach ($tablesToTruncate as $t) {
                if (Schema::hasTable($t)) {
                    try {
                        DB::table($t)->truncate();
                        $this->command?->info("Pre-seed truncated: {$t}");
                    } catch (\Throwable $e) {
                        DB::table($t)->delete();
                        $this->command?->info("Pre-seed deleted rows from: {$t} (truncate failed)");
                    }
                }
            }
            if ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            } elseif ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = ON');
            }
        }

        // Now run seeders
        foreach ($seedFiles as $file) {
            $base = basename($file, '.php');
            if (in_array($base, $skips, true)) {
                continue;
            }

            $class = __NAMESPACE__ . '\\' . $base;
            try {
                if (! class_exists($class)) {
                    require_once $file;
                }
                if (class_exists($class)) {
                    $this->command?->info("Seeding: {$base}");
                    $this->call($class);
                } else {
                    $this->command?->error("Seeder class not found: {$class}");
                }
            } catch (\Throwable $e) {
                $this->command?->error("Seeder {$base} failed: " . $e->getMessage());
                // continue with next seeder rather than aborting whole seeding step
            }
        }

        // After running seeders, perform safe truncation of booking/payment/wallet/bonus related tables
        // to ensure a clean runtime state (retain configuration like bonus_rules).
        $this->command?->info('Running post-seed cleanup of booking/payment/bonus tables...');

        // Reuse ClearBookingDataSeeder behaviour where applicable by calling it
        try {
            $this->call(ClearBookingDataSeeder::class);
        } catch (\Throwable $e) {
            $this->command?->error('ClearBookingDataSeeder failed: ' . $e->getMessage());
        }

        // Additional bonus-related and payout tables to truncate
        $extraTables = [
            'driver_bonus_progress',
            'bonus_credit_failures',
            'driver_payouts',
            'driver_commission_dues',
        ];

        $driverName = DB::getDriverName();
        if ($driverName === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        } elseif ($driverName === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
        }

        foreach ($extraTables as $t) {
            if (Schema::hasTable($t)) {
                try {
                    DB::table($t)->truncate();
                    $this->command?->info("Truncated: {$t}");
                } catch (\Throwable $e) {
                    DB::table($t)->delete();
                    $this->command?->info("Deleted rows from: {$t} (truncate failed)");
                }
            } else {
                $this->command?->info("Table not found, skipping: {$t}");
            }
        }

        if ($driverName === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        } elseif ($driverName === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON');
        }
    }
}
