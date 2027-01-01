<!doctype html>
<html><head><meta charset="utf-8"><title>Document Verification</title><style>body{font-family:Arial;margin:40px;max-width:700px}.ok{color:#176b2c}.bad{color:#a11}</style></head>
<body>
<h1 class="{{ $document->revoked_at ? 'bad' : 'ok' }}">{{ $document->revoked_at ? 'Document Revoked' : 'Document Verified' }}</h1>
<p><strong>Document:</strong> {{ $document->document_type === 'lms_certificate' ? 'Certificate of Course Completion (LMS)' : ucwords(str_replace('_', ' ', $document->document_type)) }}</p>
<p><strong>Serial No:</strong> {{ $document->serial_no ?? 'Not applicable' }}</p>
<p><strong>Enrollment No:</strong> {{ $document->enrollment_no }}</p>
@php($meta = (array) ($document->metadata ?? []))
<p><strong>Student:</strong> {{ $meta['student_name'] ?? (trim(($student->applicant_first_name ?? $student->online_applicant_name ?? '') . ' ' . ($student->applicant_last_name ?? '')) ?: 'Record unavailable') }}</p>
<p><strong>Course:</strong> {{ $meta['course_name'] ?? ($student->applicant_course ?? $student->online_applicant_chcourse ?? '—') }}</p>
@if(!empty($meta['course_title']) && $document->document_type === 'lms_certificate')<p><strong>Learning course completed:</strong> {{ $meta['course_title'] }}@if(!empty($meta['completed_on'])) on {{ \Illuminate\Support\Carbon::parse($meta['completed_on'])->format('d M Y') }}@endif</p>@endif
<p><strong>Issued:</strong> {{ optional($document->issued_at)->format('d M Y') }}</p>
<x-digityx-auto />
    <x-copy-guard />
</body></html>
