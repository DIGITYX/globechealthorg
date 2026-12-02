<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="{{ brand_asset('assets/images/logo.png') }}" type="image/x-icon">
    <title>Student Certificate - {{ $student->applicant_first_name }} {{ $student->applicant_last_name }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style type="text/css">
        @media print {
            @page {
                size: A4 landscape;
                margin-left: 0px;
                margin-right: 0px;
                margin-top: 0px;
                margin-bottom: 0px;
                margin: 0;
                -webkit-print-color-adjust: exact;
            }

            .bg {
                visibility: visible;
                height: 100%;
                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .font {
                font-family: "Montserrat", sans-serif;
                font-optical-sizing: auto;
                font-style: normal;
            }
        }

        /* Accreditation strip on this landscape certificate: tighter spacing so the
           three marks fit the gap left of the Director block. */
        .cert-accred .accred { padding: 0; }
        .cert-accred .accred-logos { gap: 6px; }
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js">
    </script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

    <script>
        function downloadImage() {
            var container = document.querySelector("#printabledownloadArea");
            var studentName = "{{ $student->applicant_first_name }} {{ $student->applicant_last_name }}";
            var a4Height = 793;
            var a4Width = 1122;
            html2canvas(container, {
                useCORS: true,
                width: a4Width,
                height: a4Height,
                x: 0,
                y: 0,
                scale: 3
            }).then(function(canvas) {
                var link = document.createElement("a");
                link.download = studentName + ".jpg";
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            }).catch(function(error) {
                console.error("Error capturing the image: ", error);
            });
        }
    </script>

</head>

<body>

    <div style="height: 800px;">
        <div style="background-position: center;max-width: 297mm;min-width:297mm; border-collapse:collapse;margin: 0px auto;font-weight:400;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg" id="printabledownloadArea">
            <div style="background-image: url('/assets/images/certificate.jpg'); background-position: center;background-size: 100% 100%;max-height:790px;min-height: 790px;max-width: 297mm;min-width:297mm; border-collapse:collapse;margin: 0px auto;font-weight:400; padding: 45px;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center" class="bg">
                <div style="display: flex; justify-content: space-between;">

                </div>
                <div style="display: flex;justify-content: space-between; align-items: center; padding: 0px 90px; margin-top: 40px;">
                    <div>
                        <img src="{{ brand_asset('assets/images/logo.png') }}" alt="logo" class="" style="max-height: 100px;">
                    </div>
                    <div style="margin-left: 40px; margin-top: -35px;">
                        <h1 class="font fs-3 fw-bold" style="margin-bottom: 0px; color: {{ brand('primary', '#7A0202') }};">GLOBE ALLIED</h1>
                        <div>
                            <h1 class="font fs-3 fw-bold" style="background-color: #f59b29; color: {{ brand('primary', '#7A0202') }}; padding: 5px 15px; border-radius: 25px;">HEALTHCARE SKILL
                                COUNCIL</h1>
                        </div>
                    </div>
                    <div style="margin-right: 15px;">
                        <p class="col fw-bold mb-1" style="margin-top: 20px; color: {{ brand('primary', '#7A0202') }};  font-family: serif;">SL NO. {{ $document->serial_no ?? '' }}</p>

                        {{-- Verification QR: the same rule as the marksheet — it encodes
                             the PUBLIC verify link for the issued certificate document, so
                             scanning opens the record on the site (not raw data text).
                             Falls back to the plain-data code only when no issued
                             document token exists. --}}
                        @if (!empty($documentQr))
                            <img src="data:image/png;base64,{{ $documentQr }}"
                                 alt="qr code" style="height: 100px; margin-left: 20px; margin-right: 10px; mix-blend-mode: multiply;">
                        @elseif (!empty($document->qr_token))
                            <img src="https://quickchart.io/qr?text={{ urlencode(route('document-verify', $document->qr_token)) }}"
                                 alt="qr code" style="height: 100px; margin-left: 20px; margin-right: 10px; mix-blend-mode: multiply;">
                        @else
                            <img src="https://quickchart.io/qr?text={{ urlencode('NAME: ' . $student->applicant_first_name . ' ' . $student->applicant_last_name . ', ENROLLMENT NO: ' . $student->applicant_enrollment_no . ', COURSE NAME: ' . $student->applicant_course) }}"
                                 alt="qr code" style="height: 100px; margin-left: 20px; margin-right: 10px; mix-blend-mode: multiply;">
                        @endif

                    </div>
                </div>
                <div>
                    <h2 style="color: {{ brand('primary', '#7A0202') }}; font-size: 55px; margin-top: -61px; font-family: serif; margin-bottom: 0px;">CERTIFICATE</h2>
                    <h1 style="color: {{ brand('primary', '#7A0202') }}; font-size: 25px; margin-top: -10px; margin-bottom: -1px; font-family: serif;">OF COMPLETION</h1>

                    <img src="{{ brand_asset('assets/images/logo2.webp') }}" alt="name" style="max-height: 30px;">
                </div>
                @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
                <div style="display: flex; justify-content: space-between; padding: 0px 100px;">
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">CERTIFICATE NO : {{ $certificateNo ?? $document->serial_no ?? '' }}</div>
                    </div>
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">ENROLLMENT NO : {{ $student->applicant_enrollment_no }}</div>
                    </div>
                </div>
                {{-- Course / examination summary printed under the institute line:
                     duration and training hours come from the course master, the
                     exam date from the student's marksheet, the result from the
                     submitted marksheet rows (PASS when every row passes). --}}
                @php
                    $courseMaster    = \App\Models\CreateCourse::where('academic_course_name', $student->applicant_course)->first();
                    $courseDuration  = $student->applicant_course_duration ?: ($courseMaster->choose_duration ?? '');
                    $trainingHours   = $courseMaster->course_hours ?? '';
                    $msRows          = \Illuminate\Support\Facades\DB::table('marksheet_submits')
                        ->where('enrollment_no', $student->applicant_enrollment_no)
                        ->get(['main_examheld', 'exam_held_date', 'result', 'theory_max_marks', 'theory_marks', 'practical_max_marks', 'practical_marks']);
                    // Examination Held prints the exam-held MONTH + YEAR (e.g. Nov, 2026),
                    // taken from the marksheet's main exam-held month, then its exam date,
                    // then the semester row.
                    $rawExamHeld     = $msRows->pluck('main_examheld')->filter()->map(fn ($d) => (string) $d)->sort()->last()
                        ?: $msRows->pluck('exam_held_date')->filter()->map(fn ($d) => (string) $d)->sort()->last()
                        ?: ($dates->main_examheld ?? $dates->exam_held_date ?? null);
                    $examDate        = $rawExamHeld ? \Illuminate\Support\Carbon::parse($rawExamHeld)->format('M Y') : '';
                    $resultValues    = $msRows->pluck('result')->filter()->map(fn ($r) => strtoupper((string) $r))->unique();
                    $resultText      = $resultValues->count() === 1 ? $resultValues->first() : ($resultValues->count() > 1 ? 'PASS' : '');
                    // Result prints as PASS / GRADE (e.g. PASS / A). The grade is the same
                    // overall grade the student's marksheet shows: percentage of the summed
                    // theory + practical marks, mapped 90/80/70/60/50 -> A+/A/B+/B/C, else F.
                    $totalFullMarks     = $msRows->sum(fn ($r) => (int) ($r->theory_max_marks ?? 0) + (int) ($r->practical_max_marks ?? 0));
                    $totalObtainedMarks = $msRows->sum(fn ($r) => (int) ($r->theory_marks ?? 0) + (int) ($r->practical_marks ?? 0));
                    $gradeText       = '';
                    if ($totalFullMarks > 0 && $totalObtainedMarks > 0) {
                        $percentage  = round(($totalObtainedMarks / $totalFullMarks) * 100, 2);
                        $gradeText   = $percentage >= 90 ? 'A+' : ($percentage >= 80 ? 'A' : ($percentage >= 70 ? 'B+' : ($percentage >= 60 ? 'B' : ($percentage >= 50 ? 'C' : 'F'))));
                    }
                    $resultDisplay   = $resultText . ($gradeText ? ($resultText ? ' / ' : '') . $gradeText : '');
                @endphp
                <div class="pt-2 fs-5" style="line-height: normal; font-family: serif; font-size: 1rem !important;">
                    <p class="mb-0" style="color: {{ brand('primary', '#7A0202') }};">This is to certify that Mr./ Ms. <strong class="text-uppercase">{{ $student->applicant_first_name }} {{ $student->applicant_last_name }}</strong><br>Son/Daughter of <strong class="text-uppercase">{{ $student->applicant_father_name }}</strong><br>has successfully completed <strong class="text-uppercase">{{ $student->applicant_course }}</strong><br>from <strong class="text-uppercase">{{ $student->institute_name }}</strong>
                    </p>
                    <br>
                    <div style="width: 65%; background-color: #ffe7c4; margin-top: -14px; border: 1px solid #edae53; border-radius: 10px; padding: 4px 15px; display: grid; grid-template-columns: 1fr 1fr; row-gap: 1px; column-gap: 20px; color: {{ brand('primary', '#7A0202') }}; font-size: 14px; line-height: 1.5;">
                        <div>Course Duration : <strong class="text-uppercase">{{ $courseDuration ?: '—' }}</strong></div>
                        <div>Total Training Hours : <strong>{{ $trainingHours ?: '—' }}</strong></div>
                        <div>Examination Held : <strong>{{ $examDate ?: '—' }}</strong></div>
                        <div>Result : <strong class="text-uppercase">{{ $resultDisplay ?: '—' }}</strong></div>
                    </div>
                    <p class="mb-0" style="color: {{ brand('primary', '#7A0202') }};">He/She completed all requirements and criteria for
                        the said certification <br>through examination. <br>His/Her conduct as per our official record is
                        satisfactory.
                    </p>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 100px;">
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">NOTE :</div>
                    </div>
                    <div>

                    </div>
                </div>
                <div class="font" style=" font-family: serif; line-height: normal; width: 70%;font-size: 0.8rem;">
                    <div>
                        <p style="color: {{ brand('primary', '#7A0202') }}; margin: 0px;">1. The Advanced Diploma/Diploma/Certificate is only valid, if presented with the statement of marks.
                        </p>
                        <p style="color: {{ brand('primary', '#7A0202') }}; margin: 0px;">2. Employers are requested/advised to obtain a verified photocopy of the Advanced Diploma, Diploma, or Certificate from the Council Head Office. Until the Council Head Office has verified the document, employers are requested/advised not to appoint or consider the individual for any position.
                        </p>
                    </div>

                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 150px 0px 80px; margin-top: 15px; position: relative;">
                    <div>
                        <img src="https://quickchart.io/barcode?type=code39&text={{ $document->barcode_value ?? $student->applicant_enrollment_no }}" alt="barcode" style="height: 40px; width: 100%;">
                    </div>
                    {{-- Accreditation marks: absolutely placed in the empty gap between the
                         barcode (ends x≈460) and the Director block (starts x≈663), so
                         neither bottom row moves. --}}
                    <div class="cert-accred" style="position: absolute; left: 413px; top: 4px; width: 180px;">
                        @include('verification._accreditation-logos', ['accredSize' => 56, 'accredSize2W' => 56, 'accredSize2H' => 52])
                    </div>
                    <div>
                        @if($sign && $sign->examination_controller)
                            <img src="{{ url('storage') . '/' . $sign->examination_controller }}" alt="signature" style="height: 30px; text-align: center; margin-right: 100px;">
                        @endif
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0px 140px;  margin-top: {{ !empty($dupDoc) ? '-15px' : '0px' }}; align-items: center;">
                    <div>
                        <div class="fw-bold" style="color: {{ brand('primary', '#7A0202') }};">DATE : {{ $dates->date_of_issue ?? $dates->approved_at ? date('d-m-Y', strtotime($dates->approved_at)) : date('d-m-Y') }}</div>
                    </div>
                    <div>
                        <div class="col fw-bold" style="color: {{ brand('primary', '#7A0202') }};">Director (Academic)<br>{{ org_name('Globe Allied Healthcare Skill Council') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <center style="display: flex; justify-content: center;">
        <form>
            <button onclick="printDiv('printabledownloadArea')">Print </button>
        </form>
        <button id="download" onclick="downloadImage();">Download </button>
    </center>
    <script type="text/javascript">
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>

</body>

</html>
