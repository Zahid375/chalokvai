<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make('Illuminate\\Contracts\\Console\\Kernel');
$kernel->bootstrap();
$db = $app->make('db');
$rows = $db->select('SHOW INDEX FROM bookings');
echo 'Indexes on bookings:' . PHP_EOL;
foreach ($rows as $r) {
    echo implode(' | ', (array) $r) . PHP_EOL;
}


