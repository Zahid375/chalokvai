<?php

return [
    // Base fare charged for any trip
    'base_fare' => env('PRICING_BASE_FARE', 50),

    // Per-hour rate used for hourly bookings
    'per_hour_rate' => env('PRICING_PER_HOUR_RATE', 600),

    // Per-minute rate used to compute actual fare from pickup to drop time
    'per_minute_rate' => env('PRICING_PER_MINUTE_RATE', 10),
];
