<?php

namespace App\Support;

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
}
