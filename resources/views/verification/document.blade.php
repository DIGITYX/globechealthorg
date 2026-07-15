<!doctype html>
<html><head><meta charset="utf-8"><title>Document Verification</title><style>body{font-family:Arial;margin:40px;max-width:700px}.ok{color:#176b2c}.bad{color:#a11}</style></head>
<body>
<h1 class="{{ $document->revoked_at ? 'bad' : 'ok' }}">{{ $document->revoked_at ? 'Document Revoked' : 'Document Verified' }}</h1>
<p><strong>Document:</strong> {{ ucwords(str_replace('_', ' ', $document->document_type)) }}</p>
<p><strong>Serial No:</strong> {{ $document->serial_no ?? 'Not applicable' }}</p>
<p><strong>Enrollment No:</strong> {{ $document->enrollment_no }}</p>
<p><strong>Student:</strong> {{ trim(($student->applicant_first_name ?? $student->online_applicant_name ?? '') . ' ' . ($student->applicant_last_name ?? '')) ?: 'Record unavailable' }}</p>
<p><strong>Course:</strong> {{ $student->applicant_course ?? $student->online_applicant_chcourse ?? '—' }}</p>
<p><strong>Issued:</strong> {{ optional($document->issued_at)->format('d M Y') }}</p>
</body></html>
