<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TripPaymentService
{
    /**
     * Finalize trip payment: create commission due, handle wallet/ledger based on payment method,
     * and fire bonus event. Idempotent using provided key.
     *
     * @param Booking $booking
     * @param Payment|null $payment
     * @param string|null $idempotencyKey
     * @return array
     */
    public function finalize(Booking $booking, ?Payment $payment = null, ?string $idempotencyKey = null): array
    {
        $result = [
            'commissionDueCreated' => false,
            'ledgerEntryId' => null,
            'walletCredited' => false,
            'bonusEventFired' => false,
            'warnings' => [],
        ];

        try {
            $fareAmount = (float) ($booking->actual_fare ?? $booking->estimated_fare ?? 0);
            $walletService = app(WalletService::class);
            $commissionCalc = app(CommissionCalculator::class);
            $calc = $commissionCalc->calculate($fareAmount);
            $commission = $calc['commission'] ?? 0;

            // Build idempotency key if not provided
            if (!$idempotencyKey) {
                $idempotencyKey = ($payment->idempotency_key ?? null) ?: ('booking_' . $booking->id . '_' . optional($booking->completed_at)->timestamp);
            }

            // Create commission due (idempotent)
            try {
                $walletService->createCommissionDue($booking->driver_id, $booking->id, $commission, $idempotencyKey . '_due', ['fare' => $fareAmount]);
                $result['commissionDueCreated'] = true;
            } catch (\Throwable $e) {
                $result['warnings'][] = 'commission_due_failed';
            }

            $method = strtolower($booking->payment_method ?? 'cash');
            if ($method === 'cash') {
                // Cash: settle cash collection first using available wallet (no negative balance)
                // Then create commission due and settle from any remaining wallet balance.
                try {
                    DB::table('driver_wallet_transactions')->insert([
                        'driver_id' => $booking->driver_id,
                        'booking_id' => $booking->id,
                        'type' => 'cash_collection_audit',
                        'direction' => 'neutral',
                        'amount' => $fareAmount,
                        'currency' => config('app.currency','BDT'),
                        'description' => 'Cash collected (audit)',
                        'created_at' => now(),
                        'idempotency_key' => $idempotencyKey ? $idempotencyKey . '_cash_audit' : null,
                        'meta' => json_encode(['fare' => $fareAmount]),
                    ]);
                    $result['ledgerEntryId'] = $idempotencyKey ? $idempotencyKey . '_cash_audit' : null;
                } catch (\Throwable $e) {
                    $result['warnings'][] = 'ledger_insert_failed';
                }

                // 1) Cash collection settlement: debit wallet up to available, remainder becomes cash_collection_due
                try {
                    $available = $walletService->getAvailableBalance((int)$booking->driver_id);
                    $applyCash = min((float)$available, (float)$fareAmount);
                    if ($applyCash > 0) {
                        $walletService->applyTransaction(
                            (int)$booking->driver_id,
                            (float)$applyCash,
                            'debit',
                            'cash_collection_settlement',
                            (int)$booking->id,
                            $idempotencyKey ? $idempotencyKey . '_cash_settle' : null,
                            ['booking_id' => $booking->id]
                        );
                    }
                    $cashRemainder = round((float)$fareAmount - (float)$applyCash, 2);
                    if ($cashRemainder > 0) {
                        $walletService->createCashCollectionDue((int)$booking->driver_id, (int)$booking->id, $cashRemainder, $idempotencyKey ? $idempotencyKey . '_cash_due' : null, ['fare' => $fareAmount]);
                    }
                } catch (\Throwable $e) {
                    $result['warnings'][] = 'cash_settlement_failed';
                }

                // 2) Commission: create due and settle from any remaining wallet balance
                try {
                    $walletService->createCommissionDue((int)$booking->driver_id, (int)$booking->id, (float)$commission, $idempotencyKey ? $idempotencyKey . '_due' : null, ['fare' => $fareAmount]);
                    // settle dues (commission and any prior ones) using available wallet
                    $walletService->settleOutstandingDues((int)$booking->driver_id, $idempotencyKey ? $idempotencyKey . '_commission' : null);
                    $result['commissionDueCreated'] = true;
                } catch (\Throwable $e) {
                    $result['warnings'][] = 'commission_due_failed';
                }
            } else {
                // Non-cash: process payment and credit wallet (or create payout) even if Payment record is absent
                try {
                    // Build a stable idempotency key for non-cash captures
                    $stableIdem = $payment && $payment->id ? ('payment_' . $payment->id) : ('booking_' . $booking->id . '_capture');
                    // Allow processing with synthetic payment data when $payment is null
                    $paymentData = $payment ?: [
                        'booking_id' => $booking->id,
                        'driver_id' => $booking->driver_id,
                        'amount' => (float) ($booking->actual_fare ?? $booking->estimated_fare ?? 0),
                        'currency' => $booking->currency ?? config('app.currency','BDT'),
                    ];

                    $walletService->processTripPayment($paymentData, $stableIdem);
                    $result['walletCredited'] = true;
                    // After non-cash capture, settle both cash_collection and commission dues as much as possible
                    try {
                        $walletService->settleOutstandingDues((int)$booking->driver_id, $stableIdem . '_post_settle');
                    } catch (\Throwable $_) {}
                } catch (\Throwable $e) {
                    $result['warnings'][] = 'process_payment_failed';
                    try {
                        // Fallback to job dispatch
                        dispatch(new \App\Jobs\CapturePaymentJob($payment?->id));
                    } catch (\Throwable $e2) {
                        $result['warnings'][] = 'capture_job_dispatch_failed';
                    }
                }
            }

            // Fire bonus event
            try {
                event(new \App\Events\BookingCompleted($booking->driver_id, $booking->id));
                $result['bonusEventFired'] = true;
            } catch (\Throwable $e) {
                $result['warnings'][] = 'bonus_event_failed';
            }
        } catch (\Throwable $e) {
            Log::error('TripPaymentService finalize error', ['booking_id' => $booking->id, 'error' => $e->getMessage()]);
            $result['warnings'][] = 'fatal_error';
        }

        return $result;
    }
}
