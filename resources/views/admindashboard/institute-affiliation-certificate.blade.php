<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Affiliation Certificate - {{ $institute->institute_name }}</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin:0; padding:0; }
  body { background:#ddd; display:flex; flex-direction:column; justify-content:center; align-items:center; min-height:100vh; font-family:'Montserrat',sans-serif; padding:20px; }

  /* A4 landscape true-size page wrapper: 297mm x 210mm, fits any screen without stretch */
  .cert-page {
    width: min(90vw, 1123px);   /* 1123px = 297mm at 96dpi, real A4-landscape px */
    aspect-ratio: 297 / 210;
    overflow: hidden;
    position: relative;
    box-shadow:0 10px 30px rgba(0,0,0,.3);
  }
  .cert {
    position:absolute; top:0; left:0;
    width:1492px; height:1054px;
    background-image:url('{{ asset("assets/images/afflication.jpg") }}'); background-size:cover;
    color:#111;
    transform-origin: top left;
    transform: scale(var(--s, 0.7527));
  }
  .abs { position:absolute; }
  .maroon { color:#7a0e0e; }
  .green { color:#155724; }
  .gold { color:#b8860b; }

  .watermark {
    position:absolute;
    top:50%;left:50%;
    width:520px;height:520px;
    transform:translate(-50%,-50%);
    opacity:.07;
    z-index:0;
    pointer-events:none;
    display:flex;align-items:center;justify-content:center;
  }
  .watermark img { width:100%; height:100%; object-fit:contain; }

  .logo-badge { top:150px; left:135px; width:230px; height:230px; border-radius:50%; background:#fff;
    border:5px solid #b8860b; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,.15); }
  .logo-badge img { width:253px; height:237px; object-fit:contain; border-radius:50%; }

  .head-center { top:110px; left:300px; width:850px; text-align:center;padding-left:90px }
  .head-center h1 { font-size:33px; font-weight:800; letter-spacing:.3px; }
  .head-center h2 { font-size:16px; font-weight:600; margin-top:6px; }
  .head-center .reg { font-size:12.5px; font-weight:600; margin-top:14px; line-height:1.5; color:#111; }
  .head-center .contactline { font-size:14px; font-weight:600; margin-top:6px; }
  .head-center .contactline i { margin:0 6px 0 14px; color:#7a0e0e; }
  .head-center .contactline i:first-child { margin-left:0; }

  .head-right { top:180px; right:95px; width:230px; text-align:center; }
  .head-right .meta { font-size:14.5px; font-weight:700; }
  .head-right .meta .lbl { color:#111; }
  .head-right .meta .val { color:#7a0e0e; text-decoration:underline dotted; }
  .head-right .qr-wrap { margin-top:px; display:flex; flex-direction:column; align-items:center; }
  .head-right .qr-wrap img { width:130px; height:130px; border:2px solid #7a0e0e; padding:3px; background:#fff; border-radius:6px; }
  .head-right .qr-wrap span { margin-top:6px; font-size:13px; font-weight:700; color:#111; }

  .banner-wrap { top:312px; left:0; width:100%; text-align:center;padding-left:50px }
  .banner {
    display:inline-block; position:relative; background:linear-gradient(#8a1010,#5c0a0a); color:#fff;
    border:3px solid #b8860b; border-radius:26px; padding:14px 60px; box-shadow:0 4px 10px rgba(0,0,0,.25);
  }
  .banner h3 { font-size:32px; font-weight:800; letter-spacing:3px; }
  .banner .flourish { position:absolute; top:50%; transform:translateY(-50%); font-size:22px; color:#e8c15a; }
  .banner .flourish.l { left:16px; } .banner .flourish.r { right:16px; }

  .certify-wrap { top:395px; left:0; width:100%; text-align:center;padding-left:50px }
  .certify-line { font-size:30px; color:#155724; font-family:'Poppins',sans-serif; font-weight:600; font-style:italic; }
  .recipient-name { font-size:42px; font-weight:800; color:#7a0e0e; margin-top:0px; letter-spacing:.5px; font-family:'Montserrat',sans-serif; }
  /* Centered like the name, but capped in width so long addresses never touch
     the certificate border; extra text wraps onto the next line(s). */
  .recipient-address { font-size:18px; font-weight:600; color:#155724; margin:6px auto 0; font-family:'Montserrat',sans-serif; text-align:center; max-width:970px; }
  .ornament { margin:8px auto 0; width:380px; height:16px; position:relative; }
  .ornament:before, .ornament:after { content:""; position:absolute; top:50%; width:150px; height:2px; background:#b8860b; }
  .ornament:before { left:0; } .ornament:after { right:0; }
  .ornament .dot { position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); width:9px; height:9px; border-radius:50%; background:#b8860b; }
  .affil-detail { margin-top:5px; font-size:19px; line-height:1.7; font-family:'Montserrat',sans-serif; }
  .affil-detail strong { color:#7a0e0e; }

  .details { top:708px; left:235px; width:940px; display:grid; grid-template-columns:1fr 1fr; column-gap:60px; font-size:15px; color:#14532d; font-weight:600;padding-left:50px }
  .details .col p { margin-bottom:9px; }
  /* Left-column rows get a line box that reaches the divider (823px) so the value
     stays on the label's line until it would touch the divider, then wraps below
     the ':' (aligned to the value start) instead of crossing it. */
  .details .col:first-child p { width:533px; }
  /* Right column keeps its original non-wrapping behavior untouched. */
  .details .col:last-child p { white-space:nowrap; }
  .details .col .lbl { display:inline-block; width:190px; color:#14532d; vertical-align:top; }
  /* Dynamic values wrap before the divider: keep label + ':' on the first line,
     continue the value on the next line(s) indented to the value start (after ':'). */
  .details .col .val { color:#111; font-weight:600; display:inline-block; max-width:330px; vertical-align:top; }
  .details-divider { top:695px; left:823px; width:1px; height:160px; background:#c9a86a; }

  .barcode-wrap { position:absolute; bottom:125px; left:150px; width:340px; text-align:center; z-index:3; }
  .barcode-wrap img { height:40px; width:100%; }
  .barcode-wrap .barcode-label { font-size:10px; font-weight:600; color:#7a0e0e; margin-bottom:4px; }

  .sig-wrapper { position:absolute; bottom:130px; right:100px; width:260px; text-align:center; z-index:3; }
  .sig-item { padding:0 10px; }
  .sig-stamp-wrap {
    position:relative;
    display:flex;
    flex-direction:column;
    align-items:center;
    min-height:80px;
    width:100%;
  }
  .sig-stamp-wrap .stamp-display{
    max-width:150px;
    max-height:140px;
    object-fit:contain;
    opacity:.85;
  }
  .sig-stamp-wrap .stamp-placeholder{
    width:80px;height:80px;
    border-radius:50%;
    border:2px dashed #7a0e0e;
    display:flex;align-items:center;justify-content:center;
    margin:0 auto;
    text-align:center;
    font-size:7.5px;
    font-weight:700;
    color:#7a0e0e;
    line-height:1.2;
    padding:4px;
  }
  .sig-stamp-wrap .sign-display{
    position:absolute;
    bottom:34px;
    max-height:64px;
    max-width:142px;
    object-fit:contain;
    z-index:2;
  }
  .sig-stamp-wrap .sign-placeholder{
    position:absolute;
    bottom:30px;
    z-index:2;
  }
  .sig-line { border-top:1.5px solid #999; margin:-5px auto 6px; width:80%; }
  .sig-name { font-size:13.5px; font-weight:800; color:#7a0e0e; font-family:'Montserrat',sans-serif; }
  .sig-title { font-size:11.5px; font-weight:600; color:#333; margin-top:2px; line-height:1.3; font-family:'Montserrat',sans-serif; }

  /* Accreditation / partner logos — a vertical column down the LEFT side (below
     the main badge), using the empty left-side space. Kept narrow (right edge
     well left of the details column at x305) so it never overlaps the text.
     Transparent PNG variants blend with the background (no white boxes). */
  .accreditations { top:398px; left:92px; width:230px; z-index:3; }
  .accred-col { display:flex; flex-direction:column; align-items:center; gap:20px; }
  .accred-col img { width:95px; height:auto; max-height:95px; object-fit:contain; }

  .no-print { display: flex; justify-content: center; gap: 10px; margin: 15px 0; z-index: 100; position: relative; }
  .no-print button { padding: 10px 30px; font-size: 16px; border: none; border-radius: 5px; cursor: pointer; background-color: {{ brand('primary', '#7A0202') }}; color: white; font-weight: 600; transition: all 0.3s ease; }
  .no-print button:hover { background-color: #a00202; transform: scale(1.05); }
  .no-print button.btn-download { background-color: #f59b29; }
  .no-print button.btn-download:hover { background-color: #d4851e; }

  @media print {
    @page { size: 297mm 210mm; margin: 0; }
    body { background: none; padding: 0; }
    .cert-page { width: 297mm; height: 210mm; aspect-ratio: unset; box-shadow: none; }
    .cert { transform: scale(0.7527); }
    .no-print { display: none !important; }
  }
</style>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<script>
function downloadImage() {
    var container = document.querySelector("#certificate-download");
    var instituteName = "{{ $institute->institute_name }}";
    var liveScale = container.style.getPropertyValue('--s');
    container.style.setProperty('--s', 1);
    html2canvas(container, {
        useCORS: true,
        width: 1492,
        height: 1054,
        x: 0,
        y: 0,
        scale: 2
    }).then(function(canvas) {
        container.style.setProperty('--s', liveScale || '');
        var link = document.createElement("a");
        link.download = instituteName + "-Affiliation-Certificate.jpg";
        link.href = canvas.toDataURL('image/jpeg', 1.0);
        link.click();
    }).catch(function(error) {
        container.style.setProperty('--s', liveScale || '');
        console.error("Error capturing the image: ", error);
    });
}
function printCertificate() {
    var pageContents = document.querySelector("#cert-page").outerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = pageContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}
</script>
</head>
<body>

<div class="cert-page" id="cert-page">
<div class="cert" id="certificate-download">

  <div class="abs watermark">
    <img src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ org_short('GAHSC') }} Logo Watermark">
  </div>

  <div class="abs logo-badge">
    <img src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ org_short('GAHSC') }} Logo">
  </div>

  <div class="abs head-center maroon">
    <div>
                            <h5 class="card-title text-uppercase text-center main-font mb-0" style="font-size: 45px; font-weight: 800 !important;">GLOBE ALLIED</h5>
                            <p style="background-color: #F59B29; font-size: 38px; font-weight: 800 !important;border-radius: 25px;" class="card-text text-uppercase rounded-pill py-1 px-2 main-font">HEALTHCARE SKILL COUNCIL</p>
                        </div>
    <h2 class="green">(A Global Autonomous Body for Healthcare Education & Skills Development)</h2>
    @php
        $adminInfo = \App\Models\AdminInfo::first();
        $regAddress = ($adminInfo && $adminInfo->is_active && $adminInfo->address) ? $adminInfo->address : '248, Global Education House, 2nd Floor, Sector-12, Dwarka, New Delhi - 110075, India';
        $website = ($adminInfo && $adminInfo->is_active && $adminInfo->website) ? $adminInfo->website : 'www.gahsc.org';
        $email = ($adminInfo && $adminInfo->is_active && $adminInfo->email) ? $adminInfo->email : 'info@gahsc.org';
        $phone = ($adminInfo && $adminInfo->is_active && $adminInfo->phone) ? $adminInfo->phone : '+91 844 844 0444';
    @endphp
    <div class="reg" style="color:#111;">Registered Office : {{ $regAddress }}</div>
    <div class="contactline" style="color:#111;">
      <i class="fa-solid fa-globe"></i>{{ $website }}
      <i class="fa-regular fa-envelope"></i>{{ $email }}
      <i class="fa-solid fa-phone"></i>{{ $phone }}
    </div>
  </div>

  <div class="abs head-right">
    @php
        $qrText = url('verify/institute-document/' . ($document->qr_token ?? $institute->institute_code));
    @endphp
    <div class="qr-wrap">
      <img src="https://quickchart.io/qr?text={{ urlencode($qrText) }}&size=150" alt="QR">
      <span>Scan to Verify</span>
    </div>
  </div>

  <div class="abs banner-wrap">
    <div class="banner">
      <span class="flourish l">❖</span>
      <h3>AFFILIATION CERTIFICATE</h3>
      <span class="flourish r">❖</span>
    </div>
  </div>

  <div class="abs certify-wrap">
    <div class="certify-line">This is to Certify that</div>
    <div class="recipient-name">{{ strtoupper($institute->institute_name) }}</div>
    @if($institute->institute_address)
    <div class="recipient-address">{{ $institute->institute_address }}</div>
    @endif
    <div class="ornament"><div class="dot"></div></div>
    <div class="affil-detail">
      is hereby granted affiliation by<br>
      <strong>{{ org_name('GLOBE ALLIED HEALTHCARE SKILL COUNCIL') }}</strong><br>
      to conduct the approved Allied Healthcare &amp; Paramedical Courses<br>
      as per the rules, regulations and norms of the Council.
    </div>
  </div>

  @php
    $affiliationDate = $institute->institute_date ? \Carbon\Carbon::parse($institute->institute_date)->format('d-m-Y') : '—';
    $validFrom = $institute->institute_date ? \Carbon\Carbon::parse($institute->institute_date)->format('d-m-Y') : '—';
    $validTo = $institute->institute_end_date ? \Carbon\Carbon::parse($institute->institute_end_date)->format('d-m-Y') : '—';
    $certNo = $document->certificate_no ?? ('' . org_short('GAHSC') . '/AF/') . date('Y') . '/' . ($institute->institute_code ?? '000000');
    // Ticked affiliation values (fall back to defaults when nothing selected)
    $affilGroups = $affiliationGroups ?? collect();
    $affilType = ($affilGroups['affiliation_type'] ?? collect())->implode(' / ');
    $affilScope = ($affilGroups['scope_of_affiliation'] ?? collect())->implode(' / ');
    $affilLevel = ($affilGroups['level_of_courses'] ?? collect())->implode(' / ');
    $affilType = $affilType ?: 'Regular';
    $affilScope = $affilScope ?: 'Paramedical & Allied Healthcare Courses';
    $affilLevel = $affilLevel ?: 'Certificate / Diploma / Advanced Diploma';
    @endphp
  <div class="abs details">
    <div class="col">
      <p><span class="lbl">Centre Code</span> : <span class="val">{{ $institute->institute_code ?? '—' }}</span></p>
      <p><span class="lbl">Affiliation Type</span> : <span class="val">{{ $affilType }}</span></p>
      <p><span class="lbl">Scope of Affiliation</span> : <span class="val">{{ $affilScope }}</span></p>
      <p><span class="lbl">Level of Courses</span> : <span class="val">{{ $affilLevel }}</span></p>
      <p><span class="lbl">Medium of Instruction</span> : <span class="val">English</span></p>
    </div>
    <div class="col">
      <p><span class="lbl">Validity</span> : <span class="val">{{ $validFrom }} to {{ $validTo }}</span></p>
      <p><span class="lbl">Date of Issue</span> : <span class="val">{{ date('d-m-Y') }}</span></p>
      <p><span class="lbl">Certificate No.</span> : <span class="val">{{ $certNo }}</span></p>
      <p><span class="lbl">Serial No.</span> : <span class="val">{{ $document->serial_no ?? '—' }}</span></p>
      <p><span class="lbl">Affiliation Granted On</span> : <span class="val">{{ $affiliationDate }}</span></p>
    </div>
  </div>
  <div class="abs details-divider"></div>

  <div class="abs barcode-wrap">
    <img src="https://quickchart.io/barcode?type=code39&text={{ $document->barcode_value ?? $institute->institute_code }}" alt="barcode">
  </div>

  @php
    // ===== Director signature base64 (from Add Sign modal) =====
    // Try both the app storage path and the public/storage copy (the two can
    // drift apart on this server, and some signs only exist in one of them).
    $directorSigBase64 = null;
    if ($sign && $sign->director_academics) {
        foreach ([storage_path('app/public/' . $sign->director_academics), public_path('storage/' . $sign->director_academics)] as $sigPath) {
            if (is_file($sigPath)) {
                $ext = strtolower(pathinfo($sigPath, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
                $directorSigBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($sigPath));
                break;
            }
        }
    }
    // ===== Stamp base64 (same dual-path lookup) =====
    $stampBase64 = null;
    if ($sign && $sign->stamp_pic) {
        foreach ([storage_path('app/public/' . $sign->stamp_pic), public_path('storage/' . $sign->stamp_pic)] as $stampPath) {
            if (is_file($stampPath)) {
                $ext = strtolower(pathinfo($stampPath, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
                $stampBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($stampPath));
                break;
            }
        }
    }
  @endphp
  <div class="abs sig-wrapper">
    <div class="sig-item">
      <div class="sig-stamp-wrap">
        @if($stampBase64)
          <img src="{{ $stampBase64 }}" class="stamp-display" alt="Stamp">
        @else
          <div class="stamp-placeholder">GLOBE ALLIED<br>HEALTHCARE<br>SKILL COUNCIL</div>
        @endif
        @if($directorSigBase64)
          <img src="{{ $directorSigBase64 }}" class="sign-display" alt="Signature">
        @else
          <div class="sign-placeholder">
            <span style="font-size:12px;color:#999;">No signature</span>
          </div>
        @endif
      </div>
      <div class="sig-line"></div>
      <div class="sig-name">AUTHORISED SIGNATORY</div>
      <div class="sig-title">{{ org_name('Globe Allied Healthcare Skill Council') }}</div>
    </div>
  </div>

  <div class="abs accreditations">
    <div class="accred-col">
      <img src="{{ asset('assets/images/skillbg.png') }}" alt="United State Digital University, USA">
      <img src="{{ asset('assets/images/isobg.png') }}" alt="Global Certification Corporation, UK">
      <img src="{{ asset('assets/images/ncvetbg.png') }}" alt="Global Skill Certification Council, UK">
    </div>
  </div>

</div>
</div>

<script>
  (function() {
    var page = document.getElementById('cert-page');
    var cert = document.getElementById('certificate-download');
    function resize() {
      var s = page.getBoundingClientRect().width / 1492;
      cert.style.setProperty('--s', s);
    }
    new ResizeObserver(resize).observe(page);
    window.addEventListener('load', resize);
  })();
</script>

<div class="no-print">
    <button type="button" onclick="printCertificate()">🖨️ Print</button>
    <button type="button" class="btn-download" onclick="downloadImage()">⬇️ Download</button>
</div>

</body>
</html>