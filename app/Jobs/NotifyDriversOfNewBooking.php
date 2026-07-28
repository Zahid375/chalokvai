<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Models\PushToken;
use App\Services\FirebaseMessagingService;
use App\Services\WebPushService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NotifyDriversOfNewBooking implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $booking;
    protected $title;
    protected $subtitle;
    protected $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Booking $booking, string $title, string $subtitle, array $data = [])
    {
        $this->booking = $booking;
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(WebPushService $webPushService, FirebaseMessagingService $firebaseService)
    {
        // Get all active driver user IDs who have active tokens
        $userIds = PushToken::where('is_active', true)
            ->whereHas('user', function ($q) {
                // Ensure we only look for drivers, assuming 'role' is on users table
                $q->where('role', 'driver');
            })
            ->distinct()
            ->pluck('user_id');

        Log::info("NotifyDriversOfNewBooking: Found " . $userIds->count() . " drivers to notify for booking #{$this->booking->id}");

        foreach ($userIds as $userId) {
            try {
                // Get all active tokens for this specific user
                $tokens = PushToken::where('user_id', $userId)
                    ->where('is_active', true)
                    ->get();

                if ($tokens->isEmpty()) {
                    continue;
                }

                $webPushToken = $tokens->firstWhere('platform', 'web-push');
                $firebaseToken = $tokens->firstWhere('platform', 'web-firebase');

                // Fallback attempt trackers
                $sentSuccess = false;

                // Generate click action URL
                $actionUrl = route('driver.home');

                // Add action URL to data payload
                $payloadData = array_merge($this->data, [
                    'url' => $actionUrl,
                    'click_action' => $actionUrl
                ]);

                // 1. Try Web Push first (Primary)
                if ($webPushToken) {
                    try {
                        $webPushService->sendToSubscription(
                            $webPushToken->token,
                            $this->title,
                            $this->subtitle,
                            $payloadData
                        );
                        $sentSuccess = true;
                        // Log::info("NotifyDriversOfNewBooking: Sent via web-push to user {$userId}");
                    } catch (\Throwable $e) {
                        Log::warning("NotifyDriversOfNewBooking: web-push failed for user {$userId}. Error: " . $e->getMessage());
                        // Mark failed? optionally update is_active = false if 410 Gone.
                        // For now we just proceed to fallback.
                    }
                }

                // 2. Fallback to Firebase if Web Push failed OR didn't exist
                if (!$sentSuccess && $firebaseToken) {
                    try {
                        // Log::info("NotifyDriversOfNewBooking: Falling back to web-firebase for user {$userId}");
                        $firebaseService->sendToToken(
                            $firebaseToken->token,
                            $this->title,
                            $this->subtitle,
                            $payloadData
                        );
                        $sentSuccess = true;
                    } catch (\Throwable $e) {
                        Log::error("NotifyDriversOfNewBooking: web-firebase also failed for user {$userId}. Error: " . $e->getMessage());
                    }
                }

                // If the user has NEITHER specific platform but has a generic 'web' or other legacy token, 
                // you might want to try that as a last resort, depending on your data.
                if (!$sentSuccess) {
                    // Check for legacy tokens not labeled as web-push or web-firebase
                    $legacyToken = $tokens->whereNotIn('platform', ['web-push', 'web-firebase'])->first();
                    if ($legacyToken) {
                        try {
                            // Assuming legacy are FCM tokens? Or generic strings?
                            // Usually legacy tokens in your controller logic seemed to use FirebaseService if not JSON.
                            // Let's assume Firebase for legacy strings.
                            $firebaseService->sendToToken(
                                $legacyToken->token,
                                $this->title,
                                $this->subtitle,
                                $payloadData
                            );
                        } catch (\Throwable $e) {
                        }
                    }
                }

            } catch (\Throwable $e) {
                Log::error("NotifyDriversOfNewBooking: Error processing user {$userId}: " . $e->getMessage());
            }
        }
    }
}
