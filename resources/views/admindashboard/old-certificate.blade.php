<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Montserrat:ital,wght@0,400;0,500;0,600;0,800;1,500;1,600;1,800&display=swap" rel="stylesheet">
    <link rel="icon" href="http://rahsc-india.org/assets/img/logo/favicons/1673442385rahsc-fab11.png" type="image/x-icon">
    <title>Student Certificate</title>

    <style type="text/css">
        @media print {

            .bg {
                visibility: visible;
                /* The image used */
                background-image: url("");
                /* Full height */
                height: 100%;
                /* Center and scale the image nicely */
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;

                /* Position the printed content in each corner */
                .print-area {
                    position: absolute;
                    width: 50%;
                    /* Adjust as needed */
                    height: 50%;
                    /* Adjust as needed */
                }

                .top-left {
                    top: 0;
                    left: 0;
                }

                .top-right {
                    top: 0;
                    right: 0;
                }

                .bottom-left {
                    bottom: 0;
                    left: 0;
                }

                .bottom-right {
                    bottom: 0;
                    right: 0;
                }
            }
        }
    </style>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js">
    </script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

    <script type="text/javascript">
        function downloadimage(name) {
            var container = document.getElementById("printableArea");
            html2canvas(container, {
                allowTaint: true,
                scale: 3
            }).then(function(canvas) {

                var link = document.createElement("a");
                document.body.appendChild(link);
                link.download = name + ".jpg";
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.target = '_blank';
                link.click();
            });
        }
    </script>

</head>

