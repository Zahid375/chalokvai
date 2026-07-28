<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$driver = $argv[1] ?? 4;

function printRows($label, $rows) {
    echo "=== $label ===\n";
    foreach ($rows as $r) {
        $arr = (array)$r;
        echo json_encode($arr, JSON_PRETTY_PRINT) . "\n";
    }
    echo "\n";
}

// bookings (so we can see payment_method)
$bookings = DB::select('select id,booking_status,payment_method,actual_fare,created_at from bookings where driver_id=? order by created_at desc', [$driver]);
$payments = DB::select('select id,booking_id,amount,status,provider,provider_payment_id,created_at from payments where booking_id in (select id from bookings where driver_id=?) order by created_at desc', [$driver]);
$dues = DB::select('select id,booking_id,amount,remaining,status,created_at from driver_commission_dues where driver_id=? order by created_at desc', [$driver]);
$txs = DB::select('select id,booking_id,type,direction,amount,meta,created_at from driver_wallet_transactions where driver_id=? order by created_at desc', [$driver]);

printRows('BOOKINGS', $bookings);
printRows('PAYMENTS', $payments);
printRows('DUES', $dues);
printRows('LEDGER_TRANSACTIONS', $txs);

?>
