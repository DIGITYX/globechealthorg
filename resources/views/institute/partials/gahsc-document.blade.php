{{--
    =====================================================================
    GAHSC OFFICIAL DOCUMENT SHEET  (shared design)
    Used by: 226|new  ×  LOR / MOI / Migration
    =====================================================================
    Nothing here is hard-coded to a student — every printed value is
    resolved from the database:

      • candidate identity .... the student row for $doc->enrollment_no
                                (22-26 → oldstudents_fromnew_institute_22_26 /
                                 oldstudents_fromnew_22_26,
                                 new   → institutestudentpersonaldetails)
      • Ref. No. / Date ....... document_authentications (Auth-No registry)
      • barcode + QR .......... the same registry row
                                (Code 128 PNG + verification QR PNG,
                                 QR target = registry qr_url)
      • council header ........ admin_info (address / phone / email / website)
      • signatory + seal ...... add_sign (signature + stamp images)
      • exam dates / result ... the student's marksheet rows

    Expects: $doc, $docCode ('LR'|'MI'|'MG'), $section ('22_26'|'new'),
             $docTitle, $docClass, $bodyView
    Optional: $refLabel / $dateLabel (e.g. Migration No. / Date of Issue),
              $authOverride (duplicates print their own DP registry row)
--}}
@php
    $__svc   = app(\App\Services\DocumentAuthenticationService::class);
    $__table = $doc->getTable();
    $__id    = (int) $doc->getKey();

    /* ---------- 1. Auth-No registry row (ref / barcode / QR) ---------- */
    $auth = null;
    try {
        if (!empty($authOverride)) {
            $auth = $authOverride;
        } else {
            $auth = $__svc->forSource($__table, $__id, $docCode);
        }
    } catch (\Throwable $e) {
        $auth = null;
    }

    // Legacy fallback: the per-document number/barcode columns on the request row.
    $legacyNo = $doc->lor_no ?? ($doc->moi_no ?? ($doc->migration_no ?? ''));

    $authNo     = (string) ($auth->auth_no ?? '');
    $docSerial  = (string) ($auth->document_serial_no ?? $legacyNo);
    $barcodeTxt = (string) ($auth->barcode_value ?? ($doc->barcode ?? ''));
    // Always build the verify URL from the CURRENT environment's base (not the
    // frozen qr_url column), so the QR points at the host the document is served
    // from (deploy vs production) and the fallback always has a valid target.
    $qrUrl = $authNo !== ''
        ? rtrim((string) config('document_codes.verify_url_base'), '/') . '/' . $authNo
        : (string) ($auth->qr_url ?? '');
    $authStatus = (string) ($auth->status ?? '');
    $isDupPrint = in_array($authStatus, ['Duplicate', 'Reissued'], true);

    $issuedAt = $auth->issue_date ?? ($doc->issue_date ?? null);
    $issueDate = $issuedAt
        ? (\Illuminate\Support\Carbon::parse($issuedAt)->format('d-m-Y'))
        : '';

    $barcodePng = null;
    $qrPng      = null;
    $qrSvg      = null;
    if ($auth) {
        try { $barcodePng = $__svc->barcodeImage($auth); } catch (\Throwable $e) { $barcodePng = null; }
        try { $qrPng      = $__svc->qrImagePng($auth);  } catch (\Throwable $e) { $qrPng = null; }
        // SVG QR needs no GD — reliable same-server fallback when GD PNG fails
        // (e.g. production). Rendered as an <img> which prints fine via window.print.
        if (!$qrPng) {
            try { $qrSvg = $__svc->qrImage($auth); } catch (\Throwable $e) { $qrSvg = null; }
        }
    }
    // Legacy documents (issued before the registry) keep their own columns.
    if (!$barcodePng && $barcodeTxt !== '') {
        try {
            $barcodePng = base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode(
                $barcodeTxt, \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128, 2, 44
            ));
        } catch (\Throwable $e) { $barcodePng = null; }
    }

    /* ---------- 2. Council header (admin info) ---------- */
    $sectionCfg = collect(config('document_codes.sections'))->firstWhere('key', $section) ?: [];
    $orgName  = $auth?->organisationLabel() ?: ($sectionCfg['organisation'] ?? 'Globe Allied Healthcare Skill Council');
    $orgCode  = $sectionCfg['org_code'] ?? 'GAHSC';

    $adminInfo = \App\Models\AdminInfo::where('is_active', 1)->first()
        ?: \App\Models\AdminInfo::first();
    $orgAddress = $adminInfo->address ?? 'Ground Flr Right Side Blk, 4 Debinibas Road, Motijheel, Dumdum, Kolkata-700074';
    $orgPhone   = $adminInfo->phone   ?? '+91 9432 719 713';
    $orgEmail   = $adminInfo->email   ?? 'globechealth@gmail.com';
    $orgWeb     = rtrim((string) ($adminInfo->website ?? ''), '/') ?: 'https://globechealth.ac.in';

    /* ---------- 3. Signatory + official seal (add_sign) ---------- */
    $sign = \App\Models\AddSign::first();
    $signImg  = $sign && $sign->examination_controller ? url('storage') . '/' . $sign->examination_controller : null;
    $stampImg = $sign && $sign->stamp_pic              ? url('storage') . '/' . $sign->stamp_pic              : null;

    /* ---------- 4. Candidate + programme data (student row) ---------- */
    $enrollmentNo = (string) ($doc->enrollment_no ?? '');
    $student = null;
    $msQuery = null;

    if ($section === 'new') {
        $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
        $cName    = trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? ''));
        $cFather  = $student->applicant_father_name ?? '';
        $cMother  = $student->applicant_mother_name ?? '';
        $cGender  = $student->applicant_gender ?? '';
        $cDob     = $student->applicant_dob ?? '';
        $cSession = $student->applicant_course_session ?? '';
        $cCourse  = $student->applicant_course ?? ($doc->course ?? '');
        $admDate  = $student->created_at ?? null;
        $duration = \App\Models\CreateCourse::where('academic_course_name', $cCourse)
            ->whereNotNull('course_hours')->where('course_hours', '!=', '')
            ->value('course_hours') ?? '';
        $msQuery  = \Illuminate\Support\Facades\DB::table('marksheet_submits')->where('enrollment_no', $enrollmentNo);
    } else {
        $student = (new \App\Services\Transcript226Service())->studentFor($enrollmentNo);
        $cName    = $student->old_name ?? ($doc->student_name ?? '');
        $cFather  = $student->old_fathername ?? '';
        $cMother  = $student->old_mothername ?? '';
        $cGender  = $student->old_gender ?? '';
        $cDob     = $student->old_dob ?? '';
        $cSession = (string) ($student->old_session ?? '');
        $cCourse  = $student->old_course ?? ($doc->course ?? '');
        $admDate  = $student->created_at ?? null;
        $duration = \App\Models\ClgSkillDevelopment226::where('course', $cCourse)
            ->whereNotNull('duration')->where('duration', '!=', '')
            ->value('duration') ?? '';
        $msQuery  = \Illuminate\Support\Facades\DB::table('old_marksheet_submits_22_26')->where('enrollment_no', $enrollmentNo);
    }

    // Academic session: a bare year (e.g. 2025) is printed as 2025-26.
    if (preg_match('/^\d{4}$/', $cSession)) {
        $cSession = $cSession . '-' . substr((string) (((int) $cSession) + 1), -2);
    }
    $cName = strtoupper($cName ?: (string) ($doc->student_name ?? ''));
    $cCourse = $cCourse ?: (string) ($doc->course ?? '');
    $cFather = strtoupper((string) $cFather);
    $cMother = strtoupper((string) $cMother);
    $cDobText = $cDob ? \Illuminate\Support\Carbon::parse($cDob)->format('d-m-Y') : '';

    $sexIsFemale = strtolower((string) $cGender) === 'female' || strtolower((string) $cGender) === 'f';
    $relWord = $sexIsFemale ? 'daughter' : 'son';
    $relShort = $sexIsFemale ? 'D/O' : 'S/O';
    $salut   = $sexIsFemale ? 'Ms.' : 'Mr.';
    $studyCentre = (string) ($doc->institute_name ?? '');
    $dateOfEnrollment = $admDate ? \Illuminate\Support\Carbon::parse($admDate)->format('d-m-Y') : '';

    /* ---------- 5. Exam / result dates (marksheet rows) ---------- */
    $msRows     = $msQuery ? $msQuery->get(['exam_held_date', 'date_of_issue', 'main_dateofissue', 'result']) : collect();
    $pickLatest = function (string $col) use ($msRows) {
        $val = $msRows->pluck($col)->filter()->map(fn ($d) => (string) $d)->sort()->last();
        return $val ? \Illuminate\Support\Carbon::parse($val)->format('d-m-Y') : '';
    };
    $dateOfExam   = $pickLatest('exam_held_date');            // last exam held
    $dateOfResult = $pickLatest('main_dateofissue') ?: $pickLatest('date_of_issue');
    $results      = $msRows->pluck('result')->filter()->map(fn ($r) => strtoupper((string) $r))->unique();
    $resultText   = $results->count() === 1 ? $results->first() : ($results->count() > 1 ? 'PASS' : '');

    $verifyUrl = $qrUrl ?: ($orgWeb . '/verify');
