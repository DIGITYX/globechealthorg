@php
    /*
     * ADMIN PANEL — certificate documents on the official GAHSC sheet.
     *
     * Provisional / Character / Bonafide / Transfer / Course Completion /
     * Attendance Certificate, for both cohorts. Everything printed is resolved
     * from the database by the shared sheet partial
     * (institute.partials.gahsc-document) — student identity, registry
     * Ref./serial + barcode + QR, council header, signatory and seal — and by
     * the per-document body partial (which reads the marksheet / attendance
     * rows it needs).
     *
     * The institute side keeps its own design (institute.226-cert-view); this
     * file is the admin-panel rendering only.
     */
    $docCode  = [
        'provisional'       => 'PC',
        'character'         => 'CC',
        'bonafide'          => 'BC',
        'transfer'          => 'TC',
        'course_completion' => 'CT',
        'attendance'        => 'AT',
    ][$docKey];
    $docClass = [
        'provisional'       => 'prov',
        'character'         => 'chr',
        'bonafide'          => 'bon',
        'transfer'          => 'tc',
        'course_completion' => 'cmp',
        'attendance'        => 'att',
    ][$docKey];
    $bodyView = 'admindashboard.documents.partials.body-' . ([
        'course_completion' => 'completion',
        'attendance'        => 'attendance-cert',
    ][$docKey] ?? $docKey);
    // The design labels the reference "Certificate No." on the two documents
    // whose own number is the reference; the rest carry "Ref. No.".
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
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body { width: 210mm !important; height: 297mm !important; min-height: 0 !important;
                margin: 0 !important; padding: 0 !important; overflow: hidden !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            /* Printers place the sheet a fraction of a millimetre left of the
               paper edge, which trims the outer frame — nudge the whole sheet
               back so the border stays flush when printed. */
            .page-wrap { position: relative !important; left: -3mm !important; width: 210mm !important; }
        }
    </style>
</head>
<body>
@include('institute.partials.gahsc-document', [
    'doc'       => $cert,
    'docCode'   => $docCode,
    'section'   => $section,
    'docTitle'  => $docLabel,
    'docClass'  => $docClass,
    'bodyView'  => $bodyView,
    'refLabel'  => $refLabel,
])
{{-- Download PDF + Print are handled by the shared sheet partial
     (institute.partials.gahsc-document). --}}
</body>
</html>
