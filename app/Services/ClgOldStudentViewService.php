<?php

namespace App\Services;

/**
 * Shared raw query behind the merged "old students" view
 * (clg_certificate + clg_online_verification).
 *
 * Used by the admin old-student view (AdminController) and the institute-scoped
 * copy of the same list (InstituteController). Callers wrap the returned string
 * with DB::table(DB::raw(...)) and add their own where clauses on the outer
 * query (deleted, center_code, id, ...).
 */
class ClgOldStudentViewService
{
    /**
     * Combined raw query over the two existing old-student tables
     * (clg_certificate + clg_online_verification). No migration / new table needed.
     *
     * - certificate rows are 1:1 joined to their verification row; common fields
     *   are taken from either table (profile image prefers the verification table,
     *   date_of_issue falls back to certificate_issue_date).
     * - verification-only rows (no matching certificate) are appended with negative
     *   ids so they never collide with certificate ids used by rahsc-certificate/{id}.
     */
    /**
     * Apply a keyword search to a merged old-students query.
     *
     * LIKE wildcards (% / _) in the search term are escaped so a literal "%" or
     * "_" matches itself instead of acting as a wildcard.
     */
    public static function applySearch($query, string $search)
    {
        $term = addcslashes($search, '%_\\');

        return $query->where(function ($q) use ($term) {
            $q->where('student_name', 'like', "%{$term}%")
                ->orWhere('father_name', 'like', "%{$term}%")
                ->orWhere('enrollment_no', 'like', "%{$term}%")
                ->orWhere('course', 'like', "%{$term}%")
                ->orWhere('serial_no', 'like', "%{$term}%")
                ->orWhere('center_name', 'like', "%{$term}%")
                ->orWhere('center_code', 'like', "%{$term}%")
                ->orWhere('dob', 'like', "%{$term}%");
        });
    }

    public static function mergedSql(): string
    {
        return "(
            SELECT c.id AS id, 'certificate' AS source, c.serial_no, c.student_name,
                   c.father_name, c.dob, c.result_status, c.enrollment_no, c.course,
                   c.duration, c.center_name, c.center_code, c.exam_month,
                   COALESCE(c.date_of_issue, v.certificate_issue_date) AS date_of_issue,
                   c.grade, COALESCE(v.profile, c.profile_image) AS profile_image,
                   c.created_at, c.updated_at, c.status,
                   -- Exclude only when BOTH certificate AND verification are soft-deleted.
                   -- If only one side is deleted, still show the student.
                   CASE WHEN c.deleted = 1 AND COALESCE(v.deleted, 1) = 1 THEN 1 ELSE 0 END AS deleted,
                   v.certificate_id, v.certificate_issue_date
            FROM clg_certificate c
            LEFT JOIN clg_online_verification v ON v.certificate_id = c.id

            UNION ALL

            SELECT -v.id AS id, 'verification' AS source, NULL AS serial_no, v.student_name,
                   v.father_name, v.dob, v.result_status, v.enrolment_no AS enrollment_no,
                   v.course, v.duration, NULL AS center_name, NULL AS center_code,
                   NULL AS exam_month, v.certificate_issue_date AS date_of_issue,
                   NULL AS grade, v.profile AS profile_image, NULL AS created_at,
                   NULL AS updated_at, v.status, v.deleted,
                   v.certificate_id, v.certificate_issue_date
            FROM clg_online_verification v
            LEFT JOIN clg_certificate c ON c.id = v.certificate_id
            WHERE c.id IS NULL
              AND v.student_name NOT IN ('Instute', 'Institute Name')
        ) AS merged_old_students";
    }
}
