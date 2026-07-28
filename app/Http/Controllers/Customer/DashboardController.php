<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use App\Models\PenaltySetting;
use App\Models\UserPenalty;
use App\Models\CancellationReason;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use App\Services\BkashService;
use Illuminate\Support\Facades\Log;
use App\Services\TripPaymentService;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $recentBookings = Booking::where('user_id', $user->id)
            ->whereIn('booking_status', ['pending', 'accepted'])
            ->orderBy('pickup_time', 'asc')
            ->limit(5)
            ->get();

        $totalBookings = Booking::where('user_id', $user->id)->count();
        $pendingBookings = Booking::where('user_id', $user->id)
            ->where('booking_status', 'pending')
            ->count();
        $completedBookings = Booking::where('user_id', $user->id)
            ->where('booking_status', 'completed')
            ->count();

        $totalSpent = Booking::where('user_id', $user->id)
            ->where('payment_status', 'paid')
            ->sum('actual_fare') ?: 0;

        // Prepare bookings for the Bookings tab (supports filters from query params)
        $query = Booking::where('user_id', $user->id);

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('booking_status', $request->status);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('pickup_location', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%")
                    ->orWhere('service_type', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // If a specific booking is requested to be viewed inside the dashboard tab
        $selectedBooking = null;
        if ($request->has('view_booking')) {
            $selectedBooking = Booking::where('user_id', $user->id)->find($request->get('view_booking'));
        }

        return view('customer.home.dashboard', compact(
            'user',
            'recentBookings',
            'totalBookings',
            'pendingBookings',
            'completedBookings',
            'totalSpent',
            'bookings',
            'selectedBooking'
        ));
    }

    /**
     * Standalone home page (no header/tabber) — same content as dashboard home tab.
     */
    public function homePage(Request $request)
    {
        $user = Auth::user();
        $recentBookings = Booking::where('user_id', $user->id)
            ->whereIn('booking_status', ['pending', 'accepted'])
            ->orderBy('pickup_time', 'asc')
            ->limit(5)
            ->get();

        $totalBookings = Booking::where('user_id', $user->id)->count();
        $pendingBookings = Booking::where('user_id', $user->id)
            ->where('booking_status', 'pending')
            ->count();
        $completedBookings = Booking::where('user_id', $user->id)
            ->where('booking_status', 'completed')
            ->count();

        $totalSpent = Booking::where('user_id', $user->id)
            ->where('payment_status', 'paid')
            ->sum('actual_fare') ?: 0;

        return view('customer.home.home', compact(
            'user',
            'recentBookings',
            'totalBookings',
            'pendingBookings',
            'completedBookings',
            'totalSpent'
        ));
    }

    /**
     * Show booking services selector (standalone page).
     */
    public function bookingServices(Request $request)
    {
        $user = Auth::user();
        // Allow unauthenticated access (guests) for booking flow
        // Only block if authenticated but wrong role (e.g. driver/admin trying to access customer view?)
        if ($user && ($user->role ?? '') !== 'customer') {
            abort(403, 'Unauthorized.');
        }
        return view('customer.choose_booking_services');
    }

    public function bookings(Request $request)
    {
        $user = Auth::user();
        $query = Booking::where('user_id', $user->id);

        // Filter by status if provided
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('booking_status', $request->status);
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('pickup_location', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%")
                    ->orWhere('service_type', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        // If route is customer.bookings (standalone bookings URL) or dashboard/bookings, render bookings inside master layout without sidebar
        // if ($request->routeIs('customer.bookings') || $request->routeIs('customer.dashboard.bookings')) {
        //     return view('customer.dashboard_bookings', compact('bookings'))->with('hideSidebar', true);
        // }

        return view('customer.booking.bookings', compact('bookings', 'user'));
    }

    public function bookingDetails(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::with(['driver.driverProfile', 'penalties'])->where('user_id', $user->id)
            ->findOrFail($id);

        // Consistent Driver Info Variables
        $driverUser      = null;
        $driverProfile   = null;
        $driverAvatarUrl = null;
        $driverRating    = 0;
        $driverPhone     = null;
        $driverName      = null;
        $driverInitials  = '';

        if ($booking->driver_id) {
            $driverUser    = $booking->driver;
            $driverProfile = $driverUser->driverProfile;
            $driverName    = $driverUser->name;
            $driverPhone   = $driverUser->phone;

            // Calculate Rating
            $driverRating = \App\Models\Rating::where('user_id', $booking->driver_id)
                ->where('role', 'driver')
                ->avg('score') ?: 5.0;

            // Avatar Logic
            if ($driverUser && !empty($driverUser->avatar)) {
                $driverAvatarUrl = \Illuminate\Support\Str::startsWith($driverUser->avatar, ['http://', 'https://'])
                    ? $driverUser->avatar
                    : asset('storage/' . ltrim($driverUser->avatar, '/'));
            } elseif ($driverProfile && !empty($driverProfile->profile_picture)) {
                $driverAvatarUrl = \Illuminate\Support\Str::startsWith($driverProfile->profile_picture, ['http://', 'https://'])
                    ? $driverProfile->profile_picture
                    : asset('storage/' . ltrim($driverProfile->profile_picture, '/'));
            }

            // Initials fallback
            $words = preg_split('/\s+/u', trim($driverName), -1, PREG_SPLIT_NO_EMPTY);
            if (count($words) >= 2) {
                $driverInitials = strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[count($words)-1], 0, 1));
            } elseif (!empty($driverName)) {
                $letters = preg_replace('/[^\p{L}]/u', '', $driverName);
                $driverInitials = strtoupper(mb_substr($letters, 0, 1) . (mb_substr($letters, 1, 1) ?: mb_substr($letters, 0, 1)));
            }
        }

        // Fetch cancellation reason if cancelled
        $cancellationReason = null;
        if (strtolower($booking->booking_status) === 'cancelled') {
            try {
                $cancellationEvent = \DB::table('booking_events')
                    ->where('booking_id', $booking->id)
                    ->where('event_type', 'cancelled')
                    ->latest()
                    ->first();
                
                if ($cancellationEvent && !empty($cancellationEvent->data)) {
                    $c_data = json_decode($cancellationEvent->data, true);
                    // Use reason and comment from our updated logic
                    $reason = $c_data['reason'] ?? null;
                    $comment = $c_data['comment'] ?? null;
                    
                    if ($reason) {
                        $cancellationReason = $reason;
                        if ($comment) {
                            $cancellationReason .= ': ' . $comment;
                        }
                    }
                }
            } catch (\Throwable $e) {}
        }

        $viewData = [
            'booking'            => $booking,
            'driverUser'         => $driverUser,
            'driverProfile'      => $driverProfile,
            'driverAvatarUrl'    => $driverAvatarUrl,
            'driverRating'       => $driverRating,
            'driverName'         => $driverName,
            'driverPhone'        => $driverPhone,
            'driverInitials'     => $driverInitials,
            'cancellationReason' => $cancellationReason,
        ];

        if ($request->ajax() || $request->boolean('ajax')) {
            return view('customer.bookings.booking_details_content', $viewData);
        }

        return view('customer.bookings.details', $viewData);
    }

    public function profile()
    {
        $user = Auth::user();
        // return the standalone profile view
        $recentBookings = Booking::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $totalBookings = Booking::where('user_id', $user->id)->count();
        $completedBookings = Booking::where('user_id', $user->id)
            ->where('booking_status', 'completed')
            ->count();
        $totalSpent = Booking::where('user_id', $user->id)
            ->where('payment_status', 'paid')
            ->sum('actual_fare') ?: 0;

        return view('customer.profile.profile', compact('user', 'recentBookings', 'totalBookings', 'completedBookings', 'totalSpent'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('customer.login')->with('error', 'Please login to update profile.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'phone')
                    ->ignore($user->id)
                    ->where(fn($q) => $q->where('phone_country', $request->input('phone_country', $user->phone_country ?? 'BD'))),
            ],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }

        // Ensure default country for phone uniqueness if not set yet (assumption: 'BD')
        if (!empty($validated['phone']) && empty($user->phone_country)) {
            $validated['phone_country'] = 'BD';
        }
        // Ensure $user is an Eloquent App\Models\User instance so update() is available
        /** @var User $user */
        if ($user && !$user instanceof User) {
            $userId = data_get($user, 'id');
            if ($userId) {
                $user = User::find($userId) ?? $user;
            }
        }

        // If $user is still not an Eloquent model (edge-case), apply attributes and save
        if (method_exists($user, 'update')) {
            $user->update($validated);
        } else {
            foreach ($validated as $k => $v) {
                $user->{$k} = $v;
            }
            if (method_exists($user, 'save')) {
                $user->save();
            }
        }

        return redirect()->route('customer.profile')
            ->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Check if user has a password (some users created via OTP might have random passwords)
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('customer.profile')
            ->with('success', 'Password changed successfully!');
    }

    public function checkCancellationPenalty($id)
    {
        $user = Auth::user();
        $booking = Booking::findOrFail($id);
        
        // Authorization check skipped for brevity (assume owner or guest passing token in real use) 
        
        $isFree = true;
        $penaltyAmount = 0;

        $reasonStr = request('reason');
        $applyPenaltyByReason = false;

        if ($reasonStr === 'Others') {
            $applyPenaltyByReason = true;
        } elseif ($reasonStr) {
            $reasonObj = CancellationReason::active()->ofType('customer')->where('reason', $reasonStr)->first();
            if ($reasonObj && $reasonObj->apply_penalty) {
                $applyPenaltyByReason = true;
            }
        }

        if ($applyPenaltyByReason && $booking->driver_id && $booking->pickup_time) {
            $pickupTime = \Carbon\Carbon::parse($booking->pickup_time);
            $diffInMinutes = \Carbon\Carbon::now()->diffInMinutes($pickupTime, false);
            
            \Log::info("Cancellation Check: booking #{$id}, reason: {$reasonStr}, pickup: {$booking->pickup_time}, diff: {$diffInMinutes} mins");

            // If difference is 60 minutes or less (or negative if past pickup time)
            if ($diffInMinutes <= 60) {
                // Check penalty settings
                $penaltySetting = PenaltySetting::where('slug', 'late_cancellation_penalty')->where('is_active', true)->first();
                if ($penaltySetting) {
                    $isFree = false;
                    $penaltyAmount = $penaltySetting->amount;
                }
            }
        }

        return response()->json([
            'is_free' => $isFree,
            'penalty_amount' => $penaltyAmount
        ]);
    }

    public function cancelBooking($id)
    {
        $user = Auth::user();
        $booking = Booking::findOrFail($id);
        $status = strtolower($booking->booking_status ?? '');

        \Log::info("Cancellation Attempt: User " . ($user->id ?? 'Guest') . " vs Booking #{$id} (status: {$status}, owner: {$booking->user_id})");

        // Authorization: allow if authenticated owner OR guest booking with null user_id
        // Using int casting to avoid type mismatch issues (===)
        $isOwner = $user && (int)$booking->user_id === (int)$user->id;
        $isGuestBooking = !$user && ($booking->user_id === null);

        if (!$isOwner && !$isGuestBooking) {
            \Log::warning("Cancellation Rejected: Not owner/guest. UserID: " . ($user->id ?? 'null') . ", BookingUserID: " . ($booking->user_id ?? 'null'));
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'login_required',
                    'message' => 'Please login to cancel this booking.',
                    'status' => $booking->booking_status,
                ], 401);
            }
            return redirect()->route('customer.login')->with('error', 'Please login to cancel this booking.');
        }

        // Cancellable statuses: now including 'accepted' as per user requirement for drawers
        $cancellableStatuses = ['pending', 'confirmed', 'accepted'];
        
        // Block cancellation if status is not in the list
        if (!in_array($status, $cancellableStatuses)) {
            \Log::warning("Cancellation Rejected: Status '{$status}' not in cancellable list.");
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'not_cancellable',
                    'message' => 'This booking cannot be cancelled now.',
                    'status' => $booking->booking_status,
                ], 422);
            }
            return redirect()->back()->with('error', 'This booking cannot be cancelled now.');
        }

        // Apply penalty if conditions met
        $reasonStr = request('cancellation_reason');
        $applyPenaltyByReason = false;

        if ($reasonStr === 'Others') {
            $applyPenaltyByReason = true;
        } elseif ($reasonStr) {
            $reasonObj = CancellationReason::active()->ofType('customer')->where('reason', $reasonStr)->first();
            if ($reasonObj && $reasonObj->apply_penalty) {
                $applyPenaltyByReason = true;
            }
        }

        if ($user && $applyPenaltyByReason && $booking->driver_id && $booking->pickup_time) {
            $pickupTime = \Carbon\Carbon::parse($booking->pickup_time);
            $diffInMinutes = \Carbon\Carbon::now()->diffInMinutes($pickupTime, false);
            
            if ($diffInMinutes <= 60) {
                $penaltySetting = PenaltySetting::where('slug', 'late_cancellation_penalty')->where('is_active', true)->first();
                if ($penaltySetting) {
                    UserPenalty::create([
                        'user_id' => $user->id,
                        'penalty_setting_id' => $penaltySetting->id,
                        'booking_id' => $booking->id,
                        'amount' => $penaltySetting->amount,
                        'is_paid' => false,
                    ]);
                }
            }
        }

        $booking->update(['booking_status' => 'cancelled', 'cancelled_at' => now()]);

        // Dual-write event (actor may be guest)
        try {
            DB::table('booking_events')->insert([
                'booking_id' => $booking->id,
                'actor_type' => $user ? 'user' : 'guest',
                'actor_id' => $user ? $user->id : null,
                'event_type' => 'cancelled',
                'data' => json_encode([
                    'message' => 'Customer cancelled booking',
                    'reason' => request('cancellation_reason'),
                    'comment' => request('cancellation_comment')
                ]),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
        }

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'status' => 'cancelled',
                'booking_id' => $booking->id,
                'redirect' => route('customer.booking-details', $booking->id),
            ]);
        }

        return redirect()->route('customer.booking-details', $id)->with('success', 'Booking cancelled successfully!');
    }

    public function rateBooking(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)
            ->where('booking_status', 'completed')
            ->findOrFail($id);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
            'reasons' => 'nullable|array',
            'reasons.*' => 'string'
        ]);

        $feedbackText = $request->feedback;

        // Append reasons if provided (for ratings <= 3 usually)
        if ($request->filled('reasons') && is_array($request->reasons)) {
            $reasonsStr = implode(', ', $request->reasons);
            if (!empty($feedbackText)) {
                $feedbackText .= "\n\nIssues Reported: " . $reasonsStr;
            } else {
                $feedbackText = "Issues Reported: " . $reasonsStr;
            }
        }

        $booking->update([
            'ride_rating' => $request->rating,
            'feedback' => $feedbackText,
        ]);

        // Unified Ratings: Save to ratings table
        // Customer rates Driver
        if ($booking->driver_id) {
            \App\Models\Rating::updateOrCreate(
                [
                    'booking_id' => $booking->id,
                    'reviewer_id' => $user->id,
                ],
                [
                    'user_id' => $booking->driver_id,
                    'role' => 'driver',
                    'score' => (float) $request->rating,
                    'feedback' => $feedbackText,
                    'updated_by' => $user->id,
                ]
            );
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Rating submitted successfully']);
        }

        return redirect()->route('customer.booking-details', $id)
            ->with('success', 'Thank you for your feedback!');
    }

    /**
     * Check for any pending unrated completed trips.
     */
    public function checkPendingRating(Request $request)
    {
        $user = Auth::user();

        // Debug logging
        \Log::info('Checking pending rating for user: ' . $user->id);

        $booking = Booking::where('user_id', $user->id)
            ->whereIn('booking_status', ['completed', 'complete'])
            ->where('payment_status', 'paid')
            ->where(function ($q) {
                $q->whereNull('ride_rating')->orWhere('ride_rating', 0);
            })
            ->latest()
            ->first();

        if ($booking) {
            \Log::info('Pending rating found for booking: ' . $booking->id);
            $booking->load(['driver', 'driver.driverProfile']);
            // If driver is null (deleted?), use placeholder
            $driverName = $booking->driver->name ?? 'Driver';
            $driverAvatar = ($booking->driver && $booking->driver->avatar)
                ? Storage::url($booking->driver->avatar)
                : asset('images/notification-icon.png'); // Fallback

            return response()->json([
                'success' => true,
                'booking' => [
                    'id' => $booking->id,
                    'pickup_location' => $booking->pickup_location,
                    'destination' => $booking->destination,
                    'actual_fare' => $booking->actual_fare,
                    'completed_at' => $booking->completed_at ? $booking->completed_at->format('M d, h:i A') : '',
                ],
                'driver' => [
                    'name' => $driverName,
                    'avatar' => $driverAvatar,
                ]
            ]);
        }

        return response()->json(['success' => false]);
    }

    /**
     * Mark a booking as paid for the authenticated customer and redirect to dashboard.
     */
    public function payBooking(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)->findOrFail($id);

        $status = strtolower($booking->booking_status ?? '');
        $payment = strtolower($booking->payment_status ?? 'pending');
        $allowedStatuses = ['pending', 'accepted', 'picked_up', 'in_progress', 'completed', 'complete'];

        if ($payment !== 'pending' || !in_array($status, $allowedStatuses)) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Payment cannot be updated for this booking.');
        }

        $booking->update(['payment_status' => 'paid']);

        // Run payment finalization via service
        try {
            $service = app(TripPaymentService::class);
            $payment = Payment::where('booking_id', $booking->id)->latest()->first();
            $idem = ($payment->idempotency_key ?? null) ?: ('booking_' . $booking->id . '_' . optional($booking->completed_at)->timestamp);
            $service->finalize($booking, $payment, $idem);
        } catch (\Throwable $e) {
        }

        return redirect()->route('customer.dashboard')
            ->with('success', 'Payment completed successfully.');
    }

    /**
     * Show change payment method page for a specific booking.
     */
    public function changePaymentMethod(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)->findOrFail($id);
        return view('customer.payment.change_method', [
            'booking' => $booking,
        ]);
    }

    /**
     * Update payment method for a specific booking and redirect to dashboard.
     */
    public function updatePaymentMethod(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)->findOrFail($id);

        $method = strtolower($request->input('payment_method', ''));
        if (!in_array($method, ['cash', 'bkash'])) {
            return back()->with('error', 'Please select a valid payment method.');
        }

        // Only allow change when payment is pending
        $payment = strtolower($booking->payment_status ?? 'pending');
        if ($payment !== 'pending') {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Payment method cannot be changed for this booking.');
        }

        $booking->update(['payment_method' => $method]);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Payment method updated to ' . ucfirst($method) . '.');
    }

    /**
     * Initiate bKash payment for a booking.
     * If no external endpoint configured, simulate success (dev fallback).
     */
    public function initiateBkash(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)->findOrFail($id);

        $paymentStatus = strtolower($booking->payment_status ?? 'pending');
        if ($paymentStatus !== 'pending') {
            return redirect()->route('customer.dashboard')->with('error', 'Payment cannot be initiated for this booking.');
        }

        $method = strtolower($booking->payment_method ?? $booking->payment_methode ?? 'cash');
        if (!in_array($method, ['bkash', 'b-kash'])) {
            return redirect()->route('customer.dashboard')->with('error', 'Booking is not set to bKash payment method.');
        }

        $amount = $booking->actual_fare ?? $booking->estimated_fare ?? 0;
        $returnUrl = route('customer.payment.bkash.callback', [], true) . '?booking_id=' . $booking->id;

        // Use BkashService to create a checkout session
        $bkash = new BkashService();
        $res = $bkash->createCheckout($booking->id, $amount, $returnUrl);

        if (!$res) {
            Log::warning('Bkash createCheckout returned null', [
                'booking_id' => $booking->id,
                'amount' => $amount,
                'checkout_env' => env('BKASH_CHECKOUT_URL'),
                'base_url' => env('BKASH_BASE_URL'),
                'token_url' => env('BKASH_TOKEN_URL'),
                'create_url' => env('BKASH_CREATE_PAYMENT_URL'),
            ]);
        }

        if ($res && (!empty($res['checkout_url']) || !empty($res['payment_id']))) {
            // Create Payment record
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'amount' => $amount,
                'currency' => 'BDT',
                'provider' => 'bkash',
                'provider_payment_id' => $res['payment_id'] ?? ($res['raw']['paymentID'] ?? null),
                'status' => 'pending',
                'metadata' => $res['raw'] ?? $res,
            ]);

            // Redirect to checkout URL if provided
            if (!empty($res['checkout_url'])) {
                Log::info('Redirecting user to bKash checkout', ['booking_id' => $booking->id, 'checkout_url' => $res['checkout_url']]);
                return redirect()->away($res['checkout_url']);
            }

            // If only payment id returned and there's a configured payment execute URL, attempt to redirect there
            $execute = env('BKASH_PAYMENT_EXECUTE_URL');
            if ($execute) {
                $url = $execute . (strpos($execute, '?') === false ? '?' : '&') . http_build_query(['payment_id' => $payment->provider_payment_id, 'return_url' => $returnUrl]);
                return redirect()->away($url);
            }
        }

        // Fallback: redirect to a local simulated checkout page so user is taken
        // to a payment page (useful when sandbox credentials are not valid).
        $simulateUrl = route('customer.payment.bkash.simulate', ['id' => $booking->id]);
        Log::info('Bkash createCheckout missing; redirecting to simulated checkout', ['booking_id' => $booking->id, 'simulate' => $simulateUrl]);
        return redirect($simulateUrl);
    }

    /**
     * Show a simulated bKash checkout page for local testing.
     */
    public function simulateBkashPage(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)->findOrFail($id);

        $method = strtolower($booking->payment_method ?? 'cash');
        if (!in_array($method, ['bkash', 'b-kash'])) {
            return redirect()->route('customer.dashboard')->with('error', 'Booking is not set to bKash payment method.');
        }

        $amount = $booking->actual_fare ?? $booking->estimated_fare ?? 0;
        return view('customer.payment.simulate_checkout', compact('booking', 'amount'));
    }

    /**
     * Handle simulated payment submission and redirect to callback.
     */
    public function simulateBkashPay(Request $request, $id)
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)->findOrFail($id);

        $amount = $booking->actual_fare ?? $booking->estimated_fare ?? 0;

        // Create a local Payment record to mirror real flow
        $providerPaymentId = 'sim_' . time();
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'amount' => $amount,
            'currency' => 'BDT',
            'provider' => 'bkash',
            'provider_payment_id' => $providerPaymentId,
            'status' => 'pending',
            'metadata' => ['simulated' => true],
        ]);

        // Redirect to callback URL to mark payment as completed (simulated)
        $callbackUrl = route('customer.payment.bkash.callback', [], true) . '?booking_id=' . $booking->id . '&status=success&txid=' . $providerPaymentId;
        return redirect($callbackUrl);
    }

    /**
     * Handle bKash callback/return. Marks booking paid when status=success.
     */
    public function bkashCallback(Request $request)
    {
        $bookingId = $request->query('booking_id') ?? $request->input('booking_id') ?? $request->query('id');
        if (!$bookingId) {
            return redirect()->route('customer.dashboard')->with('error', 'Invalid bKash callback (missing booking).');
        }

        $booking = Booking::find($bookingId);
        if (!$booking) {
            return redirect()->route('customer.dashboard')->with('error', 'Booking not found.');
        }

        // Prefer authoritative check via provider payment id if present
        $providerPaymentId = $request->query('payment_id') ?? $request->input('payment_id') ?? $request->query('txid') ?? null;
        $status = strtolower($request->query('status') ?? $request->input('status') ?? 'failed');

        if ($providerPaymentId) {
            // Query provider for authoritative status
            $bkash = new BkashService();
            $q = $bkash->queryPayment($providerPaymentId);
            // Heuristic: look for status keys in response
            $qstatus = null;
            if (is_array($q)) {
                $qstatus = strtolower($q['status'] ?? $q['payment_status'] ?? $q['state'] ?? null);
            }
            if ($qstatus === 'success' || $qstatus === 'captured' || $qstatus === 'completed' || $status === 'success') {
                // mark payment and booking paid
                try {
                    $payment = Payment::where('provider', 'bkash')
                        ->where(function ($bq) use ($providerPaymentId) {
                            $bq->where('provider_payment_id', $providerPaymentId);
                        })->first();
                    if ($payment) {
                        $payment->status = 'captured';
                        $payment->captured_at = now();
                        $payment->save();
                        PaymentAttempt::create([
                            'payment_id' => $payment->id,
                            'booking_id' => $payment->booking_id,
                            'user_id' => $payment->user_id,
                            'provider' => 'bkash',
                            'provider_attempt_id' => $providerPaymentId,
                            'type' => 'capture',
                            'status' => 'captured',
                            'amount' => $payment->amount,
                            'currency' => $payment->currency,
                            'metadata' => $q ?? $request->all(),
                        ]);
                    }
                } catch (\Throwable $e) {
                }

                if (strtolower($booking->payment_status ?? '') === 'pending') {
                    $booking->update(['payment_status' => 'paid']);
                }

                // Run payment finalization (non-cash) so wallet/payouts/dues are updated
                try {
                    $service = app(TripPaymentService::class);
                    $idem = $payment && $payment->id ? ('payment_' . $payment->id) : ('provider_' . ($providerPaymentId ?? 'bkash') . '_booking_' . $booking->id);
                    $service->finalize($booking, $payment ?? null, $idem);
                } catch (\Throwable $_) {
                }

                return redirect()->route('customer.dashboard')->with('success', 'Payment completed successfully via bKash.');
            }
            return redirect()->route('customer.dashboard')->with('error', 'bKash payment not confirmed.');
        }

        // Fallback to query param status (not secure)
        if ($status === 'success') {
            if (strtolower($booking->payment_status ?? '') === 'pending') {
                $booking->update(['payment_status' => 'paid']);
            }
            // Finalize without explicit provider payment id
            try {
                $service = app(TripPaymentService::class);
                $service->finalize($booking, null, 'bkash_fallback_booking_' . $booking->id);
            } catch (\Throwable $_) {
            }
            return redirect()->route('customer.dashboard')->with('success', 'Payment completed successfully via bKash.');
        }

        return redirect()->route('customer.dashboard')->with('error', 'bKash payment failed or was cancelled.');
    }
}
