<x-panel-page :title="'Evaluate — ' . $exam->title" :back="route('exam-eval')" back-label="All exams">
    <div class="pp-card">
        @if($scripts->isEmpty())
            <p class="text-muted mb-0">No submitted script in this exam has written questions. MCQ answers are marked by the server automatically.</p>
        @else
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Script</th><th class="text-end">Written answers</th><th class="text-end">Not marked</th><th class="text-end">Draft</th><th class="text-end">Submitted</th><th class="text-end">Returned</th><th class="text-end">Approved</th><th></th></tr></thead>
                <tbody>
                @foreach($scripts as $s)
                    @php($notMarked = $s->written - $s->draft - $s->submitted - $s->approved - $s->returned)
                    <tr>
                        <td><strong>Script S-{{ $s->id }}</strong></td>
                        <td class="text-end">{{ $s->written }}</td>
                        <td class="text-end">{!! $notMarked ? '<span class="badge text-bg-warning">' . $notMarked . '</span>' : '0' !!}</td>
                        <td class="text-end">{{ $s->draft }}</td>
                        <td class="text-end">{!! $s->submitted ? '<span class="badge text-bg-info">' . $s->submitted . '</span>' : '0' !!}</td>
                        <td class="text-end">{!! $s->returned ? '<span class="badge text-bg-danger">' . $s->returned . '</span>' : '0' !!}</td>
                        <td class="text-end">{{ $s->approved }}</td>
                        <td class="text-end"><a href="{{ route('exam-eval-script', [$exam->id, $s->id]) }}" class="btn btn-sm btn-brand">{{ $s->approved === $s->written ? 'View' : 'Mark' }}</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</x-panel-page>
