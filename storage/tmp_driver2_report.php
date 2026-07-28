<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$driver = 2;
$commissionCalc = app(\App\Services\CommissionCalculator::class);
$bookings = DB::table('bookings')->where('driver_id',$driver)->where('booking_status','completed')->orderBy('completed_at')->get();

echo "Found " . count($bookings) . " completed bookings for driver $driver\n\n";

foreach($bookings as $b) {
    $fare = floatval($b->actual_fare ?? $b->estimated_fare ?? 0);
    $commissionData = $commissionCalc->calculate($fare);
    $commission = $commissionData['commission'] ?? 0;
    $theoreticalEarning = round($fare - $commission,2);

    // Ledger txs for this booking
    $txs = DB::table('driver_wallet_transactions')->where('driver_id',$driver)->where('booking_id',$b->id)->orderBy('created_at')->get();

    // Sum of commission-type debits for this booking (actual commission deducted from payment)
    $commissionTypes = ['commission','commission_settlement','commission_settlement_audit','commission_audit'];
    $commissionDeducted = DB::table('driver_wallet_transactions')
        ->where('driver_id',$driver)
        ->where('booking_id',$b->id)
        ->whereIn('type', $commissionTypes)
        ->where('direction','debit')
        ->sum('amount');
    $commissionDeducted = floatval($commissionDeducted ?? 0);

    // Net applied to wallet from txs for this booking
    $netForBooking = 0.0;
    $txList = [];
    foreach($txs as $t){
        if($t->direction == 'credit') $netForBooking += floatval($t->amount);
        elseif($t->direction == 'debit') $netForBooking -= floatval($t->amount);
        $txList[] = "{$t->id}:{$t->type}:{$t->direction}:" . number_format($t->amount,2) . "@{$t->created_at}";
    }

    // Wallet balance after this booking: ledger sum up to last tx or booking completed_at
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
    echo "  Platform commission (calc): " . number_format($commission,2) . "\n";
    echo "  Commission deducted from payment (debit txs on booking): " . number_format($commissionDeducted,2) . "\n";
    echo "  Driver theoretical earning (fare - commission): " . number_format($theoreticalEarning,2) . "\n";
    echo "  Net applied to wallet for this booking (tx credits - debits on booking): " . number_format($netForBooking,2) . "\n";
    echo "  Wallet balance after this booking: " . number_format($balanceAfter,2) . "\n";
    echo "  Ledger txs for booking: ";
    echo $txs->count() ? implode(', ', $txList) : 'none';
    echo "\n\n";
}
