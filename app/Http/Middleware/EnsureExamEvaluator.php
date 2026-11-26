<?php

namespace App\Http\Middleware;

use App\Support\ExamActor;
use Closure;
use Illuminate\Http\Request;

/** Written-answer evaluation: the admin, an Exam Controller or an Examiner. */
class EnsureExamEvaluator
{
    public function handle(Request $request, Closure $next)
    {
        if (!ExamActor::evaluator()) {
            return redirect()->route('Employeelogin')->with('failed', 'Please sign in as an Examiner, an Exam Controller or the admin.');
        }

        return $next($request);
    }
}
