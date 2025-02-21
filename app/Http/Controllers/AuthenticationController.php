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
            ]
        );

        $credentials = [
            'adminemail' => $reqDetails['admin-email'],
            'adminpassword' => $reqDetails['admin-password'],
        ];

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admindashboard')->with('success', 'Admin login successfully!');
        }
        return back()->withErrors(['Invalid admin credentials'])->withInput();
    }

    public function EmployeeCheck() {}

    public function CenterCheck() {}

    public function StudentCheck() {}

    public function MemberCheck() {}
}
