<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Deactivating existing web-push tokens...\n";
$affected = DB::table('push_tokens')->where('platform', 'web-push')->where('is_active', 1)->update(['is_active' => 0]);
echo "Rows updated: " . $affected . "\n";

