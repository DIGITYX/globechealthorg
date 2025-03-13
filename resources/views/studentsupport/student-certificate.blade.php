<x-DefaultLayout>
    <section id="Student-certificate">
        <div class="container px-0" style="width: 297mm; height: 210mm;">
            <div class="card border-0 h-100 w-100">
                <div class="card-body  pt-5" style="padding-right:165px; padding-left: 140px;">
                    <div class="d-flex justify-content-between">
                        <div class="mt-5" style="width: 25%;">
                            <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="web-logo">
                        </div>
                        <div class="mt-5" style="width: 50%;">
                            <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 25px; font-weight: 700;">GLOBE ALLIED </h5>
                            <center>
                                <p style="background-color: #F59B29; font-size: 18px; font-weight: 700 !important; width: 75%;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font text-center">HEALTHCARE SKILL COUNCIL</p>
                            </center>
                            <h1 class="main-font text-center" style="color: #7A0203; font-size: 60px; font-weight: 500; font-family: serif; margin-block: -10px;">CERTIFICATE</h1>
                            <p class="main-font text-center" style="color:#7A0203; font-size:18px; font-weight: 600; font-family:serif; margin-top: -15px;">OF COMPLETION</p>
                            <img style="height: 17%; width: 60%; margin-left: 75px;" src="{{ asset('assets/images/logo2.webp') }}" alt="logo2">
                            <style></style>
                        </div>
                        <div class="mt-5" style="width: 25%;">
                            <p class="fw-bold" style="color:#7A0203; margin-left: 85px; font-size: 15px; margin-bottom: 5px;">SL NO. SJTRK</p>
                            <img style="height: 100px; width: 100px; margin-left:90px;" src="https://img.freepik.com/free-photo/contactless-payment-qr-code-smartphone-screen_53876-98433.jpg?uid=R119104888&ga=GA1.1.1106605636.1719834042&semt=ais_authors_boost" alt="QR-code" />
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="main-font fw-bold">CERTIFICATE NO: 00508 </p>
                        <p class="main-font fw-bold">ENROLLMENT NO: G241000646</p>
                    </div>
                    <div class="text-center">
                        <p class="main-font font-500" style="font-family: serif; font-size:17px">This is to certify that Mr./Ms. <span class="fw-bold">MAYA KH</span><br>
                            Son/Daughter of <span class="fw-bold text-uppercase">HAMSANANDAN K</span><br>
                            has passed  <span class="fw-bold text-uppercase">ADVANCE CERTIFICATE IN GENERAL DUTY ASSISTANT</span><br>
                            <span class="fw-bold">in DEC,2024</span> Examination bearing Enrollment no. <span class="text-uppercase">G241000646</span><br>
                            He/She completed all requirements and criteria for the said certification <br>
                            through examination. <br>
                            His/Her conduct as per our official record is satisfactory.
                        </p>
                    </div>
                    <div>
                        <h3 class="main-font fw-bold" style="font-size: 15px;">Note:</h3>
                        <p class="main-font text-center ps-5 font-500" style="font-size: 14px; font-family: serif;">1.The Advanced Diploma/Diploma/Certificate is only valid, if presented with the statement of marks. <br>
                            2. Employers are requested/advised to obtain a verified photocopy of the Advanced Diploma, Diploma, or Certificate from the Council Head Office. Until the Council Head Office has verified the document, employers are requested/advised not to appoint or consider the individual for any position.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <img style="height: 50px; width: 160px;" src="https://img.freepik.com/free-psd/barcode-illustration-isolated_23-2150584090.jpg?t=st=1741862740~exp=1741866340~hmac=bb765dc2e954c2ef78226409f4fef93da93269b1217b83148ba64aadf7fb7d1f&w=1060" alt="bar-code">
                            <p class="main-font fw-bold">DATE : 28-02-2025</p>
                        </div>
                        <div>
                            <div class="content-center">
                                <img style="width: 60px; height: 32px;" src="{{ asset('assets/images/sign-img.png') }}" alt="web-logo" alt="">
                            </div>
                            <p class="main-font text-center" style="font-weight: 600;">Director (Academic) <br>
                                Globe Allied Healthcare Skill Council
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #Student-certificate .container .card .card-body {
            background-image: url("{{ asset('assets/images/certificate.jpg') }}");
            background-repeat: no-repeat;
            background-size: contain;
        }

        #Student-certificate .website-logo {
            width: 100px;
            height: 100px;
        }
    </style>
    @endsection
</x-DefaultLayout>