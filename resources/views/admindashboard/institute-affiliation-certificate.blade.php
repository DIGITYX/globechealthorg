<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/x-icon">
    <title>Affiliation Certificate - {{ $institute->institute_name }}</title>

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

            .no-print {
                display: none !important;
            }
        }

        .no-print {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
        }

        .no-print button {
            padding: 10px 30px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: #7A0202;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .no-print button:hover {
            background-color: #a00202;
            transform: scale(1.05);
        }

        .no-print button.btn-download {
            background-color: #f59b29;
        }

        .no-print button.btn-download:hover {
            background-color: #d4851e;
        }
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js">
    </script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

    <script>
        function downloadImage() {
            var container = document.querySelector("#printabledownloadArea");
            var instituteName = "{{ $institute->institute_name }}";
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
                link.download = instituteName + "-Affiliation-Certificate.jpg";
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
                        <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="" style="max-height: 100px;">
                    </div>
                    <div style="margin-left: 40px; margin-top: -35px;">
                        <h1 class="font fs-3 fw-bold" style="margin-bottom: 0px; color: #7A0202;">GLOBE ALLIED</h1>
                        <div>
                            <h1 class="font fs-3 fw-bold" style="background-color: #f59b29; color: #7A0202; padding: 5px 15px; border-radius: 25px;">HEALTHCARE SKILL
                                COUNCIL</h1>
                        </div>
                    </div>
                    <div style="margin-right: 15px;">
                        <p class="col fw-bold mb-1" style="margin-top: 20px; color: #7A0202; font-family: serif;">SL NO. {{ $document->serial_no ?? '' }}</p>
                        <img src="https://quickchart.io/qr?text=INSTITUTE: {{ $institute->institute_name }}, CODE: {{ $institute->institute_code }}, CERT NO: {{ $document->certificate_no ?? '' }}" alt="qr code" style="height: 100px; margin-left: 20px; margin-right: 10px; mix-blend-mode: multiply;">
                    </div>
                </div>
                <div>
                    <h2 style="color: #7A0202; font-size: 55px; margin-top: -61px; font-family: serif; margin-bottom: 0px;">AFFILIATION</h2>
                    <h1 style="color: #7A0202; font-size: 25px; margin-top: -10px; margin-bottom: -1px; font-family: serif;">CERTIFICATE</h1>

                    <img src="{{ asset('assets/images/logo2.webp') }}" alt="name" style="max-height: 30px;">
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 100px;">
                    <div>
                        <div class="fw-bold" style="color: #7A0202;">CERTIFICATE NO : {{ $document->certificate_no ?? '' }}</div>
                    </div>
                    <div>
                        <div class="fw-bold" style="color: #7A0202;">INSTITUTE CODE : {{ $institute->institute_code }}</div>
                    </div>
                </div>
                <div class="pt-2 fs-5" style="line-height: normal; font-family: serif;">
                    <p class="mb-0" style="color: #7A0202;">This is to certify that <strong class="text-uppercase">{{ $institute->institute_name }}</strong><br>
                        (Institute Code: <strong>{{ $institute->institute_code }}</strong>)<br>
                        having its registered address at <strong class="text-uppercase">{{ $institute->institute_address ?? '—' }}</strong><br>
                        is hereby affiliated with <strong>Globe Allied Healthcare Skill Council</strong><br>
                        for the purpose of conducting academic programs as per the approved curriculum<br>
                        and standards set by the Council.<br>
                        This affiliation is valid from <strong>{{ date('d-m-Y', strtotime($institute->institute_date)) }}</strong>
                        @if($institute->institute_end_date)
                            to <strong>{{ date('d-m-Y', strtotime($institute->institute_end_date)) }}</strong>
                        @endif
                        .
                    </p>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 100px;">
                    <div>
                        <div class="fw-bold" style="color: #7A0202;">NOTE :</div>
                    </div>
                    <div>

                    </div>
                </div>
                <div class="font" style="font-family: serif; line-height: normal; width: 70%;">
                    <div>
                        <p style="color: #7A0202; margin: 0px;">1. This Affiliation Certificate is only valid if presented with the original supporting documents.
                        </p>
                        <p style="color: #7A0202; margin: 0px;">2. Employers and stakeholders are advised to verify the authenticity of this certificate through the Council's official verification portal or by scanning the QR code.
                        </p>
                        <p style="color: #7A0202; margin: 0px;">3. This certificate is subject to periodic review and renewal as per Council policies.
                        </p>
                    </div>

                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 150px 0px 120px; margin-top: 15px;">
                    <div>
                        <img src="https://quickchart.io/barcode?type=code39&text={{ $document->barcode_value ?? $institute->institute_code }}" alt="barcode" style="height: 40px; width: 100%;">
                    </div>
                    <div>
                        @if($sign && $sign->examination_controller)
                            <img src="{{ url('storage') . '/' . $sign->examination_controller }}" alt="signature" style="height: 30px; text-align: center; margin-right: 100px;">
                        @endif
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 140px; margin-top: 0px; align-items: center;">
                    <div>
                        <div class="fw-bold" style="color: #7A0202;">DATE : {{ date('d-m-Y') }}</div>
                    </div>
                    <div>
                        <div class="col fw-bold" style="color: #7A0202;">Director (Academic)<br>Globe Allied Healthcare Skill Council</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="no-print">
        <form>
            <button type="button" onclick="printDiv('printabledownloadArea')">🖨️ Print</button>
        </form>
        <button type="button" class="btn-download" onclick="downloadImage();">⬇️ Download</button>
    </div>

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
