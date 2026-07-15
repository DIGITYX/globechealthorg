<?php

namespace App\Services;

use App\Models\AddInstitute;
use App\Models\CreateCourse;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\MarksheetSubmit;
use App\Models\OldMarksheetSubmit;
use App\Models\OldStudentfromNew;
use App\Models\OldStudentfromInstituteNew;
use App\Models\PassoutDocumentAccessLog;
use App\Models\PassoutStudent;
use App\Models\StudentPersonalDetails;
use App\Models\OnlineApplication;
use Illuminate\Support\Facades\DB;

class PassoutService
{
    public function resolveStudent(string $enrollmentNo): array
    {
        $enrollmentNo = trim($enrollmentNo);

        $student = StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        if ($student) {
            return ['type' => 'admin_student', 'student' => $student, 'institute_id' => null, 'institute_name' => $student->institute_name];
        }

        $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        if ($student) {
            $institute = AddInstitute::where('institute_name', $student->institute_name)->first();
            return ['type' => 'institute_student', 'student' => $student, 'institute_id' => $institute ? $institute->id : null, 'institute_name' => $student->institute_name];
        }

        $student = OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first();
        if ($student) {
            return ['type' => 'old_admin', 'student' => $student, 'institute_id' => null, 'institute_name' => $student->old_centre];
        }

        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first();
        if ($student) {
            $institute = AddInstitute::where('institute_name', $student->old_centre)->first();
            return ['type' => 'old_institute', 'student' => $student, 'institute_id' => $institute ? $institute->id : null, 'institute_name' => $student->old_centre];
        }

        $student = OnlineApplication::where('online_applicant_enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            $student = OnlineApplication::where('online_applicant_applicstion_no', $enrollmentNo)->first();
        }
        if ($student) {
            $institute = AddInstitute::where('institute_name', $student->applicant_institute)->first();
            return ['type' => 'online', 'student' => $student, 'institute_id' => $institute ? $institute->id : null, 'institute_name' => $student->applicant_institute];
        }

        return ['type' => null, 'student' => null, 'institute_id' => null, 'institute_name' => null];
    }

    public function checkEligibility(string $enrollmentNo): array
    {
        $enrollmentNo = trim($enrollmentNo);
        $resolved = $this->resolveStudent($enrollmentNo);
        $student = $resolved['student'];
        $type = $resolved['type'];
        $instituteId = $resolved['institute_id'];
        $instituteName = $resolved['institute_name'];
        $reasons = [];
        $eligible = true;

        if (!$type || !$student) {
            return [
                'eligible' => false,
                'student' => null,
                'student_type' => null,
                'institute_id' => null,
                'institute_name' => null,
                'course_name' => null,
                'course_duration_years' => 0,
                'marksheet_years_entered' => 0,
                'marksheet_summary' => [],
                'all_years_pass' => false,
                'already_passout' => false,
                'passout_status' => null,
                'result_preview' => null,
                'reasons_blocked' => ['Enrollment number not found in any student record.'],
            ];
        }

        $studentInfo = $this->extractStudentInfo($student, $type);
        $existing = PassoutStudent::where('enrollment_no', $enrollmentNo)->first();
        $alreadyPassout = false;
        $passoutStatus = null;

        if ($existing) {
            $alreadyPassout = true;
            $passoutStatus = $existing->status;
            if (in_array($existing->status, ['pending', 'approved'])) {
                $eligible = false;
                $reasons[] = "Student already has a passout record with status '{$existing->status}'.";
            }
        }

        if (empty($studentInfo['course_name'])) {
            $eligible = false;
            $reasons[] = 'Student has no course assigned.';
        }

        $courseDuration = $this->getCourseDuration($studentInfo['course_name']);
        $marksheetData = $this->getMarksheetRows($enrollmentNo, $type);
        $distinctYears = $marksheetData->pluck('syllabus_year')->unique()->count();

        $yearSummary = [];
        foreach ($marksheetData->groupBy('syllabus_year') as $year => $rows) {
            $yearPass = $rows->every(fn($r) => strtolower($r->result ?? '') === 'pass');
            $yearSummary[] = [
                'year' => $year,
                'subjects' => $rows->count(),
                'all_pass' => $yearPass,
            ];
        }

        if ($courseDuration > 0 && $distinctYears < $courseDuration) {
            $eligible = false;
            $reasons[] = "Marksheet incomplete: {$distinctYears}/{$courseDuration} years entered. Required: {$courseDuration} years.";
        } elseif ($courseDuration === 0) {
            $reasons[] = "Course duration unknown — cannot verify year completeness. Found {$distinctYears} year(s) of marks.";
        }

        if (env('PASSOUT_REQUIRE_ALL_PASS', true)) {
            $allPass = $marksheetData->every(fn($r) => strtolower($r->result ?? '') === 'pass');
            if (!$allPass) {
                $eligible = false;
                $reasons[] = 'Not all subjects have "Pass" result. Passout requires all subjects passed.';
            }
        }

        $resultCalc = $this->calculateResult($marksheetData->toArray());

        return [
            'eligible' => $eligible,
            'student' => $studentInfo,
            'student_type' => $type,
            'institute_id' => $instituteId,
            'institute_name' => $instituteName,
            'course_name' => $studentInfo['course_name'],
            'course_duration_years' => $courseDuration,
            'marksheet_years_entered' => $distinctYears,
            'marksheet_summary' => $yearSummary,
            'all_years_pass' => $marksheetData->every(fn($r) => strtolower($r->result ?? '') === 'pass'),
            'already_passout' => $alreadyPassout,
            'passout_status' => $passoutStatus,
            'result_preview' => $resultCalc,
            'reasons_blocked' => $reasons,
        ];
    }

