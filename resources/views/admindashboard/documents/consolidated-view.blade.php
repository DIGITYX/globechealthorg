@php
    /*
     * ADMIN PANEL — Consolidated Marksheet on the official GAHSC sheet.
     *
     * Marks sources (never invented, never re-derived from the request row):
     *   • 22-26    the frozen `years` list on the request + the LIVE approved
     *              marksheet rows (old_marksheet_submits_22_26) through
     *              Transcript226Service — same source as the official 22-26
     *              marksheet, so the sheet always mirrors the approved marks.
     *   • new      the frozen `year_data_json` snapshot stamped at approval,
     *              so a later marksheet edit can never change an issued sheet.
     *
     * Identity, registry Ref./serial, barcode + QR, header, signature and seal
     * come from the shared sheet partial (institute.partials.gahsc-document).
     * The institute side keeps its own design (institute.226-consolidated-view).
     */
    $enrollmentNo = (string) ($consolidated->enrollment_no ?? '');
    $svc = $section === 'new'
        ? new \App\Services\TranscriptNewService()
        : new \App\Services\Transcript226Service();
    $student = $svc->studentFor($enrollmentNo);

    $subjectCodes = $student ? $svc->subjectCodesFor($student) : [];

    $msYears = [];
    if ($section === 'new') {
        foreach (collect($consolidated->year_data_json ?? [])->filter() as $group) {
            $rows = [];
            foreach (($group['rows'] ?? []) as $row) {
                $rows[] = [
                    'subject_code'        => (string) ($row['subject_code'] ?? ''),
                    'subject_name'        => (string) ($row['subject_name'] ?? ''),
                    'theory_max_marks'    => (int) ($row['theory_max_marks'] ?? 0),
                    'practical_max_marks' => (int) ($row['practical_max_marks'] ?? 0),
                    'theory_marks'        => (int) ($row['theory_marks'] ?? 0),
                    'practical_marks'     => (int) ($row['practical_marks'] ?? 0),
                    'result'              => (string) ($row['result'] ?? ''),
                    'grade'               => (string) ($row['grade'] ?? ''),
                ];
            }
            if ($rows) {
                $msYears[] = ['year' => (string) ($group['year'] ?? ''), 'rows' => $rows];
            }
        }
    } else {
        $years = collect($consolidated->years ?? [])->filter()->values()->all();
        if (empty($years) && $student) {
            $years = $svc->approvedSemesterYears($student);
        }
        foreach ($years as $year) {
            $rows = [];
            foreach ($svc->marksForYear($enrollmentNo, (string) $year, $subjectCodes) as $m) {
                $rows[] = [
                    'subject_code'        => (string) ($m->subject_code ?: ($subjectCodes[$m->subject_name] ?? '')),
                    'subject_name'        => (string) $m->subject_name,
                    'theory_max_marks'    => (int) ($m->theory_max_marks ?? 0),
                    'practical_max_marks' => (int) ($m->practical_max_marks ?? 0),
                    'theory_marks'        => (int) ($m->theory_marks ?? 0),
                    'practical_marks'     => (int) ($m->practical_marks ?? 0),
                    'result'              => (string) ($m->result ?? ''),
                    'grade'               => (string) ($m->grade ?? ''),
                ];
            }
            if ($rows) {
                $msYears[] = ['year' => (string) $year, 'rows' => $rows];
            }
        }
    }

    /* ---------- Result summary ---------- */
    $msMaximum  = 0;
    $msObtained = 0;
    $msResults  = collect();
    foreach ($msYears as $group) {
        foreach ($group['rows'] as $row) {
            $msMaximum  += $row['theory_max_marks'] + $row['practical_max_marks'];
            $msObtained += $row['theory_marks'] + $row['practical_marks'];
            if ($row['result'] !== '') {
                $msResults->push(strtoupper(trim($row['result'])));
            }
        }
    }

    $msPercentage = $msMaximum > 0 ? round(($msObtained / $msMaximum) * 100, 2) : null;
    $msGrade = 'N/A';
    if ($msPercentage !== null) {
        $msGrade = $msPercentage >= 90 ? 'A+'
            : ($msPercentage >= 80 ? 'A'
            : ($msPercentage >= 70 ? 'B+'
            : ($msPercentage >= 60 ? 'B'
            : ($msPercentage >= 50 ? 'C' : 'F'))));
    }
    // Overall result: the single recorded outcome, or PASS only when every
    // subject of every term records a pass.
    $msResults = $msResults->unique()->values();
    $msResult = $msResults->count() === 1
        ? $msResults->first()
        : ($msResults->isNotEmpty() && $msResults->every(fn ($r) => str_contains($r, 'PASS')) ? 'PASS' : '');

    $msTotals = [
        'maximum'    => $msMaximum > 0 ? (string) $msMaximum : '—',
        'obtained'   => $msMaximum > 0 ? (string) $msObtained : '—',
        'percentage' => $msPercentage,
        'grade'      => $msMaximum > 0 ? $msGrade : 'N/A',
        'result'     => $msResult,
    ];

    /* ---------- Page density ----------
       A fixed A4 sheet only holds so many subject rows, so the typography
       tightens as the programme grows (see the .page.ms tiers in
       institute/partials/gahsc-document.blade.php). */
    $msRowCount = array_sum(array_map(fn ($group) => count($group['rows']), $msYears));
    $docClass = 'ms' . ($msRowCount > 8 ? ' dense' : '');

    $pdfName = 'Consolidated_Marksheet_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        $enrollmentNo . '_' . ($consolidated->student_name ?? '')), '_');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consolidated Marksheet_{{ $pdfName }}</title>
    <style>
        body { margin: 0; background: #d9d4c7; }
        @media print { body { background: #fff !important; } }
    </style>
</head>
<body>
@include('institute.partials.gahsc-document', [
    'doc'       => $consolidated,
    'docCode'   => 'CM',
    'section'   => $section,
    'docTitle'  => 'Consolidated Marksheet',
    'docClass'  => $docClass,
    'bodyView'  => 'admindashboard.documents.partials.body-consolidated',
    'refLabel'  => 'Serial No.',
])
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
