<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Certificate - {{ $studentData->student_name }}</title>
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:#999; display:flex; flex-direction:column; justify-content:center; align-items:center; min-height:100vh; font-family:'Georgia',serif; }
  .cert {
    position:relative; width:876px; height:1238px;
    background-image:url('{{ asset('assets/images/ol-cerificate-body-bg.webp') }}'); background-size:cover; background-repeat:no-repeat;
    box-shadow:0 8px 24px rgba(0,0,0,.3);
  }
  .abs { position:absolute; }
  .maroon { color:#7a1010; }
  .black { color:#111; }
  .script { font-family:'Brush Script MT','Segoe Script',cursive; }
  .bold-val { font-family:'Verdana','Arial',sans-serif; }

  .sr-no { top:85px; left:83px; font-size:17px; font-weight:800; color:#111; letter-spacing:.5px; }

  .logo { top:82px; left:375px; width:122px; }

  .photo-box { top:77px; left:691px; width:112px; height:155px; border:2px solid #333; background:#fff; overflow:hidden; }
  .photo-box img { width:100%; height:100%; object-fit:cover; }

  /* curved heading */
  .curve-wrap { top:218px; left:60px; width:756px; height:150px; }
  .curve-wrap .arc { position:relative; width:100%; height:100%; }
  .curve-wrap .arc span { position:absolute; left:50%; top:0; transform-origin:0 820px;
    font-size:23px; font-weight:800; font-family:'Georgia',serif; color:#7a1010; }

  .sub-heading { top:317px; left:0; width:100%; text-align:center; font-size:14px; font-weight:700; color:#7a1010; letter-spacing:.3px; }

  .certificate-title { top:355px; left:0; width:100%; text-align:center; }
  .certificate-title span { font-size:30px; font-weight:800; font-style:italic; color:#7a1010; border-bottom:2px solid #7a1010; font-family:'Georgia',serif; }

  .recommend-line { top:461px; left:0; width:100%; text-align:center; font-size:30px; font-style:italic; color:#111; }

  .org-name { top:511px; left:0; width:100%; text-align:center; font-size:28px; font-weight:500; color:#7a1010; }

  .certify-that { top:550px; left:0; width:100%; text-align:center; font-size:32px; font-style:italic; color:#7a1010; }

  /* form rows */
  .row { position:absolute; left:108px; width:756px;font-size:28px; }
  .row .dline { border-bottom:2px dotted #706d6d; display:inline-block; position:relative; vertical-align:bottom; }
  .row .value { position:absolute; left:0; right:0; bottom:2px; text-align:center; font-size:15px; white-space:nowrap; }
  .row .cursive-tag { font-size:13.5px; }

  .row-name { top:600px; }
  .row-enrol { top:644px; }
  .row-course { top:686px; }
  .row-duration { top:732px; }
  .row-centre { top:772px; }
  .row-code { top:820px; }
  .row-month { top:865px; }
  .row-final { top:916px; width:100%; left:103px; text-align:left; font-size:28px; }

  .qr-box { top:990px; left:129px; width:112px; height:112px; }
  .qr-box img { width:100%; height:100%; }
  .barcode-box { top:120px; left:80px; width:200px; }
  .barcode-box img { width:100%; height:42px; display:block; }
  .barcode-box .barcode-number { font-size:12px; font-weight:bold; color:#000; letter-spacing:2px; text-align:center; margin-top:2px; }
  .date-issue { top:1128px; left:95px; font-size:15px; font-weight:600; color:#7a1010; }

  .stamp-box { top:975px; left:350px; width:132px; height:132px; }
  .stamp-box img { width:100%; height:100%; }

  .sig-box { top:1000px; left:520px; width:286px; text-align:center; }
  .sig-box .sig-img { font-family:'Brush Script MT',cursive; font-size:22px; color:#111; }
  .sig-box .sig-title { font-size:12px; font-weight:700; color:#453e83; line-height:1.7; }

  /* Print → exactly ONE A4 portrait page. The certificate is a fixed 876 x 1238px
     canvas (already A4's 1:1.414 ratio). The old rule set @page to that raw pixel
     size, so the PDF came out at a non-standard ~9.1in x 12.9in page instead of A4.
     Scale the whole canvas to A4 width with transform; 876px * 0.906 = 210mm,
     1238px * 0.906 = 296.8mm ≈ one A4 page. body is clipped to A4 so the unscaled
     876px box can't spill to a 2nd page. */
  @media print {
    @page { margin:0; size:A4 portrait; }
    html, body {
      margin:0; padding:0; background:#fff;
      display:block; width:210mm; height:297mm; overflow:hidden;
    }
    .cert {
      transform:scale(0.906);
      transform-origin:top left;
      box-shadow:none;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
    .no-print { display:none !important; }
  }
  .cert {
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  .btn { display:inline-block; padding:8px 20px; font-size:14px; font-family:Arial,sans-serif; cursor:pointer; border:none; border-radius:4px; text-decoration:none; }
  .btn-primary { background:#0d6efd; color:#fff; }
  .btn-primary:hover { background:#0b5ed7; }
  .btn-success { background:#198754; color:#fff; }
  .btn-success:hover { background:#157347; }
</style>
</head>
<body>

<div class="cert" id="printableArea">


  <div class="abs sr-no">SR. NO. {{ $studentData->serial_no ?? 'N/A' }}</div>

  <div class="abs barcode-box">
    @if(!empty($barcodeImg))
      {{-- Inline raster PNG: renders in browser, print AND the html2canvas JPG --}}
      <img src="data:image/png;base64,{{ $barcodeImg }}" alt="Barcode">
    @elseif(!empty($barcodeValue))
      <img src="https://quickchart.io/barcode?type=code128&text={{ urlencode($barcodeValue) }}" alt="Barcode">
    @endif
  </div>

  <img class="abs logo" src="{{ brand_asset('assets/images/old-logo.webp') }}" alt="RAHSC Logo">

  <div class="abs photo-box">
    @php
        $profileImg = $studentData->profile_image ?? '';
        $photoUrl = $profileImg
            ? (str_starts_with($profileImg, 'studentdetails/') ? asset('storage/' . $profileImg) : asset('storage/old_student/' . $profileImg))
            : 'https://placehold.co/112x132/ffffff/999999?text=Photo';
        $photoFallbackUrl = $profileImg
            ? asset('storage/old_student_new/' . $profileImg)
            : 'https://placehold.co/112x132/ffffff/999999?text=Photo';
    @endphp
    <img src="{{ $photoUrl }}" alt="Student Photo" onerror="this.onerror=null;if(this.src.indexOf('old_student_new')===-1){this.src='{{ $photoFallbackUrl }}'}else{this.style.display='none';this.insertAdjacentHTML('afterend','<i class=&quot;bi bi-person-circle text-secondary&quot; style=&quot;font-size:3rem;&quot;></i>')}">
  </div>

  <!-- curved heading -->
  <div class="abs curve-wrap">
    <div class="arc">
      <span style="transform:rotate(-20.8deg);">R</span>
      <span style="transform:rotate(-19.4deg);">u</span>
      <span style="transform:rotate(-18.2deg);">r</span>
      <span style="transform:rotate(-17.3deg);">a</span>
      <span style="transform:rotate(-16.3deg);">l</span>
      <span style="transform:rotate(-14.9deg);">A</span>
      <span style="transform:rotate(-13.5deg);">l</span>
      <span style="transform:rotate(-12.8deg);">l</span>
      <span style="transform:rotate(-12.1deg);">i</span>
      <span style="transform:rotate(-11.5deg);">e</span>
      <span style="transform:rotate(-10.4deg);">d</span>
      <span style="transform:rotate(-8.56deg);">H</span>
      <span style="transform:rotate(-7.1deg);">e</span>
      <span style="transform:rotate(-6.1deg);">a</span>
      <span style="transform:rotate(-5.1deg);">l</span>
      <span style="transform:rotate(-4.5deg);">t</span>
      <span style="transform:rotate(-3.7deg);">h</span>
      <span style="transform:rotate(-2.6deg);">c</span>
      <span style="transform:rotate(-1.6deg);">a</span>
      <span style="transform:rotate(-0.6deg);">r</span>
      <span style="transform:rotate(0.46deg);">e</span>
      <span style="transform:rotate(2.1deg);">S</span>
      <span style="transform:rotate(3.2deg);">k</span>
      <span style="transform:rotate(4.3deg);">i</span>
      <span style="transform:rotate(5.00deg);">l</span>
      <span style="transform:rotate(5.6deg);">l</span>
      <span style="transform:rotate(7.22deg);">&nbsp;</span>
      <span style="transform:rotate(7.1deg);">C</span>
      <span style="transform:rotate(8.3deg);">o</span>
      <span style="transform:rotate(9.36deg);">u</span>
      <span style="transform:rotate(10.4deg);">n</span>
      <span style="transform:rotate(11.5deg);">c</span>
      <span style="transform:rotate(12.4deg);">i</span>
      <span style="transform:rotate(13.1deg);">l</span>
      <span style="transform:rotate(14.3deg);">o</span>
      <span style="transform:rotate(15.5deg);">f</span>
      <span style="transform:rotate(17deg);">I</span>
      <span style="transform:rotate(17.8deg);">n</span>
      <span style="transform:rotate(19deg);">d</span>
      <span style="transform:rotate(20.2deg);">i</span>
      <span style="transform:rotate(21deg);">a</span>
    </div>
  </div>

  <div class="abs sub-heading">An Autonomous Institution Recognized by Government of India</div>

  <div class="abs certificate-title"><span>CERTIFICATE</span></div>

  
  @if(!empty($dupDoc))
    <style>
      /* The overlay seat is kept from the old design; the band itself is the
         shared duplicate note, so the wording can never drift. */
      .dup-band-wrap { position: absolute; top: 412px; left: 50%; transform: translateX(-50%); z-index: 61; }
      .dup-band-wrap .dup-gen-note { margin: 0 !important; border-radius: 0 0 6px 6px !important; }
    </style>
    <div class="dup-band-wrap">
        @include('verification._dup-gen-note', ['dupDoc' => $dupDoc])
    </div>
  @endif

  <div class="abs recommend-line script">Upon the recommendation of the Central Examination Board of Council,</div>

  <div class="abs org-name">Rural Allied Healthcare Skill Council of India</div>

  <div class="abs certify-that script">certify that</div>

  <!-- Mr/Mrs/Miss + Name -->
  <div class="row row-name">
    <span class="script">Mr. / Mrs. / Miss</span>
    <span class="dline" style="width:481px;">
      <span class="value bold-val black" style="font-size:22px;left:-105px;color:#7a1010;">{{ strtoupper($studentData->student_name ?? '') }}</span>
    </span>
  </div>

  <!-- Enrolment -->
  <div class="row row-enrol">
    <span class="script">Enrolment No.</span>
    <span class="dline" style="width:356px;">
      <span class="value bold-val maroon" style="font-size:22px;left:-12px;color:#7a1010;">{{ $studentData->enrollment_no ?? '' }}</span>
    </span>
    <span class="script">Has passed in the</span>
  </div>

  <!-- Course -->
  <div class="row row-course">
    <span class="dline" style="width:554px;">
      <span class="value bold-val maroon" style="font-size:19px;color:#7a1010;">{{ $studentData->course ?? '' }}</span>
    </span>
    <span class="script">&nbsp;Course of</span>
  </div>

  <!-- Duration / Grade -->
  <div class="row row-duration">
    <span class="dline" style="width:175px;">
    <span class="bold-val maroon" style="margin-left:30px;">{{ $studentData->duration ?? '' }}</span>
    </span>
    <span class="script">Duration Examination with</span>
    <span class="dline" style="width:75px;">
    <span class="bold-val maroon" style="margin-left:25px;">{{ $studentData->grade ?? 'N/A' }}</span>
    </span>
    <span class="script">Grade, at centre</span>
  </div>

  <!-- Centre name -->
  <div class="row row-centre">
    <span class="dline" style="width:670px; display:block; text-align:center;">
      <span class="value bold-val maroon" style="position:static;font-size:19px;color:#7a1010;">{{ $studentData->center_name ?? '' }}</span>
    </span>
  </div>

  <!-- Centre code -->
  <div class="row row-code">
    <span class="script">having the centre code</span>
    <span class="dline" style="width:306px;">
      <span class="value bold-val maroon" style="font-size:19px;color:#7a1010;">{{ $studentData->center_code ?? '' }}</span>
    </span>
    <span class="script">held in the month</span>
  </div>

  <!-- Month/Year -->
  <div class="row row-month">
    <span class="script">of</span>
    <span class="dline" style="width:322px;">
      <span class="value bold-val maroon" style="font-size:19px;color:#7a1010;">{{ $studentData->exam_month ?? '' }}</span>
    </span>
    <span class="script">Confirming to Skill Development</span>
  </div>

  <div class="abs row-final script black">Programme, Council awarded this certificate.</div>

  <div class="abs qr-box">
    @php
        // New documents scan to the public verify link; documents dated before
        // the legacy cutover keep the inline-data QR they were printed with.
        $qrText = app(\App\Services\DocumentAuthenticationService::class)->legacyQrUrl(
            $studentData->date_of_issue ?? null,
            'old',
            $studentData->enrollment_no ?? null,
            !empty($dupDoc) ? 'DP' : 'CT',
            !empty($dupDoc) ? $dupDoc->getTable() : null,
            !empty($dupDoc) ? (int) $dupDoc->getKey() : null,
            [
                'student_name' => $studentData->student_name ?? '',
                'course' => $studentData->course ?? '',
                'issue_date' => $studentData->date_of_issue ?? null,
            ],
            !empty($dupDoc)
        ) ?: 'NAME: ' . ($studentData->student_name ?? '') . ', ENROLLMENT NO: ' . ($studentData->enrollment_no ?? '') . ', COURSE: ' . ($studentData->course ?? '') . ', SR.NO: ' . ($studentData->serial_no ?? '') . ', DOB: ' . ($studentData->dob ?? '') . ', DATE OF ISSUE: ' . ($studentData->date_of_issue ? \Carbon\Carbon::parse($studentData->date_of_issue)->format('d-m-Y') : '');
    @endphp
    <img src="https://quickchart.io/qr?text={{ urlencode($qrText) }}" alt="QR Code">
  </div>
  <div class="abs date-issue">Date of Issue - {{ $studentData->date_of_issue ? \Carbon\Carbon::parse($studentData->date_of_issue)->format('d-m-Y') : '' }}</div>

  

  <img class="abs stamp-box" src="{{ asset('assets/images/old_stamp.png') }}" alt="Stamp">

  <div class="abs sig-box">
    <img class="sig-img" src="{{ asset('assets/images/old-sign.png') }}" alt="Signature" style="height:85px;">
    <div class="sig-line"></div>
    <div class="sig-title">Controller of Examination<br>Rural Allied Healthcare Skill Council of India</div>
  </div>

</div>

<div class="no-print" style="margin-top:20px; display:flex; gap:10px;">
  <button onclick="printCertificate()" class="btn btn-primary">🖨️ Print</button>
  <button onclick="downloadImage()" class="btn btn-success">⬇️ Download</button>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<script>
function printCertificate() {
    // The @media print rules hide the buttons and scale the canvas to one A4 page,
    // so a plain print keeps the exact design (no body-swap/reload hack).
    window.print();
}

function downloadImage() {
    var container = document.getElementById("printableArea");
    var studentName = "{{ $studentData->student_name ?? 'certificate' }}";
    html2canvas(container, {
        allowTaint: true,
        useCORS: true,
        scale: 3
    }).then(function(canvas) {
        var link = document.createElement("a");
        document.body.appendChild(link);
        link.download = studentName + "-certificate.jpg";
        link.href = canvas.toDataURL('image/jpeg', 1.0);
        link.target = '_blank';
        link.click();
    }).catch(function(error) {
        console.error("Error capturing the image: ", error);
    });
}
</script>

</body>
</html>
