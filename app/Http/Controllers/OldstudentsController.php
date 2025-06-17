<?php

namespace App\Http\Controllers;

use App\Models\OldStudents;
use Illuminate\Http\Request;

class OldstudentsController extends Controller
{
    public function index()
    {
        $oldStudents = OldStudents::all();
        return view('admindashboard.dashboard', compact('oldStudents'));
    }
}
