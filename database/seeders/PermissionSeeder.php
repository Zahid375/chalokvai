<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // 1. Define the comprehensive mapping of modules and their permissions
        $modules = [
            'menu' => [
                'dashboard',
                'bookings',        // Ride History / Manage Booking
                'drivers',
                'customers',
                'wallets',         // Driver Wallet
                'withdraws',       // Withdraw Request
                'bonus_settings',
                'fare_settings',
                'ratings',
                'driver_referrals',
                'driver_locations',
                'push_notifications',
                'sms',
                'saved_cities',    // Location Boundary
                'terms_conditions',// User Agreements
                'access_control',
                'sms_templates',
            ],
            // SMS (Granular)
            'sms' => [
                'view',
                'send_individual',
                'send_bulk_customer',
                'send_bulk_driver',
                // 'send_non_user' - Not seen in controller index, but requested. Adding it.
                'send_non_user',
            ],
            // Push Notification
            'push' => [
                'view',
                'send_individual',
                'send_bulk',
            ],
            // Customer
            'customer' => [
                'view',
                'create',
                'edit',
                'delete',
                'status_update', // active/inactive
            ],
            // Driver
            'driver' => [
                'view',
                'create',
                'import',
                'edit',
                'delete',
                'status_update', // active/inactive
                'online_update', // online/offline
                'profile_update',
                'avatar_update',
                // Documents
                'document_view',
                'document_upload',
                'document_delete',
                'document_approve',
                'document_reject',
                'document_replace',
            ],
            // Driver Location
            'driver_location' => [
                'view',
                'create',
                'edit',
                'delete',
            ],
            // Driver Wallet
            'wallet' => [
                'view',
                'reconcile',
                'reconcile_all',
            ],
            // Withdraw Request
            'withdraw' => [
                'view',
                'approve',
                'reject',
                'paid',
            ],
            // Driver Referrals
            'driver_referral' => [
                'view',
            ],
            // Ratings Management
            'rating' => [
                'view',
                'create',          // Give rating
                'block_customer',  // Block rating individual
                'block_driver',
            ],
            // Manage Booking
            'booking' => [
                'view',
                'create',
                'cancel',
                'assign_driver',
            ],
            // Fare Settings
            'fare' => [
                'view',
                'update',
            ],
            // Wallet Settings
            'wallet_settings' => [
                'update',
            ],
            // Bonus Rules
            'bonus' => [
                'view',
                'create',
                'edit',
                'delete',
            ],
            // Location Boundary (Saved Cities)
            'saved_city' => [
                'view',
                'create',
                'delete',
                'backfill_geom',
                'pick_osm_relation',
            ],
            // SMS Templates
            'sms_template' => [
                'view', // implied
                'edit',
            ],
            // User Agreements (Detailed split as requested)
            'terms' => [
                'view',
                'status_update', // activate

                // Customer specific
                'customer_create',
                'customer_edit',
                'customer_delete',

                // Driver specific
                'driver_create',
                'driver_edit',
                'driver_delete',
            ],
            // Access Control (Roles)
            'roles' => [
                'view',
                'create',
                'edit',
                'delete',
                'manage_permissions',
            ],
        ];

        // 2. Clear cache to ensure fresh start
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 3. Loop and Create
        foreach ($modules as $module => $permissions) {
            foreach ($permissions as $permission) {
                // Creates permission like 'driver.create', 'menu.dashboard'
                $name = $module . '.' . $permission;
                Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            }
        }
    }
}
