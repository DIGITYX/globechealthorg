<?php

namespace App\Http\Middleware;

use App\Support\ExamActor;
use Closure;
use Illuminate\Http\Request;

/** Exam management pages: the admin or an active Exam Controller (staff login). */
class EnsureExamManager
{
    public function handle(Request $request, Closure $next)
    {
        if (!ExamActor::current()) {
            return redirect()->route('Employeelogin')->with('failed', 'Please sign in as an Exam Controller (or as admin) to manage exams.');
        }

        return $next($request);
    }
}
