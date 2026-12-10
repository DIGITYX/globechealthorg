<?php

namespace App\Support;

use App\Http\Controllers\ExamBuilderController;
use App\Mail\ExamNoticeMail;
use App\Services\ExamModeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Online Exam emails, sent through the exam_mail_outbox table:
 *
 *  published  exam scheduled (and to students allotted later)
 *  reminder   about 24 hours before the start
 *  cancelled  only to students who were told about the exam
 *  submitted  receipt after a student's answers are saved for good
 *  result     after the results are released
 *  examiner   to staff assigned as examiner
 *
 * Emails are queued first and sent a few at a time after the page has
 * answered, so publishing for hundreds of students stays fast. Off the live
 * domain every email goes to the test inbox, never to the real address.
 */
class ExamMailer
{
    public const LIVE_HOST = 'globechealth.ac.in';
    public const TEST_INBOX = 'noreply@globechealth.ac.in';
    private const TZ = 'Asia/Kolkata';
    private const MAX_ATTEMPTS = 3;

    public const KIND_LABELS = [
        'published' => 'Exam scheduled',
        'reminder' => 'Reminder (24 h)',
        'cancelled' => 'Exam cancelled',
        'submitted' => 'Answers received',
        'result' => 'Result released',
        'examiner' => 'Examiner assigned',
    ];

    // ---------------------------------------------------------------- queue

    /** "Exam scheduled" to every allotted student (students already told are skipped). */
    public static function published(object $exam): int
    {
        return self::toStudents($exam, 'published', self::eligible($exam));
    }

    /** "Exam cancelled": only students who were sent the schedule; unsent schedule emails are dropped. */
    public static function cancelled(object $exam, string $reason): int
    {
        DB::table('exam_mail_outbox')->where('exam_id', $exam->id)->whereIn('kind', ['published', 'reminder'])->where('status', 'queued')
            ->update(['status' => 'skipped', 'last_error' => 'Exam cancelled before sending', 'updated_at' => now()]);
        $told = DB::table('exam_mail_outbox')->where('exam_id', $exam->id)->where('kind', 'published')->where('status', 'sent')
            ->get(['student_source as source', 'enrollment_no', 'to_name as name'])->map(fn ($r) => (array) $r)->all();

        return self::toStudents($exam, 'cancelled', $told, ['reason' => $reason]);
    }

    /** Receipt for one finished attempt. */
    public static function submitted(int $attemptId): void
    {
        $a = DB::table('exam_attempts')->where('id', $attemptId)->first();
        $exam = $a ? DB::table('exam_exams')->where('id', $a->exam_id)->first() : null;
        if (!$a || !$exam || $a->status === 'in_progress') {
            return;
        }
        $answered = (int) DB::table('exam_attempt_answers')->where('attempt_id', $attemptId)->count();
        $total = (int) DB::table('exam_attempt_questions')->where('attempt_id', $attemptId)->count();
        self::toStudents($exam, 'submitted', [['source' => $a->student_source, 'enrollment_no' => $a->enrollment_no, 'name' => $a->student_name]], [
            'submitted_at' => self::ist($a->submitted_at),
            'how' => $a->status === 'expired' ? 'Time ran out; your saved answers were submitted automatically.' : 'You submitted the exam.',
            'answered' => min($answered, $total) . ' of ' . $total,
            'script' => 'S-' . $a->id,
        ], (string) $a->id);
    }

    /** "Result released" to everyone who took the exam. */
    public static function results(object $exam): int
    {
        $n = 0;
        $totals = DB::table('exam_attempt_questions as q')->join('exam_attempts as a', 'a.id', '=', 'q.attempt_id')
            ->where('a.exam_id', $exam->id)->select('q.attempt_id', DB::raw('SUM(q.marks) t'))->groupBy('q.attempt_id')->pluck('t', 'attempt_id');
        foreach (DB::table('exam_attempts')->where('exam_id', $exam->id)->where('status', '!=', 'in_progress')->get() as $a) {
            $final = $a->final_score === null ? null : (float) $a->final_score;
            $n += self::toStudents($exam, 'result', [['source' => $a->student_source, 'enrollment_no' => $a->enrollment_no, 'name' => $a->student_name]], [
                'score' => $final === null ? '—' : self::num($final) . ' / ' . self::num((float) ($totals[$a->id] ?? 0)),
                'result' => $final === null ? 'Pending' : ($final >= (float) $exam->pass_marks ? 'PASS' : 'NOT PASSED'),
                'script' => 'S-' . $a->id,
            ], (string) $a->id);
        }

        return $n;
    }

