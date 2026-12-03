<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\ClgSubject;
use App\Models\DocumentFee226;
use App\Models\Duplicate226Application;
use App\Models\Duplicate226Document;
use App\Models\Lor226;
use App\Models\Moi226;
use App\Models\Migration226;
use App\Models\ConsolidatedMarksheet226;
use App\Models\OldMarksheetSemester226;
use App\Models\OldTranscript;
use App\Models\OldDuplicateDocument;
use App\Models\OldDuplicateApplication;
use Illuminate\Support\Facades\DB;

/**
 * STUDENT 22-26 DUPLICATE document applications — mirrors OldDuplicateService.
 *
 * Eligibility per document type: the ORIGINAL document must already be
 * generated (approved transcript / approved marksheet / certificate identity /
 * approved LOR / MOI / Migration / Consolidated), and its duplicate fee must
 * be configured. Duplicates render the SAME official designs as the originals,
 * stamped DUPLICATE with their own unique number + date of issue.
 */
class Duplicate226Service
{
    /**
     * Per-document duplicate options for an enrollment: enabled flag, reason,
     * fee and (for marksheet) the per-semester copy list.
     */
    public function documentOptionsFor(object $student, string $course): array
    {
        $enrollment = (string) ($student->enrollment_no ?? '');

        $fees = DocumentFee226::globalRow();

        // ── Transcript: original 22-26 transcript must be approved. ──
        $transcriptFee = (float) $fees->transcript_duplicate_fee;
        $transcriptOk = OldTranscript::where('enrollment_no', $enrollment)
            ->where('section', '22_26')
            ->where('status', OldTranscript::STATUS_APPROVED)
            ->exists();
        $transcript = [
            'type' => 'transcript',
            'enabled' => $transcriptOk && $transcriptFee > 0,
            'fee' => $transcriptFee,
            'fee_express' => (float) $fees->transcript_duplicate_fee_express,
            'copies' => 1,
            'label' => 'Transcript',
            'reason' => '',
            'generated' => Duplicate226Application::duplicateCount($enrollment, 'transcript'),
        ];
        if (!$transcriptOk) {
            $transcript['reason'] = 'No transcript has been generated for this student yet — apply under Transcript first.';
        } elseif ($transcriptFee <= 0) {
            $transcript['reason'] = 'Transcript duplicate fee is not configured in the 22-26 Document Fee screen.';
        }

        // ── Marksheet: one copy per approved semester marksheet. ──
        $marksheetFee = (float) $fees->marksheet_duplicate_fee;
        $copies = $this->approvedSemesterCopies($enrollment);
        $marksheet = [
            'type' => 'marksheet',
            'enabled' => false,
            'fee' => $marksheetFee,
            'fee_express' => (float) $fees->marksheet_duplicate_fee_express,
            'copies' => 0,
            'label' => 'Marksheet',
            'reason' => '',
            'generated' => Duplicate226Application::duplicateCount($enrollment, 'marksheet'),
            'semesters' => $copies->map(fn ($s) => [
                'id' => $s->id,
                'label' => $s->syllabus_year ?: ($s->semester_label ?: ('Semester #' . $s->id)),
            ])->values()->all(),
        ];
        if ($copies->isEmpty()) {
            $marksheet['reason'] = 'No admin-approved semester marksheet found for this course yet.';
        } elseif ($marksheetFee <= 0) {
            $marksheet['reason'] = 'Marksheet duplicate fee is not configured in the 22-26 Document Fee screen.';
        } else {
            $marksheet['enabled'] = true;
            $marksheet['copies'] = $copies->count();
        }

        // ── Certificate: certificate identity must resolve. ──
        // The certificate duplicate has its OWN fee column in the 22-26 fee
        // table. Until the admin saves a value there (default 0), keep the
        // legacy fallback to the marksheet_duplicate_fee.
        $certCol = array_key_exists('certificate_duplicate_fee', $fees->getAttributes())
            ? (float) $fees->certificate_duplicate_fee
            : null;
        $certificateFee = ($certCol !== null && $certCol > 0)
            ? $certCol
            : (float) $fees->marksheet_duplicate_fee;
        $certGenerated = (new Transcript226Service())->certificateExists($student);
        $certificate = [
            'type' => 'certificate',
            'enabled' => false,
            'fee' => $certificateFee,
            'fee_express' => $certCol !== null
                ? (float) $fees->certificate_duplicate_fee_express
                : (float) $fees->marksheet_duplicate_fee_express,
            'copies' => 1,
            'label' => 'Certificate',
            'reason' => '',
            'generated' => Duplicate226Application::duplicateCount($enrollment, 'certificate'),
        ];
        if (!$certGenerated) {
            $certificate['reason'] = 'Certificate is not generated for this enrollment yet.';
        } elseif ($certificateFee <= 0) {
            $certificate['reason'] = 'Certificate duplicate fee is not configured in the 22-26 Document Fee screen.';
        } else {
            $certificate['enabled'] = true;
        }

        // ── LOR / MOI / Migration / Consolidated: original must be approved. ──
        $singleDocChecks = [
            'lor' => [
                'fee' => (float) $fees->lor_duplicate_fee,
                'fee_express' => (float) $fees->lor_duplicate_fee_express,
                'exists' => fn () => Lor226::where('enrollment_no', $enrollment)
                    ->where('status', Lor226::STATUS_APPROVED)->exists(),
                'label' => 'LOR',
            ],
            'moi' => [
                'fee' => (float) $fees->moi_duplicate_fee,
                'fee_express' => (float) $fees->moi_duplicate_fee_express,
                'exists' => fn () => Moi226::where('enrollment_no', $enrollment)
                    ->where('status', Moi226::STATUS_APPROVED)->exists(),
                'label' => 'MOI',
            ],
            'migration' => [
                'fee' => (float) $fees->migration_duplicate_fee,
                'fee_express' => (float) $fees->migration_duplicate_fee_express,
                'exists' => fn () => Migration226::where('enrollment_no', $enrollment)
                    ->where('status', Migration226::STATUS_APPROVED)->exists(),
                'label' => 'Migration Card',
            ],
            'consolidated' => [
                'fee' => (float) $fees->consolidated_duplicate_fee,
                'fee_express' => (float) $fees->consolidated_duplicate_fee_express,
                'exists' => fn () => ConsolidatedMarksheet226::where('enrollment_no', $enrollment)
                    ->where('status', ConsolidatedMarksheet226::STATUS_APPROVED)->exists(),
                'label' => 'Consolidated Marksheet',
            ],
        ];
        foreach ($singleDocChecks as $type => $cfg) {
            $exists = $cfg['exists']();
            $opt = [
                'type' => $type,
                'enabled' => false,
                'fee' => $cfg['fee'],
                'fee_express' => $cfg['fee_express'] ?? 0.0,
                'copies' => 1,
                'label' => $cfg['label'],
                'reason' => '',
                'generated' => Duplicate226Application::duplicateCount($enrollment, $type),
            ];
            if (!$exists) {
                $opt['reason'] = 'The ' . $cfg['label'] . ' has not been generated for this student yet.';
            } elseif ($cfg['fee'] <= 0) {
                $opt['reason'] = $cfg['label'] . ' duplicate fee is not configured in the 22-26 Document Fee screen.';
            } else {
                $opt['enabled'] = true;
            }
            $options[$type] = $opt;
        }

        // ── Six 22-26 certificate documents: the ORIGINAL must be approved. ──
        // (provisional / character / bonafide / transfer / course_completion /
        // attendance) — same eligibility shape as LOR/MOI/Migration above.
        foreach (\App\Models\Duplicate226Document::CERT_TYPES as $certType) {
            $cfg = \App\Models\Cert226::cfg($certType);
            $exists = \App\Models\Cert226::for($certType)->newQuery()
                ->where('enrollment_no', $enrollment)
                ->where('status', \App\Models\Cert226::STATUS_APPROVED)
                ->exists();
            $fee = (float) $fees->{$cfg['fee'] . '_duplicate_fee'};
            $opt = [
                'type' => $certType,
                'enabled' => false,
                'fee' => $fee,
                'fee_express' => (float) $fees->{$cfg['fee'] . '_duplicate_fee_express'},
                'copies' => 1,
                'label' => $cfg['label'],
                'reason' => '',
                'generated' => Duplicate226Application::duplicateCount($enrollment, $certType),
            ];
            if (!$exists) {
                $opt['reason'] = 'The ' . $cfg['label'] . ' has not been generated for this student yet.';
            } elseif ($fee <= 0) {
                $opt['reason'] = $cfg['label'] . ' duplicate fee is not configured in the 22-26 Document Fee screen.';
            } else {
                $opt['enabled'] = true;
            }
            $options[$certType] = $opt;
        }

        // ── Attendance RECORD (subject-wise, hours only) ──
        // Takes part in this flow exactly like the transcript: the original
        // record must already have been issued and approved.
        $recordFee = (float) $fees->attendance_record_duplicate_fee;
        $recordOk = AttendanceRecord::where('enrollment_no', $enrollment)
            ->where('section', '22_26')
            ->where('status', AttendanceRecord::STATUS_APPROVED)
            ->exists();
        $attendanceRecord = [
            'type' => 'attendance_record',
            'enabled' => $recordOk && $recordFee > 0,
            'fee' => $recordFee,
            'fee_express' => (float) $fees->attendance_record_duplicate_fee_express,
            'copies' => 1,
            'label' => 'Attendance Record',
            'reason' => '',
            'generated' => Duplicate226Application::duplicateCount($enrollment, 'attendance_record'),
        ];
        if (!$recordOk) {
            $attendanceRecord['reason'] = 'No attendance record has been generated for this student yet — apply under Attendance first.';
        } elseif ($recordFee <= 0) {
            $attendanceRecord['reason'] = 'Attendance Record duplicate fee is not configured in the 22-26 Document Fee screen.';
        }

        return [
            'transcript' => $transcript,
            'marksheet' => $marksheet,
            'certificate' => $certificate,
            'lor' => $options['lor'],
            'moi' => $options['moi'],
            'migration' => $options['migration'],
            'consolidated' => $options['consolidated'],
            'provisional' => $options['provisional'],
            'character' => $options['character'],
            'bonafide' => $options['bonafide'],
            'transfer' => $options['transfer'],
            'course_completion' => $options['course_completion'],
            // 'attendance' (Attendance Certificate) is intentionally excluded from the
            // duplicate list — the duplicateable attendance document is the Attendance
            // Record (subject-wise, hours + auto %), returned below as attendance_record.
            'attendance_record' => $attendanceRecord,
        ];
    }

