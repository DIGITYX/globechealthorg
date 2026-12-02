<x-DefaultLayout>
    <section id="passout-migration">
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
                            <p class="main-font mb-0" style="font-size: 14px;">Migration No: <strong>{{ $passout->migration_no ?? 'N/A' }}</strong></p>
                        </div>
                    </div>
                    <div class="mt-3 text-center">
                        <p class="text-center mb-2 text-danger" style="font-size: 13px;font-weight:600; font-family: serif;">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</p>
                        <h5 class="text-center my-3 main-font fw-bold" style="font-size: 28px; font-family: serif; word-spacing: 5px;">MIGRATION CERTIFICATE</h5>
                    </div>
                    <div class="mt-4" style="font-size: 15px; font-family: serif; line-height: 2;">
                        <p class="main-font">
                            This is to certify that <strong>{{ ($studentsprofile->applicant_first_name ?? '') . ' ' . ($studentsprofile->applicant_last_name ?? '') }}</strong>,
                            son/daughter of <strong>{{ $studentsprofile->applicant_father_name ?? '' }}</strong>,
                            bearing Enrollment No. <strong>{{ $studentsprofile->applicant_enrollment_no ?? $studentsprofile->online_applicant_enrollment_no ?? '' }}</strong>
                            has successfully completed the course <strong>{{ $studentsprofile->applicant_course ?? '' }}</strong>
                            from <strong>{{ $studentsprofile->institute_name ?? org_name('Globe Allied Healthcare Skill Council') }}</strong>.
                        </p>
                        <p class="main-font">
                            The candidate has passed all the required examinations and has been declared as a <strong>PASSOUT STUDENT</strong>
                            on <strong>{{ $passout && $passout->passout_date ? date('F d, Y', strtotime($passout->passout_date)) : date('F d, Y') }}</strong>.
                        </p>
                        <p class="main-font">
                            This certificate is issued to enable the candidate to pursue further studies or employment elsewhere.
                        </p>
                        <p class="main-font">
                            The candidate's academic record is as follows:
                        </p>
                        <ul class="main-font">
                            @foreach($students->groupBy('syllabus_year') as $year => $yearMarks)
                            <li><strong>{{ $year }}:</strong> {{ $yearMarks->count() }} subjects completed</li>
                            @endforeach
                        </ul>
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
        #passout-migration .website-logo {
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
