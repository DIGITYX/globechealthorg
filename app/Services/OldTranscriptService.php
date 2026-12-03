<?php

namespace App\Services;

use App\Models\ClgSubjectOld;
use App\Models\OldMarksheetSemester;
use App\Models\OldMarksheetSubmit;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromNew;
use Illuminate\Support\Facades\DB;

class OldTranscriptService
{
    /**
     * Resolve the old student record (institute-sourced first, admin-sourced fallback).
     */
    public static function studentFor(string $enrollmentNo): ?object
    {
        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first()
            ?: OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first();

        // The old-module admissions (current "old student" records) win when they
        // exist; otherwise fall back to the certificate-registry old students
        // (clg_certificate — the larger legacy population).
        if ($student) {
            return $student;
        }

        return (new self())->legacyCertificateStudent($enrollmentNo);
    }

    /**
     * True when the resolved student is a certificate-registry old student
     * (clg_certificate), i.e. one of the ~1362 legacy pass-outs rather than a
     * current old-module admission.
     */
    public function isLegacyCertificateStudent(object $student): bool
    {
        return ($student->transcript_source ?? null) === 'legacy_cert';
    }

    /**
     * Certificate-registry lookup: a non-deleted clg_certificate row for the
     * enrollment. Exposed as a uniform object so the rest of the flow
     * (eligibility, marks, transcripts) treats both populations identically.
     */
    public function legacyCertificateStudent(string $enrollmentNo): ?object
    {
        $row = DB::table('clg_certificate')
            ->where('enrollment_no', $enrollmentNo)
            ->where('deleted', 0)
            ->orderBy('id')
            ->first();

        if (!$row) {
            return null;
        }

        return (object) [
            'transcript_source' => 'legacy_cert',
            'enrollment_no' => (string) $row->enrollment_no,
            'old_name' => $row->student_name ?? '',
            'student_name' => $row->student_name ?? '',
            'old_fathername' => $row->father_name ?? '',
            'old_mothername' => '',
            'old_dob' => !empty($row->dob)
                ? \Carbon\Carbon::parse($row->dob)->format('d-m-Y')
                : '',
            'old_course' => $row->course ?? '',
            'course' => $row->course ?? '',
            'old_course_department' => null,
            // Certificate-registry students are already-verified pass-outs.
            'status' => 'approved',
            'center_name' => $row->center_name ?? '',
            'center_code' => $row->center_code ?? '',
            'certificate_id' => $row->id,
        ];
    }

    /**
     * Legacy per-year marksheet rows (clg_marksheet) for an enrollment, ordered
     * by issue date — these are the "semesters" of certificate-registry students.
     */
    public function legacyMarksheetsFor(string $enrollmentNo)
    {
        return DB::table('clg_marksheet')
            ->where('enrolmentno', $enrollmentNo)
            ->where('marksheet_deleted', 0)
            ->orderBy('marksheet_date')
            ->orderBy('marksheet_id')
            ->get();
    }

    /**
     * Short, displayable year label for a legacy marksheet row, e.g.
     * "2ND YEAR EXAMINATION, DECEMBER-2022" → "2nd Year". Falls back to the
     * raw text when no "… Examination" pattern is present.
     */
    public function legacyYearLabel(string $courseYears): string
    {
        $courseYears = trim((string) $courseYears);
        if ($courseYears === '') {
            return '';
        }
        if (preg_match('/^(.*?)\s+examination\b/i', $courseYears, $m)) {
            // "1ST YEAR" → "1st Year", "2ND YEAR" → "2nd Year" (ordinals kept)
            return ucwords(strtolower(trim($m[1])));
        }
        return $courseYears;
    }

