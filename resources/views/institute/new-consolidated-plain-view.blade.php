@php
    /*
     * INSTITUTE NEW STUDENT — plain white view of the approved Consolidated Marksheet.
     *
     * Marks come from the frozen `year_data_json` snapshot stamped at approval
     * (so a later marksheet edit can never change an issued sheet) — the same
     * source the admin panel uses (admindashboard/documents/consolidated-view).
     * The RESULT SUMMARY is computed identically, so the printed content matches
     * the admin panel one-for-one. No sign, no stamp, no QR, no barcode — plain
     * white background (institute/partials/plain-document.blade.php).
     */
    $enrollmentNo = (string) ($consolidated->enrollment_no ?? '');

    $msYears = [];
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
    'section'  => 'new',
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
