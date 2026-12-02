<x-DefaultLayout>
    <section id="student-id-card">
        <div class="container align-item-center h-100 justify-content-center d-flex">
            <div class="card border-0 w-50">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center ps-2 pe-3">
                        <div>
                            <img class="website-logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="website logo">
                        </div>
                        <div>
                            <h5 class="card-title text-uppercase text-center main-font" style="font-size: 23px; font-weight: 800 !important;">Globe Allied</h5>
                            <p style="background-color: #FFDC83; font-size: 21px; font-weight: 700 !important;" class="card-text text-uppercase rounded-pill py-2 px-3 main-font">Healthcare Skill Council</p>
                        </div>
                    </div>
                    <div class="student-profile d-flex justify-content-center align-item-center">
                        <img class="rounded-circle student-photo" src="{{ url('storage/app/public'). '/' . ($StudentDetails->applicant_profile ?? $StudentDetails->online_applicant_profile) }}" alt="student-photo">
                    </div>
                    <div class="d-flex justify-content-start ps-5 align-items-center mt-5">
                        <div style="width: 35%;">
                            <ul class="ps-0">
                                <li class="text-capitalize main-font fw-bold mb-1 mt-5" style="font-size: 20px;">student name</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">enrollment number</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">d.o.b</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">blood group</li>
                                <li class="text-capitalize main-font font-500 mb-4" style="font-size: 16px;">address</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">course</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">issue date</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">valid upto</li>
                            </ul>
                        </div>
                        <div style="width: 5%;">
                            <ul class="ps-0">
                                <li class="text-capitalize main-font fw-bold mt-5" style="font-size: 20px;">:</li>
                                <li class="text-capitalize main-font font-500  font-500 mb-1">:</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">:</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">:</li>
                                <li class="text-capitalize main-font font-500 mb-4" style="font-size: 16px;">:</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">:</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">:</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">:</li>
                            </ul>
                        </div>
                        <div style="width: 60%;">
                            <ul class="ps-0">
                                <li class="text-capitalize main-font font-500 mb-1 fw-bold mt-5" style="font-size: 20px;">{{ ($StudentDetails->applicant_first_name && $StudentDetails->applicant_last_name)
                                ? $StudentDetails->applicant_first_name . ' ' . $StudentDetails->applicant_last_name
                                : $StudentDetails->online_applicant_name }}</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">{{ $StudentDetails->applicant_enrollment_no ?? $StudentDetails->online_applicant_enrollment_no }}</li>
                                @php
                                $dob = date('d-m-Y', strtotime($StudentDetails->applicant_dob ?? $StudentDetails->online_applicant_dob));
                                @endphp
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">{{ $dob }}</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">{{ $StudentDetails->applicant_blood_grp ?? $StudentDetails->online_applicant_bg }}</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px; height: 45px;">{{ $StudentDetails->applicant_village ?? $StudentDetails->online_applicant_village }}, {{ $StudentDetails->applicant_city ?? $StudentDetails->online_applicant_city }}, {{ $StudentDetails->applicant_district ?? $StudentDetails->online_applicant_district }}</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">{{ $StudentDetails->applicant_course ?? $StudentDetails->online_applicant_chcourse }}</li>
                                @php
                                $issue_date = date('d-m-Y', strtotime($StudentDetails->created_at));
                                @endphp
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">{{ $issue_date }}</li>
                                <li class="text-capitalize main-font font-500 mb-1" style="font-size: 16px;">56</li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex justify-content-evenly px-5 align-items-center mt-3">
                        @php
                        $studentName = strtoupper($StudentDetails->applicant_first_name . ' ' . $StudentDetails->applicant_last_name);
                        @endphp
                        <div class="me-2">
                            <img class="qr-code" src="https://quickchart.io/qr?text=NAME: {{ $studentName }}, ENROLLMENT NO: {{ $StudentDetails->applicant_enrollment_no ?? $StudentDetails->online_applicant_enrollment_no  }}, DOB: {{ $dob }}, ISSUE DATE: {{ $issue_date }}, VALID UPTO: DUE" alt="QR">
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <img class="stamp-img" src="{{ asset('assets/images/stamp.png') }}" alt="stamp-img">
                            </div>
                            <div class="ms-1">
                                <img class="sign-img" src="{{ asset('assets/images/sign-img.png') }}" alt="sign-img">
                                <p style="color:#780E4F">Director Sign...</p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-capitalize font-500 mb-1 fw-bold" style="margin-top: 90px;">
                        <div style="width: 30%;">
                            <p class="main-font">Head Office Address</p>
                        </div>
                        <div style="width: 5%;">
                            <p class="main-font">:</p>
                        </div>
@php
$useInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active) ? $adminInfo : null;
$idCardAddr = $useInfo && $useInfo->address ? $useInfo->address : org_contact('address', ('' . org_contact('address', 'Ground Floor Right Side Blk, 4 Debinibas Road, Dumdum') . ', Motijheel, Kolkata-700074'));
@endphp
                        <div style="width: 65%;">
                            <p class="main-font text-center">{{ $idCardAddr }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-id-card {
            height: 1100px;
        }

        #student-id-card .container .card {
            background-image: url("{{ asset('assets/images/id-card-bg.png') }}");
            background-repeat: no-repeat;
            height: 100%;
            border-radius: 0px;
        }

        #student-id-card .website-logo {
            height: 93px;
        }

        #student-id-card .student-profile .student-photo {
            height: 194px;
            width: 194px;
            margin-top: 100px;
        }

        #student-id-card .stamp-img {
            height: 100px;
            width: 100px;
        }

        #student-id-card .sign-img {
            height: 50px;
            width: 100px;
        }

        #student-id-card .qr-code {
            height: 120px;
            width: 120px;
        }
    </style>
    @endsection
</x-DefaultLayout>