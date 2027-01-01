<!doctype html>
<html><head><meta charset="utf-8"><title>Scan Document</title><style>body{font-family:Arial;margin:40px;max-width:700px}input{width:100%;padding:10px}button{margin-top:12px;padding:10px 18px}</style></head>
<body><h1>Document Verification</h1><form method="post" action="{{ route('document-scan') }}">@csrf<input name="barcode" autofocus placeholder="Scan or enter barcode value"><button type="submit">Verify</button></form>
@isset($document)
<hr>
@if($document)
<p><strong>{{ $document->revoked_at ? 'REVOKED' : 'VALID' }}</strong></p><p>{{ $document->document_type }} — {{ $document->serial_no ?? $document->enrollment_no }}</p>
@else
<p>No document found.</p>
@endif
@endisset
<x-digityx-auto />
    <x-copy-guard />
</body></html>
