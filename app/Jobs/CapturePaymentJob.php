<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use App\Services\PaymentGateway;
use App\Services\WalletService;
use Illuminate\Support\Facades\Log;

class CapturePaymentJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $paymentId;

    public $tries = 3;
    public $backoff = [30, 120, 300];

    public function __construct($paymentId)
    {
        $this->paymentId = $paymentId;
    }

    public function handle(PaymentGateway $gateway)
    {
        $payment = Payment::find($this->paymentId);
        if (!$payment) return;

        // Only attempt capture when payment is pending/authorized
        if (!in_array($payment->status, ['pending','authorized'])) return;

        // Use gateway to capture; gateway should return an array with status and provider ids
        $result = $gateway->capture($payment);

        // Create a payment attempt record
        $attempt = PaymentAttempt::create([
            'payment_id' => $payment->id,
            'booking_id' => $payment->booking_id,
            'user_id' => $payment->user_id,
            'provider' => $payment->provider,
            'provider_attempt_id' => $result['provider_attempt_id'] ?? null,
            'type' => 'capture',
            'status' => $result['status'] ?? 'failed',
            'amount' => $result['amount'] ?? $payment->amount,
            'currency' => $result['currency'] ?? $payment->currency,
            'metadata' => $result['metadata'] ?? null,
        ]);

        if (($result['status'] ?? null) === 'succeeded' || ($result['status'] ?? null) === 'captured') {
            $payment->status = 'captured';
            $payment->provider_payment_id = $result['provider_payment_id'] ?? $payment->provider_payment_id;
            $payment->captured_at = now();
            $payment->save();
            // After capture succeeded, process trip-level settlement (settle dues, deduct commission, credit driver)
            try {
                $walletService = app(WalletService::class);
                // use provider_attempt_id or attempt id as idempotency key
                $idempotencyKey = $attempt->provider_attempt_id ?? ('payment_attempt_' . $attempt->id);
                $walletService->processTripPayment($payment, $idempotencyKey);
            } catch (\Throwable $__proc) {
                // don't break capture, but log/ignore; reconciliation will catch any drift
                Log::error('Wallet settlement failed for payment ' . $payment->id . ': ' . $__proc->getMessage());
            }
        } else {
            // For failures, mark failed and let retry/backoff handle retries
            $payment->status = 'failed';
            $payment->save();
            // Optionally throw to allow job retry
            throw new \Exception('Capture failed');
        }
    }
}
