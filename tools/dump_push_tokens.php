<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$rows = DB::table('push_tokens')->get();
$out = [];
foreach ($rows as $r) {
    $token = $r->token;
    $trim = ltrim($token);
    $isJson = (is_string($token) && strlen($trim) && ($trim[0] === '{' || $trim[0] === '['));
    $out[] = [
        'id' => $r->id,
        'user_id' => $r->user_id,
        'platform' => $r->platform,
        'is_json' => $isJson,
        'token_preview' => strlen($token) > 120 ? substr($token,0,120).'...' : $token,
        'is_active' => (bool)$r->is_active,
        'last_seen_at' => $r->last_seen_at,
    ];
}

echo json_encode($out, JSON_PRETTY_PRINT);

