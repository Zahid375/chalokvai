<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Exception\FirebaseException;
use Psr\Log\LoggerInterface;

class FirebaseMessagingService
{
    protected $messaging;
    protected $logger;
    protected $credentialsPath;
    protected $projectIdFromCredentials;

    public function __construct(LoggerInterface $logger)
    {
        // Do minimal work in constructor to avoid throwing during controller resolution.
        $this->logger = $logger;
        $this->messaging = null;
        $this->credentialsPath = env('FIREBASE_CREDENTIALS', '/Users/engmilon/Downloads/godriver-fa27d-firebase-adminsdk-fbsvc-832abfb949.json');
        // Resolve relative paths against the application base path so web and CLI runs both work.
        if (!empty($this->credentialsPath) && !str_starts_with($this->credentialsPath, '/') && !preg_match('/^[A-Za-z]:\\\\\\\\/', $this->credentialsPath)) {
            $this->credentialsPath = base_path($this->credentialsPath);
        }
        $this->projectIdFromCredentials = null;
        // Do not initialize the Kreait Factory here; defer to initMessaging() to avoid exceptions
    }

    /**
     * Initialize the Kreait Messaging client lazily.
     *
     * @return void
     */
    protected function initMessaging(): void
    {
        if ($this->messaging !== null) {
            return;
        }

        try {
            $credentials = $this->credentialsPath;
            \Log::debug('FirebaseMessagingService:initMessaging checking credentials', ['path' => $credentials]);
            if ($credentials && file_exists($credentials)) {
                \Log::debug('FirebaseMessagingService:initMessaging credentials file exists', ['path' => $credentials]);
                try {
                    $json = json_decode(file_get_contents($credentials), true);
                    if (!empty($json['project_id'])) {
                        $this->projectIdFromCredentials = $json['project_id'];
                        putenv('FIREBASE_PROJECT_ID=' . $json['project_id']);
                        putenv('GOOGLE_CLOUD_PROJECT=' . $json['project_id']);
                        \Log::debug('FirebaseMessagingService:initMessaging parsed project_id', ['project_id' => $this->projectIdFromCredentials]);
                    }
                } catch (\Throwable $__) {
                    // ignore parse errors
                }

                $factory = (new Factory())->withServiceAccount($credentials);
                if ($this->projectIdFromCredentials) {
                    $factory = $factory->withProjectId($this->projectIdFromCredentials);
                }
            } else {
                \Log::debug('FirebaseMessagingService:initMessaging credentials file missing', ['path' => $credentials, 'cwd' => getcwd()]);
                $factory = new Factory();
            }

            try {
                $this->messaging = $factory->createMessaging();
            } catch (\Throwable $e) {
                // Log debug info from factory if available
                try {
                    $debug = method_exists($factory, 'getDebugInfo') ? $factory->getDebugInfo() : null;
                    \Log::error('Firebase factory debug info', ['debug' => $debug]);
                } catch (\Throwable $__) {
                    // swallow
                }
                throw $e;
            }
        } catch (\Throwable $e) {
            // Ensure we log initialization errors but do not throw from constructor-time calls.
            $this->logger->error('Failed to initialize Firebase Messaging: ' . $e->getMessage());
            \Log::error('FirebaseMessagingService:initMessaging exception', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            // Leave messaging as null to signal failure
            $this->messaging = null;
        }
    }

    /**
     * Send a notification to a single token.
     *
     * @param string $token
     * @param string $title
     * @param string $body
     * @param array $data
     * @return array
     */
    public function sendToToken(string $token, string $title, string $body, array $data = []): array
    {
        // Ensure messaging client is initialized
        $this->initMessaging();

        if ($this->messaging === null) {
            $msg = 'Firebase messaging client not available (initialization failed)';
            $this->logger->error($msg);
            return ['ok' => false, 'error' => $msg];
        }

        try {
            // Add custom icon for web notifications
            $iconUrl = $data['icon'] ?? asset('images/notification-icon.png');

            $message = CloudMessage::withTarget('token', $token)
                ->withNotification([
                        'title' => $title,
                        'body' => $body,
                        'image' => $iconUrl  // For Android/iOS rich notifications
                    ])
                ->withData($data)
                ->withWebPushConfig([
                        'notification' => [
                            'title' => $title,
                            'body' => $body,
                            'icon' => $iconUrl,  // For web push
                        ]
                    ]);

            $report = $this->messaging->send($message);
            return ['ok' => true, 'report' => $report];
        } catch (FirebaseException $e) {
            $this->logger->error('Firebase send error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        } catch (\Throwable $e) {
            $this->logger->error('Firebase unexpected error: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}

