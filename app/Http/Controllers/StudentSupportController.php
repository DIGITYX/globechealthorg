<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use App\Models\AdmissionAcademicDetails;
use App\Models\CreateDepartment;
use App\Models\CreateCourse;
use App\Models\OnlineApplication;
use App\Models\StudentPersonalDetails;
use App\Models\InstituteStudentPersonalDetails;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentSupportController extends Controller
{
    // Legacy URLs: marksheets/certificates are available inside the student portal.
    public function StudentMarksheet()
    {
        return redirect()->route(session('student_login') ? 'student-portal' : 'Studentlogin');
    }
    public function StudentCertificate()
    {
        return redirect()->route(session('student_login') ? 'student-portal' : 'Studentlogin');
    }

    public function StudentPortal()
    {
        if (!session('student_login')) {
            return redirect()->route('Studentlogin')->with('failed', 'Please login first.');
        }

        $enrollment = session('student_enrollment');
        $studentType = session('student_type');

        // Find student by type
        $student = null;
        switch ($studentType) {
            case 'admin':
                $student = StudentPersonalDetails::where('applicant_enrollment_no', $enrollment)->first();
                break;
            case 'institute':
                $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollment)->first();
                break;
            case 'online':
                $student = OnlineApplication::where('online_applicant_enrollment_no', $enrollment)->first();
                break;
            case 'old_institute':
                $student = \App\Models\OldStudentfromInstituteNew::where('enrollment_no', $enrollment)->first();
                break;
            case 'old_admin':
                $student = \App\Models\OldStudentfromNew::where('enrollment_no', $enrollment)->first();
                break;
            case '226_institute':
                $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollment)->first();
                break;
            case '226_admin':
                $student = \App\Models\OldStudentfromNew226::where('enrollment_no', $enrollment)->first();
                break;
        }

        if (!$student) {
            session()->forget(['student_login', 'student_enrollment', 'student_type', 'student_name']);
            return redirect()->route('Studentlogin')->with('failed', 'Student record not found.');
        }

        // Normalize old/22-26 student data to match new student field names
        // so the blade template works for all student types.
        if (in_array($studentType, ['old_institute', 'old_admin', '226_institute', '226_admin'])) {
            $nameParts = preg_split('/\s+/', trim((string) ($student->old_name ?? '')), 2);
            $student->applicant_first_name = $nameParts[0] ?? '';
            $student->applicant_last_name = $nameParts[1] ?? '';
            $student->applicant_course = $student->old_course ?? '';
            $student->applicant_institute = $student->old_centre ?? '';
            $student->institute_name = $student->old_centre ?? '';
            $student->applicant_profile = $student->old_profile_img ?? '';
            $student->applicant_dob = $student->old_dob ?? '';
            $student->applicant_mobile_no = $student->old_mobile_number ?? '';
            $student->applicant_email_id = $student->old_email ?? '';
            $student->applicant_enrollment_no = $student->enrollment_no ?? '';
            $student->status = $student->status ?? 'approved';
        }

        // Check passout status
        $passout = \App\Models\PassoutStudent::where('enrollment_no', $enrollment)->where('status', 'approved')->first();

        return view('studentsupport.student-portal-dashboard', compact('student', 'passout', 'studentType'));
    }

    public function StudentLogout(Request $request)
    {
        if (session('student_type') && session('student_enrollment')) {
            \App\Support\StudentDevice::signOut((string) session('student_type'), (string) session('student_enrollment'), session('student_device_token'));
        }
        session()->forget(['student_login', 'student_enrollment', 'student_type', 'student_name', 'student_device_token']);
        return redirect()->route('Studentlogin')->with('success', 'Logged out successfully.');
    }

    public function VerifyEnrollment()
    {
        return view('studentsupport.verify-enrollment');
    }

    public function VerifyEnrollmentCheck(Request $request)
    {
        $validated = $request->validate([
            'enrollment-no' => 'required|string',
            'dob' => 'required|date',
        ], [
            'enrollment-no.required' => 'Enrollment number is required.',
            'dob.required' => 'Date of birth is required.',
            'dob.date' => 'Please enter a valid date.',
        ]);

        $enrollment = $validated['enrollment-no'];
        $dob = $validated['dob'];

        $student = StudentPersonalDetails::where('applicant_enrollment_no', $enrollment)
            ->where('applicant_dob', $dob)
            ->first();

        if (!$student) {
            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollment)
                ->where('applicant_dob', $dob)
                ->first();
        }
        if (!$student) {
            $student = OnlineApplication::where('online_applicant_enrollment_no', $enrollment)
                ->where('online_applicant_dob', $dob)
                ->first();
        }
        if (!$student) {
            $student = \App\Models\OldStudentfromInstituteNew::where('enrollment_no', $enrollment)
                ->where('old_dob', $dob)
                ->first();
        }
        if (!$student) {
            $student = \App\Models\OldStudentfromNew::where('enrollment_no', $enrollment)
                ->where('old_dob', $dob)
                ->first();
        }
        if (!$student) {
            $student = \App\Models\OldStudentfromInstituteNew226::where('enrollment_no', $enrollment)
                ->where('old_dob', $dob)
                ->first();
        }
        if (!$student) {
            $student = \App\Models\OldStudentfromNew226::where('enrollment_no', $enrollment)
                ->where('old_dob', $dob)
                ->first();
        }

        if (!$student) {
            return back()->with('failed', 'No student found with the provided details.');
        }

        $passout = \App\Models\PassoutStudent::where('enrollment_no', $enrollment)->first();
        // Enrollment no. + date of birth proven: this browser may open the passout documents of this student.
        session()->put('passout_docs_ok', array_values(array_unique(array_merge((array) session('passout_docs_ok', []), [(string) $enrollment]))));

        return back()->with('verified', true)
            ->with('student_name', trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')) ?: ($student->old_name ?? ''))
            ->with('student_course', $student->applicant_course ?? $student->old_course ?? '')
            ->with('student_institute', $student->institute_name ?? $student->old_centre ?? 'Online')
            ->with('student_status', $student->status ?? 'pending')
            ->with('passout_status', $passout ? $passout->status : 'not_applied')
            ->with('enrollment_no', $enrollment);
    }

    public function Onlineapply()
    {
        if (request()->filled('ref')) {
            session(['referral_code' => substr(strtoupper(trim((string) request('ref'))), 0, 100)]);
        }
        $allDepartments = CreateDepartment::all();
        $allInstitute = AddInstitute::select("institute_name")->get();
        $allSessions = \App\Models\AcademicSession::where('status', 'active')->orderBy('session_name')->get();
        $paymentSubmitted = false;
        $applicationNo = session('applicationo');
        if ($applicationNo) {
            $app = OnlineApplication::where('online_applicant_applicstion_no', $applicationNo)->first();
            if ($app) {
                $paymentSubmitted = !empty($app->payment_mode);
            }
        }
        return view(
            "studentsupport.student-portal",
            compact("allDepartments", "allInstitute", "allSessions", "paymentSubmitted"),
        );
    }

