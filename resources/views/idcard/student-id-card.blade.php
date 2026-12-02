<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ID Card - {{ $student->applicant_enrollment_no ?? 'STUDENT' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;800;900&family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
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
  *{box-sizing:border-box;}
  body{
    margin:0;
    padding:40px;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#d9d9d9;
    font-family:'Inter',sans-serif;
  }
  .card{
    position:relative;
    width:1000px;
    height:630px;
    background:var(--cream);
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 25px 60px rgba(0,0,0,.35), 0 0 0 3px #111;
  }

  /* watermark */
  .watermark{
    position:absolute;
    top:50%;left:50%;
    width:320px;
    height:320px;
    transform:translate(-50%,-50%);
    opacity:.06;
    z-index:0;
    pointer-events:none;
    display:flex;align-items:center;justify-content:center;
  }
  .watermark img{
    width:100%;height:100%;
    object-fit:contain;
  }

  /* left gold/maroon strip */
  .side-strip{
    position:absolute;
    left:0; top:0; bottom:0;
    width:34px;
    background:linear-gradient(180deg,var(--gold),var(--orange) 55%, var(--maroon) 100%);
    z-index:5;
  }
  .side-strip span{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%) rotate(-90deg);
    white-space:nowrap;
    color:#fff;
    font-family:'Montserrat',sans-serif;
    font-weight:800;
    letter-spacing:3px;
    font-size:15px;
    text-shadow:0 1px 2px rgba(0,0,0,.35);
  }

  /* header */
  .header{
    position:relative;
    z-index:2;
    display:flex;
    align-items:center;
    padding:16px 26px 10px 60px;
    gap:18px;
  }
  .logo{
    width:138px;height:134px;flex:0 0 auto;
    border-radius:50%;
    overflow:hidden;
    border:2px solid var(--maroon);
    display:flex;align-items:center;justify-content:center;
    background:#fff;
  }
  .logo img{
    width:100%;height:100%;object-fit:contain;padding:4px;
  }
  .logo-placeholder{
    font-size:9px;color:#aaa;text-align:center;
  }
  .divider{
    width:2px;
    align-self:stretch;
    background:linear-gradient(180deg,var(--maroon),var(--gold));
    margin:2px 6px;
  }
  .org-block{flex:1;}
  .org-name-1{
    font-family:'Montserrat',sans-serif;
    font-weight:900;
    font-size:38px;
    color:var(--maroon);
    line-height:1;
    letter-spacing:.5px;
  }
  .org-name-2{
    font-family:'Montserrat',sans-serif;
    font-weight:800;
    font-size:24px;
    color:var(--green);
    margin-top:4px;
    letter-spacing:.5px;
  }
  .tagline{
    font-family:'Poppins',sans-serif;
    font-size:13.5px;
    color:var(--brown);
    margin-top:6px;
    font-weight:500;
  }
  .ribbon{
    margin-top:9px;
    display:inline-block;
    background:var(--maroon);
    color:#fff;
    font-family:'Poppins',sans-serif;
    font-weight:600;
    font-size:11.5px;
    letter-spacing:1px;
    padding:5px 16px;
    border-radius:20px;
  }

  .accred{
    flex:0 0 auto;
    text-align:center;
    padding-top:2px;
  }
  .accred-label{
    font-size:10.5px;
    font-weight:700;
    color:var(--maroon);
    letter-spacing:1px;
    margin-bottom:6px;
  }
  .badges{display:flex; gap:8px; justify-content:center;}
  .badge{
    width:75px;height:75px;
    border-radius:8px;
    background:#fff;
    border:1px solid var(--maroon);
    box-shadow:0 3px 8px rgba(0,0,0,.12);
    display:flex;
    align-items:center;
    justify-content:center;
    padding:5px;
  }
  .badge img{
    max-width:100%;
    max-height:100%;
    object-fit:contain;
  }
  .website{
    margin-top:10px;
    font-size:12px;
    color:var(--maroon);
    font-weight:600;
    text-align:center;
  }

  /* main body */
  .body{
    position:relative;
    z-index:2;
    display:flex;
    padding:6px 26px 10px 60px;
    gap:26px;
  }
  .photo-col{
    flex:0 0 190px;
    display:flex;
    flex-direction:column;
    align-items:center;
  }
  .photo-frame{
    width:180px;
    height:212px;
    border-radius:14px;
    background:#fff;
    border:3px solid var(--maroon);
    box-shadow:0 8px 20px rgba(0,0,0,.25);
    overflow:hidden;
    display:flex;align-items:flex-end;justify-content:center;
  }
  .photo-frame img{
    width:100%;height:100%;object-fit:cover;
  }
  .photo-frame .no-photo{
    width:100%;height:100%;
    background:#e5e2dc;
    display:flex;align-items:center;justify-content:center;
  }
  .photo-frame .no-photo svg{width:100%;height:100%;}
  .id-badge{
    margin-top:12px;
    background:var(--maroon);
    color:#fff;
    text-align:center;
    border-radius:8px;
    padding:6px 14px;
    box-shadow:0 4px 10px rgba(0,0,0,.2);
    width:100%;
  }
  .id-badge .l{font-size:11px;font-weight:600;letter-spacing:1px;}
  .id-badge .v{font-size:15px;font-weight:800;letter-spacing:1px;}
.barcode{margin-top:8px;width:185px;overflow:hidden;}
.barcode img{width:100%;height:auto;display:block;}

  .details-col{flex:1; padding-top:6px;}
  .field{
    display:grid;
    grid-template-columns:130px 14px 1fr;
    font-size:14px;
    padding:6px 0 5px 0;
    border-bottom:1px solid #f0d99a;
  }
  .field .k{font-weight:700; color:#222; font-family:'Poppins',sans-serif; font-size:12px;}
  .field .v{font-weight:600; color:#333; font-size:13px; word-break:break-word;}

  .sign-row{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    margin-top:-26px;
    padding-right:71px;
  }

  /* ── Signature + Stamp Stack (like datesheet) ── */
  .signature-stack{
    position:relative;
    display:inline-block;
    text-align:center;
    min-height:100px;
    margin-left:auto;
  }
  .signature-stack .stamp-img{
    display:block;
    margin:0 auto;
    width:100px;
    height:auto;
    opacity:0.85;
  }
  .signature-stack .stamp-placeholder{
    width:80px;height:80px;
    border-radius:50%;
    border:2px dashed var(--maroon);
    display:flex;align-items:center;justify-content:center;
    margin:0 auto;
    text-align:center;
    font-size:7.5px;
    font-weight:700;
    color:var(--maroon);
    line-height:1.2;
    padding:4px;
  }
  .signature-stack .sign-img{
    position:absolute;
    bottom:40px;
    left:50%;
    transform:translateX(-50%);
    max-height:38px;
    max-width:120px;
    object-fit:contain;
    z-index:2;
  }
  .signature-stack .sign-placeholder{
    position:absolute;
    bottom:30px;
    left:50%;
    transform:translateX(-50%);
    z-index:2;
  }
  .signature-stack .sign-line{
    width:130px;
    border-top:1px solid #333;
    margin:-4px auto 2px;
    position:relative;
    z-index:1;
  }
  .signature-stack .sign-caption{
    font-size:11px;
    font-weight:600;
    color:#444;
    position:relative;
    z-index:1;
  }

  .right-col{
    flex:0 0 150px;
    display:flex;
    flex-direction:column;
    align-items:center;
    padding-top:60px;
  }
  .qr{
    width:120px;height:120px;
    background:#fff;
    border:2px solid var(--maroon);
    border-radius:8px;
    box-shadow:0 6px 14px rgba(0,0,0,.2);
    display:flex;align-items:center;justify-content:center;
    overflow:hidden;
  }
  .qr img{width:100%;height:100%;object-fit:contain;}
  .qr-caption{font-size:11px; font-weight:700; color:var(--maroon); margin-top:6px;}
  .issued{
    margin-top:14px;
    background:#f7e6d8;
    border-radius:6px;
    padding:6px 10px;
    font-size:11.5px;
    font-weight:700;
    color:var(--maroon);
    text-align:center;
    width:100%;
  }

  /* footer wave */
  .footer{
    position:absolute;
    left:0; right:0; bottom:0;
    height:78px;
    background:var(--maroon);
    z-index:3;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px 0 60px;
    color:#fff;
    font-size:12px;
  }
  .footer-item{display:flex; align-items:center; gap:8px; max-width:320px;}
  .footer-item svg{flex:0 0 auto;}
  .emergency{
    text-align:right;
  }
  .emergency .l{font-size:11px; opacity:.85;}
  .emergency .v{font-size:12px; font-weight:800; color:var(--gold);}

  /* Institute name stamp in body */
  .inst-stamp{
    font-size:10px;
    color:var(--brown);
    font-weight:600;
    margin-top:4px;
    text-align:center;
  }

  /* ===== PRINT SIZE: locks output to standard ID-1 / PAN card size ===== */
  .print-page{ width:auto; height:auto; }

  @media print {
    @page{
      /* page sized to exactly the scaled card (1000x630 * 0.3234) so it prints full-bleed */
      size: 85.6mm 53.9mm;
      margin: 0;
    }
    html, body{
      margin:0; padding:0;
      width:85.6mm; height:53.9mm;
      display:block;
      background:transparent;
      -webkit-print-color-adjust:exact;
      print-color-adjust:exact;
    }
    .print-page{
      width:85.6mm;
      height:53.9mm;
      overflow:hidden;
      position:relative;
      background:transparent;
      -webkit-print-color-adjust:exact;
      print-color-adjust:exact;
    }
    .card{
      position:absolute;
      top:0; left:0;
      transform: scale(0.3234);
      transform-origin: top left;
      box-shadow:none;
      border:none;
      border-radius:22px;
      background:var(--cream);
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
// Every image on this card (photo, signature, stamp) is an upload stored on
// the "public" disk, whose root in this project is public/storage — NOT
// storage/app/public — so resolve through the disk first and only then fall
// back to the legacy locations an older deployment may still use.
$cardFile = function ($relative) {
    if (empty($relative)) {
        return null;
    }

    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if ($disk->exists($relative)) {
        $path = $disk->path($relative);
    } else {
        $path = null;
        foreach ([storage_path('app/public/' . $relative), public_path($relative)] as $legacy) {
            if (file_exists($legacy)) {
                $path = $legacy;
                break;
            }
        }
    }

    return $path && is_readable($path) ? $path : null;
};

// Image file → base64 data URI (so the card still exports to PNG/PDF).
$cardImage = function ($relative) use ($cardFile) {
    $path = $cardFile($relative);
    if (! $path) {
        return null;
    }

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = match ($ext) {
        'png' => 'png',
        'gif' => 'gif',
        'webp' => 'webp',
        default => 'jpeg',
    };

    return 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($path));
};

// Student photo
$studentPhotoBase64 = $cardImage($student->applicant_profile ?? null);

// Student name
$studentName = strtoupper(trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? ''))) ?: '—';

// Date of birth
$dob = !empty($student->applicant_dob) ? \Carbon\Carbon::parse($student->applicant_dob)->format('d/m/Y') : '—';

// Director signature
$directorSigBase64 = $cardImage($director_signature ?? null);

// Stamp
$stampBase64 = $cardImage($official_stamp ?? null);

// Barcode
$barcodeBase64 = null;
try {
    $bcodeText = $student->applicant_enrollment_no ?? 'N/A';
    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
    $barcodeBase64 = base64_encode($generator->getBarcode($bcodeText, $generator::TYPE_CODE_39, 2, 55));
} catch (\Exception $e) {
    $barcodeBase64 = null;
}

// QR code
$qrCodeBase64 = $id_card_qr ?? null;
@endphp

<div class="print-page">
<div class="card">

  <!-- watermark - admin logo -->
  <div class="watermark">
    <img src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ org_short('GAHSC') }} Logo Watermark">
  </div>

  <div class="side-strip"><span>STUDENT ID CARD</span></div>

  <!-- header -->
  <div class="header">
    <div class="logo">
      <img src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ org_short('GAHSC') }} Logo" onerror="this.style.display='none'">
      <span class="logo-placeholder" style="display:none">LOGO</span>
    </div>
    <div class="divider"></div>
    <div class="org-block">
      <div class="org-name-1">GLOBE ALLIED</div>
      <div class="org-name-2">HEALTHCARE SKILL COUNCIL</div>
      <div class="tagline">Empowering Skills &nbsp;|&nbsp; Enhancing Careers &nbsp;|&nbsp; Enriching Lives</div>
      <div class="ribbon">PARAMEDICAL &nbsp;|&nbsp; ALLIED HEALTH &nbsp;|&nbsp; SKILL DEVELOPMENT</div>
    </div>
    <div class="accred">
      <div class="accred-label">RECOGNISED &amp; AFFILIATED</div>
      <div class="badges">
        <div class="badge"><img src="{{ asset('assets/images/skill.png') }}" alt="Skill India"></div>
        <div class="badge"><img src="{{ asset('assets/images/ncvet.png') }}" alt="NCVET"></div>
        <div class="badge"><img src="{{ asset('assets/images/iso.png') }}" alt="ISO 9001:2015"></div>
      </div>
