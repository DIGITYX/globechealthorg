<x-panel-page title="Online Exam — Exams" :back="\App\Support\ExamActor::homeUrl($actor)" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    @php($badge = ['draft' => 'text-bg-light', 'published' => 'text-bg-success', 'cancelled' => 'text-bg-secondary', 'archived' => 'text-bg-dark'])
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('exam-exams-create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>New exam</a>
        <a href="{{ route('exam-questions') }}" class="btn btn-outline-secondary"><i class="bi bi-journal-text me-1"></i>Question bank</a>
    </div>
    <div class="pp-card">
        @if($exams->isEmpty())
            <p class="text-muted mb-0">No exams yet. Approved questions are needed first; then create an exam for a course.</p>
        @else
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Exam</th><th>Course</th><th>When (India time)</th><th class="text-end">Duration</th><th class="text-end">Allotments</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach($exams as $e)
                    <tr>
                        <td><strong>{{ $e->title }}</strong><br><small class="text-muted">{{ $e->code }}</small></td>
                        <td><small>{{ $e->course_name }}@if($e->session)<br><span class="text-muted">{{ $e->session }}</span>@endif</small></td>
                        <td><small>{{ \Illuminate\Support\Carbon::parse($e->start_at, 'UTC')->tz($tz)->format('d M Y, h:i A') }}<br><span class="text-muted">to {{ \Illuminate\Support\Carbon::parse($e->end_at, 'UTC')->tz($tz)->format('d M Y, h:i A') }}</span></small></td>
                        <td class="text-end">{{ $e->duration_min }} min</td>
                        <td class="text-end">{{ $alloc[$e->id] ?? 0 }}</td>
                        <td><span class="badge {{ $badge[$e->status] ?? 'text-bg-light' }}">{{ ucfirst($e->status) }}</span></td>
                        <td class="text-end"><a href="{{ route('exam-exams-show', $e->id) }}" class="btn btn-sm btn-outline-secondary">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</x-panel-page>
