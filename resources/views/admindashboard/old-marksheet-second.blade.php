<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ brand_asset('assets/images/old-logo.webp') }}" type="image/x-icon">
    <title>Old Marksheet</title>

    <style type="text/css">
        @media print {
            .bg {
                visibility: visible;
                background-image: url("{{ asset('assets/images/background-image.webp') }}");
                height: 100%;
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        .bg {
            visibility: visible;
            height: 100%;
            background-image: url("{{ asset('assets/images/background-image.webp') }}");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    </style>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

    <script type="text/javascript">
        function downloadImage() {
            var container = document.querySelector("#printableArea");
            var certificateName = "{{ $studentsprofile->old_name }}";
            html2canvas(container, {
                useCORS: true,
                x: 0,
                y: 0,
                scale: 3
            }).then(function(canvas) {
                var link = document.createElement("a");
                link.download = certificateName + ".jpg";
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            }).catch(function(error) {
                console.error("Error capturing the image: ", error);
            });
        }
    </script>
</head>

<body style="margin-left: 1px;">

    <div style="margin: 6px auto; font-family: 'Roboto Condensed', sans-serif; height: 1322px;">
        <div style=" background-position: center center;background-size: 100% 100%;max-height:inherit;min-height: inherit;max-width: 250mm;min-width:250mm; border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg" id="printableArea">
            <table style="max-width:100%;min-width: 100%;border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                <tr>
                    <td valign="top">
                        <table width="100%" cellpadding="0" cellspacing="0" align="center;" style="padding:50px 70px 25px;">
                            <tr>
                                <td>
                                    <table width="100%" cellpadding="0" cellspacing="0" align="center;" style="padding:10px 10px;height:100%;">
                                        <tr>
                                            <td>
                                                <table width="100%" cellpadding="0" cellspacing="0" align="">
                                                    <tr>
                                                        <td style="width:12%; padding-right:10px;">
                                                            <img style="width:100%" src="{{ brand_asset('assets/images/old-logo.webp') }}" alt="old-logo" />
                                                        </td>
                                                        <td style="width:70%; text-align:center;">
                                                            <img style="width:90%" src="{{ brand_asset('assets/images/header-text.webp') }}" alt="header-text" /><br />

                                                            <h3 style="text-transform: uppercase; margin: 10px 0 0 0; color: #9a2d2d; font-weight: 800; font-size: 16px;">(AN AUTONOMOUS INSTITUTION, RECOGNIZED BY THE GOVERNMENT OF INDIA)</h3>
                                                        </td>
                                                        <td style="width:12%; padding-left:10px;">
                                                            <img style=" width:100%" src="{{ url('storage/app/public'). '/' . $studentsprofile->old_profile_img }}" alt="{{ $studentsprofile->old_name }}" />
                                                        </td>
                                                    </tr>
                                                </table>
                                                @php
                                                $firstYear = $groupedByYear->skip(1)->first();
                                                $firstYearExamDate = optional($firstYear)->first()?->exam_held_date;
                                                $firstYearIssueDate = optional($firstYear)->first()?->date_of_issue;
                                                $firstYearSemester = optional($firstYear)->first()?->syllabus_year;
                                                // Date of issue printed in the footer and encoded in the QR.
                                                // The subject loop below re-assigns it per row; this keeps it
                                                // defined when this sheet has no subject table (single-year file).
                                                $studentissueDate = $firstYearIssueDate ?: ($student->date_of_issue ?? null);
                                                $totalTheoryMarks = 0;
                                                $totalPracticalMarks = 0;
                                                $subjectcode = $course->academic_course_short_name;
                                                @endphp
                                                <table width="100%" cellpadding="0" cellspacing="0" align="center" style="margin-top: 10px;">
                                                    <tbody>
                                                        <tr style="width: 100%;">
                                                            <td style=" text-align:center; padding:0 0 15px 0;">
                                                                <img style=" width:100%" src="{{ asset('assets/images/statement.webp') }}" alt="marksheet-back" />
                                                            </td>
                                                        </tr>
                                                        <tr style="width: 100%;">
                                                            <td style=" text-align:center; text-transform:uppercase; color:#9a2d2d; font-weight:bold; font-size:22px;">{{ $firstYearSemester }} examination, {{ $student->exam_held_date }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table width="90%" cellpadding="0" cellspacing="0" align="center" style="margin-top: 15px;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="text-align:center; border:1px solid #000; padding:10px; font-weight:600;">Enrolment No.</td>
                                                            <td style="text-align:center; border:1px solid #000; padding:10px; font-weight:600;">Centre/School Code.</td>
                                                            <td style="text-align:center; border:1px solid #000; padding:10px; font-weight:600;">Marksheet Serial No.</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align:center; border:1px solid #000; border-top:0px; padding:10px; font-weight:600; color: #9a2d2d;">{{ $studentsprofile->enrollment_no }}</td>
                                                            <td style="text-align:center; border:1px solid #000; border-top:0px; padding:10px; font-weight:600; color: #9a2d2d;">{{ $institutecode }}</td>
                                                            <td style="text-align:center; border:1px solid #000; border-top:0px; padding:10px; font-weight:600; color: #9a2d2d;">{{ $student->serial_no }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table width="90%" cellpadding="0" cellspacing="0" align="center" style="margin-top: 20px; font-size: 18px;">
                                                    <tbody>
                                                        <tr>
                                                            <td width="20%" style="font-weight:600;padding: 0 0 3px 0; color: #000;">Name <span style="float:right;">:</span></td>
                                                            <td width="80%" style="font-weight:600;padding: 0 0 3px 50px; color: #9a2d2d;">{{ $studentsprofile->old_name }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20%" style="font-weight:600;padding: 0 0 3px 0; color: #000;">Father's Name <span style="float:right;">:</span></td>
                                                            <td width="80%" style="font-weight:600;padding: 0 0 3px 50px; color: #9a2d2d;">{{ $studentsprofile->old_fathername }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20%" style="font-weight:600;padding: 0 0 3px 0; color: #000;">Mother's Name <span style="float:right;">:</span> </td>
                                                            <td width="80%" style="font-weight:600;padding: 0 0 3px 50px; color: #9a2d2d;">{{ $studentsprofile->old_mothername }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20%" style="font-weight:600;padding: 0 0 3px 0; color: #000;">Date of Birth <span style="float:right;">:</span></td>
                                                            <td width="80%" style="font-weight:600;padding: 0 0 3px 50px; color: #9a2d2d;">{{ $studentsprofile->old_dob }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20%" style="font-weight:600;padding: 0 0 3px 0; color: #000;">School/Centre <span style="float:right;">:</span></td>
                                                            <td width="80%" style="font-weight:600;padding: 0 0 3px 50px; color: #9a2d2d;">{{ $studentsprofile->old_centre }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20%" style="font-weight:600;padding: 0 0 3px 0; color: #000;">Course <span style="float:right;">:</span></td>
                                                            <td width="80%" style="font-weight:600;padding: 0 0 3px 50px; color: #9a2d2d;">{{ $studentsprofile->old_course }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:70px; margin-bottom:30px; border:1px solid #000;">
                                                    <thead>
                                                        <tr>
                                                            <th style="padding:5px; font-size:16px; border:1px solid #000; border-bottom:none; text-align: left;">
                                                                <p style="margin: 0; position: relative; top: 10px;">Subject's <br />Code</p>
                                                            </th>
                                                            <th style="padding:5px; font-size:16px; border:1px solid #000; border-bottom:none; text-align:left;">Subject's Name</th>
                                                            <th style="padding:5px; font-size:16px; border:1px solid #000; border-bottom:none;">
                                                                <p style="margin: 0; position: relative; top: 10px;">Maximum <br />Marks</p>
                                                            </th>
                                                            <th colspan="3" style="padding:5px; font-size:16px; border:1px solid #000; border-bottom:none;">Marks Obtained</th>
                                                            <th style="padding:5px; font-size:16px; border:1px solid #000; border-bottom:none;">Result</th>
                                                            <th style="padding:5px; font-size:16px; border:1px solid #000; border-bottom:none;">Grade</th>
                                                        </tr>
                                                        <tr>
                                                            <th rowspan="1" style="padding:5px; font-size:16px; border:1px solid #000; border-top:none;"></th>
                                                            <th rowspan="1" style="padding:5px; font-size:16px; border:1px solid #000; border-top:none;"></th>
                                                            <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #000; border-top:none;"></th>
                                                            <th rowspan="1" style="padding:5px; font-size:16px; border:1px solid #000;">Theory</th>
                                                            <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #000;">Practical</th>
                                                            <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #000;">Total</th>
                                                            <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #000; border-top:none;"></th>
                                                            <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #000; border-top:none;"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                        $totalTheoryMarks = 0;
                                                        $totalPracticalMarks = 0;
                                                        $totalMaxMarks = 0;
                                                        @endphp

                                                        @foreach($firstYear ?? [] as $value)
                                                        @php
                                                        $totalTheoryMarks += $value->theory_marks;
                                                        $totalPracticalMarks += $value->practical_marks;
                                                        $totalMaxMarks += $value->theory_max_marks + $value->practical_max_marks;
                                                        $studentissueDate = $value->date_of_issue;
                                                        @endphp
                                                        <tr>
                                                            <td rowspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px;color: #9a2d2d;"></td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">{{ $value->subject_name }}</td>
                                                            <td rowspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">{{ $value->theory_max_marks + $value->practical_max_marks }}</td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">{{ $value->theory_marks }}</td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">{{ $value->practical_marks }}</td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">{{ $value->theory_marks + $value->practical_marks }}</td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">{{ $value->result }}</td>
                                                            <td rowspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px;color: #9a2d2d; text-align: center;">{{ $value->grade }}</td>
                                                        </tr>
                                                        @endforeach
                                                        <tr>
                                                            <td rowspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px;"></td>
                                                            <td rowspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align:right;"> Grand Total</td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;">{{ $totalMaxMarks }}</td>
                                                            <td rowspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;">{{ $totalTheoryMarks }}</td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;">{{ $totalPracticalMarks }}</td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px; text-align: center;">{{ $totalTheoryMarks + $totalPracticalMarks }}</td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px;"></td>
                                                            <td colspan="1" style=" border:1px solid #000; font-weight:600; font-size:16px; padding:5px;"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table style="max-width:100%;min-width: 100%;border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                                    <tr>
                                                        <td valign="top">
                                                            <table width="100%" cellpadding="0" cellspacing="0" align="center;">
                                                                <tr>
                                                                    <td>
                                                                        <table width="100%" cellpadding="0" cellspacing="0" align="center;" style="height:100%;">
                                                                            <tr>
                                                                                <td>
                                                                                    <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:10px; margin-bottom:0px; border:1px solid #111;">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th style="padding:5px; font-size:16px; border:1px solid #111; border-bottom:none; text-align: center; width: 20%;">
                                                                                                    <p style="margin: 0; position: relative; top: 10px; font-weight: 600;">
                                                                                                        Year</p>
                                                                                                </th>
                                                                                                <th style="padding:5px; font-size:16px; border:1px solid #111; border-bottom:none; text-align: center; width: 20%;">
                                                                                                    <p style="margin: 0; position: relative; top: 10px; font-weight: 600;">
                                                                                                        First<br>Year</p>
                                                                                                </th>
                                                                                                <th style="padding:5px; font-size:16px; border:1px solid #111; border-bottom:none; text-align:center; width: 20%;">
                                                                                                    <p style="margin: 0; position: relative; top: 10px; font-weight: 600;">
                                                                                                        Second<br>Year</p>
                                                                                                </th>
                                                                                                <th style="padding:5px; font-size:16px; border:1px solid #111; border-bottom:none; width: 20%;">
                                                                                                    <p style="margin: 0; position: relative; top: 10px; font-weight: 600;">
                                                                                                        Third<br>Year</p>
                                                                                                </th>
                                                                                                <th style="padding:5px 15px; font-size:16px; border:1px solid #111; border-bottom:none; width: 20%;">
                                                                                                    <p style="margin: 0; position: relative; top: 10px; font-weight: 600;">
                                                                                                        Grand Total</p>
                                                                                                </th>
                                                                                                <th colspan="2" style="padding:5px 35px; font-size:16px; border:1px solid #111; border-bottom:none;">
                                                                                                    <p style="margin: 0; position: relative; top: 10px; font-weight: 600;">
                                                                                                        Result Overall:</p>
                                                                                                </th>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <th rowspan="1" style="padding:5px; font-size:16px; border:1px solid #111; border-top:none;">
                                                                                                </th>
                                                                                                <th rowspan="1" style="padding:5px; font-size:16px; border:1px solid #111; border-top:none;">
                                                                                                </th>
                                                                                                <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #111; border-top:none;">
                                                                                                </th>
                                                                                                <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #111; border-top:none;">
                                                                                                </th>
                                                                                                <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #111; border-top:none;">
                                                                                                </th>
                                                                                                <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #111; border-top:none; border-right:none;">
                                                                                                </th>
                                                                                                <th colspan="1" style="padding:5px; font-size:16px; border:1px solid #111; border-top:none; border-left:none;">
                                                                                                </th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td rowspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px; padding:5px;color: #9a2d2d; text-align: center;">
                                                                                                    Full&nbsp;Marks
                                                                                                </td>
                                                                                                <td rowspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px; padding:5px;color: #9a2d2d; text-align: center;">
                                                                                                    {{ $totalMaxMarks }}
                                                                                                </td>
                                                                                                <td colspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">

                                                                                                </td>
                                                                                                <td rowspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">

                                                                                                </td>
                                                                                                <td rowspan="1" style=" border:1px solid #111;  font-weight:600; font-size:16px; padding:5px; text-align: center;color: #9a2d2d;">
                                                                                                    {{ $totalMaxMarks }}
                                                                                                </td>
                                                                                                @php
                                                                                                $finalFullMarks = ($totalMaxMarks ?? 0);
                                                                                                $finalObtainedMarks = ($totalTheoryMarks + $totalPracticalMarks ?? 0);

                                                                                                $finalPercentage = $finalFullMarks > 0 ? round(($finalObtainedMarks / $finalFullMarks) * 100, 2) : 0;

                                                                                                $grade = 'F';

                                                                                                if ($finalFullMarks == 0 || $finalObtainedMarks == 0) {
                                                                                                $grade = 'F';
                                                                                                $gradepoint = 0;
                                                                                                } elseif ($finalPercentage >= 90) {
                                                                                                $grade = 'A+';
                                                                                                $gradepoint = 10;
                                                                                                } elseif ($finalPercentage >= 80) {
                                                                                                $grade = 'A';
                                                                                                $gradepoint = 9;
                                                                                                } elseif ($finalPercentage >= 70) {
                                                                                                $grade = 'B+';
                                                                                                $gradepoint = 8;
                                                                                                } elseif ($finalPercentage >= 60) {
                                                                                                $grade = 'B';
                                                                                                $gradepoint = 7;
                                                                                                } elseif ($finalPercentage >= 50) {
                                                                                                $grade = 'C';
                                                                                                $gradepoint = 6;
                                                                                                } elseif ($finalPercentage < 50) {
                                                                                                    $grade='F' ;
                                                                                                    $gradepoint=0;
                                                                                                    }
                                                                                                    @endphp
                                                                                                    <td colspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px; width: 30%; text-align: center;color: #9a2d2d;">
                                                                                                    Grade
                                                                                </td>
                                                                                <td rowspan="1" style=" border:1px solid #111;  font-weight:600; font-size:16px; padding:5px; width: 30%; text-align: center;color: #9a2d2d;">
                                                                                    {{ $grade }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td rowspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px;color: #9a2d2d;  padding:5px; text-align: center;">
                                                                                    Total&nbsp;Marks<br>Obtained
                                                                                </td>
                                                                                <td rowspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px;color: #9a2d2d;  padding:5px; text-align: center;">
                                                                                    {{ $totalTheoryMarks + $totalPracticalMarks }}
                                                                                </td>
                                                                                <td rowspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px;color: #9a2d2d;  padding:5px; text-align:right;">

                                                                                </td>
                                                                                <td colspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px;color: #9a2d2d;  padding:5px; text-align: center;">

                                                                                </td>
                                                                                <td rowspan="1" style=" border:1px solid #111;  font-weight:600; font-size:16px;color: #9a2d2d;  padding:5px; text-align: center;">
                                                                                    {{ $totalTheoryMarks + $totalPracticalMarks }}
                                                                                </td>
                                                                                <td colspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px;color: #9a2d2d;  padding:5px; text-align: center;">
                                                                                    Grade Point
                                                                                </td>
                                                                                <td rowspan="1" style=" border:1px solid #111; font-weight:600; font-size:16px;color: #9a2d2d;  padding:5px; text-align: center;">
                                                                                    {{ $gradepoint }}
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>

                                    <table width="100%" cellpadding="0" cellspacing="0" text-align="center" style="margin-top: 10px;">
                                        <tr>
                                            <td style="margin: 0;padding:0; width:33%;">
                                                @php
                                                    // New documents scan to the public verify link; documents
                                                    // dated before the legacy cutover keep the inline-data QR.
                                                    // The issue date lives on the year rows; use the one this
                                                    // sheet prints, falling back to the student's record.
                                                    $__qrText = app(\App\Services\DocumentAuthenticationService::class)->legacyQrUrl(
                                                        $studentissueDate,
                                                        'old',
                                                        $studentsprofile->enrollment_no ?? null,
                                                        'MS',
                                                        null,
                                                        null,
                                                        [
                                                            'student_name' => $studentsprofile->old_name ?? '',
                                                            'course' => $studentsprofile->old_course ?? '',
                                                            'issue_date' => $studentissueDate,
                                                        ]
                                                    ) ?: 'Name : ' . ($studentsprofile->old_name ?? '') . ', DATE OF ISSUE : ' . ($studentissueDate ?? '') . ', COURSE : ' . ($studentsprofile->old_course ?? '');
                                                @endphp
                                                <img style="height: 100px; mix-blend-mode: multiply; margin-left: 30px;" src="https://quickchart.io/qr?text={{ urlencode($__qrText) }}" alt="qr-code" />
                                            </td>
                                            <td style="margin: 0;padding:0;vertical-align: top; text-align: center; width:25%;">

                                            </td>
                                            <td style="margin: 0;padding:0;vertical-align: top; text-align: center; width:35%;">
                                                <img src="{{ url('storage'). '/' . $sign->examination_controller }}" alt="examination-controller-sign" style="height: 80px;">
                                                <p style="text-transform: capitalize; margin-bottom: 5px; font-weight: 600;">controller of the examination</p>
                                                <p style="text-transform: capitalize; margin-bottom: 0px; margin-top: 0px; font-weight: 600;">rural allied healthcare skill council of india</p>
                                            </td>
                                        </tr>
                                    </table>
                                    <table width="100%" cellpadding="0" cellspacing="0" text-align="center">
                                        <tr>
                                            <td>
                                                <img src="https://quickchart.io/barcode?type=code39&text={{ $studentsprofile->bar_code }}" alt="bar_code" style="width: 170px; height: 50px; margin-bottom: 10px;">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style=" width:40%;text-align:left; font-weight: bold;">Date of Issue: {{ $studentissueDate }}</td>
                                            @php
$useInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active) ? $adminInfo : null;
$oldWeb = $useInfo && $useInfo->website ? $useInfo->website : 'http://rahsc-india.org';
$oldEmail = $useInfo && $useInfo->email ? $useInfo->email : 'info.rahscindia@gmail.com';
@endphp
<td style="text-align:right; color: {{ brand('primary', '#7a0202') }};">Website: {{ $oldWeb }} / Email: {{ $oldEmail }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            </td>
            </tr>
            </table>
        </div>
    </div>
</body>



<center>

    <button id="download" onclick="downloadImage();">Download </button>
    @php
    $thirdYearData = $groupedByYear->skip(2)->first();
    @endphp
    @if($thirdYearData && $thirdYearData->count())
    <a href="{{ route('old-marksheet-show-third', ['enrollmentno' => $student->enrollment_no]) }}" target="_blank" class="btn text-capitalize btn-info shadow-none">next marksheet</a>
    @endif

</center>

</html>