    /**
     * Approved semester marksheets of a 22-26 student (the copies a duplicate
     * marksheet is issued for).
     */
    public function approvedSemesterCopies(string $enrollmentNo)
    {
        return OldMarksheetSemester226::where('enrollment_no', $enrollmentNo)
            ->where('marksheet_status', 'approved')
            ->orderBy('id')
            ->get(['id', 'syllabus_year', 'semester_label']);
    }

    /**
     * Unique duplicate number for a document copy — same discipline as
     * OldDuplicateService::generateDuplicateNo: the numeric core is checked
     * against EVERY serial stored across all sections (serialTaken), and the
     * full number is checked against previously issued duplicate numbers.
     *
     *  - Transcript:   TR/{year of admission}/5 digits — its OWN unique number,
     *                  not a copy of the original transcript_no. The year comes
     *                  from the student's admission cues (year field first, then
     *                  old_session, then current year) via the same flow used for
     *                  the original transcript number.
     *  - Marksheet:    DM/{issue year}/6 random digits
     *  - Certificate:  CD/{issue year}/6 random digits
     *  - LOR:          LD/{issue year}/6 random digits
     *  - MOI:          MOD/{issue year}/6 random digits
     *  - Migration:    MDG/{issue year}/6 random digits
     *  - Consolidated: CMD/{issue year}/6 random digits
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

        if ($docType === Duplicate226Document::TYPE_TRANSCRIPT) {
            if ($enrollmentNo !== null && trim($enrollmentNo) !== '') {
                $studentYear = \App\Services\OldTranscriptService::duplicateTranscriptYear($enrollmentNo);
                $year = $studentYear;
            }

            do {
                $core = str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
                $no = 'TR/' . $year . '/' . $core;
            } while (
                Duplicate226Document::where('duplicate_no', $no)->exists()
                || OldDuplicateDocument::where('duplicate_no', $no)->exists()
                || \App\Services\UniqueDocumentNumberService::serialTaken($core)
            );

            return $no;
        }

        $prefix = match ($docType) {
            Duplicate226Document::TYPE_MARKSHEET => 'DM',
            Duplicate226Document::TYPE_CERTIFICATE => 'CD',
            Duplicate226Document::TYPE_LOR => 'LD',
            Duplicate226Document::TYPE_MOI => 'MOD',
            Duplicate226Document::TYPE_MIGRATION => 'MDG',
            Duplicate226Document::TYPE_CONSOLIDATED => 'CMD',
            Duplicate226Document::TYPE_PROVISIONAL => 'DPV',
            Duplicate226Document::TYPE_CHARACTER => 'DCH',
            Duplicate226Document::TYPE_BONAFIDE => 'DBN',
            Duplicate226Document::TYPE_TRANSFER => 'DTC',
            Duplicate226Document::TYPE_COURSE_COMPLETION => 'DCC',
            Duplicate226Document::TYPE_ATTENDANCE => 'DAT',
            default => 'DUP',
        };

        do {
            $digits = (string) rand(100000, 999999);
            $no = $prefix . '/' . $year . '/' . $digits;
        } while (
            Duplicate226Document::where('duplicate_no', $no)->exists()
            || OldDuplicateDocument::where('duplicate_no', $no)->exists()
            || \App\Services\UniqueDocumentNumberService::serialTaken($digits)
        );

        return $no;
    }

    /**
     * Re-check that every requested doc type in an application is still
     * eligible (used by the admin approve endpoint).
     */
    public function validateApplication(object $app): ?string
    {
        $student = (new Transcript226Service())->studentFor($app->enrollment_no);
        if (!$student) {
            return '22-26 student record not found for this enrollment.';
        }
        $options = $this->documentOptionsFor($student, (string) $app->course);
        $requestedTypes = $app->documents->pluck('doc_type')->unique()->values()->all();
        foreach ($requestedTypes as $type) {
            $opt = $options[$type] ?? null;
            if ($opt && !$opt['enabled']) {
                return ucfirst($type) . ' — ' . ($opt['reason'] ?: 'no longer eligible.');
            }
            // Per-copy validity: every stored source must still be approved.
            if ($type === Duplicate226Document::TYPE_MARKSHEET) {
                foreach ($app->documents->where('doc_type', 'marksheet') as $doc) {
                    $stillApproved = OldMarksheetSemester226::where('id', $doc->source_id)
                        ->where('marksheet_status', 'approved')
                        ->exists();
                    if (!$stillApproved) {
                        return 'Marksheet (' . ($doc->doc_label ?: 'Semester') . ') is no longer approved.';
                    }
                }
            }

            // Six certificate documents: the ORIGINAL cert must still be approved.
            if (Duplicate226Document::certKeyFor($type) !== null) {
                $certKey = Duplicate226Document::certKeyFor($type);
                foreach ($app->documents->where('doc_type', $type) as $doc) {
                    $stillApproved = \App\Models\Cert226::for($certKey)->newQuery()
                        ->where('id', $doc->source_id)
                        ->where('status', \App\Models\Cert226::STATUS_APPROVED)
                        ->exists();
                    if (!$stillApproved) {
                        return \App\Models\Cert226::cfg($certKey)['label'] . ' is no longer approved.';
                    }
                }
            }
        }

        return null;
    }

