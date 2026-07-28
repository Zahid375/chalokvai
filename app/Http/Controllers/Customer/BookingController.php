<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use App\Models\PushToken;
use Illuminate\Support\Facades\Log;
use App\Services\OtpService;
use App\Services\PricingService;
use App\Services\WhatsAppService;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\PaymentAttempt;
use App\Notifications\DriverAcceptedNotification;
use App\Events\BookingAccepted;
// no model dependency for city; use DB lookups

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type' => 'required|string',
            'trip_type' => 'nullable|string',
            'city' => 'required|string',
            'pickup_time' => 'required',
            'hours' => 'nullable|integer',
            'daily_hours' => 'nullable|integer',
            'total_days' => 'nullable|integer|min:1',
            'dates' => 'nullable',
            'departure_date' => 'nullable|date',
            'arrival_date' => 'nullable|date',
            'car_type' => 'nullable|string',
            'car_type_transmission' => 'nullable|string',
            'car_type_category' => 'nullable|string',
            'pricing_tier' => 'nullable|string',
            'pickup_location' => 'required|string',
            'destination' => 'nullable|string',
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'driver_id' => 'nullable|exists:users,id',
            'payment_method' => 'nullable|string',
            'coupon' => 'nullable|string',
            'email' => 'nullable|email',
            'special_requests' => 'nullable|string',
        ]);

        $user = Auth::user();
        $isAdminFlow = $request->boolean('from_admin');

        // If booking_id present, perform an update of existing booking instead of creating
        if ($request->filled('booking_id')) {
            $booking = Booking::findOrFail($request->input('booking_id'));
            // Ensure current user can update (owner or admin)
            if (!Auth::check() || (Auth::id() !== $booking->user_id && (Auth::user()->role ?? null) !== 'admin')) {
                abort(403, 'Not authorized to edit this booking.');
            }

            // Build car type similar to createBooking
            $carType = $validated['car_type'] ?? ($booking->car_type ?? 'Manual Sedan');
            if (isset($validated['car_type_transmission']) && isset($validated['car_type_category'])) {
                $carType = ucfirst($validated['car_type_transmission']) . ' ' . ucfirst($validated['car_type_category']);
            }

            // Recompute estimated fare
            $pricing = app(PricingService::class);
            $estimateData = array_merge($validated, ['car_type' => $carType]);
            $estimatedFare = $pricing->estimate($estimateData);

            // Process pickup_time based on service type
            $pickupTime = $validated['pickup_time'] ?? $booking->pickup_time;
            if (isset($validated['pickup_time']) && preg_match('/^\d{1,2}:\d{2}(\s?(AM|PM))?$/i', $validated['pickup_time'])) {
                $serviceType = strtolower($validated['service_type'] ?? $booking->service_type ?? 'hourly');
                $pickupDate = now()->format('Y-m-d'); // Default to today
                
                if ($serviceType === 'hourly' && ($request->filled('date') || $request->filled('departure_date'))) {
                    $d = $request->input('date') ?: $request->input('departure_date');
                    try {
                        $pickupDate = \Carbon\Carbon::parse($d)->format('Y-m-d');
                    } catch (\Exception $e) {
                         Log::error("BookingController@store: Failed to parse date for hourly. Input: " . $d);
                    }
                }

                if ($serviceType === 'daily') {
                    $dates = $validated['dates'] ?? $booking->dates;
                    if (!empty($dates)) {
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
                    }
                } elseif ($serviceType === 'outstation') {
                    $departureDate = $validated['departure_date'] ?? $booking->departure_date;
                    if (!empty($departureDate)) {
                        try {
                            $pickupDate = \Carbon\Carbon::parse($departureDate)->format('Y-m-d');
                        } catch (\Exception $e) {
                        }
                    }
                }
                $pickupTime = $pickupDate . ' ' . $validated['pickup_time'];
            }

            // Prepare update payload
            $updateData = [
                'service_type' => $validated['service_type'] ?? $booking->service_type,
                'trip_type' => $validated['trip_type'] ?? $booking->trip_type,
                'city' => $validated['city'] ?? $booking->city,
                'pickup_time' => $pickupTime,
                'hours' => $validated['hours'] ?? $booking->hours,
                'daily_hours' => $validated['daily_hours'] ?? $booking->daily_hours,
                'dates' => $validated['dates'] ?? $booking->dates,
                'departure_date' => $validated['departure_date'] ?? $booking->departure_date,
                'arrival_date' => $validated['arrival_date'] ?? $booking->arrival_date,
                'car_type' => $carType,
                'pricing_tier' => $validated['pricing_tier'] ?? $booking->pricing_tier,
                'pickup_location' => $validated['pickup_location'] ?? $booking->pickup_location,
                'destination' => $validated['destination'] ?? $booking->destination,
                'customer_name' => $validated['customer_name'] ?? $booking->customer_name,
                'customer_phone' => $validated['customer_phone'] ?? $booking->customer_phone,
                'payment_method' => $validated['payment_method'] ?? $booking->payment_method,
                'special_requests' => $validated['special_requests'] ?? $booking->special_requests,
                'estimated_fare' => $estimatedFare,
            ];

            $booking->update($updateData);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Booking updated successfully.',
                    'redirect' => route('customer.booking.confirm', ['booking' => $booking->id]),
                    'booking_id' => $booking->id
                ]);
            }

            return redirect()->route('customer.booking.confirm', ['booking' => $booking->id])
                ->with('success', 'Booking updated successfully.')
                ->setStatusCode(303);
        }

        // If user is logged in and not an admin, proceed directly to booking creation
        if ($user && ($user->role ?? null) !== 'admin') {
            return $this->createBooking($validated, $user, $request);
        }

        // Admin flow: place booking without OTP, auto-register if new
        if ($isAdminFlow) {
            $customer = User::where('phone', $validated['customer_phone'])->where('role', 'customer')->first();

            if (!$customer) {
                $customer = User::create([
                    'name' => $validated['customer_name'],
                    'phone' => $validated['customer_phone'],
                    'email' => $validated['email'] ?? null,
                    'role' => 'customer',
                    'password' => Hash::make(\Illuminate\Support\Str::random(12)),
                ]);
            }

            return $this->createBooking($validated, $customer, $request);
        }

        // If user is admin or not logged in, handle OTP verification flow for the customer phone
        return $this->handleGuestBooking($validated, $request);
    }

    private function handleGuestBooking(array $validated, Request $request)
    {
        $otpService = app(OtpService::class);

        // If OTP not submitted, send OTP and show OTP form
        if (!$request->has('otp_code')) {
            $otpService->generateAndSend(null, 'sms', $validated['customer_phone']);

            // Store form data in session
            Session::put('booking_form_data', $validated);
            // Persist admin flags if present
            if ($request->boolean('from_admin')) {
                Session::put('from_admin', true);
            }
            if ($request->filled('admin_redirect')) {
                Session::put('admin_redirect', $request->input('admin_redirect'));
            }

            // Always return JSON for AJAX requests to handle properly in frontend
            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                $fromAdmin = $request->boolean('from_admin');
                return response()->json([
                    'otp_required' => true,
                    'phone' => $validated['customer_phone'],
                    'message' => 'OTP sent to your phone.',
                    'redirect' => $fromAdmin
                        ? route('admin.bookings.verify-otp', ['phone' => $validated['customer_phone']])
                        : route('customer.verify-otp', ['phone' => $validated['customer_phone']])
                ], 200);
            }

            $prefillCode = null;
            if (!app()->isProduction() && config('app.debug')) {
                try {
                    $otpVal = \App\Models\Otp::where('destination', $validated['customer_phone'])
                        ->latest()
                        ->first();
                    if ($otpVal && !empty($otpVal->code)) {
                        $prefillCode = $otpVal->code;
                    }
                } catch (\Throwable $__) {
                }
            }

            return view('customer.auth.verify_otp', [
                'phone' => $validated['customer_phone'],
                'form_data' => $validated,
                'action' => route('customer.verify-otp.booking.post'),
                'prefillCode' => $prefillCode,
            ]);
        }

        // If OTP submitted, verify
        return $this->verifyOtpAndCreateBooking($validated, $request, $otpService);
    }

    private function verifyOtpAndCreateBooking(array $validated, Request $request, OtpService $otpService)
    {
        $otp = $otpService->verify($validated['customer_phone'], $request->input('otp_code'));

        if (!$otp) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Invalid or expired OTP.'
                ], 422);
            }
            return back()->withErrors(['otp_code' => 'Invalid or expired OTP.']);
        }

        // Create or find customer - explicitly check for customer role
        $user = User::where('phone', $validated['customer_phone'])
            ->where('role', 'customer')
            ->first();

        if (!$user) {
            $user = User::create([
                'phone' => $validated['customer_phone'],
                'name' => $validated['customer_name'],
                'email' => $validated['email'] ?? null,
                'role' => 'customer',
                'password' => Hash::make(uniqid()),
                'phone_country' => $request->input('phone_country', 'BD'),
            ]);
        }

        // Login the user
        Auth::login($user);
        session()->flash('clear_local_storage', true);

        // Clear the session data
        Session::forget('booking_form_data');

        return $this->createBooking($validated, $user, $request);
    }

    private function createBooking(array $validated, User $user, Request $request)
    {
        $fromAdmin = $request->boolean('from_admin') || \Illuminate\Support\Facades\Session::get('from_admin');
        // Process car type data
        $carType = $validated['car_type'] ?? 'Manual Sedan';
        if (isset($validated['car_type_transmission']) && isset($validated['car_type_category'])) {
            $carType = ucfirst($validated['car_type_transmission']) . ' ' . ucfirst($validated['car_type_category']);
        }

        // Format dates properly
        $formattedData = $validated;
        $formattedData['car_type'] = $carType;

        // DEBUG: Log the incoming data to see why logic might fail
        Log::info('BookingController: createBooking data:', [
            'service_type' => $formattedData['service_type'] ?? 'N/A',
            'pickup_time' => $formattedData['pickup_time'] ?? 'N/A',
            'dates' => $formattedData['dates'] ?? 'N/A',
            'departure_date' => $formattedData['departure_date'] ?? 'N/A',
            'trip_type' => $formattedData['trip_type'] ?? 'N/A'
        ]);

        // Convert time string to proper datetime format based on service type
        if (isset($formattedData['pickup_time']) && !is_null($formattedData['pickup_time'])) {
            try {
                // If pickup_time is a time string (e.g., "2:30 PM" or "14:30"), combine with appropriate date
                // regex allows H:MM and H:MM AM/PM formats
                if (preg_match('/^\d{1,2}:\d{2}(\s?(AM|PM))?$/i', $formattedData['pickup_time'])) {
                    $serviceType = strtolower($formattedData['service_type'] ?? 'hourly');
                    $pickupDate = now()->format('Y-m-d'); // Default to today

                    if ($serviceType === 'hourly' && (isset($formattedData['date']) || isset($formattedData['departure_date']))) {
                        $d = $formattedData['date'] ? : ($formattedData['departure_date'] ? : null);
                        if ($d) {
                            try {
                                $pickupDate = \Carbon\Carbon::parse($d)->format('Y-m-d');
                            } catch (\Exception $e) {
                                Log::error("BookingController: Failed to parse date for hourly. Input: " . $d);
                            }
                        }
                    }

                    if ($serviceType === 'daily') {
                        // For daily service, use first date from selected dates
                        $dates = $formattedData['dates'] ?? null;
                        if (!empty($dates)) {
                            // Handle if dates is JSON string encoded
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
                                        Log::error("BookingController: Failed to parse first date for daily service. Input: " . $firstDate);
                                    }
                                }
                            }
                        }
                    } elseif ($serviceType === 'outstation') {
                        // For outstation service, use departure date
                        $depDate = $formattedData['departure_date'] ?? null;
                        if (!empty($depDate)) {
                            try {
                                $pickupDate = \Carbon\Carbon::parse($depDate)->format('Y-m-d');
                            } catch (\Exception $e) {
                                Log::error("BookingController: Failed to parse departure date for outstation. Input: " . $depDate);
                            }
                        }
                    }
                    // For hourly service, $pickupDate remains as today

                    $formattedData['pickup_time'] = $pickupDate . ' ' . $formattedData['pickup_time'];
                }
            } catch (\Exception $e) {
                Log::error("BookingController: Error processing pickup_time: " . $e->getMessage());
            }
        }

        // Resolve city_id from city string if possible
        $cityId = null;
        if (!empty($formattedData['city'])) {
            $cityId = DB::table('cities')->where('name', $formattedData['city'])->value('id');
        }

        // Compute estimated fare using PricingService
        $pricing = app(PricingService::class);
        $estimatedFare = $pricing->estimate($formattedData);

        $assignDriverId = $fromAdmin && !empty($formattedData['driver_id']) ? (int) $formattedData['driver_id'] : null;
        $status = $assignDriverId ? 'accepted' : 'pending';
        $booking = null;
        // Use transaction to ensure booking and payment are created atomically
        DB::beginTransaction();
        try {
            $booking = Booking::create(array_merge($formattedData, [
                'user_id' => $user->id,
                'booking_status' => $status,
                'payment_status' => 'pending',
                'estimated_fare' => $estimatedFare,
                'currency' => config('app.currency', 'BDT'),
                'city_id' => $cityId,
                'created_by' => $fromAdmin ? (Auth::id() ?: $user->id) : $user->id,
                'source' => $fromAdmin ? 'admin' : 'web',
                'driver_id' => $assignDriverId,
                'assigned_at' => ($fromAdmin && $assignDriverId) ? now() : null,
            ]));
            // If payment method provided and not 'cash', create initial payment record
            $paymentMethod = $formattedData['payment_method'] ?? null;
            if (!empty($paymentMethod) && strtolower($paymentMethod) !== 'cash') {
                try {
                    $payment = Payment::create([
                        'booking_id' => $booking->id,
                        'user_id' => $user->id,
                        'amount' => $estimatedFare,
                        'currency' => $booking->currency,
                        'provider' => $paymentMethod,
                        'provider_payment_id' => null,
                        'status' => 'pending',
                        'attempt_id' => null,
                        'metadata' => ['reason' => 'initial payment record'],
                    ]);
                    // Create initial payment attempt to track provider-level actions
                    try {
                        PaymentAttempt::create([
                            'payment_id' => $payment->id,
                            'booking_id' => $booking->id,
                            'user_id' => $user->id,
                            'provider' => $paymentMethod,
                            'provider_attempt_id' => null,
                            'type' => 'authorization',
                            'status' => 'pending',
                            'amount' => $estimatedFare,
                            'currency' => $booking->currency,
                            'metadata' => ['reason' => 'initial attempt'],
                        ]);
                    } catch (\Throwable $__e) {
                        // if attempts creation fails, we still keep payment but log later
                    }
                } catch (\Throwable $e) {
                    // If payment creation fails, rollback to avoid orphan booking
                    DB::rollBack();
                    // Re-throw so upstream can handle/log as needed
                    throw $e;
                }
            }

            DB::commit();

            // Handle post-creation side effects for administrative driver assignment
            // This replicates Driver/DashboardController::acceptTrip logic
            if ($fromAdmin && $assignDriverId && $booking) {
                // 1. Record event
                try {
                    DB::table('booking_events')->insert([
                        'booking_id' => $booking->id,
                        'actor_type' => 'admin',
                        'actor_id' => Auth::id(),
                        'event_type' => 'accepted',
                        'data' => json_encode(['message' => 'Assigned by admin upon creation']),
                        'created_at' => now(),
                    ]);
                } catch (\Throwable $__e) {
                }

                // 2. Notify Customer
                try {
                    $driver = User::find($assignDriverId);
                    $driverName = $driver->name ?? 'Driver';

                    if ($user) { // $user is the customer here
                        $user->notify(new DriverAcceptedNotification($booking, $driverName));

                        // Send WhatsApp message with PDF summary
                        try {
                            $whatsAppService = app(WhatsAppService::class);
                            $message = "Hello {$user->name}, your trip request has been accepted by driver {$driverName}. You can view the driver profile summary attached below.";
                            
                            // Generate public PDF URL with secure token
                            $token = hash_hmac('sha256', (string)$driver->id, config('app.key'));
                            $pdfUrl = route('public.driver.summary', ['id' => $driver->id, 'token' => $token]);
                            
                            $whatsAppService->sendWhatsApp($user->phone, $message, $pdfUrl);
                        } catch (\Throwable $__wa) {
                            Log::error('WhatsApp Accept Trip Alert (Admin Flow) Failed: ' . $__wa->getMessage());
                        }
                    }
                } catch (\Throwable $__n) {
                }

                // 3. Broadcast real-time event
                try {
                    event(new BookingAccepted($booking, $driver ?? User::find($assignDriverId)));
                } catch (\Throwable $__b) {
                }
            }
        } catch (\Throwable $e) {
            // Ensure transaction is rolled back on unexpected errors
            try {
                DB::rollBack();
            } catch (\Throwable $__) {
            }
            // Re-throw to allow external handling/logging if needed
            throw $e;
        }

        // Generate public_code if not set (BK-YYYYMM-xxxxx)
        if (empty($booking->public_code)) {
            $prefix = 'BK-' . now()->format('Ym') . '-';
            $code = null;
            for ($i = 0; $i < 5; $i++) {
                $candidate = $prefix . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
                if (!Booking::where('public_code', $candidate)->exists()) {
                    $code = $candidate;
                    break;
                }
            }
            if ($code) {
                $booking->public_code = $code;
                $booking->save();
            }
        }

        // Dual-write: locations and events (non-breaking; UI still reads legacy columns)
        try {
            // booking_locations: pickup (0), destination (1)
            DB::table('booking_locations')->insert([
                'booking_id' => $booking->id,
                'sequence' => 0,
                'address' => $formattedData['pickup_location'] ?? null,
                'lat' => null,
                'lng' => null,
                'geohash' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if (!empty($formattedData['destination'])) {
                DB::table('booking_locations')->insert([
                    'booking_id' => $booking->id,
                    'sequence' => 1,
                    'address' => $formattedData['destination'] ?? null,
                    'lat' => null,
                    'lng' => null,
                    'geohash' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            // booking_events: created
            DB::table('booking_events')->insert([
                'booking_id' => $booking->id,
                'actor_type' => $fromAdmin ? 'admin' : 'user',
                'actor_id' => $fromAdmin ? (Auth::id() ?: $user->id) : $user->id,
                'event_type' => 'created',
                'data' => json_encode([
                    'service_type' => $formattedData['service_type'] ?? null,
                    'city' => $formattedData['city'] ?? null,
                    'estimated_fare' => $estimatedFare,
                ]),
                'created_at' => now(),
            ]);
            if ($fromAdmin && $assignDriverId) {
                // Already recorded above at line ~306
            }
        } catch (\Throwable $e) {
            // Do not break existing flow; log later if you add logging
        }

        // Send push notification to all active drivers with tokens
        // Send push notification to all active drivers with smart fallback logic via Queue
        try {
            $title = 'New ride request!';
            $service = $formattedData['service_type'] ?? '';
            $trip = $formattedData['trip_type'] ?? '';
            $subtitle = "Pickup location ({$service}" . ($trip ? " - {$trip}" : '') . ")";
            $iconUrl = asset('images/notification-icon.png');

            \App\Jobs\NotifyDriversOfNewBooking::dispatch(
                $booking,
                $title,
                $subtitle,
                ['icon' => $iconUrl, 'booking_id' => $booking->id]
            );
        } catch (\Throwable $e) {
            Log::error('BookingController: queuing push notification job failed: ' . $e->getMessage());
        }

        // Determine admin redirect if present
        $fromAdmin = $request->boolean('from_admin') || Session::get('from_admin');
        $adminRedirect = $request->input('admin_redirect') ?: Session::get('admin_redirect');

        // Fallback for admin flow if no specific redirect provided
        if ($fromAdmin && !$adminRedirect) {
            $adminRedirect = route('admin.ride-history.index');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'booking_id' => $booking->id,
                'redirect' => $adminRedirect ?: route('customer.booking.confirm', $booking->id)
            ]);
        }

        // Redirect accordingly
        if ($fromAdmin && $adminRedirect) {
            // Clear flags to avoid affecting future flows
            Session::forget('from_admin');
            Session::forget('admin_redirect');
            return redirect()->to($adminRedirect)->with('success', 'Booking created successfully.');
        }
        return redirect()->route('customer.booking.confirm', $booking->id)->with('success', 'Booking placed successfully! We are searching for a driver.');
    }

    public function showOtpVerification(Request $request)
    {
        $phone = $request->input('phone');
        $formData = Session::get('booking_form_data');

        if (!$phone) {
            return redirect('/')->with('error', 'Phone number is required.');
        }

        if (!$formData) {
            return redirect('/')->with('error', 'Session expired. Please try again.');
        }

        $prefillCode = null;
        if (!app()->isProduction() && config('app.debug')) {
            try {
                $otpVal = \App\Models\Otp::where('destination', $phone)
                    ->latest()
                    ->first();
                if ($otpVal && !empty($otpVal->code)) {
                    $prefillCode = $otpVal->code;
                }
            } catch (\Throwable $__) {
            }
        }

        return view('customer.auth.verify_otp', [
            'phone' => $phone,
            'form_data' => $formData,
            'action' => route('customer.verify-otp.booking.post'),
            'prefillCode' => $prefillCode,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
            'destination' => 'required|string',
        ]);

        $formData = Session::get('booking_form_data');
        if (!$formData) {
            return redirect('/')->with('error', 'Session expired. Please try again.');
        }

        $otpService = app(OtpService::class);
        $otp = $otpService->verify($request->input('destination'), $request->input('code'));

        if (!$otp) {
            return back()->withErrors(['code' => 'Invalid or expired OTP.']);
        }

        // Create or find customer - explicitly check for customer role
        $user = User::where('phone', $request->input('destination'))
            ->where('role', 'customer')
            ->first();

        if (!$user) {
            $user = User::create([
                'phone' => $request->input('destination'),
                'name' => $formData['customer_name'],
                'email' => $formData['email'] ?? null,
                'role' => 'customer',
                'password' => Hash::make(uniqid()),
                'phone_country' => $request->input('phone_country', 'BD'),
            ]);
        }

        // Login the user
        Auth::login($user);
        session()->flash('clear_local_storage', true);

        // Clear the session data
        Session::forget('booking_form_data');

        // Create booking and return its response (redirect or JSON)
        return $this->createBooking($formData, $user, $request);
    }
}
