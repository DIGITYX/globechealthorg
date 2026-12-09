@props(['title' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Platform' }} · Institute Platform</title>
    <link href="/lib/bootstrap/5.3.3/bootstrap.min.css" rel="stylesheet">
    <link href="/lib/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --pf-ink: #0f172a; --pf-muted: #64748b; --pf-line: #e2e8f0; --pf-bg: #f6f7fb; --pf-brand: #4338ca; --pf-brand-2: #6366f1; }
        body { font-family: Inter, system-ui, sans-serif; background: var(--pf-bg); color: var(--pf-ink); }
        .pf-top { background: var(--pf-ink); color: #fff; }
        .pf-top a { color: #cbd5e1; text-decoration: none; padding: 6px 10px; border-radius: 8px; font-weight: 500; }
        .pf-top a.active, .pf-top a:hover { background: rgba(255,255,255,.1); color: #fff; }
        .pf-brand { font-weight: 800; letter-spacing: .2px; color: #fff !important; }
        .pf-card { background: #fff; border: 1px solid var(--pf-line); border-radius: 14px; padding: 20px; }
        .pf-card h2 { font-size: 17px; font-weight: 700; margin-bottom: 12px; }
        .pf-k .l { font-size: 12px; color: var(--pf-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .pf-k .v { font-size: 26px; font-weight: 800; }
        .btn-pf { background: var(--pf-brand); color: #fff; font-weight: 600; }
        .btn-pf:hover { background: #3730a3; color: #fff; }
        .table thead th { font-size: 12px; color: var(--pf-muted); text-transform: uppercase; letter-spacing: .04em; font-weight: 600; }
        .badge-st-active { background: #dcfce7; color: #166534; } .badge-st-trial { background: #e0e7ff; color: #3730a3; }
        .badge-st-suspended { background: #fee2e2; color: #991b1b; } .badge-st-cancelled { background: #f1f5f9; color: #475569; }
        .swatch { width: 18px; height: 18px; border-radius: 5px; display: inline-block; vertical-align: middle; border: 1px solid rgba(0,0,0,.1); }
    </style>
</head>
<body>
@auth('platform')
<header class="pf-top">
    <div class="container-xl d-flex flex-wrap align-items-center gap-2 py-2 px-3">
        <a href="{{ route('platform') }}" class="pf-brand me-3"><i class="bi bi-buildings me-1"></i>Institute Platform</a>
        <a href="{{ route('platform') }}" class="{{ request()->routeIs('platform', 'platform-tenant*') ? 'active' : '' }}">Institutes</a>
        <a href="{{ route('platform-plans') }}" class="{{ request()->routeIs('platform-plans') ? 'active' : '' }}">Plans</a>
        <a href="{{ route('platform-settings') }}" class="{{ request()->routeIs('platform-settings') ? 'active' : '' }}">Settings</a>
        <span class="ms-auto small text-secondary d-none d-md-inline">{{ auth('platform')->user()->email }}</span>
        <form method="POST" action="{{ route('platform-logout') }}" class="m-0">@csrf<button class="btn btn-sm btn-outline-light">Sign out</button></form>
    </div>
</header>
@endauth
<main class="container-xl px-3 py-4">
    @if($title)<h1 class="h3 fw-bold mb-3">{{ $title }}</h1>@endif
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    @if(session('failed'))<div class="alert alert-danger" role="alert">{{ session('failed') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    {{ $slot }}
</main>
<footer class="text-center py-3 border-top bg-white"><x-digityx-credit variant="light" /></footer>
<script src="/lib/bootstrap/5.3.3/bootstrap.bundle.min.js"></script>
</body>
</html>