    /**
     * Data for the duplicate CERTIFICATE page — the same official design as
     * View226Certificate (admindashboard.226-institute-certificate), carrying
     * the duplicate's own serial (duplicate_no) + date of issue.
     */
    public function certificateData(string $enrollmentNo, Duplicate226Document $dupDoc): array
    {
        $svc = new Transcript226Service();
        $student = $svc->studentFor($enrollmentNo);
        if (!$student) {
            abort(404, 'Student not found.');
        }

        $sign = \App\Models\AddSign::orderByRaw("(COALESCE(prepared_by, '') <> '') + (COALESCE(checked_by, '') <> '') + (COALESCE(examination_controller, '') <> '') DESC")
            ->first() ?: \App\Models\AddSign::first();
        $marksheets = $student->marksheets226;
        $institute = $student->institute;

        $dupNo = (string) $dupDoc->duplicate_no;
        $issueDate = $dupDoc->date_of_issue
            ? $dupDoc->date_of_issue->format('d-m-Y')
            : '';

        // Certificate identity: the duplicate's own number replaces the
        // original serial; certificate no = the duplicate number itself.
        $serialNo = $dupNo;
        $certificateNo = $dupNo;

        // Duration + exam month/year — same sources as the original certificate.
        $duration = ClgSubject::matchedDuration($student->old_course, $student->old_duration ?? null)
            ?: \App\Models\ClgSkillDevelopment226::where('course', $student->old_course)
                ->whereNotNull('duration')->where('duration', '!=', '')->value('duration')
            ?: ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
                ->where('deleted', 0)
                ->whereNotNull('duration')->where('duration', '!=', '')
                ->value('duration')
            ?: '';
        $examMonthYear = '';
        $lastMarksheet = $marksheets->sortBy('syllabus_year')->last();
        $examDate = $lastMarksheet?->getRawOriginal('main_examheld')
            ?: $lastMarksheet?->getRawOriginal('exam_held_date')
            ?: ($lastMarksheet?->exam_held_date ?? '');
        if ($examDate) {
            try {
                $examMonthYear = \Carbon\Carbon::parse($examDate)->format('M,Y');
            } catch (\Throwable $e) {
                $examMonthYear = '';
            }
        }
        // Valid upto = issue date + course duration (same rule as the original).
        $validUpto = '';
        if ($issueDate && $duration) {
            try {
                $dt = \Carbon\Carbon::parse($issueDate);
                if (preg_match('/(\d+)\s*year/i', $duration, $m)) {
                    $validUpto = $dt->copy()->addYears((int) $m[1])->format('F Y');
                } elseif (preg_match('/(\d+)\s*month/i', $duration, $m)) {
                    $validUpto = $dt->copy()->addMonths((int) $m[1])->format('F Y');
                } else {
                    $validUpto = $dt->copy()->addYear()->format('F Y');
                }
            } catch (\Throwable $e) {
                $validUpto = '';
            }
        }

        // Barcode + QR of the duplicate number (inline base64, same mechanism
        // as the original certificate — html2canvas-safe).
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

        // Documents dated on/after the legacy cutover encode the public verify
        // link (the duplicate's own DP row); earlier ones keep the inline details.
        $nameParts = preg_split('/\s+/', trim((string) $student->old_name), 2);
        $qrText = app(\App\Services\DocumentAuthenticationService::class)->legacyQrUrl(
            $issueDate,
            '22_26',
            preg_replace('/-\d+$/', '', (string) $student->enrollment_no),
            'DP',
            $dupDoc->getTable(),
            (int) $dupDoc->getKey(),
            [
                'student_name' => trim(($nameParts[0] ?? '') . ' ' . ($nameParts[1] ?? '')),
                'course' => $student->old_course ?? '',
                'issue_date' => $issueDate,
            ],
            true
        ) ?: 'NAME: ' . trim(($nameParts[0] ?? '') . ' ' . ($nameParts[1] ?? ''))
            . ', ENROLLMENT NO: ' . preg_replace('/-\d+$/', '', (string) $student->enrollment_no)
            . ', COURSE NAME: ' . ($student->old_course ?? '');

        $qrImg = null;
        try {
            $qrOptions = new \chillerlan\QRCode\QROptions([
                'outputInterface' => \chillerlan\QRCode\Output\QRGdImagePNG::class,
                'outputBase64'    => false,
                'scale'           => 5,
            ]);
            $qrImg = base64_encode((new \chillerlan\QRCode\QRCode($qrOptions))->render($qrText));
        } catch (\Throwable $e) {
            $qrImg = null;
        }

        // Institute menu certificate design expects applicant_* shaped fields.
        $nameParts = preg_split('/\s+/', trim((string) $student->old_name), 2);
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? '';
        $student = (object) [
            'applicant_first_name'    => $firstName,
            'applicant_last_name'     => $lastName,
            'applicant_father_name'   => $student->old_fathername ?? '',
            'applicant_course'        => $student->old_course ?? '',
            'applicant_enrollment_no' => preg_replace('/-\d+$/', '', (string) $student->enrollment_no),
            'institute_name'          => $institute?->institute_name ?: ($student->old_centre ?? ''),
        ];

        return compact(
            'student', 'sign', 'serialNo', 'barcodeValue', 'certificateNo',
            'issueDate', 'validUpto', 'duration', 'examMonthYear',
            'barcodeImg', 'qrImg', 'qrText', 'dupDoc',
        );
    }

