<?php

namespace App\Support;

/**
 * Human-readable labels for wallet transaction purposes.
 *
 * The `purpose` column is a snake_case enum key. Rendered raw it reads badly
 * ("student_226_transcript" → "student 226 transcript"), which is why the 22-26
 * documents were showing as "student 226" in the institute wallet. Both panels
 * now resolve the label through here instead of string-replacing underscores.
 *
 * `showsModeBadge()` decides which rows carry the Normal/Express badge in the
 * wallet ledger: admissions, top-ups, renewals and credit requests are not
 * documents, and duplicate applications are excluded too, so neither is badged.
 */
class WalletPurpose
{
    /** Student cohorts that can apply for documents. */
    private const GROUPS = [
        'old_student' => 'Old Student',
        'student_226' => '22-26 Student',
        'student_new' => 'New Student',
    ];

    /** Document suffix (after the group prefix) => readable document name. */
    private const DOCUMENTS = [
        'transcript' => 'Transcript',
        'lor' => 'LOR',
        'moi' => 'MOI',
        'migration' => 'Migration Card',
        'consolidated' => 'Consolidated Marksheet',
        'duplicate' => 'Duplicate Documents',
        'provisional' => 'Provisional Certificate',
        'character' => 'Character Certificate',
        'bonafide' => 'Bonafide Certificate',
        'transfer' => 'Transfer Certificate',
        'course_completion' => 'Course Completion Certificate',
        'attendance' => 'Attendance Certificate',
    ];

    /** Everything that is not a document issue, with its own label. */
    private const OTHER = [
        'admin_topup' => 'Admin Top-Up',
        'credit_request_approved' => 'Credit Request Approved',
        'online_admission_approved' => 'Online Admission Approved',
        'institute_renewal' => 'Institute Renewal',
        'student_admission_institute' => 'Student Admission',
        'fellowship_admission_institute' => 'Fellowship Admission',
        'student_admission_admin' => 'Student Admission',
        'old_student_admission_institute' => 'Old Student Admission',
        'old_student_admission_admin' => 'Old Student Admission',
        'student_226_admission_institute' => '22-26 Student Admission',
        'student_226_admission_admin' => '22-26 Student Admission',
    ];

    /**
     * Document types that never show a Normal/Express badge.
     *
     * One duplicate application can mix normal and express documents, and it
     * debits the wallet as a single row — so a single badge would misstate what
     * was charged. The purpose line just reads "Duplicate Documents".
     */
    private const NO_MODE_BADGE = ['duplicate'];

    /**
     * Readable label for a purpose key. Unknown keys fall back to the raw key
     * with underscores spaced out, so a newly added purpose still renders.
     */
    public static function label(?string $purpose): string
    {
        if ($purpose === null || $purpose === '') {
            return 'N/A';
        }

        if (isset(self::OTHER[$purpose])) {
            return self::OTHER[$purpose];
        }

        foreach (self::GROUPS as $prefix => $groupLabel) {
            if (!str_starts_with($purpose, $prefix . '_')) {
                continue;
            }
            $document = substr($purpose, strlen($prefix) + 1);
            if (isset(self::DOCUMENTS[$document])) {
                return $groupLabel . ' ' . self::DOCUMENTS[$document];
            }
        }

        return str_replace('_', ' ', $purpose);
    }

    /** True when the purpose is a document issue (admissions, top-ups, etc. are not). */
    public static function isDocument(?string $purpose): bool
    {
        return self::documentKey($purpose) !== null;
    }

    /**
     * True when the transaction should render a Normal/Express badge.
     *
     * Documents applied for one at a time were issued at a single chosen mode,
     * so the badge is accurate. Duplicate applications are the exception — they
     * never get one.
     */
    public static function showsModeBadge(?string $purpose): bool
    {
        $document = self::documentKey($purpose);

        return $document !== null && !in_array($document, self::NO_MODE_BADGE, true);
    }

    /**
     * The document half of a purpose key ('student_226_lor' → 'lor'), or null
     * when the purpose is not a recognised document issue.
     */
    private static function documentKey(?string $purpose): ?string
    {
        if ($purpose === null) {
            return null;
        }

        foreach (array_keys(self::GROUPS) as $prefix) {
            if (!str_starts_with($purpose, $prefix . '_')) {
                continue;
            }
            $document = substr($purpose, strlen($prefix) + 1);

            return isset(self::DOCUMENTS[$document]) ? $document : null;
        }

        return null;
    }
}
