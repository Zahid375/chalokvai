<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Jobs\CreditDriverBonusJob;

class CreditJobIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2025-11-25 12:00:00'));
        // Ensure minimal users table exists for foreign key constraints in wallet migrations
        if (!\Illuminate\Support\Facades\Schema::hasTable('users')) {
            \Illuminate\Support\Facades\Schema::create('users', function ($table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('email')->nullable();
                $table->string('password')->nullable();
                $table->string('role')->nullable();
                $table->timestamps();
            });
        }
        // Ensure driver_wallet_transactions has expected columns (idempotency_key, meta, external_reference) for tests
        if (\Illuminate\Support\Facades\Schema::hasTable('driver_wallet_transactions')) {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('driver_wallet_transactions', 'idempotency_key')) {
                \Illuminate\Support\Facades\Schema::table('driver_wallet_transactions', function ($table) {
                    $table->string('idempotency_key')->nullable()->after('created_at');
                    $table->string('external_reference')->nullable()->after('idempotency_key');
                    $table->text('meta')->nullable()->after('external_reference');
                });
            }
        }
        // Ensure minimal bookings table exists to satisfy FK constraints (nullable booking_id is referenced)
        if (!\Illuminate\Support\Facades\Schema::hasTable('bookings')) {
            \Illuminate\Support\Facades\Schema::create('bookings', function ($table) {
                $table->id();
                $table->unsignedBigInteger('driver_id')->nullable();
                $table->string('booking_status')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->decimal('actual_fare', 10, 2)->nullable();
                $table->string('payment_method')->nullable();
                $table->string('payment_status')->nullable();
                $table->timestamps();
            });
        }
    }

    public function test_credit_job_is_idempotent_and_marks_progress()
    {
        // use synthetic driver id (no users table required)
        $driverId = 9001;
        // create minimal user row to satisfy FK on driver_wallets
        DB::table('users')->insert([
            'id' => $driverId, 'name' => 'Integration Driver', 'email' => 'intdriver@example.com',
            'role' => 'driver', 'password' => bcrypt('secret'), 'created_at' => now(), 'updated_at' => now()
        ]);

        // create a progress row that is completed but not credited
        $progressId = DB::table('driver_bonus_progress')->insertGetId([
            'driver_id' => $driverId,
            'bonus_rule_id' => 777,
            'current_value' => 2,
            'percent' => 100,
            'meta' => json_encode(['amount' => 42]),
            'status' => 'completed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $job = new CreditDriverBonusJob($driverId, 777, 42.00);
        // run twice to test idempotency
        $job->handle(app(\App\Services\WalletService::class));
        $job->handle(app(\App\Services\WalletService::class));

        $txs = DB::table('driver_wallet_transactions')->where('driver_id', $driverId)->where('type', 'bonus')->get();
        $this->assertCount(1, $txs, 'only one bonus_credit transaction should be created');

        $progress = DB::table('driver_bonus_progress')->where('id', $progressId)->first();
        $this->assertNotNull($progress->credited_at, 'progress should be marked credited');
        $this->assertNotNull($progress->reward_transaction_id, 'progress should store reward_transaction_id');
    }
}


