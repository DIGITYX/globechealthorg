<?php

namespace App\Http\Middleware;

use App\Http\Controllers\OnlineClassController;
use Closure;
use Illuminate\Http\Request;

/** Online Class staff pages: the admin, an Academic Admin or a Teacher. */
class EnsureClassStaff
{
    public function handle(Request $request, Closure $next)
    {
        if (!OnlineClassController::actor()) {
            return redirect()->route('Employeelogin')->with('failed', 'Please sign in as a Teacher, an Academic Admin or the admin.');
        }

        return $next($request);
    }
}
