<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function adminLogs(Request $request)
    {
        $query = AuditLog::where('user_type', 'admin');

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->orderByDesc('created_at')->paginate(10);

        if ($request->ajax()) {
            return view('admindashboard.audit-log-admin', compact('logs'))->render();
        }

        return view('admindashboard.audit-log-admin', compact('logs'));
    }

    public function centerLogs(Request $request)
    {
        $query = AuditLog::where('user_type', 'center');

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->orderByDesc('created_at')->paginate(10);

        if ($request->ajax()) {
            return view('admindashboard.audit-log-center', compact('logs'))->render();
        }

        return view('admindashboard.audit-log-center', compact('logs'));
    }
}
