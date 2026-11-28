<?php

namespace App\Http\Middleware;

use App\Http\Controllers\ErpHrController;
use Closure;
use Illuminate\Http\Request;

/** HR and payroll pages: the admin, an HR or an Accounts staff member. */
class EnsureHr
{
    public function handle(Request $request, Closure $next)
    {
        if (!ErpHrController::actor()) {
            return redirect()->route('Employeelogin')->with('failed', 'Please sign in as HR or Accounts staff (or as admin).');
        }

        return $next($request);
    }
}
