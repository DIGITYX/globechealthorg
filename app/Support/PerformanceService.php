<?php

namespace App\Support;

use App\Services\ExamModeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Student performance: approved semester results, online exams (released),
 * learning progress, practice quizzes, assignments and attendance.
 * forStudent() gives one student's full report; forGroup() the same key
 * figures for a whole class in a handful of queries.
 */
class PerformanceService
{
    /** source => [semester table, marks table] */
    private const RESULT_TABLES = [
        'admin' => ['marksheet_semesters', 'marksheet_submits'], 'institute' => ['marksheet_semesters', 'marksheet_submits'], 'online' => ['marksheet_semesters', 'marksheet_submits'],
        'old_admin' => ['old_marksheet_semesters', 'old_marksheet_submits'], 'old_institute' => ['old_marksheet_semesters', 'old_marksheet_submits'],
        '226_admin' => ['old_marksheet_semesters_22_26', 'old_marksheet_submits_22_26'], '226_institute' => ['old_marksheet_semesters_22_26', 'old_marksheet_submits_22_26'],
    ];

    public static function forStudent(string $source, string $enr): array
    {
        $svc = app(ExamModeService::class);
        $profile = $svc->profile($source, $enr) ?? [];
        $contact = $svc->contact($source, $enr) ?? [];

        // Semester results (approved only).
        $semesters = collect();
        if (isset(self::RESULT_TABLES[$source]) && Schema::hasTable(self::RESULT_TABLES[$source][0])) {
            [$semT, $markT] = self::RESULT_TABLES[$source];
            $sems = DB::table($semT)->where('enrollment_no', $enr)->where('marksheet_status', 'approved')->orderBy('syllabus_year')->get();
            $marks = DB::table($markT)->where('enrollment_no', $enr)->whereIn('syllabus_year', $sems->pluck('syllabus_year'))->get()->groupBy('syllabus_year');
            $semesters = $sems->map(function ($s) use ($marks) {
                $rows = $marks[$s->syllabus_year] ?? collect();
                $got = $rows->sum(fn ($r) => (float) $r->total_marks);
                $max = $rows->sum(fn ($r) => (float) $r->theory_max_marks + (float) $r->practical_max_marks);
                $failed = $rows->filter(fn ($r) => preg_match('/fail|^f$|^ab/i', (string) $r->result))->count();

                return ['label' => $s->semester_label ?: $s->syllabus_year, 'subjects' => $rows->count(), 'got' => $got, 'max' => $max,
                    'pct' => $max > 0 ? round(100 * $got / $max, 1) : null, 'failed' => $failed,
                    'best' => $rows->sortByDesc(fn ($r) => self::ratio($r))->first()?->subject_name, 'weak' => $rows->sortBy(fn ($r) => self::ratio($r))->first()?->subject_name];
            })->values();
        }

        // Online exams with released results.
        $exams = DB::table('exam_attempts as a')->join('exam_exams as e', 'e.id', '=', 'a.exam_id')
            ->where('a.student_source', $source)->where('a.enrollment_no', $enr)->whereNotNull('e.result_released_at')->whereNotNull('a.final_score')
            ->orderByDesc('a.started_at')->get(['e.title', 'e.code', 'e.pass_marks', 'a.final_score', 'a.started_at'])
            ->map(fn ($a) => ['title' => $a->title, 'score' => (float) $a->final_score, 'pass' => (float) $a->pass_marks, 'passed' => (float) $a->final_score >= (float) $a->pass_marks,
                'date' => Carbon::parse($a->started_at, 'UTC')->tz('Asia/Kolkata')]);

        // Learning.
        $lms = self::lmsFor([[$source, $enr]], $profile['course'] ?? null)[$source . '|' . $enr] ?? self::emptyLms();
        $assign = DB::table('lms_submissions as s')->join('lms_lessons as l', 'l.id', '=', 's.lms_lesson_id')
            ->where('s.student_source', $source)->where('s.enrollment_no', $enr)->orderByDesc('s.submitted_at')
            ->get(['l.title', 's.status', 's.marks', 'l.max_marks', 's.submitted_at', 's.is_late']);
        $quizzes = DB::table('lms_quiz_attempts as q')->join('lms_lessons as l', 'l.id', '=', 'q.lms_lesson_id')
            ->where('q.student_source', $source)->where('q.enrollment_no', $enr)
            ->select('l.title', DB::raw('MAX(q.pct) best'), DB::raw('COUNT(*) tries'))->groupBy('l.id', 'l.title')->orderBy('l.title')->get();

        $attRows = AttendanceService::forStudent($source, $enr);
        $att = AttendanceService::summarise($attRows);

        return [
            'source' => $source, 'enrollment_no' => $enr, 'name' => trim((string) ($contact['name'] ?? '')) ?: $enr, 'profile' => $profile,
            'semesters' => $semesters, 'exams' => $exams, 'lms' => $lms, 'assignments' => $assign, 'quizzes' => $quizzes,
            'attendance' => $att, 'att_by_subject' => $attRows->groupBy('subject')->map(fn ($g) => AttendanceService::summarise($g))->sortKeys(),
            'doubts' => DB::table('doubts')->where('student_source', $source)->where('enrollment_no', $enr)->count(),
            'flags' => self::flags($att['pct'], $lms['pct'], $semesters->last()['pct'] ?? null, $exams->where('passed', false)->count(), $semesters->sum('failed')),
        ];
    }

