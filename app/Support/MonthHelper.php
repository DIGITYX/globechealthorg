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
        return self::sessionWindowMonths($sessionName, $year, $modelClass) ?? [];
    }

    /**
     * The active window (start, end) of an academic session, or null when it
     * cannot be determined at all.
     *
     * The session row is preferred. When it is missing — a session that only
     * exists in the admission dropdowns, e.g. "2025-26" in a deployment where
     * that row was never created — the window is derived from the session name,
     * because every academic session runs from June of its first year to the end
     * of July of its second: "2026-27" → 01/06/2026 … 31/07/2027.
     *
     * @return array{0: Carbon, 1: Carbon}|null
     */
    public static function sessionWindow(string $sessionName, string $modelClass): ?array
    {
        $sessionRow = $modelClass::where('session_name', $sessionName)->first();

        if ($sessionRow && ! empty($sessionRow->start_date) && ! empty($sessionRow->end_date)) {
            $sessionStart = self::parseSessionDate($sessionRow->start_date);
            $sessionEnd   = self::parseSessionDate($sessionRow->end_date);

            if ($sessionStart !== null && $sessionEnd !== null) {
                return [$sessionStart, $sessionEnd];
            }
        }

        return self::windowFromSessionName($sessionName);
    }

    /**
     * "2026-27" / "2026-2027" → 01/06/2026 … 31/07/2027, or null when the name
     * carries no year range.
     *
     * @return array{0: Carbon, 1: Carbon}|null
     */
    private static function windowFromSessionName(string $sessionName): ?array
    {
        if (! preg_match('/(\d{4})\s*-\s*(\d{2,4})/', $sessionName, $matches)) {
            return null;
        }

        $startYear = (int) $matches[1];
        $endYear   = (int) $matches[2];

        if ($endYear < 100) {
            // "2026-27" → 2027; "1999-00" → 2000.
            $endYear += intdiv($startYear, 100) * 100;
            if ($endYear < $startYear) {
                $endYear += 100;
            }
        }

        return [
            Carbon::create($startYear, 6, 1, 0, 0, 0),
            Carbon::create($endYear, 7, 31, 23, 59, 59),
        ];
    }

    /**
     * Month names that fall inside the given calendar year of a session.
     *
     * Returns null when the session window cannot be resolved at all (nothing to
     * filter by — the caller should leave its month list untouched), and an empty
     * array when the session is known but that year lies OUTSIDE its window, so a
     * caller can honestly report "no months" instead of every month of the year.
     *
     * @return array<int, string>|null
     */
    public static function sessionWindowMonths(string $sessionName, ?string $year, string $modelClass): ?array
    {
        if (! $year || ! preg_match('/^\d{4}$/', (string) $year)) {
            return null;
        }

        $window = self::sessionWindow($sessionName, $modelClass);

        if ($window === null) {
            return null;
        }

        [$sessionStart, $sessionEnd] = $window;

        $yearStart = Carbon::create((int) $year, 1, 1, 0, 0, 0);
        $yearEnd   = Carbon::create((int) $year, 12, 31, 23, 59, 59);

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

    /**
     * Drop batch months of $year that have not opened yet.
     *
     * An admission form offered every month inside the session window, so in
     * December 2026 a student could be admitted to the July 2027 batch of
     * session 2026-27 — a year that had not even started. A batch is offered
     * only until $lookahead months ahead of today, which still lets a student
     * book the next intake in advance but not one half a year away.
     *
     * Returns the list untouched when the year cannot be read, so a caller
     * never loses its months to a bad parameter.
     *
     * @param  array<int, string>  $months
     * @return array<int, string>
     */
    public static function openMonths(array $months, ?string $year, int $lookahead = 3): array
    {
        if (! $year || ! preg_match('/^\d{4}$/', (string) $year)) {
            return $months;
        }
        $limit = Carbon::now('Asia/Kolkata')->startOfMonth()->addMonths(max(0, $lookahead));

        return array_values(array_filter($months, function ($m) use ($year, $limit) {
            $n = self::monthNumber($m);
            if ($n === null) {
                return true;                       // an unknown label is left alone
            }

            return Carbon::create((int) $year, $n, 1, 0, 0, 0, 'Asia/Kolkata')->lte($limit);
        }));
    }

    /** 1-12 for a full or short month name, null when it is neither. */
    public static function monthNumber(?string $month): ?int
    {
        $name = ucfirst(strtolower(trim((string) $month)));
        $map = ['January' => 1, 'February' => 2, 'March' => 3, 'April' => 4, 'May' => 5, 'June' => 6,
            'July' => 7, 'August' => 8, 'September' => 9, 'October' => 10, 'November' => 11, 'December' => 12,
            'Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4, 'Jun' => 6, 'Jul' => 7, 'Aug' => 8,
            'Sep' => 9, 'Sept' => 9, 'Oct' => 10, 'Nov' => 11, 'Dec' => 12];

        return $map[$name] ?? null;
    }
}
