<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\DriverLocationPreference;
use App\Models\DriverProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class NewTripRequestService
{
    /**
     * Get new trip requests that are eligible for the given driver.
     *
     * @param  \App\Models\User  $driver
     * @param  \App\Models\DriverProfile|null  $profile
     * @param  int  $limit
     * @return \Illuminate\Support\Collection
     */
    public function forDriver(User $driver, ?DriverProfile $profile = null, int $limit = 5): Collection
    {
        // If driver has a block rating, do not show any new trip requests
        if (! is_null($driver->block_rating)) {
            return collect();
        }

        $profile = $profile ?? $driver->driverProfile;

        $query = Booking::pendingUnassigned();

        $this->applyPreferredLocationFilter($query, $driver, $profile);

        return $query
            ->orderByDesc('created_at')
            ->take($limit)
            ->get();
    }

    /**
     * Apply preferred-location filtering to the query, if any is set for the driver.
     */
    protected function applyPreferredLocationFilter(Builder $query, User $driver, ?DriverProfile $profile = null): void
    {
        // Location-based filtering muted per request — show requests regardless of preferred location.
        // To re-enable, remove the return below and restore the original filter logic.
        return;

        // $preferredLocation = $this->resolvePreferredLocation($driver, $profile);
        //
        // if (! empty($preferredLocation)) {
        //     $query->where('pickup_location', $preferredLocation);
        // }
    }

    /**
     * Resolve the driver's preferred pickup location from location preferences / profile.
     */
    protected function resolvePreferredLocation(User $driver, ?DriverProfile $profile = null): ?string
    {
        $profile = $profile ?? $driver->driverProfile;

        $preference = DriverLocationPreference::where('driver_id', $driver->id)->first();

        if (! empty($preference?->from_location)) {
            return $preference->from_location;
        }

        return $profile?->preferred_city ?: null;
    }
}