@endphp
<style>
    /* ================= GAHSC certificate sheet (design) ================= */
    :root {
        --maroon: #7a0f14; --gold: #c9a24d; --green: #1d5a2e;
        --paper: #fdf7e6; --ink: #2b2320;
    }
    * { box-sizing: border-box; }
    .doc-shell { margin: 0; padding: 16px 8px 0; display: flex; flex-direction: column; align-items: center;
        font-family: Georgia, 'Times New Roman', serif; color: var(--ink); }
    .doc-toolbar { width: 794px; max-width: 100%; margin: 0 auto 14px; display: flex; justify-content: space-between;
        align-items: center; background: #1f2430; border-radius: 10px; padding: 10px 16px; }
    .doc-toolbar .t { color: #fff; font-size: 13px; letter-spacing: .4px; }
    .doc-toolbar .btn-print { background: #2f81f7; color: #fff; border: 0; border-radius: 8px;
        padding: 8px 16px; font-size: 13px; cursor: pointer; }
    .doc-actions { width: 794px; max-width: 100%; margin: 14px auto 0; display: flex; gap: 10px; justify-content: center; }
    .doc-actions button, .doc-actions a { border-radius: 8px; padding: 9px 18px; font-size: 13px; cursor: pointer;
        text-decoration: none; border: 1px solid #c9ccd6; background: #fff; color: #333; }

    .page-wrap { width: 794px; transform-origin: top center; }
    .page { position: relative; width: 794px; height: 1123px; overflow: hidden;
        border: 10px solid var(--maroon);
        background: radial-gradient(ellipse at center, #fffcf1 45%, var(--paper) 80%, #f3e4bd 100%);
        -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .page::before { content: ""; position: absolute; inset: 0; opacity: .3;
        background-image:
            repeating-linear-gradient(45deg, rgba(201,162,77,.2) 0 1px, transparent 1px 16px),
            repeating-linear-gradient(-45deg, rgba(201,162,77,.2) 0 1px, transparent 1px 16px); }
    .page::after { content: ""; position: absolute; inset: 0;
        box-shadow: inset 0 0 70px rgba(122,15,20,.10); pointer-events: none; }
    .frame-1 { position: absolute; inset: 8px; border: 2px solid var(--gold); z-index: 1; }
    .frame-2 { position: absolute; inset: 14px; border: 1px dotted var(--gold); z-index: 1; }

    /* Council crest watermark — centred, sits behind the printed text */
    .watermark { position: absolute; inset: 0; z-index: 2; display: flex; align-items: center;
        justify-content: center; pointer-events: none; }
    .watermark img { width: 430px; max-width: 62%; opacity: .10; }

    .corner { position: absolute; width: 110px; height: 110px; z-index: 2; }
    .corner svg { width: 100%; height: 100%; }
    .corner.tl { top: 2px; left: 2px; }
    .corner.tr { top: 2px; right: 2px; transform: scaleX(-1); }
    .corner.bl { bottom: 2px; left: 2px; transform: scaleY(-1); }
    .corner.br { bottom: 2px; right: 2px; transform: scale(-1, -1); }

    .content { position: absolute; inset: 58px 62px 40px; z-index: 3; }
    .ref { text-align: right; font-size: 11px; line-height: 1.5; }

    .header { text-align: center; margin-top: 4px; }
    .header h1 { margin: 6px 0 2px; font: 400 32px/1.1 Impact, 'Arial Narrow Bold', sans-serif; color: var(--maroon); }
    .header .tagline { color: var(--green); font-size: 12px; font-weight: bold; }
    .header .address { font-size: 11px; line-height: 1.5; margin-top: 4px; }

    .ribbon { display: block; width: fit-content; margin: 18px auto 8px; padding: 7px 50px;
        background: var(--maroon); color: #f5e6b8; font-size: 22px; font-weight: bold;
        border: 2px solid var(--gold); border-radius: 6px; text-align: center; }
    .lead-in { text-align: center; font-style: italic; font-size: 17px; margin: 14px 0 6px; }

    .body-text { margin-top: 36px; font-size: 15.5px; line-height: 2.05; text-align: justify; }
    .body-text p { margin: 0 0 14px; }
    .body-text .highlight { text-align: center; font-weight: bold; font-size: 16px; color: var(--maroon); }

    .boxes { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 14px; }
    .vbox { border: 1px solid var(--maroon); border-radius: 6px; background: rgba(255,255,255,.6); }
    .vbox h3 { margin: 0; background: var(--maroon); color: #fff; text-align: center; font-size: 11.5px;
        letter-spacing: 1px; padding: 5px; }
    .vbox dl { margin: 0; display: grid; grid-template-columns: 138px 1fr; gap: 5px 8px; padding: 9px 12px 10px;
        font-size: 11.5px; align-content: start; }
    .vbox dt { color: var(--maroon); font-weight: bold; }
    .vbox dd { margin: 0; }

    .sigs { position: absolute; left: 0; right: 0; bottom: 162px; display: flex; justify-content: space-between;
        align-items: flex-end; font-size: 12.5px; }
    .sigs > div { width: 210px; text-align: center; padding-top: 4px; font-weight: bold; }
    .sigs img { height: 52px; width: auto; mix-blend-mode: multiply; }
    .sigs .line { border-top: 1px dotted var(--ink); padding-top: 3px; font-weight: bold; }
    .sigs .role { font-weight: normal; font-size: 10.5px; color: #555; }

    .verify { position: absolute; left: 0; right: 0; bottom: 34px; display: flex;
        justify-content: space-between; align-items: flex-end; }
    .bar-code { background: #fff; border: 2px solid var(--gold); border-radius: 4px; text-align: center; }
    .bar-code { padding: 7px 14px 6px; }
    .bar-code img { display: block; width: 280px; height: 40px; object-fit: fill; }
    .qr-box { padding: 0; background: transparent; text-align: center; }
    .qr-box img { display: block; width: 100px; height: 100px; }
    .qr-box .qr-cap { display: block; margin-top: 4px; font-size: 9px; letter-spacing: 1.5px;
        text-transform: uppercase; color: #8a7a5c; }

    .note { position: absolute; left: 0; right: 0; bottom: 0; padding: 6px; text-align: center;
        font-size: 10.5px; color: #fff; background: var(--maroon); border-radius: 14px; }

    @media (max-width: 860px) { .doc-shell { padding: 8px; } .page-wrap { zoom: .85; } }
    @media (max-width: 700px) { .page-wrap { zoom: .65; } }
    @media (max-width: 520px) { .page-wrap { zoom: .45; } }

    @media print {
        body { background: none !important; padding: 0 !important; }
        .doc-toolbar, .doc-actions { display: none !important; }
        .doc-shell { padding: 0; }
        .page { box-shadow: none; margin: 0; page-break-after: always; }
        .page:last-child { page-break-after: auto; }
        @page { size: A4; margin: 0; }
    }
</style>

<svg width="0" height="0" style="position:absolute"><defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0" stop-color="#f3d98a"/><stop offset="1" stop-color="#b8892f"/></linearGradient>
    <g id="orn" fill="none" stroke="url(#g)" stroke-width="2.4" stroke-linecap="round">
        <path d="M8 96 V34 Q8 8 34 8 H96"/><path d="M18 96 V40 Q18 18 40 18 H96" stroke-width="1.2"/>
        <path d="M32 32 q20 -3 28 14 q-18 5 -28 -14z" fill="url(#g)" stroke="none"/>
        <path d="M32 32 q-3 20 14 28 q5 -18 -14 -28z" fill="url(#g)" stroke="none"/>
        <circle cx="32" cy="32" r="4.5" fill="#7a0f14" stroke="url(#g)" stroke-width="1.5"/></g>
</defs></svg>

<div class="doc-shell">
    <div class="doc-toolbar no-print">
        <span class="t">{{ $docTitle }} — {{ $doc->student_name }} ({{ $enrollmentNo }})</span>
        <button class="btn-print" id="downloadPdfBtn">&#11015; Download PDF</button>
    </div>

    <div class="doc-actions no-print">
        <button onclick="window.print()">&#128424;&#65039; print</button>
        <a href="{{ url()->previous() }}">&larr; back</a>
    </div>

    <div class="page-wrap"><div class="page {{ $docClass }}">
        <div class="frame-1"></div><div class="frame-2"></div>
        <div class="watermark">
            <img src="{{ asset('assets/images/logo.png') }}" alt="" onerror="this.style.display='none'">
        </div>
        <div class="corner tl"><svg viewBox="0 0 100 100"><use href="#orn"/></svg></div>
        <div class="corner tr"><svg viewBox="0 0 100 100"><use href="#orn"/></svg></div>
        <div class="corner bl"><svg viewBox="0 0 100 100"><use href="#orn"/></svg></div>
        <div class="corner br"><svg viewBox="0 0 100 100"><use href="#orn"/></svg></div>

        <div class="content">
            <div class="ref">
                {{ $refLabel ?? 'Ref. No.' }}: <b>{{ $docSerial ?: '—' }}</b>@if ($isDupPrint) <span style="color:#a15c00">({{ strtoupper($authStatus) }})</span>@endif<br>
                {{ $dateLabel ?? 'Date' }}: <b>{{ $issueDate ?: '—' }}</b>
            </div>

            <header class="header">
                <h1>{{ $orgName }}</h1>
                <div class="tagline">({{ $orgCode }}) &bull; An Autonomous Institution, Recognised by the Government of India</div>
                <div class="address">
                    {!! nl2br(e($orgAddress)) !!}<br>
                    {{ $orgWeb }} | {{ $orgEmail }} | {{ $orgPhone }}
                </div>
            </header>

            {{-- Document-specific body (LOR / MOI / Migration) --}}
            @include($bodyView)

            <div class="sigs">
                <div>
                    @if ($signImg)<img src="{{ $signImg }}" alt="signature" onerror="this.style.display='none'">@endif
                    <div class="line">Controller of Examination</div>
                    <div class="role">{{ $orgName }}</div>
                </div>
                <div>
                    @if ($stampImg)<img src="{{ $stampImg }}" alt="official seal" onerror="this.style.display='none'">@endif
                    <div class="line">Official Seal / Stamp</div>
                </div>
            </div>

            {{-- Verification strip: Code 128 barcode + QR (registry data) --}}
            <div class="verify">
                {{-- Barcode carries no printed number — the code itself is the reference --}}
                <div class="bar-code" role="img" aria-label="Verification barcode">
                    @if ($barcodePng)
                        <img src="data:image/png;base64,{{ $barcodePng }}" alt="Verification barcode">
                    @endif
                </div>
                <div class="qr-box" role="img" aria-label="Verification QR code">
                    @if ($qrPng)
                        <img src="data:image/png;base64,{{ $qrPng }}" alt="QR {{ $verifyUrl }}">
                    @elseif ($qrSvg)
                        <img src="data:image/svg+xml;base64,{{ $qrSvg }}" alt="QR {{ $verifyUrl }}">
                    @elseif ($qrUrl)
                        <img src="https://quickchart.io/qr?size=150&text={{ urlencode($qrUrl) }}" alt="QR {{ $qrUrl }}">
                    @endif
                    <span class="qr-cap">Scan to verify</span>
                </div>
            </div>

            <div class="note">This is a system generated document. Does not require physical signature.</div>
        </div>
    </div></div>
</div>
