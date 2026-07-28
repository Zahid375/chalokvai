<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Notifications\BookingAutoCancelledNotification;
use Illuminate\Support\Facades\Notification;

class CancelExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cancel-expired-bookings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically cancel pending bookings that have not been accepted within 30 minutes.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiryTime = Carbon::now()->subMinutes(30);

        // Find pending unassigned bookings older than 30 minutes
        $expiredBookings = Booking::where('booking_status', 'pending')
            ->whereNull('driver_id')
            ->where('created_at', '<', $expiryTime)
            ->get();

        if ($expiredBookings->isEmpty()) {
            return;
        }

        $count = 0;
        foreach ($expiredBookings as $booking) {
            DB::transaction(function () use ($booking, &$count) {
                // Update booking status
                $booking->update([
                    'booking_status' => 'cancelled',
                    'cancelled_at' => now(),
                ]);

                // Record system cancellation event
                DB::table('booking_events')->insert([
                    'booking_id' => $booking->id,
                    'actor_type' => 'system',
                    'actor_id' => null,
                    'event_type' => 'cancelled',
                    'data' => json_encode([
                        'reason' => 'auto_expired_30m',
                        'message' => 'Booking automatically cancelled due to no driver acceptance within 30 minutes.'
                    ]),
                    'created_at' => now(),
                ]);

                // Send Notification to Customer
                try {
                    $notifiable = $booking->customer ?: Notification::route('whatsapp', $booking->customer_phone);
                    if ($notifiable) {
                        $notifiable->notify(new BookingAutoCancelledNotification($booking));
                    }
                } catch (\Exception $notifyException) {
                    Log::error("Failed to notify customer for auto-cancelled booking #{$booking->id}: " . $notifyException->getMessage());
                }

                $count++;
            });
        }

        if ($count > 0) {
            $msg = "System auto-cancelled {$count} expired pending bookings.";
            $this->info($msg);
            Log::info($msg);
        }
    }
}
