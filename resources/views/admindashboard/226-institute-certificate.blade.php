<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="{{ brand_asset('assets/images/logo.png') }}" type="image/x-icon">
    <title>Student Certificate - {{ $student->applicant_first_name }} {{ $student->applicant_last_name }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style type="text/css">
        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
                -webkit-print-color-adjust: exact;
            }

            /* Fit the certificate to exactly ONE A4 landscape page. The sheet is
               already A4-landscape sized (297mm wide x ~790px tall); the 2nd page
               came from the body's default margin, the 800px wrapper and the
               on-screen buttons. Reset those for print. */
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                width: 297mm;
                height: 210mm;
                overflow: hidden;
                background: #fff;
            }
            #certWrapper { height: auto !important; }
            center, form, #download { display: none !important; }

            .bg {
                visibility: visible;
                height: 100%;
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .font {
                font-family: "Montserrat", sans-serif;
                font-optical-sizing: auto;
                font-style: normal;
            }
        }
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js">
    </script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

    <script>
        function downloadImage() {
            var container = document.querySelector("#printabledownloadArea");
            var studentName = "{{ $student->applicant_first_name }} {{ $student->applicant_last_name }}";
            var a4Height = 793;
            var a4Width = 1122;
            html2canvas(container, {
                useCORS: true,
                width: a4Width,
                height: a4Height,
                x: 0,
                y: 0,
                scale: 3
            }).then(function(canvas) {
                var link = document.createElement("a");
                link.download = studentName + ".jpg";
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            }).catch(function(error) {
                console.error("Error capturing the image: ", error);
            });
        }
    </script>

</head>