    /**
     * Data for the duplicate MARKSHEET page — the same official front design
     * as the approved original semester marksheet (View226SemesterMarksheet),
     * with the duplicate's own number as serial + barcode and its own issue date.
     */
    public function marksheetFrontData(int $semesterId, Duplicate226Document $dupDoc): array
    {
        $semSem = OldMarksheetSemester226::findOrFail($semesterId);
        $enrollmentNo = (string) $semSem->enrollment_no;

        $marks = \App\Models\OldMarksheetSubmit226::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $semSem->syllabus_year)
            ->get();

        // AddSign record that actually carries the marksheet signs — same rule
        // as the original approved marksheet view.
        $sign = \App\Models\AddSign::orderByRaw("(COALESCE(prepared_by, '') <> '') + (COALESCE(checked_by, '') <> '') + (COALESCE(examination_controller, '') <> '') DESC")
            ->first() ?: \App\Models\AddSign::first();

        $syllabusYear = $semSem->syllabus_year;
        $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)->first()
            ?: \App\Models\OldStudentfromNew226::where('enrollment_no', $enrollmentNo)->first();

        // Institute name — same resolution as the original view.
        $instituteName = '';
        if ($student) {
            $instituteName = (string) ($student->old_centre ?? '');
        }
        if ($instituteName === '') {
            $instituteName = (string) (\App\Models\AddInstitute::find($dupDoc->application->institute_id)?->institute_name ?? '');
        }

        $subjectCodes = [];
        if ($student && $student->old_course) {
            $subjectCodes = ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
                ->where('deleted', 0)
                ->pluck('subject_code', 'subject')
                ->toArray();
        }
        $marks = $marks->sortBy(function ($m) use ($subjectCodes) {
            return $subjectCodes[$m->subject_name] ?? $m->subject_name;
        }, SORT_NATURAL | SORT_FLAG_CASE)->values();

        // Serial + barcode: the duplicate's own unique number.
        $dupNo = (string) $dupDoc->duplicate_no;
        $serialNo = $dupNo;
        $barcodeNo = $dupNo;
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

        // Exam held date — same normalisation as the original view.
        $firstMark = $marks->first();
        $examHeld = '';
        $year = '';
        $rawExamHeld = $semSem->exam_held_date;
        if ($firstMark) {
            $rawExamHeld = $firstMark->getRawOriginal('main_examheld')
                ?: $firstMark->getRawOriginal('exam_held_date') ?: $rawExamHeld;
        }
        if ($rawExamHeld) {
            try {
                $examDate = \Carbon\Carbon::parse($rawExamHeld);
                $examHeld = $examDate->format('F, Y');
                $year = $examDate->format('Y');
            } catch (\Throwable $e) {
                $examHeld = $rawExamHeld;
            }
        }

        // Duplicate issue date replaces the original RESULT DECLARED date.
        $issueDate = $dupDoc->date_of_issue
            ? $dupDoc->date_of_issue->format('d-m-Y')
            : '';

        // Course duration from the 22-26 syllabus.
        $courseDuration = '';
        if ($student && $student->old_course) {
            $courseDuration = ClgSubject::forCourse($student->old_course, $student->old_duration ?? null)
                ->where('deleted', 0)
                ->whereNotNull('duration')
                ->where('duration', '!=', '')
                ->value('duration') ?: '';
        }

        // ── Semester summary — same cross-year logic as the original view. ──
        $yearTerms = OldMarksheetSemester226::where('enrollment_no', $enrollmentNo)
            ->distinct()
            ->orderBy('syllabus_year')
            ->pluck('syllabus_year')
            ->values()
            ->toArray();
        if (empty($yearTerms)) {
            $yearTerms = \App\Models\OldMarksheetSubmit226::where('enrollment_no', $enrollmentNo)
                ->distinct()
                ->orderBy('syllabus_year')
                ->pluck('syllabus_year')
                ->values()
                ->toArray();
        }
        if (!in_array($syllabusYear, $yearTerms, true)) {
            $yearTerms[] = $syllabusYear;
        }
        usort($yearTerms, function ($a, $b) {
            return (int) preg_replace('/\D/', '', (string) $a) <=> (int) preg_replace('/\D/', '', (string) $b);
        });

        $currentYearNum = (int) preg_replace('/\D/', '', (string) $syllabusYear);
        if ($currentYearNum < 1) {
            $currentYearNum = PHP_INT_MAX;
        }
        $yearData = [];
        foreach ($yearTerms as $term) {
            $num = (int) preg_replace('/\D/', '', (string) $term);
            if ($num > $currentYearNum) {
                continue;
            }
            $yearRows = \App\Models\OldMarksheetSubmit226::where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $term)
                ->get();
            $full = 0;
            $obtained = 0;
            foreach ($yearRows as $m) {
                $full += (int) ($m->theory_max_marks ?? 0) + (int) ($m->practical_max_marks ?? 0);
                $obtained += (int) ($m->theory_marks ?? 0) + (int) ($m->practical_marks ?? 0);
            }
            $yearData[] = [
                'label'    => trim((string) $term),
                'term'     => $term,
                'full'     => $full > 0 ? $full : null,
                'obtained' => $obtained > 0 ? $obtained : null,
            ];
        }

        $ordinalLabels = [
            1 => 'First Sem/Year',
            2 => 'Second Sem/Year',
            3 => 'Third Sem/Year',
            4 => 'Fourth Sem/Year',
            5 => 'Fifth Sem',
            6 => 'Sixth Sem',
        ];
        $yearDataByNum = [];
        foreach ($yearData as $yd) {
            $num = (int) preg_replace('/\D/', '', (string) ($yd['term'] ?? ''));
            if ($num >= 1 && $num <= 6) {
                $yearDataByNum[$num] = $yd;
            }
        }
        $yearColumns = [];
        foreach ($ordinalLabels as $num => $label) {
            $yearColumns[] = [
                'label'    => $label,
                'full'     => $yearDataByNum[$num]['full'] ?? null,
                'obtained' => $yearDataByNum[$num]['obtained'] ?? null,
            ];
        }

        $totalFull = 0;
        $totalObtained = 0;
        foreach ($yearData as $y) {
            $totalFull += (int) ($y['full'] ?? 0);
            $totalObtained += (int) ($y['obtained'] ?? 0);
        }

        // Footer stats — same rules as the original view.
        $semFull = 0;
        $semObtained = 0;
        foreach ($marks as $m) {
            $semFull += (int) ($m->theory_max_marks ?? 0) + (int) ($m->practical_max_marks ?? 0);
            $semObtained += (int) ($m->theory_marks ?? 0) + (int) ($m->practical_marks ?? 0);
        }
        $percentage = $semFull > 0 ? round(($semObtained / $semFull) * 100, 2) : 0;
        $result = $percentage >= 33 ? 'Pass' : 'Fail';
        if ($percentage >= 60) {
            $division = '1st Division';
        } elseif ($percentage >= 45) {
            $division = '2nd Division';
        } elseif ($percentage >= 33) {
            $division = '3rd Division';
        } else {
            $division = 'Fail';
        }
        if ($percentage >= 90) {
            $qualitativeValue = 'Outstanding';
        } elseif ($percentage >= 80) {
            $qualitativeValue = 'Excellent';
        } elseif ($percentage >= 70) {
            $qualitativeValue = 'Very Good';
        } elseif ($percentage >= 60) {
            $qualitativeValue = 'Good';
        } elseif ($percentage >= 50) {
            $qualitativeValue = 'Fair';
        } else {
            $qualitativeValue = 'Poor';
        }
        $overallGrade = 'N/A';
        $overallGradePoint = 'N/A';
        if ($totalFull > 0) {
            $pct = round(($totalObtained / $totalFull) * 100, 2);
            if ($pct >= 90) {
                $overallGrade = 'A+';
                $overallGradePoint = '10';
            } elseif ($pct >= 80) {
                $overallGrade = 'A';
                $overallGradePoint = '9';
            } elseif ($pct >= 70) {
                $overallGrade = 'B+';
                $overallGradePoint = '8';
            } elseif ($pct >= 60) {
                $overallGrade = 'B';
                $overallGradePoint = '7';
            } elseif ($pct >= 50) {
                $overallGrade = 'C';
                $overallGradePoint = '6';
            } else {
                $overallGrade = 'F';
                $overallGradePoint = '0';
            }
        }

        $studentName = strtoupper(trim((string) ($student->old_name ?? ''))) ?: '—';
        $fatherName = $student->old_fathername ?? '';
        $courseName = $student->old_course ?? ($firstMark->course_name ?? '');

        return compact(
            'marks', 'semSem', 'sign', 'syllabusYear', 'instituteName', 'student',
            'serialNo', 'barcodeNo', 'barcodeImg', 'subjectCodes',
            'examHeld', 'year', 'issueDate', 'courseDuration',
            'yearData', 'yearColumns', 'totalFull', 'totalObtained', 'percentage', 'result',
            'division', 'qualitativeValue', 'overallGrade', 'overallGradePoint',
            'studentName', 'fatherName', 'courseName', 'dupDoc',
        );
    }

    /**
     * Data for a six-certificate duplicate page — wraps the same shared
     * institute.226-cert-view design used for approved ORIGINAL certificates,
     * with the duplicate's own number + date of issue in place of the
     * original's (same discipline as certificateData / marksheetFrontData).
     */
    public function certDuplicateViewData(Duplicate226Document $dupDoc): array
    {
        $certKey = Duplicate226Document::certKeyFor($dupDoc->doc_type);
        $cfg = \App\Models\Cert226::cfg((string) $certKey);

        // The re-issued ORIGINAL (source of this duplicate copy).
        $cert = \App\Models\Cert226::for((string) $certKey)->newQuery()->findOrFail($dupDoc->source_id);

        $dupNo = (string) $dupDoc->duplicate_no;
        // A duplicate always prints ITS OWN date of issue — the one the admin
        // entered for the copy at approval, never the original's.
        $issueDate = $dupDoc->date_of_issue
            ? $dupDoc->date_of_issue->format('d-m-Y')
            : '';

        // Present the original with the duplicate's own identity stamped on it.
        $cert = clone $cert;
        $cert->certificate_no = $dupNo;
        $cert->issue_date = $dupDoc->date_of_issue ?: null;
        $cert->serial_no = $dupNo;

        return [
            'cert' => $cert,
            'docLabel' => $cfg['label'],
            'docKey' => (string) $certKey,
            'dupDoc' => $dupDoc,
            'issueDateOverride' => $issueDate,
        ];
    }
}
