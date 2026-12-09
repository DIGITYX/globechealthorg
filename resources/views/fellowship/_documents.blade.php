{{-- Certificate and ID card in frames, printed from inside the dashboard. $certUrl, $cardUrl, $fellow. --}}
<div class="row g-3">
    <div class="col-xl-7">
        <div class="pp-card h-100">
            <div class="d-flex align-items-center mb-2">
                <h2 class="mb-0">Fellowship Certificate</h2>
                <button type="button" class="btn btn-brand btn-sm ms-auto fw-print" data-frame="fw-cert-frame"><i class="bi bi-printer me-1" aria-hidden="true"></i>Print / Save PDF</button>
            </div>
            <p class="small text-muted mb-2">A4 portrait. In the print window choose “Save as PDF” for a file, and turn on “Background graphics”.</p>
            <iframe id="fw-cert-frame" src="{{ $certUrl }}" title="Fellowship certificate of {{ $fellow->name }}" style="width:100%;aspect-ratio:210/297;border:1px solid #e6d8b8;border-radius:8px;background:#fff" loading="lazy"></iframe>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="pp-card mb-3">
            <div class="d-flex align-items-center mb-2">
                <h2 class="mb-0">Fellowship ID Card</h2>
                <button type="button" class="btn btn-brand btn-sm ms-auto fw-print" data-frame="fw-card-frame"><i class="bi bi-printer me-1" aria-hidden="true"></i>Print / Save PDF</button>
            </div>
            <p class="small text-muted mb-2">Card size (85.6 × 54 mm).</p>
            <iframe id="fw-card-frame" src="{{ $cardUrl }}" title="Fellowship ID card of {{ $fellow->name }}" style="width:100%;aspect-ratio:85.6/54;border:1px solid #e6d8b8;border-radius:8px;background:#fff" loading="lazy"></iframe>
        </div>
        <div class="pp-card mb-3">
            <h2>Verification</h2>
            <p class="small mb-1">The QR code on both documents opens:</p>
            <p class="small text-break mb-2"><code>{{ \App\Support\Fellowship::verifyUrl($fellow) }}</code></p>
            <p class="small text-muted mb-0">Anyone can also search by certificate number at <code>{{ route('fellowship-verify') }}</code>.</p>
        </div>
        {{ $slot ?? '' }}
    </div>
</div>
<script>
    (function () {
        document.querySelectorAll('.fw-print').forEach(function (b) {
            b.addEventListener('click', function () {
                var f = document.getElementById(b.getAttribute('data-frame'));
                if (f && f.contentWindow) { f.contentWindow.focus(); f.contentWindow.print(); }
            });
        });
    })();
</script>
