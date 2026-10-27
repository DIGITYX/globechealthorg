<?php

namespace App\Http\Controllers;

abstract class Controller extends \Illuminate\Routing\Controller
{
    /**
     * Two-digit year code carried by an enrollment number.
     *
     * The admission record's own "year" field decides it: that dropdown mirrors
     * the selected session (2025-26 → 2025 / 2026, see the "year" select on the
     * 22-26 and old-student admission forms), so an admission made in May 2026 on
     * the 2025-26 session codes as 26 instead of the session's opening year 25.
     *
     * Order of precedence:
     *   1. the picked year      → "2026" → 26, "26" → 26
     *   2. the session's first 4-digit year (legacy rows, no year stored)
     *   3. the current calendar year
     *
     * @param  string|null  $year     the admission's year field
     * @param  string|null  $session  the admission's session (fallback only)
     */
    protected function enrollmentYearCode(?string $year, ?string $session = null): string
    {
        $digits = preg_replace('/\D+/', '', (string) $year);

        if (strlen($digits) >= 4) {
            // 4-digit calendar year (or a range such as "2025-2026") → its year.
            return substr(substr($digits, 0, 4), -2);
        }
        if (strlen($digits) === 2) {
            return $digits;
        }

        if ($session && preg_match('/(\d{4})/', (string) $session, $m)) {
            return substr($m[1], -2);
        }

        return substr((string) date('Y'), -2);
    }

    /**
     * Build an old-student enrollment number in the R format:
     *   R + year code + 7 random digits.
     * e.g. year "2026" → R26 + 7 digits (R261234567).
     *
     * Applies only to the old-student section (not the project-wide new
     * admission flow). When the record has no usable year, the session's first
     * 4-digit year is used, then the current year — see enrollmentYearCode().
     */
    protected function oldStudentEnrollmentNumber(?string $session, ?string $year = null): string
    {
        return 'R' . $this->enrollmentYearCode($year, $session) . rand(1000000, 9999999);
    }

    /**
     * Build a 22-26 student enrollment number in the G format:
     *   G + year code + 7 random digits.
     * e.g. year "2026" → G26 + 7 digits (G261234567).
     *
     * Same structure as the old-student R format, but the 22-26 section uses a
     * G prefix. See enrollmentYearCode() for how the year is resolved.
     */
    protected function student226EnrollmentNumber(?string $session, ?string $year = null): string
    {
        return 'G' . $this->enrollmentYearCode($year, $session) . rand(1000000, 9999999);
    }

