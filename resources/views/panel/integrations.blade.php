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

<div class="ig-card" id="mail">
    <h2><i class="bi bi-envelope-check me-1"></i>Outgoing email</h2>
    <p class="small text-muted">Every notice the site sends &mdash; an application decision, an exam notice, a sign-in alert &mdash; goes out through this mailbox. If its password changes at the mail provider and is not changed here, all of it stops silently.</p>
    <p class="mb-2">Mailbox: <span class="badge bg-secondary-subtle text-secondary">{{ $mail['from'] ?: 'not set' }}</span>
        <span class="badge bg-secondary-subtle text-secondary">{{ $mail['host'] ?: 'no server' }}{{ $mail['port'] ? ':' . $mail['port'] : '' }}</span>
        @if(!$mail['password'])<span class="badge bg-danger-subtle text-danger">no password saved</span>@endif
    </p>
    @if($mail['result'])
        <div class="alert {{ $mail['result']['ok'] ? 'alert-success' : 'alert-warning' }} py-2 small">{{ $mail['result']['text'] }}</div>
    @endif
    <form method="POST" action="{{ route('admin-integrations-mail-test') }}">@csrf
        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-plug me-1"></i>Check email sending</button>
    </form>
    <p class="small text-muted mt-2 mb-0">The check signs in to the mailbox and hangs up. <b>No email is sent to anybody.</b> If it is refused, the password here no longer matches the one at the mail provider &mdash; change it at the provider first, then on the server.</p>
</div>

<div class="ig-card" id="razorpay">
    <h2><i class="bi bi-credit-card me-1"></i>Razorpay — online payments</h2>
    <p class="small text-muted">Study centres can top up their wallet and students can pay the portal activation fee online (UPI, cards, net banking). The money is credited or the portal opened at once, with no screenshot to check. <a href="{{ route('admin-online-payments') }}">See all online payments</a>.</p>
    <p class="mb-2">Status:
        @if($rzp['id'] && $rzp['secret'])<span class="badge {{ $rzp['test'] ? 'bg-warning text-dark' : 'bg-success-subtle text-success' }}">{{ $rzp['test'] ? 'TEST keys' : 'LIVE keys' }} saved · {{ $rzp['id'] }} · secret {{ $rzp['secret'] }}</span>
            @if($rzp['webhook'])<span class="badge bg-success-subtle text-success">webhook secret saved</span>@else<span class="badge bg-warning-subtle text-warning-emphasis">no webhook secret</span>@endif
        @else<span class="badge bg-secondary-subtle text-secondary">Not connected — the Pay online buttons are hidden</span>@endif
    </p>
    @if($rzp['result'])<div class="alert {{ $rzp['result']['ok'] ? 'alert-success' : 'alert-warning' }} py-2">{{ $rzp['result']['text'] }}</div>@endif

    <details class="mb-3">
        <summary class="fw-semibold">How to connect (start with TEST keys)</summary>
        <ol class="small mt-2">
            <li>Sign in at <a href="https://dashboard.razorpay.com/" target="_blank" rel="noopener">dashboard.razorpay.com</a>. Switch to <strong>Test mode</strong> (top bar) first.</li>
            <li><strong>Account &amp; Settings → API Keys → Generate key</strong>. Paste the <strong>Key ID</strong> and <strong>Key Secret</strong> below and save. Try a payment with Razorpay's test UPI / test card; no real money moves.</li>
            <li><strong>Account &amp; Settings → Webhooks → Add new webhook</strong>:
                URL <code>{{ $rzp['url'] }}</code>, make up a long secret (write it here too), and tick the events <strong>payment.captured</strong>, <strong>payment.failed</strong> and <strong>order.paid</strong>. This credits a payment even if the payer closes the browser too early.</li>
            <li>When the test works, switch Razorpay to <strong>Live mode</strong> (needs your KYC done), generate live keys, add the same webhook in live mode, and save the live keys here.</li>
        </ol>
    </details>

    <form method="POST" action="{{ route('admin-integrations-razorpay') }}" class="row g-2" autocomplete="off">@csrf
        <div class="col-md-4"><label class="form-label small mb-0">Key ID</label>
            <input type="text" name="key_id" value="{{ old('key_id', $rzp['id']) }}" class="form-control" placeholder="rzp_live_…" spellcheck="false" required></div>
        <div class="col-md-4"><label class="form-label small mb-0">Key Secret {{ $rzp['secret'] ? '(empty = keep saved)' : '' }}</label>
            <input type="password" name="key_secret" class="form-control" autocomplete="new-password" spellcheck="false"></div>
        <div class="col-md-4"><label class="form-label small mb-0">Webhook secret {{ $rzp['webhook'] ? '(empty = keep saved)' : '' }}</label>
            <input type="password" name="webhook_secret" class="form-control" autocomplete="new-password" spellcheck="false"></div>
        <div class="col-12 mt-2">
            <button class="btn" style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};font-weight:600">Save and test</button>
        </div>
    </form>
    @if($rzp['id'] && $rzp['secret'])
    <div class="d-flex flex-wrap gap-2 mt-2">
        <form method="POST" action="{{ route('admin-integrations-razorpay-test') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Test again</button></form>
        <form method="POST" action="{{ route('admin-integrations-razorpay') }}" onsubmit="return confirm('Remove the Razorpay keys? Online payment buttons will be hidden.')">@csrf<input type="hidden" name="remove" value="1"><button class="btn btn-sm btn-outline-danger">Remove keys</button></form>
    </div>
    @endif
