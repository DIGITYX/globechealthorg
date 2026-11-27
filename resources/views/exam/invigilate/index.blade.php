<x-panel-page title="Online Exam — Live invigilation" :back="\App\Support\ExamActor::homeUrl($actor)" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    <div class="pp-card">
        <p class="small text-muted">Exams that are live now, start within a day, or finished in the last 14 days.@if(!empty($actor['institute'])) You see students of <strong>{{ $actor['institute'] }}</strong> only.@endif</p>
        @if($exams->isEmpty())
            <p class="text-muted mb-0">No published exam in this period.</p>
        @else
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Exam</th><th>When (India time)</th><th>State</th><th class="text-end">Writing now</th><th class="text-end">Started</th><th></th></tr></thead>
                <tbody>
                @foreach($exams as $e)
                    @php
                        $s = \Illuminate\Support\Carbon::parse($e->start_at, 'UTC');
                        $en = \Illuminate\Support\Carbon::parse($e->end_at, 'UTC');
                        $state = $now->lt($s) ? ['Upcoming', 'text-bg-light'] : ($now->lte($en) ? ['Live now', 'text-bg-danger'] : ['Finished', 'text-bg-secondary']);
                    @endphp
                    <tr>
                        <td><strong>{{ $e->title }}</strong><br><small class="text-muted">{{ $e->code }} · {{ $e->course_name }}</small></td>
                        <td><small>{{ $s->copy()->tz($tz)->format('d M, h:i A') }} – {{ $en->copy()->tz($tz)->format('h:i A') }}</small></td>
                        <td><span class="badge {{ $state[1] }}">{{ $state[0] }}</span></td>
                        <td class="text-end">{{ (int) ($counts[$e->id]->live ?? 0) }}</td>
                        <td class="text-end">{{ (int) ($counts[$e->id]->total ?? 0) }}</td>
                        <td class="text-end"><a href="{{ route('invigilate-exam', $e->id) }}" class="btn btn-sm {{ $state[0] === 'Live now' ? 'btn-brand' : 'btn-outline-secondary' }}"><i class="bi bi-camera-video me-1"></i>Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    <p class="small text-muted mt-3 mb-0"><i class="bi bi-shield-check me-1"></i>Signals and photos are evidence for a person to review. Nothing here submits, fails or changes marks. Photos are kept only when there is a signal, and are deleted {{ \App\Http\Controllers\InvigilationController::RETENTION_DAYS }} days after results are released.</p>
</x-panel-page>
