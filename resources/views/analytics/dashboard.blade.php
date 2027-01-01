<x-panel-page :title="$centre ? 'Analytics — ' . $centre : 'Analytics'" :back="$back" :back-label="$backLabel">
@php
    $k = $d['kpi'];
    $x = $d['extra_kpi'] ?? null;
    $delta = $k['admitted_prev_period'] > 0 ? round(100 * ($k['admitted_in_period'] - $k['admitted_prev_period']) / $k['admitted_prev_period']) : null;
    $inr = fn ($v) => '₹' . number_format((float) $v, 0, '.', ',');
@endphp
<style>
    .an-kpi { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); padding:16px 18px; height:100%; }
    .an-kpi .v { font-size:1.6rem; font-weight:800; color:{{ brand('primary', '#7A0202') }}; line-height:1.1; }
    .an-kpi .l { font-size:.8rem; color:#6c757d; text-transform:uppercase; letter-spacing:.03em; }
    .an-kpi .s { font-size:.8rem; }
    .an-card { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); padding:16px; height:100%; }
    .an-card h2 { font-size:1rem; font-weight:700; margin-bottom:.75rem; }
    .an-chart { position:relative; height:280px; }
    /* A long period (All months) makes the bars too thin to read, so the
       month charts scroll sideways instead of squeezing. */
    .an-scroll { overflow-x:auto; overflow-y:hidden; }
    .an-scroll .an-chart { min-width:100%; }
</style>

<form method="GET" action="{{ url()->current() }}" class="d-flex flex-wrap gap-2 align-items-center mb-3">
    <label class="small text-muted" for="an-months">Period <span class="d-none d-sm-inline">(figures only)</span></label>
    <select class="form-select form-select-sm w-auto" id="an-months" name="months" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
        @foreach($periods as $m => $label)<option value="{{ $m }}" @selected($m === $months)>{{ $label }}</option>@endforeach
    </select>
    <span class="small text-muted ms-auto">Updated {{ $d['generated_at'] }} · refreshes every 10 minutes</span>
    <a class="btn btn-sm btn-outline-secondary" href="{{ url()->current() }}?months={{ $months }}&refresh=1"><i class="bi bi-arrow-clockwise"></i> Refresh</a>
