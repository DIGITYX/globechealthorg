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
        if (request()->attributes->get('portal_locked')) {
            // Portal not active: the dashboard opens with only the activation page inside it.
            return view('studentportal.locked', compact('profile'));
        }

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
     * "At a glance" block on the portal Dashboard (loaded after the page opens):
     * attendance, learning, result, online exams, next class, fees and doubts.
     * Each part is read on its own; one that fails is left out, never the whole block.
     */
    public function overview(\App\Services\OnlineExamService $exams, \App\Services\ExamModeService $students, \App\Services\FeeService $fees)
    {
        $source = (string) session('student_type');
        $enr = (string) session('student_enrollment');
        if (!session('student_login') || $source === '' || $enr === '') {
            return response('', 401);
        }
        $safe = function (callable $f) {
            try {
                return $f();
            } catch (\Throwable $e) {
                report($e);

                return null;
            }
        };
        $tz = 'Asia/Kolkata';

        $report = $safe(fn () => \App\Support\PerformanceService::forStudent($source, $enr));

        $exam = $safe(function () use ($exams) {
            $student = $exams->student();
            if (!$student) {
                return null;
            }
            $list = collect($exams->examsFor($student));
            $todo = $list->filter(fn ($e) => $e->window !== 'closed' && (!$e->attempt || $e->attempt->status === 'in_progress'));

            return ['open' => $todo->where('window', 'open')->count(), 'soon' => $todo->where('window', 'not_yet')->sortBy('start_at')->first(), 'total' => $list->count()];
        });

        $class = $safe(function () use ($students, $source, $enr, $tz) {
            $p = $students->profile($source, $enr);
            if (!$p) {
                return null;
            }
            $now = now('UTC');

            return StudentClassController::mine(['source' => $source, 'enrollment_no' => $enr] + $p)->get()
                ->filter(fn ($c) => $c->status !== 'cancelled' && \Illuminate\Support\Carbon::parse($c->starts_at, 'UTC')->addMinutes($c->duration_min)->gt($now))
                ->sortBy('starts_at')->first();
        });

        $fee = $safe(function () use ($fees, $source, $enr) {
            $a = \Illuminate\Support\Facades\DB::table('erp_fee_accounts')->where('student_source', $source)->where('enrollment_no', $enr)->first();

            return $a ? $fees->summary($a) : null;
        });

        $doubts = $safe(fn () => \Illuminate\Support\Facades\DB::table('doubts')->where('student_source', $source)->where('enrollment_no', $enr)
            ->selectRaw("SUM(status = 'open') AS waiting, SUM(status = 'answered') AS answered, COUNT(*) AS total")->first());

        return view('studentportal._overview', compact('report', 'exam', 'class', 'fee', 'doubts', 'tz'));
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

    /**
     * The signed-in student's official ID card, in the same design the office
     * and the study centre issue (Print / Save Image on the page).
     *   institute         → new-student card (centre students)
     *   admin, online     → the same new-student card, built from their own table
     *   226_institute/226_admin → the 22-26 card
     * Old (pre-2022) students have no card in the new design; the portal tab
     * shows their record card instead.
     * ?embed=1 hides the buttons (portal preview); ?download=1 saves the PNG on load.
     */
    public function idCard()
    {
        $profile = $this->authenticate();
        if ($profile instanceof \Illuminate\Http\RedirectResponse) return $profile;

        $enr = $profile->enrollment_no;
        $type = $profile->student_type;
        $admin = app(AdminController::class);

        return match ($type) {
            'institute' => $admin->GenerateIdCard($enr),
            '226_institute', '226_admin' => $admin->Generate226StudentIdCard($enr),
            'admin', 'online' => $this->newDesignCard($enr, $type),
            default => redirect()->route('student-portal')->with('failed', 'The ID card in the new design is not available for your batch. Please contact the office.'),
        };
    }

    /** Which card design the portal shows: landscape (new), portrait (22-26) or null (none). */
    public static function idCardLayout(string $type): ?string
    {
        return match ($type) {
            'institute', 'admin', 'online' => 'landscape',
            '226_institute', '226_admin' => 'portrait',
            default => null,
        };
    }

    /** New-design card for head-office and online-admission students (same view as centre students). */
    private function newDesignCard(string $enr, string $type)
    {
        $record = StudentPortalProfile::findStudentRecord($enr, $type);
        abort_unless($record, 404);
        if ($type === 'online') {
            // Same field names as the other new-student tables, so the one card view fits.
            $student = new \Illuminate\Support\Fluent([
                'applicant_enrollment_no' => $record->online_applicant_enrollment_no,
                'applicant_first_name' => $record->online_applicant_name,
                'applicant_last_name' => '',
                'applicant_father_name' => $record->online_applicant_father_name,
                'applicant_dob' => $record->online_applicant_dob,
                'applicant_profile' => $record->online_applicant_profile,
                'applicant_course' => $record->online_applicant_chcourse,
                'applicant_course_session' => $record->online_applicant_csession,
                'applicant_course_year' => $record->online_applicant_cyear,
                'applicant_course_month' => $record->online_applicant_chmonths,
                'applicant_blood_grp' => $record->online_applicant_blood_grp ?? null,
                'institute_name' => $record->applicant_institute ?: 'Online',
                'created_at' => $record->created_at,
            ]);
        } else {
            $student = $record;
        }

        $instituteName = $student->institute_name ?: 'Head Office';
        $institute = \App\Models\AddInstitute::where('institute_name', $instituteName)->first();
        $sign = AddSign::first();
        $dates = \App\Services\IdCardService::cardDates($student);

        $docs = app(\App\Services\StudentDocumentService::class);
        $document = $docs->issueIdCard($enr, $type);
        $docs->freezeSigns($document);
        $signs = $docs->signPaths($document);

        return view('idcard.student-id-card', [
            'student' => $student,
            'institute_name' => $instituteName,
            'institute_logo' => $institute->institute_logo ?? null,
            'institute_address' => $institute->institute_address ?? '',
            'institute_code' => $institute->institute_code ?? '',
            'theme' => ['primary' => '#7A0C12', 'secondary' => '#F4B400', 'primary_light' => '#A3151E'],
            'director_signature' => $signs['director_academics'] ?? ($sign->director_academics ?? null),
            'official_stamp' => $signs['stamp_pic'] ?? ($sign->stamp_pic ?? null),
            'batch' => '',
            'year' => $student->applicant_course_year ?? '—',
            'session' => $student->applicant_course_session ?? '—',
            'validity_from' => $student->applicant_course_session ?? 'Issue Date',
            'issued_on' => $dates['issued_on'],
            'validity_to' => $dates['valid_to'] ?? 'Ongoing',
            'blood_group' => $student->applicant_blood_grp ?? '—',
            'course_code' => $student->applicant_course ?? '—',
            'id_card_qr' => $docs->qrImagePng($document),
        ]);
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
        // marksheet_submits has no subject_code column: order by it only where it exists.
        $order = fn ($q) => \Illuminate\Support\Facades\Schema::hasColumn($q->getModel()->getTable(), 'subject_code') ? $q->orderBy('subject_code') : $q->orderBy('id');

        return match ($profile->student_type) {
            'admin', 'institute', 'online' => $order(MarksheetSubmit::where('enrollment_no', $profile->enrollment_no)
                ->where('syllabus_year', $syllabusYear))
                ->get(),
            'old_institute', 'old_admin' => $order(OldMarksheetSubmit::where('enrollment_no', $profile->enrollment_no)
                ->where('syllabus_year', $syllabusYear))
                ->get(),
            '226_institute', '226_admin' => $order(OldMarksheetSubmit226::where('enrollment_no', $profile->enrollment_no)
                ->where('syllabus_year', $syllabusYear))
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

    /**
     * The full syllabus of the student's course, grouped by year / semester.
     * Each subject: subject, code, theory_hours, practical_hours, total_hours, topic (HTML: outcomes, unit-wise topics, practicals, reading).
     * New batches read the `syllabus` table; 22-26 the `clg_subject` table; Old the `clg_subject_old` table.
     * A course missing from its own table falls back to the other one.
     */
    private function getSubjects($profile)
    {
        $course = (string) $profile->course;
        $fromSyllabus = fn () => \App\Models\Syllabus::where('course', $course)->orderBy('id')->get()->map(fn ($r) => (object) [
            'term' => $r->semester ?: ($r->year ?: 'Subjects'), 'subject' => $r->subject_name, 'code' => $r->subject_code,
            'theory_hours' => $r->theory_max_hours ?: null, 'practical_hours' => $r->practical_max_hours ?: null,
            'total_hours' => ((int) $r->theory_max_hours + (int) $r->practical_max_hours) ?: null, 'topic' => (string) $r->topic,
        ]);
        $fromClg = function (string $model) use ($course) {
            return $model::where('courseName', $course)->where('deleted', 0)
                ->orderByRaw('FIELD(term, "First Year", "Second Year", "Third Year", "1st Year", "2nd Year", "3rd Year", "First Semester", "Second Semester", "Third Semester", "Fourth Semester", "Fifth Semester", "Sixth Semester")')
                ->orderBy('id')->get()->map(fn ($r) => (object) [
                    'term' => $r->term ?: 'Subjects', 'subject' => $r->subject, 'code' => $r->subject_code,
                    'theory_hours' => $r->theory_maximum_hours ?: null, 'practical_hours' => $r->practical_maximum_hours ?: null,
                    'total_hours' => ((int) $r->theory_maximum_hours + (int) $r->practical_maximum_hours) ?: null, 'topic' => (string) $r->topic,
                ]);
        };
        $rows = match ($profile->student_type) {
            'old_institute', 'old_admin' => $fromClg(ClgSubjectOld::class),
            '226_institute', '226_admin' => $fromClg(ClgSubject::class),
            default => $fromSyllabus(),
        };
        if ($rows->isEmpty()) {
            $rows = $fromSyllabus();
        }
        if ($rows->isEmpty()) {
            $rows = $fromClg(ClgSubject::class);
        }

        return $rows->groupBy('term');
    }

    /** Syllabus HTML as stored by the office, limited to plain formatting tags. */
    public static function syllabusHtml(?string $html): string
    {
        $clean = strip_tags((string) $html, '<h2><h3><h4><h5><h6><p><ul><ol><li><strong><b><em><i><br><table><thead><tbody><tr><th><td>');

        return preg_replace('/<(\w+)\s[^>]*>/', '<$1>', $clean);   // drop every attribute (no inline handlers or styles)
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
