<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Numbers for the admin dashboard home: what is waiting for a decision,
 * and month-by-month activity for the last 12 months. Cached for 5 minutes.
 */
class AdminOverview
{
    /**
     * Tables whose rows wait for an approve / reject decision, with the
     * dashboard menu entry that opens each list. The card is clickable only
     * when a target is given; the overview script triggers a click on it, so
     * the selector must match a menu item the dashboard already binds.
     */
    private const PENDING = [
        'online_applications'      => ['Online admissions', '.nav-online-admission-pending'],
        'enrollment_verifications' => ['Enrollment verifications', '.nav-verification-pending'],
        'pledges'                  => ['Pledges', '.nav-pledge-pending'],
        'membership_submissions'   => ['Membership & awards', '.nav-membership-form'],
        'affiliation_applications' => ['Affiliation applications', '.nav-affiliation-applications'],
        'employer_registrations'   => ['Employer registrations', '.nav-employer-registrations'],
        'exam_form_applications'   => ['Examination forms', '.nav-exam-form-applications'],
        // Portal activation opens embedded, through the shared data-oe-url item.
        'portal_activations'       => ['Portal activation requests', '.nav-online-exam[data-oe-url*="activation"]'],
    ];

    /** Messages that are only "read / unread". */
    private const UNREAD = [
        'contact_messages'    => ['Unread enquiries', '.nav-contact-messages'],
        'career_applications' => ['Unread job applications', '.nav-career-applications'],
    ];

    private const APPLICATIONS = ['online_applications', 'enrollment_verifications', 'pledges', 'membership_submissions', 'affiliation_applications', 'employer_registrations', 'exam_form_applications'];
    private const ENQUIRIES = ['contact_messages', 'career_applications'];

    public static function data(): array
    {
        return Cache::remember('admin-overview-v2', now()->addMinutes(5), function () {
            $pending = [];
            foreach (self::PENDING as $table => [$label, $target]) {
                // "expired" belongs with the decided ones: FreePendingSeatsAfterExpiry
                // auto-rejects an unpaid application after 30 days and frees the seat,
                // so there is nothing left for the office to decide. Counting it here
                // showed 2 online admissions waiting when only 1 actually was.
                $pending[] = ['label' => $label, 'target' => $target, 'count' => self::safe(fn () => DB::table($table)
                    ->where(fn ($q) => $q->whereNull('status')->orWhereNotIn('status', ['approved', 'reject', 'rejected', 'expired']))
                    ->count(), $table)];
            }
            foreach (self::UNREAD as $table => [$label, $target]) {
                $pending[] = ['label' => $label, 'target' => $target, 'count' => self::safe(fn () => DB::table($table)->where('is_read', false)->count(), $table)];
            }

            $months = collect(range(11, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonths($i));
            $from = $months->first()->copy();

            return [
                'pending' => $pending,
                'labels' => $months->map(fn ($m) => $m->format('M y'))->all(),
                'series' => [
                    'Applications' => self::monthly(self::APPLICATIONS, $months, $from),
                    'Enquiries' => self::monthly(self::ENQUIRIES, $months, $from),
                    'Visitors' => self::monthly(['visitor_logs'], $months, $from),
                ],
                'generated_at' => now()->format('d M Y, h:i A'),
            ];
        });
    }

    private static function monthly(array $tables, $months, Carbon $from): array
    {
        $totals = array_fill_keys($months->map(fn ($m) => $m->format('Y-m'))->all(), 0);
        foreach ($tables as $table) {
            $rows = self::safe(fn () => DB::table($table)
                ->where('created_at', '>=', $from)
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') AS ym, COUNT(*) AS n")
                ->groupBy('ym')
                ->pluck('n', 'ym')
                ->all(), $table, []);
            foreach ($rows as $ym => $n) {
                if (isset($totals[$ym])) {
                    $totals[$ym] += (int) $n;
                }
            }
        }

        return array_values($totals);
    }

    /** A missing table or column never breaks the dashboard. */
    private static function safe(callable $query, string $table, $fallback = 0)
    {
        try {
            return Schema::hasTable($table) ? $query() : $fallback;
        } catch (Throwable $e) {
            report($e);
            return $fallback;
        }
    }
}
