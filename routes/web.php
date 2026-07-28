<?php

use Illuminate\Support\Facades\Route;
// --- Per-role web auth routes (Customer / Driver / Admin) ---
use App\Http\Controllers\Customer\AuthController as CustomerAuth;
use App\Http\Controllers\Driver\AuthController as DriverAuth;
use App\Http\Controllers\Admin\AuthController as AdminAuth;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Auth\ForgotResetController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Driver\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\DriverImportController;
use App\Http\Controllers\DriverDocumentController;
use App\Http\Controllers\Admin\RideHistoryController;
use App\Http\Controllers\Admin\FareSettingsController;
use App\Http\Controllers\Admin\BookingsController;
use App\Http\Controllers\Admin\RatingsController;
use App\Http\Controllers\Admin\BonusMonitoringController;
// Authentication routes (OTP-based)
use App\Http\Controllers\Driver\OtpAuthController;
use App\Http\Controllers\Driver\DashboardController as DriverDashboardController;

Route::get('/booking', function () {
    $settings = \App\Models\FareSetting::current();
    // expose as simple array for JSON
    // Build fare array including hourly_rates for customer page preview
    $hourlyRates = is_array($settings->hourly_rates ?? null) ? $settings->hourly_rates : array_fill(0, 12, $settings->base_hourly ?? 200);
    $fare = [
        'hourly_rates' => $hourlyRates,
        'base' => [
            'hourly' => $settings->base_hourly,
            'daily' => $settings->base_daily,
            'outstation' => $settings->base_outstation,
        ],
        'plusMarkup' => $settings->plus_tier_markup,
        'oneWayDiscount' => $settings->one_way_discount,
        // Outstation specific rates needed by client-side pricing preview
        'outstation_per_day' => $settings->outstation_per_day,
        'outstation_one_way_charge' => $settings->outstation_one_way_charge,
        'outstation_overtime_rate' => $settings->outstation_overtime_rate,
    ];
    // Optionally support editing an existing booking via ?edit={id}
    $editBooking = null;
    try {
        $editId = request()->query('edit') ?? request()->query('booking');
        if ($editId) {
            $b = \App\Models\Booking::find($editId);
            if ($b) {
                // Only allow owner or admins to edit via this shortcut
                $user = \Illuminate\Support\Facades\Auth::user();
                if ($user && ($user->id === $b->user_id || ($user->role ?? null) === 'admin')) {
                    $editBooking = $b;
                }
            }
        }
    } catch (\Throwable $__) {
        $editBooking = null;
    }

    $categories = \App\Models\CarCategory::where('is_active', true)->orderBy('display_order')->get();
    $coupons = \App\Models\Coupon::active()->get();

    return view('welcome', compact('fare', 'editBooking', 'categories', 'coupons'));
});

Route::get('/', function () {
    return view('website.index');
});

// Dev-only diagnostic route to report current auth status (no auth required).
if (env('APP_ENV') !== 'production') {
    Route::get('/__whoami', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        return response()->json([
            'authenticated' => (bool) $user,
            'user_id' => $user?->id,
            'role' => $user?->role,
            'session_cookie' => request()->cookie(config('session.cookie')),
        ]);
    });
}



Route::get('/booking-new', function () {
    return view('booking');
});

// Quick access to driver portal
Route::get('/driver-portal', function () {
    return redirect()->route('driver.login');
});

// Publicly accessible driver summary (for WhatsApp attachments)
Route::get('/public/driver-summary/{id}/{token}', [\App\Http\Controllers\Driver\DriverController::class, 'publicDownloadSummary'])->name('public.driver.summary');

// Fallback login route used by auth middleware when guard isn't specified
// Redirects to the appropriate section based on the intended URL
Route::get('/login', function () {
    $intended = session('url.intended');
    if (is_string($intended)) {
        if (str_contains($intended, '/admin')) {
            return redirect()->route('admin.login');
        }
        if (str_contains($intended, '/driver')) {
            return redirect()->route('driver.login');
        }
        if (str_contains($intended, '/customer')) {
            return redirect()->route('customer.login');
        }
    }
    // Default to driver login
    return redirect()->route('driver.login');
})->name('login');


