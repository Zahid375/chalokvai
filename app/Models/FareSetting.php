<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FareSetting extends Model
{
    protected $fillable = [
        //'base_hourly',
        //'base_daily',
        //'base_outstation',
        'hourly_rates',
        'plus_tier_markup',
        'one_way_discount',
    'outstation_per_day',
    'outstation_one_way_charge',
    'outstation_overtime_rate',
    'platform_commission_type',
    'platform_commission_value',
    ];

    protected $casts = [
        'hourly_rates' => 'array',
        // per-hour rates for first 12 hours
        //'base_hourly' => 'float',
        //'base_daily' => 'float',
        //'base_outstation' => 'float',
        'plus_tier_markup' => 'float',
        'one_way_discount' => 'float',
    'outstation_per_day' => 'float',
    'outstation_one_way_charge' => 'float',
    'outstation_overtime_rate' => 'float',
    'platform_commission_value' => 'float',
    ];

    public static function current(): self
    {
        return static::query()->latest('id')->first() ?? new self([
            'hourly_rates' => [200,200,200,200,200,200,200,200,200,200,200,200],
            // multipliers removed
            'plus_tier_markup' => 0.10,
            'one_way_discount' => 0.30,
            'outstation_per_day' => 1200.00,
            'outstation_one_way_charge' => 0.00,
            'outstation_overtime_rate' => 2.50,
        ]);
    }
}
