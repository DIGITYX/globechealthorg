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
    public function studentFor(string $enrollmentNo): ?object
    {
        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first()
            ?: OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first();

        // The old-module admissions (current "old student" records) win when they
        // exist; otherwise fall back to the certificate-registry old students
        // (clg_certificate — the larger legacy population).
        if ($student) {
            return $student;
        }

        return $this->legacyCertificateStudent($enrollmentNo);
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

        return ClgSubjectOld::where('courseName', $student->old_course)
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

        return ClgSubjectOld::where('courseName', $student->old_course)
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

        return compact(
            'transcript', 'student', 'yearData', 'grandFull', 'grandObtained',
            'grandTheoryHours', 'grandPracticalHours', 'overallGrade', 'percentage',
            'barcodeImg', 'qrText', 'institute', 'originalTranscriptNo', 'dupDoc',
        );
    }
}
