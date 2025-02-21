<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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



    public function AdminCheck()
    {
        
    }

    public function EmployeeCheck()
    {
        
    }

    public function CenterCheck()
    {
        
    }

    public function StudentCheck()
    {
        
    }

    public function MemberCheck()
    {
        
    }
}
