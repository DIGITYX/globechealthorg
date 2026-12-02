<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="{{ brand_asset('assets/images/logo.png') }}" type="image/x-icon">
    <title>Student Certificate - {{ $studentPersonalDetails->applicant_full_name ?? $studentPersonalDetails->online_applicant_name }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style type="text/css">
        @media print {
            @page {
                size: A4 landscape;
                margin-left: 0px;
                margin-right: 0px;
                margin-top: 0px;
                margin-bottom: 0px;
                margin: 0;
                -webkit-print-color-adjust: exact;
            }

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

                /* Position the printed content in each corner  */
                .print-area {
                    position: absolute;
                    width: 50%;
                    height: 50%;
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

                .font {
                    font-family: "Montserrat", sans-serif;
                    font-optical-sizing: auto;
                    /* font-weight: 400; */
                    font-style: normal;
                }
            }
        }
    </style>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js">
    </script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

    <script>
        function downloadImage() {
            var container = document.querySelector("#printabledownloadArea");
            var certificateName = "{{ $studentPersonalDetails->applicant_full_name ?? $studentPersonalDetails->online_applicant_name }}";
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
                link.download = certificateName + ".jpg";
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            }).catch(function(error) {
                console.error("Error capturing the image: ", error);
            });
        }
    </script>

</head>

<body>

    <div style="height: 800px;">
        <div style="background-position: center;max-width: 297mm;min-width:297mm; border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg" id="printabledownloadArea">
            <div style="background-image: url('/assets/images/certificate.jpg'); background-position: center;background-size: 100% 100%;max-height:790px;min-height: 790px;max-width: 297mm;min-width:297mm; border-collapse:collapse;margin: 0px auto;font-weight:400; padding: 45px;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg">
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
                        <p class="col fw-bold mb-1" style="margin-top: 20px; color: {{ brand('primary', '#7A0202') }};  font-family: serif;">SL NO. {{ $studentPersonalDetails->serial_no ?? '' }}</p>

                        <img src="https://quickchart.io/qr?text=NAME: {{ $studentPersonalDetails->applicant_full_name ?? $studentPersonalDetails->online_applicant_name }}, ENROLLMENT NO: {{ $studentPersonalDetails->applicant_enrollment_no ?? $studentPersonalDetails->online_applicant_enrollment_no }}, COURSE NAME: {{ $studentPersonalDetails->applicant_course ?? $studentPersonalDetails->online_applicant_chcourse }}" alt="qr code" style="height: 100px; margin-left: 20px; margin-right: 10px; mix-blend-mode: multiply;">

                    </div>
                </div>
                <div>
                    <h2 style="color: {{ brand('primary', '#7A0202') }}; font-size: 55px; margin-top: -61px; font-family: serif; margin-bottom: 0px;">CERTIFICATE</h2>
                    <h1 style="color: {{ brand('primary', '#7A0202') }}; font-size: 25px; margin-top: -10px; margin-bottom: -1px; font-family: serif;">OF COMPLETION</h1>

                    <img src="{{ brand_asset('assets/images/logo2.webp') }}" alt="name" style="max-height: 30px;">
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 100px;">
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">CERTIFICATE NO : {{ $studentPersonalDetails->certificate_no ?? '' }}</div>
                    </div>
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">ENROLLMENT NO : {{ $studentPersonalDetails->applicant_enrollment_no ?? $studentPersonalDetails->online_applicant_enrollment_no }}</div>
                    </div>
                </div>
                <div class="pt-2 fs-5" style="line-height: normal; font-family: serif;">
                    <p class="mb-0" style="color: {{ brand('primary', '#7A0202') }};">This is to certify that Mr./ Ms. <strong class="text-uppercase">{{ $studentPersonalDetails->applicant_full_name ?? $studentPersonalDetails->online_applicant_name  }}</strong><br>Son/Daughter of <strong class="text-uppercase">{{ $studentPersonalDetails->applicant_father_name ?? $studentPersonalDetails->online_applicant_father_name }}</strong><br>has passed <strong class="text-uppercase">{{ $studentPersonalDetails->applicant_course ?? $studentPersonalDetails->online_applicant_chcourse }}</strong><br>in
                        <strong class="text-uppercase">{{ $dates->main_examheld ?? '' }}</strong> Examination bearing Enrollment no. <strong class="text-uppercase">{{ $studentPersonalDetails->applicant_enrollment_no ?? $studentPersonalDetails->online_applicant_enrollment_no }}</strong><br>He/She completed all requirements and criteria for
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
                        <img src="https://quickchart.io/barcode?type=code39&text={{ $studentPersonalDetails->barcode_no ?? '' }}" alt="barcode" style="height: 40px; width: 100%;">
                    </div>
                    <div>
                        <img src="{{ url('storage'). '/' . $sign->examination_controller }}" alt="name" style="height: 30px; text-align: center; margin-right: 100px;">
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 140px;  margin-top: 0px; align-items: center;">
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">DATE : {{ $dates->main_dateofissue ?? '' }}</div>
                    </div>
                    <div>
                        <div class="col fw-bold" style="color: {{ brand('primary', '#7A0202') }};">Director (Academic)<br>{{ org_name('Globe Allied Healthcare Skill Council') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>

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

</html>
