<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function sendOtp(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string',
            'destination' => 'nullable|string',
            'channel' => 'nullable|in:mail,sms,email',
            'phone_country' => 'nullable|string|max:5',
        ]);

        // Use phone as destination and default to SMS
        $destination = $data['phone'];
        $channel = $data['channel'] ?? 'sms';

        $key = 'send-otp:' . $destination;
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'message' => 'Please wait ' . $seconds . ' seconds before requesting another OTP.',
            ], 429);
        }

        // find existing user by phone
        $user = User::where('phone', $destination)
            ->where('phone_country', $data['phone_country'] ?? 'BD')
            ->first();

        $otp = $this->otpService->generateAndSend($user, $channel, $destination, 'login');
        \Illuminate\Support\Facades\RateLimiter::hit($key, 60);

        return response()->json([
            'success' => true, 
            'message' => 'OTP sent successfully',
            'otp_id' => $otp->id
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'destination' => 'required|string',
            'code' => 'required|string',
            'phone_country' => 'nullable|string|max:5',
        ]);

        $otp = $this->otpService->verify($data['destination'], $data['code']);
        if (! $otp) {
            return response()->json(['ok' => false, 'message' => 'Invalid or expired code'], 422);
        }

        // login or create user (fallback by phone + country)
        $user = $otp->user;
        if (!$user) {
            $user = User::where('phone', $data['destination'])
                ->where('phone_country', $data['phone_country'] ?? 'BD')
                ->first();
        }
        // Block inactive users globally
        if ($user && $user->status && $user->status !== 'active') {
            return response()->json([
                'ok' => false,
                'message' => (($user->name ?: 'The user') . ' is not active. Contact with the authority.')
            ], 403);
        }

        Auth::login($user);
        session()->flash('clear_local_storage', true);

        return response()->json(['ok' => true, 'user' => $user]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'password' => 'required|string',
        ]);

        // Optional proactive inactive check
        if (!empty($data['email']) || !empty($data['phone'])) {
            $lookup = null;
            if (!empty($data['email'])) {
                $lookup = User::where('email', $data['email'])->first();
            } else {
                $lookup = User::where('phone', $data['phone'])->first();
            }
            if ($lookup && $lookup->status && $lookup->status !== 'active') {
                return response()->json([
                    'ok' => false,
                    'message' => (($lookup->name ?: 'The user') . ' is not active. Contact with the authority.')
                ], 403);
            }
        }

        $credentials = [];
        if (! empty($data['email'])) $credentials['email'] = $data['email'];
        if (! empty($data['phone'])) $credentials['phone'] = $data['phone'];
        $credentials['password'] = $data['password'];

        if (Auth::attempt($credentials)) {
            session()->flash('clear_local_storage', true);
            return response()->json(['ok' => true, 'user' => Auth::user()]);
        }

        return response()->json(['ok' => false], 401);
    }
}
