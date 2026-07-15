<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admit Card - {{ $student->applicant_enrollment_no ?? '' }}</title>
    <style>
        @page { margin: 6mm; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.35;
            color: #1c1c1c;
        }
        .page {
            width: 100%;
            position: relative;
        }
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
            padding: 5mm;
        }

        /* Header */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
        .header-table td { border: none; vertical-align: middle; padding: 3px; }
        .logo-box {
            width: 75px; height: 75px; text-align: center; vertical-align: middle;
            border: 1px solid #173d1f; border-radius: 50%;
        }
        .logo-box img { width: 65px; height: 65px; object-fit: contain; border-radius: 50%; }
        .org-name {
            font-family: 'DejaVu Serif', serif; font-size: 17px; font-weight: 800;
            color: #5a0a11; letter-spacing: 0.3px;
        }
        .org-tag { font-size: 8.5px; color: #173d1f; font-style: italic; font-weight: 600; }
        .org-addr { font-size: 7.5px; color: #555; margin-top: 2px; }
        .qr-box { width: 72px; text-align: center; vertical-align: middle; }
        .qr-placeholder {
            width: 70px; height: 65px; margin: 0 auto;
            font-size: 6px; color: #999; text-align: center;
        }
        .qr-placeholder img { width: 65px; height: 65px; display: block; }
        .qr-caption { font-size: 6px; color: #888; margin-top: 1px; }

        /* Title banner */
        .title-banner {
            background-color: #7a0d17; color: #fff; text-align: center;
            font-family: 'DejaVu Serif', serif; font-weight: 700;
            font-size: 14px; letter-spacing: 1.5px; padding: 5px 0;
            margin-top: 6px;
        }
        .title-note {
            text-align: center; font-size: 7.5px; color: #5a0a11;
            font-weight: 600; margin-top: 3px;
        }

        /* Candidate row */
        .candidate-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .candidate-table td { border: none; vertical-align: top; padding: 2px; }
        .photo-col { width: 35mm; text-align: center; }
        .photo-box {
            width: 32mm; height: 30mm; border: 1px solid #999;
            margin: 0 auto; text-align: center; font-size: 7px; color: #888;
            padding-top: 14mm;
        }
        .photo-box img { width: 32mm; height: 20mm; object-fit: cover; }
        .sig-line { border-top: 1px dashed #999; margin-top: 50px; padding-top: 2px; font-size: 7px; color: #555; }
        .info-list { font-size: 9.5px; }
        .info-row { padding: 1.8px 0; }
        .info-label { font-weight: 700; width: 42%; display: inline-block; }
        .info-colon { width: 10px; display: inline-block; }
        .info-value { font-weight: 600; }

        /* Two panel section */
        .panels-table { width: 100%; border-collapse: separate; border-spacing: 3px 0; margin-top: 8px; }
        .panels-table td { width: 50%; vertical-align: top; padding: 0; }
        .panel-left { padding-right: 0; }
        .panel-right { padding-left: 0; }
        .panel { border: 1px solid #cfcfcf; }
        .panel-head {
            background-color: #173d1f; color: #fff;
            font-size: 9px; font-weight: 700; text-align: center; padding: 4px;
        }
        .panel-body { padding: 4px 6px; }
        .kv-row { padding: 2px 0; border-bottom: 0.5px solid #eee; font-size: 7.8px; }
        .kv-row:last-child { border-bottom: none; }
        .kv-label { font-weight: 700; width: 38%; display: inline-block; }
        .kv-colon { width: 8px; display: inline-block; }
        .kv-value { font-weight: 500; }

        /* Subject table */
        .subj-table { width: 100%; border-collapse: collapse; font-size: 7.5px; margin-top: 2px; }
        .subj-table th {
            background-color: #f1efe4; border: 0.5px solid #cfcfcf;
            padding: 2px 3px; font-weight: 700; text-align: center;
        }
        .subj-table td {
            border: 0.5px solid #cfcfcf; padding: 2px 3px; text-align: center;
        }

        /* Barcode area */
        .barcode-area { text-align: center; margin-top: 5px; }
        .barcode-image { width: 170px; height: 42px; object-fit: contain; }
        .barcode-rect {
            display: inline-block; border: 1px solid #ddd;
            padding: 2px 8px; font-family: 'DejaVu Sans Mono', monospace;
            font-size: 9px; letter-spacing: 1.5px; font-weight: 700;
        }

        /* Instructions */
        .instr-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .instr-table td { vertical-align: bottom; }
        .instr-panel { border: 1px solid #cfcfcf; }
        .instr-head {
            background-color: #7a0d17; color: #fff;
            font-size: 9px; font-weight: 700; text-align: center; padding: 4px;
        }
        .instr-body { padding: 4px 8px; }
        .instr-item { font-size: 7.5px; margin-bottom: 3px; }
        .sign-box {
            width: 55mm; border: 1px solid #cfcfcf; text-align: center;
            vertical-align: middle; padding: 4px;
        }
        .sign-cap { font-size: 8px; font-weight: 700; margin-top: 2px; }
        .sign-sub { font-size: 7px; color: #555; }

        /* Footer */
        .footer-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .footer-table td { vertical-align: top; }
        .fbox { border: 1px solid #cfcfcf; height:105px;}
        .fbox-head {
            background-color: #7a0d17; color: #fff;
            font-size: 8px; font-weight: 700; text-align: center; padding: 3px;
        }
        .fbox-body { padding: 4px 6px; font-size: 7.2px; }
        .fbox-body div { padding: 1px 0; }
        .seal-col { width: 34mm; text-align: center; vertical-align: middle; }
        .seal-circle {
            width: 26mm; height: 19mm; border-radius: 50%;
            border: 2px solid #3a3a8c; margin: 0 auto;
            font-size: 6px; color: #3a3a8c; text-align: center;
            font-weight: 700; padding-top: 8mm;
        }
        .seal-circle img { max-width: 30mm; max-height: 18mm; object-fit: contain; border-radius: 50%; }

        .bottom-bar {
            background-color: #173d1f; color: #fff;
            text-align: center; font-size: 7.5px; padding: 4px;
            margin-top: 6px;
        }

        .stamp-img { max-width: 26mm; max-height: 26mm; object-fit: contain; }
    </style>
</head>
<body>
<div class="page">
    <div class="card-border">
        {{-- Watermark --}}
        <div class="watermark">{{ $watermark_text ?? 'GLOBAL HEALTH' }}</div>

        <div class="content">

            {{-- HEADER --}}
            <table class="header-table">
                <tr>
                    <td class="logo-box" style="width:75px;">
                        @if($university_logo)
                        <img src="{{ $university_logo }}" alt="Logo">
                        @else
                        GAHSC<br>LOGO
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <div class="org-name">{{ $app_name ?? 'GLOBE ALLIED HEALTHCARE SKILL COUNCIL (GAHSC)' }}</div>
                        <div class="org-tag">(A Global Autonomous Body for Healthcare Education &amp; Skills Development)</div>
                        <div class="org-addr">
                            {{ $university_address ?? 'Registered Office: 248, Global Education House, 2nd Floor, Sector-12, Dwarka, New Delhi - 110075, India' }}
                        </div>
                    </td>
                    <td class="qr-box" style="width:72px;">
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

            {{-- TITLE BANNER --}}
            <div class="title-banner">EXAMINATION ADMIT CARD</div>
            <div class="title-note">(This Admit Card is valid only for the Examination mentioned below)</div>

            {{-- CANDIDATE ROW --}}
            <table class="candidate-table">
                <tr>
                    <td class="photo-col">
                        <div class="photo-box">
                            @if($student_photo)
                            <img src="{{ $student_photo }}" alt="Photo">
                            @else
                            Candidate<br>Photo
                            @endif
                        </div>
                        <div class="sig-line">Signature of Candidate</div>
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
                            <span class="info-label">Registration No.</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->application_no ?? '—' }}</span>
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
                            <span class="info-label">Mother's Name</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->applicant_mother_name ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Date of Birth</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->applicant_dob ? \Carbon\Carbon::parse($student->applicant_dob)->format('d-m-Y') : '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Gender</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->applicant_gender ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Course Name</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->applicant_course ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Semester / Year</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $semester_year ?? '—' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Study Centre</span>
                            <span class="info-colon">:</span>
                            <span class="info-value">{{ $student->institute_name ?? '—' }}</span>
                        </div>
                    </td>
                </tr>
            </table>

            {{-- TWO PANELS --}}
            <table class="panels-table">
                <tr>
                    <td class="panel-left">
                        <div class="panel">
                            <div class="panel-head">EXAMINATION DETAILS</div>
                            <div class="panel-body">
                                <div class="kv-row">
                                    <span class="kv-label">Examination</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">{{ $exam_title ?? '—' }}</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Exam Type</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">THEORY</span>
                                </div>
                                @php
                                    $scheduledDates = $subjects->pluck('exam_date')->filter();
                                @endphp
                                @if($scheduledDates->isNotEmpty())
                                <div class="kv-row">
                                    <span class="kv-label">Exam Start Date</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">{{ \Carbon\Carbon::parse($scheduledDates->min())->format('d F Y (l)') }}</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Exam End Date</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">{{ \Carbon\Carbon::parse($scheduledDates->max())->format('d F Y (l)') }}</span>
                                </div>
                                @endif
                                <div class="kv-row">
                                    <span class="kv-label">Exam Centre</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">{{ $centre_name ?? ($student->institute_name ?? '—') }}{{ $centre_address ? ', ' . $centre_address : '' }}</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Centre Code</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">{{ $centre_code ?? '—' }}</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Exam Time</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">10:00 AM TO 01:00 PM</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Reporting Time</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">09:00 AM</span>
                                </div>
                                <div class="kv-row">
                                    <span class="kv-label">Medium of Exam</span>
                                    <span class="kv-colon">:</span>
                                    <span class="kv-value">ENGLISH</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="panel-right">
                        <div class="panel">
                            <div class="panel-head">SUBJECTS / PAPER DETAILS</div>
                            <div class="panel-body">
                                <table class="subj-table">
                                    <thead>
                                        <tr>
                                            <th style="width:10%;">Sr.</th>
                                            <th style="width:20%;">Code</th>
                                            <th style="width:38%;">Subject</th>
                                            <th style="width:18%;">Date</th>
                                            <th style="width:14%;">Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($subjects as $i => $subject)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $subject->code ?? '—' }}</td>
                                            <td>{{ $subject->subject_name ?? '—' }}</td>
                                            <td>{{ $subject->exam_date ? \Carbon\Carbon::parse($subject->exam_date)->format('d/m/Y') : '—' }}</td>
                                            <td>
                                                @if($subject->start_time)
                                                    {{ date('h:i A', strtotime($subject->start_time)) }}
                                                @else
                                                    —
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="5" style="text-align:center;color:#999;">No subjects found</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <div class="barcode-area">
                                    @if(!empty($barcode))
                                    <img class="barcode-image" src="data:{{ $barcode_mime ?? 'image/png' }};base64,{{ $barcode }}" alt="Admit card barcode">
                                    @endif
                                    <div class="barcode-rect">{{ $barcode_text ?? ($student->applicant_enrollment_no ?? '') }}</div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            {{-- INSTRUCTIONS + SIGNATURE --}}
            <table class="instr-table">
                <tr>
                    <td style="padding-right:4px;">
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
                    <td class="sign-box" style="width:55mm;">
                        @if($stamp_img)
                        <img src="{{ $stamp_img }}" alt="Stamp" style="max-width:22mm; max-height:22mm; object-fit:contain; margin-bottom:2px;">
                        @endif
                        <div class="sign-cap">Controller of Examinations</div>
                        <div class="sign-sub">(GAHSC)</div>
                    </td>
                </tr>
            </table>

            {{-- FOOTER --}}
            <table class="footer-table">
                <tr>
                    <td style="width:22%; padding-right:4px;">
                        <div class="fbox">
                            <div class="fbox-head">CANDIDATE HELPLINE</div>
                            <div class="fbox-body">
                                <div>📞 +91 844 844 0444</div>
                                <div>✉️ exam@gahsc.org</div>
                                <div>🌐 www.gahsc.org</div>
                            </div>
                        </div>
                    </td>
                    <td class="seal-col" style="width:34mm;">
                        <div class="seal-circle">
                            @if($stamp_img)
                            <img src="{{ $stamp_img }}" alt="Stamp" class="stamp-img">
                            @else
                            GLOBE ALLIED<br>★ HEALTHCARE ★<br>SKILL COUNCIL
                            @endif
                        </div>
                    </td>
                    <td style="width:37%; padding-left:4px;">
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

            <div class="bottom-bar">Note: This Admit Card is confidential. If found, please return to the nearest GAHSC office.</div>

        </div>
    </div>
</div>
</body>
</html>
