{{-- Global search (Ctrl+K / Cmd+K, or "/"): students, centres, certificates and panel pages.
     Shown only to a signed-in admin or study centre. --}}
@if(\App\Http\Controllers\PanelSearchController::actor())
<button type="button" id="ps-open" class="ps-fab" title="Search (Ctrl+K)" aria-label="Search students, centres and pages (Ctrl+K)">
    <i class="bi bi-search"></i><span class="ps-fab-k">Ctrl K</span>
</button>
<div id="ps-modal" class="ps-modal" role="dialog" aria-modal="true" aria-label="Search" hidden>
    <div class="ps-box">
        <div class="ps-in"><i class="bi bi-search"></i>
            <input id="ps-q" type="search" autocomplete="off" spellcheck="false" placeholder="Search a student (name, enrollment no., mobile), centre, certificate or page…">
            <kbd>Esc</kbd></div>
        <div id="ps-res" class="ps-res" role="listbox"></div>
        <div class="ps-foot"><span><kbd>↑</kbd><kbd>↓</kbd> move</span><span><kbd>Enter</kbd> open</span><span><kbd>Ctrl</kbd>+<kbd>Enter</kbd> new tab</span></div>
    </div>
</div>
<style>
    .ps-fab { position:fixed; right:18px; bottom:84px; z-index:1080; border:0; border-radius:999px; padding:.55rem .9rem; background:{{ brand('primary', '#7A0202') }}; color:{{ brand('accent', '#FBD13A') }}; box-shadow:0 6px 18px rgba(0,0,0,.2); font-weight:600; display:flex; gap:.4rem; align-items:center; }
    .ps-fab-k { font-size:.7rem; opacity:.85; border:1px solid rgba(255,255,255,.35); border-radius:6px; padding:0 .3rem; }
    @media (max-width: 576px) { .ps-fab-k { display:none; } }
    .ps-modal { position:fixed; inset:0; z-index:1090; background:rgba(20,10,10,.45); display:flex; align-items:flex-start; justify-content:center; padding:10vh 12px 12px; }
    .ps-modal[hidden] { display:none; }
    .ps-box { width:100%; max-width:680px; background:#fff; border-radius:14px; box-shadow:0 24px 60px rgba(0,0,0,.35); overflow:hidden; }
    .ps-in { display:flex; align-items:center; gap:.6rem; padding:.8rem 1rem; border-bottom:1px solid #eee; }
    .ps-in input { flex:1; border:0; outline:0; font-size:1.05rem; background:transparent; }
    .ps-res { max-height:60vh; overflow:auto; padding:.4rem 0; }
    .ps-grp { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#888; padding:.5rem 1rem .2rem; }
    .ps-item { display:flex; gap:.7rem; align-items:center; padding:.55rem 1rem; color:inherit; text-decoration:none; cursor:pointer; }
    .ps-item .t { font-weight:600; } .ps-item .d { font-size:.8rem; color:#777; }
    .ps-item.on, .ps-item:hover { background:{{ brand('soft', '#F9EFC8') }}; }
    .ps-item i { color:{{ brand('primary', '#7A0202') }}; width:1.2rem; text-align:center; }
    .ps-empty { padding:1.2rem 1rem; color:#777; }
    .ps-foot { display:flex; gap:1rem; padding:.5rem 1rem; border-top:1px solid #eee; font-size:.75rem; color:#888; }
    .ps-box kbd { background:#f3f3f3; color:#555; border:1px solid #ddd; border-bottom-width:2px; font-size:.7rem; padding:0 .3rem; }
</style>
<script>
(function () {
    var modal = document.getElementById('ps-modal'), q = document.getElementById('ps-q'), res = document.getElementById('ps-res');
    var url = @json(route('panel-search')), items = [], idx = 0, timer = null, seq = 0;
    var GROUPS = [['students', 'Students', 'bi-person'], ['centres', 'Study centres', 'bi-building'], ['certificates', 'Certificates', 'bi-patch-check'], ['pages', 'Pages', 'bi-arrow-return-right']];
    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
    function open() { modal.hidden = false; q.value = ''; run(); setTimeout(function () { q.focus(); }, 10); }
    function close() { modal.hidden = true; }
    function draw(data) {
        var html = ''; items = []; idx = 0;
        GROUPS.forEach(function (g) {
            var list = data[g[0]] || [];
            if (!list.length) return;
            html += '<div class="ps-grp">' + g[1] + '</div>';
            list.forEach(function (r) {
                var t = r.name || r.label, d = [r.enrollment_no, r.detail, r.source].filter(Boolean).join(' · ');
                html += '<a class="ps-item" role="option" data-i="' + items.length + '" href="' + esc(r.url) + '"><i class="bi ' + g[2] + '"></i><div><div class="t">' + esc(t) + '</div>' + (d ? '<div class="d">' + esc(d) + '</div>' : '') + '</div></a>';
                items.push(r.url);
            });
        });
        res.innerHTML = html || '<div class="ps-empty">' + (q.value.trim().length < 2 ? 'Type at least 2 letters.' : 'Nothing found for “' + esc(q.value) + '”.') + '</div>';
        mark();
    }
    function mark() {
        res.querySelectorAll('.ps-item').forEach(function (el, i) { el.classList.toggle('on', i === idx); if (i === idx) el.scrollIntoView({ block: 'nearest' }); });
    }
    function run() {
        var my = ++seq;
        fetch(url + '?q=' + encodeURIComponent(q.value.trim()), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : Promise.reject(r.status); })
            .then(function (d) { if (my === seq) draw(d); })
            .catch(function () { if (my === seq) res.innerHTML = '<div class="ps-empty">Search is not available right now.</div>'; });
    }
    function go(i, newTab) { if (!items[i]) return; if (newTab) window.open(items[i], '_blank'); else window.location.href = items[i]; }
    document.getElementById('ps-open').addEventListener('click', open);
    q.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(run, 180); });
    q.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown') { idx = Math.min(idx + 1, items.length - 1); mark(); e.preventDefault(); }
        else if (e.key === 'ArrowUp') { idx = Math.max(idx - 1, 0); mark(); e.preventDefault(); }
        else if (e.key === 'Enter') { go(idx, e.ctrlKey || e.metaKey); e.preventDefault(); }
        else if (e.key === 'Escape') { close(); }
    });
    modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
    document.addEventListener('keydown', function (e) {
        var typing = /^(input|textarea|select)$/i.test((e.target.tagName || '')) || e.target.isContentEditable;
        if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) { e.preventDefault(); modal.hidden ? open() : close(); }
        else if (e.key === '/' && !typing && modal.hidden) { e.preventDefault(); open(); }
    });
})();
</script>
@endif
