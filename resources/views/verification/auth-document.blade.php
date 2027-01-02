<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document Verification — {{ $authNo }}</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:0;background:#f4f6f8;color:#1c2733}
        .wrap{max-width:640px;margin:0 auto;padding:32px 20px}
        .card{background:#fff;border-radius:10px;box-shadow:0 1px 4px rgba(0,0,0,.08);padding:28px}
        .badge{display:inline-block;padding:8px 16px;border-radius:6px;font-weight:700;letter-spacing:.5px}
        .verified{background:#e5f6ea;color:#176b2c}
        .cancelled{background:#fdecea;color:#a11}
        .duplicate{background:#fff4e5;color:#a15c00}
        .reissued{background:#e8f0fe;color:#1a49a3}
        .invalid{background:#f2f4f6;color:#5b6773}
        table{width:100%;border-collapse:collapse;margin-top:22px}
        td{padding:9px 4px;border-bottom:1px solid #eef1f4;vertical-align:top}
        td.k{color:#5b6773;width:42%}
        .muted{margin-top:20px;color:#7a8794;font-size:12px}
        input{width:100%;padding:11px;box-sizing:border-box;border:1px solid #cdd5dd;border-radius:6px}
        button{margin-top:12px;padding:11px 20px;border:0;border-radius:6px;background:#1a49a3;color:#fff;font-weight:600;cursor:pointer}
    </style>
</head>
<body>
<div class="wrap">
    <h2>Document Verification</h2>

    @php
        $badgeClass = match ($result) {
            'VERIFIED' => 'verified',
            'CANCELLED' => 'cancelled',
            'DUPLICATE' => 'duplicate',
            'REISSUED' => 'reissued',
            default => 'invalid',
        };
    @endphp

    <span class="badge {{ $badgeClass }}">{{ $result }}</span>

    @if ($document)
        <table>
            <tr><td class="k">Result</td><td>{{ $result }}</td></tr>
            <tr><td class="k">Organisation</td><td>{{ $document->organisationLabel() ?: '—' }}</td></tr>
            <tr><td class="k">Document Type</td><td>{{ $document->documentLabel() }}</td></tr>
            <tr><td class="k">Serial No.</td><td>{{ $document->document_serial_no ?: '—' }}</td></tr>
            <tr><td class="k">Authentication No.</td><td><strong>{{ $document->auth_no }}</strong></td></tr>
            <tr><td class="k">Student Name</td><td>{{ $document->student_name ?: '—' }}</td></tr>
            <tr><td class="k">Student ID / Enrollment No.</td><td>{{ $document->student_id ?: ($document->enrollment_no ?: '—') }}</td></tr>
            <tr><td class="k">Course</td><td>{{ $document->course ?: '—' }}</td></tr>
            <tr><td class="k">Session</td><td>{{ $document->session ?: '—' }}</td></tr>
            <tr><td class="k">Issue Date</td><td>{{ optional($document->issue_date)->format('d M Y') ?: '—' }}</td></tr>
            <tr><td class="k">Status</td><td>{{ $document->status }}</td></tr>
            @if ($document->original_auth_no)
                <tr><td class="k">Original Auth No.</td><td>{{ $document->original_auth_no }}</td></tr>
            @endif
        </table>
        <p class="muted">Verified on {{ $verifiedAt->format('d M Y, H:i') }}. This page reads the authentication registry record frozen at issue time.</p>
    @else
        <table>
            <tr><td class="k">Authentication No.</td><td><strong>{{ $authNo }}</strong></td></tr>
            <tr><td class="k">Result</td><td>INVALID</td></tr>
        </table>
        <p class="muted">No document is registered under this Authentication No. Check the code and try again.</p>
        {{-- An Authentication No. is not the only number a student holds. The
             access log shows people pasting their enrolment number in here,
             so say where that one is checked instead of leaving them stuck. --}}
        <p class="muted">Holding an <strong>enrolment number</strong> rather than an Authentication No.? Check it on the <a href="{{ route('verify-enrollment') }}">enrolment verification page</a>.</p>
    @endif

    <form method="get" action="{{ route('verify-landing') }}" style="margin-top:26px">
        <label for="auth_no" class="muted">Verify another document</label>
        <input id="auth_no" name="auth_no" placeholder="Enter or scan the Authentication No." autocomplete="off">
        <button type="submit">Verify</button>
    </form>
</div>
<x-digityx-auto />
    <x-copy-guard />
</body>
</html>
