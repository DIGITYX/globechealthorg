<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marksheet Back</title>
    <style>
        @page {
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #000000;
            padding: 0;
            margin: 0;
            position: relative;
        }

        .container {
            width: auto;
            height: 287mm;
            margin: 0;
            @if($bgBase64)
            background-image: url('{{ $bgBase64 }}');
            @endif
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            padding: 16px 40px;
            position: relative;
            overflow: hidden;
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
            font-weight: bold;
            margin: 8px 0 4px 0;
            letter-spacing: 3px;
        }

        /* Paragraphs */
        p {
            text-align: justify;
            color: #8B0000;
            font-size: 13px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="content">
            <!-- REMARKS Section -->
            <h2 class="section-title">REMARKS</h2>
            <p>
                In order to pass the examination, a candidate must obtain 50% of total marks in Internal, External, and Practical 
                position of each subject.
            </p>

            <!-- RE-EVALUATION Section -->
            <h2 class="section-title">RE-EVALUATION OF ANSWER BOOK(S)</h2>
            <p>
                Where ever the applicable, the application for re-evaluation (of theory paper(s) only) should be made within 14 days 
                of issue of mark sheets to the Departments office in case of regular students, within 14 days of the availability of the 
                mark sheets on the counter office of the controller of Examination together with the original statement of marks 
                issued to him/her. Students requesting for re-evaluation of their paper(s) are required to pay fee of Rs. 300/- per 
                paper. No refund will be made in any case. The award of marks by re-evaluator shall be final.
            </p>

            <!-- RE-TOTALING Section -->
            <h2 class="section-title">RE-TOTALING MARKS</h2>
            <p>
                The marks obtained by the student may be re-totaling on an application received from him/her within 14 days of 
                issue of mark sheets to the Department office concerned in case of regular student, within 14 days of the availability 
                of marks sheet on the counter of office of the controller of Examination on payment of Rs. 160/- per paper up to a 
                maximum of three papers.
            </p>

            <!-- GRADE SYSTEM Table -->
            <table class="grade-table">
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
</body>
</html>