    /** Tell a staff member they were assigned as examiner. */
    public static function examiner(object $exam, int $staffId): void
    {
        $s = DB::table('staff_members')->where('id', $staffId)->first(['id', 'name', 'email', 'role']);
        if (!$s) {
            return;
        }
        $data = self::examData($exam) + ['role' => $s->role === 'exam_controller' ? 'Exam Controller' : 'Examiner', 'staff_url' => self::url('staff-dashboard')];
        [$subject] = self::compose('examiner', $data, $s->name);
        self::insert([
            'exam_id' => $exam->id, 'kind' => 'examiner', 'recipient_type' => 'staff', 'to_email' => self::validEmail($s->email), 'to_name' => $s->name,
            'subject' => $subject, 'payload' => json_encode($data), 'dedupe_key' => 'examiner|' . $exam->id . '|' . $s->id,
        ]);
        self::kick();
    }

    /**
     * Reminder for published exams that start within 24 hours. Only when the
     * exam was published more than 24 hours before its start (otherwise the
     * schedule email was recent enough) and the start is at least 30 minutes away.
     */
    public static function queueDueReminders(): int
    {
        $now = Carbon::now('UTC');
        $n = 0;
        $exams = DB::table('exam_exams')->where('status', 'published')
            ->whereBetween('start_at', [$now->copy()->addMinutes(30), $now->copy()->addHours(24)])->get();
        foreach ($exams as $exam) {
            if ($exam->published_at && Carbon::parse($exam->published_at, 'UTC')->gt(Carbon::parse($exam->start_at, 'UTC')->subHours(24))) {
                continue;
            }
            $n += self::toStudents($exam, 'reminder', self::eligible($exam));
        }

        return $n;
    }

    // ---------------------------------------------------------------- send

    /** Send queued emails after the current response (or right away in the console). */
    public static function kick(): void
    {
        $job = fn () => self::drain();
        app()->runningInConsole() ? null : \Illuminate\Support\defer($job);
    }

    /**
     * Cheap hook for busy pages (exam portal, exam admin): at most every two
     * minutes, queue due reminders and send what is waiting. Works without cron.
     */
    public static function tick(): void
    {
        if (app()->runningInConsole() || !Cache::add('exam-mail-tick', 1, 120)) {
            return;
        }
        \Illuminate\Support\defer(function () {
            self::queueDueReminders();
            ClassMailer::queueDueReminders();
            self::drain();
        });
    }

    /** Send up to $limit queued emails within about $seconds. Returns [sent, failed]. */
    public static function drain(int $limit = 25, int $seconds = 20): array
    {
        $lock = Cache::lock('exam-mail-drain', $seconds + 60);
        if (!$lock->get()) {
            return [0, 0];
        }
        $sent = $failed = 0;
        $until = microtime(true) + $seconds;
        try {
            $rows = DB::table('exam_mail_outbox')->where('status', 'queued')->orderBy('id')->limit($limit)->get();
            foreach ($rows as $row) {
                if (microtime(true) > $until) {
                    break;
                }
                if (in_array($row->kind, ['published', 'reminder'], true)
                    && DB::table('exam_exams')->where('id', $row->exam_id)->value('status') !== 'published') {
                    DB::table('exam_mail_outbox')->where('id', $row->id)->update(['status' => 'skipped', 'last_error' => 'Exam no longer published', 'updated_at' => now()]);
                    continue;
                }
                if (str_starts_with($row->kind, 'class_') && !ClassMailer::stillValid($row)) {
                    DB::table('exam_mail_outbox')->where('id', $row->id)->update(['status' => 'skipped', 'last_error' => 'Class cancelled, moved or over', 'updated_at' => now()]);
                    continue;
                }
                if (str_starts_with($row->kind, 'fee_') && !FeeReminders::stillDue($row)) {
                    DB::table('exam_mail_outbox')->where('id', $row->id)->update(['status' => 'skipped', 'last_error' => 'Instalment already paid', 'updated_at' => now()]);
                    continue;
                }
                $to = self::deliverTo($row->to_email);
                try {
                    $data = json_decode($row->payload, true) ?: [];
                    Mail::to($to)->send(new ExamNoticeMail($row->kind, $row->subject, $row->to_name, $data));
                    DB::table('exam_mail_outbox')->where('id', $row->id)->update([
                        'status' => 'sent', 'attempts' => $row->attempts + 1, 'delivered_to' => $to, 'sent_at' => now('UTC'), 'last_error' => null, 'updated_at' => now(),
                    ]);
                    $sent++;
                } catch (Throwable $e) {
                    app('mail.manager')->purge();   // the server sometimes drops the connection: next try on a fresh one
                    $tries = $row->attempts + 1;
                    DB::table('exam_mail_outbox')->where('id', $row->id)->update([
                        'status' => $tries >= self::MAX_ATTEMPTS ? 'failed' : 'queued', 'attempts' => $tries,
                        'last_error' => Str::limit($e->getMessage(), 480), 'updated_at' => now(),
                    ]);
                    $failed++;
                    if ($tries >= self::MAX_ATTEMPTS) {
                        report($e);
                    }
                }
            }
        } finally {
            $lock->release();
        }

        return [$sent, $failed];
    }

    /** Put failed emails of an exam back in the queue. */
    public static function retry(int $examId): int
    {
        $n = DB::table('exam_mail_outbox')->where('exam_id', $examId)->where('status', 'failed')
            ->update(['status' => 'queued', 'attempts' => 0, 'updated_at' => now()]);
        self::kick();

        return $n;
    }

