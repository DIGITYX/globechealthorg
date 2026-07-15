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
];
