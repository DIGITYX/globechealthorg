<x-panel-page title="Signed-in devices & login help" :back="route('admindashboard')" back-label="Admin panel">
@php
    $ist = fn ($t) => $t ? \Illuminate\Support\Carbon::parse($t, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i:s A') : '—';
    $panel = ['admin' => 'Admin', 'center' => 'Centre', 'staff' => 'Staff'];
@endphp
<style>
    .al-card { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); padding:16px 18px; }
    .al-kpi .v { font-size:1.5rem; font-weight:800; color:{{ brand('primary', '#7A0202') }}; }
    .al-kpi .l { font-size:.8rem; color:#777; }
    .al-table td, .al-table th { font-size:.85rem; vertical-align:middle; }
    .nav-pills .nav-link.active { background:{{ brand('primary', '#7A0202') }}; color:{{ brand('accent', '#FBD13A') }}; }
    .nav-pills .nav-link { color:{{ brand('primary', '#7A0202') }}; }
    .al-code { font-family:ui-monospace,Consolas,monospace; font-size:2rem; font-weight:800; letter-spacing:.2em; color:{{ brand('primary', '#7A0202') }}; }
</style>

<div class="row g-3 mb-3 al-kpi">
    <div class="col-4"><div class="al-card"><div class="v {{ $stats['failed24'] > 20 ? 'text-danger' : '' }}">{{ number_format($stats['failed24']) }}</div><div class="l">Failed sign-ins (24 h) — details in Audit log</div></div></div>
    <div class="col-4"><div class="al-card"><div class="v">{{ number_format($stats['sessions']) }}</div><div class="l">Signed-in panel sessions</div></div></div>
    <div class="col-4"><div class="al-card"><div class="v">{{ number_format($stats['apps']) }}</div><div class="l">Using an authenticator app</div></div></div>
</div>

<ul class="nav nav-pills mb-3 gap-1">
    <li class="nav-item"><a class="nav-link {{ $tab === 'sessions' ? 'active' : '' }}" href="{{ route('admin-audit-log', ['tab' => 'sessions']) }}"><i class="bi bi-laptop me-1"></i>Signed-in devices</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'apps' ? 'active' : '' }}" href="{{ route('admin-audit-log', ['tab' => 'apps']) }}"><i class="bi bi-phone-vibrate me-1"></i>Authenticator apps</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'help' ? 'active' : '' }}" href="{{ route('admin-audit-log', ['tab' => 'help']) }}"><i class="bi bi-life-preserver me-1"></i>Login help code</a></li>
</ul>

@if($tab === 'sessions')
<div class="al-card">
    <p class="small text-muted">Browsers signed in to a panel and active in the last 30 days. "Sign out" ends that browser's session at its next click.</p>
    <div class="table-responsive">
    <table class="table table-hover al-table mb-0">
        <thead><tr><th>Panel</th><th>Account</th><th>Device</th><th>IP</th><th>Signed in</th><th>Last active</th><th></th></tr></thead>
        <tbody>
        @forelse($sessions as $s)
            <tr>
                <td>{{ $panel[$s->guard] ?? $s->guard }}</td>
                <td class="text-break">{{ $people[$s->guard . '|' . $s->user_id] ?? '#' . $s->user_id }}</td>
                <td>{{ $s->device }} @if((int) $s->id === (int) $mySession)<span class="badge bg-success-subtle text-success">You</span>@endif</td>
                <td>{{ $s->ip_address }}</td>
                <td class="text-nowrap">{{ $ist($s->created_at) }}</td>
                <td class="text-nowrap">{{ $ist($s->last_seen_at) }}</td>
                <td class="text-nowrap">
                    @if((int) $s->id !== (int) $mySession)
                    <form method="POST" action="{{ route('admin-session-end', $s->id) }}" class="d-inline" onsubmit="return confirm('Sign out this session?')">@csrf<button class="btn btn-sm btn-outline-secondary">Sign out</button></form>
                    @endif
                    <form method="POST" action="{{ route('admin-user-signout', [$s->guard, $s->user_id]) }}" class="d-inline" onsubmit="return confirm('Sign this account out on every device?')">@csrf<button class="btn btn-sm btn-outline-danger" title="Sign out everywhere"><i class="bi bi-box-arrow-right"></i> All</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No signed-in session recorded yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@elseif($tab === 'apps')
