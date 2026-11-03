<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Record - {{ $record->student_name }} ({{ $record->enrollment_no }})</title>
    <style>
        /* Maroon matches the transcript statement so the two documents read as
           one family. Print CSS keeps the borders crisp via the browser's
           own print-to-PDF (vector), same as the transcript page. */
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 24px;
            background: #fff;
            color: #222;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 16mm 14mm;
            background: #fff;
        }
        .maroon { color: #9a2d2d; }
        .center { text-align: center; }
        h1 { font-size: 26px; margin: 0; letter-spacing: 1px; }
        .org { font-size: 17px; font-weight: bold; text-transform: uppercase; line-height: 1.25; }
        .sub { font-size: 11px; font-weight: bold; text-transform: uppercase; margin-top: 3px; }
        .meta { margin: 18px 0; line-height: 1.9; font-size: 14px; }
        .meta td { padding: 1px 0; }
        .meta td:first-child { font-weight: bold; width: 230px; }
        .overall {
            border: 2px solid #9a2d2d;
            padding: 10px 14px;
            margin: 18px 0;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .overall strong { font-size: 20px; }
        h3.year { font-size: 15px; margin: 22px 0 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        th, td { border: 1.5px solid #9a2d2d; padding: 6px 5px; }
        th { background: #f7ecec; text-align: center; font-weight: bold; }
        td.num { text-align: center; }
        td.pct { font-weight: bold; }
        tfoot td { background: #f7ecec; font-weight: bold; text-align: center; }
        .foot { margin-top: 26px; display: flex; justify-content: space-between; align-items: flex-end; }
        .sign { text-align: center; font-size: 12px; }
        .sign .line { border-top: 1px solid #333; width: 190px; margin: 46px auto 5px; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { box-shadow: none; width: auto; min-height: auto; padding: 12mm; }
            thead { display: table-header-group; }   /* repeat header across pages */
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
@include('verification._auth-strip', ['authDoc' => $record ?? null])

    <div class="sheet">
        @if(!empty($sign->old_logo))
            <div class="center" style="margin-bottom:10px;">
                <img src="{{ asset('storage/' . $sign->old_logo) }}" alt="Organisation Logo"
                     style="width:88px;height:88px;object-fit:contain;">
            </div>
        @endif

        <div class="org maroon center">Rural Allied Healthcare Skill Council of India</div>
        <div class="sub maroon center">(An Autonomous Institution, Recognized by the Government of India)</div>

        <div class="center" style="margin:22px 0 6px;">
            <h1 class="maroon">ATTENDANCE RECORD</h1>
            @include('verification._dup-gen-note', ['dupDoc' => $duplicate ?? null])
            {{-- Display-only (§14): legacy attendance_no only for old (RA); 22_26/new
                 show the registry Document Serial No. (which _auth-strip also prints). --}}
            @php
                $__attSection = $record->section ?? null;
                $__attOld = $__attSection === 'old';
                $__attSerial = null;
                if (!$__attOld) {
                    try {
                        // A DUPLICATE copy prints its OWN DP serial (the shared
                        // $authOverride registry row) — never the original
                        // attendance record's AT serial.
                        $__attSerial = !empty($duplicate)
                            ? (($authOverride ?? null)?->document_serial_no ?: null)
                            : app(\App\Services\DocumentAuthenticationService::class)
                                ->serialFor($record, 'AT');
                    } catch (\Throwable $e) {
                        $__attSerial = null;
                    }
                }
            @endphp
            @if($__attOld && !empty($record->attendance_no))
                <p class="maroon" style="font-weight:600;margin:6px 0 0;">
                    ATTENDANCE NO : {{ $record->attendance_no }}
                </p>
            @elseif(!$__attOld)
                <p class="maroon" style="font-weight:600;margin:6px 0 0;">
                    SERIAL NO : {{ $__attSerial ?: '—' }}
                </p>
            @endif
        </div>

        <table class="meta">
            <tr><td>NAME</td><td>{{ strtoupper((string) $record->student_name) }}</td></tr>
            <tr><td>ENROLLMENT NO</td><td>{{ $record->enrollment_no }}</td></tr>
            <tr><td>COURSE NAME</td><td>{{ $record->course }}</td></tr>
            <tr><td>INSTITUTE / COLLEGE NAME</td><td>{{ $record->institute_name }}</td></tr>
            @php
                // A DUPLICATE copy prints the date of issue the admin chose for
                // the copy — never the original record's date.
                $__attIssueDate = !empty($duplicate)
                    ? ($duplicate->date_of_issue ?: null)
                    : $record->issue_date;
            @endphp
            <tr><td>DATE OF ISSUE</td>
                <td>{{ $__attIssueDate ? \Carbon\Carbon::parse($__attIssueDate)->format('d-m-Y') : '-' }}</td></tr>
        </table>

        <div class="overall maroon">
            <span>OVERALL ATTENDANCE</span>
            <strong>{{ $total_percentage !== null ? number_format((float) $total_percentage, 2) . ' %' : '-' }}</strong>
        </div>

        @forelse($years as $year)
            <h3 class="year maroon">{{ $year['year'] }}</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width:44px;">SL<br>NO.</th>
                        <th style="width:74px;">Subject<br>Code</th>
                        <th>SUBJECT(S) / PAPER(S)</th>
                        <th style="width:74px;">Theory<br>Hours</th>
                        <th style="width:66px;">Theory<br>%</th>
                        <th style="width:82px;">Practical<br>Hours</th>
                        <th style="width:66px;">Practical<br>%</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $tHours = $tMax = $pHours = $pMax = 0;
                    @endphp
                    @foreach($year['rows'] as $i => $s)
                        @php
                            // A subject only counts the parts it actually has; the
                            // missing side prints "-" (same rule as the entry form).
                            $hasTh = $s['has_theory'] ?? true;
                            $hasPr = $s['has_practical'] ?? true;
                            if ($hasTh) {
                                $tHours += (float) ($s['theory_hours'] ?? 0);
                                $tMax   += (float) ($s['course_theory_hours'] ?? 0);
                            }
                            if ($hasPr) {
                                $pHours += (float) ($s['practical_hours'] ?? 0);
                                $pMax   += (float) ($s['course_practical_hours'] ?? 0);
                            }
                        @endphp
                        <tr>
                            <td class="num">{{ $i + 1 }}</td>
                            <td class="num">{{ $s['subject_code'] ?? '-' }}</td>
                            <td>{{ $s['subject_name'] }}</td>
                            <td class="num">
                                @if($hasTh)
                                    {{ $s['theory_hours'] !== null ? rtrim(rtrim(number_format((float) $s['theory_hours'], 2), '0'), '.') : '-' }}
                                    @if($s['course_theory_hours'] !== null)
                                        <span class="maroon">/ {{ rtrim(rtrim(number_format((float) $s['course_theory_hours'], 2), '0'), '.') }}</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td class="num pct maroon">
                                {{ $s['theory_percentage'] !== null ? number_format((float) $s['theory_percentage'], 2) . '%' : '-' }}
                            </td>
                            <td class="num">
                                @if($hasPr)
                                    {{ $s['practical_hours'] !== null ? rtrim(rtrim(number_format((float) $s['practical_hours'], 2), '0'), '.') : '-' }}
                                    @if($s['course_practical_hours'] !== null)
                                        <span class="maroon">/ {{ rtrim(rtrim(number_format((float) $s['course_practical_hours'], 2), '0'), '.') }}</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td class="num pct maroon">
                                {{ $s['practical_percentage'] !== null ? number_format((float) $s['practical_percentage'], 2) . '%' : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">TOTAL ({{ $year['year'] }})</td>
                        <td class="num">{{ rtrim(rtrim(number_format($tHours, 2), '0'), '.') }} / {{ rtrim(rtrim(number_format($tMax, 2), '0'), '.') }}</td>
                        <td class="num">
                            {{ $tMax > 0 ? number_format(($tHours / $tMax) * 100, 2) . '%' : '-' }}
                        </td>
                        <td class="num">{{ rtrim(rtrim(number_format($pHours, 2), '0'), '.') }} / {{ rtrim(rtrim(number_format($pMax, 2), '0'), '.') }}</td>
                        <td class="num">
                            {{ $pMax > 0 ? number_format(($pHours / $pMax) * 100, 2) . '%' : '-' }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        @empty
            <p class="center" style="margin:24px 0;">No subjects were recorded for this attendance record.</p>
        @endforelse

        <div class="foot">
            <div class="sign maroon">
                <div class="line"></div>
                Principal / Authorised Signatory
            </div>
            <div class="sign maroon">
                <div class="line"></div>
                {{ $sign->director_academics ?? 'Director Academics' }}
            </div>
        </div>
    </div>
</body>
</html>
