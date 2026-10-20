{{--
    Reusable printed Authentication block for a generated document.

    Usage (inside any document Blade view):
        @include('verification._auth-strip', ['authDoc' => $cert])

    Resolves the registry row for the source row passed in. Renders NOTHING
    when the document predates the registry (already-generated docs are never
    re-coded — guardrail G1), so it is always safe to include.
--}}
@php
    $__auth = null;
    $__barcode = null;
    $__qr = null;
    try {
        $__svc = app(\App\Services\DocumentAuthenticationService::class);
        // An explicit registry row ($authOverride) wins over resolving by the
        // source document. This is how a DUPLICATE prints its OWN DP code
        // instead of the original document's code (the duplicate renderers share
        // the duplicate's registry row as $authOverride).
        if (isset($authOverride) && $authOverride) {
            $__auth = $authOverride;
        } elseif (isset($authDoc) && $authDoc) {
            $__auth = $__svc->forSource($authDoc->getTable(), (int) $authDoc->getKey(), $authCode ?? null);
        }
        if ($__auth) {
            $__barcode = $__svc->barcodeImage($__auth);
            $__qr = $__svc->qrImagePng($__auth);
        }
    } catch (\Throwable $e) {
        $__auth = null;
    }
    $__isDuplicate = $__auth && in_array($__auth->status, ['Duplicate', 'Reissued'], true);
@endphp
@if ($__auth)
    <div class="doc-auth-strip" style="display:flex;align-items:center;justify-content:space-between;gap:16px;border:1px dashed #9aa4b0;border-radius:6px;padding:8px 12px;margin:10px 0;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#1c2733">
        <div>
            {{-- No "(DUPLICATE)" tag here: a copy already carries the centred
                 band in the page itself (verification._dup-gen-note). --}}
            <div><strong>Authentication No.:</strong> {{ $__auth->auth_no }}</div>
            <div><strong>Serial No.:</strong> {{ $__auth->document_serial_no ?: '—' }}</div>
            @if ($__isDuplicate && $__auth->original_auth_no)
            <div><strong>Original Auth No.:</strong> {{ $__auth->original_auth_no }}</div>
            @endif
        </div>
        <div style="display:flex;align-items:center;gap:12px">
            <img src="data:image/png;base64,{{ $__barcode }}" alt="Barcode {{ $__auth->barcode_value }}" style="height:44px">
            <img src="data:image/png;base64,{{ $__qr }}" alt="QR verification" style="height:70px;width:70px">
        </div>
    </div>
@endif
