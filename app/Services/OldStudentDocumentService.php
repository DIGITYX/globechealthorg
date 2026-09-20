<?php

namespace App\Services;

use App\Models\AddInstitute;

/**
 * Centre/institute code resolution for the OLD-student section documents
 * (marksheets + certificates).
 *
 * Rule (owner-approved): every old-student document prints the admitting
 * institute's ORIGINAL centre code — the legacy `center_code` archived in
 * institute_legacy_data — never the institute's current/renewed
 * add_institute.institute_code. So SMEG EDULABS old students always print
 * RAHSC/KL/101 even though the institute's current code is GHSC/2025/105,
 * and every other institute's old students print that institute's own
 * original code (falling back to its current code when no legacy record
 * exists). Future admissions in this section follow the same rule.
 */
class OldStudentDocumentService
{
    /**
     * Resolve the centre code printed on old-student documents for the
     * given institute name.
     */
    public static function centreCodeFor(?string $instituteName): string
    {
        $name = trim((string) $instituteName);
        if ($name === '') {
            return '';
        }

        $institute = AddInstitute::where('institute_name', $name)->first();
        if (!$institute) {
            return '';
        }

        // Original centre code from the legacy archive (immune to renewals —
        // stays the same no matter what the institute's current code becomes).
        $legacy = $institute->getLegacyAffiliationInfo();
        $code = trim((string) ($legacy['old_center_code'] ?? ''));
        if ($code !== '') {
            return $code;
        }

        // No legacy record (e.g. institutes added fresh in this system) —
        // fall back to the institute's own current code.
        return trim((string) ($institute->institute_code ?? ''));
    }
}
