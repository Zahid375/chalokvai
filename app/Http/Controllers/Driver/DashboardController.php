<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DriverProfile;
use App\Models\DriverDocument;
use App\Models\DriverReference;
use App\Models\User;
use App\Models\DriverCommissionDue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\PenaltySetting;
use App\Models\CancellationReason;
use App\Models\UserPenalty;
use App\Services\DriverOnboardingService;
use App\Services\NewTripRequestService;
use App\Services\PricingService;
use App\Models\BonusRule;
use Carbon\CarbonInterval;
use App\Models\Rating;
use App\Models\UserReferral;
use App\Models\FareSetting;
use App\Services\BonusEvaluator;
use App\Services\WhatsAppService;
use App\Services\OtpService;
use App\Models\Payment;
use App\Services\WalletService;
use App\Services\CommissionCalculator;
use App\Models\PaymentAttempt;
use App\Services\TripPaymentService;
use App\Notifications\DriverAcceptedNotification;
use App\Events\BookingAccepted;
use App\Events\BookingCompleted;

class DashboardController extends Controller
{
    // Middleware is applied in routes, not here

    /**
     * Driver dashboard home page.
     */
    public function index(DriverOnboardingService $onboarding, NewTripRequestService $newTripRequestService)
    {
        $driver = Auth::user();
        $profile = $driver->driverProfile;

        // Create profile if doesn't exist
        if (!$profile) {
            $profile = DriverProfile::create(['user_id' => $driver->id]);
        }

        // Compute onboarding / registration completeness across the three driver flows
        $onboardingStatus = $onboarding->buildStatus($driver);

        // Get driver stats
        $totalTrips = Booking::where('driver_id', $driver->id)->where('booking_status', 'completed')->count();
        $todaysEarnings = Booking::where('driver_id', $driver->id)
            ->where('booking_status', 'completed')
            ->whereDate('created_at', today())
            ->sum('actual_fare');

        // Get active trip
        // Treat completed trips with pending payment as still "active" until payment is settled
        $activeTrip = Booking::where('driver_id', $driver->id)
            ->where(function ($q) {
                $q->whereIn('booking_status', ['accepted', 'picked_up', 'in_progress'])
                  ->orWhere(function ($q2) {
                      $q2->where('booking_status', 'completed')
                         ->where('payment_status', 'pending');
                  });
            })
            ->orderByDesc('assigned_at')
            ->orderByDesc('created_at')
            ->first();

        // Get pending trip requests only if driver is active
        $tripRequests = collect();
        if (($driver->status ?? 'inactive') === 'active') {
            $tripRequests = $newTripRequestService->forDriver($driver, $profile, 5);
        }

        // Calculate driver's average rating
        $driverRatingsQuery = Rating::where('user_id', $driver->id)
            ->where('role', 'driver');
        $avgRating = $driverRatingsQuery->avg('score');
        $avgRating = $avgRating ? round($avgRating, 2) : null;
        $ratingsCount = $driverRatingsQuery->count();

        // Driver referrals (per-driver) - recent first, paginated
        try {
            $referrals = UserReferral::where('user_id', $driver->id)
                ->orderBy('created_at', 'desc')
                ->paginate(12);
        } catch (\Throwable $e) {
            // If model/table doesn't exist yet, provide empty LengthAwarePaginator-like object
            // so the view's pagination checks won't fail. Use a simple collection as fallback.
            $referrals = collect([]);
        }

        // Ensure $referrals variable is always defined for the view to avoid compact() warnings
        if (!isset($referrals)) {
            $referrals = collect([]);
        }

        $cancellationReasons = CancellationReason::active()->ofType('driver')->get();

        return view('driver.home', compact(
            'driver',
            'profile',
            'totalTrips',
            'todaysEarnings',
            'activeTrip',
            'tripRequests',
            'avgRating',
            'ratingsCount',
            'onboardingStatus',
            'cancellationReasons'
        ));
    }

    /**
     * Driver trips page
     */
    public function trips()
    {
        $driver = Auth::user();
        
        $completedTrips = Booking::where('driver_id', $driver->id)
            ->where('booking_status', 'completed')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $upcomingTrips = Booking::where('driver_id', $driver->id)
            ->whereIn('booking_status', ['accepted', 'picked_up'])
            ->orderByDesc('assigned_at')
            ->orderByDesc('created_at')
            ->get();

        return view('driver.trips', compact('completedTrips', 'upcomingTrips'));
    }

    /**
     * Driver trip details page (placeholder)
     */
    public function tripDetails($bookingId)
    {
        $driver = Auth::user();
        // Limit visibility to trips belonging to this driver
        $booking = Booking::where('id', $bookingId)
            ->where('driver_id', $driver->id)
            ->firstOrFail();

        return view('driver.trip_details', compact('booking'));
    }

    /**
     * Mark payment as completed (paid) for a cash trip.
     */
    public function completePayment(Request $request, $bookingId)
    {
        $driver = Auth::user();
        $booking = Booking::where('id', $bookingId)
            ->where('driver_id', $driver->id)
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
        }

