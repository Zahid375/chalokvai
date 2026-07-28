<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
$driverId = $argv[1] ?? 4;
$dues = DB::table('driver_commission_dues')->where('driver_id', $driverId)->get();
echo "--- Commission Dues ---\n";
foreach ($dues as $d) {
    printf("id=%s booking_id=%s amount=%s remaining=%s created=%s\n", $d->id, $d->booking_id, $d->amount, $d->remaining, $d->created_at);
}
