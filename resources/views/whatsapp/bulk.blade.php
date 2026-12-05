<x-panel-page title="WhatsApp — send to a class" :back="$actor['type'] === 'admin' ? route('admindashboard') : route('center-dashboard')" :back-label="$actor['type'] === 'admin' ? 'Admin panel' : 'Dashboard'">
    <div class="pp-card mb-3">
        <p class="small text-muted mb-2">Free: each <strong>Send</strong> opens WhatsApp (your phone or WhatsApp Web) with the message already written for that student — you press Send there. Ticks show who was sent this message in the last 7 days.</p>
        <form method="GET" action="{{ route('wa-bulk') }}" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small mb-0" for="wt">Message</label><select class="form-select form-select-sm" id="wt" name="template" required><option value="">Choose…</option>@foreach($templates as $t)<option value="{{ $t->id }}" @selected(($f['template'] ?? '') == $t->id)>{{ $t->title }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label small mb-0" for="wc">Course</label><select class="form-select form-select-sm" id="wc" name="course" required><option value="">Choose…</option>@foreach($courses as $c)<option @selected(($f['course'] ?? '') === $c)>{{ $c }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small mb-0" for="ws">Session (optional)</label><input class="form-control form-control-sm" id="ws" name="session" value="{{ $f['session'] ?? '' }}" maxlength="100" placeholder="e.g. 2025-26"></div>
            @if($actor['centre'] === null)
                <div class="col-md-3"><label class="form-label small mb-0" for="wce">Centre (optional)</label><select class="form-select form-select-sm" id="wce" name="centre"><option value="">All centres</option>@foreach($centres as $c)<option @selected(($f['centre'] ?? '') === $c)>{{ $c }}</option>@endforeach</select></div>
            @endif
            <div class="col-auto"><button class="btn btn-sm btn-brand" type="submit">Show list</button></div>
        </form>
        @if($actor['type'] === 'admin')<div class="small mt-2"><a href="{{ route('wa-templates') }}"><i class="bi bi-pencil-square me-1"></i>Edit the messages</a></div>@endif
    </div>
    @if($tpl && !empty($f['course']))
        @php($withNo = $students->whereNotNull('number')->count())
        <div class="pp-card mb-3">
            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                <h2 class="me-auto mb-0">{{ $students->count() }} student(s)</h2>
                <span class="badge text-bg-light border">{{ $withNo }} with a mobile number</span>
                <span class="badge text-bg-success" id="wa-done">{{ $sent->count() }} sent</span>
                <button type="button" class="btn btn-sm btn-success" id="wa-next" @disabled($withNo === 0)><i class="bi bi-skip-forward me-1"></i>Send to next not sent</button>
            </div>
            @if($preview)<details class="small mb-2"><summary>See the message (for the first student)</summary><div class="border rounded p-2 mt-1 bg-light" style="white-space:pre-line">{{ $preview }}</div></details>@endif
            @if($students->count() >= 1000)<div class="alert alert-warning py-1 small">Only the first 1000 are shown. Choose a session or centre to make the list smaller.</div>@endif
            <div class="table-responsive"><table class="table table-sm align-middle mb-0">
                <thead><tr><th>Student</th><th>Centre</th><th>Mobile</th><th></th></tr></thead>
                <tbody>
                @forelse($students as $s)
                    @php($k = $s['source'] . '|' . $s['enrollment_no'])
                    <tr data-row="{{ $s['number'] ? 'ok' : 'none' }}" class="{{ isset($sent[$k]) ? 'wa-sent' : '' }}">
                        <td>{{ $s['name'] }}<div class="small text-muted">{{ $s['enrollment_no'] }}</div></td>
                        <td class="small">{{ $s['institute'] }}</td>
                        <td class="small">{{ $s['number'] ? '+' . substr($s['number'], 0, 2) . ' ' . substr($s['number'], 2, 5) . ' ' . substr($s['number'], 7) : '—' }}</td>
                        <td class="text-end text-nowrap">
                            @if(isset($sent[$k]))<span class="small text-success me-1"><i class="bi bi-check2-all"></i> {{ \Illuminate\Support\Carbon::parse($sent[$k], 'UTC')->tz('Asia/Kolkata')->format('d M h:i A') }}</span>@endif
                            @if($s['number'])
                                <form method="POST" action="{{ route('wa-send') }}" target="_blank" class="d-inline wa-row">
                                    @csrf<input type="hidden" name="kind" value="student"><input type="hidden" name="template" value="{{ $tpl->id }}">
                                    <input type="hidden" name="source" value="{{ $s['source'] }}"><input type="hidden" name="enrollment" value="{{ $s['enrollment_no'] }}">
                                    <button class="btn btn-sm {{ isset($sent[$k]) ? 'btn-outline-success' : 'btn-success' }}" type="submit"><i class="bi bi-whatsapp me-1"></i>{{ isset($sent[$k]) ? 'Again' : 'Send' }}</button>
                                </form>
                            @else
                                <span class="small text-muted">No number</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="small text-muted">No students found for this course{{ !empty($f['session']) ? ' and session' : '' }}.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
        <style>.wa-sent td { background: #eef8ee; }</style>
        <script>
        (function () {
            var done = document.getElementById('wa-done');
            document.querySelectorAll('.wa-row').forEach(function (f) {
                f.addEventListener('submit', function () {
                    var tr = f.closest('tr');
                    if (!tr.classList.contains('wa-sent')) { tr.classList.add('wa-sent'); done.textContent = (parseInt(done.textContent, 10) + 1) + ' sent'; }
                    var b = f.querySelector('button'); b.className = 'btn btn-sm btn-outline-success'; b.innerHTML = '<i class="bi bi-whatsapp me-1"></i>Again';
                });
            });
            var next = document.getElementById('wa-next');
            if (next) next.addEventListener('click', function () {
                var tr = document.querySelector('tr[data-row="ok"]:not(.wa-sent)');
                if (!tr) { alert('Everyone on this list with a number has been sent this message.'); return; }
                tr.scrollIntoView({ block: 'center' });
                tr.querySelector('.wa-row button').click();
            });
        })();
        </script>
    @endif
</x-panel-page>
