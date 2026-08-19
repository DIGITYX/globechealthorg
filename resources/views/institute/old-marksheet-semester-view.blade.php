<x-DefaultLayout>
    <section id="old-student-marksheet">
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body" style="padding: 40px;">
                    @php
                    $totalTheoryMarks = 0;
                    $totalPracticalMarks = 0;
                    $totalTheoryMax = 0;
                    $totalPracticalMax = 0;

                    // exam_held_date may be stored as "MM/YYYY" (06/2026) OR "YYYY-MM" (2026-07) — parse both
                    $examHeldDate = null;
                    if ($semSem && $semSem->exam_held_date) {
                        foreach (['m/Y', 'Y-m', 'm-Y', 'Y/m'] as $fmt) {
                            try {
                                $examHeldDate = \Carbon\Carbon::createFromFormat($fmt, $semSem->exam_held_date);
                                break;
                            } catch (\Throwable $e) {
                                $examHeldDate = null;
                            }
                        }
                        if (!$examHeldDate) {
                            try {
                                $examHeldDate = \Carbon\Carbon::parse($semSem->exam_held_date);
                            } catch (\Throwable $e) {
                                $examHeldDate = null;
                            }
                        }
                    }

                    $issueDate = null;
                    if ($semSem && $semSem->date_of_issue) {
                        try {
                            $issueDate = \Carbon\Carbon::parse($semSem->date_of_issue);
                        } catch (\Throwable $e) {
                            $issueDate = null;
                        }
                    }

                    // Course duration (months) — may be on the profile as old_months
                    $courseDuration = $studentsprofile->old_months ?? '';
                    @endphp

                    {{-- Logo Section --}}
                    <div style="text-align: center; margin-bottom: 20px;">
                        <div style="width: 100px; height: 100px; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center;">
                            @if(!empty($sign->old_logo))
                                <img src="{{ asset('storage/' . $sign->old_logo) }}" alt="Organization Logo" style="width: 100%; height: 100%; object-fit: contain;">
                            @else
                                <img src="{{ asset('assets/images/old-logo.webp') }}" alt="Organization Logo" style="width: 100%; height: 100%; object-fit: contain;">
                            @endif
                        </div>
                    </div>

                    {{-- Organization Name --}}
                    <div style="text-align: center; margin-bottom: 5px;">
                        <div style="color: #9a2d2d; font-size: 24px; font-weight: 900; text-transform: uppercase; line-height: 1.2;">Rural Allied Healthcare Skill Council of India</div>
                        <div style="color: #9a2d2d; font-size: 12.5px; margin-top: 3px; text-transform: uppercase; font-weight: bold;">(An Autonomous Institution, Recognized by the Government of India)</div>
                    </div>

                    {{-- Title Section --}}
                    <div style="text-align: center; margin: 25px 0;">
                        <h2 style="font-size: 32px; color: #9a2d2d; font-weight: normal;">ONLINE RESULT</h2>
                        @if($examHeldDate)
                        <p style="font-size: 20px; color: #9a2d2d; margin-top: 10px; font-weight: 500;">{{ $examHeldDate->format('Y') }}</p>
                        @endif
                    </div>

                    {{-- Student Information --}}
                    <div style="margin: 25px 0; line-height: 1.8;">
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">NAME : {{ $studentsprofile->old_name }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">FATHER/HUSBAND NAME : {{ $studentsprofile->old_fathername }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">ENROLLMENT NO : {{ $studentsprofile->enrollment_no }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">COURSE NAME : {{ $studentsprofile->old_course }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">INSTITUTE/COLLEGE NAME : {{ $studentsprofile->old_centre }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">YEAR/SEMESTER : {{ $syllabus_year }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">EXAM HELD : {{ $examHeldDate ? $examHeldDate->format('F, Y') : 'Pending' }}</p>
                        @if($courseDuration)
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">COURSE DURATION : {{ $courseDuration }}</p>
                        @endif
                    </div>

                    {{-- Results Table --}}
                    <div style="margin: 25px 0; overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">SL<br>NO.</th>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 10px 13px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Subject<br>Code</th>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">SUBJECT(S)/PAPER(S)</th>
                                    <th colspan="2" style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Theory<br>Assessment</th>
                                    <th colspan="2" style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Practical / Internal<br>Assessment</th>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Grade</th>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Grade<br>Point</th>
                                </tr>
                                <tr>
                                    <th style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">F.M.</th>
                                    <th style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">M.O.</th>
                                    <th style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">F.M.</th>
                                    <th style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">M.O.</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $value)
                                @php
                                $totalTheoryMarks += $value->theory_marks;
                                $totalPracticalMarks += $value->practical_marks;
                                $totalTheoryMax += $value->theory_max_marks;
                                $totalPracticalMax += $value->practical_max_marks;
                                @endphp
                                <tr>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $loop->iteration }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $subjectCodes[$value->subject_name] ?? '—' }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: left !important; padding-left: 12px !important; font-weight: bold; color: #9a2d2d;">{{ $value->subject_name }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $value->theory_max_marks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $value->theory_marks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $value->practical_max_marks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $value->practical_marks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d; text-transform: uppercase;">{{ $value->grade }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $value->grade_point }}</td>
                                </tr>
                                @endforeach
                                @php
                                $grandTotalObtained = $totalTheoryMarks + $totalPracticalMarks;
                                $grandTotalMax = $totalTheoryMax + $totalPracticalMax;
                                $overallPct = $grandTotalMax > 0 ? round(($grandTotalObtained / $grandTotalMax) * 100, 2) : 0;
                                $overallGrade = 'F';
                                if ($overallPct >= 90) $overallGrade = 'A+';
                                elseif ($overallPct >= 80) $overallGrade = 'A';
                                elseif ($overallPct >= 70) $overallGrade = 'B+';
                                elseif ($overallPct >= 60) $overallGrade = 'B';
                                elseif ($overallPct >= 50) $overallGrade = 'C';
                                @endphp
                                <tr style="font-weight: bold; background-color: #ffffff;">
                                    <td colspan="3" style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">GRAND TOTAL</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $totalTheoryMax }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $totalTheoryMarks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $totalPracticalMax }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $totalPracticalMarks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;"></td>
                                    <td style="border: 2px solid #9a2d2d; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;"></td>
                                </tr>
                                <tr style="font-weight: bold; background-color: #ffffff;">
                                    <td colspan="3" style="border: 2px solid #9a2d2d; border-right: none !important; border-left: 2px solid #9a2d2d !important; padding: 10px 8px; text-align: left !important; padding-left: 12px !important; font-weight: bold; color: #9a2d2d;">Result : Pass</td>
                                    <td colspan="3" style="border: 2px solid #9a2d2d; border-right: none !important; border-left: none !important; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">Percentage : {{ $overallPct }}</td>
                                    <td colspan="3" style="border: 2px solid #9a2d2d; border-right: 2px solid #9a2d2d !important; border-left: none !important; padding: 10px 8px; text-align: center; font-weight: bold; color: #9a2d2d;">Division : {{ $overallGrade }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Declaration Date --}}
                    <div style="margin: 25px 0; font-size: 16px; color: #9a2d2d;">
                        <p><strong>RESULT DECLARED : {{ $issueDate ? $issueDate->format('d-m-Y') : 'Pending' }}</strong></p>
                    </div>

                    {{-- Footer Note --}}
                    <div style="text-align: center; margin: 25px 0; font-style: italic; color: #9a2d2d; font-size: 14px; font-weight: 500;">
                        <p>This is a computer generated copy, doesn't require signature or stamp.</p>
                    </div>
                </div>
            </div>
            {{-- Action Buttons -- below the marksheet card --}}
            <div class="no-print d-flex justify-content-center align-items-center mt-3">
                <button class="btn text-capitalize btn-outline-primary me-2" onclick="downloadImage();">
                    <i class="bi bi-download me-1"></i> download marksheet
                </button>
                <button class="btn text-capitalize btn-outline-secondary me-2" onclick="printMarksheet();">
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
        /* A4 width; min-height (not fixed height) so the card GROWS with the
           content — otherwise a tall marksheet overflows the fixed 297mm box and
           the buttons below land on top of the overflowing content. */
        #old-student-marksheet .container .card {
            min-height: 297mm;
            width: 210mm;
            border: 0;
            border-radius: 0;
        }

        /* Compaction levels (applied by JS when the sheet is too tall for one A4
           page). Tightening the vertical whitespace lets the sheet fill the FULL
           A4 width — no side gaps — instead of being shrunk. */
        #old-student-marksheet .card.fit-compact .card-body { padding: 22px !important; }
        #old-student-marksheet .card.fit-compact .card-body > div { margin-top: 10px !important; margin-bottom: 10px !important; }
        #old-student-marksheet .card.fit-compact table th,
        #old-student-marksheet .card.fit-compact table td { padding-top: 5px !important; padding-bottom: 5px !important; }
        #old-student-marksheet .card.fit-compact-2 .card-body > div { margin-top: 6px !important; margin-bottom: 6px !important; }
        #old-student-marksheet .card.fit-compact-2 table th,
        #old-student-marksheet .card.fit-compact-2 table td { padding-top: 3px !important; padding-bottom: 3px !important; }

        /* Print → one clean A4 page: hide everything except the marksheet card
           (buttons/back and the rest of the dashboard chrome are hidden) and scale
           the card so the whole sheet — however many subjects — fits one page.
           The container is pinned to an exact A4 box with overflow:hidden so the
           scaled card can never spill onto a 2nd page. */
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body {
                margin: 0 !important; padding: 0 !important; background: #fff !important;
            }
            body * { visibility: hidden; }
            #old-student-marksheet, #old-student-marksheet * { visibility: visible; }
            .no-print { display: none !important; }
            #old-student-marksheet { margin: 0 !important; padding: 0 !important; }
            #old-student-marksheet .container {
                width: 210mm !important; max-width: 210mm !important; height: 297mm !important;
                margin: 0 !important; padding: 0 !important;
                overflow: hidden; position: relative;
            }
            #old-student-marksheet .container .card {
                width: 210mm; min-height: 0; margin: 0;
                transform: scale(var(--print-scale, 1));
                transform-origin: top left;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
    @endsection
    @section('extrajscdns')
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    @endsection
    @section('extrajs')
    <script>
        // Fit the whole marksheet onto ONE A4 page while filling the full width.
        // The card is already A4-wide (210mm); if the content is too tall we FIRST
        // tighten the vertical spacing (compaction levels) so it still fills the
        // width, and only as a last resort scale it down. No side gaps, no clipping.
        function fitCard() {
            var card = document.querySelector("#old-student-marksheet .card");
            if (!card) return;
            var PX = 96 / 25.4;
            var A4W = 210 * PX, A4H = 297 * PX;
            card.classList.remove("fit-compact", "fit-compact-2");
            var prevMH = card.style.minHeight, prevT = card.style.transform;
            card.style.transform = "none";
            card.style.minHeight = "0";      // measure true content height
            if (card.offsetHeight > A4H) card.classList.add("fit-compact");
            if (card.offsetHeight > A4H) card.classList.add("fit-compact-2");
            var w = card.offsetWidth, h = card.offsetHeight;
            card.style.transform = prevT;
            card.style.minHeight = prevMH;
            if (w > 0 && h > 0) {
                var scale = Math.min(A4W / w, A4H / h, 1);
                document.documentElement.style.setProperty("--print-scale", scale.toFixed(4));
            }
        }
        window.addEventListener("load", fitCard);
        window.addEventListener("beforeprint", fitCard);

        function printMarksheet() {
            fitCard();
            window.print();
        }

        function downloadImage() {
            // Capture the FULL card (min-height 0 so its box wraps all content) —
            // the old fixed 793x1122 crop clipped tall marksheets at the bottom.
            var container = document.querySelector("#old-student-marksheet .card");
            var certificateName = "{{ $studentsprofile->old_name . ' - ' . $syllabus_year }}";
            var prevMH = container.style.minHeight;
            container.style.minHeight = "0";
            html2canvas(container, {
                useCORS: true,
                scale: 3,
                windowWidth: document.documentElement.scrollWidth,
                windowHeight: document.documentElement.scrollHeight
            }).then(function(canvas) {
                container.style.minHeight = prevMH;
                var link = document.createElement("a");
                link.download = certificateName + ".jpg";
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            }).catch(function(error) {
                container.style.minHeight = prevMH;
                console.error("Error capturing the image: ", error);
            });
        }
    </script>
    @endsection
</x-DefaultLayout>
