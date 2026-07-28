<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RideHistoryController extends Controller
{
    /**
     * Display the ride history index page.
     */
    public function index()
    {
        // Server-side filters
        $q = trim((string) request('q', ''));
        $status = request('status');
        $payment = request('payment');

        // Server-side pagination with user-selectable page size
        $perPage = (int) request('per_page', 5);
        $allowed = [5, 10, 20, 50, 100];
        if (!in_array($perPage, $allowed, true)) {
            $perPage = 5;
        }
        // Build a lightweight listing query (only columns needed for the admin list) to reduce row width
        $listingQuery = Booking::query()
            ->leftJoin('users as customers', 'customers.id', '=', 'bookings.user_id')
            ->leftJoin('users as drivers', 'drivers.id', '=', 'bookings.driver_id')
            ->select([
                'bookings.id',
                'bookings.created_at',
                'bookings.pickup_time',
                'bookings.booking_status',
                'bookings.payment_status',
                'bookings.customer_name',
                'bookings.customer_phone',
                'bookings.actual_fare',
                'bookings.pickup_location',
                'bookings.destination',
                'bookings.driver_id',
                // include duration-related and service type columns for the listing view
                'bookings.hours',
                'bookings.daily_hours',
                'bookings.departure_date',
                'bookings.arrival_date',
                'bookings.picked_up_at',
                'bookings.completed_at',
                'bookings.service_type',
                'bookings.trip_type',
                'customers.name as customer_name_user',
                'drivers.name as driver_name_user',
            ]);

        // Apply filters to listing query (used for rendering)
        if ($status !== null && $status !== '') {
            $listingQuery->where('bookings.booking_status', $status);
        }
        if ($payment !== null && $payment !== '') {
            $listingQuery->where('bookings.payment_status', $payment);
        }
        if ($q !== '') {
            // Escape LIKE wildcards % and _ (MySQL uses \\ as escape by default)
            $escaped = addcslashes($q, "%_\\");
            $term = "%{$escaped}%";
            // Try to parse numeric ID from queries like BK003, bk 003, #003, etc.
            $digits = preg_replace('/\D+/', '', $q) ?? '';

            if (mb_strlen($q) >= 3) {
                $words = preg_split('/\s+/', trim($q));
                $boolParts = array_map(function ($w) {
                    $safe = preg_replace('/[^\p{L}0-9_]/u', '', $w);
                    return '+' . $safe . '*';
                }, array_filter($words));
                $booleanQuery = implode(' ', $boolParts) ?: $q;

                $listingQuery->where(function ($sub) use ($term, $booleanQuery, $digits) {
                    $sub->whereRaw("MATCH(bookings.customer_name, bookings.customer_phone) AGAINST (? IN BOOLEAN MODE)", [$booleanQuery])
                        ->orWhere('customers.name', 'like', $term)
                        ->orWhere('bookings.booking_status', 'like', $term)
                        ->orWhere('bookings.payment_status', 'like', $term)
                        ->orWhere('bookings.created_at', 'like', $term)
                        ->orWhere('bookings.pickup_time', 'like', $term)
                        ->orWhere('bookings.arrival_date', 'like', $term);

                    if ($digits !== '') {
                        $sub->orWhere('bookings.id', (int) $digits);
                    }
                });
            } else {
                $listingQuery->where(function ($sub) use ($term, $digits) {
                    $sub->where('customers.name', 'like', $term)
                        ->orWhere('bookings.customer_name', 'like', $term)
                        ->orWhere('bookings.customer_phone', 'like', $term)
                        ->orWhere('bookings.booking_status', 'like', $term)
                        ->orWhere('bookings.payment_status', 'like', $term)
                        ->orWhere('bookings.created_at', 'like', $term)
                        ->orWhere('bookings.pickup_time', 'like', $term)
                        ->orWhere('bookings.arrival_date', 'like', $term);

                    if ($digits !== '') {
                        $sub->orWhere('bookings.id', (int) $digits);
                    }
                });
            }
        }

        // Use cursor pagination by default to avoid large OFFSET filesorts on created_at.
        // Keep legacy page-based paginate when a `page` parameter is provided to avoid breaking links.
        if (request()->has('page')) {
            $rides = $listingQuery->orderByDesc('bookings.created_at')->paginate($perPage)->appends(request()->except('page'));
        } else {
            // Cursor pagination requires a stable ordering; include id as tie-breaker.
            $rides = $listingQuery->orderByDesc('bookings.created_at')->orderByDesc('bookings.id')->cursorPaginate($perPage);
        }

        // Simple status buckets (computed independently of current page)
        $pendingCount = Booking::where('booking_status', 'pending')->count();
        // Show accepted bookings count instead of legacy 'active' bucket
        $activeCount = Booking::where('booking_status', 'accepted')->count();
        $completedCount = Booking::where('booking_status', 'completed')->count();
        // Total bookings of any status
        $totalCount = Booking::count();

        // Determine busy drivers based on active booking statuses
        $busyDriverIds = Booking::whereIn('booking_status', ['accepted', 'picked_up', 'in_progress', 'confirmed', 'active'])
            ->pluck('driver_id')
            ->filter()
            ->unique();

        // Build drivers list for assignment modal (active drivers only)
        $activeDrivers = User::query()
            ->where('role', 'driver')
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'phone']);

        $driversList = $activeDrivers->map(function ($d) use ($busyDriverIds) {
            return [
                'id' => $d->id,
                'name' => $d->name,
                'phone' => $d->phone,
                'status' => $busyDriverIds->contains($d->id) ? 'Busy' : 'Available',
            ];
        });

        $availableDrivers = $driversList->where('status', 'Available')->count();

        return view('admin.ride-history.index', compact(
            'rides',
            'pendingCount',
            'activeCount',
            'completedCount',
            'totalCount',
            'availableDrivers',
            'driversList'
        ));
    }

    /**
     * Assign a driver to a booking (admin action) and auto-accept it.
     */
    public function assignDriver(Request $request, $bookingId)
    {
        $request->validate([
            'driver_id' => 'required|exists:users,id',
        ]);

        $booking = Booking::findOrFail($bookingId);
        $previousDriverId = $booking->driver_id;

        // Optional: prevent assigning completed/cancelled bookings
        if (in_array($booking->booking_status, ['completed', 'cancelled'], true)) {
            return redirect()->back()->with('error', 'Cannot assign driver to a completed or cancelled booking.');
        }

        $driverId = (int) $request->input('driver_id');

        // Update booking as accepted by assigned driver
        $booking->update([
            'driver_id' => $driverId,
            'booking_status' => 'accepted',
            'assigned_at' => now(),
        ]);

        // Record event (best effort)
        try {
            DB::table('booking_events')->insert([
                'booking_id' => $booking->id,
                'actor_type' => 'admin',
                'actor_id' => Auth::id(),
                'event_type' => 'accepted',
                'data' => json_encode([
                    'message' => $previousDriverId && $previousDriverId !== $driverId
                        ? 'Driver reassigned by admin'
                        : 'Assigned by admin',
                    'previous_driver_id' => $previousDriverId,
                    'new_driver_id' => $driverId,
                ]),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
        }

        return redirect()->route('admin.ride-history.index')
            ->with('success', 'Driver assigned successfully to booking ID: ' . $booking->id);
    }
}
