<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class BookingAccepted implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $bookingId;
    public $driver;

    public function __construct($booking, $driver)
    {
        $this->bookingId = $booking->id;
        $this->driver = ['id' => $driver->id, 'name' => $driver->name];
    }

    public function broadcastOn()
    {
        // Broadcast on a booking-specific public channel; clients can subscribe to 'booking.{id}'
        return new Channel('booking.' . $this->bookingId);
    }

    public function broadcastWith()
    {
        return [
            'booking_id' => $this->bookingId,
            'driver' => $this->driver,
            'message' => 'Driver accepted your booking',
        ];
    }
}
