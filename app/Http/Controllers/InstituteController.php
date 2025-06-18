<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use Illuminate\Http\Request;

class InstituteController extends Controller
{
    public function index()
    {
        $instituteDocuments = AddInstitute::first();
        return view('institute.dashboard', compact('instituteDocuments'));
    }
}
