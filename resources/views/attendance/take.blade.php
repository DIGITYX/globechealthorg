<x-panel-page title="Take attendance">
    @include('attendance._nav')
    <style>
        .att-row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 8px 0; border-top: 1px solid #f1e6c8; }
        .att-row .who { flex: 1 1 220px; min-width: 0; }
        .att-opts { display: inline-flex; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
        .att-opts input { position: absolute; opacity: 0; pointer-events: none; }
        .att-opts label { padding: 5px 11px; font-size: 13px; font-weight: 700; cursor: pointer; border-left: 1px solid #ddd; margin: 0; background: #fff; }
        .att-opts label:first-of-type { border-left: 0; }
        .att-opts input:focus-visible + label { outline: 2px solid {{ brand('primary', '#7A0202') }}; outline-offset: -2px; }
        .att-opts input[value=P]:checked + label { background: #1d7a3a; color: #fff; }
        .att-opts input[value=L]:checked + label { background: #c99a06; color: #fff; }
        .att-opts input[value=A]:checked + label { background: #b42318; color: #fff; }
        .att-opts input[value=E]:checked + label { background: #5b6b7d; color: #fff; }
        .att-note { max-width: 220px; }
        @media (max-width: 575.98px) { .att-note { max-width: none; flex: 1 1 100%; } }
    </style>
    <div class="pp-card mb-3 small">
        <div class="d-flex flex-wrap gap-2 align-items-start">
            <div class="me-auto">
                <div class="fw-bold fs-6" style="color:{{ brand('primary', '#7A0202') }}">{{ $s->course_name }} — {{ \Illuminate\Support\Carbon::parse($s->held_on)->format('l, d M Y') }}@if($s->period) · {{ $s->period }}@endif</div>
                <div class="text-muted">{{ collect([$s->subject, $s->session ? 'Session ' . $s->session : null, $s->batch_month ? $s->batch_month . ' batch' : null, $s->institute_name ?: 'All centres'])->filter()->implode(' · ') }}</div>
                @if($s->topic)<div>Topic: {{ $s->topic }}</div>@endif
            </div>
            @if(\Illuminate\Support\Carbon::parse($s->held_on)->toDateString() === \Illuminate\Support\Carbon::today('Asia/Kolkata')->toDateString())
                <a href="{{ route('attendance-qr', $s->id) }}" class="btn btn-sm btn-brand"><i class="bi bi-qr-code me-1"></i>QR attendance</a>
            @endif
            @if($actor['type'] === 'admin' || ($actor['type'] === $s->taken_by_type && $actor['id'] === (int) $s->taken_by))
                <form method="POST" action="{{ route('attendance-delete', $s->id) }}" onsubmit="return confirm('Delete this attendance?');">@csrf<button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Delete</button></form>
            @endif
        </div>
    </div>
    <div class="pp-card">
        <form method="POST" action="{{ route('attendance-save', $s->id) }}">
            @csrf
            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                <strong class="me-auto">{{ count($roster) }} students @if($saved)<span class="badge text-bg-success ms-1">Saved</span>@endif</strong>
                <button type="button" class="btn btn-sm btn-outline-success" data-all="P">All present</button>
                <button type="button" class="btn btn-sm btn-outline-danger" data-all="A">All absent</button>
                <span class="small text-muted" id="att-count" aria-live="polite"></span>
            </div>
            @forelse($roster as $i => $r)
                @php $key = $r['source'] . '|' . $r['enrollment_no']; $cur = $marks[$key]->status ?? 'P'; @endphp
                <div class="att-row">
                    <div class="who"><strong>{{ trim($r['name']) ?: '—' }}</strong> <span class="text-muted small">{{ $r['enrollment_no'] }}</span>@if(($marks[$key]->via ?? null) === 'qr')<span class="badge text-bg-light border ms-1" title="Scanned the QR at {{ \Illuminate\Support\Carbon::parse($marks[$key]->scanned_at)->tz('Asia/Kolkata')->format('h:i A') }}"><i class="bi bi-qr-code"></i> QR</span>@endif @if(!$s->institute_name && $r['institute'])<div class="small text-muted">{{ $r['institute'] }}</div>@endif</div>
                    <div class="att-opts" role="radiogroup" aria-label="Attendance of {{ trim($r['name']) }}">
                        @foreach($statuses as $code => $label)
                            <input type="radio" name="mark[{{ $key }}]" id="m{{ $i }}{{ $code }}" value="{{ $code }}" @checked($cur === $code)><label for="m{{ $i }}{{ $code }}" title="{{ $label }}">{{ $code }}<span class="visually-hidden"> {{ $label }}</span></label>
                        @endforeach
                    </div>
                    <label class="visually-hidden" for="n{{ $i }}">Note</label>
                    <input class="form-control form-control-sm att-note" id="n{{ $i }}" name="note[{{ $key }}]" value="{{ $marks[$key]->note ?? '' }}" maxlength="190" placeholder="Note (optional)">
                </div>
            @empty
                <p class="text-muted small">No students in this group.</p>
            @endforelse
            <div class="small text-muted mt-2">P = present, L = late (counts as present), A = absent, E = excused (not counted).</div>
            @if($roster)<button class="btn btn-brand mt-3 px-4" type="submit"><i class="bi bi-check2-circle me-1"></i>Save attendance</button>@endif
        </form>
    </div>
    <script>
    (function () {
        var form = document.querySelector('form[action$="/save"]'); if (!form) return;
        function count() { var p = form.querySelectorAll('input[type=radio][value=P]:checked, input[type=radio][value=L]:checked').length, all = form.querySelectorAll('.att-row').length; document.getElementById('att-count').textContent = p + ' of ' + all + ' present'; }
        form.querySelectorAll('[data-all]').forEach(function (b) { b.addEventListener('click', function () { form.querySelectorAll('input[type=radio][value=' + b.dataset.all + ']').forEach(function (r) { r.checked = true; }); count(); }); });
        form.addEventListener('change', count); count();
        // Send all marks as one field so very large classes are never cut short.
        form.addEventListener('submit', function () {
            var data = {};
            form.querySelectorAll('.att-row').forEach(function (row) {
                var r = row.querySelector('input[type=radio]:checked'), n = row.querySelector('.att-note');
                if (!r) return;
                var key = r.name.slice(5, -1);
                data[key] = [r.value, n ? n.value : ''];
            });
            var h = document.createElement('input'); h.type = 'hidden'; h.name = 'payload'; h.value = JSON.stringify(data); form.appendChild(h);
            form.querySelectorAll('.att-row input').forEach(function (i) { i.removeAttribute('name'); });
        });
    })();
    </script>
</x-panel-page>
