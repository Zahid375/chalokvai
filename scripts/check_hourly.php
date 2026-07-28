<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$s = App\Models\FareSetting::current();
echo "hourly_rates: " . json_encode($s->hourly_rates) . PHP_EOL;
$p = new App\Services\PricingService();
echo "estimate(5h): " . $p->estimate(['service_type' => 'hourly', 'hours' => 5]) . PHP_EOL; 

// Create a temporary setting row to test classic vs plus
$tmp = App\Models\FareSetting::create([
	'hourly_rates' => [100,150,200,250,300,350,400,450,500,550,600,650],
	'plus_tier_markup' => 0.20,
	'one_way_discount' => 0,
]);
echo "temp hourly_rates: " . json_encode($tmp->hourly_rates) . PHP_EOL;
echo "classic (3h): " . $p->estimate(['service_type' => 'hourly', 'hours' => 3]) . PHP_EOL;
echo "plus (3h): " . $p->estimate(['service_type' => 'hourly', 'hours' => 3, 'pricing_tier' => 'plus']) . PHP_EOL;
