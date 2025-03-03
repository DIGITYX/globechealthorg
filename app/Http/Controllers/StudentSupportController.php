<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentSupportController extends Controller
{
    public function StudentPortal()
    {
        return view('aboutus.studentportal');
    }
}
