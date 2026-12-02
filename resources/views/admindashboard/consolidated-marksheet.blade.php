<x-DefaultLayout>
    <section id="consolidated-marksheet">
        <div class="container w-75 h-100">
            <div class="card">
                <div class="card-body py-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <img class="website-logo" src="{{ brand_asset('assets/images/logo.png') }}" alt="web-logo">
                        <div>
                            <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 18px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #F59B29; font-size: 18px; font-weight: 800 !important;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                        </div>
                        <div class="text-end">
                            <p class="main-font mb-0" style="font-size: 14px;">Consolidated Marksheet No: <strong>{{ $passout->consolidated_marksheet_no ?? 'N/A' }}</strong></p>
                            <p class="main-font mb-0" style="font-size: 14px;">Sr No.: {{ $student->serial_no ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="d-flex mt-2 justify-content-between">
                        <div></div>
                        <div class="ps-5 ms-5">
                            <p class="text-center mb-2 text-danger" style="font-size: 13px;font-weight:600; font-family: serif;">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</p>
                            <h5 class="text-center my-3 main-font" style="font-size: 30px; font-family: serif; word-spacing: 5px;">CONSOLIDATED STATEMENT OF MARKS</h5>
                            <p class="text-center mt-2 main-font" style="font-weight: 700;">Complete Course Record</p>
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
                            <p class="main-font text-capitalized">NAME : {{ ($studentsprofile->applicant_first_name ?? '') . ' ' . ($studentsprofile->applicant_last_name ?? '') }}</p>
                            <p class="main-font text-capitalized">FATHER'S/HUSBAND'S NAME : {{ $studentsprofile->applicant_father_name ?? '' }}</p>
                            <p class="main-font text-capitalized">ENROLLMENT NO. : {{ $studentsprofile->applicant_enrollment_no ?? $studentsprofile->online_applicant_enrollment_no ?? '' }}</p>
                            <p class="main-font text-capitalized">COURSE NAME : {{ $studentsprofile->applicant_course ?? '' }}</p>
                            <p class="main-font text-capitalized">INSTITUTE/COLLEGE NAME : {{ $studentsprofile->institute_name ?? 'Online' }}</p>
                        </div>
                        <div>
                            <p class="main-font text-capitalized">COURSE DURATION : {{ $course->choose_duration ?? '' }}</p>
                            <p class="main-font text-capitalized">PASSOUT DATE : {{ $passout && $passout->passout_date ? date('F, Y', strtotime($passout->passout_date)) : '' }}</p>
                        </div>
                    </div>

                    {{-- All Years Combined --}}
                    @php
                        $grandTotalTheoryMax = 0;
                        $grandTotalPracticalMax = 0;
                        $grandTotalTheory = 0;
                        $grandTotalPractical = 0;
                        $grandTotalSubjects = 0;
                        $overallResult = 'PASS';
                    @endphp

                    @forelse($groupedByYear as $year => $yearMarks)
                    @php
                        $firstMark = $yearMarks->first();
                        $yearTotalTheoryMax = 0;
                        $yearTotalPracticalMax = 0;
                        $yearTotalTheory = 0;
                        $yearTotalPractical = 0;
                        $yearSubjects = 0;
                    @endphp

                    <div class="mt-4">
                        <h6 class="main-font fw-bold text-center" style="background-color: #F59B29; color: white; padding: 5px;">
                            {{ $year }} ({{ $firstMark->exam_held_date ?? '' }})
                        </h6>
                        <table class="mt-1" style="border: 2px solid {{ brand('primary', '#7a0202') }}; width: 100%;">
                            <tr>
                                <th rowspan="2" class="main-font p-1 border-right" style="border: 1px solid {{ brand('primary', '#7a0202') }};">SL NO.</th>
                                <th rowspan="2" class="main-font p-1 border-right" style="border: 1px solid {{ brand('primary', '#7a0202') }};">SUBJECT CODE</th>
                                <th rowspan="2" class="main-font p-1 border-right" style="border: 1px solid {{ brand('primary', '#7a0202') }};">SUBJECT NAME</th>
                                <th colspan="2" class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">MAXIMUM MARKS</th>
                                <th colspan="2" class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">MARKS OBTAINED</th>
                                <th rowspan="2" class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">TOTAL</th>
                                <th rowspan="2" class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">RESULT</th>
                                <th rowspan="2" class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">GRADE</th>
                                <th rowspan="2" class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">GRADE POINT</th>
                            </tr>
                            <tr>
                                <th class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">THEORY</th>
                                <th class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">PRACTICAL</th>
                                <th class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">THEORY</th>
                                <th class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">PRACTICAL</th>
                            </tr>
                            @foreach($yearMarks as $index => $mark)
                            @php
                                $yearTotalTheoryMax += $mark->theory_max_marks ?? 0;
                                $yearTotalPracticalMax += $mark->practical_max_marks ?? 0;
                                $yearTotalTheory += $mark->theory_marks ?? 0;
                                $yearTotalPractical += $mark->practical_marks ?? 0;
                                $yearSubjects++;
                                if (strtolower($mark->result ?? '') === 'fail') $overallResult = 'FAIL';
                            @endphp
                            <tr>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $index + 1 }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ ($course->academic_course_short_name ?? 'SUB') }}-{{ $index + 1 }}</td>
                                <td class="main-font p-1" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->subject_name }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->theory_max_marks }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->practical_max_marks }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->theory_marks }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->practical_marks }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->total_marks }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->result }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->grade }}</td>
                                <td class="main-font p-1 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $mark->grade_point }}</td>
                            </tr>
                            @endforeach
                            <tr style="background-color: #f9f0c9;">
                                <td colspan="3" class="main-font p-1 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $year }} TOTAL</td>
                                <td class="main-font p-1 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $yearTotalTheoryMax }}</td>
                                <td class="main-font p-1 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $yearTotalPracticalMax }}</td>
                                <td class="main-font p-1 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $yearTotalTheory }}</td>
                                <td class="main-font p-1 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $yearTotalPractical }}</td>
                                <td class="main-font p-1 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $yearTotalTheory + $yearTotalPractical }}</td>
                                <td colspan="3" class="main-font p-1 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $yearTotalTheory + $yearTotalPractical >= ($yearTotalTheoryMax + $yearTotalPracticalMax) * 0.4 ? 'PASS' : 'FAIL' }}</td>
                            </tr>
                        </table>
                    </div>

                    @php
                        $grandTotalTheoryMax += $yearTotalTheoryMax;
                        $grandTotalPracticalMax += $yearTotalPracticalMax;
                        $grandTotalTheory += $yearTotalTheory;
                        $grandTotalPractical += $yearTotalPractical;
                        $grandTotalSubjects += $yearSubjects;
                    @endphp
                    @empty
                    <div class="mt-4 text-center">
                        <p class="main-font fw-bold text-danger">No marks found for this student. Please complete marks entry first.</p>
                    </div>
                    @endforelse

                    {{-- Grand Total --}}
                    <div class="mt-4">
                        <table style="border: 2px solid {{ brand('primary', '#7a0202') }}; width: 100%;">
                            <tr style="background-color: {{ brand('primary', '#7a0202') }}; color: white;">
                                <td colspan="3" class="main-font p-2 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">GRAND TOTAL (All Years Combined)</td>
                                <td class="main-font p-2 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $grandTotalTheoryMax }}</td>
                                <td class="main-font p-2 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $grandTotalPracticalMax }}</td>
                                <td class="main-font p-2 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $grandTotalTheory }}</td>
                                <td class="main-font p-2 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $grandTotalPractical }}</td>
                                <td class="main-font p-2 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">{{ $grandTotalTheory + $grandTotalPractical }}</td>
                                <td colspan="3" class="main-font p-2 text-center fw-bold" style="border: 1px solid {{ brand('primary', '#7a0202') }};">
                                    OVERALL: {{ $overallResult }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="11" class="main-font p-2 text-center" style="border: 1px solid {{ brand('primary', '#7a0202') }};">
                                    <strong>Percentage:</strong> {{ $grandTotalTheoryMax + $grandTotalPracticalMax > 0 ? round((($grandTotalTheory + $grandTotalPractical) / ($grandTotalTheoryMax + $grandTotalPracticalMax)) * 100, 2) : 0 }}%
                                    | <strong>Total Subjects:</strong> {{ $grandTotalSubjects }}
                                    | <strong>Total Marks:</strong> {{ $grandTotalTheory + $grandTotalPractical }} / {{ $grandTotalTheoryMax + $grandTotalPracticalMax }}
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-center">
                            <p class="main-font mb-0" style="font-size: 12px;">Date of Issue: {{ $student->date_of_issue ?? date('d-m-Y') }}</p>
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
                        <p class="main-font" style="font-size: 11px; color: #666;">This is a computer-generated consolidated marksheet and does not require signature.</p>
                    </div>
                    <div class="mt-3 text-center no-print">
                        <button class="btn btn-outline-primary main-font fze" onclick="window.print()">Print / Download PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        #consolidated-marksheet .website-logo {
            height: 80px;
            width: 80px;
        }
        #consolidated-marksheet .student-photo {
            height: 120px;
            width: 100px;
            border: 2px solid {{ brand('primary', '#7a0202') }};
        }
        @media print {
            #consolidated-marksheet .container {
                width: 100% !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</x-DefaultLayout>
