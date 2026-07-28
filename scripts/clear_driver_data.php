<?php
// Boot the framework and run truncate on booking/wallet related tables
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Starting clear_driver_data script\n";

$tables = [
    'payment_attempts',
    'payments',
    'booking_events',
    'bookings',
    'driver_wallet_transactions',
    'driver_commission_dues',
    'driver_wallets',
];

try {
    DB::statement('SET FOREIGN_KEY_CHECKS=0');
    foreach ($tables as $t) {
        if (DB::getSchemaBuilder()->hasTable($t)) {
            DB::table($t)->truncate();
            echo "Truncated: $t\n";
        } else {
            echo "Skipped (no table): $t\n";
        }
    }
    echo "Clear completed successfully.\n";
} catch (\Throwable $e) {
    echo "Error during clear: " . $e->getMessage() . "\n";
    // attempt to re-enable foreign keys before exiting
    try { DB::statement('SET FOREIGN_KEY_CHECKS=1'); } catch (\Throwable $__) {}
    exit(1);
} finally {
    // ensure FK checks are re-enabled
    try { DB::statement('SET FOREIGN_KEY_CHECKS=1'); } catch (\Throwable $__) {}
}

return 0;
