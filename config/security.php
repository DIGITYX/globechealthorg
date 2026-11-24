<?php

return [
    'turnstile' => [
        'enabled'    => env('TURNSTILE_ENABLED', true),
        'site_key'   => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],
    'login_rate_limit' => [
        'max_attempts'   => env('LOGIN_RATE_LIMIT_MAX_ATTEMPTS', 5),
        'decay_minutes'  => env('LOGIN_RATE_LIMIT_DECAY_MINUTES', 1),
    ],
    'audit_log' => [
        'enabled' => env('AUDIT_LOG_ENABLED', true),
    ],
    // Emailed one-time code after the password for the admin and institute panels.
    // Needs working mail settings (MAIL_*) before it is switched on.
    'two_factor' => [
        'enabled'     => env('TWO_FACTOR_ENABLED', false),
        // Comma-separated panels that need the code: admin, center
        'guards'      => env('TWO_FACTOR_GUARDS', 'admin'),
        'ttl_minutes' => env('TWO_FACTOR_TTL_MINUTES', 10),
    ],
];
