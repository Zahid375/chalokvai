<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$options = [];
foreach ($argv as $arg) {
    if (strpos($arg, '--booking=') === 0) $options['booking'] = intval(substr($arg, 10));
    if (strpos($arg, '--payment=') === 0) $options['payment'] = intval(substr($arg, 10));
}

if (empty($options)) {
    echo "Usage: php scripts/diagnose_settlement.php --booking=ID | --payment=ID\n";
    exit(1);
}

$bookingId = $options['booking'] ?? null;
$paymentId = $options['payment'] ?? null;

function kv($k, $v) { echo str_pad($k . ':', 20) . $v . "\n"; }

if ($bookingId) {
    echo "--- Booking diagnostics (id={$bookingId}) ---\n";
    $booking = DB::table('bookings')->where('id', $bookingId)->first();
    if (!$booking) { echo "Booking not found\n"; exit(1); }
    kv('booking_status', $booking->booking_status);
    kv('payment_method', $booking->payment_method);
    kv('driver_id', $booking->driver_id ?? 'NULL');

    // find payment rows
    $payments = DB::table('payments')->where('booking_id', $bookingId)->get();
    echo "\nPayments:\n";
    if ($payments->isEmpty()) {
        echo "  (no payment rows for booking)\n";
    } else {
        foreach ($payments as $p) {
            echo "  id={$p->id} status={$p->status} provider={$p->provider} provider_payment_id={$p->provider_payment_id} captured_at={$p->captured_at} attempt_id={$p->attempt_id}\n";
        }
    }

    // dues
    $dues = DB::table('driver_commission_dues')->where('booking_id', $bookingId)->get();
    echo "\nDues for booking:\n";
    if ($dues->isEmpty()) echo "  (no dues)\n";
    foreach ($dues as $d) {
        echo "  id={$d->id} amount={$d->amount} remaining={$d->remaining} status={$d->status} idempotency_key={$d->idempotency_key}\n";
    }

    // ledger entries
    $txs = DB::table('driver_wallet_transactions')->where('booking_id', $bookingId)->orderBy('created_at')->get();
    echo "\nLedger transactions for booking:\n";
    if ($txs->isEmpty()) echo "  (no ledger txs)\n";
    foreach ($txs as $t) {
        echo "  id={$t->id} type={$t->type} dir={$t->direction} amt={$t->amount} idempotency={$t->idempotency_key} meta={$t->meta}\n";
    }

    // idempotency collisions check
    echo "\nIdempotency collisions (payments attempts / txs):\n";
    foreach ($payments as $p) {
        if (!empty($p->attempt_id)) {
            $found = DB::table('driver_wallet_transactions')->where('idempotency_key', 'like', '%'. $p->attempt_id .'%')->get();
            if ($found->isEmpty()) {
                echo "  attempt_id={$p->attempt_id} -> no txs found\n";
            } else {
                echo "  attempt_id={$p->attempt_id} -> txs: ";
                foreach ($found as $f) echo $f->id . ',';
                echo "\n";
            }
        }
    }

    // heuristic: why settlement might not have run
    echo "\nHeuristics: Possible reasons settlement did not run:\n";
    if ($payments->isEmpty()) echo " - No payment present for booking to capture.\n";
    foreach ($payments as $p) {
        if ($p->status !== 'captured') echo " - Payment id={$p->id} status={$p->status} (not 'captured').\n";
        if (empty($p->provider_payment_id)) echo " - Payment id={$p->id} missing provider_payment_id (gateway id).\n";
    }
    if (empty($booking->driver_id)) echo " - Booking has no driver assigned, cannot settle.\n";
    if ($txs->isEmpty() && !$payments->isEmpty()) echo " - No ledger transactions exist for booking; capture and settlement likely not invoked or failed.\n";

    exit(0);
}

if ($paymentId) {
    echo "--- Payment diagnostics (id={$paymentId}) ---\n";
    $p = DB::table('payments')->where('id', $paymentId)->first();
    if (!$p) { echo "Payment not found\n"; exit(1); }
    kv('status', $p->status);
    kv('provider', $p->provider);
    kv('provider_payment_id', $p->provider_payment_id);
    kv('captured_at', $p->captured_at);
    kv('booking_id', $p->booking_id);
    kv('attempt_id', $p->attempt_id);

    // show booking
    if ($p->booking_id) {
        $b = DB::table('bookings')->where('id', $p->booking_id)->first();
        if ($b) {
            echo "\nBooking (from payment.booking_id):\n";
            kv('id', $b->id);
            kv('driver_id', $b->driver_id ?? 'NULL');
            kv('booking_status', $b->booking_status);
        }
    }

    // ledger txs with idempotency key matches
    echo "\nLedger txs with idempotency like attempt_id or payment id:\n";
    $candidates = [];
    if (!empty($p->attempt_id)) $candidates[] = $p->attempt_id;
    if (!empty($p->id)) $candidates[] = 'payment_' . $p->id;
    foreach ($candidates as $c) {
        $found = DB::table('driver_wallet_transactions')->where('idempotency_key', 'like', '%'. $c .'%')->get();
        echo " key={$c} => ";
        if ($found->isEmpty()) echo "(none)\n";
        else {
            foreach ($found as $f) echo $f->id . ',';
            echo "\n";
        }
    }

    echo "\nHeuristics: Possible reasons settlement did not run:\n";
    if ($p->status !== 'captured') echo " - Payment not captured (status={$p->status}).\n";
    if (empty($p->booking_id)) echo " - Payment has no booking_id; cannot derive driver.\n";
    if (!empty($p->booking_id) && empty($b->driver_id)) echo " - Booking has no driver assigned.\n";

    exit(0);
}

?>