<?php
$envPath = __DIR__ . '/../.env';
$bakPath = __DIR__ . '/../.env.bak';
if (file_exists($envPath)) {
    copy($envPath, $bakPath);
}
$public = 'BK3eP2FOnVBEvbOVzkCFtEifHa17epp5gKA8GMY2xzwfnbyCm9mA33wH-JFmwXIQdYWXjZjuAdJ0KJs6Pv45y8A';
$private = '1F4Mkq-jaUb7wM5mj31n42p5j36ofXDKRUqabjQmK-A';
$contents = file_exists($envPath) ? file_get_contents($envPath) : '';
if (preg_match('/^FIREBASE_VAPID_KEY=/m', $contents)) {
    $contents = preg_replace('/^FIREBASE_VAPID_KEY=.*$/m', 'FIREBASE_VAPID_KEY=' . $public, $contents);
} else {
    $contents .= PHP_EOL . 'FIREBASE_VAPID_KEY=' . $public . PHP_EOL;
}
if (preg_match('/^FIREBASE_VAPID_PRIVATE=/m', $contents)) {
    $contents = preg_replace('/^FIREBASE_VAPID_PRIVATE=.*$/m', 'FIREBASE_VAPID_PRIVATE=' . $private, $contents);
} else {
    $contents .= 'FIREBASE_VAPID_PRIVATE=' . $private . PHP_EOL;
}
file_put_contents($envPath, $contents);
echo "Wrote VAPID keys to .env (backup .env.bak)\n";
echo "Resulting lines:\n";
foreach (explode(PHP_EOL, $contents) as $line) {
    if (strpos($line, 'FIREBASE_VAPID_') === 0) echo $line . PHP_EOL;
}

