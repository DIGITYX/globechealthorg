<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ org_name('Globe Allied Healthcare Skill Council') }} - Student ID Card (22-26)</title>
    {{-- Project font (same as the admin panel: Montserrat) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #e0e0e0;
            font-family: "Montserrat", 'Segoe UI', Arial, sans-serif;
        }

        /* Main Card Container - matches id-card-bg.png proportions */
        .id-card {
            width: 435px;
            height: 680px;
            position: relative;
            background-image: url('{{ asset("assets/images/id-card-bg.png") }}');
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
        }

        /* ===== HEADER SECTION (Top Orange Area) ===== */
        .header {
            position: relative;
            padding: 18px 22px 0 22px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .logo {
            width: 82px;
            height: 82px;
            flex-shrink: 0;
        }

        .logo img {
            width: 100%;
            height: auto;
            max-height: 100%;
            /* height:auto (not height:100% + object-fit) — html2canvas ignores
               object-fit and stretches the logo to fill the square box, making it
               look horizontally extended in the JPG. Natural aspect fixes it. */
            opacity: 0.92;
        }

        .header-text {
            flex: 1;
            padding-top: 3px;
            text-align: center;
            margin-left: 68px;
        }

        .globe-allied {
            font-size: 15px;
            font-weight: 700;
            color: rgba(120, 20, 20, 0.92);
            margin-bottom: 3px;
            line-height: 1;
        }

        .healthcare-pill {
            display: inline-block;
            background-color: rgba(255, 230, 150, 0.78);
            padding: 4px 9px;
            border-radius: 28px;
            white-space: nowrap;
        }

        .healthcare-pill span {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: -0.2px;
            color: rgba(120, 20, 20, 0.9);
        }

        /* ===== PHOTO SECTION (Centered in white curve area) ===== */
        .photo-area {
            display: flex;
            justify-content: center;
            padding: 10px 22px 6px 22px;
        }

        .photo-circle {
            width: 142px;
            height: 134px;
            border-radius: 50%;
            border: 4px solid rgba(140, 25, 25, 0.75);
            padding: 4px;
            background-color: rgba(255, 255, 255, 0.15);
            overflow: hidden;
        }

        .photo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .photo-circle .no-photo {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(120, 20, 20, 0.55);
            font-size: 11px;
            font-weight: 700;
        }

        /* ===== STUDENT DETAILS SECTION ===== */
        .details {
            padding: 8px 0px 0px 32px;
        }

        .name-row {
            margin-bottom: 8px;
            padding-left: 3px;
        }
        .value{
            margin-left:8px;
            font-weight: 600;
        }

        .name-row .label {
            font-size: 18px;
            font-weight: 800;
            color: rgba(130, 22, 22, 0.92);
        }

        .name-row .value {
            font-size: 18px;
            font-weight: 800;
            color: rgba(130, 22, 22, 0.95);
        }

        .info-row {
            display: flex;
            align-items: baseline;
            margin-bottom: 5px;
            padding: 0 3px;
            gap: 6px;
        }

        .info-label {
            font-size: 13.5px;
            font-weight: 700;
            color: rgba(130, 22, 22, 0.88);
            min-width: 140px;
            flex-shrink: 0;
        }

        .info-value {
            font-size: 11.5px;
            font-weight: 600;
            color: rgba(70, 18, 18, 0.85);
            line-height: 1.4;
        }

        /* At most three lines (the text is also shortened in PHP, so the PNG export matches). */
        .address-value {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            padding-left: 4px;
        }

        /* ===== SIGNATURE & STAMP SECTION ===== */
        .signature-section {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 10px;
            margin-left: 73px;
        }

        .stamp-box {
            width: 72px;
            height: 72px;
            opacity: 0.88;
        }

        .stamp-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sign-box {
            text-align: center;
        }

        .sign-img {
            width: 95px;
            height: 48px;
            opacity: 0.82;
            margin-bottom: 2px;
        }

        .sign-img img {
            width: 82%;
            height: 100%;
            object-fit: contain;
        }

        .sign-text {
            font-size: 14.5px;
            font-weight: 600;
            color: rgba(60, 15, 15, 0.86);
            margin-top: -7px;
            margin-bottom: 11px;
        }

        /* ===== FOOTER SECTION (Bottom Orange Band) ===== */
        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 10px 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-label {
            font-size: 12px;
            font-weight: 600;
            color: rgba(55, 12, 12, 0.88);
            white-space: nowrap;
        }

        /* The (dynamic) head-office address wraps within the remaining footer width
           and is clamped to 2 lines, so the card design stays fixed no matter how
           long the admin's address is. */
        .footer-address {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: -0.2px;
            color: rgba(55, 12, 12, 0.84);
            line-height: 1.25;
            flex: 1;
            min-width: 0;
            white-space: normal;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        /* ===== PRINT: locks to a portrait ID-1 card (54 x 85.6 mm) ===== */
        .print-page{ width:auto; height:auto; }

        /* Print → one card-sized page that the 435x680px design fills edge to edge.
           The page height (84.4mm) matches the card's aspect (54 * 680/435), so the
           card fills it with no white strip. transform maps 435px → 54mm: 54mm is
           204.1px at 96dpi, so scale = 204.1/435 ≈ 0.4692. (The old 0.1241 treated
           54mm as 54px, printing the card at a quarter size in the corner.) */
        @media print {
            @page{
                size: 54mm 84.4mm;
                margin: 0;
            }
            html, body{
                margin:0; padding:0;
                width:54mm; height:84.4mm;
                display:block;
                background:transparent;
                -webkit-print-color-adjust:exact;
                print-color-adjust:exact;
            }
            .print-page{
                width:54mm; height:84.4mm;
                overflow:hidden;
                position:relative;
                background:transparent;
                -webkit-print-color-adjust:exact;
                print-color-adjust:exact;
            }
            .id-card{
                position:absolute;
                top:0; left:0;
                transform: scale(0.4692);
                transform-origin: top left;
                box-shadow:none;
                background-image: url('{{ asset("assets/images/id-card-bg.png") }}') !important;
                background-size:100% 100% !important;
                -webkit-print-color-adjust:exact;
                print-color-adjust:exact;
            }
            .btn-ctrl{ display:none !important; }
        }

        .btn-ctrl{
            position:fixed;
            bottom:20px;
            left:50%;
            transform:translateX(-50%);
            z-index:1000;
            display:flex;
            gap:10px;
        }
        .btn-ctrl button{
            padding:10px 22px;
            color:#fff;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:13px;
            font-weight:600;
            box-shadow:0 2px 10px rgba(0,0,0,.15);
        }
    </style>
@if(request()->boolean('embed'))
<style>
  .btn-ctrl{display:none!important;}
  html,body{background:transparent!important;}
  body{padding:10px!important;min-height:0!important;display:block!important;}
</style>
@endif
</head>
<body>

@php
// ===== Student photo base64 (try every storage location legacy students use) =====
$studentPhotoBase64 = null;
// Fallback public URL (works when the web server serves /storage but PHP cannot
// read the file directly, e.g. permission differences on production). Same
// convention as the admission list (oldStuFileUrl): files with a "studentdetails/"
// prefix live directly under /storage; legacy bare filenames live under
// /storage/old_student (with /storage/old_student_new as a fallback).
$studentPhotoUrl = null;
$studentPhotoUrlAlt = null;
if (!empty($student->old_profile_img)) {
    $photoFile = ltrim((string) $student->old_profile_img, '/');
    if (strpos($photoFile, 'studentdetails/') === 0) {
        $studentPhotoUrl = asset('storage/' . $photoFile);
    } else {
        $studentPhotoUrl = asset('storage/old_student/' . $photoFile);
        $studentPhotoUrlAlt = asset('storage/old_student_new/' . $photoFile);
    }
    $photoCandidates = [
        storage_path('app/public/' . $photoFile),
        storage_path('app/public/studentdetails/' . $photoFile),
        storage_path('app/public/old_student/' . $photoFile),
        storage_path('app/public/old_student_new/' . $photoFile),
        public_path('storage/' . $photoFile),
    ];
    foreach ($photoCandidates as $photoPath) {
        if (@is_file($photoPath) && @is_readable($photoPath)) {
            $ext = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));
            $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
            $studentPhotoBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(@file_get_contents($photoPath));
            break;
        }
    }
}

// ===== Student name (uppercase) =====
$studentName = strtoupper(trim((string) ($student->old_name ?? ''))) ?: '—';

// ===== Date of birth (dd-mm-yyyy) =====
$studentDob = !empty($student->old_dob) ? \Carbon\Carbon::parse($student->old_dob)->format('d-m-Y') : '—';

// ===== Student address =====
$addrParts = array_filter([
    $student->old_village ?? null,
    $student->old_post ?? null,
    $student->old_city ?? null,
    $student->old_district ?? null,
    $student->old_state ?? null,
    $student->old_zip ? ('- ' . $student->old_zip) : null,
], fn ($v) => $v !== null && trim((string) $v) !== '');
$studentAddress = implode(', ', $addrParts) ?: '—';
// Long addresses pushed Issue Date / Valid Upto under the red wave: keep it to about three lines.
$studentAddress = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $studentAddress), 115, '…');

