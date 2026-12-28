<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $m->type === 'membership' ? 'Membership Certificate' : 'Award Certificate' }} — {{ $m->name }}</title>
<meta name="robots" content="noindex, nofollow">
<link href="/lib/fonts/fonts.css" rel="stylesheet">
<style>
    /* A4 landscape, printed as-is. Sizes are in mm so print and screen agree. */
    @page { size: A4 landscape; margin: 0; }
    :root { --m:#7B1113; --s:#F28C1B; --g:#2E9E4F; --ink:#2a1d1d; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: #e9e4dc; font-family: Montserrat, sans-serif; color: var(--ink); }
    .sheet { width: 297mm; height: 210mm; margin: 0 auto; background: #fffdf7; position: relative;
             padding: 14mm 16mm; display: flex; flex-direction: column; }
    .sheet::before { content: ""; position: absolute; inset: 6mm; border: .9mm solid var(--m); }
    .sheet::after  { content: ""; position: absolute; inset: 8mm; border: .3mm solid var(--s); }
    .inner { position: relative; z-index: 1; display: flex; flex-direction: column; height: 100%; }
    header { text-align: center; }
    .logo { height: 18mm; margin-bottom: 2mm; }
    .org { font: 800 7mm Montserrat, sans-serif; color: var(--m); letter-spacing: .2mm; line-height: 1.1; }
    .addr { font-size: 2.7mm; color: #6b5a52; margin-top: 1.5mm; line-height: 1.4; }
    .rule { height: .6mm; background: linear-gradient(90deg, var(--m), var(--s), var(--g)); margin: 4mm auto 0; width: 70%; }
    .main { flex: 1; display: flex; flex-direction: column; justify-content: center; }
    .title { font: 800 9mm Montserrat, sans-serif; color: var(--m); text-transform: uppercase;
             letter-spacing: 1.6mm; margin-top: 6mm; text-align: center; }
    .lead { text-align: center; font-size: 3.4mm; color: #5c4a3f; margin-top: 4mm; }
    .name { text-align: center; font: 700 11mm Montserrat, sans-serif; color: var(--g);
            margin-top: 3mm; padding-bottom: 2mm; border-bottom: .4mm dashed #d8c9ae;
            display: inline-block; min-width: 55%; }
    .namewrap { text-align: center; }
    .body { text-align: center; font-size: 3.5mm; line-height: 1.7; color: #4a3b33; margin-top: 5mm;
            max-width: 190mm; margin-left: auto; margin-right: auto; }
    .body b { color: var(--m); }
    footer { display: flex; align-items: flex-end; justify-content: space-between; gap: 8mm; }
    .qrbox { text-align: center; width: 36mm; }
    .qrbox img { width: 26mm; height: 26mm; display: block; margin: 0 auto; background: #fff; }
    .qrbox .cap { font: 700 2.5mm Montserrat, sans-serif; color: var(--m); text-transform: uppercase;
                  letter-spacing: .3mm; margin-top: 1mm; }
    .qrbox .no { font-size: 2.3mm; color: #6b5a52; overflow-wrap: anywhere; }
    .signs { display: flex; gap: 12mm; align-items: flex-end; }
    .sg { text-align: center; width: 45mm; }
    .sg img { height: 11mm; max-width: 42mm; object-fit: contain; display: block; margin: 0 auto 1mm; }
    .sg .line { border-top: .4mm solid var(--ink); padding-top: 1.2mm; font: 600 2.8mm Montserrat, sans-serif; }
    .stamp { height: 24mm; opacity: .92; }
    .meta { text-align: center; font-size: 2.4mm; color: #7a6a60; margin-top: 3mm; }
    @media print { body { background: #fff; } .sheet { box-shadow: none; } .noprint { display: none !important; } }
    @media screen { .sheet { box-shadow: 0 10px 40px rgba(0,0,0,.18); margin-top: 10mm; margin-bottom: 10mm; }
                    .noprint { text-align: center; margin: 6mm 0; }
                    .noprint button { font: 600 13px Montserrat, sans-serif; padding: 9px 20px; border: 0;
                                      border-radius: 10px; background: var(--m); color: #fff; cursor: pointer; } }
</style>
</head>
<body>
<div class="noprint"><button type="button" onclick="window.print()">Print / Save as PDF</button></div>

<div class="sheet"><div class="inner">
    <header>
        <img class="logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="">
        <div class="org">{{ $org }}</div>
        @if ($address)<div class="addr">{{ $address }}</div>@endif
        <div class="rule"></div>
    </header>

    <section class="main">
    <div class="title">{{ $m->type === 'membership' ? 'Certificate of Membership' : 'Certificate of Award' }}</div>

    <div class="lead">This is to certify that</div>
    <div class="namewrap"><div class="name">{{ $m->name }}</div></div>

    <div class="body">
        @if ($m->type === 'membership')
            has been admitted as a <b>{{ $m->category ?: 'Member' }}</b> of {{ $org }}
            ({{ $short }}), and is entitled to the rights and privileges of membership
            for so long as the membership remains in good standing.
        @else
            is hereby conferred the <b>{{ $m->typeLabel() }}</b> of {{ $org }}
            ({{ $short }}) in recognition of the contribution recorded in the Council's register.
        @endif
        <br><br>
        Membership No. <b>{{ $m->membership_no ?: $m->reference }}</b>
        @if ($issuedOn) &nbsp;&middot;&nbsp; Issued on <b>{{ $issuedOn->format('d F Y') }}</b> @endif
    </div>
    </section>

    <footer>
        <div class="qrbox">
            <img src="{{ $qr }}" alt="Verification QR code">
            <div class="cap">Scan to verify</div>
            <div class="no">{{ $m->membership_no ?: $m->reference }}</div>
        </div>
        @if ($stamp)<img class="stamp" src="{{ $stamp }}" alt="">@endif
        <div class="signs">
            @foreach ($signatories as $sg)
                <div class="sg">
                    @if ($sg['image'])<img src="{{ $sg['image'] }}" alt="">@endif
                    <div class="line">{{ $sg['title'] }}</div>
                </div>
            @endforeach
        </div>
    </footer>

    <div class="meta">Verify this certificate at {{ $verifyUrl }}</div>
</div></div>
</body>
</html>
