<?php

namespace App\Services;

use App\Models\AddInstitute;
use App\Models\AddSign;
use App\Models\ClgSubjectOld;
use App\Models\DocumentFee;
use App\Models\OldDuplicateApplication;
use App\Models\OldDuplicateDocument;
use App\Models\OldMarksheetSemester;
use App\Models\OldMarksheetSubmit;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromNew;
use App\Models\OldTranscript;
use Illuminate\Support\Facades\DB;

/**
 * Old-student DUPLICATE document applications.
 *
 * Eligibility per document type (mirrors the New Transcript rules):
 *   - transcript   → an approved transcript must already exist (first-time
 *                    students are told to apply under New Transcript),
 *   - marksheet    → every course semester marksheet is approved by admin
 *                    (current old-module admissions only — one duplicate copy
 *                    per approved semester marksheet),
 *   - certificate  → the certificate is generated (DB check; current
 *                    old-module admissions only).
 *
 * Duplicates render the SAME official designs as the originals, stamped
 * DUPLICATE with their own unique duplicate number + date of issue.
 */
class OldDuplicateService
{
    public const PREFIX_TRANSCRIPT = 'TRD';
    public const PREFIX_MARKSHEET = 'MD';
    public const PREFIX_CERTIFICATE = 'CD';

    /**
     * Per-document duplicate options for an enrollment: enabled flag, reason,
     * fee and (for marksheet) the number of per-semester copies.
     */
    public function documentOptionsFor($student, string $course): array
    {
        $legacy = ($student->transcript_source ?? null) === 'legacy_cert';
        $enrollment = (string) ($student->enrollment_no ?? '');

        $transcriptFee = DocumentFee::duplicateFeeFor($course, 'transcript');
        $transcriptFeeExpress = DocumentFee::duplicateFeeFor($course, 'transcript', 'express');
        $marksheetFee = DocumentFee::duplicateFeeFor($course, 'marksheet');
        $marksheetFeeExpress = DocumentFee::duplicateFeeFor($course, 'marksheet', 'express');
        $certificateFee = DocumentFee::duplicateFeeFor($course, 'certificate');
        $certificateFeeExpress = DocumentFee::duplicateFeeFor($course, 'certificate', 'express');

        // Transcript: original must have been generated already.
        $transcriptOk = OldTranscript::hasApprovedTranscript($enrollment);
        $transcript = [
            'type' => 'transcript',
            'enabled' => $transcriptOk && $transcriptFee > 0,
            'fee' => $transcriptFee,
            'fee_express' => $transcriptFeeExpress,
            'copies' => 1,
            'label' => 'Transcript',
            'reason' => '',
            'generated' => OldDuplicateApplication::hasApprovedDuplicateCount($enrollment, 'transcript'),
        ];
        if (!$transcriptOk) {
            $transcript['enabled'] = false;
            $transcript['reason'] = 'No transcript has been generated for this student yet — apply under New Transcript first.';
        } elseif ($transcriptFee <= 0) {
            $transcript['enabled'] = false;
            $transcript['reason'] = 'Transcript duplicate fee is not configured for this course.';
        }

        // Marksheet: current old-module admissions with every semester approved.
        $marksheet = [
            'type' => 'marksheet',
            'enabled' => false,
            'fee' => $marksheetFee,
            'fee_express' => $marksheetFeeExpress,
            'copies' => 0,
            'label' => 'Marksheet',
            'reason' => '',
            'generated' => OldDuplicateApplication::hasApprovedDuplicateCount($enrollment, 'marksheet'),
            'semesters' => [],
        ];
        if ($legacy) {
            $marksheet['reason'] = 'Duplicate marksheet is issued only for current old-student module marksheets.';
        } else {
            $copies = $this->approvedSemesterCopies($enrollment);
            $marksheet['semesters'] = $copies->map(function ($s) {
                return [
                    'id' => $s->id,
                    'label' => $s->syllabus_year ?: ($s->semester_label ?: ('Semester #' . $s->id)),
                ];
            })->values()->all();
            $allApproved = $this->allSemestersApproved($enrollment);
            if ($copies->isEmpty()) {
                $marksheet['reason'] = 'No admin-approved semester marksheet found for this course yet.';
            } elseif (!$allApproved) {
                $marksheet['reason'] = 'Not all course marksheets are approved by admin yet.';
            } elseif ($marksheetFee <= 0) {
                $marksheet['reason'] = 'Marksheet duplicate fee is not configured for this course.';
            } else {
                $marksheet['enabled'] = true;
                $marksheet['copies'] = $copies->count();
            }
        }

        // Certificate: only when the certificate is actually generated (DB).
        $certificate = [
            'type' => 'certificate',
            'enabled' => false,
            'fee' => $certificateFee,
            'fee_express' => $certificateFeeExpress,
            'copies' => 1,
            'label' => 'Certificate',
            'reason' => '',
            'generated' => OldDuplicateApplication::hasApprovedDuplicateCount($enrollment, 'certificate'),
        ];
        if ($legacy) {
            $certificate['reason'] = 'Duplicate certificate is issued only for current old-student module certificates.';
        } else {
            $certGenerated = (new OldTranscriptService())->certificateExists($student);
            if (!$certGenerated) {
                $certificate['reason'] = 'Certificate is not generated for this enrollment yet.';
            } elseif ($certificateFee <= 0) {
                $certificate['reason'] = 'Certificate duplicate fee is not configured for this course.';
            } else {
                $certificate['enabled'] = true;
            }
        }

        return [
            'transcript' => $transcript,
            'marksheet' => $marksheet,
            'certificate' => $certificate,
        ];
    }

