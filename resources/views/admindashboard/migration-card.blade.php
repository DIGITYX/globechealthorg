<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Migration Card - {{ $student->applicant_first_name ?? $student->online_applicant_name }} {{ $student->applicant_last_name ?? '' }}</title>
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
        .card-wrapper { max-width: 700px; margin: 30px auto; background: #fff; border: 2px solid {{ brand('primary', '#7a0202') }}; padding: 40px; }
        .header-logo { height: 80px; }
        .title-bar { background-color: {{ brand('primary', '#7a0202') }}; color: #fff; padding: 8px 20px; text-align: center; font-size: 22px; font-weight: 800; letter-spacing: 2px; margin: 15px 0; }
        .sub-title { text-align: center; font-size: 14px; font-weight: 600; color: {{ brand('primary', '#7a0202') }}; margin-bottom: 20px; text-transform: uppercase; }
        .info-table td { padding: 6px 10px; font-size: 14px; }
        .info-table td:first-child { font-weight: 700; width: 40%; color: {{ brand('primary', '#7a0202') }}; }
        .info-table td:nth-child(2) { width: 5%; }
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

        <div class="title-bar">MIGRATION CARD</div>
        <div class="sub-title">This is to certify migration of the student mentioned below</div>

        <table class="info-table w-100">
            <tr><td>Name</td><td>:</td><td>{{ strtoupper(($student->applicant_first_name ?? $student->online_applicant_name) . ' ' . ($student->applicant_last_name ?? '')) }}</td></tr>
            <tr><td>Father's Name</td><td>:</td><td>{{ strtoupper($student->applicant_father_name ?? $student->online_applicant_father_name ?? '') }}</td></tr>
            <tr><td>Mother's Name</td><td>:</td><td>{{ strtoupper($student->applicant_mother_name ?? $student->online_applicant_mother_name ?? '') }}</td></tr>
            <tr><td>Enrollment No.</td><td>:</td><td>{{ $student->applicant_enrollment_no ?? $student->online_applicant_enrollment_no }}</td></tr>
            <tr><td>Course</td><td>:</td><td>{{ strtoupper($student->applicant_course ?? $student->online_applicant_chcourse ?? '') }}</td></tr>
            <tr><td>Department</td><td>:</td><td>{{ strtoupper($student->applicant_course_department ?? $student->online_applicant_cd ?? '') }}</td></tr>
            <tr><td>Session</td><td>:</td><td>{{ $student->applicant_course_session ?? $student->online_applicant_csession ?? '' }}</td></tr>
            <tr><td>Date of Birth</td><td>:</td><td>{{ \Carbon\Carbon::parse($student->applicant_dob ?? $student->online_applicant_dob)->format('d-m-Y') }}</td></tr>
            <tr><td>Institute</td><td>:</td><td>{{ strtoupper($student->institute_name ?? $student->applicant_institute ?? '') }}</td></tr>
            <tr><td>Issue Date</td><td>:</td><td>{{ \Carbon\Carbon::now()->format('d-m-Y') }}</td></tr>
        </table>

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
                link.download = 'migration-card.jpg';
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            });
        }
    </script>
</body>
</html>
