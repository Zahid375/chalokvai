<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\DriverDocument;

class DriverProfile extends Model
{
    protected $fillable = [
        'user_id',
        'online_status',
        'years_of_experience',
        'preferred_city',
        'drivers_license',
        'drivers_license_expiry',
        'push_notifications',
        'email_notifications',
        'sms_opt_out',
        'whatsapp_opt_out',
        'location_sharing',
        'language_preference',
        'otp_login_enabled',
        'password_login_enabled',
        'password_set_at',
        'bank_account_number',
        'bank_name',
        'bank_branch',
        'ifsc_code',
        'account_holder_name',
        'upi_id',
        'pan_number',
        'payment_info_verified',
        'driver_status',
        'admin_notes',
        'date_of_birth',
        'nid_number',
        'present_address',
        'permanent_address',
        'emergency_contact',
        'profile_picture',
    ];

    protected $casts = [
        'online_status' => 'boolean',
        'push_notifications' => 'boolean',
        'email_notifications' => 'boolean',
        'sms_opt_out' => 'boolean',
        'whatsapp_opt_out' => 'boolean',
        'location_sharing' => 'boolean',
        'otp_login_enabled' => 'boolean',
        'password_login_enabled' => 'boolean',
        'payment_info_verified' => 'boolean',
        'password_set_at' => 'datetime',
        'date_of_birth' => 'date',
        'drivers_license_expiry' => 'date',
    ];

    /**
     * Get the user that owns the driver profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if driver is verified (all documents approved)
     */
    public function isVerified(): bool
    {
        // Consider driver verified when all required document types in driver_documents are approved
        $requiredTypes = ['license', 'nid', 'address'];
        $approvedCount = DriverDocument::where('driver_id', $this->user_id)
            ->whereIn('type', $requiredTypes)
            ->where('status', 'approved')
            ->count();

        return $approvedCount === count($requiredTypes);
    }

    /**
     * Get document verification status summary
     */
    public function getVerificationStatus(): array
    {
        // Build from DriverDocument records to avoid depending on removed columns
        $required = ['license','nid','address'];
        $statuses = [];
        foreach ($required as $type) {
            $doc = DriverDocument::where('driver_id', $this->user_id)
                ->where('type', $type)
                ->latest()
                ->first();
            $statuses[$type] = $doc->status ?? 'pending';
        }
        return [
            'license' => $statuses['license'],
            'nid' => $statuses['nid'],
            'address' => $statuses['address'],
            'overall' => ($statuses['license'] === 'approved' && $statuses['nid'] === 'approved' && $statuses['address'] === 'approved') ? 'verified' : 'pending'
        ];
    }

    /**
     * Check if password is required for login
     */
    public function requiresPassword(): bool
    {
        return !$this->otp_login_enabled && !$this->password_login_enabled;
    }

    /**
     * Check if driver has set a password
     */
    public function hasPassword(): bool
    {
        return !empty($this->user->password) && $this->password_set_at !== null;
    }

    /**
     * Check if OTP login is available
     */
    public function canUseOtpLogin(): bool
    {
        return $this->otp_login_enabled;
    }

    /**
     * Check if password login is available
     */
    public function canUsePasswordLogin(): bool
    {
        return $this->password_login_enabled && $this->hasPassword();
    }
}
