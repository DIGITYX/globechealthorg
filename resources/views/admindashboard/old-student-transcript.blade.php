<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Never cache this page: the print layout changes are CSS-only, and a
         stale cached copy makes "Download PDF" print the OLD layout (wrong page
         count / white border / toolbar visible) even after the code is fixed. --}}
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Transcript Statement - {{ $transcript->student_name }} ({{ $transcript->enrollment_no }})</title>
    <style>
        /* Authored in points (pt) 1:1 with the source PDF (A4 = 595.28 x 841.89 pt). */
        :root {
            --maroon: #82282a;       /* page background / band */
            --tmaroon: #6d2629;      /* all content text + table borders (matched to PDF: 109,38,41) */
            --gold-title: #efc01d;   /* header title */
            --gold-th: #eda41b;      /* table header row-1 background */
            --grid: #555555;         /* table grid lines — soft "light black" (info + marks) */
            --val: #6d2629;          /* values */
            --black: #37383f;        /* info-grid keys (matched to PDF: 55,58,64) */
            --hours: #6d2629;        /* "Hours" sub-label */
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; background: #555; display: flex; flex-direction: column; align-items: center; min-height: 100vh; padding: 24px 12px 60px; }
        .toolbar { position: fixed; top: 0; left: 0; right: 0; background: #2c3e50; padding: 10px 20px; display: flex; justify-content: center; gap: 10px; z-index: 200; }
        .toolbar button { padding: 8px 18px; border: 0; border-radius: 4px; font-size: 14px; cursor: pointer; color: #fff; }
        .btn-print { background: #0d6efd; }
        .btn-image { background: var(--maroon); }

        @if(!empty($simpleMode))
        /* Institute/simple view: plain action footer like the result marksheet pages. */
        .toolbar { display: none !important; }
        .action-footer { display: flex; justify-content: center; gap: 12px; padding: 18px 0 6px; }
        .action-footer .btn-outline { padding: 9px 20px; border-radius: 6px; border: 1px solid #444; font-size: 14px; cursor: pointer; text-decoration: none; color: #212529; background: #fff; }
        .action-footer .btn-outline-primary { background: #0d6efd; border-color: #0d6efd; color: #fff; }
        .action-footer .btn-outline-secondary { background: #6c757d; border-color: #6c757d; color: #fff; }
        .action-footer .btn-outline-dark:hover { opacity: .9; }
        @endif

        /* Fixed 1000 x 1414px layout (A4 1:1.414). For print the whole sheet is
           scaled down as ONE layer via transform:scale — this keeps every border
           even (same technique as the old-student marksheet). */
        .sheet {
            width: 1000px; min-height: 1414px; position: relative;
            background-color: var(--maroon);
            background-image: url('{{ asset('assets/images/transcript-bg-p2.png') }}');   /* page 2+ : no header band */
            background-size: 100% 100%; background-repeat: no-repeat;
            box-shadow: 0 12px 45px rgba(0,0,0,.5); overflow: hidden;
            color: var(--maroon);
        }
        .sheet.first { background-image: url('{{ asset('assets/images/transcript-bg.png') }}'); } /* page 1 : header band */
        .sheet-wrap { margin: 0 0 20px; }
        .sheet-wrap:first-of-type { margin-top: 52px; }

        /* ---- header on the maroon band (page 1 only) ---- */
        .brand { position: absolute; top: 0; left: 0; width: 100%; height: 183px; z-index: 3; }
        .brand .logo { position: absolute; left: 34px; top: 57px; width: 89px; height: 89px; border-radius: 50%; overflow: hidden; background: #fff; }
        .brand .logo img { width: 89px; height: 89px; object-fit: contain; }
        .brand .title { position: absolute; left: 151px; top: 76px; font-weight: 700; font-size: 27px; line-height: 1; color: var(--gold-title); white-space: nowrap; text-transform: uppercase; border-bottom: 2.5px solid var(--gold-title); padding-bottom: 4px; }
        .brand .sub { position: absolute; left: 214px; top: 129px; font-weight: 700; font-size: 13px; line-height: 1; color: #fff; text-transform: uppercase; }

        /* ---- card content ---- */
        /* Bottom padding clears the background image's decorative bottom border
           so the footer (Date of Issue / Email / signature) is never clipped by
           it. fitSheets() reads this padding, so the content auto-scales to sit
           above the border. */
        .page-body { position: relative; z-index: 2; padding: 60px 59px 96px 55px; }
        .sheet.first .page-body { padding-top: 205px; }
        .pb-inner { transform-origin: top left; }  /* JS scales this to fit long tables on one A4; top-left so the width-compensated content fills from the left padding */

        .doc-title { text-align: center; font-weight: 700; font-size: 37px; line-height: 1; color: var(--tmaroon); text-transform: uppercase; margin-bottom: 8px; }
        .doc-title span { display: inline-block; border-bottom: 3px solid var(--tmaroon); padding-bottom: 3px; }

        /* ---- info grid ---- */
        /* single-draw borders (each grid line drawn once) so internal + outer lines are uniform & light in the PDF */
        table.info { width: 100%; border-collapse: separate; border-spacing: 0; table-layout: fixed; margin-top: 50px; font-size: 17px; border-top: 1px solid var(--grid); border-left: 1px solid var(--grid); }
        table.info td { border: 0; border-right: 1px solid var(--grid); border-bottom: 1px solid var(--grid); padding: 13px 10px; vertical-align: top; line-height: 1.15; }
        table.info td.left { width: 48.2%; }
        table.info .k { font-weight: 700; color: var(--black); }
        table.info .v { font-weight: 400; color: var(--val); }
        table.info td.whole { font-weight: 400; color: var(--tmaroon); }

        /* ---- marks table ---- */
        table.marks { width: 100%; border-collapse: separate; border-spacing: 0; table-layout: fixed; margin-top: 16px; border-top: 1px solid var(--grid); border-left: 1px solid var(--grid); }
        table.marks th, table.marks td { border: 0; border-right: 1px solid var(--grid); border-bottom: 1px solid var(--grid); text-align: center; }
        table.marks tr.h1 th { background: var(--gold-th); color: var(--tmaroon); font-weight: 700; text-transform: uppercase; padding: 7px 3px; font-size: 13px; line-height: 1.1; }
        table.marks tr.h2 th { background: transparent; color: var(--tmaroon); font-weight: 700; text-transform: uppercase; padding: 4px 2px; font-size: 8px; line-height: 1; }
        table.marks tbody td { padding: 8px 3px; color: var(--tmaroon); font-size: 13px; font-weight: 400; line-height: 1.05; }
        table.marks tbody td.sl { font-weight: 700; font-size: 20px; color: var(--tmaroon); }
        table.marks tbody td.subj { text-align: left; padding-left: 10px; font-size: 17px; color: var(--tmaroon); }
        table.marks tbody td .u { display: block; font-size: 13px; font-weight: 700; color: var(--hours); }
        table.marks td.year { position: relative; }
        table.marks td.year .yr { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-90deg); font-weight: 700; font-size: 22px; color: var(--tmaroon); white-space: nowrap; letter-spacing: 1px; }
        table.marks tr.total td { font-weight: 700; font-size: 13px; color: var(--tmaroon); }
        table.marks tr.total td.tl { font-size: 17px; }
        table.marks tr.total td.tp { font-size: 18px; }

        /* ---- certification (last sheet) ---- */
        .legend { margin-top: 22px; font-size: 18px; line-height: 1.2; color: #333; }
        .certify { margin-top: 22px; font-size: 18px; line-height: 1.2; color: #333; text-align: justify; }
        .certify b { font-weight: 700; }
        .agg { margin-top: 26px; font-size: 18px; font-weight: 700; color: #333; }
        .agg .n { font-size: 20px; color: var(--tmaroon); }
        .sign-row { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; margin: 16px 0 28px; }
        .sign-box { text-align: center; }
        .sign-box img { height: 67px; display: block; margin: 0 auto 3px; }
        .sign-box .n { font-size: 18px; color: var(--tmaroon); }
        .sign-box .o { font-size: 18px; color: var(--tmaroon); }
        .issue { font-size: 18px; color: #333; }
        .issue .email { color: var(--val); }

        /* duplicate overlay */
        .dup-band { position: absolute; top: 0; left: 50%; transform: translateX(-50%); background: var(--maroon); color: #fff; font-size: 15px; font-weight: 800; letter-spacing: 3px; padding: 7px 27px; border-radius: 0 0 6px 6px; z-index: 210; }
        /* duplicate note — in normal flow, between the title and the info table
           (not an overlay on top), so the rest of the layout is unchanged */
        .dup-note { position: absolute;
    left: 50%;
    transform: translateX(-50%);
    background: #a93226;
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 3px;
    padding: 6px 22px;
    border-radius: 0 0 6px 6px;
    z-index: 61;
}

        @media print {
            /* Explicit A4 size (mm, not the keyword) gives the best chance that
               "Save as PDF" picks A4 automatically. The sheet is an A4-shaped
               design, so on A4 it prints edge-to-edge with NO white border. */
            @page { size: 210mm 297mm; margin: 0; }
            html, body { background: #fff !important; padding: 0; margin: 0; display: block;
                -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .toolbar, .action-footer { display: none !important; }
            /* Full-bleed A4, one year-sheet per page, for ANY sheet count.
               zoom (NOT transform:scale) is used so the scaled size affects the
               LAYOUT box — Chrome's print pagination then sees each sheet as a
               real 210x297mm page and keeps it to ONE page. transform:scale is
               visual only (layout box stays 1414px/374mm), which overflowed the
               page and produced the extra/blank pages.
               1000px*0.7937 = 793.7px = 210mm,  1414px*0.7937 = 1122px = 297mm.
               NOTE: this fills A4. If the print dialog's Paper size is Letter
               (216x279mm) the 297mm height overflows — set Paper size to A4. */
            .sheet-wrap {
                width: 210mm; height: 297mm; overflow: hidden; margin: 0 auto !important;
                page-break-after: always; break-after: page; break-inside: avoid;
            }
            .sheet-wrap:last-of-type { page-break-after: auto; break-after: auto; }
            .sheet {
                width: 1000px; height: 1414px; min-height: 0; margin: 0; box-shadow: none;
                zoom: 0.7937;
                -webkit-print-color-adjust: exact; print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
@include('verification._auth-strip', ['authDoc' => $transcript ?? null])
    <div class="toolbar no-print">
        <button class="btn-print" id="downloadPdfBtn">&#11015; Download PDF</button>
    </div>
    @if(!empty($simpleMode))
    <div class="no-print action-footer">
        <button onclick="document.getElementById('downloadPdfBtn').click()" class="btn-outline btn-outline-primary">&#11015; download transcript</button>
        <button onclick="printTranscript()" class="btn-outline btn-outline-secondary">&#128424;&#65039; print</button>
        <a href="{{ url()->previous() }}" class="btn-outline btn-outline-dark">&larr; back</a>
    </div>
    @endif

    @php
        $dup = $dupDoc ?? null;
        $shownDate = $dup && $dup->date_of_issue
            ? \Carbon\Carbon::parse($dup->date_of_issue)->format('d-m-Y')
            : ($transcript->issue_date ? \Carbon\Carbon::parse($transcript->issue_date)->format('d-m-Y') : '');
        $studentName = strtoupper($student->old_name ?? $transcript->student_name);
        $fatherName  = $student->old_fathername ?? '';
        $sex         = ucfirst(strtolower($student->old_gender ?? ($student->gender ?? '')));
        $relWord     = strtolower($sex) === 'female' ? 'D/O' : 'S/O';
        $salut       = strtolower($sex) === 'female' ? 'Ms.' : 'Mr.';
        $pronoun     = strtolower($sex) === 'female' ? 'She' : 'He';
        $dob         = $student->old_dob ?? '';
        $courseName  = $transcript->course;
        $duration    = \App\Models\ClgSkillDevelopment::where('course', $transcript->course)->where('deleted', 0)->value('duration') ?? '';
        $admissionDate = $admissionDate ?? $student->old_admission_date ?? ($student->admission_date ?? '');
        $admission     = $admissionDate;
        // Display-only: show the registry Document Serial No. (never the legacy
        // transcript_no). A duplicate uses its DP row's serial (shared as
        // $authOverride); a primary resolves by source/logical. Applies to all
        // sections rendered through this view (old primary + 22-26/new duplicate).
        try {
            $__tsvc = app(\App\Services\DocumentAuthenticationService::class);
            $__trow = (isset($authOverride) && $authOverride) ? $authOverride
                : $__tsvc->resolveForView($transcript->getTable(), (int) $transcript->getKey(), $transcript->section ?? null, $transcript->enrollment_no ?? null, 'TR');
            $transcriptNo = (string) ($__trow?->document_serial_no ?? '');
        } catch (\Throwable $e) { $transcriptNo = ''; }
        $commence    = $student->old_course_start ?? '';
        $completion  = $student->old_course_end ?? '';
        $pctText     = $percentage !== null ? $percentage . '%' : '';
        $logo        = asset('assets/images/old-logo.webp');
        $signImg     = asset('assets/images/old-sign.png');
        $totalYears  = count($yearData);
        $pdfName     = 'Transcript_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
                        ($transcript->enrollment_no ?? '') . '_' . ($student->old_name ?? $transcript->student_name ?? '')), '_');
    @endphp

    @forelse($yearData as $yi => $year)
        @php
            $rows = $year['rows'];
            $rc = max(count($rows), 1);
            $tHrsSum = 0; $pHrsSum = 0; $tMarkSum = 0; $pMarkSum = 0;
        @endphp
        <div class="sheet-wrap"><div class="sheet {{ $yi === 0 ? 'first' : '' }}">
            @if($dup)
                @php
                    // Generation number: 1st, 2nd, 3rd… copy of the transcript
                    // for this enrollment.
                    $dupCount = $dup instanceof \App\Models\Duplicate226Document
                        ? \App\Models\Duplicate226Application::generationFor($dup)
                        : ($dup instanceof \App\Models\DuplicateNewDocument
                            ? \App\Models\DuplicateNewApplication::generationFor($dup)
                            : \App\Models\OldDuplicateApplication::duplicateGenerationFor($dup));
                @endphp
                
            @endif

            @if($yi === 0)
                <div class="brand">
                    <div class="logo"><img src="{{ $logo }}" alt="RAHSC"></div>
                    <div class="title">Rural Allied Healthcare Skill Council of India</div>
                    <div class="sub">(An Autonomous Institution, Recognized by the Government of India)</div>
                </div>
            @endif

            <div class="page-body"><div class="pb-inner">
                <div class="doc-title"><span>Transcript Statement</span></div>
                @if($dup)
                <div class="dup-note">DUPLICATE DOCUMENT {{ $dupCount }}</div>
                @endif
                <table class="info">
                    <tr>
                        <td class="left whole">NAME: {{ $studentName }}</td>
                        <td><span class="k">ENROLLMENT NO.</span> <span class="v">{{ $transcript->enrollment_no }}</span></td>
                    </tr>
                    <tr>
                        <td class="left"><span class="k">SEX:</span> <span class="v">{{ $sex }}</span></td>
                        <td><span class="k">COMMENCEMENTS OF PROGRAMME:</span> <span class="v">{{ $commence }}</span></td>
                    </tr>
                    <tr>
                        <td class="left"><span class="k">DATE OF BIRTH:</span> <span class="v">{{ $dob }}</span></td>
                        <td><span class="k">COMPLETION OF PROGRAMME:</span> <span class="v">{{ $completion }}</span></td>
                    </tr>
                    <tr>
                        <td class="left"><span class="k">NAME OF THE COURSE:</span> <span class="v">{{ $courseName }}</span></td>
                        <td><span class="k">MEDIUM OF INSTRUCTION:</span> <span class="v">ENGLISH</span></td>
                    </tr>
                    <tr>
                        <td class="left"><span class="k">DURATION OF THE COURSE:</span> <span class="v">{{ $duration }}</span></td>
                        <td><span class="k">AGGREGATE (%) OF MARKS:</span> <span class="v">{{ $pctText }}</span></td>
                    </tr>
                    <tr>
                        <td class="left"><span class="k">DATE OF ADMISSION:</span> <span class="v">{{ $admission }}</span></td>
                        <td><span class="k">SERIAL NO:</span> <span class="v">{{ $transcriptNo ?: '—' }}</span></td>
                    </tr>
                    <tr>
                        <td class="left whole">GRADE SECURED: {{ $overallGrade }}</td>
                        <td class="whole"></td>
                    </tr>
                </table>

                <table class="marks">
                    <colgroup>
                        <col style="width:5.3%"><col style="width:4.9%"><col style="width:27.1%">
                        <col style="width:7.78%"><col style="width:7.78%"><col style="width:7.78%">
                        <col style="width:7.78%"><col style="width:7.78%"><col style="width:7.78%">
                        <col style="width:7.97%"><col style="width:7.97%">
                    </colgroup>
                    <tr class="h1">
                        <th>YEAR</th>
                        <th>SL.<br>NO.</th>
                        <th>SUBJECT'S OFFERED</th>
                        <th colspan="3">THEORY HOURS</th>
                        <th colspan="3">PRACTICAL HOURS</th>
                        <th colspan="2">MARKS<br>OBTAINED%</th>
                    </tr>
                    <tr class="h2">
                        <td class="year" rowspan="{{ $rc + 2 }}"><span class="yr">{{ $year['year'] }}</span></td>
                        <th class="blank"></th><th class="blank"></th>
                        <th>PRESCRIBED</th><th>ALLOTTED</th><th>ATTENDED</th>
                        <th>PRESCRIBED</th><th>ALLOTTED</th><th>ATTENDED</th>
                        <th>THEORY</th><th>PRACTICAL</th>
                    </tr>
                    @foreach($rows as $ri => $r)
                        @php
                            $tHrs = (int) ($r->theory_hours ?? 0);
                            $pHrs = (int) ($r->practical_hours ?? 0);
                            $tMk  = (int) ($r->theory_marks ?? 0);
                            $pMk  = (int) ($r->practical_marks ?? 0);
                            $tHrsSum += $tHrs; $pHrsSum += $pHrs; $tMarkSum += $tMk; $pMarkSum += $pMk;
                        @endphp
                        <tr>
                            <td class="sl">{{ $ri + 1 }}</td>
                            <td class="subj">{{ $r->subject_name }}</td>
                            <td>{{ $tHrs }}<span class="u">Hours</span></td>
                            <td>{{ $tHrs }}<span class="u">Hours</span></td>
                            <td>{{ $tHrs }}<span class="u">Hours</span></td>
                            <td>{{ $pHrs }}<span class="u">Hours</span></td>
                            <td>{{ $pHrs }}<span class="u">Hours</span></td>
                            <td>{{ $pHrs }}<span class="u">Hours</span></td>
                            <td>{{ $tMk }}</td>
                            <td>{{ $pMk }}</td>
                        </tr>
                    @endforeach
                    <tr class="total">
                        <td class="tl" colspan="2">Total Hours</td>
                        <td>{{ $tHrsSum }}<span class="u">Hours</span></td>
                        <td>{{ $tHrsSum }}<span class="u">Hours</span></td>
                        <td>{{ $tHrsSum }}<span class="u">Hours</span></td>
                        <td>{{ $pHrsSum }}<span class="u">Hours</span></td>
                        <td>{{ $pHrsSum }}<span class="u">Hours</span></td>
                        <td>{{ $pHrsSum }}<span class="u">Hours</span></td>
                        <td class="tp">(T+P)</td>
                        <td>{{ $tMarkSum + $pMarkSum }}</td>
                    </tr>
                </table>

                @if($yi === $totalYears - 1)
                    <div class="legend">Classification of Successful Candidates in terms of class obtained by the candidates by candidates *A+ - 90% and above, *A - 80% - 89.9%, *B+ 70% - 79.9%, *B 60% - 69.9%, *C+ 50% - 59.9%, *D 40% - 49.9%, *E 35% - 39.9%, *F below 35%</div>
                    <div class="certify">This is to certify that {{ $salut }} <b>{{ $studentName }}</b>{!! $fatherName ? ' '.$relWord.' Mr. <b>'.strtoupper(e($fatherName)).'</b>' : '' !!} has completed the {{ $courseName }} Course{{ $duration ? ' of '.$duration.' duration' : '' }} and has passed the examination in {{ $overallGrade }} Grade. {{ $pronoun }} has been awarded {{ $courseName }} from RURAL ALLIED HEALTHCARE SKILL COUNCIL OF INDIA, An Autonomous Institution, Recognized By The Government Of India{{ $shownDate ? ' on '.$shownDate : '' }}.</div>
                    <div class="agg">Aggregate Marks Obtained: <span class="n">{{ $grandObtained }}</span></div>
                    <div class="sign-row">
                        <div class="issue">
                            @if($shownDate)Date of Issue: {{ $shownDate }}<br>@endif
                            <span class="email">Email- info.rahscindia@gmail.com</span>
                        </div>
                        <div class="sign-box">
                            <img src="{{ $signImg }}" alt="" onerror="this.style.display='none'">
                            <div class="n">Controller of Examination</div>
                            <div class="o">Rural Allied Healthcare Skill Council of India</div>
                        </div>
                    </div>
                @endif
            </div></div>
        </div></div>
    @empty
        <div class="sheet-wrap"><div class="sheet"><div class="page-body"><div class="doc-title"><span>Transcript Statement</span></div>
        <p style="text-align:center;color:#777;margin-top:20px;">No subject data available.</p></div></div></div>
    @endforelse

    <script>
        // Shrink each sheet's content to fit one A4 card so a long table (e.g. 10
        // subjects) never trims the certificate/footer. Short content is untouched.
        function fitSheets() {
            document.querySelectorAll('.sheet').forEach(function (sheet) {
                var pb = sheet.querySelector('.page-body');
                var inner = pb ? pb.querySelector('.pb-inner') : null;
                if (!inner) return;
                // reset to natural full-width layout for measuring
                inner.style.transform = 'none';
                inner.style.width = '';
                pb.style.height = 'auto'; pb.style.overflow = 'visible';
                var cs = getComputedStyle(pb);
                var availH = 1414 - parseFloat(cs.paddingTop) - parseFloat(cs.paddingBottom) - 8;
                var availW = inner.offsetWidth;   // full content width (page-body minus padding)
                var h = inner.offsetHeight;
                if (h > availH) {
                    // Content is too tall for one page. Compute the scale from the
                    // full-width height so the height is GUARANTEED to fit, then
                    // widen the content to (availW / s) so that after scaling it
                    // fills the full width (a plain uniform scale would shrink the
                    // width too and leave big empty side bands). Widening only
                    // REDUCES wrapping/height, so the footer still clears the
                    // background border — the scale is NOT recomputed (doing so
                    // made it taller again and re-clipped the footer).
                    var s = availH / h;
                    inner.style.width = (availW / s) + 'px';
                    inner.style.transform = 'scale(' + s.toFixed(4) + ')';
                } else {
                    inner.style.transform = 'none';
                    inner.style.width = '';
                }
                pb.style.height = '1414px'; pb.style.overflow = 'hidden';
            });
        }
        window.addEventListener('load', fitSheets);

        // Native print-to-PDF keeps borders/text crisp (vector). The document title
        // becomes the default file name.
        window.printTranscript = function () {
            document.getElementById('downloadPdfBtn').click();
        };
        document.getElementById('downloadPdfBtn').addEventListener('click', function () {
            fitSheets();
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
