@php
    /*
     * ADMIN PANEL — subject-wise Attendance Record on the official GAHSC sheet.
     *
     * Everything printed comes from the database: the candidate identity, the
     * registry Ref. No. / date / barcode / QR, the council header, the signatory
     * and the seal from the shared sheet partial
     * (institute.partials.gahsc-document); the subject hours and the overall
     * percentage from attendance_records + attendance_record_subjects, grouped
     * per approved term by AttendanceRecordService::subjectsByYear().
     *
     * Density: a record for one term fits one A4 sheet; a longer programme uses
     * the "dense" typography and, past that, continues on a further sheet
     * instead of clipping (see docs/OFFICIAL_DOCUMENT_DESIGN_GUIDE.md §6).
     */
    $rowCount = collect($years)->sum(fn ($group) => count($group['rows'] ?? []));
    $docClass = 'rec' . ($rowCount > 8 ? ' dense' : '');

    $pdfName = 'Attendance_Record_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($record->enrollment_no ?? '') . '_' . ($record->student_name ?? '')), '_');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance_Record_{{ $pdfName }}</title>
    <style>
        body { margin: 0; background: #d9d4c7; }
        @media print { body { background: #fff !important; } }
    </style>
</head>
<body>
@include('institute.partials.gahsc-document', [
    'doc'       => $record,
    'docCode'   => 'AT',
    'section'   => $record->section,
    'docTitle'  => 'Attendance Record',
    'docClass'  => $docClass,
    'bodyView'  => 'admindashboard.documents.partials.body-attendance-record',
    'refLabel'  => 'Ref. No.',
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
