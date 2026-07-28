<?php

namespace Database\Seeders;

use App\Models\SmsTemplate;
use Illuminate\Database\Seeder;

class SmsTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'OTP Verification',
                'slug' => 'otp_verification',
                'content' => 'Your Go Driver OTP is: [otp_code]. Valid until: [expires_at].',
                'status' => 'active',
            ],
            [
                'name' => 'Driver Invite Friend',
                'slug' => 'driver_invite',
                'content' => 'Join our team as a driver! Use my code [referral_code] to get started. Login/Register here: [url]',
                'status' => 'active',
            ],
        ];

        // Ensure only these exist or update them
        foreach ($templates as $template) {
            SmsTemplate::updateOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }

        // Optional: Delete old 'referral_bonus' if it exists to keep list clean
        SmsTemplate::whereNotIn('slug', array_column($templates, 'slug'))->delete();
    }
}
