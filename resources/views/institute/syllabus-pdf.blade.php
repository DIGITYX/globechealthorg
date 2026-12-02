<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syllabus {{ $course ? '- ' . $course : '' }}{{ $subject ? '- ' . $subject : '' }}</title>
    <style>
        @page { margin: 10mm; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9px;
            color: #2d2d2d;
            line-height: 1.5;
        }

        /* ── Watermark ── */
        /* position: fixed (NOT absolute) — an absolutely-positioned watermark on a
           position:relative body makes Dompdf push content to page 2, leaving a
           blank first page (and hiding the header logo). Matches datesheet-pdf. */
        .watermark {
            position: fixed;
            top: 180px;
            left: 120px;
            opacity: 0.15;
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
            max-height: 60px;
            width: auto;
        }
        .header .org-name {
            text-align: center;
            color: {{ brand('primary', '#7a0202') }};
            font-size: 16px;
            font-weight: 800;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            width: 100%;
        }
        .header .council-badge {
            background: #f59b29;
            color: {{ brand('primary', '#7a0202') }};
            font-weight: 800;
            font-size: 14px;
            padding: 4px 18px;
            border-radius: 20px;
            display: inline-block;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
            font-size: 10px;
            color: #666;
        }
        .header .sub-info span {
            display: inline-block;
            margin: 0 10px;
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

        /* ── Course block ── */
        /* NOTE: no page-break-inside:avoid here. A course block holds the title,
           every semester table and all topic content, so it is routinely taller
           than a page. "avoid" on an over-tall block makes Dompdf shove the whole
           block onto page 2 — leaving a near-empty first page (just the header).
           Break freely across pages; smaller units (.topic-section) still avoid. */
        .course-block {
            margin-bottom: 16px;
        }
        .course-title {
            background-color: {{ brand('primary', '#7a0202') }};
            background: linear-gradient(to bottom, #a30505, {{ brand('primary', '#7a0202') }});
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 6px 12px;
            margin: 0 0 6px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 4px 4px 0 0;
        }
        .semester-block {
            margin-bottom: 10px;
        }
        .semester-label {
            font-size: 9px;
            font-weight: 700;
            color: {{ brand('primary', '#7a0202') }};
            padding: 4px 10px;
            margin: 0 0 4px 0;
            border-left: 4px solid {{ brand('primary', '#7a0202') }};
            background: #f8f0f0;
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
            padding: 6px 5px;
            font-size: 7.5px;
            text-align: center;
            border: 1px solid #6a0101;
        }
        table tbody td {
            padding: 5px 6px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 8px;
            vertical-align: middle;
        }
        /* Alternating row colors */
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
        .col-marks {
            font-weight: 600;
            color: #5a0101;
        }

        /* ── Topic content below table ── */
        .topic-section {
            margin: 2px 0 10px 0;
            page-break-inside: avoid;
        }
        .topic-subject-label {
            font-size: 8px;
            font-weight: 700;
            color: {{ brand('primary', '#7a0202') }};
            padding: 3px 8px;
            background: #f5ecec;
            border-left: 3px solid {{ brand('primary', '#7a0202') }};
            margin: 0;
        }
        .topic-content {
            padding: 6px 10px;
            background: #fcfafa;
            border: 1px solid #eee;
            border-top: none;
            font-size: 7.5px;
            line-height: 1.8;
            color: #444;
        }
        .topic-content p {
            margin: 2px 0;
        }
        .topic-content ul, .topic-content ol {
            margin: 2px 0;
            padding-left: 14px;
        }
        .topic-content li {
            margin: 1px 0;
        }

        /* ── Single subject content box ── */
        .topic-box {
            padding: 12px 14px;
            background: #f9f9f9;
            border: 1px solid #e0dcdc;
            border-left: 4px solid {{ brand('primary', '#7a0202') }};
            border-radius: 4px;
            line-height: 2;
            font-size: 10px;
        }

        /* ── Footer ── */
        /* Footer removed as per requirement */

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
            <img src="{{ $logoBase64 }}" alt="Institute Logo">
        </div>
        @endif
        <h5 class="org-name">GLOBE ALLIED</h5>
        <p class="council-badge">HEALTHCARE SKILL COUNCIL</p>
        <p class="doc-title">
            @if($subject)
                Syllabus — {{ $subject }}
            @else
                Course Syllabus
            @endif
        </p>
        <p class="doc-ref">Curriculum &amp; Academic Planning Document</p>
        <p class="sub-info">
            @if($department)<span><strong>Department:</strong> {{ $department }}</span>@endif
            @if($course)<span><strong>Course:</strong> {{ $course }}</span>@endif
        </p>
    </div>

    @if(!$subject)
        {{-- Full syllabus view grouped by course and semester --}}
        @php
            $groupedByCourse = $syllabuses->groupBy('course');
        @endphp

        @forelse($groupedByCourse as $courseName => $courseSyllabuses)
            <div class="course-block">
                <div class="course-title">{{ $courseName }}</div>
                @php
                    $groupedBySemester = $courseSyllabuses->groupBy(function($item) {
                        return $item->semester ?: $item->year ?: 'Final';
                    });
                @endphp
                @foreach($groupedBySemester as $semester => $subjects)
                    @php
                        // Subjects listed in creation order — first created on top
                        $subjects = $subjects->sortBy('id')->values();
                    @endphp
                    <div class="semester-block">
                        <div class="semester-label">{{ $semester }}</div>
                        <table>
                            <thead>
                                <tr>
                                    <th style="width:4%;">#</th>
                                    <th style="width:30%;">Subject</th>
                                    <th style="width:12%;">Subject Code</th>
                                    <th style="width:13%;">Th. Marks</th>
                                    <th style="width:13%;">Th. Hrs</th>
                                    <th style="width:14%;">Pr. Marks</th>
                                    <th style="width:14%;">Pr. Hrs</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subjects as $index => $subj)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="col-subject">{{ $subj->subject_name }}</td>
                                    <td>{{ $subj->subject_code ?: '—' }}</td>
                                    <td class="col-marks">{{ $subj->theory_max_marks }}</td>
                                    <td>{{ $subj->theory_max_hours }}</td>
                                    <td class="col-marks">{{ $subj->practical_max_marks }}</td>
                                    <td>{{ $subj->practical_max_hours }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Topic content displayed below the table --}}
                        @foreach($subjects as $subj)
                            @if($subj->topic && trim(strip_tags($subj->topic)))
                            <div class="topic-section">
                                <div class="topic-subject-label">{{ $subj->subject_name }}@if($subj->subject_code) ({{ $subj->subject_code }})@endif — Topic / Syllabus Content</div>
                                <div class="topic-content">
                                    {!! $subj->topic !!}
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>
        @empty
            <p style="text-align:center; color:#999; padding:30px 0;">
                <em>No syllabus data found.</em>
            </p>
        @endforelse
    @else
        {{-- Single subject view --}}
        @php
            $single = $syllabuses->first();
        @endphp
        @if($single)
            <div class="meta-bar">
                <strong>Subject:</strong> {{ $single->subject_name }} &nbsp;|&nbsp;
                <strong>Subject Code:</strong> {{ $single->subject_code ?: '—' }} &nbsp;|&nbsp;
                <strong>Semester:</strong> {{ $single->semester ?: $single->year ?: 'Final' }} &nbsp;|&nbsp;
                <strong>Theory:</strong> {{ $single->theory_max_marks }} marks / {{ $single->theory_max_hours }} hrs &nbsp;|&nbsp;
                <strong>Practical:</strong> {{ $single->practical_max_marks }} marks / {{ $single->practical_max_hours }} hrs
            </div>

            @if($single->topic && trim(strip_tags($single->topic)))
                <div class="topic-box">
                    {!! $single->topic !!}
                </div>
            @else
                <p style="text-align:center; color:#999; padding:20px 0;">
                    <em>No topic/content details available for this subject.</em>
                </p>
            @endif
        @endif
    @endif

    </body>
</html>
