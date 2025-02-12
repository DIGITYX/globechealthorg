<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class loginController extends Controller
{
    public function index()
    {
        $title = 'login';
        return view('login', compact('title'));
    }

    public function register(Request $request)
    {
        // Create a validator instance
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);


        if ($validator->passes()) {

            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            } else {
                return redirect()->route('loginid')->with('error','Either Email or Password incorrect');
            }
        } else {
            return redirect()->route('loginid')->withInput()->withErrors($validator);
        }
    }
}