Route::post('/auth/send-otp', [AuthController::class, 'sendOtp']);
Route::post('/auth/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    // Keep only admin approval endpoint; driver uploads happen via DriverDashboardController::uploadDocument
    Route::post('/driver/docs/{id}/approve', [DriverDocumentController::class, 'approve']);
});



// Customer
Route::prefix('customer')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('register', [CustomerAuth::class, 'showRegister'])->name('customer.register');
        Route::post('register', [CustomerAuth::class, 'register'])->name('customer.register.post');
        Route::get('login', [CustomerAuth::class, 'showLogin'])->name('customer.login');
        Route::post('login', [CustomerAuth::class, 'login'])->name('customer.login.post');
        Route::get('login/google', [CustomerAuth::class, 'redirectToGoogle'])->name('customer.login.google');
        Route::get('login/google/callback', [CustomerAuth::class, 'handleGoogleCallback'])->name('customer.login.google.callback');
    });
    Route::post('logout', [CustomerAuth::class, 'logout'])->name('customer.logout');

    // Dashboard routes
    // Detailed service/location picker (publicly accessible) - defined before auth group to avoid matching booking/{id}
    Route::get('booking/services', [DashboardController::class, 'bookingServices'])->name('customer.booking.services');

    Route::middleware(['auth', 'role:customer'])->group(function () {
        // Dashboard home should render the standalone home page
        Route::get('dashboard', [DashboardController::class, 'homePage'])->name('customer.dashboard');
        // Per-tab dashboard routes (bookings/profile)
        Route::get('dashboard/bookings', [DashboardController::class, 'bookings'])->name('customer.dashboard.bookings');
        Route::get('dashboard/profile', [DashboardController::class, 'profile'])->name('customer.dashboard.profile');
        Route::get('bookings', [DashboardController::class, 'bookings'])->name('customer.bookings');

        // Customer Tickets
        Route::get('support/tickets', [\App\Http\Controllers\Customer\TicketController::class, 'index'])->name('customer.tickets.index');
        Route::get('support', [\App\Http\Controllers\Customer\TicketController::class, 'create'])->name('customer.tickets.create');
        Route::post('support', [\App\Http\Controllers\Customer\TicketController::class, 'store'])->name('customer.tickets.store');

        Route::get('booking/pending-rating', [DashboardController::class, 'checkPendingRating'])->name('customer.booking.pending-rating');
        Route::post('booking/{id}/rate', [DashboardController::class, 'rateBooking'])->name('customer.booking.rate');

        Route::get('profile', [DashboardController::class, 'profile'])->name('customer.profile');
        Route::put('profile', [DashboardController::class, 'updateProfile'])->name('customer.profile.update');
        Route::put('change-password', [DashboardController::class, 'changePassword'])->name('customer.change-password');
        Route::get('booking/{id}/check-cancellation', [DashboardController::class, 'checkCancellationPenalty'])->name('customer.booking.check-cancellation');
        Route::patch('booking/{id}/cancel', [DashboardController::class, 'cancelBooking'])->name('customer.booking.cancel');

        Route::get('booking/{id}', [DashboardController::class, 'bookingDetails'])->name('customer.booking-details');
        Route::post('booking/{id}/pay', [DashboardController::class, 'payBooking'])->name('customer.booking.pay');
        // Initiate bKash payment (redirect to gateway or dev fallback)
        Route::get('booking/{id}/pay/bkash', [DashboardController::class, 'initiateBkash'])->name('customer.booking.pay.bkash');
        // bKash callback/return (gateway redirects user here after payment)
        Route::get('payment/bkash/callback', [DashboardController::class, 'bkashCallback'])->name('customer.payment.bkash.callback');
        // Simulated checkout (local) for development when sandbox is not reachable
        Route::get('payment/bkash/simulate/{id}', [DashboardController::class, 'simulateBkashPage'])->name('customer.payment.bkash.simulate');
        Route::post('payment/bkash/simulate/{id}/pay', [DashboardController::class, 'simulateBkashPay'])->name('customer.payment.bkash.simulate.pay');
        // Change payment method page (with booking id)
        Route::get('payment/method/{id}', [DashboardController::class, 'changePaymentMethod'])->name('customer.payment.method');
        Route::post('payment/method/{id}', [DashboardController::class, 'updatePaymentMethod'])->name('customer.payment.method.update');
        // Driver Locations
        Route::get('driver-locations', [\App\Http\Controllers\Admin\DriverLocationController::class, 'index'])->name('driver-locations.index');
        // Driver Locations
        Route::get('driver-locations', [\App\Http\Controllers\Admin\DriverLocationController::class, 'index'])->name('driver-locations.index');
    });

    // Map-based location picker (publicly accessible for unauthenticated booking flow)
    Route::get('select-location', function () {
        return view('customer.location.select-map');
    })->name('customer.select-location');



    // Booking routes
    // OTP auth endpoints scoped to customer panel
    // OTP auth endpoints scoped to customer panel
    Route::middleware('guest')->group(function () {
        Route::get('login/verify', [CustomerAuth::class, 'showVerify'])->name('customer.login.verify');
        Route::post('login/verify', [CustomerAuth::class, 'verifyOtpForm'])->name('customer.login.verify.post');
        Route::post('send-otp', [CustomerAuth::class, 'sendOtp'])->middleware('throttle:3,1')->name('customer.send-otp');
        Route::post('resend-otp', [CustomerAuth::class, 'resendOtp'])->middleware('throttle:3,1')->name('customer.resend-otp');
        Route::post('verify-otp', [CustomerAuth::class, 'verifyOtp'])->middleware('throttle:5,1')->name('customer.verify-otp');
    });

    Route::get('book-driver', function () {
        return redirect('/booking');
    });
    Route::post('book-driver', [BookingController::class, 'store'])->name('customer.book-driver');
    // Booking-specific OTP remains handled in BookingController
    Route::get('verify-otp', [BookingController::class, 'showOtpVerification'])->name('customer.verify-otp.booking');
    Route::post('verify-otp-booking', [BookingController::class, 'verifyOtp'])->middleware('throttle:5,1')->name('customer.verify-otp.booking.post');
    Route::get('booking/confirm/{booking}', function ($booking) {
        $booking = \App\Models\Booking::findOrFail($booking);
        $cancellation = \App\Models\Term::where('policy_type', 'cancellation_policy')
            ->where('user_type', 'customer')
            ->where('status', 'active')
            ->latest()
            ->first();
        return view('customer.bookings.confirm', compact('booking', 'cancellation'));
    })->name('customer.booking.confirm');
    // Public (guest) cancellation endpoint mirrors auth one; controller enforces ownership logic
    Route::patch('booking/{id}/cancel-guest', [DashboardController::class, 'cancelBooking'])->name('customer.booking.cancel.guest');
});