    /** Counts for the exam page: kind => status => n. */
    public static function stats(int $examId): array
    {
        $out = [];
        foreach (DB::table('exam_mail_outbox')->where('exam_id', $examId)->select('kind', 'status', DB::raw('COUNT(*) n'))->groupBy('kind', 'status')->get() as $r) {
            $out[$r->kind][$r->status] = (int) $r->n;
        }

        return $out;
    }

    /** When the cron job last ran the sender (null = never; then only page visits send). */
    public static function cronLastRun(): ?string
    {
        $v = Cache::get('mail-cron-last-run');

        return $v ? Carbon::parse($v)->tz(self::TZ)->format('d M Y, h:i A') . ' IST' : null;
    }

    /** Real address on the live site; the test inbox anywhere else. */
    public static function deliverTo(?string $email): string
    {
        // The installation decides (live or test copy), not the institute whose job is running.
        $host = strtolower((string) parse_url((string) \App\Support\Tenancy\TenantManager::primaryConfig('app.url'), PHP_URL_HOST));

        return $host === self::LIVE_HOST ? (string) $email : (config('mail.exam_test_to') ?: self::TEST_INBOX);
    }

    // ---------------------------------------------------------------- helpers

    private static function toStudents(object $exam, string $kind, array $students, array $extra = [], string $suffix = ''): int
    {
        $modes = app(ExamModeService::class);
        $base = self::examData($exam) + $extra + ['portal_url' => self::url('online-exam')];
        $queued = 0;
        foreach ($students as $s) {
            $contact = $modes->contact($s['source'], $s['enrollment_no']);
            $name = trim((string) ($contact['name'] ?? '')) ?: ($s['name'] ?? null);
            $email = self::validEmail($contact['email'] ?? null);
            $data = $base + ['enrollment_no' => $s['enrollment_no']];
            [$subject] = self::compose($kind, $data, $name);
            $queued += self::insert([
                'exam_id' => $exam->id, 'kind' => $kind, 'recipient_type' => 'student',
                'student_source' => $s['source'], 'enrollment_no' => $s['enrollment_no'], 'to_email' => $email, 'to_name' => $name,
                'subject' => $subject, 'payload' => json_encode($data),
                'dedupe_key' => Str::limit(implode('|', [$kind, $exam->id, $s['source'], $s['enrollment_no'], $suffix]), 191, ''),
            ]);
        }
        if ($queued) {
            self::kick();
        }

        return $queued;
    }

    /** Insert once; returns 1 when a new email was queued (0 for a duplicate or no address). */
    private static function insert(array $row): int
    {
        $row += ['status' => $row['to_email'] ? 'queued' : 'no_email', 'created_at' => now(), 'updated_at' => now()];

        return DB::table('exam_mail_outbox')->insertOrIgnore($row) && $row['status'] === 'queued' ? 1 : 0;
    }

    private static function eligible(object $exam): array
    {
        return app(ExamBuilderController::class)->eligible($exam, DB::table('exam_allocations')->where('exam_id', $exam->id)->where('status', 'active')->get());
    }

    private static function examData(object $exam): array
    {
        $start = Carbon::parse($exam->start_at, 'UTC');

        return [
            'exam_title' => $exam->title, 'exam_code' => $exam->code, 'course' => $exam->course_name,
            'start' => self::ist($exam->start_at), 'end' => self::ist($exam->end_at),
            'duration' => $exam->duration_min . ' minutes',
            'opens' => self::ist($start->copy()->subMinutes((int) $exam->login_open_before_min)),
            'late_entry' => $exam->late_entry_min . ' minutes after the start',
            'webcam' => (bool) $exam->require_webcam,
        ];
    }

    /** Subject line for a kind (the body is built in the email view from the same data). */
    public static function compose(string $kind, array $d, ?string $name): array
    {
        $t = $d['exam_title'] ?? 'Online exam';
        $subject = match ($kind) {
            'published' => "Online exam scheduled: $t ({$d['start']} IST)",
            'reminder' => "Reminder: your online exam $t starts {$d['start']} IST",
            'cancelled' => "Online exam cancelled: $t",
            'submitted' => "Answers received: $t",
            'result' => "Result released: $t",
            'examiner' => "You are an examiner for $t",
            default => $t,
        };

        return [Str::limit($subject, 250, '')];
    }

    private static function ist($v): string
    {
        return Carbon::parse($v, 'UTC')->tz(self::TZ)->format('d M Y, h:i A');
    }

    private static function num(float $v): string
    {
        return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
    }

    private static function url(string $route): string
    {
        return rtrim((string) config('app.url'), '/') . parse_url(route($route), PHP_URL_PATH);
    }

    private static function validEmail(?string $e): ?string
    {
        $e = trim((string) $e);

        return $e !== '' && filter_var($e, FILTER_VALIDATE_EMAIL) ? $e : null;
    }
}
