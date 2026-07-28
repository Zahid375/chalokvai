<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use App\Models\BookingRating;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $totalCustomers = User::where('role', 'customer')->where('status', 'active')->count();
        $totalDrivers = User::where('role', 'driver')->where('status', 'active')->count();
        $avgRating = \App\Models\Rating::avg('score');
        $avgRating = $avgRating ? number_format($avgRating, 1) : '0.0';

        $recentBookings = Booking::with(['customer', 'driver'])
            ->latest()
            ->paginate(8);

        return view('admin.dashboard', compact('totalBookings', 'totalCustomers', 'totalDrivers', 'avgRating', 'recentBookings'));
    }
    public function getChartData(Request $request)
    {
        $TargetChart = $request->get('chart', 'all'); // line, pie, or all
        $filter = $request->get('filter', 'today'); // today, week, month, custom
        $dates = $request->get('dates'); // "Y-m-d to Y-m-d"

        $startDate = null;
        $endDate = null;

        // Date Filtering Logic Helper
        if ($filter === 'custom' && $dates) {
            $parts = explode(' to ', $dates);
            if (count($parts) === 2) {
                $startDate = \Carbon\Carbon::parse($parts[0])->startOfDay();
                $endDate = \Carbon\Carbon::parse($parts[1])->endOfDay();
            } else {
                $startDate = \Carbon\Carbon::parse($parts[0])->startOfDay();
                $endDate = \Carbon\Carbon::parse($parts[0])->endOfDay();
            }
        } elseif ($filter === 'week') {
            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();
        } elseif ($filter === 'month') {
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
        } else {
            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();
        }

        $response = [];
        $bookings = null; // Initialize bookings outside to potentially reuse

        // --- LINE CHART DATA ---
        if ($TargetChart === 'line' || $TargetChart === 'all') {
            $bookings = Booking::whereBetween('created_at', [$startDate, $endDate])->get();

            // Grouping: Hour for single day (today), Day for range > 1 day
            $isSingleDay = $startDate->diffInDays($endDate) < 1;
            $groupByFormat = $isSingleDay ? 'H:00' : 'Y-m-d';
            $labels = [];
            $dataTotal = [];
            $dataCompleted = [];
            $dataPending = [];

            // Determine all intervals
            $period = \Carbon\CarbonPeriod::create($startDate, $isSingleDay ? '1 hour' : '1 day', $endDate);
            foreach ($period as $date) {
                $labels[] = $date->format($isSingleDay ? 'h A' : 'd M');
                $key = $date->format($groupByFormat);

                // Filter counts for this interval
                $chunk = $bookings->filter(function ($b) use ($key, $groupByFormat) {
                    return $b->created_at->format($groupByFormat) === $key;
                });

                $dataTotal[] = $chunk->count();
                $dataCompleted[] = $chunk->where('booking_status', 'completed')->count();
                // Pending: Not completed and not cancelled
                $dataPending[] = $chunk->whereNotIn('booking_status', ['completed', 'cancelled'])->count();
            }

            $response['line'] = [
                'labels' => $labels,
                'series' => [
                    ['name' => 'All Bookings', 'data' => $dataTotal],
                    ['name' => 'Completed', 'data' => $dataCompleted],
                    ['name' => 'Pending/Active', 'data' => $dataPending],
                ]
            ];
        }

        // --- PIE CHART DATA ---
        if ($TargetChart === 'pie' || $TargetChart === 'all') {
            // Re-query if independent, or reuse if 'all' was efficient (but here we just query again for simplicity or share?)
            // If 'all', we *could* reuse $bookings from above if it exists, but to be clean/independent logic:
            if (!isset($bookings)) {
                $bookings = Booking::whereBetween('created_at', [$startDate, $endDate])->get();
            }

            // Get Commission Rate
            $fareSettings = \App\Models\FareSetting::current();
            $commissionRate = ($fareSettings->platform_commission_type === 'percentage')
                ? ($fareSettings->platform_commission_value ?? 0) / 100
                : 0.15; // Fallback default 15% if complex or fixed

            // 1. Total Estimated Earning (From ALL bookings in period)
            // Logic: estimated_fare * commissionRate
            $totalEstimatedEarning = $bookings->sum(fn($b) => ($b->estimated_fare ?? 0) * $commissionRate);

            // 2. Total Actual Earning (From COMPLETED bookings)
            // Logic: actual_fare * commissionRate
            $totalActualEarning = $bookings->where('booking_status', 'completed')->sum(fn($b) => ($b->actual_fare ?? $b->estimated_fare ?? 0) * $commissionRate);

            // 3. Lost Earning
            $totalLostEarning = max(0, $totalEstimatedEarning - $totalActualEarning);

            $response['pie'] = [
                'series' => [round($totalEstimatedEarning, 2), round($totalActualEarning, 2), round($totalLostEarning, 2)],
                'labels' => ['Estimated Earning', 'Actual Earning', 'Lost Earning']
            ];
        }

        return response()->json($response);
    }
}
