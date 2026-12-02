<x-panel-page title="Notifications" :back="$isStudent ? route('student-portal') : url()->previous()" :back-label="$isStudent ? 'Student portal' : 'Back'">
    <div class="pp-card">
        @forelse($items as $i)
            <a href="{{ $i['url'] ?: '#' }}" class="d-flex gap-3 py-3 border-bottom text-decoration-none" style="color:inherit">
                <span class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;background:{{ brand('soft', '#F9EFC8') }};color:{{ brand('primary', '#7A0202') }}"><i class="bi bi-{{ preg_replace('/[^a-z0-9-]/', '', $i['icon']) }}"></i></span>
                <span class="flex-grow-1" style="min-width:0">
                    <span class="d-block fw-semibold" style="overflow-wrap:anywhere">{{ $i['title'] }} @if($i['unread'])<span class="badge text-bg-danger ms-1">New</span>@endif</span>
                    @if($i['body'])<span class="d-block small text-muted" style="overflow-wrap:anywhere">{{ $i['body'] }}</span>@endif
                    <span class="d-block small text-muted">{{ $i['at']->tz('Asia/Kolkata')->format('d M Y, h:i A') }}</span>
                </span>
            </a>
        @empty
            <p class="text-muted mb-0">No notifications yet.</p>
        @endforelse
    </div>
</x-panel-page>
