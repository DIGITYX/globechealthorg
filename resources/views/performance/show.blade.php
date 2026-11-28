<x-panel-page :title="'Performance — ' . $r['name']" :back="route('performance', array_filter(['course' => $r['profile']['course'] ?? null]))" back-label="Student performance">
    <div class="pp-card mb-3 small d-flex flex-wrap gap-3">
        <span><strong>{{ $r['enrollment_no'] }}</strong></span>
        <span>{{ $r['profile']['course'] ?? '—' }}</span>
        @if(!empty($r['profile']['session']))<span>Session {{ $r['profile']['session'] }}</span>@endif
        @if(!empty($r['profile']['batch_month']))<span>{{ $r['profile']['batch_month'] }} batch</span>@endif
        <span>{{ $r['profile']['institute'] ?? '' }}</span>
    </div>
    @include('performance._report')
</x-panel-page>
