<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupData extends Command
{
    protected $signature = 'app:cleanup {--days=30} {--events-months=24}';
    protected $description = 'Cleanup expired OTPs and old booking events';

    public function handle(): int
    {
        $days = (int)$this->option('days');
        $months = (int)$this->option('events-months');

        // Expired OTPs older than N days
        $cutoff = now()->subDays($days);
        $deleted = DB::table('otps')->where('expires_at', '<', $cutoff)->delete();
        $this->info("Deleted {$deleted} expired OTPs");

        // Booking events older than N months
        $cutoffEvents = now()->subMonths($months);
        $deletedEvents = DB::table('booking_events')->where('created_at', '<', $cutoffEvents)->delete();
        $this->info("Deleted {$deletedEvents} old booking events");

        return Command::SUCCESS;
    }
}
