{{-- Fellowship Certificate, A4 portrait. Shown in a frame on the fellow's page (admin) and printed from there. --}}
@php
    $F = \App\Support\Fellowship::class;
    $orgUp = mb_strtoupper($org) . ' (' . $short . ')';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <title>Fellowship Certificate — {{ $fellow->name }} — {{ $fellow->certificate_no }}</title>
    <link rel="stylesheet" href="{{ asset('lib/fonts/cert/cert-fonts.css') }}">
    <style>
        @page { size: A4 portrait; margin: 0; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        html, body { margin: 0; padding: 0; background: #e9e4da; }
        :root { --m: #6b0d12; --m2: #8e1a1f; --g: #b8892d; --g2: #e3c46f; --cream: #fffaf0; --ink: #2c1d16; }
        .sheet { width: 210mm; height: 297mm; position: relative; overflow: hidden; background: var(--cream); transform-origin: 0 0; color: var(--ink); font-family: 'Lora', Georgia, serif; }
        .sheet::before { content: ''; position: absolute; inset: 0; background:
            radial-gradient(ellipse at 50% 45%, rgba(227,196,111,.16), rgba(255,250,240,0) 60%),
            repeating-linear-gradient(45deg, rgba(184,137,45,.035) 0 1px, transparent 1px 7px); }
        .frame-out { position: absolute; inset: 5mm; border: 3.2mm solid var(--m); }
        .frame-gold { position: absolute; inset: 9.2mm; border: .6mm solid var(--g); }
        .frame-in { position: absolute; inset: 10.4mm; border: .25mm solid var(--g); }
        .corner { position: absolute; width: 30mm; height: 30mm; }
        .corner.tl { top: 6.5mm; left: 6.5mm; } .corner.tr { top: 6.5mm; right: 6.5mm; transform: scaleX(-1); }
        .corner.bl { bottom: 6.5mm; left: 6.5mm; transform: scaleY(-1); } .corner.br { bottom: 6.5mm; right: 6.5mm; transform: scale(-1); }
        .wm { position: absolute; left: 50%; top: 52%; width: 120mm; height: 120mm; transform: translate(-50%, -50%); opacity: .055; background: url('{{ brand_asset('assets/images/logo.png') }}') center / contain no-repeat; }
        .content { position: absolute; inset: 14mm 15mm 12mm; display: flex; flex-direction: column; }
        .main { flex: 1; display: flex; flex-direction: column; justify-content: space-evenly; }

        .topline { display: flex; justify-content: flex-end; padding-right: 9mm; font: 600 2.7mm 'Lora', serif; color: var(--m); margin-bottom: 1mm; }
        .topline b { font-family: 'Oswald', sans-serif; font-weight: 500; letter-spacing: .2mm; margin-left: 1.2mm; }
        .head { display: flex; align-items: center; gap: 4mm; }
        .head .logo { width: 25mm; height: 25mm; object-fit: contain; flex: none; }
        .head .txt { flex: 1; text-align: center; }
        .head .txt { padding-right: 3mm; }
        .head h1 { margin: 0; font: 700 6.2mm/1.05 'Oswald', sans-serif; color: var(--m); letter-spacing: .15mm; text-transform: uppercase; }
        .head .tag { font: italic 500 3.1mm 'Lora', serif; color: var(--g); margin-top: 1mm; }
        .head .addr { font-size: 2.55mm; margin-top: .8mm; color: #3c2a22; }
        .head .web { font-size: 2.55mm; margin-top: .4mm; color: var(--m); font-weight: 500; }
        .rule { height: 1.6mm; margin: 2.2mm 0 2.5mm; background: linear-gradient(var(--g), var(--g)) center / 100% .35mm no-repeat; position: relative; }
        .rule::after { content: '◆'; position: absolute; left: 50%; top: 50%; transform: translate(-50%, -54%); color: var(--m); font-size: 3mm; background: var(--cream); padding: 0 2mm; line-height: 1; }

        .mid { display: grid; grid-template-columns: 34mm 1fr 34mm; align-items: center; gap: 3mm; }
        .photo { width: 32mm; height: 40mm; border: .9mm solid var(--g); outline: .3mm solid var(--m); outline-offset: .6mm; background: #f3ead6; overflow: hidden; justify-self: start; }
        .photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .shield { width: 32mm; justify-self: end; }
        .title { text-align: center; }
        .orn { color: var(--g); font-size: 4mm; letter-spacing: 1.5mm; line-height: 1; }
        .title h2 { margin: 1.5mm 0 2mm; font: 800 10.4mm/1 'Playfair Display', Georgia, serif; color: var(--m); letter-spacing: .4mm; }
        .ribbon { display: inline-block; position: relative; padding: 1.6mm 9mm; font: italic 600 3.9mm 'Lora', serif; color: #3a2405; background: linear-gradient(180deg, #f1d98d, #d0a744 55%, #b8892d); box-shadow: 0 .5mm 1mm rgba(0,0,0,.18); }
        .ribbon::before, .ribbon::after { content: ''; position: absolute; top: 1.2mm; width: 5mm; height: 100%; background: #9c7222; z-index: -1; }
        .ribbon::before { left: -3.5mm; clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%, 35% 50%); }
        .ribbon::after { right: -3.5mm; clip-path: polygon(0 0, 100% 0, 65% 50%, 100% 100%, 0 100%); }

        .name { text-align: center; margin: 0 0 1mm; font: 700 9.6mm/1.1 'Playfair Display', Georgia, serif; color: var(--m); }
        .name-rule { width: 120mm; margin: 0 auto 3mm; height: .35mm; background: linear-gradient(90deg, transparent, var(--g) 15%, var(--g) 85%, transparent); }
        .body { text-align: center; font: italic 400 3.9mm/1.55 'Lora', serif; padding: 0 6mm; }
        .body .big { display: block; font: 700 7mm/1.25 'Oswald', sans-serif; font-style: normal; color: var(--m); letter-spacing: 1.2mm; margin: .6mm 0 0; }
        .body .org { display: block; font: 700 4.4mm/1.35 'Oswald', sans-serif; font-style: normal; color: var(--m); letter-spacing: .25mm; }
        .body .field { display: block; font: 700 5.2mm/1.4 'Playfair Display', serif; font-style: normal; color: var(--m2); margin: .6mm 0; }
        .body .field::before, .body .field::after { content: '—'; color: var(--g); margin: 0 2.5mm; }
        .body .honour { display: block; margin-top: 1mm; }

        .facts { display: grid; grid-template-columns: 1fr 30mm 34mm; gap: 4mm; align-items: center; }
        .facts table { border-collapse: collapse; font-size: 3.05mm; width: 100%; }
        .facts th { text-align: left; font-weight: 700; color: var(--m); padding: .65mm 0; white-space: nowrap; width: 37mm; }
        .facts td { padding: .65mm 0; border-bottom: .2mm dotted rgba(184,137,45,.7); }
        .facts td::before { content: ':'; margin-right: 1.8mm; color: var(--m); font-weight: 700; }
        .seal { width: 30mm; height: 30mm; }
        .qr { text-align: center; }
        .qr .box { width: 26mm; height: 26mm; padding: 1.3mm; margin: 0 auto; background: #fff; border: .5mm solid var(--g); }
        .qr .box svg { width: 100%; height: 100%; display: block; }
        .qr .box svg .light, .qr .box svg rect[fill="#fff"] { fill: #fff; }
        .qr .cap { font: 700 2.8mm 'Oswald', sans-serif; color: var(--m); letter-spacing: .3mm; margin-top: 1mm; text-transform: uppercase; }
        .qr .sub { font-size: 1.9mm; color: #5c4a3f; line-height: 1.3; overflow-wrap: anywhere; }

        .signs { display: flex; padding-left: 8mm; padding-right: 8mm; justify-content: space-around; align-items: flex-end; position: relative; padding-top: 2mm; }
        .sign { text-align: center; width: 52mm; position: relative; }
        .sign .img { height: 14mm; display: flex; align-items: flex-end; justify-content: center; }
        .sign .img img { max-height: 14mm; max-width: 44mm; }
        .sign .line { border-top: .35mm solid var(--ink); margin: .8mm 4mm 1mm; }
        .sign .n { font: 700 3.2mm 'Lora', serif; color: var(--ink); }
        .sign .t { font: italic 500 2.8mm 'Lora', serif; color: var(--m); }
        .stamp { position: absolute; width: 24mm; height: 24mm; object-fit: contain; opacity: .85; mix-blend-mode: multiply; }
        .foot { text-align: center; font-size: 2.3mm; color: #5c4a3f; margin-top: 2.5mm; padding-top: 1.5mm; border-top: .2mm solid rgba(184,137,45,.6); }
        .revoked { position: absolute; left: 50%; top: 48%; transform: translate(-50%, -50%) rotate(-28deg); font: 700 30mm 'Oswald', sans-serif; color: rgba(190,0,0,.22); border: 2mm solid rgba(190,0,0,.22); padding: 0 8mm; letter-spacing: 3mm; pointer-events: none; }

        @media screen { body { overflow: hidden; } }
        @media print { html, body { background: none; } .sheet { transform: none !important; } }
    </style>
</head>
<body>
<div class="sheet" id="sheet">
    <div class="wm" aria-hidden="true"></div>
    <div class="frame-out"></div><div class="frame-gold"></div><div class="frame-in"></div>
    @foreach(['tl', 'tr', 'bl', 'br'] as $c)
        <svg class="corner {{ $c }}" viewBox="0 0 100 100" aria-hidden="true">
            <g fill="none" stroke="#b8892d" stroke-linecap="round">
                <path d="M6 94 V20 Q6 6 20 6 H94" stroke-width="2.4"/>
                <path d="M14 70 V26 Q14 14 26 14 H70" stroke-width="1.2"/>
                <path d="M24 24 C40 24 44 34 38 40 C32 46 24 38 30 32 C35 27 46 30 50 40" stroke-width="1.6"/>
                <path d="M24 24 C24 40 34 44 40 38" stroke-width="1.6"/>
                <path d="M50 40 C55 52 66 54 76 50" stroke-width="1.2"/>
                <path d="M40 50 C52 55 54 66 50 76" stroke-width="1.2"/>
            </g>
            <path d="M20 20 l4 -6 l4 6 l-4 6 z" fill="#6b0d12"/>
            <circle cx="76" cy="50" r="2.2" fill="#b8892d"/><circle cx="50" cy="76" r="2.2" fill="#b8892d"/>
        </svg>
    @endforeach

    <div class="content">
        <div class="topline">Certificate No.:<b>{{ $fellow->certificate_no }}</b></div>
        <div class="head">
            <img class="logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ $org }} logo">
            <div class="txt">
                <h1>{{ $orgUp }}</h1>
                <div class="tag">{{ $s['tagline'] }}</div>
                <div class="addr">{{ $address }}</div>
                <div class="web">{{ $website }} &nbsp;|&nbsp; {{ $email }} &nbsp;|&nbsp; {{ $phone }}</div>
            </div>
        </div>
        <div class="rule" aria-hidden="true"></div>

        <div class="mid">
            <div class="photo">@if($photo)<img src="{{ $photo }}" alt="Photograph of {{ $fellow->name }}">@endif</div>
            <div class="title">
                <div class="orn" aria-hidden="true">❦ ✦ ❦</div>
                <h2>FELLOWSHIP<br>CERTIFICATE</h2>
                <span class="ribbon">This is to Certify that</span>
            </div>
            <svg class="shield" viewBox="0 0 100 118" role="img" aria-label="{{ $short }} — {{ $s['badge_text'] }}">
                <defs><linearGradient id="gg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f1d98d"/><stop offset=".55" stop-color="#d0a744"/><stop offset="1" stop-color="#a87a24"/></linearGradient></defs>
                <path d="M50 3 L92 16 V52 C92 80 74 98 50 110 C26 98 8 80 8 52 V16 Z" fill="url(#gg)"/>
                <path d="M50 9 L86 20 V52 C86 76 70 92 50 103 C30 92 14 76 14 52 V20 Z" fill="#6b0d12"/>
                <path d="M50 14 L81 23.5 V52 C81 73 67 87.5 50 97.5 C33 87.5 19 73 19 52 V23.5 Z" fill="none" stroke="#e3c46f" stroke-width="1"/>
                <path d="M44 28 h12 v9 h9 v12 h-9 v9 h-12 v-9 h-9 v-12 h9 z" fill="#e3c46f"/>
                <text x="50" y="75" text-anchor="middle" font-family="Oswald, sans-serif" font-weight="700" font-size="15" fill="#fff" letter-spacing=".5">{{ $short }}</text>
                @php $bw = preg_split('/\s+/', trim($s['badge_text']), 2); @endphp
                <text x="50" y="83.5" text-anchor="middle" font-family="Lora, serif" font-size="4.6" fill="#f1d98d">{{ $bw[0] ?? '' }}</text>
                <text x="50" y="89" text-anchor="middle" font-family="Lora, serif" font-size="4.6" fill="#f1d98d">{{ $bw[1] ?? '' }}</text>
            </svg>
        </div>

        <div class="main">
        <div>
        <div class="name">{{ $fellow->name }}</div>
        <div class="name-rule" aria-hidden="true"></div>

        <div class="body">
            having been examined by the Board of Governors and having fulfilled all the requirements has been conferred the
            <span class="big">FELLOWSHIP</span>
            of
            <span class="org">{{ $orgUp }}</span>
            in recognition of {{ $F::pronoun($fellow) }} outstanding contribution, dedication and excellence in the field of
            <span class="field">{{ $fellow->field }}</span>
            <span class="honour">and is hereby entitled to use the designation <strong style="font-style:normal">F{{ $short }}</strong> and to enjoy all the rights, privileges and honours pertaining to this Fellowship.</span>
        </div>
        </div>

        <div class="facts">
            <table>
                <tr><th scope="row">Fellowship Type</th><td>{{ $fellow->fellowship_type }}</td></tr>
                <tr><th scope="row">Fellowship ID</th><td>{{ $fellow->fellow_no }}</td></tr>
                <tr><th scope="row">Date of Conferment</th><td>{!! $F::longDate($fellow->conferred_on) !!}</td></tr>
                <tr><th scope="row">Place of Issue</th><td>{{ $fellow->place_of_issue }}</td></tr>
                <tr><th scope="row">Membership No.</th><td>{{ $fellow->membership_no }}</td></tr>
                <tr><th scope="row">Valid Upto</th><td>{{ $fellow->certificate_valid }}</td></tr>
            </table>
            <svg class="seal" viewBox="0 0 100 100" role="img" aria-label="{{ $short }} authentic document seal">
                <defs>
                    <radialGradient id="sg" cx=".4" cy=".35" r=".7"><stop offset="0" stop-color="#f6e3a1"/><stop offset=".6" stop-color="#d4aa48"/><stop offset="1" stop-color="#9c7222"/></radialGradient>
                    <path id="arc" d="M50 50 m-31 0 a31 31 0 1 1 62 0 a31 31 0 1 1 -62 0"/>
                </defs>
                <polygon fill="url(#sg)" points="@for($i = 0; $i < 48; $i++){{ round(50 + ($i % 2 ? 44 : 49) * cos(M_PI * $i / 24), 2) }},{{ round(50 + ($i % 2 ? 44 : 49) * sin(M_PI * $i / 24), 2) }} @endfor"/>
                <circle cx="50" cy="50" r="40" fill="none" stroke="#7a5818" stroke-width="1.2"/>
                <circle cx="50" cy="50" r="24" fill="#6b0d12" stroke="#f6e3a1" stroke-width="1.4"/>
                <text font-family="Oswald, sans-serif" font-weight="700" font-size="7.6" fill="#5a3f0c" letter-spacing="1.6"><textPath href="#arc" startOffset="2%">★ AUTHENTIC ★ DOCUMENT ★ {{ $short }}</textPath></text>
                <text x="50" y="49" text-anchor="middle" font-family="Oswald, sans-serif" font-weight="700" font-size="9.5" fill="#f6e3a1">{{ $short }}</text>
                <text x="50" y="58" text-anchor="middle" font-family="Lora, serif" font-size="5.4" fill="#f6e3a1">FELLOW</text>
            </svg>
            <div class="qr">
                <div class="box">{!! $qr !!}</div>
                <div class="cap">Scan to Verify</div>
                <div class="sub">or visit {{ preg_replace('#^https?://#', '', route('fellowship-verify')) }}</div>
            </div>
        </div>
        </div>

        <div class="signs">
            @foreach($signatories as $k => $sg)
                <div class="sign">
                    @if($stamp && $k === intdiv(count($signatories), 2))<img class="stamp" src="{{ $stamp }}" alt="" style="left:-13mm;bottom:3mm">@endif
                    <div class="img">@if($sg['image'])<img src="{{ $sg['image'] }}" alt="Signature of {{ $sg['name'] ?: $sg['title'] }}">@endif</div>
                    <div class="line"></div>
                    @if($sg['name'] !== '')<div class="n">{{ $sg['name'] }}</div>@endif
                    <div class="t">{{ $sg['title'] }}</div>
                </div>
            @endforeach
            @if(!$signatories && $stamp)<img class="stamp" src="{{ $stamp }}" alt="" style="position:static">@endif
        </div>
        <div class="foot">This is an electronically generated certificate. Its authenticity can be checked by scanning the QR code or by searching the certificate number at {{ preg_replace('#^https?://#', '', route('fellowship-verify')) }}.</div>
    </div>
    @if($fellow->status === 'revoked')<div class="revoked" aria-label="Revoked">REVOKED</div>@endif
</div>
<script>
    (function () {
        var s = document.getElementById('sheet');
        function fit() { if (matchMedia('print').matches) return; var k = window.innerWidth / s.offsetWidth; s.style.transform = k < 1 ? 'scale(' + k + ')' : ''; }
        window.addEventListener('resize', fit); fit();
        window.addEventListener('beforeprint', function () { s.style.transform = ''; });
        window.addEventListener('afterprint', fit);
    })();
</script>
</body>
</html>
