<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Visitor pass {{ $v->pass_no }}</title>
<style>
    body { font-family: Arial, Helvetica, sans-serif; margin: 0; padding: 16px; color: #222; }
    .slip { width: 300px; border: 2px solid {{ brand('primary', '#7A0202') }}; border-radius: 10px; padding: 12px; }
    .org { font-weight: bold; color: {{ brand('primary', '#7A0202') }}; font-size: 14px; text-align: center; }
    .t { text-align: center; font-size: 18px; font-weight: bold; margin: 6px 0; letter-spacing: 1px; }
    table { width: 100%; font-size: 13px; border-collapse: collapse; } td { padding: 3px 0; vertical-align: top; } td:first-child { color: #666; width: 38%; }
    .qr { text-align: center; } .qr img { width: 110px; height: 110px; }
    .sign { margin-top: 22px; font-size: 12px; display: flex; justify-content: space-between; }
    @media print { button { display: none; } body { padding: 0; } }
</style></head>
<body>
<div class="slip">
    <div class="org">{{ config('organization.name.en') }}</div>
    <div class="t">VISITOR PASS</div>
    <div class="qr"><img src="{{ $qr }}" alt="Pass {{ $v->pass_no }}" width="110" height="110"></div>
    <table>
        <tr><td>Pass no.</td><td><strong>{{ $v->pass_no }}</strong></td></tr>
        <tr><td>Name</td><td><strong>{{ $v->name }}</strong>@if($v->people > 1) (+{{ $v->people - 1 }})@endif</td></tr>
        @if($v->coming_from)<tr><td>From</td><td>{{ $v->coming_from }}</td></tr>@endif
        <tr><td>Purpose</td><td>{{ $purposes[$v->purpose] ?? $v->purpose }}</td></tr>
        @if($v->to_meet)<tr><td>To meet</td><td>{{ $v->to_meet }}</td></tr>@endif
        <tr><td>Date</td><td>{{ \Illuminate\Support\Carbon::parse($v->visit_date)->format('d M Y') }}</td></tr>
        <tr><td>Time in</td><td>{{ $v->in_at ? \Illuminate\Support\Carbon::parse($v->in_at, 'UTC')->tz('Asia/Kolkata')->format('h:i A') : '______' }}</td></tr>
    </table>
    <div class="sign"><span>Host sign: ________</span><span>Out: ______</span></div>
</div>
<p><button onclick="window.print()">Print</button></p>
</body></html>
