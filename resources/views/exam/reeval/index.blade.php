<x-panel-page title="Online Exam — Re-evaluation" :back="$actor['type'] === 'staff' ? route('staff-dashboard') : route('admindashboard')" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    <div class="pp-card mb-3 small">
        Students can ask within {{ \App\Http\Controllers\ExamReevalController::WINDOW_DAYS }} days of the result for written answers to be checked again.
        @if($actor['manager'])Accept and choose a <strong>second examiner</strong> (never the first one), or say why it is not accepted. The second examiner marks without seeing the first marks or the name; then a different person approves and the new marks replace the old ones.
        @else These scripts were given to you for a second check. Mark them as you would a fresh script; you do not see the first marks.@endif
    </div>
    <div class="pp-card">
        <div class="d-flex flex-wrap gap-2 mb-3">
            @foreach(['all' => 'All'] + $statuses as $k => $label)
                @php($n = $k === 'all' ? $counts->sum() : ($counts[$k] ?? 0))
                <a href="{{ route('exam-reeval', ['status' => $k]) }}" class="btn btn-sm {{ $status === $k ? 'btn-brand' : 'btn-outline-secondary' }}">{{ $label }} <span class="badge text-bg-light ms-1">{{ $n }}</span></a>
            @endforeach
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>#</th><th>Exam</th><th>Script</th><th>Answers</th><th>Total</th><th>Status</th><th>Asked</th><th></th></tr></thead>
                <tbody>
                @forelse($list as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->title }} <span class="text-muted small">{{ $r->code }}</span></td>
                        <td>{{ $r->attempt_id }}</td>
                        <td>{{ $answers[$r->id] ?? 0 }}</td>
                        <td>@if($actor['manager']){{ \App\Http\Controllers\ExamReevalController::num($r->old_score) }}@if($r->status === 'done') → {{ \App\Http\Controllers\ExamReevalController::num($r->new_score) }}@endif @else — @endif</td>
                        <td><span class="badge {{ in_array($r->status, ['requested', 'submitted'], true) ? 'text-bg-warning' : ($r->status === 'done' ? 'text-bg-success' : ($r->status === 'rejected' ? 'text-bg-secondary' : 'text-bg-info')) }}">{{ $statuses[$r->status] ?? $r->status }}</span></td>
                        <td class="small">{{ \Illuminate\Support\Carbon::parse($r->created_at)->tz('Asia/Kolkata')->format('d M Y') }}</td>
                        <td><a class="btn btn-sm btn-outline-secondary" href="{{ route('exam-reeval-show', $r->id) }}">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-muted small">Nothing here.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $list->links() }}</div>
    </div>
</x-panel-page>
