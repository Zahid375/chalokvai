<?php
use App\Models\SmsTemplate;

echo "Testing SMS Template Message Generation...\n";

$slug = 'driver_invite';
$data = [
    'url' => 'http://localhost/driver/login',
    'referral_code' => 'ABC12345',
    'driver_name' => 'Test Driver'
];

$message = SmsTemplate::getMessage($slug, $data);

if ($message) {
    echo "Message generated successfully:\n";
    echo $message . "\n";
    if (strpos($message, 'http://localhost/driver/login') !== false) {
        echo "URL replacement confirmed.\n";
    } else {
        echo "URL replacement FAILED.\n";
    }
} else {
    echo "Failed to generate message. Template may be missing or inactive.\n";
    $t = SmsTemplate::where('slug', $slug)->first();
    if ($t) {
        echo "Template exists. Status: " . $t->status . "\n";
    } else {
        echo "Template with slug '$slug' does not exist.\n";
    }
}
