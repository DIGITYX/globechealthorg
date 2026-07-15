<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function adminLogs()
    {
        $logs = AuditLog::where('user_type', 'admin')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admindashboard.audit-log-admin', compact('logs'));
    }

    public function centerLogs()
    {
        $logs = AuditLog::where('user_type', 'center')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admindashboard.audit-log-center', compact('logs'));
    }
}
