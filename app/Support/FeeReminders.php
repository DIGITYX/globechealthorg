<?php

namespace App\Support;

use App\Services\ExamModeService;
use App\Services\FeeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Student fee reminders by email (free: the site's own mailbox, through the
 * exam mail outbox). For each unpaid instalment: once 3 days before the due
 * date, then when it is 1, 8 and 15 days overdue. Each step is sent at most
 * once (outbox dedupe key); a paid instalment gets nothing more. Runs daily
 * at 09:30 IST. Switch: AppSecrets fee_remind_email = '1' (Fees dashboard).
 */
class FeeReminders
{
    public const DAYS_BEFORE = 3;
    public const OVERDUE_STEPS = [15, 8, 1];   // biggest first: a late start sends only the latest step

    public static function enabled(): bool
    {
        return AppSecrets::get('fee_remind_email') === '1';
    }

    public static function setEnabled(bool $on, $by = null): void
    {
        AppSecrets::put('fee_remind_email', $on ? '1' : null, $by);
    }

    /** Queues today's reminders. Returns how many emails were queued. */
    public static function run(?Carbon $today = null): int
    {
        if (!self::enabled() || !Schema::hasTable('erp_fee_accounts')) {
            return 0;
        }
        $today = ($today ?? Carbon::today('Asia/Kolkata'))->copy()->startOfDay();
        $fees = app(FeeService::class);
        $n = 0;
        foreach (DB::table('erp_fee_accounts')->whereNull('institute_id')->orderBy('id')->cursor() as $a) {
            $s = $fees->summary($a);
            if ($s['balance'] < 1) {
                continue;
            }
            foreach ($s['dues'] as $d) {
                if ($d->left < 1) {
                    continue;
                }
                $due = Carbon::parse($d->due_date, 'Asia/Kolkata')->startOfDay();
                $diff = (int) $today->diffInDays($due, false);   // > 0: days left; < 0: days late
                $step = null;
                if ($diff > 0 && $diff <= self::DAYS_BEFORE) {
                    $step = 'soon';
                } elseif ($diff < 0) {
                    foreach (self::OVERDUE_STEPS as $k) {
                        if (-$diff >= $k) {
                            $step = 'late' . $k;
                            break;
                        }
                    }
                }
                if ($step) {
                    $n += self::queue($a, $d, $s, $step, $due, max(0, -$diff));
                }
            }
        }

        return $n;
    }

    private static function queue(object $a, object $d, array $s, string $step, Carbon $due, int $late): int
    {
        $contact = app(ExamModeService::class)->contact($a->student_source, $a->enrollment_no) ?? [];
        $email = trim((string) ($contact['email'] ?? ''));
        $email = $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
        $name = trim((string) ($contact['name'] ?? '')) ?: $a->student_name;
        $amount = FeeService::inr($d->left);
        $kind = $step === 'soon' ? 'fee_due_soon' : 'fee_overdue';
        $subject = $step === 'soon'
            ? "Fee reminder: $amount due on " . $due->format('d M Y')
            : "Fee overdue: $amount was due on " . $due->format('d M Y');
        $data = [
            'label' => $d->label, 'amount' => $amount, 'due' => $due->format('d M Y'), 'late' => $late,
            'balance' => FeeService::inr($s['balance']), 'overdue' => FeeService::inr($s['overdue']), 'course' => $a->course_name,
            'enrollment_no' => $a->enrollment_no, 'link' => route('my-fees'), 'online' => Razorpay::enabled(),
        ];
        $added = DB::table('exam_mail_outbox')->insertOrIgnore([
            'exam_id' => null, 'class_id' => null, 'kind' => $kind, 'recipient_type' => 'student', 'student_source' => $a->student_source, 'enrollment_no' => $a->enrollment_no,
            'to_email' => $email, 'to_name' => $name, 'subject' => Str::limit($subject, 250, ''), 'payload' => json_encode($data),
            'status' => $email ? 'queued' : 'no_email', 'dedupe_key' => Str::limit('fee|' . $d->id . '|' . $d->due_date . '|' . $step, 191, ''),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        if ($added && $email) {
            ExamMailer::kick();

            return 1;
        }

        return 0;
    }

    /** Right before sending: is that instalment still unpaid? (dedupe key "fee|<due id>|…") */
    public static function stillDue(object $row): bool
    {
        $dueId = (int) (explode('|', (string) $row->dedupe_key)[1] ?? 0);
        $d = DB::table('erp_fee_dues')->where('id', $dueId)->first();
        $a = $d ? DB::table('erp_fee_accounts')->where('id', $d->erp_fee_account_id)->first() : null;
        if (!$a) {
            return false;
        }
        $row = app(FeeService::class)->summary($a)['dues']->firstWhere('id', $dueId);

        return $row && $row->left >= 1;
    }

    /** Dashboard figures: emails sent / without an address in the last 30 days. */
    public static function stats(): array
    {
        $q = DB::table('exam_mail_outbox')->whereIn('kind', ['fee_due_soon', 'fee_overdue'])->where('created_at', '>=', now()->subDays(30));

        return ['sent' => (clone $q)->where('status', 'sent')->count(), 'queued' => (clone $q)->where('status', 'queued')->count(), 'no_email' => (clone $q)->where('status', 'no_email')->count()];
    }
}
