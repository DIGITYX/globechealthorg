<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;


Route::resource('/', HomeController::class)->only(['index', 'store']);

Route::controller(AdminController::class)->group(function () {
    Route::get('dashboard', 'index')->name('admindashboard');
});

Route::controller(AuthenticationController::class)->group(function () {
    Route::get('admin-login', 'Adminlogin')->name('Adminlogin');
    Route::get('employee-login', 'Employeelogin')->name('Employeelogin');
    Route::get('center-login', 'Centerlogin')->name('Centerlogin');
    Route::get('student-login', 'Studentlogin')->name('Studentlogin');
    Route::get('member-login', 'Memberlogin')->name('Memberlogin');

    Route::post('admin-verify', 'AdminCheck')->name('admin-login-form');
    Route::post('employee-verify', 'EmployeeCheck')->name('employee-login-form');
});


Route::fallback(function () {
    return view('error.notfound');
});
