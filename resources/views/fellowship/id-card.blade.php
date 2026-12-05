{{-- Fellowship ID Card, CR80 landscape (85.6 × 54 mm). Shown in a frame on the fellow's page (admin) and printed from there. --}}
@php
    $F = \App\Support\Fellowship::class;
    $d = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('d M Y') : '—';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <title>Fellowship ID Card — {{ $fellow->name }} — {{ $fellow->fellow_no }}</title>
    <link rel="stylesheet" href="{{ asset('lib/fonts/cert/cert-fonts.css') }}">
    <style>
        @page { size: 85.6mm 54mm; margin: 0; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        html, body { margin: 0; padding: 0; background: #e9e4da; }
        :root { --m: #6b0d12; --g: #c99a3a; --g2: #f1d98d; --green: #0f5a35; --cream: #fffaf0; --ink: #2a1c16; }
        .card { width: 85.6mm; height: 54mm; position: relative; overflow: hidden; background: var(--cream); transform-origin: 0 0; color: var(--ink); font-family: 'Lora', Georgia, serif; display: flex; flex-direction: column; }
        .card::before { content: ''; position: absolute; inset: 0; background: url('{{ brand_asset('assets/images/logo.png') }}') 55% 60% / 30mm no-repeat; opacity: .06; }
        .hd { position: relative; height: 14.2mm; background: linear-gradient(120deg, #57080c, var(--m) 55%, #8e1a1f); border-bottom: .55mm solid var(--g); display: flex; align-items: center; padding: 0 2mm; gap: 1.6mm; }
        .hd .logo { width: 10.4mm; height: 10.4mm; border-radius: 50%; background: #fff; padding: .5mm; object-fit: contain; flex: none; border: .3mm solid var(--g2); }
        .hd .t { flex: 1; text-align: center; color: #fff; min-width: 0; }
        .hd .o { font: 700 2.55mm/1.05 'Oswald', sans-serif; letter-spacing: .05mm; text-transform: uppercase; }
        .hd .tg { font: italic 400 1.18mm/1.25 'Lora', serif; color: var(--g2); margin-top: .3mm; }
        .hd .rb { display: inline-block; margin-top: .6mm; padding: .25mm 3mm; font: 700 1.75mm 'Oswald', sans-serif; letter-spacing: .35mm; color: #3a2405; background: linear-gradient(180deg, #f6e3a1, #d0a744 60%, #b8892d); border-radius: .4mm; }
        .hd .shield { width: 9.6mm; height: 11mm; flex: none; }
        .bd { flex: 1; position: relative; display: grid; grid-template-columns: 17mm 1fr 15.5mm; gap: 1.8mm; padding: 1.7mm 2mm 1mm; }
        .ph { width: 17mm; height: 21mm; border: .45mm solid var(--g); outline: .2mm solid var(--m); outline-offset: .3mm; background: #f3ead6; overflow: hidden; }
        .ph img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .mid { min-width: 0; }
        .nm { font: 700 2.95mm/1.1 'Playfair Display', Georgia, serif; color: var(--m); text-transform: uppercase; }
        .fl { font: 700 2.05mm/1.2 'Oswald', sans-serif; color: var(--green); letter-spacing: .15mm; margin-top: .3mm; }
        .ds { font: italic 500 1.55mm/1.2 'Lora', serif; color: #4b3a30; margin-top: .2mm; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .mid table { border-collapse: collapse; margin-top: .9mm; font-size: 1.56mm; line-height: 1.32; width: 100%; }
        .mid th { text-align: left; font-weight: 700; color: var(--m); white-space: nowrap; padding: 0 .8mm 0 0; width: 17mm; }
        .mid td { padding: 0; white-space: nowrap; }
        .mid td::before { content: ': '; color: var(--m); font-weight: 700; }
        .qr { text-align: center; }
        .qr .box { width: 14.4mm; height: 14.4mm; background: #fff; padding: .6mm; border: .3mm solid var(--g); margin: 0 auto; }
        .qr .box svg { width: 100%; height: 100%; display: block; }
        .qr .code { font: 700 1.6mm 'Oswald', sans-serif; color: var(--m); letter-spacing: .12mm; margin-top: .3mm; }
        .qr .sv { font-size: 1.25mm; color: #5c4a3f; }
        .sig { position: absolute; right: 2mm; bottom: .6mm; width: 17mm; text-align: center; }
        .sig img { max-height: 4.2mm; max-width: 16mm; display: block; margin: 0 auto -.3mm; }
        .sig .ln { border-top: .2mm solid var(--ink); font-size: 1.2mm; padding-top: .2mm; color: var(--m); font-style: italic; }
        .ft { height: 9mm; background: linear-gradient(120deg, #0b4529, var(--green)); border-top: .5mm solid var(--g); color: #fff; text-align: center; padding: .55mm 2mm 0; font-size: 1.28mm; line-height: 1.32; }
        .ft .mt { font: 700 1.42mm 'Oswald', sans-serif; letter-spacing: .2mm; color: var(--g2); text-transform: uppercase; margin-top: .15mm; }
        .revoked { position: absolute; left: 50%; top: 52%; transform: translate(-50%, -50%) rotate(-18deg); font: 700 9mm 'Oswald', sans-serif; color: rgba(190,0,0,.3); border: .6mm solid rgba(190,0,0,.3); padding: 0 2mm; letter-spacing: 1mm; }
        @media screen { body { overflow: hidden; } }
        @media print { html, body { background: none; } .card { transform: none !important; } }
    </style>
</head>
<body>
<div class="card" id="card">
    <div class="hd">
        <img class="logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ $org }} logo">
        <div class="t">
            <div class="o">{{ $org }} ({{ $short }})</div>
            <div class="tg">{{ $s['tagline'] }}</div>
            <span class="rb">FELLOWSHIP ID CARD</span>
        </div>
        <svg class="shield" viewBox="0 0 100 116" aria-hidden="true">
            <path d="M50 4 L90 16 V50 C90 78 72 96 50 108 C28 96 10 78 10 50 V16 Z" fill="#f1d98d"/>
            <path d="M50 11 L83 21 V50 C83 73 68 88 50 99 C32 88 17 73 17 50 V21 Z" fill="#6b0d12"/>
            <g fill="none" stroke="#f1d98d" stroke-width="3" stroke-linecap="round">
                <path d="M30 78 C22 66 22 50 28 38"/><path d="M70 78 C78 66 78 50 72 38"/>
            </g>
            <g fill="#f1d98d">
                <ellipse cx="25" cy="64" rx="4" ry="2" transform="rotate(-60 25 64)"/><ellipse cx="25" cy="52" rx="4" ry="2" transform="rotate(-80 25 52)"/><ellipse cx="29" cy="74" rx="4" ry="2" transform="rotate(-35 29 74)"/>
                <ellipse cx="75" cy="64" rx="4" ry="2" transform="rotate(60 75 64)"/><ellipse cx="75" cy="52" rx="4" ry="2" transform="rotate(80 75 52)"/><ellipse cx="71" cy="74" rx="4" ry="2" transform="rotate(35 71 74)"/>
                <path d="M46 34 h8 v8 h8 v8 h-8 v8 h-8 v-8 h-8 v-8 h8 z"/>
            </g>
            <text x="50" y="80" text-anchor="middle" font-family="Oswald, sans-serif" font-weight="700" font-size="13" fill="#fff">{{ $short }}</text>
        </svg>
    </div>

    <div class="bd">
        <div class="ph">@if($photo)<img src="{{ $photo }}" alt="Photograph of {{ $fellow->name }}">@endif</div>
        <div class="mid">
            <div class="nm">{{ $fellow->name }}</div>
            <div class="fl">FELLOW (F{{ $short }})</div>
            @if($fellow->designation)<div class="ds">{{ $fellow->designation }}</div>@endif
            <table>
                <tr><th scope="row">Fellowship ID</th><td>{{ $fellow->fellow_no }}</td></tr>
                <tr><th scope="row">Date of Fellowship</th><td>{{ $d($fellow->conferred_on) }}</td></tr>
                <tr><th scope="row">Date of Birth</th><td>{{ $d($fellow->dob) }}</td></tr>
                <tr><th scope="row">Membership No.</th><td>{{ $fellow->membership_no ?: '—' }}</td></tr>
                <tr><th scope="row">Valid Upto</th><td>{{ $fellow->card_valid_until ? $d($fellow->card_valid_until) : $fellow->certificate_valid }}</td></tr>
            </table>
        </div>
        <div class="qr">
            <div class="box">{!! $qr !!}</div>
            <div class="code">{{ $F::shortCode($fellow) }}</div>
            <div class="sv">Scan to Verify</div>
        </div>
        <div class="sig">
            @if($cardSign && $cardSign['image'])<img src="{{ $cardSign['image'] }}" alt="Authorised signature">@endif
            <div class="ln">Authorised Signatory</div>
        </div>
    </div>

    <div class="ft">
        <div>{{ $addressShort }}</div>
        <div>{{ $website }} &nbsp;|&nbsp; {{ $email }} &nbsp;|&nbsp; {{ $phone }}</div>
        <div class="mt">{{ $s['card_motto'] }}</div>
    </div>
    @if($fellow->status === 'revoked')<div class="revoked" aria-label="Revoked">REVOKED</div>@endif
</div>
<script>
    (function () {
        var c = document.getElementById('card');
        function fit() { var k = window.innerWidth / c.offsetWidth; c.style.transform = 'scale(' + k + ')'; }
        window.addEventListener('resize', fit); fit();
        window.addEventListener('beforeprint', function () { c.style.transform = ''; });
        window.addEventListener('afterprint', fit);
    })();
</script>
</body>
</html>
