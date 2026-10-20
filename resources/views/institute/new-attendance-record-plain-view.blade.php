@php
    /*
     * INSTITUTE NEW STUDENT — plain white view of the approved subject-wise
     * Attendance Record.
     *
     * Same body partial and same figures as the admin GAHSC sheet, resolved for
     * the new cohort (section = new); no sign, no stamp, no QR, no barcode
     * (institute/partials/plain-document.blade.php). The admin panel keeps its
     * official design (admindashboard/documents/attendance-record-view.blade.php).
     *
     * Expects: $record (App\Models\AttendanceRecord), $years
     * Optional: $dupDoc (a duplicate prints the DUPLICATE band + its DP serial)
     */
    $pdfName = 'Attendance_Record_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_',
        ($record->enrollment_no ?? '') . '_' . ($record->student_name ?? '')), '_');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pdfName }}</title>
    <style>
        body { margin: 0; background: #d9d4c7; }
        @media print { body { background: #fff !important; } }
    </style>
</head>
<body>
@include('institute.partials.plain-document', [
    'doc'      => $record,
    'docCode'  => 'AT',
    'section'  => 'new',
    'docTitle' => 'Attendance Record',
    'bodyView' => 'admindashboard.documents.partials.body-attendance-record',
    'refLabel' => 'Ref. No.',
    'record'   => $record,
    'years'    => $years ?? [],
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
