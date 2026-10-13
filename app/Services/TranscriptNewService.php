<?php

namespace App\Services;

use App\Models\ClgSubject;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\Syllabus;
use App\Models\MarksheetSemester;
use App\Models\MarksheetSubmit;
use App\Models\OldTranscript;
use App\Models\StudentDocument;
use Illuminate\Support\Facades\DB;

/**
 * Transcript flow for NEW STUDENTS — the exact same flow as the 22-26
 * transcript (request → admin approve + wallet debit → institute fills hours →
 * submit → admin final approve with RAHSC/TR/{year}/{5 digits}) but resolved
 * against the new-student tables:
 *
 *   students  : institutestudentpersonaldetails (applicant_enrollment_no,
 *               institute_name → AddInstitute.institute_name)
 *   marksheets: marksheet_semesters / marksheet_submits
 *   syllabus  : clg_subject (theory_maximum_hours / practical_maximum_hours)
 *   certificate: student_documents row (document_type='certificate')
 *
 * Transcript rows reuse the SHARED old_transcripts + old_transcript_subjects
 * tables with section='new', exactly like the 22-26 section reuses them with
 * section='22_26'.
 */
class TranscriptNewService
{
    public const SECTION = 'new';

    /**
     * Resolve the new-student record.
     */
    public function studentFor(string $enrollmentNo): ?InstituteStudentPersonalDetails
    {
        return InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
    }

    /**
     * The three transcript eligibility checks — same rules as the other
     * sections: admission approved, every course marksheet approved,
     * certificate generated.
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

        if ($this->allMarksheetsApproved($student)) {
            $checks['marksheets_approved']['ok'] = true;
            $checks['marksheets_approved']['message'] = '';
        }

        if ($this->certificateExists($student)) {
            $checks['certificate_generated']['ok'] = true;
            $checks['certificate_generated']['message'] = '';
        }

        return $checks;
    }

    /**
     * True when the student has marksheet semester rows and every one of them
     * is approved (the same rule the new-student certificate screen applies:
     * all semesters approved → certificate may generate).
     */
    public function allMarksheetsApproved(object $student): bool
    {
        $statuses = MarksheetSemester::where('enrollment_no', $student->applicant_enrollment_no)->get();

        if ($statuses->isEmpty()) {
            // No semester-status rows yet — fall back to the subject rows.
            $subs = MarksheetSubmit::where('enrollment_no', $student->applicant_enrollment_no)->get();

            return $subs->isNotEmpty();
        }

        return $statuses->isNotEmpty()
            && $statuses->every(fn ($s) => $s->marksheet_status === 'approved');
    }

    /**
     * True when the certificate document actually resolves for this student —
     * a student_documents row with document_type='certificate' (issued exactly
     * when every semester is approved, by InstituteStudentCertificate).
     */
    public function certificateExists(object $student): bool
    {
        return StudentDocument::where('enrollment_no', $student->applicant_enrollment_no)
            ->where('document_type', 'certificate')
            ->whereNull('revoked_at')
            ->exists();
    }

    /**
     * Approved marksheet terms in order (1st Semester, Final, ...).
     */
    public function approvedSemesterYears(object $student): array
    {
        return MarksheetSemester::where('enrollment_no', $student->applicant_enrollment_no)
            ->where('marksheet_status', 'approved')
            ->orderBy('id', 'asc')
            ->pluck('syllabus_year')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Subject-code lookup for a new-student course, keyed by subject name.
     * Codes come from the Academics → View Syllabus screen (syllabus table)
     * — the same source the syllabus hours screen manages — matched by
     * course name only. Legacy fallback: the institute-syllabus table
     * (clg_subject) for courses never added to the academic syllabus.
     */
    public function subjectCodesFor(object $student): array
    {
        $course = $student->applicant_course;

        if (!$course) {
            return [];
        }

        $codes = Syllabus::where('course', $course)
            ->whereNotNull('subject_code')
            ->where('subject_code', '!=', '')
            ->pluck('subject_code', 'subject_name')
            ->toArray();

        if (empty($codes)) {
            $codes = ClgSubject::where('courseName', $course)
                ->where('deleted', 0)
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        return $codes;
    }

    /**
     * Syllabus hours (theory/practical) per subject for prefilling the hours
     * entry screen, keyed by subject name. Hours come from the Academics →
     * View Syllabus screen (syllabus.theory_max_hours / practical_max_hours)
     * — the institute's entries may not exceed them. Non-numeric hour values
     * ("N.A." / "As per norms") mean no ceiling: null. Legacy fallback:
     * clg_subject for courses never added to the academic syllabus.
     */
    public function syllabusHoursFor(object $student): array
    {
        $course = $student->applicant_course;

        if (!$course) {
            return [];
        }

        $rows = Syllabus::where('course', $course)->get();

        if ($rows->isEmpty()) {
            return ClgSubject::where('courseName', $course)
                ->where('deleted', 0)
                ->get()
                ->mapWithKeys(fn ($row) => [
                    $row->subject => [
                        'theory' => $row->theory_maximum_hours ?: 0,
                        'practical' => $row->practical_maximum_hours ?: 0,
                    ],
                ])
                ->toArray();
        }

        return $rows->mapWithKeys(function ($row) {
            $theory = is_numeric(trim((string) $row->theory_max_hours)) ? (int) $row->theory_max_hours : null;
            $practical = is_numeric(trim((string) $row->practical_max_hours)) ? (int) $row->practical_max_hours : null;

            return [
                $row->subject_name => [
                    'theory' => $theory,
                    'practical' => $practical,
                ],
            ];
        })->toArray();
    }

    /**
     * Ordered marksheet rows for one approved term of a new student.
     */
    public function marksForYear(string $enrollmentNo, string $syllabusYear, array $subjectCodes = []): \Illuminate\Support\Collection
    {
        $marks = MarksheetSubmit::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->get();

        return $marks->sortBy(function ($m) use ($subjectCodes) {
            $code = $subjectCodes[$m->subject_name] ?? '';
            return $code !== '' ? $code : $m->subject_name;
        })->values();
    }

    /**
     * Build the data array shared by the transcript design pages (same shape
     * as Transcript226Service::buildTranscriptViewData so the existing blades
     * work unchanged).
     */
    public function buildTranscriptViewData(OldTranscript $transcript, ?\App\Models\DuplicateNewDocument $dupDoc = null): array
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

        $institute = \App\Models\AddInstitute::where('institute_name', $transcript->institute_name ?? '')->first()
            ?: \App\Models\AddInstitute::find($transcript->institute_id);

        // Blades render father's name / gender / dates from the student record.
        $student = $this->studentFor((string) $transcript->enrollment_no);

        return compact(
            'transcript', 'student', 'yearData', 'grandFull', 'grandObtained',
            'grandTheoryHours', 'grandPracticalHours', 'overallGrade', 'percentage',
            'barcodeImg', 'qrText', 'institute', 'originalTranscriptNo', 'dupDoc',
        );
    }
}
