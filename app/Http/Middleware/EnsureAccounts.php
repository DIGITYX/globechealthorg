<?php

namespace App\Http\Middleware;

use App\Http\Controllers\ErpFeeController;
use Closure;
use Illuminate\Http\Request;

/** ERP fee pages: the admin or an active Accounts staff member. */
class EnsureAccounts
{
    public function handle(Request $request, Closure $next)
    {
        if (!ErpFeeController::actor()) {
            return redirect()->route('Employeelogin')->with('failed', 'Please sign in as Accounts staff (or as admin).');
        }

        return $next($request);
    }
}
