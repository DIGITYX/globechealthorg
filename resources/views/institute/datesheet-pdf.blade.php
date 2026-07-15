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
            border-bottom: 3px double #7a0202;
            padding-bottom: 14px;
            margin-bottom: 16px;
        }
        .header-logo {
            margin-bottom: 6px;
        }
        .header-logo img {
            max-height: 60px;
            width: auto;
        }
        .header .org-name {
            color: #7a0202;
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 2px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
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
            border-left: 3px solid #7a0202;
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
            background: #7a0202;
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

        /* ── Footer ── */
        .footer {
            text-align: center;
            font-size: 7px;
            color: #aaa;
            border-top: 1px solid #ddd;
            padding-top: 6px;
            margin-top: 16px;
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
        <p class="org-name">{{ $appName ?? config('app.name', 'Global Allied Healthcare Skill Council') }}</p>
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
                    <th style="width:6%;">Year/Sem</th>
                    <th style="width:12%;">Exam Date</th>
                    <th style="width:12%;">Start Time</th>
                    <th style="width:12%;">End Time</th>
                    <th style="width:8%;">Max Hrs</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datesheets as $index => $d)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="col-subject">{{ $d->subject_name }}</td>
                    <td>
                        @if($d->year || $d->semester)
                            {{ $d->year ?: '' }}{{ $d->year && $d->semester ? ' / ' : '' }}{{ $d->semester ? 'Sem ' . $d->semester : '' }}
                        @else
                            <span style="color:#bbb;">—</span>
                        @endif
                    </td>
                    <td class="col-date">{{ $d->exam_date ? date('d-m-Y', strtotime($d->exam_date)) : '—' }}</td>
                    <td class="col-time">{{ $d->start_time ? date('h:i A', strtotime($d->start_time)) : '—' }}</td>
                    <td class="col-time">{{ $d->end_time ? date('h:i A', strtotime($d->end_time)) : '—' }}</td>
                    <td>{{ $d->max_hours ?: '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align:center; color:#999; padding:30px 0;">
            <em>No datesheet data found.</em>
        </p>
    @endif

    <div class="footer">
        Generated on {{ now()->format('d-m-Y H:i:s') }} &nbsp;|&nbsp; {{ $appName ?? config('app.name', 'Global Allied Healthcare Skill Council') }} &nbsp;|&nbsp; Datesheet Document
    </div>
</body>
</html>
