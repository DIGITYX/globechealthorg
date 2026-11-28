<?php

namespace App\Support;

use App\Services\ExamModeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Attendance figures from both registers:
 *   classroom  att_sessions / att_marks (P, L = present; A = absent; E = excused, not counted)
 *   online     online_classes / online_class_attendance (present, or joined and not marked absent)
 */
class AttendanceService
{
    public const STATUSES = ['P' => 'Present', 'L' => 'Late', 'A' => 'Absent', 'E' => 'Excused'];
    public const MIN_PCT = 75;

    /** Every counted class of one student, newest first: [date, subject, kind, status (P/L/A/E), topic]. */
    public static function forStudent(string $source, string $enrollment): Collection
    {
        $rows = DB::table('att_marks as m')->join('att_sessions as s', 's.id', '=', 'm.att_session_id')
            ->where('m.student_source', $source)->where('m.enrollment_no', $enrollment)
            ->get(['s.held_on as d', 's.subject', 's.topic', 's.period', 'm.status'])
            ->map(fn ($r) => ['date' => Carbon::parse($r->d), 'subject' => $r->subject ?: 'General', 'kind' => 'Classroom', 'status' => $r->status, 'topic' => trim(($r->period ? $r->period . ' · ' : '') . ($r->topic ?? ''))]);

        $profile = app(ExamModeService::class)->profile($source, $enrollment);
        if ($profile && $profile['course']) {
            $held = DB::table('online_classes')->where('course_name', $profile['course'])->where('status', '!=', 'cancelled')->where('starts_at', '<=', now('UTC'))
                ->where(fn ($q) => $q->whereNull('session')->orWhere('session', '')->orWhere('session', $profile['session']))
                ->where(fn ($q) => $q->whereNull('batch_month')->orWhere('batch_month', '')->orWhere('batch_month', $profile['batch_month']))
                ->where(fn ($q) => $q->whereNull('institute_name')->orWhere('institute_name', '')->orWhere('institute_name', $profile['institute']))
                ->get(['id', 'title', 'subject', 'starts_at']);
            $att = DB::table('online_class_attendance')->whereIn('class_id', $held->pluck('id'))->where('student_source', $source)->where('enrollment_no', $enrollment)
                ->get(['class_id', 'status', 'first_joined_at'])->keyBy('class_id');
            foreach ($held as $c) {
                $a = $att[$c->id] ?? null;
                $present = $a && ($a->status === 'present' || ($a->status === null && $a->first_joined_at));
                $rows->push(['date' => Carbon::parse($c->starts_at, 'UTC')->tz('Asia/Kolkata')->startOfDay(), 'subject' => $c->subject ?: 'General', 'kind' => 'Online class',
                    'status' => $present ? 'P' : 'A', 'topic' => $c->title]);
            }
        }

        return $rows->sortByDesc(fn ($r) => $r['date']->getTimestamp())->values();
    }

    /** ['held' => counted classes, 'present' => n, 'pct' => int|null] */
    public static function summarise(Collection $rows): array
    {
        $counted = $rows->where('status', '!=', 'E');
        $present = $counted->whereIn('status', ['P', 'L'])->count();
        $held = $counted->count();

        return ['held' => $held, 'present' => $present, 'pct' => $held ? (int) round(100 * $present / $held) : null];
    }

    /**
     * Register grid for a group: students x classroom sessions in a date range,
     * plus each student's online-class figures for the same range.
     */
    public static function register(string $course, ?string $session, ?string $batch, ?string $institute, Carbon $from, Carbon $to): array
    {
        $roster = collect(app(ExamModeService::class)->studentsForCourse($course, $session ?: null, $batch ?: null, $institute ?: null))
            ->keyBy(fn ($s) => $s['source'] . '|' . $s['enrollment_no']);
        $sessions = DB::table('att_sessions')->where('course_name', $course)->whereBetween('held_on', [$from->toDateString(), $to->toDateString()])
            ->when($session, fn ($q) => $q->where('session', $session))->when($batch, fn ($q) => $q->where('batch_month', $batch))
            ->when($institute, fn ($q) => $q->where('institute_name', $institute))
            ->orderBy('held_on')->orderBy('id')->get();
        $marks = DB::table('att_marks')->whereIn('att_session_id', $sessions->pluck('id'))->get()
            ->groupBy(fn ($m) => $m->student_source . '|' . $m->enrollment_no)->map(fn ($g) => $g->pluck('status', 'att_session_id'));

        $online = DB::table('online_classes')->where('course_name', $course)->where('status', '!=', 'cancelled')
            ->whereBetween('starts_at', [$from->copy()->startOfDay()->utc(), min($to->copy()->endOfDay()->utc(), now('UTC'))])
            ->when($session, fn ($q) => $q->where(fn ($w) => $w->whereNull('session')->orWhere('session', '')->orWhere('session', $session)))
            ->when($batch, fn ($q) => $q->where(fn ($w) => $w->whereNull('batch_month')->orWhere('batch_month', '')->orWhere('batch_month', $batch)))
            ->when($institute, fn ($q) => $q->where(fn ($w) => $w->whereNull('institute_name')->orWhere('institute_name', '')->orWhere('institute_name', $institute)))
            ->get(['id', 'institute_name']);
        $onlineAtt = DB::table('online_class_attendance')->whereIn('class_id', $online->pluck('id'))->get()
            ->groupBy(fn ($a) => $a->student_source . '|' . $a->enrollment_no)
            ->map(fn ($g) => $g->filter(fn ($a) => $a->status === 'present' || ($a->status === null && $a->first_joined_at))->count());

        $students = $roster->map(function ($s, $key) use ($sessions, $marks, $online, $onlineAtt) {
            $mine = $marks[$key] ?? collect();
            $cells = $sessions->mapWithKeys(fn ($x) => [$x->id => $mine[$x->id] ?? null]);
            $counted = $cells->filter(fn ($v) => $v !== null && $v !== 'E');
            // Online classes meant for this student's centre (or for every centre).
            $mineOnline = $online->filter(fn ($c) => ($c->institute_name ?? '') === '' || $c->institute_name === ($s['institute'] ?? null))->count();
            $present = $counted->filter(fn ($v) => in_array($v, ['P', 'L'], true))->count() + min((int) ($onlineAtt[$key] ?? 0), $mineOnline);
            $held = $counted->count() + $mineOnline;

            return $s + ['cells' => $cells, 'present' => $present, 'held' => $held, 'pct' => $held ? (int) round(100 * $present / $held) : null];
        })->values();

        return ['students' => $students, 'sessions' => $sessions, 'online' => $online->count()];
    }
}
