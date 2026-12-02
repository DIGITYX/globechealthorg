<x-DefaultLayout>
    <section id="passout-transcript">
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
                            <p class="main-font mb-0" style="font-size: 14px;">Transcript No: <strong>{{ $passout->transcript_no ?? 'N/A' }}</strong></p>
                        </div>
                    </div>
                    <div class="mt-2 text-center">
                        <p class="text-center mb-2 text-danger" style="font-size: 13px;font-weight:600; font-family: serif;">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</p>
                        <h5 class="text-center my-3 main-font fw-bold" style="font-size: 28px; font-family: serif; word-spacing: 5px;">ACADEMIC TRANSCRIPT</h5>
                    </div>
                    <div class="d-flex justify-content-between mt-2" style="font-size: 14px; font-family: serif; font-weight: 600">
                        <div>
                            <p class="main-font text-capitalized">NAME : {{ ($studentsprofile->applicant_first_name ?? '') . ' ' . ($studentsprofile->applicant_last_name ?? '') }}</p>
                            <p class="main-font text-capitalized">FATHER'S NAME : {{ $studentsprofile->applicant_father_name ?? '' }}</p>
                            <p class="main-font text-capitalized">ENROLLMENT NO. : {{ $studentsprofile->applicant_enrollment_no ?? $studentsprofile->online_applicant_enrollment_no ?? '' }}</p>
                            <p class="main-font text-capitalized">COURSE : {{ $studentsprofile->applicant_course ?? '' }}</p>
                            <p class="main-font text-capitalized">INSTITUTE : {{ $studentsprofile->institute_name ?? 'Online' }}</p>
                        </div>
                        <div>
                            <p class="main-font text-capitalized">DURATION : {{ $course->choose_duration ?? '' }}</p>
                            <p class="main-font text-capitalized">PASSOUT DATE : {{ $passout && $passout->passout_date ? date('F, Y', strtotime($passout->passout_date)) : '' }}</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="main-font fw-bold text-center" style="background-color: {{ brand('primary', '#7a0202') }}; color: white; padding: 5px;">Complete Academic Record</h6>
                        
                        @php
                            $cgpaTotal = 0;
                            $cgpaCount = 0;
                        @endphp

                        @foreach($groupedByYear as $year => $yearMarks)
                        @php
                            $yearTotalMax = 0;
                            $yearTotalObtained = 0;
                            $yearGradePoints = 0;
                        @endphp
                        <div class="mt-3">
                            <h6 class="main-font fw-bold" style="background-color: #f9f0c9; padding: 5px;">{{ $year }}</h6>
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Max Marks</th>
                                        <th>Obtained</th>
                                        <th>Percentage</th>
                                        <th>Grade</th>
                                        <th>Grade Point</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($yearMarks as $mark)
                                    @php
                                        $subjectMax = ($mark->theory_max_marks ?? 0) + ($mark->practical_max_marks ?? 0);
                                        $subjectObtained = ($mark->theory_marks ?? 0) + ($mark->practical_marks ?? 0);
                                        $subjectPercentage = $subjectMax > 0 ? round(($subjectObtained / $subjectMax) * 100, 2) : 0;
                                        $yearTotalMax += $subjectMax;
                                        $yearTotalObtained += $subjectObtained;
                                        $yearGradePoints += floatval($mark->grade_point ?? 0);
                                    @endphp
                                    <tr>
                                        <td>{{ $mark->subject_name }}</td>
                                        <td class="text-center">{{ $subjectMax }}</td>
                                        <td class="text-center">{{ $subjectObtained }}</td>
                                        <td class="text-center">{{ $subjectPercentage }}%</td>
                                        <td class="text-center">{{ $mark->grade }}</td>
                                        <td class="text-center">{{ $mark->grade_point }}</td>
                                    </tr>
                                    @endforeach
                                    @php
                                        $yearPercentage = $yearTotalMax > 0 ? round(($yearTotalObtained / $yearTotalMax) * 100, 2) : 0;
                                        $yearGpa = $yearMarks->count() > 0 ? round($yearGradePoints / $yearMarks->count(), 2) : 0;
                                        $cgpaTotal += $yearGpa;
                                        $cgpaCount++;
                                    @endphp
                                    <tr style="background-color: #e8f5e9;">
                                        <td class="fw-bold">{{ $year }} Total</td>
                                        <td class="text-center fw-bold">{{ $yearTotalMax }}</td>
                                        <td class="text-center fw-bold">{{ $yearTotalObtained }}</td>
                                        <td class="text-center fw-bold">{{ $yearPercentage }}%</td>
                                        <td class="text-center fw-bold" colspan="2">GPA: {{ $yearGpa }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        @endforeach

                        @php
                            $finalCgpa = $cgpaCount > 0 ? round($cgpaTotal / $cgpaCount, 2) : 0;
                        @endphp

                        <div class="mt-4 p-3" style="background-color: {{ brand('primary', '#7a0202') }}; color: white;">
                            <h5 class="text-center main-font fw-bold">Cumulative Grade Point Average (CGPA): {{ $finalCgpa }}</h5>
                            <p class="text-center main-font mb-0">Overall Performance: {{ $finalCgpa >= 7 ? 'Excellent' : ($finalCgpa >= 5 ? 'Good' : 'Average') }}</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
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
                        <p class="main-font" style="font-size: 11px; color: #666;">This is a computer-generated transcript and does not require signature.</p>
                    </div>
                    <div class="mt-3 text-center no-print">
                        <button class="btn btn-outline-primary main-font fze" onclick="window.print()">Print / Download PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        #passout-transcript .website-logo {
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
