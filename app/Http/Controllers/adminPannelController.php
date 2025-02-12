<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class adminPannelController extends Controller
{
    public function index()
    {
        $title = 'dashboard';
        return view('admin-pannel', compact('title'));
    }
}
