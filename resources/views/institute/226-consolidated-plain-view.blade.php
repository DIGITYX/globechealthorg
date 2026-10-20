@php
    /*
     * INSTITUTE 22-26 — plain white view of the approved Consolidated Marksheet.
     *
     * Marks come from the same sources the admin panel uses (the frozen
     * `years` list + the LIVE approved marksheet rows via
     * Transcript226Service::marksForYear), and the RESULT SUMMARY is computed
     * exactly like admindashboard/documents/consolidated-view.blade.php — so
     * the printed content matches the admin panel one-for-one. Only the chrome
     * is removed: no sign, no stamp, no QR and no barcode (plain white
     * background, see institute/partials/plain-document.blade.php).
     *
     * The admin panel keeps its own official GAHSC design.
     */
    $enrollmentNo = (string) ($consolidated->enrollment_no ?? '');
    $svc   = new \App\Services\Transcript226Service();
    $student = $svc->studentFor($enrollmentNo);
    $subjectCodes = $student ? $svc->subjectCodesFor($student) : [];

    $msYears = [];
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

    /* ---------- Result summary (identical to the admin wrapper) ---------- */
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

    $pdfName = 'Consolidated_Marksheet_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        $enrollmentNo . '_' . ($consolidated->student_name ?? '')), '_');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consolidated_Marksheet_{{ $pdfName }}</title>
    <style>
        body { margin: 0; background: #d9d4c7; }
        @media print { body { background: #fff !important; } }
    </style>
</head>
<body>
@include('institute.partials.plain-document', [
    'doc'      => $consolidated,
    'docCode'  => 'CM',
    'section'  => '22_26',
    'docTitle' => 'Consolidated Marksheet',
    'bodyView' => 'admindashboard.documents.partials.body-consolidated',
    'refLabel' => 'Serial No.',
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
