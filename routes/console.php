<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Example: schedule cleanup daily at 2 AM
Schedule::command('app:cleanup --days=30 --events-months=24')->dailyAt('02:00');

// Reconcile driver wallets daily in off-peak hours
Schedule::command('wallets:reconcile')->dailyAt('03:30');

// Auto-cancel pending bookings unaccepted after 30 minutes
Schedule::command('app:cancel-expired-bookings')->everyMinute();
