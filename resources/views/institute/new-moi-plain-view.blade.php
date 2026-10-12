@php
    // INSTITUTE NEW STUDENT — plain white view of the approved MOI.
    // Same content as the admin GAHSC sheet (same body partial, resolved for
    // the new cohort); no sign/stamp/QR/barcode. See plain-document partial.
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
@include('institute.partials.plain-document', [
    'doc'      => $moi,
    'docCode'  => 'MI',
    'section'  => 'new',
    'docTitle' => 'Medium of Instruction Certificate',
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
