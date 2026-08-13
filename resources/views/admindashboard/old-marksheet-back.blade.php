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

        html, body {
            width: 100%;
            min-height: 100vh;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            background-color: #4a4a3a;
            padding: 30px;
            font-family: 'Times New Roman', Times, serif;
        }

        /* Outer wrapper - creates margin gap around corners on large screens */
        .page-wrapper {
            position: relative;
            /* Fixed size matching original image dimensions */
            width: 910px;
            min-height: 943px;
            /* Margin around all corners for large screens */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }

        .container {
            position: relative;
            width: 100%;
            height: 100%;
            /* Background image - from public assets */
            background-image: url("{{ asset('assets/images/' . rawurlencode('old student back.jpg')) }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            /* Equal margin/padding on ALL 4 corners - matching original image */
            padding: 32px 42px 45px 42px;
            color: #2c1810;
            margin-top: 31px;
            margin-bottom: 30px;
        }

        /* Background rendered as a real <img> too so it ALWAYS shows:
           browser, print/PDF and JPG (html2canvas). CSS background-image
           is dropped by browsers when printing without "background graphics".
           object-fit: cover matches the container's background-size: cover,
           so the design is pixel-identical to the original index.html. */
        .bg-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
            display: block;
        }

        .content-wrapper {
            position: relative;
            z-index: 1;
            margin: -8px 77px 10px 69px;

        }

        /* Rules Section */
        .rules-section {
            margin-bottom: 32px;
            line-height: 1.55;
        }

        .rule-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 6px;
            font-size: 15px;
            color: #2c1810;
        }

        .rule-number {
            font-weight: bold;
            min-width: 26px;
            flex-shrink: 0;
            padding-top: 1px;
        }

        .rule-text {
            flex: 1;
        }

        /* Table Styles */
        .grade-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
            font-size: 14.5px;
        }

        .grade-table th,
        .grade-table td {
            border: 1px solid #8b6914;
            padding: 11px 16px;
            text-align: center;
            /* Transparent - no white bg */
            background-color: transparent;
        }

        .grade-table th {
            font-weight: bold;
            font-size: 16px;
            text-decoration: underline;
            /* Header also transparent */
            background-color: transparent;
        }

        .grade-table td:first-child {
            text-align: left;
            padding-left: 22px;
        }

        /* All table text - single MAROON color */
        .grade-table td {
            color: #800000;
            font-weight: bold;
        }

        /* Footer Section */
        .footer-section {
            margin-top: 48px;
            text-align: center;
        }

        .footer-title {
            font-size: 21px;
            font-weight: bold;
            color: #4a3728;
            letter-spacing: 0.6px;
            line-height: 1.45;
            margin-bottom: 85px;
        }

        /* Signature Area */
        .signature-area {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 75px;
            padding: 0 15px;
        }

        .signature-left {
            text-align: left;
            max-width: 48%;
        }

        .signature-right {
            text-align: right;
            max-width: 48%;
        }

        .signature-box {
            width: 175px;
            height: 58px;
            border: 1px solid #999;
            margin-bottom: 10px;
            background-color: rgba(255, 255, 255, 0.55);
        }

        .sig-image {
            width: 135px;
            height: auto;
            margin-bottom: 6px;
        }

        .signature-label {
            font-size: 13px;
            color: #1a3a6b;
            line-height: 1.45;
            text-align: center;
        }

        .signature-title {
            font-size: 13px;
            color: #1a3a6b;
            margin-top: 4px;
        }

        /* Certificate-style print (A4 portrait) */
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .page-wrapper {
                box-shadow: none;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            @page {
                margin: 0;
                size: A4 portrait;
            }
        }
        .page-wrapper {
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
    <!-- Page wrapper for corner margins on large screens -->
    <div class="page-wrapper" id="printableArea">
        <!-- Background image layer (real <img> = visible in browser, print & JPG) -->
        <img class="bg-layer" src="{{ asset('assets/images/' . rawurlencode('old student back.jpg')) }}" alt="Marksheet Back Background">

        <div class="container">
            <div class="content-wrapper">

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
                        <tr>
                            <td>90% to 100%</td>
                            <td>A+</td>
                        </tr>
                        <tr>
                            <td>80% to 89.99%</td>
                            <td>A</td>
                        </tr>
                        <tr>
                            <td>70% to 79.99%</td>
                            <td>B+</td>
                        </tr>
                        <tr>
                            <td>60% to 69.99%</td>
                            <td>B</td>
                        </tr>
                        <tr>
                            <td>50% to 59.99%</td>
                            <td>C+</td>
                        </tr>
                        <tr>
                            <td>40% to 49.99%</td>
                            <td>D</td>
                        </tr>
                        <tr>
                            <td>35% to 39.99%</td>
                            <td>E</td>
                        </tr>
                        <tr>
                            <td>Below 35%</td>
                            <td>F</td>
                        </tr>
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
        var pageContents = document.querySelector(".page-wrapper").outerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = pageContents;
        window.print();
        document.body.innerHTML = originalContents;
        location.reload();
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
