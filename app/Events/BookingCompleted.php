<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookingCompleted
{
    use Dispatchable, SerializesModels;

    public int $driverId;
    public int $bookingId;

    public function __construct(int $driverId, int $bookingId)
    {
        $this->driverId = $driverId;
        $this->bookingId = $bookingId;
    }
}


