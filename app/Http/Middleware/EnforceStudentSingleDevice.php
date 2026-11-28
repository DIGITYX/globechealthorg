<?php

namespace App\Http\Middleware;

use App\Support\StudentDevice;
use Closure;
use Illuminate\Http\Request;

/**
 * Single device sign-in: when the same student signs in on another device,
 * this browser is signed out of the student account on its next request.
 */
class EnforceStudentSingleDevice
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->hasSession() || !session('student_login') || !session('student_type') || !session('student_enrollment')) {
            return $next($request);
        }
        if (StudentDevice::allowed((string) session('student_type'), (string) session('student_enrollment'), session('student_device_token'))) {
            return $next($request);
        }

        session()->forget(['student_login', 'student_enrollment', 'student_type', 'student_name', 'student_device_token', 'student_return']);
        $msg = 'You were signed out because your student account was signed in on another device. Only one device can be signed in at a time.';
        if ($request->expectsJson()) {
            return response()->json(['message' => $msg], 401);
        }

        return redirect()->route('Studentlogin')->with('failed', $msg);
    }
}
