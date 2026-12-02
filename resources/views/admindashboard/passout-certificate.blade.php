<x-DefaultLayout>
    <section id="passout-certificate">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body py-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <img class="website-logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="web-logo">
                        <div>
                            <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 18px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #F59B29; font-size: 18px; font-weight: 800 !important;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                        </div>
                        <div class="text-end">
                            <p class="main-font mb-0" style="font-size: 14px;">Certificate No: <strong>{{ $passout->certificate_no ?? 'N/A' }}</strong></p>
                        </div>
                    </div>
                    <div class="mt-2 text-center">
                        <p class="text-center mb-2 text-danger" style="font-size: 13px;font-weight:600; font-family: serif;">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</p>
                        <h5 class="text-center my-3 main-font fw-bold" style="font-size: 28px; font-family: serif; word-spacing: 5px;">COURSE COMPLETION CERTIFICATE</h5>
                    </div>
                    <div class="mt-4 text-center">
                        <p class="main-font" style="font-size: 18px; font-family: serif;">This is to certify that</p>
                        <h3 class="main-font fw-bold my-3" style="font-size: 24px; color: {{ brand('primary', '#7a0202') }};">{{ ($studentData->applicant_first_name ?? '') . ' ' . ($studentData->applicant_last_name ?? '') }}</h3>
                        <p class="main-font" style="font-size: 16px; font-family: serif;">Son/Daughter of <strong>{{ $studentData->applicant_father_name ?? '' }}</strong></p>
                        <p class="main-font" style="font-size: 16px; font-family: serif;">has successfully completed the course</p>
                        <h4 class="main-font fw-bold my-3" style="font-size: 20px; color: {{ brand('primary', '#7a0202') }};">{{ $studentData->applicant_course ?? '' }}</h4>
                        <p class="main-font" style="font-size: 16px; font-family: serif;">from <strong>{{ $studentData->institute_name ?? org_name('Globe Allied Healthcare Skill Council') }}</strong></p>
                        <p class="main-font" style="font-size: 16px; font-family: serif;">and has been declared as a <strong>PASSOUT STUDENT</strong></p>
                        <p class="main-font" style="font-size: 16px; font-family: serif;">on <strong>{{ $passout && $passout->passout_date ? date('F d, Y', strtotime($passout->passout_date)) : date('F d, Y') }}</strong></p>
                    </div>
                    <div class="mt-4" style="border: 2px solid {{ brand('primary', '#7a0202') }}; padding: 15px;">
                        <h6 class="main-font fw-bold text-center mb-3">Course Details</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="main-font" style="font-size: 14px;"><strong>Enrollment No:</strong> {{ $studentData->applicant_enrollment_no ?? $studentData->online_applicant_enrollment_no ?? '' }}</p>
                                <p class="main-font" style="font-size: 14px;"><strong>Course Duration:</strong> {{ $duration->choose_duration ?? '' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="main-font" style="font-size: 14px;"><strong>Passout Date:</strong> {{ $passout && $passout->passout_date ? date('d-m-Y', strtotime($passout->passout_date)) : date('d-m-Y') }}</p>
                                <p class="main-font" style="font-size: 14px;"><strong>Status:</strong> PASSOUT</p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <div class="text-center">
                            <p class="main-font mb-0" style="font-size: 12px;">Date of Issue: {{ date('d-m-Y') }}</p>
                        </div>
                        <div class="text-center">
                            @if($sign && $sign->controller_sign)
                            <img src="{{ asset('storage/' . $sign->controller_sign) }}" alt="sign" style="height: 50px; width: auto;" onerror="this.style.display='none'">
                            @endif
                            <p class="main-font mb-0" style="font-size: 12px; border-top: 1px solid;">Controller of Examination</p>
                        </div>
                        <div class="text-center">
                            @if($sign && $sign->director_sign)
                            <img src="{{ asset('storage/' . $sign->director_sign) }}" alt="sign" style="height: 50px; width: auto;" onerror="this.style.display='none'">
                            @endif
                            <p class="main-font mb-0" style="font-size: 12px; border-top: 1px solid;">Director</p>
                        </div>
                    </div>
                    <div class="mt-3 text-center">
                        <p class="main-font" style="font-size: 11px; color: #666;">This is a computer-generated certificate and does not require signature.</p>
                    </div>
                    <div class="mt-3 text-center no-print">
                        <button class="btn btn-outline-primary main-font fze" onclick="window.print()">Print / Download PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        #passout-certificate .website-logo {
            height: 80px;
            width: 80px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</x-DefaultLayout>
