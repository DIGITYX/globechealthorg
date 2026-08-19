<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statement of Marks - {{ $studentData->student_name ?? $semSem->enrollment_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #4a4a3a;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Fixed PORTRAIT A4 sheet — same as index design (1000 x 1414).
           min-height (not fixed height) so real data with more subjects
           can never get clipped; width 1000px < min-height 1414px always
           keeps the sheet portrait. */
        .certificate-container {
            width: 1000px;
            min-height: 1414px;
            /* Never let the flex parent shrink the sheet below 1000px on narrow
               screens — shrinking reflows the content taller and breaks both the
               on-screen layout and the html2canvas JPG capture. Keep it fixed and
               let the page scroll horizontally instead. */
            flex-shrink: 0;
            position: relative;
            border: 3px solid #2c3e50;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            background-color: #fff;
        }

        /* Background rendered as a real <img> so it ALWAYS shows:
           browser, print/PDF and JPG (html2canvas). CSS background-image
           is dropped by browsers when printing without "background graphics". */
        .bg-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: fill;
            z-index: 0;
            display: block;
        }

        .content {
            position: relative;
            z-index: 1;
            width: 100%;
            min-height: 100%;
            padding: 45px 50px;
        }

        /* Header Section */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .logo-container {
            width: 110px;
            text-align: center;
        }

        .logo-img {
            width: 100px;
            height: auto;
        }

        .rahsc-text {
            font-size: 8px;
            color: #1a5276;
            margin-top: 2px;
            line-height: 1.2;
        }

        .header-title {
            flex: 1;
            text-align: center;
            padding: 0 20px;
            margin-top: 32px;
        }

        .main-title {
            color: #a93226;
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            line-height: 1.2;
        }

        .sub-title {
            color: #a93226;
            font-size: 14.5px;
            margin-top: 3px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .photo-container {
            width: 100px;
            height: 120px;
            border: 2px solid #333;
            overflow: hidden;
            background-color: #fff;
        }

        .photo-container img {
            width: 100%;
            height: 100%;
            /* contain (not cover): show the WHOLE photo in every output. Real
               Chrome honours object-fit on print/PDF, so `cover` cropped the top
               & bottom there, while html2canvas (the JPG) doesn't crop — making
               the PDF trim the photo the JPG kept. `contain` fits it fully with
               no crop, so browser, JPG and PDF all match. */
            object-fit: contain;
            object-position: center;
        }

        /* Banner Section - Dark Blue Background with Yellow Text */
        .banner {
            background: #424393;
            padding: 14px 20px;
            text-align: center;
            margin: 15px 0 12px 0;
        }

        .banner-title {
            color: #fef030;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 4px;
            text-transform: uppercase;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5);
        }

        /* Exam Info */
        .exam-info {
            text-align: center;
            color: #a93226;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        /* Top Table - TRANSPARENT */
        .info-table-container {
            margin-bottom: 15px;
            margin-left: 46px;
            margin-right: 46px;
        }

        /* Single-line border technique (border-collapse: separate + each cell owns
           only its right & bottom edge, the table owns the top & left). Under
           html2canvas a collapsed border is drawn by BOTH adjacent cells, so inner
           lines came out dark/doubled while the outer edge (drawn once) looked
           faint. Giving each edge exactly one owner makes every line — inner and
           outer — the same 2px #333 weight in the JPG, matching the PDF. */
        .info-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-top: 2px solid #333;
            border-left: 2px solid #333;
            background-color: transparent;
        }

        .info-table th,
        .info-table td {
            border: 0;
            border-right: 2px solid #333;
            border-bottom: 2px solid #333;
            padding: 8px 12px;
            text-align: center;
            font-size: 14px;
            background-color: transparent;
        }

        .info-table th {
            background-color: transparent;
            font-weight: bold;
            font-size: 18px;
        }

        .info-table td {
            color: #a93226;
            font-weight: bold;
        }

        /* Personal Details - Left Aligned with Colons in Straight Line */
        .personal-details {
            margin-bottom: 15px;
            padding: 0 5px;
            margin-left: 43px;
        }

        .detail-row {
            display: flex;
            margin-bottom: 3px;
            align-items: baseline;
        }

        .dot {
            font-weight: bold;
            font-size: 20px;
            color: #000;
            min-width: 30px;
            text-align: left;
            flex-shrink: 0;
        }

        .detail-label {
            font-weight: bold;
            font-size: 17px;
            color: #000;
            min-width: 137px;
            text-align: left;
            flex-shrink: 0;
        }

        .detail-value {
            font-size: 15px;
            color: #a93226;
            font-weight: bold;
            margin-left: 8px;
        }

        /* Marks Table - TRANSPARENT */
        .marks-table-container {
            margin-bottom: 15px;
        }

        .marks-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-top: 2px solid #333;
            border-left: 2px solid #333;
            background-color: transparent;
            font-size: 13px;
        }

        .tdcolor {
            color: #a93226;
            font-weight: bold;
        }

        .marks-table th,
        .marks-table td {
            border: 0;
            border-right: 2px solid #333;
            border-bottom: 2px solid #333;
            padding: 6px 8px;
            text-align: center;
            background-color: transparent;
        }

        .marks-table th {
            background-color: transparent;
            font-weight: bold;
            font-size: 15px;
        }

        .marks-table .subject-code {
            color: #a93226;
            font-weight: bold;
            text-align: left;
            padding-left: 10px;
        }

        .marks-table .subject-name {
            text-align: left;
            color: #a93226;
            padding-left: 8px;
            font-weight: bold;
        }

        .marks-table .result-pass {
            color: #a93226;
            font-weight: bold;
        }

        .marks-table .grade-cell {
            font-weight: bold;
            color: #a93226;
        }

        .grand-total-row {
            background-color: transparent !important;
            font-weight: bold;
        }

        .grand-total-row td {
            font-size: 14px;
            background-color: transparent !important;
        }

        /* Year Summary Table - TRANSPARENT */
        .year-summary-container {
            margin-bottom: 20px;
        }

        .year-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-top: 2px solid #333;
            border-left: 2px solid #333;
            background-color: transparent;
            font-size: 14px;
        }

        .year-table th,
        .year-table td {
            border: 0;
            border-right: 2px solid #333;
            border-bottom: 2px solid #333;
            padding: 8px 12px;
            text-align: center;
            background-color: transparent;
        }

        .year-table th {
            background-color: transparent;
            font-weight: bold;
            font-size: 15px;
        }

        .grand-total-roww {
            color: #a93226;
            font-weight: bold;
        }

        .year-table .highlight-cell {
            color: #a93226;
            font-weight: bold;
        }

        .year-table .grade-overall {
            font-weight: bold;
            font-size: 16px;
        }

        /* Footer Section - Restructured for Right-aligned Controller Text */
        .footer-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 20px;
            padding: 0 10px;
        }

        .qr-code {
            width: 95px;
            height: 95px;
            border: 1px solid #333;
            background-color: #fff;
            padding: 3px;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
        }

        .signature-section-center {
            text-align: right;
            flex: 1;
        }

        .signature-img {
            width: 100px;
            height: 60px;
            margin: 18px -186px;
            margin-bottom:-3px;
        }

        .controller-section-right {
            text-align: left;
            padding-right: 73px;
            margin-bottom: -34px;
        }

        .controller-text {
            font-size: 14px;
            color: #1a5276;
            margin-top: 2px;
            text-align: center;
        }

        .council-name {
            font-size: 14.5px;
            color: #1a5276;
        }

        /* Bottom Info */
        .bottom-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 15px;
            padding: 0 10px;
        }

        .date-issue {
            font-size: 14px;
            font-weight: bold;
            color: #000;
        }

        .contact-info {
            text-align: right;
            font-size: 12px;
            color: #a93226;
            font-weight: bold;
            padding: 36px;
        }

        .barcode-container {
            margin-top: 8px;
        }

        .barcode {
            height: 45px;
            width: 200px;
            display: block;
        }

        .barcode-number {
            font-size: 12px;
            font-weight: bold;
            color: #000;
            margin-top: 3px;
            letter-spacing: 2px;
        }

        /* Watermark overlay for authenticity */
        .watermark-overlay {
            position: absolute;
            bottom: 280px;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0.15;
            pointer-events: none;
        }

        .watermark-overlay img {
            width: 250px;
            height: auto;
        }

        /* Remove padding from the merged cell so the grid touches the edges */
        .result-overall-box {
            padding: 0 !important;
            vertical-align: middle !important;
        }

        /* Create the 2x2 Grid (original index design) */
        .result-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 equal columns */
            grid-template-rows: 1fr 1fr;    /* 2 equal rows */
            width: 100%;
            height: 100%;
            min-height: 60px; /* Ensures the box has enough height */
        }

        /* Style each box inside the grid */
        .grid-cell {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }

        /* Add the vertical divider line (between col 1 and col 2) */
        .grid-cell.left-col {
                    border-right: 2px solid #333;
                    margin: -7px 0px 0px 0px;
                    height: 50px;
        }

        /* Add the horizontal divider line (between row 1 and row 2) */
        .grid-cell.top-row {
            border-bottom: 2px solid #333;
            margin: 0px 0px 7px 0px;
            height: 36px;
        }

        /* Certificate-style print → exactly ONE A4 portrait page.
           The sheet is a fixed 1000 x 1414px (A4's 1:1.414 ratio), scaled to A4
           width. transform:scale (NOT zoom) is used on purpose: zoom scales each
           border box independently, so at the 0.7937 factor a 2px border rounds to
           1px on some cells and 2px on others — the tables print with uneven, faint
           lines. transform rasterises the whole sheet first and scales it as one
           layer, so every border shrinks by the same amount and stays crisp/even
           (matching the index design's 2px #333). body is clipped to A4 so the
           unscaled 1000px layout box can't spill onto a second page.
           1000px * 0.7937 ≈ 210mm (A4 width); 1414px * 0.7937 ≈ 297mm (A4 height). */
        @media print {
            @page {
                margin: 0;
                size: A4 portrait;
            }
            html, body {
                margin: 0;
                padding: 0;
                background: #fff;
                display: block;
                width: 210mm;
                height: 297mm;
                overflow: hidden;
            }
            .certificate-container {
                width: 1000px;
                transform: scale(0.7937);
                transform-origin: top left;
                margin: 0;
                box-shadow: none;
                border: none;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
        }
        .certificate-container {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        /* Action buttons styled like the institute 'marksheet approved' footer:
           centered outlined buttons below the sheet */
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
        .btn-outline-primary {
            color: #0d6efd;
            border-color: #0d6efd;
        }
        .btn-outline-primary:hover {
            background: #0d6efd;
            color: #fff;
        }
        .btn-outline-secondary {
            color: #6c757d;
            border-color: #6c757d;
        }
        .btn-outline-secondary:hover {
            background: #6c757d;
            color: #fff;
        }
        .btn-outline-dark {
            color: #212529;
            border-color: #212529;
        }
        .btn-outline-dark:hover {
            background: #212529;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="certificate-container" id="printableArea">
        <!-- Background image layer (real <img> = visible in browser, print & JPG) -->
        <img class="bg-layer" src="{{ asset('assets/images/' . rawurlencode('old student front.jpg')) }}" alt="Marksheet Background">

        <div class="content">
            <!-- Header Section -->
            <div class="header-section">
                <div class="logo-container">
                    <div style="display: flex; align-items: center; gap: 5px;">
                        <!-- RAHSC Logo -->
                        <img src="{{ asset('assets/images/old-logo.webp') }}" alt="RAHSC Logo" class="logo-img">
                    </div>
                    <!-- <div class="rahsc-text">Rural Allied<br>Healthcare Skill<br>Council of India<br><span style="font-size: 7px;">Registered &amp; Approved by Govt. of India</span></div> -->
                </div>

                <div class="header-title">
                    <div class="main-title">Rural Allied Healthcare Skill Council of India</div>
                    <div class="sub-title">(An Autonomous Institution, Recognized by the Government of India)</div>
                </div>

                <div class="photo-container">
                    @php
                        $profileImg = $studentData->profile_image ?? '';
                        $photoUrl = $profileImg
                            ? (str_starts_with($profileImg, 'studentdetails/') ? asset('storage/' . $profileImg) : asset('storage/old_student/' . $profileImg))
                            : 'https://placehold.co/100x120/ffffff/999999?text=Photo';
                        $photoFallbackUrl = $profileImg
                            ? asset('storage/old_student_new/' . $profileImg)
                            : 'https://placehold.co/100x120/ffffff/999999?text=Photo';
                    @endphp
                    <img src="{{ $photoUrl }}" alt="Student Photo" onerror="this.onerror=null;if(this.src.indexOf('old_student_new')===-1){this.src='{{ $photoFallbackUrl }}'}else{this.style.display='none';this.insertAdjacentHTML('afterend','<div style=\&quot;width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#999;font-size:11px;\&quot;>No Photo</div>')}">
                </div>
            </div>

            <!-- Banner -->
            <div class="banner">
                <div class="banner-title">Statement of Marks</div>
            </div>

            <!-- Exam Info -->
            <div class="exam-info">{{ $examInfo }}</div>

            <!-- Info Table - Transparent Background -->
            <div class="info-table-container">
                <table class="info-table">
                    <tr>
                        <th style="width: 25%;">Enrolment No.</th>
                        <th style="width: 37%;">Centre/School Code.</th>
                        <th style="width: 38%;">Marksheet Serial No.</th>
                    </tr>
                    <tr>
                        <td>{{ $semSem->enrollment_no }}</td>
                        <td>{{ $centreCode }}</td>
                        <td>{{ $serialNo }}</td>
                    </tr>
                </table>
            </div>

            <!-- Personal Details - Left Aligned with Colons in Straight Line -->
            <div class="personal-details">
                <div class="detail-row">
                    <span class="detail-label">Name </span><span class="dot">:</span>
                    <span class="detail-value">{{ $studentData->student_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Father's Name</span><span class="dot">:</span>
                    <span class="detail-value">{{ $studentData->father_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Mother's Name</span><span class="dot">:</span>
                    <span class="detail-value">{{ $studentData->mother_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date of Birth</span><span class="dot">:</span>
                    <span class="detail-value">{{ $studentData->dob }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">School/Centre </span><span class="dot">:</span>
                    <span class="detail-value">{{ $studentData->centre }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Course </span><span class="dot">:</span>
                    <span class="detail-value">{{ $studentData->course }}</span>
                </div>
            </div>

            <!-- Marks Table - Transparent Background -->
            <div class="marks-table-container">
                <table class="marks-table">
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 10%;">Subject's<br>Code</th>
                            <th rowspan="2" style="width: 40%;">Subject's Name</th>
                            <th rowspan="2" style="width: 12%;">Maximum<br>Marks</th>
                            <th colspan="3" style="width: 28%;">Marks Obtained</th>
                            <th rowspan="2" style="width: 9%;">Result</th>
                            <th rowspan="2" style="width: 9%;">Grade</th>
                        </tr>
                        <tr>
                            <th>Theory</th>
                            <th>Practical</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $sumMax = 0; $sumTheory = 0; $sumPractical = 0; $sumTotal = 0;
                        @endphp
                        @forelse($marks as $mark)
                            @php
                                $max = (int) ($mark->theory_max_marks ?? 0) + (int) ($mark->practical_max_marks ?? 0);
                                $sumMax += $max;
                                $sumTheory += (int) ($mark->theory_marks ?? 0);
                                $sumPractical += (int) ($mark->practical_marks ?? 0);
                                $sumTotal += (int) ($mark->total_marks ?? 0);
                                $subCode = $subjectCodes[$mark->subject_name] ?? '';
                            @endphp
                            <tr>
                                <td class="subject-code">{{ $subCode }}</td>
                                <td class="subject-name">{{ $mark->subject_name }}</td>
                                <td class="tdcolor">{{ $max }}</td>
                                <td class="tdcolor">{{ $mark->theory_marks ?? '-' }}</td>
                                <td class="tdcolor">{{ $mark->practical_marks ?? '-' }}</td>
                                <td class="tdcolor">{{ $mark->total_marks ?? '-' }}</td>
                                <td class="result-pass">{{ $mark->result ?? '-' }}</td>
                                <td class="grade-cell">{{ $mark->grade ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center; padding: 15px; color:#a93226; font-weight:bold;">No subject marks found for this semester.</td>
                            </tr>
                        @endforelse
                        <tr class="grand-total-row">
                            {{-- Empty Subject's Code cell (NOT merged) so the Code|Name
                                 divider runs down to the bottom border like the image;
                                 "Grand Total" sits right-aligned in the Name column, and
                                 the totals stay under Max Marks / Theory / Practical / Total. --}}
                            <td></td>
                            <td style="text-align: right; padding-right: 20px;">Grand Total</td>
                            <td>{{ $sumMax }}</td>
                            <td>{{ $sumTheory }}</td>
                            <td>{{ $sumPractical }}</td>
                            <td>{{ $sumTotal }}</td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Year Summary Table - Transparent Background (dynamic year columns) -->
            <div class="year-summary-container">
                @php
                    $yearCount = count($yearData);
                    $yearColW  = $yearCount > 0 ? (int) floor(60 / $yearCount) : 0;
                @endphp
                <table class="year-table">
                    <thead>
                        <tr>
                            <th style="width: 13%;">Year</th>
                            @foreach($yearData as $yd)
                                <th style="width: {{ $yearColW }}%;">{{ $yd['label'] }}<br>Year</th>
                            @endforeach
                            <th style="width: 11%;">Grand Total</th>
                            <th style="width: 17%;">Result<br>Overall:</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="grand-total-roww">
                            <td>Full Marks</td>
                            @foreach($yearData as $yd)
                                <td class="highlight-cell">{{ $yd['full'] !== null ? $yd['full'] : '' }}</td>
                            @endforeach
                            <td class="highlight-cell">{{ $totalFull }}</td>

                            <!-- Merged cell with 2x2 Grid inside (original index design) -->
                            <td rowspan="2" class="grade-overall grade-cell result-overall-box">
                                <div class="result-grid">
                                    <!-- Row 1 -->
                                    <div class="grid-cell left-col top-row">Grade</div>
                                    <div class="grid-cell top-row value">{{ $overallGrade }}</div>
                                    <!-- Row 2 -->
                                    <div class="grid-cell left-col">Grade Point</div>
                                    <div class="grid-cell value">{{ $overallGradePoint }}</div>
                                </div>
                            </td>
                        </tr>
                        <tr class="grand-total-roww">
                            <td>Total Marks<br>Obtained</td>
                            @foreach($yearData as $yd)
                                <td class="highlight-cell">{{ $yd['obtained'] !== null ? $yd['obtained'] : '' }}</td>
                            @endforeach
                            <td class="highlight-cell">{{ $totalObtained }}</td>
                            <!-- 6th td removed: merged via rowspan above -->
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Watermark Overlay -->
            <div class="watermark-overlay">
                <svg width="250" height="150" viewBox="0 0 250 150" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="125" cy="110" rx="80" ry="25" fill="#e67e22" opacity="0.3"/>
                    <text x="125" y="140" text-anchor="middle" font-family="Arial" font-size="20" fill="#2c3e50" font-weight="bold" opacity="0.3">RAHSC</text>
                    <text x="125" y="155" text-anchor="middle" font-family="Arial" font-size="8" fill="#2c3e50" opacity="0.3">Registered &amp; Approved by Govt. of India</text>
                </svg>
            </div>

            <!-- Footer Section - QR Left | Signature Center | Controller Right -->
            <div class="footer-section">
                <div class="qr-code">
                    @if(!empty($qrImg))
                        {{-- Inline raster PNG: renders in browser, print AND the html2canvas JPG export. --}}
                        <img src="data:image/png;base64,{{ $qrImg }}" alt="QR Code">
                    @else
                        @php
                            $qrText = 'NAME: ' . ($studentData->student_name ?? '') . ', ENROLLMENT NO: ' . ($semSem->enrollment_no ?? '') . ', COURSE: ' . ($studentData->course ?? '') . ', SR.NO: ' . ($serialNo ?? '') . ', DOB: ' . ($studentData->dob ?? '') . ', DATE OF ISSUE: ' . ($issueDate ?? '');
                        @endphp
                        <img src="https://quickchart.io/qr?text={{ urlencode($qrText) }}" alt="QR Code">
                    @endif
                </div>

                <!-- Center: Signature/Controller of Examination from add_sign modal -->
                <div class="signature-section-center">
                    @if($sign && $sign->examination_controller)
                        <img class="signature-img" src="{{ asset('storage/' . $sign->examination_controller) }}" alt="Signature">
                    @else
                        <svg class="signature-img" viewBox="0 0 100 50" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 35 Q20 10 35 25 T60 20 Q70 15 80 30" stroke="#2c3e50" stroke-width="1.5" fill="none" opacity="0.7"/>
                            <path d="M30 30 Q40 15 55 28" stroke="#2c3e50" stroke-width="1" fill="none" opacity="0.5"/>
                        </svg>
                    @endif
                </div>

                <!-- Right: Controller of Examination Text -->
                <div class="controller-section-right">
                    <div class="controller-text">Controller of Examination</div>
                    <div class="council-name">Rural Allied Healthcare Skill Council of India</div>
                </div>
            </div>

            <!-- Bottom Info -->
            <div class="bottom-info">
                <div>
                    <div class="date-issue">Date of Issue: {{ $issueDate }}</div>
                    <div class="barcode-container">
                        @if($barcodeImg)
                            <img class="barcode" src="data:image/png;base64,{{ $barcodeImg }}" alt="Barcode">
                        @else
                            <div class="barcode"></div>
                        @endif
                    </div>
                </div>
                <div class="contact-info">
                    Website - http://rahsc-india.org / Email - info.rahscindia@gmail.com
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
    function printCertificate() {
        // The @media print rules hide the buttons and scale the sheet to one A4
        // page, so a plain print keeps the exact design (no body-swap/reload hack).
        window.print();
    }

    function downloadImage() {
        var container = document.getElementById("printableArea");
        var studentName = "{{ $studentData->student_name ?? 'marksheet' }}";
        html2canvas(container, {
            allowTaint: true,
            useCORS: true,
            scale: 3
        }).then(function(canvas) {
            var link = document.createElement("a");
            document.body.appendChild(link);
            link.download = studentName + "-marksheet-front.jpg";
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
