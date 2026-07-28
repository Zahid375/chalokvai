<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\TwilioService;

class SmsService
{
    // Smart-Lab SMS config
    protected ?string $apiKey;
    protected ?string $senderName;
    protected ?string $baseUrl;

    public function __construct()
    {
        // Smart-Lab SMS config
        $this->apiKey = config('services.smart_lab_sms.api_key');
        $this->senderName = config('services.smart_lab_sms.sender_name');
        $this->baseUrl = config('services.smart_lab_sms.base_url');
    }

    /**
     * Send SMS strictly via Smart-Lab SMS
     *
     * @param string|array $mobileNumber Can be a single number, a comma-separated string, or an array of numbers
     * @param string $message
     * @param string $type
     * @return array|null
     */
    public function sendSms($mobileNumber, string $message, string $type = 'T'): ?array
    {
        if (!$this->apiKey) {
            Log::error('Smart-Lab SMS Credentials missing in config.');
            return null;
        }

        $formattedNumbers = $this->formatNumbers($mobileNumber);

        try {
            Log::info('SmsService: Sending HTTP request to Smart-Lab SMS', ['numbers' => $formattedNumbers]);
            
            $data = [
                'msisdn' => $formattedNumbers,
                'smstext' => $message,
                'apikey' => $this->apiKey,
                'sender' => $this->senderName
            ];

            // The user provided examples using both GET and POST. 
            // We'll use POST as it's generally better for larger data.
            $response = Http::asForm()
                ->withoutVerifying()
                ->post($this->baseUrl, $data);

            $result = $response->body();

            if ($response->successful()) {
                Log::info('Smart-Lab SMS Send Success', ['result' => $result]);
                return ['response' => $result];
            }

            Log::error('Smart-Lab SMS Error Response', ['status' => $response->status(), 'response' => $result]);
            return null;
        } catch (\Exception $e) {
            Log::error('Smart-Lab SMS Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Format numbers for Smart-Lab SMS
     *
     * @param string|array $numbers
     * @return string Comma-separated formatted numbers
     */
    protected function formatNumbers($numbers): string
    {
        if (is_string($numbers)) {
            $numbers = explode(',', $numbers);
        }

        $formatted = array_map(function($number) {
            $number = preg_replace('/[^0-9]/', '', trim($number));
            // Normalize number to 880xxxxxxxx format, which is standard in Bangladesh
            if (str_starts_with($number, '0')) {
                $number = '88' . $number;
            } elseif (strlen($number) > 0 && !str_starts_with($number, '88')) {
                $number = '880' . ltrim($number, '0');
            }
            return $number;
        }, (array) $numbers);

        return implode(',', array_filter($formatted));
    }
}
