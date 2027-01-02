<?php

namespace App\Http\Controllers;

use App\Support\AppSecrets;
use App\Support\CouncilAi;
use App\Support\GoogleReviews;
use App\Support\PanelSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Admin: keys for outside services (Google reviews, Razorpay, Cloudflare Turnstile), saved encrypted. */
class IntegrationsController extends Controller
{
    public function index()
    {
        return view('panel.integrations', [
            'google' => ['key' => AppSecrets::hint('google_places_key') ?? ((string) config('services.google_places.key') !== '' ? '(set in .env)' : null),
                'place' => GoogleReviews::configuredPlaceId()],
            'test' => session('google_test'),
            'rzp' => ['id' => \App\Support\Razorpay::keyId(), 'secret' => AppSecrets::hint('razorpay_key_secret'), 'webhook' => AppSecrets::hint('razorpay_webhook_secret'),
                'test' => \App\Support\Razorpay::testMode(), 'url' => route('rzp-webhook'), 'result' => session('rzp_test')],
            'ts' => ['site' => \App\Support\Turnstile::siteKey(), 'own' => \App\Support\Turnstile::ownKeys(), 'active' => \App\Support\Turnstile::active(),
                'broken' => \App\Support\Turnstile::brokenReason(), 'secret' => AppSecrets::hint('turnstile_secret_key'), 'result' => session('ts_test')],
            'mail' => [
                'from' => (string) config('mail.from.address'),
                'host' => (string) config('mail.mailers.smtp.host'),
                'port' => (int) config('mail.mailers.smtp.port'),
                // Whether one is set, never the value.
                'password' => (string) config('mail.mailers.smtp.password') !== '',
                'result' => session('mail_test'),
            ],
            'ai' => ['provider' => CouncilAi::provider(), 'key' => AppSecrets::hint('council_ai_key'),
                'model' => CouncilAi::model(), 'chosen' => CouncilAi::chosenModel(), 'recommended' => CouncilAi::recommended(),
                'models' => CouncilAi::models(), 'problem' => CouncilAi::modelProblem(), 'on' => CouncilAi::enabled()],
            'tenant' => (bool) brand_tenant(),
        ]);
    }

    /**
     * The free writing model for the site assistant (Ask the Council).
     *
     * The key is saved first and the model second, because the list of models an
     * account may use comes from the provider itself - no model name is assumed.
     */
    public function saveAi(Request $request)
    {
        $by = Auth::guard('admin')->id();

        if ($request->input('remove') === '1') {
            AppSecrets::put('council_ai_provider', null);
            AppSecrets::put('council_ai_key', null);
            AppSecrets::put('council_ai_model', null);
            $this->audit('admin.integrations.assistant_ai_removed');

            return redirect()->route('admin-integrations')->withFragment('assistant-ai')
                ->with('success', 'The assistant is back to answering from the Council\'s records alone.');
        }

        $data = $request->validate([
            'provider' => ['required', 'in:' . implode(',', array_keys(CouncilAi::PROVIDERS))],
            'api_key' => ['nullable', 'string', 'max:300', 'regex:/^[A-Za-z0-9_\-\.]+$/'],
            'model' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_\-\.\/:]+$/'],
        ], [
            'api_key.regex' => 'That does not look like an API key.',
            'model.regex' => 'That does not look like a model name.',
        ]);

        AppSecrets::put('council_ai_provider', $data['provider'], $by);
        if (!empty($data['api_key'])) {
            AppSecrets::put('council_ai_key', $data['api_key'], $by);
            AppSecrets::put('council_ai_model', null);     // a new key may allow a different set
        }
        if (array_key_exists('model', $data)) {
            AppSecrets::put('council_ai_model', $data['model'] ?: null, $by);
        }
        $this->audit('admin.integrations.assistant_ai_saved', ['provider' => $data['provider']]);

        $models = CouncilAi::models(true);
        if ($models === []) {
            $msg = 'Saved, but the provider did not accept that key - the assistant keeps answering from the Council\'s records alone until it does.';
        } elseif (!CouncilAi::enabled()) {
            $msg = 'Key accepted, but none of the models this account can use is suitable. Choose one below and save again.';
        } else {
            $msg = 'Saved. The assistant now writes its answers with ' . CouncilAi::PROVIDERS[$data['provider']]
                . ', using only the Council\'s records'
                . (CouncilAi::chosenModel() ? '' : ', on ' . CouncilAi::model() . ' - the cheapest suitable model on this account')
                . '.';
        }

