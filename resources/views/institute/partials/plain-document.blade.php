{{--
    =====================================================================
    PLAIN DOCUMENT SHEET  (institute panel — student 22-26 view only)
    Used by: 226 × LOR / MOI / Migration / Certificates / Consolidated
    =====================================================================
    The INSTITUTE panel shows a clean, printable copy: white background,
    maroon-on-white content, no signature, no stamp, no QR, no barcode and
    no watermark — the same look as the old student transcript
    (institute/institute-transcript-view.blade.php). The ADMIN panel keeps
    the official GAHSC sheet (institute/partials/gahsc-document.blade.php).

    Every printed value is resolved exactly like the GAHSC sheet (same
    database sources), so the CONTENT matches the admin panel one-for-one;
    only the surrounding chrome is removed.

    Expects: $doc, $docCode ('LR'|'MI'|'MG'|'PC'|'CC'|'BC'|'TC'|'CT'|'AT'|'CM'),
             $section ('22_26'|'new'), $docTitle, $bodyView
    Optional: $refLabel / $dateLabel (e.g. Migration No. / Date of Issue),
              $authOverride (duplicates print their own DP registry row)
--}}
@php
    $__svc   = app(\App\Services\DocumentAuthenticationService::class);
    $__table = $doc->getTable();
    $__id    = (int) $doc->getKey();

    /* ---------- 1. Auth-No registry row (ref / date) ---------- */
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

    // Legacy fallback: the per-document number columns on the request row.
    $legacyNo = $doc->lor_no
        ?? ($doc->moi_no
        ?? ($doc->migration_no
        ?? ($doc->certificate_no
        ?? ($doc->consolidated_no
        ?? ($doc->attendance_no ?? '')))));

    $authNo    = (string) ($auth->auth_no ?? '');
    $docSerial = (string) ($auth->document_serial_no ?? $legacyNo);
    $authStatus = (string) ($auth->status ?? '');

    $issuedAt  = $auth->issue_date ?? ($doc->issue_date ?? null);
    $issueDate = $issuedAt
        ? (\Illuminate\Support\Carbon::parse($issuedAt)->format('d-m-Y'))
        : '';

    $qrUrl = $authNo !== ''
        ? rtrim((string) config('document_codes.verify_url_base'), '/') . '/' . $authNo
        : (string) ($auth->qr_url ?? '');

    /* ---------- 2. Council header ---------- */
    $sectionCfg = collect(config('document_codes.sections'))->firstWhere('key', $section) ?: [];
    $orgName = $auth?->organisationLabel() ?: ($sectionCfg['organisation'] ?? org_name('Globe Allied Healthcare Skill Council'));
    $orgCode = $sectionCfg['org_code'] ?? org_short('GAHSC');

    $adminInfo  = \App\Models\AdminInfo::where('is_active', 1)->first() ?: \App\Models\AdminInfo::first();
    $orgWeb     = rtrim((string) ($adminInfo->website ?? ''), '/') ?: 'https://globechealth.ac.in';

    /* ---------- 3. Candidate + programme data (student row) ---------- */
    $enrollmentNo = (string) ($doc->enrollment_no ?? '');
    $student = null;
    $msQuery = null;

    if ($section === 'new') {
        $svc      = new \App\Services\TranscriptNewService();
        $student  = $svc->studentFor($enrollmentNo);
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
        $svc      = new \App\Services\Transcript226Service();
        $student  = $svc->studentFor($enrollmentNo);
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

    if (preg_match('/^\d{4}$/', $cSession)) {
        $cSession = $cSession . '-' . substr((string) (((int) $cSession) + 1), -2);
    }
    $cName    = strtoupper($cName ?: (string) ($doc->student_name ?? ''));
    $cCourse  = $cCourse ?: (string) ($doc->course ?? '');
    $cFather  = strtoupper((string) $cFather);
    $cMother  = strtoupper((string) $cMother);
    $cDobText = $cDob ? \Illuminate\Support\Carbon::parse($cDob)->format('d-m-Y') : '';

    $sexIsFemale = strtolower((string) $cGender) === 'female' || strtolower((string) $cGender) === 'f';
    $relWord     = $sexIsFemale ? 'daughter' : 'son';
    $studyCentre = (string) ($doc->institute_name ?? '');
    $dateOfEnrollment = $admDate ? \Illuminate\Support\Carbon::parse($admDate)->format('d-m-Y') : '';

    /* ---------- 4. Exam / result dates (marksheet rows) ---------- */
    $msRows     = $msQuery ? $msQuery->get(['exam_held_date', 'date_of_issue', 'main_dateofissue', 'result']) : collect();
    $pickLatest = function (string $col) use ($msRows) {
        $val = $msRows->pluck($col)->filter()->map(fn ($d) => (string) $d)->sort()->last();
        return $val ? \Illuminate\Support\Carbon::parse($val)->format('d-m-Y') : '';
    };
    $dateOfExam   = $pickLatest('exam_held_date');
    $dateOfResult = $pickLatest('main_dateofissue') ?: $pickLatest('date_of_issue');
    $results      = $msRows->pluck('result')->filter()->map(fn ($r) => strtoupper((string) $r))->unique();
    $resultText   = $results->count() === 1 ? $results->first() : ($results->count() > 1 ? 'PASS' : '');

    /* ---------- 5. Certificate-series figures ---------- */
    $approvedYears     = ($student && $svc) ? $svc->approvedSemesterYears($student) : [];
    $lastSemester      = $approvedYears ? (string) end($approvedYears) : '';
    $dateOfCompletion  = $dateOfExam;
    $programmeDuration = $duration ?: ($student->old_duration ?? ($student->applicant_course_duration ?? ''));

    /* ---------- 6. Candidate photograph ---------- */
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
@endphp
<style>
    /* ============ PLAIN INSTITUTE SHEET (white, no chrome) ============ */
    :root { --maroon: #9a2d2d; --ink: #2b2320; }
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
    .page-plain { position: relative; width: 794px; min-height: 1123px; background: #fff;
        padding: 52px 60px 44px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    /* Header */
    .plain-header { text-align: center; margin-bottom: 6px; }
    .plain-org { color: var(--maroon); font-size: 23px; font-weight: 900; text-transform: uppercase; line-height: 1.2; }
    .plain-sub { color: var(--maroon); font-size: 12.5px; margin-top: 3px; text-transform: uppercase; font-weight: bold; }
    .plain-ref { text-align: center; font-size: 13px; color: var(--maroon); font-weight: 600; margin: 12px 0 2px; }
    .plain-ref .dot { color: #999; margin: 0 8px; }

    /* Content primitives (shared class names the body partials use) */
    .ribbon { display: block; width: fit-content; margin: 20px auto 8px; color: var(--maroon);
        font-size: 22px; font-weight: bold; letter-spacing: 1px; text-align: center;
        border-bottom: 2.5px solid var(--maroon); padding: 0 10px 6px; }
    .lead-in { text-align: center; font-style: italic; font-size: 16px; margin: 14px 0 6px; color: var(--ink); }
    .body-text { margin-top: 20px; font-size: 15px; line-height: 2; text-align: justify; color: var(--ink); }
    .body-text p { margin: 0 0 13px; }
    .body-text b { color: var(--maroon); }
    .body-text .highlight { text-align: center; font-weight: bold; font-size: 16px; color: var(--maroon); }

    /* Detail boxes (result / programme / student / attendance / verification) */
    .boxes { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-top: 14px; }
    .res-box, .prog-box, .stud-box, .att-box, .vbox { border: 1px solid var(--maroon); border-radius: 6px;
        overflow: hidden; background: #fff; margin: 14px auto 2px; }
    .boxes .vbox { margin: 0; }
    .res-box, .prog-box, .att-box { max-width: 520px; }
    .stud-box { max-width: 560px; }
    .res-box h3, .prog-box h3, .stud-box h3, .att-box h3, .vbox h3 { margin: 0; background: #faf3f3; color: var(--maroon);
        text-align: center; font-size: 12px; letter-spacing: 1.5px; padding: 6px; border-bottom: 1px solid var(--maroon); }
    .res-box dl, .prog-box dl, .stud-box dl, .att-box dl, .vbox dl { margin: 0; display: grid;
        grid-template-columns: 1fr auto; gap: 6px 16px; padding: 10px 18px 11px; font-size: 13px; align-content: start; }
    .vbox dl { grid-template-columns: 150px 1fr; }
    .res-box dt, .prog-box dt, .stud-box dt, .att-box dt, .vbox dt { color: var(--maroon); font-weight: bold; }
    .res-box dd, .prog-box dd, .stud-box dd, .att-box dd, .vbox dd { margin: 0; text-align: right; }
    .vbox dd { text-align: left; }
    .res-box dd.pass, .prog-box dd.pass, .stud-box dd.pass { font-size: 15px; font-weight: bold; color: var(--maroon); }
    .att-box dd.pct { font-size: 15px; font-weight: bold; color: var(--maroon); }

    /* Consolidated marksheet: identity + statement of marks */
    .photo { width: 130px; height: 165px; background: #fff; border: 1px solid var(--maroon);
        display: flex; align-items: center; justify-content: center; text-align: center;
        font-size: 11px; color: #888; overflow: hidden; }
    .photo img { width: 100%; height: 100%; object-fit: cover; }
    .info { display: grid; grid-template-columns: 130px 1fr 1fr; gap: 10px 18px; margin-top: 16px; align-items: start; }
    .fields { margin: 0; display: grid; grid-template-columns: 165px 1fr; gap: 9px 8px;
        align-content: start; font-size: 13.5px; }
    .fields dt { color: var(--maroon); font-weight: bold; }
    .fields dd { margin: 0; }
    .sec-cap { margin: 20px 0 0; text-align: center; font-weight: bold; letter-spacing: 2px;
        font-size: 14px; color: var(--maroon); }
    .year-cap { margin: 10px 0 2px; font-weight: bold; letter-spacing: 1px; font-size: 12.5px; color: var(--maroon); }
    .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 12.5px; background: #fff; }
    .data-table th { padding: 6px 4px; color: var(--maroon); background: #faf3f3;
        border: 1px solid var(--maroon); font-size: 11.5px; }
    .data-table td { padding: 7px 5px; text-align: center; border: 1px solid var(--maroon); color: var(--ink); }
    .data-table td.left { text-align: left; }
    .data-table tr.total td { font-weight: bold; background: #faf3f3; color: var(--maroon); }
    .ms-note { margin: 12px 0 0; font-size: 12px; font-style: italic; text-align: center; color: #555; }

    /* Footer note */
    .plain-footer { margin-top: 30px; text-align: center; font-style: italic; color: var(--maroon);
        font-size: 13.5px; font-weight: 500; }

    @media print {
        body { background: #fff !important; }
        .doc-toolbar, .doc-actions { display: none !important; }
        .doc-shell { padding: 0; }
        .page-wrap { width: auto; }
        .page-plain { width: auto; min-height: 0; margin: 0; box-shadow: none; page-break-after: always; }
        .page-plain:last-child { page-break-after: auto; }
        .data-table tr { break-inside: avoid; }
        .res-box, .prog-box, .stud-box, .att-box, .vbox { break-inside: avoid; }
        @page { size: A4; margin: 0; }
    }
</style>
<div class="doc-shell">
    <div class="doc-toolbar no-print">
        <span class="t">{{ $docTitle }} — {{ $doc->student_name }} ({{ $enrollmentNo }})</span>
        <button class="btn-print" id="downloadPdfBtn">&#11015; Download PDF</button>
    </div>

    <div class="doc-actions no-print">
        <button onclick="window.print()">&#128424;&#65039; print</button>
        <a href="{{ url()->previous() }}">&larr; back</a>
    </div>

    <div class="page-wrap"><div class="page-plain">
        <div class="plain-header">
            <div class="plain-org">{{ $orgName }}</div>
            <div class="plain-sub">(An Autonomous Institution, Recognized by the Government of India)</div>
        </div>

        <div class="plain-ref">
            {{-- Consistent label across every document (and duplicate). --}}
            Certificate No.: <b>{{ $docSerial ?: '—' }}</b>
            <span class="dot">&bull;</span>
            {{ $dateLabel ?? 'Date' }}: <b>{{ $issueDate ?: '—' }}</b>
        </div>

        {{-- Document-specific body (LOR / MOI / Migration / certificates / consolidated) --}}
        @include($bodyView)

        <div class="plain-footer">This is a computer generated copy, doesn't require signature or stamp.</div>
    </div></div>
</div>