    public function submitRequest(string $enrollmentNo, int $instituteId, int $requestedById): PassoutStudent
    {
        $enrollmentNo = trim($enrollmentNo);
        $eligibility = $this->checkEligibility($enrollmentNo);

        if (!$eligibility['eligible'] && !empty($eligibility['passout_status']) && $eligibility['passout_status'] !== 'rejected') {
            throw new \Exception('Student is not eligible for passout: ' . implode(' ', $eligibility['reasons_blocked']));
        }

        if (!in_array($eligibility['student_type'], ['institute_student', 'old_institute', 'online'])) {
            throw new \Exception('This student type cannot be submitted by an institute.');
        }

        if ($eligibility['institute_id'] !== $instituteId) {
            throw new \Exception('This student does not belong to your institute.');
        }

        return DB::transaction(function () use ($enrollmentNo, $instituteId, $requestedById, $eligibility) {
            $existing = PassoutStudent::where('enrollment_no', $enrollmentNo)->first();
            if ($existing) {
                if ($existing->status === 'pending') {
                    throw new \Exception('A pending passout request already exists for this student.');
                }
                if ($existing->status === 'approved') {
                    throw new \Exception('This student is already approved for passout.');
                }
                if ($existing->status === 'rejected') {
                    $existing->delete();
                }
            }

            $docPrefix = strtoupper(substr(uniqid(), -6));

            return PassoutStudent::create([
                'enrollment_no' => $enrollmentNo,
                'student_name' => $eligibility['student']['name'],
                'father_name' => $eligibility['student']['father_name'],
                'course_name' => $eligibility['course_name'],
                'institute_name' => $eligibility['institute_name'],
                'institute_id' => $eligibility['institute_id'],
                'student_type' => $eligibility['student_type'],
                'status' => 'pending',
                'requested_by' => 'institute',
                'requested_by_id' => $requestedById,
                'consolidated_marksheet_no' => 'CM-' . $docPrefix,
                'migration_no' => 'MIG-' . $docPrefix,
                'transcript_no' => 'TRANS-' . $docPrefix,
            ]);
        });
    }

    public function adminDirectPassout(string $enrollmentNo, int $adminId): PassoutStudent
    {
        $enrollmentNo = trim($enrollmentNo);
        $eligibility = $this->checkEligibility($enrollmentNo);

        if (!$eligibility['eligible']) {
            throw new \Exception('Student is not eligible: ' . implode('; ', $eligibility['reasons_blocked']));
        }

        return DB::transaction(function () use ($enrollmentNo, $adminId, $eligibility) {
            $existing = PassoutStudent::where('enrollment_no', $enrollmentNo)->first();
            if ($existing && $existing->status === 'approved') {
                throw new \Exception('This student is already approved for passout.');
            }
            if ($existing) {
                $existing->delete();
            }

            $resultCalc = $eligibility['result_preview'];
            $docPrefix = strtoupper(substr(uniqid(), -6));

            return PassoutStudent::create([
                'enrollment_no' => $enrollmentNo,
                'student_name' => $eligibility['student']['name'],
                'father_name' => $eligibility['student']['father_name'],
                'course_name' => $eligibility['course_name'],
                'institute_name' => $eligibility['institute_name'],
                'institute_id' => $eligibility['institute_id'],
                'student_type' => $eligibility['student_type'],
                'status' => 'approved',
                'requested_by' => 'admin',
                'requested_by_id' => $adminId,
                'approved_by' => $adminId,
                'approved_at' => now(),
                'total_marks' => $resultCalc['total_marks'],
                'obtained_marks' => $resultCalc['obtained_marks'],
                'percentage' => $resultCalc['percentage'],
                'division' => $resultCalc['division'],
                'result' => $resultCalc['result'],
                'passout_year' => date('Y'),
                'passout_date' => now(),
                'consolidated_marksheet_no' => 'CM-' . $docPrefix,
                'migration_no' => 'MIG-' . $docPrefix,
                'transcript_no' => 'TRANS-' . $docPrefix,
                'certificate_no' => 'CERT-' . $docPrefix,
            ]);
        });
    }

