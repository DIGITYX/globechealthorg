<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * An information page of another institute that its admin has not written yet.
 * GAHSC's default text (with GAHSC's own accreditations and claims) is never
 * shown in its place; a short "being prepared" page is shown instead.
 */
class ContentNotReady extends RuntimeException
{
    public function __construct(public string $label)
    {
        parent::__construct('Page not written yet: ' . $label);
    }
}
