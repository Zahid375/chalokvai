<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\DriverCommissionDue;
use App\Models\Booking;

class WalletService
{
    protected $commissionCalculator;

    public function __construct(CommissionCalculator $commissionCalculator)
    {
        $this->commissionCalculator = $commissionCalculator;
    }

    /**
     * Process a captured payment for a booking: settle outstanding dues FIFO, deduct current commission, credit remainder.
     * $payment is an instance of App\Models\Payment or array-like with booking_id, amount, currency
     */
    public function processTripPayment($payment, ?string $idempotencyKey = null)
    {
        // Normalize
        $paymentData = is_object($payment) ? $payment : (object)$payment;
        $driverId = $paymentData->driver_id ?? null;
        $bookingId = $paymentData->booking_id ?? null;
        $amount = floatval($paymentData->amount ?? 0);

        // Defensive: if payment record doesn't include driver_id or amount (some dev auto-capture
        // flows may only set captured_at), try to derive from booking to allow settlement to proceed.
        if ((empty($driverId) || $amount <= 0) && $bookingId) {
            try {
                $booking = Booking::find($bookingId);
                if ($booking) {
                    $driverId = $driverId ?? $booking->driver_id;
                    // prefer actual_fare if available
                    $amount = $amount > 0 ? $amount : floatval($booking->actual_fare ?? $booking->estimated_fare ?? 0);
                }
            } catch (\Throwable $__e) {
                // swallow and continue; will be handled by upstream checks
            }
        }

        if (!$driverId || $amount <= 0) return null;

        return DB::transaction(function () use ($driverId, $bookingId, $amount, $idempotencyKey, $paymentData) {
            // Prevent double processing using idempotency_key on transactions
            if ($idempotencyKey) {
                $existing = DB::table('driver_wallet_transactions')->where('idempotency_key', $idempotencyKey)->first();
                if ($existing) return $existing;
            }

            // Determine if booking is cash-paid (defensive) so final credit step can avoid updating wallet
            $isCashBooking = false;
            $booking = null;
            if (!empty($bookingId)) {
                try {
                    $booking = Booking::find($bookingId);
                    if ($booking && ($booking->payment_method ?? 'cash') === 'cash') {
                        $isCashBooking = true;
                    }
                } catch (\Throwable $_) {}
            }

            // We'll defer dues settlement for non-cash bookings until after other calculations
            // Determine dues set (we'll lock and iterate later when settling)
            $dues = DriverCommissionDue::where('driver_id', $driverId)
                ->whereIn('status', ['open','partially_settled'])
                ->orderBy('created_at')
                ->get();

            // 2. Commission is calculated, but for non-cash bookings we CREDIT the full captured amount
            //    to the driver's wallet first, then settle any outstanding dues (including the
            //    current trip's commission due) by debiting the wallet FIFO. For cash bookings we
            //    only create audit entries and create a commission due (handled elsewhere).
            $commissionCalc = $this->commissionCalculator->calculate($amount);
            $currentCommission = $commissionCalc['commission'] ?? 0;

            // Whether we should credit captures directly to wallet
            $creditCaptureToWallet = config('payments.credit_capture_to_wallet', false);

            if ($creditCaptureToWallet) {
                if ($isCashBooking) {
                    // For cash bookings, do NOT credit driver wallet; insert neutral audit ledger entry
                    try {
                        DB::table('driver_wallet_transactions')->insert([
                            'driver_id' => $driverId,
                            'booking_id' => $bookingId,
                            'type' => 'cash_collection_audit',
                            'direction' => 'neutral',
                            'amount' => round($amount - $currentCommission, 2),
                            'currency' => config('app.currency','BDT'),
                            'description' => 'Cash collected (audit)',
                            'created_at' => now(),
                            'idempotency_key' => $idempotencyKey ? $idempotencyKey . '_cash_audit' : null,
                            'meta' => json_encode(['fare' => $amount]),
                        ]);
                    } catch (\Throwable $__e) {
                        // swallow audit failures
                    }

                    // After recording cash collection audit, attempt to settle any outstanding dues
                    // using the driver's existing wallet balance (FIFO). This allows cash bookings
                    // to reduce driver's outstanding commission dues when they have wallet funds.
                    try {
                        $this->settleOutstandingDues($driverId, $idempotencyKey);
                    } catch (\Throwable $__s) {
                        // swallow settlement failures to avoid blocking payment processing
                    }
                } else {
                    // For non-cash bookings, CREDIT the full captured amount to wallet first.
                    // Use a clear transaction type so ledger shows the gross capture.
                    $this->applyTransaction($driverId, $amount, 'credit', 'fare_capture', $bookingId, $idempotencyKey ? $idempotencyKey . '_capture' : null, ['fare' => $amount]);
                }
            } else {
                // If not crediting to wallet, fall back to existing payout creation behavior using net amount
                $remainingAfterCommission = round($amount - $currentCommission, 2);
                if ($remainingAfterCommission > 0) {
                    try {
                        $existingPayout = null;
                        if ($bookingId) {
                            $existingPayout = DB::table('driver_payouts')
                                ->where('driver_id', $driverId)
                                ->where('status', 'pending')
                                ->where('destination', 'like', '%"booking_id":' . $bookingId . '%')
                                ->first();
                        }
                        if (!$existingPayout && $idempotencyKey) {
                            $existingPayout = DB::table('driver_payouts')
                                ->where('driver_id', $driverId)
                                ->where('status', 'pending')
                                ->where('destination', 'like', '%"idempotency_key":"' . $idempotencyKey . '"%')
                                ->first();
                        }
                        if (!$existingPayout) {
                            DB::table('driver_payouts')->insert([
                                'driver_id' => $driverId,
                                'amount' => $remainingAfterCommission,
                                'currency' => $paymentData->currency ?? config('app.currency','BDT'),
                                'destination' => json_encode(['booking_id' => $bookingId, 'idempotency_key' => $idempotencyKey, 'fare' => $amount, 'source' => 'capture']),
                                'status' => 'pending',
                                'requested_at' => now(),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    } catch (\Throwable $__p) {
                        // fallback to credit if payout creation fails
                        try {
                            $this->applyTransaction($driverId, $remainingAfterCommission, 'credit', 'ride_earning', $bookingId, $idempotencyKey ? $idempotencyKey . '_payout_fallback' : null, ['fare' => $amount]);
                        } catch (\Throwable $__px) {}
                    }
                } elseif ($remainingAfterCommission < 0) {
                    $this->applyTransaction($driverId, abs($remainingAfterCommission), 'debit', 'ride_shortfall', $bookingId, $idempotencyKey ? $idempotencyKey . '_shortfall' : null, ['fare' => $amount]);
                }
            }

            // 4. AFTER credit/payout/shortfall handling for non-cash bookings:
            // Attempt to settle outstanding dues using the materialized driver wallet balance.
            // This ensures non-cash captures first affect the driver's wallet and then dues
            // are settled from that wallet balance.
            if (! $isCashBooking) {
                try {
                    // Re-fetch and lock dues for update
                    $postDues = DriverCommissionDue::where('driver_id', $driverId)
                        ->whereIn('status', ['open','partially_settled'])
                        ->orderBy('created_at')
                        ->lockForUpdate()
                        ->get();

                    foreach ($postDues as $due) {
                        // Lock wallet row
                        $wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->lockForUpdate()->first();
                        $available = floatval(($wallet->balance ?? 0) - ($wallet->reserved_balance ?? 0));
                        if ($available <= 0) break;

                        $toApply = min($available, (float)$due->remaining);
                        if ($toApply <= 0) continue;

                        // Debit the wallet to settle due
                        $this->applyTransaction($driverId, $toApply, 'debit', 'commission_settlement', $due->booking_id, $idempotencyKey ? $idempotencyKey . '_postdue_' . $due->id : null, ['due_id' => $due->id]);

                        $due->remaining = round((float)$due->remaining - $toApply, 2);
                        if ($due->remaining <= 0) {
                            $due->status = 'settled';
                            $due->remaining = 0;
                        } else {
                            $due->status = 'partially_settled';
                        }
                        $due->save();
                    }
                } catch (\Throwable $_) {
                    // swallow to avoid stopping payment processing
                }
            }

            return true;
        });
    }

    /**
     * Apply a ledger transaction safely with idempotency
     * direction: 'credit' or 'debit'
     */
    public function applyTransaction(int $driverId, float $amount, string $direction, string $type, ?int $bookingId = null, ?string $idempotencyKey = null, array $meta = [])
    {
        \Illuminate\Support\Facades\Log::info('applyTransaction called', compact('driverId','amount','direction','type','bookingId','idempotencyKey'));

        return DB::transaction(function () use ($driverId, $amount, $direction, $type, $bookingId, $idempotencyKey, $meta) {
            // Idempotency: if key provided and exists, return existing
            if ($idempotencyKey) {
                $exists = DB::table('driver_wallet_transactions')->where('idempotency_key', $idempotencyKey)->first();
                if ($exists) return $exists;
            }

            // Ensure wallet row exists and lock it
            $wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->lockForUpdate()->first();
            if (!$wallet) {
                DB::table('driver_wallets')->insert(['driver_id' => $driverId, 'balance' => 0, 'currency' => config('app.currency','BDT'), 'updated_at' => now()]);
                $wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->lockForUpdate()->first();
            }

            // Booking-level dedupe: if no idempotency key but a transaction with same
            // driver_id, booking_id, type and direction already exists (and amount matches closely),
            // return existing to avoid duplicates from retries.
            if (!$idempotencyKey && $bookingId) {
                $existingBookingTx = DB::table('driver_wallet_transactions')
                    ->where('driver_id', $driverId)
                    ->where('booking_id', $bookingId)
                    ->where('type', $type)
                    ->where('direction', $direction)
                    ->orderByDesc('created_at')
                    ->first();
                if ($existingBookingTx) {
                    // compare amounts with small tolerance
                    $tolerance = 0.01;
                    if (abs(floatval($existingBookingTx->amount) - $amount) <= $tolerance) {
                        return $existingBookingTx;
                    }
                }
            }

            // Insert ledger entry
            $txId = DB::table('driver_wallet_transactions')->insertGetId([
                'driver_id' => $driverId,
                'booking_id' => $bookingId,
                'type' => $type,
                'direction' => $direction,
                'amount' => $amount,
                'currency' => $wallet->currency ?? config('app.currency','BDT'),
                'description' => ucfirst(str_replace('_',' ', $type)),
                'created_at' => now(),
                'idempotency_key' => $idempotencyKey,
                'meta' => json_encode($meta),
            ]);

            \Illuminate\Support\Facades\Log::info('Inserted wallet transaction', ['txId' => $txId, 'driverId' => $driverId, 'amount' => $amount, 'direction' => $direction, 'type' => $type]);

            // Update wallet balance
            if ($direction === 'credit') {
                DB::table('driver_wallets')->where('driver_id', $driverId)->update(['balance' => DB::raw('balance + ' . (float)$amount), 'updated_at' => now()]);
            } else {
                DB::table('driver_wallets')->where('driver_id', $driverId)->update(['balance' => DB::raw('balance - ' . (float)$amount), 'updated_at' => now()]);
            }

            return DB::table('driver_wallet_transactions')->where('id', $txId)->first();
        });
    }

    /**
     * Reserve funds for a withdraw request: increment reserved_balance and pending_withdrawals atomically.
     */
    public function reserveFunds(int $driverId, float $amount, ?string $idempotencyKey = null, array $meta = [])
    {
        return DB::transaction(function () use ($driverId, $amount, $idempotencyKey, $meta) {
            // lock wallet
            $wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->lockForUpdate()->first();
            if (!$wallet) {
                DB::table('driver_wallets')->insert(['driver_id' => $driverId, 'balance' => 0, 'reserved_balance' => 0, 'pending_withdrawals' => 0, 'currency' => config('app.currency','BDT'), 'updated_at' => now()]);
                $wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->lockForUpdate()->first();
            }

            // Increase reserved and pending
            DB::table('driver_wallets')->where('driver_id', $driverId)->update([
                'reserved_balance' => DB::raw('COALESCE(reserved_balance,0) + ' . (float)$amount),
                'pending_withdrawals' => DB::raw('COALESCE(pending_withdrawals,0) + ' . (float)$amount),
                'updated_at' => now(),
            ]);

            // Insert a ledger transaction to show hold (no balance change yet)
            $txId = DB::table('driver_wallet_transactions')->insertGetId([
                'driver_id' => $driverId,
                'booking_id' => null,
                'type' => 'withdraw_reserve',
                'direction' => 'debit', // indicates funds reserved
                'amount' => $amount,
                'currency' => $wallet->currency ?? config('app.currency','BDT'),
                'description' => 'Withdrawal reserved',
                'created_at' => now(),
                'idempotency_key' => $idempotencyKey,
                'meta' => json_encode($meta),
            ]);

            return DB::table('driver_wallet_transactions')->where('id', $txId)->first();
        });
    }

    /**
     * Finalize withdraw: deduct from balance and reserved_balance, decrement pending_withdrawals.
     */
    public function finalizeWithdraw(int $driverId, float $amount, ?string $idempotencyKey = null, array $meta = [])
    {
        return DB::transaction(function () use ($driverId, $amount, $idempotencyKey, $meta) {
            $wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->lockForUpdate()->first();
            if (!$wallet) throw new \Exception('Wallet not found for driver');

            // Insert ledger debit
            $tx = $this->applyTransaction($driverId, $amount, 'debit', 'withdrawal', null, $idempotencyKey, $meta);

            // Decrease reserved and pending
            DB::table('driver_wallets')->where('driver_id', $driverId)->update([
                'reserved_balance' => DB::raw('GREATEST(COALESCE(reserved_balance,0) - ' . (float)$amount . ', 0)'),
                'pending_withdrawals' => DB::raw('GREATEST(COALESCE(pending_withdrawals,0) - ' . (float)$amount . ', 0)'),
                'updated_at' => now(),
            ]);

            return $tx;
        });
    }

    /**
     * Create a commission due (for cash bookings)
     */
    public function createCommissionDue(int $driverId, ?int $bookingId = null, float $commissionAmount = 0.0, ?string $idempotencyKey = null, array $meta = [])
    {
        // idempotency check
        if ($idempotencyKey) {
            $existing = DriverCommissionDue::where('idempotency_key', $idempotencyKey)->first();
            if ($existing) return $existing;
        }

        return DriverCommissionDue::create([
            'driver_id' => $driverId,
            'booking_id' => $bookingId,
            'amount' => $commissionAmount,
            'remaining' => $commissionAmount,
            'status' => 'open',
            'idempotency_key' => $idempotencyKey,
            'meta' => $meta,
        ]);
    }

    /**
     * Settle outstanding commission dues for a driver using available wallet balance (FIFO).
     * This will fully settle earlier dues where possible and partially settle the next
     * due when balance is insufficient.
     *
     * Returns an array with keys: applied_total (float), settled_count (int), partially_settled_count (int)
     */
    public function settleOutstandingDues(int $driverId, ?string $idempotencyKey = null)
    {
        return DB::transaction(function () use ($driverId, $idempotencyKey) {
            $applied = 0.0;
            $settled = 0;
            $partial = 0;

            try {
                $dues = DriverCommissionDue::where('driver_id', $driverId)
                    ->whereIn('status', ['open','partially_settled'])
                    ->orderBy('created_at')
                    ->lockForUpdate()
                    ->get();

                foreach ($dues as $due) {
                    $wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->lockForUpdate()->first();
                    $available = floatval(($wallet->balance ?? 0) - ($wallet->reserved_balance ?? 0));
                    if ($available <= 0) break;

                    $toApply = min($available, (float)$due->remaining);
                    if ($toApply <= 0) continue;

                    // Debit wallet and record ledger
                    $this->applyTransaction($driverId, $toApply, 'debit', 'commission_settlement', $due->booking_id, $idempotencyKey ? $idempotencyKey . '_due_' . $due->id : null, ['due_id' => $due->id]);

                    $applied += $toApply;

                    $due->remaining = round((float)$due->remaining - $toApply, 2);
                    if ($due->remaining <= 0) {
                        $due->status = 'settled';
                        $due->remaining = 0;
                        $settled++;
                    } else {
                        $due->status = 'partially_settled';
                        $partial++;
                    }
                    $due->save();
                }
            } catch (\Throwable $_) {
                // swallow
            }

            return ['applied_total' => round($applied,2), 'settled_count' => $settled, 'partially_settled_count' => $partial];
        });
    }

    /**
     * Get available wallet balance (balance - reserved_balance)
     */
    public function getAvailableBalance(int $driverId): float
    {
        $wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->first();
        $balance = floatval($wallet->balance ?? 0);
        $reserved = floatval($wallet->reserved_balance ?? 0);
        return max(0.0, $balance - $reserved);
    }

    /**
     * Create a cash collection due for a driver when wallet is insufficient to settle collected cash.
     * Uses DriverCommissionDue table for storage with meta.type = 'cash_collection'.
     */
    public function createCashCollectionDue(int $driverId, ?int $bookingId = null, float $amount = 0.0, ?string $idempotencyKey = null, array $meta = [])
    {
        if ($idempotencyKey) {
            $existing = \App\Models\DriverCommissionDue::where('idempotency_key', $idempotencyKey)->first();
            if ($existing) return $existing;
        }
        $meta = array_merge($meta, ['type' => 'cash_collection']);
        return \App\Models\DriverCommissionDue::create([
            'driver_id' => $driverId,
            'booking_id' => $bookingId,
            'amount' => $amount,
            'remaining' => $amount,
            'status' => 'open',
            'idempotency_key' => $idempotencyKey,
            'meta' => $meta,
        ]);
    }
}