</div>

<div class="ig-card" id="turnstile">
    <h2><i class="bi bi-shield-check me-1"></i>Cloudflare Turnstile — "I am human" check on the login pages</h2>
    <p class="small text-muted">The box that says <b>Success!</b> on the admin, study-centre and staff login pages stops robots from guessing passwords. It needs keys from a <b>free Cloudflare account</b>. Use keys from <b>your own</b> account: if the keys belong to someone else's account and they delete them, the check stops working.</p>
    <p class="mb-2">Status:
        @if($ts['broken'])<span class="badge bg-danger">Not working — switched off for a few minutes so nobody is locked out</span> <span class="small text-danger">{{ $ts['broken'] }}</span>
        @elseif($ts['active'] && $ts['own'])<span class="badge bg-success-subtle text-success">On · your own keys · site key {{ \Illuminate\Support\Str::limit($ts['site'], 10, '…') }} · secret {{ $ts['secret'] }}</span>
        @elseif($ts['active'])<span class="badge bg-warning text-dark">On · keys from the server settings (.env), set up by the previous developer — replace them with your own below</span>
        @else<span class="badge bg-secondary-subtle text-secondary">Off</span>@endif
    </p>
    @if($ts['result'])<div class="alert {{ $ts['result']['ok'] ? 'alert-success' : 'alert-warning' }} py-2">{{ $ts['result']['text'] }}</div>@endif
    <details class="mb-3" @if(!$ts['own']) open @endif>
        <summary class="fw-semibold">How to get your own keys (5 minutes, free)</summary>
        <ol class="small mt-2">
            <li>Make a free account at <a href="https://dash.cloudflare.com/sign-up" target="_blank" rel="noopener">dash.cloudflare.com/sign-up</a> with the institute's email. (You do <b>not</b> need to move the website or its DNS to Cloudflare.)</li>
            <li>In the left menu open <b>Turnstile</b> (under "Protect &amp; Connect" / "Application security") → <b>Add widget</b>.</li>
            <li>Widget name: <code>{{ config('app.name') }} login</code>. Hostnames: add <code>{{ request()->getHost() }}</code>@if(request()->getHost() !== 'globechealth.ac.in') and <code>globechealth.ac.in</code>@endif. Widget mode: <b>Managed</b>. Pre-clearance: <b>No</b>. Create.</li>
            <li>Copy the <b>Site Key</b> and the <b>Secret Key</b> (both start with <code>0x</code>), paste them below and save. The secret is checked with Cloudflare before it is saved.</li>
            <li>Open the admin login page in a private window: the box should say <b>Success!</b> Then sign in once to be sure.</li>
        </ol>
    </details>
    <form method="POST" action="{{ route('admin-integrations-turnstile') }}" class="row g-2" autocomplete="off">@csrf
        <div class="col-md-6"><label class="form-label small mb-0">Site Key</label>
            <input type="text" name="site_key" value="{{ old('site_key', $ts['own'] ? $ts['site'] : '') }}" class="form-control" placeholder="0x4AAAAAAA…" spellcheck="false" required></div>
        <div class="col-md-6"><label class="form-label small mb-0">Secret Key {{ $ts['own'] ? '(empty = keep saved)' : '' }}</label>
            <input type="password" name="secret_key" class="form-control" autocomplete="new-password" spellcheck="false" placeholder="0x4AAAAAAA…"></div>
        <div class="col-12 mt-2"><button class="btn" style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};font-weight:600">Check and save</button></div>
    </form>
    @if($ts['own'])
    <form method="POST" action="{{ route('admin-integrations-turnstile') }}" class="mt-2" onsubmit="return confirm('Remove your Turnstile keys?')">@csrf<input type="hidden" name="remove" value="1"><button class="btn btn-sm btn-outline-danger">Remove my keys</button></form>
    @endif
</div>

