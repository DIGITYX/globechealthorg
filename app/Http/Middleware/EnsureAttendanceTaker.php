<?php

namespace App\Http\Middleware;

use App\Http\Controllers\AttendanceController;
use Closure;
use Illuminate\Http\Request;

/** Attendance register: teachers, Academic Admins, the admin, or a study centre. */
class EnsureAttendanceTaker
{
    public function handle(Request $request, Closure $next)
    {
        if (!AttendanceController::actor()) {
            return redirect()->route('Employeelogin')->with('failed', 'Please sign in as a Teacher, an Academic Admin, the admin or a study centre.');
        }

        return $next($request);
    }
}
