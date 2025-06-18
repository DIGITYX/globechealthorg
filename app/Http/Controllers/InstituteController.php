<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use App\Models\CreateDepartment;
use Illuminate\Http\Request;

class InstituteController extends Controller
{
    public function index()
    {
        $instituteDocuments = AddInstitute::first();
        $allDepartments = CreateDepartment::all();
        return view('institute.dashboard', compact('instituteDocuments', 'allDepartments'));
    }
}
