<?php
use App\Models\SmsTemplate;

$t = SmsTemplate::find(3);
if (!$t) {
    echo "Template 3 not found!\n";
    exit;
}

echo "Template 3 Content: " . $t->content . "\n";
echo "Template 3 Slug: " . $t->slug . "\n";

if ($t->slug !== 'driver_invite') {
    echo "WARNING: Template 3 does not have the expected slug 'driver_invite'. It has: " . $t->slug . "\n";
}

$data = [
    'url' => 'http://example.com/login',
    'referral_code' => 'TESTCODE123',
    'driver_name' => 'John Doe'
];

$message = SmsTemplate::getMessage($t->slug, $data);
echo "\nGenerated Message:\n" . $message . "\n";
