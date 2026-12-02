<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statement of Marks - {{ $semSem->enrollment_no }}</title>
    {{-- Project font (Montserrat), same as the admin panel --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "Montserrat", Arial, sans-serif;
            background: #d9d9d9;
            padding: 20px;
            font-weight: bold;
        }

        /* These three header lines stay in Roman (serif), everything else uses the
           project font (Montserrat). */
        .subtitle, .main-title, .year {
            font-family: 'Times New Roman', Times, serif;
        }

        .a4-container, .a4-container * { font-weight: bold; }

        /* Authored at 255mm wide. min-height is set to the A4 ratio at that width
           (255 * 297/210 = 360.6mm) so the sheet — and therefore the html2canvas
           JPG — is exactly A4 proportioned. Print scales the whole 255mm sheet down
           to a 210mm A4 page (see @media print), so PDF and JPG match. */
        .a4-container {
            width: 255mm;
            min-height: 360.6mm;
            margin: 0 auto;
            position: relative;
            background-color: #fdfaf3;
            background-image: url("{{ asset('assets/images/marksheetback.png') }}");
            background-size: 100% 100%;
            background-position: center top;
            background-repeat: no-repeat;
            padding: 15mm;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }

        /* Background rendered as a real <img> too so it ALWAYS shows:
           browser, print/PDF and JPG (html2canvas). CSS background-image
           is dropped by browsers when printing without "background graphics". */
        .bg-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            z-index: 0;
            display: block;
        }

        .content-wrapper { position: relative; z-index: 1; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            margin-top: -33px;
        }

        .logo { width: 110px; height: 110px; flex-shrink: 0; object-fit: contain; }

        .header-center { text-align: center; flex: 1; margin: 0px 180px;color: #9a2d2d; }

        .council-name {
            background: linear-gradient(135deg, #ffb84d 0%, #ff8c00 100%);
            color: white;
            padding: 10px 30px;
            border-radius: 50px;
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 2px;
            display: inline-block;
            box-shadow: 0 3px 10px rgba(255, 140, 0, 0.3);
        }

        .serial-no { color: #9a2d2d; font-size: 14px; font-weight: bold; }

        .subtitle {
            text-align: center;
            color: red;
            font-size: 16px;
            margin-bottom: 15px;
            margin-left: 50px;
            font-weight: 500;
        }

        .title-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .title-left { flex: 1; }

        .main-title {
            color: #9a2d2d;
            font-size: 33px;
            font-weight: 400;
            text-align: center;
            letter-spacing: 1px;
            margin-bottom: 6px;
            margin-left: 184px;
        }

        .year { color: #9a2d2d; font-size: 24px; font-weight: bold; text-align: center; margin-left: 214px;}

        /* Duplicate copy only: re-aligned header/title to balance the "DUPLICATE" band. */
        .a4-container.dup .header-center { margin: 0px 160px; }
        .a4-container.dup .serial-no    { margin-right: -40px; }
        .a4-container.dup .subtitle     { margin-left: 0px; }
        .a4-container.dup .title-left   { margin-right: 53px; }
        .a4-container.dup .main-title   { margin-left: 184px; }
        .a4-container.dup .year         { margin-left: 187px; }

        .student-photo {
            width: 130px;
            height: 140px;
            border: 2px solid #9a2d2d;
            object-fit: cover;
        }

        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 7px;
            font-size: 14px;
            line-height: 1.2;
            margin-right: -237px;
        }

        .info-label { color: #9a2d2d; font-weight: bold; }
        .info-value { color: #9a2d2d; font-weight: bold; }
        .info-row { margin-bottom: 5px; }

        .marks-table-container { margin: var(--sec-gap, 18px) 0; overflow-x: auto; }

        /* Single-line border technique (border-collapse: separate + each cell
           draws only its right & bottom border) so html2canvas renders ONE clean
           line per edge. With border-collapse: collapse, html2canvas draws each
           cell's shared border separately, doubling them → bold borders in the JPG. */
        .marks-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-top: 2px solid #9a2d2d;
            border-left: 2px solid #9a2d2d;
            background: transparent;
            font-size: var(--cell-fs, 13px);
        }

        .marks-table th, .marks-table td {
            border-right: 2px solid #9a2d2d;
            border-bottom: 2px solid #9a2d2d;
            padding: var(--row-pad-y, 8px) 6px;
            text-align: center !important;
            color: #9a2d2d;
            background: transparent;
        }

        .marks-table th { font-weight: bold; font-size: 12px; }

        .subject-name { text-align: left !important; padding-left: 10px !important; }

        .grand-total-row { font-weight: bold; }
        .result-row { font-weight: bold; font-size: 14px; }

        /* Result row: no vertical dividers between Result / Percentage / Division
           (matches the official layout) — only the outer right border (the outer
           left comes from the table's border-left). */
        .result-row td { border-right: none; }
        .result-row td:last-child { border-right: 2px solid #9a2d2d; }

        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-top: 2px solid #9a2d2d;
            border-left: 2px solid #9a2d2d;
            margin: var(--sec-gap, 18px) 0;
            background: transparent;
            font-size: 13px;
        }

        .summary-table th, .summary-table td {
            border-right: 2px solid #9a2d2d;
            border-bottom: 2px solid #9a2d2d;
            padding: 8px 6px;
            text-align: center;
            color: #9a2d2d;
            background: transparent;
        }

        /* Fifth & Sixth Sem columns: wider boxes, header on ONE line.
           First–Fourth Sem/Year keep their normal two-line wrapping. */
        .summary-table .wide-col { min-width: 90px; }
        .summary-table th.wide-col { white-space: nowrap; }

        /* Slightly bigger value boxes for Grade / Grade Point under "Result Overall". */
        .summary-table tbody tr td:last-child { min-width: 57px; }

        .footer-section {
            margin-top: var(--footer-gap, 30px);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 35px;
            font-size: 14px;
        }

        .result-declared { color: #9a2d2d; font-size: 16px; margin-bottom: var(--decl-mb, 40px); }
        .qualitative-value { color: #9a2d2d; font-size: 16px; text-align: right; margin-bottom: var(--decl-mb, 40px); }

        .signature-section {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .footer-right .signature-section { align-items: flex-end; }

        .signature-image { width: 145px; height: 80px; display: block;margin-left:31px; }
        .signature-title { color: #9a2d2d; font-size: 14px; margin-top: 4px; padding-top: 4px; width: 150px; text-align: center; }

        .controller-section {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 20px;
        }
        .controller-title { color: #9a2d2d; font-size: 16px; text-align: left; white-space: nowrap; }
        .barcode { width: 260px; height: auto; justify-self: center; display: block; }
        .qr-code { width: 95px; height: 95px; justify-self: end; display: block; }

        /* Print → one A4 portrait page. The sheet keeps its authored 255mm layout and
           is scaled DOWN as one uniform layer, so the hacky margins never reflow/break.
           The scale is computed at print time (see computePrintScale() below) so the
           WHOLE sheet — however many subjects (10, 12, 13+) — always fits one A4 page
           without the footer being clipped. Falls back to 0.8235 (the 5-6 subject
           value: 255mm*0.8235 = 210mm) if the script hasn't run. body is clipped to A4
           so nothing ever spills to a 2nd page. */
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body {
                background: #fff; margin: 0; padding: 0;
                display: block; width: 210mm; height: 297mm; overflow: hidden;
            }
            .a4-container {
                width: 255mm;
                min-height: 360.6mm;
                transform: translateX(var(--print-tx, 0)) scale(var(--print-scale, 0.8235));
                transform-origin: top left;
                margin: 0;
                box-shadow: none;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print { display: none !important; }
        }

        /* Action buttons styled like the other converted marksheet views */
        .action-footer {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            cursor: pointer;
            background: #fff;
            border-radius: 4px;
            text-decoration: none;
            border: 1px solid;
            transition: background-color .15s ease, color .15s ease;
        }
        .btn-outline-primary { color: #0d6efd; border-color: #0d6efd; }
        .btn-outline-primary:hover { background: #0d6efd; color: #fff; }
        .btn-outline-secondary { color: #6c757d; border-color: #6c757d; }
        .btn-outline-secondary:hover { background: #6c757d; color: #fff; }
        .btn-outline-dark { color: #212529; border-color: #212529; }
        .btn-outline-dark:hover { background: #212529; color: #fff; }
    </style>
</head>
<body>
    @php
    // ===== Student photo base64 (try every storage location legacy students use) =====
    $studentPhotoBase64 = null;
    // Fallback public URL (works when the web server serves /storage but PHP
    // cannot read the file directly, e.g. permission differences on production).
    // Same convention as the admission list (oldStuFileUrl): files with a
    // "studentdetails/" prefix live directly under /storage; legacy bare filenames
    // live under /storage/old_student (with /storage/old_student_new as a fallback).
    $studentPhotoUrl = null;
    $studentPhotoUrlAlt = null;
    if (!empty($student) && !empty($student->old_profile_img)) {
        $pf = ltrim((string) $student->old_profile_img, '/');
        if (strpos($pf, 'studentdetails/') === 0) {
            $studentPhotoUrl = asset('storage/' . $pf);
        } else {
            $studentPhotoUrl = asset('storage/old_student/' . $pf);
            $studentPhotoUrlAlt = asset('storage/old_student_new/' . $pf);
        }
    }
    if (!empty($student) && !empty($student->old_profile_img)) {
        $photoFile = ltrim((string) $student->old_profile_img, '/');
        $photoCandidates = [
            storage_path('app/public/' . $photoFile),
            storage_path('app/public/studentdetails/' . $photoFile),
            storage_path('app/public/old_student/' . $photoFile),
            storage_path('app/public/old_student_new/' . $photoFile),
            public_path('storage/' . $photoFile),
        ];
        foreach ($photoCandidates as $photoPath) {
            if (@is_file($photoPath) && @is_readable($photoPath)) {
                $ext = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
                $studentPhotoBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(@file_get_contents($photoPath));
                break;
            }
        }
    }

    // ===== Sign base64 from the Add Sign modal (PREPARED BY / CHECKED BY / CONTROLLER OF EXAMINATION) =====
    $signCache = [];
    $signBase64 = function ($field) use ($sign, &$signCache) {
        if (!$sign || empty($sign->{$field})) {
            return null;
        }
        if (isset($signCache[$field])) {
            return $signCache[$field];
        }
        $candidates = [
            storage_path('app/public/' . $sign->{$field}),
            public_path('storage/' . $sign->{$field}),
        ];
        foreach ($candidates as $sigPath) {
            if (is_file($sigPath)) {
                $ext = strtolower(pathinfo($sigPath, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
                return $signCache[$field] = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($sigPath));
            }
        }
        return $signCache[$field] = null;
    };

    $preparedByBase64  = $signBase64('prepared_by');
    $checkedByBase64   = $signBase64('checked_by');
    $controllerBase64  = $signBase64('examination_controller');

    // ===== Display enrollment: strip -2 suffix used for DB uniqueness =====
    $displayEnrollment = preg_replace('/-\d+$/', '', $semSem->enrollment_no ?? '');

    // ===== QR code (dynamic) =====
    // Documents dated on/after the legacy cutover encode the public verify link
    // (same rule as the old-student documents); earlier ones keep the
    // inline-details QR they were printed with.
    $__qrSource = !empty($dupDoc) ? $dupDoc : ($semSem instanceof \Illuminate\Database\Eloquent\Model ? $semSem : null);
    $qrText = app(\App\Services\DocumentAuthenticationService::class)->legacyQrUrl(
        $issueDate ?? null,
        '22_26',
        $semSem->enrollment_no ?? null,
        !empty($dupDoc) ? 'DP' : 'MS',
        $__qrSource?->getTable(),
        $__qrSource ? (int) $__qrSource->getKey() : null,
        [
            'student_name' => $student->old_name ?? '',
            'course' => $student->old_course ?? '',
            'issue_date' => $issueDate ?? null,
        ],
        !empty($dupDoc)
    ) ?: 'NAME: ' . ($student->old_name ?? '') . ', ENROLLMENT NO: ' . $displayEnrollment . ', COURSE: ' . ($student->old_course ?? '') . ', SR.NO: ' . ($serialNo ?? '') . ', DOB: ' . ($student->old_dob ?? '') . ', DATE OF ISSUE: ' . ($issueDate ?? '');
    @endphp

    <div class="a4-container{{ !empty($dupDoc) ? ' dup' : '' }}" id="printableArea">
        <!-- Background image layer (real <img> = visible in browser, print & JPG) -->
        <img class="bg-layer" src="{{ asset('assets/images/marksheetback.png') }}" alt="Marksheet Background">

        <div class="content-wrapper">

            <div class="header">
                <img class="logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="Logo" onerror="this.style.display='none'">

                <div class="header-center">
                    <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 24px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #F59B29; font-size: 15px; font-weight: 800 !important; border-radius: 20px;padding: 10px 12px; white-space: nowrap;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                </div>

                <div class="serial-no">Sr No.: {{ $serialNo }}</div>
            </div>

            <div class="subtitle">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</div>

            <div class="title-section">
                <div class="title-left">
                    <h1 class="main-title">STATEMENT OF MARKS</h1>
                    @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null, 'dupNoteMargin' => '12px 0px 8px 244px'])
                    <div class="year">{{ $year }}</div>
                </div>
                @if($studentPhotoBase64)
                    <img src="{{ $studentPhotoBase64 }}" alt="Student Photo" class="student-photo">
                @elseif($studentPhotoUrl)
                    <img src="{{ $studentPhotoUrl }}" alt="Student Photo" class="student-photo"
                         data-alt="{{ $studentPhotoUrlAlt }}"
                         onerror="if(this.dataset.alt){this.src=this.dataset.alt;this.dataset.alt='';}else{this.outerHTML='<div class=&quot;student-photo&quot; style=&quot;display:flex;align-items:center;justify-content:center;color:#9a2d2d;font-size:11px;&quot;>NO PHOTO</div>';}">
                @else
                    <div class="student-photo" style="display:flex;align-items:center;justify-content:center;color:#9a2d2d;font-size:11px;">NO PHOTO</div>
                @endif
            </div>

            <div class="info-section">
                <div class="info-column">
                    <div class="info-row"><span class="info-label">NAME : </span><span class="info-value">{{ $studentName }}</span></div>
                    <div class="info-row"><span class="info-label">FATHER'S/HUSBAND'S NAME : </span><span class="info-value">{{ $fatherName }}</span></div>
                    <div class="info-row"><span class="info-label">ENROLLMENT NO. : </span><span class="info-value">{{ $displayEnrollment }}</span></div>
                    <div class="info-row"><span class="info-label">COURSE NAME : </span><span class="info-value">{{ $courseName }}</span></div>
                    <div class="info-row"><span class="info-label">INSTITUTE/COLLEGE NAME : </span><span class="info-value">{{ $instituteName }}</span></div>
                </div>
                <div class="info-column">
                    <div class="info-row"><span class="info-label">YEAR/SEMESTER : </span><span class="info-value">{{ $syllabusYear }}</span></div>
                    <div class="info-row"><span class="info-label">EXAM HELD : </span><span class="info-value">{{ $examHeld }}</span></div>
                    <div class="info-row"><span class="info-label">COURSE DURATION : </span><span class="info-value">{{ $courseDuration }}</span></div>
                </div>
            </div>

            <div class="marks-table-container">
                @php
                    $sumTheoryMax = 0; $sumTheoryObtained = 0; $sumPracticalMax = 0; $sumPracticalObtained = 0;
                @endphp
                <table class="marks-table">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 5%;">SL<br>NO.</th>
                            <th rowspan="2" style="width: 10%;">Subject<br>Code</th>
                            <th rowspan="2" style="width: 32%;">SUBJECT(S)/PAPER(S)</th>
                            <th colspan="2" style="width: 18%;">Theory<br>Assessment</th>
                            <th colspan="2" style="width: 18%;">Practical / Internal<br>Assessment</th>
                            <th rowspan="2" style="width: 7%;">Grade</th>
                            <th rowspan="2" style="width: 10%;">Grade<br>Point</th>
                        </tr>
                        <tr><th>F.M.</th><th>M.O.</th><th>F.M.</th><th>M.O.</th></tr>
                    </thead>
                    <tbody>
                        @forelse($marks as $mark)
                            @php
                                $subCode = $subjectCodes[$mark->subject_name] ?? '';
                                $sumTheoryMax += (int) ($mark->theory_max_marks ?? 0);
                                $sumTheoryObtained += (int) ($mark->theory_marks ?? 0);
                                $sumPracticalMax += (int) ($mark->practical_max_marks ?? 0);
                                $sumPracticalObtained += (int) ($mark->practical_marks ?? 0);
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $subCode }}</td>
                                <td class="subject-name">{{ $mark->subject_name }}</td>
                                <td>{{ $mark->theory_max_marks ?? '-' }}</td>
                                <td>{{ $mark->theory_marks ?? '-' }}</td>
                                <td>{{ $mark->practical_max_marks ?? '-' }}</td>
                                <td>{{ $mark->practical_marks ?? '-' }}</td>
                                <td>{{ $mark->grade ?? '-' }}</td>
                                <td>{{ $mark->grade_point ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align:center; padding: 15px; color:#9a2d2d; font-weight:bold;">No subject marks found for this semester.</td>
                            </tr>
                        @endforelse
                        <tr class="grand-total-row">
                            <td colspan="3" style="text-align: right !important; padding-right: 12px; ">GRAND TOTAL</td>
                            <td>{{ $sumTheoryMax }}</td><td>{{ $sumTheoryObtained }}</td>
                            <td>{{ $sumPracticalMax }}</td><td>{{ $sumPracticalObtained }}</td>
                            <td></td><td></td>
                        </tr>
                        <tr class="result-row">
                            <td colspan="3" style="text-align: left; padding-left: 12px;text-align: left !important;">Result : {{ $result }}</td>
                            <td colspan="3" style="text-align: center;">Percentage : {{ number_format((float) $percentage, 2) }}</td>
                            <td colspan="3" style="text-align: center;">Division : {{ $division }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <table class="summary-table">
                <thead>
                    <tr>
                        <th>Sem/Year</th>
                        @foreach($yearColumns as $yd)
                            <th @class(['wide-col' => $loop->index >= 4])>{{ $yd['label'] }}</th>
                        @endforeach
                        <th>Grand Total</th>
                        <th colspan="2">Result<br>Overall:</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Full Marks</strong></td>
                        @foreach($yearColumns as $yd)
                            <td @class(['wide-col' => $loop->index >= 4])>{{ $yd['full'] !== null ? $yd['full'] : '' }}</td>
                        @endforeach
                        <td>{{ $totalFull }}</td>
                        <td><strong>Grade</strong></td>
                        <td>{{ $overallGrade }}</td>
                    </tr>
                    <tr>
                        <td><strong>Total Marks Obtained</strong></td>
                        @foreach($yearColumns as $yd)
                            <td @class(['wide-col' => $loop->index >= 4])>{{ $yd['obtained'] !== null ? $yd['obtained'] : '' }}</td>
                        @endforeach
                        <td>{{ $totalObtained }}</td>
                        <td><strong>Grade Point</strong></td>
                        <td>{{ $overallGradePoint }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="footer-section">
                <div class="footer-left">
                    <div class="result-declared">RESULT DECLARED : {{ $issueDate }}</div>
                    <div class="signature-section">
                        <img src="{{ asset('assets/images/prepared.png') }}" alt="Signature" class="signature-image">
                        <div class="signature-title">PREPARED BY</div>
                    </div>
                </div>

                <div class="footer-right">
                    <div class="qualitative-value">QUALITATIVE VALUE : {{ $qualitativeValue }}</div>
                    <div class="signature-section">
                        <img src="{{ asset('assets/images/checkedby.png') }}" alt="Signature" class="signature-image">
                        <div class="signature-title">CHECKED BY</div>
                    </div>
                </div>

                <div class="controller-section">
                    <div class="signature-section">
                        <img src="{{ asset('assets/images/old-sign.png') }}" alt="Controller Signature" class="signature-image">
                        <div class="signature-title" style="width: 190px; white-space: nowrap;">CONTROLLER OF EXAMINATION</div>
                    </div>
                    @if($barcodeImg)
                        <img class="barcode" src="data:image/png;base64,{{ $barcodeImg }}" alt="Barcode">
                    @else
                        <div class="barcode" style="height:60px;"></div>
                    @endif
                    <img class="qr-code" src="https://quickchart.io/qr?text={{ urlencode($qrText) }}" alt="QR Code">
                </div>
            </div>

        </div>
    </div>

    <div class="no-print action-footer">
        <button onclick="downloadImage()" class="btn-outline btn-outline-primary">⬇️ download marksheet</button>
        <button onclick="printCertificate()" class="btn-outline btn-outline-secondary">🖨️ print</button>
        <a href="{{ url()->previous() }}" class="btn-outline btn-outline-dark">← back</a>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    <script>
    // Make the sheet ALWAYS fill the full A4 width (no white strips on the sides)
    // AND keep everything — including the footer — on one page, however many
    // subjects the course has (5, 10, 12, 13+). We keep the width scale fixed at
    // 0.8235 (255mm -> 210mm, full width) and, if the sheet is too tall to fit at
    // that scale, we COMPACT it vertically (tighten the section gaps, then shrink
    // the marks-table row padding / font) until it fits. Compacting keeps the
    // aspect ratio (no stretching) so text and the photo never look distorted.
    var PX_PER_MM = 96 / 25.4;
    var FILL_SCALE = 210 / 255;              // 0.8235 -> full A4 width
    var TARGET_H = 360.6 * PX_PER_MM;        // natural height that = 297mm at FILL_SCALE

    function setVars(v) {
        var s = document.documentElement.style;
        for (var k in v) s.setProperty(k, v[k]);
    }

    function fitPrintSheet() {
        var c = document.getElementById("printableArea");
        if (!c) return;
        // Always fill the width, no horizontal offset (kills the side white space).
        setVars({ '--print-scale': FILL_SCALE.toFixed(4), '--print-tx': '0px' });
        // Reset compaction to the roomy defaults, then measure the TRUE content
        // height. min-height is neutralised while measuring, otherwise it clamps
        // offsetHeight to the target and the loop can never see a fit.
        setVars({ '--sec-gap': '18px', '--footer-gap': '30px', '--ctrl-gap': '20px',
                  '--decl-mb': '40px', '--row-pad-y': '8px', '--cell-fs': '13px' });
        var prevT = c.style.transform, prevMH = c.style.minHeight;
        c.style.transform = 'none';
        c.style.minHeight = '0';
        if (c.offsetHeight > TARGET_H) {
            // Step 1 — collapse the generous whitespace to compact minimums.
            setVars({ '--sec-gap': '8px', '--footer-gap': '12px', '--ctrl-gap': '10px',
                      '--decl-mb': '10px', '--row-pad-y': '4px' });
            // Step 2 — if it's STILL too tall (very many subjects), shrink the
            // marks-table font a little at a time until the whole sheet fits.
            var fs = 13;
            while (c.offsetHeight > TARGET_H && fs > 8) {
                fs -= 0.5;
                setVars({ '--cell-fs': fs + 'px' });
            }
        }
        c.style.transform = prevT;
        c.style.minHeight = prevMH;
    }

    // Run once fonts are ready (affects on-screen view + the JPG download too, so
    // print and download always match), and again right before printing.
    window.addEventListener('load', function () {
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(fitPrintSheet);
        } else {
            fitPrintSheet();
        }
    });
    window.addEventListener('beforeprint', fitPrintSheet);

    function printCertificate() {
        fitPrintSheet();
        window.print();
    }

    function downloadImage() {
        var container = document.getElementById("printableArea");
        var studentName = "{{ $displayEnrollment }}";
        html2canvas(container, {
            allowTaint: true,
            useCORS: true,
            scale: 3
        }).then(function(canvas) {
            var link = document.createElement("a");
            document.body.appendChild(link);
            link.download = studentName + "-marksheet.jpg";
            link.href = canvas.toDataURL('image/jpeg', 1.0);
            link.target = '_blank';
            link.click();
        }).catch(function(error) {
            console.error("Error capturing the image: ", error);
        });
    }
    </script>
</body>
</html>