    /**
     * Key figures for a class: one row per student of the roster.
     * Each row: source, enrollment_no, name, institute, att, lms, quiz, exam_pass, exams, result, flags.
     */
    public static function forGroup(string $course, ?string $session, ?string $batch, ?string $institute): Collection
    {
        $roster = collect(app(ExamModeService::class)->studentsForCourse($course, $session ?: null, $batch ?: null, $institute ?: null));
        if ($roster->isEmpty()) {
            return collect();
        }
        $keys = $roster->map(fn ($s) => [$s['source'], $s['enrollment_no']])->all();
        $enrs = $roster->pluck('enrollment_no')->unique()->values();
        $att = AttendanceService::register($course, $session, $batch, $institute, Carbon::today('Asia/Kolkata')->subYears(2), Carbon::today('Asia/Kolkata'))['students']
            ->keyBy(fn ($s) => $s['source'] . '|' . $s['enrollment_no']);
        $lms = self::lmsFor($keys, $course);
        $exams = DB::table('exam_attempts as a')->join('exam_exams as e', 'e.id', '=', 'a.exam_id')->whereIn('a.enrollment_no', $enrs)
            ->whereNotNull('e.result_released_at')->whereNotNull('a.final_score')
            ->get(['a.student_source', 'a.enrollment_no', 'a.final_score', 'e.pass_marks'])->groupBy(fn ($a) => $a->student_source . '|' . $a->enrollment_no);
        $results = self::latestResultPct($roster);

        return $roster->map(function ($s) use ($att, $lms, $exams, $results) {
            $k = $s['source'] . '|' . $s['enrollment_no'];
            $ex = $exams[$k] ?? collect();
            $a = $att[$k]['pct'] ?? null;
            $l = $lms[$k] ?? self::emptyLms();
            $r = $results[$k] ?? null;
            $examFails = $ex->filter(fn ($x) => (float) $x->final_score < (float) $x->pass_marks)->count();

            return $s + ['att' => $a, 'lms' => $l['pct'], 'quiz' => $l['quiz'], 'exams' => $ex->count(), 'exam_pass' => $ex->count() ? (int) round(100 * ($ex->count() - $examFails) / $ex->count()) : null,
                'result' => $r, 'flags' => self::flags($a, $l['pct'], $r, $examFails, 0)];
        })->values();
    }

    // ------------------------------------------------------------------

