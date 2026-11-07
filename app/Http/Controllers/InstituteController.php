<?php

namespace App\Http\Controllers;

use App\Models\AcademicSession;
use App\Models\AddInstitute;
use App\Models\AddSign;
use App\Models\InstituteAffiliation;
use App\Models\CreateCourse;
use App\Models\CreateDepartment;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\MarksheetSubmit;
use App\Models\OldMarksheetSemester;
use App\Models\OldMarksheetSubmit;
use App\Models\OldMarksheetSemester226;
use App\Models\OldMarksheetSubmit226;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromInstituteNew226;
use App\Models\ClgSubjectOld;
use App\Models\ClgSubject;
use App\Models\ClgDepartment226;
use App\Models\ClgSkillDevelopment226;
use App\Models\ClgSession226;
use App\Models\ClgSkillDevelopment;
use App\Models\ClgDepartmentOld;
use App\Models\ClgSessionOld;
use App\Models\ClgBatchScheduleOld;
use App\Models\ClgBatchSchedule226;
use App\Models\OldStudents;
use App\Models\PassoutStudent;
use App\Models\PassoutDocumentAccessLog;
use App\Models\StudentPersonalDetails;
use App\Models\OldStudentfromNew;
use App\Models\Syllabus;
use App\Models\Datesheet;
use App\Models\InstituteWallet;
use App\Services\ClgOldStudentViewService;
use App\Services\OldMarksheetNumberService;
use App\Services\OldMarksheetNumberService226;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\WalletTransaction;
use App\Models\WalletCreditRequest;
use App\Models\InstituteRenewalPlan;
use App\Models\InstituteRenewalRequest;
use App\Services\WalletService;
use App\Services\PassoutService;
use App\Services\StudentDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\MarksheetSemester;
use App\Models\ExamHeld;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\SeatAvailabilityService;

class InstituteController extends Controller
{
    protected $walletService;

    public function __construct()
    {
        $this->walletService = new WalletService();
    }

    /**
     * Level-of-Courses prefixes assigned to this institute via its affiliation
     * details (institute_affiliations.field_type = 'level_of_courses').
     * A course is visible to the institute only when its name starts with one
     * of these values (e.g. "Certificate", "Diploma", "Advanced Certificate").
     *
     * @return string[] Lowercased prefix list. Empty array = no levels assigned
     *                 (caller decides the fallback: show all courses).
     */
    protected function instituteLevelOfCourses(AddInstitute $institute): array
    {
        return InstituteAffiliation::where('institute_id', $institute->id)
            ->where('field_type', 'level_of_courses')
            ->pluck('value')
            ->filter()
            ->map(fn ($v) => mb_strtolower(trim($v)))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Normalize a course/level name for prefix comparison: collapses the
     * "Advance"/"Advanced" spelling variants into a common token so an
     * assigned level "Advanced Diploma" also matches courses named
     * "Advance Diploma in …" (and vice versa).
     */
    protected function normalizeLevelName(string $name): string
    {
        $name = mb_strtolower(trim($name));
        return (string) preg_replace('/\badvanced\b/', 'advance', $name);
    }

    /**
     * Filter a course collection to those whose name starts with one of the
     * allotted level prefixes (case-insensitive, with Advance/Advanced fuzzy
     * matching). When $levels is empty, the collection is returned
     * unchanged (fallback: no restriction configured).
     */
    protected function filterCoursesByLevels($courses, array $levels)
    {
        if (empty($levels)) {
            return $courses;
        }
        // Normalize prefixes once (Advance/Advanced → common token)
        $levels = array_map(function ($p) {
            return $this->normalizeLevelName((string) $p);
        }, $levels);

        return $courses->filter(function ($course) use ($levels) {
            $name = mb_strtolower(trim(is_array($course) ? ($course['academic_course_name'] ?? ($course['course'] ?? '')) : ($course->academic_course_name ?? $course->course ?? '')));
            $name = $this->normalizeLevelName($name);
            foreach ($levels as $prefix) {
                if ($prefix !== '' && str_starts_with($name, $prefix)) {
                    return true;
                }
            }
            return false;
        })->values();
    }

    public function GetAmountDue()
    {
        $institute = Auth::guard('center')->user();

        // Amount Due = total fees of all PENDING admissions for this institute.
        // Flow: institute submits admission form → student saved as 'pending' →
        // due goes UP by the fee. Admin approves → fee debited from wallet and
        // status becomes 'approved' → due automatically goes DOWN. Uses the same
        // fee resolvers as the approval flow, so it matches what will be cut.

        // New students (institute panel form + admin-created): pending students
        $newStudentsDue = 0;
        InstituteStudentPersonalDetails::where('institute_name', $institute->institute_name)
            ->where('status', 'pending')
            ->get()
            ->each(function ($student) use ($institute, &$newStudentsDue) {
                try {
                    $newStudentsDue += \App\Models\CenterFee::resolveForAdmission(
                        $institute,
                        $student->applicant_course,
                        $student->applicant_course_session ?? null
                    );
                } catch (\Throwable $e) {
                }
            });

        // Old students: pending students
        $oldStudentsDue = 0;
        OldStudentfromInstituteNew::where('old_centre', $institute->institute_name)
            ->where('status', 'pending')
            ->get()
            ->each(function ($student) use ($institute, &$oldStudentsDue) {
                try {
                    $oldStudentsDue += \App\Models\OldCenterFee::resolveForAdmission(
                        $institute,
                        $student->old_course,
                        $student->old_duration ?? null
                    );
                } catch (\Throwable $e) {
                }
            });

        // 22-26 students: pending students
        $students226Due = 0;
        OldStudentfromInstituteNew226::where('old_centre', $institute->institute_name)
            ->where('status', 'pending')
            ->get()
            ->each(function ($student) use ($institute, &$students226Due) {
                try {
                    $students226Due += \App\Models\OldCenterFee226::resolveForAdmission(
                        $institute,
                        $student->old_course,
                        $student->old_session ?? null,
                        $student->old_duration ?? null
                    );
                } catch (\Throwable $e) {
                }
            });

        $amountDue = $newStudentsDue + $oldStudentsDue + $students226Due;

        return response()->json([
            'status' => 200,
            'amount_due' => round($amountDue, 2),
            'breakdown' => [
                'new_students' => round($newStudentsDue, 2),
                'old_students' => round($oldStudentsDue, 2),
                'students_226' => round($students226Due, 2),
            ],
        ]);
    }

    public function index()
    {
        $currentInstitute = Auth::guard('center')->user();
        $currentInstitute->load('legacyData');
        $instituteDocuments = $currentInstitute;
        $allDepartments = CreateDepartment::where('is_visible', true)->get();
        // Get departments where this institute has enrolled students (for datesheet filter)
        $enrolledDepts = InstituteStudentPersonalDetails::where('institute_name', $currentInstitute->institute_name)
            ->select('applicant_course_department')
            ->distinct()
            ->pluck('applicant_course_department')
            ->toArray();
        $instituteDepartments = CreateDepartment::whereIn('academic_department_name', $enrolledDepts)->get();
        $instituteStudents = $currentInstitute->instituteStudents()->with('semesterStatuses')->get();

        // Departments whose students receive a different certificate (no marksheet)
        $noMarksheetDepts = CreateDepartment::where('no_marksheet', true)->pluck('academic_department_name')->all();

        // Marks entry list: only approved students with pending marksheets.
        // Students of "No Marksheet" departments are excluded — there is no
        // marksheet to enter for them.
        $instituteMarksEntryStudents = $instituteStudents
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets())
            ->filter(fn ($s) => !in_array($s->applicant_course_department, $noMarksheetDepts))
            ->values();
        // Affiliation details selected for this institute (grouped by field)
        $instituteAffiliations = $currentInstitute->affiliations->groupBy('field_type')->map->pluck('value');
        try {
            $oldstudents = $currentInstitute->oldStudents;
        } catch (\Exception $e) {
            $oldstudents = collect();
        }
        $newoldStudents = $currentInstitute->oldInstituteStudents()->with('semesterStatuses')->get();

        // Old marks entry list: only students who still have at least one
        // non-approved semester marksheet. Once ALL their year marksheets are
        // approved by the admin, they disappear from here and show only in the
        // old result list. Sorted with the most recently active on top.
        $latestActivity = function ($s) {
            $latest = $s->semesterStatuses->max(fn ($sem) => max(
                (int) (strtotime((string) $sem->submitted_at) ?: 0),
                (int) (strtotime((string) $sem->updated_at) ?: 0)
            ));
            if ($latest) {
                return $latest;
            }
            return $s->created_at ? (int) strtotime($s->created_at) : 0;
        };

        $oldMarksEntryStudents = $newoldStudents
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets())
            ->sortByDesc($latestActivity)
            ->values();

        // Old result list: all approved old students (including fully-approved
        // ones), sorted with the most recently active on top.
        $oldResultStudents = $newoldStudents
            ->filter(fn ($s) => $s->status === 'approved')
            ->sortByDesc($latestActivity)
            ->values();

        // New student result list: only approved students, so the results tab
        // never renders rows for pending/rejected applications (which broke the
        // serial numbering and the empty state). Sorted with the most recently
        // active on top — same convention as the old-student and 22-26 results.
        $instituteResultStudents = $instituteStudents
            ->filter(fn ($s) => $s->status === 'approved')
            ->sortByDesc($latestActivity)
            ->values();

        $allSessions = \App\Models\AcademicSession::where('status', 'active')->orderBy('session_name')->get();

        // Departments set as "No Syllabus" — admission forms for syllabus departments
        // only offer the set current session (new session), not old sessions.
        $noSyllabusDepartments = \App\Models\CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();

        // OLD academics module: departments & sessions (used by the old student admission form)
        $oldDepartments = ClgDepartmentOld::where('is_visible', 1)->where('deleted', 0)->orderBy('department')->get();
        $oldSessions = ClgSessionOld::where('status', 'active')->orderBy('session_name')->get();

        // Student 22-26 module: departments & sessions come from the academic 22-26 module
        $oldDepartments226 = ClgDepartment226::where('is_visible', 1)->where('deleted', 0)->orderBy('department')->get();
        $oldSessions226 = ClgSession226::where('status', 'active')->orderBy('session_name')->get();
        $student226Students = OldStudentfromInstituteNew226::where('old_centre', $currentInstitute->institute_name)
            ->with('semesterStatuses226')
            ->get();

        // 22-26 marks entry list: approved students who still have at least one
        // non-approved semester marksheet (same rule as the old-student module).
        $latestActivity226 = function ($s) {
            $latest = $s->semesterStatuses226->max(fn ($sem) => max(
                (int) (strtotime((string) $sem->submitted_at) ?: 0),
                (int) (strtotime((string) $sem->updated_at) ?: 0)
            ));
            if ($latest) {
                return $latest;
            }
            return $s->created_at ? (int) strtotime($s->created_at) : 0;
        };

        $student226MarksEntryStudents = $student226Students
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets226())
            ->sortByDesc($latestActivity226)
            ->values();

        // 22-26 result list: all approved 22-26 students (including fully-approved ones)
        $student226ResultStudents = $student226Students
            ->filter(fn ($s) => $s->status === 'approved')
            ->sortByDesc($latestActivity226)
            ->values();

        // Departments actually present in this institute's old-student records
        // (used to populate the old approved/rejected filter dropdowns)
        $oldInstituteDepartments = OldStudentfromInstituteNew::where('old_centre', $currentInstitute->institute_name)
            ->whereNotNull('old_course_department')
            ->where('old_course_department', '!=', '')
            ->distinct()
            ->orderBy('old_course_department')
            ->pluck('old_course_department')
            ->values();
        
        // Calculate days remaining for renewal.
        // Use the LATER of the current end date and legacy expiry date.
        $legacyInfo = $currentInstitute->getLegacyAffiliationInfo();
        $effectiveEndDate = $currentInstitute->institute_end_date;
        if ($legacyInfo && !empty($legacyInfo['expiry_date'])) {
            try {
                $legacyExpiry = \Carbon\Carbon::parse($legacyInfo['expiry_date']);
                $currentEnd = $effectiveEndDate ? \Carbon\Carbon::parse($effectiveEndDate) : null;
                if (!$currentEnd || $legacyExpiry->gt($currentEnd)) {
                    $effectiveEndDate = $legacyInfo['expiry_date'];
                }
            } catch (\Throwable $e) {
                // keep the current end date
            }
        }

        $renewalDaysRemaining = null;
        if ($effectiveEndDate) {
            try {
                $endDate = $effectiveEndDate;
                if (is_string($endDate)) {
                    $endDate = \Carbon\Carbon::parse($endDate);
                } elseif ($endDate instanceof \DateTime) {
                    $endDate = \Carbon\Carbon::instance($endDate);
                }
                
                $today = \Carbon\Carbon::today();
                // Calculate days: positive if future, negative if past
                $renewalDaysRemaining = $today->diffInDays($endDate, false);
            } catch (\Exception $e) {
                $renewalDaysRemaining = null;
            }
        }
        
        // Determine if institute is expired
        $isExpired = false;
        if ($effectiveEndDate) {
            try {
                $endDate = $effectiveEndDate;
                if (is_string($endDate)) {
                    $endDate = \Carbon\Carbon::parse($endDate);
                } elseif ($endDate instanceof \DateTime) {
                    $endDate = \Carbon\Carbon::instance($endDate);
                }
                $isExpired = \Carbon\Carbon::today()->greaterThan($endDate);
            } catch (\Exception $e) {
                $isExpired = false;
            }
        }

        // Pending marksheet notifications (uses session start + batch month)
        $pendingMarksheetWarnings = collect();
        $now = Carbon::now();
        foreach ($instituteStudents as $instStudent) {
            if ($instStudent->status !== 'approved') continue;
            $course = $instStudent->course;
            if (!$course) continue;
            try {
                $startDate = $this->calculateCourseStartDate($instStudent);
                if (!$startDate) continue;
                $totalMonths = $this->parseDurationMonths($course);
                $courseEndDate = (clone $startDate)->addMonths($totalMonths);
                if ($now->greaterThanOrEqualTo($courseEndDate)) {
                    $pendingSems = MarksheetSemester::where('enrollment_no', $instStudent->applicant_enrollment_no)
                        ->whereIn('marksheet_status', ['pending', 'saved'])
                        ->get();
                    if ($pendingSems->isNotEmpty()) {
                        $pendingMarksheetWarnings->push([
                            'enrollment_no' => $instStudent->applicant_enrollment_no,
                            'student_name' => $instStudent->applicant_first_name . ' ' . $instStudent->applicant_last_name,
                            'pending_semesters' => $pendingSems->pluck('syllabus_year')->implode(', '),
                        ]);
                    }
                }
            } catch (\Exception $e) {}
        }

        // Count of this institute's own students in the old-site certificate view
        // (clg_certificate + clg_online_verification). Used to hide the "old
        // students view" sidebar menu when the institute has no students.
        $clgStudentCount = 0;
        try {
            if ($currentInstitute->institute_code) {
                $clgStudentCount = $this->instituteClgStudentsQuery($currentInstitute)->count();
            }
        } catch (\Exception $e) {
            $clgStudentCount = 0;
        }        // Legacy affiliation info: for old (imported) institutes, the latest
        // affiliation_no / renewal_date becomes the displayed center code / expiry.
        $legacyAffiliation = $currentInstitute->getLegacyAffiliationInfo();

        // Admin bank details (shown in the Wallet tab, same data as the
        // online admission payment form) so institutes can top up via transfer.
        $bankDetails = \App\Models\BankDetail::first();

        return view('institute.dashboard', compact(
            'instituteDocuments', 'allDepartments', 'instituteDepartments', 'instituteStudents', 'instituteMarksEntryStudents', 'instituteResultStudents', 'noMarksheetDepts', 'oldstudents',
            'newoldStudents', 'oldMarksEntryStudents', 'oldResultStudents', 'allSessions', 'noSyllabusDepartments',
            'oldInstituteDepartments',
            'oldDepartments', 'oldSessions', 'oldDepartments226', 'oldSessions226', 'student226Students',
            'student226MarksEntryStudents', 'student226ResultStudents',
            'renewalDaysRemaining', 'isExpired',
            'pendingMarksheetWarnings', 'instituteAffiliations',
            'clgStudentCount', 'legacyAffiliation', 'bankDetails'
        ));
    }

    public function FetchMyStudents(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $query = InstituteStudentPersonalDetails::where('institute_name', $institute->institute_name)
            ->select('id', 'application_no', 'applicant_enrollment_no', 'applicant_first_name', 'applicant_last_name',
                     'applicant_course', 'applicant_course_session', 'applicant_course_month', 'applicant_course_year',
                     'applicant_course_department', 'applicant_mobile_no',
                     'status', 'rejected_reason', 'marksheet_status', 'marksheet_rejected_reason');

        // Departments set as "No Syllabus" (has_syllabus = 0) have no exam flow
        $noSyllabusDepts = \App\Models\CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();

        if ($request->filled('department')) {
            $query->where('applicant_course_department', $request->department);
        }
        if ($request->filled('course')) {
            $query->where('applicant_course', $request->course);
        }
        if ($request->filled('session')) {
            $query->where('applicant_course_session', $request->session);
        }
        if ($request->filled('batch')) {
            $query->where('applicant_course_month', $request->batch);
        }

        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'rejected') {
                $query->where(function ($q) use ($status) {
                    $q->whereRaw('LOWER(status) = ?', [$status])
                      ->orWhereRaw('LOWER(status) = ?', ['reject']);
                });
            } elseif ($status === 'pending') {
                $query->where(function ($q) use ($status) {
                    $q->whereNull('status')
                      ->orWhere('status', '')
                      ->orWhereRaw('LOWER(status) = ?', [$status]);
                });
                // Only show in pending once academic details have been submitted
                // (mirrors the online admission flow: personal step alone is a draft).
                $query->where(function ($q) {
                    $q->whereIn('applicant_enrollment_no', function ($sub) {
                        $sub->select('student_enrollment_no_one')->from('studentacademicdetails');
                    })->orWhereIn('application_no', function ($sub) {
                        $sub->select('student_enrollment_no_one')->from('studentacademicdetails');
                    });
                });
            } else {
                $query->whereRaw('LOWER(status) = ?', [$status]);
            }
        }
        $students = $query->orderByDesc('id')->get();

        // Course durations (read-only) for the table — from the institute/new-student
        // course table (create_courses) via the student's department.
        $courseDurations = \App\Models\CreateCourse::whereIn('academic_course_name', $students->pluck('applicant_course')->filter()->unique()->values())
            ->pluck('choose_duration', 'academic_course_name');
        $students->each(function ($s) use ($courseDurations) {
            $s->course_duration = $s->applicant_course ? ($courseDurations[$s->applicant_course] ?? null) : null;
        });

        // Flag students who came from online admission
        $onlineEnrollments = \App\Models\OnlineApplication::whereNotNull('online_applicant_enrollment_no')
            ->pluck('online_applicant_enrollment_no')
            ->map(fn ($e) => trim($e))
            ->filter()
            ->values();

        // Flag departments set as "No Syllabus" so client-side tabs (id card,
        // marksheet review) can exclude those students from their lists.
        $students->each(function ($s) use ($noSyllabusDepts, $onlineEnrollments) {
            $s->has_syllabus = !in_array($s->applicant_course_department, $noSyllabusDepts);
            $s->is_online = $onlineEnrollments->contains($s->applicant_enrollment_no);
        });

        return response()->json($students);
    }

    public function FetchMyOldStudentApplications(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $query = OldStudentfromInstituteNew::where('old_centre', $institute->institute_name)
            ->select('id', 'application_no', 'enrollment_no', 'old_name', 'old_fathername',
                     'old_dob', 'old_profile_img', 'old_course',
                     'old_session', 'old_months', 'year', 'old_course_department',
                     'status', 'reject_reason', 'legacy_clg_admission_id');

        // Course durations (read-only) from the old-academic course table (clg_skill_development)
        $oldCourseDurations = \App\Models\ClgSkillDevelopment::pluck('duration', 'course');

        if ($request->filled('legacy')) {
            if ((string) $request->legacy === '1') {
                $query->whereNotNull('legacy_clg_admission_id');
            } else {
                $query->whereNull('legacy_clg_admission_id');
            }
        }

        if ($request->filled('department')) {
            $query->where('old_course_department', $request->department);
        }
        if ($request->filled('course')) {
            $query->where('old_course', $request->course);
        }
        if ($request->filled('session')) {
            $query->where('old_session', $request->session);
        }
        if ($request->filled('batch')) {
            $query->where('old_months', $request->batch);
        }

        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'rejected') {
                $query->where(function ($q) {
                    $q->whereRaw('LOWER(status) = ?', ['rejected'])
                      ->orWhereRaw('LOWER(status) = ?', ['reject']);
                });
            } elseif ($status === 'pending') {
                $query->where(function ($q) {
                    $q->whereNull('status')
                      ->orWhere('status', '')
                      ->orWhereRaw('LOWER(status) = ?', ['pending']);
                });
            } else {
                $query->whereRaw('LOWER(status) = ?', [$status]);
            }
        }
        $students = $query->orderByDesc('id')->get();

        // Attach course durations (read-only) from the old-academic course table (clg_skill_development)
        $students->each(function ($s) use ($oldCourseDurations) {
            $s->course_duration = $s->old_course ? ($oldCourseDurations[$s->old_course] ?? null) : null;
        });

        return response()->json($students);
    }

    /**
     * Institute-side copy of the admin "old students view" (clg_certificate +
     * clg_online_verification merged). Only students whose certificate center_code
     * matches this institute's institute_code are returned — institutes see their
     * own students only. Verification-only rows carry no center code, so they are
     * naturally excluded here (admin still sees them).
     * View-only on the institute side — no edit / certificate actions.
     */
    public function FetchInstituteClgCertificates(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $perPage = $request->get('per_page', 15);
        $search = trim((string) $request->get('search', ''));

        // No center code → nothing of theirs exists (also avoids matching junk
        // clg_certificate rows whose center_code defaults to empty string).
        if (!$institute->institute_code) {
            return response()->json(DB::table(DB::raw(ClgOldStudentViewService::mergedSql()))
                ->whereRaw('1 = 0')
                ->paginate($perPage));
        }

        $query = $this->instituteClgStudentsQuery($institute);

        if ($search !== '') {
            $query = ClgOldStudentViewService::applySearch($query, $search);
        }

        $students = $query->orderBy('id', 'desc')->paginate($perPage);

        return response()->json($students);
    }

    /**
     * Base query for this institute's own old-site certificate students
     * (clg_certificate + clg_online_verification). Shared by the dashboard count
     * and the list endpoint so the two never drift apart.
     */
    private function instituteClgStudentsQuery($institute)
    {
        return DB::table(DB::raw(ClgOldStudentViewService::mergedSql()))
            ->where('deleted', 0)
            ->where('center_code', $institute->institute_code);
    }

    public function FetchMyOldFilterCourses(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $query = OldStudentfromInstituteNew::where('old_centre', $institute->institute_name)
            ->whereNotNull('old_course')
            ->where('old_course', '!=', '')
            ->distinct()
            ->select('old_course');

        if ($request->filled('department')) {
            $query->where('old_course_department', $request->department);
        }

        $courses = $query->orderBy('old_course')->pluck('old_course')->values();

        return response()->json([
            'status' => 200,
            'course' => $courses,
        ]);
    }

    public function FetchMyOldFilterSessions(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $query = OldStudentfromInstituteNew::where('old_centre', $institute->institute_name)
            ->whereNotNull('old_session')
            ->where('old_session', '!=', '')
            ->distinct()
            ->select('old_session');

        if ($request->filled('department')) {
            $query->where('old_course_department', $request->department);
        }
        if ($request->filled('course')) {
            $query->where('old_course', $request->course);
        }

        $sessions = $query->orderBy('old_session')->pluck('old_session')->values();

        return response()->json([
            'status' => 200,
            'session' => $sessions,
        ]);
    }

    public function GetOldStudentDetails($id)
    {
        $institute = Auth::guard('center')->user();
        $student = OldStudentfromInstituteNew::where('id', $id)
            ->where('old_centre', $institute->institute_name)
            ->firstOrFail();

        return response()->json([
            'status' => 200,
            'student' => $student,
            'dob_raw' => $student->getRawOriginal('old_dob'),
        ]);
    }

    public function UpdateOldStudentApplication(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $id = $request->input('old-student-id');

        $student = OldStudentfromInstituteNew::where('id', $id)
            ->where('old_centre', $institute->institute_name)
            ->firstOrFail();

        // Allow editing while pending — or when rejected, so the institute can
        // fix the issues and resubmit (resubmission moves it back to pending).
        $wasRejected = in_array(strtolower((string) $student->status), ['rejected', 'reject'], true);
        if ($student->status !== null && $student->status !== '' && $student->status !== 'pending' && !$wasRejected) {
            return response()->json([
                'status' => 400,
                'message' => 'Cannot edit an application that has already been processed.',
            ], 400);
        }

        // Same rules the create (admission) form enforces, so an edit can never
        // leave an application weaker than a fresh submission.
        $validated = $request->validate([
            'old-name' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            'old-fathername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            'old-mothername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            'old-email' => 'required|email',
            'old-mobile-number' => 'required|digits:10',
            'old-aadhaar-no' => 'required|digits:12',
            'old-caste' => 'required',
            'old-gender' => 'required',
            'old-religion' => 'required',
            'old-physicallychallenged' => 'required',
            'old-blood-grp' => 'required',
            'old-course-department' => 'required',
            'old-course' => 'required',
            'old-course-duration' => 'nullable',
            'old-session' => 'required',
            'old-year' => 'required',
            'old-months' => 'required',
            'old-nationality' => 'required',
            'old-village' => 'required',
            'old-post' => 'required',
            'old-city' => 'required',
            'old-district' => 'required',
            'old-state' => 'required',
            'old-zip' => 'required|digits:6',
            'old-dob' => 'required|date',
            'old-class-tenschoolorinstitution' => 'nullable',
            'old-class-tenboardorcouncil' => 'nullable',
            'old-class-tenfullmarks' => 'nullable',
            'old-class-tenmarksobtained' => 'nullable',
            'old-class-twschoolinstitution' => 'nullable',
            'old-class-twboardorcouncil' => 'nullable',
            'old-class-twfullmarks' => 'nullable',
            'old-class-twmarksobtained' => 'nullable',
            'old-class-professionalinstitution' => 'nullable',
            'old-class-professionalboard' => 'nullable',
            'old-class-professionalfullmarks' => 'nullable',
            'old-class-professionalmarksobtained' => 'nullable',
            // Documents are optional here: each input replaces ONLY its own
            // stored file, and an untouched input keeps the file on record.
            'old-profile-img' => 'nullable|mimes:jpg,jpeg,png,gif|max:300',
            'old-aadhaar-img' => 'nullable|mimes:pdf',
            'old-class-tensupporteddocument' => 'nullable|mimes:pdf,jpg,jpeg,png',
            'old-class-twsupporteddocument' => 'nullable|mimes:pdf,jpg,jpeg,png',
            'old-class-professionalsupporteddocument' => 'nullable|mimes:pdf,jpg,jpeg,png',
        ], [
            'old-name.required' => 'Please Enter Students Name',
            'old-name.regex' => 'Student name should contain only letters and spaces',
            'old-fathername.required' => 'Please Enter Students Father Name',
            'old-fathername.regex' => 'Father name should contain only letters and spaces',
            'old-mothername.required' => 'Please Enter Students Mother Name',
            'old-mothername.regex' => 'Mother name should contain only letters and spaces',
            'old-email.required' => 'Please Enter Students Email',
            'old-email.email' => 'Please Enter Valid Email',
            'old-mobile-number.required' => 'Please Enter Students Mobile Number',
            'old-mobile-number.digits' => 'Please Enter 10 Digit Mobile Number',
            'old-aadhaar-no.required' => 'Please Enter Aadhaar Number',
            'old-aadhaar-no.digits' => 'Please Enter 12 Digit Aadhaar Number',
            'old-caste.required' => 'Please Select Students Caste',
            'old-gender.required' => 'Please Select Students Gender',
            'old-religion.required' => 'Please Select Students Religion',
            'old-physicallychallenged.required' => 'Please Select Students Physically Challenged',
            'old-blood-grp.required' => 'Please Select Students Blood Group',
            'old-course-department.required' => 'Please Select Students Course Department',
            'old-course.required' => 'Please Select Students Course',
            'old-session.required' => 'Please Select Students Session',
            'old-months.required' => 'Please Select Students Months',
            'old-nationality.required' => 'Please Select Students Nationality',
            'old-dob.required' => 'Please Enter Students Date of Birth',
            'old-dob.date' => 'Please Enter Valid Date of Birth',
            'old-profile-img.mimes' => 'Please Upload Only Image File',
            'old-profile-img.max' => 'Profile image must be less than 300KB',
            'old-aadhaar-img.mimes' => 'Please Upload Only PDF File',
            'old-village.required' => 'Please Enter Students Village',
            'old-post.required' => 'Please Enter Students Post',
            'old-city.required' => 'Please Enter Students City',
            'old-district.required' => 'Please Enter Students District',
            'old-zip.required' => 'Please Enter Students Zip',
            'old-zip.digits' => 'Pin code must be 6 digits long.',
            'old-state.required' => 'Please Enter Students State',
        ]);

        // ── Create-form rules that also apply to an edit ───────────────────
        // Class 10th mandatory + all-or-nothing 12th/professional sections. The
        // documents already on file count as present, so no section has to be
        // re-uploaded just to save another field.
        $existingDocs = [
            'old-class-tensupporteddocument' => $student->old_class_tensupporteddocument,
            'old-class-twsupporteddocument' => $student->old_class_twsupporteddocument,
            'old-class-professionalsupporteddocument' => $student->old_class_professionalsupporteddocument,
        ];
        if ($academicError = $this->validateAdmissionAcademicDetails($request, 'old', $existingDocs)) {
            return response()->json($academicError, 422);
        }

        // Minimum age: student must be at least 16 years old
        $age = \Carbon\Carbon::parse($validated['old-dob'])->diffInYears(now());
        if ($age < 16) {
            return response()->json([
                'status' => 422,
                'message' => 'Student must be at least 16 years old. Current age: ' . $age . ' years.',
                'errors' => ['old-dob' => ['Student must be at least 16 years old.']],
            ], 422);
        }

        // Unique Aadhaar — the same cross-section check the create form runs.
        // This application is excluded from its own search, so saving without
        // touching the Aadhaar is never reported as a duplicate.
        $duplicate = $this->findDuplicateAadhaarAdmission(
            $validated['old-aadhaar-no'],
            $validated['old-course'],
            $validated['old-session'],
            $validated['old-months'],
            $student->id,
            $student->getTable()
        );
        if ($duplicate) {
            return response()->json([
                'status' => 422,
                'message' => 'A student with this Aadhaar number has already taken admission in this course.',
                'errors' => ['old-aadhaar-no' => ['A student with this Aadhaar number has already taken admission in this course.']],
            ], 422);
        }

        // No seat gate on the edit form either: a pending application occupies no
        // seat, and the seat (of whatever batch the application ends up in) is
        // checked by the admin at approval time — ApproveOldStudentAdmission.

        $updateData = [
            'old_name' => $validated['old-name'],
            'old_fathername' => $validated['old-fathername'],
            'old_mothername' => $validated['old-mothername'],
            'old_email' => $validated['old-email'],
            'old_mobile_number' => $validated['old-mobile-number'],
            'old_aadhaar_no' => $validated['old-aadhaar-no'],
            'old_caste' => $validated['old-caste'],
            'old_gender' => $validated['old-gender'],
            'old_religion' => $validated['old-religion'],
            'old_physicallychallenged' => $validated['old-physicallychallenged'],
            'old_blood_grp' => $validated['old-blood-grp'],
            'old_course_department' => $validated['old-course-department'],
            'old_course' => $validated['old-course'],
            'old_duration' => $validated['old-course-duration'] ?? $student->old_duration ?? null,
            'old_session' => $validated['old-session'],
            'year' => $validated['old-year'],
            'old_months' => $validated['old-months'],
            'old_nationality' => $validated['old-nationality'],
            'old_village' => $validated['old-village'],
            'old_post' => $validated['old-post'],
            'old_city' => $validated['old-city'],
            'old_district' => $validated['old-district'],
            'old_state' => $validated['old-state'],
            'old_zip' => $validated['old-zip'],
            'old_dob' => $validated['old-dob'],
            'old_class_tenschoolorinstitution' => $validated['old-class-tenschoolorinstitution'] ?? null,
            'old_class_tenboardorcouncil' => $validated['old-class-tenboardorcouncil'] ?? null,
            'old_class_tenfullmarks' => $validated['old-class-tenfullmarks'] ?? null,
            'old_class_tenmarksobtained' => $validated['old-class-tenmarksobtained'] ?? null,
            'old_class_twschoolinstitution' => $validated['old-class-twschoolinstitution'] ?? null,
            'old_class_twboardorcouncil' => $validated['old-class-twboardorcouncil'] ?? null,
            'old_class_twfullmarks' => $validated['old-class-twfullmarks'] ?? null,
            'old_class_twmarksobtained' => $validated['old-class-twmarksobtained'] ?? null,
            'old_class_professionalinstitution' => $validated['old-class-professionalinstitution'] ?? null,
            'old_class_professionalboard' => $validated['old-class-professionalboard'] ?? null,
            'old_class_professionalfullmarks' => $validated['old-class-professionalfullmarks'] ?? null,
            'old_class_professionalmarksobtained' => $validated['old-class-professionalmarksobtained'] ?? null,
        ];

        // Uploaded documents — each one replaces ONLY its own stored file, so the
        // profile photo, the Aadhaar PDF and the academic PDFs are independent:
        // the institute can update one, two or all of them, and an input left
        // empty keeps the document already on record.
        foreach ([
            'old-profile-img' => 'old_profile_img',
            'old-aadhaar-img' => 'old_aadhaar_img',
            'old-class-tensupporteddocument' => 'old_class_tensupporteddocument',
            'old-class-twsupporteddocument' => 'old_class_twsupporteddocument',
            'old-class-professionalsupporteddocument' => 'old_class_professionalsupporteddocument',
        ] as $input => $column) {
            if ($request->hasFile($input)) {
                $updateData[$column] = $request->file($input)->store('studentdetails', 'public');
            }
        }

        $student->update($updateData);

        // Resubmission: a rejected application that the institute just edited
        // goes back to pending so admin can review it again.
        if ($wasRejected) {
            $student->update(['status' => 'pending', 'reject_reason' => null]);
        }

        return response()->json([
            'status' => 200,
            'message' => $wasRejected
                ? 'Old student application resubmitted for approval!'
                : 'Old student application updated successfully!',
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════
    // STUDENT 22-26 (mirror of the old-student module — marks logic skipped)
    // ═══════════════════════════════════════════════════════════════════

    /**
     * Institute-submitted 22-26 admission → pending (admin approves).
     */
    public function Institute226StudentAdmission(Request $request)
    {
        // No seat gate here on purpose: an institute may always submit a 22-26
        // admission, even for a batch whose seats are full or whose seat limit is
        // not created yet. The application is saved as PENDING and the seat is
        // checked by the admin at approval time (Approve226StudentAdmission).

        $request->validate([
            's226-name' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-fathername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-mothername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-email' => 'required|email',
            's226-mobile-number' => 'required|digits:10',
            's226-aadhaar-no' => 'required|digits:12',
            's226-caste' => 'required',
            's226-gender' => 'required',
            's226-religion' => 'required',
            's226-physicallychallenged' => 'required',
            's226-blood-grp' => 'required',
            's226-course-department' => 'required',
            's226-course' => 'required',
            's226-session' => 'required',
            's226-months' => 'required',
            'year' => 'required',
            's226-nationality' => 'required',
            's226-centre' => 'required',
            's226-dob' => 'required|date',
            's226-profile-img' => 'required|mimes:jpg,jpeg,png,gif|max:300',
            's226-aadhaar-img' => 'required|mimes:pdf',
            's226-category-document' =>
                'required_unless:s226-caste,Unreversed|mimes:pdf|max:300',
            's226-disability-document' =>
                'required_if:s226-physicallychallenged,Yes|mimes:pdf|max:300',
            's226-village' => 'required',
            's226-post' => 'required',
            's226-city' => 'required',
            's226-district' => 'required',
            's226-zip' => 'required|digits:6',
            's226-state' => 'required',
            's226-class-tenschoolorinstitution' => 'nullable',
            's226-class-tenboardorcouncil' => 'nullable',
            's226-class-tenfullmarks' => 'nullable',
            's226-class-tenmarksobtained' => 'nullable',
            's226-class-tensupporteddocument' => 'nullable|mimes:pdf',
            's226-class-professionalinstitution' => 'nullable',
            's226-class-professionalboard' => 'nullable',
            's226-class-professionalfullmarks' => 'nullable',
            's226-class-professionalmarksobtained' => 'nullable',
            's226-class-professionalsupporteddocument' => 'nullable|mimes:pdf',
            's226-class-twschoolinstitution' => 'nullable',
            's226-class-twboardorcouncil' => 'nullable',
            's226-class-twfullmarks' => 'nullable',
            's226-class-twmarksobtained' => 'nullable',
            's226-class-twsupporteddocument' => 'nullable|mimes:pdf',
        ], [
            's226-name.required' => 'Please Enter Students Name',
            's226-name.regex' => 'Student name should contain only letters and spaces',
            's226-fathername.required' => 'Please Enter Students Father Name',
            's226-fathername.regex' => 'Father name should contain only letters and spaces',
            's226-mothername.required' => 'Please Enter Students Mother Name',
            's226-mothername.regex' => 'Mother name should contain only letters and spaces',
            's226-email.required' => 'Please Enter Students Email',
            's226-email.email' => 'Please Enter Valid Email',
            's226-mobile-number.required' => 'Please Enter Students Mobile Number',
            's226-mobile-number.digits' => 'Please Enter 10 Digit Mobile Number',
            's226-aadhaar-no.required' => 'Please Enter Aadhaar Number',
            's226-aadhaar-no.digits' => 'Please Enter 12 Digit Aadhaar Number',
            's226-caste.required' => 'Please Select Students Caste',
            's226-gender.required' => 'Please Select Students Gender',
            's226-religion.required' => 'Please Select Students Religion',
            's226-physicallychallenged.required' => 'Please Select Students Physically Challenged',
            's226-blood-grp.required' => 'Please Select Students Blood Group',
            's226-course-department.required' => 'Please Select Students Course Department',
            's226-course.required' => 'Please Select Students Course',
            's226-session.required' => 'Please Select Students Session',
            's226-months.required' => 'Please Select Students Months',
            's226-nationality.required' => 'Please Select Students Nationality',
            's226-centre.required' => 'Please Select Students Centre',
            's226-dob.required' => 'Please Enter Students Date of Birth',
            's226-dob.date' => 'Please Enter Valid Date of Birth',
            's226-profile-img.required' => 'Please Upload Students Profile Image',
            's226-profile-img.mimes' => 'Please Upload Only Image File',
            's226-profile-img.max' => 'Profile image must be less than 300KB',
            's226-aadhaar-img.required' => 'Please Upload Students Aadhaar Image',
            's226-aadhaar-img.mimes' => 'Please Upload Only PDF File',
            's226-village.required' => 'Please Enter Students Village',
            's226-post.required' => 'Please Enter Students Post',
            's226-city.required' => 'Please Enter Students City',
            's226-district.required' => 'Please Enter Students District',
            's226-zip.required' => 'Please Enter Students Zip',
            's226-zip.digits' => 'Pin code must be 6 digits long.',
            's226-state.required' => 'Please Enter Students State',
        ]);

        // Class 10th mandatory + all-or-nothing 12th/professional sections (shared rule)
        if ($academicError = $this->validateAdmissionAcademicDetails($request, 's226')) {
            return response()->json($academicError, 422);
        }

        // Minimum age validation: student must be at least 16 years old
        $dob = $request['s226-dob'];
        if ($dob) {
            $dobDate = \Carbon\Carbon::parse($dob);
            $age = $dobDate->diffInYears(now());
            if ($age < 16) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Student must be at least 16 years old. Current age: ' . $age . ' years.',
                    'errors' => ['s226-dob' => ['Student must be at least 16 years old.']],
                ], 422);
            }
        }

        $duplicate = $this->findDuplicateAadhaarAdmission(
            $request['s226-aadhaar-no'],
            $request['s226-course'],
            $request['s226-session'],
            $request['s226-months']
        );
        if ($duplicate) {
            return response()->json([
                'status' => 422,
                'message' => 'A student with this Aadhaar number has already taken admission in this course.',
                'errors' => ['s226-aadhaar-no' => ['A student with this Aadhaar number has already taken admission in this course.']],
            ], 422);
        }

        $matchData = [
            'old_name' => $request['s226-name'],
            'old_fathername' => $request['s226-fathername'],
            'old_mothername' => $request['s226-mothername'],
            'old_email' => $request['s226-email'],
            'old_mobile_number' => $request['s226-mobile-number'],
            'old_aadhaar_no' => $request['s226-aadhaar-no'],
            'old_caste' => $request['s226-caste'],
            'old_gender' => $request['s226-gender'],
            'old_religion' => $request['s226-religion'],
            'old_physicallychallenged' => $request['s226-physicallychallenged'],
            'old_blood_grp' => $request['s226-blood-grp'],
            'old_course_department' => $request['s226-course-department'],
            'old_course' => $request['s226-course'],
            'old_duration' => $request['s226-course-duration'] ?? null,
            'old_session' => $request['s226-session'],
            'old_months' => $request['s226-months'],
            'year' => $request['year'] ?? null,
            'old_nationality' => $request['s226-nationality'],
            'old_centre' => $request['s226-centre'],
            'old_dob' => $request['s226-dob'],
            'old_village' => $request['s226-village'],
            'old_post' => $request['s226-post'],
            'old_city' => $request['s226-city'],
            'old_district' => $request['s226-district'],
            'old_zip' => $request['s226-zip'],
            'old_state' => $request['s226-state'],
            'old_class_tenschoolorinstitution' => $request['s226-class-tenschoolorinstitution'],
            'old_class_tenboardorcouncil' => $request['s226-class-tenboardorcouncil'],
            'old_class_tenfullmarks' => $request['s226-class-tenfullmarks'],
            'old_class_tenmarksobtained' => $request['s226-class-tenmarksobtained'],
            'old_class_professionalinstitution' => $request['s226-class-professionalinstitution'],
            'old_class_professionalboard' => $request['s226-class-professionalboard'],
            'old_class_professionalfullmarks' => $request['s226-class-professionalfullmarks'],
            'old_class_professionalmarksobtained' => $request['s226-class-professionalmarksobtained'],
            'bar_code' => $this->uniqueBarCode(),
            'serial_no' => $this->uniqueSerialNo(),
            'application_no' => $this->uniqueApplicationNo(),
            'password' => $this->generateStrongPassword(8),
            'enrollment_no' => null,  // Enrollment generated only after admin approval
            'old_class_twschoolinstitution' => $request['s226-class-twschoolinstitution'],
            'old_class_twboardorcouncil' => $request['s226-class-twboardorcouncil'],
            'old_class_twfullmarks' => $request['s226-class-twfullmarks'],
            'old_class_twmarksobtained' => $request['s226-class-twmarksobtained'],
        ];

        foreach ([
            's226-profile-img' => 'old_profile_img',
            's226-aadhaar-img' => 'old_aadhaar_img',
            's226-category-document' => 'category_document',
            's226-disability-document' => 'disability_document',
            's226-class-tensupporteddocument' => 'old_class_tensupporteddocument',
            's226-class-professionalsupporteddocument' => 'old_class_professionalsupporteddocument',
            's226-class-twsupporteddocument' => 'old_class_twsupporteddocument',
        ] as $input => $column) {
            if ($request->hasFile($input)) {
                $matchData[$column] = $request->file($input)->store('studentdetails', 'public');
            }
        }

        // Submission is always allowed even with zero wallet balance — the wallet
        // is checked (and blocked) at admin approval time, same as old students.
        // Still warn the institute up front if its wallet can't cover this course.
        $walletWarning = null;
        $institute = Auth::guard('center')->user();
        $feeInfo = \App\Models\OldCenterFee226::resolveInfo(
            $institute,
            $request['s226-course'],
            $request['s226-session'] ?? null,
            $request['s226-course-duration'] ?? null
        );
        if ($feeInfo['fee'] > 0 && !$this->walletService->hasSufficientBalance($institute->id, $feeInfo['fee'])) {
            $currentBalance = $this->walletService->getOrCreateWallet($institute->id)->balance;
            $walletWarning = "Your institute wallet balance is insufficient for this course (Balance: ₹{$currentBalance}, Required: ₹{$feeInfo['fee']}). The application has been submitted, but approval will be blocked until you top up your wallet.";
        }

        $matchData['status'] = 'pending';
        $result = OldStudentfromInstituteNew226::create($matchData);
        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'Student Data Successfully Added',
                'wallet_warning' => $walletWarning,
            ]);
        }
        return response()->json(['status' => 500, 'message' => 'Something went wrong!']);
    }

    /**
     * This institute's own 22-26 applications (pending / approved / rejected).
     */
    public function FetchMy226StudentApplications(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $query = OldStudentfromInstituteNew226::where('old_centre', $institute->institute_name)
            ->select('id', 'application_no', 'enrollment_no', 'old_name', 'old_fathername',
                     'old_dob', 'old_profile_img', 'old_course',
                     'old_session', 'old_months', 'year', 'old_course_department',
                     'status', 'reject_reason', 'legacy_clg_admission_id');

        if ($request->filled('legacy')) {
            if ((string) $request->legacy === '1') {
                $query->whereNotNull('legacy_clg_admission_id');
            } else {
                $query->whereNull('legacy_clg_admission_id');
            }
        }

        if ($request->filled('department')) {
            $query->where('old_course_department', $request->department);
        }
        if ($request->filled('course')) {
            $query->where('old_course', $request->course);
        }
        if ($request->filled('session')) {
            $query->where('old_session', $request->session);
        }
        if ($request->filled('batch')) {
            $query->where('old_months', $request->batch);
        }

        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'rejected') {
                $query->where(function ($q) {
                    $q->whereRaw('LOWER(status) = ?', ['rejected'])
                      ->orWhereRaw('LOWER(status) = ?', ['reject']);
                });
            } elseif ($status === 'pending') {
                $query->where(function ($q) {
                    $q->whereNull('status')
                      ->orWhere('status', '')
                      ->orWhereRaw('LOWER(status) = ?', ['pending']);
                });
            } else {
                $query->whereRaw('LOWER(status) = ?', [$status]);
            }
        }
        $students = $query->orderByDesc('id')->get();

        // Attach course durations (read-only). Prefer the duration stored on the
        // admission row (old_duration — set at application time); fall back to the
        // course table only for legacy rows, and only when the name maps to a
        // single duration.
        $s226DurationMap = \App\Models\ClgSkillDevelopment226::where('deleted', 0)
            ->get(['course', 'duration'])
            ->groupBy('course')
            ->map(fn ($g) => $g->pluck('duration')->filter()->unique()->values());
        $students->each(function ($s) use ($s226DurationMap) {
            if (!empty($s->old_duration)) {
                $s->course_duration = $s->old_duration;
                return;
            }
            $d = $s->old_course ? ($s226DurationMap[$s->old_course] ?? collect()) : collect();
            $s->course_duration = $d->count() === 1 ? $d->first() : null;
        });

        return response()->json($students);
    }

    /**
     * Institute marks-entry list (old student): approved students who still have
     * at least one non-approved semester marksheet, with their semester statuses.
     * Mirrors the server-rendered $oldMarksEntryStudents on the dashboard so the
     * table can be refreshed via AJAX without a page reload.
     */
    public function FetchInstituteOldMarksEntryList()
    {
        $institute = Auth::guard('center')->user();
        $students = OldStudentfromInstituteNew::where('old_centre', $institute->institute_name)
            ->with('semesterStatuses')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets())
            ->sortByDesc(fn ($s) => $s->created_at ? strtotime($s->created_at) : 0)
            ->values()
            ->map(fn ($s) => [
                'enrollment_no'    => $s->enrollment_no,
                'old_name'         => $s->old_name,
                'old_course'       => $s->old_course,
                'semester_statuses' => $s->semesterStatuses->map(fn ($sem) => [
                    'syllabus_year'  => $sem->syllabus_year,
                    'marksheet_status' => $sem->marksheet_status,
                ])->values(),
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Institute marks-entry list (22-26 student) — same rule as old student.
     */
    public function FetchInstitute226MarksEntryList()
    {
        $institute = Auth::guard('center')->user();
        $students = OldStudentfromInstituteNew226::where('old_centre', $institute->institute_name)
            ->with('semesterStatuses226')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets226())
            ->sortByDesc(fn ($s) => $s->created_at ? strtotime($s->created_at) : 0)
            ->values()
            ->map(fn ($s) => [
                'enrollment_no'    => $s->enrollment_no,
                'old_name'         => $s->old_name,
                'old_course'       => $s->old_course,
                'semester_statuses' => $s->semesterStatuses226->map(fn ($sem) => [
                    'syllabus_year'  => $sem->syllabus_year,
                    'marksheet_status' => $sem->marksheet_status,
                ])->values(),
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Institute result list (old student): all approved students with their
     * semester marksheet statuses, so newly approved marksheets appear without
     * a page reload.
     */
    public function FetchInstituteOldResultList()
    {
        $institute = Auth::guard('center')->user();
        $students = OldStudentfromInstituteNew::where('old_centre', $institute->institute_name)
            ->with('semesterStatuses')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved')
            ->sortByDesc(fn ($s) => $s->created_at ? strtotime($s->created_at) : 0)
            ->values()
            ->map(fn ($s) => [
                'enrollment_no'    => $s->enrollment_no,
                'old_name'         => $s->old_name,
                'old_course'       => $s->old_course,
                'year'             => $s->year,
                'batch'            => $s->old_months,
                'semester_statuses' => $s->semesterStatuses->map(fn ($sem) => [
                    'syllabus_year'  => $sem->syllabus_year,
                    'marksheet_status' => $sem->marksheet_status,
                ])->values(),
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Institute result list (22-26 student) — same rule as old student.
     */
    public function FetchInstitute226ResultList()
    {
        $institute = Auth::guard('center')->user();
        $students = OldStudentfromInstituteNew226::where('old_centre', $institute->institute_name)
            ->with('semesterStatuses226')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved')
            ->sortByDesc(fn ($s) => $s->created_at ? strtotime($s->created_at) : 0)
            ->values()
            ->map(fn ($s) => [
                'enrollment_no'    => $s->enrollment_no,
                'old_name'         => $s->old_name,
                'old_course'       => $s->old_course,
                'year'             => $s->year,
                'batch'            => $s->old_months,
                'semester_statuses' => $s->semesterStatuses226->map(fn ($sem) => [
                    'syllabus_year'  => $sem->syllabus_year,
                    'marksheet_status' => $sem->marksheet_status,
                ])->values(),
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Institute marks-entry list (new student): all approved new students with
     * their semester marksheet statuses, so freshly entered marks and admin
     * approvals appear without a page reload.
     */
    public function FetchInstituteNewMarksEntryList()
    {
        $institute = Auth::guard('center')->user();
        // Departments set as "No Syllabus" (has_syllabus = 0) have no marks entry flow
        $noSyllabusDepts = \App\Models\CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();
        // Departments whose students receive a different certificate (no marksheet)
        $noMarksheetDepts = \App\Models\CreateDepartment::where('no_marksheet', true)->pluck('academic_department_name')->all();
        $students = InstituteStudentPersonalDetails::where('institute_name', $institute->institute_name)
            ->with('semesterStatuses')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved' && $s->hasPendingMarksheets())
            ->filter(fn ($s) => !in_array($s->applicant_course_department, $noSyllabusDepts))
            ->filter(fn ($s) => !in_array($s->applicant_course_department, $noMarksheetDepts))
            ->sortByDesc(fn ($s) => $s->created_at ? strtotime($s->created_at) : 0)
            ->values();

        // Flag online students
        $onlineEnrollments = \App\Models\OnlineApplication::whereNotNull('online_applicant_enrollment_no')
            ->pluck('online_applicant_enrollment_no')
            ->map(fn ($e) => trim($e))
            ->filter()
            ->values();

        $students = $students->map(function ($s) use ($onlineEnrollments) {
            return [
                'application_no'           => $s->application_no,
                'applicant_enrollment_no'  => $s->applicant_enrollment_no,
                'name'                     => trim(($s->applicant_first_name ?? '') . ' ' . ($s->applicant_last_name ?? '')),
                'applicant_mobile_no'      => $s->applicant_mobile_no,
                'applicant_course_department' => $s->applicant_course_department,
                'applicant_course'         => $s->applicant_course,
                'is_online'                => $onlineEnrollments->contains($s->applicant_enrollment_no),
                'semester_statuses'        => $s->semesterStatuses->map(fn ($sem) => [
                    'syllabus_year'   => $sem->syllabus_year,
                    'marksheet_status' => $sem->marksheet_status,
                ])->values(),
            ];
        });

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Institute result list (new student): all approved new students with their
     * semester marksheet statuses, so newly approved marksheets appear without a
     * page reload.
     */
    public function FetchInstituteNewResultList()
    {
        $institute = Auth::guard('center')->user();
        // Departments set as "No Syllabus" (has_syllabus = 0) have no result flow
        $noSyllabusDepts = \App\Models\CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();
        // Departments whose students receive a different certificate (no marksheet) —
        // these students STAY in the result list, flagged so the UI can show
        // "No marksheet needed" instead of semester chips.
        $noMarksheetDepts = \App\Models\CreateDepartment::where('no_marksheet', true)->pluck('academic_department_name')->all();
        $students = InstituteStudentPersonalDetails::where('institute_name', $institute->institute_name)
            ->with('semesterStatuses')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved')
            ->filter(fn ($s) => !in_array($s->applicant_course_department, $noSyllabusDepts))
            ->sortByDesc(fn ($s) => $s->created_at ? strtotime($s->created_at) : 0)
            ->values()
            ->map(fn ($s) => [
                'applicant_enrollment_no'  => $s->applicant_enrollment_no,
                'name'                     => trim(($s->applicant_first_name ?? '') . ' ' . ($s->applicant_last_name ?? '')),
                'applicant_course'         => $s->applicant_course,
                'applicant_course_year'    => $s->applicant_course_year,
                'applicant_course_month'   => $s->applicant_course_month,
                'applicant_course_department' => $s->applicant_course_department,
                'no_marksheet'             => in_array($s->applicant_course_department, $noMarksheetDepts),
                'semester_statuses'        => $s->semesterStatuses->map(fn ($sem) => [
                    'syllabus_year'   => $sem->syllabus_year,
                    'marksheet_status' => $sem->marksheet_status,
                ])->values(),
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * New student marksheet review list: approved students who have at least one
     * semester marksheet rejected by the admin, with the rejection reasons.
     */
    public function FetchInstituteNewMarksheetReviewList()
    {
        $institute = Auth::guard('center')->user();
        $students = InstituteStudentPersonalDetails::where('institute_name', $institute->institute_name)
            ->where('status', 'approved')
            ->with(['semesterStatuses' => fn($q) => $q->where('marksheet_status', 'rejected')])
            ->get()
            ->filter(fn ($s) => $s->semesterStatuses->isNotEmpty())
            ->sortByDesc(fn ($s) => $s->created_at ? strtotime($s->created_at) : 0)
            ->values()
            ->map(fn ($s) => [
                'enrollment_no'      => $s->applicant_enrollment_no,
                'first_name'         => $s->applicant_first_name,
                'last_name'          => $s->applicant_last_name,
                'course'             => $s->applicant_course,
                'rejected_semesters' => $s->semesterStatuses->map(fn ($sem) => [
                    'syllabus_year'   => $sem->syllabus_year,
                    'rejected_reason' => $sem->rejected_reason,
                ])->values(),
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    /**
     * Old marksheet review list: approved old students who have at least one
     * semester marksheet rejected by the admin, with the rejection reasons — so
     * the review table refreshes without a page reload.
     */
    public function FetchInstituteOldMarksheetReviewList()
    {
        $institute = Auth::guard('center')->user();
        $students = OldStudentfromInstituteNew::where('old_centre', $institute->institute_name)
            ->with('semesterStatuses')
            ->get()
            ->filter(fn ($s) => $s->status === 'approved' && $s->semesterStatuses->contains('marksheet_status', 'rejected'))
            ->sortByDesc(fn ($s) => $s->created_at ? strtotime($s->created_at) : 0)
            ->values()
            ->map(fn ($s) => [
                'enrollment_no'      => $s->enrollment_no,
                'old_name'           => $s->old_name,
                'old_course'         => $s->old_course,
                'rejected_semesters' => $s->semesterStatuses->filter(fn ($sem) => $sem->marksheet_status === 'rejected')->map(fn ($sem) => [
                    'syllabus_year'   => $sem->syllabus_year,
                    'rejected_reason' => $sem->rejected_reason,
                ])->values(),
            ]);

        return response()->json(['status' => 200, 'students' => $students]);
    }

    public function Get226StudentDetails($id)
    {
        $institute = Auth::guard('center')->user();
        $student = OldStudentfromInstituteNew226::where('id', $id)
            ->where('old_centre', $institute->institute_name)
            ->firstOrFail();
        $student->makeVisible('bar_code');

        return response()->json([
            'status' => 200,
            'student' => $student,
            'dob_raw' => $student->getRawOriginal('old_dob'),
        ]);
    }

    public function Update226StudentApplication(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $id = $request->input('s226-student-id');

        $student = OldStudentfromInstituteNew226::where('id', $id)
            ->where('old_centre', $institute->institute_name)
            ->firstOrFail();

        // Rejected applications can be edited and resubmitted — they go back to
        // pending for admin review.
        $wasRejected226 = in_array(strtolower((string) $student->status), ['rejected', 'reject'], true);
        if ($student->status !== null && $student->status !== '' && $student->status !== 'pending' && !$wasRejected226) {
            return response()->json([
                'status' => 400,
                'message' => 'Cannot edit an application that has already been processed.',
            ], 400);
        }

        // Same rules the create (admission) form enforces, so an edit can never
        // leave an application weaker than a fresh submission.
        $validated = $request->validate([
            's226-name' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-fathername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-mothername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            's226-email' => 'required|email',
            's226-mobile-number' => 'required|digits:10',
            's226-aadhaar-no' => 'required|digits:12',
            's226-caste' => 'required',
            's226-gender' => 'required',
            's226-religion' => 'required',
            's226-blood-grp' => 'required',
            's226-course-department' => 'required',
            's226-course' => 'required',
            's226-session' => 'required',
            's226-year' => 'required',
            's226-months' => 'required',
            's226-nationality' => 'required',
            's226-village' => 'required',
            's226-post' => 'required',
            's226-city' => 'required',
            's226-district' => 'required',
            's226-state' => 'required',
            's226-zip' => 'required|digits:6',
            's226-dob' => 'required|date',
            's226-class-tenschoolorinstitution' => 'nullable',
            's226-class-tenboardorcouncil' => 'nullable',
            's226-class-tenfullmarks' => 'nullable',
            's226-class-tenmarksobtained' => 'nullable',
            's226-class-twschoolinstitution' => 'nullable',
            's226-class-twboardorcouncil' => 'nullable',
            's226-class-twfullmarks' => 'nullable',
            's226-class-twmarksobtained' => 'nullable',
            's226-class-professionalinstitution' => 'nullable',
            's226-class-professionalboard' => 'nullable',
            's226-class-professionalfullmarks' => 'nullable',
            's226-class-professionalmarksobtained' => 'nullable',
            // Documents are optional here: each input replaces ONLY its own
            // stored file, and an untouched input keeps the file on record.
            's226-profile-img' => 'nullable|mimes:jpg,jpeg,png,gif|max:300',
            's226-aadhaar-img' => 'nullable|mimes:pdf',
            's226-class-tensupporteddocument' => 'nullable|mimes:pdf,jpg,jpeg,png',
            's226-class-twsupporteddocument' => 'nullable|mimes:pdf,jpg,jpeg,png',
            's226-class-professionalsupporteddocument' => 'nullable|mimes:pdf,jpg,jpeg,png',
        ], [
            's226-name.required' => 'Please Enter Students Name',
            's226-name.regex' => 'Student name should contain only letters and spaces',
            's226-fathername.required' => 'Please Enter Students Father Name',
            's226-fathername.regex' => 'Father name should contain only letters and spaces',
            's226-mothername.required' => 'Please Enter Students Mother Name',
            's226-mothername.regex' => 'Mother name should contain only letters and spaces',
            's226-email.required' => 'Please Enter Students Email',
            's226-email.email' => 'Please Enter Valid Email',
            's226-mobile-number.required' => 'Please Enter Students Mobile Number',
            's226-mobile-number.digits' => 'Please Enter 10 Digit Mobile Number',
            's226-aadhaar-no.required' => 'Please Enter Aadhaar Number',
            's226-aadhaar-no.digits' => 'Please Enter 12 Digit Aadhaar Number',
            's226-caste.required' => 'Please Select Students Caste',
            's226-gender.required' => 'Please Select Students Gender',
            's226-religion.required' => 'Please Select Students Religion',
            's226-blood-grp.required' => 'Please Select Students Blood Group',
            's226-course-department.required' => 'Please Select Students Course Department',
            's226-course.required' => 'Please Select Students Course',
            's226-session.required' => 'Please Select Students Session',
            's226-months.required' => 'Please Select Students Months',
            's226-nationality.required' => 'Please Select Students Nationality',
            's226-dob.required' => 'Please Enter Students Date of Birth',
            's226-dob.date' => 'Please Enter Valid Date of Birth',
            's226-village.required' => 'Please Enter Students Village',
            's226-post.required' => 'Please Enter Students Post',
            's226-city.required' => 'Please Enter Students City',
            's226-district.required' => 'Please Enter Students District',
            's226-state.required' => 'Please Enter Students State',
            's226-zip.required' => 'Please Enter Students Zip',
            's226-zip.digits' => 'Pin code must be 6 digits long.',
            's226-profile-img.mimes' => 'Please upload the profile photo as JPG, PNG or GIF',
            's226-profile-img.max' => 'Profile image must be less than 300KB',
            's226-aadhaar-img.mimes' => 'Please upload the Aadhaar document as PDF',
        ]);

        // ── Create-form rules that also apply to an edit ───────────────────
        // Class 10th mandatory + all-or-nothing 12th/professional sections. The
        // documents already on file count as present, so no section has to be
        // re-uploaded just to save another field.
        $existingDocs = [
            's226-class-tensupporteddocument' => $student->old_class_tensupporteddocument,
            's226-class-twsupporteddocument' => $student->old_class_twsupporteddocument,
            's226-class-professionalsupporteddocument' => $student->old_class_professionalsupporteddocument,
        ];
        if ($academicError = $this->validateAdmissionAcademicDetails($request, 's226', $existingDocs)) {
            return response()->json($academicError, 422);
        }

        // Minimum age: student must be at least 16 years old
        $age = \Carbon\Carbon::parse($validated['s226-dob'])->diffInYears(now());
        if ($age < 16) {
            return response()->json([
                'status' => 422,
                'message' => 'Student must be at least 16 years old. Current age: ' . $age . ' years.',
                'errors' => ['s226-dob' => ['Student must be at least 16 years old.']],
            ], 422);
        }

        // Unique Aadhaar — the same cross-section check the create form runs.
        // This application is excluded from its own search, so saving without
        // touching the Aadhaar is never reported as a duplicate.
        $duplicate = $this->findDuplicateAadhaarAdmission(
            $validated['s226-aadhaar-no'],
            $validated['s226-course'],
            $validated['s226-session'],
            $validated['s226-months'],
            $student->id,
            $student->getTable()
        );
        if ($duplicate) {
            return response()->json([
                'status' => 422,
                'message' => 'A student with this Aadhaar number has already taken admission in this course.',
                'errors' => ['s226-aadhaar-no' => ['A student with this Aadhaar number has already taken admission in this course.']],
            ], 422);
        }

        // No seat gate on the edit form: a pending application occupies no seat,
        // and the seat is checked by the admin at approval time
        // (Approve226StudentAdmission).

        $updateData = [
            'old_name' => $validated['s226-name'],
            'old_fathername' => $validated['s226-fathername'],
            'old_mothername' => $validated['s226-mothername'],
            'old_email' => $validated['s226-email'],
            'old_mobile_number' => $validated['s226-mobile-number'],
            'old_aadhaar_no' => $validated['s226-aadhaar-no'],
            'old_caste' => $validated['s226-caste'],
            'old_gender' => $validated['s226-gender'],
            'old_religion' => $validated['s226-religion'],
            'old_blood_grp' => $validated['s226-blood-grp'],
            'old_course_department' => $validated['s226-course-department'],
            'old_course' => $validated['s226-course'],
            'old_duration' => $validated['s226-course-duration'] ?? $student->old_duration ?? null,
            'old_session' => $validated['s226-session'],
            'year' => $validated['s226-year'],
            'old_months' => $validated['s226-months'],
            'old_nationality' => $validated['s226-nationality'],
            'old_village' => $validated['s226-village'],
            'old_post' => $validated['s226-post'],
            'old_city' => $validated['s226-city'],
            'old_district' => $validated['s226-district'],
            'old_state' => $validated['s226-state'],
            'old_zip' => $validated['s226-zip'],
            'old_dob' => $validated['s226-dob'],
            'old_class_tenschoolorinstitution' => $validated['s226-class-tenschoolorinstitution'] ?? null,
            'old_class_tenboardorcouncil' => $validated['s226-class-tenboardorcouncil'] ?? null,
            'old_class_tenfullmarks' => $validated['s226-class-tenfullmarks'] ?? null,
            'old_class_tenmarksobtained' => $validated['s226-class-tenmarksobtained'] ?? null,
            'old_class_twschoolinstitution' => $validated['s226-class-twschoolinstitution'] ?? null,
            'old_class_twboardorcouncil' => $validated['s226-class-twboardorcouncil'] ?? null,
            'old_class_twfullmarks' => $validated['s226-class-twfullmarks'] ?? null,
            'old_class_twmarksobtained' => $validated['s226-class-twmarksobtained'] ?? null,
            'old_class_professionalinstitution' => $validated['s226-class-professionalinstitution'] ?? null,
            'old_class_professionalboard' => $validated['s226-class-professionalboard'] ?? null,
            'old_class_professionalfullmarks' => $validated['s226-class-professionalfullmarks'] ?? null,
            'old_class_professionalmarksobtained' => $validated['s226-class-professionalmarksobtained'] ?? null,
        ];

        // Uploaded documents — each one replaces ONLY its own stored file, so the
        // profile photo, the Aadhaar PDF and the academic PDFs are independent:
        // the institute can update one, two or all of them, and an input left
        // empty keeps the document already on record.
        foreach ([
            's226-profile-img' => 'old_profile_img',
            's226-aadhaar-img' => 'old_aadhaar_img',
            's226-class-tensupporteddocument' => 'old_class_tensupporteddocument',
            's226-class-twsupporteddocument' => 'old_class_twsupporteddocument',
            's226-class-professionalsupporteddocument' => 'old_class_professionalsupporteddocument',
        ] as $input => $column) {
            if ($request->hasFile($input)) {
                $updateData[$column] = $request->file($input)->store('studentdetails', 'public');
            }
        }

        $student->update($updateData);

        // Resubmission: rejected → pending after an institute edit.
        if (!empty($wasRejected226)) {
        $student->update(['status' => 'pending', 'reject_reason' => null]);
        }

        return response()->json([
            'status' => 200,
            'message' => !empty($wasRejected226)
                ? 'Student 22-26 application resubmitted for approval!'
                : 'Student 22-26 application updated successfully!',
        ]);
    }

    /**
     * 22-26 academics cascade: courses for the selected department
     * (clg_skill_development_22_26, with subject-based fallback like academic-old).
     */
    public function Fetch226CoursesForInstitute(Request $request)
    {
        $request->validate(['department' => 'required|string']);

        $courses = ClgSkillDevelopment226::where('deleted', 0)
            ->where(function ($q) use ($request) {
                $q->where('department', $request->department)
                  ->orWhereHas('subjects', function ($sq) use ($request) {
                      $sq->where('department', $request->department)->where('deleted', 0);
                  });
            })
            ->orderByRaw($this->durationSortSql('duration'))
            ->orderBy('course')
            ->get(['id', 'course', 'short_name', 'duration']);

        // Level-of-Courses restriction (course-name prefix match); no levels
        // assigned → all courses remain visible (fallback).
        $institute = Auth::guard('center')->user();
        if ($institute) {
            $levels = $this->instituteLevelOfCourses($institute);
            $courses = $this->filterCoursesByLevels($courses, $levels);
        }

        return response()->json([
            'status' => 200,
            'course' => $courses,
        ]);
    }

    /**
     * 22-26 academics cascade: batch months for course + session (batch_schedule_22_26).
     */
    public function Fetch226BatchMonthsForInstitute(Request $request)
    {
        $request->validate([
            'department' => 'required|string',
            'course'     => 'required|string',
            'session'    => 'required|string',
        ]);

        $year = $request->query('year');

        // Start from all active batch months for this department + course + session.
        $months = ClgBatchSchedule226::activeMonthsFor(
            $request->department,
            $request->course,
            $request->session
        );

        // When a year is selected, restrict to months that fall inside the
        // intersection of that calendar year and the session's start/end dates.
        if ($year) {
            $allowed = \App\Support\MonthHelper::monthsForSessionYear(
                $request->session, $year, ClgSession226::class
            );
            if ($allowed) {
                $months = array_values(array_filter($months, function ($m) use ($allowed) {
                    return in_array($m, $allowed, true);
                }));
            }
        }

        return response()->json([
            'status' => 200,
            'month'  => $months,
        ]);
    }

    /**
     * 22-26 fee preview for the institute admission form.
     *
     *  - Session marked "current" → NEW fee (old_center_fees_22_26.new_fee)
     *  - Old session / no current set → OLD fee from this institute's allotted
     *    22-26 tier (fee_226_type → old_center_fees_22_26)
     */
    public function Resolve226Fee(Request $request)
    {
        $request->validate([
            'course'   => 'required|string',
            'session'  => 'nullable|string',
            'duration' => 'nullable|string',
        ]);

        $institute = Auth::guard('center')->user();
        $info = \App\Models\OldCenterFee226::resolveInfo(
            $institute,
            $request->course,
            $request->session ?? null,
            $request->duration ?? null
        );

        return response()->json([
            'status'             => 200,
            'fee'                => $info['fee'],
            'fee_label'          => $info['fee_label'],
            'is_current_session' => $info['is_current_session'],
            'has_center_fee'     => $info['has_center_fee'],
        ]);
    }

        public function InstituteFetchAcademicDetails($enrollmentNo)
    {
        // Try direct lookup by enrollment number (e.g. 'G123456789')
        $academic = \App\Models\studentacademicdetails::where('student_enrollment_no_one', $enrollmentNo)
            ->first();
        
        // If not found, the student may have been created without an enrollment_no
        // and academic details were stored under application_no instead.
        // Look up the student to find the correct application_no.
        if (!$academic) {
            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)
                ->orWhere('application_no', $enrollmentNo)
                ->first();
            if ($student && $student->application_no) {
                $academic = \App\Models\studentacademicdetails::where('student_enrollment_no_one', $student->application_no)
                    ->first();
            }
        }

        // Ensure the student record is resolved (needed to derive the qualification level)
        if (!isset($student)) {
            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)
                ->orWhere('application_no', $enrollmentNo)
                ->first();
        }
        
        // Fetch professional/PG details (same fallback logic)
        $pgDetails = \App\Models\StudentAcademicPgDetails::where('student_enrollment_no_two', $enrollmentNo)
            ->first();
        if (!$pgDetails && isset($student) && $student && $student->application_no) {
            $pgDetails = \App\Models\StudentAcademicPgDetails::where('student_enrollment_no_two', $student->application_no)
                ->first();
        }

        // Qualification level of the student's last qualification. Prefer the
        // actual qualification selected during the online application (stored in
        // admission_academicdetails); fall back to the course eligibility
        // requirement when nothing is stored (e.g. admin-created students).
        $applicationNo = $student && $student->application_no ? $student->application_no : $enrollmentNo;
        $storedQualification = \App\Models\AdmissionAcademicDetails::where('application_no', $applicationNo)->value('last_qualification');
        // Institute-created students never reach admission_academicdetails (its
        // application_no is foreign-keyed to online applications), so their
        // qualification comes from the academic row the admission form writes.
        if (!$storedQualification && $academic) {
            $storedQualification = $academic->last_qualification;
        }
        $lastQualification = $storedQualification
            ? $storedQualification
            : ($student && $student->course ? $student->course->choose_eligibility : null);
        $level = $lastQualification
            ? (int) (\App\Models\Eligibility::where('name', $lastQualification)->value('qualification_level') ?? 0)
            : 0;
        
        return response()->json([
            'status' => 200,
            'academic' => [
                'last_qualification' => $lastQualification,
                'level' => $level,
                'class_ten_school' => $academic ? $academic->class_ten_school_institution : null,
                'class_ten_board' => $academic ? $academic->class_ten_board_council : null,
                'class_ten_marks' => $academic ? ($academic->class_ten_marks_obtained . '/' . $academic->class_ten_full_marks) : null,
                'class_ten_doc' => $academic ? $academic->class_ten_supported_document : null,
                'class_tw_school' => $academic ? $academic->class_tw_school_institution : null,
                'class_tw_board' => $academic ? $academic->class_tw_board_council : null,
                'class_tw_marks' => $academic ? ($academic->class_tw_marks_obtained . '/' . $academic->class_tw_full_marks) : null,
                'class_tw_doc' => $academic ? $academic->class_tw_supported_document : null,
                'class_professional_institution' => $pgDetails ? $pgDetails->professionalinstitution : null,
                'class_professional_board' => $pgDetails ? $pgDetails->professionalboard : null,
                'class_professional_marks' => $pgDetails ? ($pgDetails->professionalmarksobtained . '/' . $pgDetails->professionalfullmarks) : null,
                'class_professional_doc' => $pgDetails ? $pgDetails->professionalsupporteddocument : null,
                'master_institution' => $pgDetails ? $pgDetails->masterinstitution : null,
                'master_board' => $pgDetails ? $pgDetails->masterboard : null,
                'master_marks' => $pgDetails ? ($pgDetails->mastermarksobtained . '/' . $pgDetails->masterfullmarks) : null,
                'master_doc' => $pgDetails ? $pgDetails->mastersupporteddocument : null,
            ]
        ]);
    }

    public function GetStudentDetails($id)
    {
        $institute = Auth::guard('center')->user();
        $student = InstituteStudentPersonalDetails::where('id', $id)
            ->where('institute_name', $institute->institute_name)
            ->firstOrFail();

        // Fetch academic details using enrollment_no or application_no. The keys
        // are strings in the DB (they hold G/R-prefixed enrollment numbers too), so
        // compare them as strings — an integer literal would make MySQL compare the
        // whole column numerically and fail on the non-numeric rows.
        $lookupKey = (string) ($student->applicant_enrollment_no ?: $student->application_no);
        $applicationKey = $student->application_no !== null ? (string) $student->application_no : null;
        $academic = \App\Models\studentacademicdetails::where('student_enrollment_no_one', $lookupKey)->first();
        $pgDetails = \App\Models\StudentAcademicPgDetails::where('student_enrollment_no_two', $lookupKey)->first();

        // Fallback: if enrollment_no didn't match, try application_no
        if (!$academic && $applicationKey && $applicationKey !== $lookupKey) {
            $academic = \App\Models\studentacademicdetails::where('student_enrollment_no_one', $applicationKey)->first();
        }
        if (!$pgDetails && $applicationKey && $applicationKey !== $lookupKey) {
            $pgDetails = \App\Models\StudentAcademicPgDetails::where('student_enrollment_no_two', $applicationKey)->first();
        }

        // Last qualification recorded when the admission form was filled in —
        // the edit modal shows exactly what the create form captured instead of
        // an empty field. It sits on the academic row, so an edit can keep it
        // up to date in the same place the admission form writes it.
        $storedQualification = $academic ? $academic->last_qualification : null;

        return response()->json([
            'status' => 200,
            'student' => $student,
            'academic' => $academic,
            'pg_details' => $pgDetails,
            'last_qualification' => $storedQualification,
        ]);
    }

    public function EditInstituteStudent($enrollment)
    {
        $institute = Auth::guard('center')->user();
        $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollment)
            ->where('institute_name', $institute->institute_name)
            ->firstOrFail();
        $allDepartments = CreateDepartment::where('is_visible', true)->get();
        $allSessions = \App\Models\AcademicSession::where('status', 'active')->orderBy('session_name')->get();
        return view('institute.edit-student', compact('student', 'allDepartments', 'allSessions'));
    }

    public function UpdateInstituteStudent(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $id = $request->input('edit-student-id');
        
        $student = InstituteStudentPersonalDetails::where('id', $id)
            ->where('institute_name', $institute->institute_name)
            ->firstOrFail();
        
        // Only allow editing if status is pending or rejected (resubmission)
        $wasRejected = in_array(strtolower((string) $student->status), ['rejected', 'reject'], true);
        if ($student->status !== null && $student->status !== '' && $student->status !== 'pending' && !$wasRejected) {
            return response()->json([
                'status' => 400,
                'message' => 'Cannot edit an application that has already been processed.',
            ], 400);
        }

        // Same rules the create (admission) form enforces, so an edit can never
        // leave an application weaker than a fresh submission.
        $validated = $request->validate([
            'edit-first-name' => 'required|min:2',
            'edit-last-name' => 'required|min:2',
            'edit-father-name' => 'required|min:2',
            'edit-mother-name' => 'required|min:2',
            'edit-mobile' => 'required|numeric|digits:10',
            'edit-email' => 'required|email',
            'edit-dob' => 'required',
            'edit-aadhaar-no' => 'required|numeric|digits:12',
            'edit-caste' => 'required',
            'edit-gender' => 'required',
            'edit-religion' => 'required',
            'edit-physicallychallenged' => 'required',
            'edit-blood-grp' => 'required',
            'edit-nationality' => 'required',
            'edit-village' => 'required',
            'edit-post' => 'required',
            'edit-city' => 'required',
            'edit-district' => 'required',
            'edit-state' => 'required',
            'edit-zip' => 'required|digits:6',
            'edit-department' => 'required',
            'edit-course' => 'required',
            'edit-session' => 'required',
            'edit-year' => 'required',
            'edit-batch' => 'required',
            // Documents are optional here: each input replaces ONLY its own
            // stored file, and an untouched input keeps the file on record.
            'edit-profile-img' => 'nullable|mimes:png,jpg,jpeg|max:300',
            'edit-aadhaar-img' => 'nullable|mimes:pdf',
            'edit-signature-img' => 'nullable|mimes:jpg,png,jpeg|max:300',
        ], [
            'edit-first-name.required' => 'Please enter students first name.',
            'edit-first-name.min' => 'First name should be at least 2 characters.',
            'edit-last-name.required' => 'Please enter students last name.',
            'edit-last-name.min' => 'Last name should be at least 2 characters.',
            'edit-father-name.required' => 'Please enter students father name.',
            'edit-father-name.min' => 'Father name should be at least 2 characters.',
            'edit-mother-name.required' => 'Please enter student mother name.',
            'edit-mother-name.min' => 'Mother name should be at least 2 characters.',
            'edit-mobile.required' => 'Please enter student mobile number.',
            'edit-mobile.numeric' => 'Mobile number should be numeric.',
            'edit-mobile.digits' => 'Mobile number should be at least 10 digits.',
            'edit-email.required' => 'Please enter student email id.',
            'edit-email.email' => 'Invalid email id.',
            'edit-dob.required' => 'Please enter DOB.',
            'edit-aadhaar-no.required' => 'Please enter student aadhaar number.',
            'edit-aadhaar-no.numeric' => 'Aadhaar number should be numeric.',
            'edit-aadhaar-no.digits' => 'Aadhaar number should 12 digits long.',
            'edit-caste.required' => 'Please select student caste.',
            'edit-gender.required' => 'Please select student gender.',
            'edit-religion.required' => 'Please select student religion.',
            'edit-physicallychallenged.required' => 'Please select student physically challenged status.',
            'edit-blood-grp.required' => 'Please select student blood group.',
            'edit-nationality.required' => 'Please select student nationality.',
            'edit-village.required' => 'Please enter student village.',
            'edit-post.required' => 'Please enter student post.',
            'edit-city.required' => 'Please enter student city.',
            'edit-district.required' => 'Please enter student district.',
            'edit-state.required' => 'Please enter student state.',
            'edit-zip.required' => 'Please enter student zip.',
            'edit-zip.digits' => 'Pin code must be 6 digits long.',
            'edit-department.required' => 'Please select student course department.',
            'edit-course.required' => 'Please select student course.',
            'edit-session.required' => 'Please select student session.',
            'edit-year.required' => 'Please select student year.',
            'edit-batch.required' => 'Please select student months.',
            'edit-profile-img.mimes' => 'Only png, jpg, jpeg file is allowed.',
            'edit-profile-img.max' => 'Profile image must be less than 300KB',
            'edit-aadhaar-img.mimes' => 'Please upload the Aadhaar document as PDF',
            'edit-signature-img.mimes' => 'Signature must be a png, jpg or jpeg file.',
            'edit-signature-img.max' => 'Signature image must be less than 300KB',
        ]);

        // Unique Aadhaar — the same cross-section check the create form runs.
        // This application is excluded from its own search, so saving without
        // touching the Aadhaar is never reported as a duplicate.
        $duplicate = $this->findDuplicateAadhaarAdmission(
            $validated['edit-aadhaar-no'],
            $validated['edit-course'],
            $validated['edit-session'],
            $validated['edit-batch'],
            $student->id,
            $student->getTable()
        );
        if ($duplicate) {
            return response()->json([
                'status' => 422,
                'message' => 'A student with this Aadhaar number has already taken admission in this course.',
                'errors' => ['edit-aadhaar-no' => ['A student with this Aadhaar number has already taken admission in this course.']],
            ], 422);
        }

        // No seat gate on the edit form: a pending application occupies no seat,
        // and the seat is checked by the admin at approval time
        // (ApprovecenterAdmission).

        $updateData = [
            'applicant_first_name' => $validated['edit-first-name'],
            'applicant_last_name' => $validated['edit-last-name'],
            'applicant_father_name' => $validated['edit-father-name'],
            'applicant_mother_name' => $validated['edit-mother-name'],
            'applicant_mobile_no' => $validated['edit-mobile'],
            'applicant_email_id' => $validated['edit-email'],
            'applicant_dob' => $validated['edit-dob'],
            'applicant_aadhaar_no' => $validated['edit-aadhaar-no'],
            'applicant_caste' => $validated['edit-caste'],
            'applicant_gender' => $validated['edit-gender'],
            'applicant_religion' => $validated['edit-religion'],
            'applicant_physicallychallenged' => $validated['edit-physicallychallenged'],
            'applicant_blood_grp' => $validated['edit-blood-grp'],
            'applicant_nationality' => $validated['edit-nationality'],
            'applicant_village' => $validated['edit-village'],
            'applicant_post' => $validated['edit-post'],
            'applicant_city' => $validated['edit-city'],
            'applicant_district' => $validated['edit-district'],
            'applicant_state' => $validated['edit-state'],
            'applicant_zip' => $validated['edit-zip'],
            'applicant_course_department' => $validated['edit-department'],
            'applicant_course' => $validated['edit-course'],
            'applicant_course_session' => $validated['edit-session'],
            'applicant_course_year' => $validated['edit-year'],
            'applicant_course_month' => $validated['edit-batch'],
        ];

        if ($request->hasFile('edit-profile-img')) {
            $updateData['applicant_profile'] = $request->file('edit-profile-img')->store('studentdetails', 'public');
        }
        if ($request->hasFile('edit-aadhaar-img')) {
            $updateData['applicant_aadhaar'] = $request->file('edit-aadhaar-img')->store('studentdetails', 'public');
        }
        if ($request->hasFile('edit-signature-img')) {
            $updateData['applicant_signature'] = $request->file('edit-signature-img')->store('studentdetails', 'public');
        }

        $student->update($updateData);

        // Resubmission: rejected → pending after an institute edit.
        if (!empty($wasRejected)) {
            $student->update(['status' => 'pending', 'rejected_reason' => null]);
        }

        return response()->json([
            'status' => 200,
            'message' => !empty($wasRejected)
                ? 'Student application resubmitted for approval!'
                : 'Student application updated successfully!',
        ]);
    }

    public function UpdateStudentAcademicDetails(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $id = $request->input('edit-student-id');

        $student = InstituteStudentPersonalDetails::where('id', $id)
            ->where('institute_name', $institute->institute_name)
            ->firstOrFail();

        if ($student->status !== null && $student->status !== '' && $student->status !== 'pending') {
            return response()->json([
                'status' => 400,
                'message' => 'Cannot edit academic details of a processed application.',
            ], 400);
        }

        // Use enrollment_no or fallback to application_no for linking academic
        // records — always as a string (see GetStudentDetails).
        $linkKey = (string) ($student->applicant_enrollment_no ?: $student->application_no);
        $applicationKey = $student->application_no !== null ? (string) $student->application_no : null;

        // Upsert basic academic details (class 10 & 12)
        $academicData = [
            'class_ten_school_institution'  => $request->input('edit-class-ten-school'),
            'class_ten_board_council'       => $request->input('edit-class-ten-board'),
            'class_ten_full_marks'          => $request->input('edit-class-ten-fullmarks'),
            'class_ten_marks_obtained'      => $request->input('edit-class-ten-marksobtained'),
            'class_tw_school_institution'   => $request->input('edit-class-twelve-school'),
            'class_tw_board_council'        => $request->input('edit-class-twelve-board'),
            'class_tw_full_marks'           => $request->input('edit-class-twelve-fullmarks'),
            'class_tw_marks_obtained'       => $request->input('edit-class-twelve-marksobtained'),
        ];

        if ($request->hasFile('edit-class-ten-doc')) {
            $academicData['class_ten_supported_document'] = $request->file('edit-class-ten-doc')->store('studentdetails', 'public');
        }
        if ($request->hasFile('edit-class-twelve-doc')) {
            $academicData['class_tw_supported_document'] = $request->file('edit-class-twelve-doc')->store('studentdetails', 'public');
        }

        // The academic row is created under the application number and the student
        // may only get an enrollment number later (on approval), so the row can sit
        // under either key. Look under both — exactly the way the read side
        // (GetStudentDetails) resolves it — otherwise an edit writes a SECOND,
        // invisible row and the modal appears to save nothing.
        $existingAcademic = \App\Models\studentacademicdetails::where('student_enrollment_no_one', $linkKey)->first();
        if (!$existingAcademic && $applicationKey && $applicationKey !== $linkKey) {
            $existingAcademic = \App\Models\studentacademicdetails::where('student_enrollment_no_one', $applicationKey)->first();
        }

        // The qualification the modal shows is kept in the same place the
        // admission form writes it, so the next time the modal opens the field is
        // filled with what was recorded (an edit can correct it too).
        $editQualification = trim((string) $request->input('edit-last-qualification', ''));
        if ($editQualification !== '') {
            if ($existingAcademic) {
                $existingAcademic->update(['last_qualification' => $editQualification]);
            } else {
                $existingAcademic = \App\Models\studentacademicdetails::create([
                    'student_enrollment_no_one' => $linkKey,
                    'last_qualification' => $editQualification,
                ]);
            }
        }

        // An input left empty arrives as '' while the marks columns are numeric,
        // so writing it as-is failed the whole academic save (the personal details
        // were already saved by then, and the modal reported a partial failure).
        // "Not provided" is stored as NULL instead.
        $normaliseAcademic = fn (array $data): array => array_map(
            fn ($value) => is_string($value) && trim($value) === '' ? null : $value,
            $data
        );
        $academicData = $normaliseAcademic($academicData);

        // Only touch the stored academic fields when the modal actually carried
        // academic data. An all-empty form used to write empty values over the
        // record (or create a blank row), which is why the marks and documents
        // came back empty after an edit.
        $hasBasicAcademicInput = collect($academicData)
            ->contains(fn ($value) => $value !== null && trim((string) $value) !== '');

        if ($hasBasicAcademicInput && $existingAcademic) {
            $existingAcademic->update($academicData);
        } elseif ($hasBasicAcademicInput) {
            $academicData['student_enrollment_no_one'] = $linkKey;
            \App\Models\studentacademicdetails::create($academicData);
        }

        // Upsert PG details
        $pgData = [
            'professionalinstitution'     => $request->input('edit-professional-institution'),
            'professionalboard'           => $request->input('edit-professional-board'),
            'professionalfullmarks'       => $request->input('edit-professional-fullmarks'),
            'professionalmarksobtained'   => $request->input('edit-professional-marksobtained'),
            // Master block (Level 5 - Graduation + Master)
            'masterinstitution'           => $request->input('edit-master-institution'),
            'masterboard'                 => $request->input('edit-master-board'),
            'masterfullmarks'             => $request->input('edit-master-fullmarks'),
            'mastermarksobtained'         => $request->input('edit-master-marksobtained'),
        ];

        if ($request->hasFile('edit-professional-doc')) {
            $pgData['professionalsupporteddocument'] = $request->file('edit-professional-doc')->store('studentdetails', 'public');
        }
        if ($request->hasFile('edit-master-doc')) {
            $pgData['mastersupporteddocument'] = $request->file('edit-master-doc')->store('studentdetails', 'public');
        }

        $pgData = $normaliseAcademic($pgData);

        $existingPg = \App\Models\StudentAcademicPgDetails::where('student_enrollment_no_two', $linkKey)->first();
        // Same key drift as the basic block: the PG row may live under the
        // application number while the student now carries an enrollment number.
        if (!$existingPg && $applicationKey && $applicationKey !== $linkKey) {
            $existingPg = \App\Models\StudentAcademicPgDetails::where('student_enrollment_no_two', $applicationKey)->first();
        }
        // Only save PG if at least one field is filled
        if ($request->filled('edit-professional-institution') || $request->filled('edit-professional-board') ||
            $request->filled('edit-professional-fullmarks') || $request->filled('edit-professional-marksobtained') ||
            $request->hasFile('edit-professional-doc') ||
            $request->filled('edit-master-institution') || $request->filled('edit-master-board') ||
            $request->filled('edit-master-fullmarks') || $request->filled('edit-master-marksobtained') ||
            $request->hasFile('edit-master-doc')) {
            if ($existingPg) {
                $existingPg->update($pgData);
            } else {
                $pgData['student_enrollment_no_two'] = $linkKey;
                \App\Models\StudentAcademicPgDetails::create($pgData);
            }
        }

        return response()->json([
            'status' => 200,
            'message' => 'Academic details updated successfully!',
        ]);
    }

    public function AddInstituteStudentPersonalDetails(Request $request)
    {
        // No seat gate here on purpose: an institute may always submit a new
        // student admission, even for a batch whose seats are full or whose seat
        // limit is not created yet. The application is saved as PENDING and the
        // seat is checked by the admin at approval time (ApprovecenterAdmission).
        $getData = $request->validate(
            [
                'applicant-first-name' => 'required|min:2',
                'applicant-last-name' => 'required|min:2',
                'applicant-father-name' => 'required|min:2',
                'applicant-mother-name' => 'required|min:2',
                'applicant-mobile-no' => 'required|numeric|digits:10',
                'applicant-email-id' => 'required|email',
                'applicant-aadhaar-no' => 'required|numeric|digits:12',
                'applicant-caste' => 'required',
                'applicant-gender' => 'required',
                'applicant-religion' => 'required',
                'applicant-physicallychallenged' => 'required',
                'applicant-blood-grp' => 'required',
                'applicant-course-department' => 'required',
                'applicant-course' => 'required',
                'applicant-course-duration' => 'nullable',
                'applicant-months' => 'required',
                'applicant-year' => 'required',
                'applicant-session' => 'required',
                'applicant-nationality' => 'required',
                'applicant-village' => 'required',
                'applicant-post' => 'required',
                'applicant-district' => 'required',
                'applicant-state' => 'required',
                'applicant-city' => 'required',
                'applicant-zip' => 'required|digits:6',
                'applicant-dob' => 'required',
                'applicant-profile-img' => 'required|mimes:png,jpg,jpeg|max:300',
                'applicant-aadhaar-img' => 'required|mimes:pdf',
                'applicant-category-document' =>
                    'required_unless:applicant-caste,Unreversed|mimes:pdf|max:300',
                'applicant-disability-document' =>
                    'required_if:applicant-physicallychallenged,Yes|mimes:pdf|max:300',
                'applicant-signature' => 'required|mimes:jpg,png,jpeg|max:300',
                'applicant-centre' => 'required',
            ],
            [
                'applicant-first-name.required' => 'Please enter students first name.',
                'applicant-first-name.min' => 'First name should be at least 2 characters.',
                'applicant-last-name.required' => 'Please enter students last name.',
                'applicant-last-name.min' => 'Last name should be at least 2 characters.',
                'applicant-father-name.required' => 'Please enter students father name.',
                'applicant-father-name.min' => 'Father name should be at least 2 characters.',
                'applicant-mother-name.required' => 'Please enter student mother name.',
                'applicant-mother-name.min' => 'Mother name should be at least 2 characters.',
                'applicant-mobile-no.required' => 'Please enter student mobile number.',
                'applicant-mobile-no.numeric' => 'Mobile number should be numeric.',
                'applicant-mobile-no.digits' => 'Mobile number should be at least 10 digits.',
                'applicant-email-id.required' => 'Please enter student email id.',
                'applicant-email-id.email' => 'Invalid email id.',
                'applicant-aadhaar-no.required' => 'Please enter student aadhaar number.',
                'applicant-aadhaar-no.numeric' => 'Aadhaar number should be numeric.',
                'applicant-aadhaar-no.digits' => 'Aadhaar number should 12 digits long.',
                'applicant-caste.required' => 'Please select student caste.',
                'applicant-gender.required' => 'Please select student gender.',
                'applicant-religion.required' => 'Please select student religion.',
                'applicant-physicallychallenged.required' => 'Please select student physically challenged status.',
                'applicant-blood-grp.required' => 'Please select student blood group.',
                'applicant-course-department.required' => 'Please select student course department.',
                'applicant-course.required' => 'Please select student course.',
                'applicant-months.required' => 'Please select student months.',
                'applicant-year.required' => 'Please select student year.',
                'applicant-session.required' => 'Please select student session.',
                'applicant-nationality.required' => 'Please select student nationality.',
                'applicant-district.required' => 'Please enter student district.',
                'applicant-village.required' => 'Please enter student village.',
                'applicant-post.required' => 'Please enter student post.',
                'applicant-state.required' => 'Please enter student state.',
                'applicant-city.required' => 'Please enter student city.',
                'applicant-zip.required' => 'Please enter student zip.',
                'applicant-zip.digits' => 'Pin code must be 6 digits long.',
                'applicant-dob.required' => 'Please enter DOB.',
                'applicant-profile-img.required' => 'Please upload student profile image.',
                'applicant-profile-img.mimes' => 'Only png, jpg, jpeg file is allowed.',
                'applicant-profile-img.max' => 'File size should not be greater than 300KB.',
                'applicant-aadhaar-img.required' => 'Please upload student aadhaar.',
                'applicant-aadhaar-img.mimes' => 'Only pdf file is allowed.',
                'applicant-signature.required' => 'Please upload student signature.',
                'applicant-signature.mimes' => 'Only jpg, png, jpeg files are allowed for signature.',
                'applicant-signature.max' => 'Signature size should not be greater than 300KB.',
                'applicant-centre.required' => 'Please select student centre.',
            ]
        );

        $duplicate = $this->findDuplicateAadhaarAdmission(
            $getData['applicant-aadhaar-no'],
            $getData['applicant-course'],
            $getData['applicant-session'],
            $getData['applicant-months']
        );
        if ($duplicate) {
            return response()->json([
                'status' => 422,
                'message' => 'A student with this Aadhaar number has already taken admission in this course.',
                'errors' => ['applicant-aadhaar-no' => ['A student with this Aadhaar number has already taken admission in this course.']],
            ], 422);
        }

        $matchData = [
            'application_no' => $this->uniqueApplicationNo(),
            'applicant_first_name' => $getData['applicant-first-name'],
            'applicant_last_name' => $getData['applicant-last-name'],
            'applicant_father_name' => $getData['applicant-father-name'],
            'applicant_mother_name' => $getData['applicant-mother-name'],
            'applicant_mobile_no' => $getData['applicant-mobile-no'],
            'applicant_email_id' => $getData['applicant-email-id'],
            'applicant_aadhaar_no' => $getData['applicant-aadhaar-no'],
            'applicant_caste' => $getData['applicant-caste'],
            'applicant_gender' => $getData['applicant-gender'],
            'applicant_religion' => $getData['applicant-religion'],
            'applicant_physicallychallenged' => $getData['applicant-physicallychallenged'],
            'applicant_blood_grp' => $getData['applicant-blood-grp'],
            'applicant_course_department' => $getData['applicant-course-department'],
            'applicant_course' => $getData['applicant-course'],
            'applicant_course_duration' => $getData['applicant-course-duration'] ?? null,
            'applicant_course_month' => $getData['applicant-months'],
            'applicant_course_session' => $getData['applicant-session'],
            'applicant_course_year' => $getData['applicant-year'] ?? null,
            'applicant_post' => $getData['applicant-post'],
            'applicant_state' => $getData['applicant-state'],
            'applicant_nationality' => $getData['applicant-nationality'],
            'applicant_district' => $getData['applicant-district'],
            'applicant_village' => $getData['applicant-village'],
            'applicant_city' => $getData['applicant-city'],
            'applicant_zip' => $getData['applicant-zip'],
            'applicant_dob' => $getData['applicant-dob'],
            'institute_name' => $getData['applicant-centre'],
        ];

        if ($request->hasFile('applicant-profile-img')) {
            $matchData['applicant_profile'] = $request->file('applicant-profile-img')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-aadhaar-img')) {
            $matchData['applicant_aadhaar'] = $request->file('applicant-aadhaar-img')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-category-document')) {
            $matchData['category_document'] = $request->file('applicant-category-document')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-disability-document')) {
            $matchData['disability_document'] = $request->file('applicant-disability-document')->store('studentdetails', 'public');
        }

        if ($request->hasFile('applicant-signature')) {
            $matchData['applicant_signature'] = $request->file('applicant-signature')->store('studentdetails', 'public');
        }

        // Submission is always allowed even with zero wallet balance — the wallet
        // is checked (and blocked) at admin approval time, same as old/22-26 students.
        // Still warn the institute up front if its wallet can't cover this course.
        $walletWarning = null;
        $currentInstitute = Auth::guard('center')->user();
        $courseFees = \App\Models\CenterFee::resolveForAdmission(
            $currentInstitute,
            $getData['applicant-course'],
            $getData['applicant-session'] ?? null,
            $getData['applicant-course-duration'] ?? null
        );

        if ($courseFees > 0) {
            $walletService = new WalletService();
            if (!$walletService->hasSufficientBalance($currentInstitute->id, $courseFees)) {
                $currentBalance = $walletService->getOrCreateWallet($currentInstitute->id)->balance;
                $walletWarning = "Your institute wallet balance is insufficient for this course (Balance: ₹{$currentBalance}, Required: ₹{$courseFees}). The application has been submitted, but approval will be blocked until you top up your wallet.";
            }
        }

        // Enrollment generated only after admin approval — keep null on submit.
        $matchData['applicant_enrollment_no'] = null;
        // This is only step 1 of 2: the application is not submitted until the
        // academic step is saved (AddStudentAcademicBasicDetails flips it to
        // 'pending'). Keeping it as a DRAFT stops an incomplete application
        // from showing up as pending / adding to the amount due.
        $matchData['status'] = 'draft';

        // Re-submitting the personal step (e.g. after a page refresh) updates
        // this institute's own unfinished draft instead of stacking a second
        // application, so the academic step still links to the same record.
        $draft = InstituteStudentPersonalDetails::where('institute_name', $getData['applicant-centre'])
            ->where('applicant_aadhaar_no', $getData['applicant-aadhaar-no'])
            ->where('applicant_course', $getData['applicant-course'])
            ->where('applicant_course_session', $getData['applicant-session'])
            ->where('applicant_course_month', $getData['applicant-months'])
            ->where('status', 'draft')
            ->first();

        if ($draft) {
            unset($matchData['application_no']);
            $draft->update($matchData);
            $student = $draft;
        } else {
            $student = InstituteStudentPersonalDetails::create($matchData);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Personal details saved. Complete the academic details to submit the application.',
            'enrollment_no' => $student->applicant_enrollment_no,
            'application_no' => $student->application_no,
            'wallet_warning' => $walletWarning,
        ]);
    }

    /**
     * SQL fragment mapping a duration string ("3 Months", "1 Year", "1 Year 6 Months")
     * to an ascending month-count sort key so courses list 1 Month → 3 Months →
     * 6 Months → 1 Year → 2 Years … Unrecognised values go to the end.
     * MariaDB-compatible (CAST/SUBSTRING_INDEX, no REGEXP_SUBSTR).
     */
    private function durationSortSql(string $column): string
    {
        return "CASE " .
            "WHEN {$column} LIKE '%year%' AND {$column} LIKE '%month%' " .
            "  THEN CAST({$column} AS UNSIGNED) * 12 + CAST(SUBSTRING_INDEX(SUBSTRING_INDEX({$column}, ' ', -2), ' ', 1) AS UNSIGNED) " .
            "WHEN {$column} LIKE '%year%' " .
            "  THEN CAST({$column} AS UNSIGNED) * 12 " .
            "WHEN {$column} LIKE '%month%' " .
            "  THEN CAST({$column} AS UNSIGNED) " .
            "ELSE 999999 END ASC";
    }

    public function CourseFetchInstitute(Request $request)
    {
        $request->validate([
            'department' => 'required',
        ]);

        $dept = CreateDepartment::firstWhere('academic_department_name', $request->department);
        $regularCourses = $dept
            ? $dept->courses()
                ->orderByRaw($this->durationSortSql('choose_duration'))
                ->orderBy('academic_course_name')
                ->get()
                ->toArray()
            : [];

        // University courses assigned to this department
        $uniCourses = \App\Models\ClgUniversityCourse::where('department', $request->department)
            ->where('deleted', 0)
            ->orderBy('course')
            ->get()
            ->map(function ($uc) {
                return [
                    'academic_course_name' => trim($uc->course),
                    'choose_eligibility'   => $uc->eligibility,
                    'choose_duration'      => $uc->duration,
                    'academic_total_fees'  => $uc->student_fees,
                    'academic_admission_fees' => $uc->admission_fees,
                    'academic_registration_fees' => 0,
                    'academic_semoryearly_fees' => $uc->center_new_student_fees,
                    'is_university_course' => true,
                ];
            })
            ->toArray();

        $result = array_merge($regularCourses, $uniCourses);

        // Level-of-Courses restriction: only courses whose name starts with a
        // level assigned to this institute (affiliation details). Institutes
        // without any assigned levels keep seeing all courses (fallback).
        $institute = Auth::guard('center')->user();
        if ($institute) {
            $levels = $this->instituteLevelOfCourses($institute);
            $result = $this->filterCoursesByLevels(collect($result), $levels)->all();
        }

        if (count($result) > 0) {
            return response()->json([
                'status' => 200,
                'course' => $result,
            ]);
        } else {
            return response()->json([
                'status' => 200,
                'course' => [],
                'message' => 'No Course Found!'
            ]);
        }
    }

    /**
     * Fetch courses for a department that have at least 1 enrolled student in this institute
     */
    public function InstituteDatesheetCourses(Request $request)
    {
        $request->validate(['department' => 'required']);
        
        $institute = Auth::guard('center')->user();
        $department = $request->department;
        
        // Get courses where this institute has at least 1 student (new + old + 226) in this department
        $enrolledCourses = $this->getInstituteEnrolledCourses($institute->institute_name, $department);
        
        // Get the full course objects for these courses
        $courses = CreateCourse::whereIn('academic_course_name', $enrolledCourses)->get();
        
        return response()->json([
            'status' => 200,
            'course' => $courses,
        ]);
    }

    /**
     * Get distinct course names where the institute has at least 1 new student
     * in the given department.
     */
    private function getInstituteEnrolledCourses(string $instituteName, string $department): array
    {
        return InstituteStudentPersonalDetails::where('institute_name', $instituteName)
            ->where('applicant_course_department', $department)
            ->pluck('applicant_course')
            ->filter()
            ->values()
            ->toArray();
    }

    public function EditMarksheetInstitute(string $enrollmentno)
    {
        $data          = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->firstOrFail();
        $noMarksheet   = $this->departmentHasNoMarksheet($data);
        $previousResult = $data->marksheets;
        // Guard against a missing course relationship (e.g. course renamed/deleted)
        $courses = $data->course
            ? $data->course->syllabuses()->orderBy('year')->orderBy('semester')->get()->groupBy(function ($s) {
                return $s->semester ?: ($s->year ?: 'Final');
            })
            : collect();
        $semesterStatuses = $data->semesterStatuses->keyBy('syllabus_year');
        $timelineInfo = $this->getCourseTimeline($data);
        return view('institute.marksheet-edit-page', compact('data', 'courses', 'previousResult', 'semesterStatuses', 'timelineInfo', 'noMarksheet'));
    }

    public function Institutemarksheet($enrollmentno)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $students        = $studentsprofile->marksheets;
        $groupedByYear   = $students->groupBy('syllabus_year');
        $course          = $studentsprofile->course;
        $student         = $students->first();
        $sign            = AddSign::first();
        return view('institute.marksheet', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetsecond($enrollmentno)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $students        = $studentsprofile->marksheets;
        $groupedByYear   = $students->groupBy('syllabus_year');
        $course          = $studentsprofile->course;
        $student         = $students->first();
        $sign            = AddSign::first();
        return view('institute.marksheet-second-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetthird($enrollmentno)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $students        = $studentsprofile->marksheets;
        $groupedByYear   = $students->groupBy('syllabus_year');
        $course          = $studentsprofile->course;
        $student         = $students->first();
        $sign            = AddSign::first();
        return view('institute.marksheet-third-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function Institutemarksheetfourth($enrollmentno)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->first();
        $students        = $studentsprofile->marksheets;
        $groupedByYear   = $students->groupBy('syllabus_year');
        $course          = $studentsprofile->course;
        $student         = $students->first();
        $sign            = AddSign::first();
        return view('institute.marksheet-fourth-year', compact('groupedByYear', 'student', 'studentsprofile', 'course', 'sign'));
    }

    public function InstituteMarksheetEntry(Request $request)
    {
        $studentName     = $request->input('edit-student-name');
        $fatherName      = $request->input('edit-student-father-name');
        $enrollmentNo    = $request->input('edit-student-enrollment-no');

        // Guard: prevent editing if marksheet is already approved
        $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        if ($student && $student->marksheet_status === 'approved') {
            return redirect()->back()->with('error', 'Cannot edit marksheet - it has been approved by admin.');
        }

        // Department without marksheet (different certificate): legacy entry is blocked.
        if ($this->departmentHasNoMarksheet($student)) {
            return redirect()->back()->with('error', 'This department does not have a marksheet (students receive a different certificate).');
        }

        $courseName      = $request->input('edit-student-course-name');
        $generalDate     = $request->input('main-date-of-issue');
        $generalExamHeld = $request->input('main-exam-held');

        $syllabusYears = $request->input('syllabus_years', []);

        foreach ($syllabusYears as $semester) {
            $document = app(StudentDocumentService::class)->issue(
                $enrollmentNo, 'institute', 'marksheet', (string) $semester, 'MS'
            );
            $subjects           = $request->input("edit-student-subject.$semester", []);
            $theoryMaxMarks     = $request->input("edit-student-theory-total-marks.$semester", []);
            $practicalMaxMarks  = $request->input("edit-student-practical-total-marks.$semester", []);
            $theoryMarks        = $request->input("edit-student-theory-marks.$semester", []);
            $practicalMarks     = $request->input("edit-student-practical-marks.$semester", []);
            $totalMarks         = $request->input("edit-student-total-marks.$semester", []);
            $results            = $request->input("edit-student-result-marks.$semester", []);
            $grades             = $request->input("edit-student-grade-marks.$semester", []);
            $gradePoints        = $request->input("edit-student-grade-points.$semester", []);
            $dateOfIssueBySem   = $request->input("edit-student-date-of-issue-by-year.$semester");
            $examHeldBySem      = $request->input("edit-student-exam-held-by-year.$semester");

            foreach ($subjects as $index => $subject) {
                if (empty($subject)) continue;

                if (
                    empty($theoryMarks[$index]) &&
                    empty($practicalMarks[$index]) &&
                    empty($totalMarks[$index]) &&
                    empty($results[$index]) &&
                    empty($grades[$index]) &&
                    empty($gradePoints[$index])
                ) {
                    continue;
                }

                $existing = MarksheetSubmit::where('enrollment_no', $enrollmentNo)
                    ->where('syllabus_year', $semester)
                    ->where('subject_name', $subject)
                    ->first();

                $serialNo = $document->serial_no;
                $barCode  = $document->barcode_value;

                MarksheetSubmit::updateOrCreate(
                    [
                        'enrollment_no' => $enrollmentNo,
                        'syllabus_year' => $semester,
                        'subject_name'  => $subject,
                    ],
                    [
                        'student_name'        => $studentName,
                        'father_name'         => $fatherName,
                        'course_name'         => $courseName,

                        'main_dateofissue'    => $generalDate,
                        'main_examheld'       => $generalExamHeld,

                        'theory_max_marks'    => $theoryMaxMarks[$index] ?? null,
                        'practical_max_marks' => $practicalMaxMarks[$index] ?? null,
                        'theory_marks'        => $theoryMarks[$index] ?? null,
                        'practical_marks'     => $practicalMarks[$index] ?? null,
                        'total_marks'         => $totalMarks[$index] ?? null,
                        'result'              => $results[$index] ?? null,
                        'grade'               => $grades[$index] ?? null,
                        'grade_point'         => $gradePoints[$index] ?? null,

                        'exam_held_date'      => $examHeldBySem,
                        'date_of_issue'       => $dateOfIssueBySem,
                        'serial_no'           => $serialNo,
                        'bar_code'            => $barCode,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Marks saved successfully!');
    }

    /**
     * True when the student's course belongs to a department flagged
     * "No Marksheet" — those students receive a different certificate, so
     * institutes cannot enter or submit marksheets for them.
     */
    private function departmentHasNoMarksheet($student): bool
    {
        if (!$student || !$student->course || !$student->course->department) {
            return false;
        }

        return CreateDepartment::where('academic_department_name', $student->course->department)
            ->where('no_marksheet', 1)
            ->exists();
    }

    /**
     * AJAX: Save marks for one specific semester
     */
    public function SaveSemesterMarks(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            return response()->json(['status' => 404, 'message' => 'Student not found.'], 404);
        }

        // Department without marksheet (different certificate): marks entry is blocked.
        if ($this->departmentHasNoMarksheet($student)) {
            return response()->json(['status' => 403, 'message' => 'This department does not have a marksheet (students receive a different certificate). Marks entry is not available.'], 403);
        }

        $semSem = MarksheetSemester::firstOrNew([
            'enrollment_no' => $enrollmentNo,
            'syllabus_year' => $syllabusYear,
        ]);
        if ($semSem->marksheet_status === 'approved') {
            return response()->json(['status' => 400, 'message' => 'Cannot edit — semester marksheet is already approved.'], 400);
        }
        if ($semSem->marksheet_status === 'submitted') {
            return response()->json(['status' => 400, 'message' => 'Cannot edit — semester is awaiting admin review.'], 400);
        }

        $studentName  = $request->input('student_name');
        $fatherName   = $request->input('father_name');
        $courseName   = $request->input('course_name');
        $subjects     = $request->input('subjects', []);
        $theoryMax    = $request->input('theory_max_marks', []);
        $practicalMax = $request->input('practical_max_marks', []);
        $theoryMarks  = $request->input('theory_marks', []);
        $practicalMks = $request->input('practical_marks', []);
        $totalMarks   = $request->input('total_marks', []);
        $results      = $request->input('result', []);
        $grades       = $request->input('grade', []);
        $gradePoints  = $request->input('grade_point', []);

        // Sanitize NA / N.A. / XX / N/A values to null for integer columns
        $sanitizeNa = fn($v) => (is_string($v) && preg_match('/^(n\.?\/?a\.?|xx|na\.?|n\/a)$/i', trim($v))) ? null : $v;
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $theoryMax[$idx]    = $sanitizeNa($theoryMax[$idx] ?? null);
            $practicalMax[$idx] = $sanitizeNa($practicalMax[$idx] ?? null);
            $theoryMarks[$idx]  = $sanitizeNa($theoryMarks[$idx] ?? null);
            $practicalMks[$idx] = $sanitizeNa($practicalMks[$idx] ?? null);
        }

        // Max-marks validation: marks must not exceed the subject's max (NA components skipped)
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $tMaxRaw = $theoryMax[$idx] ?? null;
            $pMaxRaw = $practicalMax[$idx] ?? null;
            $tMarksRaw = $theoryMarks[$idx] ?? null;
            $pMarksRaw = $practicalMks[$idx] ?? null;
            $tMax = (is_numeric($tMaxRaw) && $tMaxRaw > 0) ? (float) $tMaxRaw : null;
            $pMax = (is_numeric($pMaxRaw) && $pMaxRaw > 0) ? (float) $pMaxRaw : null;
            $tMarks = is_numeric($tMarksRaw) ? (float) $tMarksRaw : null;
            $pMarks = is_numeric($pMarksRaw) ? (float) $pMarksRaw : null;
            if ($tMax !== null && $tMarks !== null && $tMarks > $tMax) {
                return response()->json(['status' => 422, 'message' => "Theory marks for '{$subject}' cannot exceed {$tMax}."], 422);
            }
            if ($pMax !== null && $pMarks !== null && $pMarks > $pMax) {
                return response()->json(['status' => 422, 'message' => "Practical marks for '{$subject}' cannot exceed {$pMax}."], 422);
            }
        }

        $document = app(StudentDocumentService::class)->issue(
            $enrollmentNo, 'institute', 'marksheet', (string) $syllabusYear, 'MS'
        );

        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            if (empty($theoryMarks[$idx]) && empty($practicalMks[$idx]) && empty($totalMarks[$idx])) continue;

            $existing = MarksheetSubmit::where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $syllabusYear)
                ->where('subject_name', $subject)
                ->first();

            $serialNo = $document->serial_no;
            $barCode  = $document->barcode_value;

            MarksheetSubmit::updateOrCreate(
                [
                    'enrollment_no' => $enrollmentNo,
                    'syllabus_year' => $syllabusYear,
                    'subject_name'  => $subject,
                ],
                [
                    'student_name'        => $studentName,
                    'father_name'         => $fatherName,
                    'course_name'         => $courseName,
                    'theory_max_marks'    => $theoryMax[$idx] ?? null,
                    'practical_max_marks' => $practicalMax[$idx] ?? null,
                    'theory_marks'        => $theoryMarks[$idx] ?? null,
                    'practical_marks'     => $practicalMks[$idx] ?? null,
                    'total_marks'         => $totalMarks[$idx] ?? null,
                    'result'              => $results[$idx] ?? null,
                    'grade'               => $grades[$idx] ?? null,
                    'grade_point'         => $gradePoints[$idx] ?? null,
                    'serial_no'           => $serialNo,
                    'bar_code'            => $barCode,
                ]
            );
        }

        $semSem->semester_label = $syllabusYear;
        $semSem->marksheet_status = 'saved';
        $semSem->rejected_reason = null;
        $semSem->save();

        return response()->json([
            'status' => 200,
            'message' => 'Semester marks saved successfully!',
            'semester_status' => 'saved',
        ]);
    }

    /**
     * AJAX: Submit one specific semester for admin approval with timeline validation
     */
    public function SubmitSemesterForApproval(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            return response()->json(['status' => 404, 'message' => 'Student not found.'], 404);
        }

        // Department without marksheet (different certificate): submission is blocked.
        if ($this->departmentHasNoMarksheet($student)) {
            return response()->json(['status' => 403, 'message' => 'This department does not have a marksheet (students receive a different certificate). Submission for approval is not available.'], 403);
        }

        $semSem = MarksheetSemester::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->first();

        if (!$semSem) {
            return response()->json(['status' => 400, 'message' => 'No marks saved for this semester. Please save marks first.'], 400);
        }

        if ($semSem->marksheet_status === 'submitted') {
            return response()->json(['status' => 400, 'message' => 'Already submitted for admin review.'], 400);
        }
        if ($semSem->marksheet_status === 'approved') {
            return response()->json(['status' => 400, 'message' => 'Already approved.'], 400);
        }

        // Validate all subjects have marks
        $marksCount = MarksheetSubmit::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->count();
        if ($marksCount === 0) {
            return response()->json(['status' => 400, 'message' => 'No marks found for this semester.'], 400);
        }

        // Course timeline validation
        $timelineCheck = $this->canSubmitSemester($student, $syllabusYear);
        if (!$timelineCheck['can_submit']) {
            return response()->json([
                'status' => 400,
                'message' => $timelineCheck['message'],
            ], 400);
        }

        $semSem->marksheet_status = 'submitted';
        $semSem->submitted_at = now();
        $semSem->save();

        return response()->json([
            'status' => 200,
            'message' => 'Semester submitted for admin approval successfully!',
            'semester_status' => 'submitted',
        ]);
    }

    /**
     * Get semester statuses for a student (JSON)
     */
    public function GetSemesterStatuses($enrollmentno)
    {
        $statuses = MarksheetSemester::where('enrollment_no', $enrollmentno)
            ->get(['syllabus_year', 'marksheet_status', 'submitted_at', 'approved_at', 'rejected_at', 'rejected_reason', 'exam_held_date', 'date_of_issue']);
        return response()->json(['status' => 200, 'semesters' => $statuses]);
    }

    /**
     * View marksheet for a specific semester
     */
    public function ViewSemesterMarksheet($enrollmentno, $syllabus_year)
    {
        $studentsprofile = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentno)->firstOrFail();
        $students        = $studentsprofile->marksheets->where('syllabus_year', $syllabus_year);
        $course          = $studentsprofile->course;
        $student         = $students->first();
        $semSem          = MarksheetSemester::where('enrollment_no', $enrollmentno)
            ->where('syllabus_year', $syllabus_year)->first();
        $sign            = AddSign::first();
        return view('institute.marksheet-semester-view', compact('students', 'student', 'studentsprofile', 'course', 'sign', 'syllabus_year', 'semSem'));
    }

    /**
     * Show old semester marksheet for institute panel
     */
    public function ViewOldSemesterMarksheet($enrollmentno, $syllabus_year)
    {
        $studentsprofile = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->firstOrFail();
        $students        = $studentsprofile->marksheets->where('syllabus_year', $syllabus_year);
        $courseName      = $studentsprofile->old_course;
        $student         = $students->first();
        $semSem          = OldMarksheetSemester::where('enrollment_no', $enrollmentno)
            ->where('syllabus_year', $syllabus_year)->first();
        $sign            = AddSign::first();

        // Build subject_name => subject_code lookup — filtered by the student's course
        // (same pattern as the admin controller) so only relevant codes are shown.
        $subjectCodes = [];
        if ($studentsprofile->old_course) {
            $subjectCodes = ClgSubjectOld::where('courseName', $studentsprofile->old_course)
                ->where('deleted', 0)
                ->whereNotNull('subject_code')
                ->where('subject_code', '!=', '')
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        // Sort subjects by subject code (AGDA-01, -02, -03, ...) to match the
        // official marksheet layout (same as admin controller).
        $students = $students->sortBy(function ($m) use ($subjectCodes) {
            return $subjectCodes[$m->subject_name] ?? $m->subject_name;
        }, SORT_NATURAL | SORT_FLAG_CASE)->values();

        // Exam held date: prefer submit row's main_examheld / exam_held_date
        // over semester table (which may be blank for imported rows).
        $examHeld = $semSem->exam_held_date ?? null;
        $firstMark = $students->first();
        if ($firstMark) {
            $rawExamHeld = $firstMark->getRawOriginal('main_examheld')
                ?: $firstMark->getRawOriginal('exam_held_date') ?: null;
            if ($rawExamHeld) {
                $examHeld = $rawExamHeld;
            }
        }

        // Date of issue: prefer submit row's main_dateofissue / date_of_issue
        $dateOfIssue = $semSem->date_of_issue ?? null;
        if ($firstMark) {
            $rawIssue = $firstMark->getRawOriginal('main_dateofissue')
                ?: $firstMark->getRawOriginal('date_of_issue') ?: null;
            if ($rawIssue) {
                $dateOfIssue = $rawIssue;
            }
        }

        // Course duration from the old syllabus (e.g. "2 Years").
        $courseDuration = '';
        if ($studentsprofile->old_course) {
            $courseDuration = ClgSubjectOld::where('courseName', $studentsprofile->old_course)
                ->where('deleted', 0)
                ->whereNotNull('duration')
                ->where('duration', '!=', '')
                ->value('duration') ?: '';
        }

        return view('institute.old-marksheet-semester-view', compact('students', 'student', 'studentsprofile', 'courseName', 'sign', 'syllabus_year', 'semSem', 'subjectCodes', 'examHeld', 'dateOfIssue', 'courseDuration'));
    }

    /**
     * Calculate actual course start date from session + batch month.
     *
     * Session "2026-27" starts Jul 2026. If batch is "July", start = Jul 2026.
     * If batch is "January", start = Jan 2027 (next calendar year within session).
     */
    private function calculateCourseStartDate($student)
    {
        $monthName = $student->applicant_course_month;
        $sessionName = $student->applicant_course_session;
        if (!$monthName || !$sessionName) return null;

        $session = AcademicSession::where('session_name', $sessionName)->first();
        if (!$session || !$session->start_date) return null;

        $sessionStart = Carbon::parse($session->start_date);
        $batchMonthNum = date('n', strtotime($monthName));
        if (!$batchMonthNum || $batchMonthNum < 1 || $batchMonthNum > 12) $batchMonthNum = 1;

        $sessionStartMonth = (int)$sessionStart->format('n');

        if ($batchMonthNum >= $sessionStartMonth) {
            return Carbon::create($sessionStart->year, $batchMonthNum, 1);
        } else {
            return Carbon::create($sessionStart->year + 1, $batchMonthNum, 1);
        }
    }

    /**
     * Parse course duration into total months
     */
    private function parseDurationMonths($course)
    {
        $durationStr = $course->choose_duration ?? '1 Year';
        if (preg_match('/(\d+)\s*Year/i', $durationStr, $m)) {
            return (int)$m[1] * 12;
        } elseif (preg_match('/(\d+)\s*Month/i', $durationStr, $m)) {
            return (int)$m[1];
        }
        return 12;
    }

    /**
     * Course timeline validation: can this semester be submitted?
     */
    private function canSubmitSemester($student, $syllabusYear)
    {
        $result = ['can_submit' => true, 'message' => ''];

        try {
            $course = $student->course;
            if (!$course) return $result;

            $startDate = $this->calculateCourseStartDate($student);
            if (!$startDate) return $result;

            $totalMonths = $this->parseDurationMonths($course);
            $semCount = max((int)$course->choose_sem_or_year_count, 1);
            $monthsPerSem = $totalMonths / $semCount;

            $semIndex = $this->getSemesterIndex($syllabusYear, $course);
            if ($semIndex === null) return $result;

            $semEndDate = (clone $startDate)->addMonths((int)ceil(($semIndex + 1) * $monthsPerSem));

            if (now()->lessThan($semEndDate)) {
                $result['can_submit'] = false;
                $result['message'] = "This semester cannot be submitted yet. Expected completion: " .
                    $semEndDate->format('M Y') .
                    ". Please wait until the course timeline allows submission.";
            }
        } catch (\Exception $e) {
            $result['can_submit'] = true;
        }

        return $result;
    }

    /**
     * Get course timeline info for display
     */
    private function getCourseTimeline($student)
    {
        $info = ['semesters' => [], 'start_date' => null, 'end_date' => null];
        try {
            $course = $student->course;
            if (!$course) return $info;

            $startDate = $this->calculateCourseStartDate($student);
            if (!$startDate) return $info;

            $info['start_date'] = $startDate->format('M Y');

            $totalMonths = $this->parseDurationMonths($course);
            $info['end_date'] = (clone $startDate)->addMonths($totalMonths)->format('M Y');

            $semCount = max((int)$course->choose_sem_or_year_count, 1);
            $monthsPerSem = $totalMonths / $semCount;

            $syllabusSems = $course->syllabuses()
                ->select('semester', 'year')
                ->distinct()
                ->orderBy('year')->orderBy('semester')
                ->get();

            foreach ($syllabusSems as $idx => $sem) {
                $label = $sem->semester ?? 'Semester ' . ($idx + 1);
                $semEnd = (clone $startDate)->addMonths((int)ceil(($idx + 1) * $monthsPerSem));
                $info['semesters'][$label] = [
                    'label' => $label,
                    'start' => $idx === 0 ? $startDate->format('M Y') : (clone $startDate)->addMonths((int)ceil($idx * $monthsPerSem))->format('M Y'),
                    'end'   => $semEnd->format('M Y'),
                    'can_submit' => now()->greaterThanOrEqualTo($semEnd),
                ];
            }
        } catch (\Exception $e) {}

        return $info;
    }

    /**
     * Extract 0-based semester index from syllabus_year string
     */
    private function getSemesterIndex($syllabusYear, $course)
    {
        $sems = $course->syllabuses()
            ->select('semester', 'year')
            ->distinct()
            ->orderBy('year')->orderBy('semester')
            ->pluck('semester')
            ->values()
            ->toArray();

        foreach ($sems as $idx => $sem) {
            if ($sem === $syllabusYear) return $idx;
        }
        // Fallback: try matching by position
        if (preg_match('/(\d+)/', $syllabusYear, $m)) {
            $num = (int)$m[1];
            if ($num > 0 && $num <= count($sems)) return $num - 1;
        }
        return null;
    }

    private function generateStrongPassword($length = 8)
    {
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '@$!%*#?&';

        $password = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        $all = $upper . $lower . $numbers . $special;
        for ($i = 4; $i < $length; $i++) {
            $password[] = $all[random_int(0, strlen($all) - 1)];
        }
        shuffle($password);

        return implode('', $password);
    }

    /**
     * OLD academics: fetch courses (clg_skill_development) for a department.
     * Department → Course cascade for the old student admission form.
     */
    public function FetchOldCoursesForInstitute(Request $request)
    {
        $request->validate(['department' => 'required|string']);

        // Courses whose own department column matches, OR that have syllabus subjects
        // (clg_subject_old) registered under the selected department (mirrors the
        // admin-side FetchOldCoursesByDepartment — Healthcare courses live in subjects).
        $courses = ClgSkillDevelopment::where('deleted', 0)
            ->where(function ($q) use ($request) {
                $q->where('department', $request->department)
                  ->orWhereHas('subjects', function ($sq) use ($request) {
                      $sq->where('department', $request->department)->where('deleted', 0);
                  });
            })
            ->orderByRaw($this->durationSortSql('duration'))
            ->orderBy('course')
            ->get(['id', 'course', 'short_name', 'duration']);

        // Level-of-Courses restriction (course-name prefix match); no levels
        // assigned → all courses remain visible (fallback).
        $institute = Auth::guard('center')->user();
        if ($institute) {
            $levels = $this->instituteLevelOfCourses($institute);
            $courses = $this->filterCoursesByLevels($courses, $levels);
        }

        return response()->json([
            'status'  => 200,
            'course'  => $courses,
        ]);
    }

    /**
     * NEW academics: fetch batch months (course_batches) for a course + session,
     * windowed to the selected session year — the same behaviour the old-student
     * and 22-26 forms get from their own endpoints.
     *
     * The institute panel needs its own route here: /academics/batches is guarded
     * by the ADMIN guard, so an institute session cannot read it.
     *
     * A session running 01/06/2026 → 31/07/2027 therefore offers
     * June..December for year 2026 and January..July for 2027.
     */
    public function FetchNewBatchMonthsForInstitute(Request $request)
    {
        $request->validate([
            'course'  => 'required|string',
            'session' => 'required|string',
        ]);

        $year       = $request->query('year');
        $department = $request->query('department');

        $query = \App\Models\CourseBatch::where('course', $request->course)
            ->where('session', $request->session)
            ->where('status', 'active');

        // Batch months come ONLY from the batch schedule of this course + session
        // (Academics → Batch Schedule). Different courses have different batches,
        // so there is no "every month of the session" fallback: no batch schedule
        // means no month to pick, exactly like the old-student / 22-26 forms.
        //
        // Batch schedules are department-scoped: prefer the months configured for
        // THIS department. When the course has no schedule under that exact
        // department (the department label can be spelled differently), fall back
        // to the course + session rows that do exist — still batch data, never a
        // hard-coded 12-month list.
        $months = [];
        if ($department) {
            $months = (clone $query)->where('department', $department)
                ->pluck('batch_month')->unique()->values()->all();
        }
        if (empty($months)) {
            $months = (clone $query)->pluck('batch_month')->unique()->values()->all();
        }

        $months = \App\Support\MonthHelper::calendarSort($months);

        if ($year) {
            $allowed = \App\Support\MonthHelper::sessionWindowMonths(
                $request->session, $year, \App\Models\AcademicSession::class
            );
            if ($allowed !== null) {
                $months = array_values(array_filter($months, function ($m) use ($allowed) {
                    return in_array($m, $allowed, true);
                }));
            }
        }

        return response()->json([
            'success' => true,
            'status'  => 200,
            'month'   => $months,
            'batches' => $months,
        ]);
    }

    /**
     * OLD academics: fetch batch months (batch_schedule_old) for a department + course + session.
     * Batch is dependent on session (and course), just like the new student flow.
     */
    public function FetchOldBatchMonthsForInstitute(Request $request)
    {
        $request->validate([
            'department' => 'required|string',
            'course'     => 'required|string',
            'session'    => 'required|string',
        ]);

        $year = $request->query('year');

        // Start from all active batch months for this department + course + session.
        $months = ClgBatchScheduleOld::activeMonthsFor(
            $request->department,
            $request->course,
            $request->session
        );

        // When a year is selected, restrict to months that fall inside the
        // intersection of that calendar year and the session's start/end dates.
        if ($year) {
            $allowed = \App\Support\MonthHelper::monthsForSessionYear(
                $request->session, $year, ClgSessionOld::class
            );
            if ($allowed) {
                $months = array_values(array_filter($months, function ($m) use ($allowed) {
                    return in_array($m, $allowed, true);
                }));
            }
        }

        return response()->json([
            'status' => 200,
            'month'  => $months,
        ]);
    }

    /**
     * OLD academics: resolve the applicable fee for an old student course.
     * The fee comes from the institute's allotted old fee tier
     * (old_center_fee_type → old_center_fees) — NOT from the session.
     */
    public function ResolveOldFee(Request $request)
    {
        $request->validate([
            'course'   => 'required|string',
            'session'  => 'nullable|string',
            'duration' => 'nullable|string',
        ]);

        // Old student fee is based on the institute's allotted old fee tier
        // (old_center_fee_type → old_center_fees), NOT on the session.
        $institute = Auth::guard('center')->user();
        $info = \App\Models\OldCenterFee::resolveInfo($institute, $request->course, $request->duration ?? null);

        return response()->json([
            'status'             => 200,
            'fee'                => $info['fee'],
            'fee_label'          => $info['fee_label'],
            'is_current_session' => null,
            'has_center_fee'     => $info['has_center_fee'],
        ]);
    }

    public function InstituteOldStudentAdmission(Request $request)
    {
        // No seat gate here on purpose: an institute may always submit an old
        // student admission, even for a batch whose seats are full or whose seat
        // limit is not created yet. The application is saved as PENDING and the
        // seat is checked by the admin at approval time (ApproveOldStudentAdmission).
        $request->validate([
            'old-name' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            'old-fathername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            'old-mothername' => 'required|regex:/^[A-Za-z\s.\'-]+$/u',
            'old-email' => 'required|email',
            'old-mobile-number' => 'required|digits:10',
            'old-aadhaar-no' => 'required|digits:12',
            'old-caste' => 'required',
            'old-gender' => 'required',
            'old-religion' => 'required',
            'old-physicallychallenged' => 'required',
            'old-blood-grp' => 'required',
            'old-course-department' => 'required',
            'old-course' => 'required',
            'old-course-duration' => 'nullable',
            'old-session' => 'required',
            'old-months' => 'required',
            'year' => 'required',
            'old-nationality' => 'required',
            'old-centre' => 'required',
            'old-dob' => 'required|date',
            'old-profile-img' => 'required|mimes:jpg,jpeg,png,gif|max:300',
            'old-aadhaar-img' => 'required|mimes:pdf',
            'old-category-document' =>
                'required_unless:old-caste,Unreversed|mimes:pdf|max:300',
            'old-disability-document' =>
                'required_if:old-physicallychallenged,Yes|mimes:pdf|max:300',
            'old-village' => 'required',
            'old-post' => 'required',
            'old-city' => 'required',
            'old-district' => 'required',
            'old-zip' => 'required|digits:6',
            'old-state' => 'required',
            'old-class-tenschoolorinstitution' => 'nullable',
            'old-class-tenboardorcouncil' => 'nullable',
            'old-class-tenfullmarks' => 'nullable',
            'old-class-tenmarksobtained' => 'nullable',
            'old-class-tensupporteddocument' => 'nullable|mimes:pdf',
            'old-class-professionalinstitution' => 'nullable',
            'old-class-professionalboard' => 'nullable',
            'old-class-professionalfullmarks' => 'nullable',
            'old-class-professionalmarksobtained' => 'nullable',
            'old-class-professionalsupporteddocument' => 'nullable|mimes:pdf',
            'old-class-twschoolinstitution' => 'nullable',
            'old-class-twboardorcouncil' => 'nullable',
            'old-class-twfullmarks' => 'nullable',
            'old-class-twmarksobtained' => 'nullable',
            'old-class-twsupporteddocument' => 'nullable|mimes:pdf',
        ], [
            'old-name.required' => 'Please Enter Students Name',
            'old-name.regex' => 'Student name should contain only letters and spaces',
            'old-fathername.required' => 'Please Enter Students Father Name',
            'old-fathername.regex' => 'Father name should contain only letters and spaces',
            'old-mothername.required' => 'Please Enter Students Mother Name',
            'old-mothername.regex' => 'Mother name should contain only letters and spaces',
            'old-email.required' => 'Please Enter Students Email',
            'old-email.email' => 'Please Enter Valid Email',
            'old-mobile-number.required' => 'Please Enter Students Mobile Number',
            'old-mobile-number.digits' => 'Please Enter 10 Digit Mobile Number',
            'old-aadhaar-no.required' => 'Please Enter Aadhaar Number',
            'old-aadhaar-no.digits' => 'Please Enter 12 Digit Aadhaar Number',
            'old-caste.required' => 'Please Select Students Caste',
            'old-gender.required' => 'Please Select Students Gender',
            'old-religion.required' => 'Please Select Students Religion',
            'old-physicallychallenged.required' => 'Please Select Students Physically Challenged',
            'old-blood-grp.required' => 'Please Select Students Blood Group',
            'old-course-department.required' => 'Please Select Students Course Department',
            'old-course.required' => 'Please Select Students Course',
            'old-session.required' => 'Please Select Students Session',
            'old-months.required' => 'Please Select Students Months',
            'old-nationality.required' => 'Please Select Students Nationality',
            'old-centre.required' => 'Please Select Students Centre',
            'old-dob.required' => 'Please Enter Students Date of Birth',
            'old-dob.date' => 'Please Enter Valid Date of Birth',
            'old-profile-img.required' => 'Please Upload Students Profile Image',
            'old-profile-img.mimes' => 'Please Upload Only Image File',
            'old-profile-img.max' => 'Profile image must be less than 300KB',
            'old-aadhaar-img.required' => 'Please Upload Students Aadhaar Image',
            'old-aadhaar-img.mimes' => 'Please Upload Only PDF File',
            'old-village.required' => 'Please Enter Students Village',
            'old-post.required' => 'Please Enter Students Post',
            'old-city.required' => 'Please Enter Students City',
            'old-district.required' => 'Please Enter Students District',
            'old-zip.required' => 'Please Enter Students Zip',
            'old-zip.digits' => 'Pin code must be 6 digits long.',
            'old-state.required' => 'Please Enter Students State',
        ]);

        // Class 10th mandatory + all-or-nothing 12th/professional sections (shared rule)
        if ($academicError = $this->validateAdmissionAcademicDetails($request, 'old')) {
            return response()->json($academicError, 422);
        }

        // Minimum age validation: student must be at least 16 years old
        $dob = $request['old-dob'];
        if ($dob) {
            $dobDate = \Carbon\Carbon::parse($dob);
            $age = $dobDate->diffInYears(now());
            if ($age < 16) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Student must be at least 16 years old. Current age: ' . $age . ' years.',
                    'errors' => ['old-dob' => ['Student must be at least 16 years old.']],
                ], 422);
            }
        }

        $duplicate = $this->findDuplicateAadhaarAdmission(
            $request['old-aadhaar-no'],
            $request['old-course'],
            $request['old-session'],
            $request['old-months']
        );
        if ($duplicate) {
            return response()->json([
                'status' => 422,
                'message' => 'A student with this Aadhaar number has already taken admission in this course.',
                'errors' => ['old-aadhaar-no' => ['A student with this Aadhaar number has already taken admission in this course.']],
            ], 422);
        }

        $matchData = [
            'old_name' => $request['old-name'],
            'old_fathername' => $request['old-fathername'],
            'old_mothername' => $request['old-mothername'],
            'old_email' => $request['old-email'],
            'old_mobile_number' => $request['old-mobile-number'],
            'old_aadhaar_no' => $request['old-aadhaar-no'],
            'old_caste' => $request['old-caste'],
            'old_gender' => $request['old-gender'],
            'old_religion' => $request['old-religion'],
            'old_physicallychallenged' => $request['old-physicallychallenged'],
            'old_blood_grp' => $request['old-blood-grp'],
            'old_course_department' => $request['old-course-department'],
            'old_course' => $request['old-course'],
            'old_duration' => $request['old-course-duration'] ?? null,
            'old_session' => $request['old-session'],
            'old_months' => $request['old-months'],
            'year' => $request['year'] ?? null,
            'old_nationality' => $request['old-nationality'],
            'old_centre' => $request['old-centre'],
            'old_dob' => $request['old-dob'],
            'old_village' => $request['old-village'],
            'old_post' => $request['old-post'],
            'old_city' => $request['old-city'],
            'old_district' => $request['old-district'],
            'old_zip' => $request['old-zip'],
            'old_state' => $request['old-state'],
            'old_class_tenschoolorinstitution' => $request['old-class-tenschoolorinstitution'],
            'old_class_tenboardorcouncil' => $request['old-class-tenboardorcouncil'],
            'old_class_tenfullmarks' => $request['old-class-tenfullmarks'],
            'old_class_tenmarksobtained' => $request['old-class-tenmarksobtained'],
            'old_class_professionalinstitution' => $request['old-class-professionalinstitution'],
            'old_class_professionalboard' => $request['old-class-professionalboard'],
            'old_class_professionalfullmarks' => $request['old-class-professionalfullmarks'],
            'old_class_professionalmarksobtained' => $request['old-class-professionalmarksobtained'],
            'bar_code' => $this->uniqueBarCode(),
            'serial_no' => $this->uniqueSerialNo(),
            'application_no' => $this->uniqueApplicationNo(),
            'password' => $this->generateStrongPassword(8),
            'enrollment_no' => null,  // Enrollment generated only after admin approval
            'old_class_twschoolinstitution' => $request['old-class-twschoolinstitution'],
            'old_class_twboardorcouncil' => $request['old-class-twboardorcouncil'],
            'old_class_twfullmarks' => $request['old-class-twfullmarks'],
            'old_class_twmarksobtained' => $request['old-class-twmarksobtained'],
        ];

        if ($request->hasFile('old-profile-img')) {
            $matchData['old_profile_img'] = $request->file('old-profile-img')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-aadhaar-img')) {
            $matchData['old_aadhaar_img'] = $request->file('old-aadhaar-img')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-category-document')) {
            $matchData['category_document'] = $request->file('old-category-document')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-disability-document')) {
            $matchData['disability_document'] = $request->file('old-disability-document')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-class-tensupporteddocument')) {
            $matchData['old_class_tensupporteddocument'] = $request->file('old-class-tensupporteddocument')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-class-professionalsupporteddocument')) {
            $matchData['old_class_professionalsupporteddocument'] = $request->file('old-class-professionalsupporteddocument')->store('studentdetails', 'public');
        }

        if ($request->hasFile('old-class-twsupporteddocument')) {
            $matchData['old_class_twsupporteddocument'] = $request->file('old-class-twsupporteddocument')->store('studentdetails', 'public');
        }

        // Submission is always allowed even with zero wallet balance — the wallet
        // is checked (and blocked) at admin approval time, same as new admission.
        // Still warn the institute up front if its wallet can't cover this course.
        $walletWarning = null;
        $institute = Auth::guard('center')->user();
        $feeInfo = \App\Models\OldCenterFee::resolveInfo($institute, $request['old-course'], $request['old-course-duration'] ?? null);
        if ($feeInfo['fee'] > 0 && !$this->walletService->hasSufficientBalance($institute->id, $feeInfo['fee'])) {
            $currentBalance = $this->walletService->getOrCreateWallet($institute->id)->balance;
            $walletWarning = "Your institute wallet balance is insufficient for this course (Balance: ₹{$currentBalance}, Required: ₹{$feeInfo['fee']}). The application has been submitted, but approval will be blocked until you top up your wallet.";
        }

        $matchData['status'] = 'pending';
        $result = OldStudentfromInstituteNew::create($matchData);
        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'Student Data Successfully Added',
                'wallet_warning' => $walletWarning,
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong!',
            ]);
        }
    }

    public function EditInstituteOldMarksheet(string $enrollmentno)
    {
        $data           = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentno)->first();
        $previousResult = $data->marksheets;

        // Load subjects from ClgSubjectOld (old syllabus) instead of academic Syllabus
        $courses = ClgSubjectOld::where('deleted', 0)
            ->where('courseName', $data->old_course)
            ->when($data->old_course_department, function ($q, $dept) {
                return $q->where('department', $dept);
            })
            ->orderByRaw('FIELD(term, "First Year", "Second Year", "Third Year", "First Semester", "Second Semester", "Third Semester", "Fourth Semester", "Fifth Semester", "Sixth Semester")')
            ->orderBy('id')
            ->get()
            ->groupBy('term');

        $semesterStatuses = OldMarksheetSemester::where('enrollment_no', $enrollmentno)
            ->get()->keyBy('syllabus_year');
        return view('institute.old-marksheet-edit-page', compact('data', 'courses', 'previousResult', 'semesterStatuses'));
    }

    public function OldMarksheetEntryInstitute(Request $request)
    {
        $studentName     = $request->input('edit-student-name');
        $fatherName      = $request->input('edit-student-father-name');
        $enrollmentNo    = $request->input('edit-student-enrollment-no');
        $courseName      = $request->input('edit-student-course-name');
        $generalDate     = $request->input('main-date-of-issue');
        $generalExamHeld = $request->input('main-exam-held');

        $syllabusYears = $request->input('syllabus_years', []);

        foreach ($syllabusYears as $semester) {
            $subjects           = $request->input("edit-student-subject.$semester", []);
            $theoryMaxMarks     = $request->input("edit-student-theory-total-marks.$semester", []);
            $practicalMaxMarks  = $request->input("edit-student-practical-total-marks.$semester", []);
            $theoryMarks        = $request->input("edit-student-theory-marks.$semester", []);
            $practicalMarks     = $request->input("edit-student-practical-marks.$semester", []);
            $totalMarks         = $request->input("edit-student-total-marks.$semester", []);
            $results            = $request->input("edit-student-result-marks.$semester", []);
            $grades             = $request->input("edit-student-grade-marks.$semester", []);
            $gradePoints        = $request->input("edit-student-grade-points.$semester", []);
            $dateOfIssueBySem   = $request->input("edit-student-date-of-issue-by-year.$semester");
            $examHeldBySem      = $request->input("edit-student-exam-held-by-year.$semester");

            // One serial + one barcode per semester marksheet, shared by every subject row
            // (same behaviour as the modern flow). Generated/kept stable per student.
            [$serialNo, $barCode] = app(OldMarksheetNumberService::class)->resolve($enrollmentNo, $semester);

            // Subject name => subject_code lookup from the old syllabus table
            // so every saved mark row carries its subject code.
            $subjectCodeMap = [];
            if ($courseName) {
                $subjectCodeMap = ClgSubjectOld::where('courseName', $courseName)
                    ->where('deleted', 0)
                    ->whereNotNull('subject_code')
                    ->where('subject_code', '!=', '')
                    ->pluck('subject_code', 'subject')
                    ->toArray();
            }

            foreach ($subjects as $index => $subject) {
                if (empty($subject)) continue;

                if (
                    empty($theoryMarks[$index]) &&
                    empty($practicalMarks[$index]) &&
                    empty($totalMarks[$index]) &&
                    empty($results[$index]) &&
                    empty($grades[$index]) &&
                    empty($gradePoints[$index])
                ) {
                    continue;
                }

                OldMarksheetSubmit::updateOrCreate(
                    [
                        'enrollment_no' => $enrollmentNo,
                        'syllabus_year' => $semester,
                        'subject_name'  => $subject,
                    ],
                    [
                        'student_name'        => $studentName,
                        'father_name'         => $fatherName,
                        'course_name'         => $courseName,
                        'subject_code'        => $subjectCodeMap[$subject] ?? null,

                        'main_dateofissue'    => $generalDate,
                        'main_examheld'       => $generalExamHeld,

                        'theory_max_marks'    => $theoryMaxMarks[$index] ?? null,
                        'practical_max_marks' => $practicalMaxMarks[$index] ?? null,
                        'theory_marks'        => $theoryMarks[$index] ?? null,
                        'practical_marks'     => $practicalMarks[$index] ?? null,
                        'total_marks'         => $totalMarks[$index] ?? null,
                        'result'              => $results[$index] ?? null,
                        'grade'               => $grades[$index] ?? null,
                        'grade_point'         => $gradePoints[$index] ?? null,

                        'exam_held_date'      => $examHeldBySem,
                        'date_of_issue'       => $dateOfIssueBySem,
                        'serial_no'           => $serialNo,
                        'bar_code'            => $barCode,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Marks saved successfully!');
    }

    /**
     * AJAX: Save old semester marks (semester-based, same pattern as SaveSemesterMarks)
     */
    public function SaveOldSemesterMarks(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $semSem = OldMarksheetSemester::firstOrNew([
            'enrollment_no' => $enrollmentNo,
            'syllabus_year' => $syllabusYear,
        ]);
        if ($semSem->marksheet_status === 'approved') {
            return response()->json(['status' => 400, 'message' => 'Cannot edit — semester marksheet is already approved.'], 400);
        }
        if ($semSem->marksheet_status === 'submitted') {
            return response()->json(['status' => 400, 'message' => 'Cannot edit — semester is awaiting admin review.'], 400);
        }

        $studentName  = $request->input('student_name');
        $fatherName   = $request->input('father_name');
        $courseName   = $request->input('course_name');
        $subjects     = $request->input('subjects', []);
        $theoryMax    = $request->input('theory_max_marks', []);
        $practicalMax = $request->input('practical_max_marks', []);
        $theoryMarks  = $request->input('theory_marks', []);
        $practicalMks = $request->input('practical_marks', []);
        $totalMarks   = $request->input('total_marks', []);
        $results      = $request->input('result', []);
        $grades       = $request->input('grade', []);
        $gradePoints  = $request->input('grade_point', []);

        // Sanitize NA / N.A. / XX / N/A values to null for integer columns
        $sanitizeNa = fn($v) => (is_string($v) && preg_match('/^(n\.?\/?a\.?|xx|na\.?|n\/a)$/i', trim($v))) ? null : $v;
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $theoryMax[$idx]    = $sanitizeNa($theoryMax[$idx] ?? null);
            $practicalMax[$idx] = $sanitizeNa($practicalMax[$idx] ?? null);
            $theoryMarks[$idx]  = $sanitizeNa($theoryMarks[$idx] ?? null);
            $practicalMks[$idx] = $sanitizeNa($practicalMks[$idx] ?? null);
        }

        // Max-marks validation: marks must not exceed the subject's max (NA components skipped)
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $tMaxRaw = $theoryMax[$idx] ?? null;
            $pMaxRaw = $practicalMax[$idx] ?? null;
            $tMarksRaw = $theoryMarks[$idx] ?? null;
            $pMarksRaw = $practicalMks[$idx] ?? null;
            $tMax = (is_numeric($tMaxRaw) && $tMaxRaw > 0) ? (float) $tMaxRaw : null;
            $pMax = (is_numeric($pMaxRaw) && $pMaxRaw > 0) ? (float) $pMaxRaw : null;
            $tMarks = is_numeric($tMarksRaw) ? (float) $tMarksRaw : null;
            $pMarks = is_numeric($pMarksRaw) ? (float) $pMarksRaw : null;
            if ($tMax !== null && $tMarks !== null && $tMarks > $tMax) {
                return response()->json(['status' => 422, 'message' => "Theory marks for '{$subject}' cannot exceed {$tMax}."], 422);
            }
            if ($pMax !== null && $pMarks !== null && $pMarks > $pMax) {
                return response()->json(['status' => 422, 'message' => "Practical marks for '{$subject}' cannot exceed {$pMax}."], 422);
            }
        }

        // One serial + one barcode per semester marksheet, shared by every subject row
        // (same behaviour as the modern flow). Generated/kept stable per student.
        [$serialNo, $barCode] = app(OldMarksheetNumberService::class)->resolve($enrollmentNo, $syllabusYear);

        // Subject name => subject_code lookup from the old syllabus table.
        $subjectCodeMap = [];
        if ($courseName) {
            $subjectCodeMap = ClgSubjectOld::where('courseName', $courseName)
                ->where('deleted', 0)
                ->whereNotNull('subject_code')
                ->where('subject_code', '!=', '')
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            if (empty($theoryMarks[$idx]) && empty($practicalMks[$idx]) && empty($totalMarks[$idx])) continue;

            OldMarksheetSubmit::updateOrCreate(
                [
                    'enrollment_no' => $enrollmentNo,
                    'syllabus_year' => $syllabusYear,
                    'subject_name'  => $subject,
                ],
                [
                    'student_name'        => $studentName,
                    'father_name'         => $fatherName,
                    'course_name'         => $courseName,
                    'subject_code'        => $subjectCodeMap[$subject] ?? null,
                    'theory_max_marks'    => $theoryMax[$idx] ?? null,
                    'practical_max_marks' => $practicalMax[$idx] ?? null,
                    'theory_marks'        => $theoryMarks[$idx] ?? null,
                    'practical_marks'     => $practicalMks[$idx] ?? null,
                    'total_marks'         => $totalMarks[$idx] ?? null,
                    'result'              => $results[$idx] ?? null,
                    'grade'               => $grades[$idx] ?? null,
                    'grade_point'         => $gradePoints[$idx] ?? null,
                    'serial_no'           => $serialNo,
                    'bar_code'            => $barCode,
                ]
            );
        }

        $semSem->semester_label = $syllabusYear;
        $semSem->marksheet_status = 'saved';
        $semSem->rejected_reason = null;
        $semSem->save();

        return response()->json([
            'status' => 200,
            'message' => 'Semester marks saved successfully!',
            'semester_status' => 'saved',
        ]);
    }

    /**
     * AJAX: Submit old semester for admin approval
     */
    public function SubmitOldSemesterForApproval(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $semSem = OldMarksheetSemester::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->first();

        if (!$semSem) {
            return response()->json(['status' => 400, 'message' => 'No marks saved for this semester. Please save marks first.'], 400);
        }

        if ($semSem->marksheet_status === 'submitted') {
            return response()->json(['status' => 400, 'message' => 'Already submitted for admin review.'], 400);
        }
        if ($semSem->marksheet_status === 'approved') {
            return response()->json(['status' => 400, 'message' => 'Already approved.'], 400);
        }

        $marksCount = OldMarksheetSubmit::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->count();
        if ($marksCount === 0) {
            return response()->json(['status' => 400, 'message' => 'No marks found for this semester.'], 400);
        }

        $semSem->marksheet_status = 'submitted';
        $semSem->submitted_at = now();
        $semSem->save();

        return response()->json([
            'status' => 200,
            'message' => 'Semester submitted for admin approval successfully!',
            'semester_status' => 'submitted',
        ]);
    }

    /**
     * Get old semester statuses for a student (JSON)
     */
    public function GetOldSemesterStatuses($enrollmentno)
    {
        $statuses = OldMarksheetSemester::where('enrollment_no', $enrollmentno)
            ->get(['syllabus_year', 'marksheet_status', 'submitted_at', 'approved_at', 'rejected_at', 'rejected_reason', 'exam_held_date', 'date_of_issue']);
        return response()->json(['status' => 200, 'semesters' => $statuses]);
    }

    // ═══════════════════════════════════════════════════════════════════
    // STUDENT 22-26 MARKSHEET (mirror of the old-student marksheet module)
    // ═══════════════════════════════════════════════════════════════════

    /**
     * Show 22-26 semester marksheet for institute panel
     */
    public function View226SemesterMarksheet($enrollmentno, $syllabus_year)
    {
        $studentsprofile = OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentno)->firstOrFail();
        $students        = $studentsprofile->marksheets226->where('syllabus_year', $syllabus_year);
        $courseName      = $studentsprofile->old_course;
        $student         = $students->first();
        $semSem          = OldMarksheetSemester226::where('enrollment_no', $enrollmentno)
            ->where('syllabus_year', $syllabus_year)->first();
        $sign            = AddSign::first();

        // Build subject_name => subject_code lookup — filtered by the student's course
        // (same pattern as the admin controller) so only relevant codes are shown.
        $subjectCodes = [];
        if ($studentsprofile->old_course) {
            $subjectCodes = ClgSubject::where('courseName', $studentsprofile->old_course)
                ->where('deleted', 0)
                ->whereNotNull('subject_code')
                ->where('subject_code', '!=', '')
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        // Sort subjects by subject code (CNA-01, -02, -03, ...) to match the
        // official marksheet layout (same as admin controller).
        $students = $students->sortBy(function ($m) use ($subjectCodes) {
            return $subjectCodes[$m->subject_name] ?? $m->subject_name;
        }, SORT_NATURAL | SORT_FLAG_CASE)->values();

        // Exam held date: prefer submit row's main_examheld / exam_held_date
        // over semester table (which may be blank for imported rows).
        $examHeld = $semSem->exam_held_date ?? null;
        $firstMark = $students->first();
        if ($firstMark) {
            $rawExamHeld = $firstMark->getRawOriginal('main_examheld')
                ?: $firstMark->getRawOriginal('exam_held_date') ?: null;
            if ($rawExamHeld) {
                $examHeld = $rawExamHeld;
            }
        }

        // Date of issue: prefer submit row's main_dateofissue / date_of_issue
        $dateOfIssue = $semSem->date_of_issue ?? null;
        if ($firstMark) {
            $rawIssue = $firstMark->getRawOriginal('main_dateofissue')
                ?: $firstMark->getRawOriginal('date_of_issue') ?: null;
            if ($rawIssue) {
                $dateOfIssue = $rawIssue;
            }
        }

        // Course duration from the 22-26 syllabus (e.g. "2 Years").
        $courseDuration = '';
        if ($studentsprofile->old_course) {
            $courseDuration = ClgSubject::where('courseName', $studentsprofile->old_course)
                ->where('deleted', 0)
                ->whereNotNull('duration')
                ->where('duration', '!=', '')
                ->value('duration') ?: '';
        }

        return view('institute.226-marksheet-semester-view', compact('students', 'student', 'studentsprofile', 'courseName', 'sign', 'syllabus_year', 'semSem', 'subjectCodes', 'examHeld', 'dateOfIssue', 'courseDuration'));
    }

    /**
     * Institute edit page for a 22-26 student's marksheet (semester-based, same
     * pattern as the old-student edit page but against the 22-26 tables).
     */
    public function EditInstitute226Marksheet(string $enrollmentno)
    {
        $data = OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentno)->first();
        if (!$data) { abort(404, 'Student not found.'); }
        $previousResult = $data->marksheets226;

        // Load subjects from ClgSubject (clg_subject syllabus)
        $courses = ClgSubject::where('deleted', 0)
            ->where('courseName', $data->old_course)
            ->when($data->old_course_department, function ($q, $dept) {
                return $q->where('department', $dept);
            })
            ->orderByRaw('FIELD(term, "First Year", "Second Year", "Third Year", "First Semester", "Second Semester", "Third Semester", "Fourth Semester", "Fifth Semester", "Sixth Semester")')
            ->orderBy('id')
            ->get()
            ->groupBy('term');

        $semesterStatuses = OldMarksheetSemester226::where('enrollment_no', $enrollmentno)
            ->get()->keyBy('syllabus_year');
        return view('institute.226-marksheet-edit-page', compact('data', 'courses', 'previousResult', 'semesterStatuses'));
    }

    /**
     * AJAX: Save 22-26 semester marks (mirror of SaveOldSemesterMarks)
     */
    public function Save226SemesterMarks(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $semSem = OldMarksheetSemester226::firstOrNew([
            'enrollment_no' => $enrollmentNo,
            'syllabus_year' => $syllabusYear,
        ]);
        if ($semSem->marksheet_status === 'approved') {
            return response()->json(['status' => 400, 'message' => 'Cannot edit — semester marksheet is already approved.'], 400);
        }
        if ($semSem->marksheet_status === 'submitted') {
            return response()->json(['status' => 400, 'message' => 'Cannot edit — semester is awaiting admin review.'], 400);
        }

        $studentName  = $request->input('student_name');
        $fatherName   = $request->input('father_name');
        $courseName   = $request->input('course_name');
        $subjects     = $request->input('subjects', []);
        $theoryMax    = $request->input('theory_max_marks', []);
        $practicalMax = $request->input('practical_max_marks', []);
        $theoryMarks  = $request->input('theory_marks', []);
        $practicalMks = $request->input('practical_marks', []);
        $totalMarks   = $request->input('total_marks', []);
        $results      = $request->input('result', []);
        $grades       = $request->input('grade', []);
        $gradePoints  = $request->input('grade_point', []);

        // Sanitize NA / N.A. / XX / N/A values to null for integer columns
        $sanitizeNa = fn($v) => (is_string($v) && preg_match('/^(n\.?\/?a\.?|xx|na\.?|n\/a)$/i', trim($v))) ? null : $v;
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $theoryMax[$idx]    = $sanitizeNa($theoryMax[$idx] ?? null);
            $practicalMax[$idx] = $sanitizeNa($practicalMax[$idx] ?? null);
            $theoryMarks[$idx]  = $sanitizeNa($theoryMarks[$idx] ?? null);
            $practicalMks[$idx] = $sanitizeNa($practicalMks[$idx] ?? null);
        }

        // Max-marks validation: marks must not exceed the subject's max (NA components skipped)
        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            $tMaxRaw = $theoryMax[$idx] ?? null;
            $pMaxRaw = $practicalMax[$idx] ?? null;
            $tMarksRaw = $theoryMarks[$idx] ?? null;
            $pMarksRaw = $practicalMks[$idx] ?? null;
            $tMax = (is_numeric($tMaxRaw) && $tMaxRaw > 0) ? (float) $tMaxRaw : null;
            $pMax = (is_numeric($pMaxRaw) && $pMaxRaw > 0) ? (float) $pMaxRaw : null;
            $tMarks = is_numeric($tMarksRaw) ? (float) $tMarksRaw : null;
            $pMarks = is_numeric($pMarksRaw) ? (float) $pMarksRaw : null;
            if ($tMax !== null && $tMarks !== null && $tMarks > $tMax) {
                return response()->json(['status' => 422, 'message' => "Theory marks for '{$subject}' cannot exceed {$tMax}."], 422);
            }
            if ($pMax !== null && $pMarks !== null && $pMarks > $pMax) {
                return response()->json(['status' => 422, 'message' => "Practical marks for '{$subject}' cannot exceed {$pMax}."], 422);
            }
        }

        // One serial + one barcode per semester marksheet, shared by every subject row
        [$serialNo, $barCode] = app(OldMarksheetNumberService226::class)->resolve($enrollmentNo, $syllabusYear);

        // Subject name => subject_code lookup from the 22-26 syllabus table.
        $subjectCodeMap = [];
        if ($courseName) {
            $subjectCodeMap = ClgSubject::where('courseName', $courseName)
                ->where('deleted', 0)
                ->whereNotNull('subject_code')
                ->where('subject_code', '!=', '')
                ->pluck('subject_code', 'subject')
                ->toArray();
        }

        foreach ($subjects as $idx => $subject) {
            if (empty($subject)) continue;
            if (empty($theoryMarks[$idx]) && empty($practicalMks[$idx]) && empty($totalMarks[$idx])) continue;

            OldMarksheetSubmit226::updateOrCreate(
                [
                    'enrollment_no' => $enrollmentNo,
                    'syllabus_year' => $syllabusYear,
                    'subject_name'  => $subject,
                ],
                [
                    'student_name'        => $studentName,
                    'father_name'         => $fatherName,
                    'course_name'         => $courseName,
                    'subject_code'        => $subjectCodeMap[$subject] ?? null,
                    'theory_max_marks'    => $theoryMax[$idx] ?? null,
                    'practical_max_marks' => $practicalMax[$idx] ?? null,
                    'theory_marks'        => $theoryMarks[$idx] ?? null,
                    'practical_marks'     => $practicalMks[$idx] ?? null,
                    'total_marks'         => $totalMarks[$idx] ?? null,
                    'result'              => $results[$idx] ?? null,
                    'grade'               => $grades[$idx] ?? null,
                    'grade_point'         => $gradePoints[$idx] ?? null,
                    'serial_no'           => $serialNo,
                    'bar_code'            => $barCode,
                ]
            );
        }

        $semSem->semester_label = $syllabusYear;
        $semSem->marksheet_status = 'saved';
        $semSem->rejected_reason = null;
        $semSem->save();

        return response()->json([
            'status' => 200,
            'message' => 'Semester marks saved successfully!',
            'semester_status' => 'saved',
        ]);
    }

    /**
     * AJAX: Submit 22-26 semester for admin approval
     */
    public function Submit226SemesterForApproval(Request $request)
    {
        $enrollmentNo = $request->input('enrollment_no');
        $syllabusYear = $request->input('syllabus_year');

        $semSem = OldMarksheetSemester226::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->first();

        if (!$semSem) {
            return response()->json(['status' => 400, 'message' => 'No marks saved for this semester. Please save marks first.'], 400);
        }

        if ($semSem->marksheet_status === 'submitted') {
            return response()->json(['status' => 400, 'message' => 'Already submitted for admin review.'], 400);
        }
        if ($semSem->marksheet_status === 'approved') {
            return response()->json(['status' => 400, 'message' => 'Already approved.'], 400);
        }

        $marksCount = OldMarksheetSubmit226::where('enrollment_no', $enrollmentNo)
            ->where('syllabus_year', $syllabusYear)
            ->count();
        if ($marksCount === 0) {
            return response()->json(['status' => 400, 'message' => 'No marks found for this semester.'], 400);
        }

        $semSem->marksheet_status = 'submitted';
        $semSem->submitted_at = now();
        $semSem->save();

        return response()->json([
            'status' => 200,
            'message' => 'Semester submitted for admin approval successfully!',
            'semester_status' => 'submitted',
        ]);
    }

    /**
     * Get 22-26 semester statuses for a student (JSON)
     */
    public function Get226SemesterStatuses($enrollmentno)
    {
        $statuses = OldMarksheetSemester226::where('enrollment_no', $enrollmentno)
            ->get(['syllabus_year', 'marksheet_status', 'submitted_at', 'approved_at', 'rejected_at', 'rejected_reason', 'exam_held_date', 'date_of_issue']);
        return response()->json(['status' => 200, 'semesters' => $statuses]);
    }

    // ─── Passout Methods ────────────────────────────────────────

    public function InstitutePassoutIndex()
    {
        $institute = Auth::guard('center')->user();
        $passoutRequests = PassoutStudent::where('institute_id', $institute->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'enrollment_no' => $p->enrollment_no,
                    'student_name' => $p->student_name,
                    'course_name' => $p->course_name,
                    'status' => $p->status,
                    'rejected_reason' => $p->rejected_reason,
                    'requested_at' => $p->created_at ? $p->created_at->format('d-m-Y H:i') : '',
                    'percentage' => $p->percentage ? (float) $p->percentage : null,
                    'division' => $p->division,
                ];
            });

        return response()->json([
            'status' => 200,
            'passout_requests' => $passoutRequests,
        ]);
    }

    public function InstituteEligibilityCheck($enrollmentNo)
    {
        $institute = Auth::guard('center')->user();
        $service = new PassoutService();
        $result = $service->checkEligibility($enrollmentNo);

        if ($result['institute_id'] !== null && $result['institute_id'] !== $institute->id) {
            return response()->json([
                'eligible' => false,
                'student_type' => $result['student_type'] ?? null,
                'institute_id' => $result['institute_id'] ?? null,
                'reasons_blocked' => ['This student does not belong to your institute.'],
            ], 403);
        }

        return response()->json($result);
    }

    public function InstituteSubmitPassout(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
        ]);

        $institute = Auth::guard('center')->user();
        $service = new PassoutService();

        try {
            $passout = $service->submitRequest(
                trim($request->enrollment_no),
                $institute->id,
                $institute->id
            );

            return response()->json([
                'status' => 200,
                'message' => 'Passout request submitted successfully! Awaiting admin approval.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 400, 'message' => $e->getMessage()], 400);
        }
    }

    public function InstitutePassoutConsolidatedMarksheet($enrollmentno)
    {
        $institute = Auth::guard('center')->user();
        $passout = PassoutStudent::where('enrollment_no', $enrollmentno)
            ->where('status', 'approved')
            ->first();

        if (!$passout || $passout->institute_id !== $institute->id) {
            abort(403);
        }

        $service = new PassoutService();
        $service->logDocumentAccess($enrollmentno, 'consolidated_marksheet', 'institute', $institute->id);
        $data = $service->getConsolidatedMarksheet($enrollmentno);

        $studentsprofile = $this->findStudentByEnrollment($enrollmentno);
        $groupedByYear = $data['grouped_by_year'];
        $students = $data['grouped_by_year']->flatten(1)->first();
        $course = CreateCourse::where('academic_course_name', $passout->course_name)->first();
        $sign = AddSign::first();

        return view('institute.consolidated-marksheet', compact(
            'groupedByYear', 'studentsprofile', 'course', 'sign', 'passout', 'students'
        ));
    }

    public function InstitutePassoutMigrationCard($enrollmentno)
    {
        $institute = Auth::guard('center')->user();
        $passout = PassoutStudent::where('enrollment_no', $enrollmentno)
            ->where('status', 'approved')
            ->first();
        if (!$passout || $passout->institute_id !== $institute->id) abort(403);

        $service = new PassoutService();
        $service->logDocumentAccess($enrollmentno, 'migration_card', 'institute', $institute->id);

        return view('institute.migration-card', compact('passout'));
    }

    public function InstitutePassoutTranscriptCard($enrollmentno)
    {
        $institute = Auth::guard('center')->user();
        $passout = PassoutStudent::where('enrollment_no', $enrollmentno)
            ->where('status', 'approved')
            ->first();
        if (!$passout || $passout->institute_id !== $institute->id) abort(403);

        $service = new PassoutService();
        $service->logDocumentAccess($enrollmentno, 'transcript_card', 'institute', $institute->id);
        $data = $service->getConsolidatedMarksheet($enrollmentno);

        $studentsprofile = $this->findStudentByEnrollment($enrollmentno);
        $groupedByYear = $data['grouped_by_year'];
        $students = $data['grouped_by_year']->flatten(1)->first();
        $course = CreateCourse::where('academic_course_name', $passout->course_name)->first();
        $sign = AddSign::first();

        return view('institute.transcript-card', compact(
            'groupedByYear', 'studentsprofile', 'course', 'sign', 'passout', 'students'
        ));
    }

    private function findStudentByEnrollment(string $enrollmentNo)
    {
        return StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first()
            ?? InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first()
            ?? OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first()
            ?? OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first();
    }

    // ─── Syllabus (Read-Only) ───────────────────────────────────

    public function InstituteSyllabus(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $query = Syllabus::query();

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        if ($request->filled('course')) {
            $query->where('course', $request->course);
        } elseif ($request->filled('department')) {
            // When no specific course is selected, restrict to courses this institute has enrolled students in (new only)
            $enrolledCourses = $this->getInstituteEnrolledCourses($institute->institute_name, $request->department);
            $query->whereIn('course', $enrolledCourses);
        }

        $data = $query->orderBy('department')->orderBy('course')->orderBy('year')->orderBy('semester')->orderBy('id')->get();

        if ($data->isEmpty()) {
            return response()->json(['status' => 404, 'message' => 'No syllabus found for the selected filters.']);
        }

        return response()->json(['status' => 200, 'data' => $data]);
    }

    public function InstituteSyllabusPdf(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $department = $request->input('department');
        $course = $request->input('course');

        $query = Syllabus::query();
        if ($department) {
            $query->where('department', $department);
        }
        if ($course) {
            $query->where('course', $course);
        } elseif ($department) {
            // When no specific course is selected, restrict to courses this institute has enrolled students in (new only)
            $enrolledCourses = $this->getInstituteEnrolledCourses($institute->institute_name, $department);
            $query->whereIn('course', $enrolledCourses);
        }

        $syllabuses = $query->orderBy('year')->orderBy('semester')->orderBy('id')->get();

        $subject = null;

        // Pre-sized logo (logo-pdf.png, 400px) — embedded directly, so it works on a
        // server without php-gd and needs no runtime downscale/cache. See PdfImage.
        $logoBase64 = \App\Support\PdfImage::dataUri(public_path('assets/images/logo-pdf.png'), 400);

        $pdf = Pdf::loadView('institute.syllabus-pdf', compact('syllabuses', 'department', 'course', 'subject', 'logoBase64'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'syllabus' . ($course ? '-' . str_replace(' ', '-', $course) : '') . '.pdf';

        return $pdf->stream($filename);
    }

    public function InstituteSubjectSyllabusPdf($id)
    {
        $syllabus = Syllabus::findOrFail($id);

        // Only pass the single syllabus item — no other courses/subjects
        $syllabuses = collect([$syllabus]);

        $department = $syllabus->department;
        $course = $syllabus->course;
        $subject = $syllabus->subject_name;

        // Pre-sized logo (logo-pdf.png, 400px) — embedded directly, so it works on a
        // server without php-gd and needs no runtime downscale/cache. See PdfImage.
        $logoBase64 = \App\Support\PdfImage::dataUri(public_path('assets/images/logo-pdf.png'), 400);

        $pdf = Pdf::loadView('institute.syllabus-pdf', compact('syllabuses', 'department', 'course', 'subject', 'logoBase64'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'syllabus-' . str_replace(' ', '-', $subject) . '.pdf';

        return $pdf->stream($filename);
    }

    // ─── Datesheet (Read-Only) ───────────────────────────────────

    /**
     * Return distinct session names available in the datesheet table
     * for the given department + course (cascading filter helper).
     */
    public function InstituteDatesheetFilters(Request $request)
    {
        $field = $request->input('field'); // e.g. 'session', 'batch', 'exam_held', 'year_sem'
        if (!in_array($field, ['session', 'batch', 'exam_held', 'year_sem'], true)) {
            return response()->json(['status' => 422, 'message' => 'Invalid filter field.'], 422);
        }
        $institute = Auth::guard('center')->user();
        $query = Datesheet::query();

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        if ($request->filled('course')) {
            $query->where('course', $request->course);
        } elseif ($request->filled('department')) {
            // When no specific course is selected, restrict to courses this institute has enrolled students in
            $enrolledCourses = InstituteStudentPersonalDetails::where('institute_name', $institute->institute_name)
                ->where('applicant_course_department', $request->department)
                ->select('applicant_course')
                ->distinct()
                ->pluck('applicant_course')
                ->toArray();
            if (!empty($enrolledCourses)) {
                $query->whereIn('course', $enrolledCourses);
            }
        }
        if ($request->filled('session')) {
            $query->where('session', $request->session);
        }
        if ($request->filled('batch')) {
            $query->where('batch', $request->batch);
        }

        if ($field === 'year_sem') {
            $rows = $query->select('year', 'semester')->distinct()->orderBy('year')->orderBy('semester')->get();
            $options = $rows->map(function ($r) {
                $parts = array_filter([$r->year, $r->semester ? 'Sem ' . $r->semester : null]);
                $label = implode(' — ', $parts);
                if (empty($label)) {
                    $label = 'Final';
                }
                return [
                    'label'    => $label,
                    'year'     => $r->year,
                    'semester' => $r->semester,
                ];
            })->values();
            return response()->json(['status' => 200, 'options' => $options]);
        }

        $values = $query->distinct()->pluck($field)->filter()->sort()->values();
        return response()->json(['status' => 200, 'data' => $values]);
    }

    /**
     * AJAX endpoint — fetch datesheet rows based on filters.
     */
    public function InstituteDatesheet(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $query = Datesheet::query();

        if ($request->filled('department')) $query->where('department', $request->department);
        if ($request->filled('course'))     $query->where('course', $request->course);
        elseif ($request->filled('department')) {
            // When no specific course is selected, restrict to courses this institute has enrolled students in
            $enrolledCourses = InstituteStudentPersonalDetails::where('institute_name', $institute->institute_name)
                ->where('applicant_course_department', $request->department)
                ->select('applicant_course')
                ->distinct()
                ->pluck('applicant_course')
                ->toArray();
            if (!empty($enrolledCourses)) {
                $query->whereIn('course', $enrolledCourses);
            }
        }
        if ($request->filled('session'))    $query->where('session', $request->session);
        if ($request->filled('batch'))      $query->where('batch', $request->batch);
        if ($request->filled('exam_held'))  $query->where('exam_held', $request->exam_held);
        if ($request->filled('year'))       $query->where('year', $request->year);
        if ($request->filled('semester'))   $query->where('semester', $request->semester);

        $data = $query->orderBy('exam_date')->orderBy('start_time')->get();

        if ($data->isEmpty()) {
            return response()->json(['status' => 404, 'message' => 'No datesheet found for the selected filters.']);
        }

        return response()->json(['status' => 200, 'data' => $data]);
    }

    /**
     * Download datesheet as PDF with institute logo and watermark.
     */
    public function InstituteDatesheetPdf(Request $request)
    {
        $institute = Auth::guard('center')->user();
        $query = Datesheet::query();

        if ($request->filled('department')) $query->where('department', $request->department);
        if ($request->filled('course'))     $query->where('course', $request->course);
        elseif ($request->filled('department')) {
            // When no specific course is selected, restrict to courses this institute has enrolled students in
            $enrolledCourses = InstituteStudentPersonalDetails::where('institute_name', $institute->institute_name)
                ->where('applicant_course_department', $request->department)
                ->select('applicant_course')
                ->distinct()
                ->pluck('applicant_course')
                ->toArray();
            if (!empty($enrolledCourses)) {
                $query->whereIn('course', $enrolledCourses);
            }
        }
        if ($request->filled('session'))    $query->where('session', $request->session);
        if ($request->filled('batch'))      $query->where('batch', $request->batch);
        if ($request->filled('exam_held'))  $query->where('exam_held', $request->exam_held);
        if ($request->filled('year'))       $query->where('year', $request->year);
        if ($request->filled('semester'))   $query->where('semester', $request->semester);
        if ($request->filled('subject_id')) $query->where('id', $request->subject_id);

        $datesheets = $query->orderBy('exam_date')->orderBy('start_time')->get();

        $department = $request->input('department');
        $course     = $request->input('course');
        $session    = $request->input('session');
        $batch      = $request->input('batch');
        $examHeld   = $request->input('exam_held');
        $year       = $request->input('year');
        $semester   = $request->input('semester');

        // Pre-sized logo (logo-pdf.png, 400px) — embedded directly, so it works on a
        // server without php-gd and needs no runtime downscale/cache. See PdfImage.
        $logoBase64 = \App\Support\PdfImage::dataUri(public_path('assets/images/logo-pdf.png'), 400);
        $appName = config('app.name', 'Global Allied Healthcare Skill Council');

        // Load sign & stamp from admin panel — downscaled
        $signBase64 = null;
        $stampBase64 = null;
        $signName = 'Globe Allied Healthcare Skill Council';
        $sign = \App\Models\AddSign::first();
        if ($sign) {
            if ($sign->director_academics) {
                $signBase64 = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $sign->director_academics), 400);
            }
            if ($sign->stamp_pic) {
                $stampBase64 = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $sign->stamp_pic), 400);
            }
        }

        $pdf = Pdf::loadView('institute.datesheet-pdf', compact(
            'datesheets', 'department', 'course', 'session', 'batch',
            'examHeld', 'year', 'semester', 'logoBase64', 'appName',
            'signBase64', 'stampBase64', 'signName'
        ));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'datesheet' . ($course ? '-' . str_replace(' ', '-', $course) : '') . '.pdf';

        return $pdf->stream($filename);
    }

    // ─── Wallet Methods ────────────────────────────────────────

    // ─── Wallet Methods ────────────────────────────────────────

    public function WalletDashboard()
    {
        $institute = Auth::guard('center')->user();
        $walletService = new WalletService();
        $wallet = $walletService->getOrCreateWallet($institute->id);

        $transactions = WalletTransaction::where('institute_id', $institute->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($txn) {
                return [
                    'id' => $txn->id,
                    'type' => $txn->type,
                    'amount' => (float) $txn->amount,
                    'balance_before' => (float) $txn->balance_before,
                    'balance_after' => (float) $txn->balance_after,
                    'purpose' => $txn->purpose,
                    'purpose_label' => \App\Support\WalletPurpose::label($txn->purpose),
                    'shows_mode_badge' => \App\Support\WalletPurpose::showsModeBadge($txn->purpose),
                    'document_mode' => $txn->document_mode,
                    'reference_id' => $txn->reference_id,
                    'reference_label' => $txn->referenceLabel(),
                    'note' => $txn->note,
                    // Wallet screens show IST, not the UTC the ledger stores.
                    'created_at' => $this->istTime($txn->created_at),
                ];
            });

        $creditRequests = WalletCreditRequest::where('institute_id', $institute->id)
            ->orderBy('requested_at', 'desc')
            ->get()
            ->map(function ($req) {
                return [
                    'id' => $req->id,
                    'requested_amount' => (float) $req->requested_amount,
                    'status' => $req->status,
                    'payment_reference' => $req->payment_reference,
                    'payment_mode' => $req->payment_mode,
                    'payment_date' => ($req->payment_date instanceof \DateTimeInterface) ? $req->payment_date->format('d-m-Y') : ($req->payment_date ? (string)$req->payment_date : ''),
                    'payment_screenshot' => $req->payment_screenshot,
                    'admin_note' => $req->admin_note,
                    // Wallet screens show IST, not the UTC the ledger stores.
                    'requested_at' => $this->istTime($req->requested_at),
                    'actioned_at' => $this->istTime($req->actioned_at),
                ];
            });

        return response()->json([
            'status' => 200,
            'wallet' => [
                'balance' => (float) $wallet->balance,
                'total_credited' => (float) $wallet->total_credited,
                'total_debited' => (float) $wallet->total_debited,
            ],
            'transactions' => $transactions,
            'credit_requests' => $creditRequests,
        ]);
    }

    public function SubmitCreditRequest(Request $request)
    {
        $institute = Auth::guard('center')->user();

        $request->validate([
            'requested_amount' => 'required|numeric|min:1|max:9999999',
            'payment_reference' => [
                'required', 'string', 'max:100',
                // Unique among pending/approved credit requests; a rejected request frees the reference
                Rule::unique('wallet_credit_requests', 'payment_reference')->whereNot('status', 'rejected'),
            ],
            'payment_mode' => 'required|string|max:50',
            'payment_date' => 'required|date',
            'payment_screenshot' => 'required|file|mimes:jpg,jpeg,png,pdf|max:200',
        ], [
            'requested_amount.required' => 'Please enter amount.',
            'requested_amount.numeric' => 'Amount must be a number.',
            'requested_amount.min' => 'Amount must be at least 1.',
            'requested_amount.max' => 'Amount must not exceed 99,99,999.',
            'payment_reference.required' => 'Please enter payment reference / UTR number.',
            'payment_reference.max' => 'Payment reference should not exceed 100 characters.',
            'payment_reference.unique' => 'This payment reference / UTR number has already been used. Please enter a valid one.',
            'payment_mode.required' => 'Please select payment mode.',
            'payment_date.required' => 'Please select payment date.',
            'payment_screenshot.required' => 'Please upload payment screenshot.',
            'payment_screenshot.mimes' => 'Screenshot must be jpg, jpeg, png or pdf.',
            'payment_screenshot.max' => 'Screenshot must not exceed 200KB.',
        ]);

        $pendingCount = WalletCreditRequest::where('institute_id', $institute->id)
            ->where('status', 'pending')
            ->count();

        if ($pendingCount > 0) {
            return response()->json([
                'status' => 400,
                'message' => 'You already have a pending credit request. Please wait for admin approval before submitting a new one.',
            ], 400);
        }

        $data = [
            'institute_id' => $institute->id,
            'requested_amount' => (float) $request->requested_amount,
            'status' => 'pending',
            'payment_reference' => $request->payment_reference,
            'payment_mode' => $request->payment_mode,
            'payment_date' => $request->payment_date,
            'requested_at' => now(),
        ];

        if ($request->hasFile('payment_screenshot')) {
            $data['payment_screenshot'] = $request->file('payment_screenshot')->store('wallet_screenshots', 'public');
        }

        WalletCreditRequest::create($data);

        return response()->json([
            'status' => 200,
            'message' => 'Credit request submitted successfully! Awaiting admin approval.',
        ]);
    }

    public function LookupStudent($identifier)
    {
        $institute = Auth::guard('center')->user();
        $identifier = trim($identifier);
        $service = new PassoutService();
        $resolved = $service->resolveStudent($identifier);

        if (!$resolved['type'] || !$resolved['student']) {
            return response()->json(['status' => 404, 'message' => 'No student found with this enrollment/application number.']);
        }

        $s = $resolved['student'];
        $type = $resolved['type'];

        $studentInfo = [
            'type' => $type,
            'name' => '',
            'father_name' => '',
            'course' => '',
            'institute' => $resolved['institute_name'] ?? '',
            'enrollment_no' => '',
            'status' => '',
        ];

        if ($type === 'admin_student') {
            $studentInfo['name'] = ($s->applicant_first_name ?? '') . ' ' . ($s->applicant_last_name ?? '');
            $studentInfo['father_name'] = $s->applicant_father_name ?? '';
            $studentInfo['course'] = $s->applicant_course ?? '';
            $studentInfo['enrollment_no'] = $s->applicant_enrollment_no ?? '';
            $studentInfo['status'] = $s->status ?? '';
        } elseif ($type === 'institute_student') {
            // Must belong to this institute
            if ($resolved['institute_id'] !== $institute->id) {
                return response()->json(['status' => 403, 'message' => 'This student does not belong to your institute.']);
            }
            $studentInfo['name'] = ($s->applicant_first_name ?? '') . ' ' . ($s->applicant_last_name ?? '');
            $studentInfo['father_name'] = $s->applicant_father_name ?? '';
            $studentInfo['course'] = $s->applicant_course ?? '';
            $studentInfo['enrollment_no'] = $s->applicant_enrollment_no ?? '';
            $studentInfo['status'] = $s->status ?? '';
        } elseif ($type === 'old_admin') {
            $studentInfo['name'] = $s->old_name ?? '';
            $studentInfo['father_name'] = $s->old_fathername ?? '';
            $studentInfo['course'] = $s->old_course ?? '';
            $studentInfo['enrollment_no'] = $s->enrollment_no ?? '';
            $studentInfo['status'] = $s->status ?? '';
        } elseif ($type === 'old_institute') {
            if ($resolved['institute_id'] !== $institute->id) {
                return response()->json(['status' => 403, 'message' => 'This student does not belong to your institute.']);
            }
            $studentInfo['name'] = $s->old_name ?? '';
            $studentInfo['father_name'] = $s->old_fathername ?? '';
            $studentInfo['course'] = $s->old_course ?? '';
            $studentInfo['enrollment_no'] = $s->enrollment_no ?? '';
            $studentInfo['status'] = $s->status ?? '';
        } elseif ($type === 'online') {
            if ($resolved['institute_id'] !== $institute->id) {
                return response()->json(['status' => 403, 'message' => 'This student does not belong to your institute.']);
            }
            $studentInfo['name'] = $s->online_applicant_name ?? '';
            $studentInfo['father_name'] = $s->online_applicant_father_name ?? '';
            $studentInfo['course'] = $s->online_applicant_chcourse ?? '';
            $studentInfo['enrollment_no'] = $s->online_applicant_enrollment_no ?? '';
            $studentInfo['status'] = $s->status ?? '';
        }

        return response()->json(['status' => 200, 'student' => $studentInfo]);
    }

    public function FetchWalletBalance()
    {
        $institute = Auth::guard('center')->user();
        $walletService = new WalletService();
        $wallet = $walletService->getOrCreateWallet($institute->id);

        return response()->json([
            'status' => 200,
            'balance' => (float) $wallet->balance,
            'formatted' => number_format($wallet->balance, 2),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $institute = Auth::guard('center')->user();

        $validated = $request->validate([
            'institute_phone' => 'nullable|max:20',
            'institute_address' => 'nullable|max:500',
        ], [
            'institute_phone.max' => 'Phone number must not exceed 20 characters.',
            'institute_address.max' => 'Address must not exceed 500 characters.',
        ]);

        $institute->update([
            'institute_phone' => $validated['institute_phone'] ?? null,
            'institute_address' => $validated['institute_address'] ?? null,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Profile updated successfully.',
        ]);
    }

    public function changePassword(Request $request)
    {
        $institute = Auth::guard('center')->user();

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
            ],
            'new_password_confirmation' => 'required|string|min:8|same:new_password',
        ], [
            'new_password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one digit.',
            'new_password_confirmation.same' => 'Confirm password does not match new password.',
        ]);

        if (!Hash::check($validated['current_password'], $institute->password)) {
            return response()->json([
                'status' => 400,
                'message' => 'Current password is incorrect.',
            ], 400);
        }

        $institute->update([
            'password' => Hash::make($validated['new_password']),
            'password_show' => $validated['new_password'],
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Password changed successfully.',
        ]);
    }

    public function updateLogo(Request $request)
    {
        $institute = Auth::guard('center')->user();

        $validated = $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png|max:1024',
        ], [
            'logo.image' => 'The file must be an image.',
            'logo.mimes' => 'Logo must be a JPG or PNG file.',
            'logo.max' => 'Logo must not exceed 1MB.',
        ]);

        if ($institute->institute_logo && Storage::disk('public')->exists($institute->institute_logo)) {
            Storage::disk('public')->delete($institute->institute_logo);
        }

        $path = $request->file('logo')->store('institute_logos', 'public');
        $institute->update(['institute_logo' => $path]);

        return response()->json([
            'status' => 200,
            'message' => 'Logo updated successfully.',
            'logo_url' => asset('storage/' . $path),
        ]);
    }

    public function logout()
    {
        // Log audit trail before logout
        if (config('security.audit_log.enabled')) {
            $center = Auth::guard('center')->user();
            $loginTime = session('login_time');
            \App\Models\AuditLog::create([
                'user_type'  => 'center',
                'user_id'    => $center ? $center->id : null,
                'email'      => $center ? $center->institute_email : null,
                'action'     => 'center.logout',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'meta'       => [
                    'session_duration_seconds' => $loginTime ? now()->diffInSeconds($loginTime) : null,
                ],
                'created_at' => now(),
            ]);
        }

        Auth::guard('center')->logout();
        return redirect('/')->with('centerLogout', 'Logged out successfully!');
    }

    /**
     * Live fee preview — called via AJAX from the admission form when the
     * user selects a course + session. Uses server-side date comparison so
     * client clock manipulation has no effect.
     */
    public function ResolveFee(Request $request)
    {
        $request->validate([
            'course'   => 'required|string',
            'session'  => 'nullable|string',
            'duration' => 'nullable|string',
        ]);

        $institute = Auth::guard('center')->user();
        $info = \App\Models\CenterFee::resolveInfo($institute, $request->course, $request->session, $request->duration ?? null);

        return response()->json([
            'status'             => 200,
            'fee'                => $info['fee'],
            'fee_label'          => $info['fee_label'],
            'is_current_session' => $info['is_current_session'],
            'center_fee_type'    => $info['center_fee_type'],
            'has_center_fee'     => $info['has_center_fee'],
        ]);
    }

    /**
     * Return center fees for this institute filtered by department.
     * Resolves the applicable fee column based on the institute's center_fee_type.
     */
    public function FetchInstituteCenterFees(Request $request)
    {
        $request->validate(['department' => 'required|string']);

        $institute = Auth::guard('center')->user();

        // Course durations — each student type reads from its OWN course table:
        //   new → create_courses, old → clg_skill_development, 22-26 → clg_skill_development_22_26
        $newDurations = \App\Models\CreateCourse::where('department', $request->department)
            ->pluck('choose_duration', 'academic_course_name');
        $oldDurations = \App\Models\ClgSkillDevelopment::where('department', $request->department)
            ->pluck('duration', 'course');

        // New student fees — the institute's allotted center tier applies to the
        // current session, concluded sessions use the course's old fee.
        $newFees = \App\Models\CenterFee::where('department', $request->department)
            ->orderBy('course')
            ->get()
            ->map(function ($row) use ($institute, $newDurations) {
                return [
                    'course'      => $row->course,
                    // Fee rows carry their own duration now; fall back to the
                    // course table for legacy rows.
                    'duration'    => ($row->duration !== null && $row->duration !== '')
                        ? $row->duration
                        : ($newDurations[$row->course] ?? null),
                    'current_fee' => match ($institute->center_fee_type) {
                        'center1' => (float) $row->center_fee1,
                        'center2' => (float) $row->center_fee2,
                        'center3' => (float) $row->center_fee3,
                        default   => null,
                    },
                    'old_fee'     => \App\Models\CenterFee::resolveOldFee($row, $institute),
                ];
            });

        // Old student fees — the institute's allotted old tier (not session based).
        $oldFees = \App\Models\OldCenterFee::where('department', $request->department)
            ->orderBy('course')
            ->get()
            ->map(function ($row) use ($institute, $oldDurations) {
                $type = $institute->old_center_fee_type;
                return [
                    'course'   => $row->course,
                    // Fee rows carry their own duration now; fall back to the
                    // course table for legacy rows.
                    'duration' => ($row->duration !== null && $row->duration !== '')
                        ? $row->duration
                        : ($oldDurations[$row->course] ?? null),
                    'fee'      => in_array($type, \App\Models\OldCenterFee::FEE_TYPES, true)
                        ? (float) $row->{$type}
                        : null,
                ];
            });

        // 22-26 student fees — current session uses the new fee, other sessions
        // use the institute's allotted 22-26 tier. Duration comes from the fee row
        // itself (fees are unique per course + duration).
        $s226Fees = \App\Models\OldCenterFee226::where('department', $request->department)
            ->orderBy('course')
            ->get()
            ->map(function ($row) use ($institute) {
                $type = $institute->fee_226_type;
                return [
                    'course'      => $row->course,
                    'duration'    => $row->duration !== '' && $row->duration !== null ? $row->duration : null,
                    'current_fee' => $row->new_fee !== null ? (float) $row->new_fee : null,
                    'old_fee'     => in_array($type, \App\Models\OldCenterFee226::FEE_TYPES, true)
                        ? (float) $row->{$type}
                        : null,
                ];
            });

        return response()->json([
            'status' => 200,
            'data'   => [
                'new'  => $newFees,
                'old'  => $oldFees,
                's226' => $s226Fees,
            ],
        ]);
    }

    // ========== INSTITUTE RENEWAL FLOW ==========

    public function GetRenewalInfo()
    {
        $institute = Auth::guard('center')->user();
        $plans = \App\Models\InstituteRenewalPlan::where('status', 'active')
            ->orderBy('duration_years', 'asc')
            ->get()
            ->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'duration_years' => $plan->duration_years,
                    'price' => (float) $plan->price,
                ];
            });

        $wallet = $this->walletService->getOrCreateWallet($institute->id);

        // Calculate days remaining until expiry
        $renewalDaysRemaining = null;
        if ($institute->institute_end_date) {
            try {
                $endDate = $institute->institute_end_date;
                if (is_string($endDate)) {
                    $endDate = \Carbon\Carbon::parse($endDate);
                } elseif ($endDate instanceof \DateTime) {
                    $endDate = \Carbon\Carbon::instance($endDate);
                }
                $renewalDaysRemaining = \Carbon\Carbon::today()->diffInDays($endDate, false);
            } catch (\Exception $e) {
                $renewalDaysRemaining = null;
            }
        }

        return response()->json([
            'status' => 200,
            'institute' => [
                'id' => $institute->id,
                'name' => $institute->institute_name,
                'current_expiry_date' => $institute->institute_end_date ? date('d-m-Y', strtotime($institute->institute_end_date)) : 'N/A',
                'wallet_balance' => (float) $wallet->balance,
                'renewal_days_remaining' => $renewalDaysRemaining,
            ],
            'plans' => $plans,
        ]);
    }

    public function RequestRenewal(Request $request)
    {
        $request->validate([
            'duration_years' => 'required|integer|min:1',
        ]);

        $institute = Auth::guard('center')->user();

        // Guard: renewal requests only allowed within 30 days of expiry
        if ($institute->institute_end_date) {
            try {
                $endDate = $institute->institute_end_date;
                if (is_string($endDate)) {
                    $endDate = \Carbon\Carbon::parse($endDate);
                } elseif ($endDate instanceof \DateTime) {
                    $endDate = \Carbon\Carbon::instance($endDate);
                }
                $daysRemaining = \Carbon\Carbon::today()->diffInDays($endDate, false);
                if ($daysRemaining !== null && $daysRemaining > 30) {
                    return response()->json([
                        'status' => 400,
                        'message' => "Renewal requests are only allowed within 30 days of expiry. You still have {$daysRemaining} days remaining.",
                    ], 400);
                }
            } catch (\Exception $e) {
                // If date parsing fails, allow the request to proceed
            }
        }

        $plan = \App\Models\InstituteRenewalPlan::where('duration_years', $request->duration_years)
            ->where('status', 'active')
            ->first();

        if (!$plan) {
            return response()->json([
                'status' => 400,
                'message' => 'Invalid renewal plan selected.',
            ], 400);
        }

        $existingPending = \App\Models\InstituteRenewalRequest::where('institute_id', $institute->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingPending) {
            return response()->json([
                'status' => 400,
                'message' => 'You already have a pending renewal request. Please wait for admin approval.',
            ], 400);
        }

        \App\Models\InstituteRenewalRequest::create([
            'institute_id' => $institute->id,
            'duration_years' => $request->duration_years,
            'amount' => $plan->price,
            'status' => 'pending',
            'current_expiry_date' => $institute->institute_end_date,
            'requested_at' => now(),
        ]);

        return response()->json([
            'status' => 201,
            'message' => 'Renewal request submitted successfully. Please wait for admin approval.',
        ]);
    }

    public function GetRenewalHistory()
    {
        $institute = Auth::guard('center')->user();
        $history = \App\Models\InstituteRenewalRequest::where('institute_id', $institute->id)
            ->orderBy('requested_at', 'desc')
            ->get()
            ->map(function ($req) {
                $statusClass = match ($req->status) {
                    'pending' => 'warning',
                    'approved' => 'success',
                    'rejected' => 'danger',
                    default => 'secondary',
                };

                return [
                    'id' => $req->id,
                    'duration_years' => $req->duration_years,
                    'amount' => (float) $req->amount,
                    'status' => $req->status,
                    'status_class' => $statusClass,
                    'current_expiry_date' => $req->current_expiry_date ? $req->current_expiry_date->format('d-m-Y') : 'N/A',
                    'new_expiry_date' => $req->new_expiry_date ? $req->new_expiry_date->format('d-m-Y') : null,
                    'admin_note' => $req->admin_note,
                    'requested_at' => $req->requested_at ? $req->requested_at->format('d-m-Y H:i') : '',
                    'actioned_at' => $req->actioned_at ? $req->actioned_at->format('d-m-Y H:i') : null,
                ];
            });

        return response()->json([
            'status' => 200,
            'history' => $history,
        ]);
    }

    // ===== ADMIT CARD CASCADE FILTERS =====

    public function FetchInstAdmitCardSessions(Request $request)
    {
        $course = $request->course;

        $query = \App\Models\Datesheet::select('session')
            ->distinct()
            ->orderBy('session');

        if ($course) {
            $query->where('course', $course);
        }

        $sessions = $query->pluck('session')->filter()->values();
        return response()->json(['status' => 200, 'sessions' => $sessions]);
    }

    public function FetchInstAdmitCardYearsSems(Request $request)
    {
        $course = $request->course;
        $session = $request->session;

        $query = \App\Models\Datesheet::select('year', 'semester')
            ->distinct()
            ->orderBy('year')
            ->orderBy('semester');

        if ($course)  $query->where('course', $course);
        if ($session) $query->where('session', $session);

        $rows = $query->get();
        $options = $rows->map(function ($r) {
            $parts = array_filter([$r->year, $r->semester ? 'Sem ' . $r->semester : null]);
            return [
                'label'    => implode(' - ', $parts) ?: '',
                'year'     => $r->year,
                'semester' => $r->semester,
            ];
        })->filter(fn($o) => $o['label'] !== '')->values();

        return response()->json(['status' => 200, 'options' => $options]);
    }

    public function FetchInstAdmitCardBatches(Request $request)
    {
        $session = $request->session;
        $course  = $request->course;
        $year    = $request->year;

        // Query datesheet table (has year column) for available batches
        $query = \App\Models\Datesheet::select('batch')
            ->distinct()
            ->orderBy('batch');

        if ($session) $query->where('session', $session);
        if ($course)  $query->where('course', $course);
        if ($year)    $query->where('year', $year);

        $batches = $query->pluck('batch')->filter()->values();

        // Fallback: if no results from datesheet, get batches from admit_cards
        if ($batches->isEmpty()) {
            $institute = \App\Models\AddInstitute::where('institute_name', auth()->user()->institute_name)->first();
            if ($institute) {
                $query2 = \App\Models\AdmitCard::where('institute_id', $institute->id)
                    ->where('status', 'approved')
                    ->select('batch')
                    ->distinct()
                    ->orderBy('batch');
                if ($session) $query2->where('session', $session);
                if ($course) {
                    $query2->whereHas('student', function ($q) use ($course) {
                        $q->where('applicant_course', $course);
                    });
                }
                $batches = $query2->pluck('batch')->filter()->values();
            }
        }

        return response()->json(['status' => 200, 'batches' => $batches]);
    }

    // ===== ADMIT CARDS =====

    public function FetchInstituteAdmitCards(Request $request)
    {
        $institute = \App\Models\AddInstitute::where('institute_name', auth()->user()->institute_name)->first();
        if (!$institute) {
            return response()->json(['status' => 200, 'data' => []]);
        }

        // No-syllabus departments have no admit card flow
        $noSyllabusDepts = \App\Models\CreateDepartment::where('has_syllabus', false)->pluck('academic_department_name')->all();

        $query = \App\Models\AdmitCard::with('student')
            ->where('institute_id', $institute->id)
            ->where('status', 'approved')
            ->where(function ($q) use ($noSyllabusDepts) {
                $q->whereDoesntHave('student', function ($sq) use ($noSyllabusDepts) {
                    $sq->whereIn('applicant_course_department', $noSyllabusDepts);
                });
            });

        if ($request->filled('session'))    $query->where('session', $request->session);
        if ($request->filled('batch'))      $query->where('batch', $request->batch);
        if ($request->filled('year'))       $query->where('year', $request->year);
        if ($request->filled('semester'))   $query->where('semester', $request->semester);
        if ($request->filled('department')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('applicant_course_department', $request->department);
            });
        }
        if ($request->filled('course')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('applicant_course', $request->course);
            });
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('applicant_enrollment_no', 'LIKE', "%{$search}%")
                  ->orWhere('applicant_first_name', 'LIKE', "%{$search}%")
                  ->orWhere('applicant_last_name', 'LIKE', "%{$search}%");
            });
        }

        $cards = $query->orderBy('created_at', 'desc')->get();
        return response()->json(['status' => 200, 'data' => $cards]);
    }

    public function GenerateInstituteAdmitCardPdf($studentId)
    {
        try {
            $institute = \App\Models\AddInstitute::where('institute_name', auth()->user()->institute_name)->first();
            if (!$institute) {
                return response()->json(['status' => 'error', 'message' => 'Institute not found.'], 404);
            }

            $student = \App\Models\InstituteStudentPersonalDetails::where('id', $studentId)
                ->where('institute_name', $institute->institute_name)
                ->firstOrFail();

            $admitCard = \App\Models\AdmitCard::where('student_id', $studentId)
                ->where('institute_id', $institute->id)
                ->where('status', 'approved')
                ->when(request('card_id'), fn($query, $cardId) => $query->whereKey($cardId))
                ->first();

            if (!$admitCard || $admitCard->status === 'hold') {
                return response()->json(['status' => 'error', 'message' => 'Admit card is on hold or not found.'], 403);
            }

            // Subjects with derived short codes — filtered by course/department
            $subjects = \App\Models\Datesheet::where('session', $admitCard->session)
                ->where('course', $student->applicant_course ?? '')
                ->where('department', $student->applicant_course_department ?? '')
                // Older cards did not retain the datesheet batch. Do not turn a
                // missing legacy value into `WHERE batch IS NULL`.
                ->when($admitCard->batch, fn($query, $batch) => $query->where('batch', $batch))
                ->when($admitCard->exam_held, fn($query, $examHeld) => $query->where('exam_held', $examHeld))
                ->when($admitCard->year, fn($query, $year) => $query->where('year', $year))
                ->when($admitCard->semester, fn($query, $semester) => $query->where('semester', $semester))
                ->orderBy('exam_date')
                ->get()
                ->map(function ($sub) {
                    // Use subject_code from datesheet, or derive a short code from the name
                    if (!empty($sub->subject_code)) {
                        $sub->code = $sub->subject_code;
                    } else {
                        $name = strtoupper(preg_replace('/[^A-Z0-9]/', '', $sub->subject_name));
                        $sub->code = substr($name, 0, 4) ?: 'SUB';
                    }
                    return $sub;
                });

            // Admin logo — downscaled base64 (source is multi-megapixel; full size makes Dompdf extremely slow)
            $logoBase64 = \App\Support\PdfImage::dataUri(public_path('assets/images/logo.png'), 400);

            // Student photo — downscaled base64
            $studentPhotoBase64 = null;
            if ($student->applicant_profile) {
                $studentPhotoBase64 = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $student->applicant_profile), 400);
            }

            $studentName = trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')) ?: '—';
            $examTitle = ($admitCard->exam_held ?: 'End-Term Examination') . ' ' . ($admitCard->session ?? '');

            // Stamp from admin panel (AddSign)
            $stampBase64 = null;
            $controllerSignature = null;
            $sign = \App\Models\AddSign::first();
            if ($sign && $sign->stamp_pic) {
                $stampBase64 = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $sign->stamp_pic), 400);
            }
            if ($sign && $sign->examination_controller) {
                $controllerSignature = \App\Support\PdfImage::dataUri(storage_path('app/public/' . $sign->examination_controller), 400);
            }

            $appName = config('app.name', 'Globe Allied Healthcare Skill Council (GAHSC)');

            $appName = config('app.name', 'Globe Allied Healthcare Skill Council (GAHSC)');

            $documentService = app(StudentDocumentService::class);
            $document = $documentService->issue(
                $student->applicant_enrollment_no, 'institute', 'admit_card', (string) $admitCard->id, null,
                ['admit_card_id' => $admitCard->id, 'session' => $admitCard->session]
            );
            $qrCodeImgBase64 = $documentService->qrImage($document);
            $barcodeBase64 = $documentService->barcodeImage($document);
            $barcodeMime = 'image/png';

            $instructions = [
                'Carry a printed copy of this <strong>Admit Card</strong> to the examination hall.',
                'Use only <strong>blue ball pens</strong> for writing answers.',
                '<strong>Mobile phones</strong> and electronic gadgets are strictly prohibited.',
                'Any <strong>misconduct</strong> will result in disqualification.',
                'Report to the examination hall <strong>15 minutes</strong> before the scheduled time.',
                'Students must bring their own <strong>stationery</strong> and <strong>calculator</strong> (if allowed).',
            ];

            $data = [
                'student'            => $student,
                'student_name'       => $studentName,
                'student_photo'      => $studentPhotoBase64,
                'admit_card'         => $admitCard,
                'subjects'           => $subjects,
                'exam_title'         => $examTitle,
                'university_logo'    => $logoBase64,
                'university_address' => (($adminInfo = \App\Models\AdminInfo::first()) && $adminInfo->is_active && $adminInfo->address) ? $adminInfo->address : 'Registered Office: 248, Global Education House, 2nd Floor, Sector-12, Dwarka, New Delhi - 110075, India',
                'watermark_text'     => 'GLOBAL HEALTH',
                'controller_signature' => $controllerSignature,
                'stamp_img'          => $stampBase64,
                'roll_number'        => $admitCard->roll_no ?? $student->applicant_enrollment_no,
                'semester_year'      => $subjects->first() ? ($subjects->first()->semester ?? ($subjects->first()->year ?? '—')) : '—',
                'instructions'       => $instructions,
                'app_name'           => $appName,
                'barcode_text'       => $document->barcode_value,
                'centre_name'        => $institute ? $institute->institute_name : $student->institute_name,
                'centre_address'     => $institute ? $institute->institute_address : '',
                'centre_code'        => $institute ? $institute->institute_code : '',
                'qr_code'            => $qrCodeImgBase64,
                'qr_mime'            => 'image/svg+xml',
                'barcode'            => $barcodeBase64,
                'barcode_mime'       => $barcodeMime,
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.admit-card', $data);
            $pdf->setPaper('A4', 'portrait');

            return $pdf->stream('admit-card-' . $student->applicant_enrollment_no . '.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate admit card: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ===== ID CARD FOR INSTITUTE STUDENTS =====

    public function GenerateInstituteIdCard($enrollmentNo)
    {
        $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        if (!$student) {
            abort(404, 'Student not found');
        }

        // Get institute
        $instituteName = $student->institute_name ?? 'Institute';
        $institute = AddInstitute::where('institute_name', $instituteName)->first();

        // Get signature data
        $sign = AddSign::first();

        $data = [
            'student' => $student,
            'institute_name' => $instituteName,
            'institute_logo' => $institute->institute_logo ?? null,
            'institute_address' => $institute->institute_address ?? ($institute->institute_city ?? '') . ', ' . ($institute->institute_state ?? ''),
            'institute_code' => $institute->institute_code ?? '',
            'theme' => [
                'primary' => '#7A0C12',
                'secondary' => '#F4B400',
                'primary_light' => '#A3151E',
            ],
            'director_signature' => $sign->director_academics ?? null,
            'official_stamp' => $sign->stamp_pic ?? null,
            'batch' => '',
            'year' => $student->applicant_course_year ?? '—',
            'session' => $student->applicant_course_session ?? '—',
            'validity_from' => $student->applicant_course_session ?? 'Issue Date',
            // Month/year only: Issued On = admission month, Valid Up To =
            // admission month + this course's duration (see IdCardService).
            'issued_on' => \App\Services\IdCardService::cardDates($student)['issued_on'],
            'validity_to' => \App\Services\IdCardService::cardDates($student)['valid_to'] ?? 'Ongoing',
            'blood_group' => $student->applicant_blood_grp ?? '—',
            'course_code' => $student->applicant_course ?? '—',
        ];

        $documentService = app(StudentDocumentService::class);
        $idCardDocument = $documentService->issueIdCard($student->applicant_enrollment_no, 'institute');
        // PNG (raster) QR so it survives html2canvas export to image (SVG-in-<img> does not).
        $data['id_card_qr'] = $documentService->qrImagePng($idCardDocument);

        return view('idcard.student-id-card', $data);
    }

    // ═══════════════════════════════════════════════════════════════
    // OLD STUDENT TRANSCRIPT (request / pending / approved)
    // ═══════════════════════════════════════════════════════════════

    /**
     * Institute asks admin permission for a transcript of one of its own
     * old students. One active request + one approved transcript per student.
     */
    public function InstituteRequestTranscript(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);
        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();

            // Certificate-registry old students (the larger legacy population):
            // the student belongs to this institute when the certificate's centre
            // code/name matches the logged-in institute.
            if (!$student) {
                $legacy = \Illuminate\Support\Facades\DB::table('clg_certificate')
                    ->where('enrollment_no', $enrollmentNo)
                    ->where('deleted', 0)
                    ->orderBy('id')
                    ->first();

                if ($legacy) {
                    $instituteCode = trim((string) ($institute->institute_code ?? ''));
                    $centerCode = trim((string) ($legacy->center_code ?? ''));
                    $centerName = (string) ($legacy->center_name ?? '');
                    $owned = ($instituteCode !== '' && $centerCode !== '' && strcasecmp($instituteCode, $centerCode) === 0)
                        || (!empty($institute->institute_name) && $centerName !== '' && stripos($centerName, $institute->institute_name) !== false);
                    if ($owned) {
                        $student = $legacy;
                    }
                }
            }

            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No old student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\OldTranscript::hasApprovedTranscript($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A transcript is already approved for this student. Duplicate transcripts are not allowed.',
                ], 422);
            }

            if (\App\Models\OldTranscript::hasActiveRequest($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A transcript request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row back to
            // "waiting for admin approval" instead of stacking a duplicate, so
            // the rejected badge does not linger in the institute's request tab.
            $rejected = \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('section', 'old')
                ->where('status', \App\Models\OldTranscript::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                // Drop any older rejected duplicates for the same enrollment.
                \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('section', 'old')
                    ->where('status', \App\Models\OldTranscript::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\OldTranscript::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFee::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Transcript request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $transcript = \App\Models\OldTranscript::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? $student->student_name ?? '',
                'course' => $student->old_course ?? $student->course ?? '',
                'department' => $student->old_course_department ?? null,
                'status' => \App\Models\OldTranscript::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFee::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Transcript request sent to admin for approval.',
                'id' => $transcript->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Registry Document-Serial map for the current list request.
     *
     * Batch-resolved once per list endpoint (ONE query) instead of per row, and
     * held on the instance so the row-mapping closures can read it without a
     * capture — the closures below bind $this automatically.
     *
     * 22-26 / new students display the registry Document Serial No. in place of
     * the legacy per-document number (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md §14).
     */
    private array $docAuthSerialMap = [];

    /** Document Serial No. for a row, from the batch map (null → caller shows "—"). */
    private function serialOf($row): ?string
    {
        if (!$row instanceof \Illuminate\Database\Eloquent\Model) {
            return null;
        }

        $hit = $this->docAuthSerialMap[$row->getTable() . ':' . $row->getKey()] ?? null;

        return $hit ? $hit->document_serial_no : null;
    }

    /**
     * Display fragment for a shared (old + 22-26 + new) renderer such as the
     * duplicate lists: emits the registry Document Serial No. for 22-26 / new
     * and the legacy column for old students, so one renderer serves all three
     * sections without ever leaking a legacy number into a G2/GN screen (§14).
     *
     * The G2/GN list endpoints populate $docAuthSerialMap; the old endpoint does
     * not, which is exactly the signal used to pick the mode.
     */
    private function listDocNo($row, string $legacyKey): array
    {
        if (!empty($this->docAuthSerialMap)) {
            return ['document_serial_no' => $this->serialOf($row)];
        }

        return [$legacyKey => $row instanceof \Illuminate\Database\Eloquent\Model ? $row->{$legacyKey} : null];
    }

    /**
     * Institute transcript lists per tab (request / pending / approved).
     * The request tab also shows rejected ones (with reason) so the institute
     * can retry.
     */
    public function InstituteTranscriptLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\OldTranscript::where('institute_id', $institute->id)
                ->where('section', 'old');
            if ($tab === 'request') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_REQUEST,
                    \App\Models\OldTranscript::STATUS_REJECTED,
                ]);
            } elseif ($tab === 'pending') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\OldTranscript::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // Old transcripts adopt the Auth No. rule: populate the serial map so
            // the list shows the registry Document Serial No.
            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), 'TR');

            $rows = $paged->getCollection()->map(function ($t) {
                return [
                    'id' => $t->id,
                    'institute_id' => $t->institute_id,
                    'institute_name' => $t->institute_name,
                    'enrollment_no' => $t->enrollment_no,
                    'student_name' => $t->student_name,
                    'course' => $t->course,
                    'status' => $t->status,
                    'transcript_no' => $t->transcript_no,
                    'document_serial_no' => $this->serialOf($t),
                    'issue_date' => $t->issue_date ? \Carbon\Carbon::parse($t->issue_date)->format('d-m-Y') : null,
                    'amount' => $t->amount !== null ? (float) $t->amount : null,
                    'rejection_reason' => $t->rejection_reason,
                    'requested_at' => $t->requested_at ? $t->requested_at->format('d-m-Y h:i A') : null,
                    'request_approved_at' => $t->request_approved_at ? $t->request_approved_at->format('d-m-Y h:i A') : null,
                    'hours_submitted_at' => $t->hours_submitted_at ? $t->hours_submitted_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $t->approved_at ? $t->approved_at->format('d-m-Y h:i A') : null,
                    'subjects_count' => $t->subjects()->count(),
                    'hours_missing' => $t->subjects()->hoursMissing()->count(),
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Subjects (grouped by approved year) of a pending/submitted transcript for
     * the institute to fill in theory/practical attendance hours.
     */
    public function FetchInstituteTranscriptSubjects($transcriptId)
    {
        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('id', $transcriptId)
                ->where('institute_id', $institute->id)
                ->where('section', 'old')
                ->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ])
                ->firstOrFail();

            $years = [];
            foreach ($transcript->subjects->groupBy('syllabus_year') as $year => $rows) {
                $years[] = [
                    'year' => $year,
                    'rows' => $rows->values()->map(function ($s) {
                        return [
                            'subject_id' => $s->id,
                            'subject_code' => $s->subject_code,
                            'subject_name' => $s->subject_name,
                            'theory_max_marks' => $s->theory_max_marks,
                            'practical_max_marks' => $s->practical_max_marks,
                            'theory_marks' => $s->theory_marks,
                            'practical_marks' => $s->practical_marks,
                            'grade' => $s->grade,
                            'theory_hours' => $s->theory_hours,
                            'practical_hours' => $s->practical_hours,
                            'course_theory_hours' => $s->course_theory_hours,
                            'course_practical_hours' => $s->course_practical_hours,
                        ];
                    }),
                ];
            }

            return response()->json([
                'status' => 200,
                'data' => [
                    'transcript_id' => $transcript->id,
                    'enrollment_no' => $transcript->enrollment_no,
                    'student_name' => $transcript->student_name,
                    'course' => $transcript->course,
                    'status' => $transcript->status,
                    'editable' => $transcript->status === \App\Models\OldTranscript::STATUS_PENDING,
                    'rejection_reason' => $transcript->rejection_reason,
                    'years' => $years,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Save the institute-entered attendance hours for every subject of a
     * pending transcript (still editable until the institute re-sends).
     */
    public function SaveInstituteTranscriptHours(Request $request)
    {
        $request->validate([
            'transcript_id' => 'required|integer',
            'subjects' => 'required|array|min:1',
            'subjects.*.subject_id' => 'required|integer',
            'subjects.*.theory_hours' => 'required|integer|min:0|max:5000',
            'subjects.*.practical_hours' => 'required|integer|min:0|max:5000',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::where('id', $request->transcript_id)
                ->where('institute_id', $institute->id)
                ->where('section', 'old')
                ->firstOrFail();

            if ($transcript->status !== \App\Models\OldTranscript::STATUS_PENDING) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Hours can only be edited while the transcript is pending with the institute.',
                ], 422);
            }

            // Course-hour ceilings are enforced on the frontend (max attributes
            // on the inputs + save-time check in the hours modal); the server
            // stores the entered values as-is.
            foreach ($request->subjects as $entry) {
                $subject = $transcript->subjects()
                    ->where('id', $entry['subject_id'])
                    ->first();
                if (!$subject) {
                    continue;
                }
                $subject->update([
                    // Hours are stored only for the parts the marksheet has; the
                    // other side stays NULL and prints "-".
                    'theory_hours' => $subject->hasTheory() && isset($entry['theory_hours']) && $entry['theory_hours'] !== ''
                        ? (int) $entry['theory_hours']
                        : null,
                    'practical_hours' => $subject->hasPractical() && isset($entry['practical_hours']) && $entry['practical_hours'] !== ''
                        ? (int) $entry['practical_hours']
                        : null,
                ]);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Subject hours saved. Click “Send for Approval” when you are done.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute re-sends the transcript (with hours) to the admin for final
     * approval: pending → submitted.
     */
    public function SubmitTranscriptForApproval(Request $request)
    {
        $request->validate(['transcript_id' => 'required|integer']);

        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('id', $request->transcript_id)
                ->where('institute_id', $institute->id)
                ->firstOrFail();

            if ($transcript->status !== \App\Models\OldTranscript::STATUS_PENDING) {
                return response()->json(['status' => 422, 'message' => 'This transcript is not pending with the institute.'], 422);
            }

            $missing = $transcript->subjects->contains(fn ($s) => $s->hoursMissing());
            if ($missing) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Please fill theory and practical hours for every subject before sending for approval.',
                ], 422);
            }

            $transcript->status = \App\Models\OldTranscript::STATUS_SUBMITTED;
            $transcript->rejection_reason = null;
            $transcript->hours_submitted_at = now();
            $transcript->save();

            return response()->json([
                'status' => 200,
                'message' => 'Transcript sent to admin for final approval.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute view of an approved transcript (same official design as admin).
     */
    public function InstituteViewTranscript($transcriptId)
    {
        $institute = Auth::guard('center')->user();
        $transcript = \App\Models\OldTranscript::with('subjects')
            ->where('id', $transcriptId)
            ->where('institute_id', $institute->id)
            ->where('section', 'old')
            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
            ->firstOrFail();

        $data = (new \App\Services\OldTranscriptService())->buildTranscriptViewData($transcript);

        // Institute view: plain white transcript layout (same style as the
        // institute result marksheet) — not the admin certificate design.
        $data['sign'] = \App\Models\AddSign::first();

        return view('institute.institute-transcript-view', $data);
    }

    /* ───────────────────────────────────────────────────────────────────
     * OLD STUDENT DUPLICATE DOCUMENTS (institute side)
     * ─────────────────────────────────────────────────────────────────── */

    /**
     * Institute enters an enrollment → eligibility + fee preview per document
     * type (transcript / marksheet / certificate) with checkboxes.
     */
    /* ───────────────────────────────────────────────────────────────────
     * STUDENT 22-26 TRANSCRIPT — same flow as old students, resolved
     * against the 22-26 tables (section = 22_26 rows of old_transcripts).
     * ─────────────────────────────────────────────────────────────────── */

    /**
     * Institute requests a 22-26 student transcript: ownership + guards +
     * eligibility preview happen admin-side on approve; here only ownership,
     * duplicates and in-flight requests are checked.
     */
    public function Institute226RequestTranscript(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();

            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No 22-26 student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\OldTranscript::hasApprovedTranscript($enrollmentNo, '22_26')) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A transcript is already approved for this student. Duplicate transcripts are not allowed.',
                ], 422);
            }

            if (\App\Models\OldTranscript::hasActiveRequest($enrollmentNo, '22_26')) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A transcript request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row back to
            // "waiting for admin approval" instead of stacking a duplicate, so
            // the rejected badge does not linger in the institute's request tab.
            $rejected = \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('section', '22_26')
                ->where('status', \App\Models\OldTranscript::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                // Drop any older rejected duplicates for the same enrollment.
                \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('section', '22_26')
                    ->where('status', \App\Models\OldTranscript::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\OldTranscript::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Transcript request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $transcript = \App\Models\OldTranscript::create([
                'section' => '22_26',
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? '',
                'course' => $student->old_course ?? '',
                'department' => $student->old_course_department ?? null,
                'status' => \App\Models\OldTranscript::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Transcript request sent to admin for approval.',
                'id' => $transcript->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute 22-26 transcript lists per tab (request / pending / approved),
     * paginated 10 per page — same shape as the old-student lists.
     */
    public function Institute226TranscriptLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\OldTranscript::where('institute_id', $institute->id)
                ->where('section', '22_26');
            if ($tab === 'request') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_REQUEST,
                    \App\Models\OldTranscript::STATUS_REJECTED,
                ]);
            } elseif ($tab === 'pending') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\OldTranscript::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), 'TR');

            $rows = $paged->getCollection()->map(function ($t) {
                return [
                    'id' => $t->id,
                    'enrollment_no' => $t->enrollment_no,
                    'student_name' => $t->student_name,
                    'course' => $t->course,
                    'status' => $t->status,
                    'document_serial_no' => $this->serialOf($t),
                    'issue_date' => $t->issue_date ? \Carbon\Carbon::parse($t->issue_date)->format('d-m-Y') : null,
                    'amount' => $t->amount !== null ? (float) $t->amount : null,
                    'rejection_reason' => $t->rejection_reason,
                    'requested_at' => $t->requested_at ? $t->requested_at->format('d-m-Y h:i A') : null,
                    'request_approved_at' => $t->request_approved_at ? $t->request_approved_at->format('d-m-Y h:i A') : null,
                    'hours_submitted_at' => $t->hours_submitted_at ? $t->hours_submitted_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $t->approved_at ? $t->approved_at->format('d-m-Y h:i A') : null,
                    'subjects_count' => $t->subjects()->count(),
                    'hours_missing' => $t->subjects()->hoursMissing()->count(),
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Subjects (grouped by approved year) of a pending/submitted 22-26
     * transcript — including the frozen syllabus course hours for display.
     */
    public function FetchInstitute226TranscriptSubjects($transcriptId)
    {
        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('id', $transcriptId)
                ->where('institute_id', $institute->id)
                ->where('section', '22_26')
                ->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ])
                ->firstOrFail();

            $years = [];
            foreach ($transcript->subjects->groupBy('syllabus_year') as $year => $rows) {
                $years[] = [
                    'year' => $year,
                    'rows' => $rows->values()->map(function ($s) {
                        return [
                            'subject_id' => $s->id,
                            'subject_code' => $s->subject_code,
                            'subject_name' => $s->subject_name,
                            'theory_max_marks' => $s->theory_max_marks,
                            'practical_max_marks' => $s->practical_max_marks,
                            'theory_marks' => $s->theory_marks,
                            'practical_marks' => $s->practical_marks,
                            'grade' => $s->grade,
                            'theory_hours' => $s->theory_hours,
                            'practical_hours' => $s->practical_hours,
                            'course_theory_hours' => $s->course_theory_hours,
                            'course_practical_hours' => $s->course_practical_hours,
                        ];
                    }),
                ];
            }

            return response()->json([
                'status' => 200,
                'data' => [
                    'transcript_id' => $transcript->id,
                    'enrollment_no' => $transcript->enrollment_no,
                    'student_name' => $transcript->student_name,
                    'course' => $transcript->course,
                    'status' => $transcript->status,
                    'editable' => $transcript->status === \App\Models\OldTranscript::STATUS_PENDING,
                    'rejection_reason' => $transcript->rejection_reason,
                    'years' => $years,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Save the institute-entered attendance hours for a pending 22-26
     * transcript (course-hour ceilings enforced on the frontend).
     */
    public function SaveInstitute226TranscriptHours(Request $request)
    {
        $request->validate([
            'transcript_id' => 'required|integer',
            'subjects' => 'required|array|min:1',
            'subjects.*.subject_id' => 'required|integer',
            'subjects.*.theory_hours' => 'required|integer|min:0|max:5000',
            'subjects.*.practical_hours' => 'required|integer|min:0|max:5000',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::where('id', $request->transcript_id)
                ->where('institute_id', $institute->id)
                ->where('section', '22_26')
                ->firstOrFail();

            if ($transcript->status !== \App\Models\OldTranscript::STATUS_PENDING) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Hours can only be edited while the transcript is pending with the institute.',
                ], 422);
            }

            foreach ($request->subjects as $entry) {
                $subject = $transcript->subjects()
                    ->where('id', $entry['subject_id'])
                    ->first();
                if (!$subject) {
                    continue;
                }
                $subject->update([
                    // Hours are stored only for the parts the marksheet has; the
                    // other side stays NULL and prints "-".
                    'theory_hours' => $subject->hasTheory() && isset($entry['theory_hours']) && $entry['theory_hours'] !== ''
                        ? (int) $entry['theory_hours']
                        : null,
                    'practical_hours' => $subject->hasPractical() && isset($entry['practical_hours']) && $entry['practical_hours'] !== ''
                        ? (int) $entry['practical_hours']
                        : null,
                ]);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Subject hours saved. Click “Send for Approval” when you are done.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute re-sends the 22-26 transcript (with hours) for final approval:
     * pending → submitted.
     */
    public function Submit226TranscriptForApproval(Request $request)
    {
        $request->validate(['transcript_id' => 'required|integer']);

        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('id', $request->transcript_id)
                ->where('institute_id', $institute->id)
                ->where('section', '22_26')
                ->firstOrFail();

            if ($transcript->status !== \App\Models\OldTranscript::STATUS_PENDING) {
                return response()->json(['status' => 422, 'message' => 'This transcript is not pending with the institute.'], 422);
            }

            $missing = $transcript->subjects->contains(fn ($s) => $s->hoursMissing());
            if ($missing) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Please fill theory and practical hours for every subject before sending for approval.',
                ], 422);
            }

            $transcript->status = \App\Models\OldTranscript::STATUS_SUBMITTED;
            $transcript->rejection_reason = null;
            $transcript->hours_submitted_at = now();
            $transcript->save();

            return response()->json([
                'status' => 200,
                'message' => 'Transcript sent to admin for final approval.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute view of an approved 22-26 transcript — plain white layout
     * (same style as the institute result marksheet).
     */
    public function Institute226ViewTranscript($transcriptId)
    {
        $institute = Auth::guard('center')->user();
        $transcript = \App\Models\OldTranscript::with('subjects')
            ->where('id', $transcriptId)
            ->where('institute_id', $institute->id)
            ->where('section', '22_26')
            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
            ->firstOrFail();

        $data = (new \App\Services\Transcript226Service())->buildTranscriptViewData($transcript);
        $data['sign'] = \App\Models\AddSign::first();

        return view('institute.institute-transcript-view', $data);
    }

    public function InstituteDuplicateLookup(Request $request)
    {
        $request->validate(['enrollment_no' => 'required|string']);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();
            $isLegacy = false;
            if (!$student) {
                $legacy = \Illuminate\Support\Facades\DB::table('clg_certificate')
                    ->where('enrollment_no', $enrollmentNo)
                    ->where('deleted', 0)
                    ->orderBy('id')
                    ->first();
                if ($legacy) {
                    $instituteCode = trim((string) ($institute->institute_code ?? ''));
                    $centerCode = trim((string) ($legacy->center_code ?? ''));
                    $centerName = (string) ($legacy->center_name ?? '');
                    $owned = ($instituteCode !== '' && $centerCode !== '' && strcasecmp($instituteCode, $centerCode) === 0)
                        || (!empty($institute->institute_name) && $centerName !== '' && stripos($centerName, $institute->institute_name) !== false);
                    if ($owned) {
                        $student = (new \App\Services\OldTranscriptService())->legacyCertificateStudent($enrollmentNo);
                        $isLegacy = true;
                    }
                }
            }
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No old student with this enrollment belongs to your institute.',
                ], 422);
            }

            $course = $student->old_course ?? $student->course ?? '';
            $options = (new \App\Services\OldDuplicateService())->documentOptionsFor($student, $course);

            return response()->json([
                'status' => 200,
                'data' => [
                    'enrollment_no' => $enrollmentNo,
                    'student_name' => $student->old_name ?? $student->student_name ?? '',
                    'course' => $course,
                    'is_legacy' => $isLegacy,
                    'options' => array_values($options),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute submits the duplicate application for the checked document(s).
     */
    /**
     * Normal/Express fee config for every first-issuable document across all
     * three sections — powers the mode picker on the institute request forms.
     * Express fee 0 = express not offered for that document.
     */
    public function InstituteDocumentModeFees(Request $request)
    {
        $old = \App\Models\DocumentFee::globalRow();
        $s226 = \App\Models\DocumentFee226::globalRow();
        $new = \App\Models\DocumentFeeNew::globalRow();

        return response()->json([
            'status' => 200,
            'data' => [
                'old' => [
                    'transcript_new'         => (float) $old->transcript_new_fee,
                    'transcript_new_express' => (float) $old->transcript_new_fee_express,
                ],
                '226' => [
                    'transcript_new'         => (float) $s226->transcript_new_fee,
                    'transcript_new_express' => (float) $s226->transcript_new_fee_express,
                    'lor_new'                => (float) $s226->lor_new_fee,
                    'lor_new_express'        => (float) $s226->lor_new_fee_express,
                    'moi_new'                => (float) $s226->moi_new_fee,
                    'moi_new_express'        => (float) $s226->moi_new_fee_express,
                    'migration_new'          => (float) $s226->migration_new_fee,
                    'migration_new_express'  => (float) $s226->migration_new_fee_express,
                    'consolidated_new'       => (float) $s226->consolidated_new_fee,
                    'consolidated_new_express' => (float) $s226->consolidated_new_fee_express,
                    // Six certificate documents (provisional/character/bonafide/
                    // transfer/course-completion/attendance) — same normal +
                    // express pair on the mode picker.
                    'provisional_new'          => (float) $s226->provisional_new_fee,
                    'provisional_new_express'  => (float) $s226->provisional_new_fee_express,
                    'character_new'            => (float) $s226->character_new_fee,
                    'character_new_express'    => (float) $s226->character_new_fee_express,
                    'bonafide_new'             => (float) $s226->bonafide_new_fee,
                    'bonafide_new_express'     => (float) $s226->bonafide_new_fee_express,
                    'transfer_new'             => (float) $s226->transfer_new_fee,
                    'transfer_new_express'     => (float) $s226->transfer_new_fee_express,
                    'course_completion_new'        => (float) $s226->course_completion_new_fee,
                    'course_completion_new_express'=> (float) $s226->course_completion_new_fee_express,
                    'attendance_new'           => (float) $s226->attendance_new_fee,
                    'attendance_new_express'   => (float) $s226->attendance_new_fee_express,
                    // Subject-wise attendance RECORD — its own fee pair, so the
                    // Normal/Express picker can show the real amount.
                    'attendance_record_new_fee'         => (float) $s226->attendance_record_new_fee,
                    'attendance_record_new_fee_express' => (float) $s226->attendance_record_new_fee_express,
                ],
                'new' => [
                    'transcript_new'         => (float) $new->transcript_new_fee,
                    'transcript_new_express' => (float) $new->transcript_new_fee_express,
                    'lor_new'                => (float) $new->lor_new_fee,
                    'lor_new_express'        => (float) $new->lor_new_fee_express,
                    'moi_new'                => (float) $new->moi_new_fee,
                    'moi_new_express'        => (float) $new->moi_new_fee_express,
                    'migration_new'          => (float) $new->migration_new_fee,
                    'migration_new_express'  => (float) $new->migration_new_fee_express,
                    'consolidated_new'       => (float) $new->consolidated_new_fee,
                    'consolidated_new_express' => (float) $new->consolidated_new_fee_express,
                    // Six certificate documents (provisional/character/bonafide/
                    // transfer/course-completion/attendance) — same normal +
                    // express pair on the mode picker.
                    'provisional_new'          => (float) $new->provisional_new_fee,
                    'provisional_new_express'  => (float) $new->provisional_new_fee_express,
                    'character_new'            => (float) $new->character_new_fee,
                    'character_new_express'    => (float) $new->character_new_fee_express,
                    'bonafide_new'             => (float) $new->bonafide_new_fee,
                    'bonafide_new_express'     => (float) $new->bonafide_new_fee_express,
                    'transfer_new'             => (float) $new->transfer_new_fee,
                    'transfer_new_express'     => (float) $new->transfer_new_fee_express,
                    'course_completion_new'        => (float) $new->course_completion_new_fee,
                    'course_completion_new_express'=> (float) $new->course_completion_new_fee_express,
                    'attendance_new'           => (float) $new->attendance_new_fee,
                    'attendance_new_express'   => (float) $new->attendance_new_fee_express,
                    // Subject-wise attendance RECORD — new-student fee pair.
                    'attendance_record_new_fee'         => (float) $new->attendance_record_new_fee,
                    'attendance_record_new_fee_express' => (float) $new->attendance_record_new_fee_express,
                ],
            ],
        ]);
    }

    public function InstituteApplyDuplicate(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'doc_types' => 'required|array|min:1',
            'doc_types.*' => 'required|in:transcript,marksheet,certificate',
            // Mode per document type: 'normal' (default) or 'express'
            'modes' => 'nullable|array',
            'modes.*' => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);
            $docTypes = array_values(array_unique($request->doc_types));
            $modesIn = (array) ($request->modes ?? []);

            // Ownership + re-compute eligibility exactly like the lookup screen.
            $lookup = $this->duplicateLookupInternal($institute, $enrollmentNo);
            if (!$lookup) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No old student with this enrollment belongs to your institute.',
                ], 422);
            }
            [$student, $course] = $lookup;

            if (\App\Models\OldDuplicateApplication::where('enrollment_no', $enrollmentNo)
                ->where('status', \App\Models\OldDuplicateApplication::STATUS_REQUEST)
                ->whereHas('documents', fn ($q) => $q->whereIn('doc_type', $docTypes))
                ->exists()) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A duplicate application for one of the selected documents is already waiting for admin approval. Please wait until it is processed.',
                ], 422);
            }

            $svc = new \App\Services\OldDuplicateService();
            $options = $svc->documentOptionsFor($student, $course);

            // Marksheet: institute may pick WHICH approved semesters to duplicate.
            $marksheetIds = [];
            if (in_array(\App\Models\OldDuplicateDocument::TYPE_MARKSHEET, $docTypes, true)) {
                $marksheetIds = array_values(array_unique(array_map('intval', (array) ($request->marksheet_ids ?? []))));
                $eligibleIds = $svc->approvedSemesterCopies($enrollmentNo)->pluck('id')->all();
                if (!count($marksheetIds)) {
                    return response()->json(['status' => 422, 'message' => 'Select at least one marksheet (semester) to duplicate.'], 422);
                }
                if (array_diff($marksheetIds, $eligibleIds)) {
                    return response()->json(['status' => 422, 'message' => 'Invalid marksheet selection.'], 422);
                }
            }

            $docsToCreate = [];
            $total = 0.0;
            $anyExpress = false;
            foreach ($docTypes as $type) {
                $opt = $options[$type] ?? null;
                if (!$opt || !$opt['enabled']) {
                    return response()->json([
                        'status' => 422,
                        'message' => ucfirst($type) . ' is not eligible: ' . ($opt['reason'] ?? 'Not eligible.'),
                    ], 422);
                }
                // Mode chosen beside the document's checkbox (default normal).
                $mode = \App\Models\DocumentFee::sanitizeMode($modesIn[$type] ?? 'normal');
                $fee = (float) ($mode === 'express'
                    ? ($opt['fee_express'] ?? 0)
                    : ($opt['fee'] ?? 0));
                if ($mode === 'express' && $fee <= 0) {
                    return response()->json([
                        'status' => 422,
                        'message' => 'Express mode is not configured for ' . ucfirst($type) . '. Please choose Normal.',
                    ], 422);
                }
                $copies = $type === \App\Models\OldDuplicateDocument::TYPE_MARKSHEET
                    ? count($marksheetIds)
                    : (int) $opt['copies'];
                $total += $fee * max(1, $copies);
                if ($mode === 'express') {
                    $anyExpress = true;
                }
                $docsToCreate[$type] = ['copies' => $copies, 'fee' => $fee, 'mode' => $mode];
            }

            $app = \App\Models\OldDuplicateApplication::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? $student->student_name ?? '',
                'course' => $course,
                'department' => null,
                'status' => \App\Models\OldDuplicateApplication::STATUS_REQUEST,
                'mode' => $anyExpress ? 'express' : 'normal',
                'total_amount' => $total,
                'requested_at' => now(),
            ]);

            foreach ($docTypes as $type) {
                $meta = $docsToCreate[$type];
                if ($type === \App\Models\OldDuplicateDocument::TYPE_MARKSHEET) {
                    foreach ($svc->approvedSemesterCopies($enrollmentNo) as $sem) {
                        if (!in_array((int) $sem->id, $marksheetIds, true)) {
                            continue;
                        }
                        $app->documents()->create([
                            'doc_type' => 'marksheet',
                            'source_id' => $sem->id,
                            'doc_label' => $sem->syllabus_year,
                            'fee' => $meta['fee'],
                            'mode' => $meta['mode'],
                        ]);
                    }
                } elseif ($type === \App\Models\OldDuplicateDocument::TYPE_TRANSCRIPT) {
                    $original = \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                        ->where('section', 'old')
                        ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                        ->orderByDesc('id')
                        ->first();
                    $app->documents()->create([
                        'doc_type' => 'transcript',
                        'source_id' => $original?->id,
                        'doc_label' => null,
                        'fee' => $meta['fee'],
                        'mode' => $meta['mode'],
                    ]);
                } else {
                    $app->documents()->create([
                        'doc_type' => 'certificate',
                        'source_id' => null,
                        'doc_label' => null,
                        'fee' => $meta['fee'],
                        'mode' => $meta['mode'],
                    ]);
                }
            }

            return response()->json([
                'status' => 200,
                'message' => 'Duplicate application submitted to admin. Total fee Rs ' . number_format($total, 2) . ' will be debited from the institute wallet on approval.',
                'id' => $app->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute duplicate lists: request (incl. rejected) and approved.
     */
    public function InstituteDuplicateLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');
            $query = \App\Models\OldDuplicateApplication::with('documents')
                ->where('institute_id', $institute->id);

            if ($tab === 'request') {
                $query->whereIn('status', [
                    \App\Models\OldDuplicateApplication::STATUS_REQUEST,
                    \App\Models\OldDuplicateApplication::STATUS_REJECTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\OldDuplicateApplication::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            // Old-duplicate documents adopt the Auth No. system (DP code): populate
            // the serial map so listDocNo() emits the registry Document Serial No.
            // instead of the legacy duplicate_no.
            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection()->flatMap(fn ($a) => $a->documents), 'DP');

            $rows = $paged->getCollection()->map(function ($app) {
                return [
                    'id' => $app->id,
                    'enrollment_no' => $app->enrollment_no,
                    'student_name' => $app->student_name,
                    'course' => $app->course,
                    'status' => $app->status,
                    'rejection_reason' => $app->rejection_reason,
                    'total_amount' => $app->total_amount !== null ? (float) $app->total_amount : null,
                    'requested_at' => $app->requested_at ? $app->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $app->approved_at ? $app->approved_at->format('d-m-Y h:i A') : null,
                    'documents' => $app->documents->map(function ($d) {
                        $certKey = \App\Models\Duplicate226Document::certKeyFor($d->doc_type);
                        return [
                            'id' => $d->id,
                            'doc_type' => $d->doc_type,
                            'source_id' => $d->source_id,
                            'label' => $d->doc_type === 'marksheet'
                                ? 'Marksheet (' . ($d->doc_label ?: 'Semester') . ')'
                                : ($certKey !== null
                                    ? \App\Models\Cert226::cfg($certKey)['label']
                                    : ucfirst($d->doc_type)),
                            'mode' => $d->mode ?? 'normal',
                            'fee' => (float) $d->fee,
                            'date_of_issue' => $d->date_of_issue ? $d->date_of_issue->format('d-m-Y') : null,
                            ...$this->listDocNo($d, 'duplicate_no'),
                        ];
                    })->values(),
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute view of an approved duplicate document.
     */
    public function InstituteViewDuplicate($dupId)
    {
        $institute = Auth::guard('center')->user();
        $doc = \App\Models\OldDuplicateDocument::with('application')->findOrFail($dupId);
        if ($doc->application->institute_id !== $institute->id
            || $doc->application->status !== \App\Models\OldDuplicateApplication::STATUS_APPROVED) {
            abort(404, 'Duplicate document not found.');
        }

        if ($doc->doc_type === \App\Models\OldDuplicateDocument::TYPE_TRANSCRIPT) {
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                ->findOrFail($doc->source_id);
            $data = (new \App\Services\OldTranscriptService())->buildTranscriptViewData($transcript, $doc);
            return view('admindashboard.old-student-transcript', $data);
        }

        $svc = new \App\Services\OldDuplicateService();
        if ($doc->doc_type === \App\Models\OldDuplicateDocument::TYPE_MARKSHEET) {
            $data = $svc->marksheetFrontData((int) $doc->source_id, $doc);
            return view('admindashboard.old-marksheet-front', $data);
        }

        if ($doc->doc_type === \App\Models\OldDuplicateDocument::TYPE_CERTIFICATE) {
            $data = $svc->certificateData($doc->application->enrollment_no, $doc);
            return view('admindashboard.old-certificate', $data);
        }

        abort(404, 'Unknown duplicate document type.');
    }

    /**
     * Shared ownership + student resolution used by lookup and apply.
     *
     * @return array{0: object, 1: string}|null
     */
    private function duplicateLookupInternal($institute, string $enrollmentNo): ?array
    {
        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)
            ->where('old_centre', $institute->institute_name)
            ->first();
        if (!$student) {
            $legacy = \Illuminate\Support\Facades\DB::table('clg_certificate')
                ->where('enrollment_no', $enrollmentNo)
                ->where('deleted', 0)
                ->orderBy('id')
                ->first();
            if ($legacy) {
                $instituteCode = trim((string) ($institute->institute_code ?? ''));
                $centerCode = trim((string) ($legacy->center_code ?? ''));
                $centerName = (string) ($legacy->center_name ?? '');
                $owned = ($instituteCode !== '' && $centerCode !== '' && strcasecmp($instituteCode, $centerCode) === 0)
                    || (!empty($institute->institute_name) && $centerName !== '' && stripos($centerName, $institute->institute_name) !== false);
                if ($owned) {
                    $student = (new \App\Services\OldTranscriptService())->legacyCertificateStudent($enrollmentNo);
                }
            }
        }
        if (!$student) {
            return null;
        }
        return [$student, $student->old_course ?? $student->course ?? ''];
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — LOR (Letter of Recommendation)
    // Same eligibility as the transcript; simplified flow: institute sends a
    // request → admin approves (eligibility + wallet debit) → institute views
    // the approved LOR. No hours stage.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Institute sends an LOR request for a 22-26 student.
     */
    public function Institute226RequestLor(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();

            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No 22-26 student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\Lor226::hasApprovedLor($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'An LOR is already approved for this student.',
                ], 422);
            }

            if (\App\Models\Lor226::hasActiveRequest($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'An LOR request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row back to
            // "waiting for admin approval" instead of stacking a duplicate, so
            // the rejected badge does not linger in the institute's request tab.
            $rejected = \App\Models\Lor226::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', \App\Models\Lor226::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                // Drop any older rejected duplicates for the same enrollment.
                \App\Models\Lor226::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('status', \App\Models\Lor226::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\Lor226::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'LOR request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $lor = \App\Models\Lor226::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? '',
                'course' => $student->old_course ?? '',
                'department' => $student->old_course_department ?? null,
                'status' => \App\Models\Lor226::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'LOR request sent to admin for approval.',
                'id' => $lor->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute LOR lists per tab (request / approved), paginated.
     */
    public function Institute226LorLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\Lor226::where('institute_id', $institute->id);
            if ($tab === 'request') {
                $query->whereIn('status', [\App\Models\Lor226::STATUS_REQUEST, \App\Models\Lor226::STATUS_REJECTED]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Lor226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), 'LR');

            $rows = $paged->getCollection()->map(function ($l) {
                return [
                    'id' => $l->id,
                    'enrollment_no' => $l->enrollment_no,
                    'student_name' => $l->student_name,
                    'course' => $l->course,
                    'status' => $l->status,
                    'document_serial_no' => $this->serialOf($l),
                    'issue_date' => $l->issue_date ? \Carbon\Carbon::parse($l->issue_date)->format('d-m-Y') : null,
                    'amount' => $l->amount !== null ? (float) $l->amount : null,
                    'rejection_reason' => $l->rejection_reason,
                    'requested_at' => $l->requested_at ? $l->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $l->approved_at ? $l->approved_at->format('d-m-Y h:i A') : null,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute views the approved LOR document.
     */
    public function Institute226ViewLor($lorId)
    {
        $institute = Auth::guard('center')->user();
        $lor = \App\Models\Lor226::where('id', $lorId)
            ->where('institute_id', $institute->id)
            ->where('status', \App\Models\Lor226::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.226-lor-plain-view', ['lor' => $lor]);
    }

    // ═══════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — CERTIFICATE DOCUMENTS (Provisional / Character /
    // Bonafide / Transfer / Course Completion / Attendance)
    // Same LOR-style flow, config-driven by Cert226::DOCS.
    // ═══════════════════════════════════════════════════════════════════

    /**
     * Institute requests a 22-26 certificate document.
     */
    public function Institute226RequestCert(Request $request, string $docKey)
    {
        $cfg = \App\Models\Cert226::cfg($docKey);

        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();

            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No 22-26 student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\Cert226::hasApproved($docKey, $enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A ' . $cfg['label'] . ' is already approved for this student.',
                ], 422);
            }

            if (\App\Models\Cert226::hasActiveRequest($docKey, $enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A ' . $cfg['label'] . ' request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row.
            $model = \App\Models\Cert226::for($docKey);
            $rejected = $model->newQuery()
                ->where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', \App\Models\Cert226::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                $model->newQuery()
                    ->where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('status', \App\Models\Cert226::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\Cert226::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => $cfg['label'] . ' request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $cert = $model->newQuery()->create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? '',
                'course' => $student->old_course ?? '',
                'department' => $student->old_course_department ?? null,
                'status' => \App\Models\Cert226::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => $cfg['label'] . ' request sent to admin for approval.',
                'id' => $cert->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute certificate document lists per tab (request / approved).
     */
    public function Institute226CertLists(Request $request, string $docKey)
    {
        $cfg = \App\Models\Cert226::cfg($docKey);

        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\Cert226::for($docKey)->newQuery()
                ->where('institute_id', $institute->id);
            if ($tab === 'request') {
                $query->whereIn('status', [\App\Models\Cert226::STATUS_REQUEST, \App\Models\Cert226::STATUS_REJECTED]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Cert226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), ['provisional' => 'PC', 'character' => 'CC', 'bonafide' => 'BC', 'transfer' => 'TC', 'course_completion' => 'CT', 'attendance' => 'AT'][$docKey] ?? 'PC');

            $rows = $paged->getCollection()->map(function ($c) use ($cfg) {
                return [
                    'id' => $c->id,
                    'enrollment_no' => $c->enrollment_no,
                    'student_name' => $c->student_name,
                    'course' => $c->course,
                    'status' => $c->status,
                    'mode' => $c->mode ?? 'normal',
                    'document_serial_no' => $this->serialOf($c),
                    'issue_date' => $c->issue_date ? \Carbon\Carbon::parse($c->issue_date)->format('d-m-Y') : null,
                    'amount' => $c->amount !== null ? (float) $c->amount : null,
                    'rejection_reason' => $c->rejection_reason,
                    'requested_at' => $c->requested_at ? $c->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $c->approved_at ? $c->approved_at->format('d-m-Y h:i A') : null,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'label' => $cfg['label'],
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute views the approved certificate document.
     */
    public function Institute226ViewCert(Request $request, string $docKey, $certId)
    {
        $cfg = \App\Models\Cert226::cfg($docKey);
        $institute = Auth::guard('center')->user();
        $cert = \App\Models\Cert226::for($docKey)->newQuery()
            ->where('id', $certId)
            ->where('institute_id', $institute->id)
            ->where('status', \App\Models\Cert226::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.226-cert-plain-view', [
            'cert' => $cert,
            'docLabel' => $cfg['label'],
            'docKey' => $docKey,
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — MOI (Medium of Instruction)
    // Same eligibility and simplified flow as the LOR: institute sends a
    // request → admin approves (eligibility + wallet debit) → institute views
    // the approved MOI. No hours stage.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Institute sends an MOI request for a 22-26 student.
     */
    public function Institute226RequestMoi(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();

            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No 22-26 student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\Moi226::hasApprovedMoi($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'An MOI is already approved for this student.',
                ], 422);
            }

            if (\App\Models\Moi226::hasActiveRequest($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'An MOI request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row back to
            // "waiting for admin approval" instead of stacking a duplicate, so
            // the rejected badge does not linger in the institute's request tab.
            $rejected = \App\Models\Moi226::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', \App\Models\Moi226::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                // Drop any older rejected duplicates for the same enrollment.
                \App\Models\Moi226::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('status', \App\Models\Moi226::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\Moi226::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'MOI request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $moi = \App\Models\Moi226::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? '',
                'course' => $student->old_course ?? '',
                'department' => $student->old_course_department ?? null,
                'status' => \App\Models\Moi226::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'MOI request sent to admin for approval.',
                'id' => $moi->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute MOI lists per tab (request / approved), paginated.
     */
    public function Institute226MoiLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\Moi226::where('institute_id', $institute->id);
            if ($tab === 'request') {
                $query->whereIn('status', [\App\Models\Moi226::STATUS_REQUEST, \App\Models\Moi226::STATUS_REJECTED]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Moi226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), 'MI');

            $rows = $paged->getCollection()->map(function ($m) {
                return [
                    'id' => $m->id,
                    'enrollment_no' => $m->enrollment_no,
                    'student_name' => $m->student_name,
                    'course' => $m->course,
                    'status' => $m->status,
                    'document_serial_no' => $this->serialOf($m),
                    'issue_date' => $m->issue_date ? \Carbon\Carbon::parse($m->issue_date)->format('d-m-Y') : null,
                    'amount' => $m->amount !== null ? (float) $m->amount : null,
                    'rejection_reason' => $m->rejection_reason,
                    'requested_at' => $m->requested_at ? $m->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $m->approved_at ? $m->approved_at->format('d-m-Y h:i A') : null,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute views the approved MOI document.
     */
    public function Institute226ViewMoi($moiId)
    {
        $institute = Auth::guard('center')->user();
        $moi = \App\Models\Moi226::where('id', $moiId)
            ->where('institute_id', $institute->id)
            ->where('status', \App\Models\Moi226::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.226-moi-plain-view', ['moi' => $moi]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — MIGRATION CARD
    // Same eligibility and simplified flow as the LOR/MOI: institute sends a
    // request → admin approves (eligibility + wallet debit) → institute views
    // the approved Migration Card. No hours stage.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Institute sends a Migration Card request for a 22-26 student.
     */
    public function Institute226RequestMigration(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();

            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No 22-26 student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\Migration226::hasApprovedMigration($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A Migration Card is already approved for this student.',
                ], 422);
            }

            if (\App\Models\Migration226::hasActiveRequest($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A Migration Card request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row back to
            // "waiting for admin approval" instead of stacking a duplicate, so
            // the rejected badge does not linger in the institute's request tab.
            $rejected = \App\Models\Migration226::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', \App\Models\Migration226::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                // Drop any older rejected duplicates for the same enrollment.
                \App\Models\Migration226::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('status', \App\Models\Migration226::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\Migration226::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Migration Card request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $migration = \App\Models\Migration226::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? '',
                'course' => $student->old_course ?? '',
                'department' => $student->old_course_department ?? null,
                'status' => \App\Models\Migration226::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Migration Card request sent to admin for approval.',
                'id' => $migration->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute Migration Card lists per tab (request / approved), paginated.
     */
    public function Institute226MigrationLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\Migration226::where('institute_id', $institute->id);
            if ($tab === 'request') {
                $query->whereIn('status', [\App\Models\Migration226::STATUS_REQUEST, \App\Models\Migration226::STATUS_REJECTED]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Migration226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), 'MG');

            $rows = $paged->getCollection()->map(function ($m) {
                return [
                    'id' => $m->id,
                    'enrollment_no' => $m->enrollment_no,
                    'student_name' => $m->student_name,
                    'course' => $m->course,
                    'status' => $m->status,
                    'document_serial_no' => $this->serialOf($m),
                    'issue_date' => $m->issue_date ? \Carbon\Carbon::parse($m->issue_date)->format('d-m-Y') : null,
                    'amount' => $m->amount !== null ? (float) $m->amount : null,
                    'rejection_reason' => $m->rejection_reason,
                    'requested_at' => $m->requested_at ? $m->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $m->approved_at ? $m->approved_at->format('d-m-Y h:i A') : null,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute views the approved Migration Card document.
     */
    public function Institute226ViewMigration($migrationId)
    {
        $institute = Auth::guard('center')->user();
        $migration = \App\Models\Migration226::where('id', $migrationId)
            ->where('institute_id', $institute->id)
            ->where('status', \App\Models\Migration226::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.226-migration-plain-view', ['migration' => $migration]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — CONSOLIDATED MARKSHEET
    // Same eligibility and simplified flow as the LOR/MOI: institute sends a
    // request → admin approves (eligibility + wallet debit) → institute views
    // the approved Consolidated Marksheet. One sheet combining every approved
    // year's marks. No hours stage.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Institute sends a Consolidated Marksheet request for a 22-26 student.
     */
    public function Institute226RequestConsolidated(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();

            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No 22-26 student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\ConsolidatedMarksheet226::hasApprovedConsolidated($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A Consolidated Marksheet is already approved for this student.',
                ], 422);
            }

            if (\App\Models\ConsolidatedMarksheet226::hasActiveRequest($enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A Consolidated Marksheet request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row back to
            // "waiting for admin approval" instead of stacking a duplicate, so
            // the rejected badge does not linger in the institute's request tab.
            $rejected = \App\Models\ConsolidatedMarksheet226::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', \App\Models\ConsolidatedMarksheet226::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                // Drop any older rejected duplicates for the same enrollment.
                \App\Models\ConsolidatedMarksheet226::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('status', \App\Models\ConsolidatedMarksheet226::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\ConsolidatedMarksheet226::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Consolidated Marksheet request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $consolidated = \App\Models\ConsolidatedMarksheet226::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? '',
                'course' => $student->old_course ?? '',
                'department' => $student->old_course_department ?? null,
                'status' => \App\Models\ConsolidatedMarksheet226::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFee226::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Consolidated Marksheet request sent to admin for approval.',
                'id' => $consolidated->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute Consolidated Marksheet lists per tab (request / approved), paginated.
     */
    public function Institute226ConsolidatedLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\ConsolidatedMarksheet226::where('institute_id', $institute->id);
            if ($tab === 'request') {
                $query->whereIn('status', [\App\Models\ConsolidatedMarksheet226::STATUS_REQUEST, \App\Models\ConsolidatedMarksheet226::STATUS_REJECTED]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\ConsolidatedMarksheet226::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), 'CM');

            $rows = $paged->getCollection()->map(function ($m) {
                return [
                    'id' => $m->id,
                    'enrollment_no' => $m->enrollment_no,
                    'student_name' => $m->student_name,
                    'course' => $m->course,
                    'status' => $m->status,
                    'document_serial_no' => $this->serialOf($m),
                    'issue_date' => $m->issue_date ? \Carbon\Carbon::parse($m->issue_date)->format('d-m-Y') : null,
                    'amount' => $m->amount !== null ? (float) $m->amount : null,
                    'rejection_reason' => $m->rejection_reason,
                    'requested_at' => $m->requested_at ? $m->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $m->approved_at ? $m->approved_at->format('d-m-Y h:i A') : null,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute views the approved Consolidated Marksheet document.
     */
    public function Institute226ViewConsolidated($consolidatedId)
    {
        $institute = Auth::guard('center')->user();
        $consolidated = \App\Models\ConsolidatedMarksheet226::where('id', $consolidatedId)
            ->where('institute_id', $institute->id)
            ->where('status', \App\Models\ConsolidatedMarksheet226::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.226-consolidated-plain-view', ['consolidated' => $consolidated]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // STUDENT 22-26 — DUPLICATE DOCUMENTS
    // Same flow as the old-student duplicate: institute enters an enrollment,
    // picks the already-generated documents to re-issue (per-semester marksheets),
    // admin approves (eligibility re-check + wallet debit + per-document date of
    // issue + unique duplicate number).
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Institute duplicate lookup: student + per-document eligibility, fees and
     * "generated N times so far" counts.
     */
    public function Institute226DuplicateLookup(Request $request)
    {
        $request->validate(['enrollment_no' => 'required|string']);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No 22-26 student with this enrollment belongs to your institute.',
                ], 422);
            }

            $course = (string) ($student->old_course ?? '');
            $options = (new \App\Services\Duplicate226Service())->documentOptionsFor($student, $course);

            return response()->json([
                'status' => 200,
                'data' => [
                    'enrollment_no' => $enrollmentNo,
                    'student_name' => $student->old_name ?? '',
                    'course' => $course,
                    'options' => array_values($options),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute submits the 22-26 duplicate application for the checked document(s).
     */
    public function Institute226ApplyDuplicate(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'doc_types' => 'required|array|min:1',
            'doc_types.*' => 'required|in:transcript,marksheet,certificate,lor,moi,migration,consolidated,provisional,character,bonafide,transfer,course_completion,attendance_record',
            // Mode per document type: 'normal' (default) or 'express'
            'modes' => 'nullable|array',
            'modes.*' => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);
            $docTypes = array_values(array_unique($request->doc_types));
            $modesIn = (array) ($request->modes ?? []);

            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)
                ->where('old_centre', $institute->institute_name)
                ->first();
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No 22-26 student with this enrollment belongs to your institute.',
                ], 422);
            }

            // Marksheet selection read early — the document signature needs it.
            $marksheetIds = [];
            if (in_array(\App\Models\Duplicate226Document::TYPE_MARKSHEET, $docTypes, true)) {
                $marksheetIds = array_values(array_unique(array_map('intval', (array) ($request->marksheet_ids ?? []))));
            }

            if (\App\Models\Duplicate226Application::hasPendingFor($enrollmentNo, $docTypes)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A duplicate application for one of the selected documents is already waiting for admin approval. Please wait until it is processed.',
                ], 422);
            }

            // Re-request after rejection: when the requested document set matches
            // a rejected application, revive the SAME row back to "waiting for
            // admin approval" instead of stacking a duplicate — the rejected
            // badge disappears and the same application id continues.
            $sigOf = function (array $types, array $msIds): string {
                sort($types);
                $msIds = array_map('intval', $msIds);
                sort($msIds);
                return implode('|', array_unique($types)) . '#' . implode(',', $msIds);
            };
            $requestedSig = $sigOf($docTypes, $marksheetIds);

            $rejectedApps = \App\Models\Duplicate226Application::with('documents')
                ->where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', \App\Models\Duplicate226Application::STATUS_REJECTED)
                ->orderByDesc('id')
                ->get();

            $revive = $rejectedApps->first(function ($r) use ($sigOf, $requestedSig) {
                $types = $r->documents->pluck('doc_type')->unique()->values()->all();
                $msIds = $r->documents->where('doc_type', \App\Models\Duplicate226Document::TYPE_MARKSHEET)
                    ->pluck('source_id')->map(fn ($v) => (int) $v)->all();
                return $sigOf($types, $msIds) === $requestedSig;
            });
            if ($revive) {
                $revive->status = \App\Models\Duplicate226Application::STATUS_REQUEST;
                $revive->rejection_reason = null;
                $revive->requested_at = now();
                $revive->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Duplicate application resubmitted to admin. Total fee Rs ' . number_format((float) $revive->total_amount, 2) . ' will be debited from the institute wallet on approval.',
                    'id' => $revive->id,
                    'revived' => true,
                ]);
            }

            $svc = new \App\Services\Duplicate226Service();
            $options = $svc->documentOptionsFor($student, (string) ($student->old_course ?? ''));

            // Marksheet: institute may pick WHICH approved semesters to duplicate.
            // ($marksheetIds already parsed above for the signature check.)
            if (in_array(\App\Models\Duplicate226Document::TYPE_MARKSHEET, $docTypes, true)) {
                $eligibleIds = $svc->approvedSemesterCopies($enrollmentNo)->pluck('id')->all();
                if (!count($marksheetIds)) {
                    return response()->json(['status' => 422, 'message' => 'Select at least one marksheet (semester) to duplicate.'], 422);
                }
                if (array_diff($marksheetIds, $eligibleIds)) {
                    return response()->json(['status' => 422, 'message' => 'Invalid marksheet selection.'], 422);
                }
            }

            $docsToCreate = [];
            $total = 0.0;
            $anyExpress = false;
            foreach ($docTypes as $type) {
                $opt = $options[$type] ?? null;
                if (!$opt || !$opt['enabled']) {
                    return response()->json([
                        'status' => 422,
                        'message' => ucfirst($type) . ' is not eligible: ' . ($opt['reason'] ?? 'Not eligible.'),
                    ], 422);
                }
                // Mode chosen beside the document's checkbox (default normal).
                $mode = \App\Models\DocumentFee226::sanitizeMode($modesIn[$type] ?? 'normal');
                $fee = (float) ($mode === 'express'
                    ? ($opt['fee_express'] ?? 0)
                    : ($opt['fee'] ?? 0));
                if ($mode === 'express' && $fee <= 0) {
                    return response()->json([
                        'status' => 422,
                        'message' => 'Express mode is not configured for ' . ucfirst($type) . '. Please choose Normal.',
                    ], 422);
                }
                $copies = $type === \App\Models\Duplicate226Document::TYPE_MARKSHEET
                    ? count($marksheetIds)
                    : (int) $opt['copies'];
                $total += $fee * max(1, $copies);
                if ($mode === 'express') {
                    $anyExpress = true;
                }
                $docsToCreate[$type] = ['copies' => $copies, 'fee' => $fee, 'mode' => $mode];
            }

            $app = \App\Models\Duplicate226Application::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? '',
                'course' => (string) ($student->old_course ?? ''),
                'department' => $student->old_course_department ?? null,
                'status' => \App\Models\Duplicate226Application::STATUS_REQUEST,
                'mode' => $anyExpress ? 'express' : 'normal',
                'total_amount' => $total,
                'requested_at' => now(),
            ]);

            foreach ($docTypes as $type) {
                $meta = $docsToCreate[$type];
                if ($type === \App\Models\Duplicate226Document::TYPE_MARKSHEET) {
                    foreach ($svc->approvedSemesterCopies($enrollmentNo) as $sem) {
                        if (!in_array((int) $sem->id, $marksheetIds, true)) {
                            continue;
                        }
                        $app->documents()->create([
                            'doc_type' => 'marksheet',
                            'source_id' => $sem->id,
                            'doc_label' => $sem->syllabus_year,
                            'fee' => $meta['fee'],
                            'mode' => $meta['mode'],
                        ]);
                    }
                } else {
                    $sourceId = null;
                    if ($type === \App\Models\Duplicate226Document::TYPE_TRANSCRIPT) {
                        $original = \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                            ->where('section', '22_26')
                            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                            ->orderByDesc('id')
                            ->first();
                        $sourceId = $original?->id;
                    } elseif ($type === \App\Models\Duplicate226Document::TYPE_LOR) {
                        $sourceId = \App\Models\Lor226::where('enrollment_no', $enrollmentNo)->where('status', 'approved')->orderByDesc('id')->value('id');
                    } elseif ($type === \App\Models\Duplicate226Document::TYPE_MOI) {
                        $sourceId = \App\Models\Moi226::where('enrollment_no', $enrollmentNo)->where('status', 'approved')->orderByDesc('id')->value('id');
                    } elseif ($type === \App\Models\Duplicate226Document::TYPE_MIGRATION) {
                        $sourceId = \App\Models\Migration226::where('enrollment_no', $enrollmentNo)->where('status', 'approved')->orderByDesc('id')->value('id');
                    } elseif ($type === \App\Models\Duplicate226Document::TYPE_CONSOLIDATED) {
                        $sourceId = \App\Models\ConsolidatedMarksheet226::where('enrollment_no', $enrollmentNo)->where('status', 'approved')->orderByDesc('id')->value('id');
                    } elseif (($certKey = \App\Models\Duplicate226Document::certKeyFor($type)) !== null) {
                        // Six certificate documents: source = the approved original cert.
                        $sourceId = \App\Models\Cert226::for($certKey)->newQuery()
                            ->where('enrollment_no', $enrollmentNo)
                            ->where('status', 'approved')
                            ->orderByDesc('id')->value('id');
                    } elseif ($type === 'attendance_record') {
                        // Source = the approved subject-wise attendance record.
                        $sourceId = \App\Models\AttendanceRecord::where('enrollment_no', $enrollmentNo)
                            ->where('section', '22_26')
                            ->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED)
                            ->orderByDesc('id')->value('id');
                    }
                    $app->documents()->create([
                        'doc_type' => $type,
                        'source_id' => $sourceId,
                        'doc_label' => null,
                        'fee' => $meta['fee'],
                        'mode' => $meta['mode'],
                    ]);
                }
            }

            return response()->json([
                'status' => 200,
                'message' => 'Duplicate application submitted to admin. Total fee Rs ' . number_format($total, 2) . ' will be debited from the institute wallet on approval.',
                'id' => $app->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute 22-26 duplicate lists: request (incl. rejected) and approved.
     */
    public function Institute226DuplicateLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');
            $query = \App\Models\Duplicate226Application::with('documents')
                ->where('institute_id', $institute->id);
            // source_id is included on every document row (needed by the
            // institute "Request Again" retry payload).

            if ($tab === 'request') {
                $query->whereIn('status', [
                    \App\Models\Duplicate226Application::STATUS_REQUEST,
                    \App\Models\Duplicate226Application::STATUS_REJECTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\Duplicate226Application::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection()->flatMap->documents, 'DP');

            $rows = $paged->getCollection()->map(function ($app) {
                return [
                    'id' => $app->id,
                    'enrollment_no' => $app->enrollment_no,
                    'student_name' => $app->student_name,
                    'course' => $app->course,
                    'status' => $app->status,
                    'rejection_reason' => $app->rejection_reason,
                    'total_amount' => $app->total_amount !== null ? (float) $app->total_amount : null,
                    'requested_at' => $app->requested_at ? $app->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $app->approved_at ? $app->approved_at->format('d-m-Y h:i A') : null,
                    'documents' => $app->documents->map(function ($d) {
                        $certKey = \App\Models\Duplicate226Document::certKeyFor($d->doc_type);
                        return [
                            'id' => $d->id,
                            'doc_type' => $d->doc_type,
                            'source_id' => $d->source_id,
                            'label' => $d->doc_type === 'marksheet'
                                ? 'Marksheet (' . ($d->doc_label ?: 'Semester') . ')'
                                : ($certKey !== null
                                    ? \App\Models\Cert226::cfg($certKey)['label']
                                    : ucfirst($d->doc_type)),
                            'mode' => $d->mode ?? 'normal',
                            'fee' => (float) $d->fee,
                            'date_of_issue' => $d->date_of_issue ? $d->date_of_issue->format('d-m-Y') : null,
                            ...$this->listDocNo($d, 'duplicate_no'),
                        ];
                    })->values(),
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute view of an approved 22-26 duplicate document.
     */
    public function Institute226ViewDuplicate($dupId)
    {
        $institute = Auth::guard('center')->user();
        $doc = \App\Models\Duplicate226Document::with('application')->findOrFail($dupId);
        if ($doc->application->institute_id !== $institute->id
            || $doc->application->status !== \App\Models\Duplicate226Application::STATUS_APPROVED) {
            abort(404, 'Duplicate document not found.');
        }

        return $this->render226Duplicate($doc);
    }

    /**
     * Shared 22-26 duplicate renderer (institute + admin).
     */
    private function render226Duplicate(\App\Models\Duplicate226Document $doc)
    {
        $svc = new \App\Services\Duplicate226Service();

        // Print the DUPLICATE's own DP Authentication No. (not the original's).
        // The _auth-strip prefers this shared registry row over the source doc.
        \Illuminate\Support\Facades\View::share(
            'authOverride',
            app(\App\Services\DocumentAuthenticationService::class)->forSource($doc->getTable(), (int) $doc->getKey(), 'DP')
        );

        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_TRANSCRIPT) {
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('section', '22_26')
                ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                ->findOrFail($doc->source_id);
            $data = (new \App\Services\Transcript226Service())->buildTranscriptViewData($transcript, $doc);
            return view('admindashboard.old-student-transcript', $data);
        }

        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_MARKSHEET) {
            $data = $svc->marksheetFrontData((int) $doc->source_id, $doc);
            return view('admindashboard.226-marksheet-front', $data);
        }

        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_CERTIFICATE) {
            $data = $svc->certificateData($doc->application->enrollment_no, $doc);
            return view('admindashboard.226-institute-certificate', $data);
        }

        // Six certificate documents — shared cert design, duplicate-stamped.
        if (($certKey = \App\Models\Duplicate226Document::certKeyFor($doc->doc_type)) !== null) {
            $data = $svc->certDuplicateViewData($doc);
            return view('institute.226-cert-view', $data);
        }

        // Subject-wise attendance record — the institute's own plain sheet, with
        // the DUPLICATE band (the DP registry row is already shared as
        // $authOverride above, so the copy prints its own DP serial).
        if ($doc->doc_type === 'attendance_record') {
            $record = \App\Models\AttendanceRecord::with('subjects')
                ->where('section', '22_26')
                ->findOrFail($doc->source_id);
            $data = (new \App\Services\AttendanceRecordService())->buildViewData($record);
            $data['dupDoc'] = $doc;
            return view('institute.226-attendance-record-plain-view', $data);
        }

        // LOR / MOI / Migration / Consolidated — reuse the original document view
        // (shared gahsc-document partial). The DP registry row is already shared as
        // $authOverride above, so the page prints the duplicate's DP code.
        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_LOR) {
            $lor = \App\Models\Lor226::findOrFail($doc->source_id);
            return view('institute.226-lor-view', ['lor' => $lor, 'dupDoc' => $doc]);
        }
        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_MOI) {
            $moi = \App\Models\Moi226::findOrFail($doc->source_id);
            return view('institute.226-moi-view', ['moi' => $moi, 'dupDoc' => $doc]);
        }
        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_MIGRATION) {
            $migration = \App\Models\Migration226::findOrFail($doc->source_id);
            return view('institute.226-migration-view', ['migration' => $migration, 'dupDoc' => $doc]);
        }
        if ($doc->doc_type === \App\Models\Duplicate226Document::TYPE_CONSOLIDATED) {
            $consolidated = \App\Models\ConsolidatedMarksheet226::findOrFail($doc->source_id);
            return view('institute.226-consolidated-view', ['consolidated' => $consolidated, 'dupDoc' => $doc]);
        }

        abort(404, 'Unknown duplicate document type.');
    }

    // ═══════════════════════════════════════════════════════════════════════
    // NEW STUDENT — TRANSCRIPT
    // Exact mirror of the 22-26 transcript flow: request → admin approve
    // (eligibility + fee + wallet) → pending (hours) → submitted → approved.
    // Rows live in the SHARED old_transcripts tables with section='new'.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Resolve the new-student record for the logged-in institute.
     */
    private function newStudentFor(string $enrollmentNo)
    {
        return \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)
            ->where('institute_name', Auth::guard('center')->user()->institute_name)
            ->first();
    }

    public function InstituteNewRequestTranscript(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = $this->newStudentFor($enrollmentNo);
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No new student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\OldTranscript::hasApprovedTranscript($enrollmentNo, 'new')) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A transcript is already approved for this student. Duplicate transcripts are not allowed.',
                ], 422);
            }

            if (\App\Models\OldTranscript::hasActiveRequest($enrollmentNo, 'new')) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A transcript request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row.
            $rejected = \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('section', 'new')
                ->where('status', \App\Models\OldTranscript::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('section', 'new')
                    ->where('status', \App\Models\OldTranscript::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\OldTranscript::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFeeNew::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Transcript request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $transcript = \App\Models\OldTranscript::create([
                'section' => 'new',
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                'course' => $student->applicant_course ?? '',
                'department' => $student->applicant_course_department ?? null,
                'status' => \App\Models\OldTranscript::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFeeNew::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Transcript request sent to admin for approval.',
                'id' => $transcript->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function InstituteNewTranscriptLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\OldTranscript::where('institute_id', $institute->id)
                ->where('section', 'new');
            if ($tab === 'request') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_REQUEST,
                    \App\Models\OldTranscript::STATUS_REJECTED,
                ]);
            } elseif ($tab === 'pending') {
                $query->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\OldTranscript::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), 'TR');

            $rows = $paged->getCollection()->map(function ($t) {
                return [
                    'id' => $t->id,
                    'enrollment_no' => $t->enrollment_no,
                    'student_name' => $t->student_name,
                    'course' => $t->course,
                    'status' => $t->status,
                    'document_serial_no' => $this->serialOf($t),
                    'issue_date' => $t->issue_date ? \Carbon\Carbon::parse($t->issue_date)->format('d-m-Y') : null,
                    'amount' => $t->amount !== null ? (float) $t->amount : null,
                    'rejection_reason' => $t->rejection_reason,
                    'requested_at' => $t->requested_at ? $t->requested_at->format('d-m-Y h:i A') : null,
                    'request_approved_at' => $t->request_approved_at ? $t->request_approved_at->format('d-m-Y h:i A') : null,
                    'hours_submitted_at' => $t->hours_submitted_at ? $t->hours_submitted_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $t->approved_at ? $t->approved_at->format('d-m-Y h:i A') : null,
                    'subjects_count' => $t->subjects()->count(),
                    'hours_missing' => $t->subjects()->hoursMissing()->count(),
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function FetchInstituteNewTranscriptSubjects($transcriptId)
    {
        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('id', $transcriptId)
                ->where('institute_id', $institute->id)
                ->where('section', 'new')
                ->whereIn('status', [
                    \App\Models\OldTranscript::STATUS_PENDING,
                    \App\Models\OldTranscript::STATUS_SUBMITTED,
                ])
                ->firstOrFail();

            $years = [];
            foreach ($transcript->subjects->groupBy('syllabus_year') as $year => $rows) {
                $years[] = [
                    'year' => $year,
                    'rows' => $rows->values()->map(function ($s) {
                        return [
                            'subject_id' => $s->id,
                            'subject_code' => $s->subject_code,
                            'subject_name' => $s->subject_name,
                            'theory_max_marks' => $s->theory_max_marks,
                            'practical_max_marks' => $s->practical_max_marks,
                            'theory_marks' => $s->theory_marks,
                            'practical_marks' => $s->practical_marks,
                            'grade' => $s->grade,
                            'theory_hours' => $s->theory_hours,
                            'practical_hours' => $s->practical_hours,
                            'course_theory_hours' => $s->course_theory_hours,
                            'course_practical_hours' => $s->course_practical_hours,
                        ];
                    }),
                ];
            }

            return response()->json([
                'status' => 200,
                'data' => [
                    'transcript_id' => $transcript->id,
                    'enrollment_no' => $transcript->enrollment_no,
                    'student_name' => $transcript->student_name,
                    'course' => $transcript->course,
                    'status' => $transcript->status,
                    'editable' => $transcript->status === \App\Models\OldTranscript::STATUS_PENDING,
                    'rejection_reason' => $transcript->rejection_reason,
                    'years' => $years,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function SaveInstituteNewTranscriptHours(Request $request)
    {
        $request->validate([
            'transcript_id' => 'required|integer',
            'subjects' => 'required|array|min:1',
            'subjects.*.subject_id' => 'required|integer',
            // A subject without a theory (or practical) paper sends no hours for
            // that part, so each side is optional here.
            'subjects.*.theory_hours' => 'nullable|integer|min:0|max:5000',
            'subjects.*.practical_hours' => 'nullable|integer|min:0|max:5000',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::where('id', $request->transcript_id)
                ->where('institute_id', $institute->id)
                ->where('section', 'new')
                ->firstOrFail();

            if ($transcript->status !== \App\Models\OldTranscript::STATUS_PENDING) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Hours can only be edited while the transcript is pending with the institute.',
                ], 422);
            }

            foreach ($request->subjects as $entry) {
                $subject = $transcript->subjects()
                    ->where('id', $entry['subject_id'])
                    ->first();
                if (!$subject) {
                    continue;
                }
                $subject->update([
                    // Hours are stored only for the parts the marksheet has; the
                    // other side stays NULL and prints "-".
                    'theory_hours' => $subject->hasTheory() && isset($entry['theory_hours']) && $entry['theory_hours'] !== ''
                        ? (int) $entry['theory_hours']
                        : null,
                    'practical_hours' => $subject->hasPractical() && isset($entry['practical_hours']) && $entry['practical_hours'] !== ''
                        ? (int) $entry['practical_hours']
                        : null,
                ]);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Subject hours saved. Click “Send for Approval” when you are done.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function SubmitNewTranscriptForApproval(Request $request)
    {
        $request->validate(['transcript_id' => 'required|integer']);

        try {
            $institute = Auth::guard('center')->user();
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('id', $request->transcript_id)
                ->where('institute_id', $institute->id)
                ->where('section', 'new')
                ->firstOrFail();

            if ($transcript->status !== \App\Models\OldTranscript::STATUS_PENDING) {
                return response()->json(['status' => 422, 'message' => 'This transcript is not pending with the institute.'], 422);
            }

            $missing = $transcript->subjects->contains(fn ($s) => $s->hoursMissing());
            if ($missing) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Please fill theory and practical hours for every subject before sending for approval.',
                ], 422);
            }

            $transcript->status = \App\Models\OldTranscript::STATUS_SUBMITTED;
            $transcript->rejection_reason = null;
            $transcript->hours_submitted_at = now();
            $transcript->save();

            return response()->json([
                'status' => 200,
                'message' => 'Transcript sent to admin for final approval.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Transcript not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function InstituteNewViewTranscript($transcriptId)
    {
        $institute = Auth::guard('center')->user();
        $transcript = \App\Models\OldTranscript::with('subjects')
            ->where('id', $transcriptId)
            ->where('institute_id', $institute->id)
            ->where('section', 'new')
            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
            ->firstOrFail();

        $data = (new \App\Services\TranscriptNewService())->buildTranscriptViewData($transcript);
        $data['sign'] = \App\Models\AddSign::first();

        return view('institute.institute-transcript-view', $data);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // NEW STUDENT — LOR / MOI / MIGRATION / CONSOLIDATED MARKSHEET
    // Simplified flow (identical to the 22-26 documents): institute sends a
    // request → admin approves (eligibility + wallet debit) → institute views
    // the approved document. No hours stage. Rejected rows revive on retry.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * Shared generic request handler for the four simple new-student documents.
     */
    private function newDocRequest(Request $request, string $type)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = $this->newStudentFor($enrollmentNo);
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No new student with this enrollment belongs to your institute.',
                ], 422);
            }

            $model = match ($type) {
                'lor' => \App\Models\LorNew::class,
                'moi' => \App\Models\MoiNew::class,
                'migration' => \App\Models\MigrationNew::class,
                'consolidated' => \App\Models\ConsolidatedMarksheetNew::class,
            };
            $label = match ($type) {
                'lor' => 'LOR',
                'moi' => 'MOI',
                'migration' => 'Migration Card',
                'consolidated' => 'Consolidated Marksheet',
            };

            if ($model::hasActiveRequest($enrollmentNo)) {
                $approved = $model::where('enrollment_no', $enrollmentNo)->where('status', $model::STATUS_APPROVED)->exists();
                if ($approved) {
                    return response()->json([
                        'status' => 422,
                        'message' => 'A ' . $label . ' is already approved for this student.',
                    ], 422);
                }
                return response()->json([
                    'status' => 422,
                    'message' => 'A ' . $label . ' request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row.
            $rejected = $model::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', $model::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                $model::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('status', $model::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = $model::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFeeNew::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => $label . ' request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $doc = $model::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                'course' => $student->applicant_course ?? '',
                'department' => $student->applicant_course_department ?? null,
                'status' => $model::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFeeNew::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => $label . ' request sent to admin for approval.',
                'id' => $doc->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Shared generic list handler for the four simple new-student documents.
     */
    private function newDocLists(Request $request, string $type)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $model = match ($type) {
                'lor' => \App\Models\LorNew::class,
                'moi' => \App\Models\MoiNew::class,
                'migration' => \App\Models\MigrationNew::class,
                'consolidated' => \App\Models\ConsolidatedMarksheetNew::class,
            };

            $query = $model::where('institute_id', $institute->id);
            if ($tab === 'request') {
                $query->whereIn('status', [$model::STATUS_REQUEST, $model::STATUS_REJECTED]);
            } elseif ($tab === 'approved') {
                $query->where('status', $model::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $docNoColumn = match ($type) {
                'lor' => 'lor_no',
                'moi' => 'moi_no',
                'migration' => 'migration_no',
                'consolidated' => 'consolidated_no',
            };

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), ['lor' => 'LR', 'moi' => 'MI', 'migration' => 'MG', 'consolidated' => 'CM'][$type] ?? 'LR');

            $rows = $paged->getCollection()->map(function ($m) use ($docNoColumn) {
                return [
                    'id' => $m->id,
                    'enrollment_no' => $m->enrollment_no,
                    'student_name' => $m->student_name,
                    'course' => $m->course,
                    'status' => $m->status,
                    'document_serial_no' => $this->serialOf($m),
                    'issue_date' => $m->issue_date ? \Carbon\Carbon::parse($m->issue_date)->format('d-m-Y') : null,
                    'amount' => $m->amount !== null ? (float) $m->amount : null,
                    'rejection_reason' => $m->rejection_reason,
                    'requested_at' => $m->requested_at ? $m->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $m->approved_at ? $m->approved_at->format('d-m-Y h:i A') : null,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Shared generic approved-document view for the four simple documents.
     */
    private function newDocView(string $type, $id)
    {
        $institute = Auth::guard('center')->user();

        [$model, $view, $idColumn] = match ($type) {
            'lor' => [\App\Models\LorNew::class, 'institute.new-lor-plain-view', 'lorId'],
            'moi' => [\App\Models\MoiNew::class, 'institute.new-moi-plain-view', 'moiId'],
            'migration' => [\App\Models\MigrationNew::class, 'institute.new-migration-plain-view', 'migrationId'],
            'consolidated' => [\App\Models\ConsolidatedMarksheetNew::class, 'institute.new-consolidated-plain-view', 'consolidatedId'],
        };

        $doc = $model::where('id', $id)
            ->where('institute_id', $institute->id)
            ->where('status', $model::STATUS_APPROVED)
            ->firstOrFail();

        return view($view, [str_replace('-view', '', (string) $type) => $doc]);
    }

    public function InstituteNewRequestLor(Request $request) { return $this->newDocRequest($request, 'lor'); }
    public function InstituteNewLorLists(Request $request) { return $this->newDocLists($request, 'lor'); }
    public function InstituteNewViewLor($lorId) { return $this->newDocView('lor', $lorId); }

    public function InstituteNewRequestMoi(Request $request) { return $this->newDocRequest($request, 'moi'); }
    public function InstituteNewMoiLists(Request $request) { return $this->newDocLists($request, 'moi'); }
    public function InstituteNewViewMoi($moiId) { return $this->newDocView('moi', $moiId); }

    public function InstituteNewRequestMigration(Request $request) { return $this->newDocRequest($request, 'migration'); }
    public function InstituteNewMigrationLists(Request $request) { return $this->newDocLists($request, 'migration'); }
    public function InstituteNewViewMigration($migrationId) { return $this->newDocView('migration', $migrationId); }

    public function InstituteNewRequestConsolidated(Request $request) { return $this->newDocRequest($request, 'consolidated'); }
    public function InstituteNewConsolidatedLists(Request $request) { return $this->newDocLists($request, 'consolidated'); }
    public function InstituteNewViewConsolidated($consolidatedId) { return $this->newDocView('consolidated', $consolidatedId); }

    // ═══════════════════════════════════════════════════════════════════════
    // NEW STUDENT — DUPLICATE DOCUMENTS
    // Mirror of the 22-26 duplicate flow: lookup with per-document eligibility
    // + generation counts + fees, apply (checkbox selection incl. per-semester
    // marksheets), paginated request/approved lists, approved-document view.
    // ═══════════════════════════════════════════════════════════════════════

    /**
     * The generated documents a new-student duplicate can be issued for.
     */
    private function newDuplicateOptions(object $student): array
    {
        $enrollmentNo = (string) $student->applicant_enrollment_no;
        $svc = new \App\Services\TranscriptNewService();

        // Transcript: an approved new-section transcript must exist.
        $transcript = \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
            ->where('section', 'new')
            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
            ->orderByDesc('id')
            ->first();
        $transcriptCount = \App\Models\DuplicateNewApplication::duplicateCount($enrollmentNo, 'transcript');
        $transcriptFee = \App\Models\DocumentFeeNew::resolveTranscriptFee(true);
        $transcript = [
            'type' => 'transcript',
            'enabled' => (bool) $transcript,
            'reason' => $transcript
                ? null
                : 'No transcript has been generated for this student yet — apply under Transcript first.',
            'fee' => $transcriptFee,
            'fee_express' => \App\Models\DocumentFeeNew::resolveTranscriptFee(true, 'express'),
            'count' => $transcriptCount,
        ];

        // Marksheet: every approved semester is a separately selectable copy.
        $marksheetFee = \App\Models\DocumentFeeNew::resolveMarksheetDuplicateFee();
        $marksheetFeeExpress = \App\Models\DocumentFeeNew::resolveMarksheetDuplicateFee('express');
        $sems = [];
        if ($svc->allMarksheetsApproved($student)) {
            $sems = \App\Models\MarksheetSemester::where('enrollment_no', $enrollmentNo)
                ->where('marksheet_status', 'approved')
                ->orderBy('id')
                ->get(['id', 'syllabus_year', 'semester_label', 'enrollment_no'])
                ->map(function ($s) use ($marksheetFee, $enrollmentNo) {
                    return [
                        'id' => $s->id,
                        'label' => $s->semester_label ?: $s->syllabus_year,
                        'fee' => $marksheetFee,
                        'count' => \App\Models\DuplicateNewApplication::duplicateCount($enrollmentNo, 'marksheet'),
                    ];
                })
                ->values()
                ->toArray();
        }
        $marksheet = [
            'type' => 'marksheet',
            'enabled' => count($sems) > 0,
            'reason' => count($sems) > 0
                ? null
                : 'Duplicate marksheet is issued only for approved course marksheets.',
            'fee' => $marksheetFee,
            'fee_express' => $marksheetFeeExpress,
            'semesters' => $sems,
            'count' => \App\Models\DuplicateNewApplication::duplicateCount($enrollmentNo, 'marksheet'),
        ];

        // Certificate: a certificate document must have been issued.
        $certOk = $svc->certificateExists($student);
        $certificate = [
            'type' => 'certificate',
            'enabled' => $certOk,
            'reason' => $certOk
                ? null
                : 'Duplicate certificate is issued only for generated certificates.',
            'fee' => \App\Models\DocumentFeeNew::resolveCertificateDuplicateFee(),
            'fee_express' => \App\Models\DocumentFeeNew::resolveCertificateDuplicateFee('express'),
            'count' => \App\Models\DuplicateNewApplication::duplicateCount($enrollmentNo, 'certificate'),
        ];

        // LOR / MOI / Migration / Consolidated: approved document must exist.
        $simple = [];
        foreach (
            [
                'lor' => [\App\Models\LorNew::class, 'resolveLorFee'],
                'moi' => [\App\Models\MoiNew::class, 'resolveMoiFee'],
                'migration' => [\App\Models\MigrationNew::class, 'resolveMigrationFee'],
                'consolidated' => [\App\Models\ConsolidatedMarksheetNew::class, 'resolveConsolidatedFee'],
            ] as $type => [$model, $feeResolver]
        ) {
            $approved = $model::where('enrollment_no', $enrollmentNo)
                ->where('status', $model::STATUS_APPROVED)
                ->orderByDesc('id')
                ->first();
            $simple[$type] = [
                'type' => $type,
                'enabled' => (bool) $approved,
                'reason' => $approved ? null : 'No approved ' . strtoupper($type) . ' document found for this student.',
                'fee' => \App\Models\DocumentFeeNew::$feeResolver(true),
                'fee_express' => \App\Models\DocumentFeeNew::$feeResolver(true, 'express'),
                'count' => \App\Models\DuplicateNewApplication::duplicateCount($enrollmentNo, $type),
            ];
        }

        // Six new-student certificate documents: approved original must exist.
        foreach (\App\Models\DuplicateNewDocument::CERT_TYPES as $certType) {
            $cfg = \App\Models\CertNew::cfg($certType);
            $approved = \App\Models\CertNew::for($certType)->newQuery()
                ->where('enrollment_no', $enrollmentNo)
                ->where('status', \App\Models\CertNew::STATUS_APPROVED)
                ->orderByDesc('id')
                ->first();
            $fee = \App\Models\CertNew::resolveFee($certType, true);
            $simple[$certType] = [
                'type' => $certType,
                'enabled' => (bool) $approved,
                'reason' => $approved
                    ? null
                    : 'The ' . $cfg['label'] . ' has not been generated for this student yet.',
                'fee' => $fee,
                'fee_express' => \App\Models\CertNew::resolveFee($certType, true, 'express'),
                'count' => \App\Models\DuplicateNewApplication::duplicateCount($enrollmentNo, $certType),
            ];
        }

        // Attendance RECORD: an approved record must already have been issued.
        $approvedRecord = \App\Models\AttendanceRecord::where('enrollment_no', $enrollmentNo)
            ->where('section', 'new')
            ->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED)
            ->orderByDesc('id')
            ->first();
        $attendanceRecord = [
            'type' => 'attendance_record',
            'enabled' => (bool) $approvedRecord,
            'reason' => $approvedRecord
                ? null
                : 'No attendance record has been generated for this student yet — apply under Attendance first.',
            'fee' => \App\Models\DocumentFeeNew::resolveAttendanceRecordFee(true),
            'fee_express' => \App\Models\DocumentFeeNew::resolveAttendanceRecordFee(true, 'express'),
            'count' => \App\Models\DuplicateNewApplication::duplicateCount($enrollmentNo, 'attendance_record'),
        ];

        return [
            'transcript' => $transcript,
            'marksheet' => $marksheet,
            'certificate' => $certificate,
            'lor' => $simple['lor'],
            'moi' => $simple['moi'],
            'migration' => $simple['migration'],
            'consolidated' => $simple['consolidated'],
            'provisional' => $simple['provisional'],
            'character' => $simple['character'],
            'bonafide' => $simple['bonafide'],
            'transfer' => $simple['transfer'],
            'course_completion' => $simple['course_completion'],
            // 'attendance' (Attendance Certificate) is intentionally excluded from the
            // duplicate list — the duplicateable attendance document is the Attendance
            // Record (subject-wise, hours + auto %), returned below as attendance_record.
            'attendance_record' => $attendanceRecord,
        ];
    }

    public function InstituteNewDuplicateLookup(Request $request)
    {
        $request->validate(['enrollment_no' => 'required|string']);

        try {
            $enrollmentNo = trim((string) $request->enrollment_no);
            $student = $this->newStudentFor($enrollmentNo);
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No new student with this enrollment belongs to your institute.',
                ], 422);
            }

            return response()->json([
                'status' => 200,
                'data' => [
                    'enrollment_no' => $enrollmentNo,
                    'student_name' => trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                    'course' => $student->applicant_course,
                    'options' => $this->newDuplicateOptions($student),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function InstituteNewApplyDuplicate(Request $request)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'doc_types' => 'required|array|min:1',
            'doc_types.*' => 'required|in:transcript,marksheet,certificate,lor,moi,migration,consolidated,provisional,character,bonafide,transfer,course_completion,attendance_record',
            // Mode per document type: 'normal' (default) or 'express'
            'modes' => 'nullable|array',
            'modes.*' => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);
            $docTypes = array_values(array_unique($request->doc_types));
            $modesIn = (array) ($request->modes ?? []);

            $student = $this->newStudentFor($enrollmentNo);
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No new student with this enrollment belongs to your institute.',
                ], 422);
            }

            // Marksheet selection read early — the document signature needs it.
            $marksheetIds = [];
            if (in_array(\App\Models\DuplicateNewDocument::TYPE_MARKSHEET, $docTypes, true)) {
                $marksheetIds = array_values(array_unique(array_map('intval', (array) ($request->marksheet_ids ?? []))));
            }

            if (\App\Models\DuplicateNewApplication::hasPendingFor($enrollmentNo, $docTypes)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A duplicate application for one of the selected documents is already waiting for admin approval. Please wait until it is processed.',
                ], 422);
            }

            // Re-request after rejection: when the requested document set matches
            // a rejected application, revive the SAME row instead of stacking.
            $sigOf = function (array $types, array $msIds): string {
                sort($types);
                $msIds = array_map('intval', $msIds);
                sort($msIds);
                return implode('|', array_unique($types)) . '#' . implode(',', $msIds);
            };
            $requestedSig = $sigOf($docTypes, $marksheetIds);

            $rejectedApps = \App\Models\DuplicateNewApplication::with('documents')
                ->where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', \App\Models\DuplicateNewApplication::STATUS_REJECTED)
                ->orderByDesc('id')
                ->get();

            $revive = $rejectedApps->first(function ($r) use ($sigOf, $requestedSig) {
                $types = $r->documents->pluck('doc_type')->unique()->values()->all();
                $msIds = $r->documents->where('doc_type', \App\Models\DuplicateNewDocument::TYPE_MARKSHEET)
                    ->pluck('source_id')->map(fn ($v) => (int) $v)->all();
                return $sigOf($types, $msIds) === $requestedSig;
            });
            if ($revive) {
                $revive->status = \App\Models\DuplicateNewApplication::STATUS_REQUEST;
                $revive->rejection_reason = null;
                $revive->requested_at = now();
                $revive->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Duplicate application resubmitted to admin. Total fee Rs ' . number_format((float) $revive->total_amount, 2) . ' will be debited from the institute wallet on approval.',
                    'id' => $revive->id,
                    'revived' => true,
                ]);
            }

            $svc = new \App\Services\TranscriptNewService();
            $options = $this->newDuplicateOptions($student);

            // Marksheet: institute may pick WHICH approved semesters to duplicate.
            // ($marksheetIds already parsed above for the signature check.)
            if (in_array(\App\Models\DuplicateNewDocument::TYPE_MARKSHEET, $docTypes, true)) {
                $eligibleIds = \App\Models\MarksheetSemester::where('enrollment_no', $enrollmentNo)
                    ->where('marksheet_status', 'approved')->pluck('id')->all();
                if (!count($marksheetIds)) {
                    return response()->json(['status' => 422, 'message' => 'Select at least one marksheet (semester) to duplicate.'], 422);
                }
                if (array_diff($marksheetIds, $eligibleIds)) {
                    return response()->json(['status' => 422, 'message' => 'Invalid marksheet selection.'], 422);
                }
            }

            $docsToCreate = [];
            $total = 0.0;
            $anyExpress = false;
            foreach ($docTypes as $type) {
                $opt = $options[$type] ?? null;
                if (!$opt || !$opt['enabled']) {
                    return response()->json([
                        'status' => 422,
                        'message' => ucfirst($type) . ' is not eligible: ' . ($opt['reason'] ?? 'Not eligible.'),
                    ], 422);
                }
                // Mode chosen beside the document's checkbox (default normal).
                $mode = \App\Models\DocumentFeeNew::sanitizeMode($modesIn[$type] ?? 'normal');
                $fee = (float) ($mode === 'express'
                    ? ($opt['fee_express'] ?? 0)
                    : ($opt['fee'] ?? 0));
                if ($mode === 'express' && $fee <= 0) {
                    return response()->json([
                        'status' => 422,
                        'message' => 'Express mode is not configured for ' . ucfirst($type) . '. Please choose Normal.',
                    ], 422);
                }
                $copies = $type === \App\Models\DuplicateNewDocument::TYPE_MARKSHEET
                    ? count($marksheetIds)
                    : 1;
                $total += $fee * max(1, $copies);
                if ($mode === 'express') {
                    $anyExpress = true;
                }
                $docsToCreate[$type] = ['copies' => $copies, 'fee' => $fee, 'mode' => $mode];
            }

            $app = \App\Models\DuplicateNewApplication::create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                'course' => $student->applicant_course ?? '',
                'department' => $student->applicant_course_department ?? null,
                'status' => \App\Models\DuplicateNewApplication::STATUS_REQUEST,
                'mode' => $anyExpress ? 'express' : 'normal',
                'total_amount' => $total,
                'requested_at' => now(),
            ]);

            foreach ($docTypes as $type) {
                $meta = $docsToCreate[$type];
                if ($type === \App\Models\DuplicateNewDocument::TYPE_MARKSHEET) {
                    foreach (\App\Models\MarksheetSemester::where('enrollment_no', $enrollmentNo)
                        ->where('marksheet_status', 'approved')->orderBy('id')->get() as $sem) {
                        if (!in_array((int) $sem->id, $marksheetIds, true)) {
                            continue;
                        }
                        $app->documents()->create([
                            'doc_type' => 'marksheet',
                            'source_id' => $sem->id,
                            'doc_label' => $sem->semester_label ?: $sem->syllabus_year,
                            'fee' => $meta['fee'],
                            'mode' => $meta['mode'],
                        ]);
                    }
                } else {
                    $sourceId = null;
                    if ($type === \App\Models\DuplicateNewDocument::TYPE_TRANSCRIPT) {
                        $original = \App\Models\OldTranscript::where('enrollment_no', $enrollmentNo)
                            ->where('section', 'new')
                            ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                            ->orderByDesc('id')
                            ->first();
                        $sourceId = $original?->id;
                    } elseif ($type === \App\Models\DuplicateNewDocument::TYPE_LOR) {
                        $sourceId = \App\Models\LorNew::where('enrollment_no', $enrollmentNo)->where('status', 'approved')->orderByDesc('id')->value('id');
                    } elseif ($type === \App\Models\DuplicateNewDocument::TYPE_MOI) {
                        $sourceId = \App\Models\MoiNew::where('enrollment_no', $enrollmentNo)->where('status', 'approved')->orderByDesc('id')->value('id');
                    } elseif ($type === \App\Models\DuplicateNewDocument::TYPE_MIGRATION) {
                        $sourceId = \App\Models\MigrationNew::where('enrollment_no', $enrollmentNo)->where('status', 'approved')->orderByDesc('id')->value('id');
                    } elseif ($type === \App\Models\DuplicateNewDocument::TYPE_CONSOLIDATED) {
                        $sourceId = \App\Models\ConsolidatedMarksheetNew::where('enrollment_no', $enrollmentNo)->where('status', 'approved')->orderByDesc('id')->value('id');
                    } elseif (($certKey = \App\Models\DuplicateNewDocument::certKeyFor($type)) !== null) {
                        // Six certificate documents: source = the approved original cert.
                        $sourceId = \App\Models\CertNew::for($certKey)->newQuery()
                            ->where('enrollment_no', $enrollmentNo)
                            ->where('status', 'approved')
                            ->orderByDesc('id')->value('id');
                    } elseif ($type === 'attendance_record') {
                        // Source = the approved subject-wise attendance record.
                        $sourceId = \App\Models\AttendanceRecord::where('enrollment_no', $enrollmentNo)
                            ->where('section', 'new')
                            ->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED)
                            ->orderByDesc('id')->value('id');
                    }
                    $app->documents()->create([
                        'doc_type' => $type,
                        'source_id' => $sourceId,
                        'doc_label' => null,
                        'fee' => $meta['fee'],
                        'mode' => $meta['mode'],
                    ]);
                }
            }

            return response()->json([
                'status' => 200,
                'message' => 'Duplicate application submitted to admin. Total fee Rs ' . number_format($total, 2) . ' will be debited from the institute wallet on approval.',
                'id' => $app->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute new-student duplicate lists: request (incl. rejected) and approved.
     */
    public function InstituteNewDuplicateLists(Request $request)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');
            $query = \App\Models\DuplicateNewApplication::with('documents')
                ->where('institute_id', $institute->id);

            if ($tab === 'request') {
                $query->whereIn('status', [
                    \App\Models\DuplicateNewApplication::STATUS_REQUEST,
                    \App\Models\DuplicateNewApplication::STATUS_REJECTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\DuplicateNewApplication::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection()->flatMap->documents, 'DP');

            $rows = $paged->getCollection()->map(function ($app) {
                return [
                    'id' => $app->id,
                    'enrollment_no' => $app->enrollment_no,
                    'student_name' => $app->student_name,
                    'course' => $app->course,
                    'status' => $app->status,
                    'rejection_reason' => $app->rejection_reason,
                    'total_amount' => $app->total_amount !== null ? (float) $app->total_amount : null,
                    'requested_at' => $app->requested_at ? $app->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $app->approved_at ? $app->approved_at->format('d-m-Y h:i A') : null,
                    'documents' => $app->documents->map(function ($d) {
                        $certKey = \App\Models\Duplicate226Document::certKeyFor($d->doc_type);
                        return [
                            'id' => $d->id,
                            'doc_type' => $d->doc_type,
                            'source_id' => $d->source_id,
                            'label' => $d->doc_type === 'marksheet'
                                ? 'Marksheet (' . ($d->doc_label ?: 'Semester') . ')'
                                : ($certKey !== null
                                    ? \App\Models\Cert226::cfg($certKey)['label']
                                    : ucfirst($d->doc_type)),
                            'mode' => $d->mode ?? 'normal',
                            'fee' => (float) $d->fee,
                            'date_of_issue' => $d->date_of_issue ? $d->date_of_issue->format('d-m-Y') : null,
                            ...$this->listDocNo($d, 'duplicate_no'),
                        ];
                    })->values(),
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function InstituteNewViewDuplicate($dupId)
    {
        $institute = Auth::guard('center')->user();
        $doc = \App\Models\DuplicateNewDocument::with('application')->findOrFail($dupId);
        if ($doc->application->institute_id !== $institute->id
            || $doc->application->status !== \App\Models\DuplicateNewApplication::STATUS_APPROVED) {
            abort(404, 'Duplicate document not found.');
        }

        return $this->renderNewDuplicate($doc);
    }

    /**
     * Shared new-student duplicate renderer (institute + admin).
     * $asAdmin=true (admin panel only) renders the transcript duplicate on the
     * admin 22-26/new-student design; the institute side keeps its own view.
     */
    private function renderNewDuplicate(\App\Models\DuplicateNewDocument $doc, bool $asAdmin = false)
    {
        $svc = new \App\Services\TranscriptNewService();

        // Print the DUPLICATE's own DP Authentication No. (not the original's).
        // The _auth-strip prefers this shared registry row over the source doc.
        \Illuminate\Support\Facades\View::share(
            'authOverride',
            app(\App\Services\DocumentAuthenticationService::class)->forSource($doc->getTable(), (int) $doc->getKey(), 'DP')
        );

        if ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_TRANSCRIPT) {
            $transcript = \App\Models\OldTranscript::with('subjects')
                ->where('section', 'new')
                ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                ->findOrFail($doc->source_id);
            $data = $svc->buildTranscriptViewData($transcript, $doc);
            return view($asAdmin ? 'admindashboard.new-student-transcript' : 'admindashboard.old-student-transcript', $data);
        }

        if ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_LOR) {
            $lor = \App\Models\LorNew::findOrFail($doc->source_id);
            return view('institute.new-lor-view', ['lor' => $lor, 'dupDoc' => $doc]);
        }

        // Subject-wise attendance record — a duplicate keeps the design of the
        // panel it is printed from: the official GAHSC sheet in the admin panel,
        // the institute's own plain sheet on the institute side.
        if ($doc->doc_type === 'attendance_record') {
            $record = \App\Models\AttendanceRecord::with('subjects')
                ->where('section', 'new')
                ->findOrFail($doc->source_id);
            $data = (new \App\Services\AttendanceRecordService())->buildViewData($record);
            if ($asAdmin) {
                $data['dupDoc'] = $doc;
                return view('admindashboard.documents.attendance-record-view', $data);
            }
            $data['dupDoc'] = $doc;
            return view('institute.new-attendance-record-plain-view', $data);
        }

        if ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_MOI) {
            $moi = \App\Models\MoiNew::findOrFail($doc->source_id);
            return view('institute.new-moi-view', ['moi' => $moi, 'dupDoc' => $doc]);
        }

        if ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_MIGRATION) {
            $migration = \App\Models\MigrationNew::findOrFail($doc->source_id);
            return view('institute.new-migration-view', ['migration' => $migration, 'dupDoc' => $doc]);
        }

        if ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_CONSOLIDATED) {
            $consolidated = \App\Models\ConsolidatedMarksheetNew::findOrFail($doc->source_id);
            if ($asAdmin) {
                // Admin panel: the same official sheet the original prints on.
                return view('admindashboard.documents.consolidated-view', [
                    'consolidated' => $consolidated,
                    'section' => 'new',
                    'dupDoc' => $doc,
                ]);
            }
            return view('institute.new-consolidated-view', ['consolidated' => $consolidated, 'dupDoc' => $doc]);
        }

        // Duplicate MARKSHEET — the same official front design as the approved
        // original semester marksheet (marksheet-semester-view-approved), with
        // the duplicate's own unique number as serial + barcode/QR — same rule
        // as the 22-26 duplicate marksheet.
        if ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_MARKSHEET) {
            $semSem = \App\Models\MarksheetSemester::findOrFail($doc->source_id);
            $enrollmentNo = (string) $semSem->enrollment_no;

            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->firstOrFail();

            $marks = \App\Models\MarksheetSubmit::where('enrollment_no', $enrollmentNo)
                ->where('syllabus_year', $semSem->syllabus_year)
                ->get();

            $sign = \App\Models\AddSign::first() ?: new \App\Models\AddSign();

            // Duplicate identity: the duplicate's own number replaces the
            // original serial. Render-only stand-in (never persisted) so the
            // approved design renders it in place of the original document.
            $dupNo = (string) $doc->duplicate_no;
            $document = new \App\Models\StudentDocument([
                'serial_no' => $dupNo,
                'barcode_value' => $dupNo,
            ]);
            $document->qr_token = $dupNo !== '' ? $dupNo : (string) \Illuminate\Support\Str::uuid();

            $documentService = app(\App\Services\StudentDocumentService::class);
            $documentBarcode = $documentService->barcodeImage($document);
            $documentQr = $documentService->qrImagePng($document);

            $syllabusYear = $semSem->syllabus_year;

            return view('admindashboard.marksheet-semester-view-approved', array_merge(
                compact('marks', 'student', 'semSem', 'sign', 'syllabusYear', 'document', 'documentBarcode', 'documentQr'),
                [
                    // The copy's OWN date of issue (admin-entered at approval) —
                    // never the original semester's result-declared date.
                    'dupDoc' => $doc,
                    'declaredIssueDate' => $doc->date_of_issue
                        ? $doc->date_of_issue->format('d-m-Y')
                        : null,
                ]
            ));
        }

        // Duplicate CERTIFICATE — the same official design as the original
        // institute-student certificate, with the duplicate's own number as
        // serial + certificate no and the duplicate's issue date — same rule
        // as the 22-26 duplicate certificate.
        // Six certificate documents — shared cert design, duplicate-stamped.
        if (($certKey = \App\Models\DuplicateNewDocument::certKeyFor($doc->doc_type)) !== null) {
            $data = $this->certNewDuplicateViewData($doc);
            if ($asAdmin) {
                // Admin panel: the same official sheet the original prints on.
                $data['section'] = 'new';
                return view('admindashboard.documents.cert-view', $data);
            }
            return view('institute.226-cert-view', $data);
        }

        if ($doc->doc_type === \App\Models\DuplicateNewDocument::TYPE_CERTIFICATE) {
            $enrollmentNo = (string) $doc->application->enrollment_no;
            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->firstOrFail();

            $documentService = app(\App\Services\StudentDocumentService::class);

            // The original certificate identity (always present for a live
            // certificate; duplicates are only offered for issued ones) — used
            // for the frozen sign snapshot, falling back to the duplicate's
            // own number when the original row was revoked.
            $original = \App\Models\StudentDocument::where('enrollment_no', $enrollmentNo)
                ->where('student_type', 'institute')
                ->where('document_type', 'certificate')
                ->whereNull('revoked_at')
                ->orderByDesc('id')
                ->first();

            $dupNo = (string) $doc->duplicate_no;
            $serial = $original?->serial_no ?: $dupNo;

            $document = new \App\Models\StudentDocument([
                'serial_no' => $serial,
                'barcode_value' => $original?->barcode_value ?: $dupNo,
            ]);
            $document->qr_token = $original?->qr_token ?: (string) \Illuminate\Support\Str::uuid();

            $sign = \App\Models\AddSign::first() ?: new \App\Models\AddSign();
            if ($original) {
                $documentService->freezeSigns($original);
                foreach ($documentService->signPaths($original) as $field => $path) {
                    $sign->{$field} = $path;
                }
            }

            // Certificate no = the duplicate number itself (22-26 rule).
            $certificateNo = $dupNo;

            // The QR carries the public verification link (like the marksheet).
            // A duplicate reuses the ORIGINAL's issued token — a freshly minted
            // token has no verification row, so it would 404 on scan.
            $documentQr = null;
            if ($original) {
                try {
                    $documentQr = $documentService->qrImagePng($original);
                } catch (\Throwable $e) {
                    $documentQr = null;
                }
            }

            // DATE line shows the duplicate's own issue date — passed as a
            // stand-in because the blade reads approved_at through a ?? chain.
            $dates = (object) [
                'date_of_issue' => null,
                'approved_at' => $doc->date_of_issue
                    ? $doc->date_of_issue->format('Y-m-d H:i:s')
                    : now()->toDateTimeString(),
            ];

            return view('admindashboard.institute-student-certificate', compact(
                'student', 'document', 'sign', 'dates', 'certificateNo', 'documentQr'
            ) + ['dupDoc' => $doc]);
        }

        abort(404, 'Unknown duplicate document type.');
    }

    /**
     * Public bridge for the admin duplicate approve — re-uses the same
     * eligibility options table the institute lookup builds.
     */
    public function InstituteNewDuplicateOptionsPublic(object $student): array
    {
        return $this->newDuplicateOptions($student);
    }

    /**
     * Public bridge for the admin duplicate view renderer.
     */
    public function renderNewDuplicatePublic(\App\Models\DuplicateNewDocument $doc, bool $asAdmin = false)
    {
        return $this->renderNewDuplicate($doc, $asAdmin);
    }

    // ═══════════════════════════════════════════════════════════════════
    // NEW STUDENT — CERTIFICATE DOCUMENTS
    // Provisional / Character / Bonafide / Transfer / Course Completion /
    // Attendance — exact mirror of the 22-26 certificate flow: institute
    // request (normal/express mode) → admin approve (eligibility + wallet)
    // → approved. One config-driven implementation for all six.
    // ═══════════════════════════════════════════════════════════════════

    /**
     * Institute requests one of the six new-student certificate documents.
     */
    public function InstituteNewRequestCert(Request $request, string $docKey)
    {
        $cfg = \App\Models\CertNew::cfg($docKey);

        $request->validate([
            'enrollment_no' => 'required|string',
            'mode'          => 'nullable|in:normal,express',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);

            $student = $this->newStudentFor($enrollmentNo);
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No new student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\CertNew::hasApproved($docKey, $enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A ' . $cfg['label'] . ' is already approved for this student.',
                ], 422);
            }

            if (\App\Models\CertNew::hasActiveRequest($docKey, $enrollmentNo)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'A ' . $cfg['label'] . ' request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the SAME rejected row.
            $model = \App\Models\CertNew::for($docKey);
            $rejected = $model->newQuery()
                ->where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('status', \App\Models\CertNew::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();
            if ($rejected) {
                $model->newQuery()
                    ->where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('status', \App\Models\CertNew::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                $rejected->status = \App\Models\CertNew::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->mode = \App\Models\DocumentFeeNew::sanitizeMode($request->mode ?? 'normal');
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => $cfg['label'] . ' request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $cert = $model->newQuery()->create([
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                'course' => $student->applicant_course ?? '',
                'department' => $student->applicant_course_department ?? null,
                'status' => \App\Models\CertNew::STATUS_REQUEST,
                'mode' => \App\Models\DocumentFeeNew::sanitizeMode($request->mode ?? 'normal'),
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => $cfg['label'] . ' request sent to admin for approval.',
                'id' => $cert->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute new-student certificate lists per tab (request / approved).
     */
    public function InstituteNewCertLists(Request $request, string $docKey)
    {
        $cfg = \App\Models\CertNew::cfg($docKey);

        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\CertNew::for($docKey)->newQuery()
                ->where('institute_id', $institute->id);
            if ($tab === 'request') {
                $query->whereIn('status', [\App\Models\CertNew::STATUS_REQUEST, \App\Models\CertNew::STATUS_REJECTED]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\CertNew::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForSources($paged->getCollection(), ['provisional' => 'PC', 'character' => 'CC', 'bonafide' => 'BC', 'transfer' => 'TC', 'course_completion' => 'CT', 'attendance' => 'AT'][$docKey] ?? 'PC');

            $rows = $paged->getCollection()->map(function ($c) use ($cfg) {
                return [
                    'id' => $c->id,
                    'enrollment_no' => $c->enrollment_no,
                    'student_name' => $c->student_name,
                    'course' => $c->course,
                    'status' => $c->status,
                    'mode' => $c->mode ?? 'normal',
                    'document_serial_no' => $this->serialOf($c),
                    'issue_date' => $c->issue_date ? \Carbon\Carbon::parse($c->issue_date)->format('d-m-Y') : null,
                    'amount' => $c->amount !== null ? (float) $c->amount : null,
                    'rejection_reason' => $c->rejection_reason,
                    'requested_at' => $c->requested_at ? $c->requested_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $c->approved_at ? $c->approved_at->format('d-m-Y h:i A') : null,
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'label' => $cfg['label'],
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Institute views the approved new-student certificate document.
     */
    public function InstituteNewViewCert(Request $request, string $docKey, $certId)
    {
        $cfg = \App\Models\CertNew::cfg($docKey);
        $institute = Auth::guard('center')->user();
        $cert = \App\Models\CertNew::for($docKey)->newQuery()
            ->where('id', $certId)
            ->where('institute_id', $institute->id)
            ->where('status', \App\Models\CertNew::STATUS_APPROVED)
            ->firstOrFail();

        return view('institute.new-cert-plain-view', [
            'cert' => $cert,
            'docLabel' => $cfg['label'],
            'docKey' => $docKey,
            'batchText' => 'New Student',
            'sectionText' => 'NEW STUDENT',
        ]);
    }

    /**
     * Data for a new-student six-certificate duplicate page — same shared
     * cert design, duplicate-stamped (mirror of Duplicate226Service::
     * certDuplicateViewData).
     */
    public function certNewDuplicateViewData(\App\Models\DuplicateNewDocument $dupDoc): array
    {
        $certKey = \App\Models\DuplicateNewDocument::certKeyFor($dupDoc->doc_type);
        $cfg = \App\Models\CertNew::cfg((string) $certKey);

        $cert = \App\Models\CertNew::for((string) $certKey)->newQuery()->findOrFail($dupDoc->source_id);

        $dupNo = (string) $dupDoc->duplicate_no;
        // A duplicate always prints ITS OWN date of issue — the one the admin
        // entered for the copy at approval, never the original's.
        $issueDate = $dupDoc->date_of_issue
            ? $dupDoc->date_of_issue->format('d-m-Y')
            : '';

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
            'batchText' => 'New Student',
            'sectionText' => 'NEW STUDENT',
        ];
    }
    // ═══════════════════════════════════════════════════════════════════
    // ATTENDANCE RECORDS (22-26 + new) — the transcript flow without marks.
    // Both cohorts share one implementation; only the section differs.
    // ═══════════════════════════════════════════════════════════════════

    /** Locate an attendance record this institute owns in the given section. */
    protected function findOwnAttendanceRecord($institute, string $section, $id, array $statuses = null)
    {
        $query = \App\Models\AttendanceRecord::where('id', $id)
            ->where('institute_id', $institute->id)
            ->where('section', $section);

        if ($statuses !== null) {
            $query->whereIn('status', $statuses);
        }

        return $query->firstOrFail();
    }

    /** Institute raises an attendance record request (22-26). */
    public function Institute226RequestAttendance(Request $request)
    {
        return $this->storeAttendanceRequest($request, '22_26');
    }

    /** Institute raises an attendance record request (new student). */
    public function InstituteNewRequestAttendance(Request $request)
    {
        return $this->storeAttendanceRequest($request, 'new');
    }

    /**
     * Shared "raise an attendance record request" handler. Mirrors the
     * transcript request: block if one is already approved or in flight, and
     * revive a previously rejected row rather than stacking duplicates.
     */
    protected function storeAttendanceRequest(Request $request, string $section)
    {
        $request->validate([
            'enrollment_no' => 'required|string',
            'mode' => 'nullable|in:normal,express',
        ]);

        $service = new \App\Services\AttendanceRecordService();

        try {
            $institute = Auth::guard('center')->user();
            $enrollmentNo = trim((string) $request->enrollment_no);
            $mode = $service->sanitizeMode($request->mode ?? 'normal');

            $student = $service->studentFor($enrollmentNo, $section);
            if (!$student) {
                return response()->json([
                    'status' => 422,
                    'message' => 'No ' . ($section === 'new' ? 'new' : '22-26')
                        . ' student with this enrollment belongs to your institute.',
                ], 422);
            }

            if (\App\Models\AttendanceRecord::hasApproved($enrollmentNo, $section)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'An attendance record is already approved for this student. Duplicate records are not allowed.',
                ], 422);
            }

            if (\App\Models\AttendanceRecord::hasActiveRequest($enrollmentNo, $section)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'An attendance record request for this student is already in progress.',
                ], 422);
            }

            // Re-request after rejection: revive the same row so the rejected
            // badge does not linger in the institute's request tab.
            $rejected = \App\Models\AttendanceRecord::where('enrollment_no', $enrollmentNo)
                ->where('institute_id', $institute->id)
                ->where('section', $section)
                ->where('status', \App\Models\AttendanceRecord::STATUS_REJECTED)
                ->orderByDesc('id')
                ->first();

            if ($rejected) {
                \App\Models\AttendanceRecord::where('enrollment_no', $enrollmentNo)
                    ->where('institute_id', $institute->id)
                    ->where('section', $section)
                    ->where('status', \App\Models\AttendanceRecord::STATUS_REJECTED)
                    ->where('id', '!=', $rejected->id)
                    ->delete();

                // Re-request keeps the mode the original request was made with
                // (express stays express, normal stays normal).
                $rejected->status = \App\Models\AttendanceRecord::STATUS_REQUEST;
                $rejected->rejection_reason = null;
                $rejected->requested_at = now();
                $rejected->save();

                return response()->json([
                    'status' => 200,
                    'message' => 'Attendance record request re-sent to admin for approval.',
                    'id' => $rejected->id,
                ]);
            }

            $record = \App\Models\AttendanceRecord::create([
                'section' => $section,
                'institute_id' => $institute->id,
                'institute_name' => $institute->institute_name,
                'enrollment_no' => $enrollmentNo,
                'student_name' => $student->old_name ?? ($student->applicant_first_name ?? ''),
                'course' => $student->old_course ?? ($student->applicant_course ?? ''),
                'department' => $student->old_course_department ?? ($student->applicant_course_department ?? null),
                'status' => \App\Models\AttendanceRecord::STATUS_REQUEST,
                'mode' => $mode,
                'requested_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Attendance record request sent to admin for approval.',
                'id' => $record->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /** Institute attendance lists per tab — 22-26. */
    public function Institute226AttendanceLists(Request $request)
    {
        return $this->attendanceLists($request, '22_26');
    }

    /** Institute attendance lists per tab — new student. */
    public function InstituteNewAttendanceLists(Request $request)
    {
        return $this->attendanceLists($request, 'new');
    }

    /** Shared list endpoint for the institute attendance tabs. */
    protected function attendanceLists(Request $request, string $section)
    {
        try {
            $institute = Auth::guard('center')->user();
            $tab = $request->get('tab', 'request');

            $query = \App\Models\AttendanceRecord::where('institute_id', $institute->id)
                ->where('section', $section);

            if ($tab === 'request') {
                $query->whereIn('status', [
                    \App\Models\AttendanceRecord::STATUS_REQUEST,
                    \App\Models\AttendanceRecord::STATUS_REJECTED,
                ]);
            } elseif ($tab === 'pending') {
                $query->whereIn('status', [
                    \App\Models\AttendanceRecord::STATUS_PENDING,
                    \App\Models\AttendanceRecord::STATUS_SUBMITTED,
                ]);
            } elseif ($tab === 'approved') {
                $query->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED);
            } else {
                return response()->json(['status' => 422, 'message' => 'Invalid tab.'], 422);
            }

            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
            $page = max(1, (int) $request->get('page', 1));
            $paged = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

            $this->docAuthSerialMap = app(\App\Services\DocumentAuthenticationService::class)
                ->mapForDisplay($paged->getCollection(), 'AT');

            $rows = $paged->getCollection()->map(function ($r) {
                return [
                    'id' => $r->id,
                    'enrollment_no' => $r->enrollment_no,
                    'student_name' => $r->student_name,
                    'course' => $r->course,
                    'status' => $r->status,
                    'mode' => $r->mode ?? 'normal',
                    'document_serial_no' => $this->serialOf($r),
                    'issue_date' => $r->issue_date ? \Carbon\Carbon::parse($r->issue_date)->format('d-m-Y') : null,
                    'amount' => $r->amount !== null ? (float) $r->amount : null,
                    'total_percentage' => $r->total_percentage !== null ? (float) $r->total_percentage : null,
                    'rejection_reason' => $r->rejection_reason,
                    'requested_at' => $r->requested_at ? $r->requested_at->format('d-m-Y h:i A') : null,
                    'request_approved_at' => $r->request_approved_at ? $r->request_approved_at->format('d-m-Y h:i A') : null,
                    'attendance_submitted_at' => $r->attendance_submitted_at ? $r->attendance_submitted_at->format('d-m-Y h:i A') : null,
                    'approved_at' => $r->approved_at ? $r->approved_at->format('d-m-Y h:i A') : null,
                    'subjects_count' => $r->subjects()->count(),
                    'hours_missing' => $r->subjects()->get()
                        ->filter(fn ($s) => $s->hoursMissing())
                        ->count(),
                ];
            })->values();

            return response()->json([
                'status' => 200,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $paged->currentPage(),
                    'per_page' => $paged->perPage(),
                    'total' => $paged->total(),
                    'last_page' => $paged->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /** Subjects + syllabus hour ceilings for a pending record — 22-26. */
    public function FetchInstitute226AttendanceSubjects($id)
    {
        return $this->attendanceSubjects($id, '22_26');
    }

    /** Subjects + syllabus hour ceilings for a pending record — new student. */
    public function FetchInstituteNewAttendanceSubjects($id)
    {
        return $this->attendanceSubjects($id, 'new');
    }

    /**
     * Subjects of a pending/submitted record, grouped by year, each carrying
     * the frozen syllabus hours that cap what the institute may enter.
     */
    protected function attendanceSubjects($id, string $section)
    {
        try {
            $institute = Auth::guard('center')->user();
            $record = $this->findOwnAttendanceRecord($institute, $section, $id, [
                \App\Models\AttendanceRecord::STATUS_PENDING,
                \App\Models\AttendanceRecord::STATUS_SUBMITTED,
            ])->load('subjects');

            $service = new \App\Services\AttendanceRecordService();

            return response()->json([
                'status' => 200,
                'data' => [
                    'record_id' => $record->id,
                    'enrollment_no' => $record->enrollment_no,
                    'student_name' => $record->student_name,
                    'course' => $record->course,
                    'status' => $record->status,
                    'editable' => $record->status === \App\Models\AttendanceRecord::STATUS_PENDING,
                    'rejection_reason' => $record->rejection_reason,
                    'total_percentage' => $record->total_percentage !== null ? (float) $record->total_percentage : null,
                    'years' => $service->subjectsByYear($record),
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Attendance record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /** Save entered hours — 22-26. */
    public function SaveInstitute226AttendanceHours(Request $request)
    {
        return $this->saveAttendanceHours($request, '22_26');
    }

    /** Save entered hours — new student. */
    public function SaveInstituteNewAttendanceHours(Request $request)
    {
        return $this->saveAttendanceHours($request, 'new');
    }

    /**
     * Save the hours the institute conducted per subject and recalculate the
     * percentages.
     *
     * Hours may not exceed the frozen syllabus totals — the server enforces
     * this even though the entry form also caps the inputs, so a crafted
     * request cannot over-report attendance.
     */
    protected function saveAttendanceHours(Request $request, string $section)
    {
        $request->validate([
            'record_id' => 'required|integer',
            'subjects' => 'required|array|min:1',
            'subjects.*.subject_id' => 'required|integer',
            // A part the subject does not have is disabled in the form and sent
            // as null, so neither side is mandatory.
            'subjects.*.theory_hours' => 'nullable|numeric|min:0',
            'subjects.*.practical_hours' => 'nullable|numeric|min:0',
        ]);

        try {
            $institute = Auth::guard('center')->user();
            $record = $this->findOwnAttendanceRecord($institute, $section, $request->record_id);

            if ($record->status !== \App\Models\AttendanceRecord::STATUS_PENDING) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Hours can only be edited while the attendance record is pending with the institute.',
                ], 422);
            }

            foreach ($request->subjects as $entry) {
                $subject = $record->subjects()->where('id', $entry['subject_id'])->first();
                if (!$subject) {
                    continue;
                }

                // Only the parts the marksheet has are recorded; the missing
                // side stays NULL and prints "-".
                $theory = $subject->hasTheory() && isset($entry['theory_hours']) && $entry['theory_hours'] !== ''
                    ? (float) $entry['theory_hours']
                    : null;
                $practical = $subject->hasPractical() && isset($entry['practical_hours']) && $entry['practical_hours'] !== ''
                    ? (float) $entry['practical_hours']
                    : null;

                $checks = [
                    [$theory, $subject->course_theory_hours, 'theory'],
                    [$practical, $subject->course_practical_hours, 'practical'],
                ];
                foreach ($checks as [$entered, $ceiling, $part]) {
                    if ($entered === null) {
                        continue;
                    }
                    // A null ceiling means the syllabus carries no figure for
                    // that part, so there is nothing to exceed.
                    if ($ceiling !== null && $entered > (float) $ceiling) {
                        return response()->json([
                            'status' => 422,
                            'message' => 'Subject "' . $subject->subject_name . '": ' . $part
                                . ' hours entered (' . $entered . ') exceed the total subject hours (' . $ceiling . ').',
                        ], 422);
                    }
                }

                $subject->theory_hours = $theory;
                $subject->practical_hours = $practical;
                $subject->recalculatePercentages();
                $subject->save();
            }

            $overall = (new \App\Services\AttendanceRecordService())->recalculate($record);

            return response()->json([
                'status' => 200,
                'message' => 'Subject hours saved. Click "Send for Approval" when you are done.',
                'total_percentage' => $overall,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Attendance record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /** Send the record for final approval — 22-26. */
    public function Submit226AttendanceForApproval(Request $request)
    {
        return $this->submitAttendanceForApproval($request, '22_26');
    }

    /** Send the record for final approval — new student. */
    public function SubmitNewAttendanceForApproval(Request $request)
    {
        return $this->submitAttendanceForApproval($request, 'new');
    }

    /** pending → submitted, once every subject has hours filled in. */
    protected function submitAttendanceForApproval(Request $request, string $section)
    {
        $request->validate(['record_id' => 'required|integer']);

        try {
            $institute = Auth::guard('center')->user();
            $record = $this->findOwnAttendanceRecord($institute, $section, $request->record_id)->load('subjects');

            if ($record->status !== \App\Models\AttendanceRecord::STATUS_PENDING) {
                return response()->json(['status' => 422, 'message' => 'This attendance record is not pending with the institute.'], 422);
            }

            $service = new \App\Services\AttendanceRecordService();
            if ($record->subjects->isEmpty()) {
                return response()->json(['status' => 422, 'message' => 'This attendance record has no subjects to submit.'], 422);
            }

            if ($service->hasMissingHours($record)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Please fill theory and practical hours for every subject before sending for approval.',
                ], 422);
            }

            // Freeze the percentages as submitted so the admin sees exactly what
            // the institute sent.
            $service->recalculate($record);

            $record->status = \App\Models\AttendanceRecord::STATUS_SUBMITTED;
            $record->rejection_reason = null;
            $record->attendance_submitted_at = now();
            $record->save();

            return response()->json([
                'status' => 200,
                'message' => 'Attendance record sent to admin for final approval.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 404, 'message' => 'Attendance record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /** Printable attendance record page (22-26). */
    public function Institute226AttendancePrint($id)
    {
        return $this->attendancePrint($id, '22_26');
    }

    /** Printable attendance record page (new student). */
    public function InstituteNewAttendancePrint($id)
    {
        return $this->attendancePrint($id, 'new');
    }

    /**
     * Renders the printable page; only approved records are printable.
     *
     * Both cohorts print the institute panel's plain white sheet — the same
     * design as the other institute-panel documents (LOR / MOI / Migration /
     * certificates / consolidated): no QR, no barcode, no signature (see
     * institute/partials/plain-document.blade.php). The admin panel keeps the
     * official GAHSC sheet (admindashboard.documents.attendance-record-view).
     */
    protected function attendancePrint($id, string $section)
    {
        $institute = Auth::guard('center')->user();
        $record = $this->findOwnAttendanceRecord(
            $institute,
            $section,
            $id,
            [\App\Models\AttendanceRecord::STATUS_APPROVED]
        )->load('subjects');

        $data = (new \App\Services\AttendanceRecordService())->buildViewData($record);

        return view($section === 'new'
            ? 'institute.new-attendance-record-plain-view'
            : 'institute.226-attendance-record-plain-view', $data);
    }
}
