<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
class AuthController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }
    public function showRegister()
    {
        // If already authenticated, redirect to the appropriate dashboard instead of showing auth pages.
        if (Auth::check()) {
            $user = Auth::user();
            if (!empty($user->role) && $user->role === User::ROLE_CUSTOMER) {
                return redirect()->route('customer.dashboard');
            }
            // Fallback: redirect to role-specific dashboards if available
            if (!empty($user->role) && $user->role === 'driver') {
                return redirect()->route('driver.dashboard');
            }
            if (!empty($user->role) && $user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('customer.dashboard');
        }

        return view('customer.auth.register');
    }

    public function register(Request $request)
    {
        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', $request->input('phone'))]);
        }
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            // Phone is required for customer registration
            'phone' => 'required|regex:/^[0-9]{10,15}$/',
            'phone_country' => 'nullable|string|max:5',
            'password' => 'required|string|confirmed|min:6',
        ], [
            'phone.regex' => 'Enter a valid mobile number (10-15 digits).'
        ]);

        // Email remains optional; phone is mandatory.

        // Prevent duplicate user by email or phone
        if (!empty($data['email'])) {
            $exists = User::where('email', $data['email'])->first();
            if ($exists)
                return back()->withErrors(['email' => 'Email already registered'])->withInput();
        }
        if (!empty($data['phone'])) {
            $exists = User::where('phone', $data['phone'])
                ->where('phone_country', $data['phone_country'] ?? 'BD')
                ->first();
            if ($exists)
                return back()->withErrors(['phone' => 'Phone already registered'])->withInput();
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'phone_country' => $data['phone_country'] ?? 'BD',
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_CUSTOMER,
            'status' => 'active', // New customers are active by default
        ]);

        Auth::login($user);
        session()->flash('clear_local_storage', true);
        return redirect()->route('customer.dashboard');
    }

    public function showLogin()
    {
        // If already authenticated, redirect to the appropriate dashboard instead of showing auth pages.
        if (Auth::check()) {
            $user = Auth::user();
            if (!empty($user->role) && $user->role === User::ROLE_CUSTOMER) {
                return redirect()->route('customer.dashboard');
            }
            if (!empty($user->role) && $user->role === 'driver') {
                return redirect()->route('driver.dashboard');
            }
            if (!empty($user->role) && $user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('customer.dashboard');
        }

        return view('customer.auth.login');
    }

    public function showVerify(Request $request)
    {
        $phone = $request->session()->get('customer_login_phone');
        if (!$phone) {
            return redirect()->route('customer.login')->withErrors(['phone' => 'Missing phone number. Please try again.']);
        }
        $prefillCode = null;
        if (!app()->isProduction() && config('app.debug')) {
            try {
                $otp = \App\Models\Otp::where('destination', $phone)
                    ->where('purpose', 'login')
                    ->latest()
                    ->first();
                if ($otp && !empty($otp->code)) {
                    $prefillCode = $otp->code;
                }
            } catch (\Throwable $__) {
                $prefillCode = null;
            }
        }
        return view('customer.auth.verify_otp', ['phone' => $phone, 'prefillCode' => $prefillCode]);
    }

    /**
     * Send OTP for customer login using same flow as driver (via OtpService)
     */
    public function sendOtp(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|regex:/^[0-9]{10,15}$/',
            'phone_country' => 'nullable|string|max:5',
            'accept_terms' => 'accepted',
        ], [
            'phone.regex' => 'Enter a valid mobile number (10-15 digits).',
            'accept_terms.accepted' => 'You must read and accept the Privacy Policy to proceed',
        ]);

        $destination = preg_replace('/\D+/', '', $data['phone']);
        $country = $data['phone_country'] ?? 'BD';

        $key = 'send-otp:' . $destination;
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($key);
            return response()->json([
                'ok' => false,
                'message' => 'Please wait ' . $seconds . ' seconds before requesting another OTP.',
            ], 429);
        }

        $user = User::where('phone', $destination)->where('phone_country', $country)->first();

        // Persist phone in session so we don't pass through URL
        $request->session()->put('customer_login_phone', $destination);
        $request->session()->put('customer_login_country', $country);

        try {
            $otp = $this->otpService->generateAndSend($user, 'sms', $destination, 'login');
            \Illuminate\Support\Facades\RateLimiter::hit($key, 60);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Failed to send SMS: ' . $e->getMessage(),
            ], 500);
        }

        $response = [
            'ok' => true,
            'message' => 'OTP sent successfully',
            'otp_id' => $otp->id,
        ];

        if (!app()->isProduction()) {
            $response['code'] = $otp->code;
        }

        return response()->json($response);
    }

    public function resendOtp(Request $request)
    {
        $destination = $request->session()->get('customer_login_phone');
        $country = $request->session()->get('customer_login_country', 'BD');
        if (!$destination) {
            return response()->json(['ok' => false, 'message' => 'Session expired. Please enter your mobile number again.'], 422);
        }

        $key = 'send-otp:' . $destination;
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($key);
            return response()->json([
                'ok' => false,
                'message' => 'Please wait ' . $seconds . ' seconds before requesting another OTP.',
            ], 429);
        }

        try {
            $user = User::where('phone', $destination)->where('phone_country', $country)->first();
            $otp = $this->otpService->generateAndSend($user, 'sms', $destination, 'login');
            \Illuminate\Support\Facades\RateLimiter::hit($key, 60);
            $response = ['ok' => true, 'message' => 'OTP resent', 'otp_id' => $otp->id];
            if (!app()->isProduction()) {
                $response['code'] = $otp->code;
            }
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'message' => 'Failed to resend SMS: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Verify OTP (JSON endpoint) and authenticate or create a customer respecting role constraints
     */
    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'destination' => 'required|regex:/^[0-9]{10,15}$/',
            'code' => 'required|string',
            'phone_country' => 'nullable|string|max:5',
            'email' => 'nullable|email',
            'name' => 'nullable|string|max:255',
        ], [
            'destination.regex' => 'Enter a valid mobile number (10-15 digits).'
        ]);

        $destination = preg_replace('/\D+/', '', $data['destination']);
        $country = $data['phone_country'] ?? 'BD';

        $otp = $this->otpService->verify($destination, $data['code']);
        if (!$otp) {
            return response()->json(['ok' => false, 'message' => 'Invalid or expired code'], 422);
        }

        $user = $otp->user ?: User::where('phone', $destination)->where('phone_country', $country)->first();

        if ($user && $user->status && $user->status !== 'active') {
            return response()->json([
                'ok' => false,
                'message' => (($user->name ?: 'The user') . ' is not active. Contact with the authority.')
            ], 403);
        }

        $email = $data['email'] ?? null;

        if ($user) {
            if (($user->role ?? null) === User::ROLE_CUSTOMER) {
                $user->phone = $destination;
                $user->phone_country = $country;
                if ($email) {
                    if (empty($user->email) || $user->email === $email) {
                        $user->email = $email;
                    }
                }
                $user->save();
                Auth::login($user);
                session()->flash('clear_local_storage', true);
                return response()->json(['ok' => true, 'redirect' => route('customer.dashboard')]);
            }

            $customerByPhone = User::where('phone', $destination)
                ->where('phone_country', $country)
                ->where('role', User::ROLE_CUSTOMER)
                ->first();
            if ($customerByPhone) {
                Auth::login($customerByPhone);
                session()->flash('clear_local_storage', true);
                return response()->json(['ok' => true, 'redirect' => route('customer.dashboard')]);
            }

            $candidateEmail = $email ?? ($user->email ?? null);
            $phoneUsersCount = User::where('phone', $destination)->where('phone_country', $country)->count();
            $emailUsersCount = $candidateEmail ? User::where('email', $candidateEmail)->count() : 0;
            if ($phoneUsersCount >= 2) {
                return response()->json(['ok' => false, 'message' => 'This mobile number already has maximum allowed accounts.'], 422);
            }
            if ($candidateEmail && $emailUsersCount >= 2) {
                return response()->json(['ok' => false, 'message' => 'This email already has maximum allowed accounts.'], 422);
            }

            $new = new User();
            $new->name = $data['name'] ?? ($user->name ?? 'Customer');
            $new->email = $candidateEmail;
            $new->phone = $destination;
            $new->phone_country = $country;
            $new->role = User::ROLE_CUSTOMER;
            $new->status = 'active';
            $new->password = $user->password ?? Hash::make(uniqid('cust_', true));
            $new->save();
            Auth::login($new);
            session()->flash('clear_local_storage', true);
            return response()->json(['ok' => true, 'redirect' => route('customer.dashboard')]);
        }

        if ($email) {
            $existingCustomerEmail = User::where('email', $email)->where('role', User::ROLE_CUSTOMER)->first();
            if ($existingCustomerEmail) {
                return response()->json(['ok' => false, 'message' => 'A customer already exists with this email.'], 422);
            }
            $emailUsersCount = User::where('email', $email)->count();
            if ($emailUsersCount >= 2) {
                return response()->json(['ok' => false, 'message' => 'This email already has maximum allowed accounts.'], 422);
            }
        }

        $phoneUsersCount = User::where('phone', $destination)->where('phone_country', $country)->count();
        if ($phoneUsersCount >= 2) {
            return response()->json(['ok' => false, 'message' => 'This mobile number already has maximum allowed accounts.'], 422);
        }

        $new = User::create([
            'name' => $data['name'] ?? 'Customer',
            'email' => $email,
            'phone' => $destination,
            'phone_country' => $country,
            'password' => Hash::make(uniqid('cust_', true)),
            'role' => User::ROLE_CUSTOMER,
            'status' => 'active',
        ]);

        Auth::login($new);
        return response()->json(['ok' => true, 'redirect' => route('customer.dashboard')]);
    }

    public function login(Request $request)
    {
        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', $request->input('phone'))]);
        }
        $data = $request->validate([
            'email' => 'nullable|email',
            'phone' => 'nullable|regex:/^[0-9]{10,15}$/',
            'phone_country' => 'nullable|string|max:5',
            'password' => 'required|string',
        ], [
            'phone.regex' => 'Enter a valid mobile number (10-15 digits).'
        ]);

        // Require at least one identifier: email or phone; phone remains optional
        if (empty($data['email']) && empty($data['phone'])) {
            return back()->withErrors([
                'email' => 'Please provide either email or mobile number.',
                'phone' => 'Please provide either email or mobile number.'
            ])->withInput();
        }

        // Proactively check account status to provide a clear warning for inactive users
        $lookup = null;
        if (!empty($data['email'])) {
            $lookup = User::where('email', $data['email'])->first();
        } elseif (!empty($data['phone'])) {
            $lookup = User::where('phone', $data['phone'])
                ->where('phone_country', $data['phone_country'] ?? 'BD')
                ->first();
        }

        if ($lookup && $lookup->status && $lookup->status !== 'active') {
            $msg = ($lookup->name ?: 'The user') . ' is not active. Contact with the authority.';
            return back()->with('warning', $msg)->withErrors(['account' => $msg])->withInput($request->except('password'));
        }

        $credentials = [];
        if (!empty($data['email']))
            $credentials['email'] = $data['email'];
        if (!empty($data['phone'])) {
            $credentials['phone'] = $data['phone'];
            $credentials['phone_country'] = $data['phone_country'] ?? 'BD';
        }
        $credentials['password'] = $data['password'];

        if (Auth::attempt($credentials)) {
            return redirect()->route('customer.dashboard');
        }

        // Attach invalid credentials to password field so it shows near the password input
        return back()->withErrors(['password' => 'Invalid credentials'])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('customer.login');
    }

    public function verifyOtpForm(Request $request)
    {
        $data = $request->validate([
            'destination' => 'nullable|string',
            'phone' => 'nullable|string',
            'code' => 'required|string',
            'phone_country' => 'nullable|string|max:5',
            'email' => 'nullable|email',
            'name' => 'nullable|string|max:255',
        ]);

        $destination = preg_replace('/\D+/', '', ($data['destination'] ?? $data['phone'] ?? ''));
        $country = $data['phone_country'] ?? 'BD';

        if (!$destination) {
            return back()->withErrors(['phone' => 'Missing phone number.'])->withInput();
        }

        // Reuse JSON logic but adapt to redirects
        $otp = $this->otpService->verify($destination, $data['code']);
        if (!$otp) {
            return back()->withErrors(['code' => 'Invalid or expired code'])->withInput();
        }

        $user = $otp->user ?: User::where('phone', $destination)->where('phone_country', $country)->first();
        if ($user && $user->status && $user->status !== 'active') {
            return back()->withErrors(['account' => (($user->name ?: 'The user') . ' is not active. Contact with the authority.')]);
        }

        $email = $data['email'] ?? null;
        if ($user) {
            if (($user->role ?? null) === User::ROLE_CUSTOMER) {
                $user->phone = $destination;
                $user->phone_country = $country;
                if ($email && (empty($user->email) || $user->email === $email)) {
                    $user->email = $email;
                }
                $user->save();
                Auth::login($user);
                session()->flash('clear_local_storage', true);
                $request->session()->forget(['customer_login_phone', 'customer_login_country']);
                return redirect()->route('customer.dashboard');
            }

            $customerByPhone = User::where('phone', $destination)
                ->where('phone_country', $country)
                ->where('role', User::ROLE_CUSTOMER)
                ->first();
            if ($customerByPhone) {
                Auth::login($customerByPhone);
                session()->flash('clear_local_storage', true);
                $request->session()->forget(['customer_login_phone', 'customer_login_country']);
                return redirect()->route('customer.dashboard');
            }

            $candidateEmail = $email ?? ($user->email ?? null);
            $phoneUsersCount = User::where('phone', $destination)->where('phone_country', $country)->count();
            $emailUsersCount = $candidateEmail ? User::where('email', $candidateEmail)->count() : 0;
            if ($phoneUsersCount >= 2) {
                return back()->withErrors(['phone' => 'This mobile number already has maximum allowed accounts.']);
            }
            if ($candidateEmail && $emailUsersCount >= 2) {
                return back()->withErrors(['email' => 'This email already has maximum allowed accounts.']);
            }

            $new = new User();
            $new->name = $data['name'] ?? ($user->name ?? 'Customer');
            $new->email = $candidateEmail;
            $new->phone = $destination;
            $new->phone_country = $country;
            $new->role = User::ROLE_CUSTOMER;
            $new->status = 'active';
            $new->password = $user->password ?? Hash::make(uniqid('cust_', true));
            $new->save();
            Auth::login($new);
            session()->flash('clear_local_storage', true);
            $request->session()->forget(['customer_login_phone', 'customer_login_country']);
            return redirect()->route('customer.dashboard');
        }

        if ($email) {
            $existingCustomerEmail = User::where('email', $email)->where('role', User::ROLE_CUSTOMER)->first();
            if ($existingCustomerEmail) {
                return back()->withErrors(['email' => 'A customer already exists with this email.']);
            }
            $emailUsersCount = User::where('email', $email)->count();
            if ($emailUsersCount >= 2) {
                return back()->withErrors(['email' => 'This email already has maximum allowed accounts.']);
            }
        }

        $phoneUsersCount = User::where('phone', $destination)->where('phone_country', $country)->count();
        if ($phoneUsersCount >= 2) {
            return back()->withErrors(['phone' => 'This mobile number already has maximum allowed accounts.']);
        }

        $new = User::create([
            'name' => $data['name'] ?? 'Customer',
            'email' => $email,
            'phone' => $destination,
            'phone_country' => $country,
            'password' => Hash::make(uniqid('cust_', true)),
            'role' => User::ROLE_CUSTOMER,
            'status' => 'active',
        ]);
        Auth::login($new);
        session()->flash('success', 'Account created and logged in successfully');
        $request->session()->forget(['customer_login_phone', 'customer_login_country']);
        return redirect()->route('customer.dashboard');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirectUrl(route('customer.login.google.callback'))->stateless()->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $driver = Socialite::driver('google')->redirectUrl(route('customer.login.google.callback'))->stateless();
            if (config('app.debug')) {
                $driver->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
            }
            $googleUser = $driver->user();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Customer Google OAuth callback failed: ' . $e->getMessage());
            return redirect()->route('customer.login')->with('warning', 'Google sign-in failed. Please try again.');
        }

        $email = $googleUser->getEmail();
        $name = $googleUser->getName() ?? $googleUser->getNickname();

        // Check if an active customer exists with this email
        $user = User::where('email', $email)->where('role', User::ROLE_CUSTOMER)->first();

        if ($user) {
            if ($user->status && $user->status !== 'active') {
                return redirect()->route('customer.login')->withErrors(['account' => (($user->name ?: 'The user') . ' is not active. Contact with the authority.')]);
            }
        } else {
            // Check if there are already 2 accounts with this email
            $emailUsersCount = User::where('email', $email)->count();
            if ($emailUsersCount >= 2) {
                return redirect()->route('customer.login')->withErrors(['email' => 'This email already has maximum allowed accounts.']);
            }
            
            // Extract phone if available
            $providerPhone = null;
            if (!empty($googleUser->user) && is_array($googleUser->user)) {
                $providerPhone = $googleUser->user['phone'] ?? $googleUser->user['phoneNumber'] ?? null;
            }
            if (!empty($providerPhone)) {
                $providerPhone = preg_replace('/\D+/', '', $providerPhone);
            }

            // Create new customer account
            $user = User::create([
                'name' => $name ?? 'Customer',
                'email' => $email,
                'phone' => $providerPhone ?: null,
                'phone_country' => 'BD',
                'password' => Hash::make(uniqid('cust_', true)),
                'role' => User::ROLE_CUSTOMER,
                'status' => 'active',
            ]);
        }

        Auth::login($user, true);
        session()->flash('clear_local_storage', true);
        $request->session()->forget(['customer_login_phone', 'customer_login_country']);
        return redirect()->route('customer.dashboard');
    }
}