<body>

    <div id="certWrapper" style="height: 800px; position: relative;">
        <div style="background-position: center;max-width: 297mm;min-width:297mm; border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg" id="printabledownloadArea">
            <div style="background-image: url('/assets/images/certificate2226.png'); background-position: center;background-size: 100% 100%;max-height:790px;min-height: 790px;max-width: 297mm;min-width:297mm; border-collapse:collapse;margin: 0px auto;font-weight:400; padding: 45px;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg">
                <div style="display: flex; justify-content: space-between;">

                </div>
                <div style="display: flex;justify-content: space-between; align-items: center; padding: 0px 90px; margin-top: 40px;">
                    <div>
                        <img src="{{ brand_asset('assets/images/logo.png') }}" alt="logo" class="" style="max-height: 100px;">
                    </div>
                    <div style="margin-left: 40px; margin-top: -35px;">
                        <h1 class="font fs-3 fw-bold" style="margin-bottom: 0px; color: {{ brand('primary', '#7A0202') }};">GLOBE ALLIED</h1>
                        <div>
                            <h1 class="font fs-3 fw-bold" style="background-color: #f59b29; color: {{ brand('primary', '#7A0202') }}; padding: 5px 15px; border-radius: 25px;">HEALTHCARE SKILL
                                COUNCIL</h1>
                        </div>
                    </div>
                    <div style="margin-right: 15px;">
                        <p class="col fw-bold mb-1" style="margin-top: 20px; color: {{ brand('primary', '#7A0202') }};  font-family: serif;">SL NO. {{ $serialNo ?? '' }}</p>

                        @if(!empty($qrImg))
                            {{-- Inline raster PNG: renders in browser, print AND the html2canvas JPG. --}}
                            <img src="data:image/png;base64,{{ $qrImg }}"
                                 alt="qr code" style="height: 100px; margin-left: 20px; margin-right: 10px; mix-blend-mode: multiply;">
                        @else
                            {{-- $qrText carries the verify link for documents dated on/after
                                 the legacy cutover, and the old inline details otherwise. --}}
                            <img src="https://quickchart.io/qr?text={{ urlencode($qrText ?? ('NAME: ' . $student->applicant_first_name . ' ' . $student->applicant_last_name . ', ENROLLMENT NO: ' . $student->applicant_enrollment_no . ', COURSE NAME: ' . $student->applicant_course)) }}"
                                 alt="qr code" style="height: 100px; margin-left: 20px; margin-right: 10px; mix-blend-mode: multiply;">
                        @endif

                    </div>
                </div>
                <div>
                    <h2 style="color: {{ brand('primary', '#7A0202') }}; font-size: 55px; margin-top: -61px; font-family: serif; margin-bottom: 0px;">CERTIFICATE</h2>
                    <h1 style="color: {{ brand('primary', '#7A0202') }}; font-size: 25px; margin-top: -10px; margin-bottom: -1px; font-family: serif;">OF COMPLETION</h1>

                    <img src="{{ brand_asset('assets/images/logo2.webp') }}" alt="name" style="max-height: 30px;">
                </div>
                @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
                <div style="display: flex; justify-content: space-between; padding: 0px 100px;">
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">CERTIFICATE NO : {{ $certificateNo ?? $serialNo ?? '' }}</div>
                    </div>
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">ENROLLMENT NO : {{ $student->applicant_enrollment_no }}</div>
                    </div>
                </div>
                <div class="pt-2 fs-5" style="line-height: normal; font-family: serif;">
                    <p class="mb-0" style="color: {{ brand('primary', '#7A0202') }};">This is to certify that Mr./ Ms. <strong class="text-uppercase">{{ $student->applicant_first_name }} {{ $student->applicant_last_name }}</strong><br>Son/Daughter of <strong class="text-uppercase">{{ $student->applicant_father_name }}</strong><br>has passed <strong class="text-uppercase">{{ $student->applicant_course }}</strong><br>in <strong>{{ $examMonthYear ?: 'Apr,2026' }}</strong> Examination bearing Enrollment no. <strong> {{ $student->applicant_enrollment_no }} </strong><br>He/She completed all requirements and criteria for
                        the said certification <br>through examination. <br>His/Her conduct as per our official record is
                        satisfactory.
                    </p>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 100px;">
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">NOTE :</div>
                    </div>
                    <div>

                    </div>
                </div>
                <div class="font" style=" font-family: serif; line-height: normal; width: 70%;">
                    <div>
                        <p style="color: {{ brand('primary', '#7A0202') }}; margin: 0px;">1. The Advanced Diploma/Diploma/Certificate is only valid, if presented with the statement of marks.
                        </p>
                        <p style="color: {{ brand('primary', '#7A0202') }}; margin: 0px;">2. Employers are requested/advised to obtain a verified photocopy of the Advanced Diploma, Diploma, or Certificate from the Council Head Office. Until the Council Head Office has verified the document, employers are requested/advised not to appoint or consider the individual for any position.
                        </p>
                    </div>

                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 150px 0px 120px; margin-top: 15px;">
                    <div>
                        @if(!empty($barcodeImg))
                            {{-- Inline raster PNG: renders in browser, print AND the html2canvas JPG. --}}
                            <img src="data:image/png;base64,{{ $barcodeImg }}" alt="barcode" style="height: 60px; width: 220px;">
                        @else
                            <img src="https://quickchart.io/barcode?type=code39&text={{ $barcodeValue ?? $student->applicant_enrollment_no }}" alt="barcode" style="height: 60px; width: 220px;">
                        @endif
                    </div>
                    <div>
                        <img src="{{ asset('assets/images/sign-img.png') }}" alt="signature" style="height: 37px; text-align: center; margin-right: 76px;margin-top: 16px;">
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 140px;  margin-top: 0px; align-items: center;">
                    <div>
                        @php
                            $certDateFormatted = '';
                            if (!empty($issueDate)) {
                                try { $certDateFormatted = \Carbon\Carbon::parse($issueDate)->format('d-m-Y'); }
                                catch (\Throwable $e) { $certDateFormatted = date('d-m-Y'); }
                            } else {
                                $certDateFormatted = date('d-m-Y');
                            }
                        @endphp
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">DATE : {{ $certDateFormatted }}</div>
                    </div>
                    <div>
                        <div class="col fw-bold" style="color: {{ brand('primary', '#7A0202') }};">Director (Academic)<br>{{ org_name('Globe Allied Healthcare Skill Council') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <center style="display: flex; justify-content: center;">
        <form>
            <button onclick="printDiv('printabledownloadArea')">Print </button>
        </form>
        <button id="download" onclick="downloadImage();">Download </button>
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

</body>

</html>
