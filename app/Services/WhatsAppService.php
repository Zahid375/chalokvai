<?php

namespace App\Services;

use App\Contracts\WhatsAppProviderInterface;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Log;

class WhatsAppService implements WhatsAppProviderInterface
{
    protected TwilioService $twilio;

    public function __construct(TwilioService $twilio)
    {
        $this->twilio = $twilio;
    }

    /**
     * Send a WhatsApp message using Twilio WhatsApp API.
     * 
     * @param string $to
     * @param string $message
     * @param string|null $mediaUrl
     * @return array|null
     */
    public function sendWhatsApp(string $to, string $message, ?string $mediaUrl = null): ?array
    {
        // Format number to E.164 (e.g. +88017...)
        $formattedNumber = $this->formatNumber($to);
        
        return $this->twilio->sendWhatsApp($formattedNumber, $message, $mediaUrl);
    }

    /**
     * Format number to E.164 with '+' prefix
     */
    protected function formatNumber(string $number): string
    {
        // Remove all non-numeric characters
        $number = preg_replace('/[^0-9]/', '', $number);

        // For Bangladesh: ensure it starts with 880 and has a +
        if (str_starts_with($number, '0')) {
            $number = '88' . $number;
        } elseif (!str_starts_with($number, '88')) {
            $number = '880' . ltrim($number, '0');
        }

        return '+' . $number;
    }
}
