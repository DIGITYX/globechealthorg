<x-DefaultLayout>
    <section id="Student-certificate">
        <div class="container px-0" style="width: 297mm; height: 210mm;">
            <div class="card border-0 h-100 w-100">
                <div class="card-body  pt-5" style="padding-inline:165px;">
                    <div class="d-flex justify-content-between">
                        <div class="mt-5">
                            <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="web-logo">
                        </div>
                        <div class="mt-5">
                            <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 25px; font-weight: 800;">GLOBE ALLIED </h5>
                            <p style="background-color: #F59B29; font-size: 18px; font-weight: 800 !important;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                            <h1 class="main-font" style="color: #7A0203; font: size 20px; font-weight: 800;">CERTIFICATE </h1>
                            <p class="main-font text-center" style="color:#7A0203; font-size:15px;">OF COMPLETION </p>
                        </div>
                        <div class="mt-5">
                            <p style="color:#7A0203;">SL NO. SJTRK</p>
                            <img class="w-50 h-50" src="https://www.researchgate.net/publication/340398294/figure/fig3/AS:876175308103681@1585907880294/Sample-Figure-of-QR-Code-QR-code-works-in-a-simple-way-It-all-starts-of-by-feeding-in.ppm" alt="QR-code">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="main font fw-bold" style="color: #7A0203;">CERTIFICATE NO: 00508 </p>
                        <p class="main-font fw-bold" style="color: #7A0203;">ENROLLMENT NO: G241000646</p>
                    </div>
                    <div class="text-center">
                        <p>This is to certify that Mr./Ms. <span>MAYA KH</span></p>
                        <p>Son/Daughter of HAMSANANDAN K</p>
                        <p>has passed ADVANCE CERTIFICATE IN GENERAL DUTY ASSISTANT</p>
                        <p>in DEC,2024 Examination bearing Enrollment no. G241000646</p>
                        <p>He/She completed all requirements and criteria for the said certification</p>
                        <p>through examination.</p>
                        <p>His/Her conduct as per our official record is satisfactory.</p>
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