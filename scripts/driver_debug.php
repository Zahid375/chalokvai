<?php
// scripts/driver_debug.php
// Bootstraps Laravel and prints booking + wallet transaction info for a driver
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$driverId = $argv[1] ?? 4;
$start = $argv[2] ?? null;
$end = $argv[3] ?? null;

echo "Driver debug for driver_id={$driverId}\n";

$bookingsQuery = DB::table('bookings')->where('driver_id', $driverId)->where('booking_status', 'completed');
if ($start && $end) {
    $bookingsQuery->whereBetween('completed_at', [$start, $end]);
}
$bookings = $bookingsQuery->orderByDesc('completed_at')->get();

echo "--- Bookings (completed) ---\n";
foreach ($bookings as $b) {
    $fare = $b->actual_fare ?? $b->estimated_fare;
    printf("id=%s method=%s fare=%s completed=%s\n", $b->id, $b->payment_method ?? 'NULL', $fare ?? 'NULL', $b->completed_at ?? 'NULL');
}

$totalEarnings = DB::table('bookings')->where('driver_id', $driverId)->where('booking_status', 'completed')
    ->when($start && $end, function($q) use ($start,$end){
        $q->whereBetween('completed_at', [$start,$end]);
    })->sum(DB::raw('COALESCE(actual_fare, estimated_fare, 0)'));

printf("\nTotalEarnings: %s\n", $totalEarnings);

$cashCredited = DB::table('driver_wallet_transactions as t')
    ->join('bookings as b', 't.booking_id', '=', 'b.id')
    ->where('t.driver_id', $driverId)
    ->where('t.type', 'ride_earning')
    ->where('t.direction', 'credit')
    ->where('b.payment_method', 'cash')
    ->sum('t.amount');

printf("CashCredited (ledger join): %s\n", $cashCredited);

$wallet = DB::table('driver_wallets')->where('driver_id', $driverId)->first();
printf("Wallet balance: %s reserved: %s\n", $wallet->balance ?? 0, $wallet->reserved_balance ?? 0);

$txs = DB::table('driver_wallet_transactions')->where('driver_id', $driverId)->orderByDesc('created_at')->limit(200)->get();
echo "\n--- Recent driver_wallet_transactions (latest 200) ---\n";
foreach ($txs as $t) {
    printf("id=%s booking_id=%s type=%s dir=%s amt=%s meta=%s created=%s\n", $t->id, $t->booking_id ?? 'NULL', $t->type ?? 'NULL', $t->direction ?? 'NULL', $t->amount ?? 'NULL', $t->meta ?? 'NULL', $t->created_at ?? 'NULL');
}

echo "\nDone.\n";
