{{-- Bottom of every panel page: light / dark / auto theme switch, "Install app" button, service worker. --}}
@props(['themeButton' => true])
<div id="pa-tools" class="pa-tools" aria-label="Display options">
    <button type="button" id="pa-install" class="pa-btn" hidden title="Install this panel as an app on this device"><i class="bi bi-download"></i><span>Install app</span></button>
    @if($themeButton)
    <div class="dropup">
        <button type="button" class="pa-btn pa-round" data-bs-toggle="dropdown" aria-expanded="false" title="Light / dark mode" aria-label="Light or dark mode"><i class="bi bi-circle-half" id="pa-theme-icon"></i></button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li><button type="button" class="dropdown-item" data-panel-theme-set="light"><i class="bi bi-brightness-high me-2"></i>Light</button></li>
            <li><button type="button" class="dropdown-item" data-panel-theme-set="dark"><i class="bi bi-moon-stars-fill me-2"></i>Dark</button></li>
            <li><button type="button" class="dropdown-item" data-panel-theme-set="auto"><i class="bi bi-circle-half me-2"></i>Same as this device</button></li>
        </ul>
    </div>
    @endif
</div>
<style>
    .pa-tools { position:fixed; right:18px; bottom:140px; z-index:1079; display:flex; flex-direction:column; align-items:flex-end; gap:8px; }
    .pa-btn { border:0; border-radius:999px; padding:.5rem .85rem; background:#fff; color:{{ brand('primary', '#7A0202') }}; box-shadow:0 6px 18px rgba(0,0,0,.18); font-weight:600; display:flex; gap:.4rem; align-items:center; }
    .pa-round { width:42px; height:42px; padding:0; justify-content:center; font-size:1.1rem; }
    .pa-btn[hidden] { display:none; }
    [data-panel-theme-set].active { font-weight:700; background:{{ brand('soft', '#F9EFC8') }}; color:#000; }
    @media print { .pa-tools, .ps-fab { display:none !important; } }
</style>
<script>
(function () {
    var KEY = 'panel-theme', root = document.documentElement;
    var media = window.matchMedia ? matchMedia('(prefers-color-scheme: dark)') : null;
    function saved() { try { return localStorage.getItem(KEY) || 'light'; } catch (e) { return 'light'; } }
    function apply(t) {
        var dark = t === 'dark' || (t === 'auto' && media && media.matches);
        if (dark) root.setAttribute('data-panel-theme', 'dark'); else root.removeAttribute('data-panel-theme');
        document.querySelectorAll('[data-panel-theme-set]').forEach(function (el) { el.classList.toggle('active', el.getAttribute('data-panel-theme-set') === t); });
        var icon = document.getElementById('pa-theme-icon');
        if (icon) icon.className = 'bi ' + (t === 'dark' ? 'bi-moon-stars-fill' : t === 'auto' ? 'bi-circle-half' : 'bi-brightness-high');
    }
    document.addEventListener('click', function (e) {
        var b = e.target.closest('[data-panel-theme-set]');
        if (!b) return;
        e.preventDefault();
        var t = b.getAttribute('data-panel-theme-set');
        try { localStorage.setItem(KEY, t); } catch (err) {}
        apply(t);
    });
    if (media && media.addEventListener) media.addEventListener('change', function () { if (saved() === 'auto') apply('auto'); });
    window.addEventListener('storage', function (e) { if (e.key === KEY) apply(saved()); });
    apply(saved());

    // Installable app
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () { navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function () {}); });
    }
    var deferred = null, btn = document.getElementById('pa-install');
    var standalone = (window.matchMedia && matchMedia('(display-mode: standalone)').matches) || navigator.standalone;
    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault(); deferred = e;
        if (!standalone) btn.hidden = false;
    });
    btn.addEventListener('click', function () {
        if (!deferred) return;
        deferred.prompt();
        deferred.userChoice.finally(function () { deferred = null; btn.hidden = true; });
    });
    window.addEventListener('appinstalled', function () { btn.hidden = true; });
})();
</script>