// ===== Issue / Valid dates (resolved by the controller) =====
$issueDateFormatted = null;
if (!empty($issueDate)) {
    try {
        $issueDateFormatted = \Carbon\Carbon::parse($issueDate)->format('F Y');
    } catch (\Throwable $e) {
        $issueDateFormatted = '—';
    }
}
if (!$issueDateFormatted) {
    $issueDateFormatted = '—';
}

// ===== Director signature base64 (from Add Sign modal) =====
// Try both the app storage path and the public/storage copy (the two can
// drift apart on this server, and some signs only exist in one of them).
$directorSigBase64 = null;
if (!empty($director_signature)) {
    $sigCandidates = [
        storage_path('app/public/' . $director_signature),
        public_path('storage/' . $director_signature),
    ];
    foreach ($sigCandidates as $sigPath) {
        if (is_file($sigPath)) {
            $ext = strtolower(pathinfo($sigPath, PATHINFO_EXTENSION));
            $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
            $directorSigBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($sigPath));
            break;
        }
    }
}

// ===== Head office address (footer — matches the design) =====
// Address always comes from Admin Info when one is saved (independent of the
// is_active toggle), falling back to the default only when none is set. Raw
// address only — it WRAPS naturally inside the fixed footer (clamped to 2 lines
// in CSS). Forcing a <br> after every comma exploded a normal multi-comma
// address into many lines and broke the card layout.
$footerAddress = (($adminInfo ?? null) && !empty($adminInfo->address))
    ? $adminInfo->address
    : ('' . org_contact('address', 'Ground Floor Right Side Blk, 4 Debinibas Road, Dumdum') . ', Motijheel, Kolkata-700074');
