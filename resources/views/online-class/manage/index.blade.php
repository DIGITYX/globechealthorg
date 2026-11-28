<x-panel-page title="Online Class" :back="$actor['type'] === 'staff' ? route('staff-dashboard') : route('admindashboard')" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        @if($actor['manager'])<a href="{{ route('class-create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Schedule class</a>@endif
        <a href="{{ route('class-manage', ['when' => 'upcoming']) }}" class="btn {{ $when !== 'past' ? 'btn-secondary' : 'btn-outline-secondary' }}">Today &amp; upcoming</a>
        <a href="{{ route('class-manage', ['when' => 'past']) }}" class="btn {{ $when === 'past' ? 'btn-secondary' : 'btn-outline-secondary' }}">Past</a>
        <span class="ms-auto small text-muted">{{ $actor['manager'] ? 'All classes' : 'Classes assigned to you' }}</span>
    </div>
    <div class="pp-card">
        @if($classes->isEmpty())
            <p class="text-muted mb-0">{{ $when === 'past' ? 'No past classes.' : ($actor['manager'] ? 'No class scheduled. Use "Schedule class".' : 'No class is assigned to you yet.') }}</p>
        @else
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>When (IST)</th><th>Class</th><th>Course / group</th><th>Teacher</th><th>Link</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach($classes as $c)
                    <tr>
                        <td><small><strong>{{ \Illuminate\Support\Carbon::parse($c->starts_at, 'UTC')->tz($tz)->format('D d M, h:i A') }}</strong><br>{{ $c->duration_min }} min</small></td>
                        <td><strong>{{ $c->title }}</strong>@if($c->subject)<br><small class="text-muted">{{ $c->subject }}</small>@endif</td>
                        <td><small>{{ $c->course_name }}<br><span class="text-muted">{{ $c->session ?: 'any session' }} · {{ $c->batch_month ?: 'any batch' }} · {{ $c->institute_name ?: 'all centres' }}</span></small></td>
                        <td><small>{{ $c->teacher_name ?: '—' }}</small></td>
                        <td>{!! $c->meet_url ? ($c->link_source === 'jitsi' ? '<span class="badge text-bg-success">JITSI (AUTO)</span>' : '<span class="badge text-bg-light border">GOOGLE MEET</span>') : '<span class="badge text-bg-warning">No link yet</span>' !!}</td>
                        <td><span class="badge {{ $c->status === 'cancelled' ? 'text-bg-secondary' : 'text-bg-success' }}">{{ ucfirst($c->status) }}</span></td>
                        <td class="text-end"><a href="{{ route('class-show', $c->id) }}" class="btn btn-sm btn-outline-secondary">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $classes->links('pagination::bootstrap-5') }}
        @endif
    </div>
</x-panel-page>
