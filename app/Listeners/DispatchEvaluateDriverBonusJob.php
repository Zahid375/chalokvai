<?php

namespace App\Listeners;

use App\Events\BookingCompleted;
use App\Jobs\EvaluateDriverBonusJob;

class DispatchEvaluateDriverBonusJob
{
    /**
     * Handle the event.
     *
     * @param  BookingCompleted  $event
     * @return void
     */
    public function handle(BookingCompleted $event)
    {
        try {
            EvaluateDriverBonusJob::dispatch($event->driverId, $event->bookingId);
        } catch (\Throwable $e) {
            // swallow - logging handled by global exception handlers or queue system
        }
    }
}


