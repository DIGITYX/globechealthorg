<x-panel-page :title="'Security — ' . $panel" :back="$back" back-label="Back to dashboard">
@php
    $ist = fn ($t) => $t ? \Illuminate\Support\Carbon::parse($t, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') : '—';
    $label = fn ($ua) => \App\Support\StudentDevice::label((string) $ua);
    $what = [
        'login.success' => ['Signed in', 'text-success'], 'login.failed' => ['Failed sign-in', 'text-danger'],
        'login.new_device' => ['New device', 'text-warning'],
    ];
@endphp
<style>
    .sec-card { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); padding:18px 20px; margin-bottom:1rem; }
    .sec-card h2 { font-size:1.05rem; font-weight:700; margin-bottom:.8rem; }
    .sec-codes { font-family:ui-monospace,Consolas,monospace; font-size:1rem; columns:2; background:#f8f9fa; border-radius:10px; padding:12px 18px; }
    .sec-secret { font-family:ui-monospace,Consolas,monospace; letter-spacing:.05em; word-break:break-all; }
    .sec-dev { border-bottom:1px solid #eee; padding:.6rem 0; }
    .sec-dev:last-child { border-bottom:0; }
</style>

<div class="row g-3">
<div class="col-lg-7">
    <div class="sec-card" id="app">
        <h2><i class="bi bi-phone-vibrate me-1"></i>Two-step sign-in</h2>
        @if(!$twoStepOn)
            <p class="mb-0 text-muted">Two-step sign-in is not switched on for this panel.</p>
        @elseif($totp)
            <p><span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle"></i> Authenticator app is on</span>
                <span class="small text-muted ms-1">since {{ $ist($totp->confirmed_at) }}{{ $totp->last_used_at ? ' · last used ' . $ist($totp->last_used_at) : '' }}</span></p>
            <p class="small mb-2">Recovery codes left: <strong class="{{ $recoveryLeft < 3 ? 'text-danger' : '' }}">{{ $recoveryLeft }}</strong> of 10.</p>
            @if($newCodes)
                <div class="alert alert-warning">
                    <strong>Save these recovery codes now.</strong> They are shown only once. Each one signs you in once if you lose your phone.
                    <div class="sec-codes my-2">@foreach($newCodes as $c)<div>{{ $c }}</div>@endforeach</div>
                    <button type="button" class="btn btn-sm btn-outline-dark" onclick="navigator.clipboard.writeText(@js(implode("\n", $newCodes))).then(()=>this.textContent='Copied')"><i class="bi bi-clipboard"></i> Copy</button>
                </div>
            @endif
            <div class="row g-2">
                <div class="col-md-6">
                    <form method="POST" action="{{ route('panel-security-recovery') }}" class="border rounded-3 p-2">@csrf
                        <div class="small fw-semibold mb-1">Make new recovery codes</div>
                        <div class="input-group input-group-sm"><input name="code" class="form-control" placeholder="Code from the app" autocomplete="one-time-code" required>
                            <button class="btn btn-outline-secondary">Make</button></div>
                    </form>
                </div>
                <div class="col-md-6">
                    <form method="POST" action="{{ route('panel-security-app-disable') }}" class="border rounded-3 p-2" onsubmit="return confirm('Turn off the authenticator app? Sign-in will use the emailed code again.')">@csrf
                        <div class="small fw-semibold mb-1">Turn the app off</div>
                        <div class="input-group input-group-sm"><input name="code" class="form-control" placeholder="App or recovery code" autocomplete="one-time-code" required>
                            <button class="btn btn-outline-danger">Turn off</button></div>
                    </form>
                </div>
            </div>
        @elseif($setup)
            <ol class="small ps-3">
                <li>Install an authenticator app on your phone: Google Authenticator, Microsoft Authenticator or Authy.</li>
                <li>In the app tap <strong>+</strong> → <strong>Scan a QR code</strong> and scan this code.</li>
                <li>Type the 6-digit code the app shows to finish.</li>
            </ol>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <img src="{{ $qr }}" alt="QR code for the authenticator app" width="190" height="190" class="border rounded-3">
                <div class="flex-grow-1" style="min-width:220px">
                    <div class="small text-muted">Cannot scan? Enter this key in the app (time-based):</div>
                    <div class="sec-secret fw-semibold mb-3">{{ $setup }}</div>
                    <form method="POST" action="{{ route('panel-security-app-confirm') }}">@csrf
                        <div class="input-group"><input name="code" class="form-control text-center fw-bold" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="6-digit code" autocomplete="one-time-code" required autofocus>
                            <button class="btn btn-brand" style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }}">Turn on</button></div>
                    </form>
                    <form method="POST" action="{{ route('panel-security-app-cancel') }}" class="mt-2">@csrf<button class="btn btn-link btn-sm p-0">Cancel</button></form>
                </div>
            </div>
        @else
            @if($emailCodes)
                <p class="mb-2">Now: a code is <strong>emailed</strong> to you at every sign-in.</p>
                <p class="small text-muted">Safer: use an <strong>authenticator app</strong> on your phone. The code is made on your phone, works without internet or email, and changes every 30 seconds. Someone who gets into your email still cannot sign in.</p>
            @else
                <div class="alert alert-warning small mb-3">
                    <b>This account has no second step.</b> Emailed codes are switched off for this panel, and you have not set up an authenticator app &mdash; so right now your <strong>password alone</strong> signs you in. Anyone who learns it is in.
                </div>
                <p class="small text-muted">Set up an <strong>authenticator app</strong> on your phone to fix that. The code is made on your phone, needs no internet and no email, and changes every 30 seconds. You also get 10 recovery codes in case the phone is lost.</p>
            @endif
            <form method="POST" action="{{ route('panel-security-app-start') }}">@csrf
                <button class="btn" style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};font-weight:600"><i class="bi bi-qr-code me-1"></i>Set up authenticator app</button>
            </form>
        @endif
    </div>

    <div class="sec-card" id="devices">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="mb-0"><i class="bi bi-laptop me-1"></i>Signed-in devices</h2>
            @if($sessions->count() > 1)
            <form method="POST" action="{{ route('panel-security-end-others') }}" onsubmit="return confirm('Sign out every other device? This browser stays signed in.')">@csrf
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Sign out all other devices</button></form>
            @endif
        </div>
        @forelse($sessions as $s)
            <div class="sec-dev d-flex justify-content-between align-items-center gap-2">
                <div>
                    <div class="fw-semibold"><i class="bi {{ str_contains((string) $s->device, 'Android') || str_contains((string) $s->device, 'iPhone') ? 'bi-phone' : 'bi-pc-display' }} me-1"></i>{{ $s->device ?: 'Unknown device' }}
                        @if((int) $s->id === (int) $currentId)<span class="badge bg-success-subtle text-success ms-1">This browser</span>@endif</div>
                    <div class="small text-muted">IP {{ $s->ip_address }} · signed in {{ $ist($s->created_at) }} · last active {{ $ist($s->last_seen_at) }}</div>
                </div>
                @if((int) $s->id !== (int) $currentId)
                <form method="POST" action="{{ route('panel-security-end', $s->id) }}" onsubmit="return confirm('Sign out this device?')">@csrf
                    <button class="btn btn-sm btn-outline-secondary">Sign out</button></form>
                @endif
            </div>
        @empty
            <p class="text-muted mb-0">No device recorded yet.</p>
        @endforelse
        <p class="small text-muted mt-2 mb-0">You get an email when your account is signed in from a device it has not used before.</p>
    </div>
</div>

<div class="col-lg-5">
    <div class="sec-card">
        <h2><i class="bi bi-clock-history me-1"></i>Recent sign-in activity</h2>
        @forelse($signIns as $l)
            @php $k = \Illuminate\Support\Str::after($l->action, $guard . '.'); [$t, $c] = $what[$k] ?? [ucfirst(str_replace(['.', '_'], ' ', $k)), '']; @endphp
            <div class="sec-dev small">
                <span class="fw-semibold {{ $c }}">{{ $t }}</span> · {{ $ist($l->created_at) }}
                <div class="text-muted">{{ $label($l->user_agent) }} · IP {{ $l->ip_address }}</div>
            </div>
        @empty
            <p class="text-muted mb-0">Nothing yet.</p>
        @endforelse
        <p class="small text-muted mt-2 mb-0">See something you do not recognise? Change your password and sign out all other devices.</p>
    </div>
</div>
</div>
</x-panel-page>
