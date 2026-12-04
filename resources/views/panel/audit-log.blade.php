<x-panel-page title="Security & audit log" :back="route('admindashboard')" back-label="Admin panel">
@php
    $ist = fn ($t) => $t ? \Illuminate\Support\Carbon::parse($t, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i:s A') : '—';
    $dev = fn ($ua) => \App\Support\StudentDevice::label((string) $ua);
    $tone = fn ($a) => str_ends_with($a, '.failed') ? 'danger' : (str_ends_with($a, '.success') ? 'success' : (str_contains($a, '.security.') || str_ends_with($a, 'new_device') ? 'warning' : 'secondary'));
    $panel = ['admin' => 'Admin', 'center' => 'Centre', 'staff' => 'Staff'];
    $tab = $f['tab'];
@endphp
<style>
    .al-card { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); padding:16px 18px; }
    .al-kpi .v { font-size:1.5rem; font-weight:800; color:{{ brand('primary', '#7A0202') }}; }
    .al-kpi .l { font-size:.8rem; color:#777; }
    .al-table td, .al-table th { font-size:.85rem; vertical-align:middle; }
    .al-meta { font-family:ui-monospace,Consolas,monospace; font-size:.75rem; color:#666; max-width:280px; word-break:break-all; }
    .nav-pills .nav-link.active { background:{{ brand('primary', '#7A0202') }}; color:{{ brand('accent', '#FBD13A') }}; }
    .nav-pills .nav-link { color:{{ brand('primary', '#7A0202') }}; }
</style>

<div class="row g-3 mb-3 al-kpi">
    <div class="col-6 col-md-3"><div class="al-card"><div class="v">{{ number_format($stats['today']) }}</div><div class="l">Events today</div></div></div>
    <div class="col-6 col-md-3"><div class="al-card"><div class="v {{ $stats['failed24'] > 20 ? 'text-danger' : '' }}">{{ number_format($stats['failed24']) }}</div><div class="l">Failed sign-ins (24 h)</div></div></div>
    <div class="col-6 col-md-3"><div class="al-card"><div class="v">{{ number_format($stats['sessions']) }}</div><div class="l">Signed-in panel sessions</div></div></div>
    <div class="col-6 col-md-3"><div class="al-card"><div class="v">{{ number_format($stats['apps']) }}</div><div class="l">Using an authenticator app</div></div></div>
</div>

<ul class="nav nav-pills mb-3 gap-1">
    <li class="nav-item"><a class="nav-link {{ $tab === 'log' ? 'active' : '' }}" href="{{ route('admin-audit-log') }}"><i class="bi bi-journal-text me-1"></i>Audit log</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'sessions' ? 'active' : '' }}" href="{{ route('admin-audit-log', ['tab' => 'sessions']) }}"><i class="bi bi-laptop me-1"></i>Signed-in sessions</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab === 'apps' ? 'active' : '' }}" href="{{ route('admin-audit-log', ['tab' => 'apps']) }}"><i class="bi bi-phone-vibrate me-1"></i>Authenticator apps</a></li>
    <li class="nav-item ms-auto"><a class="nav-link" href="{{ route('panel-security') }}"><i class="bi bi-shield-lock me-1"></i>My security</a></li>
</ul>

@if($tab === 'log')
<div class="al-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label small mb-0">Search</label><input name="q" value="{{ $f['q'] }}" class="form-control form-control-sm" placeholder="Email, IP, action…"></div>
        <div class="col-6 col-md-2"><label class="form-label small mb-0">Panel</label><select name="type" class="form-select form-select-sm"><option value="">All</option>@foreach($types as $t)<option value="{{ $t }}" @selected($f['type'] === $t)>{{ $panel[$t] ?? $t }}</option>@endforeach</select></div>
        <div class="col-6 col-md-3"><label class="form-label small mb-0">Result</label><select name="result" class="form-select form-select-sm"><option value="">All</option>
            @foreach(['success' => 'Successful sign-ins', 'failed' => 'Failed', 'new_device' => 'New device', 'security' => 'Security changes', 'logout' => 'Sign-outs'] as $k => $v)<option value="{{ $k }}" @selected($f['result'] === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label small mb-0">Action</label><select name="action" class="form-select form-select-sm"><option value="">All</option>@foreach($actions as $a)<option @selected($f['action'] === $a)>{{ $a }}</option>@endforeach</select></div>
        <div class="col-6 col-md-3"><label class="form-label small mb-0">From</label><input type="date" name="from" value="{{ $f['from'] }}" class="form-control form-control-sm"></div>
        <div class="col-6 col-md-3"><label class="form-label small mb-0">To</label><input type="date" name="to" value="{{ $f['to'] }}" class="form-control form-control-sm"></div>
        <div class="col-md-2 d-flex gap-1"><button class="btn btn-sm btn-dark w-100"><i class="bi bi-funnel me-1"></i>Filter</button></div>
    </form>
    <div class="d-flex justify-content-between align-items-center mt-2 small">
        <span class="text-muted">{{ number_format($logs->total()) }} event(s){{ array_filter(\Illuminate\Support\Arr::except($f, 'tab')) ? ' match' : '' }}
            @if(array_filter(\Illuminate\Support\Arr::except($f, 'tab'))) · <a href="{{ route('admin-audit-log') }}">clear filters</a>@endif</span>
        <a class="btn btn-sm btn-outline-secondary" href="{{ request()->fullUrlWithQuery(['export' => 'csv', 'page' => null]) }}"><i class="bi bi-download me-1"></i>CSV</a>
    </div>
</div>

@if($topIps->isNotEmpty())
<div class="small mb-2 text-muted">Most failed sign-ins in the last 7 days:
    @foreach($topIps as $ip)<a class="badge bg-danger-subtle text-danger text-decoration-none me-1" href="{{ route('admin-audit-log', ['q' => $ip->ip_address, 'result' => 'failed']) }}">{{ $ip->ip_address }} ({{ $ip->n }})</a>@endforeach</div>
@endif

<div class="al-card">
    <div class="table-responsive">
    <table class="table table-hover al-table mb-0">
        <thead><tr><th>Time (IST)</th><th>Panel</th><th>Who</th><th>Action</th><th>IP / device</th><th>Details</th></tr></thead>
        <tbody>
        @forelse($logs as $l)
            <tr>
                <td class="text-nowrap">{{ $ist($l->created_at) }}</td>
                <td>{{ $panel[$l->user_type] ?? $l->user_type }}</td>
                <td class="text-break">{{ $l->email ?: '—' }}@if($l->user_id)<div class="small text-muted">#{{ $l->user_id }}</div>@endif</td>
                <td><span class="badge bg-{{ $tone($l->action) }}-subtle text-{{ $tone($l->action) }}">{{ $l->action }}</span></td>
                <td><a href="{{ route('admin-audit-log', ['q' => $l->ip_address]) }}" class="text-decoration-none">{{ $l->ip_address }}</a><div class="small text-muted">{{ $dev($l->user_agent) }}</div></td>
                <td class="al-meta">{{ $l->meta && $l->meta !== '[]' ? \Illuminate\Support\Str::limit(preg_replace('/"session_id":"[^"]*",?/', '', (string) $l->meta), 160) : '' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No events match these filters.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="mt-2">{{ $logs->links('pagination::bootstrap-5') }}</div>
</div>
@elseif($tab === 'sessions')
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
@else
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
@endif
</x-panel-page>
