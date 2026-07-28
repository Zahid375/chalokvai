<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
$driver = 2;
$bookings = DB::table('bookings')->where('driver_id',$driver)->where('booking_status','completed')->orderBy('completed_at')->get();
echo "Found " . count($bookings) . " completed bookings for driver $driver\n";
foreach($bookings as $b) {
    echo "Booking: {$b->id} method={$b->payment_method} fare={$b->actual_fare}\n";
}
