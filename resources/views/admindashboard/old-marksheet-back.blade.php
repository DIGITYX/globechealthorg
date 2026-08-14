<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marksheet Back - RAHSC</title>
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

        /* Fixed PORTRAIT A4 sheet (1000 x 1414) — identical size to the FRONT
           marksheet so both pages match in JPG and PDF. The back-bg image is
           2480x3508 (A4 ratio), so it fills the sheet with no cropping. */
        .page-wrapper {
            width: 1000px;
            min-height: 1414px;
            /* Never let the flex parent shrink the sheet below 1000px — shrinking
               reflows the content and breaks the html2canvas JPG capture. */
            flex-shrink: 0;
            position: relative;
            border: 3px solid #2c3e50;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            background-color: #fff;
        }

        /* Background as a real <img> so it ALWAYS shows: browser, print/PDF and
           JPG (html2canvas). object-fit: fill — the sheet is already A4 ratio, so
           fill == the source with no distortion or crop. */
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

        /* Content sits inside the printed frame. Padding keeps it clear of the
           decorative border baked into the background image. */
        .content {
            position: relative;
            z-index: 1;
            width: 100%;
            min-height: 100%;
            padding: 90px 120px;
        }

        /* Rules Section */
        .rules-section {
            margin-bottom: 55px;
            line-height: 1.6;
        }

        .rule-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 10px;
            font-size: 17px;
            color: #2c1810;
        }

        .rule-number {
            font-weight: bold;
            min-width: 30px;
            flex-shrink: 0;
            padding-top: 1px;
        }

        .rule-text {
            flex: 1;
        }

        /* Grade Table */
        .grade-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-top: 1px solid #8b6914;
            border-left: 1px solid #8b6914;
            margin-bottom: 40px;
            font-size: 16px;
        }

        .grade-table th,
        .grade-table td {
            border: 0;
            border-right: 1px solid #8b6914;
            border-bottom: 1px solid #8b6914;
            padding: 15px 16px;
            text-align: center;
            background-color: transparent;
        }

        .grade-table th {
            font-weight: bold;
            font-size: 18px;
            text-decoration: underline;
        }

        .grade-table td:first-child {
            text-align: left;
            padding-left: 26px;
        }

        /* All table text - single MAROON color */
        .grade-table td {
            color: #800000;
            font-weight: bold;
        }

        /* Footer Section */
        .footer-section {
            margin-top: 120px;
            text-align: center;
        }

        .footer-title {
            font-size: 24px;
            font-weight: bold;
            color: #4a3728;
            letter-spacing: 0.6px;
            line-height: 1.5;
        }

        /* Signature Area */
        .signature-area {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 150px;
            padding: 0 10px;
        }

        .signature-left {
            text-align: center;
            max-width: 48%;
        }

        .signature-right {
            text-align: center;
            max-width: 48%;
        }

        .signature-box {
            width: 200px;
            height: 66px;
            border: 1px solid #999;
            /* Center the seal box over its (centered) label text below. */
            margin: 0 auto 10px;
            background-color: rgba(255, 255, 255, 0.55);
        }

        .sig-image {
            width: 150px;
            height: auto;
            margin-bottom: 6px;
        }

        .signature-label {
            font-size: 15px;
            color: #1a3a6b;
            line-height: 1.45;
            text-align: center;
        }

        .signature-title {
            font-size: 15px;
            color: #1a3a6b;
            margin-top: 4px;
        }

        /* Print → exactly ONE A4 portrait page. The sheet is a fixed 1000 x 1414px
           (A4's 1:1.414 ratio), scaled to A4 width with transform (one uniform
           layer keeps borders crisp). 1000px * 0.7937 ≈ 210mm; 1414px * 0.7937 ≈
           297mm. body clipped to A4 so the unscaled box can't spill to a 2nd page. */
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
            .page-wrapper {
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
        .page-wrapper {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Action buttons — centered outlined buttons below the sheet */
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
    <div class="page-wrapper" id="printableArea">
        <!-- Background image layer (real <img> = visible in browser, print & JPG) -->
        <img class="bg-layer" src="{{ asset('assets/images/' . rawurlencode('old student back.jpg')) }}" alt="Marksheet Back Background">

        <div class="content">
            <!-- Rules Section -->
            <div class="rules-section">
                <div class="rule-item">
                    <span class="rule-number">i)</span>
                    <span class="rule-text">To qualify in each subject, minimum marks must be 35.</span>
                </div>
                <div class="rule-item">
                    <span class="rule-number">ii)</span>
                    <span class="rule-text">A candidate not obtaining minimum 35 marks are only eligible for grade F which mean fail to pass in the examination.</span>
                </div>
                <div class="rule-item">
                    <span class="rule-number">iii)</span>
                    <span class="rule-text">'XX' indicates No Need to Subject Marks.</span>
                </div>
                <div class="rule-item">
                    <span class="rule-number">iv)</span>
                    <span class="rule-text">'Ab' indicates Absence of Candidate.</span>
                </div>
            </div>

            <!-- Grade Table -->
            <table class="grade-table">
                <thead>
                    <tr>
                        <th style="width: 60%;">Percentage</th>
                        <th style="width: 40%;">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>90% to 100%</td><td>A+</td></tr>
                    <tr><td>80% to 89.99%</td><td>A</td></tr>
                    <tr><td>70% to 79.99%</td><td>B+</td></tr>
                    <tr><td>60% to 69.99%</td><td>B</td></tr>
                    <tr><td>50% to 59.99%</td><td>C+</td></tr>
                    <tr><td>40% to 49.99%</td><td>D</td></tr>
                    <tr><td>35% to 39.99%</td><td>E</td></tr>
                    <tr><td>Below 35%</td><td>F</td></tr>
                </tbody>
            </table>

            <!-- Footer Title -->
            <div class="footer-section">
                <div class="footer-title">
                    RURAL ALLIED HEALTHCARE SKILL COUNCIL OF INDIA<br>
                    (EXAMINATION WING), RAHSC OF INDIA
                </div>
            </div>

            <!-- Signature Area -->
            <div class="signature-area">
                <div class="signature-left">
                    <div class="signature-box"></div>
                    <div class="signature-label">
                        Signature of the Centre Director / Principal<br>
                        of the Training Centre with Seal
                    </div>
                </div>
                <div class="signature-right">
                    @if($sign && $sign->director_academics)
                        <img class="sig-image" src="{{ asset('storage/' . $sign->director_academics) }}" alt="Director Signature">
                    @endif
                    <div class="signature-label" style="margin-bottom: 5px;">Director</div>
                    <div class="signature-title">Rural Allied Healthcare Skill Council of India</div>
                </div>
            </div>

        </div>
    </div>

    <div class="no-print action-footer">
        <button onclick="downloadImage()" class="btn-outline btn-outline-primary">⬇️ download marksheet back</button>
        <button onclick="printCertificate()" class="btn-outline btn-outline-secondary">🖨️ print</button>
        <a href="{{ url()->previous() }}" class="btn-outline btn-outline-dark">← back</a>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    <script>
    function printCertificate() {
        // @media print scales the sheet to one A4 page and hides the buttons.
        window.print();
    }

    function downloadImage() {
        var container = document.getElementById("printableArea");
        html2canvas(container, {
            allowTaint: true,
            useCORS: true,
            scale: 3
        }).then(function(canvas) {
            var link = document.createElement("a");
            document.body.appendChild(link);
            link.download = "marksheet-back.jpg";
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
