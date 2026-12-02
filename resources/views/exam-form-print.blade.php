@php
    $app = $application;
    $payload = $app->payload ?? [];
    $v = fn ($key) => trim((string) ($payload[$key] ?? $app->value($key) ?? ''));
    $papers = $app->papers();
    $files = $app->allFiles();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Examination Form — {{ $app->reference }}</title>
<style>
    * { box-sizing: border-box; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #2a1d1d; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    .head { border-bottom: 3px solid #7a0000; margin-bottom: 12px; }
    .head td { padding: 0 0 10px; vertical-align: middle; }
    .council { font-size: 15px; font-weight: bold; color: #7a0000; }
    .doc { font-size: 11px; color: #6f5f5f; margin-top: 2px; }
    .meta { margin-bottom: 12px; }
    .meta td { padding: 3px 0; vertical-align: top; }
    .meta .k { width: 130px; color: #6f5f5f; }
    .meta .v { font-weight: bold; }
    .ref { color: #7a0000; font-size: 12px; letter-spacing: .5px; }
    .answers th, .answers td { border: 1px solid #c9b8b8; padding: 4px 7px; vertical-align: top; }
    .answers th { background: #f6e9e9; color: #7a0000; text-align: left; }
    .answers td.k { width: 40%; font-weight: bold; background: #fdf8f8; }
    .answers tr.sec td { background: #f2e4cf; color: #5a3b0e; font-weight: bold; font-size: 10.5px; }
    .note { margin-top: 14px; padding: 8px 10px; border-left: 3px solid #f59e2c; background: #fff8ec; font-size: 9.5px; }
    .foot { margin-top: 16px; font-size: 8.5px; color: #8a7a7a; text-align: center; }
</style>
</head>
<body>
    <table class="head">
        <tr>
            <td>
                <div class="council">{{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }})</div>
                @php($__orgHiBn = public_path('assets/images/org-name-hi-bn.png'))
                @if(is_file($__orgHiBn))<div style="margin:1px 0 2px;"><img src="data:image/png;base64,{{ base64_encode(file_get_contents($__orgHiBn)) }}" alt="" style="height:26px;"></div>@endif
                <div class="doc">Examination Form — Submitted Copy</div>
            </td>
        </tr>
    </table>

    <table class="meta">
        <tr>
            <td class="k">Reference No.</td>
            <td class="v ref">{{ $app->reference }}</td>
            <td class="k">Submitted On</td>
            <td class="v">{{ $app->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</td>
        </tr>
        <tr>
            <td class="k">Status</td>
            <td class="v">{{ $app->statusLabel() }}</td>
            <td class="k">Payment Status</td>
            <td class="v">{{ $app->payStateLabel() }}</td>
        </tr>
    </table>

    <table class="answers">
        <tr class="sec"><td colspan="2">Candidate Details</td></tr>
        <tr><td class="k">Candidate Name</td><td>{{ $v('name') ?: $app->name }}</td></tr>
        <tr><td class="k">Father's Name</td><td>{{ $v('father') }}</td></tr>
        <tr><td class="k">Date of Birth</td><td>{{ $v('dob') }}</td></tr>
        <tr><td class="k">Gender</td><td>{{ $v('gender') }}</td></tr>
        <tr><td class="k">Mobile</td><td>{{ $v('mobile') ?: $app->mobile }}</td></tr>
        <tr><td class="k">Email</td><td>{{ $v('email') ?: $app->email }}</td></tr>
        <tr><td class="k">Address</td><td>{{ $v('address') }}</td></tr>

        <tr class="sec"><td colspan="2">Academic Details</td></tr>
        <tr><td class="k">Enrollment No.</td><td>{{ $app->enrollment_no ?: $v('enroll') }}</td></tr>
        <tr><td class="k">Department</td><td>{{ $app->department ?: $v('department') }}</td></tr>
        <tr><td class="k">Course</td><td>{{ $app->course ?: $v('course') }}</td></tr>
        <tr><td class="k">Examination</td><td>{{ implode(' · ', array_filter([$app->exam_type, $app->term, $app->session])) }}</td></tr>
        <tr><td class="k">Study Center</td><td>{{ $app->center ?: $v('center') }}</td></tr>

        <tr class="sec"><td colspan="2">Papers ({{ count($papers) }})</td></tr>
        @if($papers)
            @foreach($papers as $paper)
            <tr>
                <td class="k">{{ $paper['code'] ?? '' }}</td>
                <td>{{ $paper['name'] ?? '' }} <small style="color:#6f5f5f">({{ $paper['type'] ?? '' }})</small></td>
            </tr>
            @endforeach
        @else
            <tr><td class="k">—</td><td>No papers listed.</td></tr>
        @endif

        <tr class="sec"><td colspan="2">Fee &amp; Payment</td></tr>
        <tr><td class="k">Total Fee (Rs.)</td><td>{{ number_format((float) $app->fee_total, 2) }}</td></tr>
        <tr><td class="k">Payment Mode</td><td>{{ $app->pay_mode ?: $v('pay_mode') }}</td></tr>
        <tr><td class="k">Transaction ID / UTR</td><td>{{ $v('pay_ref') ?: $app->value('txn_id') }}</td></tr>
        @foreach($files as $field => $paths)
            <tr><td class="k">{{ ucfirst(str_replace('_', ' ', $field)) }}</td><td>{{ collect($paths)->map(fn ($p) => basename($p))->implode(', ') }}</td></tr>
        @endforeach
    </table>

    @if(!empty($app->review_note))
    <div class="note"><b>Remarks:</b> {{ $app->review_note }}</div>
    @endif

    <div class="foot">This is a computer-generated acknowledgement of your submitted examination form. Keep it for your records.</div>
</body>
</html>