    /**
     * Render a ledger timestamp in Indian Standard Time.
     *
     * The app runs on UTC (config app.timezone) and every row — the wallet
     * ledger included — stores UTC wall-clock, so printing one as-is reads
     * 5 hours 30 minutes behind for the people using these screens. The wallet
     * screens show IST instead.
     */
    protected function istTime(?\DateTimeInterface $at, string $format = 'd-m-Y H:i'): string
    {
        if (!$at) {
            return '';
        }

        return \Carbon\Carbon::instance($at)->timezone('Asia/Kolkata')->format($format);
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
     * Concurrency: the check is check-then-insert, so two requests sent at the
     * same moment (double/triple-clicked submit) would both see "free" and both
     * insert. To prevent that, an (aadhaar, course) lock is taken here and held
     * until the request finishes — a parallel request for the same student and
     * course waits, then sees the row the first one inserted.
     *
     * @return \App\Models\...|null  the matching record, or null when free
     */
    protected function findDuplicateAadhaarAdmission(string $aadhaar, string $course, string $session = '', string $batch = '', ?int $excludeId = null, ?string $excludeTable = null)
    {
        $this->lockAdmission($aadhaar, $course);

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
                ->where('status', '!=', 'rejected')
                // An unfinished (draft) application is not an admission yet — the
                // institute personal step saves one, and it must not block the
                // student from completing / re-sending the form.
                ->whereRaw("LOWER(COALESCE(status, '')) != ?", ['draft']);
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
     * Admission locks held by the current request, keyed by lock name.
     */
    private static array $admissionLocks = [];

    /**
     * Take the (aadhaar, course) admission lock for the rest of this request.
     * Waits up to 15s for a parallel request holding the same lock; released
     * automatically once the response has been sent (or after 60s at most if
     * the process dies). Re-entrant within the same request.
     */
    protected function lockAdmission(string $aadhaar, string $course): void
    {
        $key = 'admission-lock:' . md5(trim($aadhaar) . '|' . strtolower(trim($course)));
        if (isset(self::$admissionLocks[$key])) {
            return;
        }

        $lock = \Illuminate\Support\Facades\Cache::lock($key, 60);
        try {
            $lock->block(15);
        } catch (\Illuminate\Contracts\Cache\LockTimeoutException $e) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                'status' => 429,
                'message' => 'Another submission for this student and course is still being processed. Please wait a moment and refresh.',
            ], 429));
        }

        self::$admissionLocks[$key] = $lock;
        app()->terminating(function () use ($key) {
            if (isset(self::$admissionLocks[$key])) {
                self::$admissionLocks[$key]->release();
                unset(self::$admissionLocks[$key]);
            }
        });
    }

    /**
     * Generate a globally-unique 10-digit application number across ALL student
     * tables — new / old / 22-26 in both the institute and admin panels — plus
     * the website online-applications table. Loops until the number exists in
     * none of them, so no two forms can ever share the same application number
     * regardless of session, batch or course.
     */
    /**
     * Generate a globally-unique 5-digit serial number. Uniqueness is checked
     * across EVERY document source on the site (all old / 22-26 admission
     * tables, old / 22-26 marksheet rows, new-student marksheet_submits,
     * student_documents AND institute_documents) via the shared service, so
     * an admission serial can never equal any document's serial anywhere.
     */
    protected function uniqueSerialNo(): string
    {
        return \App\Services\UniqueDocumentNumberService::uniqueSerial();
    }

    /**
     * Generate a globally-unique 10-digit admission barcode across every
     * table that stores a barcode on the site (same 9 sources as above).
     */
    protected function uniqueBarCode(): string
    {
        return \App\Services\UniqueDocumentNumberService::uniqueAdmissionBarcode();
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

    /**
     * Admission academic-details rule shared by the old-student and 22-26
     * admission forms (institute + admin panels):
     *   • Class 10th details are MANDATORY — every field must be filled
     *     (school, board, full marks, marks obtained, PDF document).
     *   • Class 12th / Graduation-Professional sections are optional, but
     *     ALL-OR-NOTHING: if any single field of a section is filled, every
     *     field of that section becomes required.
     *
     * Mirrors the client-side checks in admin-js.blade.php and
     * institute-js.blade.php so the rule cannot be bypassed by posting
     * crafted requests.
     *
     * On an EDIT the documents are usually already on file and must not be
     * re-uploaded just to save another field: pass the student's stored values
     * in $existingDocs (keyed by request field name) and a stored document
     * counts as present, exactly like a fresh upload. Only a NEW upload can be
     * size/type checked, so the stored file is trusted as-is.
     *
     * @param  string  $prefix  request field prefix: 'old' or 's226'
     * @param  array<string, mixed>  $existingDocs  stored document paths by request field name
     * @return array|null  422 JSON payload when invalid, null when valid
     */
    protected function validateAdmissionAcademicDetails(\Illuminate\Http\Request $request, string $prefix, array $existingDocs = []): ?array
    {
        $isFilled = fn (string $field): bool => trim((string) $request->input($field, '')) !== '';

        $sections = [
            [
                'label' => 'Class 10th details',
                'fields' => [
                    $prefix . '-class-tenschoolorinstitution' => 'school/institution name',
                    $prefix . '-class-tenboardorcouncil' => 'board/council',
                    $prefix . '-class-tenfullmarks' => 'full marks',
                    $prefix . '-class-tenmarksobtained' => 'marks obtained',
                ],
                'doc' => $prefix . '-class-tensupporteddocument',
                'docOnlyPdf' => true,
                'required' => true,
            ],
            [
                'label' => 'Class 12th details',
                'fields' => [
                    $prefix . '-class-twschoolinstitution' => 'school/institution name',
                    $prefix . '-class-twboardorcouncil' => 'board/council',
                    $prefix . '-class-twfullmarks' => 'full marks',
                    $prefix . '-class-twmarksobtained' => 'marks obtained',
                ],
                'doc' => $prefix . '-class-twsupporteddocument',
                'docOnlyPdf' => false,
                'required' => false,
            ],
            [
                'label' => 'Graduation/Professional details',
                'fields' => [
                    $prefix . '-class-professionalinstitution' => 'college/institution name',
                    $prefix . '-class-professionalboard' => 'university/board/council',
                    $prefix . '-class-professionalfullmarks' => 'full marks',
                    $prefix . '-class-professionalmarksobtained' => 'marks obtained',
                ],
                'doc' => $prefix . '-class-professionalsupporteddocument',
                'docOnlyPdf' => false,
                'required' => false,
            ],
        ];

        foreach ($sections as $section) {
            $doc = $request->file($section['doc']);
            // A document already on file (edit flow) counts as present.
            $storedDoc = !empty($existingDocs[$section['doc']]);
            $anyFilled = collect($section['fields'])
                ->keys()
                ->contains(fn (string $field): bool => $isFilled($field)) || $doc !== null || $storedDoc;

            // Untouched optional section — nothing to validate.
            if (!$anyFilled && !$section['required']) {
                continue;
            }

            // Fully empty but mandatory section (class 10th).
            if (!$anyFilled) {
                return $this->academicValidationError(
                    $section['doc'],
                    $section['label'] . ' are required. Please fill all Class 10th fields (school, board, full marks, marks obtained, document).'
                );
            }

            // Section touched: every field (including the document) is required.
            $missing = [];
            foreach ($section['fields'] as $field => $label) {
                if (!$isFilled($field)) {
                    $missing[] = $label;
                }
            }
            if (!$doc && !$storedDoc) {
                $missing[] = 'document';
            }
            if ($missing) {
                return $this->academicValidationError(
                    $section['doc'],
                    $section['label'] . ' are incomplete. If you start filling this section, all fields are required (missing: ' . implode(', ', $missing) . ').'
                );
            }

            // Only a freshly uploaded file can be inspected.
            if (!$doc) {
                continue;
            }

            if (!$doc->isValid() || $doc->getSize() > 300 * 1024) {
                return $this->academicValidationError(
                    $section['doc'],
                    $section['label'] . ': the uploaded document must be a valid file of 300KB or less.'
                );
            }

            if ($section['docOnlyPdf'] && strtolower((string) $doc->getClientOriginalExtension()) !== 'pdf') {
                return $this->academicValidationError(
                    $section['doc'],
                    $section['label'] . ': the uploaded document must be a PDF.'
                );
            }
        }

        return null;
    }

    /**
     * Uniform 422 payload for academic-details failures — same shape the
     * client-side AJAX error handler expects (errors.{field}.0).
     */
    private function academicValidationError(string $field, string $message): array
    {
        return [
            'status' => 422,
            'message' => $message,
            'errors' => [$field => [$message]],
        ];
    }
}
