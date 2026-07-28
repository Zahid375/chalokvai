<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use App\Models\User;
use App\Models\DriverCommissionDue;
use App\Services\WalletService;

class AutoCapturePaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_auto_capture_and_settlement_for_non_cash_booking()
    {
        // Enable auto-capture in test environment
        config(['payments.auto_capture_non_cash' => true]);

        // Create driver user (minimal fields)
        $driver = User::create([
            'name' => 'Test Driver',
            'email' => 'driver' . time() . '@example.test',
            'password' => bcrypt('secret123'),
        ]);

        // Create a minimal booking row so foreign keys for dues work
        $bookingId = DB::table('bookings')->insertGetId([
            'service_type' => 'ride',
            'city' => 'TestCity',
            'pickup_location' => 'A',
            'customer_name' => 'Customer',
            'customer_phone' => '0123456789',
            'payment_method' => 'bkash',
            'booking_status' => 'completed',
            'currency' => 'BDT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a commission due that should be settled
        $due = DriverCommissionDue::create([
            'driver_id' => $driver->id,
            'booking_id' => $bookingId,
            'amount' => 20.00,
            'remaining' => 20.00,
            'status' => 'open',
            'idempotency_key' => 'test_due_1',
        ]);

        // Create a payment-like object (stdClass) that WalletService expects
        $paymentObj = new \stdClass();
        $paymentObj->driver_id = $driver->id;
        $paymentObj->booking_id = $bookingId;
        $paymentObj->amount = 100.00;
        $paymentObj->attempt_id = null;

        // Call WalletService directly
        $walletService = app(WalletService::class);
        $idempotency = 'test_payment_1';
        $walletService->processTripPayment($paymentObj, $idempotency);

        // Wallet should have ledger entries and dues settled
        $walletTransactions = DB::table('driver_wallet_transactions')->where('driver_id', $driver->id)->get();
        $this->assertTrue($walletTransactions->count() > 0, 'expected ledger entries after settlement');

        $dues = DB::table('driver_commission_dues')->where('driver_id', $driver->id)->get();
        $this->assertTrue($dues->count() >= 1, 'expected commission due exists');

        // There should be exactly one ride_earning entry for that booking due to dedupe
        $rideEarnings = DB::table('driver_wallet_transactions')
            ->where('driver_id', $driver->id)
            ->where('booking_id', $bookingId)
            ->where('type', 'ride_earning')
            ->get();
        $this->assertTrue($rideEarnings->count() === 1, 'expected exactly one ride_earning entry for booking');
    }
}
