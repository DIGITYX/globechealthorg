@php
    // GAHSC official LOR design — all values resolved by the shared sheet partial.
    $pdfName = 'LOR_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($lor->enrollment_no ?? '') . '_' . ($lor->student_name ?? '')), '_');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOR_{{ $pdfName }}</title>
    <style>
        body { margin: 0; background: #d9d4c7; }
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body { width: 210mm !important; height: 297mm !important; min-height: 0 !important;
                margin: 0 !important; padding: 0 !important; overflow: hidden !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .page-wrap { position: relative !important; left: -3mm !important; width: 210mm !important; }
        }
    </style>
</head>
<body>
@include('institute.partials.gahsc-document', [
    'doc'      => $lor,
    'docCode'  => 'LR',
    'section'  => 'new',
    'docTitle' => 'Letter of Recommendation',
    'docClass' => 'lor',
    'bodyView' => 'institute.partials.body-lor',
])
{{-- Download PDF + Print are handled by the shared sheet partial
     (institute.partials.gahsc-document). --}}
</body>
</html>
