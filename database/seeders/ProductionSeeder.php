<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Admin User
        $adminEmail = 'admin@chalokvai.com';

        $admin = User::where('email', $adminEmail)->first();
        if ($admin) {
            $admin->delete();
        }
        $user = User::create([
            'name' => 'Super Admin',
            'email' => $adminEmail,
            'password' => Hash::make('admin@chalokvai.com'),
            'role' => User::ROLE_ADMIN,
        ]);

        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $role->syncPermissions(Permission::all());
        $user->assignRole($role);

        // 2. Seed fare_settings
        DB::table('fare_settings')->truncate();
        DB::table('fare_settings')->insert([
            'hourly_rates' => json_encode(["350", "440", "570", "680", "800", "900", "1015", "1120", "1215", "1300", "1375", "1440"]),
            'outstation_per_day' => 1500.00,
            'outstation_one_way_charge' => 1500.00,
            'plus_tier_markup' => 0.2000,
            'one_way_discount' => 0.0000,
            'platform_commission_type' => 'percent',
            'platform_commission_value' => 20.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Seed wallet_settings
        DB::table('wallet_settings')->truncate();
        DB::table('wallet_settings')->insert([
            'max_settlement_days' => 7,
            'max_due_amount' => 0.00,
            'min_cash_withdrawal' => 0.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
