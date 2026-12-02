{{--
    ═══════════════════════════════════════════════════════════════════════
    DUMMY DOCUMENT DESIGN (temporary)

    THIS IS A PLACEHOLDER DESIGN. It is intentionally plain: a white A4 page
    with the council logo, the student's basic details, and a QR code.

    WHY IT EXISTS
    The original elaborate designs (old marksheet, 22-26 marksheet, id cards,
    certificates) are still in the codebase and will be restored later. Until
    then, every admin document route renders THIS view instead.

    HOW TO RESTORE THE REAL DESIGNS
    See DESIGN_BLADES.md at the project root — it lists every original blade
    (path + name) and the exact controller method + route that used to render
    it. To restore, change the `return view('admindashboard.dummy-document',
    ...)` call in that controller method back to the original blade name.

    DATA SHAPE
    Different controllers pass different variable shapes. This view reads
    whatever exists: $student, $studentData, $StudentDetails, $semSem,
    $marks, $institute, etc. Missing values render as '—'.
    ═══════════════════════════════════════════════════════════════════════
--}}
@php
    // ── Defensive extraction: pull display fields from whichever shape exists ──
    // data_get() safely reads a property/key from Eloquent models, stdClass raw
    // rows and plain arrays WITHOUT ever throwing (no "Undefined property"
    // warnings). Guard every variable with ?? null first.
    $src = $student ?? $studentData ?? $StudentDetails ?? $details ?? null;

    $d_first  = data_get($src, 'applicant_first_name');
    $d_last   = data_get($src, 'applicant_last_name');
    $d_name   = data_get($src, 'old_name')
        ?? (($d_first !== null) ? trim($d_first . ' ' . ($d_last ?? '')) : null)
        ?? data_get($src, 'student_name')
        ?? data_get($src, 'name')
        ?? data_get($src, 'full_name');

    $d_father   = data_get($src, 'old_fathername') ?? data_get($src, 'applicant_father_name') ?? data_get($src, 'father_name');
    $d_enroll   = data_get($src, 'enrollment_no') ?? data_get($src, 'applicant_enrollment_no') ?? data_get($semSem ?? null, 'enrollment_no') ?? data_get($src, 'enrollment');
    $d_course   = data_get($src, 'old_course') ?? data_get($src, 'applicant_course') ?? data_get($src, 'course') ?? data_get($src, 'course_name');
    $d_dob      = data_get($src, 'old_dob') ?? data_get($src, 'applicant_dob') ?? data_get($src, 'dob');
    $d_session  = data_get($src, 'old_session') ?? data_get($src, 'applicant_course_session') ?? data_get($semSem ?? null, 'syllabus_year');
    $d_institute = data_get($institute ?? null, 'institute_name') ?? ($institute_name ?? null) ?? data_get($src, 'old_centre') ?? data_get($src, 'institute_name');

    // Normalize whitespace for the space-separated name
    $d_name = trim(preg_replace('/\s+/', ' ', (string) $d_name)) ?: '—';

    // QR payload — enrollment number if available, else a fallback
    $qrText = $d_enroll ? 'ENROLLMENT NO: ' . $d_enroll : org_name('GLOBE ALLIED HEALTHCARE SKILL COUNCIL');
    $qrSrc = 'https://quickchart.io/qr?text=' . urlencode($qrText);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document - {{ $d_enroll ?: 'Preview' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #d9d9d9;
            padding: 20px;
            font-family: Arial, Helvetica, sans-serif;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            padding: 20mm;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
        }
        .head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid {{ brand('primary', '#7a0202') }};
            padding-bottom: 12px;
        }
        .head img { max-height: 70px; width: auto; }
        .head .council {
            text-align: right;
            color: {{ brand('primary', '#7a0202') }};
            font-size: 15px;
            font-weight: bold;
            line-height: 1.4;
        }
        .head .council small { display: block; font-size: 11px; font-weight: normal; }
        .badge-strip {
            margin: 10px 0 0;
            background: #F59B29;
            color: {{ brand('primary', '#7a0202') }};
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            padding: 6px;
            border-radius: 20px;
            letter-spacing: 1px;
        }
        h1 {
            text-align: center;
            color: {{ brand('primary', '#7a0202') }};
            margin: 26px 0 22px;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .details {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 18px 20px;
            font-size: 15px;
            line-height: 2.1;
        }
        .details .row { display: flex; }
        .details .label { width: 170px; font-weight: bold; color: #555; flex-shrink: 0; }
        .details .value { font-weight: bold; color: #222; }
        .qr-wrap {
            margin: 20px auto 0;
            text-align: center;
        }
        .qr-wrap img { width: 110px; height: 110px; }
        .qr-wrap p { font-size: 11px; color: #888; margin-top: 4px; }
        .no-print { display: block; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="head">
            <img src="{{ brand_asset('assets/images/logo.png') }}" alt="Council Logo" onerror="this.style.display='none'">
            <div class="council">
                {{ org_name('GLOBE ALLIED HEALTHCARE SKILL COUNCIL') }}
                <small>{{ org_tagline('An Autonomous Council Registered by Government of India') }}</small>
            </div>
        </div>

        <div class="badge-strip">HEALTHCARE SKILL COUNCIL</div>

        <h1>Student Document</h1>

        <div class="details">
            <div class="row"><span class="label">Name</span><span class="value">{{ $d_name }}</span></div>
            @if($d_father)
            <div class="row"><span class="label">Father's / Husband's Name</span><span class="value">{{ $d_father }}</span></div>
            @endif
            <div class="row"><span class="label">Enrollment No.</span><span class="value">{{ $d_enroll ?: '—' }}</span></div>
            @if($d_course)
            <div class="row"><span class="label">Course</span><span class="value">{{ $d_course }}</span></div>
            @endif
            @if($d_dob)
            <div class="row"><span class="label">Date of Birth</span><span class="value">{{ $d_dob }}</span></div>
            @endif
            @if($d_session)
            <div class="row"><span class="label">Session / Year</span><span class="value">{{ $d_session }}</span></div>
            @endif
            @if($d_institute)
            <div class="row"><span class="label">Institute</span><span class="value">{{ $d_institute }}</span></div>
            @endif
        </div>

        <div class="qr-wrap">
            <img src="{{ $qrSrc }}" alt="QR Code">
            <p>Scan to verify enrollment</p>
        </div>
    </div>
</body>
</html>
