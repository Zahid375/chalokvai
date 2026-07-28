<?php

namespace App\Repositories;

use App\Models\BonusRule;
use App\Models\Booking;
use App\Models\Rating;
use Carbon\Carbon;

class BonusRepository
{
    /**
     * Get active, non-expired bonus rules.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getActiveNonExpiredRules()
    {
        $now = Carbon::now();
        return BonusRule::where('active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
            })->get();
    }

    /**
     * Count completed bookings for a driver.
     */
    public function countDriverCompleted($driverId)
    {
        return Booking::where('driver_id', $driverId)
            ->where('booking_status', 'completed')
            ->count();
    }

    /**
     * Count completed bookings for a driver within the last N days.
     */
    public function countDriverCompletedInWindow($driverId, int $periodDays, $after = null)
    {
        $start = Carbon::now()->subDays($periodDays)->startOfDay();
        $q = Booking::where('driver_id', $driverId)
            ->where('booking_status', 'completed')
            ->whereBetween('completed_at', [$start, Carbon::now()]);
        if (!empty($after)) {
            $q->where('completed_at', '>=', $after);
        }
        return $q->count();
    }

    /**
     * Get the last N rating scores for a driver (from ratings table fallback to bookings).
     *
     * @return \Illuminate\Support\Collection
     */
    public function getRecentRatings($driverId, int $maxN, $after = null)
    {
        $q = Rating::where('user_id', $driverId)
            ->where('role', 'driver');
        if (!empty($after)) {
            $q->where('updated_at', '>=', $after);
        }
        $ratings = $q->orderByDesc('updated_at')
            ->limit($maxN)
            ->pluck('score')
            ->map(fn($v) => floatval($v));

        if ($ratings->isEmpty()) {
            $q2 = Booking::where('driver_id', $driverId)
                ->where('booking_status', 'completed')
                ->whereNotNull('ride_rating');
            if (!empty($after)) {
                $q2->where('completed_at', '>=', $after);
            }
            $ratings = $q2->orderByDesc('completed_at')
                ->limit($maxN)
                ->pluck('ride_rating')
                ->map(fn($v) => floatval($v));
        }

        return $ratings;
    }

    /**
     * Sum driver earnings (actual_fare) for completed bookings.
     *
     * @param int $driverId
     * @param int $periodDays If > 0, limit to last N days
     * @param string|\DateTime|null $after Only include bookings completed at or after this timestamp
     * @return float
     */
    public function sumDriverEarnings($driverId, int $periodDays = 0, $after = null)
    {
        $q = Booking::where('driver_id', $driverId)
            ->where('booking_status', 'completed')
            ->whereIn('payment_method', ['cash', 'online'])
            ->where('actual_fare', '>', 0);

        if ($periodDays > 0) {
            $start = Carbon::now()->subDays($periodDays)->startOfDay();
            $q->whereBetween('completed_at', [$start, Carbon::now()]);
        }

        if (!empty($after)) {
            $q->where('completed_at', '>=', $after);
        }

        // Exclude refunded payments if payment_status exists
        $q->where(function ($qq) {
            $qq->whereNull('payment_status')->orWhere('payment_status', '!=', 'refunded');
        });

        return (float) $q->sum('actual_fare');
    }

    /**
     * Count completed bookings for a driver between two datetimes.
     *
     * @param int $driverId
     * @param \DateTime|string|null $start
     * @param \DateTime|string|null $end
     * @return int
     */
    public function countDriverCompletedBetween(int $driverId, $start = null, $end = null)
    {
        $q = Booking::where('driver_id', $driverId)
            ->where('booking_status', 'completed');

        if (!empty($start) && !empty($end)) {
            $q->whereBetween('completed_at', [$start, $end]);
        } elseif (!empty($start)) {
            $q->where('completed_at', '>=', $start);
        } elseif (!empty($end)) {
            $q->where('completed_at', '<=', $end);
        }

        return $q->count();
    }

    /**
     * Sum driver earnings (actual_fare) for completed bookings between datetimes.
     *
     * @param int $driverId
     * @param \DateTime|string|null $start
     * @param \DateTime|string|null $end
     * @return float
     */
    public function sumDriverEarningsBetween(int $driverId, $start = null, $end = null)
    {
        $q = Booking::where('driver_id', $driverId)
            ->where('booking_status', 'completed')
            ->whereIn('payment_method', ['cash', 'online'])
            ->where('actual_fare', '>', 0);

        if (!empty($start) && !empty($end)) {
            $q->whereBetween('completed_at', [$start, $end]);
        } elseif (!empty($start)) {
            $q->where('completed_at', '>=', $start);
        } elseif (!empty($end)) {
            $q->where('completed_at', '<=', $end);
        }

        // Exclude refunded payments
        $q->where(function ($qq) {
            $qq->whereNull('payment_status')->orWhere('payment_status', '!=', 'refunded');
        });

        return (float) $q->sum('actual_fare');
    }

    /**
     * Get recent rating scores for a driver between datetimes.
     *
     * @param int $driverId
     * @param int $maxN
     * @param mixed $start
     * @param mixed $end
     * @return \Illuminate\Support\Collection
     */
    public function getRecentRatingsBetween(int $driverId, int $maxN, $start = null, $end = null)
    {
        $q = Rating::where('user_id', $driverId)
            ->where('role', 'driver');
        if (!empty($start) && !empty($end)) {
            $q->whereBetween('updated_at', [$start, $end]);
        } elseif (!empty($start)) {
            $q->where('updated_at', '>=', $start);
        } elseif (!empty($end)) {
            $q->where('updated_at', '<=', $end);
        }
        $ratings = $q->orderByDesc('updated_at')->limit($maxN)->pluck('score')->map(fn($v) => floatval($v));

        if ($ratings->isEmpty()) {
            // Fallback to booking-level ride_rating within window
            $q2 = Booking::where('driver_id', $driverId)
                ->where('booking_status', 'completed')
                ->whereNotNull('ride_rating');
            if (!empty($start) && !empty($end)) {
                $q2->whereBetween('completed_at', [$start, $end]);
            } elseif (!empty($start)) {
                $q2->where('completed_at', '>=', $start);
            } elseif (!empty($end)) {
                $q2->where('completed_at', '<=', $end);
            }
            $ratings = $q2->orderByDesc('completed_at')->limit($maxN)->pluck('ride_rating')->map(fn($v) => floatval($v));
        }

        return $ratings;
    }
}


