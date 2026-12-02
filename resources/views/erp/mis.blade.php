<x-panel-page title="ERP — MIS dashboard" :back="route('erp-fees')" back-label="Fees & Accounts">
    @php
        $inr = fn ($v) => \App\Services\FeeService::inr($v);
        $m = $money; $s = $students;
        $net = $m['fy_in'] - $m['fy_out'];
    @endphp
    <style>
        .mis-k { background:#fff; border-radius:12px; box-shadow:0 6px 18px rgba({{ brand_rgb('primary', '122,2,2') }},.07); padding:14px 16px; height:100%; }
        .mis-k .l { font-size:12px; color:#6b6b6b; font-weight:600; text-transform:uppercase; letter-spacing:.03em; }
        .mis-k .v { font-size:22px; font-weight:800; color:{{ brand('primary', '#7A0202') }}; line-height:1.25; word-break:break-word; }
        .mis-k .s { font-size:12px; color:#6b6b6b; }
        .mis-h { font-size:15px; font-weight:800; color:{{ brand('primary', '#7A0202') }}; margin:22px 0 10px; }
        .mis-chart { position:relative; height:260px; }
        .mis-bar { height:8px; border-radius:4px; background:#f1e6c2; overflow:hidden; }
        .mis-bar > span { display:block; height:100%; background:{{ brand('primary', '#7A0202') }}; }
        .mis-k a { color:inherit; }
    </style>
    <div class="d-flex flex-wrap align-items-center gap-2 small text-muted mb-2">
        <span class="me-auto">Figures as of {{ $generated }} · financial year {{ $fyLabel }} (from 1 April)</span>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-mis', ['fresh' => 1]) }}"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</a>
    </div>

    <div class="mis-h"><i class="bi bi-currency-rupee me-1"></i>Money</div>
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Income this month</div><div class="v">{{ $inr($m['month_in']) }}</div><div class="s">Spent {{ $inr($m['month_out']) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Income {{ $fyLabel }}</div><div class="v">{{ $inr($m['fy_in']) }}</div><div class="s">Spent {{ $inr($m['fy_out']) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">{{ $net >= 0 ? 'Surplus' : 'Deficit' }} {{ $fyLabel }}</div><div class="v" style="color:{{ $net >= 0 ? '#1d7a3a' : '#b42318' }}">{{ $inr(abs($net)) }}</div><div class="s">Income minus spending</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Fees still to collect</div><div class="v">{{ $inr($m['outstanding']) }}</div><div class="s">Overdue {{ $inr($m['overdue']) }} · {{ $m['overdue_students'] }} {{ $m['overdue_students'] === 1 ? 'student' : 'students' }}</div></div></div>
    </div>
    <div class="row g-3 mt-0">
        <div class="col-lg-8"><div class="mis-k"><div class="l mb-2">Income and spending, last 12 months</div><div class="mis-chart"><canvas id="mis-money" role="img" aria-label="Monthly income and spending, last 12 months"></canvas></div></div></div>
        <div class="col-lg-4"><div class="mis-k"><div class="l mb-2">Biggest costs {{ $fyLabel }}</div>
            @php($maxCost = (float) ($m['top_costs']->max('total') ?: 1))
            @forelse($m['top_costs'] as $c)
                <div class="small d-flex justify-content-between mt-2"><span>{{ $c->name }}</span><strong>{{ $inr($c->total) }}</strong></div>
                <div class="mis-bar"><span style="width:{{ max(2, round(100 * $c->total / $maxCost)) }}%"></span></div>
            @empty
                <p class="small text-muted mb-0">No spending recorded yet.</p>
            @endforelse
        </div></div>
    </div>

    <div class="mis-h"><i class="bi bi-mortarboard me-1"></i>Students &amp; portal</div>
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Students on record</div><div class="v">{{ number_format($s['total']) }}</div><div class="s">{{ $s['new_month'] }} added this month</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Portal open</div><div class="v" style="color:#1d7a3a">{{ number_format($s['open']) }}</div><div class="s">{{ $s['soon'] }} close within 30 days</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Portal closed</div><div class="v" style="color:#b42318">{{ number_format($s['closed']) }}</div><div class="s">Need the yearly activation fee</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><a class="text-decoration-none" href="{{ route('erp-activations') }}"><div class="l">Activation requests waiting</div><div class="v">{{ $s['waiting'] }}</div><div class="s">Open the list <i class="bi bi-arrow-right"></i></div></a></div></div>
    </div>
    <div class="row g-3 mt-0">
        <div class="col-lg-8"><div class="mis-k"><div class="l mb-2">New students and enquiries, last 12 months</div><div class="mis-chart"><canvas id="mis-people" role="img" aria-label="New students, new enquiries and admitted enquiries per month"></canvas></div></div></div>
        <div class="col-lg-4"><div class="mis-k"><div class="l mb-2">Students by record type</div>
            @php($maxSrc = max(1, max($s['by_source'] ?: [1])))
            @foreach($s['by_source'] as $label => $n)
                <div class="small d-flex justify-content-between mt-2 gap-2"><span>{{ $label }}</span><strong>{{ number_format($n) }}</strong></div>
                <div class="mis-bar"><span style="width:{{ max(1, round(100 * $n / $maxSrc)) }}%"></span></div>
            @endforeach
        </div></div>
    </div>

    <div class="mis-h"><i class="bi bi-person-rolodex me-1"></i>Admission enquiries (CRM)</div>
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Enquiries</div><div class="v">{{ number_format($crm['total']) }}</div><div class="s">{{ $crm['new_month'] }} new this month</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Admitted this month</div><div class="v">{{ $crm['admitted_month'] }}</div><div class="s">Conversion {{ $crm['conversion'] === null ? '—' : $crm['conversion'] . '%' }} (admitted ÷ closed)</div></div></div>
        <div class="col-12 col-lg-6"><div class="mis-k"><div class="l mb-1">Pipeline</div>
            <div class="d-flex flex-wrap gap-2 small">
                @foreach($crm['stages'] as $st)<span class="badge rounded-pill text-bg-light border">{{ $st['label'] }} <strong>{{ $st['n'] }}</strong></span>@endforeach
            </div>
            <div class="s mt-2">@if($crm['followups_due'])<span class="text-danger fw-semibold">{{ $crm['followups_due'] }} follow-up{{ $crm['followups_due'] === 1 ? '' : 's' }} due now</span>@else No follow-ups due. @endif</div>
        </div></div>
    </div>

    <div class="mis-h"><i class="bi bi-people me-1"></i>Staff</div>
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Active employees</div><div class="v">{{ $hr['employees'] }}</div><div class="s">Monthly salaries {{ $inr($hr['monthly_salary']) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Attendance today</div><div class="v">{{ $hr['present_today'] }} / {{ $hr['employees'] }}</div><div class="s">{{ $hr['marked_today'] ? $hr['marked_today'] . ' marked' : 'Not marked yet' }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Salaries paid · {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $hr['payroll_month'])->format('M Y') }}</div><div class="v">{{ $inr($hr['payroll_paid']) }}</div><div class="s">{{ $hr['payroll_due'] > 0 ? 'Still to pay ' . $inr($hr['payroll_due']) : 'Nothing left to pay' }}</div></div></div>
    </div>

    <div class="mis-h"><i class="bi bi-laptop me-1"></i>Learning, exams &amp; classes</div>
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Published courses</div><div class="v">{{ $lms['courses'] }}</div><div class="s">{{ $lms['lessons'] }} lessons</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Learners, last 30 days</div><div class="v">{{ $lms['learners_30'] }}</div><div class="s">{{ $lms['completed_30'] }} lessons completed · {{ $lms['to_grade'] }} to grade</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Online exams</div><div class="v">{{ $exams['upcoming'] }}</div><div class="s">Open or coming · {{ $exams['attempts_30'] }} attempts in 30 days · {{ $exams['to_evaluate'] }} to evaluate</div></div></div>
        <div class="col-6 col-lg-3"><div class="mis-k"><div class="l">Online classes</div><div class="v">{{ $exams['classes_week'] }}</div><div class="s">Next 7 days · {{ $exams['classes_30'] }} held in last 30 days</div></div></div>
    </div>

    <script>
    (function () {
        var labels = @json($labels), d = @json($series);
        var inr = function (v) { return '₹' + Math.round(v).toLocaleString('en-IN'); };
        function draw() {
            var opts = function (money) { return { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } }, tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': ' + (money ? inr(c.parsed.y) : c.parsed.y); } } } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0, callback: function (v) { return money ? inr(v) : v; } } } } }; };
            var mk = function (id, cfg) { var el = document.getElementById(id); if (!el) return; var old = window.Chart.getChart(el); if (old) old.destroy(); new window.Chart(el, cfg); };
            mk('mis-money', { type: 'bar', data: { labels: labels, datasets: [
                { label: 'Student fees', data: d.fees, backgroundColor: '{{ brand('primary', '#7A0202') }}', stack: 'in' },
                { label: 'Portal activation', data: d.portal, backgroundColor: '#C9A227', stack: 'in' },
                { label: 'Other income', data: d.other, backgroundColor: '#E8C766', stack: 'in' },
                { label: 'Spending', data: d.expense, backgroundColor: '#9aa4b1', stack: 'out' } ] }, options: Object.assign(opts(true), { scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { callback: function (v) { return inr(v); } } } } }) });
            mk('mis-people', { type: 'line', data: { labels: labels, datasets: [
                { label: 'New students', data: d.students, borderColor: '{{ brand('primary', '#7A0202') }}', backgroundColor: '{{ brand('primary', '#7A0202') }}', tension: .3 },
                { label: 'New enquiries', data: d.leads, borderColor: '#C9A227', backgroundColor: '#C9A227', tension: .3 },
                { label: 'Enquiries admitted', data: d.admitted, borderColor: '#1d7a3a', backgroundColor: '#1d7a3a', tension: .3 } ] }, options: opts(false) });
        }
        if (window.Chart) { draw(); return; }
        var s = document.createElement('script');
        s.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js';
        s.onload = draw;
        document.head.appendChild(s);
    })();
    </script>
</x-panel-page>
