<?php

return [
    'hold_minutes' => (int) env('BOOKING_HOLD_MINUTES', 60),
    'cutoff_minutes' => (int) env('BOOKING_CUTOFF_MINUTES', 30),
    'duration_minutes' => (int) env('TRIP_DURATION_MINUTES', 180),
    'stale_seconds' => (int) env('GPS_STALE_SECONDS', 120),

    'payment_mode' => env('PAYMENT_MODE', 'manual'),
    'payment_instructions' => env(
        'PAYMENT_INSTRUCTIONS',
        'Contact SMTC for payment instructions.'
    ),

    'xendit_secret_key' => env('XENDIT_SECRET_KEY', ''),
];