<body style="margin-left:1px">

    <div style="height:1000px">
        <div style="background-position: center center;background-size: 100% 100%;max-height:inherit;min-height: inherit;max-width: 240mm;min-width:240mm; border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg" id="printableArea">
            <div style="background-image: url('/public/assets/images/ol-cerificate-body-bg.webp'); background-position: center center;background-size: 100% 100%;max-height:inherit;min-height: inherit;max-width: 240mm;min-width:240mm; border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg">

                <table style="max-width:100%;min-width: 100%;border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">

                    <tr>
                        <td valign="top">
                            <table width="100%" cellpadding="0" cellspacing="0" align="center;" style="padding:70px;">
                                <tr>
                                    <td>
                                        <table width="100%" cellpadding="0" cellspacing="0" align="center;" style="padding:6px 10px;height:100%;">
                                            <tr>
                                                <td>
                                                    <table width="100%" cellpadding="0" cellspacing="0" align="">
                                                        <tr>
                                                            <td style="margin: 0;padding:0;width: 35%; position: relative;">
                                                                <p style="text-align:left;font-family:'Montserrat', sans-serif;font-weight:600;color:#000;line-height: 1;margin: 0; text-transform: uppercase; position: absolute;top: 0; font-size: 20px;">Sr. No. {{ $studentData->serial_no }}</p>
                                                                <div>
                                                                    <img src="https://quickchart.io/barcode?type=code39&text={{ $studentData->bar_code }}" alt="barcode" style="height: 40px; width: 57%;">
                                                                </div>
                                                            </td>
                                                            <td style="margin: 0;padding:0;width: 30%; text-align:center;">
                                                                <a href="#" style="display: block;width: 100%;margin-top: 0px;">
                                                                    <img src="{{ asset('assets/images/old-logo.webp') }}" style="width:70%; margin-left:auto; margin-right:auto " />
                                                                </a>
                                                            </td>

                                                            <td style="margin:0;padding:0;width: 35%; text-align: right; position: relative;">
                                                                <a href="#" style="position: absolute; right: 0;top: 0;">
                                                                    <img src="{{ url('storage/app/public'). '/' . $studentData->old_profile_img }}" style="width:49%">
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </table>

                                                    <table width="100%" cellpadding="0" cellspacing="0" align="center" style="margin-top: 0px; ">
                                                        <tbody>
                                                            <tr style="width: 100%;">
                                                                <td style=" text-align:center">
                                                                    <img src="{{ asset('assets/images/logo-t.webp') }}">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>



                                                    <table width="100%" cellpadding="0" cellspacing="0" align="center" style="margin-top: 70px;">
                                                        <tbody>
                                                            <tr style="width: 100%;">
                                                                <td style=" text-align:center">
                                                                    <img src="{{ asset('assets/images/mid-text-img.webp') }}">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                    <table width="95%" style="background-image:url('/public/assets/images/fil-text-img.webp'); margin:30px auto; background-size: 100% 100%;  background-repeat: no-repeat; min-height: 350px; background-position:bottom; padding-bottom: 25px;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="padding: 0; margin: 0;"></td>
                                                                <td style="padding: 0 0 0 100px; margin: 0;vertical-align: top; line-height: 1px; font-family:'Montserrat';font-weight:600;color:#40121a; font-size:22px; text-align: left;">{{ $studentData->old_name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="margin: 0;padding:0;"></td>
                                                                <td style="padding: 0 0 0 30px; margin: 0;vertical-align: top; line-height: 1px; font-family:'Montserrat';font-weight:600;color:#40121a; font-size:22px;     text-align: left;">{{ $studentData->enrollment_no }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="margin: 0;padding:0;"></td>
                                                                <td style="padding: 0 ; margin: 0;vertical-align: top; line-height: 1px; font-family:'Montserrat';font-weight:600;color:#40121a; font-size:18px; text-align: left; text-transform: capitalize;">
                                                                    {{ $studentData->old_course }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0; margin: 0 0 1px 0;vertical-align: top; line-height: 1px;font-family:'Montserrat';font-weight:600;color:#40121a; font-size:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $duration->choose_duration }}</td>
                                                                <td style=" margin: 0; line-height: 1px;vertical-align: top; font-family:'Roboto', sans-serif;font-weight:600;color:#40121a; font-size:22px; text-align: center; padding: 0 0 0 100px;">A</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="margin: 0;padding:0;"></td>
                                                                <td style="padding: 0; margin: 0;vertical-align: top; line-height: 1px; font-family:'Montserrat';font-weight:600;color:#40121a; font-size:22px; text-transform: capitalize;">{{ $institutecode->institute_name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="margin: 0;padding:0;"></td>
                                                                <td style="padding: 0 0 0 100px;vertical-align: top; margin: 0; line-height: 1px; font-family:'Montserrat';font-weight:600;color:#40121a; font-size:22px; ">{{ $institutecode->institute_code }}</td>
                                                            </tr>
                                                            <tr>

                                                                <td colspan="2" style=" padding: 0; margin: 0;vertical-align: top; line-height: 1px; font-family:'Montserrat';font-weight:600;color:#40121a; font-size:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                    {{ $students->main_examheld }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                    <table width="100%" cellpadding="0" cellspacing="0" text-align="center" style="margin-top:40px;bottom: 10px;">
                                                        <tr>
                                                            <td style="margin: 0;padding:0; text-align:center; width:33%; padding-right: 80px;">
                                                                <img src="https://quickchart.io/qr?text=NAME: {{ $studentData->old_name }}, COURSE NMAE: {{ $studentData->old_course }}, ENROLLMENT NO: {{ $studentData->enrollment_no }}" alt="qr code" width="100px" style="mix-blend-mode: multiply;">

                                                                <p style="clear: both; text-align:center;font-family:'Roboto', sans-serif;font-weight:600;color:#40121a;font-size: 16px;line-height: 1;padding: 10px;padding-right: 0;padding-bottom: 5px;"> Date of Issue - {{ $students->main_dateofissue }}</p>
                                                            </td>

                                                            <td style="margin: 0;padding:0;vertical-align: top; text-align: center; width:33%; padding-left: 40px;">
                                                                <img src="{{ url('storage/app/public'). '/' . $sign->examination_controller }}" alt="signature-img" style="height: 80px;" />
                                                                <p style="text-transform: capitalize; font-weight: 600; margin-top:0; margin-bottom: 5px;">controller of the examination</p>
                                                                <p style="text-transform: capitalize; font-weight: 600; margin-top:0; margin-bottom: 5px;">rural allied healthcare skill council of india</p>
                                                            </td>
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
    <form>
        <button onclick="printDiv('printableArea')">Print </button>
    </form>
    <button id="download" onclick="downloadimage('abc');">Download </button>
</center>
<script type="text/javascript">
    function printDiv(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>

</html>