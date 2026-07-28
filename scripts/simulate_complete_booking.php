<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

$bookingId = $argv[1] ?? 2;
$driverId = $argv[2] ?? 4;

// Simulate authentication as driver
$user = App\Models\User::find($driverId);
Auth::login($user);

$controller = new App\Http\Controllers\Driver\DashboardController();

$request = Request::create("/driver/bookings/{$bookingId}/status", 'POST', ['status' => 'completed']);
$response = $controller->updateTripStatus($request, $bookingId);

echo "Response: ";
print_r($response->getData());

?>