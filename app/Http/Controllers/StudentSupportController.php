<?php

namespace App\Http\Controllers;

use App\Models\StudentPersonalDetails;
use Illuminate\Http\Request;

class StudentSupportController extends Controller
{
    public function StudentIdCard($id)
    {
        $StudentDetails = StudentPersonalDetails::find($id)->select('applicant_first_name', 'applicant_last_name', 'applicant_blood_grp', 'applicant_address', 'applicant_course_department', 'created_at')->get();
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
}