<div class="al-card">
    <p class="small text-muted">Accounts that sign in with an authenticator app. If someone lost their phone and their recovery codes, turn the app off here; they then get an emailed code at the next sign-in and can set the app up again.</p>
    <div class="table-responsive">
    <table class="table table-hover al-table mb-0">
        <thead><tr><th>Panel</th><th>Account</th><th>Turned on</th><th>Last used</th><th>Recovery codes left</th><th></th></tr></thead>
        <tbody>
        @forelse($apps as $a)
            <tr>
                <td>{{ $panel[$a->guard] ?? $a->guard }}</td>
                <td>{{ $people[$a->guard . '|' . $a->user_id] ?? '#' . $a->user_id }}</td>
                <td>{{ $ist($a->confirmed_at) }}</td>
                <td>{{ $ist($a->last_used_at) }}</td>
                <td>{{ \App\Support\PanelSecurity::recoveryLeft($a) }}</td>
                <td><form method="POST" action="{{ route('admin-app-off', [$a->guard, $a->user_id]) }}" onsubmit="return confirm('Turn off the authenticator app for this account?')">@csrf<button class="btn btn-sm btn-outline-danger">Turn off</button></form></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Nobody uses an authenticator app yet. Each person turns it on from their own Security page.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@else
<div class="al-card mb-3">
    @if($emailCodes)
        <h2 class="h6 fw-bold">Email code not arriving? Give a one-time help code</h2>
        <p class="small text-muted mb-3">When an admin, study centre or staff member cannot get the emailed code (email blocked, in spam, mailbox full), make a help code here and tell it to them <b>by phone</b>. They sign in with their password as usual, then type the help code in the code box. It works <b>once</b>, for {{ \App\Support\PanelSecurity::helpMinutes() }} minutes, and only for that account. Every help code is written to the audit log.</p>
    @else
        <h2 class="h6 fw-bold">Phone lost? Give a one-time help code</h2>
        <p class="small text-muted mb-3">Emailed codes are <b>switched off</b> on this site, so a help code is for someone whose <b>authenticator phone</b> is lost or broken and whose recovery codes are gone. Make one here and tell it to them <b>by phone</b>. They sign in with their password as usual, then type the help code in the code box. It works <b>once</b>, for {{ \App\Support\PanelSecurity::helpMinutes() }} minutes, and only for that account. Every help code is written to the audit log. Anyone with <b>no</b> authenticator app needs no help code &mdash; their password already signs them in on its own.</p>
    @endif
    @if($h = session('help_code'))
    <div class="alert alert-success">
        <div class="small">Help code for <b>{{ $h['who'] }}</b> ({{ $h['panel'] }}, {{ $h['email'] }}) — valid once, until {{ $h['until'] }} IST:</div>
        <div class="al-code my-2">{{ $h['code'] }}</div>
        <div class="small">Tell it by phone only. Do not send it to the same email that is not working.</div>
    </div>
    @endif
    <form method="POST" action="{{ route('admin-login-help-code') }}" class="row g-2 align-items-end" autocomplete="off">@csrf
        <div class="col-md-3"><label class="form-label small">Panel</label>
            <select name="guard" class="form-select">
                @foreach(['center' => 'Study centre', 'admin' => 'Admin', 'staff' => 'Staff'] as $k => $v)<option value="{{ $k }}" @selected(old('guard') === $k)>{{ $v }}</option>@endforeach
            </select></div>
        <div class="col-md-6"><label class="form-label small">Login email of the account</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="centre@example.com"></div>
        <div class="col-md-3"><button class="btn btn-brand w-100"><i class="bi bi-key me-1"></i>Make help code</button></div>
    </form>
</div>
<div class="al-card small text-muted">
    <b>{{ $emailCodes ? 'Other ways in when email fails:' : 'Other ways in:' }}</b>
    <ul class="mb-0 mt-1">
        <li><b>Authenticator app</b> (Google Authenticator / Microsoft Authenticator): each person turns it on from <a href="{{ route('panel-security') }}">My 2-step login</a>. Then no email is needed at all, and they also get 10 recovery codes.</li>
        <li><b>Trust this device</b>: on the code screen, tick "Trust this device for {{ \App\Support\PanelSecurity::TRUST_DAYS }} days" on your own computer — that browser then signs in without a code. "Sign out everywhere" or a password change cancels it.</li>
        <li>If the <b>main admin</b> is locked out, the server can make a help code too: <code>php artisan panel:help-code admin your@email</code>.</li>
        @unless($emailCodes)
        <li class="text-danger">Emailed codes are off, so an account with no authenticator app has <b>no second step at all</b> &mdash; its password is the only thing in the way. Ask each admin and centre to turn the app on from <a href="{{ route('panel-security') }}">My 2-step login</a>.</li>
        @endunless
    </ul>
</div>
@endif
</x-panel-page>