@endphp

<div class="print-page">
<div class="id-card">

    <!-- HEADER: Logo (left) + Titles (right) -->
    <div class="header">
        <div class="logo">
            <img src="{{ brand_asset('assets/images/logo.png') }}" alt="Globe Allied Logo" onerror="this.style.display='none'">
        </div>
        <div class="header-text">
            <div class="globe-allied">GLOBE ALLIED</div>
            <div class="healthcare-pill">
                <span>HEALTHCARE SKILL COUNCIL</span>
            </div>
        </div>
    </div>

    <!-- PHOTO: Circular frame centered -->
    <div class="photo-area">
        <div class="photo-circle">
            @if($studentPhotoBase64)
                <img src="{{ $studentPhotoBase64 }}" alt="Student Photo">
            @elseif($studentPhotoUrl)
                <img src="{{ $studentPhotoUrl }}" alt="Student Photo"
                     data-alt="{{ $studentPhotoUrlAlt }}"
                     onerror="if(this.dataset.alt){this.src=this.dataset.alt;this.dataset.alt='';}else{this.outerHTML='<div class=&quot;no-photo&quot;>NO PHOTO</div>';}">
            @else
                <div class="no-photo">NO PHOTO</div>
            @endif
        </div>
    </div>

    <!-- DETAILS: Student information rows -->
    <div class="details">
        <!-- Student Name - larger, separate row -->
        <div class="name-row">
            <span class="label">Student Name </span><span class="value">:</span>
            <span class="value">{{ $studentName }}</span>
        </div>

        <!-- Info rows with label : value alignment -->
        <div class="info-row">
            <span class="info-label">Enrollment Number</span><span class="value">:</span>
            <span class="info-value"> {{ $student->enrollment_no ?? '—' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">D.o.b</span><span class="value">:</span>
            <span class="info-value">{{ $studentDob }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Blood Group</span><span class="value">:</span>
            <span class="info-value">{{ $student->old_blood_grp ?? '—' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Address</span><span class="value">:</span>
            <span class="info-value address-value">{{ $studentAddress }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Course</span><span class="value">:</span>
            <span class="info-value">{{ $student->old_course ?? '—' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Issue Date</span><span class="value">:</span>
            <span class="info-value">{{ $issueDateFormatted }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Valid Upto</span><span class="value">:</span>
            <span class="info-value">{{ $validUpto ?: '—' }}</span>
        </div>
    </div>

    <!-- SIGNATURE: Stamp (left) + Director Sign (right) -->
    <div class="signature-section">
        <div class="stamp-box">
            <img src="{{ asset('assets/images/stamp.png') }}" alt="Official Stamp" onerror="this.style.display='none'">
        </div>
        <div class="sign-box">
            <div class="sign-img">
                <img src="{{ asset('assets/images/sign-img.png') }}" alt="Director Signature">
            </div>
            <div class="sign-text">Director Sign...</div>
        </div>
    </div>

    <!-- FOOTER: Head Office Address at bottom -->
    <div class="footer">
        <span class="footer-label">Head Office Address :</span>
        <span class="footer-address">{{ $footerAddress }}</span>
    </div>

</div>
</div>

{{-- Controls --}}
<div class="btn-ctrl">
    <button onclick="window.print()" style="background:#1B3A5C;"><i class="fa-solid fa-print me-1"></i> Print</button>
    <button onclick="saveImage(this)" style="background:#28a745;"><i class="fa-solid fa-download me-1"></i> Save Image</button>
    <button onclick="window.close()" style="background:#6c757d;"><i class="fa-solid fa-xmark me-1"></i> Close</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
function saveImage(btn) {
    var card = document.querySelector('.id-card');
    var orig = btn.innerHTML;
    btn.innerHTML = 'Generating...';
    btn.disabled = true;
    // backgroundColor:null keeps the area outside the card's rounded corners transparent,
    // so the exported PNG is just the ID card (no square background box).
    html2canvas(card, { scale: 2, useCORS: true, allowTaint: true, backgroundColor: null, logging: false })
        .then(function(c) {
            var a = document.createElement('a');
            a.download = 'idcard-{{ $student->enrollment_no ?? 'student' }}.png';
            a.href = c.toDataURL('image/png');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            btn.innerHTML = orig;
            btn.disabled = false;
        }).catch(function() {
            alert('Could not generate image. Use Print instead.');
            btn.innerHTML = orig;
            btn.disabled = false;
        });
}

// Hide controls during print
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey && e.key === 'p') || (e.metaKey && e.key === 'p')) {
        var el = document.querySelector('.btn-ctrl');
        if (el) el.style.display = 'none';
        setTimeout(function() {
            if (el) el.style.display = '';
        }, 1000);
    }
});
</script>
@if(request()->boolean('download'))
<script>
  // Opened from the student portal's Download button: save the PNG once fonts and images are ready.
  window.addEventListener('load', function () {
    var go = function () { var b = document.querySelectorAll('.btn-ctrl button')[1]; if (b) saveImage(b); };
    (document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve()).then(function () { setTimeout(go, 400); });
  });
</script>
@endif
</body>
</html>
