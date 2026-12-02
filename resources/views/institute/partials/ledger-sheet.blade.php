{{--
    =====================================================================
    PAGINATED ACADEMIC SHEET  (transcript design, shared)
    Used by: Consolidated Marksheet ($tableType='marks') and any other
             per-semester tabular document that should match the transcript.
    =====================================================================
    Same maroon/gold A4 design and pagination as the official transcript:
    two semesters per A4 sheet, header + student info repeated on each
    sheet, and the closing block (summary, signature, seal, barcode/QR,
    footer) on the LAST sheet only.

    Expects:
      $doc        — the request row (consolidated marksheet …)
      $docCode    — 'CM' (Auth-No registry document code)
      $section    — '22_26' | 'new'
      $docTitle   — ribbon title, e.g. 'Consolidated Marksheet'
      $tableType  — 'marks' | 'attendance'
      $semData    — [ ['label' => '1st Semester', 'rows' => [ …subject rows… ]], … ]
      $summary    — ['Label' => 'Value', …]  (the result summary box)
    Optional: $dupDoc / $authOverride (duplicate copy)
--}}
@php
    $__svc = app(\App\Services\DocumentAuthenticationService::class);

    /* ---------- Auth-No registry (serial / barcode / QR) ---------- */
    $auth = null;
    try {
        $auth = !empty($authOverride) ? $authOverride : $__svc->forSource($doc->getTable(), (int) $doc->getKey(), $docCode);
    } catch (\Throwable $e) { $auth = null; }
    $docSerial = (string) ($auth->document_serial_no ?? '');
    $barcodePng = null; $qrPng = null; $qrSvg = null; $qrUrl = '';
    if ($auth) {
        try { $barcodePng = $__svc->barcodeImage($auth); } catch (\Throwable $e) {}
        try { $qrPng = $__svc->qrImagePng($auth); } catch (\Throwable $e) {}
        if (!$qrPng) { try { $qrSvg = $__svc->qrImage($auth); } catch (\Throwable $e) {} }
        if (!empty($auth->auth_no)) {
            $qrUrl = rtrim((string) config('document_codes.verify_url_base'), '/') . '/' . $auth->auth_no;
        }
    }

    /* ---------- Council identity (mirror the LOR sheet) ---------- */
    $sectionCfg = collect(config('document_codes.sections'))->firstWhere('key', $section) ?: [];
    $orgName    = $auth?->organisationLabel() ?: ($sectionCfg['organisation'] ?? org_name('Globe Allied Healthcare Skill Council'));
    $orgCode    = $sectionCfg['org_code'] ?? org_short('GAHSC');
    $adminInfo  = \App\Models\AdminInfo::where('is_active', 1)->first() ?: \App\Models\AdminInfo::first();
    $orgAddress = $adminInfo->address ?? ('' . org_contact('address', ('' . org_contact('address', 'Ground Flr Right Side Blk, 4 Debinibas Road, Motijheel, Dumdum') . ', Kolkata-700074')));
    $orgPhone   = $adminInfo->phone   ?? org_contact('phone', '+91 9432 719 713');
    $orgEmail   = $adminInfo->email   ?? org_contact('email', 'globechealth@gmail.com');
    $orgWeb     = rtrim((string) ($adminInfo->website ?? ''), '/') ?: 'https://globechealth.ac.in';

    /* ---------- Candidate identity (student row) ---------- */
    $enrollmentNo = (string) ($doc->enrollment_no ?? '');
    if ($section === 'new') {
        $svc = new \App\Services\TranscriptNewService();
        $student = $svc->studentFor($enrollmentNo);
        $studentName = trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? ''));
        $fatherName  = $student->applicant_father_name ?? '';
        $motherName  = $student->applicant_mother_name ?? '';
        $dob         = $student->applicant_dob ?? '';
        $cSession    = (string) ($student->applicant_course_session ?? '');
        $courseName  = $student->applicant_course ?? ($doc->course ?? '');
        $rollNo      = (string) ($student->roll_no ?? '');
        $duration    = \App\Models\CreateCourse::where('academic_course_name', $courseName)->value('choose_duration') ?? '';
        $photoField  = 'applicant_profile';
    } else {
        $svc = new \App\Services\Transcript226Service();
        $student = $svc->studentFor($enrollmentNo);
        $studentName = $student->old_name ?? ($doc->student_name ?? '');
        $fatherName  = $student->old_fathername ?? '';
        $motherName  = $student->old_mothername ?? '';
        $dob         = $student->old_dob ?? '';
        $cSession    = (string) ($student->old_session ?? '');
        $courseName  = $student->old_course ?? ($doc->course ?? '');
        $rollNo      = (string) ($student->application_no ?? $student->serial_no ?? '');
        $duration    = \App\Models\ClgSkillDevelopment::where('course', $courseName)->where('deleted', 0)->value('duration') ?? '';
        $photoField  = 'old_profile_img';
    }
    $studentName = strtoupper(trim((string) $studentName) ?: (string) ($doc->student_name ?? ''));
    $fatherName  = strtoupper(trim((string) $fatherName));
    $motherName  = strtoupper(trim((string) $motherName));
    $courseName  = (string) ($courseName ?: ($doc->course ?? ''));
    $centre      = (string) ($doc->institute_name ?? '');
    if (preg_match('/^\d{4}$/', $cSession)) {
        $cSession = $cSession . '-' . substr((string) (((int) $cSession) + 1), -2);
    }
    $dobText = $dob ? \Illuminate\Support\Carbon::parse($dob)->format('d-m-Y') : '';

    /* ---------- Candidate photograph (inline base64) ---------- */
    $photoUrl = null;
    $pf = trim((string) ($student->{$photoField} ?? ''), '/');
    if ($pf !== '') {
        foreach ([
            storage_path('app/public/' . $pf),
            storage_path('app/public/studentdetails/' . $pf),
            storage_path('app/public/old_student/' . $pf),
            storage_path('app/public/old_student_new/' . $pf),
            public_path('storage/' . $pf),
        ] as $pp) {
            if (@is_file($pp) && @is_readable($pp)) {
                $ext = strtolower(pathinfo($pp, PATHINFO_EXTENSION));
                $photoUrl = 'data:image/' . ($ext === 'png' ? 'png' : 'jpeg') . ';base64,' . base64_encode(@file_get_contents($pp));
                break;
            }
        }
    }

    /* ---------- Signatory + official seal ---------- */
    $sign     = \App\Models\AddSign::first();
    $signImg  = ($sign && $sign->examination_controller) ? url('storage') . '/' . $sign->examination_controller : null;
    $stampImg = ($sign && $sign->stamp_pic) ? url('storage') . '/' . $sign->stamp_pic : null;

    /* ---------- Dates ---------- */
    $issuedAt = !empty($dupDoc)
        ? ($dupDoc->date_of_issue ?: (($authOverride ?? null)?->issue_date ?: null))
        : ($auth->issue_date ?? ($doc->issue_date ?? null));
    $shownDate = $issuedAt ? \Illuminate\Support\Carbon::parse($issuedAt)->format('d-m-Y') : '';

    /* ---------- Pagination: two semesters per sheet ---------- */
    $chunks = array_chunk($semData ?? [], 2);
    if (empty($chunks)) { $chunks = [[]]; }
    $pageCount = count($chunks);
    $lastChunk = $pageCount - 1;

    $pdfName = trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($docTitle ?? 'Document') . '_' . $enrollmentNo . '_' . $studentName), '_') ?: 'document';

    $colSpan = $tableType === 'attendance' ? 9 : 8;

    $hrsFmt = fn ($value) => ($value === null || $value === '')
        ? '—'
        : rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    $pctFmt = fn ($value) => ($value === null || $value === '')
        ? '—'
        : number_format((float) $value, 1) . '%';

    // Corner ornament inlined so html2canvas renders it (same as the transcript).
    $ornInner = '<g fill="none" stroke="#c9a24d" stroke-width="2.4" stroke-linecap="round">'
        . '<path d="M8 96 V34 Q8 8 34 8 H96"/><path d="M18 96 V40 Q18 18 40 18 H96" stroke-width="1.2"/>'
        . '<path d="M32 32 q20 -3 28 14 q-18 5 -28 -14z" fill="#c9a24d" stroke="none"/>'
        . '<path d="M32 32 q-3 20 14 28 q5 -18 -14 -28z" fill="#c9a24d" stroke="none"/>'
        . '<circle cx="32" cy="32" r="4.5" fill="#7a0f14" stroke="#c9a24d" stroke-width="1.5"/></g>';
