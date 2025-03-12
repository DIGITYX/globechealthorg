<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentSupportController extends Controller
{
    public function StudentIdCard()
    {
        return view('studentsupport.idCard');
    }
    public function StudentMarksheet()
    {
        return view('studentsupport.marksheet');
    }
    public function StudentCertificate()
    {
        return view('studentsupport.student-certificate');
    }
}
