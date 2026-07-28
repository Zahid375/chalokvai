<?php

namespace App\Services;

use App\Models\FareSetting;

class CommissionCalculator
{
    /**
     * Calculate commission for a fare using FareSetting
     * Returns array: ['commission' => float, 'type' => 'percent'|'flat']
     */
    public function calculate(float $fare): array
    {
        $fareSetting = FareSetting::current();
        $type = $fareSetting->platform_commission_type ?? 'percent';
        $value = floatval($fareSetting->platform_commission_value ?? 0);

        if ($type === 'percent') {
            $commission = ($value / 100.0) * $fare;
        } else {
            $commission = $value;
        }

        return ['commission' => round($commission, 2), 'type' => $type];
    }
}
