<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FareSetting;

class FareSettingsSeeder extends Seeder
{
    public static array $truncateTables = ['fare_settings'];

    public function run(): void
    {
        $payload = [
            'hourly_rates' => ["350","440","570","680","800","900","1015","1120","1215","1300","1375","1440"],
            'outstation_per_day' => 1500.00,
            'outstation_one_way_charge' => 1500.00,
            'plus_tier_markup' => 0.2000,
            'one_way_discount' => 0.0000,
            'platform_commission_type' => 'percent',
            'platform_commission_value' => 20.00,
        ];

        // Update latest settings if any exist; otherwise create a new record.
        $existing = FareSetting::query()->latest('id')->first();
        if ($existing) {
            $existing->fill($payload)->save();
        } else {
            FareSetting::create($payload);
        }
    }
}
