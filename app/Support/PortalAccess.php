<?php

namespace App\Support;

use App\Services\ExamModeService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Student portal activation (owner's rule): the portal is free for the first
 * year after admission; after that it stays open only while a yearly
 * activation is paid. No grace period. When closed the student can sign in
 * but sees only the activation page.
 */
class PortalAccess
{
    /** source => [month column, year columns (first 4-digit year wins)] */
    private const ADMISSION = [
        'institute' => ['applicant_course_month', ['applicant_course_year', 'applicant_course_session']],
        'admin' => ['applicant_course_month', ['applicant_course_year', 'applicant_course_session']],
        'online' => ['online_applicant_chmonths', ['online_applicant_cyear', 'online_applicant_csession']],
        'old_institute' => ['old_months', ['year', 'old_session']],
        'old_admin' => ['old_months', ['year', 'old_session']],
        '226_institute' => ['old_months', ['year', 'old_session']],
        '226_admin' => ['old_months', ['year', 'old_session']],
    ];

    private static array $memo = [];

    /** First day of the admission month; the record's creation date when the batch is unknown. */
    public static function admissionDate(string $source, string $enrollmentNo): ?Carbon
    {
        if (!isset(ExamModeService::SOURCES[$source], self::ADMISSION[$source])) {
            return null;
        }
        [$table, $enrollCol] = ExamModeService::SOURCES[$source];
        [$monthCol, $yearCols] = self::ADMISSION[$source];
        if (!Schema::hasTable($table)) {
            return null;
        }
        $cols = array_values(array_filter(array_merge([$monthCol, 'created_at'], $yearCols), fn ($c) => Schema::hasColumn($table, $c)));
        $row = DB::table($table)->where($enrollCol, $enrollmentNo)->first($cols);
        if (!$row) {
            return null;
        }
        $year = null;
        foreach ($yearCols as $c) {
            if (isset($row->$c) && preg_match('/(19|20)\d{2}/', (string) $row->$c, $m)) {
                $year = (int) $m[0];
                break;
            }
        }
        $month = self::monthNumber($row->$monthCol ?? null);
        if ($year && $month) {
            return Carbon::create($year, $month, 1, 0, 0, 0, 'Asia/Kolkata');
        }

        return !empty($row->created_at) ? Carbon::parse($row->created_at)->tz('Asia/Kolkata')->startOfDay() : null;
    }

    /**
     * ['active' => bool, 'until' => Carbon|null (last open day), 'free_until' => Carbon|null,
     *  'admission' => Carbon|null, 'pending' => object|null]
     */
    public static function status(string $source, string $enrollmentNo): array
    {
        $key = $source . '|' . $enrollmentNo;
        if (isset(self::$memo[$key])) {
            return self::$memo[$key];
        }
        $admission = self::admissionDate($source, $enrollmentNo);
        $freeUntil = $admission ? $admission->copy()->addMonths((int) config('portal.free_months', 12))->subDay() : null;
        $paidUntil = DB::table('portal_activations')->where('student_source', $source)->where('enrollment_no', $enrollmentNo)->where('status', 'approved')->max('valid_until');
        $until = collect([$freeUntil, $paidUntil ? Carbon::parse($paidUntil, 'Asia/Kolkata') : null])->filter()->max();
        $today = Carbon::today('Asia/Kolkata');
        // A student with no admission date on record is never locked out by mistake.
        $active = $admission === null && !$paidUntil ? true : ($until !== null && $today->lte($until));

        return self::$memo[$key] = [
            'active' => $active, 'until' => $until, 'free_until' => $freeUntil, 'admission' => $admission,
            'pending' => DB::table('portal_activations')->where('student_source', $source)->where('enrollment_no', $enrollmentNo)->where('status', 'pending')->orderByDesc('id')->first(),
        ];
    }

    /** One year of access: from today when closed, else straight after the current end. [from, until] */
    public static function nextPeriod(string $source, string $enrollmentNo): array
    {
        $s = self::status($source, $enrollmentNo);
        $today = Carbon::today('Asia/Kolkata');
        $from = $s['until'] && $s['until']->gte($today) ? $s['until']->copy()->addDay() : $today;

        return [$from, $from->copy()->addYear()->subDay()];
    }

    public static function forget(string $source, string $enrollmentNo): void
    {
        unset(self::$memo[$source . '|' . $enrollmentNo]);
    }

    private static function monthNumber($v): ?int
    {
        $v = strtolower(trim((string) $v));
        if ($v === '') {
            return null;
        }
        if (ctype_digit($v) && (int) $v >= 1 && (int) $v <= 12) {
            return (int) $v;
        }
        foreach (['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'] as $i => $m) {
            if (str_starts_with($v, $m)) {
                return $i + 1;
            }
        }

        return null;
    }
}
