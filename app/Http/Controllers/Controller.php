<?php

namespace App\Http\Controllers;

abstract class Controller extends \Illuminate\Routing\Controller
{
    /**
     * Build an old-student enrollment number in the R-session format:
     *   R + last two digits of the session start year + 7 random digits.
     * e.g. session "2026-2027" → R26 + 7 digits (R261234567).
     *
     * Applies only to the old-student section (not the project-wide new
     * admission flow). Falls back to the current year if the session has no
     * recognizable 4-digit start year.
     */
    protected function oldStudentEnrollmentNumber(?string $session): string
    {
        $startYear = null;
        if ($session && preg_match('/(\d{4})/', (string) $session, $m)) {
            $startYear = (int) $m[1];
        }
        if (!$startYear) {
            $startYear = (int) date('Y');
        }
        $code = substr((string) $startYear, -2);

        return 'R' . $code . rand(1000000, 9999999);
    }

    /**
     * Build a 22-26 student enrollment number in the G-session format:
     *   G + last two digits of the session start year + 7 random digits.
     * e.g. session "2026-2027" → G26 + 7 digits (G261234567).
     *
     * Same structure as the old-student R format (session-derived), but the
     * 22-26 section uses a G prefix. Falls back to the current year if the
     * session has no recognizable 4-digit start year.
     */
    protected function student226EnrollmentNumber(?string $session): string
    {
        $startYear = null;
        if ($session && preg_match('/(\d{4})/', (string) $session, $m)) {
            $startYear = (int) $m[1];
        }
        if (!$startYear) {
            $startYear = (int) date('Y');
        }
        $code = substr((string) $startYear, -2);

        return 'G' . $code . rand(1000000, 9999999);
    }

    /**
     * True when a student with this Aadhaar number already has an admission
     * for the SAME course + session + batch (month) in ANY of the three
     * student sections (new / old / 22-26), across BOTH the institute and
     * admin panel tables.
     *
     * Rule: the same Aadhaar holder may NOT take admission in the same
     * course more than once — regardless of session or batch. Only an
     * (aadhaar, course) match is treated as a duplicate. Session and
     * batch are ignored. Rejected applications are ignored so a rejected
     * student can re-apply.
     *
     * @return \App\Models\...|null  the matching record, or null when free
     */
    protected function findDuplicateAadhaarAdmission(string $aadhaar, string $course, string $session = '', string $batch = '', ?int $excludeId = null, ?string $excludeTable = null)
    {
        $tables = [
            // online admission (pending / approved — rejected are skipped)
            [\App\Models\OnlineApplication::class, 'online_applicant_aadhaar', 'online_applicant_chcourse'],
            // new student — institute & admin panels
            [\App\Models\InstituteStudentPersonalDetails::class, 'applicant_aadhaar_no', 'applicant_course'],
            [\App\Models\StudentPersonalDetails::class, 'applicant_aadhaar_no', 'applicant_course'],
            // old student — institute & admin panels
            [\App\Models\OldStudentfromInstituteNew::class, 'old_aadhaar_no', 'old_course'],
            [\App\Models\OldStudentfromNew::class, 'old_aadhaar_no', 'old_course'],
            // 22-26 student — institute & admin panels
            [\App\Models\OldStudentfromInstituteNew226::class, 'old_aadhaar_no', 'old_course'],
            [\App\Models\OldStudentfromNew226::class, 'old_aadhaar_no', 'old_course'],
        ];

        foreach ($tables as [$model, $aadhaarCol, $courseCol]) {
            $query = $model::where($aadhaarCol, $aadhaar)
                ->where($courseCol, $course)
                ->where('status', '!=', 'rejected');
            // Exclude the current record when approving (avoid self-match)
            if ($excludeId && $excludeTable && (new $model)->getTable() === $excludeTable) {
                $query->where('id', '!=', $excludeId);
            }
            $existing = $query->first();
            if ($existing) {
                return $existing;
            }
        }

        return null;
    }

    /**
     * Generate a globally-unique 10-digit application number across ALL student
     * tables — new / old / 22-26 in both the institute and admin panels — plus
     * the website online-applications table. Loops until the number exists in
     * none of them, so no two forms can ever share the same application number
     * regardless of session, batch or course.
     */
    /**
     * Generate a globally-unique 5-digit serial number across ALL student tables
     * (old / 22-26) in both institute and admin panels.
     */
    protected function uniqueSerialNo(): string
    {
        $tables = [
            [\App\Models\OldStudentfromInstituteNew::class, 'serial_no'],
            [\App\Models\OldStudentfromNew::class, 'serial_no'],
            [\App\Models\OldStudentfromInstituteNew226::class, 'serial_no'],
            [\App\Models\OldStudentfromNew226::class, 'serial_no'],
        ];

        do {
            $no = (string) random_int(10000, 99999);
            $exists = false;
            foreach ($tables as [$model, $col]) {
                if ($model::where($col, $no)->exists()) {
                    $exists = true;
                    break;
                }
            }
        } while ($exists);

        return $no;
    }

    /**
     * Generate a globally-unique 10-digit barcode across ALL old / 22-26 student tables.
     */
    protected function uniqueBarCode(): string
    {
        $tables = [
            [\App\Models\OldStudentfromInstituteNew::class, 'bar_code'],
            [\App\Models\OldStudentfromNew::class, 'bar_code'],
            [\App\Models\OldStudentfromInstituteNew226::class, 'bar_code'],
            [\App\Models\OldStudentfromNew226::class, 'bar_code'],
        ];

        do {
            $no = (string) random_int(1000000000, 9999999999);
            $exists = false;
            foreach ($tables as [$model, $col]) {
                if ($model::where($col, $no)->exists()) {
                    $exists = true;
                    break;
                }
            }
        } while ($exists);

        return $no;
    }

    protected function uniqueApplicationNo(): int
    {
        $tables = [
            [\App\Models\InstituteStudentPersonalDetails::class, 'application_no'],
            [\App\Models\StudentPersonalDetails::class, 'application_no'],
            [\App\Models\OldStudentfromInstituteNew::class, 'application_no'],
            [\App\Models\OldStudentfromNew::class, 'application_no'],
            [\App\Models\OldStudentfromInstituteNew226::class, 'application_no'],
            [\App\Models\OldStudentfromNew226::class, 'application_no'],
            [\App\Models\OnlineApplication::class, 'online_applicant_applicstion_no'],
        ];

        do {
            $no = random_int(1000000000, 9999999999);
            $exists = false;
            foreach ($tables as [$model, $col]) {
                if ($model::where($col, $no)->exists()) {
                    $exists = true;
                    break;
                }
            }
        } while ($exists);

        return $no;
    }
}
