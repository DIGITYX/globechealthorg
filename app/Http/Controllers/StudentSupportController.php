<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentSupportController extends Controller
{
    public function StudentIdCard()
    {
        return view('studentsupport.idCard');
    }
}