        // Only allow when booking is completed, payment pending, and payment method is cash
        if (($booking->booking_status !== 'completed') || (($booking->payment_status ?? 'pending') !== 'pending')) {
            return response()->json(['success' => false, 'message' => 'Payment update not allowed for this booking'], 422);
        }
        if (($booking->payment_method ?? 'cash') !== 'cash') {
            return response()->json(['success' => false, 'message' => 'Only cash payments can be completed by driver'], 422);
        }

        // Verification PIN check for payment completion removed as per requirements


        // Mark paid
        $booking->payment_status = 'paid';
        $booking->save();

        // Run payment finalization via service (cash path)
        try {
            $service = app(TripPaymentService::class);
            $idem = 'booking_' . $booking->id . '_' . optional($booking->completed_at)->timestamp;
            $service->finalize($booking, null, $idem);
        } catch (\Throwable $e) {}

        return response()->json(['success' => true, 'message' => 'Payment marked as completed']);
    }

    /**
     * Driver earnings page
     */
    public function earnings(Request $request)
    {
        $driver = Auth::user();
        $period = $request->get('period', 'today');

        // Calculate date ranges (use day boundaries to make end date inclusive)
        $today = Carbon::today();
        $startDate = $today->copy()->startOfDay();
        $endDate = $today->copy()->endOfDay();

        switch ($period) {
            case 'week':
                $startDate = $today->copy()->startOfWeek()->startOfDay();
                $endDate = $today->copy()->endOfWeek()->endOfDay();
                break;
            case 'month':
                $startDate = $today->copy()->startOfMonth()->startOfDay();
                $endDate = $today->copy()->endOfMonth()->endOfDay();
                break;
            case 'custom':
                $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date'))->startOfDay() : $today->copy()->startOfDay();
                $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date'))->endOfDay() : $today->copy()->endOfDay();
                break;
        }

        // Get earnings data. Use completed_at for filtering (more accurate for earnings)
        // and use actual_fare when present or fall back to estimated_fare.
        $earnings = Booking::where('driver_id', $driver->id)
            ->where('booking_status', 'completed')
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->selectRaw('SUM(COALESCE(actual_fare, estimated_fare, 0)) as total_earnings, COUNT(*) as total_trips, AVG(COALESCE(actual_fare, estimated_fare, 0)) as avg_per_trip')
            ->first();

        $totalEarnings = $earnings->total_earnings ?? 0;
        $totalTrips = $earnings->total_trips ?? 0;
        $avgPerTrip = $earnings->avg_per_trip ?? 0;

        // Recent transactions from bookings (for route/preview) - kept for compatibility
        $recentTransactions = Booking::where('driver_id', $driver->id)
            ->where('booking_status', 'completed')
            ->orderByDesc('completed_at')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Wallet materialized state
        $wallet = DB::table('driver_wallets')->where('driver_id', $driver->id)->first();
        $walletBalance = $wallet->balance ?? 0;
        $reservedBalance = $wallet->reserved_balance ?? 0;

        // Transaction history (ledger) - paginate for UI
        $ledgerTransactionsRaw = DB::table('driver_wallet_transactions')
            ->where('driver_id', $driver->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        // Decode meta for display
        $ledgerTransactions = $ledgerTransactionsRaw->through(function ($tx) {
            if (!empty($tx->meta) && is_string($tx->meta)) {
                $decoded = json_decode($tx->meta, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $tx->meta = $decoded;
                }
            }
            // map common keys to display fields
            $tx->booking_id = $tx->booking_id ?? ($tx->meta['booking_id'] ?? null);
            $tx->due_id = $tx->meta['due_id'] ?? null;
            $tx->gateway_ref = $tx->meta['provider_attempt_id'] ?? ($tx->meta['gateway_ref'] ?? null);
            return $tx;
        });

        // Compute total actual fares for the period (prefer actual_fare, fallback to estimated_fare)
        $totalActualFares = Booking::where('driver_id', $driver->id)
            ->where('booking_status', 'completed')
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->selectRaw('SUM(COALESCE(actual_fare, estimated_fare, 0)) as sum_actual')
            ->value('sum_actual');

        $totalActualFares = floatval($totalActualFares ?? 0);

        // Compute platform commission for the same period
        $fareSetting = FareSetting::current();
        $commissionType = $fareSetting->platform_commission_type ?? 'percent';
        $commissionValue = floatval($fareSetting->platform_commission_value ?? 0);

        if ($commissionType === 'percent') {
            $totalPlatformCommission = ($commissionValue / 100.0) * $totalActualFares;
        } else {
            // Flat commission: treat commissionValue as per-trip flat? historically treated as a fixed total amount.
            // We'll conservatively treat it as per-trip flat multiplied by number of trips in the period.
            $numTripsInPeriod = Booking::where('driver_id', $driver->id)
                ->where('booking_status', 'completed')
                ->whereBetween('completed_at', [$startDate, $endDate])
                ->count();
            $totalPlatformCommission = $commissionValue * $numTripsInPeriod;
        }

        // Compute net earning for the driver after platform commission
        $yourEarning = round(floatval($totalActualFares) - floatval($totalPlatformCommission), 2);

        // Compute amount credited to wallet for cash bookings (driver collected cash)
        $cashCredited = DB::table('driver_wallet_transactions as t')
            ->join('bookings as b', 't.booking_id', '=', 'b.id')
            ->where('t.driver_id', $driver->id)
            ->where('t.type', 'ride_earning')
            ->where('t.direction', 'credit')
            ->where('b.payment_method', 'cash')
            ->sum('t.amount');

        $cashCredited = floatval($cashCredited ?? 0);

        // Compute total fare amount for cash bookings (physical cash taken by driver)
        $cashFareSum = Booking::where('driver_id', $driver->id)
            ->where('booking_status', 'completed')
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->where('payment_method', 'cash')
            ->sum(DB::raw('COALESCE(actual_fare, estimated_fare, 0)'));
        $cashFareSum = floatval($cashFareSum ?? 0);

        // Compute available balance as driver's net earnings after commission minus cash already taken
        // Use controller-computed $yourEarning (totalActualFares - totalPlatformCommission)
        $availableBalance = round(floatval($yourEarning) - floatval($cashFareSum), 2);

        // Total outstanding due across all time: sum of remaining on open/partially_settled dues
        $totalOutstandingDue = DriverCommissionDue::where('driver_id', $driver->id)
            ->whereIn('status', ['open', 'partially_settled'])
            ->sum('remaining');
        $totalOutstandingDue = floatval($totalOutstandingDue ?? 0);

        // Controller-provided display values for outstanding due card (view should only display)
        // Display negative amount when there's an outstanding due (drivers owe the platform)
        $outstandingDisplay = $totalOutstandingDue > 0 ? -1 * abs($totalOutstandingDue) : 0;
        $outstandingColor = $outstandingDisplay < 0 ? '#e53e3e' : '#111';

        // === Next payout calculation (controller-only, accurate) ===
        // Definition: nextPayout = (yourEarning - totalOutstandingDue) - cashFareSum
        // - yourEarning is totalActualFares - totalPlatformCommission (controller computed above)
        // - totalOutstandingDue is the remaining platform dues the driver owes (controller computed above)
        // - cashFareSum is the sum of fares for cash bookings that driver already collected physically
        $nextPayout = round((floatval($yourEarning) - floatval($totalOutstandingDue)) - floatval($cashFareSum), 2);

        // Next payout cannot be negative for display; if negative show 0 (driver owes platform more than payout)
        $nextPayoutDisplay = $nextPayout > 0 ? $nextPayout : 0.0;

        // Determine minimum withdraw amount. Prefer controller-supplied value if present.
        $minWithdraw = null;
        if (isset($minCashWithdrawal)) {
            $minWithdraw = $minCashWithdrawal;
        } else {
            try {
                $minWithdraw = DB::table('wallet_settings')->value('min_cash_withdrawal');
            } catch (\Throwable $_) {
                $minWithdraw = 0;
            }
        }
        $minWithdraw = $minWithdraw !== null ? (float) $minWithdraw : 0.0;

        // Withdraw button enabled only when the materialized wallet balance meets the min withdraw
        $canWithdraw = ($walletBalance > 0) && ($walletBalance >= $minWithdraw);

        // CTA styling flags (based on wallet balance availability)
        $payoutBg = $canWithdraw ? 'linear-gradient(135deg,#667eea,#764ba2)' : 'linear-gradient(135deg,#e2e8f0,#cbd5e1)';
        $payoutColor = $canWithdraw ? '#fff' : '#6b7280';

        // Use BonusEvaluator service to compute bonuses for driver
        $evaluator = new BonusEvaluator();
        $bonuses = $evaluator->evaluateForDriver($driver);

    return view('driver.earnings', compact('totalEarnings', 'totalTrips', 'avgPerTrip', 'recentTransactions', 'period', 'yourEarning', 'walletBalance', 'reservedBalance', 'ledgerTransactions', 'availableBalance', 'cashCredited', 'cashFareSum', 'totalOutstandingDue', 'totalActualFares', 'totalPlatformCommission', 'outstandingDisplay', 'outstandingColor', 'minWithdraw', 'canWithdraw', 'payoutBg', 'payoutColor', 'bonuses'));
    }

    /**
     * Driver profile page
     */
    public function profile()
    {
        $driver = Auth::user();
        $profile = $driver->driverProfile;

        // Create profile if doesn't exist
        if (!$profile) {
            $profile = DriverProfile::create(['user_id' => $driver->id]);
        }

        $references = $driver->driverReferences()->orderBy('reference_number')->get();

        // Build documents view model from DriverDocument as single source of truth
        $docTypes = ['license', 'nid', 'address'];
        $documents = [];
        foreach ($docTypes as $t) {
            $doc = DriverDocument::where('driver_id', $driver->id)
                ->where('type', $t)
                ->latest()
                ->first();
            $documents[$t] = $doc;
        }

        // Map admin statuses to driver-facing ones (approved => verified)
        $mapStatus = function ($status) {
            if ($status === 'approved') return 'verified';
            if ($status === 'rejected') return 'rejected';
            if ($status === 'pending') return 'pending';
            return 'pending'; // default when not uploaded
        };

        $documentStatus = [
            'license' => $mapStatus(optional($documents['license'])->status),
            'nid' => $mapStatus(optional($documents['nid'])->status),
            'address' => $mapStatus(optional($documents['address'])->status),
        ];

        // Overall verification if all three are approved
        $isVerified = (
            (optional($documents['license'])->status === 'approved') &&
            (optional($documents['nid'])->status === 'approved') &&
            (optional($documents['address'])->status === 'approved')
        );

        // Calculate driver's average rating and count
        $driverRatingsQuery = Rating::where('user_id', $driver->id)
            ->where('role', 'driver');
        $avgRating = $driverRatingsQuery->avg('score');
        $avgRating = $avgRating ? round($avgRating, 2) : null;
        $ratingsCount = $driverRatingsQuery->count();

        // Driver referrals (per-driver) - recent first, paginated
        try {
            $referrals = UserReferral::where('user_id', $driver->id)
                ->orderBy('created_at', 'desc')
                ->paginate(12);
        } catch (\Throwable $e) {
            $referrals = collect([]);
        }

        $cancellationReasons = CancellationReason::active()->ofType('driver')->get();

        if (!isset($referrals)) {
            $referrals = collect([]);
        }

    return view('driver.profile', compact('driver', 'profile', 'references', 'documents', 'documentStatus', 'isVerified', 'avgRating', 'ratingsCount', 'referrals', 'cancellationReasons'));
    }

    /**
     * Update driver profile
     */
    public function updateProfile(Request $request)
    {
        $driver = Auth::user();
        $profile = $driver->driverProfile;

        $validatedData = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'years_of_experience' => 'nullable|integer|min:0|max:50',
            'preferred_city' => 'nullable|string|max:255',
            'push_notifications' => 'nullable|boolean',
            'email_notifications' => 'nullable|boolean',
            'sms_opt_out' => 'nullable|boolean',
            'whatsapp_opt_out' => 'nullable|boolean',
            'location_sharing' => 'nullable|boolean',
            'language_preference' => 'nullable|string|max:10',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
            'ifsc_code' => 'nullable|string|max:255',
            'account_holder_name' => 'nullable|string|max:255',
            'upi_id' => 'nullable|string|max:255',
            'pan_number' => 'nullable|string|max:255',
        ]);

        // Update user info
        if (isset($validatedData['name'])) {
            $driver->update(['name' => $validatedData['name']]);
        }
        if (isset($validatedData['email'])) {
            $driver->update(['email' => $validatedData['email']]);
        }

        // Update profile - only update fields that were provided
        unset($validatedData['name'], $validatedData['email']);
        
        // Filter out null values to only update provided fields
        $profileData = array_filter($validatedData, function($value) {
            return $value !== null;
        });
        
        if (!empty($profileData)) {
            $profile->update($profileData);
        }

        return response()->json(['success' => true, 'message' => 'Profile updated successfully']);
    }

    /**
     * Store a push subscription/token for the authenticated driver.
     * Accepts a plain token string or a JSON subscription object.
     */
    public function storePushSubscription(Request $request)
    {
        $driver = Auth::user();
        // Accept either legacy 'token' or new composite fields
        $request->validate([
            'token' => 'nullable|string',
            'platform' => 'nullable|string|max:64',
            'firebase_token' => 'nullable|string',
            'push_subscription' => 'nullable', // could be JSON object or string
        ]);

        // Log incoming payload for diagnostics
        try {
            Log::info('Driver.storePushSubscription payload', ['user_id' => $driver->id, 'payload' => $request->all()]);
        } catch (\Throwable $__) {}

        $stored = ['firebase' => null, 'webpush' => null];

        // 1) Handle firebase token if provided
        if ($request->filled('firebase_token')) {
            $firebaseToken = trim($request->input('firebase_token'));
            $hash = hash('sha256', $firebaseToken);
            try {
                \App\Models\PushToken::updateOrCreate(
                    ['token_hash' => $hash],
                    [
                        'user_id' => $driver->id,
                        'token' => $firebaseToken,
                        'token_hash' => $hash,
                        'platform' => 'web-firebase',
                        'is_active' => true,
                        'last_seen_at' => now(),
                    ]
                );
                $stored['firebase'] = ['token_hash' => $hash, 'platform' => 'web-firebase'];
            } catch (\Throwable $e) {
                Log::error('Failed to store firebase push token: ' . $e->getMessage());
            }
        }

        // 2) Handle Push API subscription if provided
        if ($request->filled('push_subscription')) {
            $sub = $request->input('push_subscription');
            if (!is_string($sub)) {
                $sub = json_encode($sub);
            }
            // Use endpoint hash for uniqueness when possible
            $parsed = json_decode($sub, true);
            $endpoint = $parsed['endpoint'] ?? $sub;
            $hash = hash('sha256', $endpoint);
            try {
                \App\Models\PushToken::updateOrCreate(
                    ['token_hash' => $hash],
                    [
                        'user_id' => $driver->id,
                        'token' => $sub,
                        'token_hash' => $hash,
                        'platform' => 'web-push',
                        'is_active' => true,
                        'last_seen_at' => now(),
                    ]
                );
                $stored['webpush'] = ['token_hash' => $hash, 'platform' => 'web-push'];
            } catch (\Throwable $e) {
                Log::error('Failed to store push subscription: ' . $e->getMessage());
            }
        }

        // 3) Legacy single-token path (kept for backward compatibility)
        if ($request->filled('token') && !$request->filled('firebase_token') && !$request->filled('push_subscription')) {
            $token = trim($request->input('token'));
            $platform = $request->input('platform') ?? 'web';
            $hash = hash('sha256', $token);
            try {
                \App\Models\PushToken::updateOrCreate(
                    ['token_hash' => $hash],
                    [
                        'user_id' => $driver->id,
                        'token' => $token,
                        'token_hash' => $hash,
                        'platform' => $platform,
                        'is_active' => true,
                        'last_seen_at' => now(),
                    ]
                );
                $stored['legacy'] = ['token_hash' => $hash, 'platform' => $platform];
            } catch (\Throwable $e) {
                Log::error('Failed to store push token (legacy): ' . $e->getMessage());
            }
        }

        return response()->json(['success' => true, 'message' => 'Device registered for push notifications', 'stored' => $stored]);
    }

    /**
     * Remove/deactivate a push subscription for the authenticated driver.
     */
    public function removePushSubscription(Request $request)
    {
        $driver = Auth::user();
        $request->validate([
            'token' => 'required|string',
        ]);
        $token = trim($request->input('token'));
        $hashesToTry = [];
        // direct token hash
        $hashesToTry[] = hash('sha256', $token);
        // if token is JSON, try endpoint hash
        $parsed = json_decode($token, true);
        if (is_array($parsed) && !empty($parsed['endpoint'])) {
            $hashesToTry[] = hash('sha256', $parsed['endpoint']);
        }

        try {
            $pt = \App\Models\PushToken::whereIn('token_hash', $hashesToTry)->where('user_id', $driver->id)->first();
            if ($pt) {
                $pt->update(['is_active' => false]);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to deactivate push token: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to remove device'], 500);
        }

        return response()->json(['success' => true, 'message' => 'Device removed from push notifications']);
    }

    /**
     * Update authentication preferences
     */
    public function updateAuthPreferences(Request $request)
    {
        $driver = Auth::user();
        $profile = $driver->driverProfile;

        $validatedData = $request->validate([
            'otp_login_enabled' => 'required|boolean',
            'password_login_enabled' => 'boolean',
        ]);

        // Validate that at least one login method is enabled or password is set
        if (!$validatedData['otp_login_enabled'] && !$validatedData['password_login_enabled']) {
            if (empty($driver->password)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'You must set a password before disabling OTP login.'
                ], 422);
            }
            $validatedData['password_login_enabled'] = true;
        }

        $profile->update($validatedData);

        return response()->json([
            'success' => true, 
            'message' => 'Authentication preferences updated successfully'
        ]);
    }

    /**
     * Set or update password
     */
    public function setPassword(Request $request)
    {
        /** @var User $driver */
        $driver = Auth::user();
        $profile = $driver->driverProfile;

        $validatedData = $request->validate([
            'current_password' => 'nullable|string|min:8',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Check current password if user already has one
        if (!empty($driver->password)) {
            if (empty($validatedData['current_password'])) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Current password is required.'
                ], 422);
            }

            if (!Hash::check($validatedData['current_password'], $driver->password)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Current password is incorrect.'
                ], 422);
            }
        }

        // Update password
        $driver->update(['password' => Hash::make($validatedData['password'])]);
        
        // Update profile to indicate password is set
        $profile->update([
            'password_login_enabled' => true,
            'password_set_at' => now(),
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Password set successfully'
        ]);
    }

    /**
     * Toggle driver online/offline status
     */
    public function toggleOnlineStatus(DriverOnboardingService $onboarding)
    {
        $driver = Auth::user();
        $profile = $driver->driverProfile;

        if (!$profile) {
            $profile = DriverProfile::create(['user_id' => $driver->id]);
        }

        // Determine the desired new status before actually toggling
        $newOnlineStatus = ! (bool) $profile->online_status;

        // When going online, enforce that all required onboarding steps are complete
        if ($newOnlineStatus) {
            $onboardingStatus = $onboarding->buildStatus($driver);
            if (! $onboardingStatus['is_complete']) {
                return response()->json([
                    'success' => false,
                    'online_status' => (bool) $profile->online_status,
                    'message' => 'Please complete your registration details before going online.',
                    'missing_sections' => array_values($onboardingStatus['sections']),
                ], 422);
            }
        }

        $profile->update(['online_status' => $newOnlineStatus]);

        return response()->json([
            'success' => true,
            'online_status' => (bool) $profile->online_status,
            'message' => $profile->online_status ? 'You are now online' : 'You are now offline'
        ]);
    }


    /**
     * Upload document
     */
    public function uploadDocument(Request $request)
    {
        // Allow profile_picture as a special document type handled separately
        $request->validate([
            'document_type' => 'required|in:drivers_license,drivers_nid,drivers_proof_of_address,profile_picture',
            'document' => 'required|file|max:4096',
        ]);

        // If profile picture, enforce image-only rule
        if ($request->document_type === 'profile_picture') {
            $request->validate([
                'document' => 'required|image|mimes:jpeg,png,jpg|dimensions:min_width=200,min_height=200|max:4096',
            ]);
        }

        $driver = Auth::user();

        // Special-case: profile picture should be stored directly on the profile
        if ($request->document_type === 'profile_picture') {
            try {
                $file = $request->file('document');

                $driver = Auth::user();
                $profile = $driver->driverProfile;
                if (!$profile) {
                    $profile = DriverProfile::create(['user_id' => $driver->id]);
                }

                // Delete existing profile picture if present
                if ($profile->profile_picture && Storage::disk('public')->exists($profile->profile_picture)) {
                    try {
                        Storage::disk('public')->delete($profile->profile_picture);
                    } catch (\Throwable $e) {
                        Log::warning('Failed to delete old profile picture: ' . $e->getMessage());
                    }
                }

                $filename = time() . '_profile.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('driver-profiles', $driver->id . '/' . $filename, 'public');

                if (!$path) {
                    throw new \Exception('Failed to save profile picture to disk.');
                }

                // Save path on driver_profiles table
                $profile->update(['profile_picture' => $path]);

                /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
                $disk = Storage::disk('public');

                return response()->json([
                    'success' => true,
                    'message' => 'Profile picture uploaded',
                    'url' => $disk->url($path),
                ]);
            } catch (\Throwable $e) {
                Log::error('Profile picture upload failed: ' . $e->getMessage(), [
                    'driver_id' => $driver->id,
                    'trace' => $e->getTraceAsString()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Upload failed: ' . $e->getMessage()
                ], 500);
            }
        }

        try {
            // Map profile document keys to DriverDocument.type values used by admin views
            $typeMap = [
                'drivers_license' => 'license',
                'drivers_nid' => 'nid',
                'drivers_proof_of_address' => 'address',
            ];
            $docType = $typeMap[$request->document_type] ?? null;
            if (!$docType) {
                return response()->json(['success' => false, 'message' => 'Invalid document type'], 422);
            }

            // Replace existing document of same type for this driver (delete old file)
            $existing = DriverDocument::where('driver_id', $driver->id)
                ->where('type', $docType)
                ->first();
            if ($existing && $existing->file_path && Storage::disk('public')->exists($existing->file_path)) {
                try {
                    Storage::disk('public')->delete($existing->file_path);
                } catch (\Throwable $e) {
                    Log::warning('Failed to delete old document: ' . $e->getMessage());
                }
                $existing->delete();
            }

            // Store new file on public disk, consistent with admin uploads
            $file = $request->file('document');
            $filename = time() . '_' . $docType . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('driver-documents', $driver->id . '/' . $filename, 'public');

            if (!$path) {
                throw new \Exception('Failed to save file to disk.');
            }

            // Create DriverDocument as pending
            $document = DriverDocument::create([
                'driver_id' => $driver->id,
                'type' => $docType,
                'file_path' => $path,
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document uploaded successfully and is under review',
                'document' => $document,
            ]);
        } catch (\Throwable $e) {
            Log::error('Document upload failed: ' . $e->getMessage(), [
                'driver_id' => $driver->id,
                'doc_type' => $request->document_type,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Accept trip request
     */
    public function acceptTrip(Request $request, $bookingId)
    {
        $driver = Auth::user();
        $booking = Booking::findOrFail($bookingId);

        // Inactive drivers cannot accept trips
        if (($driver->status ?? 'inactive') !== 'active') {
            return response()->json(['success' => false, 'message' => 'Your account is not active. Contact with the authority.']);
        }

        // Check if booking is still available
        // Check if driver is online
        $profile = $driver->driverProfile;
        if (!$profile || !$profile->online_status) {
            return response()->json(['success' => false, 'message' => 'You must be online to accept trips']);
        }

        // Perform an atomic conditional update: only succeed if booking is still pending and unassigned
        $updated = DB::table('bookings')
            ->where('id', $bookingId)
            ->where('booking_status', 'pending')
            ->whereNull('driver_id')
            ->update([
                'driver_id' => $driver->id,
                'booking_status' => 'accepted',
                'assigned_at' => now(),
                'updated_at' => now(),
            ]);

        if ($updated === 1) {
            // Reload booking to reflect new state
            $booking = Booking::find($bookingId);

            // Dual-write: booking_events
            try {
                DB::table('booking_events')->insert([
                    'booking_id' => $booking->id,
                    'actor_type' => 'driver',
                    'actor_id' => $driver->id,
                    'event_type' => 'accepted',
                    'data' => json_encode(['message' => 'Driver accepted trip']),
                    'created_at' => now(),
                ]);
            } catch (\Throwable $e) {}

            // Notify the customer that a driver has accepted (email + database notification)
            try {
                if ($booking->user_id) {
                    $customer = User::find($booking->user_id);
                    if ($customer) {
                        $customer->notify(new DriverAcceptedNotification($booking, $driver->name ?? 'Driver'));

                        // Send WhatsApp message with PDF summary
                        try {
                            $whatsAppService = app(WhatsAppService::class);
                            $driverName = $driver->name ?? 'Driver';
                            $message = "Hello {$customer->name}, your trip request has been accepted by driver {$driverName}. You can view the driver profile summary attached below.";
                            
                            // Generate public PDF URL with secure token
                            $token = hash_hmac('sha256', (string)$driver->id, config('app.key'));
                            $pdfUrl = route('public.driver.summary', ['id' => $driver->id, 'token' => $token]);
                            
                            $whatsAppService->sendWhatsApp($customer->phone, $message, $pdfUrl);
                        } catch (\Throwable $__wa) {
                            Log::error('WhatsApp Accept Trip Alert Failed: ' . $__wa->getMessage());
                        }
                    }
                }
            } catch (\Throwable $e) {}

            // Broadcast a real-time event for frontends subscribed to booking updates
            try {
                event(new BookingAccepted($booking, $driver));
            } catch (\Throwable $__b) {}

            return response()->json(['success' => true, 'message' => 'Trip accepted successfully']);
        }

        // Another driver accepted first or booking is no longer available
        return response()->json(['success' => false, 'message' => 'Trip is no longer available'], 409);
    }

    /**
     * Update trip status
     */
    public function updateTripStatus(Request $request, $bookingId)
    {
        $request->validate([
            'status' => 'required|in:picked_up,in_progress,completed'
        ]);

        $driver = Auth::user();
        $booking = Booking::where('id', $bookingId)
            ->where('driver_id', $driver->id)
            ->firstOrFail();

        // Verification Logic
        if ($request->status === 'in_progress') {
            if (empty($request->verification_pin) || (string)$request->verification_pin !== (string)$booking->pickup_pin) {
                return response()->json(['success' => false, 'message' => 'Invalid Verification PIN. Please ask the customer for the Start PIN.'], 422);
            }
        }

        $updates = ['booking_status' => $request->status];
        if ($request->status === 'picked_up') {
            $updates['picked_up_at'] = now();
            // Generate Start PIN for transitioning to 'in_progress' later
            $updates['pickup_pin'] = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        }
        if ($request->status === 'in_progress') {
            $updates['in_progress_at'] = now();
            // Completion PIN generation removed as per requirements
        }

        if ($request->status === 'completed') {
            // Store the drop time and compute actual fare
            $dropTime = now();
            $updates['completed_at'] = $dropTime;

            // Compute actual fare on trip completion when not present.
            // Important: compute for cash bookings as well (no payment-method gating)
            if (empty($booking->actual_fare)) {
                $pricing = app(PricingService::class);
                $actual = $pricing->computeActual($booking, $dropTime);
                $updates['actual_fare'] = $actual;
                if (empty($booking->currency)) {
                    $updates['currency'] = config('app.currency', 'BDT');
                }
            }
        }
        $booking->update($updates);

        // Dual-write: booking_events timeline
        try {
            DB::table('booking_events')->insert([
                'booking_id' => $booking->id,
                'actor_type' => 'driver',
                'actor_id' => $driver->id,
                'event_type' => $request->status,
                'data' => json_encode(null),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {}

        // On completion only record fare finalization event; payment/commission/settlement now handled on pay actions
        if ($request->status === 'completed' && ($booking->actual_fare ?? $updates['actual_fare'] ?? null)) {
            $fareAmount = $booking->actual_fare ?? ($updates['actual_fare'] ?? 0);
            try {
                DB::table('booking_events')->insert([
                    'booking_id' => $booking->id,
                    'actor_type' => 'driver',
                    'actor_id' => $driver->id,
                    'event_type' => 'fare_finalized',
                    'data' => json_encode([
                        'actual_fare' => $fareAmount,
                        'drop_time' => $booking->completed_at,
                    ]),
                    'created_at' => now(),
                ]);
            } catch (\Throwable $e) {}
        }

        // Bonus updates moved to payment-finalization actions

        return response()->json(['success' => true, 'message' => 'Trip status updated successfully']);
    }

    /**
     * Add or update driver reference
     */
    public function updateReference(Request $request, $referenceNumber)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'relation' => 'required|string|max:255',
            'contact_number' => 'required|string|max:255',
        ]);

        $driver = Auth::user();

        DriverReference::updateOrCreate(
            ['driver_id' => $driver->id, 'reference_number' => $referenceNumber],
            [
                'name' => $request->name,
                'relation' => $request->relation,
                'contact_number' => $request->contact_number,
                'status' => 'pending'
            ]
        );

        return response()->json(['success' => true, 'message' => 'Reference updated successfully']);
    }

    /**
     * Get real-time data for dashboard
     */
    public function getDashboardData()
    {
        $driver = Auth::user();
        $profile = $driver->driverProfile;

        if (!$profile) {
            $profile = DriverProfile::create(['user_id' => $driver->id]);
        }

        // Get pending trip requests if driver is online and active
        $tripRequests = [];
        if ($profile->online_status && ($driver->status ?? 'inactive') === 'active') {
            $tripRequests = app(NewTripRequestService::class)
                ->forDriver($driver, $profile, 5);
        }

        // Get active trip
        $activeTrip = Booking::where('driver_id', $driver->id)
            ->whereIn('booking_status', ['accepted', 'picked_up', 'in_progress'])
            ->orderByDesc('assigned_at')
            ->orderByDesc('created_at')
            ->first();

        return response()->json([
            'online_status' => $profile->online_status,
            'trip_requests' => $tripRequests,
            'active_trip' => $activeTrip,
            'today_earnings' => Booking::where('driver_id', $driver->id)
                ->where('booking_status', 'completed')
                ->whereDate('created_at', today())
                ->sum('actual_fare')
        ]);
    }
    public function checkCancellationPenalty($id)
    {
        $driver = Auth::user();
        $booking = Booking::where('id', $id)->where('driver_id', $driver->id)->firstOrFail();
        
        $isFree = true;
        $penaltyAmount = 0;

        $reasonStr = request('reason');
        $applyPenaltyByReason = false;

        if ($reasonStr === 'Others') {
            $applyPenaltyByReason = true;
        } elseif ($reasonStr) {
            $reasonObj = CancellationReason::active()->ofType('driver')->where('reason', $reasonStr)->first();
            if ($reasonObj && $reasonObj->apply_penalty) {
                $applyPenaltyByReason = true;
            }
        }

        if ($applyPenaltyByReason && $booking->pickup_time) {
            $pickupTime = Carbon::parse($booking->pickup_time);
            $diffInMinutes = Carbon::now()->diffInMinutes($pickupTime, false);
            
            \Log::info("Driver Cancellation Check: booking #{$id}, reason: {$reasonStr}, pickup: {$booking->pickup_time}, diff: {$diffInMinutes} mins");

            // If difference is 60 minutes or less
            if ($diffInMinutes <= 60) {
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

    public function cancelBooking(Request $request, $id)
    {
        $driver = Auth::user();
        $booking = Booking::where('id', $id)->where('driver_id', $driver->id)->firstOrFail();
        
        $status = strtolower($booking->booking_status ?? '');
        $cancellableStatuses = ['accepted']; // Drivers can only cancel if accepted but not picked up yet
        
        if (!in_array($status, $cancellableStatuses)) {
            return response()->json([
                'success' => false,
                'message' => 'This booking cannot be cancelled now.'
            ], 422);
        }

        // Apply penalty if conditions met
        $reasonStr = $request->input('cancellation_reason');
        $applyPenaltyByReason = false;

        if ($reasonStr === 'Others') {
            $applyPenaltyByReason = true;
        } elseif ($reasonStr) {
            $reasonObj = CancellationReason::active()->ofType('driver')->where('reason', $reasonStr)->first();
            if ($reasonObj && $reasonObj->apply_penalty) {
                $applyPenaltyByReason = true;
            }
        }

        if ($applyPenaltyByReason && $booking->pickup_time) {
            $pickupTime = Carbon::parse($booking->pickup_time);
            $diffInMinutes = Carbon::now()->diffInMinutes($pickupTime, false);
            
            if ($diffInMinutes <= 60) {
                $penaltySetting = PenaltySetting::where('slug', 'late_cancellation_penalty')->where('is_active', true)->first();
                if ($penaltySetting) {
                    UserPenalty::create([
                        'user_id' => $driver->id,
                        'penalty_setting_id' => $penaltySetting->id,
                        'booking_id' => $booking->id,
                        'amount' => $penaltySetting->amount,
                        'is_paid' => false,
                    ]);
                }
            }
        }

        $booking->update(['booking_status' => 'pending', 'driver_id' => null]); // Move back to pending for other drivers

        // Record event
        try {
            DB::table('booking_events')->insert([
                'booking_id' => $booking->id,
                'actor_type' => 'driver',
                'actor_id' => $driver->id,
                'event_type' => 'cancelled',
                'data' => json_encode([
                    'message' => 'Driver cancelled booking',
                    'reason' => $request->input('cancellation_reason'),
                    'comment' => $request->input('cancellation_comment')
                ]),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {}

        return response()->json(['success' => true, 'message' => 'Booking cancelled successfully.']);
    }
}