    public function approvePassout(int $passoutId, int $adminId): PassoutStudent
    {
        return DB::transaction(function () use ($passoutId, $adminId) {
            $passout = PassoutStudent::where('id', $passoutId)->lockForUpdate()->first();
            if (!$passout) {
                throw new \Exception('Passout record not found.');
            }
            if ($passout->status !== 'pending') {
                throw new \Exception('This request has already been processed. Current status: ' . $passout->status);
            }

            $marksheetData = $this->getMarksheetRows($passout->enrollment_no, $passout->student_type);
            $resultCalc = $this->calculateResult($marksheetData->toArray());

            $passout->status = 'approved';
            $passout->approved_by = $adminId;
            $passout->approved_at = now();
            $passout->total_marks = $resultCalc['total_marks'];
            $passout->obtained_marks = $resultCalc['obtained_marks'];
            $passout->percentage = $resultCalc['percentage'];
            $passout->division = $resultCalc['division'];
            $passout->result = $resultCalc['result'];
            $passout->passout_year = date('Y');
            $passout->passout_date = now();
            $passout->save();

            match ($passout->student_type) {
                'admin_student' => $this->syncStudentStatus($passout->enrollment_no, 'approved', 'StudentPersonalDetails', 'applicant_enrollment_no'),
                'institute_student' => $this->syncStudentStatus($passout->enrollment_no, 'approved', 'InstituteStudentPersonalDetails', 'applicant_enrollment_no'),
                'online' => $this->syncStudentStatus($passout->enrollment_no, 'approved', 'OnlineApplication', 'online_applicant_enrollment_no'),
                'old_admin' => $this->syncStudentStatus($passout->enrollment_no, 'approved', 'OldStudentfromNew', 'enrollment_no'),
                'old_institute' => $this->syncStudentStatus($passout->enrollment_no, 'approved', 'OldStudentfromInstituteNew', 'enrollment_no'),
                default => null,
            };

            return $passout;
        });
    }

    public function rejectPassout(int $passoutId, int $adminId, string $reason): PassoutStudent
    {
        return DB::transaction(function () use ($passoutId, $adminId, $reason) {
            $passout = PassoutStudent::where('id', $passoutId)->lockForUpdate()->first();
            if (!$passout) {
                throw new \Exception('Passout record not found.');
            }
            if ($passout->status !== 'pending') {
                throw new \Exception('This request has already been processed.');
            }

            $passout->status = 'rejected';
            $passout->rejected_reason = $reason;
            $passout->rejected_at = now();
            $passout->save();

            match ($passout->student_type) {
                'admin_student' => $this->syncStudentStatus($passout->enrollment_no, 'rejected', 'StudentPersonalDetails', 'applicant_enrollment_no'),
                'institute_student' => $this->syncStudentStatus($passout->enrollment_no, 'rejected', 'InstituteStudentPersonalDetails', 'applicant_enrollment_no'),
                'online' => $this->syncStudentStatus($passout->enrollment_no, 'rejected', 'OnlineApplication', 'online_applicant_enrollment_no'),
                'old_admin' => $this->syncStudentStatus($passout->enrollment_no, 'rejected', 'OldStudentfromNew', 'enrollment_no'),
                'old_institute' => $this->syncStudentStatus($passout->enrollment_no, 'rejected', 'OldStudentfromInstituteNew', 'enrollment_no'),
                default => null,
            };

            return $passout;
        });
    }

    private function syncStudentStatus(string $enrollmentNo, string $status, string $modelClass, string $column): void
    {
        $fullClass = '\\App\\Models\\' . $modelClass;
        $updated = $fullClass::where($column, $enrollmentNo)->update(['passout_status' => $status]);
        if ($updated === 0) {
            \Log::warning("Passout {$status} for {$enrollmentNo} but no matching record found in {$modelClass} to sync passout_status.");
        }
    }

