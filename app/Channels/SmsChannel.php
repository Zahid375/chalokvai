<?php

namespace App\Channels;

use App\Services\SmsService;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class SmsChannel
{
    protected SmsService $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        Log::info('SmsChannel: Sending notification');

        // Get message content from the notification
        if (!method_exists($notification, 'toSms')) {
            Log::info('SmsChannel: Notification missing toSms method');
            return;
        }

        $message = $notification->toSms($notifiable);
        Log::info('SmsChannel: Message content: ' . $message);

        // Get the mobile number from the notifiable or from the route
        $mobileNumber = $notifiable->routeNotificationFor('sms') ?: $notifiable->phone;

        if (!$mobileNumber) {
            Log::info('SmsChannel: No mobile number found');
            return;
        }

        Log::info('SmsChannel: Sending to number: ' . $mobileNumber);
        $this->smsService->sendSms($mobileNumber, $message);
    }
}
