<?php

namespace App\Services;

use App\Models\Otp;
use App\Notifications\OtpNotification;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

class OtpService
{
    public function generateAndSend($user, string $channel, string $destination, string $purpose = 'login')
    {
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = Carbon::now()->addMinutes(5);

        Log::info('OtpService: Generating OTP for ' . $destination);

        $otp = Otp::create([
            'user_id' => $user?->id,
            'purpose' => $purpose,
            'channel' => $channel,
            'destination' => $destination,
            'code' => $code,
            'expires_at' => $expires,
        ]);

        // Send via notification to allow channel abstraction
        // In local/dev, we ONLY skip OTPs for login/registration (purpose = login)
        if (app()->isProduction() || $purpose !== 'login') {
            Log::info("OtpService: Sending notification for purpose: {$purpose}");
            Notification::route($channel, $destination)->notify(new OtpNotification($code, $expires));
            // mark delivered
            $otp->delivered_at = Carbon::now();
        } else {
            Log::info('OtpService: App is NOT production and purpose is login. Skipping real SMS/WhatsApp.');
            // In dev/staging, we don't send the login OTP but we mark it as "pretend" delivered
            $otp->delivered_at = Carbon::now();
        }
        $otp->save();

        return $otp;
    }

    public function verify(string $destination, string $code)
    {
        // First, fetch the latest unexpired OTP for this destination (regardless of code)
        $otp = Otp::where('destination', $destination)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();

        if (!$otp) {
            return null; // No valid/unexpired OTP exists
        }

        // Check lockout BEFORE comparing codes to prevent brute-force guessing
        if ($otp->attempts >= 3) {
            return null; // Too many wrong attempts - locked out
        }

        // Now compare the code
        if ($otp->code !== $code) {
            $otp->increment('attempts');
            $otp->save();
            return null;
        }

        // Code matches - mark consumed
        $otp->consumed_at = Carbon::now();
        $otp->save();
        return $otp;
    }
}
