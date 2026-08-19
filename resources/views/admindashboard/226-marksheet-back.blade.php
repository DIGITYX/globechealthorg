<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marksheet Back</title>
    {{-- Project font (Montserrat) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Montserrat", Arial, sans-serif;
            background-color: #000000;
            padding: 20px;
            margin: 0;
            position: relative;
        }

        /* A4 sheet — same width as the FRONT (255mm) so both pages match. min-height
           is the A4 ratio at that width (255 * 297/210 = 360.6mm), so the sheet — and
           the html2canvas JPG — is exactly A4 proportioned. Print scales the whole
           255mm sheet down to a 210mm A4 page (see @media print). Was width:auto,
           which stretched the sheet to the full window width (not A4). */
        .container {
            width: 255mm;
            min-height: 360.6mm;
            margin: 0 auto;
            background-image: url("{{ asset('assets/images/marksheetback.png') }}");
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            padding: 16px 40px;
            position: relative;
            overflow: hidden;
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
            object-fit: fill;
            z-index: 0;
            display: block;
        }

        .content {
            position: relative;
            z-index: 10;
        }

        /* Section Headers */
        h2.section-title {
            text-align: center;
            color: #8B0000;
            font-size: 18px;
            font-weight: 500;
            margin: 8px 0 4px 0;
        }

        /* Paragraphs */
        p {
            text-align: justify;
            color: #8B0000;
            font-size: 16px;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            border: 2px solid #8B0000;
        }

        th, td {
            border: 1px solid #8B0000;
            padding: 3px 10px;
            text-align: center;
            font-size: 13px;
            color: #8B0000;
        }

        th {
            background-color: rgba(255, 248, 240, 0.95);
            font-weight: bold;
            font-size: 13px;
        }

        td {
            background-color: rgba(255, 250, 245, 0.9);
        }

        /* Grade System Table - All centered with transparent bg */
        .grade-table th,
        .grade-table td {
            text-align: center;
            background-color: transparent;
        }

        /* Abbreviations and Marks-Division Tables Side by Side - use table for Dompdf compat */
        .tables-wrap {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: none;
        }
        .tables-wrap td.wrap-col {
            width: 50%;
            padding: 0;
            border: none;
            background: transparent;
            vertical-align: top;
        }
        .tables-wrap td.wrap-col:first-child {
            padding-right: 8px;
        }
        .tables-wrap td.wrap-col:last-child {
            padding-left: 8px;
        }
        /* Inner tables inherit global border/margin - reset margin inside wrapper */
        .tables-wrap .abbr-table,
        .tables-wrap .marks-table {
            margin: 0;
            width: 100%;
        }
        .abbr-table th,
        .marks-table th {
            background-color: transparent;
        }
        .abbr-table td,
        .marks-table td {
            background-color: transparent;
        }
        .abbr-table td:first-child,
        .abbr-table th:first-child {
            width: 80px;
        }

        /* Print → one A4 portrait page. The 255mm sheet is scaled to A4 width as one
           uniform layer (210/255 = 0.8235); 255mm*0.8235 = 210mm, 360.6mm*0.8235 =
           297mm. body is clipped to A4 so nothing spills to a 2nd page. */
        @media print {
            @page { margin: 0; size: A4 portrait; }
            html, body {
                background: #fff; margin: 0; padding: 0;
                display: block; width: 210mm; height: 297mm; overflow: hidden;
            }
            .container {
                width: 255mm;
                min-height: 360.6mm;
                transform: scale(0.8235);
                transform-origin: top left;
                margin: 0;
                box-shadow: none;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
        }
        .container {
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
    <div class="container" id="printableArea">
        <!-- Background image layer (real <img> = visible in browser, print & JPG) -->
        <img class="bg-layer" src="{{ asset('assets/images/marksheetback.png') }}" alt="Marksheet Back Background">

        <div class="content">
            <!-- REMARKS Section -->
            <h2 class="section-title">REMARKS</h2>
            <p>
                In order to pass the examination, a candidate must obtain 50% of total marks in Internal, External,Theory and Practical 
                position of each subject.
            </p>

            <!-- RE-EVALUATION Section -->
            <h2 class="section-title" style="margin-top: 53px;">RE-EVALUATION OF ANSWER BOOK(S)</h2>
            <p>
                Where ever the applicable, the application for re-evaluation (of theory paper(s) only) should be made within 14 days 
                of issue of mark sheets to the Departments office in case of regular students, within 14 days of the availability of the 
                mark sheets on the counter office of the controller of Examination together with the original statement of marks 
                issued to him/her. Students requesting for re-evaluation of their paper(s) are required to pay fee of Rs. 300/- per 
                paper. No refund will be made in any case. The award of marks by re-evaluator shall be final.
            </p>

            <!-- RE-TOTALING Section -->
            <h2 class="section-title" style="margin-top: 53px;">RE-TOTALING MARKS</h2>
            <p style="margin-bottom: 80px;">
                The marks obtained by the student may be re-totaling on an application received from him/her within 14 days of 
                issue of mark sheets to the Department office concerned in case of regular student, within 14 days of the availability 
                of marks sheet on the counter of office of the controller of Examination on payment of Rs. 160/- per paper up to a 
                maximum of three papers.
            </p>

            <!-- GRADE SYSTEM Table -->
            <table class="grade-table" style="margin-bottom: 50px;">
                <thead>
                    <tr>
                        <th colspan="5" style="font-size: 16px; padding: 6px;">GRADE SYSTEM</th>
                    </tr>
                    <tr>
                        <th>SUBJECT Marks (%)</th>
                        <th>GRADE</th>
                        <th>GRADE POINT</th>
                        <th>REMARKS</th>
                        <th>QUALITATIVE VALUE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>90% and Above</td>
                        <td>A+</td>
                        <td>10</td>
                        <td>Pass</td>
                        <td>Outstanding</td>
                    </tr>
                    <tr>
                        <td>80% to 89.99%</td>
                        <td>A</td>
                        <td>9</td>
                        <td>Pass</td>
                        <td>Excellent</td>
                    </tr>
                    <tr>
                        <td>70% to 79.99%</td>
                        <td>B+</td>
                        <td>8</td>
                        <td>Pass</td>
                        <td>Very Good</td>
                    </tr>
                    <tr>
                        <td>60% to 69.99%</td>
                        <td>B</td>
                        <td>7</td>
                        <td>Pass</td>
                        <td>Good</td>
                    </tr>
                    <tr>
                        <td>50% to 59.99%</td>
                        <td>C</td>
                        <td>6</td>
                        <td>Pass</td>
                        <td>Average</td>
                    </tr>
                    <tr>
                        <td>Below 50%</td>
                        <td>F</td>
                        <td>0</td>
                        <td>Fail</td>
                        <td>Fail</td>
                    </tr>
                    <tr>
                        <td>Absent</td>
                        <td>F</td>
                        <td>0</td>
                        <td>Absent</td>
                        <td>Fail</td>
                    </tr>
                </tbody>
            </table>

            <!-- Bottom Tables Row - ABBREVIATIONS (col-6) + MARKS/DIVISION (col-6) side by side -->
            <table class="tables-wrap">
                <tr>
                    <td class="wrap-col">
                        <table class="abbr-table">
                            <thead>
                                <tr>
                                    <th colspan="2" style="font-size: 14px; padding: 6px;">ABBREVIATIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>F</td><td>Fail</td></tr>
                                <tr><td>P</td><td>Pass</td></tr>
                                <tr><td>C.M.</td><td>Compartment</td></tr>
                                <tr><td>G.M.</td><td>Grace Marks</td></tr>
                                <tr><td>M.M.</td><td>Maximum Marks</td></tr>
                                <tr><td>M.O.</td><td>Marks Obtained</td></tr>
                                <tr><td>G.T.</td><td>Grand Total</td></tr>
                                <tr><td>N.A.</td><td>Not Applicable</td></tr>
                            </tbody>
                        </table>
                    </td>
                    <td class="wrap-col">
                        <table class="marks-table">
                            <thead>
                                <tr>
                                    <th style="width: 50%;">MARKS</th>
                                    <th>DIVISION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>60%</td><td>1st Division</td></tr>
                                <tr><td>50%</td><td>Pass</td></tr>
                                <tr><td>Below 50%</td><td>Fail</td></tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>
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
