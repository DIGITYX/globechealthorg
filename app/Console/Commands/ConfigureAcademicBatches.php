<?php

namespace App\Console\Commands;

use App\Support\MonthHelper;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fill in Batch Schedule and Seat Configuration for every course of the three
 * academics sections (New, Old, 22-26), following the pattern the office
 * already uses:
 *
 *   up to 3 months  → a batch every month
 *   4 to 6 months   → a batch every quarter (January, April, July, October)
 *   longer          → a batch every half year (January, July)
 *
 * and 1000 seats for every batch month of every course.
 *
 * Nothing is ever removed. A batch month that is already there is left exactly
 * as it is (so a seat row keeps its filled_seats), and a month the office added
 * outside the pattern is reported, never deleted — an extra intake may well be
 * deliberate.
 *
 * Re-run it after adding a course or a session; it only adds what is missing.
 */
class ConfigureAcademicBatches extends Command
{
    protected $signature = 'academics:batches
        {--section=all : new, old, 226 or all}
        {--seats=1000 : seats for each batch month}
        {--session= : only this session name}
        {--dry-run : show what would be added and change nothing}';

    protected $description = 'Create the missing batch months and seat rows for every course (New / Old / 22-26)';

    private const MONTHLY = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];

    private const QUARTERLY = ['January', 'April', 'July', 'October'];

    private const HALF_YEARLY = ['January', 'July'];

    /** The three sections: course table, batch table, seat table, session table. */
    private const SECTIONS = [
        'new' => [
            'courses' => 'create_courses', 'name' => 'academic_course_name', 'duration' => 'choose_duration',
            'batches' => 'course_batches', 'seats' => 'course_seats', 'seat_total' => 'total_seat',
            'sessions' => 'academic_sessions', 'active_only' => true, 'deleted' => null,
        ],
        'old' => [
            'courses' => 'clg_skill_development', 'name' => 'course', 'duration' => 'duration',
            'batches' => 'batch_schedule_old', 'seats' => 'occupied_old', 'seat_total' => 'total_seats',
            'sessions' => 'session_old', 'active_only' => false, 'deleted' => 'deleted',
        ],
        '226' => [
            'courses' => 'clg_skill_development_22_26', 'name' => 'course', 'duration' => 'duration',
            'batches' => 'batch_schedule_22_26', 'seats' => 'occupied_22_26', 'seat_total' => 'total_seats',
            'sessions' => 'session_22_26', 'active_only' => false, 'deleted' => 'deleted',
        ],
    ];

    public function handle(): int
    {
        $want = strtolower((string) $this->option('section'));
        $sections = $want === 'all' ? array_keys(self::SECTIONS) : [$want];
        if (!$want || array_diff($sections, array_keys(self::SECTIONS))) {
            $this->error('--section must be new, old, 226 or all.');

            return self::FAILURE;
        }
        $seats = max(1, (int) $this->option('seats'));
        $dry = (bool) $this->option('dry-run');

        $totals = ['batches' => 0, 'seats' => 0, 'extra' => 0];
        foreach ($sections as $section) {
            $this->line('');
            $this->info(strtoupper($section) . ' academics');
            $r = $this->section($section, self::SECTIONS[$section], $seats, $dry);
            foreach ($totals as $k => $v) {
                $totals[$k] = $v + $r[$k];
            }
        }

        $this->line('');
        $this->info(sprintf('%s %d batch month(s) and %d seat row(s). %d month(s) outside the pattern were left alone.',
            $dry ? 'Would add' : 'Added', $totals['batches'], $totals['seats'], $totals['extra']));

        return self::SUCCESS;
    }

    /** @return array{batches:int, seats:int, extra:int} */
    private function section(string $name, array $t, int $seats, bool $dry): array
    {
        foreach ([$t['courses'], $t['batches'], $t['seats'], $t['sessions']] as $table) {
            if (!Schema::hasTable($table)) {
                $this->warn("  $table is missing — section skipped.");

                return ['batches' => 0, 'seats' => 0, 'extra' => 0];
            }
        }

        $sessions = DB::table($t['sessions']);
        if ($t['active_only']) {
            $sessions->where('status', 'active');
        }
        if ($this->option('session')) {
            $sessions->where('session_name', $this->option('session'));
        }
        $sessions = $sessions->orderBy('session_name')->get();
        if ($sessions->isEmpty()) {
            $this->warn('  no session to configure.');

            return ['batches' => 0, 'seats' => 0, 'extra' => 0];
        }

        $courses = DB::table($t['courses']);
        if ($t['deleted']) {
            $courses->where($t['deleted'], 0);
        }
        $courses = $courses->get(['department', $t['name'] . ' as course_name', $t['duration'] . ' as duration']);

        $added = 0;
        $seatRows = 0;
        $extra = 0;
        $hasStatus = Schema::hasColumn($t['batches'], 'status');
        $seatHasStatus = Schema::hasColumn($t['seats'], 'status');
        $seatHasFilled = Schema::hasColumn($t['seats'], 'filled_seats');
        $seatHasUpdated = Schema::hasColumn($t['seats'], 'updated_at');
        $batchHasUpdated = Schema::hasColumn($t['batches'], 'updated_at');

        foreach ($sessions as $session) {
            $window = $this->sessionYears($session);
            foreach ($courses as $course) {
                $courseName = trim((string) $course->course_name);
                if ($courseName === '') {
                    continue;
                }
                $pattern = $this->pattern($course->duration);

                $have = DB::table($t['batches'])->where('course', $courseName)
                    ->where('session', $session->session_name)->pluck('batch_month')
                    ->map(fn ($m) => MonthHelper::monthNumber($m))->filter()->unique()->all();
                $wantNos = array_map(fn ($m) => MonthHelper::monthNumber($m), $pattern);
                $extra += count(array_diff($have, $wantNos));

                foreach ($pattern as $month) {
                    $no = MonthHelper::monthNumber($month);
                    if (!in_array($no, $have, true)) {
                        $added++;
                        if (!$dry) {
                            $row = ['department' => $course->department, 'course' => $courseName,
                                'session' => $session->session_name, 'batch_month' => $month, 'created_at' => now()];
                            if ($hasStatus) {
                                $row['status'] = 'active';
                            }
                            if ($batchHasUpdated) {
                                $row['updated_at'] = now();
                            }
                            DB::table($t['batches'])->insert($row);
                        }
                    }
                    // The calendar year this month falls in inside the session.
                    $year = $window[$no] ?? null;
                    if ($year === null) {
                        continue;                   // month outside the session's own window
                    }
                    $exists = DB::table($t['seats'])->where('course', $courseName)
                        ->where('session', $session->session_name)->where('year', (string) $year)
                        ->where('month', $month)->exists();
                    if (!$exists) {
                        $seatRows++;
                        if (!$dry) {
                            $row = ['department' => $course->department, 'course' => $courseName,
                                'session' => $session->session_name, 'year' => (string) $year, 'month' => $month,
                                $t['seat_total'] => $seats, 'created_at' => now()];
                            if ($seatHasFilled) {
                                $row['filled_seats'] = 0;
                            }
                            if ($seatHasStatus) {
                                $row['status'] = 'active';
                            }
                            if ($seatHasUpdated) {
                                $row['updated_at'] = now();
                            }
                            DB::table($t['seats'])->insert($row);
                        }
                    }
                }
            }
            $this->line(sprintf('  %s: %d course(s) checked', $session->session_name, $courses->count()));
        }

        $this->line(sprintf('  %s %d batch month(s), %d seat row(s); %d existing month(s) outside the pattern kept.',
            $dry ? 'would add' : 'added', $added, $seatRows, $extra));

        return ['batches' => $added, 'seats' => $seatRows, 'extra' => $extra];
    }

    /**
     * Month number => the calendar year it falls in for this session, from the
     * session's own start and end dates (July 2026 → June 2027 puts July..December
     * in 2026 and January..June in 2027). A month outside the window is absent.
     *
     * @return array<int, int>
     */
    private function sessionYears(object $session): array
    {
        $start = MonthHelper::parseSessionDate($session->start_date ?? null);
        $end = MonthHelper::parseSessionDate($session->end_date ?? null);
        if (!$start || !$end || $start->gt($end)) {
            return [];
        }
        $years = [];
        $cursor = $start->copy()->startOfMonth();
        $last = $end->copy()->startOfMonth();
        while ($cursor->lte($last)) {
            $years[(int) $cursor->format('n')] = (int) $cursor->format('Y');
            $cursor->addMonth();
        }

        return $years;
    }

    /**
     * The batch months a course of this duration should have: monthly up to
     * three months, quarterly up to six, half-yearly beyond.
     *
     * @return array<int, string>
     */
    private function pattern(?string $duration): array
    {
        $months = $this->durationInMonths($duration);
        if ($months !== null && $months <= 3) {
            return self::MONTHLY;
        }
        if ($months !== null && $months <= 6) {
            return self::QUARTERLY;
        }

        return self::HALF_YEARLY;
    }

    /** "3 Months" → 3, "1 Year" → 12, "2 Years" → 24; null when unreadable. */
    private function durationInMonths(?string $duration): ?int
    {
        if (!preg_match('/(\d+(?:\.\d+)?)\s*(month|year)/i', (string) $duration, $m)) {
            return null;
        }

        return (int) round(((float) $m[1]) * (strtolower($m[2]) === 'year' ? 12 : 1));
    }
}
