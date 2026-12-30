<?php

namespace App\Support;

use App\Models\AddInstitute;
use App\Models\CreateCourse;
use App\Models\LandingStatistic;
use App\Models\MemberContent;
use App\Models\PlacementpartnerContent;
use App\Models\VisitorLog;
use App\Services\StudentTotalsService;

/**
 * The landing statistics shown on the website's home menu (courses, students,
 * placements, members, study centres, unique visitors).
 *
 * Every consumer — the home page, the admin panel's Landing Statistics table
 * and the Infographics & Reports page — reads them through here, so the
 * number a visitor sees can never disagree with the number the admin sees.
 *
 * Each stat has two modes (the admin's "Use Dynamic?" toggle):
 *   dynamic = a live DB count (students counts approved new + old + 22-26 +
 *             legacy students, see StudentTotalsService)
 *   static  = the value typed into the admin panel
 */
class LandingStats
{
    /** @return array<string, int> live DB counts, keyed by stat_key */
    public static function dynamic(): array
    {
        return [
            'courses' => CreateCourse::count(),
            'students' => StudentTotalsService::students(),
            'placements' => PlacementpartnerContent::count(),
            'members' => MemberContent::count(),
            'study_centers' => AddInstitute::count(),
            'unique_visitors' => VisitorLog::count(),
        ];
    }

    /**
     * The live DB counts, cached for five minutes — the same cache values()
     * uses. For text that states a figure as fact rather than showing the
     * office's own editorial number (which the admin panel can set by hand).
     *
     * @return array<string, int>
     */
    public static function realCounts(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('landing-stats-dynamic', 300, fn () => self::dynamic());
    }

    /**
     * What each stat should display right now: the live DB count when the
     * admin enabled "Use Dynamic?", otherwise the stored static value (0 for
     * a stat that has never been configured).
     *
     * @param  array<int, string>|null  $keys  limit to these stats (defaults to all)
     * @return array<string, int>
     */
    public static function values(?array $keys = null): array
    {
        $rows = LandingStatistic::all()->keyBy('stat_key');
        // Visitors' pages: the live counts are cached for 5 minutes (the student
        // count scans the certificate tables and was most of the home page time).
        $dynamic = \Illuminate\Support\Facades\Cache::remember('landing-stats-dynamic', 300, fn () => self::dynamic());
        $keys = $keys ?? array_keys($dynamic);

        $values = [];
        foreach ($keys as $key) {
            $stat = $rows->get($key);
            $values[$key] = $stat
                ? ($stat->use_dynamic ? ($dynamic[$key] ?? 0) : (int) $stat->stat_value)
                : (int) ($dynamic[$key] ?? 0);
        }

        return $values;
    }
}
