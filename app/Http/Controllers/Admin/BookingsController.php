<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\FareSetting;

class BookingsController extends Controller
{
    public function create()
    {
        $settings = FareSetting::current();
        // Build fare payload for admin booking view. Use hourly_rates from DB when present.
        $hourlyRates = is_array($settings->hourly_rates ?? null) ? $settings->hourly_rates : array_fill(0, 12, 200);
        $fare = [
            'hourly_rates' => $hourlyRates,
            'plusMarkup' => $settings->plus_tier_markup,
            'oneWayDiscount' => $settings->one_way_discount,
        ];
        // Load active customers for selection
        $customers = User::query()
            ->where('role', User::ROLE_CUSTOMER)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'active');
            })
            ->orderBy('name')
            ->get(['id', 'name', 'phone']);

        // Load active drivers with trip counts for badges
        // "Active" = accepted trips
        // "On Drive" = picked_up or in_progress trips
        $drivers = User::query()
            ->where('role', 'driver')
            ->where('status', 'active')
            ->withCount([
                'driverBookings as active_trips_count' => function ($q) {
                    $q->where('booking_status', 'accepted');
                },
                'driverBookings as on_drive_count' => function ($q) {
                    $q->whereIn('booking_status', ['picked_up', 'in_progress']);
                }
            ])
            ->orderBy('name')
            ->get(['id', 'name', 'phone']);

        return view('admin.bookings.create', compact('fare', 'customers', 'drivers'));
    }

    public function store(Request $request, PricingService $pricing)
    {
        $validated = $request->validate([
            'service_type' => 'required|in:hourly,daily,outstation',
            'trip_type' => 'nullable|in:round-trip,one-way',
            'city' => 'required|string',
            'pickup_time' => 'required|date',
            'hours' => 'nullable|integer|min:1',
            'daily_hours' => 'nullable|integer|min:1',
            'total_days' => 'nullable|integer|min:1',
            'departure_date' => 'nullable|date',
            'arrival_date' => 'nullable|date',
            'car_type_transmission' => 'required|in:manual,automatic',
            'car_type_category' => 'required|string',
            'pricing_tier' => 'nullable|in:classic,plus',
            'pickup_location' => 'required|string',
            'destination' => 'nullable|string',
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'driver_id' => 'nullable|exists:users,id',
            'email' => 'nullable|email',
            'payment_method' => 'nullable|string',
            'special_requests' => 'nullable|string',
        ]);

        // Ensure customer exists or create
        $user = User::firstOrCreate([
            'phone' => $validated['customer_phone'],
        ], [
            'name' => $validated['customer_name'],
            'email' => $validated['email'] ?? null,
            'role' => 'customer',
            'password' => bcrypt(str()->random(12)),
        ]);

        // Build car_type combined for legacy views
        $carType = ucfirst($validated['car_type_transmission']) . ' ' . ucfirst($validated['car_type_category']);

        $dataForEstimate = array_merge($validated, [
            'car_type' => $carType,
        ]);

        $estimatedFare = $pricing->estimate($dataForEstimate);

        $assignDriverId = !empty($validated['driver_id']) ? (int) $validated['driver_id'] : null;
        $status = $assignDriverId ? 'accepted' : 'pending';

        $booking = Booking::create([
            'service_type' => $validated['service_type'],
            'trip_type' => $validated['trip_type'] ?? 'round-trip',
            'city' => $validated['city'],
            'pickup_time' => $validated['pickup_time'],
            'hours' => $validated['hours'] ?? null,
            'daily_hours' => $validated['daily_hours'] ?? null,
            'departure_date' => $validated['departure_date'] ?? null,
            'arrival_date' => $validated['arrival_date'] ?? null,
            'car_type' => $carType,
            'pricing_tier' => $validated['pricing_tier'] ?? 'classic',
            'pickup_location' => $validated['pickup_location'],
            'destination' => $validated['destination'] ?? null,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'payment_method' => $validated['payment_method'] ?? 'cash',
            'coupon' => null,
            'email' => $validated['email'] ?? null,
            'special_requests' => $validated['special_requests'] ?? null,
            'booking_status' => $status,
            'payment_status' => 'pending',
            'estimated_fare' => $estimatedFare,
            'user_id' => $user->id,
            'created_by' => Auth::id(),
            'source' => 'admin',
            'driver_id' => $assignDriverId,
            'assigned_at' => $assignDriverId ? now() : null,
        ]);

        // Dual-write: booking created event and locations; mirror driver accept side effects
        try {
            // Locations timeline (pickup and destination)
            DB::table('booking_locations')->insert([
                'booking_id' => $booking->id,
                'sequence' => 0,
                'address' => $validated['pickup_location'] ?? null,
                'lat' => null,
                'lng' => null,
                'geohash' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if (!empty($validated['destination'])) {
                DB::table('booking_locations')->insert([
                    'booking_id' => $booking->id,
                    'sequence' => 1,
                    'address' => $validated['destination'] ?? null,
                    'lat' => null,
                    'lng' => null,
                    'geohash' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            // Created event
            DB::table('booking_events')->insert([
                'booking_id' => $booking->id,
                'actor_type' => 'admin',
                'actor_id' => Auth::id(),
                'event_type' => 'created',
                'data' => json_encode([
                    'service_type' => $validated['service_type'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'estimated_fare' => $estimatedFare,
                ]),
                'created_at' => now(),
            ]);
            // Accepted event if driver assigned
            if ($assignDriverId) {
                DB::table('booking_events')->insert([
                    'booking_id' => $booking->id,
                    'actor_type' => 'admin',
                    'actor_id' => Auth::id(),
                    'event_type' => 'accepted',
                    'data' => json_encode(['message' => 'Assigned by admin']),
                    'created_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // ignore non-critical failures
        }

        return redirect()->route('admin.ride-history.index')
            ->with('success', 'Booking created successfully (ID: ' . $booking->id . ').');
    }
}