<div class="ig-card" id="assistant-ai">
    <h2><i class="bi bi-chat-dots me-1"></i>Ask the Council &mdash; how the answers are written</h2>
    <p class="small text-muted">
        The little chat button on the public pages answers from the Council&rsquo;s own records. On its own it
        matches keywords, so a question like &ldquo;what is the difference between two courses?&rdquo; gets a flat reply.
        Give it a <b>free</b> key from Google Gemini or Groq and the same records are written out as a proper answer.
        It is still <b>only</b> allowed the Council&rsquo;s records &mdash; it is told never to invent a fee, a date, an
        eligibility rule or a recognition, and every question stays in <b>Assistant questions</b> for you to read.
    </p>
    <p class="small text-muted mb-2">
        What the visitor types is sent to the provider you choose. Nothing else is: no student name, enrollment
        number, email or phone number is ever included. Leave this off and nothing leaves the server.
    </p>
    <p class="mb-2">Status:
        @if($ai['on'])<span class="badge bg-success-subtle text-success">On &middot; {{ \App\Support\CouncilAi::PROVIDERS[$ai['provider']] }} &middot; model {{ $ai['model'] }}@unless($ai['chosen']) (picked for you){{-- --}}@endunless &middot; key {{ $ai['key'] }}</span>
        @elseif($ai['provider'] && $ai['key'])<span class="badge bg-warning text-dark">Key saved &mdash; choose a model below</span>
        @else<span class="badge bg-secondary-subtle text-secondary">Off &mdash; answering from the records alone</span>@endif
    </p>
    @if($ai['problem'])<div class="alert alert-warning py-2 small mb-3">{{ $ai['problem'] }}</div>@endif
    <details class="mb-3" @if(!$ai['on']) open @endif>
        <summary class="fw-semibold">How to get a free key (5 minutes, no card)</summary>
        <ol class="small mt-2">
            <li><b>Google Gemini:</b> open <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener">aistudio.google.com/apikey</a>, sign in with the institute&rsquo;s Google account, and press <b>Create API key</b>. Copy it.</li>
            <li><b>Or Groq:</b> open <a href="https://console.groq.com/keys" target="_blank" rel="noopener">console.groq.com/keys</a>, sign up free, and press <b>Create API Key</b>. Copy it.</li>
            <li>Choose that provider below, paste the key and save. The Council&rsquo;s own account should own the key &mdash; a key borrowed from someone else stops working the day they delete it.</li>
            <li>That is enough &mdash; the assistant starts working at once, on the cheapest suitable model your account has. To choose a different one, use the dropdown: the list is read from the provider itself, so it is always what your account may actually use. A <b>flash</b> or <b>lite</b> model is the free, fast choice; the image, audio and tts ones in the list cannot answer a question.</li>
        </ol>
        <p class="small text-muted mb-0">Both providers cap how much is free. The assistant answers at most {{ \App\Support\CouncilAi::PER_HOUR }} new questions an hour and remembers each answer for {{ \App\Support\CouncilAi::CACHE_HOURS }} hours, so a busy day cannot run up a bill. Past the cap it quietly goes back to answering from the records.</p>
    </details>
    <form method="POST" action="{{ route('admin-integrations-assistant-ai') }}" class="row g-2" autocomplete="off">@csrf
        <div class="col-md-4"><label class="form-label small mb-0">Provider</label>
            <select name="provider" class="form-select" required>
                @foreach(\App\Support\CouncilAi::PROVIDERS as $pv => $label)
                    <option value="{{ $pv }}" @selected(old('provider', $ai['provider']) === $pv)>{{ $label }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label small mb-0">API key {{ $ai['key'] ? '(empty = keep saved)' : '' }}</label>
            <input type="password" name="api_key" class="form-control" autocomplete="new-password" spellcheck="false" placeholder="{{ $ai['key'] ?: 'Paste the key' }}"></div>
        <div class="col-md-4"><label class="form-label small mb-0">Model</label>
            @if($ai['models'])
                <select name="model" class="form-select">
                    <option value="">@if($ai['recommended']){{ 'Pick for me (now: ' . $ai['recommended'] . ')' }}@else&mdash; Choose a model &mdash;@endif</option>
                    @foreach($ai['models'] as $m)
                        <option value="{{ $m }}" @selected(old('model', $ai['chosen']) === $m)>{{ $m }}@if($m === $ai['recommended']) &mdash; recommended @endif</option>
                    @endforeach
                </select>
            @else
                <input type="text" name="model" class="form-control" value="{{ old('model', $ai['chosen']) }}" placeholder="Save the key first" spellcheck="false">
            @endif
        </div>
        <div class="col-12 mt-2"><button class="btn" style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};font-weight:600">Save</button></div>
    </form>
    @if($ai['provider'] || $ai['key'])
    <form method="POST" action="{{ route('admin-integrations-assistant-ai') }}" class="mt-2" onsubmit="return confirm('Switch this off? The assistant will answer from the Council records alone.')">@csrf<input type="hidden" name="remove" value="1"><button class="btn btn-sm btn-outline-danger">Switch off and remove the key</button></form>
    @endif
</div>
</x-panel-page>
