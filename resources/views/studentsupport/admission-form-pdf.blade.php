<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admission Form - {{ $application->online_applicant_applicstion_no }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #7a0202;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .logo {
            width: 80px;
            height: 80px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #7a0202;
            margin: 10px 0;
        }
        .subtitle {
            font-size: 14px;
            color: #666;
        }
        .section {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            padding: 10px;
            background-color: #f9f9f9;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #7a0202;
            border-bottom: 2px solid #7a0202;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .field {
            margin-bottom: 8px;
        }
        .field-label {
            font-weight: bold;
            display: inline-block;
            width: 180px;
            color: #555;
        }
        .field-value {
            display: inline-block;
            color: #333;
        }
        .footer {
            margin-top: 30px;
            border-top: 2px solid #7a0202;
            padding-top: 15px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .signature-area {
            margin-top: 40px;
            display: flex;
            justify-content: flex-start;
            gap: 60px;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 5px;
        }
        .signature-image {
            max-width: 150px;
            max-height: 60px;
        }
        .highlight {
            background-color: #fff3cd;
            padding: 10px;
            border-left: 4px solid #ffc107;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 5px;
            vertical-align: top;
        }
        .photo-cell {
            width: 110px;
            vertical-align: top;
            text-align: right;
            padding-left: 15px;
        }
        .photo-box {
            width: 100px;
            height: 120px;
            border: 2px solid #7a0202;
            text-align: center;
            line-height: 120px;
            color: #999;
            font-size: 10px;
            background-color: #f0f0f0;
            display: inline-block;
        }
        .content-cell {
            vertical-align: top;
        }
    </style>
</head>
<body>
    <div class="header">
        @if($logoBase64)
        <img src="{{ $logoBase64 }}" class="logo" alt="Logo">
        @endif
        <div class="title">GLOBE ALLIED HEALTHCARE SKILL COUNCIL</div>
        <div class="subtitle">An Autonomous Council Registered by Government of India</div>
        <div class="subtitle" style="font-size: 16px; margin-top: 10px; color: #7a0202;">ONLINE ADMISSION FORM</div>
    </div>

    <div class="highlight">
        <strong>Application Number:</strong> {{ $application->online_applicant_applicstion_no }} |
        <strong>Enrollment Number:</strong> {{ $application->status === 'approved' ? $application->online_applicant_enrollment_no : 'Pending' }} |
        <strong>Date:</strong> {{ $currentDate ?? date('d-m-Y') }}
    </div>

    <div class="section">
        <div class="section-title">Personal Details</div>
        <table style="width:100%;">
            <tr>
                <td class="content-cell" style="width:65%;">
                    <table style="width:100%;">
                        <tr>
                            <td style="width:50%;"><div class="field"><span class="field-label">Full Name:</span><span class="field-value">{{ $application->online_applicant_name }}</span></div></td>
                            <td style="width:50%;"><div class="field"><span class="field-label">Father's Name:</span><span class="field-value">{{ $application->online_applicant_father_name }}</span></div></td>
                        </tr>
                        <tr>
                            <td><div class="field"><span class="field-label">Mother's Name:</span><span class="field-value">{{ $application->online_applicant_mother_name }}</span></div></td>
                            <td><div class="field"><span class="field-label">Date of Birth:</span><span class="field-value">{{ $application->online_applicant_dob }}</span></div></td>
                        </tr>
                        <tr>
                            <td><div class="field"><span class="field-label">Gender:</span><span class="field-value">{{ $application->online_applicant_gender }}</span></div></td>
                            <td><div class="field"><span class="field-label">Blood Group:</span><span class="field-value">{{ $application->online_applicant_bg }}</span></div></td>
                        </tr>
                        <tr>
                            <td><div class="field"><span class="field-label">Caste:</span><span class="field-value">{{ $application->online_applicant_caste }}</span></div></td>
                            <td><div class="field"><span class="field-label">Religion:</span><span class="field-value">{{ $application->online_applicant_religion }}</span></div></td>
                        </tr>
                        <tr>
                            <td><div class="field"><span class="field-label">Physical Status:</span><span class="field-value">{{ $application->online_applicant_physical_status }}</span></div></td>
                            <td><div class="field"><span class="field-label">Nationality:</span><span class="field-value">{{ $application->online_applicant_nationality }}</span></div></td>
                        </tr>
                        <tr>
                            <td colspan="2"><div class="field"><span class="field-label">Aadhaar Number:</span><span class="field-value">{{ $application->online_applicant_aadhaar }}</span></div></td>
                        </tr>
                    </table>
                </td>
                <td class="photo-cell">
                    <div class="photo-box">
                        @if($photoBase64)
                        <img src="{{ $photoBase64 }}" style="width:100px; height:120px; object-fit:cover;">
                        @else
                        Photo
                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Contact Details</div>
        <table style="width:100%;">
            <tr>
                <td style="width:50%;"><div class="field"><span class="field-label">Mobile Number:</span><span class="field-value">{{ $application->online_applicant_mobile_no }}</span></div></td>
                <td style="width:50%;"><div class="field"><span class="field-label">Email ID:</span><span class="field-value">{{ $application->online_applicant_email_id }}</span></div></td>
            </tr>
            <tr>
                <td colspan="2"><div class="field"><span class="field-label">Address:</span><span class="field-value">Village: {{ $application->online_applicant_village }}, Post: {{ $application->online_applicant_post }}, City: {{ $application->online_applicant_city }}, District: {{ $application->online_applicant_district }}, State: {{ $application->online_applicant_state }}, PIN: {{ $application->online_applicant_zip }}</span></div></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Course Details</div>
        <table style="width:100%;">
            <tr>
                <td style="width:50%;"><div class="field"><span class="field-label">Institute:</span><span class="field-value">{{ $application->applicant_institute }}</span></div></td>
                <td style="width:50%;"><div class="field"><span class="field-label">Department:</span><span class="field-value">{{ $application->online_applicant_cd }}</span></div></td>
            </tr>
            <tr>
                <td style="width:50%;"><div class="field"><span class="field-label">Course:</span><span class="field-value">{{ $application->online_applicant_chcourse }}</span></div></td>
                <td style="width:50%;"><div class="field"><span class="field-label">Session:</span><span class="field-value">{{ $application->online_applicant_csession }}</span></div></td>
            </tr>
            <tr>
                <td><div class="field"><span class="field-label">Duration:</span><span class="field-value">{{ $courseDetails->choose_duration ?? 'N/A' }}</span></div></td>
                <td><div class="field"><span class="field-label">Batch Month:</span><span class="field-value">{{ $application->online_applicant_chmonths }}</span></div></td>
            </tr>
            <tr>
                <td><div class="field"><span class="field-label">Status:</span><span class="field-value">{{ ucfirst($application->status) }}</span></div></td>
            </tr>
        </table>
    </div>

    @if($academicDetails)
    <div class="section">
        <div class="section-title">Academic Details</div>
        <table style="width:100%;">
            <tr>
                <td style="width:50%;"><div class="field"><span class="field-label">Last Qualification:</span><span class="field-value">{{ $academicDetails->last_qualification }}</span></div></td>
                <td style="width:50%;"><div class="field"><span class="field-label">Class 10th (%):</span><span class="field-value">{{ $academicDetails->class_tenth_percentage ? $academicDetails->class_tenth_percentage . '%' : 'N/A' }}</span></div></td>
            </tr>
            <tr>
                <td><div class="field"><span class="field-label">Class 12th (%):</span><span class="field-value">{{ $academicDetails->class_twelveth_percentage ? $academicDetails->class_twelveth_percentage . '%' : 'N/A' }}</span></div></td>
                <td><div class="field"><span class="field-label">Diploma/Graduate (%):</span><span class="field-value">{{ $academicDetails->diploma_percentage ? $academicDetails->diploma_percentage . '%' : 'N/A' }}</span></div></td>
            </tr>
            @if($academicDetails->master_percentage)
            <tr>
                <td><div class="field"><span class="field-label">Master (%):</span><span class="field-value">{{ $academicDetails->master_percentage . '%' }}</span></div></td>
                <td></td>
            </tr>
            @endif
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Declaration</div>
        <p style="font-size: 11px; text-align: justify;">
            I hereby declare that all the information provided in this application form is true and correct to the best of my knowledge.
            I understand that if any information is found to be false, my admission may be cancelled.
            I agree to abide by all the rules and regulations of Globe Allied Healthcare Skill Council.
        </p>
        <div class="signature-area">
            <div class="signature-box">
                @if($signatureBase64)
                <img src="{{ $signatureBase64 }}" class="signature-image" alt="Applicant Signature">
                @else
                <div class="signature-line">Applicant's Signature</div>
                @endif
            </div>
            <div class="signature-box">
                <div class="signature-line">Date: {{ $currentDate ?? date('d-m-Y') }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p><strong>Globe Allied Healthcare Skill Council</strong></p>
        <p>Ground Flr Right Side Blk, 4 Debinibas Road, Motijheel, Dumdum, Kolkata-700074</p>
@php
$useInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active) ? $adminInfo : null;
$pdfPhone = $useInfo && $useInfo->phone ? $useInfo->phone : '+91 9432 719 713';
$pdfEmail = $useInfo && $useInfo->email ? $useInfo->email : 'globechealth@gmail.com';
@endphp
        <p>Phone: {{ $pdfPhone }} | Email: {{ $pdfEmail }}</p>
        <p style="font-size: 9px; margin-top: 10px;">This is a computer-generated document and does not require a physical signature.</p>
    </div>
</body>
</html>