@endphp
<style>
  :root { --maroon:#7a0f14; --gold:#c9a24d; --paper:#fdf7e6; --paper2:#f3e4bd; --green:#1d5a2e; --ink:#2b2320; }
  .ledger, .ledger * { box-sizing:border-box; }
  .ledger { font-family:Georgia,'Times New Roman',serif; color:var(--ink); }
  body { margin:0; background:#d9d4c7; }
  .ledger-wrap { display:flex; flex-direction:column; align-items:center; padding:20px; }
  .page { position:relative; width:794px; min-height:1123px; background:radial-gradient(ellipse at center,#fffcf1 45%,var(--paper) 80%,var(--paper2) 100%); border:10px solid var(--maroon); overflow:hidden; box-shadow:0 10px 35px rgba(0,0,0,.35); }
  .page::before { content:""; position:absolute; inset:0; opacity:.3; pointer-events:none;
    background-image:repeating-linear-gradient(45deg,rgba(201,162,77,.2) 0 1px,transparent 1px 16px),repeating-linear-gradient(-45deg,rgba(201,162,77,.2) 0 1px,transparent 1px 16px); }
  .frame { position:absolute; inset:8px; border:2px solid var(--gold); pointer-events:none; z-index:1; }
  .frame2 { position:absolute; inset:14px; border:1px dotted var(--gold); pointer-events:none; z-index:1; }
  .corner { position:absolute; width:110px; height:110px; z-index:2; }
  .corner svg { width:100%; height:100% }
  .tl{top:2px;left:2px}.tr{top:2px;right:2px;transform:scaleX(-1)}.bl{bottom:2px;left:2px;transform:scaleY(-1)}.br{bottom:2px;right:2px;transform:scale(-1,-1)}
  .content { position:relative; z-index:3; padding:34px 40px; }
  .fit { transform-origin:top left; }
  .watermark { position:absolute; inset:0; z-index:1; display:flex; align-items:center; justify-content:center; pointer-events:none; }
  .watermark img { width:430px; max-width:62%; opacity:.10; }

  .ledger header { text-align:center; }
  .ledger header h1 { margin:0; font-family:Impact,'Arial Narrow Bold',sans-serif; font-weight:400; font-size:42px; letter-spacing:1px; color:var(--maroon); }
  .ledger header .tag { color:var(--green); font-weight:bold; font-size:13px; margin:4px 0 8px; }
  .ledger header .addr { font-size:12px; line-height:1.5; }
  .ribbon { display:inline-block; margin:12px 0 4px; padding:6px 46px; background:var(--maroon); color:#f5e6b8; font-weight:bold; font-size:20px; letter-spacing:1px; border:2px solid var(--gold); border-radius:6px; }
  .tno { text-align:right; font-size:11px; margin-top:20px; margin-bottom:8px; }

  .info { display:grid; grid-template-columns:105px 1fr 1fr; gap:14px; margin-top:12px; padding:12px; border:1px solid var(--gold); border-radius:10px; background:rgba(255,255,255,.35); }
  .photo { width:105px; height:130px; border:2px solid var(--gold); display:flex; align-items:center; justify-content:center; font-size:11px; color:#888; background:#fff; text-align:center; overflow:hidden; }
  .info dl { margin:0; font-size:11.5px; display:grid; grid-template-columns:auto 1fr; gap:4px 10px; }
  .info dt { color:var(--maroon); font-weight:bold; } .info dd { margin:0; word-break:break-word; }

  table.ms { width:100%; border-collapse:collapse; margin-top:14px; font-size:11px; background:rgba(255,255,255,.45); }
  table.ms th { background:var(--maroon); color:#fff; padding:5px 3px; border:1px solid #a8434a; font-size:10.5px; }
  table.ms td { padding:5px 4px; border:1px solid #e0cf9f; text-align:center; }
  table.ms td.l { text-align:left; }
  table.ms tr.res td { font-weight:bold; color:var(--maroon); background:rgba(201,165,90,.15); }
  table.ms tr.gap td { height:12px; border:none; background:transparent; padding:0; }
  .sem { font-size:18px; font-weight:bold; color:var(--maroon); }

  .cum { display:grid; margin-top:14px; border:1px solid var(--gold); font-size:12px; text-align:center; }
  .cum > div { padding:8px 4px; border-right:1px solid var(--gold); }
  .cum .h { background:var(--maroon); color:#fff; font-weight:bold; display:flex; align-items:center; justify-content:center; }
  .cum b { display:block; font-size:15px; color:var(--maroon); margin-top:4px; }

  .sig-row { margin-top:0px; display:flex; justify-content:space-between; align-items:flex-end; }
  .sig { width:210px; text-align:center; }
  .sig img { height:48px; display:block; margin:0 auto 3px; mix-blend-mode:multiply; }
  .sig .line { border-top:1px solid var(--ink); padding-top:3px; font-size:12px; font-weight:bold; }
  .sig .role { font-size:10px; color:#555; font-weight:normal; }
  .contd { margin-top:16px; text-align:center; font-style:italic; font-size:11.5px; color:var(--maroon); }

  .vstrip { margin-top:5px; display:flex; justify-content:space-between; align-items:flex-end; }
  .vstrip .vbar { background:#fff; border:1.5px solid var(--gold); border-radius:4px; padding:5px 10px; }
  .vstrip .vbar img { display:block; width:240px; height:40px; object-fit:fill; }
  .vstrip .vqr { text-align:center; }
  .vstrip .vqr img { display:block; width:89px; height:80px; }
  .vstrip .vqr span { display:block; margin-top:2px; font-size:9px; letter-spacing:1.2px; text-transform:uppercase; color:#8a7a5c; }

  .note { position:absolute; left:64px; right:64px; bottom:36px; padding:4px 10px; text-align:center; background:var(--maroon); color:#fff; border-radius:12px; font-size:9px; z-index:4; }
  .page + .page { margin-top:24px; }

  .ledger-toolbar { position:fixed; top:0; left:0; right:0; background:#2c3e50; padding:10px 20px; display:flex; justify-content:center; gap:10px; z-index:200; }
  .ledger-toolbar button { padding:8px 18px; border:0; border-radius:4px; font-size:14px; cursor:pointer; color:#fff; }
  .ledger-toolbar .btn-print { background:#0d6efd; }

  @media print {
    @page { size: A4 portrait; margin: 0; }
    html, body { margin:0 !important; padding:0 !important; background:#fff !important; display:block;
      -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .ledger-toolbar { display:none !important; }
    .ledger-wrap { padding:0 !important; display:block; }
    .page { width:210mm !important; height:297mm !important; min-height:297mm !important; margin:0 auto !important;
      box-shadow:none !important; overflow:hidden;
      page-break-after:always; break-after:page; break-inside:avoid;
      -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .page:last-child { page-break-after:auto; break-after:auto; }
    .page + .page { margin-top:0 !important; }
  }
</style>

<div class="ledger-toolbar no-print">
    <button class="btn-print" id="downloadPdfBtn">&#11015; Download PDF</button>
    <button class="btn-print" style="background:#6c757d" onclick="window.print()">&#128424;&#65039; Print</button>
</div>

<div class="ledger"><div class="ledger-wrap">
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
      <div class="ribbon">{{ strtoupper($docTitle) }}</div>
      @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])
    </header>

    <section class="info">
      <div class="photo">
        @if($photoUrl)
            <img src="{{ $photoUrl }}" alt="Student Photo" style="width:100%;height:100%;object-fit:cover;">
        @else
            Student<br>Photo
        @endif
      </div>
      <dl>
        <dt>Student Name</dt><dd>{{ $studentName ?: '—' }}</dd>
        <dt>Father's Name</dt><dd>{{ $fatherName ?: '—' }}</dd>
        <dt>Mother's Name</dt><dd>{{ $motherName ?: '—' }}</dd>
        <dt>Date of Birth</dt><dd>{{ $dobText ?: '—' }}</dd>
        <dt>Enrollment No.</dt><dd>{{ $enrollmentNo ?: '—' }}</dd>
        <dt>Roll No.</dt><dd>{{ $rollNo ?: '—' }}</dd>
      </dl>
      <dl>
        <dt>Course Name</dt><dd>{{ $courseName ?: '—' }}</dd>
        <dt>Duration</dt><dd>{{ $duration ?: '—' }}</dd>
        <dt>Session</dt><dd>{{ $cSession ?: '—' }}</dd>
        <dt>Study Centre</dt><dd>{{ $centre ?: '—' }}</dd>
        <dt>Date of Issue</dt><dd>{{ $shownDate ?: '—' }}</dd>
      </dl>
    </section>

    <table class="ms">
      @if($tableType === 'attendance')
      <thead>
        <tr>
          <th rowspan="2">SEM</th><th rowspan="2">SL.<br>NO.</th><th rowspan="2">SUBJECT</th>
          <th colspan="2">SUBJECT HOURS</th><th colspan="2">ATTENDED</th><th colspan="2">PERCENTAGE</th>
        </tr>
        <tr><th>TH</th><th>PR</th><th>TH</th><th>PR</th><th>TH</th><th>PR</th></tr>
      </thead>
      @else
      <thead>
        <tr>
          <th rowspan="2">SEM</th><th rowspan="2">SL.<br>NO.</th><th rowspan="2">SUBJECT</th><th rowspan="2">CODE</th>
          <th colspan="3">MARKS</th><th rowspan="2">GRADE</th>
        </tr>
        <tr><th>THEORY</th><th>PRAC.</th><th>MAX</th></tr>
      </thead>
      @endif
      <tbody>
        @forelse($chunk as $group)
            @php
                $rows = $group['rows'] ?? [];
                $semLabel = trim((string) ($group['label'] ?? ''));
                $semTheory = 0; $semPrac = 0; $semMax = 0;
                foreach ($rows as $__r) {
                    $__r = (array) $__r;
                    $semTheory += (int) ($__r['theory_marks'] ?? 0);
                    $semPrac   += (int) ($__r['practical_marks'] ?? 0);
                    $semMax    += (int) ($__r['theory_max_marks'] ?? 0) + (int) ($__r['practical_max_marks'] ?? 0);
                }
            @endphp
            @foreach($rows as $ri => $row)
                @php $row = (array) $row; @endphp
                <tr>
                    @if($ri === 0)<td rowspan="{{ max(count($rows),1) }}" class="sem">{{ $semLabel ?: '—' }}</td>@endif
                    <td>{{ $ri + 1 }}</td>
                    <td class="l">{{ $row['subject_name'] ?? '' }}</td>
                    @if($tableType === 'attendance')
                        <td>{{ $hrsFmt($row['course_theory_hours'] ?? null) }}</td>
                        <td>{{ $hrsFmt($row['course_practical_hours'] ?? null) }}</td>
                        <td>{{ $hrsFmt($row['theory_hours'] ?? null) }}</td>
                        <td>{{ $hrsFmt($row['practical_hours'] ?? null) }}</td>
                        <td>{{ $pctFmt($row['theory_percentage'] ?? null) }}</td>
                        <td>{{ $pctFmt($row['practical_percentage'] ?? null) }}</td>
                    @else
                        <td>{{ $row['subject_code'] ?? '—' }}</td>
                        <td>{{ (int) ($row['theory_marks'] ?? 0) }}</td>
                        <td>{{ (int) ($row['practical_marks'] ?? 0) }}</td>
                        <td>{{ (int) ($row['theory_max_marks'] ?? 0) + (int) ($row['practical_max_marks'] ?? 0) }}</td>
                        <td>{{ strtoupper((string) ($row['grade'] ?? ($row['result'] ?? '—'))) }}</td>
                    @endif
                </tr>
            @endforeach
            @if($tableType !== 'attendance' && count($rows))
                <tr class="res">
                    <td colspan="4">SEMESTER TOTAL — {{ $semLabel }}</td>
                    <td>{{ $semTheory }}</td><td>{{ $semPrac }}</td><td>{{ $semMax }}</td><td></td>
                </tr>
            @endif
            {{-- Small gap so each semester reads as its own block. --}}
            @unless($loop->last)
                <tr class="gap"><td colspan="{{ $colSpan }}"></td></tr>
            @endunless
        @empty
            <tr><td colspan="{{ $colSpan }}">No records available.</td></tr>
        @endforelse
      </tbody>
    </table>

    @if($ci === $lastChunk)
      @if(!empty($summary))
      <div class="cum" style="grid-template-columns:repeat({{ count($summary) }},1fr);">
        @foreach($summary as $label => $value)
          <div>{{ $label }}<b>{{ $value }}</b></div>
        @endforeach
      </div>
      @endif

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
        @if($section === 'new')
          @include('verification._accreditation-logos', ['accredSize' => 56])
        @endif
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
      <div class="contd">Continued on the next page&hellip;</div>
    @endif
   </div>
  </div>

  @if($ci === $lastChunk)
    <div class="note">This is a system generated document. Does not require physical signature.</div>
  @endif
</div>
@endforeach
</div></div>

<script>
// Keep every sheet within ONE A4: shrink a sheet (width-compensated) only if its
// content would otherwise overflow, so nothing spills onto a second page.
window.fitLedgerSheets = function () {
  document.querySelectorAll('.page').forEach(function (page) {
    var fit = page.querySelector('.fit');
    var content = page.querySelector('.content');
    if (!fit || !content) return;
    fit.style.transform = 'none'; fit.style.width = '';
    var cs = getComputedStyle(content);
    var padT = parseFloat(cs.paddingTop) || 0, padB = parseFloat(cs.paddingBottom) || 0;
    var availH = 1123 - padT - padB - 46;
    var availW = fit.offsetWidth, h = fit.offsetHeight;
    if (h <= 0 || availW <= 0) return;
    var s = Math.min(1, availH / h);
    if (s > 0.995) return;
    fit.style.width = (availW / s) + 'px';
    fit.style.transform = 'scale(' + s.toFixed(4) + ')';
  });
};
window.addEventListener('load', window.fitLedgerSheets);
window.addEventListener('beforeprint', window.fitLedgerSheets);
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
            if (window.fitLedgerSheets) window.fitLedgerSheets();
            var jsPDF = window.jspdf.jsPDF;
            var pdf = new jsPDF('p', 'mm', 'a4');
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
