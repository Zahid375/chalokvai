<?php

namespace App\Channels;

use App\Services\WhatsAppService;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class WhatsAppChannel
{
    protected WhatsAppService $whatsapp;

    public function __construct(WhatsAppService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    /**
     * Send the given notification.
     */
    public function send($notifiable, Notification $notification)
    {
        Log::info('WhatsAppChannel: Sending notification');

        // Check if there's a specialized toWhatsApp method
        if (method_exists($notification, 'toWhatsApp')) {
            $message = $notification->toWhatsApp($notifiable);
        } else if (method_exists($notification, 'toSms')) {
            // Fallback to the SMS text if no explicit whatsapp text exists
            $message = $notification->toSms($notifiable);
        } else {
            Log::info('WhatsAppChannel: Notification missing toWhatsApp or toSms method');
            return;
        }

        Log::info('WhatsAppChannel: Message content: ' . $message);

        // Get the mobile number
        $mobileNumber = $notifiable->routeNotificationFor('whatsapp') ?: $notifiable->phone;

        if (!$mobileNumber) {
            Log::info('WhatsAppChannel: No mobile number found');
            return;
        }

        Log::info('WhatsAppChannel: Sending to number: ' . $mobileNumber);
        $this->whatsapp->sendWhatsApp($mobileNumber, $message);
    }
}
