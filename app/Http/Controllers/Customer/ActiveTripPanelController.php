<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\DriverProfile;
use Illuminate\Support\Str;

class ActiveTripPanelController extends Controller
{
    /**
     * Gather data required by the active trip panel partial.
     * Returns an associative array suitable for extract() in the view.
     */
    public function getData(): array
    {
        $activeBooking = null;
        $driverName = 'Driver';
        $driverAvatar = null;
        $driverRating = null;
        $licenceNo = null;
        $showDriver = false;

        if (Auth::check()) {
            // Show active trip bar only after driver has picked up the customer
            $showStatuses = ['picked_up', 'in_progress', 'completed'];
            $activeBooking = Booking::where('user_id', Auth::id())
                ->whereIn('booking_status', $showStatuses)
                ->where('payment_status', 'pending')
                ->where('booking_status', '!=', 'cancelled')
                ->whereNull('cancelled_at')
                ->latest('updated_at')
                ->first();
        }

        $status = strtolower($activeBooking->booking_status ?? 'pending');

        $statusBadgeMap = [
            'pending' => 'Pending',
            'accepted' => 'Accepted',
            'picked_up' => 'Picked up',
            'in_progress' => 'In progress',
            'completed' => 'Completed',
        ];

        $statusSubtitleMap = [
            'pending' => 'We have sent your request to the nearby drivers',
            'accepted' => 'Driver is on the way to pickup',
            'picked_up' => 'Have a beautiful journy',
            'in_progress' => 'Have a beautiful journy',
            'completed' => 'Trip completed. Please complete the payment.',
        ];

        $statusBadgeText = $statusBadgeMap[$status] ?? ucfirst($status);
        $topSubtitle = $statusSubtitleMap[$status] ?? 'Get ready, your driver will arrive soon.';
        $showActionsForStatus = ($status !== 'pending');

        // Show driver info when a driver is assigned for live/completed states
        if ($activeBooking && in_array($activeBooking->booking_status, ['accepted', 'picked_up', 'in_progress', 'completed']) && $activeBooking->driver_id) {
            $driverUser = \App\Models\User::find($activeBooking->driver_id);
            $driverProfile = DriverProfile::where('user_id', $activeBooking->driver_id)->first();
            if ($driverUser) {
                $showDriver = true;
                $driverName = $driverUser->name ?: ($driverProfile->name ?? $driverName);
                if (!empty($driverUser->avatar)) {
                    $driverAvatar = $driverUser->avatar;
                } elseif (!empty($driverProfile->profile_picture)) {
                    $driverAvatar = $driverProfile->profile_picture;
                }

                // Ratings and license come from profile when available
                $driverRating = $driverProfile->avg_rating ?? $driverRating;
                $licenceNo = $driverProfile->drivers_license ?? $licenceNo;
            }
        }

        // Normalize avatar URL: if stored as path in storage, convert to asset('storage/...')
        $driverAvatarUrl = null;
        if (!empty($driverAvatar)) {
            if (Str::startsWith($driverAvatar, ['http://', 'https://'])) {
                $driverAvatarUrl = $driverAvatar;
            } else {
                $driverAvatarUrl = asset('storage/' . ltrim($driverAvatar, '/'));
            }
        }

        // Compute two-letter initials from name (used as fallback)
        $initials = '';
        if (!empty($driverName)) {
            $name = trim($driverName);
            // Split by words (unicode aware)
            $words = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY);
            if (count($words) >= 2) {
                // First letter of first and last words
                $first = function_exists('mb_substr') ? mb_substr($words[0], 0, 1, 'UTF-8') : substr($words[0], 0, 1);
                $lastWord = $words[count($words) - 1];
                $second = function_exists('mb_substr') ? mb_substr($lastWord, 0, 1, 'UTF-8') : substr($lastWord, 0, 1);
                $initials = strtoupper(($first ?? '') . ($second ?? ''));
            } else {
                // Single word: take first two letters
                $lettersOnly = preg_replace('/[^\p{L}]/u', '', $name);
                $a = function_exists('mb_substr') ? mb_substr($lettersOnly, 0, 1, 'UTF-8') : substr($lettersOnly, 0, 1);
                $b = function_exists('mb_substr') ? mb_substr($lettersOnly, 1, 1, 'UTF-8') : substr($lettersOnly, 1, 1);
                $initials = strtoupper(($a ?? '') . ($b ?: ($a ?? '')));
            }
        }

        // Determine active verification PIN to show the customer
        $currentVerificationPin = null;
        if ($activeBooking) {
            if ($status === 'picked_up') {
                $currentVerificationPin = $activeBooking->pickup_pin;
            }
            // Completion PIN display removed as per requirements
        }

        return [
            'activeBooking' => $activeBooking,
            'driverName' => $driverName,
            'driverAvatarUrl' => $driverAvatarUrl,
            'driverRating' => $driverRating,
            'licenceNo' => $licenceNo,
            'showDriver' => $showDriver,
            'status' => $status,
            'statusBadgeText' => $statusBadgeText,
            'topSubtitle' => $topSubtitle,
            'showActionsForStatus' => $showActionsForStatus,
            'initials' => $initials,
            'verificationPin' => $currentVerificationPin,
        ];
    }
}
