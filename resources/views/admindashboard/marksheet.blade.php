<x-DefaultLayout>
    <section id="student-marksheet">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body py-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <img class="website-logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="web-logo">
                        <div>
                            <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 18px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #F59B29; font-size: 18px; font-weight: 800 !important;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                        </div>
                        <p class="main-font" style="font-size: 15px;">Sr No. : {{ $student->serial_no }}</p>
                    </div>
                    <div class="d-flex mt-2 justify-content-between">
                        @php
                        $firstYear = $groupedByYear->first();
                        $firstYearExamDate = optional($firstYear->first())->exam_held_date;
                        $firstYearIssueDate = optional($firstYear->first())->date_of_issue;
                        $firstYearSemester = optional($firstYear->first())->syllabus_year;
                        $totalTheoryMarks = 0;
                        $totalPracticalMarks = 0;
                        $subjectcode = $course->academic_course_short_name ?? '';
                        @endphp
                        <div></div>
                        <div class="ps-5 ms-5">
                            <p class="text-center mb-2 text-danger" style="font-size: 13px;font-weight:600; font-family: serif;">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</p>
                            <h5 class="text-center my-3 main-font" style="font-size: 30px; font-family: serif; word-spacing: 5px;">STATEMENT OF MARKS</h5>
                            <p class="text-center mt-2 main-font" style="font-weight: 700;">{{ \Carbon\Carbon::parse($firstYearExamDate)->format('Y') - 1 }} - {{ \Carbon\Carbon::parse($firstYearExamDate)->format('Y') }}</p>
                        </div>
                        <div>
                            @php
                                $profilePath = $studentsprofile->applicant_profile ?? $studentsprofile->online_applicant_profile ?? '';
                                $profilePath = $profilePath ? asset('storage/' . $profilePath) : '';
                            @endphp
                            <img class="student-photo" src="{{ $profilePath }}" alt="student-photo" onerror="this.style.display='none'">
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
                            <p class="main-font text-capitalized">YEAR/SEMESTER : {{ $firstYearSemester }}</p>
                            <p class="main-font text-capitalized">EXAM HELD : {{ \Carbon\Carbon::parse($firstYearExamDate)->format('F, Y') }}</p>
                            <p class="main-font text-capitalized">COURSE DURATION : {{ $course->choose_duration ?? '' }}</p>
                        </div>
                    </div>
                    <table class="mt-2" style="border: 2px solid {{ brand('primary', '#7a0202') }};">
                        <tr>
                            <th rowspan="2" class="main-font p-1 border-right">SL NO.</th>
                            <th rowspan="2" class="main-font p-1 border-right">Subject Code</th>
                            <th rowspan="2" class="main-font p-1 px-4 border-right">SUBJECT(S)/PAPER(S)</th>
                            <th colspan="2" class="main-font p-1 border-right">Theory Assessment</th>
                            <th colspan="2" class="main-font p-1 border-right">Practical / Internal Assessment</th>
                            <th rowspan="2" class="main-font p-1 border-right">Grade</th>
                            <th rowspan="2" class="main-font p-1" style="font-size: 12px; text-align: center; border-bottom:2px solid {{ brand('primary', '#7a0202') }};">Grade Point</th>
                        </tr>
                        <tr>
                            <td class="main-font border-right">F.M</td>
                            <td class="main-font border-right">M.Q</td>
                            <td class="main-font border-right">F.M</td>
                            <td class="main-font border-right">M.Q</td>
                        </tr>
                        @foreach($firstYear as $value)
                        @php
                        $totalTheoryMarks += $value->theory_marks;
                        $totalPracticalMarks += $value->practical_marks;
                        $coursename = $value->course_name;
                        @endphp
                        <tr>
                            <td class="main-font border-right">{{ $loop->iteration }}</td>
                            <td class="main-font border-right text-uppercase">{{ $subjectcode }}</td>
                            <td class="main-font border-right text-capitalize">{{ $value->course_name }}</td>
                            <td class="main-font border-right">{{ $value->theory_max_marks }}</td>
                            <td class="main-font border-right">{{ $value->theory_marks }}</td>
                            <td class="main-font border-right">{{ $value->practical_max_marks }}</td>
                            <td class="main-font border-right">{{ $value->practical_marks }}</td>
                            <td class="main-font border-right text-uppercase">{{ $value->grade }}</td>
                            <td class="main-font border-right">{{ $value->grade_point }}</td>
                        </tr>
                        @endforeach
                    </table>
                    @php
                    $grandTotalMarks = $totalTheoryMarks + $totalPracticalMarks;
                    @endphp
                    <table class="mt-2" style="border: 2px solid {{ brand('primary', '#7a0202') }};">
                        <tr>
                            <th class="main-font p-2 border-right">Sem/Year</th>
                            <th class="main-font p-2 border-right">First Sem/Year</th>
                            <th class="main-font p-2 px-3 border-right">Second Sem/Year</th>
                            <th class="main-font p-2 border-right">Third Sem/Year</th>
                            <th class="main-font p-2 border-right">Fourth Sem/Year</th>
                            <th class="main-font p-2 border-right">Fifth Sem/Year</th>
                            <th class="main-font p-2 border-right">Sixth Sem/Year</th>
                            <th class="main-font p-2 border-right">Grand Total</th>
                            <th colspan="2" class="main-font p-2" style="font-size: 12px; text-align: center; border-bottom:2px solid {{ brand('primary', '#7a0202') }};">Result Overall</th>
                        </tr>
                        <tr>
                            <td class="main-font border-right">FULL MARKS</td>
                            <td class="main-font border-right">{{ $grandTotalMarks }}</td>
                            @php
                            session()->put('first_year_grand_total', $grandTotalMarks);
                            @endphp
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
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">result declaired : {{ \Carbon\Carbon::parse($firstYearIssueDate)->format('d-m-Y') }}</p>
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">qualitiative value : </p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <center>
                            <img src="{{ url('storage'). '/' . $sign->prepared_by }}" alt="prepared-by" style="height: 50px; max-width: 100%;">
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">prepaired by</p>
                        </center>
                        <img src="{{ url('storage'). '/' . $sign->checked_by }}" alt="prepared-by" style="height: 50px; max-width: 100%;">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <center>
                            <img src="{{ url('storage'). '/' . $sign->examination_controller }}" alt="prepared-by" style="height: 50px; max-width: 100%;">
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">controller of examination</p>
                        </center>
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">
                            <img src="https://quickchart.io/barcode?type=code39&text={{ $student->bar_code }}" style="height: 50px; width: 250px; mix-blend-mode: multiply;">
                        </p>
                        <div>
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">checked by</p>
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">
                                <img src="https://quickchart.io/qr?text=NAME: {{ $studentsprofile->applicant_first_name . ' ' . $studentsprofile->applicant_last_name }}, COURSE NAME: {{ $coursename }}" alt="{{ $studentsprofile->applicant_first_name . ' ' . $studentsprofile->applicant_last_name }}, ISSUEDATE: {{ $firstYearIssueDate }}" style="height: 100px; width: 100px; mix-blend-mode: multiply;">
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @php
            $secondYearData = $groupedByYear->skip(1)->first();
            @endphp
            <div class="d-flex justify-content-center align-items-center">
                <button class="btn text-capitalize btn-outline-primary me-2" onclick="downloadImage();">download marksheet</button>
                @if($secondYearData && $secondYearData->count())
                <a href="{{ route('marksheet-show-second', ['enrollmentno' => $student->enrollment_no]) }}" target="_blank" class="btn text-capitalize btn-outline-success shadow-none">next marksheet</a>
                @endif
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
            border: 2px solid {{ brand('primary', '#7a0202') }};
        }

        .border-right {
            border-right: 2px solid {{ brand('primary', '#7a0202') }};
            text-align: center;
            font-size: 12px;
            border-bottom: 2px solid {{ brand('primary', '#7a0202') }};
            font-weight: 600;
            padding: 1px 0px;
        }
    </style>
    @endsection
    @section('extrajscdns')
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    @endsection
    @section('extrajs')
    <script>
        function downloadImage() {
            var container = document.querySelector(".card");
            var certificateName = "{{ $studentsprofile->applicant_first_name . ' ' . $studentsprofile->applicant_last_name . ' - ' . $firstYearSemester }}";
            var a4Height = 1122;
            var a4Width = 793;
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
    @endsection
</x-DefaultLayout>
