<?php

namespace App\Support;

use App\Services\ExamModeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Online Class emails to the class's students (same outbox and sender as the
 * exam emails, see ExamMailer):
 *
 *  class_scheduled  one email per student for a new class or weekly series
 *  class_changed    the date or time of a class changed
 *  class_cancelled  a class was cancelled (with the reason)
 *  class_reminder   about an hour before the start
 *
 * The Meet link is never put in an email: students join through the portal,
 * which records attendance.
 */
class ClassMailer
{
    private const TZ = 'Asia/Kolkata';

    public const KIND_LABELS = [
        'class_scheduled' => 'Class scheduled',
        'class_changed' => 'Time changed',
        'class_cancelled' => 'Class cancelled',
        'class_reminder' => 'Reminder (1 h)',
    ];

    /** New class or weekly series: one email per student listing every date. */
    public static function scheduled(array $classIds): int
    {
        $classes = DB::table('online_classes')->whereIn('id', $classIds)->orderBy('starts_at')->get();
        $first = $classes->first();
        if (!$first) {
            return 0;
        }
        $dates = $classes->map(fn ($c) => self::ist($c->starts_at))->all();

        return self::toRoster($first, 'class_scheduled', ['dates' => $dates], (string) $first->id);
    }

    /** Date or time moved: tell the students the new time. */
    public static function changed(object $class, string $oldStartsAt): int
    {
        if (Carbon::parse($class->starts_at, 'UTC')->isPast()) {
            return 0;
        }
        DB::table('exam_mail_outbox')->where('class_id', $class->id)->where('kind', 'class_reminder')->where('status', 'queued')
            ->update(['status' => 'skipped', 'last_error' => 'Class time changed', 'updated_at' => now()]);

        return self::toRoster($class, 'class_changed', ['old_start' => self::ist($oldStartsAt)], $class->id . '|' . Carbon::parse($class->starts_at)->timestamp);
    }

    public static function cancelled(object $class, string $reason): int
    {
        if (Carbon::parse($class->starts_at, 'UTC')->addMinutes((int) $class->duration_min)->isPast()) {
            return 0;
        }
        DB::table('exam_mail_outbox')->where('class_id', $class->id)->where('status', 'queued')
            ->update(['status' => 'skipped', 'last_error' => 'Class cancelled before sending', 'updated_at' => now()]);

        return self::toRoster($class, 'class_cancelled', ['reason' => $reason], (string) $class->id);
    }

    /** Classes starting in 10-70 minutes get one reminder (per start time). */
    public static function queueDueReminders(): int
    {
        $now = Carbon::now('UTC');
        $n = 0;
        foreach (DB::table('online_classes')->where('status', 'scheduled')->whereBetween('starts_at', [$now->copy()->addMinutes(10), $now->copy()->addMinutes(70)])->get() as $c) {
            $n += self::toRoster($c, 'class_reminder', [], $c->id . '|' . Carbon::parse($c->starts_at)->timestamp);
        }

        return $n;
    }

    /** Outbox counts for one class: kind => status => n. */
    public static function stats(int $classId): array
    {
        $out = [];
        foreach (DB::table('exam_mail_outbox')->where('class_id', $classId)->select('kind', 'status', DB::raw('COUNT(*) n'))->groupBy('kind', 'status')->get() as $r) {
            $out[$r->kind][$r->status] = (int) $r->n;
        }

        return $out;
    }

    /** Should a queued class email still go out? (checked by the sender) */
    public static function stillValid(object $row): bool
    {
        $c = DB::table('online_classes')->where('id', $row->class_id)->first(['status', 'starts_at', 'duration_min']);
        if (!$c) {
            return false;
        }
        if ($row->kind === 'class_cancelled') {
            return true;
        }

        return $c->status === 'scheduled' && Carbon::parse($c->starts_at, 'UTC')->addMinutes((int) $c->duration_min)->isFuture();
    }

    // ---------------------------------------------------------------------

    private static function toRoster(object $class, string $kind, array $extra, string $suffix): int
    {
        $modes = app(ExamModeService::class);
        $teacher = $class->teacher_id ? DB::table('staff_members')->where('id', $class->teacher_id)->value('name') : null;
        $base = [
            'class_title' => $class->title, 'subject' => $class->subject, 'course' => $class->course_name, 'teacher' => $teacher,
            'start' => self::ist($class->starts_at), 'duration' => $class->duration_min . ' minutes',
            'join_from' => Carbon::parse($class->starts_at, 'UTC')->subMinutes(\App\Http\Controllers\StudentClassController::JOIN_EARLY_MIN)->tz(self::TZ)->format('h:i A'),
            'portal_url' => rtrim((string) config('app.url'), '/') . parse_url(route('online-class'), PHP_URL_PATH),
        ] + $extra;
        $subject = Str::limit(match ($kind) {
            'class_scheduled' => count($extra['dates'] ?? []) > 1 ? "Online classes scheduled: {$class->title} (" . count($extra['dates']) . ' weekly classes)' : "Online class scheduled: {$class->title} ({$base['start']} IST)",
            'class_changed' => "Online class time changed: {$class->title}, now {$base['start']} IST",
            'class_cancelled' => "Online class cancelled: {$class->title} ({$base['start']} IST)",
            'class_reminder' => "Starting soon: {$class->title} at {$base['start']} IST",
            default => $class->title,
        }, 250, '');

        $queued = 0;
        foreach ($modes->studentsForCourse($class->course_name, $class->session, $class->batch_month, $class->institute_name) as $s) {
            $contact = $modes->contact($s['source'], $s['enrollment_no']);
            $email = trim((string) ($contact['email'] ?? ''));
            $email = $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
            $row = [
                'exam_id' => null, 'class_id' => $class->id, 'kind' => $kind, 'recipient_type' => 'student',
                'student_source' => $s['source'], 'enrollment_no' => $s['enrollment_no'], 'to_email' => $email,
                'to_name' => trim((string) ($contact['name'] ?? '')) ?: $s['name'],
                'subject' => $subject, 'payload' => json_encode($base + ['enrollment_no' => $s['enrollment_no']]),
                'status' => $email ? 'queued' : 'no_email',
                'dedupe_key' => Str::limit(implode('|', [$kind, $suffix, $s['source'], $s['enrollment_no']]), 191, ''),
                'created_at' => now(), 'updated_at' => now(),
            ];
            $queued += DB::table('exam_mail_outbox')->insertOrIgnore($row) && $email ? 1 : 0;
        }
        if ($queued) {
            ExamMailer::kick();
        }

        return $queued;
    }

    private static function ist($v): string
    {
        return Carbon::parse($v, 'UTC')->tz(self::TZ)->format('D d M Y, h:i A');
    }
}
