<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\BackfillData;
use App\Console\Commands\CleanupData;
use App\Console\Commands\GenerateTestBookings;
use App\Console\Commands\BackfillDriverBonusProgress;
use App\Console\Commands\ReconcileDriverBonusProgress;
use App\Console\Commands\ResetBookingData;
use App\Console\Commands\ReconcileDriverWallets;
use App\Console\Commands\ReprocessCapturedPayments;
use App\Console\Commands\BackfillUserConstraints;
use App\Console\Commands\CancelExpiredBookings;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Example: schedule cleanup daily at 2 AM
        $schedule->command('app:cleanup --days=30 --events-months=24')->dailyAt('02:00');
        // Reconcile driver wallets daily in off-peak hours
        $schedule->command('wallets:reconcile')->dailyAt('03:30');
        
        // Auto-cancel pending bookings unaccepted after 30 minutes
        $schedule->command('app:cancel-expired-bookings')->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        $this->commands([
            BackfillData::class,
            CleanupData::class,
            BackfillDriverBonusProgress::class,
            ReconcileDriverBonusProgress::class,
            ResetBookingData::class,
            ReconcileDriverWallets::class,
            ReprocessCapturedPayments::class,
            GenerateTestBookings::class,
            BackfillUserConstraints::class,
            CancelExpiredBookings::class,
        ]);

        require base_path('routes/console.php');
    }
}
