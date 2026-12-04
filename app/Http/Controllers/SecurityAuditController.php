<?php

namespace App\Http\Controllers;

use App\Support\PanelSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Admin: audit log viewer with filters and CSV download, plus the signed-in
 * panel sessions of every admin, centre and staff member (with sign-out) and
 * the list of people using an authenticator app (with "turn off" for a lost phone).
 */
class SecurityAuditController extends Controller
{
    private const RESULTS = ['success' => '%.success', 'failed' => '%.failed', 'security' => '%.security.%', 'new_device' => '%.new_device', 'logout' => '%.logout'];

    public function index(Request $request)
    {
        $f = $this->filters($request);
        $q = $this->query($f);

        if ($request->query('export') === 'csv') {
            return $this->csv($q);
        }

        $people = $this->people();

        return view('panel.audit-log', [
            'f' => $f,
            'logs' => $q->paginate(50)->withQueryString(),
            'types' => DB::table('audit_logs')->distinct()->orderBy('user_type')->pluck('user_type'),
            'actions' => DB::table('audit_logs')->distinct()->orderBy('action')->pluck('action'),
            'stats' => [
                'today' => DB::table('audit_logs')->where('created_at', '>=', now('Asia/Kolkata')->startOfDay()->utc())->count(),
                'failed24' => DB::table('audit_logs')->where('action', 'like', '%.failed')->where('created_at', '>=', now()->subDay())->count(),
                'sessions' => PanelSecurity::ready() ? DB::table('panel_sessions')->whereNull('revoked_at')->where('last_seen_at', '>', now()->subDays(30))->count() : 0,
                'apps' => PanelSecurity::ready() ? DB::table('panel_two_factor')->whereNotNull('confirmed_at')->count() : 0,
            ],
            'sessions' => PanelSecurity::ready() ? DB::table('panel_sessions')->whereNull('revoked_at')->where('last_seen_at', '>', now()->subDays(30))->orderByDesc('last_seen_at')->limit(200)->get() : collect(),
            'apps' => PanelSecurity::ready() ? DB::table('panel_two_factor')->whereNotNull('confirmed_at')->orderBy('guard')->get() : collect(),
            'people' => $people,
            'mySession' => PanelSecurity::ready() ? PanelSecurity::currentId('admin') : null,
            'topIps' => DB::table('audit_logs')->where('action', 'like', '%.failed')->where('created_at', '>=', now()->subDays(7))
                ->groupBy('ip_address')->selectRaw('ip_address, COUNT(*) as n')->orderByDesc('n')->limit(5)->get(),
        ]);
    }

    public function endSession(int $id)
    {
        abort_unless(PanelSecurity::ready(), 404);
        $row = DB::table('panel_sessions')->where('id', $id)->first();
        abort_unless($row, 404);
        $n = PanelSecurity::revoke($row->guard, $row->user_id, onlyId: $id, reason: 'signed_out_by_admin');
        $this->audit('admin.security.session_ended_for_user', ['guard' => $row->guard, 'user_id' => $row->user_id, 'session' => $id]);

        return redirect()->route('admin-audit-log', ['tab' => 'sessions'])->with('success', $n ? 'That session has been signed out.' : 'That session had already ended.');
    }

    public function endUser(string $guard, string $userId)
    {
        abort_unless(PanelSecurity::ready() && in_array($guard, PanelSecurity::GUARDS, true), 404);
        $keep = $guard === 'admin' && $userId === (string) Auth::guard('admin')->id() ? PanelSecurity::currentId('admin') : null;
        $n = PanelSecurity::revoke($guard, $userId, keepId: $keep, reason: 'signed_out_by_admin');
        $this->audit('admin.security.user_signed_out_everywhere', ['guard' => $guard, 'user_id' => $userId, 'count' => $n]);

        return redirect()->route('admin-audit-log', ['tab' => 'sessions'])->with('success', "Signed out $n session(s).");
    }

