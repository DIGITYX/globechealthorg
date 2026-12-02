<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ID Card - {{ $institute->institute_code ?? 'INSTITUTE' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;800;900&family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>

  :root{
    --maroon:#7A0C12;
    --maroon-dark:#5c090e;
    --green:#2E8B57;
    --gold:#F4B400;
    --orange:#F7931E;
    --brown:#8B5E3C;
    --cream:#FFFBF3;
    --grey:#e9e6e0;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  body{
    background:#d9d9d9;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    font-family:'Inter',sans-serif;
    padding:40px;
  }
  .card-root{
    position:relative;
    width:1000px;
    height:640px;
    background:linear-gradient(135deg,#fdfbfb 0%,#ebedee 100%);
    box-shadow:0 25px 60px rgba(0,0,0,.35);
    border-radius:2rem;
    overflow:hidden;
    border:6px solid #c59b27;
    flex-shrink:0;
  }

  /* Watermark - Admin logo larger in center */
  .watermark{
    position:absolute;
    top:50%;left:50%;
    width:400px;height:400px;
    transform:translate(-50%,-50%);
    opacity:.07;
    z-index:0;
    pointer-events:none;
    display:flex;align-items:center;justify-content:center;
  }
  .watermark img{
    width:100%;height:100%;
    object-fit:contain;
  }

  /* TOP SECTION */
  .top-section{
    display:flex;
    height:205px;
    position:relative;
    z-index:1;
  }

  /* Left logo bubble */
  .logo-area{
    width:230px;
    position:relative;
    flex-shrink:0;
  }
  .logo-arc-1{
    position:absolute;top:0;left:0;
    width:260px;height:253px;
    background:#6b0000;
    border-radius:0 0 100% 0;
    border-right:7px solid #c59b27;
    border-bottom:7px solid #c59b27;
    z-index:1;
  }
  .logo-arc-2{
    position:absolute;top:0;left:0;
    width:217px;height:220px;
    background:#c59b27;
    border-radius:0 0 100% 0;
    border-right:10px solid #fff;
    border-bottom:10px solid #fff;
    z-index:2;
  }
  .logo-arc-3{
    position:absolute;top:0;left:0;
    width:189px;height:200px;
    background:#6b0000;
    border-radius:0 0 100% 0;
    z-index:3;
  }
  .admin-logo-img{
    position:absolute;
    top:16px;left:16px;
    width:178px;height:178px;
    object-fit:contain;
    background:white;
    border-radius:50%;
    border:4px solid #c59b27;
    box-shadow:0 4px 16px rgba(0,0,0,.18);
    z-index:10;
  }

  /* Center title */
  .title-area{
    flex:1;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:flex-start;
    padding-top:52px;
    padding-left:13px;
    padding-right:4px;
    z-index:5;
    margin-left:-8px;
  }
  .org-name-1{
    font-size:21px;
    font-weight:900;
    color:#7b0000;
    text-transform:uppercase;
    line-height:1.1;
    font-family:'Montserrat',sans-serif;
    text-shadow:1px 1px 0 rgba(0,0,0,.08);
    letter-spacing:.01em;
  }
  .org-abbr{
    font-size:30px;
    font-weight:700;
    color:#004d00;
    font-family:'Montserrat',sans-serif;
    letter-spacing:.04em;
    margin-top:2px;
  }
  .org-tagline{
    font-size:13px;
    font-weight:500;
    color:#1a1a1a;
    text-align:center;
    line-height:1.4;
    margin-top:5px;
    padding:0 10px;
    font-family:'Poppins',sans-serif;
  }

  /* Right contact */
  .contact-area{
    width:350px;
    flex-shrink:0;
    position:relative;
    z-index:5;
  }
  .contact-area::before{
    content:"";
    position:absolute;
    top:68px;bottom:14px;left:0;
    width:1.5px;
    background:rgba(248,121,3,.726);
  }
  .top-ribbon-bar{
    position:absolute;top:0;right:0;
    width:330px;height:50px;
    background:linear-gradient(to right,#6b0000,#930000);
    border-bottom-left-radius:50px;
    border-bottom:4px solid #c59b27;
    border-left:4px solid #c59b27;
    display:flex;align-items:center;justify-content:center;
    box-shadow:0 3px 10px rgba(0,0,0,.2);
  }
  .top-ribbon-label{
    color:#fff;
    font-size:18px;
    font-weight:900;
    letter-spacing:.06em;
    font-family:'Montserrat',sans-serif;
    white-space:nowrap;
  }
  .contact-table{
    margin-top:60px;
    padding-left:18px;
    padding-right:8px;
  }
  .contact-table table{width:100%;border-collapse:separate;border-spacing:0 7px;}
  .contact-table td{font-size:12.5px;font-weight:500;color:#1a1a1a;}
  .icon-badge{
    background-color:#7b0000;
    color:white;
    border-radius:50%;
    width:22px;height:22px;
    display:inline-flex;align-items:center;justify-content:center;
    font-size:10px;
    flex-shrink:0;
  }
  .contact-td-icon{width:30px;padding-top:1px;}
  .contact-td-text{line-height:1.4;}
  /* Keep the (dynamic) address inside a fixed footprint so the card design never
     shifts, whatever the admin types: wrap words, break overly long tokens, and
     cap at 3 lines. */
  .contact-td-text .addr-text{
    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;
    overflow:hidden;
    word-break:break-word;
    overflow-wrap:anywhere;
  }

  /* MIDDLE SECTION */
  .middle-section{
    display:flex;
    height:305px;
    padding:10px 20px 0 20px;
    position:relative;
    z-index:2;
  }

  /* Photo - Head Pic */
  .photo-col{
    width:225px;
    flex-shrink:0;
    padding-top:4px;
  }
  .photo-frame{
    width:215px;
    height:270px;
    border:5px solid #c59b27;
    border-radius:1.4rem;
    overflow:hidden;
    background:white;
    padding:4px;
    box-shadow:0 4px 14px rgba(0,0,0,.12);
  }
  .photo-frame img{
    width:100%;height:100%;
    object-fit:cover;
    border-radius:.9rem;
  }
  .photo-frame .no-photo{
    width:100%;height:100%;
    background:#e5e2dc;
    display:flex;align-items:center;justify-content:center;
    border-radius:.9rem;
  }

  /* Centre details */
  .details-col{
    flex:1;
    padding:0 18px;
    display:flex;
    flex-direction:column;
  }
  .ribbon-banner-wrap{
    display:flex;justify-content:center;
    margin-bottom:12px;
    margin-top:6px;
  }
  .ribbon-banner{
    position:relative;
    background:linear-gradient(to bottom,#7b0000,#4a0000);
    color:white;
    padding:6px 36px;
    font-size:16px;
    font-weight:800;
    display:inline-block;
    letter-spacing:.06em;
    text-transform:uppercase;
    border-top:2px solid #c59b27;
    border-bottom:2px solid #c59b27;
    font-family:'Montserrat',sans-serif;
    white-space:nowrap;
  }
  .ribbon-banner::before{
    content:"";
    position:absolute;
    left:-18px;top:-2px;
    width:0;height:0;
    border-top:20px solid transparent;
    border-bottom:20px solid transparent;
    border-right:18px solid #4a0000;
  }
  .ribbon-banner::after{
    content:"";
    position:absolute;
    right:-18px;top:-2px;
    width:0;height:0;
    border-top:20px solid transparent;
    border-bottom:20px solid transparent;
    border-left:18px solid #4a0000;
  }
  .centre-name{
    font-size:19px;
    font-weight:900;
    color:#004d00;
    text-transform:uppercase;
    letter-spacing:.04em;
    font-family:'Montserrat',sans-serif;
    margin-bottom:10px;
  }
  .details-table{width:100%;border-collapse:separate;border-spacing:0 7px;}
  .details-table td{font-size:13px;font-weight:500;color:#1a1a1a;}
  .details-table td.label-col{width:130px;font-weight:600;}
  .details-table td.sep-col{width:18px;text-align:center;}
  .details-table td.val-maroon{color:#7b0000;font-weight:900;font-size:14px;}

  /* QR + Sign col */
  .qr-col{
    width:175px;
    flex-shrink:0;
    display:flex;
    flex-direction:column;
    align-items:center;
    padding-top:4px;
    padding-right:4px;
  }
  .qr-frame{
    width:135px;height:135px;
    border:3px solid #7b0000;
    border-radius:12px;
    background:white;
    box-shadow:0 3px 10px rgba(0,0,0,.1);
    overflow:hidden;
  }
  .qr-frame img{width:100%;height:100%;border-radius:8px;}
  .qr-verify{
    font-size:13px;font-weight:700;
    color:#004d00;
    margin-top:8px;
    margin-bottom:10px;
  }

  /* Signature + Stamp in QR column */
  .sig-area{
    display:flex;flex-direction:column;
    align-items:center;
    margin-top:auto;
    width:100%;
  }
  .sig-stamp-wrap{
    position:relative;
    display:flex;
    flex-direction:column;
    align-items:center;
    min-height:80px;
    width:100%;
  }
  .sig-stamp-wrap .stamp-display{
    max-width:100px;
    max-height:80px;
    object-fit:contain;
    opacity:.85;
  }
  .sig-stamp-wrap .stamp-placeholder{
    width:80px;height:80px;
    border-radius:50%;
    border:2px dashed #7b0000;
    display:flex;align-items:center;justify-content:center;
    margin:0 auto;
    text-align:center;
    font-size:7.5px;
    font-weight:700;
    color:#7b0000;
    line-height:1.2;
    padding:4px;
  }
  .sig-stamp-wrap .sign-display{
    position:absolute;
    bottom:22px;
    max-height:38px;
    max-width:120px;
    object-fit:contain;
    z-index:2;
  }
  .sig-stamp-wrap .sign-placeholder{
    position:absolute;
    bottom:30px;
    z-index:2;
  }
  .sig-line{
    width:90%;
    border-top:1.5px solid #7b0000;
    margin-bottom:4px;
    position:relative;
    z-index:1;
  }
  .sig-label{
    font-size:12px;font-weight:700;
    color:#7b0000;text-align:center;
  }
  .sig-org{
    font-size:10px;font-weight:500;
    color:#1a1a1a;text-align:center;
    line-height:1.3;text-transform:uppercase;
    margin-top:2px;
  }

  /* FOOTER */
  .footer-section{
    position:absolute;
    bottom:0;left:0;right:0;
    height:100px;
    display:flex;
    align-items:flex-end;
    z-index:3;
  }
  .footer-left{
    width:282px;
    height:130px;
    position:relative;
    flex-shrink:0;
    overflow:hidden;
    align-self:flex-end;
  }
  .footer-logos{
    position:absolute;
    bottom:8px;
    left:20px;
    right:8px;
    display:flex;
    align-items:flex-end;
    z-index:5;
    gap:28px;
  }
  .footer-logos img{
    height:57px;
    width:auto;
    max-width:100%;
    max-height:57px;
    object-fit:contain;
    background: white;
    border-radius: 10px;
    padding: 2px;
  }
  .footer-left-arc{
    position:absolute;bottom:0;left:0;
    width:100%;height:80px;
    background:#6b0000;
    border-top-right-radius:38px;
    border-top:6px solid #c59b27;
    border-right:6px solid #c59b27;
    z-index:1;
  }
  .footer-center{
    flex:1;
    height:80px;
    position:relative;
    z-index:4;
    margin-left:-17px;
    margin-right:-30px;
  }
  .footer-center-bar{
    width:100%;
    height:100%;
    background:#004d00;
    border-top-left-radius:38px;
    border-top-right-radius:38px;
    border-top:6px solid #c59b27;
    border-left:6px solid #c59b27;
    border-right:6px solid #c59b27;
    display:flex;align-items:center;
    padding:0 40px;
    gap:14px;
  }
  .shield-badge{
    width:46px;height:54px;
    background:linear-gradient(to bottom,#f1c40f,#c59b27);
    clip-path:polygon(0 0,100% 0,100% 70%,50% 100%,0 70%);
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
  }
  .footer-center-text{
    color:white;
    font-size:14px;
    font-weight:800;
    letter-spacing:.04em;
    line-height:1.35;
    font-family:'Montserrat',sans-serif;
  }

  .footer-right{
    width:300px;
    height:80px;
    position:relative;
    z-index:3;
    flex-shrink:0;
  }
  .footer-right-bar{
    width:100%;
    height:100%;
    background:linear-gradient(to bottom,#f1c40f,#c59b27);
    border-top-left-radius:38px;
    border-top:6px solid #c59b27;
    border-left:6px solid #c59b27;
    display:flex;align-items:center;
    padding:0 12px 0 50px;
    gap:10px;
  }
  .footer-right-text{
    font-size:11px;
    font-weight:500;
    color:#111;
    line-height:1.45;
  }

  /* ===== PRINT SIZE: locks to standard ID-1 / card size ===== */
  .print-page{ width:auto; height:auto; }

  @media print {
    @page{
      /* page sized to exactly the scaled card (1000x640 * 0.3234) so it prints full-bleed */
      size: 85.6mm 54.76mm;
      margin: 0;
    }
    html, body{
      margin:0; padding:0;
      width:85.6mm; height:54.76mm;
      display:block;
      background:transparent;
      -webkit-print-color-adjust:exact;
      print-color-adjust:exact;
    }
    .print-page{
      width:85.6mm;
      height:54.76mm;
      overflow:hidden;
      position:relative;
      background:transparent;
      -webkit-print-color-adjust:exact;
      print-color-adjust:exact;
    }
    .card-root{
      position:absolute;
      top:0; left:0;
      transform: scale(0.3234);
      transform-origin: top left;
      box-shadow:none;
      border:none;
      border-radius:22px;
      background:linear-gradient(135deg,#fdfbfb 0%,#ebedee 100%);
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
</head>
<body>



@php
// ===== Director signature base64 (from Add Sign modal) =====
// Try both the app storage path and the public/storage copy (the two can
// drift apart on this server, and some signs only exist in one of them).
$directorSigBase64 = null;
if (!empty($director_signature)) {
    foreach ([storage_path('app/public/' . $director_signature), public_path('storage/' . $director_signature)] as $sigPath) {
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
if (!empty($official_stamp)) {
    foreach ([storage_path('app/public/' . $official_stamp), public_path('storage/' . $official_stamp)] as $stampPath) {
        if (is_file($stampPath)) {
            $ext = strtolower(pathinfo($stampPath, PATHINFO_EXTENSION));
            $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
            $stampBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($stampPath));
            break;
        }
    }
}

// ===== Head photo base64 =====
$headPicBase64 = null;
if (!empty($head_pic)) {
    $picPath = storage_path('app/public/' . $head_pic);
    if (file_exists($picPath)) {
        $ext = strtolower(pathinfo($picPath, PATHINFO_EXTENSION));
        $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
        $headPicBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($picPath));
    }
}

// ===== Institute logo base64 (for centre ID area) =====
$instLogoBase64 = null;
if (!empty($institute_logo)) {
    $logoPath = storage_path('app/public/' . $institute_logo);
    if (file_exists($logoPath)) {
        $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
        $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
        $instLogoBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
    }
}
@endphp

<div class="print-page">
<div class="card-root">

  <!-- Watermark - Admin logo in center bg -->
  <div class="watermark">
    <img src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ org_short('GAHSC') }} Logo Watermark">
  </div>

  <!-- TOP SECTION -->
  <div class="top-section">

    <!-- Logo Area - Admin {{ org_short('GAHSC') }} logo -->
    <div class="logo-area">
      <div class="logo-arc-1"></div>
      <div class="logo-arc-2"></div>
      <div class="logo-arc-3"></div>
      <img src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ org_short('GAHSC') }} Logo" class="admin-logo-img">
    </div>

    <!-- Title Area -->
    <div class="title-area">
      <div class="org-name-1">Globe Allied</div>
      <div class="org-name-1">Healthcare Skill Council</div>
      <p class="org-tagline">(A Global Autonomous Body for Healthcare<br>Education &amp; Skills Development)</p>
    </div>

    <!-- Contact Area -->
    <div class="contact-area">
      <div class="top-ribbon-bar"><span class="top-ribbon-label">SKILL CENTRE ID CARD</span></div>
      <div class="contact-table">
        <table>
@php
$useInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active) ? $adminInfo : null;
// Address always comes from Admin Info when one is saved (independent of the
// is_active toggle), falling back to the default only when none is set. Raw
// address only — it WRAPS naturally inside the fixed-width contact cell.
// (Previously a <br> was forced after every comma, so a normal multi-comma
// address exploded into many lines and broke the card layout.)
$instAddr = (isset($adminInfo) && $adminInfo && !empty($adminInfo->address))
    ? $adminInfo->address
    : '248, Global Education House, 2nd Floor, Sector-12, Dwarka, New Delhi - 110075, India';
$instWeb = $useInfo && $useInfo->website ? $useInfo->website : 'www.gahsc.org';
$instEmail = $useInfo && $useInfo->email ? $useInfo->email : 'info@gahsc.org';
$instPhone = $useInfo && $useInfo->phone ? $useInfo->phone : '+91 844 844 0444';
@endphp
          <tr>
            <td class="contact-td-icon"><div class="icon-badge"><i class="fa-solid fa-location-dot"></i></div></td>
            <td class="contact-td-text"><span class="addr-text">{{ $instAddr }}</span></td>
          </tr>
          <tr>
            <td class="contact-td-icon"><div class="icon-badge"><i class="fa-solid fa-globe"></i></div></td>
            <td class="contact-td-text">{{ $instWeb }}</td>
          </tr>
          <tr>
            <td class="contact-td-icon"><div class="icon-badge"><i class="fa-regular fa-envelope"></i></div></td>
            <td class="contact-td-text">{{ $instEmail }}</td>
          </tr>
          <tr>
            <td class="contact-td-icon"><div class="icon-badge"><i class="fa-solid fa-phone"></i></div></td>
            <td class="contact-td-text">{{ $instPhone }}</td>
          </tr>
        </table>
      </div>
    </div>
  </div>

  <!-- MIDDLE SECTION -->
  <div class="middle-section">

    <!-- Photo Column - Institute Head Pic -->
    <div class="photo-col">
      <div class="photo-frame">
        @if($headPicBase64)
          <img src="{{ $headPicBase64 }}" alt="Institute Head">
        @else
          <div class="no-photo">
            <svg width="200" height="250" viewBox="0 0 200 250">
              <rect width="200" height="250" fill="#e5e2dc"/>
              <circle cx="100" cy="90" r="50" fill="#b9b4ab"/>
              <path d="M20 250 Q100 150 180 250 Z" fill="#b9b4ab"/>
              <text x="100" y="230" text-anchor="middle" font-size="10" fill="#777" font-weight="600">NO PHOTO</text>
            </svg>
          </div>
        @endif
      </div>
    </div>

    <!-- Details Column -->
    <div class="details-col">
      <div class="ribbon-banner-wrap">
        <!-- <div class="ribbon-banner">Affiliated Centre</div> -->
      </div>
      <div class="centre-name">{{ $centre_name }}</div>
      <table class="details-table">
        <tr>
          <td style="padding-right:8px;">
            @if($instLogoBase64)
              <img src="{{ $instLogoBase64 }}" alt="Institute Logo" style="width:28px;height:28px;object-fit:contain;border-radius:6px;">
            @else
              <div class="icon-badge"><i class="fa-solid fa-building"></i></div>
            @endif
          </td>
          <td class="label-col">Centre ID</td>
          <td class="sep-col">:</td>
          <td class="val-maroon">{{ $centre_code }}</td>
        </tr>
        <tr>
          <td style=""><div class="icon-badge"><i class="fa-solid fa-user-tie"></i></div></td>
          <td class="label-col" style="vertical-align:top;padding-top:2px;">Head</td>
          <td class="sep-col" style="vertical-align:top;padding-top:2px;">:</td>
          <td style="line-height:1.4;">{{ $head_name }}@if($head_position && $head_position !== '—') ({{ $head_position }})@endif</td>
        </tr>
        <tr>
          <td style="vertical-align:top;padding-top:2px;"><div class="icon-badge"><i class="fa-solid fa-location-dot"></i></div></td>
          <td class="label-col" style="vertical-align:top;padding-top:2px;">Address</td>
          <td class="sep-col" style="vertical-align:top;padding-top:2px;">:</td>
          <td style="line-height:1.4;">{{ $centre_address }}</td>
        </tr>
        <tr>
          <td><div class="icon-badge"><i class="fa-regular fa-calendar-days"></i></div></td>
          <td class="label-col">Date of Affiliation</td>
          <td class="sep-col">:</td>
          <td>{{ $affiliation_date }}</td>
        </tr>
        <tr>
          <td><div class="icon-badge"><i class="fa-regular fa-calendar-check"></i></div></td>
          <td class="label-col">Valid Upto</td>
          <td class="sep-col">:</td>
          <td>{{ $valid_upto }}</td>
        </tr>
        <tr>
          <td><div class="icon-badge"><i class="fa-solid fa-check"></i></div></td>
          <td class="label-col">Status</td>
          <td class="sep-col">:</td>
          <td>{{ $status }}</td>
        </tr>
      </table>
    </div>

    <!-- QR + Signature Column -->
    <div class="qr-col">
      <div class="qr-frame">
        @if($qr_code_base64)
          <img src="data:image/png;base64,{{ $qr_code_base64 }}" alt="QR Code">
        @else
          <svg viewBox="0 0 100 100" width="100%" height="100%">
            <rect width="100" height="100" fill="#f5f5f5"/>
            <g fill="#111" opacity="0.3">
              <rect x="6" y="6" width="24" height="24"/>
              <rect x="12" y="12" width="12" height="12" fill="#f5f5f5"/>
              <rect x="70" y="6" width="24" height="24"/>
              <rect x="76" y="12" width="12" height="12" fill="#f5f5f5"/>
              <rect x="6" y="70" width="24" height="24"/>
              <rect x="12" y="76" width="12" height="12" fill="#f5f5f5"/>
            </g>
          </svg>
        @endif
      </div>
      <div class="qr-verify">Scan to Verify</div>

      <!-- Stamp & Signature -->
      <div class="sig-area">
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
              @if(!empty($director_signature))
              <span style="font-size:12px;color:#999;">Sig. not found</span>
              @else
              <span style="font-size:12px;color:#999;">No signature</span>
              @endif
            </div>
          @endif
        </div>
        <div class="sig-line"></div>
        <div class="sig-label">Authorised Signatory</div>
        <div class="sig-org">GLOBE ALLIED HEALTHCARE<br>SKILL COUNCIL </div>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <div class="footer-section">
    <div class="footer-left">
      <div class="footer-left-arc"></div>
      <div class="footer-logos">
        <img src="{{ asset('assets/images/isobg.png') }}" alt="ISO">
        <img src="{{ asset('assets/images/skillbg.png') }}" alt="Skill India">
        <img src="{{ asset('assets/images/ncvetbg.png') }}" alt="NCVET">
      </div>
    </div>

    <div class="footer-center">
      <div class="footer-center-bar">
        <div class="shield-badge"><i class="fa-solid fa-check" style="color:#000;font-size:20px;"></i></div>
        <div class="footer-center-text">TOGETHER FOR QUALITY EDUCATION<br>&amp; A HEALTHIER TOMORROW</div>
      </div>
    </div>

    <div class="footer-right">
      <div class="footer-right-bar">
        <i class="fa-solid fa-globe" style="font-size:28px;color:#7b0000;opacity:.9;flex-shrink:0;"></i>
        <p class="footer-right-text">This card is the property of {{ org_short('GAHSC') }}<br>and is valid only for the period<br>mentioned above.</p>
      </div>
    </div>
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
    var card = document.querySelector('.card-root');
    var orig = btn.innerHTML;
    btn.innerHTML = 'Generating...';
    btn.disabled = true;
    // backgroundColor:null keeps the area outside the card's rounded corners transparent,
    // so the exported PNG is just the rounded ID card (no square background box).
    html2canvas(card, { scale: 2, useCORS: true, allowTaint: true, backgroundColor: null, logging: false })
        .then(function(c) {
            var a = document.createElement('a');
            a.download = 'idcard-{{ $institute->institute_code ?? 'institute' }}.png';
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
</body>
</html>
