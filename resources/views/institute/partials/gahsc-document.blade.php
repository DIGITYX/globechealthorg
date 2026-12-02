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

    // Legacy fallback: the per-document number/barcode columns on the request
    // row (certificates keep certificate_no, consolidated its consolidated_no).
    $legacyNo = $doc->lor_no
        ?? ($doc->moi_no
        ?? ($doc->migration_no
        ?? ($doc->certificate_no
        ?? ($doc->consolidated_no
        ?? ($doc->attendance_no ?? '')))));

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
    // A DUPLICATE copy is already called out by the centred band
    // (verification._dup-gen-note) right under the ribbon, so its ref line never
    // repeats "(DUPLICATE)" after the serial. The tag survives only for a
    // REISSUED original, whose copy marker would otherwise be lost.
    $isDupPrint = in_array($authStatus, ['Duplicate', 'Reissued'], true) && empty($dupDoc);

    // A DUPLICATE copy always prints the date of issue the admin chose for the
    // copy — never the ORIGINAL document's date. Only the copy's own registry row
    // ($authOverride, whose date is frozen from the same approval input) is an
    // acceptable fallback; $doc is the original, so it is never consulted here.
    if (!empty($dupDoc)) {
        $issuedAt = $dupDoc->date_of_issue
            ?: (($authOverride ?? null)?->issue_date ?: null);
    } else {
        $issuedAt = $auth->issue_date ?? ($doc->issue_date ?? null);
    }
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
    $orgName  = $auth?->organisationLabel() ?: ($sectionCfg['organisation'] ?? org_name('Globe Allied Healthcare Skill Council'));
    $orgCode  = $sectionCfg['org_code'] ?? org_short('GAHSC');

    $adminInfo = \App\Models\AdminInfo::where('is_active', 1)->first()
        ?: \App\Models\AdminInfo::first();
    $orgAddress = $adminInfo->address ?? ('' . org_contact('address', ('' . org_contact('address', 'Ground Flr Right Side Blk, 4 Debinibas Road, Motijheel, Dumdum') . ', Kolkata-700074')));
    $orgPhone   = $adminInfo->phone   ?? org_contact('phone', '+91 9432 719 713');
    $orgEmail   = $adminInfo->email   ?? org_contact('email', 'globechealth@gmail.com');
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
        $svc     = new \App\Services\TranscriptNewService();
        $student = $svc->studentFor($enrollmentNo);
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
        $svc     = new \App\Services\Transcript226Service();
        $student = $svc->studentFor($enrollmentNo);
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

    /* ---------- 6. Certificate-series figures ---------- */
    // Programme terms the Council has approved for this student, in order
    // ("1st Semester" / "Final"). Used as "Last Examination Appeared" on the
    // Transfer Certificate.
    $approvedYears = ($student && $svc) ? $svc->approvedSemesterYears($student) : [];
    $lastSemester  = $approvedYears ? (string) end($approvedYears) : '';
    // Completion = the last examination the candidate actually appeared for.
    $dateOfCompletion = $dateOfExam;
    // Programme duration fallback for the designs that print it without one.
    $programmeDuration = $duration ?: ($student->old_duration ?? ($student->applicant_course_duration ?? ''));

    /* ---------- 7. Candidate photograph ---------- */
    // Inline base64 so the printed page never depends on the web server serving
    // /storage. Field + folders differ per cohort (legacy 22-26 students keep
    // bare filenames under old_student / old_student_new).
    $photoBase64 = null;
    $photoField  = $section === 'new' ? 'applicant_profile' : 'old_profile_img';
    $pf          = trim((string) ($student->{$photoField} ?? ''), '/');
    if ($pf !== '') {
        $photoCandidates = [
            storage_path('app/public/' . $pf),
            storage_path('app/public/studentdetails/' . $pf),
            storage_path('app/public/old_student/' . $pf),
            storage_path('app/public/old_student_new/' . $pf),
            public_path('storage/' . $pf),
            public_path('storage/studentdetails/' . $pf),
            public_path('storage/old_student/' . $pf),
            public_path('storage/old_student_new/' . $pf),
        ];
        foreach ($photoCandidates as $photoPath) {
            if (@is_file($photoPath) && @is_readable($photoPath)) {
                $ext  = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));
                $mime = $ext === 'png' ? 'png' : 'jpeg';
                $photoBase64 = 'data:image/' . $mime . ';base64,' . base64_encode(@file_get_contents($photoPath));
                break;
            }
        }
    }

    $verifyUrl = $qrUrl ?: ($orgWeb . '/verify');

    // Clean file name for the one-click PDF download (html2canvas + jsPDF).
    $dlName = trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($docTitle ?? 'Document') . '_' . $enrollmentNo . '_' . ($doc->student_name ?? '')), '_') ?: 'document';

    // Self-contained corner ornament, inlined into each corner SVG. A
    // <use href="#orn"> reference to a separate <svg> (and a url(#g) gradient
    // fill) is dropped when the sheet is rasterised for the one-click PDF, so the
    // corners are drawn inline with a solid gold instead.
    $ornInner = '<g fill="none" stroke="#c9a24d" stroke-width="2.4" stroke-linecap="round">'
        . '<path d="M8 96 V34 Q8 8 34 8 H96"/><path d="M18 96 V40 Q18 18 40 18 H96" stroke-width="1.2"/>'
        . '<path d="M32 32 q20 -3 28 14 q-18 5 -28 -14z" fill="#c9a24d" stroke="none"/>'
        . '<path d="M32 32 q-3 20 14 28 q5 -18 -14 -28z" fill="#c9a24d" stroke="none"/>'
        . '<circle cx="32" cy="32" r="4.5" fill="#7a0f14" stroke="#c9a24d" stroke-width="1.5"/></g>';
