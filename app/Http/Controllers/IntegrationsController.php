<?php

namespace App\Http\Controllers;

use App\Support\AppSecrets;
use App\Support\GoogleReviews;
use App\Support\PanelSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Admin: API keys for outside services (Google reviews; later Razorpay), saved encrypted. */
class IntegrationsController extends Controller
{
    public function index()
    {
        return view('panel.integrations', [
            'google' => ['key' => AppSecrets::hint('google_places_key') ?? ((string) config('services.google_places.key') !== '' ? '(set in .env)' : null),
                'place' => GoogleReviews::configuredPlaceId()],
            'test' => session('google_test'),
            'tenant' => (bool) brand_tenant(),
        ]);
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

    private function audit(string $action, array $meta = []): void
    {
        $a = Auth::guard('admin')->user();
        PanelSecurity::audit('admin', $a?->getAuthIdentifier(), $a->adminemail ?? null, $action, $meta);
    }
}