    public function appOff(string $guard, string $userId)
    {
        abort_unless(PanelSecurity::ready() && in_array($guard, PanelSecurity::GUARDS, true), 404);
        PanelSecurity::disableTotp($guard, $userId);
        $this->audit('admin.security.app_disabled_for_user', ['guard' => $guard, 'user_id' => $userId]);

        return redirect()->route('admin-audit-log', ['tab' => 'apps'])->with('success', 'Authenticator app turned off for that account. They will get an emailed code at the next sign-in.');
    }

    private function filters(Request $request): array
    {
        $date = fn ($v) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? (string) $v : null;

        return [
            'q' => trim((string) $request->query('q', '')),
            'type' => (string) $request->query('type', ''),
            'action' => (string) $request->query('action', ''),
            'result' => array_key_exists((string) $request->query('result'), self::RESULTS) ? (string) $request->query('result') : '',
            'from' => $date($request->query('from')),
            'to' => $date($request->query('to')),
            'tab' => in_array($request->query('tab'), ['log', 'sessions', 'apps'], true) ? $request->query('tab') : 'log',
        ];
    }

    private function query(array $f)
    {
        $q = DB::table('audit_logs')->orderByDesc('id');
        if ($f['q'] !== '') {
            $like = '%' . addcslashes($f['q'], '%_') . '%';
            $q->where(fn ($w) => $w->where('email', 'like', $like)->orWhere('ip_address', 'like', $like)->orWhere('action', 'like', $like)->orWhere('user_agent', 'like', $like));
        }
        if ($f['type'] !== '') {
            $q->where('user_type', $f['type']);
        }
        if ($f['action'] !== '') {
            $q->where('action', $f['action']);
        }
        if ($f['result'] !== '') {
            $q->where('action', 'like', self::RESULTS[$f['result']]);
        }
        if ($f['from']) {
            $q->where('created_at', '>=', Carbon::parse($f['from'], 'Asia/Kolkata')->startOfDay()->utc());
        }
        if ($f['to']) {
            $q->where('created_at', '<=', Carbon::parse($f['to'], 'Asia/Kolkata')->endOfDay()->utc());
        }

        return $q;
    }

    private function csv($q)
    {
        $this->audit('admin.audit_log.exported');
        $name = 'audit-log-' . now('Asia/Kolkata')->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($q) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Time (IST)', 'Panel', 'User ID', 'Email', 'Action', 'IP address', 'Device', 'Details']);
            $q->limit(50000)->chunk(1000, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    $cells = [Carbon::parse($r->created_at, 'UTC')->tz('Asia/Kolkata')->format('Y-m-d H:i:s'), $r->user_type, $r->user_id, $r->email, $r->action, $r->ip_address,
                        \App\Support\StudentDevice::label((string) $r->user_agent), (string) $r->meta];
                    // Stop spreadsheet formulas in cells.
                    fputcsv($out, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v, $cells));
                }
            });
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Names for "guard|user_id", for the sessions and apps lists. */
    private function people(): array
    {
        if (!PanelSecurity::ready()) {
            return [];
        }
        $ids = DB::table('panel_sessions')->whereNull('revoked_at')->where('last_seen_at', '>', now()->subDays(30))->select('guard', 'user_id')
            ->union(DB::table('panel_two_factor')->select('guard', 'user_id'))->get()->groupBy('guard')->map(fn ($g) => $g->pluck('user_id')->all());
        $out = [];
        $map = ['admin' => ['admins_credentials', 'adminemail'], 'center' => ['add_institute', 'institute_name'], 'staff' => ['staff_members', 'name']];
        foreach ($ids as $guard => $list) {
            if (!isset($map[$guard])) {
                continue;
            }
            [$table, $col] = $map[$guard];
            foreach (DB::table($table)->whereIn('id', $list)->get(['id', $col . ' as n']) as $r) {
                $out[$guard . '|' . $r->id] = $r->n;
            }
        }

        return $out;
    }

    private function audit(string $action, array $meta = []): void
    {
        $admin = Auth::guard('admin')->user();
        PanelSecurity::audit('admin', $admin?->getAuthIdentifier(), $admin->adminemail ?? null, $action, $meta);
    }
}
