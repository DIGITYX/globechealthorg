<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{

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
        $reqDetails = $request->validate(
            [
                'admin-email' => 'required|email',
                'admin-password' => 'required|min:6'
            ],
            [
                'admin-email.required' => 'Email address is required!',
                'admin-email.email' => 'Your email address must be a valid email address.',
                'admin-password.required' => 'Password is required!',
                'admin-password.min' => 'Password must be 6 characters long!',
            ]
        );

        $credentials = [
            'adminemail' => $reqDetails['admin-email'],
            'password' => $reqDetails['admin-password'],
        ];

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admindashboard')->with('adminLoginSuccess', 'Admin login successfully!');
        }
        return back()->with('failed', 'Invalid credentials!')->withInput();
    }

    public function EmployeeCheck(Request $request)
    {
        $reqDetails = $request->validate(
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
    }

    public function CenterCheck(Request $request)
    {
        $reqDetails = $request->validate(
            [
                'center-email' => 'required|email',
                'center-password' => 'required|min:6'
            ],
            [
                'center-email.required' => 'Registered email address is required!',
                'center-email.email' => 'Your email address must be a valid email address.',
                'center-password.required' => 'Registered password is required!',
                'center-password.min' => 'Password must be 6 characters long!',
            ]
        );

        $credentials = [
            'institute_email' => $reqDetails['center-email'],
            'password' => $reqDetails['center-password'],
        ];

         if (Auth::guard('center')->attempt($credentials)) {
            return redirect()->route('center-dashboard')->with('CenterLoginSuccess', 'Institute login successfully!');
        }
        return back()->with('failed', 'Invalid credentials!')->withInput();
    }

    public function StudentCheck(Request $request)
    {
        $reqDetails = $request->validate(
            [
                'student-email' => 'required|email',
                'student-password' => 'required|min:6'
            ],
            [
                'student-email.required' => 'Registered email address is required!',
                'student-email.email' => 'Your email address must be a valid email address.',
                'student-password.required' => 'Registered password is required!',
                'student-password.min' => 'Password must be 6 characters long!',
            ]
        );
    }

    public function MemberCheck(Request $request)
    {
        $reqDetails = $request->validate(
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
    }
}
