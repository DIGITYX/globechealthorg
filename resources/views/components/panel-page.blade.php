{{-- Plain page shell for panel pages (admin Online Exam pages, staff portal): no public header,
     footer, WhatsApp button or copy guard. Not indexed. --}}
@props(['title' => 'Panel', 'back' => null, 'backLabel' => 'Back'])
@if(request()->header('X-Embed') === '1')
{{-- Loaded inside the admin dashboard (Online Exam menu): content only. --}}
<div class="oe-embed" data-oe-url="{{ url()->full() }}">
    <style>
        .oe-embed .pp-card { background: #fff; border-radius: 14px; box-shadow: 0 8px 24px rgba({{ brand_rgb('primary', '122,2,2') }},.08); padding: 20px; }
        .oe-embed .pp-card h2 { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7A0202') }}; }
        .oe-embed .btn-brand { background: {{ brand('primary', '#7A0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; }
        .oe-embed .btn-brand:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        .oe-embed .table thead th { font-size: 13px; color: {{ brand('primary', '#7A0202') }}; white-space: nowrap; }
        .oe-embed .table td { font-size: 14px; vertical-align: middle; }
        .oe-embed .badge-role { background: {{ brand('soft', '#F9EFC8') }}; color: {{ brand('primary', '#7A0202') }}; font-weight: 700; }
        .oe-embed .row.g-3 { margin-left: -.5rem; margin-right: -.5rem; row-gap: 1rem; }
        .oe-embed .row.g-3 > * { padding-left: .5rem !important; padding-right: .5rem !important; }
    </style>
    <h2 class="main-font fw-bold mb-3" style="color:{{ brand('primary', '#7A0202') }};font-size:1.35rem;">{{ $title }}</h2>
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    @if(session('failed'))<div class="alert alert-danger" role="alert">{{ session('failed') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    {{ $slot }}
</div>
@else
<!DOCTYPE html>
<html lang="en">
<head>
    @if(brand_tenant())<style>:root{--brand-primary:{{ brand('primary', '#7A0202') }};--brand-accent:{{ brand('accent', '#FBD13A') }};--brand-primary-dark:{{ brand('primary_dark', '#5c0101') }};--brand-soft:{{ brand('soft', '#F9EFC8') }};--brand-orange:{{ brand('orange', '#F39A2B') }};--brand-text-alt:{{ brand('text_alt', '#8a3b00') }};--brand-primary-rgb:{{ brand_rgb('primary', '122, 2, 2') }};--brand-accent-rgb:{{ brand_rgb('accent', '251, 209, 58') }};--brand-primary-light:{{ brand_mix(brand('primary', '#7A0202'), '#FFFFFF', 0.18) }};--brand-primary-deep-rgb:{{ brand_rgb('primary_dark', '60, 0, 0') }}}</style>@endif<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | {{ config('organization.name.en') }}</title>
    <link rel="icon" href="{{ brand_asset('assets/images/logo-icon.png') }}">
    <link rel="stylesheet" href="/lib/bootstrap/5.3.3/bootstrap.min.css">
    <link rel="stylesheet" href="/lib/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    {{-- Montserrat is self-hosted (/lib/fonts/files, variable 100-900, normal + italic,
         latin + latin-ext), so it covers the 400-800 weights this page uses. Loading it
         from fonts.googleapis.com cost a third-party DNS + TCP + TLS handshake before
         first paint on every panel page, Analytics included. --}}
    <link href="/lib/fonts/fonts.css" rel="stylesheet">
    <style>
        body { font-family: Montserrat, sans-serif; background: {{ brand('soft', '#F9EFC8') }}; color: #2b1a1a; }
        .pp-top { background: #fff8e1; border-bottom: 1px solid rgba({{ brand_rgb('primary', '122,2,2') }},.12); }
        .pp-top .pp-logo { width: 48px; height: auto; }
        .pp-title { color: {{ brand('primary', '#7A0202') }}; font-weight: 800; }
        .pp-card { background: #fff; border-radius: 14px; box-shadow: 0 8px 24px rgba({{ brand_rgb('primary', '122,2,2') }},.08); padding: 20px; }
        .pp-card h2 { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7A0202') }}; }
        .btn-brand { background: {{ brand('primary', '#7A0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; }
        .btn-brand:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        .table thead th { font-size: 13px; color: {{ brand('primary', '#7A0202') }}; white-space: nowrap; }
        .table td { font-size: 14px; vertical-align: middle; }
        .badge-role { background: {{ brand('soft', '#F9EFC8') }}; color: {{ brand('primary', '#7A0202') }}; font-weight: 700; }
        :focus-visible { outline: 3px solid {{ brand('primary', '#7A0202') }}; outline-offset: 2px; }
    </style>
    <x-panel-head />
</head>
<body>
    <header class="pp-top">
        <div class="container-xl d-flex align-items-center gap-3 py-2 px-3">
            <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="" class="pp-logo" width="48" height="44">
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
    <footer class="text-center py-3 border-top bg-white"><x-digityx-credit variant="light" /></footer>
    <script src="/lib/bootstrap/5.3.3/bootstrap.bundle.min.js"></script>
<x-panel-search />
<x-panel-app />
</body>
</html>
@endif
