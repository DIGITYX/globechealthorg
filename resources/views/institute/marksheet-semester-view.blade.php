<x-DefaultLayout>
    <section id="student-marksheet">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body py-1">
                    @php
                    $subjectcode = $course->academic_course_short_name ?? '';
                    $totalTheoryMarks = 0;
                    $totalPracticalMarks = 0;
                    $totalTheoryMax = 0;
                    $totalPracticalMax = 0;
                    $firstMark = $students->first();
                    @endphp
                    <div class="d-flex align-items-center">

                        <div class="mx-auto" style="text-align: center; padding-right: 54px; margin-top: 14px;">
                            <h5 class="card-title text-uppercase main-font mb-0" style="font-size: 18px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #F59B29; font-size: 18px; font-weight: 800 !important; display: inline-block;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                        </div>
                    </div>
                    <div class="d-flex mt-2 justify-content-between">
                        <div></div>
                        <div class="ps-5 ms-5">
                            <p class="text-center mb-2 text-danger" style="font-size: 13px;font-weight:600; font-family: serif;">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</p>
                            <h5 class="text-center my-3 main-font" style="font-size: 30px; font-family: serif; word-spacing: 5px;">STATEMENT OF MARKS</h5>
                            @if($semSem && $semSem->exam_held_date)
                            <p class="text-center mt-2 main-font" style="font-weight: 700;">
                                {{ \Carbon\Carbon::createFromFormat('m/Y', $semSem->exam_held_date)->format('Y') - 1 }} - {{ \Carbon\Carbon::createFromFormat('m/Y', $semSem->exam_held_date)->format('Y') }}
                            </p>
                            @endif
                        </div>
                        <div>
                            <img class="student-photo" src="{{ asset('storage/' . $studentsprofile->applicant_profile) }}" alt="student-photo">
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
                            <p class="main-font text-capitalized">YEAR/SEMESTER : {{ $syllabus_year }}</p>
                            <p class="main-font text-capitalized">EXAM HELD : {{ $semSem && $semSem->exam_held_date ? \Carbon\Carbon::createFromFormat('m/Y', $semSem->exam_held_date)->format('F, Y') : 'Pending' }}</p>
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
                        @foreach($students as $value)
                        @php
                        $tMaxVal = $value->theory_max_marks;
                        $pMaxVal = $value->practical_max_marks;
                        $tMarksVal = $value->theory_marks;
                        $pMarksVal = $value->practical_marks;
                        $tIsNA = is_null($tMaxVal) || $tMaxVal == 0 || preg_match('/^(n\.?\/?a\.?|xx|na\.?|n\/a)$/i', trim((string)$tMaxVal));
                        $pIsNA = is_null($pMaxVal) || $pMaxVal == 0 || preg_match('/^(n\.?\/?a\.?|xx|na\.?|n\/a)$/i', trim((string)$pMaxVal));
                        if (!$tIsNA) $totalTheoryMax += (float)$tMaxVal;
                        if (!$pIsNA) $totalPracticalMax += (float)$pMaxVal;
                        if (!$tIsNA) $totalTheoryMarks += (float)$tMarksVal;
                        if (!$pIsNA) $totalPracticalMarks += (float)$pMarksVal;
                        $coursename = $value->course_name;
                        @endphp
                        <tr>
                            <td class="main-font border-right">{{ $loop->iteration }}</td>
                            <td class="main-font border-right text-uppercase">{{ $subjectcode }}</td>
                            <td class="main-font border-right text-capitalize">{{ $value->subject_name }}</td>
                            <td class="main-font border-right">{{ $tIsNA ? 'N.A.' : $tMaxVal }}</td>
                            <td class="main-font border-right">{{ $tIsNA ? 'N.A.' : $tMarksVal }}</td>
                            <td class="main-font border-right">{{ $pIsNA ? 'N.A.' : $pMaxVal }}</td>
                            <td class="main-font border-right">{{ $pIsNA ? 'N.A.' : $pMarksVal }}</td>
                            <td class="main-font border-right text-uppercase">{{ $value->grade }}</td>
                            <td class="main-font border-right">{{ $value->grade_point }}</td>
                        </tr>
                        @endforeach
                    </table>
                    @php
                    $grandTotalObtained = $totalTheoryMarks + $totalPracticalMarks;
                    $grandTotalMax = $totalTheoryMax + $totalPracticalMax;
                    $overallPct = $grandTotalMax > 0 ? round(($grandTotalObtained / $grandTotalMax) * 100) : 0;
                    $overallGrade = 'F';
                    $qualitativeValue = 'Fail';
                    if ($overallPct >= 90) { $overallGrade = 'A+'; $qualitativeValue = 'Outstanding'; }
                    elseif ($overallPct >= 80) { $overallGrade = 'A'; $qualitativeValue = 'Excellent'; }
                    elseif ($overallPct >= 70) { $overallGrade = 'B+'; $qualitativeValue = 'Very Good'; }
                    elseif ($overallPct >= 60) { $overallGrade = 'B'; $qualitativeValue = 'Good'; }
                    elseif ($overallPct >= 50) { $overallGrade = 'C'; $qualitativeValue = 'Average'; }
                    @endphp
                    <table class="mt-2" style="border: 2px solid {{ brand('primary', '#7a0202') }};">
                        <tr>
                            <th class="main-font p-2 border-right">Sem/Year</th>
                            <th class="main-font p-2 border-right">{{ $syllabus_year }}</th>
                            <th class="main-font p-2 border-right">Grand Total</th>
                            <th colspan="2" class="main-font p-2" style="font-size: 12px; text-align: center; border-bottom:2px solid {{ brand('primary', '#7a0202') }};">Result Overall</th>
                        </tr>
                        <tr>
                            <td class="main-font border-right">FULL MARKS</td>
                            <td class="main-font border-right">{{ $grandTotalMax }}</td>
                            <td class="main-font border-right">{{ $grandTotalObtained }}</td>
                            <td class="main-font border-right" style="width: 50%;">{{ $overallGrade }}</td>
                            <td class="main-font border-right" style="width: 50%;">{{ $overallPct }}%</td>
                        </tr>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">
                            result declared : {{ $semSem && $semSem->date_of_issue ? \Carbon\Carbon::parse($semSem->date_of_issue)->format('d-m-Y') : 'Pending' }}
                        </p>
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">qualitiative value : {{ $qualitativeValue }}</p>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center align-items-center mt-3">
                <button class="btn text-capitalize btn-outline-primary me-2" onclick="downloadImage();">
                    <i class="bi bi-download me-1"></i> download marksheet
                </button>
                <button class="btn text-capitalize btn-outline-secondary me-2" onclick="window.print();">
                    <i class="bi bi-printer me-1"></i> print
                </button>
                <a href="{{ url()->previous() }}" class="btn text-capitalize btn-outline-dark">
                    <i class="bi bi-arrow-left me-1"></i> back
                </a>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #student-marksheet { height: 1225px; }
        #student-marksheet .website-logo { height: 100px; }
        #student-marksheet .container .card { height: 297mm; width: 210mm; border: 0; border-radius: 0; }
        #student-marksheet .student-photo { height: 115px; width: 115px; border: 2px solid {{ brand('primary', '#7a0202') }}; }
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
            var certificateName = "{{ $studentsprofile->applicant_first_name . ' ' . $studentsprofile->applicant_last_name . ' - ' . $syllabus_year }}";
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
