<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Payslip {{ $s->emp_code }} {{ $s->month }}</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    @page { size: A4; margin: 12mm; }
    * { box-sizing: border-box; }
    body { margin: 0; background: #eee6d2; font-family: Montserrat, Arial, sans-serif; color: #2b1a1a; }
    .bar { text-align: center; padding: 12px; } .bar button { border: 0; border-radius: 30px; padding: 9px 20px; font: 700 14px Montserrat, sans-serif; background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; cursor: pointer; }
    .ps { width: min(800px, calc(100% - 24px)); margin: 0 auto 24px; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,.12); }
    .hd { display: flex; gap: 14px; align-items: center; background: {{ brand('primary', '#7a0202') }}; color: #fff; padding: 14px 18px; }
    .hd img { width: 54px; height: 54px; background: #fff; border-radius: 50%; padding: 3px; }
    .hd .o { font-weight: 800; font-size: 18px; color: {{ brand('accent', '#FBD13A') }}; } .hd .o2 { font-size: 11.5px; opacity: .9; }
    .hd .t { margin-left: auto; text-align: right; font-weight: 800; letter-spacing: 1px; }
    .bd { padding: 18px 22px; font-size: 13.5px; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; margin-bottom: 14px; }
    .grid span { color: #6b5b5b; display: inline-block; min-width: 120px; }
    table { width: 100%; border-collapse: collapse; margin: 6px 0 12px; }
    th, td { border: 1px solid #e6d8b8; padding: 7px 10px; text-align: left; font-variant-numeric: tabular-nums; }
    th { background: #fbf4df; color: {{ brand('primary', '#7a0202') }}; } td.r { text-align: right; }
    .net { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 8px; background: {{ brand('primary', '#7a0202') }}; color: #fff; padding: 12px 16px; border-radius: 8px; }
    .net strong { font-size: 24px; color: {{ brand('accent', '#FBD13A') }}; }
    .ft { display: flex; justify-content: space-between; align-items: flex-end; font-size: 12px; color: #6b5b5b; margin-top: 22px; }
    .sign div { border-top: 1px solid #2b1a1a; padding-top: 4px; min-width: 160px; text-align: center; color: #2b1a1a; }
    .draft { text-align: center; color: #b00020; font-weight: 700; margin-bottom: 8px; }
    @media (max-width: 560px) { .grid { grid-template-columns: 1fr; } }
    @media print { body { background: #fff; } .bar { display: none; } .ps { box-shadow: none; width: 100%; margin: 0; } }
</style>
</head>
<body>
<div class="bar"><button type="button" onclick="window.print()">Print / Save as PDF</button></div>
<div class="ps">
    <div class="hd">
        <img src="{{ brand_asset('assets/images/logo.png') }}" alt="">
        <div><div class="o">{{ config('organization.name.en') }}</div><div class="o2">{{ config('organization.name.hi') }} · {{ config('organization.name.bn') }}</div></div>
        <div class="t">PAYSLIP<br><small>{{ \Illuminate\Support\Carbon::parse($s->month . '-01')->format('F Y') }}</small></div>
    </div>
    <div class="bd">
        @if($s->status === 'draft')<div class="draft">DRAFT — not final</div>@endif
        <div class="grid">
            <div><span>Employee</span><strong>{{ $s->name }}</strong></div>
            <div><span>Employee code</span>{{ $s->emp_code }}</div>
            <div><span>Designation</span>{{ $s->designation ?: '—' }}</div>
            <div><span>Department</span>{{ $s->department ?: '—' }}</div>
            <div><span>Joined</span>{{ \Illuminate\Support\Carbon::parse($s->joined_on)->format('d M Y') }}</div>
            <div><span>Bank</span>{{ $acct ?: '—' }}@if($s->bank_ifsc) · {{ $s->bank_ifsc }}@endif</div>
        </div>
        <table>
            <tr><th>Days in month</th><th>Payable days</th>@foreach($statuses as $k => $v)<th title="{{ $v }}">{{ $v }}</th>@endforeach</tr>
            <tr><td>{{ $s->days_in_month }}</td><td>{{ rtrim(rtrim((string) $s->payable_days, '0'), '.') }}</td>@foreach($statuses as $k => $v)<td>{{ $att[$k] ?? 0 }}</td>@endforeach</tr>
        </table>
        <table>
            <tr><th>Earnings</th><th class="r">Amount</th><th>Deductions</th><th class="r">Amount</th></tr>
            <tr><td>Salary for payable days<br><small style="color:#6b5b5b">{{ \App\Services\FeeService::inr($s->base_salary) }} × {{ rtrim(rtrim((string) $s->payable_days, '0'), '.') }} / {{ $s->days_in_month }}</small></td><td class="r">{{ \App\Services\FeeService::inr($s->earned) }}</td>
                <td>{{ $s->deduction_note ?: 'Deductions' }}</td><td class="r">{{ \App\Services\FeeService::inr($s->deductions) }}</td></tr>
            <tr><td>Bonus / allowance</td><td class="r">{{ \App\Services\FeeService::inr($s->bonus) }}</td><td></td><td></td></tr>
        </table>
        <div class="net"><span>Net pay · {{ $words }}</span><strong>{{ \App\Services\FeeService::inr($s->net_pay) }}</strong></div>
        @if($s->status === 'paid')<p style="margin:10px 0 0">Paid on {{ \Illuminate\Support\Carbon::parse($s->paid_on)->format('d M Y') }} by {{ $modes[$s->pay_mode] ?? $s->pay_mode }}@if($s->pay_reference) · {{ $s->pay_reference }}@endif.</p>@endif
        <div class="ft"><div>Computer-generated payslip.<br>For queries: {{ org_contact('phone', '+91 9432 719 713') }} · {{ org_contact('email', 'globechealth@gmail.com') }}</div><div class="sign"><div>Authorised signatory</div></div></div>
    </div>
</div>
</body>
</html>
