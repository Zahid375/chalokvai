<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\BonusEvaluator;
use App\Jobs\CreditDriverBonusJob;
use App\Jobs\EvaluateDriverBonusJob;

class BonusEvaluationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Use a deterministic "now"
        Carbon::setTestNow(Carbon::parse('2025-11-25 12:00:00'));
    }

    /** @return \App\Repositories\BonusRepository */
    protected function makeFakeRepo(array $overrides = [])
    {
        // simple fake repository implemented as a local class
        return new class($overrides) {
            protected $overrides;
            public function __construct($overrides = []) { $this->overrides = $overrides; }
            public function getActiveNonExpiredRules() {
                return collect($this->overrides['rules'] ?? []);
            }
            public function countDriverCompletedBetween($driverId, $start = null, $end = null) {
                return $this->overrides['countBetween']($driverId, $start, $end) ?? 0;
            }
            public function sumDriverEarningsBetween($driverId, $start = null, $end = null) {
                return $this->overrides['sumBetween']($driverId, $start, $end) ?? 0;
            }
            public function getRecentRatingsBetween($driverId, $maxN, $start = null, $end = null) {
                return collect($this->overrides['ratingsBetween']($driverId, $maxN, $start, $end) ?? []);
            }
        };
    }

    public function test_trips_count_respects_activation_and_period_window()
    {
        $driverId = 1000;
        $activatedAt = Carbon::now()->subDay();
        $rule = (object)[
            'id' => 101,
            'name' => 'Test trips',
            'type' => 'trips_count',
            'threshold' => 2,
            'period_days' => 2,
            'number_of_rides' => null,
            'reward_amount' => 100,
            'activated_at' => $activatedAt->toDateTimeString()
        ];

        $fake = $this->makeFakeRepo([
            'rules' => [$rule],
            'countBetween' => function($driverIdArg, $start, $end) use ($activatedAt) {
                // pretend there are 2 bookings in window after activation for our driver
                return 2;
            },
        ]);

        $evaluator = new BonusEvaluator($fake);
        $bonuses = $evaluator->evaluateForDriver($driverId);
        $found = collect($bonuses)->firstWhere('bonus_rule_id', 101);
        $this->assertNotNull($found);
        $this->assertEquals(2, (int)$found->current);
        $this->assertEquals(2, (int)$found->target);
        $this->assertEquals(100, (int)$found->percent);
    }

    public function test_credit_job_idempotency_applies_transaction_once()
    {
        $driverId = 4000;

        // create a driver_bonus_progress row showing completed but not credited
        $progressId = DB::table('driver_bonus_progress')->insertGetId([
            'driver_id' => $driverId,
            'bonus_rule_id' => 999,
            'current_value' => 2,
            'percent' => 100,
            'meta' => json_encode(['amount' => 123]),
            'status' => 'completed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Run the credit job twice (idempotent applyTransaction should prevent double-credit)
        $job = new CreditDriverBonusJob($driverId, 999, 123.00);
        $job->handle(app(\App\Services\WalletService::class));
        $job->handle(app(\App\Services\WalletService::class));

        $txs = DB::table('driver_wallet_transactions')->where('driver_id', $driverId)->where('type', 'bonus_credit')->get();
        $this->assertCount(1, $txs, 'only one bonus_credit transaction should be created due to idempotency');

        $progress = DB::table('driver_bonus_progress')->where('id', $progressId)->first();
        $this->assertNotNull($progress->credited_at, 'progress should be marked credited');
        $this->assertNotNull($progress->reward_transaction_id, 'progress should store reward_transaction_id');
    }
}