    /**
     * The three transcript eligibility checks, each returning an ok flag and a
     * human message so the caller can surface the exact failing reason.
     */
    public function eligibilityChecks(object $student): array
    {
        $checks = [
            'admission_approved' => [
                'label' => 'Admission approved',
                'ok' => strtolower((string) $student->status) === 'approved',
                'message' => 'Student admission is not approved by admin.',
            ],
            'marksheets_approved' => [
                'label' => 'All course marksheets approved',
                'ok' => false,
                'message' => 'Not all course marksheets are approved by admin yet.',
            ],
            'certificate_generated' => [
                'label' => 'Certificate generated',
                'ok' => false,
                'message' => 'Certificate is not generated for this enrollment.',
            ],
        ];

        // Every expected marksheet term approved (reuses the model helper used by
        // the admin certificate screen). Falls back to approved-semester count
        // against the course duration when there is no syllabus term data.
        if ($student instanceof OldStudentfromInstituteNew) {
            if (!$student->hasPendingMarksheets()) {
                $checks['marksheets_approved']['ok'] = true;
                $checks['marksheets_approved']['message'] = '';
            } else {
                $expected = $student->expectedSemesterTerms();
                if ($expected->isEmpty()) {
                    $course = $student->course;
                    $expectedCount = $course ? (int) $course->choose_sem_or_year_count : 0;
                    $approvedCount = $student->semesterStatuses
                        ->where('marksheet_status', 'approved')->count();
                    if ($expectedCount > 0 && $approvedCount >= $expectedCount) {
                        $checks['marksheets_approved']['ok'] = true;
                        $checks['marksheets_approved']['message'] = '';
                    }
                }
            }
        } elseif (!$this->isLegacyCertificateStudent($student)) {
            // OldStudentfromNew has no per-semester approval status — fall back to
            // marksheet rows carrying an issue date/serial as "approved".
            $issued = $student->marksheets
                ->filter(fn ($m) => $m->main_dateofissue || $m->date_of_issue || $m->serial_no)
                ->count();
            if ($issued > 0 && $issued === $student->marksheets->count()) {
                $checks['marksheets_approved']['ok'] = true;
                $checks['marksheets_approved']['message'] = '';
            }
        }

        // Certificate-registry old students: their "semesters" are the legacy
        // clg_marksheet rows; approved = every non-deleted row carries its issue
        // serial/date (they are pre-issued official marksheets).
        if ($this->isLegacyCertificateStudent($student)) {
            $marksheets = $this->legacyMarksheetsFor($student->enrollment_no);
            if ($marksheets->isEmpty()) {
                $checks['marksheets_approved']['message'] = 'No course marksheets found for this legacy enrollment.';
            } elseif ($marksheets->every(fn ($m) => $m->serial_no || $m->marksheet_date)) {
                $checks['marksheets_approved']['ok'] = true;
                $checks['marksheets_approved']['message'] = '';
            } else {
                $checks['marksheets_approved']['message'] = 'Not all legacy marksheets carry an issue serial/date yet.';
            }
        }

        $checks['certificate_generated']['ok'] = $this->certificateExists($student);
        if ($checks['certificate_generated']['ok']) {
            $checks['certificate_generated']['message'] = '';
        }

        return $checks;
    }

    /**
     * Certificate lookup directly in the DB — a non-deleted clg_certificate row
     * for the enrollment, or the legacy clg_admission_old row's certificate
     * fields (certificate_no / certificate_serial_no / certificate_date).
     */
    public function certificateExists(object $student): bool
    {
        $enrollment = trim((string) $student->enrollment_no);
        if ($enrollment === '') {
            return false;
        }

        $inClgCertificate = DB::table('clg_certificate')
            ->where('enrollment_no', $enrollment)
            ->where('deleted', 0)
            ->exists();

        if ($inClgCertificate) {
            return true;
        }

        // Freshly minted (last-marksheet-approved) certificate identity on the
        // student row — same signal the 22-26 flow uses.
        if (!empty($student->certificate_serial_no)) {
            return true;
        }

        $legacy = null;
        if (!empty($student->legacy_clg_admission_id)) {
            $legacy = DB::table('clg_admission_old')
                ->where('id', $student->legacy_clg_admission_id)
                ->first();
        }
        if (!$legacy) {
            $legacy = DB::table('clg_admission_old')
                ->where('enrollment_number', $enrollment)
                ->orWhere('admission_no', $enrollment)
                ->first();
        }

        if ($legacy) {
            return !empty($legacy->certificate_no)
                || !empty($legacy->certificate_serial_no)
                || !empty($legacy->certificate_date);
        }

        // New admission with no identity yet: the certificate auto-generates
        // when the last expected marksheet is approved — mint the pair now if
        // that moment predates the minting step (same as the 22-26 flow).
        \App\Services\UniqueDocumentNumberService::issueCertificatePairIfNeeded(
            $student->getTable(),
            'old_marksheet_submits',
            'old_marksheet_semesters',
            $enrollment,
            fn () => method_exists($student, 'expectedSemesterTerms')
                ? $student->expectedSemesterTerms()
                : collect()
        );

        $fresh = DB::table($student->getTable())
            ->where('enrollment_no', $enrollment)
            ->value('certificate_serial_no');

        return !empty($fresh);
    }

