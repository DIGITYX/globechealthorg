<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/** Analytics dashboards: head office (everything) and study centre (own students only). */
class AnalyticsController extends Controller
{
    /**
     * 0 means every month from the first admission on record. Without it the
     * chart could only reach back 36 months, so a centre's older intakes —
     * and this council's first ones, from 2022 — were invisible at any
     * setting.
     */
    public const PERIODS = [0 => 'All months', 6 => 'Last 6 months', 12 => 'Last 12 months', 24 => 'Last 24 months', 36 => 'Last 36 months'];

    /** All months, so every intake is on the chart without touching the filter. */
    public const DEFAULT_PERIOD = 0;

    public function admin(Request $request, AnalyticsService $svc)
    {
        return $this->render($request, $svc, null, route('admindashboard'), 'Admin panel');
    }

    public function centre(Request $request, AnalyticsService $svc)
    {
        $centre = Auth::guard('center')->user();
        abort_unless($centre, 403);

        return $this->render($request, $svc, (string) $centre->institute_name, route('center-dashboard'), 'Centre dashboard');
    }

    private function render(Request $request, AnalyticsService $svc, ?string $centre, string $back, string $backLabel)
    {
        $months = (int) $request->query('months', self::DEFAULT_PERIOD);
        $months = isset(self::PERIODS[$months]) ? $months : self::DEFAULT_PERIOD;
        $key = 'analytics:' . md5(($centre ?? '*') . '|' . $months);
        if ($request->boolean('refresh')) {
            Cache::forget($key);
        }
        $data = Cache::remember($key, 600, fn () => $svc->dashboard($months, $centre) + ['generated_at' => now('Asia/Kolkata')->format('d M Y, h:i A')]);

        return view('analytics.dashboard', ['d' => $data, 'months' => $months, 'periods' => self::PERIODS, 'centre' => $centre, 'back' => $back, 'backLabel' => $backLabel]);
    }
}
