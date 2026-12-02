<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
{{-- Never cache: the print layout is CSS-only, a stale copy prints the OLD design. --}}
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
<title>Transcript - {{ $transcript->student_name }} ({{ $transcript->enrollment_no }})</title>
<style>
  /* Border / background colours matched to the LOR sheet (gahsc-document). */
  :root { --maroon:#7a0f14; --gold:#c9a24d; --paper:#fdf7e6; --paper2:#f3e4bd; --green:#1d5a2e; --ink:#2b2320; }
  * { box-sizing:border-box; }
  body { margin:0; background:#d9d4c7; display:flex; flex-direction:column; align-items:center; padding:20px; font-family:Georgia,'Times New Roman',serif; color:var(--ink); }
  .page { position:relative; width:794px; min-height:1123px; background:radial-gradient(ellipse at center,#fffcf1 45%,var(--paper) 80%,var(--paper2) 100%); border:10px solid var(--maroon); overflow:hidden; box-shadow:0 10px 35px rgba(0,0,0,.35); }
  .page::before { content:""; position:absolute; inset:0; opacity:.3; pointer-events:none;
    background-image:repeating-linear-gradient(45deg,rgba(201,162,77,.2) 0 1px,transparent 1px 16px),repeating-linear-gradient(-45deg,rgba(201,162,77,.2) 0 1px,transparent 1px 16px); }
  /* LOR double frame: solid gold inner + dotted gold line. */
  .frame { position:absolute; inset:8px; border:2px solid var(--gold); pointer-events:none; z-index:1; }
  .frame2 { position:absolute; inset:14px; border:1px dotted var(--gold); pointer-events:none; z-index:1; }
  /* Corner ornaments sized/seated like the LOR sheet (110px, 2px from the edge). */
  .corner { position:absolute; width:110px; height:110px; z-index:2; }
  .corner svg { width:100%; height:100% }
  .tl{top:2px;left:2px}.tr{top:2px;right:2px;transform:scaleX(-1)}.bl{bottom:2px;left:2px;transform:scaleY(-1)}.br{bottom:2px;right:2px;transform:scale(-1,-1)}
  .content { position:relative; z-index:3; padding:34px 40px; }
  /* Shrunk by JS only if a sheet would otherwise overflow (no spill, no clip). */
  .fit { transform-origin:top left; }
  /* Council crest watermark behind the content (mirrors the LOR sheet). */
  .watermark { position:absolute; inset:0; z-index:1; display:flex; align-items:center; justify-content:center; pointer-events:none; }
  .watermark img { width:430px; max-width:62%; opacity:.10; }

  header { text-align:center; }
  header h1 { margin:0; font-family:Impact,'Arial Narrow Bold',sans-serif; font-weight:400; font-size:38px; letter-spacing:1px; color:var(--maroon); }
  header .tag { color:var(--green); font-weight:bold; font-size:13px; margin:4px 0 8px; }
  header .addr { font-size:12px; line-height:1.5; }
  .ribbon { display:inline-block; margin:12px 0 4px; padding:6px 46px; background:var(--maroon); color:#f5e6b8; font-weight:bold; font-size:20px; letter-spacing:1px; border:2px solid var(--gold); border-radius:6px; }
  .tno { text-align:right; font-size:11px; margin-top:20px; margin-bottom:8px; }

  .info { display:grid; grid-template-columns:105px 1fr 1fr; gap:14px; margin-top:12px; padding:12px; border:1px solid var(--gold); border-radius:10px; background:rgba(255,255,255,.35); }
  .photo { width:105px; height:130px; border:2px solid var(--gold); display:flex; align-items:center; justify-content:center; font-size:11px; color:#888; background:#fff; text-align:center; overflow:hidden; }
  dl { margin:0; font-size:11.5px; display:grid; grid-template-columns:auto 1fr; gap:4px 10px; }
  dt { color:var(--maroon); font-weight:bold; } dd { margin:0; word-break:break-word; }

  table { width:100%; border-collapse:collapse; margin-top:14px; font-size:11px; background:rgba(255,255,255,.45); }
  th { background:var(--maroon); color:#fff; padding:5px 3px; border:1px solid #a8434a; font-size:10.5px; }
  td { padding:5px 4px; border:1px solid #e0cf9f; text-align:center; }
  td.l { text-align:left; }
  td.g { color:var(--green); font-weight:bold; }
  tr.res td { font-weight:bold; color:var(--maroon); background:rgba(201,165,90,.15); }
  .sem { font-size:20px; font-weight:bold; color:var(--maroon); }

  .cum { display:grid; grid-template-columns:120px repeat(5,1fr); margin-top:14px; border:1px solid var(--gold); font-size:12px; text-align:center; }
  .cum > div { padding:8px 4px; border-right:1px solid var(--gold); }
  .cum .h { background:var(--maroon); color:#fff; font-weight:bold; display:flex; align-items:center; justify-content:center; }
  .cum b { display:block; font-size:16px; color:var(--maroon); margin-top:4px; }

  .grades { margin-top:10px; font-size:11px; display:flex; flex-wrap:wrap; gap:6px 14px; }
  .foot { margin-top:16px; display:grid; grid-template-columns:1fr 1fr; gap:20px; padding:12px; border:1px solid var(--gold); border-radius:10px; font-size:11px; }
  .sign { text-align:center; padding-top:6px; }
  .sign img { height:46px; display:block; margin:0 auto 3px; mix-blend-mode:multiply; }
  .sign span { display:block; border-top:1px solid var(--ink); padding-top:4px; }
  /* Signature + official seal on the LAST sheet (mirrors the LOR sheet). */
  .sig-row { margin-top:0px; display:flex; justify-content:space-between; align-items:flex-end; }
  .sig { width:210px; text-align:center; }
  .sig img { height:48px; display:block; margin:0 auto 3px; mix-blend-mode:multiply; }
  .sig .line { border-top:1px solid var(--ink); padding-top:3px; font-size:12px; font-weight:bold; }
  .sig .role { font-size:10px; color:#555; font-weight:normal; }
  .contd { margin-top:16px; text-align:center; font-style:italic; font-size:11.5px; color:var(--maroon); }
  /* Footer note — same CSS as the LOR sheet, pinned to the page foot. */
  .note { position:absolute; left:64px; right:64px; bottom:36px; padding:4px 10px; text-align:center; background:var(--maroon); color:#fff; border-radius:12px; font-size:9px; z-index:4; }
  .page + .page { margin-top:24px; }

  /* In-sheet verification (barcode + QR) — the transcript carries its own code,
     so no separate top strip is needed (matches the {{ org_short('GAHSC') }} certificate sheets). */
  .vstrip { margin-top:5px; display:flex; justify-content:space-between; align-items:flex-end; }
  .vstrip .vbar { background:#fff; border:1.5px solid var(--gold); border-radius:4px; padding:5px 10px; }
  .vstrip .vbar img { display:block; width:240px; height:40px; object-fit:fill; }
  .vstrip .vqr { text-align:center; }
  .vstrip .vqr img { display:block; width:89px; height:80px; }
  .vstrip .vqr span { display:block; margin-top:2px; font-size:9px; letter-spacing:1.2px; text-transform:uppercase; color:#8a7a5c; }

  .toolbar { position:fixed; top:0; left:0; right:0; background:#2c3e50; padding:10px 20px; display:flex; justify-content:center; gap:10px; z-index:200; }
  .toolbar button { padding:8px 18px; border:0; border-radius:4px; font-size:14px; cursor:pointer; color:#fff; }
  .btn-print { background:#0d6efd; }

  @media print {
    @page { size: A4 portrait; margin: 0; }
    html, body { margin:0 !important; padding:0 !important; background:#fff !important; display:block;
      -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .toolbar { display:none !important; }
    .doc-auth-strip { display:none !important; }
    /* Fill the A4 sheet exactly: physical units so the paper background prints
       edge-to-edge with no white border and the sheet is not scaled down. A very
       long transcript grows onto a 2nd sheet rather than being clipped. */
    .page { width:210mm !important; height:297mm !important; min-height:297mm !important; margin:0 auto !important;
      box-shadow:none !important; overflow:hidden;
      page-break-after:always; break-after:page; break-inside:avoid;
      -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .page:last-child { page-break-after:auto; break-after:auto; }
    .page + .page { margin-top:0 !important; }
  }
</style>
</head>
<body>
{{-- Verification barcode + QR now print INSIDE the sheet (see .vstrip below),
     so the A4 page is self-contained — no separate top strip. --}}
<div class="toolbar no-print">
    <button class="btn-print" id="downloadPdfBtn">&#11015; Download PDF</button>
    <button class="btn-print" style="background:#6c757d" onclick="window.print()">&#128424;&#65039; Print</button>
</div>

@php
    // ===== NEW STUDENT — dynamic data (TranscriptNewService::buildTranscriptViewData) =====
    $dup = $dupDoc ?? null;
    $transcriptNo = $dup && $dup->duplicate_no
        ? (string) $dup->duplicate_no
        : (string) ($transcript->transcript_no ?? '');

    // Display-only (§14): GN transcripts show the registry Document Serial No.,
    // never the legacy transcript_no / duplicate_no. A duplicate shows the DP
    // row's serial (the same row _auth-strip prints its Auth No. from).
    $__authRow = null;
    try {
        $__authSvc = app(\App\Services\DocumentAuthenticationService::class);
        $__authRow = $dup
            ? $__authSvc->forSource($dup->getTable(), (int) $dup->getKey(), 'DP')
            : $__authSvc->resolveForView(
                $transcript->getTable(),
                (int) $transcript->getKey(),
                $transcript->section ?? null,
                $transcript->enrollment_no ?? null,
                'TR'
            );
    } catch (\Throwable $e) {
        $__authRow = null;
    }
    $docSerial = (string) ($__authRow?->document_serial_no ?? '');

    // Verification marks printed inside the sheet (barcode + QR), resolved from
    // the same registry row. SVG QR is the no-GD fallback; quickchart is last.
    $barcodePng = null; $qrPng = null; $qrSvg = null; $qrUrl = '';
    if ($__authRow && isset($__authSvc)) {
        try { $barcodePng = $__authSvc->barcodeImage($__authRow); } catch (\Throwable $e) {}
        try { $qrPng = $__authSvc->qrImagePng($__authRow); } catch (\Throwable $e) {}
        if (!$qrPng) { try { $qrSvg = $__authSvc->qrImage($__authRow); } catch (\Throwable $e) {} }
        if (!empty($__authRow->auth_no)) {
            $qrUrl = rtrim((string) config('document_codes.verify_url_base'), '/') . '/' . $__authRow->auth_no;
        }
    }

    // Duplicate prints its own issue date; original prints the transcript's.
    // A DUPLICATE copy prints its own date of issue — never the original's.
    $shownDate = $dup
        ? ($dup->date_of_issue ? \Carbon\Carbon::parse($dup->date_of_issue)->format('d-m-Y') : '')
        : ($transcript->issue_date ? \Carbon\Carbon::parse($transcript->issue_date)->format('d-m-Y') : '');

    // Student identity (new-student table only — applicant_* fields).
    $studentName = trim(trim((string) ($student->applicant_first_name ?? '')) . ' ' . trim((string) ($student->applicant_last_name ?? '')));
    if ($studentName === '') {
        $studentName = (string) ($transcript->student_name ?? '');
    }
    $fatherName  = trim((string) ($student->applicant_father_name ?? ''));
    $motherName  = trim((string) ($student->applicant_mother_name ?? ''));
    $dob         = trim((string) ($student->applicant_dob ?? ''));

    // Authorised signatory + official seal (same source as the other documents).
    $sign     = \App\Models\AddSign::first();
    $signImg  = ($sign && $sign->examination_controller) ? url('storage') . '/' . $sign->examination_controller : null;
    $stampImg = ($sign && $sign->stamp_pic) ? url('storage') . '/' . $sign->stamp_pic : null;

    $courseName  = trim((string) ($transcript->course ?? ''));
    $duration    = \App\Models\CreateCourse::where('academic_course_name', $courseName)->value('choose_duration') ?? '';
    $session     = trim((string) ($student->applicant_course_session ?? ''));
    $centre      = trim((string) (($transcript->institute_name ?? '') ?: ($institute->institute_name ?? '') ?: ($student->institute_name ?? '')));

    // Council identity — mirror the GAHSC official documents (LOR etc.): org name
    // from the section config, address/contact from Admin Info.
    $sectionCfg = collect(config('document_codes.sections'))->firstWhere('key', $transcript->section ?? 'new') ?: [];
    $orgName    = $sectionCfg['organisation'] ?? org_name('Globe Allied Healthcare Skill Council');
    $orgCode    = $sectionCfg['org_code'] ?? org_short('GAHSC');
    $adminInfo  = \App\Models\AdminInfo::where('is_active', 1)->first() ?: \App\Models\AdminInfo::first();
    $orgAddress = $adminInfo->address ?? org_contact('address', ('' . org_contact('address', 'Ground Flr Right Side Blk, 4 Debinibas Road, Motijheel, Dumdum') . ', Kolkata-700074'));
    $orgPhone   = $adminInfo->phone   ?? org_contact('phone', '+91 9432 719 713');
    $orgEmail   = $adminInfo->email   ?? org_contact('email', 'globechealth@gmail.com');
    $orgWeb     = rtrim((string) ($adminInfo->website ?? ''), '/') ?: 'https://globechealth.ac.in';
    // Aliases kept for the footer verification line.
    $councilWeb = $orgWeb; $councilEmail = $orgEmail; $councilAddr = $orgAddress;

    // Student photo: applicant_profile stores the path directly under /storage.
    $pf = ltrim((string) ($student->applicant_profile ?? ''), '/');
    $photoUrl = $pf !== '' ? asset('storage/' . $pf) : null;

    // Duplicate generation (1st / 2nd / 3rd copy…).
    $dupCount = $dup ? \App\Models\DuplicateNewApplication::generationFor($dup) : null;

    $pdfName = 'Transcript_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($transcript->enrollment_no ?? '') . '_' . ($transcript->student_name ?? '')), '_');

    // Self-contained corner ornament inlined into each corner SVG so the one-click
    // PDF (html2canvas) renders it — a <use href="#orn"> to a separate <svg> is
    // dropped when the sheet is rasterised.
    $ornInner = '<g fill="none" stroke="#c9a55a" stroke-width="2.2" stroke-linecap="round">'
        . '<path d="M6 100 V30 Q6 6 30 6 H100"/><path d="M18 100 V40 Q18 18 40 18 H100" stroke-width="1.2"/>'
        . '<path d="M30 30 q18 -2 26 14 q-16 4 -26 -14z" fill="#c9a55a" stroke="none"/>'
        . '<path d="M30 30 q-2 18 14 26 q4 -16 -14 -26z" fill="#c9a55a" stroke="none"/>'
        . '<circle cx="30" cy="30" r="4" fill="#7a0f14" stroke="none"/></g>';
@endphp

@php
    // Two semesters per A4 sheet; the rest flow onto further sheets. The closing
    // block (summary, signature, seal, barcode/QR, footer) prints on the LAST sheet.
    $chunks = array_chunk($yearData, 2);
    if (empty($chunks)) { $chunks = [[]]; }
    $pageCount = count($chunks);
    $lastChunk = $pageCount - 1;
    $totalHours = (int) $grandTheoryHours + (int) $grandPracticalHours;
    $overallResult = ($percentage !== null && $percentage >= 40) ? 'PASS' : 'FAIL';
@endphp

@foreach($chunks as $ci => $chunk)
<div class="page">
  <div class="frame"></div>
  <div class="frame2"></div>
  <div class="corner tl"><svg viewBox="0 0 110 110" xmlns="http://www.w3.org/2000/svg">{!! $ornInner !!}</svg></div>
  <div class="corner tr"><svg viewBox="0 0 110 110" xmlns="http://www.w3.org/2000/svg">{!! $ornInner !!}</svg></div>
  <div class="corner bl"><svg viewBox="0 0 110 110" xmlns="http://www.w3.org/2000/svg">{!! $ornInner !!}</svg></div>
  <div class="corner br"><svg viewBox="0 0 110 110" xmlns="http://www.w3.org/2000/svg">{!! $ornInner !!}</svg></div>

  <div class="watermark"><img src="{{ brand_asset('assets/images/logo.png') }}" alt="" onerror="this.style.display='none'"></div>

  <div class="content">
   <div class="fit">
    <div class="tno">Certificate No.: <b>{{ $docSerial ?: '—' }}</b>@if($pageCount > 1) &nbsp;&bull;&nbsp; Page {{ $ci + 1 }} of {{ $pageCount }}@endif</div>
    <header>
      <h1>{{ $orgName }}</h1>
      <div class="tag">({{ $orgCode }}) &bull; An Autonomous Institution, Recognised by the Government of India</div>
      <div class="addr">{!! nl2br(e($orgAddress)) !!}<br>{{ $orgWeb }} | {{ $orgEmail }} | {{ $orgPhone }}</div>
      <div class="ribbon">OFFICIAL TRANSCRIPT</div>
      @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
    </header>

    <section class="info">
      <div class="photo">
        @if($photoUrl)
            <img src="{{ $photoUrl }}" alt="Student Photo" style="width:100%;height:100%;object-fit:cover;"
                 onerror="this.style.display='none';this.parentNode.innerHTML='<div style=\'color:#888;font-size:11px;text-align:center\'>No Photo</div>';">
        @else
            Student<br>Photo
        @endif
      </div>
      <dl>
        <dt>Student Name</dt><dd>{{ $studentName ?: '—' }}</dd>
        <dt>Father's Name</dt><dd>{{ $fatherName ?: '—' }}</dd>
        <dt>Mother's Name</dt><dd>{{ $motherName ?: '—' }}</dd>
        <dt>Date of Birth</dt><dd>{{ $dob ?: '—' }}</dd>
        <dt>Enrollment No.</dt><dd>{{ $transcript->enrollment_no }}</dd>
      </dl>
      <dl>
        <dt>Course Name</dt><dd>{{ $courseName ?: '—' }}</dd>
        <dt>Duration</dt><dd>{{ $duration ?: '—' }}</dd>
        <dt>Session</dt><dd>{{ $session ?: '—' }}</dd>
        <dt>Study Centre</dt><dd>{{ $centre ?: '—' }}</dd>
        <dt>Date of Issue</dt><dd>{{ $shownDate ?: '—' }}</dd>
      </dl>
    </section>

    {{-- Teaching hours of every subject + hours attended, with marks obtained.
         Two semesters per sheet. --}}
    <table>
      <thead>
        <tr>
          <th rowspan="2">SEM</th><th rowspan="2">SL.<br>NO.</th><th rowspan="2">SUBJECT</th>
          <th colspan="3">THEORY HOURS</th><th colspan="3">PRACTICAL HOURS</th>
          <th colspan="2">MARKS OBTAINED</th>
        </tr>
        <tr>
          <th>PRESC.</th><th>ALLOT.</th><th>ATTEND.</th>
          <th>PRESC.</th><th>ALLOT.</th><th>ATTEND.</th>
          <th>THEORY</th><th>PRAC.</th>
        </tr>
      </thead>
      <tbody>
        @forelse($chunk as $year)
            @php
                $rows = $year['rows'];
                // "1st Year" / "1" / "Term 1" → "1st" for the SEM cell.
                $semLabel = trim((string) $year['year']);
                $semSup = '';
                if (preg_match('/^(\d+)/', $semLabel, $m)) {
                    $n = (int) $m[1];
                    $semSup = ($n % 100 >= 11 && $n % 100 <= 13) ? 'th'
                        : ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'][$n % 10];
                    $semLabel = (string) $n;
                }
                $yTH = (int) ($year['theory_hours'] ?? 0);
                $yPH = (int) ($year['practical_hours'] ?? 0);
                $yTMk = 0; $yPMk = 0;
                foreach ($rows as $__r) {
                    $yTMk += (int) ($__r->theory_marks ?? 0);
                    $yPMk += (int) ($__r->practical_marks ?? 0);
                }
            @endphp
            @foreach($rows as $ri => $r)
                @php
                    $tHrs = (int) ($r->theory_hours ?? 0);
                    $pHrs = (int) ($r->practical_hours ?? 0);
                    $tMk  = (int) ($r->theory_marks ?? 0);
                    $pMk  = (int) ($r->practical_marks ?? 0);
                    // A subject without a theory (or practical) paper has no hours
                    // to show there — that column prints "-".
                    $hasTh = $r->hasTheory();
                    $hasPr = $r->hasPractical();
                @endphp
                <tr>
                    @if($ri === 0)<td rowspan="{{ count($rows) }}" class="sem">{{ $semLabel }}<sup>{{ $semSup }}</sup></td>@endif
                    <td>{{ $ri + 1 }}</td>
                    <td class="l">{{ $r->subject_name }}</td>
                    <td>{{ $hasTh ? ($tHrs ?: '--') : '-' }}</td><td>{{ $hasTh ? ($tHrs ?: '--') : '-' }}</td><td>{{ $hasTh ? ($tHrs ?: '--') : '-' }}</td>
                    <td>{{ $hasPr ? ($pHrs ?: '--') : '-' }}</td><td>{{ $hasPr ? ($pHrs ?: '--') : '-' }}</td><td>{{ $hasPr ? ($pHrs ?: '--') : '-' }}</td>
                    <td>{{ $tMk ?: '--' }}</td><td>{{ $pMk ?: '--' }}</td>
                </tr>
            @endforeach
            <tr class="res">
                <td colspan="3">TOTAL HOURS — SEM {{ $semLabel }}</td>
                <td colspan="3">{{ $yTH }}</td>
                <td colspan="3">{{ $yPH }}</td>
                <td colspan="2">{{ $yTMk }} / {{ $yPMk }}</td>
            </tr>
        @empty
            <tr><td colspan="11">No subject data available.</td></tr>
        @endforelse
      </tbody>
    </table>

    @if($ci === $lastChunk)
      <div class="cum">
        <div class="h">CUMULATIVE PERFORMANCE</div>
        <div>Total Marks<b>{{ $grandObtained }} / {{ $grandFull }}</b></div>
        <div>Aggregate %<b>{{ $percentage !== null ? $percentage . '%' : '—' }}</b></div>
        <div>Grade Secured<b>{{ $overallGrade }}</b></div>
        <div>Total Hours<b>{{ $totalHours }}</b></div>
        <div>Result<b>{{ $grandFull > 0 ? $overallResult : '—' }}</b></div>
      </div>

      <div class="grades"><b>Grade &amp; Grade Points:</b><span>A+ (9)</span><span>A (8)</span><span>B+ (7)</span><span>B (6)</span><span>C (5)</span><span>D (4)</span><span>E (Fail)</span><span>Min. passing: 50% in each paper</span></div>

      <div class="sig-row">
        <div class="sig">
          @if($signImg)<img src="{{ $signImg }}" alt="signature" onerror="this.style.display='none'">@endif
          <div class="line">Controller of Examinations</div>
          <div class="role">{{ $orgName }}</div>
        </div>
        <div class="sig">
          @if($stampImg)<img src="{{ $stampImg }}" alt="official seal" onerror="this.style.display='none'">@endif
          <div class="line">Official Seal / Stamp</div>
        </div>
      </div>

      <div class="vstrip">
        <div class="vbar">
          @if($barcodePng)<img src="data:image/png;base64,{{ $barcodePng }}" alt="Verification barcode">@endif
        </div>
        @include('verification._accreditation-logos', ['accredSize' => 56])
        <div class="vqr">
          @if($qrPng)
            <img src="data:image/png;base64,{{ $qrPng }}" alt="QR verification">
          @elseif($qrSvg)
            <img src="data:image/svg+xml;base64,{{ $qrSvg }}" alt="QR verification">
          @elseif($qrUrl)
            <img src="https://quickchart.io/qr?size=120&text={{ urlencode($qrUrl) }}" alt="QR verification">
          @endif
          <span>Scan to verify</span>
        </div>
      </div>
    @else
      <div class="contd">Statement of marks continued on the next page&hellip;</div>
    @endif
   </div>
  </div>

  @if($ci === $lastChunk)
    @if($dup)
        <div class="note">DUPLICATE TRANSCRIPT — COPY {{ $dupCount }} — CERTIFICATE NO. {{ $docSerial ?: '—' }} — ISSUED {{ $shownDate ?: now()->format('d-m-Y') }}</div>
    @else
        <div class="note">This is a system generated document. Does not require physical signature.</div>
    @endif
  @endif
</div>
@endforeach

<script>
// Keep every sheet within ONE A4: if a sheet's content is taller than the page,
// shrink it (width-compensated) so nothing spills onto a second page or is clipped.
window.fitTranscriptSheets = function () {
  document.querySelectorAll('.page').forEach(function (page) {
    var fit = page.querySelector('.fit');
    var content = page.querySelector('.content');
    if (!fit || !content) return;
    fit.style.transform = 'none'; fit.style.width = '';
    var cs = getComputedStyle(content);
    var padT = parseFloat(cs.paddingTop) || 0, padB = parseFloat(cs.paddingBottom) || 0;
    var availH = 1123 - padT - padB - 46;       // A4 minus padding and the pinned footer note
    var availW = fit.offsetWidth, h = fit.offsetHeight;
    if (h <= 0 || availW <= 0) return;
    var s = Math.min(1, availH / h);            // shrink only — never enlarge
    if (s > 0.995) return;
    fit.style.width = (availW / s) + 'px';
    fit.style.transform = 'scale(' + s.toFixed(4) + ')';
  });
};
window.addEventListener('load', window.fitTranscriptSheets);
window.addEventListener('beforeprint', window.fitTranscriptSheets);
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
(function () {
    var btn    = document.getElementById('downloadPdfBtn');
    var sheets = document.querySelectorAll('.page');
    var fileName = @json($pdfName);
    if (!btn || !sheets.length) return;
    btn.addEventListener('click', async function () {
        if (!window.html2canvas || !(window.jspdf && window.jspdf.jsPDF)) { window.print(); return; }
        var label = btn.innerHTML; btn.disabled = true; btn.innerHTML = 'Preparing PDF…';
        try {
            if (window.fitTranscriptSheets) window.fitTranscriptSheets();
            var jsPDF = window.jspdf.jsPDF;
            var pdf = new jsPDF('p', 'mm', 'a4');
            // Each .page sheet is one full A4; render one PDF page per sheet.
            for (var i = 0; i < sheets.length; i++) {
                var canvas = await html2canvas(sheets[i], { scale: 2, useCORS: true, backgroundColor: '#ffffff' });
                var imgW = 210, imgH = canvas.height * imgW / canvas.width;
                if (imgH > 297) { imgH = 297; imgW = canvas.width * imgH / canvas.height; }
                var x = (210 - imgW) / 2;
                if (i > 0) pdf.addPage();
                pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', x, 0, imgW, imgH);
            }
            pdf.save(fileName + '.pdf');
        } catch (e) {
            console.error('PDF export failed:', e);
            alert('Could not generate the PDF. Please use the Print button instead.');
        } finally {
            btn.disabled = false; btn.innerHTML = label;
        }
    });
})();
</script>
</body>
</html>
