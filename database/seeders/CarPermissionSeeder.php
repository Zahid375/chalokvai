<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CarPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'menu.car_settings',
            'car_settings.view',
            'car_settings.create',
            'car_settings.toggle_status',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign to super_admin
        $role = Role::where('name', 'super_admin')->first();
        if ($role) {
            $role->givePermissionTo($permissions);
        }
    }
}
