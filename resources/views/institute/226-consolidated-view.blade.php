<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consolidated_Marksheet_{{ trim(preg_replace('/[^A-Za-z0-9]+/', '_', ($consolidated->enrollment_no ?? '') . '_' . ($consolidated->student_name ?? '')), '_') }}</title>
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
            font-size: 14.5px; line-height: 1.95; text-align: justify; color: #222;
            margin: 8px 0 16px; text-indent: 34px;
        }
        .certify b { color: {{ brand('primary', '#7a0202') }}; }

        table.info { width: 100%; border-collapse: collapse; margin: 4px 0 16px; font-size: 12.5px; }
        table.info td { border: 1px solid #b9b9c4; padding: 6px 11px; }
        table.info td.k { width: 24%; background: #faf6f6; color: #444; font-weight: bold; white-space: nowrap; }

        table.marks { width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 14px; }
        table.marks th, table.marks td { border: 1px solid #9a9aa6; padding: 5px 7px; text-align: center; }
        table.marks thead th { background: #f7ecec; color: {{ brand('primary', '#7a0202') }}; font-weight: bold; }
        table.marks td.sub { text-align: left; font-weight: 500; }
        table.marks tr.year-row td {
            background: #fdf3f3; color: {{ brand('primary', '#7a0202') }}; font-weight: bold; text-align: left;
            letter-spacing: .5px; padding: 5px 9px;
        }
        table.marks td.total-row { background: #faf6f6; font-weight: bold; }

        .note { font-size: 11.5px; color: #555; line-height: 1.7; margin-bottom: 10px; text-align: justify; }

        .sign-row { display: flex; justify-content: space-between; align-items: flex-end; margin-top: auto; padding-top: 22px; }
        .issue { font-size: 12px; color: #444; }
        .issue .email { color: #777; font-size: 11px; }
        .sign-box { text-align: center; }
        .sign-box img { height: 54px; width: auto; mix-blend-mode: multiply; }
        .sign-box .n { font-size: 12.5px; font-weight: bold; color: #222; border-top: 1px solid #999; padding-top: 3px; margin-top: 2px; }
        .sign-box .o { font-size: 10.5px; color: #666; }

        .ids-row { display: flex; justify-content: space-between; align-items: flex-end; gap: 14px; margin-top: 18px; }
        .id-box { font-size: 11px; color: #333; }
        .id-box .lbl { color: {{ brand('primary', '#7a0202') }}; font-weight: bold; letter-spacing: .5px; }
        .id-box img.barcode { height: 44px; width: 190px; mix-blend-mode: multiply; }
        .qr-wrap img { height: 74px; width: 74px; }

        .action-footer { max-width: 210mm; margin: 14px auto 0; display: flex; gap: 10px; justify-content: center; }
        .action-footer button, .action-footer a {
            border-radius: 8px; padding: 9px 18px; font-size: 13px; cursor: pointer; text-decoration: none;
            border: 1px solid #c9ccd6; background: #fff; color: #333;
        }
    </style>
</head>
<body>
@include('verification._auth-strip', ['authDoc' => $consolidated ?? null])
    <div class="toolbar no-print">
        <span class="t">Consolidated Marksheet — {{ $consolidated->student_name }} ({{ $consolidated->enrollment_no }})</span>
        <button class="btn-print" id="downloadPdfBtn">&#11015; Download PDF</button>
    </div>

    <div class="action-footer no-print">
        <button onclick="printConsolidated()">&#128424;&#65039; print</button>
        <a href="{{ url()->previous() }}">&larr; back</a>
    </div>

    @php
        $svc = new \App\Services\Transcript226Service();
        $student = $svc->studentFor((string) $consolidated->enrollment_no);
        $studentName = strtoupper($student->old_name ?? $consolidated->student_name);
        $fatherName  = $student->old_fathername ?? '';
        $sex         = ucfirst(strtolower($student->old_gender ?? ($student->gender ?? '')));
        $relWord     = strtolower($sex) === 'female' ? 'D/O' : 'S/O';
        $salut       = strtolower($sex) === 'female' ? 'Ms.' : 'Mr.';
        $dob         = $student->old_dob ?? '';
        $courseName  = $consolidated->course;
        $duration    = \App\Models\ClgSkillDevelopment226::where('course', $consolidated->course)
            ->whereNotNull('duration')->where('duration', '!=', '')->value('duration') ?? '';
        // A DUPLICATE copy prints the date of issue the admin chose for the copy
        // — never the original consolidated marksheet's date.
        $shownDate   = !empty($dupDoc)
            ? ($dupDoc->date_of_issue ? \Carbon\Carbon::parse($dupDoc->date_of_issue)->format('d-m-Y') : '')
            : ($consolidated->issue_date ? \Carbon\Carbon::parse($consolidated->issue_date)->format('d-m-Y') : '');
        $logo        = brand_asset('assets/images/old-logo.webp');
        $signImg     = asset('assets/images/old-sign.png');
        $pdfName     = 'Consolidated_Marksheet_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
                        ($consolidated->enrollment_no ?? '') . '_' . ($consolidated->student_name ?? '')), '_');

        // Frozen approved years (fallback: live approved years)
        $years = collect($consolidated->years ?? [])->filter()->values()->all();
        if (empty($years) && $student) {
            $years = $svc->approvedSemesterYears($student);
        }

        // Build per-year subject rows from the approved marksheets (live data,
        // ordered by the syllabus subject codes like the official marksheet).
        $subjectCodes = $student ? $svc->subjectCodesFor($student) : [];
        $yearData = [];
        $grandFull = 0; $grandObtained = 0;
        foreach ($years as $year) {
            $rows = $svc->marksForYear((string) $consolidated->enrollment_no, (string) $year, $subjectCodes);
            $yearFull = 0; $yearObtained = 0;
            foreach ($rows as $r) {
                $yearFull += (int) ($r->theory_max_marks ?? 0) + (int) ($r->practical_max_marks ?? 0);
                $yearObtained += (int) ($r->theory_marks ?? 0) + (int) ($r->practical_marks ?? 0);
            }
            $grandFull += $yearFull;
            $grandObtained += $yearObtained;
            $yearData[] = ['year' => $year, 'rows' => $rows, 'full' => $yearFull, 'obtained' => $yearObtained];
        }

        $overallGrade = 'N/A';
        $percentage = null;
        if ($grandFull > 0) {
            $percentage = round(($grandObtained / $grandFull) * 100, 2);
            $overallGrade = 'F';
            if ($percentage >= 90) { $overallGrade = 'A+'; }
            elseif ($percentage >= 80) { $overallGrade = 'A'; }
            elseif ($percentage >= 70) { $overallGrade = 'B+'; }
            elseif ($percentage >= 60) { $overallGrade = 'B'; }
            elseif ($percentage >= 50) { $overallGrade = 'C'; }
        }

        // Barcode + QR (inline PNG, same mechanism as the transcript/certificate)
        $barcodeImg = null;
        try {
            $barcodeImg = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                (string) $consolidated->barcode,
                \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128,
                2, 44
            ));
        } catch (\Throwable $e) { $barcodeImg = null; }

        // Documents dated on/after the legacy cutover encode the public verify
        // link; earlier ones keep the inline-details QR they were printed with.
        $__qrSource = !empty($dupDoc) ? $dupDoc : ($consolidated instanceof \Illuminate\Database\Eloquent\Model ? $consolidated : null);
        $qrText = app(\App\Services\DocumentAuthenticationService::class)->legacyQrUrl(
            $shownDate,
            '22_26',
            $consolidated->enrollment_no ?? null,
            !empty($dupDoc) ? 'DP' : 'CM',
            $__qrSource?->getTable(),
            $__qrSource ? (int) $__qrSource->getKey() : null,
            [
                'student_name' => $consolidated->student_name ?? '',
                'course' => $consolidated->course ?? '',
                'issue_date' => $shownDate,
            ],
            !empty($dupDoc)
        ) ?: 'NAME: ' . ($consolidated->student_name ?? '') . ', ENROLLMENT NO: ' . ($consolidated->enrollment_no ?? '') .
            ', COURSE: ' . ($consolidated->course ?? '') .
            ', DATE OF ISSUE: ' . $shownDate;
        $qrSrc = 'https://quickchart.io/qr?text=' . urlencode($qrText);
    @endphp

    <div class="sheet" id="consolidatedSheet">
        <div class="brand">
            <div><img src="{{ $logo }}" alt="RAHSC" onerror="this.style.display='none'"></div>
            <div>
                <div class="title">Rural Allied Healthcare Skill Council of India</div>
                <div class="sub">(An Autonomous Institution, Recognized by the Government of India)</div>
            </div>
        </div>

        <div class="doc-title"><span>CONSOLIDATED MARKSHEET</span></div>
        @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
        @php
            try {
                $__ds = (isset($authOverride) && $authOverride) ? $authOverride
                    : app(\App\Services\DocumentAuthenticationService::class)->forSource($consolidated->getTable(), (int) $consolidated->getKey());
                $docSerial = (string) ($__ds?->document_serial_no ?? '');
            } catch (\Throwable $e) { $docSerial = ''; }
        @endphp
        <div class="doc-sub">SR. NO: {{ $docSerial ?: '—' }}</div>

        <div class="certify">
            This is to certify that {{ $salut }} <b>{{ $studentName }}</b>
            @if($fatherName) ({{ $relWord }} Mr. <b>{{ strtoupper($fatherName) }}</b>) @endif
            bearing Enrollment No. <b>{{ $consolidated->enrollment_no }}</b> was a bona fide student of this institution
            and has successfully completed the <b>{{ $courseName }}</b> Course @if($duration) of {{ $duration }} duration @endif.
            @if($sex) The candidate is {{ strtolower($sex) === 'female' ? 'a female' : 'a male' }} candidate @endif
            @if($dob) born on <b>{{ $dob }}</b>. @endif
        </div>

        <table class="info">
            <tr>
                <td class="k">STUDENT NAME</td>
                <td>{{ $studentName }}</td>
                <td class="k">ENROLLMENT NO.</td>
                <td>{{ $consolidated->enrollment_no }}</td>
            </tr>
            <tr>
                <td rowspan="2" class="k">FATHER'S/HUSBAND'S NAME</td>
                <td rowspan="2">{{ strtoupper($fatherName) }}</td>
                <td class="k">DATE OF BIRTH</td>
                <td>{{ $dob }}</td>
            </tr>
            <tr>
                <td class="k">COURSE NAME</td>
                <td>{{ $courseName }}</td>
            </tr>
            <tr>
                <td class="k">INSTITUTE/COLLEGE NAME</td>
                <td>{{ $consolidated->institute_name }}</td>
                <td class="k">DATE OF ISSUE</td>
                <td>{{ $shownDate ?: '—' }}</td>
            </tr>
        </table>

        <table class="marks">
            <thead>
                <tr>
                    <th style="width:6%;">SR</th>
                    <th style="width:34%;">SUBJECT</th>
                    <th style="width:10%;">CODE</th>
                    <th style="width:10%;">MAX</th>
                    <th style="width:10%;">OBT</th>
                    <th style="width:10%;">RESULT</th>
                    <th style="width:10%;">GRADE</th>
                    <th style="width:10%;">YEAR</th>
                </tr>
    </thead>
            <tbody>
                @forelse($yearData as $yd)
                    <tr class="year-row"><td colspan="8">YEAR: {{ $yd['year'] }}</td></tr>
                    @forelse($yd['rows'] as $i => $r)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="sub">{{ $r->subject_name }}</td>
                            <td>{{ $r->subject_code ?: ($subjectCodes[$r->subject_name] ?? '—') }}</td>
                            <td>{{ (int) $r->theory_max_marks + (int) $r->practical_max_marks }}</td>
                            <td>{{ (int) $r->theory_marks + (int) $r->practical_marks }}</td>
                            <td>{{ strtoupper($r->result ?? '—') }}</td>
                            <td>{{ strtoupper($r->grade ?? '—') }}</td>
                            <td>{{ $yd['year'] }}</td>
                        </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="3" style="text-align:right;">YEAR TOTAL</td>
                        <td>{{ $yd['full'] }}</td>
                        <td>{{ $yd['obtained'] }}</td>
                        <td colspan="3"></td>
                    </tr>
                @empty
                    <tr><td colspan="8">No approved marks data found.</td></tr>
                @endforelse
            </tbody>
            @if($grandFull > 0)
                <tfoot>
                    <tr class="total-row">
                        <td colspan="3" style="text-align:right;">GRAND TOTAL</td>
                        <td>{{ $grandFull }}</td>
                        <td>{{ $grandObtained }}</td>
                        <td colspan="2">{{ $percentage !== null ? $percentage . '%' : '' }}</td>
                        <td>{{ $overallGrade }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <div class="note">
            This consolidated marksheet combines the marks of all approved examinations of the above-mentioned
            candidate. This is issued at the request of the candidate for submission to the concerned authority.
            Any alteration renders this document invalid.
        </div>

        <div class="ids-row">
            <div class="id-box">
                <span class="lbl">BARCODE</span><br>
                @if($barcodeImg)
                    <img class="barcode" src="data:image/png;base64,{{ $barcodeImg }}" alt="barcode">
                @else
                    {{ $consolidated->barcode }}
                @endif
            </div>
            <div class="qr-wrap">
                <img src="{{ $qrSrc }}" alt="qr" style="height: 74px; width: 74px;">
            </div>
        </div>

        <div class="sign-row">
            <div class="issue">
                @if($shownDate)Date of Issue: {{ $shownDate }}<br>@endif
                <span class="email">Email- info.rahscindia@gmail.com</span>
            </div>
            <div class="sign-box">
                <img src="{{ $signImg }}" alt="" onerror="this.style.display='none'">
                <div class="n">Controller of Examination</div>
                <div class="o">Rural Allied Healthcare Skill Council of India</div>
            </div>
        </div>
    </div>

    <script>
        window.printConsolidated = function () { document.getElementById('downloadPdfBtn').click(); };
        document.getElementById('downloadPdfBtn').addEventListener('click', function () {
            var original = document.title;
            document.title = '{{ $pdfName }}';
            window.addEventListener('afterprint', function restore() {
                document.title = original;
                window.removeEventListener('afterprint', restore);
            });
            setTimeout(function () { window.print(); }, 60);
        });
    </script>
</body>
</html>
