<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$driver = 4;
$commissionCalc = app(\App\Services\CommissionCalculator::class);
$bookings = DB::table('bookings')->where('driver_id',$driver)->where('booking_status','completed')->orderBy('completed_at')->get();

echo "Found " . count($bookings) . " completed bookings for driver $driver\n\n";

foreach($bookings as $b) {
    $fare = floatval($b->actual_fare ?? $b->estimated_fare ?? 0);
    $commissionData = $commissionCalc->calculate($fare);
    $commission = $commissionData['commission'] ?? 0;

    $txs = DB::table('driver_wallet_transactions')->where('driver_id',$driver)->where('booking_id',$b->id)->orderBy('created_at')->get();
    $net = 0;
    foreach($txs as $t){
        if($t->direction == 'credit') $net += floatval($t->amount);
        elseif($t->direction == 'debit') $net -= floatval($t->amount);
    }

    $cutoff = $txs->count() ? $txs->last()->created_at : ($b->completed_at ?? $b->created_at);
    $ledgerSum = DB::table('driver_wallet_transactions')
        ->where('driver_id',$driver)
        ->where('created_at','<=',$cutoff)
        ->selectRaw("COALESCE(SUM(CASE WHEN direction='credit' THEN amount WHEN direction='debit' THEN -amount ELSE 0 END),0) as s")
        ->value('s');

    $balanceAfter = round(floatval($ledgerSum),2);

    echo "Booking ID: {$b->id}\n";
    echo "  Payment method: {$b->payment_method}\n";
    echo "  Fare: " . number_format($fare,2) . "\n";
    echo "  Commission: " . number_format($commission,2) . "\n";
    echo "  Driver earning (net from ledger for booking): " . number_format($net,2) . "\n";
    echo "  Wallet balance after this trip: " . number_format($balanceAfter,2) . "\n\n";
}