</form>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Students (all time)</div><div class="v">{{ number_format($k['students']) }}</div></div></div>
    <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Admissions in period</div><div class="v">{{ number_format($k['admitted_in_period']) }}</div>
        @if($delta !== null)<div class="s {{ $delta >= 0 ? 'text-success' : 'text-danger' }}"><i class="bi bi-arrow-{{ $delta >= 0 ? 'up' : 'down' }}-right"></i> {{ abs($delta) }}% vs previous {{ $months }} months</div>@endif
    </div></div>
    <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Courses with students</div><div class="v">{{ number_format($k['courses_running']) }}</div></div></div>
    @if($centre)
        <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Top course</div><div class="v" style="font-size:1rem">{{ array_key_first($d['by_course']) ?? '—' }}</div></div></div>
    @else
        <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Study centres with students</div><div class="v">{{ number_format($k['centres_active']) }}</div></div></div>
    @endif
    @if($x)
        <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Centre wallet balance (total)</div><div class="v">{{ $inr($x['wallet_balance']) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Website visitors · 30 days</div><div class="v">{{ number_format($x['visitors_30d']) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Active learners (LMS) · 30 days</div><div class="v">{{ number_format($x['lms_learners_30d']) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="an-kpi"><div class="l">Class joins / exam attempts · 30 days</div><div class="v">{{ number_format($x['class_joins_30d']) }} / {{ number_format($x['exam_attempts_30d']) }}</div></div></div>
    @endif
</div>

<div class="row g-3">
    <div class="col-lg-8"><div class="an-card"><h2>Admissions by month</h2><div class="an-scroll"><div class="an-chart"><canvas id="an-adm"></canvas></div></div>
        <p class="small text-muted mb-0 mt-2">Every month on record, whatever the period above says — scroll sideways for the earlier years. Month = the student's batch month and session, not the day the record was entered.</p>
        @if(!empty($d['awaiting_enrollment']))
            <div class="alert alert-warning small mb-0 mt-2 py-2">
                <i class="bi bi-exclamation-triangle me-1"></i>
                The orange part of each bar is <strong>{{ number_format($d['awaiting_enrollment']) }}</strong>
                student{{ $d['awaiting_enrollment'] == 1 ? '' : 's' }} a study centre has entered who
                {{ $d['awaiting_enrollment'] == 1 ? 'has' : 'have' }} not been given an enrollment number yet.
                {{ $d['awaiting_enrollment'] == 1 ? 'It is' : 'They are' }} on the chart but not in the figures above.
                Give the enrollment numbers and they move across.
            </div>
        @endif</div></div>
    <div class="col-lg-4"><div class="an-card"><h2>Admission channel</h2><div class="an-chart"><canvas id="an-ch"></canvas></div></div></div>
    <div class="col-lg-6"><div class="an-card"><h2>Top courses{{ $k['admitted_in_period'] ? ' (period)' : '' }}</h2><div class="an-chart" style="height:340px"><canvas id="an-course"></canvas></div></div></div>
    @unless($centre)
        <div class="col-lg-6"><div class="an-card"><h2>Top study centres{{ $k['admitted_in_period'] ? ' (period)' : '' }}</h2><div class="an-chart" style="height:340px"><canvas id="an-centre"></canvas></div></div></div>
        <div class="col-lg-6"><div class="an-card"><h2>Centre wallet: top-ups and use (₹)</h2><div class="an-scroll"><div class="an-chart"><canvas id="an-wallet"></canvas></div></div></div></div>
        <div class="col-lg-6"><div class="an-card"><h2>Website visitors · last 30 days</h2><div class="an-chart"><canvas id="an-vis"></canvas></div></div></div>
        <div class="col-lg-6"><div class="an-card"><h2>Fees collected (ERP, ₹)</h2><div class="an-scroll"><div class="an-chart"><canvas id="an-fees"></canvas></div></div></div></div>
        <div class="col-lg-6"><div class="an-card"><h2>Documents issued</h2><div class="an-scroll"><div class="an-chart"><canvas id="an-docs"></canvas></div></div>
            <p class="small text-muted mb-0 mt-2">ID cards and other files from the document service, plus every marksheet the office approved ({{ number_format($x['marksheets_approved'] ?? 0) }} so far).</p></div></div>
    @endunless
</div>

<script src="/lib/chart/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    var D = @json($d);
    var brand = '{{ brand('primary', '#7A0202') }}', accent = '{{ brand('accent', '#FBD13A') }}';
    var palette = [brand, '#F39A2B', '#2E7D32', '#1565C0', '#6A1B9A', '#00838F', '#AD1457', '#5D4037', '#546E7A', '#9E9D24', '#BDBDBD'];
    Chart.defaults.font.family = 'Montserrat, system-ui, sans-serif';
    Chart.defaults.plugins.legend.labels.boxWidth = 12;
    var made = [];
    function make(id, cfg) {
        var el = document.getElementById(id);
        if (!el) return;
        cfg.options = Object.assign({ responsive: true, maintainAspectRatio: false }, cfg.options || {});
        made.push(new Chart(el, cfg));
        // Remember the last point with a value, so the card can open on it.
        var box = el.closest('.an-scroll');
        if (box) {
            var last = -1;
            (cfg.data.datasets || []).forEach(function (ds) {
                (ds.data || []).forEach(function (v, i) { if (Number(v) > 0 && i > last) last = i; });
            });
            box.setAttribute('data-last-used', last);
        }
    }
    // One bar per month gets unreadable past ~2 years, so give each month a
    // fixed slice of width and let the card scroll.
    if (D.labels.length > 24) {
        document.querySelectorAll('.an-scroll .an-chart').forEach(function (w) {
            w.style.width = (D.labels.length * 26) + 'px';
        });
        // Open where the data actually ends, not where the calendar does. Scrolling
        // flat to the right edge showed only the trailing empty months and made a
        // full chart look empty.
        setTimeout(function () {
            document.querySelectorAll('.an-scroll').forEach(function (b) {
                var last = parseInt(b.getAttribute('data-last-used') || '-1', 10);
                if (last < 0) { b.scrollLeft = b.scrollWidth; return; }
                var per = b.scrollWidth / D.labels.length;
                b.scrollLeft = Math.max(0, (last + 1) * per - b.clientWidth);
            });
        }, 0);
    }
    var money = { ticks: { precision: 0, callback: function (v) { return '₹' + Number(v).toLocaleString('en-IN'); } } };
    // Two bars a month, stacked: students who have an enrollment number, and
    // students a centre has entered who are still waiting for one. The second
    // bar exists because leaving those students out made whole months read zero.
    var admWaiting = D.admissions_waiting || [];
    var hasWaiting = admWaiting.some(function (v) { return Number(v) > 0; });
    var admSets = [{ label: 'Admissions', data: D.admissions, backgroundColor: brand, borderRadius: 4 }];
    if (hasWaiting) {
        admSets.push({ label: 'Entered, awaiting enrollment number', data: admWaiting, backgroundColor: '#F39A2B', borderRadius: 4 });
    }
    make('an-adm', { type: 'bar', data: { labels: D.labels, datasets: admSets },
        options: { plugins: { legend: { display: hasWaiting, position: 'bottom' } },
            scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } } } });
    make('an-ch', { type: 'doughnut', data: { labels: Object.keys(D.by_channel), datasets: [{ data: Object.values(D.by_channel), backgroundColor: palette }] },
        options: { plugins: { legend: { position: 'bottom' } }, cutout: '62%' } });
    function hbar(id, obj) {
        make(id, { type: 'bar', data: { labels: Object.keys(obj), datasets: [{ data: Object.values(obj), backgroundColor: Object.keys(obj).map(function (k) { return k === 'Others' ? '#BDBDBD' : brand; }), borderRadius: 4 }] },
            options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { ticks: { callback: function (v) { var l = this.getLabelForValue(v); return l.length > 26 ? l.slice(0, 25) + '…' : l; } } } } } });
    }
    hbar('an-course', D.by_course);
    hbar('an-centre', D.by_centre || {});
    if (D.wallet_credit) {
        make('an-wallet', { type: 'bar', data: { labels: D.labels, datasets: [
            { label: 'Top-ups', data: D.wallet_credit, backgroundColor: '#2E7D32', borderRadius: 4 },
            { label: 'Used', data: D.wallet_debit, backgroundColor: '#F39A2B', borderRadius: 4 }] }, options: { scales: { y: Object.assign({ beginAtZero: true }, money) } } });
        make('an-vis', { type: 'line', data: { labels: Object.keys(D.visitors_30d), datasets: [{ label: 'Visitors', data: Object.values(D.visitors_30d), borderColor: brand, backgroundColor: 'rgba(122,2,2,.12)', fill: true, cubicInterpolationMode: 'monotone', pointRadius: 2 }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
        make('an-fees', { type: 'line', data: { labels: D.labels, datasets: [{ label: 'Collected', data: D.fees_collected, borderColor: '#2E7D32', backgroundColor: 'rgba(46,125,50,.12)', fill: true, cubicInterpolationMode: 'monotone' }] },
            options: { plugins: { legend: { display: false } }, scales: { y: Object.assign({ beginAtZero: true }, money) } } });
        make('an-docs', { type: 'bar', data: { labels: D.labels, datasets: [{ label: 'Documents', data: D.documents, backgroundColor: accent, borderColor: brand, borderWidth: 1, borderRadius: 4 }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
    }
})();
</script>
</x-panel-page>
