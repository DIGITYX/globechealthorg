{{-- Admin dashboard home: items waiting for a decision + last 12 months of activity. --}}
@php($overview = \App\Support\AdminOverview::data())
<div class="admin-overview container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-baseline mb-3 gap-2">
        <h2 class="main-font fw-bold fze-3 mb-0">Overview</h2>
        <small class="text-muted">Updated {{ $overview['generated_at'] }} (refreshes every 5 minutes)</small>
    </div>

@if($planTenant = brand_tenant())@include('platform.plan-notice', ['tenant' => $planTenant])@endif    <h3 class="main-font fw-bold fze-1 mb-2">Waiting for your action</h3>
    <div class="row g-3 mb-4" style="--bs-gutter-x: 1rem;">
        @foreach($overview['pending'] as $item)
        <div class="col-6 col-md-4 col-xl-3">
            <div class="admin-overview-card {{ $item['count'] ? 'has-items' : '' }}">
                <div class="admin-overview-count">{{ number_format($item['count']) }}</div>
                <div class="admin-overview-label">{{ $item['label'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    <h3 class="main-font fw-bold fze-1 mb-2">Last 12 months</h3>
    <div class="row g-3" style="--bs-gutter-x: 1rem;">
        <div class="col-lg-8">
            <div class="admin-overview-chart">
                <canvas id="overview-activity" height="220" role="img" aria-label="Applications and enquiries per month for the last 12 months"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-overview-chart">
                <canvas id="overview-visitors" height="220" role="img" aria-label="Unique website visitors per month for the last 12 months"></canvas>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-overview-card {
        height: 100%;
        padding: 14px 16px;
        border: 1px solid #f0d9d6;
        border-radius: 10px;
        background: #fff;
    }
    .admin-overview-card.has-items { border-color: {{ brand('primary', '#7a0202') }}; background: #fff7f6; }
    .admin-overview-count { font-size: 28px; font-weight: 700; line-height: 1.1; color: {{ brand('primary', '#7a0202') }}; }
    .admin-overview-card:not(.has-items) .admin-overview-count { color: #9a9a9a; }
    .admin-overview-label { margin-top: 4px; font-size: 14px; color: #444; }
    .admin-overview-chart { height: 100%; padding: 12px; border: 1px solid #eee; border-radius: 10px; background: #fff; }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    if (!window.Chart) return;
    var labels = @json($overview['labels']);
    var series = @json($overview['series']);
    var common = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    };
    document.getElementById('overview-activity').parentElement.style.height = '300px';
    document.getElementById('overview-visitors').parentElement.style.height = '300px';
    new Chart(document.getElementById('overview-activity'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                { label: 'Applications', data: series['Applications'], backgroundColor: '{{ brand('primary', '#7a0202') }}' },
                { label: 'Enquiries', data: series['Enquiries'], backgroundColor: '#e0a100' }
            ]
        },
        options: common
    });
    new Chart(document.getElementById('overview-visitors'), {
        type: 'line',
        data: { labels: labels, datasets: [{ label: 'Visitors', data: series['Visitors'], borderColor: '#1b6f1b', backgroundColor: 'rgba(27,111,27,.12)', fill: true, tension: .3 }] },
        options: common
    });
})();
</script>
