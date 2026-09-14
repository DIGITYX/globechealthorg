<?php

namespace App\Support;

use Carbon\Carbon;

class MonthHelper
{
    /**
     * Sort month names in calendar order (January → December), accepting both
     * full and short month names (Jan, Feb, …). Unknown values sink to the end.
     */
    public static function calendarSort(array $months): array
    {
        $monthOrder = [
            'January' => 1, 'February' => 2, 'March' => 3, 'April' => 4,
            'May' => 5, 'June' => 6, 'July' => 7, 'August' => 8,
            'September' => 9, 'October' => 10, 'November' => 11, 'December' => 12,
            'Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4,
            'Jun' => 6, 'Jul' => 7, 'Aug' => 8, 'Sep' => 9, 'Oct' => 10, 'Nov' => 11, 'Dec' => 12,
        ];

        usort($months, fn($a, $b) => ($monthOrder[$a] ?? 99) - ($monthOrder[$b] ?? 99));

        return array_values($months);
    }

    /**
     * Parse a session date that may be stored in different formats (dd/mm/yyyy
     * from the jQuery UI datepicker, yyyy-mm-dd from direct DB inserts, etc.).
     * Returns null when the value can't be parsed.
     */
    public static function parseSessionDate(?string $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        $trimmed = trim($value);

        // Try dd/mm/yyyy first (jQuery UI datepicker default).
        try {
            $result = Carbon::createFromFormat('d/m/Y', $trimmed);
            if ($result !== false) {
                return $result;
            }
        } catch (\Exception $e) {
            // Not in d/m/Y format, fall through.
        }

        // Fall back to yyyy-mm-dd (ISO format).
        try {
            $result = Carbon::createFromFormat('Y-m-d', $trimmed);
            if ($result !== false) {
                return $result;
            }
        } catch (\Exception $e) {
            // Not in Y-m-d format, fall through.
        }

        // Last resort: loose parse.
        try {
            return Carbon::parse($trimmed);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Given a session model with start_date/end_date and a target year, return
     * the list of month names that fall inside the intersection of that calendar
     * year and the session's active window.
     *
     * Example: session starting 01/06/2026, ending 30/07/2027.
     *   year=2026 → June..December
     *   year=2027 → January..July
     *   year=2025 → [] (session hasn't started yet)
     */
    public static function monthsForSessionYear(string $sessionName, ?string $year, string $modelClass): array
    {
        if (! $year || ! preg_match('/^\d{4}$/', $year)) {
            return [];
        }

        $yearStart = Carbon::create((int) $year, 1, 1, 0, 0, 0);
        $yearEnd   = Carbon::create((int) $year, 12, 31, 23, 59, 59);

        $sessionRow = $modelClass::where('session_name', $sessionName)->first();
        if (! $sessionRow || empty($sessionRow->start_date) || empty($sessionRow->end_date)) {
            return [];
        }

        $sessionStart = self::parseSessionDate($sessionRow->start_date);
        $sessionEnd   = self::parseSessionDate($sessionRow->end_date);

        if ($sessionStart === null || $sessionEnd === null) {
            return [];
        }

        $overlapStart = $sessionStart->max($yearStart);
        $overlapEnd   = $sessionEnd->min($yearEnd);

        if ($overlapStart->gt($overlapEnd)) {
            return [];
        }

        $months = [];
        $cursor = $overlapStart->copy()->startOfMonth();
        $last   = $overlapEnd->copy()->startOfMonth();

        while ($cursor->lte($last)) {
            $months[] = $cursor->format('F');
            $cursor->addMonth();
        }

        return $months;
    }
}