    public function getConsolidatedMarksheet(string $enrollmentNo): array
    {
        $passout = PassoutStudent::where('enrollment_no', $enrollmentNo)
            ->where('status', 'approved')
            ->first();
        if (!$passout) {
            throw new \Exception('No approved passout record found.');
        }

        $marksheetData = $this->getMarksheetRows($enrollmentNo, $passout->student_type);
        $groupedByYear = $marksheetData->groupBy('syllabus_year');

        return [
            'passout' => $passout,
            'grouped_by_year' => $groupedByYear,
            'total_marks' => $passout->total_marks,
            'obtained_marks' => $passout->obtained_marks,
            'percentage' => $passout->percentage,
            'division' => $passout->division,
            'result' => $passout->result,
        ];
    }

    public function calculateResult(array $marksheetData): array
    {
        $totalMax = 0;
        $totalObtained = 0;

        foreach ($marksheetData as $row) {
            $max = (float) ($row['total_marks'] ?? 0);
            $obtained = (float) (($row['theory_marks'] ?? 0) + ($row['practical_marks'] ?? 0));
            $totalMax += $max;
            $totalObtained += $obtained;
        }

        $percentage = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 2) : 0;

        if ($percentage >= 60) {
            $division = 'First Division';
        } elseif ($percentage >= 45) {
            $division = 'Second Division';
        } elseif ($percentage >= 33) {
            $division = 'Third Division';
        } else {
            $division = 'Fail';
        }

        $result = $percentage >= 33 ? 'Pass' : 'Fail';

        return [
            'total_marks' => $totalMax,
            'obtained_marks' => $totalObtained,
            'percentage' => $percentage,
            'division' => $division,
            'result' => $result,
        ];
    }

    public function logDocumentAccess(string $enrollmentNo, string $documentType, string $accessedByType, int $accessedById, string $ipAddress = null): void
    {
        PassoutDocumentAccessLog::create([
            'enrollment_no' => $enrollmentNo,
            'document_type' => $documentType,
            'accessed_by_type' => $accessedByType,
            'accessed_by_id' => $accessedById,
            'ip_address' => $ipAddress ?? request()->ip(),
            'accessed_at' => now(),
        ]);
    }

    private function extractStudentInfo($student, string $type): array
    {
        $map = [
            'admin_student' => [
                'name' => ($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? ''),
                'father_name' => $student->applicant_father_name ?? '',
                'course_name' => $student->applicant_course ?? '',
                'institute_name' => $student->institute_name ?? '',
            ],
            'institute_student' => [
                'name' => ($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? ''),
                'father_name' => $student->applicant_father_name ?? '',
                'course_name' => $student->applicant_course ?? '',
                'institute_name' => $student->institute_name ?? '',
            ],
            'old_admin' => [
                'name' => $student->old_name ?? '',
                'father_name' => $student->old_fathername ?? '',
                'course_name' => $student->old_course ?? '',
                'institute_name' => $student->old_centre ?? '',
            ],
            'old_institute' => [
                'name' => $student->old_name ?? '',
                'father_name' => $student->old_fathername ?? '',
                'course_name' => $student->old_course ?? '',
                'institute_name' => $student->old_centre ?? '',
            ],
            'online' => [
                'name' => $student->online_applicant_name ?? '',
                'father_name' => $student->online_applicant_father_name ?? '',
                'course_name' => $student->online_applicant_chcourse ?? '',
                'institute_name' => $student->applicant_institute ?? '',
            ],
        ];

        return $map[$type] ?? ['name' => '', 'father_name' => '', 'course_name' => '', 'institute_name' => ''];
    }

    private function getMarksheetRows(string $enrollmentNo, string $studentType)
    {
        if (in_array($studentType, ['admin_student', 'institute_student', 'online'])) {
            return MarksheetSubmit::where('enrollment_no', $enrollmentNo)->get();
        }
        return OldMarksheetSubmit::where('enrollment_no', $enrollmentNo)->get();
    }

    private function getCourseDuration(string $courseName): int
    {
        $course = CreateCourse::where('academic_course_name', $courseName)->first();
        if (!$course || !$course->choose_duration) {
            return 0;
        }

        $duration = $course->choose_duration;
        if (preg_match('/(\d+)/', $duration, $m)) {
            return (int) $m[1];
        }
        return 0;
    }
}