@php $hdrWebsite = (isset($adminInfo) && $adminInfo && $adminInfo->is_active && $adminInfo->website) ? $adminInfo->website : 'www.globechealth.ac.in'; @endphp
      <div class="website"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--maroon)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:3px;"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>{{ $hdrWebsite }}</div>
    </div>
  </div>

  <!-- body -->
  <div class="body">
    <div class="photo-col">
      <div class="photo-frame">
        @if($studentPhotoBase64)
          <img src="{{ $studentPhotoBase64 }}" alt="Student Photo">
        @else
          <div class="no-photo">
            <svg width="180" height="212" viewBox="0 0 180 212">
              <rect width="180" height="212" fill="#e5e2dc"/>
              <circle cx="90" cy="80" r="42" fill="#b9b4ab"/>
              <path d="M20 212 Q90 130 160 212 Z" fill="#b9b4ab"/>
            </svg>
          </div>
        @endif
      </div>
      <div class="id-badge">
        <div class="l">Student ID</div>
        <div class="v">{{ $student->applicant_enrollment_no ?? '—' }}</div>
      </div>
      @if($barcodeBase64)
      <div class="barcode">
        <img src="data:image/png;base64,{{ $barcodeBase64 }}" alt="Barcode">
      </div>
      @endif
    </div>

    <div class="details-col">
      <div class="field">
        <div class="k">Student Name</div><div>:</div>
        <div class="v">{{ $studentName }}</div>
      </div>
      <div class="field">
        <div class="k">Institute</div><div>:</div>
        <div class="v">{{ $institute_name ?? '—' }}@if(!empty($institute_code)) ({{ $institute_code }})@endif</div>
      </div>
      <div class="field">
        <div class="k">Father's Name</div><div>:</div>
        <div class="v">{{ strtoupper($student->applicant_father_name ?? '—') }}</div>
      </div>
      <div class="field">
        <div class="k">Course</div><div>:</div>
        <div class="v">{{ strtoupper($student->applicant_course ?? '—') }}</div>
      </div>
      <div class="field">
        <div class="k">Enrollment No.</div><div>:</div>
        <div class="v">{{ $student->applicant_enrollment_no ?? '—' }}</div>
      </div>
      <div class="field">
        <div class="k">Session</div><div>:</div>
        <div class="v">{{ $session ?? '—' }}@if(!empty($batch)) / {{ $batch }}@endif</div>
      </div>
      <div class="field">
        <div class="k">Batch</div><div>:</div>
        <div class="v">{{ $student->applicant_course_month ?? '—' }}</div>
      </div>
      <div class="field">
        <div class="k">Date of Birth</div><div>:</div>
        <div class="v">{{ $dob }}</div>
      </div>
      <div class="field" style="border-bottom:none;">
        <div class="k">Valid Up To</div><div>:</div>
        <div class="v">{{ $validity_to ?? 'Ongoing' }}</div>
      </div>

      <div class="sign-row">
        <div class="signature-stack">
          @if($stampBase64)
            <img src="{{ $stampBase64 }}" class="stamp-img" alt="Stamp">
          @else
            <div class="stamp-placeholder">
              @if(!empty($official_stamp))
              <span style="font-size:9px;color:#999;">Stamp not found</span>
              @else
              GLOBE ALLIED<br>HEALTHCARE<br>SKILL COUNCIL
              @endif
            </div>
          @endif
          @if($directorSigBase64)
            <img src="{{ $directorSigBase64 }}" class="sign-img" alt="Signature">
          @else
            <div class="sign-placeholder">
              @if(!empty($director_signature))
              <span style="font-size:12px;color:#999;">Sig. not found</span>
              @else
              <span style="font-size:12px;color:#999;">No signature</span>
              @endif
            </div>
          @endif
          <div class="sign-line"></div>
          <div class="sign-caption">Authorised Signatory</div>
        </div>
      </div>
    </div>

    <div class="right-col">
      <div class="qr">
        @if($qrCodeBase64)
          <img src="data:image/png;base64,{{ $qrCodeBase64 }}" alt="QR Code">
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
              <rect x="40" y="10" width="6" height="6"/>
              <rect x="50" y="10" width="6" height="6"/>
              <rect x="40" y="20" width="6" height="6"/>
              <rect x="60" y="20" width="6" height="6"/>
            </g>
          </svg>
        @endif
      </div>
      <div class="qr-caption">Scan to Verify</div>
      {{-- Admission month/year, passed in as $issued_on by the controller. --}}
      @php $issueDate = $issued_on ?? ($student->created_at ? \Carbon\Carbon::parse($student->created_at)->format('M/Y') : date('M/Y')); @endphp
      <div class="issued">Issued On:<br>{{ $issueDate }}</div>
    </div>
  </div>

