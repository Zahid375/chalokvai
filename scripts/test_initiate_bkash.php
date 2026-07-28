<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$bookingId = 8;
$booking = \App\Models\Booking::find($bookingId);
if (! $booking) {
    echo "NO_BOOKING\n";
    exit(0);
}
$user = \App\Models\User::find($booking->user_id);
auth()->loginUsingId($user->id);

$response = app()->call('App\\Http\\Controllers\\Customer\\DashboardController@initiateBkash', ['id' => $booking->id]);

if ($response instanceof Illuminate\Http\RedirectResponse) {
    echo "REDIRECT: " . $response->getTargetUrl() . "\n";
} else {
    echo "RESPONSE_CLASS: " . get_class($response) . "\n";
    if (method_exists($response, 'getContent')) {
        echo "CONTENT: " . $response->getContent() . "\n";
    }
}
