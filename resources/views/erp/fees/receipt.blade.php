<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Receipt {{ $r->receipt_no }}</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    @page { size: A5 landscape; margin: 8mm; }
    * { box-sizing: border-box; }
    body { margin: 0; background: #eee6d2; font-family: Montserrat, Arial, sans-serif; color: #2b1a1a; }
    .bar { text-align: center; padding: 12px; } .bar button { border: 0; border-radius: 30px; padding: 9px 20px; font: 700 14px Montserrat, sans-serif; background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; cursor: pointer; }
    .rc { width: min(780px, calc(100% - 24px)); margin: 0 auto 24px; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,.12); position: relative; }
    .hd { display: flex; gap: 14px; align-items: center; background: {{ brand('primary', '#7a0202') }}; color: #fff; padding: 14px 18px; }
    .hd img { width: 54px; height: 54px; background: #fff; border-radius: 50%; padding: 3px; }
    .hd .o { font-weight: 800; font-size: 18px; color: {{ brand('accent', '#FBD13A') }}; } .hd .o2 { font-size: 11.5px; opacity: .9; }
    .hd .t { margin-left: auto; text-align: right; font-weight: 800; letter-spacing: 1px; }
    .bd { padding: 16px 20px; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; font-size: 13.5px; }
    .grid div span { color: #6b5b5b; display: inline-block; min-width: 110px; }
    .amt { margin: 16px 0 6px; display: flex; flex-wrap: wrap; gap: 10px; align-items: baseline; justify-content: space-between; border-top: 1px dashed #d9c79a; border-bottom: 1px dashed #d9c79a; padding: 12px 0; }
    .amt .v { font-size: 28px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; }
    .words { font-size: 13px; font-style: italic; }
    .ft { display: flex; justify-content: space-between; align-items: flex-end; font-size: 12px; color: #6b5b5b; margin-top: 18px; }
    .sign { text-align: center; } .sign div { border-top: 1px solid #2b1a1a; padding-top: 4px; min-width: 160px; color: #2b1a1a; }
    .void { position: absolute; inset: 0; display: grid; place-items: center; pointer-events: none; }
    .void span { transform: rotate(-18deg); font-size: 70px; font-weight: 800; color: rgba(176, 0, 32, .18); border: 6px solid rgba(176, 0, 32, .18); padding: 4px 24px; }
    @media (max-width: 560px) { .grid { grid-template-columns: 1fr; } .hd .t { display: none; } }
    @media print { body { background: #fff; } .bar { display: none; } .rc { box-shadow: none; width: 100%; margin: 0; } }
</style>
</head>
<body>
<div class="bar"><button type="button" onclick="window.print()">Print / Save as PDF</button></div>
<div class="rc">
    @if($r->cancelled_at)<div class="void"><span>CANCELLED</span></div>@endif
    <div class="hd">
        <img src="{{ brand_asset('assets/images/logo.png') }}" alt="">
        <div><div class="o">{{ config('organization.name.en') }}</div><div class="o2">{{ config('organization.name.hi') }} · {{ config('organization.name.bn') }}</div></div>
        <div class="t">FEE RECEIPT</div>
    </div>
    <div class="bd">
        <div class="grid">
            <div><span>Receipt no.</span><strong>{{ $r->receipt_no }}</strong></div>
            <div><span>Date</span><strong>{{ \Illuminate\Support\Carbon::parse($r->paid_on)->format('d M Y') }}</strong></div>
            <div><span>Student</span><strong>{{ $r->student_name ?: '—' }}</strong></div>
            <div><span>Enrollment no.</span><strong>{{ $r->enrollment_no }}</strong></div>
            <div><span>Course</span>{{ $r->course_name ?: '—' }}@if($r->session) ({{ $r->session }})@endif</div>
            <div><span>Centre</span>{{ $r->centre_name ?: 'Head office' }}</div>
            <div><span>Paid by</span>{{ $modes[$r->mode] ?? $r->mode }}@if($r->reference) · {{ $r->reference }}@endif</div>
            <div><span>Balance after</span>{{ \App\Services\FeeService::inr(max(0, $balance)) }} <small>(as of today)</small></div>
        </div>
        <div class="amt"><div class="v">{{ \App\Services\FeeService::inr((float) $r->amount) }}</div><div class="words">{{ $words }}</div></div>
        @if($r->note)<div style="font-size:13px"><span style="color:#6b5b5b">Note:</span> {{ $r->note }}</div>@endif
        @if($r->cancelled_at)<div style="font-size:13px;color:#b00020;margin-top:6px">Cancelled on {{ \Illuminate\Support\Carbon::parse($r->cancelled_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y') }}: {{ $r->cancel_reason }}</div>@endif
        <div class="ft">
            <div>Computer-generated receipt. Received by {{ $by }}.<br>For queries: {{ org_contact('phone', '+91 9432 719 713') }} · {{ org_contact('email', 'globechealth@gmail.com') }}</div>
            <div class="sign"><div>Authorised signatory</div></div>
        </div>
    </div>
</div>
</body>
</html>