@php
$useInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active) ? $adminInfo : null;
$addr = $useInfo && $useInfo->address ? $useInfo->address : 'Registered Office: 248, Global Education House, 2nd Floor, Sector-12, Dwarka, New Delhi - 110075, India';
$email = $useInfo && $useInfo->email ? $useInfo->email : 'info@globechealth.ac.in';
$phone = $useInfo && $useInfo->phone ? $useInfo->phone : '+91 12345 67890';
$website = $useInfo && $useInfo->website ? $useInfo->website : 'www.globechealth.ac.in';
$emergency = $useInfo && $useInfo->emergency_contact ? $useInfo->emergency_contact : '+91 98765 43210';
@endphp
  <!-- footer -->
  <div class="footer">
    <div class="footer-item">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--gold)"><path d="M12 2C7.6 2 4 5.6 4 10c0 5.4 8 12 8 12s8-6.6 8-12c0-4.4-3.6-8-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
      <span>{{ $addr }}</span>
    </div>
    <div class="footer-item">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--gold)"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
      <span>{{ $email }}</span>
    </div>
    <div class="footer-item">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--gold)"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.5.6 3.6.1.4 0 .8-.2 1z"/></svg>
      <span>{{ $phone }}</span>
    </div>
    <div class="footer-item">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--gold)"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
      <span>{{ $website }}</span>
    </div>
    <div class="emergency">
      <div class="l">Emergency Contact</div>
      <div class="v">{{ $emergency }}</div>
    </div>
  </div>

</div>
</div>

{{-- Controls --}}
<div class="btn-ctrl">
    <button onclick="window.print()" style="background:#1B3A5C;">🖨️ Print</button>
    <button onclick="saveImage(this)" style="background:#28a745;">💾 Save Image</button>
    <button onclick="window.close()" style="background:#6c757d;">Close</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
    function saveImage(btn) {
        var card = document.querySelector('.card');
        var orig = btn.innerHTML;
        btn.innerHTML = 'Generating...';
        btn.disabled = true;
        // backgroundColor:null keeps the area outside the card's rounded corners transparent,
        // so the exported PNG is just the rounded ID card (no square background box).
        html2canvas(card, { scale: 2, useCORS: true, allowTaint: true, backgroundColor: null, logging: false })
            .then(function(c) {
                var a = document.createElement('a');
                a.download = 'idcard-{{ $student->applicant_enrollment_no ?? 'student' }}.png';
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
