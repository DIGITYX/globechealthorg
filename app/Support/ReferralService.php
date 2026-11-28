<?php

namespace App\Support;

use App\Services\ExamModeService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Referral rules (owner's rule): a student refers a new student. The reward
 * is a fixed amount per course (set by the office). It is earned once the new
 * student is enrolled; the office approves and then pays it.
 * A student's referral code is their enrollment number.
 */
class ReferralService
{
    public const STATUSES = ['pending' => 'Waiting', 'approved' => 'Approved — to be paid', 'paid' => 'Paid', 'rejected' => 'Not eligible'];

    /** The student whose code this is: [source, enrollment, name] or null. */
    public static function referrer(?string $code): ?array
    {
        $code = strtoupper(trim((string) $code));
        if ($code === '' || strlen($code) > 100) {
            return null;
        }
        $svc = app(ExamModeService::class);
        foreach (array_keys(ExamModeService::SOURCES) as $source) {
            if ($source === 'online' && !self::onlineEnrolled($code)) {
                continue;
            }
            if ($svc->exists($source, $code)) {
                return [$source, $code, trim((string) ($svc->contact($source, $code)['name'] ?? '')) ?: null];
            }
        }

        return null;
    }

    public static function rate(?string $course): ?float
    {
        if (!$course) {
            return null;
        }
        $r = DB::table('referral_rates')->where('course_name', $course)->where('is_active', true)->value('amount');

        return $r === null ? null : (float) $r;
    }

    /** Called after an online admission form is saved. Never blocks the admission. */
    public static function fromOnlineForm(?string $code, object $application): void
    {
        try {
            $ref = self::referrer($code);
            if (!$ref || !$application->online_applicant_applicstion_no) {
                return;
            }
            $phone = preg_replace('/\D/', '', (string) $application->online_applicant_mobile_no);
            DB::table('referrals')->insertOrIgnore([
                'referrer_source' => $ref[0], 'referrer_enrollment' => $ref[1], 'referrer_name' => $ref[2],
                'referred_source' => null, 'referred_enrollment' => null, 'referred_application_no' => $application->online_applicant_applicstion_no,
                'referred_name' => $application->online_applicant_name, 'referred_phone' => $phone ?: null, 'course_name' => $application->online_applicant_chcourse,
                'channel' => 'online_form', 'status' => 'pending', 'created_at' => now(), 'updated_at' => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * Fill in the enrollment of online applicants once approved (pending rows only).
     * Returns rows with an extra 'enrolled' flag.
     */
    public static function refresh(Collection $rows): Collection
    {
        $apps = $rows->filter(fn ($r) => $r->referred_application_no && !$r->referred_enrollment)->pluck('referred_application_no');
        if ($apps->isNotEmpty()) {
            $found = DB::table('online_applications')->whereIn('online_applicant_applicstion_no', $apps)
                ->get(['online_applicant_applicstion_no as app', 'online_applicant_enrollment_no as enr', 'status', 'online_applicant_chcourse as course']);
            foreach ($found as $f) {
                $enr = trim((string) $f->enr);
                if ($enr !== '' && strtolower((string) $f->status) === 'approved') {
                    DB::table('referrals')->where('referred_application_no', $f->app)->whereNull('referred_enrollment')
                        ->update(['referred_source' => 'online', 'referred_enrollment' => $enr, 'course_name' => $f->course, 'updated_at' => now()]);
                    foreach ($rows->where('referred_application_no', $f->app) as $r) {
                        $r->referred_source = 'online';
                        $r->referred_enrollment = $enr;
                        $r->course_name = $f->course;
                    }
                } elseif (in_array(strtolower((string) $f->status), ['reject', 'rejected'], true)) {
                    foreach ($rows->where('referred_application_no', $f->app) as $r) {
                        $r->app_rejected = true;
                    }
                }
            }
        }

        foreach ($rows as $r) {
            $r->enrolled = (bool) $r->referred_enrollment;
            $r->app_rejected ??= false;
        }

        return $rows;
    }

    private static function onlineEnrolled(string $enr): bool
    {
        return DB::table('online_applications')->where('online_applicant_enrollment_no', $enr)->where('status', 'approved')->exists();
    }
}
