<?php

namespace App\Http\Middleware;

use App\Http\Controllers\ErpCrmController;
use Closure;
use Illuminate\Http\Request;

/** Admission enquiry (CRM) pages: the admin or an active Admission Counsellor. */
class EnsureCrm
{
    public function handle(Request $request, Closure $next)
    {
        if (!ErpCrmController::actor()) {
            return redirect()->route('Employeelogin')->with('failed', 'Please sign in as an Admission Counsellor (or as admin).');
        }

        return $next($request);
    }
}
