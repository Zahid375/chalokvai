<?php

namespace App\Services;

use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
use Psr\Log\LoggerInterface;

class WebPushService
{
    protected $webPush;
    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
        $public = env('FIREBASE_VAPID_KEY');
        $private = env('FIREBASE_VAPID_PRIVATE');
        $subject = env('APP_URL', 'http://localhost');

        // If env missing, try a fallback .env.push file with VAPID entries
        if ((!$public || !$private) && file_exists(base_path('.env.push'))) {
            try {
                $content = file_get_contents(base_path('.env.push'));
                $lines = preg_split('/\r\n|\n|\r/', $content);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || strpos($line, '#') === 0) {
                        continue;
                    }
                    $parts = explode('=', $line, 2);
                    $k = trim($parts[0] ?? '');
                    $v = isset($parts[1]) ? trim($parts[1]) : '';
                    if ($k === 'FIREBASE_VAPID_KEY' && !$public) {
                        $public = trim($v, " \t\r\n'\"");
                    }
                    if ($k === 'FIREBASE_VAPID_PRIVATE' && !$private) {
                        $private = trim($v, " \t\r\n'\"");
                    }
                }
            } catch (\Throwable $__) {
                // ignore
            }
        }

        if (!$public || !$private) {
            $this->logger->warning('WebPushService: VAPID keys missing. FIREBASE_VAPID_KEY or FIREBASE_VAPID_PRIVATE not set.');
            $this->webPush = null;
            return;
        }

        $auth = [
            'VAPID' => [
                'subject' => $subject,
                'publicKey' => $public,
                'privateKey' => $private,
            ],
        ];

        $this->webPush = new WebPush($auth);
    }

    /**
     * Send to a web push subscription.
     *
     * @param string|array $subscriptionJson
     * @param string $title
     * @param string $body
     * @param array $data
     * @return array ['ok'=>bool,'reason'=>string]
     */
    public function sendToSubscription($subscriptionJson, string $title, string $body, array $data = []): array
    {
        if ($this->webPush === null) {
            $msg = 'WebPush client not configured (VAPID keys missing)';
            $this->logger->error($msg);
            return ['ok' => false, 'error' => $msg];
        }

        try {
            $sub = is_string($subscriptionJson) ? json_decode($subscriptionJson, true) : $subscriptionJson;
            if (empty($sub) || !isset($sub['endpoint'])) {
                return ['ok' => false, 'error' => 'Invalid subscription JSON'];
            }

            $subscription = Subscription::create($sub);

            // Structure payload properly for service worker
            $iconUrl = $data['icon'] ?? asset('images/notification-icon.png');
            $payload = json_encode([
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                    'icon' => $iconUrl,
                ],
                'data' => $data
            ]);

            $report = $this->webPush->sendOneNotification($subscription, $payload);

            if ($report->isSuccess()) {
                return ['ok' => true, 'report' => ['status' => 'success']];
            }

            return ['ok' => false, 'error' => $report->getReason()];
        } catch (\Throwable $e) {
            $this->logger->error('WebPush send error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}

