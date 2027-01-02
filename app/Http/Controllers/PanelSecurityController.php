<?php

namespace App\Http\Controllers;

use App\Support\PanelSecurity;
use App\Support\Totp;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "Security" page for a signed-in admin, study centre or staff member:
 * authenticator-app 2-step login, signed-in devices, recent sign-ins.
 */
class PanelSecurityController extends Controller
{
    private const SETUP_KEY = 'panel_totp_setup';
    private const BACK = ['admin' => 'admindashboard', 'center' => 'center-dashboard', 'staff' => 'staff-dashboard'];

    public function index()
    {
        $a = $this->actor();
        $totp = PanelSecurity::totp($a['guard'], $a['id']);
        $setup = session(self::SETUP_KEY);
        if ($setup && ($setup['guard'] !== $a['guard'] || $setup['id'] !== $a['id'])) {
            $setup = null;
        }
        $qr = null;
        if ($setup && !$totp) {
            $uri = Totp::uri($setup['secret'], (string) (PanelSecurity::emailOf($a['guard'], $a['user']) ?: PanelSecurity::nameOf($a['guard'], $a['user'])), $this->issuer());
            $qr = (new QRCode(new QROptions(['outputInterface' => QRGdImagePNG::class, 'outputBase64' => true, 'scale' => 5])))->render($uri);
        }

        $signIns = Schema::hasTable('audit_logs') && is_numeric($a['id'])
            ? DB::table('audit_logs')->where('user_type', $a['guard'])->where('user_id', (int) $a['id'])
                ->where('action', 'like', $a['guard'] . '.login.%')->where('action', '!=', $a['guard'] . '.login.otp_sent')
                ->orderByDesc('id')->limit(15)->get(['action', 'ip_address', 'user_agent', 'created_at'])
            : collect();

        return view('panel.security', [
            'guard' => $a['guard'], 'panel' => PanelSecurity::PANEL[$a['guard']],
            'twoStepOn' => TwoFactorController::enabled($a['guard']),
            // Whether a code is emailed at all (TWO_FACTOR_EMAIL). With it off and
            // no authenticator app, the password IS the whole sign-in, and the page
            // must say so rather than promise a code nobody is sent.
            'emailCodes' => TwoFactorController::emailCodes(),
            'totp' => $totp, 'recoveryLeft' => $totp ? PanelSecurity::recoveryLeft($totp) : 0,
            'setup' => $setup && !$totp ? Totp::pretty($setup['secret']) : null, 'qr' => $qr,
            'sessions' => PanelSecurity::active($a['guard'], $a['id']), 'currentId' => PanelSecurity::currentId($a['guard']),
            'signIns' => $signIns, 'newCodes' => session('panel_recovery_codes'),
            'back' => route(self::BACK[$a['guard']]),
        ]);
    }

    public function startApp()
    {
        $a = $this->actor();
        abort_unless(TwoFactorController::enabled($a['guard']), 403, 'Two-step login is not switched on for this panel.');
        if (PanelSecurity::totp($a['guard'], $a['id'])) {
            return back()->with('failed', 'The authenticator app is already turned on.');
        }
        session([self::SETUP_KEY => ['guard' => $a['guard'], 'id' => $a['id'], 'secret' => Totp::secret()]]);

        return redirect()->route('panel-security')->withFragment('app');
    }

    public function confirmApp(Request $request)
    {
        $a = $this->actor();
        $setup = session(self::SETUP_KEY);
        if (!$setup || $setup['guard'] !== $a['guard'] || $setup['id'] !== $a['id']) {
            return redirect()->route('panel-security')->with('failed', 'Please start the setup again.');
        }
        $request->validate(['code' => 'required|digits:6'], ['code.digits' => 'Enter the 6-digit code that the app shows.']);
        if (Totp::verify($setup['secret'], (string) $request->input('code')) === null) {
            return redirect()->route('panel-security')->withFragment('app')->with('failed', 'That code is not right. Check that the phone\'s clock is set automatically and try the newest code.');
        }

        $codes = PanelSecurity::enableTotp($a['guard'], $a['id'], $setup['secret']);
        session()->forget(self::SETUP_KEY);
        PanelSecurity::audit($a['guard'], $a['id'], PanelSecurity::emailOf($a['guard'], $a['user']), $a['guard'] . '.security.app_enabled');

        return redirect()->route('panel-security')->withFragment('app')->with('panel_recovery_codes', $codes)
            ->with('success', 'Authenticator app turned on. From now on you sign in with the code from the app.');
    }

    public function cancelSetup()
    {
        session()->forget(self::SETUP_KEY);

        return redirect()->route('panel-security');
    }

    public function disableApp(Request $request)
    {
        $a = $this->actor();
        $request->validate(['code' => 'required|string|max:20']);
        if (!PanelSecurity::checkCode($a['guard'], $a['id'], (string) $request->input('code'))) {
            return redirect()->route('panel-security')->withFragment('app')->with('failed', 'That code is not right, so the app was not turned off.');
        }
        PanelSecurity::disableTotp($a['guard'], $a['id']);
        PanelSecurity::audit($a['guard'], $a['id'], PanelSecurity::emailOf($a['guard'], $a['user']), $a['guard'] . '.security.app_disabled');

        return redirect()->route('panel-security')->with('success', 'Authenticator app turned off. Sign-in now uses the emailed code again.');
    }

    public function recoveryCodes(Request $request)
    {
        $a = $this->actor();
        $request->validate(['code' => 'required|string|max:20']);
        if (!PanelSecurity::checkCode($a['guard'], $a['id'], (string) $request->input('code'))) {
            return redirect()->route('panel-security')->withFragment('app')->with('failed', 'That code is not right.');
        }
        $codes = PanelSecurity::regenerateRecovery($a['guard'], $a['id']);
        PanelSecurity::audit($a['guard'], $a['id'], PanelSecurity::emailOf($a['guard'], $a['user']), $a['guard'] . '.security.recovery_regenerated');

        return redirect()->route('panel-security')->withFragment('app')->with('panel_recovery_codes', $codes)->with('success', 'New recovery codes made. The old ones no longer work.');
    }

    public function endSession(int $id)
    {
        $a = $this->actor();
        $n = PanelSecurity::revoke($a['guard'], $a['id'], onlyId: $id);
        if ($n) {
            PanelSecurity::audit($a['guard'], $a['id'], PanelSecurity::emailOf($a['guard'], $a['user']), $a['guard'] . '.security.session_ended', ['session' => $id]);
        }

        return redirect()->route('panel-security')->withFragment('devices')->with('success', $n ? 'That device has been signed out.' : 'That session had already ended.');
    }

    public function endOthers()
    {
        $a = $this->actor();
        $n = PanelSecurity::revoke($a['guard'], $a['id'], keepId: PanelSecurity::currentId($a['guard']));
        PanelSecurity::audit($a['guard'], $a['id'], PanelSecurity::emailOf($a['guard'], $a['user']), $a['guard'] . '.security.sessions_ended', ['count' => $n]);

        return redirect()->route('panel-security')->withFragment('devices')->with('success', $n ? "Signed out $n other device(s). This browser stays signed in." : 'No other device was signed in.');
    }

    private function actor(): array
    {
        $a = PanelSecurity::actor();
        abort_unless($a && PanelSecurity::ready(), 403, 'Please sign in to your panel first, then open Security from the dashboard.');

        return $a;
    }

    private function issuer(): string
    {
        $name = (string) (brand_tenant()?->short_name ?: brand_tenant()?->name ?: config('organization.short', 'GAHSC'));

        return trim(str_replace(':', ' ', $name)) ?: 'GAHSC';
    }
}
