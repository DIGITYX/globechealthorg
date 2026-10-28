<?php

namespace App\Services;

use App\Models\InstituteStudentPersonalDetails;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromInstituteNew226;
use App\Models\OldStudentfromNew;
use App\Models\OldStudentfromNew226;
use App\Models\OnlineApplication;
use App\Models\StudentPersonalDetails;
use Illuminate\Support\Facades\DB;

/**
 * Landing page "Students" statistic, counted from real admissions.
 *
 * Every student belongs to one of three sections and, inside a section, to
 * either the admin table or the institute table:
 *   new    -> studentpersonaldetails            + institutestudentpersonaldetails
 *   old    -> oldstudents_fromnew               + oldstudents_fromnew_institute
 *   22-26  -> oldstudents_fromnew_22_26         + oldstudents_fromnew_institute_22_26
 *
 * Only approved admissions count (statuses are stored with inconsistent
 * casing/spacing, so they are compared case- and whitespace-insensitively).
 * Approved online applications are added too, except the ones the approval
 * flow already mirrored into institutestudentpersonaldetails — those are in
 * the institute table already and would otherwise be counted twice.
 *
 * Legacy (passed-out) old students are kept in their own tables
 * (clg_certificate + clg_online_verification, merged by
 * ClgOldStudentViewService for Admin -> Old Students) and have no rows in the
 * admission tables above, so they are added as their own group rather than
 * being deduplicated against them.
 */
class StudentTotalsService
{
    /** Approved NEW-section students (admin, institute and online tables). */
    public static function approvedNewStudents(): int
    {
        $admin = StudentPersonalDetails::whereRaw('LOWER(TRIM(status)) = ?', ['approved'])->count();
        $institute = InstituteStudentPersonalDetails::whereRaw('LOWER(TRIM(status)) = ?', ['approved'])->count();

        $online = OnlineApplication::whereRaw('LOWER(TRIM(status)) = ?', ['approved'])
            ->whereNotIn('online_applicant_applicstion_no', function ($sub) {
                $sub->select('application_no')
                    ->from('institutestudentpersonaldetails')
                    ->whereNotNull('application_no');
            })
            ->count();

        return $admin + $institute + $online;
    }

    /** Approved OLD-section students (admin + institute tables). */
    public static function approvedOldStudents(): int
    {
        return self::countApproved([OldStudentfromNew::class, OldStudentfromInstituteNew::class]);
    }

    /** Approved 22-26-section students (admin + institute tables). */
    public static function approved226Students(): int
    {
        return self::countApproved([OldStudentfromNew226::class, OldStudentfromInstituteNew226::class]);
    }

    /**
     * Legacy old students from the "Old Students" view: clg_certificate rows
     * merged with clg_online_verification rows, minus soft-deleted records.
     * Counted exactly like the admin list counts them.
     */
    public static function legacyOldStudents(): int
    {
        return DB::table(DB::raw(ClgOldStudentViewService::mergedSql()))
            ->where('deleted', 0)
            ->count();
    }

    /** All students: new + old + 22-26 approved admissions, plus legacy old students. */
    public static function students(): int
    {
        return self::approvedNewStudents()
            + self::approvedOldStudents()
            + self::approved226Students()
            + self::legacyOldStudents();
    }

    /** Sum approved rows of the given models. */
    private static function countApproved(array $models): int
    {
        $total = 0;
        foreach ($models as $model) {
            $total += $model::whereRaw('LOWER(TRIM(status)) = ?', ['approved'])->count();
        }

        return $total;
    }
}
