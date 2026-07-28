<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use App\Services\OtpService;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class BookingOtpController extends Controller
{
    public function show(Request $request)
    {
        $phone = $request->input('phone');
        if (!$phone) {
            return redirect()->route('admin.bookings.create')->with('error', 'Phone number is required for OTP.');
        }
        // Ensure flags are set for post-verify redirect
        Session::put('from_admin', true);
        if (!$request->session()->has('admin_redirect')) {
            Session::put('admin_redirect', route('admin.ride-history.index'));
        }
        return view('admin.bookings.verify_otp', [
            'phone' => $phone,
        ]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|string|size:6',
            'phone' => 'required|string',
        ]);

        $otpService = app(OtpService::class);
        $ok = $otpService->verify($request->input('phone'), $request->input('otp_code'));
        if (!$ok) {
            return back()->withErrors(['otp_code' => 'Invalid or expired OTP.']);
        }

        // Retrieve stored form data
        $formData = Session::get('booking_form_data');
        if (!$formData) {
            return redirect()->route('admin.bookings.create')->with('error', 'Session expired. Please try again.');
        }

        // Ensure customer exists (do not change admin auth)
        $user = User::firstOrCreate([
            'phone' => $request->input('phone')
        ], [
            'name' => $formData['customer_name'] ?? 'Guest',
            'role' => 'customer',
            'password' => bcrypt(str()->random(12)),
        ]);

        // Prepare booking payload similar to customer flow
        $carType = $formData['car_type'] ?? 'Manual Sedan';
        if (!empty($formData['car_type_transmission']) && !empty($formData['car_type_category'])) {
            $carType = ucfirst($formData['car_type_transmission']) . ' ' . ucfirst($formData['car_type_category']);
        }

        // Convert pickup_time based on service type
        if (!empty($formData['pickup_time'])) {
            try {
                // regex allows H:MM and H:MM AM/PM formats
                if (preg_match('/^\d{1,2}:\d{2}(\s?(AM|PM))?$/i', $formData['pickup_time'])) {
                    $serviceType = strtolower($formData['service_type'] ?? 'hourly');
                    $pickupDate = now()->format('Y-m-d'); // Default to today

                    if ($serviceType === 'daily' && !empty($formData['dates'])) {
                        $dates = $formData['dates'];
                        if (is_string($dates)) {
                            $decoded = json_decode($dates, true);
                            if (json_last_error() === JSON_ERROR_NONE) {
                                $dates = $decoded;
                            } else {
                                $dates = explode(',', $dates);
                            }
                        }
                        if (is_array($dates) && count($dates) > 0) {
                            $firstDate = trim($dates[0]);
                            if (!empty($firstDate)) {
                                try {
                                    $pickupDate = \Carbon\Carbon::parse($firstDate)->format('Y-m-d');
                                } catch (\Exception $e) {
                                }
                            }
                        }
                    } elseif ($serviceType === 'outstation' && !empty($formData['departure_date'])) {
                        try {
                            $pickupDate = \Carbon\Carbon::parse($formData['departure_date'])->format('Y-m-d');
                        } catch (\Exception $e) {
                        }
                    }

                    $formData['pickup_time'] = $pickupDate . ' ' . $formData['pickup_time'];
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        // Resolve city_id
        $cityId = null;
        if (!empty($formData['city'])) {
            $cityId = DB::table('cities')->where('name', $formData['city'])->value('id');
        }

        // Estimate fare
        $pricing = app(PricingService::class);
        $estimate = $pricing->estimate(array_merge($formData, [
            'car_type' => $carType,
        ]));

        $assignDriverId = !empty($formData['driver_id']) ? (int) $formData['driver_id'] : null;
        $status = $assignDriverId ? 'accepted' : 'pending';
        $booking = Booking::create(array_merge($formData, [
            'user_id' => $user->id,
            'car_type' => $carType,
            'booking_status' => $status,
            'payment_status' => 'pending',
            'estimated_fare' => $estimate,
            'currency' => config('app.currency', 'BDT'),
            'city_id' => $cityId,
            'created_by' => Auth::id(),
            'source' => 'admin',
            'driver_id' => $assignDriverId,
            'assigned_at' => $assignDriverId ? now() : null,
        ]));

        // Generate public_code if missing
        if (empty($booking->public_code)) {
            $prefix = 'BK-' . now()->format('Ym') . '-';
            for ($i = 0; $i < 5; $i++) {
                $candidate = $prefix . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
                if (!Booking::where('public_code', $candidate)->exists()) {
                    $booking->public_code = $candidate;
                    $booking->save();
                    break;
                }
            }
        }

        // Dual-write auxiliary tables (best effort)
        try {
            DB::table('booking_locations')->insert([
                'booking_id' => $booking->id,
                'sequence' => 0,
                'address' => $formData['pickup_location'] ?? null,
                'lat' => null,
                'lng' => null,
                'geohash' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if (!empty($formData['destination'])) {
                DB::table('booking_locations')->insert([
                    'booking_id' => $booking->id,
                    'sequence' => 1,
                    'address' => $formData['destination'] ?? null,
                    'lat' => null,
                    'lng' => null,
                    'geohash' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('booking_events')->insert([
                'booking_id' => $booking->id,
                'actor_type' => 'admin',
                'actor_id' => Auth::id(),
                'event_type' => 'created',
                'data' => json_encode([
                    'service_type' => $formData['service_type'] ?? null,
                    'city' => $formData['city'] ?? null,
                    'estimated_fare' => $estimate,
                ]),
                'created_at' => now(),
            ]);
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
            // ignore
        }

        // Clear session booking data and flags
        Session::forget('booking_form_data');
        Session::forget('from_admin');
        $redirect = Session::pull('admin_redirect', route('admin.ride-history.index'));

        return redirect()->to($redirect)->with('success', 'Booking created successfully (ID: ' . $booking->id . ').');
    }
}
