<?php

namespace App\Http\Middleware;

use App\Support\Tenancy\TenantManager;
use Closure;
use Illuminate\Http\Request;

/**
 * Runs before the session starts: picks the institute from the web address
 * and switches database, name, uploads and cookies to it. The super-admin
 * panel (/platform) works without an institute on central addresses.
 */
class IdentifyTenant
{
    public const RENEW_PATHS = ['admin-login', 'admin-verify', 'login-verify', 'login-verify/*', 'admin-dashboard', 'admin-logout', 'admin/plan', 'admin/plan/*'];

    public function handle(Request $request, Closure $next)
    {
        if (!TenantManager::enabled()) {
            return $next($request);
        }
        $host = $request->getHost();
        $tenant = TenantManager::findByHost($host);
        $platformPath = $request->is('platform', 'platform/*');

        if (!$tenant) {
            if ($platformPath || TenantManager::isCentral($host)) {
                return $next($request);
            }
            abort(404, 'No institute is set up at this address.');
        }

        TenantManager::activate($tenant);
        // A closed institute's admin can still sign in and renew (EnforcePlanFeatures keeps them on "My plan").
        if (!$platformPath && !$tenant->isOpen() && !$request->is(...self::RENEW_PATHS)) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'This institute is not available right now.', 'code' => 'institute_closed'], 503);
            }
            return response()->view('platform.closed', ['tenant' => $tenant, 'reason' => $tenant->closedReason()], 503);
        }

        return $next($request);
    }
}
