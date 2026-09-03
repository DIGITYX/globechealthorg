<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Transcript - {{ $transcript->student_name }} ({{ $transcript->enrollment_no }})</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #4a4a3a;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .toolbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #2c3e50;
            padding: 10px 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
            z-index: 50;
        }
        .toolbar button {
            padding: 8px 18px;
            border: 0;
            border-radius: 4px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            cursor: pointer;
            color: #fff;
        }
        .btn-print { background: #0d6efd; }
        .btn-image { background: #7a0202; }
        .sheet {
            margin-top: 58px;
            width: 1000px;
            min-height: 1414px;
            flex-shrink: 0;
            position: relative;
            border: 3px solid #2c3e50;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .5);
            padding: 45px 50px;
        }
        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }
        .logo-img { width: 100px; }
        .header-center { flex: 1; text-align: center; padding: 0 20px; }
        .main-title {
            color: #a93226;
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            line-height: 1.25;
        }
        .sub-title {
            color: #a93226;
            font-size: 13.5px;
            margin-top: 4px;
            letter-spacing: .5px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .transcript-no-box { text-align: right; font-size: 13px; font-weight: bold; line-height: 1.5; }
        .banner {
            background: #a93226;
            color: #fff;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 3px;
            padding: 8px 0;
            margin: 12px 0 18px;
            text-transform: uppercase;
        }
        /* Info block */
        .info-block { font-size: 15.5px; margin-bottom: 16px; }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px 40px;
            border: 1px solid #333;
            padding: 12px 16px;
        }
        .info-item { line-height: 1.7; }
        .info-item b { display: inline-block; min-width: 170px; }
        .info-item .val { text-decoration: underline; text-transform: capitalize; }
        /* Year tables */
        .year-title {
            background: #f9f0c9;
            font-weight: bold;
            font-size: 15px;
            padding: 5px 10px;
            margin-top: 14px;
            margin-bottom: 4px;
            border: 1px solid #c9b458;
            text-transform: capitalize;
        }
        table.subjects {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        table.subjects th, table.subjects td {
            border: 1px solid #444;
            padding: 4px 6px;
            text-align: center;
        }
        table.subjects thead th {
            background: #eae0c8;
            font-size: 13.5px;
        }
        table.subjects td.subj { text-align: left; text-transform: capitalize; }
        table.subjects .totals-row { background: #e8f5e9; font-weight: bold; }
        /* Summary */
        .summary {
            margin-top: 18px;
            border: 2px solid #2c3e50;
            padding: 10px 14px;
            font-size: 15.5px;
            line-height: 1.8;
            background: #fbfbfb;
        }
        /* Footer */
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 40px;
            gap: 20px;
        }
        .footer .qr-box { text-align: center; }
        .footer .qr-box img { width: 110px; height: 110px; }
        .footer .qr-box p, .footer .barcode-box p { font-size: 11px; margin-top: 2px; }
        .footer .barcode-box { text-align: center; }
        .footer .barcode-box img { height: 52px; }
        .footer .issue-date { text-align: center; font-size: 13px; font-weight: bold; }
        .foot-note { margin-top: 10px; text-align: center; font-size: 11.5px; color: #555; }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet {
                margin: 0;
                border: 0;
                box-shadow: none;
                width: 100%;
                min-height: 0;
                padding: 8mm;
            }
            @page { size: A4 portrait; margin: 10mm; }
            .year-title, table.subjects { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <button class="btn-print" onclick="window.print()">&#128424; Print / Download PDF</button>
        <button class="btn-image" id="saveImageBtn">&#128444; Save Image</button>
    </div>

    <div class="sheet" id="transcriptSheet">
        @php
            $dup = $dupDoc ?? null;
            $shownNo = $dup ? $dup->duplicate_no : $transcript->transcript_no;
            $shownDate = $dup && $dup->date_of_issue
                ? $dup->date_of_issue->format('d/m/Y')
                : ($transcript->issue_date ? \Carbon\Carbon::parse($transcript->issue_date)->format('d/m/Y') : '');
        @endphp
        @if($dup)
            <style>
                .dup-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 60; overflow: hidden; }
                .dup-watermark { position: absolute; top: 42%; left: 50%; transform: translate(-50%,-50%) rotate(-28deg); font-size: 120px; font-weight: 900; color: rgba(169,50,38,.09); letter-spacing: 16px; white-space: nowrap; border: 8px solid rgba(169,50,38,.16); padding: 8px 48px; }
                .dup-band { position: absolute; top: 8px; left: 50%; transform: translateX(-50%); background: #a93226; color: #fff; font-size: 13px; font-weight: 800; letter-spacing: 3px; padding: 4px 22px; border-radius: 3px; }
            </style>
            <div class="dup-overlay">
                <div class="dup-watermark">DUPLICATE</div>
                <div class="dup-band">DUPLICATE DOCUMENT</div>
            </div>
        @endif
        <!-- Header -->
        <div class="header">
            <div>
                <img src="{{ asset('assets/images/old-logo.webp') }}" alt="RAHSC Logo" class="logo-img">
            </div>
            <div class="header-center">
                <div class="main-title">Rural Allied Healthcare Skill Council of India</div>
                <div class="sub-title">(An Autonomous Institution, Recognized by the Government of India)</div>
            </div>
            <div class="transcript-no-box">
                @if($dup)
                    <span style="color:#666; font-size:11px;">Original Transcript No:<br>{{ $transcript->transcript_no }}</span><br>
                    Duplicate No:<br>
                    <span style="color:#a93226;">{{ $dup->duplicate_no }}</span>
                @else
                    Transcript No:<br>
                    <span style="color:#a93226;">{{ $transcript->transcript_no }}</span>
                @endif
            </div>
        </div>

        <div class="banner">Academic Transcript</div>

        @php
            $studentName = $student->old_name ?? $transcript->student_name;
            $fatherName = $student->old_fathername ?? '';
            $motherName = $student->old_mothername ?? '';
            $dob = $student->old_dob ?? '';
            $duration = \App\Models\ClgSkillDevelopment::where('course', $transcript->course)->where('deleted', 0)->value('duration') ?? '';
        @endphp

        <div class="info-block">
            <div class="info-grid">
                <div class="info-item"><b>Name</b> : <span class="val">{{ $studentName }}</span></div>
                <div class="info-item"><b>Father's Name</b> : <span class="val">{{ $fatherName }}</span></div>
                <div class="info-item"><b>Mother's Name</b> : <span class="val">{{ $motherName }}</span></div>
                <div class="info-item"><b>Date of Birth</b> : <span class="val">{{ $dob }}</span></div>
                <div class="info-item"><b>Enrollment No.</b> : <span class="val">{{ $transcript->enrollment_no }}</span></div>
                <div class="info-item"><b>Date of Issue</b> : <span class="val">{{ $shownDate }}</span></div>
                <div class="info-item"><b>Centre / Institute</b> : <span class="val">{{ $transcript->institute_name }}@if($institute && $institute->institute_code) ({{ $institute->institute_code }})@endif</span></div>
                <div class="info-item"><b>Course</b> : <span class="val">{{ $transcript->course }}@if($duration) ({{ $duration }})@endif</span></div>
            </div>
        </div>

        @php $serial = 1; @endphp
        @forelse($yearData as $year)
            <div class="year-title">{{ $year['year'] }} — {{ $year['year'] }} Examination</div>
            <table class="subjects">
                <thead>
                    <tr>
                        <th style="width:5%;">Sr.</th>
                        <th style="width:11%;">Subject<br>Code</th>
                        <th style="width:34%;">Subject</th>
                        <th style="width:10%;">Max Marks<br>(T / P)</th>
                        <th style="width:10%;">Marks<br>Obtained (T / P)</th>
                        <th style="width:8%;">Grade</th>
                        <th style="width:11%;">Theory<br>Hours</th>
                        <th style="width:11%;">Practical<br>Hours</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($year['rows'] as $r)
                        @php
                            $tMax = (int) ($r->theory_max_marks ?? 0);
                            $pMax = (int) ($r->practical_max_marks ?? 0);
                            $tObt = (int) ($r->theory_marks ?? 0);
                            $pObt = (int) ($r->practical_marks ?? 0);
                            $subTotalFull = $tMax + $pMax;
                            $subTotalObt = $tObt + $pObt;
                        @endphp
                        <tr>
                            <td>{{ $serial++ }}</td>
                            <td>{{ $r->subject_code ?: '-' }}</td>
                            <td class="subj">{{ $r->subject_name }}</td>
                            <td>{{ $tMax }} / {{ $pMax }}<br><small>({{ $subTotalFull }})</small></td>
                            <td>{{ $tObt }} / {{ $pObt }}<br><small>({{ $subTotalObt }})</small></td>
                            <td>{{ $r->grade ?: '-' }}</td>
                            <td>{{ $r->theory_hours ?? '-' }}</td>
                            <td>{{ $r->practical_hours ?? '-' }}</td>
                        </tr>
                    @endforeach
                    <tr class="totals-row">
                        <td colspan="2" style="text-align:right;">{{ $year['year'] }} Total</td>
                        <td class="subj">&nbsp;</td>
                        <td>{{ $year['full'] ?: 0 }}</td>
                        <td>{{ $year['obtained'] ?: 0 }}</td>
                        <td>&nbsp;</td>
                        <td>{{ $year['theory_hours'] ?: 0 }}</td>
                        <td>{{ $year['practical_hours'] ?: 0 }}</td>
                    </tr>
                </tbody>
            </table>
        @empty
            <p style="text-align:center; color:#777;">No subject data available.</p>
        @endforelse

        <div class="summary">
            <b>Grand Total :</b> {{ $grandObtained }} / {{ $grandFull }}
            @if($percentage !== null) ({{ $percentage }}%) @endif
            &nbsp;|&nbsp; <b>Overall Grade :</b> {{ $overallGrade }}
            &nbsp;|&nbsp; <b>Total Hours :</b> Theory {{ $grandTheoryHours }} + Practical {{ $grandPracticalHours }}
        </div>

        <div class="footer">
            <div class="barcode-box">
                @if($barcodeImg)
                    <img src="data:image/png;base64,{{ $barcodeImg }}" alt="Barcode">
                    <p><b>{{ $shownNo }}</b></p>
                @else
                    <p><b>{{ $shownNo }}</b></p>
                @endif
            </div>
            <div class="issue-date">
                Date of Issue<br>
                <b>{{ $shownDate }}</b>
            </div>
            <div class="qr-box">
                <img src="https://quickchart.io/qr?text={{ urlencode($qrText) }}" alt="QR Code">
                <p>Scan to Verify</p>
            </div>
        </div>

        <div class="foot-note">This is a computer-generated transcript and does not require a signature.</div>
    </div>

    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    <script>
        document.getElementById('saveImageBtn').addEventListener('click', function () {
            var sheet = document.getElementById('transcriptSheet');
            html2canvas(sheet, { scale: 2, useCORS: true }).then(function (canvas) {
                var link = document.createElement('a');
                link.download = 'transcript-{{ $transcript->transcript_no }}.jpg';
                link.href = canvas.toDataURL('image/jpeg', 0.95);
                link.click();
            });
        });
    </script>
</body>
</html>
