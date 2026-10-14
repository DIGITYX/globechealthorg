@php
    /*
     * INSTITUTE 22-26 — plain white view of the approved subject-wise
     * Attendance Record.
     *
     * Content is the admin panel's body partial
     * (admindashboard/documents/partials/body-attendance-record), driven by the
     * same shared variables the GAHSC sheet resolves and the same figures
     * AttendanceRecordService::subjectsByYear() hands both panels — so the
     * printed subject hours and the overall percentage match the admin panel
     * one-for-one. Only the chrome is removed: no sign, no stamp, no QR and no
     * barcode (plain white background, see
     * institute/partials/plain-document.blade.php).
     *
     * The admin panel keeps its own official GAHSC design
     * (admindashboard/documents/attendance-record-view.blade.php).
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
    'section'  => '22_26',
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
