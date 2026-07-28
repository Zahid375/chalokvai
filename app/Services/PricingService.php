<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\FareSetting;
use Carbon\CarbonInterface;

class PricingService
{
    /**
     * Estimate fare.
     *
     * @param array $data
     * @param \App\Models\FareSetting|null $settings Optional settings to use (for testing/injection)
     * @return float
     */
    public function estimate(array $data, $settings = null): float
    {
        $settings = $settings ?? FareSetting::current();
        $service = strtolower($data['service_type'] ?? 'hourly');

        // Base prices
        $baseMap = [
            'hourly' => (float)($settings->base_hourly ?? 200),
            'daily' => (float)($settings->base_daily ?? 200),
            'outstation' => (float)($settings->base_outstation ?? 1200),
        ];
        $base = $baseMap[$service] ?? (float)($settings->base_hourly ?? 200);

        // Remove car category and transmission multipliers from calculation
        $multiplier = 1.0;

        // Trip modifiers
        $tripType = strtolower($data['trip_type'] ?? 'round-trip');
        $oneWayDiscount = (float) ($settings->one_way_discount ?? 0);
        $plusMarkup = (float) ($settings->plus_tier_markup ?? 0);
        $pricingTier = strtolower($data['pricing_tier'] ?? 'classic');

        $estimate = 0.0;

        switch ($service) {
            case 'hourly':
                $hours = (int)($data['hours'] ?? 0);
                if ($hours <= 0) { $hours = 1; }

                // Use per-hour rates if configured.
                // For hourly round-trip pricing the business rule is: "hourly round trip = rate for that hour".
                $hourlyRates = (array) ($settings->hourly_rates ?? []);
                if (!empty($hourlyRates)) {
                    $count = count($hourlyRates);
                    $index = max(0, min($count - 1, $hours - 1));
                    $estimate = (float) $hourlyRates[$index];
                    // apply multiplier if any (kept as 1.0 currently)
                    $estimate *= $multiplier;
                    // One-way hourly behavior: multiply by 1.30 for one-way trips
                    if ($tripType === 'one-way') {
                        $estimate *= 1.30;
                    }
                } else {
                    // Fallback to previous behaviour when no per-hour rates configured
                    $estimate = $base * $hours * $multiplier;
                    if ($tripType === 'one-way') {
                        $estimate *= 1.30;
                    }
                }
                break;
            case 'daily':
                $dailyHours = (int)($data['daily_hours'] ?? 0);
                if ($dailyHours <= 0) { $dailyHours = 1; }
                $days = (int)($data['total_days'] ?? 0);
                if ($days <= 0) { $days = 1; }

                // Use per-hour rates to compute daily pricing when available.
                $hourlyRates = (array) ($settings->hourly_rates ?? []);
                if (!empty($hourlyRates)) {
                    // Use the Nth-hour rate (index dailyHours-1) as the per-day rate
                    $count = count($hourlyRates);
                    $index = max(0, min($count - 1, $dailyHours - 1));
                    $perDay = (float) $hourlyRates[$index];
                    $estimate = $perDay * $days * $multiplier;
                } else {
                    // Fallback: base * dailyHours * days
                    $estimate = $base * $dailyHours * $days * $multiplier;
                }

                // One-way daily behavior: multiply by 1.30 for one-way trips (same as hourly)
                if ($tripType === 'one-way') {
                    $estimate *= 1.30;
                }
                break;
            case 'outstation':
                // Days default to 1 if not provided
                $days = 1;
                // If dates are provided as Y-m-d strings
                if (!empty($data['departure_date']) && !empty($data['arrival_date'])) {
                    try {
                        $dep = new \DateTime($data['departure_date']);
                        $arr = new \DateTime($data['arrival_date']);
                        // Normalize to date-only (midnight) to match frontend inclusive counting
                        $depOnly = new \DateTime($dep->format('Y-m-d'));
                        $arrOnly = new \DateTime($arr->format('Y-m-d'));
                        $msPerDay = 86400; // seconds per day
                        $diffDays = (int) round(($arrOnly->getTimestamp() - $depOnly->getTimestamp()) / $msPerDay);
                        // Inclusive counting: number of days = diffDays + 1, minimum 1
                        $days = max(1, $diffDays + 1);
                    } catch (\Throwable $e) {
                        // keep default 1
                    }
                }
                // Use explicit outstation per-day rate if configured, otherwise fallback to base
                $perDay = (float) ($settings->outstation_per_day ?? $base);
                $outOneWayCharge = (float) ($settings->outstation_one_way_charge ?? 0);
                
                // Special case for Outstation One Way 18 Hours
                $outHours = (int) ($data['hours'] ?? 0);
                if ($tripType === 'one-way' && $outHours === 18) {
                    $overtimeRate = (float) ($settings->outstation_overtime_rate ?? 2.50);
                    $overtimeCharge = 6 * 60 * $overtimeRate; // 360 minutes
                    $estimate = ($perDay + $outOneWayCharge) * $multiplier + $overtimeCharge;
                } else {
                    $estimate = $perDay * $days * $multiplier;
                    // One-way outstation behavior: add configured one-way absolute charge if provided
                    if ($tripType === 'one-way' && $outOneWayCharge > 0) {
                        $estimate += $outOneWayCharge;
                    }
                }
                break;
            default:
                $estimate = $base * $multiplier;
        }

        if ($pricingTier === 'plus' && $plusMarkup > 0) {
            $estimate *= (1 + $plusMarkup);
        }

        // Match frontend rounding (integer BDT)
        return (float) round(max(0, $estimate));
    }

