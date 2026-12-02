<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $docLabel }}_{{ trim(preg_replace('/[^A-Za-z0-9]+/', '_', ($cert->enrollment_no ?? '') . '_' . ($cert->student_name ?? '')), '_') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Times New Roman', Georgia, serif;
            background: #eef0f4;
            min-height: 100vh;
            padding: 24px 12px;
        }
        .toolbar {
            max-width: 210mm; margin: 0 auto 14px; display: flex;
            justify-content: space-between; align-items: center;
            background: #1f2430; border-radius: 10px; padding: 10px 16px;
        }
        .toolbar .t { color: #fff; font-size: 13px; letter-spacing: .4px; }
        .toolbar .btn-print {
            background: #2f81f7; color: #fff; border: 0; border-radius: 8px;
            padding: 8px 16px; font-size: 13px; cursor: pointer;
        }
        .sheet {
            width: 210mm; min-height: 297mm; margin: 0 auto;
            background: #ffffff; padding: 16mm 15mm;
            box-shadow: 0 2px 18px rgba(0,0,0,.14);
            display: flex; flex-direction: column;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar, .action-footer { display: none !important; }
            .sheet { box-shadow: none; margin: 0; width: auto; min-height: auto; padding: 12mm 14mm; }
            @page { size: A4; margin: 0; }
        }
        .brand { display: flex; align-items: center; gap: 12px; border-bottom: 3px solid #9a2d2d; padding-bottom: 10px; }
        .brand img { height: 62px; width: auto; }
        .brand .title { font-size: 17px; font-weight: bold; color: {{ brand('primary', '#7a0202') }}; line-height: 1.25; }
        .brand .sub { font-size: 10.5px; color: #555; font-style: italic; }

        .doc-title { text-align: center; margin: 22px 0 4px; }
        .doc-title span {
            display: inline-block; font-size: 21px; font-weight: bold; letter-spacing: 2.5px;
            color: {{ brand('primary', '#7a0202') }}; border-bottom: 2.5px solid #9a2d2d; padding: 0 22px 6px;
        }
        .doc-sub { text-align: center; font-size: 11px; color: #777; margin-bottom: 18px; letter-spacing: 1px; }

        .certify {
            font-size: 14.5px; line-height: 2.05; text-align: justify; color: #222;
            margin-top: 10px;
        }
        .certify .hl { font-weight: bold; }

        .meta { margin-top: 26px; display: grid; grid-template-columns: 1fr 1fr; row-gap: 10px; }
        .meta .lbl { font-size: 11px; color: #666; letter-spacing: .6px; text-transform: uppercase; }
        .meta .val { font-size: 14px; font-weight: 600; color: #222; }

        .sign-row {
            margin-top: auto; display: flex; justify-content: space-between; align-items: flex-end;
            padding-top: 30px;
        }
        .sign { text-align: center; }
        .sign img { height: 54px; display: block; margin: 0 auto 4px; }
        .sign .line { width: 190px; border-top: 1.6px solid #333; padding-top: 6px; font-size: 12.5px; font-weight: 600; }
        .sign .role { font-size: 10.5px; color: #666; }

        .serial-bar {
            margin-top: 18px; padding-top: 12px; border-top: 1px dashed #bbb;
            display: flex; justify-content: space-between; align-items: center;
            font-size: 11px; color: #555;
        }
        .serial-bar img { height: 42px; }
        .stamp {
            margin-top: 8px; text-align: right; font-size: 11px; color: #8a2d2d;
            letter-spacing: 1.6px; font-weight: 700;
        }
    </style>
</head>
<body>
@include('verification._auth-strip', ['authDoc' => $cert ?? null])
    <div class="toolbar">
        <span class="t">RAHSC — {{ $docLabel }} ({{ $batchText ?? '22-26 Batch' }})</span>
        <button class="btn-print" onclick="window.print()">Print / Save PDF</button>
    </div>

    <div class="sheet">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <div>
                <div class="title">RURAL AREA HEALTHCARE AND SKILL DEVELOPMENT ORGANISATION</div>
                <div class="sub">Haldwani, Nainital — Uttarakhand</div>
            </div>
        </div>

        <div class="doc-title"><span>{{ strtoupper($docLabel) }}</span></div>
        @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
        <div class="doc-sub">{{ $sectionText ?? 'STUDENT 22-26' }}</div>

        <div class="certify">
            This is to certify that <span class="hl">{{ $cert->student_name }}</span>,
            Enrollment No. <span class="hl">{{ $cert->enrollment_no }}</span>, was a bona fide
            student of this organisation, studying the course
            <span class="hl">{{ $cert->course ?: '—' }}</span> under the 22-26 academic programme.
            This {{ strtolower($docLabel) }} is issued at the institute's request and on the
            organisation's record.
        </div>

        <div class="meta">
            <div><div class="lbl">Date of Issue</div><div class="val">{{ $cert->issue_date ? \Carbon\Carbon::parse($cert->issue_date)->format('d-m-Y') : '—' }}</div></div>
            <div><div class="lbl">Institute</div><div class="val">{{ $cert->institute_name }}</div></div>
        </div>

        <div class="sign-row">
            <div class="sign">
                {{-- Barcode now comes from the Authentication registry (_auth-strip). --}}
                <div class="line">Authorised Signatory</div>
                <div class="role">For RAHSC Organisation</div>
            </div>
        </div>

        <div class="serial-bar">
            @php
                try {
                    $__ds = (isset($authOverride) && $authOverride) ? $authOverride
                        : app(\App\Services\DocumentAuthenticationService::class)->forSource($cert->getTable(), (int) $cert->getKey());
                    $docSerial = (string) ($__ds?->document_serial_no ?? '');
                } catch (\Throwable $e) { $docSerial = ''; }
            @endphp
            <span>Serial No: {{ $docSerial ?: '—' }}</span>
            <span>Verify at {{ url('/') }}</span>
        </div>
        <div class="stamp">{{ strtoupper($docLabel) }}</div>
    </div>
</body>
</html>
