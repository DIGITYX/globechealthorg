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

    {{-- Analytics (charts, KPIs, date filter) is part of the Dashboard: loaded here after the page opens. --}}
    <div id="overview-analytics" class="oe-host" data-oe-src="{{ route('admin-analytics') }}" aria-live="polite">
        <p class="text-muted fze py-4 text-center"><span class="spinner-border spinner-border-sm me-2"></span>Loading analytics…</p>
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

<script>
window.addEventListener('load', function () {
    var host = document.getElementById('overview-analytics');
    if (host && window.oeLoad) window.oeLoad(host.getAttribute('data-oe-src'), null, host);
});
</script>
