{{-- Plain page shell for panel pages (admin Online Exam pages, staff portal): no public header,
     footer, WhatsApp button or copy guard. Not indexed. --}}
@props(['title' => 'Panel', 'back' => null, 'backLabel' => 'Back'])
@if(request()->header('X-Embed') === '1')
{{-- Loaded inside the admin dashboard (Online Exam menu): content only. --}}
<div class="oe-embed" data-oe-url="{{ url()->full() }}">
    <style>
        .oe-embed .pp-card { background: #fff; border-radius: 14px; box-shadow: 0 8px 24px rgba(122,2,2,.08); padding: 20px; }
        .oe-embed .pp-card h2 { font-size: 18px; font-weight: 800; color: #7A0202; }
        .oe-embed .btn-brand { background: #7A0202; color: #FBD13A; font-weight: 700; }
        .oe-embed .btn-brand:hover { background: #5c0101; color: #FBD13A; }
        .oe-embed .table thead th { font-size: 13px; color: #7A0202; white-space: nowrap; }
        .oe-embed .table td { font-size: 14px; vertical-align: middle; }
        .oe-embed .badge-role { background: #F9EFC8; color: #7A0202; font-weight: 700; }
        .oe-embed .row.g-3 { margin-left: -.5rem; margin-right: -.5rem; row-gap: 1rem; }
        .oe-embed .row.g-3 > * { padding-left: .5rem !important; padding-right: .5rem !important; }
    </style>
    <h2 class="main-font fw-bold mb-3" style="color:#7A0202;font-size:1.35rem;">{{ $title }}</h2>
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    @if(session('failed'))<div class="alert alert-danger" role="alert">{{ session('failed') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    {{ $slot }}
</div>
@else
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | {{ config('organization.name.en') }}</title>
    <link rel="icon" href="{{ asset('assets/images/logo-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: Montserrat, sans-serif; background: #F9EFC8; color: #2b1a1a; }
        .pp-top { background: #fff8e1; border-bottom: 1px solid rgba(122,2,2,.12); }
        .pp-top .pp-logo { width: 48px; height: auto; }
        .pp-title { color: #7A0202; font-weight: 800; }
        .pp-card { background: #fff; border-radius: 14px; box-shadow: 0 8px 24px rgba(122,2,2,.08); padding: 20px; }
        .pp-card h2 { font-size: 18px; font-weight: 800; color: #7A0202; }
        .btn-brand { background: #7A0202; color: #FBD13A; font-weight: 700; }
        .btn-brand:hover { background: #5c0101; color: #FBD13A; }
        .table thead th { font-size: 13px; color: #7A0202; white-space: nowrap; }
        .table td { font-size: 14px; vertical-align: middle; }
        .badge-role { background: #F9EFC8; color: #7A0202; font-weight: 700; }
        :focus-visible { outline: 3px solid #7A0202; outline-offset: 2px; }
    </style>
</head>
<body>
    <header class="pp-top">
        <div class="container-xl d-flex align-items-center gap-3 py-2 px-3">
            <img src="{{ asset('assets/images/logo-web.png') }}" alt="" class="pp-logo" width="48" height="44">
            <x-org-name variant="header" />
            <div class="ms-auto d-flex gap-2 align-items-center"><x-notification-bell />{{ $actions ?? '' }}
                @if($back)<a href="{{ $back }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>{{ $backLabel }}</a>@endif
            </div>
        </div>
    </header>
    <main class="container-xl px-3 py-4">
        <h1 class="pp-title h3 mb-3">{{ $title }}</h1>
        @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
        @if(session('failed'))<div class="alert alert-danger" role="alert">{{ session('failed') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        {{ $slot }}
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endif
