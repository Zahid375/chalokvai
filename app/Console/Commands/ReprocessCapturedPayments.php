<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\WalletService;

class ReprocessCapturedPayments extends Command
{
    protected $signature = 'wallets:reprocess-payments {driver_id} {--prefix= : idempotency key prefix}';

    protected $description = 'Re-run WalletService::processTripPayment for captured payments of a driver that may not have had dues settled.';

    public function handle()
    {
        $driverId = $this->argument('driver_id');
        $prefix = $this->option('prefix') ? $this->option('prefix') : 'reprocess';

        $this->info("Finding captured payments for driver {$driverId}...");

        $payments = DB::table('payments as p')
            ->join('bookings as b', 'p.booking_id', '=', 'b.id')
            ->where('b.driver_id', $driverId)
            ->where('p.status', 'captured')
            ->select('p.*')
            ->get();

        if ($payments->isEmpty()) {
            $this->info('No captured payments found.');
            return 0;
        }

        $walletService = app(WalletService::class);

        foreach ($payments as $p) {
            // Check if commission_settlement exists for this payment's booking
            $exists = DB::table('driver_wallet_transactions')
                ->where('booking_id', $p->booking_id)
                ->where('type', 'commission_settlement')
                ->exists();

            if ($exists) {
                $this->line("Skipping payment {$p->id} (booking {$p->booking_id}) - commission_settlement exists");
                continue;
            }

            $this->line("Processing payment {$p->id} (booking {$p->booking_id})...");
            try {
                $idempotencyKey = $prefix . '_payment_' . $p->id . '_' . time();
                $walletService->processTripPayment((array)$p, $idempotencyKey);
                $this->info("Processed {$p->id}");
            } catch (\Throwable $e) {
                $this->error("Failed to process payment {$p->id}: " . $e->getMessage());
            }
        }

        $this->info('Done');
        return 0;
    }
}
