<?php

namespace App\Contracts;

interface WhatsAppProviderInterface
{
    /**
     * Send a WhatsApp message to a mobile number.
     *
     * @param string $to
     * @param string $message
     * @param string|null $mediaUrl
     * @return mixed
     */
    public function sendWhatsApp(string $to, string $message, ?string $mediaUrl = null);
}
