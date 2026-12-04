<?php

namespace App\Http\Middleware;

use App\Support\PanelSecurity;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

/**
 * Admin, study-centre and staff panels: a browser whose session was signed
 * out from the Security page ("sign out everywhere") is signed out here on
 * its next request.
 */
class TrackPanelSessions
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->hasSession() || !PanelSecurity::ready()) {
            return $next($request);
        }

        foreach (PanelSecurity::GUARDS as $guard) {
            try {
                $id = Auth::guard($guard)->id();
                if ($id === null || PanelSecurity::stillValid($guard, (string) $id)) {
                    continue;
                }
            } catch (Throwable $e) {
                report($e);
                continue;
            }

            session()->forget(PanelSecurity::sessionKey($guard));
            Auth::guard($guard)->logout();
            $request->session()->regenerateToken();
            $msg = 'You were signed out because this session was ended from the Security page.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 401);
            }

            return redirect()->route(PanelSecurity::LOGIN[$guard])->with('failed', $msg);
        }

        return $next($request);
    }
}
