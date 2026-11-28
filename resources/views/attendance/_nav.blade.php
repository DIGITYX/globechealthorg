@php
    $home = match ($actor['type']) { 'centre' => route('center-dashboard'), 'staff' => route('staff-dashboard'), default => null };
@endphp
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('attendance') }}" class="btn btn-sm {{ request()->routeIs('attendance', 'attendance-take') ? 'btn-brand' : 'btn-outline-secondary' }}"><i class="bi bi-calendar-check me-1"></i>Take attendance</a>
    <a href="{{ route('attendance-register') }}" class="btn btn-sm {{ request()->routeIs('attendance-register') ? 'btn-brand' : 'btn-outline-secondary' }}"><i class="bi bi-table me-1"></i>Register &amp; report</a>
    @if($home)<a href="{{ $home }}" class="btn btn-sm btn-outline-secondary ms-auto"><i class="bi bi-arrow-left me-1"></i>{{ $actor['type'] === 'centre' ? 'Centre dashboard' : 'Staff portal' }}</a>@endif
</div>
