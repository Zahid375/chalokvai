<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\PricingService;
use App\Models\FareSetting;
use Illuminate\Support\Facades\Artisan;

class PricingServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // nothing DB-dependant here; tests will inject FareSetting instances
    }

    public function test_outstation_same_day_counts_as_one()
    {
        $svc = new PricingService();
        $data = [
            'service_type' => 'outstation',
            'departure_date' => '2025-10-19',
            'arrival_date' => '2025-10-19',
            'pricing_tier' => 'classic',
        ];
        $fs = new FareSetting([
            'hourly_rates' => array_fill(0, 12, 200),
            'plus_tier_markup' => 0.10,
            'outstation_per_day' => 1200,
            'outstation_one_way_charge' => 0,
        ]);
        $price = $svc->estimate($data, $fs);
        $this->assertEquals(1200, (int)$price);
    }

    public function test_outstation_next_day_counts_as_two()
    {
        $svc = new PricingService();
        $data = [
            'service_type' => 'outstation',
            'departure_date' => '2025-10-19',
            'arrival_date' => '2025-10-20',
            'pricing_tier' => 'classic',
        ];
        $fs = new FareSetting([
            'hourly_rates' => array_fill(0, 12, 200),
            'plus_tier_markup' => 0.10,
            'outstation_per_day' => 1200,
            'outstation_one_way_charge' => 0,
        ]);
        $price = $svc->estimate($data, $fs);
        $this->assertEquals(2400, (int)$price);
    }

    public function test_outstation_multi_day_counts_correctly()
    {
        $svc = new PricingService();
        $data = [
            'service_type' => 'outstation',
            'departure_date' => '2025-10-19',
            'arrival_date' => '2025-10-22',
            'pricing_tier' => 'classic',
        ];
        $fs = new FareSetting([
            'hourly_rates' => array_fill(0, 12, 200),
            'plus_tier_markup' => 0.10,
            'outstation_per_day' => 1200,
            'outstation_one_way_charge' => 0,
        ]);
        $price = $svc->estimate($data, $fs);
        // inclusive: 19,20,21,22 => 4 days
        $this->assertEquals(4800, (int)$price);
    }
}
