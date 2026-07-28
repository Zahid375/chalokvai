<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class DriverAcceptedNotification extends Notification
{
    use Queueable;

    protected $booking;
    protected $driverName;

    public function __construct($booking, $driverName)
    {
        $this->booking = $booking;
        $this->driverName = $driverName;
    }

    public function via($notifiable)
    {
        // Use mail and database channels by default. SMS can be sent separately via OtpService if needed.
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $pickup = $this->booking->pickup_location ?? 'Pickup location';
        return (new MailMessage)
            ->subject('Driver assigned for your booking')
            ->line("Good news — a driver ({$this->driverName}) has accepted your booking.")
            ->line("Pickup: {$pickup}")
            ->line('You will be notified when the driver arrives.')
            ->action('View booking', url(route('customer.booking-details', ['id' => $this->booking->id])));
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'driver' => $this->driverName,
            'message' => 'Driver accepted your booking',
        ];
    }
}
