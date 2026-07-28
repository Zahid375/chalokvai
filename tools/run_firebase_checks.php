<?php
// Simple diagnostics to inspect .env Firebase entries and run send_test_push.php
echo "---- Reading .env ----\n";
$envPath = __DIR__ . '/../.env';
if (!file_exists($envPath)) {
    echo ".env not found at project root\n";
    exit(1);
}
$contents = file_get_contents($envPath);
preg_match('/^FIREBASE_CREDENTIALS=(.*)$/m', $contents, $m1);
preg_match('/^GOOGLE_APPLICATION_CREDENTIALS=(.*)$/m', $contents, $m2);
preg_match('/^FIREBASE_PROJECT_ID=(.*)$/m', $contents, $m3);
preg_match('/^FIREBASE_VAPID_KEY=(.*)$/m', $contents, $m4);
preg_match('/^FIREBASE_VAPID_PRIVATE=(.*)$/m', $contents, $m5);
preg_match('/^FIREBASE_API_KEY=(.*)$/m', $contents, $m6);

echo "FIREBASE_CREDENTIALS: " . ($m1[1] ?? '(not set)') . PHP_EOL;
echo "GOOGLE_APPLICATION_CREDENTIALS: " . ($m2[1] ?? '(not set)') . PHP_EOL;
echo "FIREBASE_PROJECT_ID: " . ($m3[1] ?? '(not set)') . PHP_EOL;
echo "FIREBASE_VAPID_KEY: " . ($m4[1] ? trim($m4[1]) : '(not set)') . PHP_EOL;
echo "FIREBASE_VAPID_PRIVATE: " . ($m5[1] ? substr(trim($m5[1]), 0, 10) . '...' : '(not set)') . PHP_EOL;
echo "FIREBASE_API_KEY: " . ($m6[1] ? trim($m6[1]) : '(not set)') . PHP_EOL;

$cred = null;
if (!empty($m1[1]))
    $cred = trim($m1[1], " \t\n\r\"'");
if (empty($cred) && !empty($m2[1]))
    $cred = trim($m2[1], " \t\n\r\"'");

if (!$cred) {
    echo "No credential path found in .env (FIREBASE_CREDENTIALS or GOOGLE_APPLICATION_CREDENTIALS)\n";
} else {
    echo "Credential path resolved: $cred\n";
    if (file_exists($cred)) {
        $stat = stat($cred);
        printf("File exists. Size: %d bytes, Perm: %o, Owner UID: %d\n", $stat['size'], $stat['mode'] & 0777, $stat['uid']);
        // Try to extract project_id from JSON
        $json = json_decode(file_get_contents($cred), true);
        if (is_array($json) && !empty($json['project_id'])) {
            echo "project_id in JSON: " . $json['project_id'] . PHP_EOL;
        } else {
            echo "project_id not found inside credential JSON\n";
        }
    } else {
        echo "Credential file not found at path: $cred\n";
    }
}

$manifestPath = __DIR__ . '/../public/manifest.json';
if (file_exists($manifestPath)) {
    echo "Manifest found: " . file_get_contents($manifestPath) . PHP_EOL;
} else {
    echo "Manifest NOT found at public/manifest.json\n";
}

echo "\n---- Running server-side test send (tools/send_test_push.php) ----\n";
passthru('php ' . escapeshellarg(__DIR__ . '/send_test_push.php'), $exitCode);
echo "send_test_push.php exited with code: $exitCode\n";

