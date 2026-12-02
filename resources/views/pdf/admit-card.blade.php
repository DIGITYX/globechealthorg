<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admit Card - {{ $student->applicant_enrollment_no ?? '' }}</title>
    <style>
        @page { margin: 5mm; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.35;
            color: #1c1c1c;
        }
        .page { width: 100%; position: relative; }

        /* Watermark */
        .watermark {
            position: absolute;
            top: 38%;
            left: 0;
            width: 100%;
            text-align: center;
            opacity: 0.055;
            z-index: 0;
            pointer-events: none;
            font-size: 50px;
            font-weight: bold;
            color: #173d1f;
            font-family: 'DejaVu Serif', serif;
            transform: rotate(-8deg);
        }
        .content { position: relative; z-index: 1; }

        /* Border */
        .card-border {
            border: 4px solid #7a0d17;
            padding: 4mm;
        }

        /* Header */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
        .header-table td { border: none; vertical-align: middle; padding: 2px; }
        .logo-box {
            width: 120px; height: 120px; text-align: center; vertical-align: middle;
            border: 1px solid #173d1f; border-radius: 50%;
        }
        .logo-box img { width: 110px; height: 110px; object-fit: contain; border-radius: 50%; }
        .org-name {
            font-family: 'DejaVu Serif', serif; font-size: 19px; font-weight: 800;
            color: #5a0a11; letter-spacing: 0.3px;
        }
        .org-tag { font-size: 10px; color: #173d1f; font-style: italic; font-weight: 600; }
        .org-addr { font-size: 7px; color: #555; margin-top: 2px; }
        .qr-box { width: 68px; text-align: center; vertical-align: middle; }
        .qr-placeholder {
            width: 65px; height: 60px; margin: 0 auto;
            font-size: 6px; color: #999; text-align: center;
        }
        .qr-placeholder img { width: 60px; height: 60px; display: block; }
        .qr-caption { font-size: 6px; color: #888; margin-top: 1px; }

        /* Title banner */
        .title-banner {
            background-color: #7a0d17; color: #fff; text-align: center;
            font-family: 'DejaVu Serif', serif; font-weight: 700;
            font-size: 13px; letter-spacing: 1.5px; padding: 4px 0;
            margin-top: 5px;
        }
        .title-note {
            text-align: center; font-size: 7px; color: #5a0a11;
            font-weight: 600; margin-top: 2px;
        }

        /* Candidate row */
        .candidate-table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        .candidate-table td { border: none; vertical-align: top; padding: 2px; }
        .photo-col { width: 32mm; text-align: center; }
        .photo-box {
            width: 30mm; height: 28mm; border: 1px solid #999;
            margin: 0 auto; text-align: center; font-size: 7px; color: #888;
            overflow: hidden;
        }
        .photo-box img { width: 100%; height: 100%; object-fit: cover; }
        .candidate-sign-area { margin-top: 40px; text-align: center; }
        .candidate-sign-area .sig-label { font-size: 7px; color: #555; border-top: 1px dashed #999; padding-top: 2px; }
        .candidate-sign-area .sig-img { max-height: 18px; max-width: 100px; object-fit: contain; }

        .info-list { font-size: 9px; }
        .info-row { padding: 1.5px 0; }
        .info-label { font-weight: 700; width: 38%; display: inline-block; }
        .info-colon { width: 8px; display: inline-block; }
        .info-value { font-weight: 600; }

        /* Barcode row - above subject table, right aligned, vertical */
        .barcode-row {
            text-align: right;
            margin-bottom: 12px;
        }
        .barcode-image {
            width: 170px;
            height: 42px;
            object-fit: contain;
            display: inline-block;
            transform: rotate(90deg);
            margin: 28px 0;
        }

        /* Subject table - full width */
        .subj-section { margin-top: 0; }
        .subj-head {
            background-color: #173d1f; color: #fff;
            font-size: 11px; font-weight: 700; text-align: center; padding: 5px;
        }
        .subj-table { width: 100%; border-collapse: collapse; font-size: 9px; }
        .subj-table th {
            background-color: #f1efe4; border: 0.5px solid #cfcfcf;
            padding: 4px 5px; font-weight: 700; text-align: center;
        }
        .subj-table td {
            border: 0.5px solid #cfcfcf; padding: 4px 5px; text-align: center;
        }

        /* Instructions + Sign section */
        .bottom-section { margin-top: 8px; }
        .bottom-table { width: 100%; border-collapse: collapse; }
        .bottom-table td { vertical-align: top; }
        .instr-panel { border: 1px solid #cfcfcf; }
        .instr-head {
            background-color: #7a0d17; color: #fff;
            font-size: 9px; font-weight: 700; text-align: center; padding: 3px;
        }
        .instr-body { padding: 3px 6px; }
        .instr-item { font-size: 7px; margin-bottom: 2px; }

        /* Controller sign + stamp stacked — overlapping (stamp below, sign on top) */
        .signature-area { text-align: center; padding: 4px; border: 1px solid #cfcfcf; min-width: 50mm; }
        .signature-stack {
            position: relative;
            display: inline-block;
            width: 130px;
            height: 120px;
            margin: 0 auto;
        }
        .signature-stack .stamp-img {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: auto;
            opacity: 0.85;
            z-index: 1;
        }
        .signature-stack .stamp-placeholder {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px; height: 70px;
            border-radius: 50%; border: 2px dashed #3a3a8c;
            font-size: 6px; color: #3a3a8c; text-align: center;
            font-weight: 700; display: flex; align-items: center; justify-content: center;
            z-index: 1;
        }
        .signature-stack .sign-img {
            position: absolute;
            bottom: 38px;
            left: 50%;
            transform: translateX(-50%);
            max-height: 30px;
            max-width: 90px;
            object-fit: contain;
            z-index: 2;
        }
        .signature-stack .sign-placeholder {
            position: absolute;
            bottom: 38px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 7px; color: #999; z-index: 2;
        }
        .signature-stack .sign-line {
            position: absolute;
            bottom: 4px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            border-top: 1px solid #333;
            z-index: 3;
        }
        .signature-stack .sign-caption {
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 7.5px;
            font-weight: 700;
            color: #444;
            white-space: nowrap;
            z-index: 3;
        }

        /* Footer */
        .footer-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .footer-table td { vertical-align: top; }
        .fbox { border: 1px solid #cfcfcf; height: auto; min-height: 80px; }
        .fbox-head {
            background-color: #7a0d17; color: #fff;
            font-size: 8px; font-weight: 700; text-align: center; padding: 3px;
        }
        .fbox-body { padding: 3px 6px; font-size: 7px; }
        .fbox-body div { padding: 1px 0; }

        .bottom-bar {
            background-color: #173d1f; color: #fff;
            text-align: center; font-size: 7px; padding: 3px;
            margin-top: 5px;
        }

        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>
<div class="page">
    <div class="card-border">
        {{-- Watermark --}}
        <div class="watermark">{{ $watermark_text ?? 'GLOBAL HEALTH' }}</div>

        <div class="content">

            {{-- ===== HEADER ===== --}}
            <table class="header-table">
                <tr>
                    <td class="logo-box" style="width:120px;">
                        @if($university_logo)
                        <img src="{{ $university_logo }}" alt="Logo">
                        @else
                        {{ org_short('GAHSC') }}<br>LOGO
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <div class="org-name">{{ org_name('Globe Allied Healthcare Skill Council') }}</div>
                        <div class="org-tag">(A Global Autonomous Body for Healthcare Education &amp; Skills Development)</div>
                        <div class="org-addr">
@php
$useInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active) ? $adminInfo : null;
$univAddr = $useInfo && $useInfo->address ? $useInfo->address : 'Registered Office: 248, Global Education House, 2nd Floor, Sector-12, Dwarka, New Delhi - 110075, India';
$helplinePhone = $useInfo && $useInfo->phone ? $useInfo->phone : '+91 844 844 0444';
$helplineEmail = $useInfo && $useInfo->email ? $useInfo->email : 'exam@gahsc.org';
$helplineWeb = $useInfo && $useInfo->website ? $useInfo->website : 'www.gahsc.org';
@endphp
                            {{ $university_address ?? $univAddr }}
                        </div>
                    </td>
                    <td class="qr-box" style="width:68px;">
                        <div class="qr-placeholder">
                            @if(!empty($qr_code))
                            <img src="data:{{ $qr_mime ?? 'image/svg+xml' }};base64,{{ $qr_code }}" alt="Verification QR code">
                            @else
                            QR CODE
                            @endif
                        </div>
                        <div class="qr-caption">Scan to Verify</div>
                    </td>
                </tr>
            </table>

            {{-- ===== TITLE BANNER ===== --}}
            <div class="title-banner">EXAMINATION ADMIT CARD</div>
            <div class="title-note">(This Admit Card is valid only for the Examination mentioned below)</div>

            {{-- ===== CANDIDATE ROW ===== --}}
            <table class="candidate-table">
                <tr>
                    <td class="photo-col">
                        <div class="photo-box">
                            @if(!empty($student_photo))
                            <img src="{{ $student_photo }}" alt="Student Photo">
                            @else
                            <div style="padding-top:12mm; font-size:7px; color:#888;">Candidate<br>Photo</div>
                            @endif
                        </div>
                        <div class="candidate-sign-area">
                            @php
                                $studentSigBase64 = !empty($student->applicant_signature)
                                    ? \App\Support\PdfImage::dataUri(storage_path('app/public/' . $student->applicant_signature), 400)
                                    : null;
                            @endphp
                            @if($studentSigBase64)
                            <img src="{{ $studentSigBase64 }}" class="sig-img" alt="Student Signature">
                            @endif
                            <div class="sig-label">Signature of Candidate</div>
                        </div>
                    </td>
                    <td class="info-list">
                        <div class="info-row">
                            <span class="info-label">Enrollment No.</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->applicant_enrollment_no ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Roll No.</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $roll_number ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Candidate Name</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student_name ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Father's Name</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->applicant_father_name ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Date of Birth</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->applicant_dob ? \Carbon\Carbon::parse($student->applicant_dob)->format('d-m-Y') : '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Course Name</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->applicant_course ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Examination</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">
                                @if(!empty($admit_card->year))
                                    Year {{ $admit_card->year }}
                                @elseif(!empty($admit_card->semester))
                                    Semester {{ $admit_card->semester }}
                                @else
                                    Final
                                @endif
                                @if(!empty($admit_card->exam_held))
                                    ({{ $admit_card->exam_held }})
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Study Centre</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->institute_name ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Centre Code</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $centre_code ?? '—' }}</span>
                        </div>
                    </td>
                    @if(!empty($barcode))
                    <td class="barcode-cell" style="width:50px; text-align:center; vertical-align:middle;">
                        <div class="barcode-row">
                            <img class="barcode-image" src="data:{{ $barcode_mime ?? 'image/png' }};base64,{{ $barcode }}" alt="Barcode">
                        </div>
                    </td>
                    @endif
                </tr>
            </table>

            {{-- ===== SUBJECTS / PAPER DETAILS (full width) ===== --}}
            <div class="subj-section">
                <div class="subj-head">SUBJECTS / PAPER DETAILS</div>
                <table class="subj-table">
                    <thead>
                        <tr>
                            <th style="width:6%;">Sr.</th>
                            <th style="width:32%;">Subject</th>
                            <th style="width:14%;">Sub-Code</th>
                            <th style="width:18%;">Date</th>
                            <th style="width:15%;">Start Time</th>
                            <th style="width:15%;">End Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $i => $subject)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td style="text-align:left; padding-left:5px;">{{ $subject->subject_name ?? '—' }}</td>
                            <td>{{ $subject->code ?? '—' }}</td>
                            <td>{{ $subject->exam_date ? \Carbon\Carbon::parse($subject->exam_date)->format('d/m/Y') : '—' }}</td>
                            <td>
                                @if($subject->start_time)
                                    {{ date('h:i A', strtotime($subject->start_time)) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($subject->end_time)
                                    {{ date('h:i A', strtotime($subject->end_time)) }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" style="text-align:center;color:#999;">No subjects found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ===== INSTRUCTIONS + CONTROLLER SIGN/STAMP ===== --}}
            <div class="bottom-section">
                <table class="bottom-table">
                    <tr>
                        <td style="padding-right:4px; width:65%;">
                            <div class="instr-panel">
                                <div class="instr-head">IMPORTANT INSTRUCTIONS FOR CANDIDATES</div>
                                <div class="instr-body">
                                    @forelse($instructions as $instr)
                                    <div class="instr-item">• {!! $instr !!}</div>
                                    @empty
                                    <div class="instr-item">• Carry this Admit Card to the Examination Centre.</div>
                                    <div class="instr-item">• Carry a valid Photo ID proof.</div>
                                    <div class="instr-item">• Reach the Examination Centre at least 60 minutes before.</div>
                                    <div class="instr-item">• Mobile phones and electronic gadgets are strictly prohibited.</div>
                                    <div class="instr-item">• Follow all instructions given by the invigilator.</div>
                                    @endforelse
                                </div>
                            </div>
                        </td>
                        <td class="signature-area" style="width:35%;">
                            <div class="signature-stack">
                                @if(!empty($stamp_img))
                                    <img src="{{ $stamp_img }}" class="stamp-img" alt="Stamp">
                                @else
                                    <div class="stamp-placeholder">
                                        GLOBE ALLIED<br>★ HEALTHCARE ★<br>SKILL COUNCIL
                                    </div>
                                @endif
                                @if(!empty($controller_signature))
                                    <img src="{{ $controller_signature }}" class="sign-img" alt="Signature">
                                @else
                                    <div class="sign-placeholder">Signature</div>
                                @endif
                                <div class="sign-line"></div>
                                <div class="sign-caption">Controller of Examinations</div>
                            </div>
                            <div style="font-size:7px; color:#555; margin-top:2px;">{{ org_name('Globe Allied Healthcare Skill Council') }}</div>
                        </td>
                    </tr>
                </table>
            </div>

            {{-- ===== FOOTER (no stamp section) ===== --}}
            <table class="footer-table">
                <tr>
                    <td style="width:50%; padding-right:3px;">
                        <div class="fbox">
                            <div class="fbox-head">CANDIDATE HELPLINE</div>
                            <div class="fbox-body">
                                <div>📞 {{ $helplinePhone }}</div>
                                <div>✉️ {{ $helplineEmail }}</div>
                                <div>🌐 {{ $helplineWeb }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="width:50%; padding-left:3px;">
                        <div class="fbox">
                            <div class="fbox-head">VERIFICATION</div>
                            <div class="fbox-body">
                                <div>This is a system generated Admit Card.</div>
                                <div>This Admit Card is electronically verified.</div>
                                <div>Scan QR Code to verify authenticity.</div>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            <div class="bottom-bar">Note: This Admit Card is confidential. If found, please return to the nearest {{ org_name('Globe Allied Healthcare Skill Council') }} office.</div>

        </div>
    </div>
</div>
</body>
</html>
