<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DriverProfile;
use App\Models\Otp;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class OtpAuthController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show login page
     */
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_ADMIN)
                return redirect()->route('admin.dashboard');
            if ($user->role === User::ROLE_DRIVER)
                return redirect()->route('driver.dashboard');
            return redirect()->route('customer.dashboard');
        }
        // Welcome / entry page for driver login (choice of methods)
        if ($request->has('ref')) {
            session(['referral_ref' => $request->query('ref')]);
        }
        return view('driver.auth.welcome');
    }

    /**
     * Show phone input page
     */
    public function showPhone()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_ADMIN)
                return redirect()->route('admin.dashboard');
            if ($user->role === User::ROLE_DRIVER)
                return redirect()->route('driver.dashboard');
            return redirect()->route('customer.dashboard');
        }
        return view('driver.auth.phone');
    }

    /**
     * Show OTP verification page
     */
    public function showVerify(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_ADMIN)
                return redirect()->route('admin.dashboard');
            if ($user->role === User::ROLE_DRIVER)
                return redirect()->route('driver.dashboard');
            return redirect()->route('customer.dashboard');
        }
        // Read phone and optional otp from session prefill (do not accept via URL)
        $prefill = session('onboard_prefill', []);
        $phone = $prefill['phone'] ?? null;
        $otp = $prefill['otp'] ?? null;
        return view('driver.auth.verify', compact('phone', 'otp'));
    }

    /**
     * Redirect to Google for OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirectUrl(route('driver.login.google.callback'))->stateless()->redirect();
    }

    /**
     * Handle Google callback and store social payload in session, then redirect to phone flow
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $driver = Socialite::driver('google')->redirectUrl(route('driver.login.google.callback'))->stateless();
            if (config('app.debug')) {
                $driver->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
            }
            $googleUser = $driver->user();
        } catch (\Exception $e) {
            Log::error('Google OAuth callback failed: ' . $e->getMessage());
            return redirect()->route('driver.login')->with('warning', 'Google sign-in failed. Please try again.');
        }

        // Build a minimal social payload
        $payload = [
            'provider' => 'google',
            'provider_id' => $googleUser->getId(),
            'email' => $googleUser->getEmail(),
            'name' => $googleUser->getName() ?? $googleUser->getNickname(),
            'avatar' => $googleUser->getAvatar(),
        ];

        // Try to extract phone if Google provided it in the raw payload (rare)
        $providerPhone = null;
        try {
            if (!empty($googleUser->user) && is_array($googleUser->user)) {
                $providerPhone = $googleUser->user['phone'] ?? $googleUser->user['phoneNumber'] ?? null;
            }
        } catch (\Throwable $__) {
            $providerPhone = null;
        }

        // Normalize phone (digits only) if present
        if (!empty($providerPhone)) {
            $providerPhone = preg_replace('/\D+/', '', $providerPhone);
            if ($providerPhone === '')
                $providerPhone = null;
            else
                $payload['phone'] = $providerPhone;
        }

        // Attempt to find or create/update a driver by email or phone
        $user = null;
        try {
            $email = $payload['email'] ?? null;
            if ($email) {
                $user = User::where('email', $email)->where('role', User::ROLE_DRIVER)->first();
            }

            if (!$user && !empty($providerPhone)) {
                $user = User::where('phone', $providerPhone)->where('role', User::ROLE_DRIVER)->first();
            }

            if ($user) {
                // Update basic fields from Google where appropriate
                $updated = false;
                if (!empty($payload['name']) && (empty($user->name) || $user->name === 'Driver')) {
                    $user->name = $payload['name'];
                    $updated = true;
                }
                if (!empty($payload['email']) && empty($user->email)) {
                    $user->email = $payload['email'];
                    $updated = true;
                }
                if (!empty($payload['avatar']) && empty($user->avatar)) {
                    $user->avatar = $payload['avatar'];
                    $updated = true;
                }
                if (!empty($providerPhone) && empty($user->phone)) {
                    $user->phone = $providerPhone;
                    $updated = true;
                }
                if ($updated) {
                    try {
                        $user->save();
                    } catch (\Throwable $e) {
                        Log::warning('Failed to update user from Google payload: ' . $e->getMessage());
                    }
                }
            } else {
                // Create a new driver account using Google payload
                try {
                    $user = User::create([
                        'name' => $payload['name'] ?? 'Driver',
                        'email' => $payload['email'] ?? null,
                        'phone' => $providerPhone ?? null,
                        'role' => User::ROLE_DRIVER,
                        'status' => 'inactive',
                    ]);
                } catch (QueryException $e) {
                    $errorCode = $e->errorInfo[1] ?? null;
                    if ($errorCode == 1062) {
                        // Race condition: try to fetch again by email or phone
                        $user = null;
                        if (!empty($email))
                            $user = User::where('email', $email)->where('role', User::ROLE_DRIVER)->first();
                        if (!$user && !empty($providerPhone))
                            $user = User::where('phone', $providerPhone)->where('role', User::ROLE_DRIVER)->first();
                        if (!$user) {
                            Log::error('Duplicate key on create after Google callback but no user found', ['email' => $email, 'phone' => $providerPhone, 'error' => $e->getMessage()]);
                            return redirect()->route('driver.login')->with('warning', 'Google sign-in failed. Please try again.');
                        }
                    } else {
                        Log::error('Failed to create user from Google payload: ' . $e->getMessage());
                        return redirect()->route('driver.login')->with('warning', 'Google sign-in failed. Please try again.');
                    }
                }

                // Ensure driver profile exists
                try {
                    if ($user && !$user->driverProfile) {
                        DriverProfile::create(['user_id' => $user->id, 'driver_status' => 'pending']);
                    }
                } catch (\Throwable $e) {
                    Log::warning('Failed to create driver profile after Google create: ' . $e->getMessage());
                }
            }
        } catch (\Throwable $e) {
            Log::error('Error processing Google callback user matching: ' . $e->getMessage());
            // fallback to storing payload in session and proceeding to phone flow
            session(['social_oauth' => $payload]);
            return redirect()->route('driver.login');
        }

        // At this point we have a $user. If they have a verified phone we can log them in.
        try {
            if ($user && !empty($user->phone)) {
                $hasVerifiedPhone = Otp::where('destination', $user->phone)->whereNotNull('consumed_at')->exists();
                if ($hasVerifiedPhone) {
                    // If we haven't prompted this user for registration/docs before, and
                    // some profile fields are missing, send them to the registration page.
                    try {
                        // If we have never prompted this user before, prompt them now
                        // (regardless of which profile fields are present). This ensures
                        // the second-login behavior always shows the registration step
                        // once per user when `driver_registration_prompted_at` is empty.
                        if (empty($user->driver_registration_prompted_at)) {
                            // Do not set driver_registration_prompted_at here — it should be
                            // recorded only when the user actually reaches the register page.
                            // Ensure the form will be prefilled and log the user in so the
                            // register view can set the timestamp when displayed.
                            try {
                                session([
                                    'onboard_prefill' => [
                                        'name' => $user->name ?? '',
                                        'email' => $user->email ?? '',
                                        'phone' => $user->phone ?? '',
                                    ]
                                ]);
                            } catch (\Throwable $__) {
                            }

                            try {
                                \Illuminate\Support\Facades\Auth::login($user, true);
                                session()->flash('clear_local_storage', true);
                            } catch (\Throwable $__) {
                            }

                            return redirect()->route('driver.register');
                        }
                    } catch (\Throwable $e) {
                        Log::warning('Failed to evaluate registration prompt for google user: ' . $e->getMessage());
                    }

                    Auth::login($user, true);
                    session()->flash('clear_local_storage', true);
                    return redirect()->route('driver.dashboard');
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Auto-login check failed for Google callback: ' . $e->getMessage());
        }

        // No verified phone yet — store payload and prefill onboarding so the
        // phone verification page can be shown immediately.
        try {
            $prefill = [
                'name' => $payload['name'] ?? null,
                'email' => $payload['email'] ?? null,
            ];
            if (!empty($providerPhone))
                $prefill['phone'] = $providerPhone;
            session(['social_oauth' => $payload, 'onboard_prefill' => $prefill]);
        } catch (\Throwable $__s) {
            session(['social_oauth' => $payload]);
        }

        // Redirect straight to the phone input page so the user can enter/confirm
        // their phone and then be sent to the OTP verify page.
        return redirect()->route('driver.login.phone');
    }

    /**
     * Send OTP to phone number
     */
    public function sendOtp(Request $request)
    {
        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', $request->input('phone'))]);
        }
        $request->validate([
            'phone' => 'required|regex:/^[0-9]{10,15}$/',
            'phone_country' => 'nullable|string|max:5',
        ], [
            'phone.regex' => 'Enter a valid mobile number (10-15 digits).'
        ]);

        $phone = $request->phone;
        $phoneCountry = $request->input('phone_country', 'BD');
        // Attempt to find an existing user by phone, prioritizing driver role
        $user = User::where('phone', $phone)->where('role', 'driver')->first();
        if (!$user) {
            // Fallback: finding any user (e.g. if they are not yet a driver but we want to upgrade/error later)
            // However, for correct logic, we continue as if not found, to trigger creation or social lookup
            // But wait, if we find a CUSTOMER, we don't want to create a duplicate if phone implies unique...
            // The user stated they HAVE 2 users. So we trust the first query.
            // If no driver found, we continue.
        }

        // If not found, and there's an active social payload (Google), try to find the user by
        // their social email and attach this phone to that account instead of creating a duplicate.
        if (!$user) {
            try {
                $social = session('social_oauth');
                if (!empty($social['email'])) {
                    $userByEmail = User::where('email', $social['email'])->where('role', User::ROLE_DRIVER)->first();
                    if ($userByEmail) {
                        $phoneConflict = User::where('phone', $phone)->where('id', '!=', $userByEmail->id)->first();
                        if (!$phoneConflict) {
                            $userByEmail->phone = $phone;
                            $userByEmail->phone_country = $phoneCountry;
                            $userByEmail->save();
                            $user = $userByEmail;
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Failed to attach phone to social user during sendOtp: ' . $e->getMessage());
            }
        }

        // If still not found, check if we can create a new driver account
        if (!$user) {
            // First, check if a driver already exists with this phone (with phone_country filter)
            $existingDriver = User::where('phone', $phone)
                ->where('phone_country', $phoneCountry)
                ->where('role', User::ROLE_DRIVER)
                ->first();

            if ($existingDriver) {
                // Driver exists, use it
                $user = $existingDriver;
            } else {
                // No driver exists, check if we can create one
                $existingAccountsCount = User::where('phone', $phone)
                    ->where('phone_country', $phoneCountry)
                    ->count();

                if ($existingAccountsCount >= 2) {
                    // 2 accounts exist but neither is a driver - unusual situation
                    return response()->json([
                        'ok' => false,
                        'message' => 'This mobile number already has maximum allowed accounts. Please contact support.'
                    ], 422);
                }

                // Create a new driver account (even if a customer exists with same phone)
                try {
                    $user = User::create([
                        'phone' => $phone,
                        'phone_country' => $phoneCountry,
                        'role' => User::ROLE_DRIVER,
                        'name' => 'Driver', // Default name, can be updated later
                        'status' => 'inactive', // Newly self-registered drivers are inactive
                    ]);
                    $wasJustCreated = true;
                } catch (QueryException $e) {
                    $errorCode = $e->errorInfo[1] ?? null;
                    if ($errorCode == 1062) {
                        // Race condition: try to fetch driver by phone again
                        $user = User::where('phone', $phone)
                            ->where('phone_country', $phoneCountry)
                            ->where('role', User::ROLE_DRIVER)
                            ->first();
                        if (!$user) {
                            Log::warning('Duplicate key error but no driver found after race on phone create', [
                                'phone' => $phone,
                                'phone_country' => $phoneCountry,
                                'error' => $e->getMessage()
                            ]);
                            return response()->json([
                                'ok' => false,
                                'message' => 'Unable to create or find user. Please try again.'
                            ], 500);
                        }
                    } else {
                        Log::error('Failed to create user due to DB error', [
                            'phone' => $phone,
                            'phone_country' => $phoneCountry,
                            'error' => $e->getMessage()
                        ]);
                        return response()->json([
                            'ok' => false,
                            'message' => 'Unable to create or find user. Please try again.'
                        ], 500);
                    }
                }
            }
        }

        // If the user was just created now, ensure a driver profile exists
        if (!empty($wasJustCreated) || (isset($user) && $user->wasRecentlyCreated)) {
            try {
                // Only create a driver profile if one doesn't already exist
                if (!$user->driverProfile) {
                    DriverProfile::create([
                        'user_id' => $user->id,
                        'driver_status' => 'pending' // Profile pending review
                    ]);
                }
            } catch (\Exception $e) {
                // Log profile creation failures but continue - profile can be created later by admin or retry
                Log::error('Failed to create driver profile after user creation', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // If there is an active social oauth payload in session, attach to the user
        try {
            $social = session('social_oauth');
            if ($social) {
                $patched = false;
                if (empty($user->email) && !empty($social['email'])) {
                    $user->email = $social['email'];
                    $patched = true;
                }
                if (empty($user->name) && !empty($social['name'])) {
                    $user->name = $social['name'];
                    $patched = true;
                }
                if ($patched) {
                    $user->save();
                }
                // clear stored oauth payload to avoid leaking
                session()->forget('social_oauth');
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to attach social oauth to user: ' . $e->getMessage());
        }

        // Ensure we have a user model (fallback if something went wrong creating/fetching)
        if (!$user) {
            return response()->json([
                'ok' => false,
                'message' => 'Unable to create or find user. Please try again.'
            ], 500);
        }

        // Final check: ensure the user is a driver (should always be true at this point)
        if (!$user->isDriver()) {
            // This should not happen with the new logic, but log for debugging
            Log::error('User is not a driver after creation flow', [
                'user_id' => $user->id,
                'role' => $user->role,
                'phone' => $phone
            ]);
            return response()->json([
                'ok' => false,
                'message' => 'Unexpected error. Please try again.'
            ], 500);
        }

        try {
            $otp = $this->otpService->generateAndSend($user, 'sms', $phone, 'login');

            $response = [
                'ok' => true,
                'message' => 'OTP sent successfully to ' . $phone,
                'otp_id' => $otp->id,
            ];

            // Expose the OTP code in non-production and debug mode only
            if (!app()->isProduction() && config('app.debug')) {
                $response['otp'] = $otp->code ?? null;
                // store temporary otp in session for debug prefill on verify page
                try {
                    session()->put('onboard_prefill.otp', $otp->code ?? null);
                } catch (\Throwable $__) {
                }
            } else {
                // Ensure no OTP remains in session in production
                try {
                    $prefill = session('onboard_prefill', []);
                    if (isset($prefill['otp'])) {
                        unset($prefill['otp']);
                        session(['onboard_prefill' => $prefill]);
                    }
                } catch (\Throwable $__) {
                }
            }

            // store the phone (and available user info) in session so we don't pass via URL
            try {
                $prefill = session('onboard_prefill', []);
                $prefill['phone'] = $phone;
                if (!empty($user->email))
                    $prefill['email'] = $user->email;
                if (!empty($user->name))
                    $prefill['name'] = $user->name;
                session(['onboard_prefill' => $prefill]);
            } catch (\Throwable $__) {
            }

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Failed to send OTP: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify OTP and login
     */
    public function verifyOtp(Request $request)
    {
        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', $request->input('phone'))]);
        }
        $request->validate([
            'phone' => 'required|regex:/^[0-9]{10,15}$/',
            'otp' => 'required|string|size:6',
            'phone_country' => 'nullable|string|max:5',
        ], [
            'phone.regex' => 'Enter a valid mobile number (10-15 digits).'
        ]);

        try {
            $otp = $this->otpService->verify($request->phone, $request->otp);

            if (!$otp) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Invalid or expired OTP. Please try again.'
                ], 422);
            }

            $user = $otp->user;
            if (!$user) {
                $user = User::where('phone', $request->phone)
                    ->where('phone_country', $request->input('phone_country', 'BD'))
                    ->where('role', 'driver')
                    ->first();
            }

            // Ensure we have a user
            if (!$user) {
                return response()->json([
                    'ok' => false,
                    'message' => 'No user associated with this OTP. Please register first.'
                ], 404);
            }

            // Ensure user is a driver
            if (!$user->isDriver()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Access denied. Driver account required.'
                ], 403);
            }

            // Note: Inactive drivers can log in but will not see booking requests until activated

            // Login the user
            Auth::login($user, true);
            session()->flash('clear_local_storage', true);

            // Decide where to send the user next. For first-time drivers, show the
            // registration form once after successful phone verification. We persist
            // a timestamp on the user so that if they skip the form it won't be shown
            // again automatically.
            $redirect = route('driver.dashboard');

            try {
                $shouldPromptRegistration = false;

                // If we have never prompted this user before, prompt them now regardless
                // of which profile fields are present. This matches the 'second-login'
                // requirement: the registration page should be shown once when
                // `driver_registration_prompted_at` is empty.
                if (empty($user->driver_registration_prompted_at)) {
                    $shouldPromptRegistration = true;
                }

                // Debug log to help investigate unexpected bypasses
                try {
                    \Illuminate\Support\Facades\Log::info('verifyOtp: prompt-check', [
                        'user_id' => $user->id ?? null,
                        'driver_registration_prompted_at' => $user->driver_registration_prompted_at ?? null,
                        'shouldPromptRegistration' => $shouldPromptRegistration,
                        'name' => $user->name ?? null,
                        'email' => $user->email ?? null,
                        'phone' => $user->phone ?? null,
                    ]);
                } catch (\Throwable $__) {
                }

                if ($shouldPromptRegistration) {
                    // Do not set the timestamp here. Instead, store prefill and
                    // rely on the register view to set driver_registration_prompted_at
                    // when the user actually arrives at the registration page.
                    try {
                        session([
                            'onboard_prefill' => [
                                'name' => $user->name ?? '',
                                'email' => $user->email ?? '',
                                'phone' => $user->phone ?? '',
                            ]
                        ]);
                    } catch (\Throwable $__) {
                    }

                    $redirect = route('driver.register');
                }
            } catch (\Throwable $e) {
                // Non-fatal - log and continue to dashboard
                Log::warning('Failed to evaluate registration prompt for user ' . ($user->id ?? 'unknown') . ': ' . $e->getMessage());
            }

            // Process driver referral conversion if a code was captured in session
            try {
                if (session()->has('referral_ref')) {
                    $refCode = session('referral_ref');
                    // Find the pending referral record
                    $referral = \App\Models\UserReferral::where('referral_code', $refCode)
                        ->where('status', 'pending')
                        ->first();

                    if ($referral) {
                        // Mark as registered and link the new user
                        $referral->update([
                            'status' => 'registered',
                            'referred_user_id' => $user->id
                        ]);
                    }
                    // Clear the session variable
                    session()->forget('referral_ref');
                }
            } catch (\Throwable $e) {
                Log::warning('Referral conversion failed for user ' . $user->id . ': ' . $e->getMessage());
            }

            return response()->json([
                'ok' => true,
                'message' => 'Login successful',
                'redirect_url' => $redirect,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'role' => $user->role
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Verification failed. Please try again.'
            ], 500);
        }
    }

    /**
     * Logout driver
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Logged out successfully'
            ]);
        }

        return redirect('/');
    }

    /**
     * Check authentication status
     */
    public function checkAuth()
    {
        $user = Auth::user();

        if ($user && $user->isDriver()) {
            return response()->json([
                'authenticated' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'role' => $user->role
                ]
            ]);
        }

        return response()->json(['authenticated' => false]);
    }

    /**
     * Login with phone/email and password
     */
    public function loginWithPassword(Request $request)
    {
        $request->validate([
            'login' => 'required|string', // Can be phone or email
            'password' => 'required|string',
        ]);

        $login = $request->login;
        $password = $request->password;

        // Determine if login is phone or email
        $user = User::where(function ($query) use ($login) {
            $query->where('phone', $login)
                ->orWhere('email', $login);
        })
            ->where('role', 'driver')
            ->first();

        if (!$user) {
            return response()->json([
                'ok' => false,
                'message' => 'No driver account found with this phone number or email.'
            ], 404);
        }

        // Check if user has a password set
        if (empty($user->password)) {
            return response()->json([
                'ok' => false,
                'message' => 'No password set for this account. Please use OTP login or contact support.'
            ], 422);
        }

        // Check driver profile authentication preferences
        $profile = $user->driverProfile;
        if ($profile && !$profile->canUsePasswordLogin()) {
            return response()->json([
                'ok' => false,
                'message' => 'Password login is disabled for your account. Please use OTP login.'
            ], 422);
        }

        // Note: Inactive drivers can log in but will not see booking requests until activated

        // Attempt authentication
        if (!Hash::check($password, $user->password)) {
            return response()->json([
                'ok' => false,
                'message' => 'Invalid password.'
            ], 401);
        }

        // Log the user in
        Auth::login($user);

        return response()->json([
            'ok' => true,
            'message' => 'Login successful',
            'redirect' => route('driver.dashboard')
        ]);
    }

    /**
     * Get available login methods for a phone number
     */
    public function getLoginMethods(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:10|max:15',
        ]);

        $user = User::where('phone', $request->phone)
            ->where('role', 'driver')
            ->first();

        if (!$user) {
            return response()->json([
                'ok' => true,
                'methods' => ['otp'], // Default for new users
                'message' => 'New user will be created with OTP verification.'
            ]);
        }

        $profile = $user->driverProfile;
        $methods = [];

        if (!$profile) {
            // New driver - default to OTP
            $methods[] = 'otp';
        } else {
            // Check user's authentication preferences
            $otpEnabled = $profile->canUseOtpLogin();
            $passwordEnabled = $profile->canUsePasswordLogin();

            // Priority logic based on user preferences:
            // 1. If only password login is enabled, show password form
            // 2. If only OTP login is enabled, show OTP form
            // 3. If both are enabled, show method selection
            // 4. If neither is enabled, fallback to OTP

            if ($passwordEnabled && !$otpEnabled) {
                // Only password login enabled
                $methods[] = 'password';
            } elseif ($otpEnabled && !$passwordEnabled) {
                // Only OTP login enabled
                $methods[] = 'otp';
            } elseif ($passwordEnabled && $otpEnabled) {
                // Both enabled - show selection
                $methods[] = 'otp';
                $methods[] = 'password';
            } else {
                // Neither enabled - fallback to OTP
                $methods[] = 'otp';
            }
        }

        return response()->json([
            'ok' => true,
            'methods' => $methods,
            'user_exists' => true,
            'has_password' => $profile ? $profile->hasPassword() : false,
            'otp_enabled' => $profile ? $profile->canUseOtpLogin() : true,
            'password_enabled' => $profile ? $profile->canUsePasswordLogin() : false,
            'preferred_method' => count($methods) === 1 ? $methods[0] : null
        ]);
    }
}
