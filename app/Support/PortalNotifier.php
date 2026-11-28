<?php

namespace App\Support;

use App\Services\ExamModeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/**
 * Student portal activation emails (sent through the shared mail outbox):
 *   portal_approved  the portal is open until …
 *   portal_rejected  the payment proof was not accepted (reason)
 *   portal_reminder  the portal closes in 30 / 7 days
 */
class PortalNotifier
{
    public const KINDS = ['portal_approved' => 'Portal opened', 'portal_rejected' => 'Request not approved', 'portal_reminder' => 'Renewal reminder'];

    public static function decided(int $activationId): void
    {
        try {
            $r = DB::table('portal_activations')->where('id', $activationId)->first();
            if (!$r || !in_array($r->status, ['approved', 'rejected'], true)) {
                return;
            }
            $kind = 'portal_' . $r->status;
            self::queue($kind, $r->student_source, $r->enrollment_no, $r->student_name, [
                'until' => $r->valid_until ? Carbon::parse($r->valid_until)->format('d M Y') : null, 'reason' => $r->admin_note,
                'reference' => $r->payment_reference, 'amount' => (float) $r->amount,
            ], $kind . '|' . $r->id);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** Daily: students whose portal closes in exactly 30 or 7 days get one reminder each. */
    public static function reminders(): int
    {
        $n = 0;
        foreach (PortalAccess::bulk() as $s) {
            if (!$s['active'] || !in_array($s['days_left'], [30, 7], true) || $s['pending']) {
                continue;
            }
            $n += self::queue('portal_reminder', $s['source'], $s['enrollment_no'], $s['name'], [
                'until' => $s['until']->format('d M Y'), 'days' => $s['days_left'], 'fee' => (float) config('portal.activation_fee'),
            ], 'portal_reminder|' . $s['source'] . '|' . $s['enrollment_no'] . '|' . $s['until']->toDateString() . '|' . $s['days_left']);
        }

        return $n;
    }

    private static function queue(string $kind, string $source, string $enrollment, ?string $name, array $data, string $key): int
    {
        $contact = app(ExamModeService::class)->contact($source, $enrollment) ?? [];
        $email = trim((string) ($contact['email'] ?? ''));
        $email = $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
        $name = trim((string) ($contact['name'] ?? '')) ?: $name;
        $subject = match ($kind) {
            'portal_approved' => 'Your student portal is open until ' . ($data['until'] ?? ''),
            'portal_rejected' => 'Student portal activation: payment proof not accepted',
            default => 'Your student portal is open only until ' . ($data['until'] ?? '') . ' — renew to keep access',
        };
        $data += ['enrollment_no' => $enrollment, 'link' => rtrim((string) config('app.url'), '/') . '/portal-activation', 'portal' => rtrim((string) config('app.url'), '/') . '/student-portal'];
        $added = DB::table('exam_mail_outbox')->insertOrIgnore([
            'exam_id' => null, 'class_id' => null, 'kind' => $kind, 'recipient_type' => 'student', 'student_source' => $source, 'enrollment_no' => $enrollment,
            'to_email' => $email, 'to_name' => $name, 'subject' => Str::limit($subject, 250, ''), 'payload' => json_encode($data),
            'status' => $email ? 'queued' : 'no_email', 'dedupe_key' => Str::limit($key, 191, ''), 'created_at' => now(), 'updated_at' => now(),
        ]);
        if ($added && $email) {
            ExamMailer::kick();
            return 1;
        }

        return 0;
    }
}
