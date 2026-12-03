<?php

use App\Http\Controllers\Api\V1\StudentApiController;
use App\Http\Middleware\AuthenticateStudentApi;
use Illuminate\Support\Facades\Route;

/*
| Student API v1 for the mobile app (prefix /api, no session or cookies).
| Sign in with POST /api/v1/auth/login, then send "Authorization: Bearer <token>".
*/
Route::prefix('v1')->controller(StudentApiController::class)->group(function () {
    Route::post('auth/login', 'login')->middleware('throttle:10,1');

    Route::middleware(AuthenticateStudentApi::class)->group(function () {
        Route::post('auth/logout', 'logout');
        Route::get('me', 'me');
        Route::get('notifications', 'notifications');
    });

    // Same rule as the website: these need an active student portal.
    Route::middleware('throttle:120,1')->group(function () {
        Route::middleware(AuthenticateStudentApi::class . ':portal,lms')->group(function () {
            Route::get('learn', 'learn');
            Route::get('learn/{id}', 'learnCourse')->whereNumber('id');
            Route::get('learn/{id}/lessons/{lessonId}', 'lesson')->whereNumber(['id', 'lessonId']);
            Route::get('learn/{id}/lessons/{lessonId}/pdf', 'lessonPdf')->whereNumber(['id', 'lessonId']);
            Route::post('learn/{id}/lessons/{lessonId}/complete', 'complete')->whereNumber(['id', 'lessonId']);
        });
        Route::middleware(AuthenticateStudentApi::class . ':portal,classes')->group(function () {
            Route::get('classes', 'classes');
            Route::post('classes/{id}/join', 'joinClass')->whereNumber('id')->middleware('throttle:30,1');
        });
        Route::get('fees', 'fees')->middleware(AuthenticateStudentApi::class . ':erp');
    });
});