    public function computeActual(Booking $booking, ?CarbonInterface $dropTime = null): float
    {
        $perMinute = (float) (config('pricing.per_minute_rate', 10));
        // Prefer the actual time the driver picked up the passenger if available
        $start = $booking->picked_up_at ?? $booking->pickup_time;
        $drop = $dropTime ?: now();

        // Safety fallback
        if (!$start) {
            // If no known start time, return estimated fare if available or a safe minimal charge
            if (!empty($booking->actual_fare)) return (float)$booking->actual_fare;
            if (!empty($booking->estimated_fare)) return (float)$booking->estimated_fare;
            return round(max(0, (float)config('pricing.per_minute_rate', 10) * 10), 2);
        }

        $service = strtolower($booking->service_type ?? 'hourly');
        $tripType = strtolower($booking->trip_type ?? 'round-trip');

        // per-minute overage rates specified by business rule
        $overagePerMinute = ($tripType === 'one-way') ? 3.0 : 2.5;

        // total actual minutes
        $actualMinutes = max(0, (int) $start->diffInMinutes($drop));

        // minutes considered within the first day window (first 24 hours from pickup)
        $minutesFirstDay = min($actualMinutes, 24 * 60);

        // Use estimated_fare as the base when available
        $baseEstimated = (float) ($booking->estimated_fare ?? $this->estimate($booking->toArray()));

        // Helper: compute per-day rate for outstation
        $settings = FareSetting::current();
        $perDayOutstation = (float) ($settings->outstation_per_day ?? ($settings->base_outstation ?? 0));

        switch ($service) {
            case 'hourly':
                $bookedHours = max(1, (int) ($booking->hours ?? 1));
                $bookedMinutes = $bookedHours * 60;

                if ($minutesFirstDay <= $bookedMinutes) {
                    return round($baseEstimated, 2);
                }

                $extraMinutes = $minutesFirstDay - $bookedMinutes;
                $extra = $extraMinutes * $overagePerMinute;
                return round($baseEstimated + $extra, 2);

            case 'daily':
                // booked daily hours (hours considered per day) - default to 24
                $bookedDailyHours = max(1, (int) ($booking->daily_hours ?? 24));
                $bookedMinutes = $bookedDailyHours * 60;

                // If actual first-day usage exceeds booked daily hours, charge per-minute overage
                if ($minutesFirstDay > $bookedMinutes) {
                    $extraMinutes = $minutesFirstDay - $bookedMinutes;
                    $extra = $extraMinutes * $overagePerMinute;
                    return round($baseEstimated + $extra, 2);
                }

                // If trip spans more days than booked (e.g., booked 2 days but took 3), charge pro-rata per extra day using base estimate per-day
                // Try to infer booked days and actual days
                $bookedDays = 1;
                if (!empty($booking->dates) && is_array($booking->dates)) {
                    $bookedDays = max(1, count($booking->dates));
                } elseif (!empty($booking->departure_date) && !empty($booking->arrival_date)) {
                    try {
                        $dep = new \DateTime($booking->departure_date);
                        $arr = new \DateTime($booking->arrival_date);
                        $msPerDay = 86400;
                        $diffDays = (int) round(($arr->getTimestamp() - $dep->getTimestamp()) / $msPerDay);
                        $bookedDays = max(1, $diffDays + 1);
                    } catch (\Throwable $e) {
                        $bookedDays = 1;
                    }
                }

                $actualDays = max(1, (int) ceil($actualMinutes / (24 * 60)));
                if ($actualDays > $bookedDays) {
                    // Compute per-day estimate from baseEstimated divided by bookedDays
                    $perDay = ($bookedDays > 0) ? ($baseEstimated / $bookedDays) : $perDayOutstation;
                    return round($perDay * $actualDays, 2);
                }

                return round($baseEstimated, 2);

            case 'outstation':
                // Determine planned days from departure/arrival
                $bookedDays = 1;
                try {
                    if (!empty($booking->departure_date) && !empty($booking->arrival_date)) {
                        $dep = new \DateTime($booking->departure_date);
                        $arr = new \DateTime($booking->arrival_date);
                        $msPerDay = 86400;
                        $diffDays = (int) round(($arr->getTimestamp() - $dep->getTimestamp()) / $msPerDay);
                        $bookedDays = max(1, $diffDays + 1);
                    }
                } catch (\Throwable $e) {
                    $bookedDays = 1;
                }

                $actualHours = max(0, (int) $start->diffInHours($drop));
                $actualDays = max(1, (int) ceil($actualHours / 24));

                // Special rule: if customer booked for today->tomorrow (bookedDays==2) and completed within 12 hours => charge for 1 day
                if ($bookedDays === 2 && $actualHours <= 12) {
                    return round($perDayOutstation, 2);
                }

                // If took more days than booked, charge by actual days
                if ($actualDays > $bookedDays) {
                    return round($perDayOutstation * $actualDays, 2);
                }

                // For first-day overrun (first 24h), apply per-minute overage like hourly/daily
                // Assume bookedMinutes for first day equals bookedDailyHours if provided or 24*60
                $bookedDailyHours = max(1, (int) ($booking->daily_hours ?? 24));
                $bookedMinutes = $bookedDailyHours * 60;
                if ($minutesFirstDay > $bookedMinutes) {
                    $extraMinutes = $minutesFirstDay - $bookedMinutes;
                    $extra = $extraMinutes * $overagePerMinute;
                    return round($baseEstimated + $extra, 2);
                }

                return round($baseEstimated, 2);

            default:
                return round($baseEstimated, 2);
        }
    }
}
