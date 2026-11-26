<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Signed-in, active staff member; optionally one of the given roles:
 * ->middleware(EnsureStaff::class . ':exam_controller,examiner')
 */
class EnsureStaff
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $staff = Auth::guard('staff')->user();

        if (!$staff || !$staff->is_active) {
            if ($staff) {
                Auth::guard('staff')->logout();
            }
            return $request->expectsJson()
                ? response()->json(['message' => 'Please sign in.'], 401)
                : redirect()->route('Employeelogin')->with('failed', 'Please sign in to continue.');
        }

        if ($roles && !in_array($staff->role, $roles, true)) {
            abort(403, 'Your role does not have access to this page.');
        }

        return $next($request);
    }
}