    /** Learning progress per student for the published courses of $course: pct of lessons done and best-quiz average. */
    private static function lmsFor(array $keys, ?string $course): array
    {
        if (!$course || !$keys) {
            return [];
        }
        $lessonIds = DB::table('lms_lessons as l')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')->join('lms_courses as c', 'c.id', '=', 'm.lms_course_id')
            ->where('c.status', 'published')->whereNull('c.institute_id')
            ->whereRaw("LOWER(TRIM(REGEXP_REPLACE(c.course_name, '[[:space:]]+', ' '))) = ?", [mb_strtolower(preg_replace('/\s+/u', ' ', trim($course)))])->where('l.is_published', true)->get(['l.id', 'l.type']);
        // Same rule as My Learning: a quiz counts only once it has questions.
        $withQuestions = DB::table('lms_quiz_questions')->whereIn('lms_lesson_id', $lessonIds->where('type', 'quiz')->pluck('id'))->distinct()->pluck('lms_lesson_id')->flip();
        $lessonIds = $lessonIds->filter(fn ($l) => $l->type !== 'quiz' || isset($withQuestions[$l->id]))->pluck('id')->values();
        if ($lessonIds->isEmpty()) {
            return [];
        }
        $enrs = collect($keys)->pluck(1)->unique()->values();
        $done = DB::table('lms_progress')->whereIn('lms_lesson_id', $lessonIds)->whereIn('enrollment_no', $enrs)->whereNotNull('completed_at')
            ->select('student_source', 'enrollment_no', DB::raw('COUNT(*) n'))->groupBy('student_source', 'enrollment_no')->get()
            ->mapWithKeys(fn ($r) => [$r->student_source . '|' . $r->enrollment_no => (int) $r->n]);
        $quiz = DB::query()->fromSub(DB::table('lms_quiz_attempts')->whereIn('lms_lesson_id', $lessonIds)->whereIn('enrollment_no', $enrs)
            ->select('student_source', 'enrollment_no', 'lms_lesson_id', DB::raw('MAX(pct) best'))->groupBy('student_source', 'enrollment_no', 'lms_lesson_id'), 'b')
            ->select('student_source', 'enrollment_no', DB::raw('AVG(best) avg_best'))->groupBy('student_source', 'enrollment_no')->get()
            ->mapWithKeys(fn ($r) => [$r->student_source . '|' . $r->enrollment_no => (int) round($r->avg_best)]);
        $total = $lessonIds->count();
        $out = [];
        foreach ($keys as [$src, $enr]) {
            $k = $src . '|' . $enr;
            $d = $done[$k] ?? 0;
            $out[$k] = ['total' => $total, 'done' => $d, 'pct' => (int) round(100 * $d / $total), 'quiz' => $quiz[$k] ?? null];
        }

        return $out;
    }

    private static function emptyLms(): array
    {
        return ['total' => 0, 'done' => 0, 'pct' => null, 'quiz' => null];
    }

    /** Percentage of the latest approved semester, per student (one query per result table). */
    private static function latestResultPct(Collection $roster): array
    {
        $out = [];
        foreach ($roster->groupBy(fn ($s) => self::RESULT_TABLES[$s['source']][0] ?? '') as $semT => $group) {
            if ($semT === '' || !Schema::hasTable($semT)) {
                continue;
            }
            $markT = self::RESULT_TABLES[$group->first()['source']][1];
            $latest = DB::table($semT)->whereIn('enrollment_no', $group->pluck('enrollment_no'))->where('marksheet_status', 'approved')
                ->select('enrollment_no', DB::raw('MAX(syllabus_year) y'))->groupBy('enrollment_no')->pluck('y', 'enrollment_no');
            if ($latest->isEmpty()) {
                continue;
            }
            $sums = DB::table($markT)->whereIn('enrollment_no', $latest->keys())
                ->select('enrollment_no', 'syllabus_year', DB::raw('SUM(CAST(total_marks AS DECIMAL(10,2))) got'), DB::raw('SUM(CAST(theory_max_marks AS DECIMAL(10,2)) + CAST(COALESCE(practical_max_marks, 0) AS DECIMAL(10,2))) mx'))
                ->groupBy('enrollment_no', 'syllabus_year')->get();
            foreach ($group as $s) {
                $y = $latest[$s['enrollment_no']] ?? null;
                $row = $y === null ? null : $sums->first(fn ($r) => $r->enrollment_no === $s['enrollment_no'] && (string) $r->syllabus_year === (string) $y);
                if ($row && (float) $row->mx > 0) {
                    $out[$s['source'] . '|' . $s['enrollment_no']] = round(100 * (float) $row->got / (float) $row->mx, 1);
                }
            }
        }

        return $out;
    }

    private static function ratio(object $r): float
    {
        $max = (float) $r->theory_max_marks + (float) $r->practical_max_marks;

        return $max > 0 ? (float) $r->total_marks / $max : 0;
    }

    /** Plain-language warnings shown to teachers and the student. */
    private static function flags(?int $att, ?int $lms, ?float $result, int $examFails, int $subjectFails): array
    {
        $f = [];
        if ($att !== null && $att < AttendanceService::MIN_PCT) {
            $f[] = 'Attendance ' . $att . '%';
        }
        if ($subjectFails > 0) {
            $f[] = $subjectFails . ' subject' . ($subjectFails > 1 ? 's' : '') . ' not passed';
        }
        if ($examFails > 0) {
            $f[] = $examFails . ' online exam' . ($examFails > 1 ? 's' : '') . ' not passed';
        }
        if ($result !== null && $result < 40) {
            $f[] = 'Result ' . $result . '%';
        }
        if ($lms !== null && $lms < 25) {
            $f[] = 'Learning ' . $lms . '% done';
        }

        return $f;
    }
}
