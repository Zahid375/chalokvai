<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FareSetting;
use App\Models\CarCategory;
use Illuminate\Http\Request;

class FareSettingsController extends Controller
{
    public function edit()
    {
        $settings = FareSetting::current();
        $categories = CarCategory::orderBy('display_order')->get();
        return view('admin.fare_settings.edit', compact('settings', 'categories'));
    }

    public function update(Request $request)
    {
        // Single validation supporting both grouped inputs and JSON fallbacks
        $validated = $request->validate([
            'hourly_rates' => 'required|array|size:12',
            'hourly_rates.*' => 'required|numeric|min:0',
            'outstation_per_day' => 'nullable|numeric|min:0',
            'outstation_one_way_charge' => 'nullable|numeric|min:0',
            'plus_tier_markup' => 'required|numeric|min:0|max:1',
            'one_way_discount' => 'required|numeric|min:0|max:1',
            'outstation_overtime_rate' => 'nullable|numeric|min:0',
            // New grouped inputs
            // multipliers removed
        ]);
        // Update the latest FareSetting row if it exists, otherwise create a new one.
        $settings = FareSetting::query()->latest('id')->first();
        if (! $settings) {
            $settings = new FareSetting();
        }

    $settings->hourly_rates = $validated['hourly_rates'] ?? $settings->hourly_rates;
    $settings->outstation_per_day = isset($validated['outstation_per_day']) ? (float) $validated['outstation_per_day'] : $settings->outstation_per_day;
    $settings->outstation_one_way_charge = isset($validated['outstation_one_way_charge']) ? (float) $validated['outstation_one_way_charge'] : $settings->outstation_one_way_charge;
    $settings->plus_tier_markup = (float) $validated['plus_tier_markup'];
    $settings->one_way_discount = (float) $validated['one_way_discount'];
    $settings->outstation_overtime_rate = isset($validated['outstation_overtime_rate']) ? (float) $validated['outstation_overtime_rate'] : $settings->outstation_overtime_rate;
        $settings->save();

        return redirect()->route('admin.fare-settings.edit')
            ->with('success', 'Fare settings updated successfully');
    }

    private function parseJson(?string $json, array $fallback): array
    {
        if ($json === null || trim($json) === '') {
            return $fallback;
        }
        try {
            $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            if (is_array($decoded)) {
                return $decoded;
            }
        } catch (\Throwable $e) {
            // ignore and use fallback
        }
        return $fallback;
    }

    public function commission()
    {
        $settings = FareSetting::current();
        return view('admin.fare_settings.driver', compact('settings'));
    }

    public function commissionUpdate(Request $request)
    {
        $validated = $request->validate([
            'platform_commission_type' => 'required|in:percent,flat',
            'platform_commission_value' => 'required|numeric|min:0',
        ]);

        $settings = FareSetting::query()->latest('id')->first();
        if (! $settings) {
            $settings = new FareSetting();
        }
        $settings->platform_commission_type = $validated['platform_commission_type'];
        $settings->platform_commission_value = (float) $validated['platform_commission_value'];
        $settings->save();

        return redirect()->route('admin.commission-fees.edit')->with('success', 'Commission & Fees updated');
    }
}
