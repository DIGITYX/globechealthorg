<?php

namespace App\Http\Controllers;

abstract class Controller extends \Illuminate\Routing\Controller
{
    /**
     * Build an old-student enrollment number in the R-session format:
     *   R + last two digits of the session start year + 7 random digits.
     * e.g. session "2026-2027" → R26 + 7 digits (R261234567).
     *
     * Applies only to the old-student section (not the project-wide new
     * admission flow). Falls back to the current year if the session has no
     * recognizable 4-digit start year.
     */
    protected function oldStudentEnrollmentNumber(?string $session): string
    {
        $startYear = null;
        if ($session && preg_match('/(\d{4})/', (string) $session, $m)) {
            $startYear = (int) $m[1];
        }
        if (!$startYear) {
            $startYear = (int) date('Y');
        }
        $code = substr((string) $startYear, -2);

        return 'R' . $code . rand(1000000, 9999999);
    }
}
