<x-panel-page :title="'Fellowship — ' . $fellow->name" :back="route('admindashboard')" back-label="Admin panel">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <a href="{{ route('fellowship-index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Fellows</a>
        <a href="{{ route('fellowship-edit', $fellow->id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit</a>
        <span class="ms-auto small">
            Fellowship ID <strong>{{ $fellow->fellow_no }}</strong> · Certificate No. <strong>{{ $fellow->certificate_no }}</strong> ·
            @if($fellow->status === 'active')<span class="badge text-bg-success">Active</span>@else<span class="badge text-bg-danger">Revoked</span>@endif
        </span>
    </div>

    @if($fellow->status === 'revoked')
        <div class="alert alert-danger"><strong>Revoked.</strong> {{ $fellow->revoked_reason }} — the QR code shows this fellowship as revoked.</div>
    @endif

    <div class="row g-3">
        <div class="col-xl-7">
            <div class="pp-card h-100">
                <div class="d-flex align-items-center mb-2">
                    <h2 class="mb-0">Fellowship Certificate</h2>
                    <button type="button" class="btn btn-brand btn-sm ms-auto fw-print" data-frame="fw-cert-frame"><i class="bi bi-printer me-1" aria-hidden="true"></i>Print / Save PDF</button>
                </div>
                <p class="small text-muted mb-2">A4 portrait. In the print window choose “Save as PDF” for a file, and turn on “Background graphics”.</p>
                <iframe id="fw-cert-frame" src="{{ route('fellowship-certificate', $fellow->id) }}" title="Fellowship certificate of {{ $fellow->name }}" style="width:100%;aspect-ratio:210/297;border:1px solid #e6d8b8;border-radius:8px;background:#fff" loading="lazy"></iframe>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="pp-card mb-3">
                <div class="d-flex align-items-center mb-2">
                    <h2 class="mb-0">Fellowship ID Card</h2>
                    <button type="button" class="btn btn-brand btn-sm ms-auto fw-print" data-frame="fw-card-frame"><i class="bi bi-printer me-1" aria-hidden="true"></i>Print / Save PDF</button>
                </div>
                <p class="small text-muted mb-2">Card size (85.6 × 54 mm).</p>
                <iframe id="fw-card-frame" src="{{ route('fellowship-id-card', $fellow->id) }}" title="Fellowship ID card of {{ $fellow->name }}" style="width:100%;aspect-ratio:85.6/54;border:1px solid #e6d8b8;border-radius:8px;background:#fff" loading="lazy"></iframe>
            </div>
            <div class="pp-card mb-3">
                <h2>Verification</h2>
                <p class="small mb-1">The QR code on both documents opens:</p>
                <p class="small text-break mb-2"><code>{{ \App\Support\Fellowship::verifyUrl($fellow) }}</code></p>
                <p class="small text-muted mb-0">Anyone can also search by certificate number at <code>{{ route('fellowship-verify') }}</code>.</p>
            </div>
            <div class="pp-card">
                <h2>{{ $fellow->status === 'active' ? 'Revoke fellowship' : 'Restore fellowship' }}</h2>
                <form method="POST" action="{{ route('fellowship-status', $fellow->id) }}" onsubmit="return confirm('{{ $fellow->status === 'active' ? 'Revoke this fellowship? The QR code will show it as revoked.' : 'Restore this fellowship?' }}')">
                    @csrf
                    @if($fellow->status === 'active')
                        <label for="fw-reason" class="form-label small">Reason</label>
                        <input id="fw-reason" name="reason" class="form-control form-control-sm mb-2" required maxlength="255">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Revoke</button>
                    @else
                        <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                    @endif
                </form>
            </div>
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
</x-panel-page>