// Driver
Route::prefix('driver')->group(function () {


    Route::middleware('guest')->group(function () {
        Route::get('login', [OtpAuthController::class, 'showLogin'])->name('driver.login');
        Route::get('login/phone', [OtpAuthController::class, 'showPhone'])->name('driver.login.phone');
        Route::get('login/verify', [OtpAuthController::class, 'showVerify'])->name('driver.login.verify');
        Route::get('login/google', [OtpAuthController::class, 'redirectToGoogle'])->name('driver.login.google');
        Route::get('login/google/callback', [OtpAuthController::class, 'handleGoogleCallback'])->name('driver.login.google.callback');
        Route::post('send-otp', [OtpAuthController::class, 'sendOtp'])->middleware('throttle:3,1')->name('driver.send-otp');
        Route::post('verify-otp', [OtpAuthController::class, 'verifyOtp'])->middleware('throttle:5,1')->name('driver.verify-otp');
        Route::post('login-password', [OtpAuthController::class, 'loginWithPassword'])->middleware('throttle:5,1')->name('driver.login-password');
        Route::post('login-methods', [OtpAuthController::class, 'getLoginMethods'])->name('driver.login-methods');

        Route::get('login-traditional', [DriverAuth::class, 'showLogin'])->name('driver.login-traditional');
        Route::post('login-traditional', [DriverAuth::class, 'login'])->name('driver.login-traditional.post');
    });

    // Registration routes must be accessible to both guests and partially authenticated drivers
    Route::get('register', [DriverAuth::class, 'showRegister'])->name('driver.register');
    Route::post('register', [DriverAuth::class, 'register'])->name('driver.register.post');

    Route::post('logout', [OtpAuthController::class, 'logout'])->name('driver.logout');
    Route::get('check-auth', [OtpAuthController::class, 'checkAuth'])->name('driver.check-auth');

    // Protected driver routes
    // Protected driver routes
    Route::middleware(['auth', 'role:driver', 'driver.prompted'])->group(function () {
        // Post-registration documents page (dedicated onboarding step)
        Route::get('register/documents', [DriverAuth::class, 'showPostRegisterDocuments'])->name('driver.post-register-docs');
        Route::post('register/documents/skip', [DriverAuth::class, 'skipPostRegisterDocuments'])->name('driver.post-register-docs.skip');
        // Driving information step (post-registration)
        Route::get('register/driving', [DriverAuth::class, 'showDrivingInfo'])->name('driver.register.driving');
        Route::post('register/driving', [DriverAuth::class, 'postDrivingInfo'])->name('driver.register.driving.post');
        // Dashboard routes
        Route::get('dashboard', [DriverDashboardController::class, 'index'])->name('driver.dashboard');
        Route::get('home', [DriverDashboardController::class, 'index'])->name('driver.home');
        Route::get('trips', [DriverDashboardController::class, 'trips'])->name('driver.trips');
        Route::get('trips/{booking}', [DriverDashboardController::class, 'tripDetails'])->name('driver.trip-details');
        Route::get('earnings', [DriverDashboardController::class, 'earnings'])->name('driver.earnings');
        Route::get('profile', [DriverDashboardController::class, 'profile'])->name('driver.profile');

        // Profile management
        Route::put('profile', [DriverDashboardController::class, 'updateProfile'])->name('driver.profile.update');
        Route::post('upload-document', [DriverDashboardController::class, 'uploadDocument'])->name('driver.upload-document');
        Route::put('reference/{referenceNumber}', [DriverDashboardController::class, 'updateReference'])->name('driver.update-reference');

        // Authentication preferences
        Route::put('auth-preferences', [DriverDashboardController::class, 'updateAuthPreferences'])->name('driver.auth-preferences.update');
        Route::post('set-password', [DriverDashboardController::class, 'setPassword'])->name('driver.set-password');

        // Driver status
        Route::post('toggle-online-status', [DriverDashboardController::class, 'toggleOnlineStatus'])->name('driver.toggle-online-status');
        // Push subscription endpoints (store/remove)
        Route::post('push-subscription', [DriverDashboardController::class, 'storePushSubscription'])->name('driver.push.store');
        Route::delete('push-subscription', [DriverDashboardController::class, 'removePushSubscription'])->name('driver.push.remove');

        // Trip management
        Route::post('accept-trip/{bookingId}', [DriverDashboardController::class, 'acceptTrip'])->name('driver.accept-trip');
        Route::put('trip/{bookingId}/status', [DriverDashboardController::class, 'updateTripStatus'])->name('driver.update-trip-status');
        Route::put('trip/{bookingId}/payment', [DriverDashboardController::class, 'completePayment'])->name('driver.complete-payment');
        Route::get('trip/{bookingId}/check-cancellation', [DriverDashboardController::class, 'checkCancellationPenalty'])->name('driver.check-cancellation');
        Route::post('trip/{bookingId}/cancel', [DriverDashboardController::class, 'cancelBooking'])->name('driver.cancel-trip');

        // API endpoints for real-time data
        Route::get('api/dashboard-data', [DriverDashboardController::class, 'getDashboardData'])->name('driver.api.dashboard-data');
        // Driver referral invite
        Route::post('invite', [\App\Http\Controllers\Driver\ReferralController::class, 'store'])->name('driver.invite');
        // Driver referrals page (per-driver)
        Route::get('referrals', [\App\Http\Controllers\Driver\ReferralController::class, 'index'])->name('driver.referrals');
        // Driver withdraw requests
        Route::get('withdraws/create', [\App\Http\Controllers\WithdrawRequestController::class, 'create'])->name('driver.withdraws.create');
        Route::post('withdraws', [\App\Http\Controllers\WithdrawRequestController::class, 'store'])->name('driver.withdraws.store');
    });
});

