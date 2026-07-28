<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\PaymentAttempt;

class PaymentWebhookController extends Controller
{
    // Example generic webhook receiver. Providers should call with their event payloads.
    public function handle(Request $request)
    {
        // Verify HMAC signature if configured
        $secret = config('services.payment.webhook_secret') ?? env('PAYMENT_WEBHOOK_SECRET');
        if ($secret) {
            $signature = $request->header('X-Signature') ?? $request->header('X-Hub-Signature');
            $raw = $request->getContent();
            $expected = hash_hmac('sha256', $raw, $secret);
            if (empty($signature) || !hash_equals($expected, $signature)) {
                return response()->json(['error' => 'invalid signature'], 401);
            }
        }

        $payload = $request->all();

        // Basic shape: provider, provider_payment_id, event, status, metadata
        $provider = $payload['provider'] ?? null;
        $providerPaymentId = $payload['provider_payment_id'] ?? null;
        $event = $payload['event'] ?? null; // e.g. payment.captured
        $status = $payload['status'] ?? null;

        if (!$provider || !$providerPaymentId) {
            return response()->json(['error' => 'invalid payload'], 400);
        }

        // Find payment by provider_payment_id
        $payment = Payment::where('provider', $provider)
            ->where('provider_payment_id', $providerPaymentId)
            ->first();

        if (!$payment) {
            // Optionally, log unknown payment or store for reconciliation
            return response()->json(['status' => 'ignored'], 200);
        }

        // Create a PaymentAttempt record to capture provider event
        $attempt = PaymentAttempt::create([
            'payment_id' => $payment->id,
            'booking_id' => $payment->booking_id,
            'user_id' => $payment->user_id,
            'provider' => $provider,
            'provider_attempt_id' => $payload['provider_attempt_id'] ?? null,
            'type' => $payload['type'] ?? 'other',
            'status' => $status ?? 'pending',
            'amount' => $payload['amount'] ?? $payment->amount,
            'currency' => $payload['currency'] ?? $payment->currency,
            'metadata' => $payload,
        ]);

        // Update payment status based on event/status
        if ($event === 'payment.captured' || $status === 'captured' || $status === 'succeeded' || $status === 'success') {
            $payment->status = 'captured';
            $payment->provider_payment_id = $providerPaymentId;
            $payment->captured_at = now();
            $payment->save();
            // Mark booking paid if associated booking exists and was pending
            try {
                $booking = \App\Models\Booking::find($payment->booking_id);
                if ($booking && strtolower($booking->payment_status ?? '') === 'pending') {
                    $booking->update(['payment_status' => 'paid']);
                }
            } catch (\Throwable $e) {}
        } elseif ($event === 'payment.failed' || $status === 'failed') {
            $payment->status = 'failed';
            $payment->save();
        }

        return response()->json(['status' => 'ok']);
    }
}
