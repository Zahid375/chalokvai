<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BonusRulesSeeder extends Seeder
{
    public static array $truncateTables = ['bonus_rules'];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now()->toDateTimeString();

        // Ensure the table is cleared before seeding to avoid duplicates.
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
        }
        if (DB::getSchemaBuilder()->hasTable('bonus_rules')) {
            try {
                DB::table('bonus_rules')->truncate();
                $this->command?->info('Truncated table: bonus_rules');
            } catch (\Throwable $e) {
                DB::table('bonus_rules')->delete();
                $this->command?->info('Deleted rows from: bonus_rules (truncate failed)');
            }
        }
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON');
        }

        $rules = [
            [
                'name' => 'Complete 3 rides',
                'description' => 'Finish 3 rides after activation to earn the reward.',
                'type' => 'trips_count',
                'number_of_rides' => 3,
                'period_days' => 7,
                'reward_type' => 'fixed',
                'reward_amount' => 300.00,
                'active' => true,
                'activated_at' => $now,
                'expires_at' => Carbon::parse($now)->addMonth()->toDateTimeString(),
                'meta' => json_encode(['currency' => 'BDT']),
            ],
            [
                'name' => 'Maintain 4.5+ rating',
                'description' => 'Keep average rating above 4.5 for next 10 rides after activation.',
                'type' => 'avg_rating',
                'threshold' => 4.5,
                'number_of_rides' => 10,
                'period_days' => 30,
                'reward_type' => 'fixed',
                'reward_amount' => 500.00,
                'active' => true,
                'activated_at' => $now,
                'expires_at' => Carbon::parse($now)->addMonth()->toDateTimeString(),
                'meta' => json_encode(['currency' => 'BDT']),
            ],
            [
                'name' => 'Earn 30000 Tk',
                'description' => 'Reach total earnings of 30,000 Tk after activation within the period.',
                'type' => 'min_earning',
                'threshold' => 30000,
                'period_days' => 30,
                'reward_type' => 'fixed',
                'reward_amount' => 1500.00,
                'active' => true,
                'activated_at' => $now,
                'expires_at' => Carbon::parse($now)->addMonth()->toDateTimeString(),
                'meta' => json_encode(['currency' => 'BDT']),
            ],
        ];

        foreach ($rules as $r) {
            try {
                DB::table('bonus_rules')->updateOrInsert(
                    ['name' => $r['name']],
                    $r
                );
                $this->command?->info("Seeded bonus rule: {$r['name']}");
            } catch (\Throwable $e) {
                $this->command?->error("Failed seeding bonus rule {$r['name']}: " . $e->getMessage());
            }
        }
    }
}


