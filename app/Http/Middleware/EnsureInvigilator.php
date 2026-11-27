<?php

namespace App\Http\Middleware;

use App\Support\ExamActor;
use Closure;
use Illuminate\Http\Request;

/** Live invigilation pages: the admin, an Exam Controller or an Invigilator. */
class EnsureInvigilator
{
    public function handle(Request $request, Closure $next)
    {
        if (!ExamActor::invigilator()) {
            return redirect()->route('Employeelogin')->with('failed', 'Please sign in as an Invigilator, an Exam Controller or the admin.');
        }

        return $next($request);
    }
}
