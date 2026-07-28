<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$bookingId = $argv[1] ?? 2; // booking 2 from earlier
$driverId = $argv[2] ?? 4;

// Find payment for booking
$payment = DB::table('payments')->where('booking_id', $bookingId)->first();
if (!$payment) {
    echo "No payment found for booking $bookingId\n";
    exit(1);
}

echo "Before: payment status={$payment->status}, provider_payment_id={$payment->provider_payment_id}\n";

// Update payment to captured
$providerPaymentId = 'dev_manual_capture_' . time();
DB::table('payments')->where('id', $payment->id)->update([
    'status' => 'captured',
    'provider_payment_id' => $providerPaymentId,
    'captured_at' => date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s'),
]);

// Reload as Eloquent Payment model so WalletService gets expected object
/** @var \App\Models\Payment|null $paymentModel */
$paymentModel = \App\Models\Payment::find($payment->id);
if (!$paymentModel) {
    echo "Could not load Payment model for id {$payment->id}\n";
    exit(1);
}

// Prepare idempotency key (use attempt_id if present)
$idempotencyKey = ($paymentModel->attempt_id ?? null) ?: ('dev_manual_capture_' . $paymentModel->id . '_' . time());

echo "PaymentModel driver_id={$paymentModel->driver_id} booking_id={$paymentModel->booking_id} amount={$paymentModel->amount}\n";

// show any existing transactions with similar idempotency_key
$existingTxs = DB::table('driver_wallet_transactions')->where('idempotency_key', 'like', $idempotencyKey . '%')->get();
if ($existingTxs->count()) {
    echo "Found existing txs with idempotency prefix {$idempotencyKey}:\n";
    foreach ($existingTxs as $t) {
        echo "tx id={$t->id} type={$t->type} idempotency_key={$t->idempotency_key} amount={$t->amount}\n";
    }
} else {
    echo "No existing txs with idempotency prefix {$idempotencyKey}\n";
}

// Print dues before settlement
$duesBefore = DB::table('driver_commission_dues')->where('driver_id', $driverId)->get();
echo "Dues before:\n";
foreach ($duesBefore as $d) {
    echo "id={$d->id} booking_id={$d->booking_id} amount={$d->amount} remaining={$d->remaining} status={$d->status}\n";
}

// Call WalletService::processTripPayment via container
$walletService = $app->make(\App\Services\WalletService::class);
try {
    // Ensure payment object has driver_id (some setups store driver on booking)
    if (empty($paymentModel->driver_id)) {
        $booking = \App\Models\Booking::find($paymentModel->booking_id);
        if ($booking && !empty($booking->driver_id)) {
            $paymentModel->driver_id = $booking->driver_id;
            echo "Attached driver_id {$paymentModel->driver_id} from booking\n";
        } else {
            echo "No driver found for booking {$paymentModel->booking_id}; cannot settle.\n";
        }
    }
    $walletService->processTripPayment($paymentModel, $idempotencyKey);
    echo "processTripPayment executed.\n";
} catch (\Throwable $e) {
    echo "processTripPayment error: " . $e->getMessage() . "\n";
}

// Show dues and ledger after
$duesAfter = DB::table('driver_commission_dues')->where('driver_id', $driverId)->get();
echo "Dues after:\n";
foreach ($duesAfter as $d) {
    echo "id={$d->id} booking_id={$d->booking_id} amount={$d->amount} remaining={$d->remaining} status={$d->status}\n";
}

// Ledger entries for driver
$txs = DB::table('driver_wallet_transactions')->where('driver_id', $driverId)->orderBy('created_at','desc')->get();

echo "Ledger transactions:\n";
foreach ($txs as $t) {
    echo "id={$t->id} booking_id={$t->booking_id} type={$t->type} direction={$t->direction} amount={$t->amount} meta={$t->meta}\n";
}

// Wallet balance
$wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->first();
echo "Wallet row: "; print_r($wallet);

echo "Done.\n";

?>