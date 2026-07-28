<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'content',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public static function getAvailableTags($slug)
    {
        $tags = [
            'otp_verification' => ['[otp_code]', '[expires_at]'],
            'driver_invite' => ['[url]', '[referral_code]', '[driver_name]'],
        ];

        return $tags[$slug] ?? [];
    }

    public static function getMessage($slug, $data = [])
    {
        $template = self::where('slug', $slug)->where('status', 'active')->first();
        if (!$template) {
            return null;
        }

        $message = $template->content;
        foreach ($data as $key => $value) {
            $message = str_replace("[$key]", (string) $value, $message);
        }

        return $message;
    }
}
