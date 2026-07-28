<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$bk = new \App\Services\BkashService();
$token = $bk->getAccessToken();
echo "TOKEN:\n";
var_export($token);
echo "\n\n";
$res = $bk->createCheckout(8, 100, 'http://localhost/customer/payment/bkash/callback?booking_id=8');
echo "CREATE RESULT:\n";
var_export($res);
echo "\n";