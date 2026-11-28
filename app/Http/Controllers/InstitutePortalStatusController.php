<?php

namespace App\Http\Controllers;

use App\Support\PortalAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Centre panel: which of the centre's students have a closed (or soon closing) student portal. */
class InstitutePortalStatusController extends Controller
{
    public function index(Request $request)
    {
        $institute = Auth::guard('center')->user();
        abort_unless($institute, 403);
        $all = PortalAccess::bulk((string) $institute->institute_name)->sortBy([['active', 'asc'], ['days_left', 'asc']])->values();
        $counts = [
            'all' => $all->count(),
            'closed' => $all->where('active', false)->count(),
            'soon' => $all->filter(fn ($s) => $s['active'] && $s['days_left'] !== null && $s['days_left'] <= 30)->count(),
            'pending' => $all->where('pending', true)->count(),
        ];
        $show = in_array($request->query('show'), ['all', 'closed', 'soon', 'pending', 'open'], true) ? $request->query('show') : 'closed';
        $q = trim((string) $request->query('q', ''));
        $rows = $all->filter(fn ($s) => match ($show) {
            'closed' => !$s['active'],
            'soon' => $s['active'] && $s['days_left'] !== null && $s['days_left'] <= 30,
            'pending' => $s['pending'],
            'open' => $s['active'],
            default => true,
        })->when($q !== '', fn ($c) => $c->filter(fn ($s) => stripos($s['enrollment_no'] . ' ' . $s['name'] . ' ' . $s['course'], $q) !== false))->values();

        if ($request->query('export') === 'csv') {
            $name = 'portal-status-' . $show . '-' . now('Asia/Kolkata')->format('Ymd') . '.csv';

            return response()->streamDownload(function () use ($rows) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['Enrollment no', 'Name', 'Course', 'Admission', 'Portal open until', 'Status', 'Days left', 'Request waiting']);
                foreach ($rows as $s) {
                    fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v, [
                        $s['enrollment_no'], $s['name'], $s['course'], $s['admission']?->format('d-m-Y'), $s['until']?->format('d-m-Y'),
                        $s['active'] ? 'Open' : 'Closed', $s['days_left'], $s['pending'] ? 'Yes' : 'No',
                    ]));
                }
                fclose($out);
            }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        $page = max(1, (int) $request->query('page', 1));
        $per = 50;

        return view('institute.portal-status', [
            'institute' => $institute, 'counts' => $counts, 'show' => $show, 'q' => $q, 'total' => $rows->count(),
            'rows' => $rows->slice(($page - 1) * $per, $per), 'page' => $page, 'pages' => max(1, (int) ceil($rows->count() / $per)),
            'fee' => (float) config('portal.activation_fee'),
        ]);
    }
}
