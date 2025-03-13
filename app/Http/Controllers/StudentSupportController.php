<?php

namespace App\Http\Controllers;

use App\Models\StudentPersonalDetails;
use Illuminate\Http\Request;

class StudentSupportController extends Controller
{
    public function StudentIdCard($id)
    {
        $StudentDetails = StudentPersonalDetails::find($id);
        return view('studentsupport.idCard', compact('StudentDetails'));
    }
    public function StudentMarksheet()
    {
        return view('studentsupport.marksheet');
    }
    public function StudentCertificate()
    {
        return view('studentsupport.student-certificate');
    }

    public function Onlineapply()
    {
        return view('studentsupport.student-portal');
    }

    public function onlineApplication(Request $request)
    {

    }
}
