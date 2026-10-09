@php
    // GAHSC official MOI design — all values resolved by the shared sheet partial.
    $pdfName = 'MOI_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($moi->enrollment_no ?? '') . '_' . ($moi->student_name ?? '')), '_');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOI_{{ $pdfName }}</title>
    <style>
        body { margin: 0; background: #d9d4c7; }
        @media print { body { background: #fff !important; } }
    </style>
</head>
<body>
@include('institute.partials.gahsc-document', [
    'doc'      => $moi,
    'docCode'  => 'MI',
    'section'  => '22_26',
    'docTitle' => 'Medium of Instruction Certificate',
    'docClass' => 'moi',
    'bodyView' => 'institute.partials.body-moi',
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
