<?php

namespace App\Http\Controllers;

use App\Support\PanelSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Admin (Security & audit log menu): the signed-in panel sessions of every admin,
 * centre and staff member (with sign-out), the people using an authenticator app
 * (with "turn off" for a lost phone), and one-time help codes for a sign-in whose
 * emailed code does not arrive.
 */
class SecurityAuditController extends Controller
{

    /** Signed-in devices, authenticator apps, and one-time help codes. (The event log itself is the dashboard's Audit Log menu.) */
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['sessions', 'apps', 'help'], true) ? $request->query('tab') : 'sessions';

        return view('panel.audit-log', [
            'tab' => $tab,
            'stats' => [
                'failed24' => DB::table('audit_logs')->where('action', 'like', '%.failed')->where('created_at', '>=', now()->subDay())->count(),
                'sessions' => PanelSecurity::ready() ? DB::table('panel_sessions')->whereNull('revoked_at')->where('last_seen_at', '>', now()->subDays(30))->count() : 0,
                'apps' => PanelSecurity::ready() ? DB::table('panel_two_factor')->whereNotNull('confirmed_at')->count() : 0,
            ],
            'sessions' => PanelSecurity::ready() ? DB::table('panel_sessions')->whereNull('revoked_at')->where('last_seen_at', '>', now()->subDays(30))->orderByDesc('last_seen_at')->limit(200)->get() : collect(),
            'apps' => PanelSecurity::ready() ? DB::table('panel_two_factor')->whereNotNull('confirmed_at')->orderBy('guard')->get() : collect(),
            'people' => $this->people(),
            'mySession' => PanelSecurity::ready() ? PanelSecurity::currentId('admin') : null,
            // With TWO_FACTOR_EMAIL off nobody is sent a code, so a help code is
            // only ever for someone whose authenticator phone is gone. The page
            // said "email code not arriving", which names a path that is shut.
            'emailCodes' => \App\Http\Controllers\TwoFactorController::emailCodes(),
        ]);
    }

    /** One-time help code for someone whose emailed code does not arrive. The admin tells it to them by phone. */
    public function helpCode(Request $request)
    {
        $data = $request->validate(['guard' => 'required|in:admin,center,staff', 'email' => 'required|email|max:190']);
        [$table, $col, $name] = self::ACCOUNTS[$data['guard']];
        $user = DB::table($table)->where($col, trim($data['email']))->first();
        if (!$user) {
            return redirect()->route('admin-audit-log', ['tab' => 'help'])->withInput()->with('failed', 'No ' . PanelSecurity::PANEL[$data['guard']] . ' account has that email address.');
        }
        $code = PanelSecurity::makeHelpCode($data['guard'], $user->id);
        $this->audit('admin.security.help_code_made', ['guard' => $data['guard'], 'user_id' => $user->id]);

        return redirect()->route('admin-audit-log', ['tab' => 'help'])->with('help_code', [
            'code' => $code, 'who' => (string) ($user->{$name} ?? $data['email']), 'email' => $data['email'], 'panel' => PanelSecurity::PANEL[$data['guard']],
            'until' => now('Asia/Kolkata')->addMinutes(PanelSecurity::helpMinutes())->format('h:i A'),
        ]);
    }

    /** guard => [table, email column, name column] */
    public const ACCOUNTS = ['admin' => ['admins_credentials', 'adminemail', 'adminemail'], 'center' => ['add_institute', 'institute_email', 'institute_name'], 'staff' => ['staff_members', 'email', 'name']];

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
