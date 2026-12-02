<?php

namespace App\Exceptions;

use RuntimeException;

/** Adding a student / centre / staff login would go over the institute's plan. */
class PlanLimitReached extends RuntimeException
{
    private const LABELS = ['students' => 'students', 'centres' => 'study centres', 'staff' => 'staff logins'];

    public function __construct(public string $key, public int $max, public int $used)
    {
        parent::__construct(sprintf(
            'Your plan allows %s %s and %s are already in use. Please upgrade the plan to add more.',
            number_format($max), self::LABELS[$key] ?? $key, number_format($used)
        ));
    }
}
