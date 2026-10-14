@php
    /*
     * INSTITUTE NEW STUDENT — plain white view of an approved certificate.
     *
     * Content is the admin panel's per-document body partial
     * (admindashboard/documents/partials/body-*), resolved for the new cohort
     * (section = new). No sign, no stamp, no QR, no barcode — plain white
     * background (institute/partials/plain-document.blade.php). The admin panel
     * keeps its official GAHSC design (admindashboard/documents/cert-view).
     */
    $docCode  = [
        'provisional'       => 'PC',
        'character'         => 'CC',
        'bonafide'          => 'BC',
        'transfer'          => 'TC',
        'course_completion' => 'CT',
        'attendance'        => 'AT',
    ][$docKey] ?? 'PC';
    $bodyView = 'admindashboard.documents.partials.body-' . ([
        'course_completion' => 'completion',
        'attendance'        => 'attendance-cert',
    ][$docKey] ?? $docKey);
    $refLabel = in_array($docKey, ['character', 'transfer'], true) ? 'Certificate No.' : 'Ref. No.';
    $pdfName  = strtoupper($docKey) . '_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($cert->enrollment_no ?? '') . '_' . ($cert->student_name ?? '')), '_');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $docLabel }}_{{ $pdfName }}</title>
    <style>
        body { margin: 0; background: #d9d4c7; }
        @media print { body { background: #fff !important; } }
    </style>
</head>
<body>
@include('institute.partials.plain-document', [
    'doc'      => $cert,
    'docCode'  => $docCode,
    'section'  => 'new',
    'docTitle' => $docLabel,
    'bodyView' => $bodyView,
    'refLabel' => $refLabel,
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
