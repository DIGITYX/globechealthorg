{{-- "AI draft" next to a reply box. Needs $kind ('doubt'|'support'), $id, $target (textarea id). Shown only when the local AI is running. --}}
@if(\App\Support\LocalAi::available())
<button type="button" class="btn btn-sm btn-outline-secondary ai-draft-btn" data-kind="{{ $kind }}" data-id="{{ $id }}" data-target="{{ $target }}" data-url="{{ route('ai-run') }}" data-token="{{ csrf_token() }}">
    <i class="bi bi-stars me-1"></i><span>AI draft</span></button>
<span class="small text-muted ai-draft-note">Check and correct it before sending.</span>
@once
<script>
(function () {
    function poll(url, done, fail) {
        fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
            if (j.status === 'done') return done(j);
            if (j.status === 'failed') return fail(j.error || 'The AI could not answer.');
            setTimeout(function () { poll(url, done, fail); }, 2000);
        }).catch(function () { fail('Network problem.'); });
    }
    document.addEventListener('click', function (e) {
        var b = e.target.closest('.ai-draft-btn'); if (!b || b.disabled) return;
        var box = document.getElementById(b.dataset.target), label = b.querySelector('span');
        if (box.value.trim() && !confirm('Replace what you wrote with an AI draft?')) return;
        b.disabled = true; label.textContent = 'Writing… (up to a minute)';
        var fd = new FormData(); fd.append('kind', b.dataset.kind); fd.append('id', b.dataset.id);
        var reset = function () { b.disabled = false; label.textContent = 'AI draft'; };
        fetch(b.dataset.url, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': b.dataset.token, 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
            .then(function (x) {
                if (!x.ok) { alert(x.j.message || 'The AI could not start.'); return reset(); }
                poll(x.j.poll, function (j) { box.value = j.text || ''; box.focus(); reset(); }, function (m) { alert(m); reset(); });
            }).catch(function () { alert('Network problem.'); reset(); });
    });
})();
</script>
@endonce
@endif
