<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Services\WebPushService;

$row = DB::table('push_tokens')->where('platform','web-push')->orderBy('id','desc')->first();
if (!$row) {
    echo 'No web-push rows found' . PHP_EOL;
    exit(1);
}
echo 'Found push id=' . $row->id . ' user_id=' . $row->user_id . PHP_EOL;
echo 'token preview: ' . substr($row->token,0,200) . PHP_EOL;

$svc = $app->make(WebPushService::class);
$res = $svc->sendToSubscription($row->token, 'Admin webpush test', 'Hello from admin (web-push test)', ['source'=>'admin_test']);
var_export($res);
echo PHP_EOL;

