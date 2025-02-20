<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthenticationController extends Controller
{

    public function Loginpanel()
    {
        return view('login.login-pannel');
    }

    public function Adminlogin()
    {
        return view('admin-login');
    }
}