public function onlineApplication(Request $request)
    {
        if ($request->filled('referral_code') && !\App\Support\ReferralService::referrer($request->input('referral_code'))) {
            return back()->withInput()->withErrors(['referral_code' => 'This referral code was not found. Check the enrollment number, or leave it empty.']);
        }
        $getData = $request->validate(
            [
                "applicant-name" => "required|min:2",
                "applicant-father-name" => "required|min:2",
                "applicant-mother-name" => "required|min:2",
                "applicant-mobile-number" => "required|numeric|digits:10",
                "applicant-email-id" => "required|email",
                "applicant-Aadhaar" => "required|numeric|digits:12",
                "applicant-caste" => "required",
                "inlineRadioOptions" => "required",
                "applicant-religion" => "required",
                "applicant-physicall" => "required",
                "applicant-BG" => "required",
                "applicant-CD" => "required",
                "applicant-CHcourse" => "required",
                "applicant-CSession" => "required",
                // The batch month must be one the batch schedule actually offers
                // for this course + session, and must have opened: a crafted post
                // (or a stale dropdown) could otherwise book the July 2027 batch
                // in December 2026.
                "applicant-CHMonths" => ['required', function ($attribute, $value, $fail) use ($request) {
                    $course = $request->input('applicant-CHcourse');
                    $session = $request->input('applicant-CSession');
                    if (!$course || !$session) {
                        return;
                    }
                    $wanted = \App\Support\MonthHelper::monthNumber($value);
                    $offered = \App\Models\CourseBatch::where('course', $course)->where('session', $session)
                        ->where('status', 'active')->pluck('batch_month')
                        ->map(fn ($m) => \App\Support\MonthHelper::monthNumber($m))->filter()->all();
                    if (!$wanted || !in_array($wanted, $offered, true)) {
                        $fail('That batch is not open for the course and session you chose. Please pick a batch month from the list.');

                        return;
                    }
                    $year = $request->input('applicant-CYear');
                    if (\App\Support\MonthHelper::openMonths([ucfirst(strtolower(trim((string) $value)))], $year) === []) {
                        $fail('That batch has not started taking admissions yet. Please choose a batch that begins within the next three months.');
                    }
                }],
                'applicant-CYear' => 'required',
                "applicant-DOB" => "required",
                "applicant-admission-type" => "required|in:" . implode(',', OnlineApplication::ADMISSION_TYPES),
                "applicant-semester" => "required|string|max:50",
                "applicant-marital" => "required|in:" . implode(',', OnlineApplication::MARITAL_STATUSES),
                "applicant-whatsapp" => "nullable|digits:10",
                "applicant-experience" => "nullable|string|max:255",
                "applicant-profile" => "required|mimes:jpg,png,jpeg|max:300",
                "applicant-aadhaar" => "required|mimes:pdf|max:300",
                "applicant-signature" => "required|mimes:jpg,png,jpeg|max:300",
                "applicant-Nationality" => "required",
                "online-applicant-district" => "required",
                "online-applicant-village" => "required",
                "online-applicant-post" => "required",
                "online-applicant-city" => "required",
                "online-applicant-zip" => "required",
                "online-applicant-state" => "required",
                "applicant-institute" => [
                    'required_without:applicant-CD',
                    function ($attribute, $value, $fail) use ($request) {
                        $department = $request->input('applicant-CD');
                        if ($department) {
                            $dept = \App\Models\CreateDepartment::where('academic_department_name', $department)->first();
                            // Departments awarded online (Fellowship) have no
                            // study centre, so the field is neither shown nor required.
                            if ($dept && $dept->requires_centre && empty($value)) {
                                $fail('Please select your institute.');
                            }
                        }
                    },
                ],
            ],
            [
                "applicant-name.required" => "Please enter your name.",
                "applicant-name.min" => "Please enter your full name.",
                "applicant-father-name.required" =>
                    "Please enter your father name.",
                "applicant-father-name.min" =>
                    "Please enter your father full name.",
                "applicant-mother-name.required" =>
                    "Please enter your mother name.",
                "applicant-mother-name.min" =>
                    "Please enter your mother full name.",
                "applicant-mobile-number.required" =>
                    "Please enter your mobile number.",
                "applicant-mobile-number.digits" =>
                    "Please enter your 10 digit mobile number.",
                "applicant-mobile-number.numeric" =>
                    "Mobile number should be numeric.",
                "applicant-email-id.required" => "Please enter your email id.",
                "applicant-email-id.email" =>
                    "Please enter your valid email id.",
                "applicant-Aadhaar.required" =>
                    "Please enter your Aadhaar number.",
                "applicant-Aadhaar.numeric" =>
                    "Aadhaar number should be numeric.",
                "applicant-Aadhaar.digits" =>
                    "Please enter valid aadhaar number.",
                "applicant-caste.required" => "Please select your caste.",
                "inlineRadioOptions.required" => "Please select your category.",
                "applicant-religion.required" => "Please select your religion.",
                "applicant-physicall.required" =>
                    "Please select your physical status.",
                "applicant-BG.required" => "Please select your Blood Group.",
                "applicant-CD.required" =>
                    "Please select your course department.",
                "applicant-Nationality.required" =>
                    "Please select your Nationality.",
                "online-applicant-district.required" =>
                    "Please enter your district.",
                "online-applicant-village.required" =>
                    "Please enter your village.",
                "online-applicant-city.required" => "Please enter your city.",
                "online-applicant-zip.required" =>
                    "Please enter your pin code.",
                "applicant-CHcourse.required" => "Please select your course.",
                "applicant-CSession.required" => "Please select your session.",
                "applicant-CHMonths.required" => "Please select your month.",
                "applicant-DOB.required" => "Please select your date of birth.",
                'applicant-CYear.required' => 'Please select your year.',
                "applicant-admission-type.required" => "Please choose Fresh, Lateral or On Demand admission.",
                "applicant-semester.required" => "Please choose the semester / year you are applying for.",
                "applicant-marital.required" => "Please select your marital status.",
                "applicant-whatsapp.digits" => "WhatsApp number must be 10 digits.",
                "applicant-profile.required" =>
                    "Please upload your profile picture.",
                "applicant-profile.mimes" =>
                    "Please upload only jpg, png, jpeg image.",
                "applicant-profile.max" =>
                    "Profile picture size should not be more than 300 KB.",
                "applicant-aadhaar.required" =>
                    "Please upload your aadhaar document.",
                "applicant-aadhaar.mimes" => "Please upload only pdf document.",
                "applicant-aadhaar.max" => "Aadhaar document size should not be more than 300 KB.",
                "applicant-signature.required" =>
                    "Please upload your signature.",
                "applicant-signature.mimes" =>
                    "Please upload only jpg, png, jpeg image.",
                "applicant-signature.max" =>
                    "Signature size should not be more than 300 KB.",
                "online-applicant-post.required" =>
                    "Please enter your post office.",
                "online-applicant-state.required" =>
                    "Please select your state.",
                "applicant-institute.required" =>
                    "Please select your institute.",
            ],
        );

        // Cross-section duplicate check: same Aadhaar + course + session + batch
        // must not already exist in ANY of the 3 student sections (new / old / 22-26)
        // or in another pending online application.
        $duplicate = $this->findDuplicateAadhaarAdmission(
            $getData["applicant-Aadhaar"],
            $getData["applicant-CHcourse"],
            $getData["applicant-CSession"],
            $getData["applicant-CHMonths"]
        );
        if ($duplicate) {
            return back()->withErrors([
                "applicant-Aadhaar" => "A student with this Aadhaar number has already taken admission in this course.",
            ])->withInput();
        }

        $matchData = [
            "online_applicant_applicstion_no" => $this->uniqueApplicationNo(),
            "online_applicant_name" => $getData["applicant-name"],
            "online_applicant_father_name" => $getData["applicant-father-name"],
            "online_applicant_mother_name" => $getData["applicant-mother-name"],
            "online_applicant_mobile_no" => $getData["applicant-mobile-number"],
            "online_applicant_email_id" => $getData["applicant-email-id"],
            "online_applicant_aadhaar" => $getData["applicant-Aadhaar"],
            "online_applicant_caste" => $getData["applicant-caste"],
            "online_applicant_gender" => $getData["inlineRadioOptions"],
            "online_applicant_religion" => $getData["applicant-religion"],
            "online_applicant_physical_status" =>
                $getData["applicant-physicall"],
            "online_applicant_bg" => $getData["applicant-BG"],
            "online_applicant_cd" => $getData["applicant-CD"],
            "online_applicant_nationality" => $getData["applicant-Nationality"],
            "online_applicant_district" =>
                $getData["online-applicant-district"],
            "online_applicant_village" => $getData["online-applicant-village"],
            "online_applicant_city" => $getData["online-applicant-city"],
            "online_applicant_zip" => $getData["online-applicant-zip"],
            "online_applicant_chcourse" => $getData["applicant-CHcourse"],
            "online_applicant_csession" => $getData["applicant-CSession"],
            'online_applicant_cyear' => $getData['applicant-CYear'],
            "online_applicant_chmonths" => $getData["applicant-CHMonths"],
            "online_applicant_dob" => $getData["applicant-DOB"],
            "online_applicant_post" => $getData["online-applicant-post"],
            "online_applicant_state" => $getData["online-applicant-state"],
            // Courses awarded online (Fellowship) have no study centre: the
            // hidden field still posts an empty string, so store NULL instead.
            "applicant_institute" =>
                filled($getData["applicant-institute"] ?? null)
                    ? $getData["applicant-institute"]
                    : null,
            "admission_type" => $getData["applicant-admission-type"],
            "semester_applied" => $getData["applicant-semester"],
            "marital_status" => $getData["applicant-marital"],
            "whatsapp_no" => $getData["applicant-whatsapp"] ?? null,
            "experience" => $getData["applicant-experience"] ?? null,
        ];

        if ($request->hasFile("applicant-profile")) {
            $matchData["online_applicant_profile"] = $request
                ->file("applicant-profile")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("applicant-aadhaar")) {
            $matchData["online_applicant_aadhaar_document"] = $request
                ->file("applicant-aadhaar")
                ->store("studentdetails", "public");
        }

        if ($request->hasFile("applicant-signature")) {
            $matchData["online_applicant_signature"] = $request
                ->file("applicant-signature")
                ->store("studentdetails", "public");
        }

        session()->forget("applicationo");
        $onlineApplication = OnlineApplication::create($matchData);
        \App\Support\ReferralService::fromOnlineForm($request->input('referral_code'), $onlineApplication);
        $application_no = $onlineApplication->online_applicant_applicstion_no;
        session()->put("applicationo", $application_no);

        return redirect()
            ->route("online-application-academic-details")
            ->with(
                "pdf_generated",
                "Your admission form PDF will be generated when you download it from the status check page.",
            );
    }

    /**
     * Validation for the printed form's qualification table: school, month and
     * year of passing and marks for each row, plus the optional professional /
     * other rows, experience certificate, reference and declaration.
     */
    private static function paperFormAcademicRules(array $required): array
    {
        $rules = [];
        $month = 'date_format:Y-m|before_or_equal:' . now()->format('Y-m');
        $marks = function (string $row) use (&$rules) {
            $rules[$row . '_marks_obtained'] = 'nullable|numeric|min:0|lte:' . $row . '_marks_total';
            $rules[$row . '_marks_total'] = 'nullable|numeric|gt:0|required_with:' . $row . '_marks_obtained';
        };
        foreach ($required as $row => $isRequired) {
            $req = $isRequired ? 'required' : 'nullable';
            $rules[$row . '_school'] = $req . '|string|max:255';
            $rules[$row . '_passing'] = $req . '|' . $month;
            $marks($row);
        }
        foreach (['professional', 'others'] as $row) {
            foreach (['_name', '_school', '_board_council'] as $suffix) {
                $rules[$row . $suffix] = 'nullable|string|max:255';
            }
            $rules[$row . '_passing'] = 'nullable|' . $month;
            $rules[$row . '_percentage'] = 'nullable|numeric|min:0|max:100';
            $marks($row);
        }
        $rules['professional-document'] = 'nullable|mimes:pdf|max:300';
        $rules['experience-document'] = 'nullable|mimes:pdf|max:300';
        $rules['reference-through'] = 'nullable|string|max:255';
        $rules['reference-contact'] = 'nullable|digits:10';
        $rules['declaration'] = 'accepted';

        return $rules;
    }

    public function OnlineapplyAcademicdetails()
    {
        $selectedCourseName = null;
        $selectedCourseEligibility = null;
        $paymentSubmitted = false;
        $applicationNo = session('applicationo');

        if (!$applicationNo) {
            return redirect()->route('online-application')->with('error', 'Please complete personal details first.');
        }

        if ($applicationNo) {
            $onlineApplication = OnlineApplication::where('online_applicant_applicstion_no', $applicationNo)->first();
            if ($onlineApplication) {
                $selectedCourseName = $onlineApplication->online_applicant_chcourse;
                $paymentSubmitted = !empty($onlineApplication->payment_mode);
                $course = CreateCourse::where('academic_course_name', $selectedCourseName)->first();
                if ($course) {
                    $selectedCourseEligibility = $course->choose_eligibility;
                }
            }
        }

        return view(
            "studentsupport.online-admission-academic-details",
            compact("selectedCourseName", "selectedCourseEligibility", "paymentSubmitted"),
        );
    }

    public function Onlineapplicationstatuscheck()
    {
        $allInstitute = AddInstitute::select("institute_name")
            ->orderBy("institute_name")
            ->get();
        $paymentSubmitted = false;
        $applicationNo = session('applicationo');
        if ($applicationNo) {
            $app = OnlineApplication::where('online_applicant_applicstion_no', $applicationNo)->first();
            if ($app) {
                $paymentSubmitted = !empty($app->payment_mode);
            }
        }
        return view("studentsupport.status-check", compact("allInstitute", "paymentSubmitted"));
    }

    public function onlineApplicationAcademicdetails(Request $request)
    {
        // Level of the selected last qualification (DB-driven, supports Level 5)
        $lastLevel = (int) (\App\Models\Eligibility::where('name', $request->input('last-qualification'))->value('qualification_level') ?? 0);
        $twelveRequired   = in_array($lastLevel, [2, 3, 5], true);
        $diplomaRequired  = $lastLevel >= 3;
        $masterRequired   = $lastLevel === 5;

        $request->validate(
            [
                "last-qualification" => "required",
                "class-tenth-board" => "required|string|max:255",
                "class-tenth-percentage" => "required|numeric|min:0|max:100",
                "class-tenth-document" => "required|mimes:pdf|max:300",
                "class-twelveth-board" => ($twelveRequired ? "required" : "nullable") . "|string|max:255",
                "class-twelveth-percentage" => ($twelveRequired ? "required" : "nullable") . "|numeric|min:0|max:100",
                "class-twelveth-document" => ($twelveRequired ? "required" : "nullable") . "|mimes:pdf|max:300",
                "diploma-board" => ($diplomaRequired ? "required" : "nullable") . "|string|max:255",
                "diploma-percentage" => ($diplomaRequired ? "required" : "nullable") . "|numeric|min:0|max:100",
                "diploma-document" => ($diplomaRequired ? "required" : "nullable") . "|mimes:pdf|max:300",
                "master-board" => ($masterRequired ? "required" : "nullable") . "|string|max:255",
                "master-percentage" => ($masterRequired ? "required" : "nullable") . "|numeric|min:0|max:100",
                "master-document" => ($masterRequired ? "required" : "nullable") . "|mimes:pdf|max:300",
            ] + self::paperFormAcademicRules([
                'class_tenth' => true,
                'class_twelveth' => $twelveRequired,
                'diploma' => $diplomaRequired,
                'master' => $masterRequired,
            ]),
            [
                "last-qualification.required" =>
                    "Please select your last qualification",
                "class-tenth-board.required" =>
                    "Please enter your 10th board / council / university",
                "class-tenth-percentage.required" =>
                    "Please enter your 10th percentage",
                "class-tenth-percentage.numeric" =>
                    "Percentage should be a number",
                "class-tenth-percentage.min" =>
                    "Percentage cannot be less than 0",
                "class-tenth-percentage.max" =>
                    "Percentage cannot be more than 100",
                "class-tenth-document.max" =>
                    "File size should not be greater than 300KB",
                "class-tenth-document.required" =>
                    "Please upload class 10th document",
                "class-twelveth-board.required" =>
                    "Please enter your 12th board / council / university",
                "class-twelveth-percentage.required" =>
                    "Please enter your 12th percentage",
                "class-twelveth-percentage.numeric" =>
                    "Percentage should be a number",
                "class-twelveth-percentage.min" =>
                    "Percentage cannot be less than 0",
                "class-twelveth-percentage.max" =>
                    "Percentage cannot be more than 100",
                "class-twelveth-document.required" =>
                    "Please upload class 12th document",
                "class-twelveth-document.max" =>
                    "File size should not be greater than 300KB for 12th document",
                "diploma-board.required" =>
                    "Please enter your diploma / graduate board / council / university",
                "diploma-percentage.required" =>
                    "Please enter your diploma / graduate percentage",
                "diploma-percentage.numeric" =>
                    "Percentage should be a number",
                "diploma-percentage.min" =>
                    "Percentage cannot be less than 0",
                "diploma-percentage.max" =>
                    "Percentage cannot be more than 100",
                "diploma-document.required" =>
                    "Please upload diploma / graduate document",
                "diploma-document.max" =>
                    "File size should not be greater than 300KB for diploma document",
                "master-board.required" =>
                    "Please enter your master board / council / university",
                "master-percentage.required" =>
                    "Please enter your master percentage",
                "master-percentage.numeric" =>
                    "Percentage should be a number",
                "master-percentage.min" =>
                    "Percentage cannot be less than 0",
                "master-percentage.max" =>
                    "Percentage cannot be more than 100",
                "master-document.required" =>
                    "Please upload master document",
                "master-document.max" =>
                    "File size should not be greater than 300KB for master document",
                "*.mimes" => "Please upload a PDF file.",
                "*_school.required" => "Please enter the name of the school / college.",
                "*_passing.required" => "Please enter the month and year of passing.",
                "*_passing.date_format" => "Please enter the month and year of passing.",
                "*_passing.before_or_equal" => "The year of passing cannot be in the future.",
                "*_marks_total.required_with" => "Please enter the total marks as well.",
                "*_marks_obtained.lte" => "Marks obtained cannot be more than the total marks.",
                "reference-contact.digits" => "Reference contact number must be 10 digits.",
                "declaration.accepted" => "Please accept the declaration to continue.",
            ],
        );

        $applicationNo = session("applicationo");

        if (!$applicationNo) {
            return back()->with(
                "error",
                "Please submit the personal details first!",
            );
        }

        $onlineApplication = OnlineApplication::where('online_applicant_applicstion_no', $applicationNo)->first();

        if (!$onlineApplication) {
            return back()->with("error", "Application not found.");
        }

        $course = \App\Models\CreateCourse::where('academic_course_name', $onlineApplication->online_applicant_chcourse)->first();

        if ($course && $course->choose_eligibility) {
            // DB-configured levels (incl. any Level 5 added via the admin panel)
            // override the legacy defaults below for the same eligibility name.
            $qualificationHierarchy = array_merge(
                [
                    '10th Pass Or Equivalent' => 1,
                    '12th Any Stream' => 2,
                    '12th (Science)' => 2,
                    'MBBS / MD / DM / MS / MCh / DNB / BAMS / BUMS / BHMS / BNYS' => 3,
                    'All medical graduates and professionals' => 3,
                ],
                \App\Models\Eligibility::pluck('qualification_level', 'name')->toArray()
            );

            $studentQualification = $request->input('last-qualification');
            $requiredEligibility = $course->choose_eligibility;

            $studentLevel = $qualificationHierarchy[$studentQualification] ?? 0;
            $requiredLevel = $qualificationHierarchy[$requiredEligibility] ?? 0;

            if ($studentLevel < $requiredLevel) {
                return back()
                    ->with('error', "Your qualification ($studentQualification) does not meet the minimum eligibility requirement ($requiredEligibility) for this course.")
                    ->withInput();
            }
        }

        $matchData = [
            "application_no" => $applicationNo,
            "last_qualification" => $request->input("last-qualification"),
            "class_tenth_board_council" => $request->input("class-tenth-board"),
            "class_tenth_percentage" => $request->input("class-tenth-percentage"),
            "class_twelveth_board_council" => $request->input("class-twelveth-board"),
            "class_twelveth_percentage" => $request->input("class-twelveth-percentage"),
            "diploma_board_council" => $request->input("diploma-board"),
            "diploma_percentage" => $request->input("diploma-percentage"),
            "master_board_council" => $request->input("master-board"),
            "master_percentage" => $request->input("master-percentage"),
        ];
        foreach (['class_tenth', 'class_twelveth', 'diploma', 'master', 'professional', 'others'] as $row) {
            $matchData[$row . '_school'] = $request->input($row . '_school');
            $matchData[$row . '_passing'] = $request->input($row . '_passing');
            $got = $request->input($row . '_marks_obtained');
            $total = $request->input($row . '_marks_total');
            $matchData[$row . '_marks'] = ($got !== null && $got !== '' && $total) ? ($got + 0) . ' / ' . ($total + 0) : null;
        }
        foreach (['professional', 'others'] as $row) {
            $matchData[$row . '_name'] = $request->input($row . '_name');
            $matchData[$row . '_board_council'] = $request->input($row . '_board_council');
            $matchData[$row . '_percentage'] = $request->input($row . '_percentage');
        }

        if ($request->hasFile("class-tenth-document")) {
            $matchData["class_tenth"] = $request
                ->file("class-tenth-document")
                ->store("studentdetails", "public");
        }
        if ($request->hasFile("class-twelveth-document")) {
            $matchData["class_twelveth"] = $request
                ->file("class-twelveth-document")
                ->store("studentdetails", "public");
        }
        if ($request->hasFile("diploma-document")) {
            $matchData["diploma"] = $request
                ->file("diploma-document")
                ->store("studentdetails", "public");
        }
        if ($request->hasFile("master-document")) {
            $matchData["master"] = $request
                ->file("master-document")
                ->store("studentdetails", "public");
        }
        if ($request->hasFile("professional-document")) {
            $matchData["professional_document"] = $request->file("professional-document")->store("studentdetails", "public");
        }
        if ($request->hasFile("experience-document")) {
            $matchData["experience_document"] = $request->file("experience-document")->store("studentdetails", "public");
        }

        $result = AdmissionAcademicDetails::updateOrCreate(['application_no' => $applicationNo], $matchData);

        $onlineApplication->update([
            'reference_through' => $request->input('reference-through'),
            'reference_contact' => $request->input('reference-contact'),
            'declaration_accepted_at' => now(),
        ]);

        return redirect()
            ->route('online-payment-page')
            ->with(
                'success',
                'Academic details saved successfully! Now please complete the payment.',
            );
    }

    // ─── ONLINE PAYMENT ──────────────────────────────────────────

    public function OnlinePaymentPage()
    {
        $applicationNo = session('applicationo');
        $application = null;
        $bankDetails = \App\Models\BankDetail::first();
        $courseDetails = null;
        $paymentDone = false;

        if (!$applicationNo) {
            return redirect()->route('online-application')->with('error', 'Please complete personal details first.');
        }

        if ($applicationNo) {
            $application = OnlineApplication::where('online_applicant_applicstion_no', $applicationNo)->first();
            if ($application) {
                $courseDetails = \App\Models\CreateCourse::where('academic_course_name', $application->online_applicant_chcourse)->first();
                // Department full-payment flag: when ticked, the applicant pays the
                // FULL course fee now (no admission+registration-only first deposit,
                // no post-approval payment).
                $departmentFullPayment = false;
                if ($courseDetails && $courseDetails->department) {
                    $dept = \App\Models\CreateDepartment::where('academic_department_name', $courseDetails->department)->first();
                    $departmentFullPayment = $dept ? (bool) $dept->full_payment : false;
                }
                // Check if payment already submitted
                if ($application->payment_status === 'submitted' || !empty($application->payment_mode)) {
                    $paymentDone = true;
                }
            }
        }

        return view('studentsupport.online-admission-payment', compact('application', 'bankDetails', 'courseDetails', 'paymentDone', 'departmentFullPayment'));
    }

    public function SubmitOnlinePayment(Request $request)
    {
        $request->validate([
            'application_no' => 'required',
            'payment_mode' => 'required|in:qr,bank_transfer',
            'payment_transaction_id' => 'required_if:payment_mode,bank_transfer|nullable|string|max:100',
            'payment_document' => 'required|mimes:png,jpg,jpeg,pdf|max:2048',
            'payment_date' => 'required|date|before_or_equal:today|after_or_equal:' . now()->subMonths(3)->toDateString(),
            'payment_bank' => 'nullable|string|max:255',
        ], [
            'payment_date.required' => 'Please enter the date of payment.',
            'payment_date.before_or_equal' => 'Payment date cannot be in the future.',
            'payment_date.after_or_equal' => 'Payment date looks too old. Please check it.',
            'payment_mode.required' => 'Please select a payment option.',
            'payment_mode.in' => 'Invalid payment mode.',
            'payment_transaction_id.required_if' => 'Please enter Transaction ID / UTR Number.',
            'payment_transaction_id.max' => 'Transaction ID / UTR Number should not exceed 100 characters.',
            'payment_document.required' => 'Please upload payment screenshot/receipt.',
            'payment_document.mimes' => 'File must be PNG, JPG, JPEG, or PDF.',
            'payment_document.max' => 'File size must not exceed 2 MB.',
        ]);

        // Only the application started in this browser can be paid for here.
        if ((string) $request->application_no !== (string) session('applicationo')) {
            return response()->json(['status' => 'error', 'message' => 'Your session has expired. Please start the application again.'], 419);
        }

        $application = OnlineApplication::where('online_applicant_applicstion_no', $request->application_no)->first();

        if (!$application) {
            return back()->with('error', 'Application not found.');
        }

        // Re-validate with the transaction id unique rule ignoring this application itself,
        // so resubmitting/correcting payment for the same application is allowed.
        $request->validate([
            'payment_transaction_id' => [
                'required_if:payment_mode,bank_transfer', 'nullable', 'string', 'max:100',
                Rule::unique('online_applications', 'payment_transaction_id')
                    ->whereNot('status', 'reject')
                    ->ignore($application->id),
            ],
        ], [
            'payment_transaction_id.unique' => 'This Transaction ID / UTR Number has already been used. Please enter a valid one.',
            'payment_transaction_id.max' => 'Transaction ID / UTR Number should not exceed 100 characters.',
        ]);

        $data = [
            'payment_status' => 'submitted',
            'payment_mode' => $request->payment_mode,
            'payment_transaction_id' => $request->payment_transaction_id,
            'payment_date' => $request->payment_date,
            'payment_bank' => $request->payment_bank,
            'payment_amount' => self::amountDue($application),
        ];

        if ($request->hasFile('payment_document')) {
            // Delete old payment document if exists
            if ($application->payment_document) {
                Storage::disk('public')->delete($application->payment_document);
            }
            $data['payment_document'] = $request->file('payment_document')->store('studentdetails', 'public');
        }

        $application->update($data);

        // Clear session after payment so next visitor starts fresh
        session()->forget('applicationo');

        // The application is complete once the payment step is done: tell the office and the student.
        \App\Support\FormNotifier::submitted('online admission application', [
            'Application no.' => $application->online_applicant_applicstion_no,
            'Name' => $application->online_applicant_name,
            'Course' => $application->online_applicant_chcourse,
            'Department' => $application->online_applicant_cd,
            'Session' => $application->online_applicant_csession,
            'Mobile' => $application->online_applicant_mobile_no,
            'Email' => $application->online_applicant_email_id,
            'Payment' => $request->payment_mode . ($request->payment_transaction_id ? ' / ' . $request->payment_transaction_id : ''),
        ], $application->online_applicant_email_id, $application->online_applicant_name, $application->online_applicant_applicstion_no);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment details submitted successfully! Please wait for admin approval.',
            'application_no' => $application->online_applicant_applicstion_no,
        ]);
    }

    /** What the applicant pays now: the full fee for full-payment departments, else admission + registration. */
    public static function amountDue(OnlineApplication $application): ?float
    {
        $course = CreateCourse::where('academic_course_name', $application->online_applicant_chcourse)->first();
        if (!$course) {
            return null;
        }
        $dept = \App\Models\CreateDepartment::where('academic_department_name', $course->department)->first();
        if ($dept && $dept->full_payment) {
            return (float) $course->academic_total_fees;
        }

        return (float) $course->academic_admission_fees + (float) $course->academic_registration_fees;
    }

    public function generateAdmissionPDF($application)
    {
        $logoPath = public_path("assets/images/logo.png");
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
        $headerPath = public_path("assets/images/admission-form-header.png");
        $headerBase64 = file_exists($headerPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($headerPath)) : null;

        $photoBase64 = null;
        if ($application->online_applicant_profile) {
            $photoFullPath = Storage::disk('public')->path($application->online_applicant_profile);
            if (file_exists($photoFullPath)) {
                $ext = pathinfo($photoFullPath, PATHINFO_EXTENSION);
                $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : $ext;
                $photoBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($photoFullPath));
            }
        }

        $signatureBase64 = null;
        if ($application->online_applicant_signature) {
            $sigFullPath = Storage::disk('public')->path($application->online_applicant_signature);
            if (file_exists($sigFullPath)) {
                $ext = pathinfo($sigFullPath, PATHINFO_EXTENSION);
                $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : $ext;
                $signatureBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($sigFullPath));
            }
        }

        $academicDetails = \App\Models\AdmissionAcademicDetails::where('application_no', $application->online_applicant_applicstion_no)->first();

        $courseDetails = null;
        if ($application->online_applicant_chcourse) {
            $courseDetails = CreateCourse::where('academic_course_name', $application->online_applicant_chcourse)->first();
        }

        $data = [
            "application" => $application,
            "logoBase64" => $logoBase64,
            "headerBase64" => $headerBase64,
            "centreCode" => optional($application->institute)->institute_code,
            "amountDue" => $application->payment_amount ?? self::amountDue($application),
            "photoBase64" => $photoBase64,
            "signatureBase64" => $signatureBase64,
            "academicDetails" => $academicDetails,
            "courseDetails" => $courseDetails,
            "currentDate" => date('d-m-Y'),
        ];

        $pdf = Pdf::loadView("studentsupport.admission-form-pdf", $data);
        $pdf->setPaper("A4", "portrait");
        $pdf->setOption("isFontSubsettingEnabled", true);

        // Random suffix: the public storage folder must not serve a form (with
        // Aadhaar number) to anyone who guesses an application number.
        $path = "studentdetails/pdfs/admission-form-" . $application->online_applicant_applicstion_no . "-" . \Illuminate\Support\Str::random(24) . ".pdf";

        Storage::disk("public")->put($path, $pdf->output());
        if ($application->admission_pdf && $application->admission_pdf !== $path) {
            Storage::disk("public")->delete($application->admission_pdf);
        }

        $application->update(["admission_pdf" => $path]);

        return $path;
    }

    public function downloadAdmissionPDF($applicationNo)
    {
        $application = OnlineApplication::where(
            "online_applicant_applicstion_no",
            $applicationNo,
        )->first();

        $allowed = \Illuminate\Support\Facades\Auth::guard('admin')->check()
            || in_array((string) $applicationNo, (array) session('admission_pdf_allowed', []), true)
            || (string) session('applicationo') === (string) $applicationNo;

        if (!$application || !$allowed) {
            return redirect()->route('online-application-status-check')->with(
                "error",
                "Please check your application status first (application number, date of birth and institute), then download the form.",
            );
        }

        // Always rebuild so the form shows the latest details and status.
        $this->generateAdmissionPDF($application);
        $application->refresh();

        $pdfPath = Storage::disk('public')->path($application->admission_pdf);

        if (!file_exists($pdfPath)) {
            return back()->with(
                "error",
                "Unable to generate PDF. Please try again.",
            );
        }

        return response()->download(
            $pdfPath,
            "admission-form-" . $applicationNo . ".pdf",
        );
    }

    public function AdmissionStatusCheck(Request $request)
    {
        $request->validate(
            [
                "student-application-no" => "required|digits:10|integer",
                "student-dob" => "required|date",
                // Optional: courses awarded online (Fellowship) have no study
                // centre, so the application number + date of birth identify
                // the application on their own.
                "applicant-institute" => "nullable|string",
            ],
            [
                "student-application-no.required" =>
                    "Please enter your application number",
                "student-application-no.digits" =>
                    "Application number should be 10 digits",
                "student-application-no.integer" =>
                    "Application number should be integer",
                "student-dob.required" => "Please enter your date of birth",
                "student-dob.date" => "Invalid date of birth",
            ],
        );

        $query = OnlineApplication::where(
            "online_applicant_applicstion_no",
            $request["student-application-no"],
        )->where("online_applicant_dob", $request["student-dob"]);

        // When a centre is given it only narrows the search. The column holds
        // the centre name (AddInstitute::onlineApplications() joins on
        // applicant_institute = institute_name), so an unknown name simply
        // matches nothing rather than widening the search.
        if (filled($request["applicant-institute"])) {
            $query->where(
                "applicant_institute",
                $request["applicant-institute"],
            );
        }

        $statusdata = $query->first();

        if (!$statusdata) {
            return back()->with(
                "error",
                "No application found with the provided details.",
            );
        }

        $allowed = (array) session('admission_pdf_allowed', []);
        $allowed[] = (string) $statusdata->online_applicant_applicstion_no;
        session(['admission_pdf_allowed' => array_values(array_unique(array_slice($allowed, -5)))]);
        session()->flash('checked_application_no', $statusdata->online_applicant_applicstion_no);

        if ($statusdata->status === "reject") {
            return back()
                ->with("rejected", "Application rejected.")
                ->with("dueto", $statusdata->rejected_reason);
        }

        if ($statusdata->status === "approved") {
            return back()->with(
                "approved",
                "Congratulations! Your application is approved.",
            );
        }

        // An application that never reached the academic-details step is stranded:
        // that step reads session("applicationo"), so closing the browser used to
        // end the application for good. Offer the way back in.
        $academicDone = AdmissionAcademicDetails::where(
            "application_no",
            $statusdata->online_applicant_applicstion_no,
        )->exists();

        return back()
            ->with("pending", $academicDone
                ? "Your application is pending."
                : "Your application is not complete yet - the academic details are still missing.")
            ->with("can_resume", !$academicDone);
    }

    /**
     * Resume an incomplete application at the academic-details step. Only
     * reachable straight after a successful status check, which already matched
     * the application number against the date of birth, so this adds no new way
     * in; it just restores the session that step relies on.
     */
    public function ResumeApplication()
    {
        $applicationNo = session("checked_application_no");
        if (!$applicationNo) {
            return redirect()
                ->route("online-application-status-check")
                ->with("error", "Please check your application status first.");
        }

        $application = OnlineApplication::where(
            "online_applicant_applicstion_no",
            $applicationNo,
        )->first();

        if (!$application || in_array(strtolower((string) $application->status), ["approved", "reject", "rejected", "expired"], true)) {
            return redirect()
                ->route("online-application-status-check")
                ->with("error", "This application can no longer be continued. Please contact the office.");
        }

        session(["applicationo" => $applicationNo]);

        return redirect()->route("online-application-academic-details");
    }
}
