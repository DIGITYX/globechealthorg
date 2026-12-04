{{-- Call outcome form. Needs $lead, $outcomes, $from ('queue'|'lead'). --}}
<form method="POST" action="{{ route('erp-call-log', $lead->id) }}" class="call-form">
    @csrf
    <input type="hidden" name="from" value="{{ $from }}">
    <div class="small fw-semibold mb-1">What happened on the call?</div>
    <div class="call-outcomes mb-2">
        @foreach($outcomes as $k => [$label, $connected, $stage, $hours, $needFu])
            <input type="radio" class="btn-check" name="outcome" id="oc-{{ $from }}-{{ $k }}" value="{{ $k }}" data-need="{{ $needFu ? 1 : 0 }}" data-hours="{{ $hours }}" @checked(old('outcome') === $k) required>
            <label class="btn btn-sm {{ $connected ? 'btn-outline-success' : 'btn-outline-secondary' }} {{ $stage === 'lost' ? 'btn-outline-danger' : '' }}" for="oc-{{ $from }}-{{ $k }}">{{ $label }}</label>
        @endforeach
    </div>
    @error('outcome')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
    <div class="row g-2">
        <div class="col-md-8"><label class="form-label small mb-0" for="cn-{{ $from }}">Note</label><input class="form-control form-control-sm" id="cn-{{ $from }}" name="note" maxlength="1000" value="{{ old('note') }}" placeholder="What they said (fees, timing, documents…)">
            @error('note')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label small mb-0" for="cm-{{ $from }}">Talk time (min)</label><input type="number" min="0" max="600" class="form-control form-control-sm" id="cm-{{ $from }}" name="minutes" value="{{ old('minutes') }}"></div>
        <div class="col-12"><label class="form-label small mb-0" for="cf-{{ $from }}">Call again on <span class="text-muted fw-normal call-auto-hint">(empty = set automatically)</span></label>
            <div class="d-flex flex-wrap gap-1 align-items-center">
                <input type="datetime-local" class="form-control form-control-sm" style="max-width:220px" id="cf-{{ $from }}" name="followup_local" value="{{ old('followup_local') }}">
                <button type="button" class="btn btn-sm btn-light border call-fu" data-add="h:2">In 2 hours</button>
                <button type="button" class="btn btn-sm btn-light border call-fu" data-add="d:1">Tomorrow 11 AM</button>
                <button type="button" class="btn btn-sm btn-light border call-fu" data-add="d:3">In 3 days</button>
                <button type="button" class="btn btn-sm btn-light border call-fu" data-add="d:7">Next week</button>
            </div>
            @error('followup_local')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="col-12"><button class="btn btn-brand" type="submit"><i class="bi bi-check2-circle me-1"></i>Save call{{ $from === 'queue' ? ' & next' : '' }}</button></div>
    </div>
</form>
@once
<style>.call-outcomes { display: flex; flex-wrap: wrap; gap: 6px; }</style>
<script>
(function () {
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function local(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes()); }
    document.addEventListener('click', function (e) {
        var b = e.target.closest('.call-fu'); if (!b) return;
        var f = b.closest('form').querySelector('input[name=followup_local]'), p = b.dataset.add.split(':'), d = new Date();
        if (p[0] === 'h') { d.setMinutes(d.getMinutes() + 60 * p[1]); } else { d.setDate(d.getDate() + (+p[1])); d.setHours(11, 0, 0, 0); }
        f.value = local(d);
    });
    document.addEventListener('change', function (e) {
        if (e.target.name !== 'outcome') return;
        var form = e.target.closest('form'), hint = form.querySelector('.call-auto-hint'), need = e.target.dataset.need === '1', h = e.target.dataset.hours;
        form.querySelector('input[name=followup_local]').required = need;
        hint.textContent = need ? '(required)' : (h ? '(empty = in about ' + (h >= 24 ? (h / 24) + ' day(s)' : h + ' hour(s)') + ', office hours)' : '(not needed)');
    });
})();
</script>
@endonce