@endphp
<style>
    /* ================= {{ org_short('GAHSC') }} certificate sheet (design) ================= */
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
    .ref { text-align: right; font-size: 14px; line-height: 1.5; }

    .header { text-align: center; margin-top: 4px; }
    .header h1 { margin: 6px 0 2px; font: 400 43px/1.1 Impact, 'Arial Narrow Bold', sans-serif; color: var(--maroon); }
    .header .tagline { color: var(--green); font-size: 14px; font-weight: bold; }
    .header .address { font-size: 12px; line-height: 1.5; margin-top: 4px; }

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

    /* Inset from the bl/br corner ornaments and lifted off the bottom edge, so the
       maroon footer pill never touches the corners. */
    .note { position: absolute; left: 15px; right: 15px; bottom: 6px; padding: 4px 10px; text-align: center;
        font-size: 9px; color: #fff; background: var(--maroon); border-radius: 12px; }

    @media (max-width: 860px) { .doc-shell { padding: 8px; } .page-wrap { zoom: .85; } }
    @media (max-width: 700px) { .page-wrap { zoom: .65; } }
    @media (max-width: 520px) { .page-wrap { zoom: .45; } }

    /* =====================================================================
       {{ org_short('GAHSC') }} CERTIFICATE SERIES
       Provisional / Character / Bonafide / Transfer / Course Completion /
       Attendance Certificate / Consolidated Marksheet.
       The shared classes below are the ones the approved design files reuse;
       the "scoped adjustments" blocks reproduce each design's own vertical
       budget (signature seat, QR strip, detail box) so every page in the
       series keeps the spacing it was signed off with.
       ===================================================================== */

    /* ---------- Candidate photo (consolidated marksheet) ---------- */
    .photo { width: 130px; height: 165px; background: #fff; border: 2px solid var(--gold);
        display: flex; align-items: center; justify-content: center; text-align: center;
        font-size: 11px; color: #888; overflow: hidden; }
    .photo img { width: 100%; height: 100%; object-fit: cover; }
    .info { display: grid; grid-template-columns: 130px 1fr; gap: 24px; margin-top: 18px; }
    .fields { margin: 0; display: grid; grid-template-columns: 150px 1fr; gap: 11px 8px;
        align-content: start; font-size: 14px; }
    .fields dt { color: var(--maroon); font-weight: bold; }
    .fields dd { margin: 0; }

    /* ---------- Statement of marks table ---------- */
    .data-table { width: 100%; border-collapse: collapse; margin-top: 24px; font-size: 13px;
        background: rgba(255,255,255,.5); }
    .data-table th { padding: 5px 3px; color: #fff; background: var(--maroon);
        border: 1px solid rgba(255,255,255,.4); font-size: 10.5px; }
    .data-table td { padding: 9px 5px; text-align: center; border: 1px solid #e3d3a5; }
    .data-table td.left { text-align: left; }
    .data-table tr.total td { font-weight: bold; background: rgba(201,162,77,.15); }
    .data-table.alt th { background: var(--green); }
    .plain-list { margin: 8px 0 0 18px; padding: 0; font-size: 13px; line-height: 1.8; }

    /* ---------- Detail boxes (result / programme / student / attendance) ---------- */
    .res-box, .prog-box, .stud-box, .att-box { border: 1px solid var(--maroon);
        border-radius: 6px; overflow: hidden; background: rgba(255,255,255,.6); }
    .res-box, .prog-box, .att-box { max-width: 480px; margin: 10px auto 2px; }
    .stud-box { max-width: 520px; margin: 10px auto 2px; }
    .res-box h3, .prog-box h3, .stud-box h3, .att-box h3 { margin: 0; background: var(--maroon);
        color: #fff; text-align: center; font-size: 11.5px; letter-spacing: 1.5px; padding: 5px; }
    .res-box dl, .prog-box dl, .stud-box dl, .att-box dl { margin: 0; display: grid;
        grid-template-columns: 1fr auto; gap: 5px 16px; padding: 8px 18px 9px; font-size: 12.5px; }
    .res-box dt, .prog-box dt, .stud-box dt, .att-box dt { color: var(--maroon); font-weight: bold; }
    .res-box dd, .prog-box dd, .stud-box dd, .att-box dd { margin: 0; text-align: right; }
    .res-box dd.pass, .prog-box dd.pass, .stud-box dd.pass { font-size: 15px; font-weight: bold; color: var(--maroon); }
    .att-box dd.pct { font-size: 15px; font-weight: bold; color: var(--maroon); }

    /* ---------- Verification strip: the series seats it at bottom:56px ----------
       The QR itself keeps the shared .qr-box look used by LOR / MOI / Migration
       (100 × 100, no frame) — every document in the system prints the same
       verification mark. */
    .page.prov .verify, .page.chr .verify, .page.bon .verify, .page.tc .verify,
    .page.cmp .verify, .page.att .verify { bottom: 56px; }

    /* ---------- Letter of Recommendation ----------
       The LOR sheet is the tightest of the set: even before the header grew its
       closing paragraph sat only a couple of pixels above the signature block.
       The 43px council header is ~28px taller than the 32px one it replaced, so
       the LOR takes exactly that 28px back out of the space under the header
       instead of letting the last paragraph run into the signatures
       (measured: 22px overlap without this compensation). */
    .page.lor .ribbon       { margin-top: 12px; }   /* base 18px  → −6px  */
    .page.lor .body-text    { margin-top: 14px; }   /* base 36px  → −22px */
    /* ---------- Duplicate copies — keep the body clear of the signatures ----------
       A duplicate carries the red "DUPLICATE DOCUMENT" band between the ribbon
       and the body (~42px). That extra height can push the closing line onto the
       signature block, so a duplicate reclaims about that much space. These .dup
       rules carry an extra class, so they out-rank the per-document rules and an
       original (no .dup) is never affected. */
    /* Letter sheets (long body, small top margin): reclaim via a tighter body. */
    .page.lor.dup .ribbon            { margin-top: 8px; }
    .page.lor.dup .body-text         { margin-top: 8px; line-height: 1.95; }
    .page.lor.dup .body-text p       { margin: 0 0 10px; }
    .page.moi.dup .body-text,
    .page.migration.dup .body-text   { margin-top: 6px; }
    .page.moi.dup .body-text p,
    .page.migration.dup .body-text p { margin: 0 0 10px; }
    /* Certificates (generous top margin): reclaim from the space under the header. */
    .page.prov.dup .body-text, .page.chr.dup .body-text, .page.bon.dup .body-text,
    .page.tc.dup .body-text, .page.cmp.dup .body-text, .page.att.dup .body-text { margin-top: 10px; }
    .page.prov.dup .lead-in, .page.chr.dup .lead-in, .page.cmp.dup .lead-in,
    .page.att.dup .lead-in { margin-top: 6px; margin-bottom: 3px; }

    /* ---------- Migration Certificate ----------
       Four paragraphs + two detail boxes make this the tallest letter sheet, so
       the boxes are compacted and the signatures seated a little lower, keeping
       the lower box clear of the signature block (original and duplicate). The
       duplicate tightens the boxes a touch more to absorb the "DUPLICATE" band. */
    .page.migration .boxes     { margin-top: 6px; gap: 14px; }
    .page.migration .vbox h3   { padding: 4px; font-size: 11px; }
    .page.migration .vbox dl   { grid-template-columns: 128px 1fr; gap: 3px 8px; padding: 5px 10px 6px; font-size: 10.5px; }
    .page.migration .sigs      { bottom: 150px; }
    .page.migration.dup .boxes { margin-top: 2px; }

    /* ---------- Provisional Certificate ---------- */
    .page.prov .ribbon      { margin-top: 12px; }
    .page.prov .lead-in     { margin: 8px 0 3px; }
    .page.prov .body-text   { margin-top: 12px; font-size: 14.5px; line-height: 1.9; }
    .page.prov .body-text p { margin: 0 0 9px; }
    .page.prov .sigs        { bottom: 180px; }
    .page.prov .res-box dl  { gap: 5px 16px; padding: 8px 18px 9px; font-size: 12px; }
    .page.prov .res-box dd.pass { font-size: 14px; }

    /* ---------- Character Certificate ---------- */
    /* Character uses the SAME sheet layout as the LOR (shared base) — only the
       ribbon and body top margins are trimmed, exactly like .page.lor. */
    .page.chr .ribbon      { margin-top: 12px; }
    .page.chr .body-text   { margin-top: 14px; font-size: 16.5px; }
    .page.chr .sigs        { bottom: 188px; }

    /* ---------- Bonafide Certificate ---------- */
    .page.bon .lead-in      { font-weight: bold; letter-spacing: 2px; }
    .page.bon .body-text    { margin-top: 48px; font-size: 16px; line-height: 2.2; }
    .page.bon .body-text p  { margin: 0 0 18px; }
    .page.bon .sigs         { bottom: 180px; }

    /* ---------- Transfer Certificate ---------- */
    .page.tc .ribbon        { margin-top: 12px; }
    .page.tc .body-text     { margin-top: 14px; font-size: 15px; line-height: 1.95; }
    .page.tc .body-text p   { margin: 0 0 10px; }
    .page.tc .sigs          { bottom: 180px; }
    .page.tc .stud-box dl   { gap: 5px 16px; padding: 8px 18px 9px; font-size: 12px; }
    .page.tc .stud-box dd.pass { font-size: 13.5px; }
    /* Duplicate transfer: tighten the paragraph gaps so the body clears the
       signatures after the "DUPLICATE" band is added. */
    .page.tc.dup .body-text p { margin: 0 0 2px; }

    /* ---------- Course Completion Certificate ---------- */
    .page.cmp .ribbon       { margin-top: 14px; }
    .page.cmp .lead-in      { margin: 10px 0 4px; }
    .page.cmp .body-text    { margin-top: 16px; font-size: 15.5px; line-height: 2; }
    .page.cmp .body-text p  { margin: 0 0 12px; }
    .page.cmp .sigs         { bottom: 180px; }
    .page.cmp .prog-box     { margin: 12px auto 2px; }
    .page.cmp .prog-box dl  { gap: 6px 16px; padding: 9px 18px 10px; }

    /* ---------- Attendance Certificate ---------- */
    .page.att .lead-in      { font-weight: bold; letter-spacing: 2px; }
    .page.att .body-text    { margin-top: 30px; font-size: 15.5px; line-height: 2.05; }
    .page.att .body-text p  { margin: 0 0 13px; }
    .page.att .sigs         { bottom: 188px; }
    .page.att .att-box      { margin: 16px auto 4px; }
    .page.att .att-box dl   { gap: 7px 16px; padding: 10px 18px 11px; }

    /* ---------- Consolidated Marksheet ----------
       The only page in the series whose height is driven by data (one row per
       subject of every approved term). The sheet is therefore a growing flex
       column — always at least a full A4 page, taller when a long programme
       needs it, with the signature/stamp block pushed to the foot of the
       page. Nothing is ever clipped off the bottom. */
    .page.ms, .page.rec { height: auto; min-height: 1123px; display: flex; flex-direction: column; }
    .page.ms .content, .page.rec .content { position: static; inset: auto; flex: 1 1 auto;
        padding: 58px 62px 40px; display: flex; flex-direction: column; }
    .page.ms .ribbon  { margin-top: 10px; }
    /* Base metrics are tuned so one term of a typical course (up to ~8 subject
       rows) sits on a single A4 sheet with the signature seat intact. */
    .page.ms .info    { grid-template-columns: 130px 1fr 1fr; gap: 10px 14px; margin-top: 8px; align-items: start; }
    .page.ms .photo   { height: 120px; }
    .page.ms .fields  { grid-template-columns: 118px 1fr; gap: 8px 6px; font-size: 12px; }
    .page.ms .sec-cap { margin: 6px 0 0; text-align: center; font-weight: bold; letter-spacing: 2px;
        font-size: 13px; color: var(--maroon); }
    .page.ms .data-table { margin-top: 4px; font-size: 11px; }
    .page.ms .data-table th { padding: 4px 3px; }
    .page.ms .data-table td { padding: 3px; }
    .page.ms .res-box { margin-top: 6px; }
    .page.ms .res-box dl { gap: 3px 14px; padding: 6px 16px 7px; }
    .page.ms .ms-note { margin: 6px 0 0; font-size: 11px; font-style: italic; text-align: center; }
    .page.ms .sigs, .page.rec .sigs { position: static; margin-top: auto; padding-top: 24px; }
    .page.ms .verify, .page.rec .verify { position: static; margin-top: 20px; }
    .page.ms .note, .page.rec .note { position: static; margin-top: 14px; }

    /* ---------- Attendance Record ----------
       The subject-wise record of a whole programme: one table row per subject
       per approved term, so it uses the same growing-page treatment as the
       consolidated marksheet — a full A4 page, taller when the programme needs
       it, signature block pushed to the foot, nothing clipped. */
    .page.rec .ribbon   { margin-top: 12px; }
    .page.rec .lead-in  { margin: 8px 0 4px; }
    /* The certificate wording is roomy; a record carries a whole subject table,
       so its prose is tighter (24 px of prose + 7 subject rows + the summary
       box is what a single-term record has to hold). */
    .page.rec .body-text { margin-top: 8px; font-size: 13.5px; line-height: 1.75; }
    .page.rec .body-text p { margin: 0 0 8px; }
    .page.rec .sec-cap  { margin: 6px 0 0; text-align: center; font-weight: bold;
        letter-spacing: 2px; font-size: 12.5px; color: var(--maroon); }
    .page.rec .year-cap { margin: 8px 0 2px; font-weight: bold; letter-spacing: 1px;
        font-size: 11.5px; color: var(--maroon); }
    .page.rec .data-table { margin-top: 3px; font-size: 10.5px; }
    .page.rec .data-table th { padding: 3px; font-size: 10px; }
    .page.rec .data-table td { padding: 3px; }
    .page.rec .att-box { margin: 8px auto 2px; }
    .page.rec .att-box dl { gap: 3px 16px; padding: 6px 18px 7px; }
    .page.rec .sigs { padding-top: 20px; }
    .page.rec .verify { margin-top: 16px; }
    .page.rec.dense .body-text { font-size: 13px; line-height: 1.65; }
    .page.rec.dense .data-table { font-size: 9.5px; }
    .page.rec.dense .data-table th { padding: 2px; }
    .page.rec.dense .data-table td { padding: 2px; }
    .page.rec.dense .sec-cap { margin: 6px 0 0; font-size: 12px; }
    .page.rec.dense .year-cap { margin: 6px 0 2px; font-size: 11px; }

    /* Dense tier — a longer programme. The min-height keeps it a full A4 sheet;
       past that the page grows rather than clips (guide §6). */
    .page.ms.dense .photo          { height: 104px; }
    .page.ms.dense .fields         { font-size: 11px; }
    .page.ms.dense .info           { margin-top: 6px; gap: 8px 12px; }
    .page.ms.dense .sec-cap        { margin: 4px 0 0; font-size: 12px; }
    .page.ms.dense .data-table     { font-size: 10px; }
    .page.ms.dense .data-table th  { padding: 3px 2px; font-size: 9.5px; }
    .page.ms.dense .data-table td  { padding: 2px; }
    .page.ms.dense .res-box        { margin-top: 4px; }
    .page.ms.dense .res-box dl     { gap: 2px 12px; padding: 5px 14px 6px; font-size: 11.5px; }
    .page.ms.dense .ms-note        { margin: 4px 0 0; font-size: 10.5px; }
    .page.ms.dense .sigs           { padding-top: 18px; }
    .page.ms.dense .verify         { margin-top: 14px; }

    @media print {
        @page { size: A4; margin: 0; }
        html, body { margin: 0 !important; padding: 0 !important; background: #fff !important; }
        .doc-toolbar, .doc-actions { display: none !important; }
        .doc-shell { padding: 0 !important; margin: 0 !important; display: block; }
        .page-wrap { width: auto !important; transform: none !important; zoom: 1 !important; }
        /* Fixed single-page documents fill the A4 sheet EXACTLY — physical mm
           units so the paper background prints edge-to-edge with no white border,
           and the sheet never scales down or spills onto a second page. */
        .page { width: 210mm !important; height: 297mm !important; margin: 0 auto !important;
            box-shadow: none !important; page-break-after: always;
            -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .page:last-child { page-break-after: auto; }
        /* Data-driven sheets (consolidated marksheet / attendance record) grow
           instead of clipping: at least a full A4 page, taller when the programme
           needs it. */
        .page.ms, .page.rec { height: auto !important; min-height: 297mm !important; }
        /* A long consolidated marksheet continues on a second sheet rather than
           clipping: never split a subject row, the signature block, the QR
           strip or the footer bar across the break. */
        .data-table tr { break-inside: avoid; }
        .page.ms .sigs, .page.ms .verify, .page.ms .note, .res-box, .prog-box,
        .stud-box, .att-box { break-inside: avoid; }
        .page.ms .sigs, .page.rec .sigs { break-after: avoid; }
        .page.rec .data-table { break-inside: auto; }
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

    <div class="page-wrap"><div class="page {{ $docClass }}{{ !empty($dupDoc) ? ' dup' : '' }}">
        <div class="frame-1"></div><div class="frame-2"></div>
        <div class="watermark">
            <img src="{{ brand_asset('assets/images/logo.png') }}" alt="" onerror="this.style.display='none'">
        </div>
        <div class="corner tl"><svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">{!! $ornInner !!}</svg></div>
        <div class="corner tr"><svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">{!! $ornInner !!}</svg></div>
        <div class="corner bl"><svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">{!! $ornInner !!}</svg></div>
        <div class="corner br"><svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">{!! $ornInner !!}</svg></div>

        <div class="content">
            <div class="ref">
                {{-- One consistent label across every document (and duplicate): the
                     registry serial is always shown as "Certificate No.". --}}
                Certificate No.: <b>{{ $docSerial ?: '—' }}</b>@if ($isDupPrint) <span style="color:#a15c00">({{ strtoupper($authStatus) }})</span>@endif<br>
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

            {{-- Document-specific body (LOR / MOI / Migration / certificates) --}}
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
                @if ($section === 'new')
                    @include('verification._accreditation-logos', ['accredSize' => 56])
                @endif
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

{{-- One-click PDF download: rasterise the sheet (keeps the exact design) and
     save it as a real .pdf file. A tall sheet (consolidated marksheet /
     attendance record) is split across A4 pages instead of being squashed.
     This binds #downloadPdfBtn here in the shared partial, so every wrapper
     (admin + institute, 22-26 + new) gets the same button with no extra code. --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
(function () {
    var btn   = document.getElementById('downloadPdfBtn');
    var sheet = document.querySelector('.page');
    var fileName = @json($dlName);
    if (!btn || !sheet) return;
    btn.addEventListener('click', function () {
        if (!window.html2canvas || !(window.jspdf && window.jspdf.jsPDF)) {
            window.print();            // libraries blocked — fall back to print
            return;
        }
        var label = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Preparing PDF…';
        html2canvas(sheet, { scale: 2, useCORS: true, backgroundColor: '#ffffff' }).then(function (canvas) {
            var jsPDF = window.jspdf.jsPDF;
            var pdf   = new jsPDF('p', 'mm', 'a4');
            var pageW = 210, pageH = 297;
            var imgW  = pageW;
            var imgH  = canvas.height * imgW / canvas.width;
            var img   = canvas.toDataURL('image/jpeg', 0.95);
            var pos = 0, left = imgH;
            pdf.addImage(img, 'JPEG', 0, pos, imgW, imgH);
            left -= pageH;
            while (left > 1) {                 // paginate a tall sheet (>1mm tolerance avoids a blank page from rounding)
                pos -= pageH;
                pdf.addPage();
                pdf.addImage(img, 'JPEG', 0, pos, imgW, imgH);
                left -= pageH;
            }
            pdf.save(fileName + '.pdf');
        }).catch(function (e) {
            console.error('PDF export failed:', e);
            alert('Could not generate the PDF. Please use the Print button instead.');
        }).then(function () {
            btn.disabled = false;
            btn.innerHTML = label;
        });
    });
})();
</script>
