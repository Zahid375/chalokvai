<?php

namespace App\Services;

use App\Models\DriverDocument;
use App\Models\DriverProfile;
use App\Models\DriverReference;
use App\Models\User;

class DriverOnboardingService
{
    /**
     * Build onboarding / registration completeness status for the given driver.
     *
     * This aggregates required fields across:
     * - Page 1: profile/register (driver.register)
     * - Page 2: driving info (driver.register.driving)
     * - Page 3: documents & profile picture (driver.post-register-docs)
     *
     * @return array{is_complete: bool, sections: array<string, array<string, mixed>>}
     */
    public function buildStatus(User $driver): array
    {
        // Ensure a profile exists so subsequent checks are safe
        $profile = $driver->driverProfile;
        if (! $profile) {
            $profile = DriverProfile::create(['user_id' => $driver->id]);
        }

        $sections = [];

        // --- Section: Profile / Register (Page 1 of 3) ---
        $registerMissing = [];
        if (! filled($driver->name)) {
            $registerMissing[] = 'Full name';
        }
        if (! filled($driver->phone)) {
            $registerMissing[] = 'Phone number';
        }
        if (empty($profile->date_of_birth)) {
            $registerMissing[] = 'Date of birth';
        }
        if (! filled($profile->nid_number)) {
            $registerMissing[] = 'NID number';
        }
        if (! filled($profile->present_address)) {
            $registerMissing[] = 'Present address';
        }
        if (! filled($profile->permanent_address)) {
            $registerMissing[] = 'Permanent address';
        }
        if (! filled($profile->emergency_contact)) {
            $registerMissing[] = 'Emergency contact number';
        }
        if (! empty($registerMissing)) {
            $sections['register'] = [
                'key' => 'register',
                'label' => 'Profile information',
                'url' => route('driver.register'),
                'missing_fields' => $registerMissing,
            ];
        }

        // --- Section: Driving info & references (Page 2 of 3) ---
        $drivingMissing = [];
        if (! filled($profile->drivers_license)) {
            $drivingMissing[] = 'Driving licence number';
        }
        if (empty($profile->drivers_license_expiry)) {
            $drivingMissing[] = 'Driving licence expiry date';
        }

        $referenceOne = DriverReference::where('driver_id', $driver->id)
            ->where('reference_number', 1)
            ->first();

        if (! $referenceOne || ! filled($referenceOne->name)) {
            $drivingMissing[] = 'Reference 1 name';
        }
        if (! $referenceOne || ! filled($referenceOne->relation)) {
            $drivingMissing[] = 'Reference 1 relationship';
        }
        if (! $referenceOne || ! filled($referenceOne->contact_number)) {
            $drivingMissing[] = 'Reference 1 contact number';
        }

        if (! empty($drivingMissing)) {
            $sections['driving_info'] = [
                'key' => 'driving_info',
                'label' => 'Driving information & references',
                'url' => route('driver.register.driving'),
                'missing_fields' => $drivingMissing,
            ];
        }

        // --- Section: Documents & profile picture (Page 3 of 3) ---
        $documentsMissing = [];
        if (! filled($profile->profile_picture)) {
            $documentsMissing[] = 'Profile picture';
        }

        $documents = DriverDocument::where('driver_id', $driver->id)
            ->whereIn('type', ['license', 'nid', 'address'])
            ->get()
            ->keyBy('type');

        if (! isset($documents['license'])) {
            $documentsMissing[] = "Driver's licence document";
        }
        if (! isset($documents['nid'])) {
            $documentsMissing[] = 'National ID document';
        }
        if (! isset($documents['address'])) {
            $documentsMissing[] = 'Proof of address document';
        }

        if (! empty($documentsMissing)) {
            $sections['documents'] = [
                'key' => 'documents',
                'label' => 'Documents & profile photo',
                'url' => route('driver.post-register-docs'),
                'missing_fields' => $documentsMissing,
            ];
        }

        return [
            'is_complete' => empty($sections),
            'sections' => $sections,
        ];
    }
}


