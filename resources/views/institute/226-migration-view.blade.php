@php
    // GAHSC official Migration Certificate design — values resolved by the shared sheet partial.
    $pdfName = 'MIGRATION_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($migration->enrollment_no ?? '') . '_' . ($migration->student_name ?? '')), '_');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIGRATION_{{ $pdfName }}</title>
    <style>
        body { margin: 0; background: #d9d4c7; }
        @media print { body { background: #fff !important; } }
    </style>
</head>
<body>
@include('institute.partials.gahsc-document', [
    'doc'       => $migration,
    'docCode'   => 'MG',
    'section'   => '22_26',
    'docTitle'  => 'Migration Certificate',
    'docClass'  => 'migration',
    'bodyView'  => 'institute.partials.body-migration',
    'refLabel'  => 'Migration No.',
    'dateLabel' => 'Date of Issue',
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