    /**
     * Syllabus years that have an admin-approved old marksheet semester.
     */
    public function approvedSemesterYears(object $student): array
    {
        // Certificate-registry students: years come from their legacy marksheet
        // rows (clg_marksheet) in issue-date order.
        if ($this->isLegacyCertificateStudent($student)) {
            return $this->legacyMarksheetsFor($student->enrollment_no)
                ->map(fn ($m) => $this->legacyYearLabel($m->course_years))
                ->filter(fn ($label) => $label !== '')
                ->unique()
                ->values()
                ->all();
        }

        return OldMarksheetSemester::where('enrollment_no', $student->enrollment_no)
            ->where('marksheet_status', 'approved')
            ->orderByRaw('CAST(syllabus_year AS UNSIGNED) ASC')
            ->orderBy('id', 'asc')
            ->pluck('syllabus_year')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Subject-code lookup for a course (mirrors the official marksheet ordering).
     */
    public function subjectCodesFor(object $student): array
    {
        // Certificate-registry students carry their subject codes directly on
        // each legacy marksheet row — nothing to resolve here.
        if ($this->isLegacyCertificateStudent($student)) {
            return [];
        }

        if (!$student->old_course) {
            return [];
        }

        return ClgSubjectOld::forCourse($student->old_course, $student->old_duration ?? null)
            ->where('deleted', 0)
            ->when($student->old_course_department, function ($q, $dept) {
                return $q->where('department', $dept);
            })
            ->pluck('subject_code', 'subject')
            ->toArray();
    }

    /**
     * Syllabus hours (theory/practical) per subject for prefilling the hours
     * entry screen. Keyed by subject name.
     */
    public function syllabusHoursFor(object $student): array
    {
        if (!$student->old_course) {
            return [];
        }

        return ClgSubjectOld::forCourse($student->old_course, $student->old_duration ?? null)
            ->where('deleted', 0)
            ->when($student->old_course_department, function ($q, $dept) {
                return $q->where('department', $dept);
            })
            ->get()
            ->mapWithKeys(fn ($row) => [
                $row->subject => [
                    'theory' => $row->theory_maximum_hours ?: 0,
                    'practical' => $row->practical_maximum_hours ?: 0,
                ],
            ])
            ->toArray();
    }

    /**
     * Ordered marksheet rows for one approved year of a student.
     */
    public function marksForYear(string $enrollmentNo, string $syllabusYear, array $subjectCodes = []): \Illuminate\Support\Collection
    {
        // Certificate-registry students: subject rows come from clg_marksheet_detail
        // (linked through the per-year clg_marksheet row).
        $marksheets = $this->legacyMarksheetsFor($enrollmentNo);
        if ($marksheets->isNotEmpty()) {
            $target = $this->legacyYearLabel($syllabusYear);
            $sheet = $marksheets->first(
                fn ($m) => $this->legacyYearLabel($m->course_years) === $target
            );
            if (!$sheet) {
                return collect();
            }

            $rows = DB::table('clg_marksheet_detail')
                ->where('marksheet_id', $sheet->marksheet_id)
                ->where('marksheet_detail_deleted', 0)
                ->get();

            return $rows
                ->sortBy(fn ($d) => $d->code !== '' && $d->code !== null ? $d->code : '~~' . $d->subject)
                ->values()
                ->map(function ($d) use ($target) {
                    return (object) [
                        'subject_code' => $d->code ?? null,
                        'subject_name' => $d->subject ?? '',
                        'theory_max_marks' => (int) ($d->maximum_marks ?? 0),
                        'practical_max_marks' => 0,
                        'theory_marks' => (int) ($d->theory_marks ?? 0),
                        'practical_marks' => (int) ($d->practical_marks ?? 0),
                        'grade' => $d->grade ?? null,
                        'syllabus_year' => $target,
                    ];
                });
        }

        $marks = OldMarksheetSubmit::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->get();

        return $marks->sortBy(function ($m) use ($subjectCodes) {
            $code = $subjectCodes[$m->subject_name] ?? ($m->subject_code ?: '');
            return $code !== '' ? $code : $m->subject_name;
        })->values();
    }

    /**
     * Admission year for the transcript number + date-of-admission fallback.
     *
     * Rules (no migrations; uses existing DB fields only):
     *   - New-old-student admission (OldStudentfromInstituteNew / OldStudentfromNew):
     *       use the `year` column first; fall back to `old_session` when `year`
     *       is empty; then the current year.
     *   - Legacy old-student (row carries legacy_clg_admission_id → clg_admission_old):
     *       use clg_admission_old.session (session_session) as the admission-year
     *       cue; fall back to the legacy admission_date year; then the current year.
     */
    public function admissionYearFor(object $student): int
    {
        if (!empty($student->legacy_clg_admission_id)) {
            return $this->admissionYearFromLegacy($student);
        }

        return $this->admissionYearFromNewAdmission($student);
    }

    /**
     * Formatted date-of-admission for the transcript design (the DATE OF
     * ADMISSION row on the certificate).
     *
     *   - Legacy student (legacy_clg_admission_id → clg_admission_old):
     *       prefer clg_admission_old.admission_date; when that is blank/zero,
     *       fall back to clg_admission_old.session (the admission session/year
     *       held on the legacy admissions row) — that is the best available
     *       admission cue for legacy students.
     *   - New-old-student admission (OldStudentfromInstituteNew / OldStudentfromNew):
     *       there is no admission_date column on the student table
     *       (oldstudents_fromnew_institute has no such field), so fall back to
     *       the admission-year cue used for the transcript number — the student
     *       row's `year` column first, then `old_session`. Returns empty only
     *       when no cue is available.
     */
    public function admissionDateFor(object $student): string
    {
        if (!empty($student->legacy_clg_admission_id)) {
            $legacyDate = $this->legacyAdmissionDate($student);
            if ($legacyDate !== null) {
                return $legacyDate->format('d-m-Y');
            }

            // Legacy row with a blank/zero admission_date: fall back to the
            // legacy session (admission session/year on clg_admission_old).
            $legacySession = $this->legacySession($student);
            if ($legacySession !== null && $legacySession !== '') {
                return $legacySession;
            }
        }

        // New admission: no admission_date column on the student table.
        $cue = $this->admissionCueFor($student);
        if ($cue !== null) {
            return $cue;
        }

        return '';
    }

    /**
     * Legacy admission session/year string from clg_admission_old.session
     * (session_session). Used as the date-of-admission display fallback when
     * the legacy admission_date is blank.
     */
    private function legacySession(object $student): ?string
    {
        $legacyId = $student->legacy_clg_admission_id;
        if (empty($legacyId)) {
            return null;
        }

        $session = DB::table('clg_admission_old')
            ->where('id', $legacyId)
            ->value('session');

        if ($session === null || $session === '') {
            return null;
        }

        $year = $this->yearFromSessionValue($session);
        return $year !== null ? (string) $year : trim((string) $session);
    }

    /**
     * Admission year for a legacy old-student from clg_admission_old.session
     * (session_session). Falls back to the legacy admission_date year, then
     * the current year.
     */
    private function admissionYearFromLegacy(object $student): int
    {
        $legacyId = (int) $student->legacy_clg_admission_id;

        $session = DB::table('clg_admission_old')
            ->where('id', $legacyId)
            ->value('session');

        if ($session !== null && $session !== '') {
            $year = $this->yearFromSessionValue($session);
            if ($year !== null) {
                return $year;
            }
        }

        $legacyDate = $this->legacyAdmissionDate($student);
        if ($legacyDate !== null) {
            return (int) $legacyDate->format('Y');
        }

        return (int) now()->format('Y');
    }

    /**
     * Admission year for a new-old-student admission. Uses the student row's
     * `year` column first, then `old_session`, then the current year.
     */
    private function admissionYearFromNewAdmission(object $student): int
    {
        if (!empty($student->year)) {
            $year = $this->yearFromSessionValue($student->year);
            if ($year !== null) {
                return $year;
            }
        }

        if (!empty($student->old_session)) {
            $year = $this->yearFromSessionValue($student->old_session);
            if ($year !== null) {
                return $year;
            }
        }

        return (int) now()->format('Y');
    }

    /**
     * Admission-year cue string used as the date-of-admission display fallback
     * for new admissions (no admission_date column on the student table).
     * Prefers `year`, then `old_session`.
     */
    private function admissionCueFor(object $student): ?string
    {
        if (!empty($student->year)) {
            return trim((string) $student->year);
        }

        if (!empty($student->old_session)) {
            return trim((string) $student->old_session);
        }

        return null;
    }

    /**
     * Legacy admission date from clg_admission_old when the student carries a
     * legacy_clg_admission_id (imported / old-module students backed by the
     * legacy admissions table).
     */
    public function legacyAdmissionDate(object $student): ?\Carbon\Carbon
    {
        $legacyId = $student->legacy_clg_admission_id;
        if (empty($legacyId)) {
            return null;
        }

        $legacy = DB::table('clg_admission_old')
            ->where('id', $legacyId)
            ->value('admission_date');

        if (empty($legacy)) {
            return null;
        }

        try {
            return \Carbon\Carbon::parse($legacy);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Extract a 4-digit year from a session-style value such as "2016",
     * "2016-2017", "2019-20", or "2019".
     */
    private function yearFromSessionValue(mixed $value): ?int
    {
        if ($value === '' || $value === null) {
            return null;
        }

        $digits = preg_replace('/\D/', '', (string) $value);
        if ($digits === '') {
            return null;
        }

        // Take the first 4-digit block if the raw string has more than 4 digits
        // (e.g. "20162017" from a concatenated session).
        if (strlen($digits) >= 4) {
            $digits = substr($digits, 0, 4);
        }

        $year = (int) $digits;
        if ($year >= 1900 && $year <= 2100) {
            return $year;
        }

        return null;
    }

    /**
     * Admission year to use for a duplicate transcript of the given enrollment.
     *
     * Same flow as the ORIGINAL transcript number:
     *   - new-old-student admission (OldStudentfromInstituteNew / OldStudentfromNew):
     *       student row's `year` field first, then `old_session`, then current year.
     *   - legacy old-student (legacy_clg_admission_id → clg_admission_old):
     *       clg_admission_old.session (session_session) first, then admission_date
     *       year, then current year.
     *
     * The duplicate transcript gets its OWN unique TR/{year}/5digits — it does
     * NOT copy the original transcript_no.
     */
    public static function duplicateTranscriptYear(string $enrollmentNo): int
    {
        $student = self::studentFor($enrollmentNo);
        if ($student) {
            return (new self())->admissionYearFor($student);
        }

        return (int) now()->format('Y');
    }

    /**
     * Build the data array shared by the admin + institute transcript design page.
     */
    public function buildTranscriptViewData(\App\Models\OldTranscript $transcript, ?\App\Models\OldDuplicateDocument $dupDoc = null): array
    {
        $student = $this->studentFor($transcript->enrollment_no);

        $subjects = $transcript->subjects;
        $years = $subjects->pluck('syllabus_year')->unique()->values()->all();

        $yearData = [];
        $grandFull = 0;
        $grandObtained = 0;
        $grandTheoryHours = 0;
        $grandPracticalHours = 0;

        foreach ($years as $year) {
            $rows = $subjects->where('syllabus_year', $year)->values();
            $yearFull = 0;
            $yearObtained = 0;
            $yearTH = 0;
            $yearPH = 0;
            foreach ($rows as $r) {
                $yearFull += (int) ($r->theory_max_marks ?? 0) + (int) ($r->practical_max_marks ?? 0);
                $yearObtained += (int) ($r->theory_marks ?? 0) + (int) ($r->practical_marks ?? 0);
                $yearTH += (int) ($r->theory_hours ?? 0);
                $yearPH += (int) ($r->practical_hours ?? 0);
            }
            $grandFull += $yearFull;
            $grandObtained += $yearObtained;
            $grandTheoryHours += $yearTH;
            $grandPracticalHours += $yearPH;
            $yearData[] = [
                'year' => $year,
                'rows' => $rows,
                'full' => $yearFull,
                'obtained' => $yearObtained,
                'theory_hours' => $yearTH,
                'practical_hours' => $yearPH,
            ];
        }

        $overallGrade = 'N/A';
        $percentage = null;
        if ($grandFull > 0) {
            $percentage = round(($grandObtained / $grandFull) * 100, 2);
            $overallGrade = 'F';
            if ($percentage >= 90) {
                $overallGrade = 'A+';
            } elseif ($percentage >= 80) {
                $overallGrade = 'A';
            } elseif ($percentage >= 70) {
                $overallGrade = 'B+';
            } elseif ($percentage >= 60) {
                $overallGrade = 'B';
            } elseif ($percentage >= 50) {
                $overallGrade = 'C';
            }
        }

        // A duplicate transcript prints the DUPLICATE's own unique number + date
        // (barcode/QR encode it) and shows the original number as a reference.
        $originalTranscriptNo = null;
        if ($dupDoc) {
            $originalTranscriptNo = (string) $transcript->transcript_no;
            $issueDateForQr = $dupDoc->date_of_issue
                ? \Carbon\Carbon::parse($dupDoc->date_of_issue)->format('d-m-Y')
                : '';
        }
        $transcriptNo = $dupDoc && $dupDoc->duplicate_no
            ? (string) $dupDoc->duplicate_no
            : (string) $transcript->transcript_no;
        $barcodeImg = null;
        try {
            $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                $transcriptNo,
                \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                2,
                45
            ));
        } catch (\Throwable $e) {
            $barcodeImg = null;
        }

        $issueDateForQr = $issueDateForQr ?? ($transcript->issue_date
            ? \Carbon\Carbon::parse($transcript->issue_date)->format('d-m-Y')
            : '');
        $qrText = 'NAME: ' . ($transcript->student_name ?? '') . ', ENROLLMENT NO: ' . ($transcript->enrollment_no ?? '') . ', COURSE: ' . ($transcript->course ?? '') . ', TRANSCRIPT NO: ' . $transcriptNo . ', DATE OF ISSUE: ' . $issueDateForQr;

        $institute = \App\Models\AddInstitute::find($transcript->institute_id);

        $admissionDate = $this->admissionDateFor($student);
        $admissionYear = $this->admissionYearFor($student);

        return compact(
            'transcript', 'student', 'yearData', 'grandFull', 'grandObtained',
            'grandTheoryHours', 'grandPracticalHours', 'overallGrade', 'percentage',
            'barcodeImg', 'qrText', 'institute', 'originalTranscriptNo', 'dupDoc',
            'admissionDate', 'admissionYear',
        );
    }
}
