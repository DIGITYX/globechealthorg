<x-panel-page title="QR attendance">
    @include('attendance._nav')
    <style>
        .qr-wrap { display: grid; grid-template-columns: minmax(260px, 460px) 1fr; gap: 16px; }
        @media (max-width: 767.98px) { .qr-wrap { grid-template-columns: 1fr; } }
        .qr-box { text-align: center; }
        .qr-box img { width: 100%; max-width: 420px; aspect-ratio: 1; image-rendering: pixelated; background: #fff; border-radius: 12px; }
        .qr-bar { height: 6px; background: #eee; border-radius: 3px; overflow: hidden; margin: 8px auto 0; max-width: 420px; }
        .qr-bar span { display: block; height: 100%; background: {{ brand('primary', '#7A0202') }}; transition: width 1s linear; }
        .qr-list { max-height: 460px; overflow: auto; }
        .qr-list li { display: flex; gap: 8px; padding: 6px 0; border-top: 1px solid #f1e6c8; font-size: 14px; }
        .qr-full .qr-box img { max-width: min(90vh, 90vw); }
    </style>
    <div class="pp-card mb-3 small">
        <div class="fw-bold fs-6" style="color:{{ brand('primary', '#7A0202') }}">{{ $s->course_name }} — {{ \Illuminate\Support\Carbon::parse($s->held_on)->format('l, d M Y') }}@if($s->period) · {{ $s->period }}@endif</div>
        <div class="text-muted">{{ collect([$s->subject, $s->session ? 'Session ' . $s->session : null, $s->batch_month ? $s->batch_month . ' batch' : null, $s->institute_name ?: 'All centres'])->filter()->implode(' · ') }}</div>
    </div>

    @if(!$today)
        <div class="alert alert-warning">QR attendance works only on the day of the class. For other days use <a href="{{ route('attendance-take', $s->id) }}">the attendance list</a>.</div>
    @else
        <div class="pp-card mb-3">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <form method="POST" action="{{ route('attendance-qr-toggle', $s->id) }}" class="d-flex gap-2 align-items-center">
                    @csrf
                    <label for="qr-min" class="small fw-bold mb-0">{{ $open ? 'Extend to' : 'Open for' }}</label>
                    <select id="qr-min" name="minutes" class="form-select form-select-sm" style="width:auto">
                        @foreach([5, 10, 15, 20, 30, 45, 60] as $m)<option value="{{ $m }}" @selected($m === 15)>{{ $m }} minutes</option>@endforeach
                    </select>
                    <button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-qr-code me-1"></i>{{ $open ? 'Extend' : 'Start QR' }}</button>
                </form>
                @if($open)
                    <form method="POST" action="{{ route('attendance-qr-toggle', $s->id) }}">@csrf<input type="hidden" name="minutes" value="0"><button class="btn btn-sm btn-outline-secondary" type="submit">Pause</button></form>
                @endif
                <form method="POST" action="{{ route('attendance-qr-finish', $s->id) }}" class="ms-auto" onsubmit="return confirm('Finish? Students who have not scanned will be marked Absent (you can still change them).');">
                    @csrf<button class="btn btn-sm btn-success" type="submit"><i class="bi bi-check2-all me-1"></i>Finish &amp; mark the rest absent</button>
                </form>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('attendance-take', $s->id) }}"><i class="bi bi-list-check me-1"></i>Attendance list</a>
            </div>
        </div>

        <div class="qr-wrap" id="qr-root" data-live="{{ route('attendance-qr-live', $s->id) }}">
            <div class="pp-card qr-box">
                <div id="qr-off" class="text-muted py-5" @if($open) hidden @endif><i class="bi bi-qr-code fs-1 d-block mb-2"></i>Press <strong>Start QR</strong> and show this screen to the class (projector, TV or your phone).</div>
                <div id="qr-on" @unless($open) hidden @endunless>
                    <img id="qr-img" alt="Attendance QR code. Scan it with your phone while signed in to the student portal." width="420" height="420">
                    <div class="qr-bar" aria-hidden="true"><span id="qr-bar" style="width:100%"></span></div>
                    <div class="small text-muted mt-2">The QR changes every 30 seconds. Open until <strong id="qr-until"></strong>.</div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="qr-full"><i class="bi bi-arrows-fullscreen me-1"></i>Full screen</button>
                </div>
                <div class="small mt-3 text-start border-top pt-2">
                    <strong>Students:</strong> open the phone camera → scan → sign in to the student portal if asked → press <em>Mark me present</em>.
                    Each student must use their own phone; one phone used for two students is flagged.
                </div>
            </div>
            <div class="pp-card">
                <div class="d-flex align-items-center mb-1"><strong class="me-auto">Scanned</strong><span class="badge text-bg-success fs-6" id="qr-count" aria-live="polite">0 / {{ (int) $s->total }}</span></div>
                <ul class="list-unstyled qr-list mb-0" id="qr-scans"><li class="text-muted">Nobody yet.</li></ul>
            </div>
        </div>
        <script>
        (function () {
            var root = document.getElementById('qr-root'); if (!root) return;
            var url = root.dataset.live, img = document.getElementById('qr-img'), bar = document.getElementById('qr-bar'), token = null, timer;
            function esc(t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
            function tick() {
                fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin', cache: 'no-store' }).then(function (r) { return r.json(); }).then(function (j) {
                    document.getElementById('qr-on').hidden = !j.open;
                    document.getElementById('qr-off').hidden = j.open;
                    if (j.open && j.token !== token) { token = j.token; img.src = j.img; }
                    if (j.open) {
                        document.getElementById('qr-until').textContent = j.until;
                        bar.style.transition = 'none'; bar.style.width = (100 * j.next / 30) + '%';
                        requestAnimationFrame(function () { bar.style.transition = 'width ' + j.next + 's linear'; bar.style.width = '0%'; });
                    }
                    document.getElementById('qr-count').textContent = j.count + ' / ' + j.total;
                    document.getElementById('qr-scans').innerHTML = j.scans.length ? j.scans.map(function (m) {
                        return '<li><span class="text-muted">' + esc(m.at) + '</span><span class="me-auto"><strong>' + esc(m.name) + '</strong> <span class="text-muted small">' + esc(m.enr) + '</span></span>'
                            + (m.flag ? '<span class="badge text-bg-warning" title="' + esc(m.flag) + '"><i class="bi bi-exclamation-triangle"></i> ' + esc(m.flag) + '</span>' : '') + '</li>';
                    }).join('') : '<li class="text-muted">Nobody yet.</li>';
                    clearTimeout(timer); timer = setTimeout(tick, j.open ? Math.min(4000, j.next * 1000 + 300) : 10000);
                }).catch(function () { clearTimeout(timer); timer = setTimeout(tick, 8000); });
            }
            document.getElementById('qr-full').addEventListener('click', function () { var b = document.querySelector('.qr-box'); if (b.requestFullscreen) b.requestFullscreen(); });
            tick();
        })();
        </script>
    @endif
</x-panel-page>