    /**
     * Approved module semester marksheets of a student (the copies a duplicate
     * marksheet is issued for).
     */
    public function approvedSemesterCopies(string $enrollmentNo)
    {
        return OldMarksheetSemester::where('enrollment_no', $enrollmentNo)
            ->where('marksheet_status', 'approved')
            ->orderBy('id')
            ->get(['id', 'syllabus_year', 'semester_label']);
    }

    public function allSemestersApproved(string $enrollmentNo): bool
    {
        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first()
            ?: OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            return false;
        }
        $checks = (new OldTranscriptService())->eligibilityChecks($student);
        return $checks['marksheets_approved']['ok'] ?? false;
    }

    /**
     * Unique duplicate number for a document copy.
     *
     *  - Transcript:  TR/{year of admission}/5 digits — its OWN unique number,
     *                  not a copy of the original transcript_no. The year comes
     *                  from the student's admission cues (year field first, then
     *                  old_session, then current year) via the same flow used for
     *                  the original transcript number.
     *  - Marksheet:   DM/{issue year}/6 random digits
     *  - Certificate: CD/{issue year}/6 random digits
     *
     * Transcript uniqueness follows the same project-wide rule as
     * UniqueDocumentNumberService: the random numeric core is checked against
     * EVERY serial stored across all sections (serialTaken), and the full
     * number is checked against previously issued duplicate numbers.
     *
     * @param string $docType
     * @param int|null $issueYear year of the date of issue (fallback for
     *        transcript when no student record can be resolved)
     * @param string|null $enrollmentNo the student's enrollment_no — used to
     *        resolve the duplicate-transcript year from the student record
     *        (year / old_session / legacy session), same as the original
     * @return string
     */
    public function generateDuplicateNo(string $docType, ?int $issueYear = null, ?string $enrollmentNo = null): string
    {
        $year = $issueYear ?: (int) now()->format('Y');

        if ($docType === OldDuplicateDocument::TYPE_TRANSCRIPT) {
            if ($enrollmentNo !== null && trim($enrollmentNo) !== '') {
                $studentYear = \App\Services\OldTranscriptService::duplicateTranscriptYear($enrollmentNo);
                $year = $studentYear;
            }

            do {
                $core = str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
                $no = 'TR/' . $year . '/' . $core;
            } while (
                OldDuplicateDocument::where('duplicate_no', $no)->exists()
                || \App\Services\UniqueDocumentNumberService::serialTaken($core)
            );

            return $no;
        }

        $prefix = match ($docType) {
            OldDuplicateDocument::TYPE_MARKSHEET => 'DM',
            OldDuplicateDocument::TYPE_CERTIFICATE => 'CD',
            default => 'DUP',
        };

        do {
            $digits = (string) rand(100000, 999999);
            $no = $prefix . '/' . $year . '/' . $digits;
        } while (
            OldDuplicateDocument::where('duplicate_no', $no)->exists()
            || \App\Services\UniqueDocumentNumberService::serialTaken($digits)
        );

        return $no;
    }

    /**
     * Data for the duplicate MARKSHEET page — the same official front design as
     * the approved original semester marksheet, with the duplicate's own serial
     * / barcode / issue date.
     */
    public function marksheetFrontData(int $semesterId, OldDuplicateDocument $dupDoc): array
    {
        $semSem = OldMarksheetSemester::findOrFail($semesterId);
        $dupNo = (string) $dupDoc->duplicate_no;
        $dupIssueDate = $dupDoc->date_of_issue
            ? $dupDoc->date_of_issue->format('d-m-Y')
            : '';

        $marks = OldMarksheetSubmit::where('enrollment_no', $semSem->enrollment_no)
            ->where('syllabus_year', $semSem->syllabus_year)
            ->get();
        $sign = AddSign::first();
        $syllabusYear = $semSem->syllabus_year;

        $instituteName = '';
        $studentRow = OldStudentfromInstituteNew::where('enrollment_no', $semSem->enrollment_no)->first()
            ?: OldStudentfromNew::where('enrollment_no', $semSem->enrollment_no)->first();
        if ($studentRow) {
            $instituteName = (string) ($studentRow->old_centre ?? '');
        }
        $institute = $instituteName !== ''
            ? AddInstitute::where('institute_name', $instituteName)->first()
            : null;
        // Same as the ORIGINAL marksheet: the institute's original legacy
        // centre code (e.g. RAHSC/KL/101) — never its current/renewed code.
        $centreCode = \App\Services\OldStudentDocumentService::centreCodeFor($instituteName);

        $subjectCodes = [];
        if ($studentRow && $studentRow->old_course) {
            $subjectCodes = ClgSubjectOld::forCourse($studentRow->old_course, $studentRow->old_duration ?? null)
                ->where('deleted', 0)
                ->pluck('subject_code', 'subject')
                ->toArray();
        }
        $marks = $marks->sortBy(function ($m) use ($subjectCodes) {
            return $subjectCodes[$m->subject_name] ?? $m->subject_name;
        })->values();

        // Serial + barcode: the duplicate's own unique number.
        $serialNo = $dupNo;
        $barcodeNo = $dupNo;
        try {
            $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                $dupNo,
                \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                2,
                45
            ));
        } catch (\Throwable $e) {
            $barcodeImg = null;
        }

        $firstMark = $marks->first();
        $examMonth = null;
        if ($firstMark) {
            $rawExamHeld = $firstMark->getRawOriginal('main_examheld')
                ?: $firstMark->getRawOriginal('exam_held_date');
            if ($rawExamHeld) {
                try {
                    $examMonth = \Carbon\Carbon::parse($rawExamHeld)->format('F-Y');
                } catch (\Throwable $e) {
                    $examMonth = $rawExamHeld;
                }
            }
        }
        $examInfo = trim(($syllabusYear ?: '') . ' Examination, ' . ($examMonth ?: ''));
        $issueDate = $dupIssueDate;

        $yearTerms = ['1st Year', '2nd Year', '3rd Year'];
        if (!in_array($syllabusYear, $yearTerms, true)) {
            $yearTerms[] = $syllabusYear;
            usort($yearTerms, function ($a, $b) {
                return (int) preg_replace('/\D/', '', (string) $a) <=> (int) preg_replace('/\D/', '', (string) $b);
            });
        }
        $currentYearNum = (int) preg_replace('/\D/', '', (string) $syllabusYear);
        $labelOrdinals = [1 => 'First', 2 => 'Second', 3 => 'Third', 4 => 'Fourth', 5 => 'Fifth', 6 => 'Sixth'];
        $yearData = [];
        foreach ($yearTerms as $term) {
            $num = (int) preg_replace('/\D/', '', (string) $term);
            if ($currentYearNum > 0 && $num > $currentYearNum) {
                $yearData[] = ['label' => $labelOrdinals[$num] ?? ucfirst(trim((string) $term)), 'term' => $term, 'full' => null, 'obtained' => null];
                continue;
            }
            $yearRows = OldMarksheetSubmit::where('enrollment_no', $semSem->enrollment_no)
                ->where('syllabus_year', $term)
                ->get();
            $full = 0;
            $obtained = 0;
            foreach ($yearRows as $m) {
                $full += (int) ($m->theory_max_marks ?? 0) + (int) ($m->practical_max_marks ?? 0);
                $obtained += (int) ($m->theory_marks ?? 0) + (int) ($m->practical_marks ?? 0);
            }
            $yearData[] = [
                'label' => ($labelOrdinals[$num] ?? ucfirst(trim((string) $term))),
                'term' => $term,
                'full' => $full > 0 ? $full : null,
                'obtained' => $obtained > 0 ? $obtained : null,
            ];
        }
        $totalFull = 0;
        $totalObtained = 0;
        foreach ($yearData as $y) {
            $totalFull += (int) ($y['full'] ?? 0);
            $totalObtained += (int) ($y['obtained'] ?? 0);
        }
        $overallGrade = 'N/A';
        $overallGradePoint = 'N/A';
        if ($totalFull > 0) {
            $pct = round(($totalObtained / $totalFull) * 100, 2);
            $overallGrade = $pct >= 90 ? 'A+' : ($pct >= 80 ? 'A' : ($pct >= 70 ? 'B+' : ($pct >= 60 ? 'B' : ($pct >= 50 ? 'C' : 'F'))));
            $overallGradePoint = $pct >= 90 ? '10' : ($pct >= 80 ? '9' : ($pct >= 70 ? '8' : ($pct >= 60 ? '7' : ($pct >= 50 ? '6' : '0'))));
        }

        $studentData = (object) [
            'student_name' => $studentRow?->old_name ?? '',
            'father_name' => $studentRow?->old_fathername ?? '',
            'mother_name' => $studentRow?->old_mothername ?? '',
            'dob' => $studentRow?->old_dob ?? '',
            'centre' => $instituteName,
            'course' => $studentRow?->old_course ?? '',
            'profile_image' => $studentRow?->old_profile_img ?? '',
        ];

        return compact(
            'marks', 'semSem', 'sign', 'syllabusYear', 'studentData',
            'centreCode', 'serialNo', 'barcodeNo', 'barcodeImg', 'subjectCodes',
            'examInfo', 'issueDate', 'yearData', 'totalFull', 'totalObtained',
            'overallGrade', 'overallGradePoint', 'dupDoc',
        );
    }

    /**
     * Data for the duplicate CERTIFICATE page — same design as the original
     * module certificate, carrying the duplicate's serial + date.
     */
    public function certificateData(string $enrollmentNo, OldDuplicateDocument $dupDoc): array
    {
        $student = OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first()
            ?: OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            abort(404, 'Student not found.');
        }

        $sign = AddSign::first();
        $marksheets = $student->marksheets;
        $firstMarksheet = $marksheets->first();
        $course = $student->course;
        $institute = $student->institute;

        $grade = 'N/A';
        $totalFull = 0;
        $totalObtained = 0;
        foreach ($marksheets as $m) {
            $totalFull += (int) ($m->theory_max_marks ?? 0) + (int) ($m->practical_max_marks ?? 0);
            $totalObtained += (int) ($m->theory_marks ?? 0) + (int) ($m->practical_marks ?? 0);
        }
        if ($totalFull > 0) {
            $pct = round(($totalObtained / $totalFull) * 100, 2);
            $grade = $pct >= 90 ? 'A+' : ($pct >= 80 ? 'A' : ($pct >= 70 ? 'B+' : ($pct >= 60 ? 'B' : ($pct >= 50 ? 'C' : 'F'))));
        }

        $examMonth = $firstMarksheet?->main_examheld ?: $firstMarksheet?->exam_held_date;

        $duration = \App\Models\ClgSkillDevelopment::where('course', $student->old_course)
                ->where('deleted', 0)
                ->value('duration')
            ?: $course?->choose_duration
            ?: '';

        $dupNo = (string) $dupDoc->duplicate_no;
        $dupIssueDate = $dupDoc->date_of_issue
            ? $dupDoc->date_of_issue->format('Y-m-d')
            : '';

        // The duplicate carries its own barcode too (same treatment as the
        // original certificate — Picqer inline PNG of the duplicate number).
        $barcodeValue = $dupNo;
        $barcodeImg = null;
        try {
            $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                $dupNo,
                \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                2,
                45
            ));
        } catch (\Throwable $e) {
            $barcodeImg = null;
        }

        $studentData = (object) [
            'student_name' => $student->old_name ?? '',
            'serial_no' => $dupNo,
            'profile_image' => $student->old_profile_img ?? '',
            'enrollment_no' => $student->enrollment_no ?? '',
            'course' => $student->old_course ?? '',
            'duration' => $duration,
            'grade' => $grade,
            'center_name' => $institute?->institute_name ?? '',
            // Same as the ORIGINAL certificate: the institute's original legacy
            // centre code (e.g. RAHSC/KL/101) — never its current/renewed code.
            'center_code' => \App\Services\OldStudentDocumentService::centreCodeFor(
                $institute?->institute_name ?? ($student->old_centre ?? '')
            ),
            'exam_month' => $examMonth ?? '',
            'date_of_issue' => $dupIssueDate,
            'dob' => $student->old_dob ?? '',
        ];

        return compact('studentData', 'sign', 'dupDoc', 'barcodeValue', 'barcodeImg');
    }
}
