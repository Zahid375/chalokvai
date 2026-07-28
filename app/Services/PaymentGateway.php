<?php

namespace App\Services;

use App\Models\Payment;

/**
 * Simple payment gateway abstraction.
 * Implement provider-specific integrations behind this interface.
 */
class PaymentGateway
{
    /**
     * Capture a payment. Return standardized array:
     * ['status' => 'succeeded'|'failed'|'captured', 'provider_payment_id' => '...', 'provider_attempt_id' => '...', 'amount' => 100.0, 'currency' => 'BDT', 'metadata' => []]
     */
    public function capture(Payment $payment): array
    {
        // Default stub: pretend capture succeeded synchronously for local testing.
        return [
            'status' => 'succeeded',
            'provider_payment_id' => 'prov_' . uniqid(),
            'provider_attempt_id' => 'attempt_' . uniqid(),
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'metadata' => ['stub' => true],
        ];
    }
}
