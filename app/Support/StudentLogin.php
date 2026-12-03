<?php

namespace App\Support;

use Carbon\Carbon;
use Throwable;

/**
 * Student sign-in check shared by the website login and the mobile app:
 * enrollment no. + email + date of birth + mobile, tried across the seven
 * student tables in a fixed order. Returns the first record where all four match.
 */
class StudentLogin
{
    /** source => [model, enrollment col, email col, dob col, mobile col] (order matters). */
    private const TABLES = [
        'admin' => [\App\Models\StudentPersonalDetails::class, 'applicant_enrollment_no', 'applicant_email_id', 'applicant_dob', 'applicant_mobile_no'],
        'institute' => [\App\Models\InstituteStudentPersonalDetails::class, 'applicant_enrollment_no', 'applicant_email_id', 'applicant_dob', 'applicant_mobile_no'],
        'online' => [\App\Models\OnlineApplication::class, 'online_applicant_enrollment_no', 'online_applicant_email_id', 'online_applicant_dob', 'online_applicant_mobile_no'],
        'old_institute' => [\App\Models\OldStudentfromInstituteNew::class, 'enrollment_no', 'old_email', 'old_dob', 'old_mobile_number'],
        'old_admin' => [\App\Models\OldStudentfromNew::class, 'enrollment_no', 'old_email', 'old_dob', 'old_mobile_number'],
        '226_institute' => [\App\Models\OldStudentfromInstituteNew226::class, 'enrollment_no', 'old_email', 'old_dob', 'old_mobile_number'],
        '226_admin' => [\App\Models\OldStudentfromNew226::class, 'enrollment_no', 'old_email', 'old_dob', 'old_mobile_number'],
    ];

    /**
     * @param string $dob YYYY-MM-DD
     * @return array{source: string, enrollment_no: string, name: string, model: object}|null
     */
    public static function find(string $enrollment, string $email, string $dob, string $mobile): ?array
    {
        $email = strtolower(trim($email));
        $mobile = preg_replace('/\D/', '', $mobile);

        foreach (self::TABLES as $source => [$model, $enrCol, $emailCol, $dobCol, $mobileCol]) {
            $s = $model::where($enrCol, $enrollment)->first();
            if ($s && strtolower(trim((string) $s->{$emailCol})) === $email && self::dobMatch($s->{$dobCol}, $dob)
                && preg_replace('/\D/', '', (string) $s->{$mobileCol}) === $mobile) {
                return ['source' => $source, 'enrollment_no' => $enrollment, 'name' => self::name($s), 'model' => $s];
            }
        }

        return null;
    }

    /** Display name, whichever table the record came from. */
    public static function name(object $s): string
    {
        $name = trim(($s->applicant_first_name ?? '') . ' ' . ($s->applicant_last_name ?? ''));

        return $name !== '' ? $name : (string) ($s->online_applicant_name ?? $s->old_name ?? '');
    }

    private static function dobMatch($dbDob, string $dob): bool
    {
        if (!$dbDob) {
            return false;
        }
        $clean = trim((string) $dbDob);
        if ($clean === $dob) {
            return true;
        }
        try {
            return Carbon::parse($clean)->format('Y-m-d') === $dob;
        } catch (Throwable $e) {
            return false;
        }
    }
}
