<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;


Route::resource('/', HomeController::class)->only([
    'index', 'store'
]);

Route::fallback(function(){
    return view('error.notfound');
});


