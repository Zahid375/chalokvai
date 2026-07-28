<?php
namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class BkashService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 10,
            'http_errors' => false,
        ]);
    }

    protected function baseUrl()
    {
        return rtrim(config('services.bkash.base_url') ?: env('BKASH_BASE_URL', ''), "/");
    }

    protected function checkoutUrl()
    {
        return config('services.bkash.checkout_url') ?: env('BKASH_CHECKOUT_URL');
    }

    protected function queryUrl()
    {
        return config('services.bkash.query_url') ?: env('BKASH_QUERY_PAYMENT_URL');
    }

    protected function appKey()
    {
        return config('services.bkash.app_key') ?: env('BKASH_APP_KEY');
    }

    protected function appSecret()
    {
        return config('services.bkash.app_secret') ?: env('BKASH_APP_SECRET');
    }

    protected function username()
    {
        return config('services.bkash.username') ?: env('BKASH_USERNAME');
    }

    protected function password()
    {
        return config('services.bkash.password') ?: env('BKASH_PASSWORD');
    }

    /**
     * Request an access token from bKash sandbox using documented token endpoint.
     * Returns token string or null on failure.
     */
    public function getAccessToken()
    {
        $base = $this->baseUrl();
        if (empty($base)) return null;

        $tokenUrl = env('BKASH_TOKEN_URL') ?: rtrim($base, '/') . '/tokenized/checkout/token';

        $payload = [
            'app_key' => $this->appKey(),
            'app_secret' => $this->appSecret(),
        ];

        if ($this->username() && $this->password()) {
            $payload['username'] = $this->username();
            $payload['password'] = $this->password();
        }

        try {
            $resp = $this->client->post($tokenUrl, [
                'json' => $payload,
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'X-APP-KEY' => $this->appKey() ?: '',
                ],
            ]);

            $status = $resp->getStatusCode();
            $bodyRaw = (string)$resp->getBody();
            $body = json_decode($bodyRaw, true);

            if ($status >= 400) {
                Log::warning('bKash token request failed', ['url' => $tokenUrl, 'status' => $status, 'body' => $bodyRaw]);
                return null;
            }

            if (!is_array($body)) return null;

            if (!empty($body['id_token'])) return $body['id_token'];
            if (!empty($body['token'])) return $body['token'];
            if (!empty($body['access_token'])) return $body['access_token'];
        } catch (\Throwable $e) {
            Log::warning('bKash token request exception', ['url' => $tokenUrl, 'error' => $e->getMessage()]);
            return null;
        }

        return null;
    }

    /**
     * Create checkout/payment session.
     * Returns array with at least ['payment_id' => ..., 'checkout_url' => ...] on success, or array with raw error on failure.
     */
    public function createCheckout($bookingId, $amount, $returnUrl)
    {
        $createUrl = env('BKASH_CREATE_PAYMENT_URL') ?: $this->checkoutUrl();
        if (empty($createUrl)) return null;

        $token = $this->getAccessToken();

        $payload = [
            'amount' => (string) $amount,
            'merchantInvoiceNumber' => 'booking_' . $bookingId,
            'callbackURL' => $returnUrl,
            'currency' => 'BDT',
            'intent' => 'sale',
        ];

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
        if (!empty($token)) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }
        if ($this->appKey()) {
            $headers['X-APP-KEY'] = $this->appKey();
        }

        try {
            $resp = $this->client->post($createUrl, [
                'json' => $payload,
                'headers' => $headers,
            ]);

            $status = $resp->getStatusCode();
            $bodyRaw = (string)$resp->getBody();
            $body = json_decode($bodyRaw, true);

            if ($status >= 400) {
                Log::warning('bKash create payment failed', ['url' => $createUrl, 'status' => $status, 'body' => $bodyRaw]);
                return [
                    'payment_id' => null,
                    'checkout_url' => null,
                    'raw' => $body ?? ['body' => $bodyRaw],
                    'token_used' => $token,
                ];
            }

            $paymentId = $body['paymentID'] ?? $body['payment_id'] ?? $body['paymentId'] ?? $body['id'] ?? null;
            $checkoutUrl = $body['bkashURL'] ?? $body['bkashUrl'] ?? $body['checkout_url'] ?? $body['payment_url'] ?? $body['paymentUrl'] ?? null;

            return [
                'payment_id' => $paymentId,
                'checkout_url' => $checkoutUrl,
                'raw' => $body,
                'token_used' => $token,
            ];
        } catch (\Throwable $e) {
            Log::warning('bKash create payment exception', ['url' => $createUrl, 'error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Query payment status from the provider using configured query URL.
     * Returns array response or null.
     */
    public function queryPayment($providerPaymentId)
    {
        $query = $this->queryUrl();
        if (empty($query)) return null;

        try {
            $resp = $this->client->post($query, [
                'json' => ['payment_id' => $providerPaymentId],
                'headers' => ['Accept' => 'application/json'],
            ]);
            $body = json_decode((string)$resp->getBody(), true);
            return is_array($body) ? $body : null;
        } catch (\Throwable $e) {
            Log::warning('bKash query payment exception', ['payment_id' => $providerPaymentId, 'error' => $e->getMessage()]);
            return null;
        }
    }
}
