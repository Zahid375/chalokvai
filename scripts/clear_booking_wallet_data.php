<?php
// scripts/clear_booking_wallet_data.php
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    echo "Cannot find $autoload; run composer install first.\n";
    exit(1);
}
require $autoload;

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$tables = [
    'booking_events',
    'booking_locations',
    'bookings',
    'payments',
    'payment_attempts',
    'driver_wallet_transactions',
    'driver_wallets',
    'driver_commission_dues',
    'withdraw_requests'
];

echo "Disabling foreign key checks...\n";
DB::statement('SET FOREIGN_KEY_CHECKS=0');

foreach ($tables as $t) {
    try {
        DB::table($t)->truncate();
        echo "Truncated: $t\n";
    } catch (\Throwable $e) {
        echo "Failed to truncate $t: " . $e->getMessage() . "\n";
    }
}

DB::statement('SET FOREIGN_KEY_CHECKS=1');

echo "Done.\n";
