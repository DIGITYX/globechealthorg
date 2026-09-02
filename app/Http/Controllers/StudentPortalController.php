<?php

namespace App\Http\Controllers;

use App\Models\StudentPortalProfile;
use App\Models\OldMarksheetSemester;
use App\Models\OldMarksheetSubmit;
use App\Models\OldMarksheetSemester226;
use App\Models\OldMarksheetSubmit226;
use App\Models\MarksheetSemester;
use App\Models\MarksheetSubmit;
use App\Models\ClgSubject;
use App\Models\ClgSubjectOld;
use App\Models\ClgSubject226;
use App\Models\AddSign;
use Illuminate\Http\Request;

class StudentPortalController extends Controller
{
    /**
     * Ensure the student is logged in and return the portal profile.
     */
    private function authenticate()
    {
        if (!session('student_login')) {
            return redirect()->route('Studentlogin')->with('failed', 'Please login first.');
        }

        $enrollment = session('student_enrollment');
        $studentType = session('student_type');

        return StudentPortalProfile::syncFromStudent($enrollment, $studentType);
    }

    /**
     * Single page — all tabs (institute-panel style).
     */
    public function index()
    {
        $profile = $this->authenticate();
        if ($profile instanceof \Illuminate\Http\RedirectResponse) return $profile;

        $semesters = $this->getSemesters($profile);
        $semestersWithMarks = $this->getSemestersWithMarks($profile);
        $subjects = $this->getSubjects($profile);
        $duration = $this->getCourseDuration($profile);
        $subjectCodes = $this->getSubjectCodes($profile);
        $sign = AddSign::first();
        $student = StudentPortalProfile::findStudentRecord($profile->enrollment_no, $profile->student_type);

        // Fee data
        $payment = null;
        $offlinePayment = null;
        if ($profile->student_type === 'online') {
            $payment = \App\Models\StudentOnlinePayment::where(
                'student_enrollment_no_three', $profile->enrollment_no
            )->first();
        }
        $offlinePayment = \App\Models\StudentOfflinePayment::where(
            'student_enrollment_no_four', $profile->enrollment_no
        )->first();

        return view('studentportal.dashboard', compact(
            'profile', 'semesters', 'semestersWithMarks', 'subjects',
            'duration', 'subjectCodes', 'sign', 'student', 'payment', 'offlinePayment'
        ));
    }

    /**
     * Update profile.
     */
    public function updateProfile(Request $request)
    {
        $profile = $this->authenticate();
        if ($profile instanceof \Illuminate\Http\RedirectResponse) return $profile;

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|digits:10',
            'dob' => 'required|date',
            'address' => 'nullable|string|max:500',
        ]);

        $profile->update($validated);
        $this->updateSourceTable($profile, $validated);

        return redirect()->route('student-portal')->with('success', 'Profile updated successfully!');
    }

    // ═══════════════════════════════════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════════════════════════════════
    private function getSemesters($profile)
    {
        return match ($profile->student_type) {
            'admin', 'institute', 'online' => MarksheetSemester::where('enrollment_no', $profile->enrollment_no)
                ->orderBy('syllabus_year')->get(),
            'old_institute', 'old_admin' => OldMarksheetSemester::where('enrollment_no', $profile->enrollment_no)
                ->orderBy('syllabus_year')->get(),
            '226_institute', '226_admin' => OldMarksheetSemester226::where('enrollment_no', $profile->enrollment_no)
                ->orderBy('syllabus_year')->get(),
            default => collect(),
        };
    }

    private function getSemestersWithMarks($profile)
    {
        $semesters = $this->getSemesters($profile);
        return $semesters->map(function ($sem) use ($profile) {
            $sem->marks = $this->getMarksForYear($profile, $sem->syllabus_year);
            return $sem;
        });
    }

    private function getMarksForYear($profile, $syllabusYear)
    {
        return match ($profile->student_type) {
            'admin', 'institute', 'online' => MarksheetSubmit::where('enrollment_no', $profile->enrollment_no)
                ->where('syllabus_year', $syllabusYear)
                ->orderBy('subject_code')
                ->get(),
            'old_institute', 'old_admin' => OldMarksheetSubmit::where('enrollment_no', $profile->enrollment_no)
                ->where('syllabus_year', $syllabusYear)
                ->orderBy('subject_code')
                ->get(),
            '226_institute', '226_admin' => OldMarksheetSubmit226::where('enrollment_no', $profile->enrollment_no)
                ->where('syllabus_year', $syllabusYear)
                ->orderBy('subject_code')
                ->get(),
            default => collect(),
        };
    }

    private function getSubjectCodes($profile)
    {
        $subjectModel = match ($profile->student_type) {
            'old_institute', 'old_admin' => ClgSubjectOld::class,
            default => ClgSubject::class,
        };

        return $subjectModel::whereNotNull('subject_code')
            ->where('subject_code', '!=', '')
            ->pluck('subject_code', 'subject')
            ->toArray();
    }

    private function getSubjects($profile)
    {
        $subjectModel = match ($profile->student_type) {
            'old_institute', 'old_admin' => ClgSubjectOld::class,
            default => ClgSubject::class,
        };

        return $subjectModel::where('courseName', $profile->course)
            ->where('deleted', 0)
            ->orderByRaw('FIELD(term, "First Year", "Second Year", "Third Year", "First Semester", "Second Semester", "Third Semester", "Fourth Semester", "Fifth Semester", "Sixth Semester")')
            ->orderBy('id')
            ->get()
            ->groupBy('term');
    }

    private function getCourseDuration($profile)
    {
        $subjectModel = match ($profile->student_type) {
            'old_institute', 'old_admin' => ClgSubjectOld::class,
            default => ClgSubject::class,
        };

        return $subjectModel::where('courseName', $profile->course)
            ->where('deleted', 0)
            ->whereNotNull('duration')
            ->where('duration', '!=', '')
            ->value('duration') ?? '';
    }

    private function updateSourceTable($profile, $data)
    {
        $student = StudentPortalProfile::findStudentRecord($profile->enrollment_no, $profile->student_type);
        if (!$student) return;

        match ($profile->student_type) {
            'admin', 'institute' => $student->update([
                'applicant_first_name' => explode(' ', $data['full_name'], 2)[0] ?? '',
                'applicant_last_name' => explode(' ', $data['full_name'], 2)[1] ?? '',
                'applicant_email_id' => $data['email'],
                'applicant_mobile_no' => $data['mobile'],
                'applicant_dob' => $data['dob'],
                'applicant_father_name' => $data['father_name'] ?? $student->applicant_father_name,
            ]),
            'online' => $student->update([
                'online_applicant_name' => $data['full_name'],
                'online_applicant_email_id' => $data['email'],
                'online_applicant_mobile_no' => $data['mobile'],
                'online_applicant_dob' => $data['dob'],
            ]),
            default => $student->update([
                'old_name' => $data['full_name'],
                'old_email' => $data['email'],
                'old_mobile_number' => $data['mobile'],
                'old_dob' => $data['dob'],
                'old_fathername' => $data['father_name'] ?? $student->old_fathername,
            ]),
        };
    }
}
