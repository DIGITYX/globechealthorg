<x-panel-page :title="'Live invigilation — ' . $exam->title" :back="route('invigilate')" back-label="All exams">
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap gap-3 align-items-center">
            <div class="me-auto small">
                <strong>{{ $exam->course_name }}</strong> · {{ \Illuminate\Support\Carbon::parse($exam->start_at, 'UTC')->tz($tz)->format('d M Y, h:i A') }} – {{ \Illuminate\Support\Carbon::parse($exam->end_at, 'UTC')->tz($tz)->format('h:i A') }} IST
                · Webcam {{ $exam->require_webcam ? 'required' : 'not required' }}
            </div>
            <span class="badge text-bg-danger fs-6" id="iv-writing">– writing</span>
            <span class="badge text-bg-secondary fs-6" id="iv-finished">– finished</span>
            <span class="badge text-bg-warning fs-6" id="iv-flagged">– with signals</span>
            <span class="small text-muted" aria-live="polite">Updated <span id="iv-time">…</span></span>
        </div>
    </div>
    <div class="pp-card">
        <div class="table-responsive">
            <table class="table align-middle" id="iv-table">
                <thead><tr><th>Photo</th><th>Student</th><th>Status</th><th>Camera</th><th>Signals</th><th>Warnings</th><th>Review</th><th></th></tr></thead>
                <tbody><tr><td colspan="8" class="text-muted">Loading…</td></tr></tbody>
            </table>
        </div>
        <p class="small text-muted mb-0">Refreshes every 15 seconds. "Online" means the exam page reported in the last 75 seconds. Signals: {{ implode(', ', $signals) }}.</p>
    </div>
    <script>
    (function () {
        var url = @json(route('invigilate-live', $exam->id));
        var labels = @json($signals);
        var esc = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; };
        var timer;
        function load() {
            var table = document.getElementById('iv-table');
            if (!table) { clearInterval(timer); return; }          // page was replaced (admin dashboard)
            fetch(url, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } }).then(function (r) { return r.json(); }).then(function (d) {
                document.getElementById('iv-writing').textContent = d.writing + ' writing';
                document.getElementById('iv-finished').textContent = d.finished + ' finished';
                document.getElementById('iv-flagged').textContent = d.flagged + ' with signals';
                document.getElementById('iv-time').textContent = d.server_time;
                var h = '';
                if (!d.rows.length) h = '<tr><td colspan="8" class="text-muted">Nobody has started this exam yet.</td></tr>';
                d.rows.forEach(function (r) {
                    var status = r.status === 'in_progress'
                        ? (r.online ? '<span class="badge text-bg-success">Online</span>' : '<span class="badge text-bg-warning">Not reporting' + (r.seen_s != null ? ' (' + Math.round(r.seen_s / 60) + ' min)' : '') + '</span>')
                        : '<span class="badge text-bg-secondary">' + esc(r.status === 'expired' ? 'Time over' : 'Submitted') + '</span>';
                    var cam = r.cam === 'on' ? '<i class="bi bi-camera-video-fill text-success"></i> On' + (r.faces != null ? ' · ' + r.faces + ' face' + (r.faces == 1 ? '' : 's') : '')
                        : (r.cam ? '<i class="bi bi-camera-video-off-fill text-danger"></i> ' + esc(r.cam === 'denied' ? 'Not allowed' : (r.cam === 'none' ? 'No camera' : 'Off')) : '<span class="text-muted">—</span>');
                    var sig = Object.keys(r.signals).map(function (k) { return '<span class="badge text-bg-light border me-1">' + esc(labels[k] || k) + ' × ' + r.signals[k] + '</span>'; }).join('') || '<span class="text-muted small">None</span>';
                    var rev = r.review === 'cleared' ? '<span class="badge text-bg-success">Cleared</span>' : (r.review === 'concern' ? '<span class="badge text-bg-danger">Concern</span>' : '<span class="text-muted small">—</span>');
                    var img = r.photo_url ? '<img src="' + esc(r.photo_url) + '" alt="Latest photo of ' + esc(r.name) + '" width="64" height="48" style="object-fit:cover;border-radius:6px" loading="lazy">' : '<span class="text-muted small">—</span>';
                    h += '<tr' + (r.flags ? ' class="table-warning"' : '') + '><td>' + img + '</td><td><strong>' + esc(r.name) + '</strong><br><small class="text-muted">' + esc(r.enrollment_no) + ' · S-' + r.id + '</small></td><td>' + status + '</td><td class="small">' + cam + '</td><td>' + sig + '</td><td>' + (r.warnings || '—') + '</td><td>' + rev + '</td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="' + esc(r.url) + '">Open</a></td></tr>';
                });
                table.querySelector('tbody').innerHTML = h;
            }).catch(function () { var t = document.getElementById('iv-time'); if (t) t.textContent = 'connection problem — retrying'; });
        }
        load();
        timer = setInterval(load, 15000);
    })();
    </script>
</x-panel-page>
