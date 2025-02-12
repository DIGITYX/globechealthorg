<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class loginPannelController extends Controller
{
    public function index()
    {
        $title = 'admin';
        return view('login-view', compact('title'));
    }
}