        return redirect()->route('admin-integrations')->withFragment('assistant-ai')->with('success', $msg);
    }

    public function saveGoogle(Request $request)
    {
        $data = $request->validate([
            'key' => ['nullable', 'string', 'max:200', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'place_id' => ['nullable', 'string', 'max:300', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'remove' => ['nullable', 'in:1'],
        ], ['key.regex' => 'That does not look like a Google API key.', 'place_id.regex' => 'That does not look like a Google place ID.']);

        if ($request->input('remove') === '1') {
            AppSecrets::put('google_places_key', null);
            AppSecrets::put('google_place_id', null);
            $this->audit('admin.integrations.google_removed');
            GoogleReviews::forget();

            return redirect()->route('admin-integrations')->with('success', 'Google key removed. The home page now only links to Google Maps.');
        }
        if (!empty($data['key'])) {
            AppSecrets::put('google_places_key', $data['key'], Auth::guard('admin')->id());
        }
        AppSecrets::put('google_place_id', $data['place_id'] ?? null, Auth::guard('admin')->id());
        GoogleReviews::forget();
        $this->audit('admin.integrations.google_saved', ['key_changed' => !empty($data['key'])]);

        return $this->testGoogle();
    }

    public function testGoogle()
    {
        GoogleReviews::forget();
        $g = GoogleReviews::get();
        $msg = $g
            ? ['ok' => true, 'text' => 'Connected. Google rating ' . ($g['rating'] ?? '—') . ' from ' . $g['count'] . ' reviews; ' . count($g['reviews']) . ' review(s) will show on the home page.']
            : ['ok' => false, 'text' => GoogleReviews::enabled()
                ? 'Google did not return the reviews. Check that the key is right, the "Places API (New)" is enabled for it, billing is on, and the key is not limited to other websites/IPs.'
                : 'No key saved yet.'];

        return redirect()->route('admin-integrations')->with('google_test', $msg);
    }

    public function saveRazorpay(Request $request)
    {
        if ($request->input('remove') === '1') {
            foreach (['razorpay_key_id', 'razorpay_key_secret', 'razorpay_webhook_secret'] as $n) {
                AppSecrets::put($n, null);
            }
            $this->audit('admin.integrations.razorpay_removed');

            return redirect()->route('admin-integrations')->withFragment('razorpay')->with('success', 'Razorpay keys removed. Online payment buttons are hidden.');
        }
        $data = $request->validate([
            'key_id' => ['required', 'string', 'max:60', 'regex:/^rzp_(test|live)_[A-Za-z0-9]+$/'],
            'key_secret' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9]+$/'],
            'webhook_secret' => ['nullable', 'string', 'max:100'],
        ], ['key_id.regex' => 'The Key ID starts with rzp_live_ or rzp_test_.', 'key_secret.regex' => 'That does not look like a Razorpay key secret.']);
        if (empty($data['key_secret']) && !AppSecrets::has('razorpay_key_secret')) {
            return back()->withErrors(['key_secret' => 'Enter the Key Secret.']);
        }
        $by = Auth::guard('admin')->id();
        AppSecrets::put('razorpay_key_id', $data['key_id'], $by);
        if (!empty($data['key_secret'])) {
            AppSecrets::put('razorpay_key_secret', $data['key_secret'], $by);
        }
        if (!empty($data['webhook_secret'])) {
            AppSecrets::put('razorpay_webhook_secret', $data['webhook_secret'], $by);
        }
        $this->audit('admin.integrations.razorpay_saved', ['mode' => str_starts_with($data['key_id'], 'rzp_test_') ? 'test' : 'live']);

        return $this->testRazorpay();
    }

    public function testRazorpay()
    {
        try {
            \App\Support\Razorpay::ping();
            $msg = ['ok' => true, 'text' => 'Connected to Razorpay (' . (\App\Support\Razorpay::testMode() ? 'TEST mode — no real money' : 'LIVE mode') . '). The "Pay online" buttons are now shown to study centres (wallet) and students (portal activation).'];
        } catch (\Throwable $e) {
            $msg = ['ok' => false, 'text' => 'Razorpay did not accept the keys: ' . mb_substr($e->getMessage(), 0, 200)];
        }

        return redirect()->route('admin-integrations')->withFragment('razorpay')->with('rzp_test', $msg);
    }

    /**
     * Does the mailbox still accept our login?
     *
     * Connects and authenticates and then hangs up - no message is sent, so this
     * cannot reach a real person or be used to send anything. It exists because a
     * wrong or expired mailbox password silently stops every notification the
     * site sends (application decisions, exam notices, sign-in alerts) and the
     * office had no way to see that, or to check their own fix.
     */
    public function testMail()
    {
        $cfg = (array) config('mail.mailers.smtp');
        $host = (string) ($cfg['host'] ?? '');
        $user = (string) ($cfg['username'] ?? '');
        $pass = (string) ($cfg['password'] ?? '');
        $port = (int) ($cfg['port'] ?? 465);

        if ($host === '' || $user === '') {
            $msg = ['ok' => false, 'text' => 'No mail server is configured for this site.'];
        } elseif ($pass === '') {
            $msg = ['ok' => false, 'text' => 'The mailbox password is empty, so nothing can be sent. Put it in the site settings on the server.'];
        } else {
            try {
                $transport = new \Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport(
                    $host, $port, in_array($port, [465], true)
                );
                $transport->setUsername($user);
                $transport->setPassword($pass);
                $transport->getStream()->setTimeout(20);
                $transport->start();
                $transport->stop();
                $msg = ['ok' => true, 'text' => $user . ' signed in to ' . $host . ' on port ' . $port . '. Outgoing email is working.'];
            } catch (\Throwable $e) {
                // The mailbox password must never reach the screen or the log.
                $why = str_replace($pass, '********', $e->getMessage());
                $msg = ['ok' => false, 'text' => $host . ' refused ' . $user . ': ' . mb_substr($why, 0, 300)];
            }
        }

        $this->audit('admin.integrations.mail_tested', ['ok' => $msg['ok']]);

        return redirect()->route('admin-integrations')->withFragment('mail')->with('mail_test', $msg);
    }

    /** Cloudflare Turnstile keys from the owner's own Cloudflare account. */
    public function saveTurnstile(Request $request)
    {
        if ($request->input('remove') === '1') {
            AppSecrets::put('turnstile_site_key', null);
            AppSecrets::put('turnstile_secret_key', null);
            \App\Support\Turnstile::clearBroken();
            $this->audit('admin.integrations.turnstile_removed');

            return redirect()->route('admin-integrations')->withFragment('turnstile')->with('success', 'Your Turnstile keys were removed; the keys in the server settings (.env) are used again, if any.');
        }
        $data = $request->validate([
            'site_key' => ['required', 'string', 'max:100', 'regex:/^0x[A-Za-z0-9_\-]+$/'],
            'secret_key' => ['nullable', 'string', 'max:100', 'regex:/^0x[A-Za-z0-9_\-]+$/'],
        ], ['site_key.regex' => 'The Site Key starts with 0x.', 'secret_key.regex' => 'The Secret Key starts with 0x.']);
        $secret = $data['secret_key'] ?? (AppSecrets::has('turnstile_secret_key') ? AppSecrets::get('turnstile_secret_key') : null);
        if (!$secret) {
            return back()->withErrors(['secret_key' => 'Enter the Secret Key.']);
        }
        // Never save a secret Cloudflare refuses: that would only switch the check off.
        $test = \App\Support\Turnstile::testSecret($secret);
        if (!$test['ok']) {
            return redirect()->route('admin-integrations')->withFragment('turnstile')->with('ts_test', $test);
        }
        $by = Auth::guard('admin')->id();
        AppSecrets::put('turnstile_site_key', $data['site_key'], $by);
        AppSecrets::put('turnstile_secret_key', $secret, $by);
        \App\Support\Turnstile::clearBroken();
        $this->audit('admin.integrations.turnstile_saved');

        return redirect()->route('admin-integrations')->withFragment('turnstile')->with('ts_test', $test);
    }

    private function audit(string $action, array $meta = []): void
    {
        $a = Auth::guard('admin')->user();
        PanelSecurity::audit('admin', $a?->getAuthIdentifier(), $a->adminemail ?? null, $action, $meta);
    }
}
