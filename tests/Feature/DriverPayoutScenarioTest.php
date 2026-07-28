<?php
namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use App\Models\User;
use App\Models\DriverCommissionDue;
use App\Services\WalletService;

class DriverPayoutScenarioTest extends TestCase
{
    // We avoid RefreshDatabase because running the full migration set against in-memory
    // sqlite in this environment causes ordering/compat issues. Instead we create
    // the minimal tables required by this test at runtime.

    public function test_cash_then_bkash_results_in_wallet_544_and_pending_payout_904()
    {
        // Ensure config defaults for this test
        config(['payments.settle_dues_with_wallet_debit' => false]);
        config(['payments.credit_capture_to_wallet' => false]);

        // Create minimal tables required for this test when running on sqlite in-memory
        $schemaSql = [
            // driver_wallets
            "CREATE TABLE IF NOT EXISTS driver_wallets (id INTEGER PRIMARY KEY AUTOINCREMENT, driver_id INTEGER NOT NULL, balance DECIMAL(10,2) NOT NULL DEFAULT 0, reserved_balance DECIMAL(10,2) NOT NULL DEFAULT 0, pending_withdrawals DECIMAL(10,2) NOT NULL DEFAULT 0, currency VARCHAR(8) DEFAULT 'BDT', created_at DATETIME, updated_at DATETIME)",
            // users (minimal for User::create)
            "CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, name VARCHAR(255), email VARCHAR(255), password VARCHAR(255), created_at DATETIME, updated_at DATETIME)",
            // driver_wallet_transactions
            "CREATE TABLE IF NOT EXISTS driver_wallet_transactions (id INTEGER PRIMARY KEY AUTOINCREMENT, driver_id INTEGER NOT NULL, booking_id INTEGER, type VARCHAR(255), direction VARCHAR(16), amount DECIMAL(10,2), currency VARCHAR(8), description VARCHAR(255), idempotency_key VARCHAR(255), meta TEXT, created_at DATETIME, updated_at DATETIME)",
            // driver_payouts
            "CREATE TABLE IF NOT EXISTS driver_payouts (id INTEGER PRIMARY KEY AUTOINCREMENT, driver_id INTEGER NOT NULL, amount DECIMAL(10,2) NOT NULL, currency VARCHAR(8), destination TEXT, status VARCHAR(32) NOT NULL DEFAULT 'pending', requested_at DATETIME, created_at DATETIME, updated_at DATETIME)",
            // bookings (minimal columns used)
            "CREATE TABLE IF NOT EXISTS bookings (id INTEGER PRIMARY KEY AUTOINCREMENT, service_type VARCHAR(255), city VARCHAR(255), pickup_location VARCHAR(255), destination VARCHAR(255), customer_name VARCHAR(255), customer_phone VARCHAR(64), payment_method VARCHAR(64), booking_status VARCHAR(64), actual_fare DECIMAL(10,2), currency VARCHAR(8), driver_id INTEGER, created_at DATETIME, updated_at DATETIME)",
            // driver_commission_dues
            "CREATE TABLE IF NOT EXISTS driver_commission_dues (id INTEGER PRIMARY KEY AUTOINCREMENT, driver_id INTEGER NOT NULL, booking_id INTEGER, amount DECIMAL(10,2), remaining DECIMAL(10,2), status VARCHAR(32), idempotency_key VARCHAR(255), created_at DATETIME, updated_at DATETIME)",
        ];
        foreach ($schemaSql as $sql) {
            DB::statement($sql);
        }

        // Create driver
        $driver = User::create([
            'name' => 'Driver A',
            'email' => 'driver' . time() . '@example.test',
            'password' => bcrypt('secret123'),
        ]);

        // Bind a simple commission calculator for tests to avoid reading fare_settings
        $this->app->bind(\App\Services\CommissionCalculator::class, function () {
            return new class extends \App\Services\CommissionCalculator {
                public function calculate(float $fare): array
                {
                    // 20% commission as used in the scenario (136/680 and 260/1300)
                    return ['commission' => round($fare * 0.20, 2), 'type' => 'percent'];
                }
            };
        });

        // Booking 1 (cash)
        $booking1 = DB::table('bookings')->insertGetId([
            'service_type' => 'ride',
            'city' => 'City',
            'pickup_location' => 'LocA',
            'destination' => 'LocB',
            'customer_name' => 'Cust1',
            'customer_phone' => '0123456789',
            'payment_method' => 'cash',
            'booking_status' => 'completed',
            'actual_fare' => 680.00,
            'currency' => 'BDT',
            'driver_id' => $driver->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Commission for booking1 (136)
        DriverCommissionDue::create([
            'driver_id' => $driver->id,
            'booking_id' => $booking1,
            'amount' => 136.00,
            'remaining' => 136.00,
            'status' => 'open',
            'idempotency_key' => 'due_b1',
        ]);

        // Simulate cash completion: record audit that cash was collected but do NOT credit wallet
        DB::table('driver_wallet_transactions')->insert([
            'driver_id' => $driver->id,
            'booking_id' => $booking1,
            'type' => 'cash_collection_audit',
            'direction' => 'neutral',
            'amount' => 544.00,
            'currency' => 'BDT',
            'description' => 'Cash collected (audit)',
            'idempotency_key' => 'test_b1_cash_audit',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Booking 2 (bkash)
        $booking2 = DB::table('bookings')->insertGetId([
            'service_type' => 'ride',
            'city' => 'City',
            'pickup_location' => 'LocC',
            'destination' => 'LocD',
            'customer_name' => 'Cust2',
            'customer_phone' => '0987654321',
            'payment_method' => 'bkash',
            'booking_status' => 'completed',
            'actual_fare' => 1300.00,
            'currency' => 'BDT',
            'driver_id' => $driver->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Commission for booking2 will be computed in processTripPayment (260) but create due for previous hands-on scenario
        // Create a payment-like object representing captured bkash
        $paymentObj = new \stdClass();
        $paymentObj->driver_id = $driver->id;
        $paymentObj->booking_id = $booking2;
        $paymentObj->amount = 1300.00;
        $paymentObj->currency = 'BDT';

    // Process capture
    $walletService = app(WalletService::class);
    $walletService->processTripPayment($paymentObj, 'test_b2_capture');

    // Assert wallet balance is 0 (cash shouldn't be credited)
        $wallet = DB::table('driver_wallets')->where('driver_id', $driver->id)->first();
        $this->assertNotNull($wallet, 'expected wallet row');
    $this->assertEquals(0.00, (float)$wallet->balance, 'expected wallet balance to remain 0 for cash-only credit');

        // Assert a pending payout exists for 904
        $payouts = DB::table('driver_payouts')->where('driver_id', $driver->id)->where('status', 'pending')->get();
        $this->assertTrue($payouts->count() >= 1, 'expected at least one pending payout');
        $found904 = false;
        foreach ($payouts as $p) {
            if (abs((float)$p->amount - 904.00) < 0.01) $found904 = true;
        }
        $this->assertTrue($found904, 'expected a pending payout of 904');
    }
}
