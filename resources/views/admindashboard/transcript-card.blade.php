<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transcript - {{ $student->applicant_first_name ?? $student->online_applicant_name }} {{ $student->applicant_last_name ?? '' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    <style>
        @media print {
            @page { size: A4 portrait; margin: 0; }
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
        body { font-family: 'Montserrat', sans-serif; background: #f5f5f5; }
        .card-wrapper { max-width: 750px; margin: 30px auto; background: #fff; border: 2px solid {{ brand('primary', '#7a0202') }}; padding: 40px; }
        .header-logo { height: 80px; }
        .title-bar { background-color: {{ brand('primary', '#7a0202') }}; color: #fff; padding: 8px 20px; text-align: center; font-size: 22px; font-weight: 800; letter-spacing: 2px; margin: 15px 0; }
        .sub-title { text-align: center; font-size: 13px; color: {{ brand('primary', '#7a0202') }}; font-weight: 600; margin-bottom: 20px; text-transform: uppercase; }
        .info-table td { padding: 5px 10px; font-size: 13px; }
        .info-table td:first-child { font-weight: 700; width: 38%; color: {{ brand('primary', '#7a0202') }}; }
        .info-table td:nth-child(2) { width: 5%; }
        .marks-table th { background-color: {{ brand('primary', '#7a0202') }}; color: #fff; font-size: 12px; text-align: center; padding: 6px; }
        .marks-table td { font-size: 12px; text-align: center; padding: 5px; }
        .sign-section { display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px; border-top: 1px dashed {{ brand('primary', '#7a0202') }}; }
        .sign-box { text-align: center; }
        .sign-box img { height: 40px; display: block; margin: 0 auto 5px; }
        .sign-label { font-size: 11px; font-weight: 700; color: {{ brand('primary', '#7a0202') }}; text-transform: uppercase; }
        .footer-bar { background-color: {{ brand('primary', '#7a0202') }}; color: #fff; text-align: center; padding: 6px; font-size: 11px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="card-wrapper" id="printableArea">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <img src="{{ brand_asset('assets/images/logo.png') }}" alt="logo" class="header-logo">
            <div class="text-end">
                <div style="color:{{ brand('primary', '#7a0202') }}; font-weight:800; font-size:18px;">GLOBE ALLIED</div>
                <div style="background:#f59b29; color:{{ brand('primary', '#7a0202') }}; font-weight:800; font-size:13px; padding:3px 12px; border-radius:20px;">HEALTHCARE SKILL COUNCIL</div>
            </div>
        </div>

        <div class="title-bar">TRANSCRIPT OF MARKS</div>
        <div class="sub-title">Official Academic Record</div>

        <table class="info-table w-100 mb-3">
            <tr><td>Name</td><td>:</td><td>{{ strtoupper(($student->applicant_first_name ?? $student->online_applicant_name) . ' ' . ($student->applicant_last_name ?? '')) }}</td></tr>
            <tr><td>Father's Name</td><td>:</td><td>{{ strtoupper($student->applicant_father_name ?? $student->online_applicant_father_name ?? '') }}</td></tr>
            <tr><td>Enrollment No.</td><td>:</td><td>{{ $student->applicant_enrollment_no ?? $student->online_applicant_enrollment_no }}</td></tr>
            <tr><td>Course</td><td>:</td><td>{{ strtoupper($student->applicant_course ?? $student->online_applicant_chcourse ?? '') }}</td></tr>
            <tr><td>Session</td><td>:</td><td>{{ $student->applicant_course_session ?? $student->online_applicant_csession ?? '' }}</td></tr>
            <tr><td>Institute</td><td>:</td><td>{{ strtoupper($student->institute_name ?? $student->applicant_institute ?? '') }}</td></tr>
        </table>

        {{-- Marks Table --}}
        @if($marksheets->isNotEmpty())
        @foreach($marksheets->groupBy('syllabus_year') as $year => $subjects)
        <div class="mb-1" style="font-weight:700; color:{{ brand('primary', '#7a0202') }}; font-size:13px;">{{ $year }}</div>
        <table class="marks-table table table-bordered mb-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Theory Max</th>
                    <th>Theory Obt.</th>
                    <th>Practical Max</th>
                    <th>Practical Obt.</th>
                    <th>Total</th>
                    <th>Grade</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $i => $mark)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="text-start">{{ $mark->subject_name }}</td>
                    <td>{{ $mark->theory_max_marks }}</td>
                    <td>{{ $mark->theory_marks }}</td>
                    <td>{{ $mark->practical_max_marks }}</td>
                    <td>{{ $mark->practical_marks }}</td>
                    <td>{{ $mark->total_marks }}</td>
                    <td>{{ $mark->grade }}</td>
                    <td>{{ $mark->result }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endforeach
        @else
        <p class="text-center" style="color:{{ brand('primary', '#7a0202') }};">No marks available</p>
        @endif

        <div class="sign-section">
            <div class="sign-box">
                @if($sign && $sign->examination_controller)
                <img src="{{ url('storage') . '/' . $sign->examination_controller }}" alt="sign">
                @endif
                <div class="sign-label">Examination Controller</div>
            </div>
            <div class="sign-box">
                @if($sign && $sign->verified_by)
                <img src="{{ url('storage') . '/' . $sign->verified_by }}" alt="sign">
                @endif
                <div class="sign-label">Verified By</div>
            </div>
            <div class="sign-box">
                @if($sign && $sign->director_academics)
                <img src="{{ url('storage') . '/' . $sign->director_academics }}" alt="sign">
                @endif
                <div class="sign-label">{{ org_name('Globe Allied Healthcare Skill Council') }}</div>
            </div>
        </div>

        <div class="footer-bar">{{ org_name('Globe Allied Healthcare Skill Council') }} &bull; {{ org_contact('address', ('' . org_contact('address', 'Ground Floor, 4 Debinibas Road, Dumdum') . ', Kolkata-700074')) }}</div>
    </div>

    <div class="no-print text-center mt-3 mb-5">
        <button onclick="window.print()" class="btn btn-danger me-2">Print</button>
        <button onclick="downloadImage()" class="btn btn-dark">Download</button>
    </div>

    <script>
        function downloadImage() {
            html2canvas(document.getElementById('printableArea'), { scale: 3, useCORS: true }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'transcript.jpg';
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            });
        }
    </script>
</body>
</html>
