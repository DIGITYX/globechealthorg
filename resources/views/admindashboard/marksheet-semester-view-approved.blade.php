<x-DefaultLayout>
    <section id="admin-marksheet-view">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body py-1">
                    @php
                    $subjectcode = $student->course->academic_course_short_name ?? '';
                    $totalTheoryMarks = 0;
                    $totalPracticalMarks = 0;
                    $totalTheoryMax = 0;
                    $totalPracticalMax = 0;
                    $firstMark = $marks->first();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center">
                        <img class="website-logo" src="{{ asset('assets/images/logo.png') }}" alt="web-logo">
                        <div>
                            <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 18px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #F59B29; font-size: 18px; font-weight: 800 !important;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                        </div>
                        <p class="main-font" style="font-size: 15px;">Sr No. : {{ $document->serial_no }}</p>
                    </div>
                    <div class="d-flex mt-2 justify-content-between">
                        <div></div>
                        <div class="ms-5" style="padding-left: {{ !empty($dupDoc) ? '0' : '5.1rem' }};">
                            <p class="text-center mb-2 text-danger" style="font-size: 13px;font-weight:600; font-family: serif;">An Autonomous Council Registered by Government of India</p>
                            <h5 class="text-center my-3 main-font" style="font-size: 30px; font-family: serif; word-spacing: 5px;">STATEMENT OF MARKS</h5>
                            {{-- Old-student band style (centred maroon bar, square
                                 bottom corners) — the marksheet's own header column
                                 is centred, so no side margin seat is needed. --}}
                            @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null, 'dupNoteStyle' => 'border-radius:0 0 6px 6px;'])
                            @if($semSem && $semSem->exam_held_date)
                            <p class="text-center mt-2 main-font" style="font-weight: 700;">
                                {{ \Carbon\Carbon::createFromFormat('m/Y', $semSem->exam_held_date)->format('Y') - 1 }} - {{ \Carbon\Carbon::createFromFormat('m/Y', $semSem->exam_held_date)->format('Y') }}
                            </p>
                            @endif
                        </div>
                        <div>
                            <img class="student-photo" src="{{ asset('storage/' . $student->applicant_profile) }}" alt="student-photo">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2" style="font-size: 14px; font-family: serif; font-weight: 600">
                        <div>
                            <p class="main-font text-capitalized">NAME : {{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</p>
                            <p class="main-font text-capitalized">FATHER'S/HUSBAND'S NAME : {{ $student->applicant_father_name }}</p>
                            <p class="main-font text-capitalized">ENROLLMENT NO. : {{ $student->applicant_enrollment_no }}</p>
                            <p class="main-font text-capitalized">COURSE NAME : {{ $student->applicant_course }}</p>
                            <p class="main-font text-capitalized">INSTITUTE/COLLEGE NAME : {{ $student->institute_name }}</p>
                        </div>
                        <div>
                            <p class="main-font text-capitalized">YEAR/SEMESTER : {{ $syllabusYear }}</p>
                            <p class="main-font text-capitalized">EXAM HELD : {{ $semSem && $semSem->exam_held_date ? \Carbon\Carbon::createFromFormat('m/Y', $semSem->exam_held_date)->format('F, Y') : 'Pending' }}</p>
                            <p class="main-font text-capitalized">COURSE DURATION : {{ $student->course->choose_duration ?? '' }}</p>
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
                        @foreach($marks as $value)
                        @php
                        $totalTheoryMarks += $value->theory_marks;
                        $totalPracticalMarks += $value->practical_marks;
                        $totalTheoryMax += $value->theory_max_marks;
                        $totalPracticalMax += $value->practical_max_marks;
                        @endphp
                        <tr>
                            <td class="main-font border-right">{{ $loop->iteration }}</td>
                            <td class="main-font border-right text-uppercase">{{ $subjectcode }}</td>
                            <td class="main-font border-right text-capitalize">{{ $value->subject_name }}</td>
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
                    $grandTotalObtained = $totalTheoryMarks + $totalPracticalMarks;
                    $grandTotalMax = $totalTheoryMax + $totalPracticalMax;
                    $overallPct = $grandTotalMax > 0 ? round(($grandTotalObtained / $grandTotalMax) * 100) : 0;
                    $overallGrade = 'F';
                    if ($overallPct >= 90) $overallGrade = 'A+';
                    elseif ($overallPct >= 80) $overallGrade = 'A';
                    elseif ($overallPct >= 70) $overallGrade = 'B+';
                    elseif ($overallPct >= 60) $overallGrade = 'B';
                    elseif ($overallPct >= 50) $overallGrade = 'C';
                    @endphp
                    <table class="mt-2" style="border: 2px solid #7a0202;">
                        <tr>
                            <th class="main-font p-2 border-right">Sem/Year</th>
                            <th class="main-font p-2 border-right">{{ $syllabusYear }}</th>
                            <th class="main-font p-2 border-right">Grand Total</th>
                            <th colspan="2" class="main-font p-2" style="font-size: 12px; text-align: center; border-bottom:2px solid #7a0202;">Result Overall</th>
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
                            {{-- A DUPLICATE copy prints its own date of issue
                                 ($declaredIssueDate) — never the original
                                 semester's result-declared date. --}}
                            @php
                                $__declaredDate = !empty($dupDoc)
                                    ? ($declaredIssueDate ?: '—')
                                    : ($semSem && $semSem->date_of_issue
                                        ? \Carbon\Carbon::parse($semSem->date_of_issue)->format('d-m-Y')
                                        : 'Pending');
                            @endphp
                            result declared : {{ $__declaredDate }}
                        </p>
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">qualitiative value : </p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <center>
                            <img src="{{ asset('storage/' . ($sign->prepared_by ?? '')) }}" alt="prepared-by" style="height: 50px; max-width: 100%;">
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">prepaired by</p>
                        </center>
                        {{-- Accreditation marks, centred in the empty middle of the
                             signature row (directly above the barcode). --}}
                        @include('verification._accreditation-logos', ['accredSize' => 65, 'accredSize2W' => 65, 'accredSize2H' => 61])
                        <center>
                        <img src="{{ asset('storage/' . ($sign->checked_by ?? '')) }}" alt="prepared-by" style="height: 50px; max-width: 100%;">
                         <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">checked by</p>
                         </center>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <center>
                            <img src="{{ asset('storage/' . ($sign->examination_controller ?? '')) }}" alt="prepared-by" style="height: 50px; max-width: 100%;">
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">controller of examination</p>
                        </center>
                        <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">
                            <img src="data:image/png;base64,{{ $documentBarcode }}" style="height: 50px; width: 250px; mix-blend-mode: multiply;" alt="Document barcode">
                        </p>
                        <div>
                           
                            <p class="text-uppercase main-font font-500" style="font-size: 14.5px;">
                                <img src="data:image/png;base64,{{ $documentQr }}" alt="Verification QR" style="height: 100px; width: 100px; mix-blend-mode: multiply;">
                            </p>
                        </div>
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
                    <i class="bi bi-arrow-left me-1"></i> back to list
                </a>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #admin-marksheet-view { height: 1225px; }
        #admin-marksheet-view .website-logo { height: 100px; }
        #admin-marksheet-view .container .card { height: 297mm; width: 210mm; border: 0; border-radius: 0; }
        #admin-marksheet-view .container .card .card-body {
            background-image: url("{{ asset('assets/images/marksheet1.jpg') }}");
            background-repeat: no-repeat;
            background-size: contain;
        }
        #admin-marksheet-view .student-photo { height: 115px; width: 115px; border: 2px solid #7a0202; }
        /* Accreditation logos sit vertically centred in the signature row. */
        #admin-marksheet-view .accred { align-self: center; }
        .border-right {
            border-right: 2px solid #7a0202;
            text-align: center;
            font-size: 12px;
            border-bottom: 2px solid #7a0202;
            font-weight: 600;
            padding: 1px 0px;
        }

        /* ---- Print: isolate the marksheet card to ONE clean A4 page ---- */
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body { margin: 0 !important; padding: 0 !important; background: #fff !important;
                -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            /* `visibility:hidden` keeps the admin layout's height, which pushed a
               blank 2nd page. Clamp the printed document to exactly one A4. */
            html, body { width: 210mm !important; height: 297mm !important; min-height: 0 !important;
                overflow: hidden !important; }
            /* Hide the whole admin layout, then reveal only the marksheet. */
            body * { visibility: hidden !important; }
            #admin-marksheet-view, #admin-marksheet-view * { visibility: visible !important; }
            #admin-marksheet-view { position: absolute !important; left: 0; top: 0; width: 210mm; height: auto;
                margin: 0 !important; padding: 0 !important; }
            #admin-marksheet-view .container { width: 210mm !important; max-width: 210mm !important;
                margin: 0 !important; padding: 0 !important; }
            #admin-marksheet-view .container .card {
                width: 210mm; height: 297mm; margin: 0; border: 0; border-radius: 0;
                box-shadow: none; overflow: hidden; }
            #admin-marksheet-view .container .card .card-body {
                background-size: 100% 100%;
                -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            /* Thin, single table rules: 2px borders double up (border-collapse not
               set) and print heavy — collapse them and drop to 1px. */
            #admin-marksheet-view table { border-collapse: collapse !important; }
            #admin-marksheet-view table,
            #admin-marksheet-view th,
            #admin-marksheet-view td,
            #admin-marksheet-view .border-right { border-width: 1px !important; }
            /* Action buttons never print — and their row (mt-3) must not keep its
               16px margin, or the sheet becomes 1139px and spills a blank 2nd page. */
            #admin-marksheet-view .btn, #admin-marksheet-view button, #admin-marksheet-view a { display: none !important; }
            #admin-marksheet-view .container > :not(.card) { display: none !important; }
            #admin-marksheet-view, #admin-marksheet-view .container { height: 297mm !important; overflow: hidden !important; }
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
            var certificateName = "{{ $student->applicant_first_name . ' ' . $student->applicant_last_name . ' - ' . $syllabusYear }}";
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
