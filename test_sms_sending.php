<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\SmsService;

$smsService = app(SmsService::class);
$number = '01736813403'; // Test number provided by user
$message = 'SMS Success - Test from Laravel';

echo "Sending SMS to $number...\n";
$result = $smsService->sendSms($number, $message);

if ($result) {
    echo "Success!\n";
    print_r($result);
} else {
    echo "Failed! Check logs.\n";
}
