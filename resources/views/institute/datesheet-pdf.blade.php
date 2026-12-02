<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Datesheet {{ $course ? '- ' . $course : '' }}</title>
    <style>
        @page { margin: 10mm; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8.5px;
            color: #2d2d2d;
            line-height: 1.5;
        }

        /* ── Watermark ── */
        .watermark {
            position: fixed;
            top: 180px;
            left: 120px;
            opacity: 0.08;
            z-index: -1;
            pointer-events: none;
        }
        .watermark img {
            width: 400px;
            height: auto;
        }

        /* ── Header ── */
        .header {
            text-align: center;
            border-bottom: 3px double {{ brand('primary', '#7a0202') }};
            padding-bottom: 14px;
            margin-bottom: 16px;
        }
        .header-logo {
            margin-bottom: 6px;
        }
        .header-logo img {
            max-height: 100px;
            width: auto;
        }

        /* ── Globe Allied Title ── */
        .org-title {
            font-size: 18px;
            font-weight: 800 !important;
            text-transform: uppercase;
            text-align: center;
            margin: 6px 0 2px 0;
            color: #2d2d2d;
        }
        .org-subtitle {
            background-color: #F59B29;
            font-size: 18px;
            font-weight: 800 !important;
            text-transform: uppercase;
            display: inline-block;
            border-radius: 50px;
            padding: 4px 12px;
            margin: 0 auto 6px auto;
            color: #2d2d2d;
        }
        .org-subtitle-wrap {
            text-align: center;
        }

        .header .doc-title {
            font-size: 14px;
            color: #444;
            margin: 6px 0 0 0;
            text-transform: uppercase;
            font-weight: 600;
        }
        .header .doc-ref {
            font-size: 8px;
            color: #999;
            margin: 2px 0 0 0;
        }
        .header .sub-info {
            margin: 6px 0 0 0;
            font-size: 9px;
            color: #666;
        }
        .header .sub-info span {
            display: inline-block;
            margin: 0 8px;
        }
        .header .sub-info strong {
            color: #333;
        }

        /* ── Meta bar ── */
        .meta-bar {
            background-color: #ffcbc8;
            background: linear-gradient(to bottom, #ffdcd9, #ffcbc8);
            padding: 7px 12px;
            margin-bottom: 14px;
            border-radius: 4px;
            font-size: 9px;
            color: #5a0101;
            border-left: 3px solid {{ brand('primary', '#7a0202') }};
        }
        .meta-bar strong {
            font-weight: 700;
        }

        /* ── Table ── */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        table thead th {
            background: {{ brand('primary', '#7a0202') }};
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            padding: 5px 4px;
            font-size: 7px;
            text-align: center;
            border: 1px solid #6a0101;
        }
        table tbody td {
            padding: 4px 5px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 7.5px;
            vertical-align: middle;
        }
        table tbody tr:nth-child(even) {
            background-color: #f7f2f2;
        }
        table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        .col-subject {
            text-align: left;
            font-weight: 600;
            color: #2a2a2a;
        }
        .col-date {
            font-weight: 600;
            color: #5a0101;
        }
        .col-time {
            font-weight: 500;
        }

        /* ── Sign & Stamp Container ── */
        .signature-area {
            float: right;
            margin-top: 20px;
            text-align: center;
            width: 200px;
        }
        .signature-stack {
            position: relative;
            display: inline-block;
            width: 160px;
            height: 130px;
        }
        .signature-stack .stamp-img {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 120px;
            height: auto;
            z-index: 1;
            opacity: 0.85;
        }
        .signature-stack .sign-img {
            position: absolute;
            bottom: 34px;
            right: 0px;
            width: 100px;
            height: auto;
            z-index: 2;
        }
        .signature-label {
            font-size: 8px;
            color: #555;
            margin-top: -8px;
            padding-left: 41px;
            font-weight: 600;
            clear: both;
        }

        /* ── Clearfix ── */
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    @if(!empty($logoBase64))
    <div class="watermark">
        <img src="{{ $logoBase64 }}" alt="watermark">
    </div>
    @endif

    <div class="header">
        @if(!empty($logoBase64))
        <div class="header-logo">
            <img src="{{ $logoBase64 }}" alt="Logo">
        </div>
        @endif

        {{-- Globe Allied Title --}}
        <div class="org-title">GLOBE ALLIED</div>
        <div class="org-subtitle-wrap">
            <span class="org-subtitle">HEALTHCARE SKILL COUNCIL</span>
        </div>

        <p class="doc-title">Exam Datesheet</p>
        <p class="doc-ref">Examination Schedule &amp; Timetable</p>
        <p class="sub-info">
            @if($department)<span><strong>Department:</strong> {{ $department }}</span>@endif
            @if($course)<span><strong>Course:</strong> {{ $course }}</span>@endif
            @if($session)<span><strong>Session:</strong> {{ $session }}</span>@endif
            @if($batch)<span><strong>Batch:</strong> {{ $batch }}</span>@endif
            @if($examHeld)<span><strong>Exam Held:</strong> {{ $examHeld }}</span>@endif
            @if($year)<span><strong>Year:</strong> {{ $year }}</span>@endif
            @if($semester)<span><strong>Semester:</strong> {{ $semester }}</span>@endif
        </p>
    </div>

    @if($datesheets->isNotEmpty())
        <div class="meta-bar">
            <strong>Total Subjects:</strong> {{ $datesheets->count() }} &nbsp;|&nbsp;
            <strong>Exam Period:</strong>
            {{ $datesheets->min('exam_date') ? date('d-m-Y', strtotime($datesheets->min('exam_date'))) : 'N/A' }}
            to
            {{ $datesheets->max('exam_date') ? date('d-m-Y', strtotime($datesheets->max('exam_date'))) : 'N/A' }}
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:4%;">#</th>
                    <th style="width:22%;">Subject</th>
                    <th style="width:12%;">Year/Sem</th>
                    <th style="width:12%;">Exam Date</th>
                    <th style="width:12%;">Start Time</th>
                    <th style="width:12%;">End Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datesheets as $index => $d)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="col-subject">{{ $d->subject_name }}</td>
                    <td>    @if($d->year || $d->semester)
        {{ $d->year ?: '' }}{{ $d->year && $d->semester ? ' / ' : '' }}{{ $d->semester ? 'Sem ' . $d->semester : '' }}
    @else
        Final
    @endif
                    </td>
                    <td class="col-date">{{ $d->exam_date ? date('d-m-Y', strtotime($d->exam_date)) : '—' }}</td>
                    <td class="col-time">{{ $d->start_time ? date('h:i A', strtotime($d->start_time)) : '—' }}</td>
                    <td class="col-time">{{ $d->end_time ? date('h:i A', strtotime($d->end_time)) : '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Sign & Stamp Section --}}
        <div class="clearfix">
            <div class="signature-area">
                <div class="signature-stack">
                    @if(!empty($stampBase64))
                        <img src="{{ $stampBase64 }}" class="stamp-img" alt="Stamp">
                    @endif
                    @if(!empty($signBase64))
                        <img src="{{ $signBase64 }}" class="sign-img" alt="Signature">
                    @endif
                </div>
                @if(!empty($signName))
                    <div class="signature-label">{{ $signName }}</div>
                @endif
            </div>
        </div>
    @else
        <p style="text-align:center; color:#999; padding:30px 0;">
            <em>No datesheet data found.</em>
        </p>
    @endif

</body>
</html>
