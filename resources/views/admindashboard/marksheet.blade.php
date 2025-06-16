<x-DefaultLayout>
    <section id="student-marksheet">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body py-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="web-logo">
                        <div>
                            <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 18px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #F59B29; font-size: 18px; font-weight: 800 !important;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                        </div>
                        <p class="main-font" style="font-size: 15px;">Sr No. : {{ $student->serial_no }}</p>
                    </div>
                    <div class="d-flex mt-2 justify-content-between">
                        <div></div>
                        <div class="ps-5 ms-5">
                            <p class="text-center mb-2 text-danger" style="font-size: 13px;font-weight:600; font-family: serif;">An Autonomous Council Registered by Government of India</p>
                            <h5 class="text-center my-3 main-font" style="font-size: 30px; font-family: serif; word-spacing: 5px;">STATEMENT OF MARKS</h5>
                            <p class="text-center mt-2 main-font" style="font-weight: 700;">2024</p>
                        </div>
                        <div>
                            <img class="student-photo" src="{{ url('storage/app/public'). '/' . $studentsprofile->applicant_profile }}" alt="student-photo">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2" style="font-size: 14px; font-family: serif; font-weight: 600">
                        <div>
                            <p class="main-font text-capitalized">NAME : {{ $studentsprofile->applicant_first_name . ' ' . $studentsprofile->applicant_last_name }}</p>
                            <p class="main-font text-capitalized">FATHER'S/HUSBAND'S NAME : {{ $studentsprofile->applicant_father_name }}</p>
                            <p class="main-font text-capitalized">ENROLLMENT NO. : {{ $studentsprofile->applicant_enrollment_no }}</p>
                            <p class="main-font text-capitalized">COURSE NAME : {{ $studentsprofile->applicant_course }}</p>
                            <p class="main-font text-capitalized">INSTITUTE/COLLEGE NAME : {{ $studentsprofile->institute_name }}</p>
                        </div>
                        <div>
                            <p class="main-font text-capitalized">YEAR/SEMESTER : {{ $student->syllabus_year }}</p>
                            <p class="main-font text-capitalized">EXAM HELD : {{ \Carbon\Carbon::parse($student->exam_held_date)->format('F, Y') }}</p>
                            <p class="main-font text-capitalized">COURSE DURATION : {{ $course->choose_duration }}</p>
                        </div>
                    </div>
                    <table class="mt-2" style="border: 2px solid #7a0202;">
                        <tr>
                            <th rowspan="2" class="main-font p-1 border-right">SL NO.</th>
                            <th rowspan="2" class="main-font p-1 border-right">Subject Code</th>
                            <th rowspan="2" class="main-font p-1 px-4 border-right">SUBJECT(S)/PAPER(S)</th>
                            <th colspan="2" class="main-font p-1 border-right">Theory Assessment</th>
                            <th colspan="2" class="main-font p-1 border-right">Practical / Internal Assessment</th>
                            <th rowspan="2" class="main-font p-1 border-right">Grade</th>
                            <th rowspan="2" class="main-font p-1" style="font-size: 12px; text-align: center; border-bottom:2px solid #7a0202;">Grade Point</th>
                        </tr>
                        <tr>
                            <td class="main-font border-right">F.M</td>
                            <td class="main-font border-right">M.Q</td>
                            <td class="main-font border-right">F.M</td>
                            <td class="main-font border-right">M.Q</td>
                        </tr>
                        <tr>
                            <td class="main-font border-right">1</td>
                            <td class="main-font border-right">GDA-01</td>
                            <td class="main-font border-right">Introduction to Healthcare</td>
                            <td class="main-font border-right">70</td>
                            <td class="main-font border-right">45</td>
                            <td class="main-font border-right">30</td>
                            <td class="main-font border-right">15</td>
                            <td class="main-font border-right text-uppercase">B</td>
                            <td class="main-font border-right">7</td>
                        </tr>
                        <tr>
                            <td class="main-font border-right">2</td>
                            <td class="main-font border-right">GDA-01</td>
                            <td class="main-font border-right">Introduction to Healthcare</td>
                            <td class="main-font border-right">70</td>
                            <td class="main-font border-right">45</td>
                            <td class="main-font border-right">30</td>
                            <td class="main-font border-right">15</td>
                            <td class="main-font border-right text-uppercase">B</td>
                            <td class="main-font border-right">7</td>
                        </tr>
                        <tr>
                            <td class="main-font border-right">3</td>
                            <td class="main-font border-right">GDA-01</td>
                            <td class="main-font border-right">Introduction to Healthcare</td>
                            <td class="main-font border-right">70</td>
                            <td class="main-font border-right">45</td>
                            <td class="main-font border-right">30</td>
                            <td class="main-font border-right">15</td>
                            <td class="main-font border-right text-uppercase">B</td>
                            <td class="main-font border-right">7</td>
                        </tr>
                        <tr>
                            <td class="main-font border-right">4</td>
                            <td class="main-font border-right">GDA-01</td>
                            <td class="main-font border-right">Introduction to Healthcare</td>
                            <td class="main-font border-right">70</td>
                            <td class="main-font border-right">45</td>
                            <td class="main-font border-right">30</td>
                            <td class="main-font border-right">15</td>
                            <td class="main-font border-right text-uppercase">B</td>
                            <td class="main-font border-right">7</td>
                        </tr>
                        <tr>
                            <td class="main-font border-right">5</td>
                            <td class="main-font border-right">GDA-01</td>
                            <td class="main-font border-right">Introduction to Healthcare</td>
                            <td class="main-font border-right">70</td>
                            <td class="main-font border-right">45</td>
                            <td class="main-font border-right">30</td>
                            <td class="main-font border-right">15</td>
                            <td class="main-font border-right text-uppercase">B</td>
                            <td class="main-font border-right">7</td>
                        </tr>
                        <tr>
                            <td class="main-font border-right">6</td>
                            <td class="main-font border-right">GDA-01</td>
                            <td class="main-font border-right">Introduction to Healthcare</td>
                            <td class="main-font border-right">70</td>
                            <td class="main-font border-right">45</td>
                            <td class="main-font border-right">30</td>
                            <td class="main-font border-right">15</td>
                            <td class="main-font border-right text-uppercase">B</td>
                            <td class="main-font border-right">7</td>
                        </tr>
                        <tr>
                            <td class="main-font border-right">7</td>
                            <td class="main-font border-right">GDA-01</td>
                            <td class="main-font border-right">Introduction to Healthcare</td>
                            <td class="main-font border-right">70</td>
                            <td class="main-font border-right">45</td>
                            <td class="main-font border-right">30</td>
                            <td class="main-font border-right">15</td>
                            <td class="main-font border-right text-uppercase">B</td>
                            <td class="main-font border-right">7</td>
                        </tr>
                    </table>
                    <table class="mt-2" style="border: 2px solid #7a0202;">
                        <tr>
                            <th class="main-font p-2 border-right">Sem/Year</th>
                            <th class="main-font p-2 border-right">First Sem/Year</th>
                            <th class="main-font p-2 px-3 border-right">Second Sem/Year</th>
                            <th class="main-font p-2 border-right">Third Sem/Year</th>
                            <th class="main-font p-2 border-right">Fourth Sem/Year</th>
                            <th class="main-font p-2 border-right">Fifth Sem/Year</th>
                            <th class="main-font p-2 border-right">Sixth Sem/Year</th>
                            <th class="main-font p-2 border-right">Grand Total</th>
                            <th colspan="2" class="main-font p-2" style="font-size: 12px; text-align: center; border-bottom:2px solid #7a0202;">Result Overall</th>
                        </tr>
                        <tr>
                            <td class="main-font border-right">FULL MARKS</td>
                            <td class="main-font border-right">600</td>
                            <td class="main-font border-right"></td>
                            <td class="main-font border-right"></td>
                            <td class="main-font border-right"></td>
                            <td class="main-font border-right"></td>
                            <td class="main-font border-right"></td>
                            <td class="main-font border-right">M.Q</td>
                            <td class="main-font border-right" style="width: 50%;">GRADE</td>
                            <td class="main-font border-right" style="width: 50%;">C</td>
                        </tr>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">result declaired : 23-05-2025</p>
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">qualitiative value : good</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">prepaired by</p>
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">checked by</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">controller of examination</p>
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">bar code</p>
                        <div>
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">checked by</p>
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">qr code</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-marksheet {
            height: 1225px;
        }

        #student-marksheet .website-logo {
            height: 100px;
        }

        #student-marksheet .container .card {
            height: 297mm;
            width: 210mm;
            border: 0;
            border-radius: 0;
        }

        #student-marksheet .container .card .card-body {
            background-image: url(" {{ asset('assets/images/marksheet1.jpg') }}");
            background-repeat: no-repeat;
            background-size: contain;
        }

        #student-marksheet .student-photo {
            height: 115px;
            width: 115px;
            border: 2px solid #7a0202;
        }

        .border-right {
            border-right: 2px solid #7a0202;
            text-align: center;
            font-size: 12px;
            border-bottom: 2px solid #7a0202;
            font-weight: 600;
            padding: 1px 0px;
        }
    </style>
    @endsection
</x-DefaultLayout>