// Public endpoint to retrieve VAPID public key (used by client to subscribe)
Route::get('/push/vapid-public', function () {
    $public = env('FIREBASE_VAPID_KEY');
    if (!$public && file_exists(base_path('.env.push'))) {
        $content = file_get_contents(base_path('.env.push'));
        foreach (preg_split('/\r\n|\n|\r/', $content) as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0)
                continue;
            [$k, $v] = array_map('trim', explode('=', $line, 2) + [null, null]);
            if ($k === 'FIREBASE_VAPID_KEY') {
                $public = trim($v, " \t\r\n'\"");
                break;
            }
        }
    }
    return response()->json(['vapid' => $public]);
});

// Admin
// Public terms view by slug (public URL)
Route::get('/terms/{slug}', [\App\Http\Controllers\Admin\TermsController::class, 'publicShow'])->name('terms.public');

// Public per-role policy routes (customer/driver)
Route::get('{role}/terms/{policy}', [\App\Http\Controllers\Admin\TermsController::class, 'publicByPolicy'])
    ->where('role', 'customer|driver')
    ->name('terms.public.byrole');

Route::prefix('admin')->name('admin.')->group(function () {
    // Public admin auth routes
    Route::middleware('guest')->group(function () {
        Route::get('register', [AdminAuth::class, 'showRegister'])->name('register');
        Route::post('register', [AdminAuth::class, 'register'])->name('register.post');
        Route::get('login', [AdminAuth::class, 'showLogin'])->name('login');
        Route::post('login', [AdminAuth::class, 'login'])->name('login.post');
    });
    Route::post('logout', [AdminAuth::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard/charts', [\App\Http\Controllers\Admin\DashboardController::class, 'getChartData'])->name('dashboard.charts');

        // CRM Tickets
        Route::patch('crm/tickets/{ticket}/priority', [\App\Http\Controllers\Admin\TicketController::class, 'updatePriority'])->name('crm.tickets.updatePriority');
        Route::patch('crm/tickets/{ticket}/status', [\App\Http\Controllers\Admin\TicketController::class, 'updateStatus'])->name('crm.tickets.updateStatus');
        Route::patch('crm/tickets/{ticket}/assignee', [\App\Http\Controllers\Admin\TicketController::class, 'updateAssignee'])->name('crm.tickets.updateAssignee');
        Route::resource('crm/tickets', \App\Http\Controllers\Admin\TicketController::class)->names('crm.tickets');

        // Send SMS
        Route::get('sms', [\App\Http\Controllers\Admin\SmsController::class, 'index'])->name('sms.index');
        Route::post('sms/send', [\App\Http\Controllers\Admin\SmsController::class, 'sendSingle'])->name('sms.send');
        Route::post('sms/bulk-send', [\App\Http\Controllers\Admin\SmsController::class, 'sendBulk'])->name('sms.bulk-send');

        // Ride History
        Route::get('ride-history', [RideHistoryController::class, 'index'])->name('ride-history.index');
        Route::post('ride-history/{booking}/assign', [RideHistoryController::class, 'assignDriver'])->name('ride-history.assign');

        // Admin push test & UI
        Route::get('push', [\App\Http\Controllers\Admin\PushController::class, 'index'])->name('push.index');
        Route::post('push/send-test', [\App\Http\Controllers\Admin\PushController::class, 'sendTest'])->name('push.send_test');
        Route::post('push/send-bulk', [\App\Http\Controllers\Admin\PushController::class, 'sendBulk'])->name('push.send_bulk');
        Route::post('push/send-single', [\App\Http\Controllers\Admin\PushController::class, 'sendSingle'])->name('push.send_single');

        // Bookings (admin create)
        Route::get('bookings/create', [BookingsController::class, 'create'])->name('bookings.create');
        Route::post('bookings', [BookingsController::class, 'store'])->name('bookings.store');
        Route::get('bookings/verify-otp', [\App\Http\Controllers\Admin\BookingOtpController::class, 'show'])->name('bookings.verify-otp');
        Route::post('bookings/verify-otp', [\App\Http\Controllers\Admin\BookingOtpController::class, 'verify'])->name('bookings.verify-otp.post');

        // Admin Car Settings
        Route::prefix('car-settings')->name('car-settings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\CarSettingsController::class, 'index'])->name('index');
            Route::post('categories', [\App\Http\Controllers\Admin\CarSettingsController::class, 'storeCategory'])->name('categories.store');
            Route::patch('categories/{carCategory}/toggle', [\App\Http\Controllers\Admin\CarSettingsController::class, 'toggleCategoryActive'])->name('categories.toggle');
        });

        // Customers
        Route::resource('customers', CustomerController::class)->except(['show']);
        Route::get('customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
        Route::patch('customers/{id}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        Route::post('customers/{id}/avatar', [CustomerController::class, 'updateAvatar'])->name('customers.avatar');

        // Drivers (managed in users table with role=driver)
        Route::post('drivers/import/preview', [DriverImportController::class, 'preview'])->name('drivers.import.preview');
        Route::post('drivers/import/row', [DriverImportController::class, 'importRow'])->name('drivers.import.row');
        Route::resource('drivers', AdminDriverController::class)->except(['show']);
        Route::get('drivers/{id}', [AdminDriverController::class, 'show'])->name('drivers.show');
        Route::get('drivers/{id}/verification-summary', [AdminDriverController::class, 'verificationSummary'])->name('drivers.verification-summary');
        Route::get('drivers/{id}/download-summary', [AdminDriverController::class, 'downloadSummary'])->name('drivers.download-summary');


        // Create driver step pages
        Route::get('drivers/{driver}/create-driving', [AdminDriverController::class, 'createDriving'])->name('drivers.create.driving');
        Route::get('drivers/{driver}/create-documents', [AdminDriverController::class, 'createDocuments'])->name('drivers.create.documents');
        Route::post('drivers/{driver}/create-documents', [AdminDriverController::class, 'storeDocuments'])->name('drivers.create.documents.submit');
        Route::patch('drivers/{id}/toggle-status', [AdminDriverController::class, 'toggleStatus'])->name('drivers.toggle-status');
        Route::post('drivers/{id}/avatar', [AdminDriverController::class, 'updateAvatar'])->name('drivers.avatar');
        Route::post('drivers/{id}/documents', [AdminDriverController::class, 'uploadDocument'])->name('drivers.documents.upload');
        Route::post('drivers/{id}/profile', [AdminDriverController::class, 'updateProfile'])->name('drivers.update-profile');
        Route::patch('drivers/{id}/online', [AdminDriverController::class, 'updateOnlineStatus'])->name('drivers.update-online-status');
        Route::delete('drivers/{id}/documents/{docId}', [AdminDriverController::class, 'deleteDocument'])->name('drivers.documents.delete');

        // Fare Settings
        Route::get('fare-settings', [FareSettingsController::class, 'edit'])->name('fare-settings.edit');
        Route::put('fare-settings', [FareSettingsController::class, 'update'])->name('fare-settings.update');
        // Saved Cities (location boundaries)
        Route::get('settings/saved-cities', [\App\Http\Controllers\Admin\SavedCityController::class, 'index'])->name('settings.saved-cities');
        Route::post('settings/saved-cities', [\App\Http\Controllers\Admin\SavedCityController::class, 'store'])->name('settings.saved-cities.store');
        Route::post('settings/saved-cities/{id}/backfill', [\App\Http\Controllers\Admin\SavedCityController::class, 'backfill'])->name('settings.saved-cities.backfill');
        Route::delete('settings/saved-cities/{id}', [\App\Http\Controllers\Admin\SavedCityController::class, 'destroy'])->name('settings.saved-cities.destroy');
        Route::post('settings/saved-cities/{id}/backfill', [\App\Http\Controllers\Admin\SavedCityController::class, 'backfill'])->name('settings.saved-cities.backfill');
        Route::get('settings/saved-cities/{id}/relation-geojson', [\App\Http\Controllers\Admin\SavedCityController::class, 'relationGeojson'])->name('settings.saved-cities.relation-geojson');
        // OSM relation picker + import endpoints
        Route::get('settings/saved-cities/{id}/relations', [\App\Http\Controllers\Admin\SavedCityController::class, 'relationsCandidates'])->name('settings.saved-cities.relations');
        Route::post('settings/saved-cities/{id}/import-relation', [\App\Http\Controllers\Admin\SavedCityController::class, 'importRelation'])->name('settings.saved-cities.import-relation');
        Route::get('settings/saved-cities/import-logs', [\App\Http\Controllers\Admin\SavedCityController::class, 'importLogs'])->name('settings.saved-cities.import-logs');
        Route::post('settings/saved-cities/import-logs/{id}/retry', [\App\Http\Controllers\Admin\SavedCityController::class, 'retryImportLog'])->name('settings.saved-cities.import-logs.retry');
        Route::post('settings/saved-cities/backfill-all', [\App\Http\Controllers\Admin\SavedCityController::class, 'backfillAll'])->name('settings.saved-cities.backfill-all');
        // Commission & Fees (platform commission)
        Route::get('commission-fees', [FareSettingsController::class, 'commission'])->name('commission-fees.edit');
        Route::put('commission-fees', [FareSettingsController::class, 'commissionUpdate'])->name('commission-fees.update');

        // Terms & Conditions management
        // SMS Templates management
        Route::resource('sms-templates', \App\Http\Controllers\Admin\SmsTemplateController::class);
        Route::patch('sms-templates/{sms_template}/toggle-status', [\App\Http\Controllers\Admin\SmsTemplateController::class, 'toggleStatus'])->name('sms-templates.toggle-status');

        // Terms & Conditions management
        Route::get('terms', [\App\Http\Controllers\Admin\TermsController::class, 'index'])->name('terms.index');
        Route::get('terms/create', [\App\Http\Controllers\Admin\TermsController::class, 'create'])->name('terms.create');
        Route::post('terms', [\App\Http\Controllers\Admin\TermsController::class, 'store'])->name('terms.store');
        Route::get('terms/{term}', [\App\Http\Controllers\Admin\TermsController::class, 'show'])->name('terms.show');
        Route::get('terms/{term}/edit', [\App\Http\Controllers\Admin\TermsController::class, 'edit'])->name('terms.edit');
        Route::put('terms/{term}', [\App\Http\Controllers\Admin\TermsController::class, 'update'])->name('terms.update');
        Route::delete('terms/{term}', [\App\Http\Controllers\Admin\TermsController::class, 'destroy'])->name('terms.destroy');
        Route::post('terms/{term}/status', [\App\Http\Controllers\Admin\TermsController::class, 'updateStatus'])->name('terms.status');
        Route::post('terms/{term}/activate', [\App\Http\Controllers\Admin\TermsController::class, 'activate'])->name('terms.activate');

        // Wallet Settings (driver wallet / payouts)
        Route::get('wallet-settings', [\App\Http\Controllers\Admin\WalletSettingsController::class, 'edit'])->name('wallet-settings.edit');
        Route::put('wallet-settings', [\App\Http\Controllers\Admin\WalletSettingsController::class, 'update'])->name('wallet-settings.update');

        // Bonus Settings (admin) - CRUD
        Route::get('bonus-settings', [\App\Http\Controllers\Admin\BonusSettingsController::class, 'index'])->name('bonus-settings.index');
        Route::post('bonus-settings', [\App\Http\Controllers\Admin\BonusSettingsController::class, 'store'])->name('bonus-settings.store');
        Route::put('bonus-settings/{bonusRule}', [\App\Http\Controllers\Admin\BonusSettingsController::class, 'update'])->name('bonus-settings.update');
        Route::delete('bonus-settings/{bonusRule}', [\App\Http\Controllers\Admin\BonusSettingsController::class, 'destroy'])->name('bonus-settings.destroy');

        // Penalty Settings (admin) - CRUD
        Route::get('penalty-settings', [\App\Http\Controllers\Admin\PenaltySettingsController::class, 'index'])->name('penalty-settings.index');
        Route::post('penalty-settings', [\App\Http\Controllers\Admin\PenaltySettingsController::class, 'store'])->name('penalty-settings.store');
        Route::put('penalty-settings/{penaltySetting}', [\App\Http\Controllers\Admin\PenaltySettingsController::class, 'update'])->name('penalty-settings.update');
        Route::delete('penalty-settings/{penaltySetting}', [\App\Http\Controllers\Admin\PenaltySettingsController::class, 'destroy'])->name('penalty-settings.destroy');
        
        // Cancellation reasons routes
        Route::post('cancellation-reasons', [\App\Http\Controllers\Admin\PenaltySettingsController::class, 'storeReason'])->name('cancellation-reasons.store');
        Route::put('cancellation-reasons/{reason}', [\App\Http\Controllers\Admin\PenaltySettingsController::class, 'updateReason'])->name('cancellation-reasons.update');
        Route::delete('cancellation-reasons/{reason}', [\App\Http\Controllers\Admin\PenaltySettingsController::class, 'destroyReason'])->name('cancellation-reasons.destroy');
        // Monitoring: bonus credit failures
        Route::get('bonus-credit-failures', [BonusMonitoringController::class, 'index'])->name('bonus-credit-failures.index');
        Route::post('bonus-credit-failures/{id}/retry', [BonusMonitoringController::class, 'retry'])->name('bonus-credit-failures.retry');
        Route::delete('bonus-credit-failures/{id}/resolve', [BonusMonitoringController::class, 'markResolved'])->name('bonus-credit-failures.resolve');

        // Admin wallets
        Route::get('wallets', [\App\Http\Controllers\Admin\WalletController::class, 'index'])->name('wallets.index');
        Route::get('wallets/{id}', [\App\Http\Controllers\Admin\WalletController::class, 'show'])->name('wallets.show');
        Route::post('wallets/{id}/reconcile', [\App\Http\Controllers\Admin\WalletController::class, 'reconcile'])->name('wallets.reconcile');
        Route::post('wallets/reconcile-all', [\App\Http\Controllers\Admin\WalletController::class, 'reconcileAll'])->name('wallets.reconcile-all');

        // Withdraw requests admin
        Route::get('withdraws', [\App\Http\Controllers\WithdrawRequestController::class, 'indexAdmin'])->name('withdraws.index');
        Route::post('withdraws/{id}/update', [\App\Http\Controllers\WithdrawRequestController::class, 'updateAdmin'])->name('withdraws.update');

        // Offers Management
        Route::resource('offers', \App\Http\Controllers\Admin\OfferController::class)->names('offers');
        Route::patch('offers/{offer}/toggle-status', [\App\Http\Controllers\Admin\OfferController::class, 'toggleStatus'])->name('offers.toggle-status');

        // Ratings Management
        Route::get('ratings', [RatingsController::class, 'index'])->name('ratings.index');
        Route::get('ratings/create', [RatingsController::class, 'create'])->name('ratings.create');
        Route::post('ratings', [RatingsController::class, 'update'])->name('ratings.update');
        Route::post('ratings/block', [RatingsController::class, 'block'])->name('ratings.block');
        Route::post('ratings/unblock', [RatingsController::class, 'unblock'])->name('ratings.unblock');

        // Driver Locations (admin)
        Route::get('driver-locations', [\App\Http\Controllers\Admin\DriverLocationController::class, 'index'])->name('driver-locations.index');
        Route::post('driver-locations', [\App\Http\Controllers\Admin\DriverLocationController::class, 'store'])->name('driver-locations.store');
        Route::get('driver-locations/active-drivers', [\App\Http\Controllers\Admin\DriverLocationController::class, 'getActiveDrivers'])->name('driver-locations.active-drivers');
        Route::post('driver-locations/{id}', [\App\Http\Controllers\Admin\DriverLocationController::class, 'update'])->name('driver-locations.update');
        Route::delete('driver-locations/{id}', [\App\Http\Controllers\Admin\DriverLocationController::class, 'destroy'])->name('driver-locations.destroy');
        // Driver referrals (admin)
        Route::get('driver-referrals', [\App\Http\Controllers\Admin\DriverReferralController::class, 'index'])->name('driver-referrals.index');

        // Access Control
        Route::resource('roles', \App\Http\Controllers\Admin\UserRoleController::class);
        Route::get('roles/{role}/permissions', [\App\Http\Controllers\Admin\UserRoleController::class, 'permissions'])->name('roles.permissions');
        Route::post('roles/{role}/permissions', [\App\Http\Controllers\Admin\UserRoleController::class, 'updatePermissions'])->name('roles.permissions.update');

        // User Management
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::put('users/{user}/assign-role', [\App\Http\Controllers\Admin\UserController::class, 'assignRole'])->name('users.assign-role');
    });
});


// Email verification & password reset
Route::get('/email/verify/{id}', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');

Route::post('/password/email', [ForgotResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::post('/password/reset', [ForgotResetController::class, 'reset'])->name('password.update');

// Payment provider webhooks (no auth - providers sign payloads in prod)
Route::post('/webhooks/payment', [\App\Http\Controllers\PaymentWebhookController::class, 'handle']);

// Lightweight API endpoints used by client-side place autocomplete / validation
Route::get('/api/saved-cities', [\App\Http\Controllers\Api\SavedCityController::class, 'index']);
Route::post('/api/places/validate', [\App\Http\Controllers\Api\PlaceValidationController::class, 'validate']);
