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
    Route::get('login-pannel', 'Loginpanel')->name('Loginpanel');
});


Route::fallback(function () {
    return view('error.notfound');
});
