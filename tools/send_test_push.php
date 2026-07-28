<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Services\FirebaseMessagingService;

$tokenRow = DB::table('push_tokens')->orderBy('id','desc')->first();
if (!$tokenRow) {
    echo "No push_tokens rows found\n";
    exit(1);
}
$tokenRaw = $tokenRow->token;
$tokenPreview = strlen($tokenRaw) > 300 ? substr($tokenRaw,0,300).'...' : $tokenRaw;
echo "Found token id={$tokenRow->id}, user_id={$tokenRow->user_id}\n";
echo "token preview: $tokenPreview\n";

$trim = ltrim($tokenRaw);
if ((strlen($trim)>0 && ($trim[0]==='{' || $trim[0]==='['))) {
    echo "Token appears to be JSON (likely web push subscription). Cannot send via FCM token.\n";
    echo "Full token: \n" . $tokenRaw . "\n";
    exit(2);
}

try {
    $svc = $app->make(FirebaseMessagingService::class);
    $result = $svc->sendToToken($tokenRaw, 'Admin test', 'This is a test notification from Admin dashboard', ['source' => 'admin_test']);
    echo "Result: ";
    var_export($result);
    echo "\n";
} catch (Throwable $e) {
    echo "Exception: ".get_class($e)." -> ". $e->getMessage() ."\n";
    echo $e->getTraceAsString();
}

