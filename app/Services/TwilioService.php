<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class TwilioService
{
    protected ?string $sid;
    protected ?string $token;
    protected ?string $from;

    public function __construct()
    {
        $this->sid = config('services.twilio.sid');
        $this->token = config('services.twilio.auth_token');
        $this->from = config('services.twilio.whatsapp_from');
    }

    /**
     * Send a WhatsApp message using Twilio SDK.
     * 
     * @param string $to
     * @param string $message
     * @param string|null $mediaUrl
     * @return array|null
     */
    public function sendWhatsApp(string $to, string $message, ?string $mediaUrl = null): ?array
    {
        if (!$this->sid || !$this->token || !$this->from) {
            Log::error('Twilio credentials or WhatsApp From number missing in config.');
            return null;
        }

        try {
            $client = new Client($this->sid, $this->token);
            
            // Format number: ensure it has the whatsapp: prefix
            $toFormatted = str_starts_with($to, 'whatsapp:') ? $to : "whatsapp:{$to}";
            
            Log::info('TwilioService: Sending WhatsApp message', ['to' => $toFormatted, 'has_media' => (bool)$mediaUrl]);

            $options = [
                'from' => $this->from,
                'body' => $message
            ];

            if ($mediaUrl) {
                $options['mediaUrl'] = [$mediaUrl];
            }

            $messageInstance = $client->messages->create(
                $toFormatted,
                $options
            );

            return [
                'success' => true,
                'sid' => $messageInstance->sid,
                'status' => $messageInstance->status
            ];
        } catch (\Exception $e) {
            Log::error('Twilio WhatsApp Service Exception', [
                'message' => $e->getMessage(),
                'to' => $to
            ]);
            return null;
        }
    }
}
