<?php

namespace App\Rules;

use App\Support\Turnstile;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** The Cloudflare Turnstile token on a login form (see App\Support\Turnstile). */
class ValidTurnstile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!Turnstile::verify(is_string($value) ? $value : null)) {
            $fail('Security verification failed. Please try again.');
        }
    }
}
