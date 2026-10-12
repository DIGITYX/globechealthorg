@php
    /*
     * INSTITUTE 22-26 — plain white view of an approved certificate.
     *
     * The CONTENT is the admin panel's per-document body partial
     * (admindashboard/documents/partials/body-*), driven by the same shared
     * variables the GAHSC sheet resolves — so the printed values match the
     * admin panel one-for-one. Only the chrome is removed: no sign, no stamp,
     * no QR and no barcode (plain white background, see
     * institute/partials/plain-document.blade.php).
     *
     * The admin panel keeps its own official GAHSC design
     * (admindashboard/documents/cert-view.blade.php).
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
    'section'  => '22_26',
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
