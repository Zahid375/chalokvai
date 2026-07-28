<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OtpNotification extends Notification
{
    use Queueable;

    protected $code;
    protected $expires;

    public function __construct(string $code, $expires)
    {
        $this->code = $code;
        $this->expires = $expires;
    }

    public function via($notifiable)
    {
        if ($notifiable instanceof \Illuminate\Notifications\AnonymousNotifiable) {
            // Check routing options
            if (isset($notifiable->routes['whatsapp']) || isset($notifiable->routes[\App\Channels\WhatsAppChannel::class])) {
                return [\App\Channels\WhatsAppChannel::class];
            }
            if (isset($notifiable->routes['sms']) || isset($notifiable->routes[\App\Channels\SmsChannel::class])) {
                return [\App\Channels\SmsChannel::class];
            }
            return ['mail'];
        }

        if (!empty($notifiable->phone)) {
            // Here you could check user preference. Defaulting to SMS.
            return [\App\Channels\SmsChannel::class];
        }

        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Go Driver OTP')
            ->line("Your one-time code is: {$this->code}")
            ->line("It expires at: {$this->expires}");
    }

    /**
     * Get the SMS representation of the notification.
     */
    public function toSms($notifiable)
    {
        $message = \App\Models\SmsTemplate::getMessage('otp_verification', [
            'otp_code' => $this->code,
            'expires_at' => $this->expires
        ]);

        return $message ?: "Your Go Driver OTP is: {$this->code}. Valid until: {$this->expires}.";
    }
}
