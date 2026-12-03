<?php

namespace App\Services;

use App\Models\ClgSubject;
use App\Models\OldMarksheetSemester226;
use App\Models\OldMarksheetSubmit226;
use App\Models\OldStudentfromInstituteNew226;
use App\Models\OldStudentfromNew226;
use Illuminate\Support\Facades\DB;

/**
 * Transcript flow for STUDENT 22-26 — the exact same flow as the old-student
 * transcript (request → admin approve + wallet debit → institute fills hours →
 * submit → admin final approve with RAHSC/TR/{year}/{5 digits}) but resolved
 * against the 22-26 tables:
 *
 *   students  : oldstudents_fromnew_institute_22_26 / oldstudents_fromnew_22_26
 *   marksheets: old_marksheet_semesters_22_26 / old_marksheet_submits_22_26
 *   syllabus  : clg_subject_22_26 (hours for the institute entry screen)
 */
class Transcript226Service
{
    /**
     * Resolve the 22-26 student record (institute-sourced first, admin-sourced
     * fallback) — uniform shape for the eligibility/marks lookups.
     */
    public function studentFor(string $enrollmentNo): ?object
    {
        $student = OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)->first()
            ?: OldStudentfromNew226::where('enrollment_no', $enrollmentNo)->first();

        return $student;
    }

    /**
     * The three transcript eligibility checks — same rules as old students:
     * admission approved, every course marksheet approved, certificate present.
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

        // Every expected marksheet term approved (same helper the admin
        // 22-26 certificate screen uses).
        if (method_exists($student, 'hasPendingMarksheets226')) {
            if (!$student->hasPendingMarksheets226()) {
                $checks['marksheets_approved']['ok'] = true;
                $checks['marksheets_approved']['message'] = '';
            } else {
                $expected = $student->expectedSemesterTerms226();
                if ($expected->isEmpty()) {
                    $course = $student->course;
                    $expectedCount = $course ? (int) $course->choose_sem_or_year_count : 0;
                    $approvedCount = $student->semesterStatuses226
                        ->where('marksheet_status', 'approved')->count();
                    if ($expectedCount > 0 && $approvedCount >= $expectedCount) {
                        $checks['marksheets_approved']['ok'] = true;
                        $checks['marksheets_approved']['message'] = '';
                    }
                }
            }
        } else {
            // Admin-sourced students have no semester-status rows: fall back to
            // the approved-semester count vs the course's term count.
            $approvedCount = OldMarksheetSemester226::where('enrollment_no', $student->enrollment_no)
                ->where('marksheet_status', 'approved')->count();
            $course = $student->course ?? null;
            $expectedCount = $course ? (int) $course->choose_sem_or_year_count : 0;
            if ($expectedCount > 0 && $approvedCount >= $expectedCount) {
                $checks['marksheets_approved']['ok'] = true;
                $checks['marksheets_approved']['message'] = '';
            }
        }

        // Certificate generated: mirrors exactly what View226Certificate uses
        // for the certificate identity — the student's certificate serial,
        // falling back to the legacy admission's authentic certificate serial
        // (imported 22-26 students keep their original certificate identity).
        if ($this->certificateExists($student)) {
            $checks['certificate_generated']['ok'] = true;
            $checks['certificate_generated']['message'] = '';
        }

        return $checks;
    }

    /**
     * True when the certificate document actually resolves for this student —
     * the same rule as the old-student flow: an explicit certificate identity
     * (freshly minted pair or the authentic legacy serial from the admission
     * row). New admissions whose every expected semester is approved always
     * have a certificate — the pair is lazily minted here if their approval
     * predates the minting step, so both sections self-heal identically.
     */
    public function certificateExists(object $student): bool
    {
        if (method_exists($student, 'getAttributes')) {
            $attrs = $student->getAttributes();
        } else {
            $attrs = (array) $student;
        }

        // Freshly minted (last-marksheet-approved) certificate identity.
        if (!empty($attrs['certificate_serial_no'])) {
            return true;
        }

        // Legacy imported students: the authentic certificate identity lives on
        // their legacy 22-26 admission row (clg_admission_22_26) — same fields
        // the old-student flow accepts (serial, certificate no, issue date).
        if (!empty($student->legacy_clg_admission_id)) {
            $legacy = DB::table('clg_admission_22_26')
                ->where('id', $student->legacy_clg_admission_id)
                ->first();
            if ($legacy) {
                return !empty($legacy->certificate_serial_no)
                    || !empty($legacy->certificate_no);
            }
            return false;
        }

        // New admission with no identity yet: the certificate auto-generates
        // when the last expected marksheet is approved — mint the pair now if
        // that moment predates the minting step (same as the old-student flow).
        $studentTable = method_exists($student, 'getTable')
            ? $student->getTable()
            : 'oldstudents_fromnew_institute_22_26';
        \App\Services\UniqueDocumentNumberService::issueCertificatePairIfNeeded(
            $studentTable,
            'old_marksheet_submits_22_26',
            'old_marksheet_semesters_22_26',
            (string) $student->enrollment_no,
            fn () => method_exists($student, 'expectedSemesterTerms226')
                ? $student->expectedSemesterTerms226()
                : collect()
        );

        $fresh = DB::table($studentTable)
            ->where('enrollment_no', $student->enrollment_no)
            ->value('certificate_serial_no');

        return !empty($fresh);
    }

    /**
     * Approved marksheet years in order (1st Year, 2nd Year, ...).
     */
    public function approvedSemesterYears(object $student): array
    {
        return OldMarksheetSemester226::where('enrollment_no', $student->enrollment_no)
            ->where('marksheet_status', 'approved')
            ->orderByRaw('CAST(syllabus_year AS UNSIGNED) ASC')
            ->orderBy('id', 'asc')
            ->pluck('syllabus_year')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Subject-code lookup for a 22-26 course (mirrors the official marksheet
     * ordering), keyed by subject name.
     *
     * IMPORTANT: the admin panel's "Student 22-26 → Syllabus" menu reads the
     * raw `clg_subject` table (Fetch226Subjects/Add226Subject use ClgSubject),
     * so that is the authoritative source for 22-26 subjects.
     */
    public function subjectCodesFor(object $student): array
    {
        if (!$student->old_course) {
            return [];
        }

        return ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
            ->where('deleted', 0)
            ->when($student->old_course_department ?? null, function ($q, $dept) {
                return $q->where('department', $dept);
            })
            ->pluck('subject_code', 'subject')
            ->toArray();
    }

    /**
     * Syllabus hours (theory/practical) per subject for prefilling the hours
     * entry screen, keyed by subject name. Uses the same table the admin
     * "Student 22-26 → Syllabus" menu manages (clg_subject via ClgSubject) —
     * theory_maximum_hours / practical_maximum_hours are the course hours.
     */
    public function syllabusHoursFor(object $student): array
    {
        if (!$student->old_course) {
            return [];
        }

        return ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
            ->where('deleted', 0)
            ->when($student->old_course_department ?? null, function ($q, $dept) {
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
     * Ordered marksheet rows for one approved year of a 22-26 student.
     */
    public function marksForYear(string $enrollmentNo, string $syllabusYear, array $subjectCodes = []): \Illuminate\Support\Collection
    {
        $marks = OldMarksheetSubmit226::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->get();

        return $marks->sortBy(function ($m) use ($subjectCodes) {
            $code = $subjectCodes[$m->subject_name] ?? ($m->subject_code ?: '');
            return $code !== '' ? $code : $m->subject_name;
        })->values();
    }

    /**
     * Build the data array shared by the transcript design pages
     * (same shape as OldTranscriptService::buildTranscriptViewData so the
     * existing blades work unchanged).
     */
    public function buildTranscriptViewData(\App\Models\OldTranscript $transcript, ?\App\Models\Duplicate226Document $dupDoc = null): array
    {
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

        // The QR of a duplicate encodes the copy's OWN date of issue — never the
        // original transcript's date.
        $issueDateForQr = $dupDoc
            ? ($dupDoc->date_of_issue
                ? \Carbon\Carbon::parse($dupDoc->date_of_issue)->format('d-m-Y')
                : '')
            : ($transcript->issue_date
                ? \Carbon\Carbon::parse($transcript->issue_date)->format('d-m-Y')
                : '');
        $qrText = 'NAME: ' . ($transcript->student_name ?? '') . ', ENROLLMENT NO: ' . ($transcript->enrollment_no ?? '') . ', COURSE: ' . ($transcript->course ?? '') . ', TRANSCRIPT NO: ' . $transcriptNo . ', DATE OF ISSUE: ' . $issueDateForQr;

        $institute = \App\Models\AddInstitute::find($transcript->institute_id);

        // Blades render father's name / gender / dates from the student record.
        $student = $this->studentFor((string) $transcript->enrollment_no);

        return compact(
            'transcript', 'student', 'yearData', 'grandFull', 'grandObtained',
            'grandTheoryHours', 'grandPracticalHours', 'overallGrade', 'percentage',
            'barcodeImg', 'qrText', 'institute', 'originalTranscriptNo', 'dupDoc',
        );
    }
}
