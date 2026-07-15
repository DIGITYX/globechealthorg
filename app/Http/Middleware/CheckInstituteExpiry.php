<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckInstituteExpiry
{
    /**
     * Handle an incoming request.
     * If the institute is expired, block access for non-renewal/wallet routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $institute = Auth::guard('center')->user();

        if ($institute && $institute->institute_end_date) {
            try {
                $endDate = $institute->institute_end_date;
                if (is_string($endDate)) {
                    $endDate = \Carbon\Carbon::parse($endDate);
                } elseif ($endDate instanceof \DateTime) {
                    $endDate = \Carbon\Carbon::instance($endDate);
                }

                if (\Carbon\Carbon::today()->greaterThan($endDate)) {
                    // Institute is expired
                    if ($request->expectsJson()) {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Your institute account has expired. Please renew your account to continue using this feature. Only Renewal and Wallet are available.',
                        ], 403);
                    }

                    return redirect()->route('center-dashboard')
                        ->with('expired_warning', 'Your institute account has expired. Only Renewal and Wallet features are available. Please submit a renewal request.');
                }
            } catch (\Exception $e) {
                // If date parsing fails, allow the request to proceed
            }
        }

        return $next($request);
    }
}
