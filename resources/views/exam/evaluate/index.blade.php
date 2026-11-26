<x-panel-page title="Online Exam — Evaluate Written Answers" :back="$actor['type'] === 'staff' ? route('staff-dashboard') : route('admindashboard')" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    <div class="pp-card mb-3">
        <p class="small mb-0">Scripts are shown without student names. Give marks against the model answer, then <strong>submit</strong>. A different person ({{ $actor['manager'] ? 'you can approve marks given by others' : 'the admin or an Exam Controller' }}) approves each mark. Results are released from the exam page once every written answer is approved.</p>
    </div>
    <div class="pp-card">
        @if($exams->isEmpty())
            <p class="text-muted mb-0">{{ $actor['manager'] ? 'No exam has submitted scripts yet.' : 'You have not been assigned to any exam yet. The Exam Controller assigns examiners on the exam page.' }}</p>
        @else
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Exam</th><th class="text-end">Scripts</th><th class="text-end">Need marks</th><th class="text-end">Waiting approval</th><th>Results</th><th></th></tr></thead>
                <tbody>
                @foreach($exams as $e)
                    <tr>
                        <td><strong>{{ $e->title }}</strong><br><small class="text-muted">{{ $e->course_name }} · {{ $e->code }}</small></td>
                        <td class="text-end">{{ $e->scripts }}</td>
                        <td class="text-end">{!! $e->pending_scripts ? '<span class="badge text-bg-warning">' . $e->pending_scripts . '</span>' : '0' !!}</td>
                        <td class="text-end">{!! $e->awaiting_approval ? '<span class="badge text-bg-info">' . $e->awaiting_approval . '</span>' : '0' !!}</td>
                        <td><small>{{ $e->result_released_at ? 'Released' : 'Not released' }}</small></td>
                        <td class="text-end"><a href="{{ route('exam-eval-exam', $e->id) }}" class="btn btn-sm btn-brand">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</x-panel-page>
