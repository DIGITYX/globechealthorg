<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\AuditLog;
use App\Rules\ValidTurnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{

    private function auditLog(string $action, ?string $email = null, ?int $userId = null, string $userType = 'admin', array $meta = []): void
    {
        if (!config('security.audit_log.enabled')) {
            return;
        }

        AuditLog::create([
            'user_type'  => $userType,
            'user_id'    => $userId,
            'email'      => $email,
            'action'     => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'meta'       => $meta,
            'created_at' => now(),
        ]);
    }

    public function Adminlogin()
    {
        return view('login.admin-login');
    }

    public function Employeelogin()
    {
        return view('login.employee-login');
    }

    public function Centerlogin()
    {
        return view('login.center-login');
    }

    public function Studentlogin()
    {
        return view('login.student-login');
    }

    public function Memberlogin()
    {
        return view('login.member-login');
    }



    public function AdminCheck(Request $request)
    {
        $rules = [
            'admin-email' => 'required|email',
            'admin-password' => 'required|min:6',
        ];

        if (config('security.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new ValidTurnstile];
        }

        $reqDetails = $request->validate(
            $rules,
            [
                'admin-email.required' => 'Email address is required!',
                'admin-email.email' => 'Your email address must be a valid email address.',
                'admin-password.required' => 'Password is required!',
                'admin-password.min' => 'Password must be 6 characters long!',
                'cf-turnstile-response.required' => 'Please complete the security verification.',
            ]
        );

        $credentials = [
            'adminemail' => $reqDetails['admin-email'],
            'password' => $reqDetails['admin-password'],
        ];

        if (Auth::guard('admin')->attempt($credentials)) {
            session(['login_time' => now()]);
            $this->auditLog('admin.login.success', $reqDetails['admin-email'], Auth::guard('admin')->id(), 'admin', [
                'guard'      => 'admin',
                'session_id' => session()->getId(),
            ]);
            return redirect()->route('admindashboard')->with('adminLoginSuccess', 'Admin login successfully!');
        }

        $this->auditLog('admin.login.failed', $reqDetails['admin-email'], null, 'admin', [
            'attempted_email' => $reqDetails['admin-email'],
            'reason'          => 'invalid_credentials',
        ]);
        return back()->with('failed', 'Invalid credentials!')->withInput();
    }

    public function EmployeeCheck(Request $request)
    {
        $request->validate(
            [
                'employee-email' => 'required|email',
                'employee-password' => 'required|min:6'
            ],
            [
                'employee-email.required' => 'Registered email address is required!',
                'employee-email.email' => 'Your email address must be a valid email address.',
                'employee-password.required' => 'Registered password is required!',
                'employee-password.min' => 'Password must be 6 characters long!',
            ]
        );

        return back()->with('failed', 'Employee login is not available yet.');
    }

    public function CenterCheck(Request $request)
    {
        $rules = [
            'center-email' => 'required|email',
            'center-password' => 'required|min:8',
        ];

        if (config('security.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new ValidTurnstile];
        }

        $reqDetails = $request->validate(
            $rules,
            [
                'center-email.required' => 'Registered email address is required!',
                'center-email.email' => 'Your email address must be a valid email address.',
                'center-password.required' => 'Registered password is required!',
                'center-password.min' => 'Password must be 8 characters long!',
                'cf-turnstile-response.required' => 'Please complete the security verification.',
            ]
        );

        $credentials = [
            'institute_email' => $reqDetails['center-email'],
            'password' => $reqDetails['center-password'],
        ];

         if (Auth::guard('center')->attempt($credentials)) {
            $user = Auth::guard('center')->user();
            if (($user->institute_status ?? 'active') !== 'active') {
                Auth::guard('center')->logout();
                $this->auditLog('center.login.failed', $reqDetails['center-email'], null, 'center', [
                    'attempted_email' => $reqDetails['center-email'],
                    'reason'          => 'inactive_account',
                ]);
                return back()->with('failed', 'Your institute account is inactive. Contact admin.')->withInput();
            }
            session(['login_time' => now()]);
            $this->auditLog('center.login.success', $reqDetails['center-email'], $user->id, 'center', [
                'guard'      => 'center',
                'session_id' => session()->getId(),
            ]);
            return redirect()->route('center-dashboard')->with('success', 'Institute login successfully!');
        }

        $this->auditLog('center.login.failed', $reqDetails['center-email'], null, 'center', [
            'attempted_email' => $reqDetails['center-email'],
            'reason'          => 'invalid_credentials',
        ]);
        return back()->with('failed', 'Invalid credentials!')->withInput();
    }

    public function StudentCheck(Request $request)
    {
        $rules = [
            'student-enrollment' => 'required|string',
            'student-email' => 'required|email',
            'student-dob' => 'required|date',
            'student-mobile' => 'required|digits:10',
        ];

        if (config('security.turnstile.enabled')) {
            $rules['cf-turnstile-response'] = ['required', new ValidTurnstile];
        }

        $validated = $request->validate(
            $rules,
            [
                'student-enrollment.required' => 'Enrollment number is required!',
                'student-email.required' => 'Email address is required!',
                'student-email.email' => 'Please enter a valid email address.',
                'student-dob.required' => 'Date of birth is required!',
                'student-dob.date' => 'Please enter a valid date of birth.',
                'student-mobile.required' => 'Mobile number is required!',
                'student-mobile.digits' => 'Mobile number must be 10 digits.',
                'cf-turnstile-response.required' => 'Please complete the security verification.',
            ]
        );

        $enrollment = $validated['student-enrollment'];
        $email = $validated['student-email'];
        $dob = $validated['student-dob'];
        $mobile = $validated['student-mobile'];

        // Try to find student in all three tables
        $student = \App\Models\StudentPersonalDetails::where('applicant_enrollment_no', $enrollment)
            ->where('applicant_email_id', $email)
            ->where('applicant_dob', $dob)
            ->where('applicant_mobile_no', $mobile)
            ->first();

        $studentType = 'admin';
        if (!$student) {
            $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollment)
                ->where('applicant_email_id', $email)
                ->where('applicant_dob', $dob)
                ->where('applicant_mobile_no', $mobile)
                ->first();
            $studentType = 'institute';
        }
        if (!$student) {
            $student = \App\Models\OnlineApplication::where('online_applicant_enrollment_no', $enrollment)
                ->where('online_applicant_email_id', $email)
                ->where('online_applicant_dob', $dob)
                ->where('online_applicant_mobile_no', $mobile)
                ->first();
            $studentType = 'online';
        }

        if (!$student) {
            return back()->with('failed', 'No student found with the provided details.')->withInput();
        }

        // Store student in session
        session()->put('student_login', true);
        session()->put('student_enrollment', $enrollment);
        session()->put('student_type', $studentType);
        session()->put('student_name', ($student->applicant_first_name ?? $student->online_applicant_name ?? '') . ' ' . ($student->applicant_last_name ?? ''));

        return redirect()->route('student-portal')->with('success', 'Student login successful!');
    }

    public function MemberCheck(Request $request)
    {
        $request->validate(
            [
                'member-email' => 'required|email',
                'member-password' => 'required|min:6'
            ],
            [
                'member-email.required' => 'Registered email address is required!',
                'member-email.email' => 'Your email address must be a valid email address.',
                'member-password.required' => 'Registered password is required!',
                'member-password.min' => 'Password must be 6 characters long!',
            ]
        );

        return back()->with('failed', 'Member login is not available yet.');
    }
}
