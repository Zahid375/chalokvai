<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Render welcome view (may require controllers variables, so we'll directly compose the snippet as the blade would)
$fare = null;
$js = json_encode($fare ?? [
    'hourly_rates' => array_fill(0,12,200),
    'plusMarkup' => 0.1,
    'oneWayDiscount' => 0.3,
], JSON_UNESCAPED_SLASHES);

echo "FARE_SETTINGS snippet: \n" . $js . PHP_EOL;
