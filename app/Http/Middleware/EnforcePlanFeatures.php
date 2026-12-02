<?php

namespace App\Http\Middleware;

use App\Support\Tenancy\PlanLimits;
use Closure;
use Illuminate\Http\Request;

/** Pages of a feature the institute's plan does not include show a short notice. */
class EnforcePlanFeatures
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = \App\Support\Tenancy\TenantManager::current();
        if ($tenant && !$tenant->is_primary && !$tenant->isOpen() && \Illuminate\Support\Facades\Auth::guard('admin')->check()
            && !$request->is('admin/plan', 'admin/plan/*', 'admin-logout')) {
            return redirect()->route('admin-plan');
        }
        $feature = PlanLimits::featureForPath($request);
        if ($feature && !PlanLimits::hasFeature($feature)) {
            $label = \App\Models\Platform\Plan::FEATURES[$feature] ?? $feature;
            if ($request->expectsJson()) {
                return response()->json(['status' => 403, 'message' => $label . ' is not part of this institute\'s plan.'], 403);
            }

            return response()->view('platform.feature-off', ['label' => $label], 403);
        }

        return $next($request);
    }
}
