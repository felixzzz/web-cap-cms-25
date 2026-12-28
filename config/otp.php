<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Email OTP Login Master Switch
    |--------------------------------------------------------------------------
    |
    | When enabled, every CMS login requires email OTP verification after
    | credentials are validated. No session is created until OTP passes.
    |
    */
    'enabled' => env('OTP_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | OTP Code & Expiry Settings
    |--------------------------------------------------------------------------
    */
    'digits' => (int) env('OTP_DIGITS', 6),
    'ttl_minutes' => (int) env('OTP_TTL_MINUTES', 5),
    'verification_session_minutes' => (int) env('OTP_SESSION_MINUTES', 10),

    /*
    |--------------------------------------------------------------------------
    | Retry, Resend, Rate Limit & Lockout Policies
    |--------------------------------------------------------------------------
    */
    'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 3),
    'max_codes_per_login' => (int) env('OTP_MAX_CODES', 3), // 1 initial + 2 resends; 4th request locks account
    'resend_cooldown_seconds' => (int) env('OTP_RESEND_COOLDOWN_SECONDS', 60),
    'lock_minutes' => (int) env('OTP_LOCK_MINUTES', 60),
    'password_max_attempts' => (int) env('OTP_PASSWORD_MAX_ATTEMPTS', 5),

    // Request login limit per email + IP (Matrix C04: >10 in 5 minutes)
    'login_max_requests' => (int) env('OTP_LOGIN_MAX_REQUESTS', 10),
    'login_decay_minutes' => (int) env('OTP_LOGIN_DECAY_MINUTES', 5),

    /*
    |--------------------------------------------------------------------------
    | Email Sender & Display Settings
    |--------------------------------------------------------------------------
    */
    'from_address' => env('OTP_MAIL_FROM_ADDRESS', env('MAIL_FROM_ADDRESS', 'web-noreply@capcx.com')),
    'from_name' => env('OTP_MAIL_FROM_NAME', env('APP_NAME', 'Chandra Asri CMS')),
    'timezone' => env('OTP_TIMEZONE', 'Asia/Jakarta'),
];
