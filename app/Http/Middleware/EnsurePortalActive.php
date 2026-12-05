<?php

namespace App\Http\Middleware;

use App\Support\PortalAccess;
use Closure;
use Illuminate\Http\Request;

/**
 * Student pages need an active portal (first year free, then the yearly
 * activation). A signed-in student whose portal is closed is sent to the
 * activation page. An online exam already in progress is never cut off.
 */
class EnsurePortalActive
{
    public function handle(Request $request, Closure $next)
    {
        $source = (string) session('student_type');
        $enrollment = (string) session('student_enrollment');
        if (!session('student_login') || $source === '' || $enrollment === '' || $request->is('online-exam/attempt/*')) {
            return $next($request);
        }
        if (PortalAccess::status($source, $enrollment)['active']) {
            return $next($request);
        }
        // The dashboard itself opens (locked): it shows the activation page inside it.
        if ($request->routeIs('student-portal') && $request->isMethod('GET')) {
            $request->attributes->set('portal_locked', true);

            return $next($request);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Your student portal is not active. Please pay the portal activation fee.'], 403);
        }

        return redirect()->route('portal-activation');
    }
}
