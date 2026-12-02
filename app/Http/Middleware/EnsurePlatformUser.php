<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Super-admin pages need a platform login. */
class EnsurePlatformUser
{
    public function handle(Request $request, Closure $next)
    {
        if (!config('tenancy.enabled')) {
            abort(404);
        }
        if (!Auth::guard('platform')->check()) {
            return redirect()->guest(route('platform-login'));
        }

        return $next($request);
    }
}
