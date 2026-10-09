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
  :root { --maroon:#7a0f14; --gold:#c9a55a; --paper:#fdf6e3; --paper2:#f6e7bf; --green:#1d5a2e; --ink:#2b2320; }
  * { box-sizing:border-box; }
  body { margin:0; background:#d9d4c7; display:flex; flex-direction:column; align-items:center; padding:20px; font-family:Georgia,'Times New Roman',serif; color:var(--ink); }
  .page { position:relative; width:794px; min-height:1123px; background:radial-gradient(ellipse at center,var(--paper) 55%,var(--paper2) 100%); border:10px solid var(--maroon); overflow:hidden; box-shadow:0 10px 35px rgba(0,0,0,.35); }
  .page::before { content:""; position:absolute; inset:0; opacity:.35; pointer-events:none;
    background-image:repeating-linear-gradient(45deg,rgba(201,165,90,.18) 0 1px,transparent 1px 14px),repeating-linear-gradient(-45deg,rgba(201,165,90,.18) 0 1px,transparent 1px 14px); }
  .frame { position:absolute; inset:14px; border:2px solid var(--gold); outline:1px solid var(--gold); outline-offset:-7px; pointer-events:none; }
  .corner { position:absolute; width:90px; height:90px; }
  .corner svg { width:100%; height:100% }
  .tl{top:8px;left:8px}.tr{top:8px;right:8px;transform:scaleX(-1)}.bl{bottom:8px;left:8px;transform:scaleY(-1)}.br{bottom:8px;right:8px;transform:scale(-1,-1)}
  .content { position:relative; padding:34px 40px; }

  header { text-align:center; }
  header h1 { margin:0; font-family:Impact,'Arial Narrow Bold',sans-serif; font-weight:400; font-size:38px; letter-spacing:1px; color:var(--maroon); }
  header .tag { color:var(--green); font-weight:bold; font-size:13px; margin:4px 0 8px; }
  header .addr { font-size:12px; line-height:1.5; }
  .ribbon { display:inline-block; margin:12px 0 4px; padding:6px 46px; background:var(--maroon); color:#f5e6b8; font-weight:bold; font-size:20px; letter-spacing:1px; border:2px solid var(--gold); border-radius:6px; }
  .tno { text-align:right; font-size:11px; }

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
  .sign { text-align:center; padding-top:34px; }
  .sign span { display:block; border-top:1px solid var(--ink); padding-top:4px; }
  .note { margin-top:14px; text-align:center; background:var(--maroon); color:#fff; border-radius:20px; padding:6px; font-size:11px; }

  .toolbar { position:fixed; top:0; left:0; right:0; background:#2c3e50; padding:10px 20px; display:flex; justify-content:center; gap:10px; z-index:200; }
  .toolbar button { padding:8px 18px; border:0; border-radius:4px; font-size:14px; cursor:pointer; color:#fff; }
  .btn-print { background:#0d6efd; }

  @media print {
    @page { size: A4 portrait; margin: 0; }
    html, body { background:none; padding:0; display:block; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .toolbar { display:none !important; }
    .page { margin:0 auto; box-shadow:none; }
  }
</style>
</head>
<body>
@include('verification._auth-strip', ['authDoc' => $transcript ?? null])
<div class="toolbar no-print">
    <button class="btn-print" id="downloadPdfBtn">&#11015; Download PDF</button>
</div>

@php
    // ===== STUDENT 22-26 — dynamic data (Transcript226Service::buildTranscriptViewData) =====
    $dup = $dupDoc ?? null;
    $transcriptNo = $dup && $dup->duplicate_no
        ? (string) $dup->duplicate_no
        : (string) ($transcript->transcript_no ?? '');

    // Display-only (§14): G2 transcripts show the registry Document Serial No.,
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

    // Duplicate prints its own issue date; original prints the transcript's.
    $shownDate = $dup && $dup->date_of_issue
        ? \Carbon\Carbon::parse($dup->date_of_issue)->format('d-m-Y')
        : ($transcript->issue_date ? \Carbon\Carbon::parse($transcript->issue_date)->format('d-m-Y') : '');

    // Student identity (22-26 student tables only — old_* fields).
    $studentName = trim((string) ($student->old_name ?? $transcript->student_name ?? ''));
    $fatherName  = trim((string) ($student->old_fathername ?? ''));
    $motherName  = trim((string) ($student->old_mothername ?? ''));
    $dob         = trim((string) ($student->old_dob ?? ''));
    // 22-26 students have no roll_no column — application no. is the roll identity.
    $rollNo      = trim((string) ($student->application_no ?? $student->serial_no ?? ''));

    $courseName  = trim((string) ($transcript->course ?? ''));
    $duration    = \App\Models\ClgSkillDevelopment::where('course', $courseName)->where('deleted', 0)->value('duration') ?? '';
    $session     = trim((string) ($student->old_session ?? ''));
    $centre      = trim((string) (($transcript->institute_name ?? '') ?: ($institute->institute_name ?? '') ?: ($student->old_centre ?? '')));

    // Council identity block (matches the other official documents).
    $adminInfo = \App\Models\AdminInfo::first();
    $councilAddr = ($adminInfo && $adminInfo->is_active && $adminInfo->address)
        ? $adminInfo->address
        : 'Registered Office: 248, Global Education House, 2nd Floor, Sector-12, Dwarka, New Delhi - 110075, India';
    $councilWeb   = ($adminInfo && $adminInfo->is_active && $adminInfo->website) ? $adminInfo->website : 'http://rahsc-india.org';
    $councilEmail = ($adminInfo && $adminInfo->is_active && $adminInfo->email) ? $adminInfo->email : 'info.rahscindia@gmail.com';

    // Student photo (same storage conventions as the 22-26 marksheet front).
    $pf = ltrim((string) ($student->old_profile_img ?? ''), '/');
    $photoUrl = $pf
        ? (strpos($pf, 'studentdetails/') === 0 ? asset('storage/' . $pf) : asset('storage/old_student/' . $pf))
        : null;
    $photoUrlAlt = ($pf && strpos($pf, 'studentdetails/') !== 0) ? asset('storage/old_student_new/' . $pf) : null;

    // Duplicate generation (1st / 2nd / 3rd copy…).
    $dupCount = $dup ? \App\Models\Duplicate226Application::generationFor($dup) : null;

    $pdfName = 'Transcript_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($transcript->enrollment_no ?? '') . '_' . ($transcript->student_name ?? '')), '_');
@endphp

<div class="page">
  <div class="frame"></div>
  <svg width="0" height="0" style="position:absolute"><defs>
    <g id="orn" fill="none" stroke="#c9a55a" stroke-width="2.2" stroke-linecap="round">
      <path d="M6 100 V30 Q6 6 30 6 H100"/><path d="M18 100 V40 Q18 18 40 18 H100" stroke-width="1.2"/>
      <path d="M30 30 q18 -2 26 14 q-16 4 -26 -14z" fill="#c9a55a" stroke="none"/>
      <path d="M30 30 q-2 18 14 26 q4 -16 -14 -26z" fill="#c9a55a" stroke="none"/>
      <circle cx="30" cy="30" r="4" fill="#7a0f14" stroke="none"/></g></defs></svg>
  <div class="corner tl"><svg viewBox="0 0 110 110"><use href="#orn"/></svg></div>
  <div class="corner tr"><svg viewBox="0 0 110 110"><use href="#orn"/></svg></div>
  <div class="corner bl"><svg viewBox="0 0 110 110"><use href="#orn"/></svg></div>
  <div class="corner br"><svg viewBox="0 0 110 110"><use href="#orn"/></svg></div>

  <div class="content">
    <div class="tno">Serial No.: <b>{{ $docSerial ?: '—' }}</b></div>
    <header>
      <h1>RURAL ALLIED HEALTHCARE SKILL COUNCIL OF INDIA</h1>
      <div class="tag">(An Autonomous Institution, Recognized by the Government of India)</div>
      <div class="addr">{{ $councilAddr }}<br>{{ $councilWeb }} | {{ $councilEmail }}</div>
      <div class="ribbon">OFFICIAL TRANSCRIPT</div>
    </header>

    <section class="info">
      <div class="photo">
        @if($photoUrl)
            <img src="{{ $photoUrl }}" alt="Student Photo" style="width:100%;height:100%;object-fit:cover;"
                 onerror="this.onerror=null;if(this.src.indexOf('old_student_new')===-1&&'{{ $photoUrlAlt }}'!==''){this.src='{{ $photoUrlAlt }}'}else{this.style.display='none';this.parentNode.innerHTML='<div style=\'color:#888;font-size:11px;text-align:center\'>No Photo</div>';}">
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
        <dt>Roll No.</dt><dd>{{ $rollNo ?: '—' }}</dd>
      </dl>
      <dl>
        <dt>Course Name</dt><dd>{{ $courseName ?: '—' }}</dd>
        <dt>Duration</dt><dd>{{ $duration ?: '—' }}</dd>
        <dt>Session</dt><dd>{{ $session ?: '—' }}</dd>
        <dt>Study Centre</dt><dd>{{ $centre ?: '—' }}</dd>
        <dt>Date of Issue</dt><dd>{{ $shownDate ?: '—' }}</dd>
      </dl>
    </section>

    <table>
      <thead>
        <tr><th rowspan="2">SEM</th><th rowspan="2">CODE</th><th rowspan="2">SUBJECT</th>
          <th colspan="3">MAX MARKS</th><th colspan="3">MARKS OBTAINED</th>
          <th rowspan="2">GRADE</th><th rowspan="2">GP</th><th rowspan="2">CP</th><th rowspan="2">RESULT</th></tr>
        <tr><th>INT</th><th>EXT</th><th>TOT</th><th>INT</th><th>EXT</th><th>TOT</th></tr>
      </thead>
      <tbody>
        @forelse($yearData as $year)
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
                $maxTot = (int) $year['full'];
                $obtTot = (int) $year['obtained'];
                $yearPct = $maxTot > 0 ? round(($obtTot / $maxTot) * 100, 2) : null;
                $yearResult = $yearPct === null ? '—' : ($yearPct >= 40 ? 'PASS' : 'FAIL');
            @endphp
            @foreach($rows as $ri => $r)
                @php
                    $im  = (int) ($r->theory_max_marks ?? 0);      // theory max  → INT
                    $pm  = (int) ($r->practical_max_marks ?? 0);   // practical max → EXT
                    $tm  = (int) ($r->theory_marks ?? 0);
                    $pmm = (int) ($r->practical_marks ?? 0);
                    $gpMap = ['A+' => 9, 'A' => 8, 'B+' => 7, 'B' => 6, 'C' => 5, 'D' => 4];
                    $gp = $gpMap[strtoupper(trim((string) ($r->grade ?? '')))] ?? null;
                @endphp
                <tr>
                    @if($ri === 0)<td rowspan="{{ count($rows) }}" class="sem">{{ $semLabel }}<sup>{{ $semSup }}</sup></td>@endif
                    <td>{{ $r->subject_code ?: '—' }}</td>
                    <td class="l">{{ $r->subject_name }}</td>
                    <td>{{ $im ?: '--' }}</td>
                    <td>{{ $pm ?: '--' }}</td>
                    <td>{{ ($im + $pm) ?: '--' }}</td>
                    <td>{{ $im > 0 ? $tm : '--' }}</td>
                    <td>{{ $pm > 0 ? $pmm : '--' }}</td>
                    <td>{{ ($im + $pm) > 0 ? ($tm + $pmm) : '--' }}</td>
                    <td class="g">{{ $r->grade ?: '—' }}</td>
                    <td>{{ $gp ?? '—' }}</td>
                    <td>—</td>
                    @if($ri === 0)<td rowspan="{{ count($rows) }}">{{ $yearResult }}</td>@endif
                </tr>
            @endforeach
            <tr class="res">
                <td colspan="6">SEMESTER RESULT &nbsp; MARKS - {{ $obtTot }} / {{ $maxTot }}</td>
                <td colspan="4">PERCENTAGE - {{ $yearPct !== null ? $yearPct . '%' : '—' }}</td>
                <td colspan="2">{{ $yearResult }}</td>
            </tr>
        @empty
            <tr><td colspan="12">No subject data available.</td></tr>
        @endforelse
      </tbody>
    </table>

    @php
        $totalHours = (int) $grandTheoryHours + (int) $grandPracticalHours;
        $overallResult = ($percentage !== null && $percentage >= 40) ? 'PASS' : 'FAIL';
    @endphp
    <div class="cum">
      <div class="h">CUMULATIVE PERFORMANCE</div>
      <div>Total Marks<b>{{ $grandObtained }} / {{ $grandFull }}</b></div>
      <div>Aggregate %<b>{{ $percentage !== null ? $percentage . '%' : '—' }}</b></div>
      <div>Grade Secured<b>{{ $overallGrade }}</b></div>
      <div>Total Hours<b>{{ $totalHours }}</b></div>
      <div>Result<b>{{ $grandFull > 0 ? $overallResult : '—' }}</b></div>
    </div>

    <div class="grades"><b>Grade &amp; Grade Points:</b><span>A+ (9)</span><span>A (8)</span><span>B+ (7)</span><span>B (6)</span><span>C (5)</span><span>D (4)</span><span>E (Fail)</span><span>Min. passing: 40% in each paper</span></div>

    <div class="foot">
      <div><b style="color:var(--maroon)">Verification</b><br>This document can be verified at {{ $councilWeb }} or by emailing {{ $councilEmail }}, quoting the Serial No.</div>
      <div class="sign"><span>Controller of Examinations</span></div>
    </div>
    @if($dup)
        <div class="note">DUPLICATE TRANSCRIPT — COPY {{ $dupCount }} — SERIAL NO. {{ $docSerial ?: '—' }} — ISSUED {{ $shownDate ?: now()->format('d-m-Y') }}</div>
    @else
        <div class="note">This is a computer-generated document. Verify its authenticity at {{ $councilWeb }}.</div>
    @endif
  </div>
</div>

<script>
    document.getElementById('downloadPdfBtn').addEventListener('click', function () {
        var original = document.title;
        document.title = '{{ $pdfName }}';
        window.addEventListener('afterprint', function restore() {
            document.title = original;
            window.removeEventListener('afterprint', restore);
        });
        setTimeout(function () { window.print(); }, 60);
    });
</script>
</body>
</html>
