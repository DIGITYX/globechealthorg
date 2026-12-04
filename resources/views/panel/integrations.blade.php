<x-panel-page title="Integrations" :back="route('admindashboard')" back-label="Admin panel">
<style>
    .ig-card { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); padding:20px; margin-bottom:1rem; }
    .ig-card h2 { font-size:1.1rem; font-weight:700; }
</style>
<p class="text-muted">Keys for outside services. They are saved encrypted and are never shown again in full. Do not send keys by chat or email.</p>

<div class="ig-card">
    <h2><i class="fa-brands fa-google me-1"></i>Google reviews on the home page</h2>
    @if($tenant)
        <p class="text-muted mb-0">Google reviews are shown only on the main website.</p>
    @else
    <p class="mb-2">Status: @if($google['key'])<span class="badge bg-success-subtle text-success">Key saved {{ $google['key'] }}</span>@else<span class="badge bg-secondary-subtle text-secondary">No key — the home page only links to Google Maps</span>@endif</p>
    @if($test)<div class="alert {{ $test['ok'] ? 'alert-success' : 'alert-warning' }} py-2">{{ $test['text'] }}</div>@endif

    <details class="mb-3">
        <summary class="fw-semibold">How to get the key (about 5 minutes)</summary>
        <ol class="small mt-2">
            <li>Open <a href="https://console.cloud.google.com/" target="_blank" rel="noopener">console.cloud.google.com</a> with the Google account that owns the business listing, and create a project (for example "GAHSC website").</li>
            <li>Turn on billing for the project. Google gives a monthly free allowance; this page loads the reviews at most once an hour, which stays far inside it.</li>
            <li>Go to <strong>APIs &amp; Services → Library</strong>, search <strong>Places API (New)</strong> and press <strong>Enable</strong>.</li>
            <li>Go to <strong>APIs &amp; Services → Credentials → Create credentials → API key</strong>.</li>
            <li>Open the new key: under <strong>API restrictions</strong> choose <strong>Restrict key → Places API (New)</strong>. Under application restrictions choose <strong>IP addresses</strong> and add <code>189.72.186.191</code> (this website's server). Save.</li>
            <li>Copy the key and paste it below.</li>
        </ol>
    </details>

    <form method="POST" action="{{ route('admin-integrations-google') }}" class="row g-2" autocomplete="off">@csrf
        <div class="col-md-6"><label class="form-label small mb-0">Google API key {{ $google['key'] ? '(leave empty to keep the saved key)' : '' }}</label>
            <input type="password" name="key" class="form-control" placeholder="AIza…" autocomplete="new-password" spellcheck="false"></div>
        <div class="col-md-6"><label class="form-label small mb-0">Place ID (optional — found automatically)</label>
            <input type="text" name="place_id" value="{{ $google['place'] }}" class="form-control" placeholder="ChIJ…" spellcheck="false"></div>
        <div class="col-12 mt-2">
            <button class="btn" style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};font-weight:600">Save and test</button>
        </div>
    </form>
    @if($google['key'])
    <div class="d-flex flex-wrap gap-2 mt-2">
        <form method="POST" action="{{ route('admin-integrations-google-test') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Test again</button></form>
        <form method="POST" action="{{ route('admin-integrations-google') }}" onsubmit="return confirm('Remove the Google key?')">@csrf<input type="hidden" name="remove" value="1"><button class="btn btn-sm btn-outline-danger">Remove key</button></form>
    </div>
    @endif
    @endif
</div>

<div class="ig-card">
    <h2><i class="bi bi-credit-card me-1"></i>Razorpay (online fee payment)</h2>
    <p class="text-muted mb-0">Coming next. The keys will be entered here in the same safe way.</p>
</div>
</x-panel-page>
