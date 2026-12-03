<?php

namespace App\Http\Middleware;

use App\Support\ApiToken;
use App\Support\PortalAccess;
use App\Support\Tenancy\PlanLimits;
use Closure;
use Illuminate\Http\Request;

/**
 * Student API: a valid bearer token is required. Options (route middleware
 * parameters): "portal" = the student portal must be active (same rule as the
 * website); any other word = a plan feature the institute must have (lms, erp, classes).
 * The student is put on the request as attribute "student" [source, enrollment_no, name, token_id].
 */
class AuthenticateStudentApi
{
    private const MESSAGES = [
        'missing' => 'Please sign in.',
        'invalid' => 'Please sign in again.',
        'expired' => 'Your sign-in has expired. Please sign in again.',
        'revoked' => 'You were signed out. Please sign in again.',
        'other_device' => 'You were signed out because your student account was signed in on another device. Only one device can be signed in at a time.',
    ];

    public function handle(Request $request, Closure $next, string ...$options)
    {
        [$row, $reason] = ApiToken::resolve($request->bearerToken());
        if (!$row) {
            return response()->json(['message' => self::MESSAGES[$reason], 'code' => $reason], 401);
        }
        $request->attributes->set('student', [
            'source' => $row->student_source, 'enrollment_no' => $row->enrollment_no, 'name' => (string) $row->name, 'token_id' => $row->id,
        ]);

        foreach ($options as $opt) {
            if ($opt === 'portal') {
                if (!PortalAccess::status($row->student_source, $row->enrollment_no)['active']) {
                    return response()->json(['message' => 'Your student portal is not active. Please pay the portal activation fee.', 'code' => 'portal_inactive'], 403);
                }
            } elseif (!PlanLimits::hasFeature($opt)) {
                $label = \App\Models\Platform\Plan::FEATURES[$opt] ?? $opt;
                return response()->json(['message' => $label . ' is not part of this institute\'s plan.', 'code' => 'feature_off'], 403);
            }
        }

        return $next($request);
    }
}
