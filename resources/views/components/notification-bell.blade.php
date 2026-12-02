{{-- The notification bell (students, staff, admin). Free: polls every minute while the page is visible. --}}
@props(['tone' => 'light'])
@if(\App\Support\Notify::viewer())
<div class="nb-wrap dropdown" data-feed="{{ route('notifications-feed') }}" data-seen="{{ route('notifications-seen') }}">
    <button type="button" class="nb-btn nb-{{ $tone }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifications">
        <i class="bi bi-bell" aria-hidden="true"></i><span class="nb-count d-none" aria-live="polite"></span>
    </button>
    <div class="dropdown-menu dropdown-menu-end nb-menu shadow">
        <div class="nb-head d-flex align-items-center"><strong class="me-auto">Notifications</strong><a href="{{ route('notifications') }}" class="small">See all</a></div>
        <div class="nb-list"><div class="nb-empty">Loading…</div></div>
    </div>
</div>
@once
<style>
    .nb-wrap { position: relative; display: inline-block; }
    .nb-btn { position: relative; border: 1px solid {{ brand('primary', '#7a0202') }}; background: #fff; color: {{ brand('primary', '#7a0202') }}; border-radius: 50%; width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; line-height: 1; }
    .nb-btn:hover, .nb-btn[aria-expanded="true"] { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; }
    .nb-btn.nb-plain { border-color: transparent; background: transparent; }
    .nb-count { position: absolute; top: -5px; right: -6px; background: #d62828; color: #fff; border-radius: 10px; font-size: 11px; font-weight: 700; min-width: 18px; height: 18px; padding: 0 5px; display: flex; align-items: center; justify-content: center; }
    .nb-menu { width: 340px; max-width: calc(100vw - 24px); padding: 0; border: 0; border-radius: 12px; overflow: hidden; }
    .nb-head { padding: 10px 14px; background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; }
    .nb-head a { color: #fff; }
    .nb-list { max-height: 380px; overflow-y: auto; }
    .nb-item { display: flex; gap: 10px; padding: 10px 14px; border-bottom: 1px solid #f1e6c8; color: #2b1a1a; text-decoration: none; font-size: 13px; }
    .nb-item:hover { background: #fff7e6; color: #2b1a1a; }
    .nb-item.nb-new { background: #fffbea; }
    .nb-item .nb-ic { flex: 0 0 30px; height: 30px; border-radius: 50%; background: {{ brand('soft', '#f9efc8') }}; color: {{ brand('primary', '#7a0202') }}; display: flex; align-items: center; justify-content: center; }
    .nb-item .nb-t { font-weight: 600; overflow-wrap: anywhere; }
    .nb-item .nb-b { color: #555; overflow-wrap: anywhere; }
    .nb-item .nb-a { color: #888; font-size: 11px; }
    .nb-empty { padding: 18px 14px; color: #777; font-size: 13px; text-align: center; }
    .navbar-nav .nb-wrap .nb-menu { position: absolute; right: 0; left: auto; top: 100%; }
    @media (max-width: 575.98px) { .nb-wrap .nb-menu { position: fixed !important; left: 12px !important; right: 12px !important; top: 64px !important; width: auto; max-width: none; transform: none !important; inset: 64px 12px auto 12px !important; z-index: 1080; } }
</style>
<script>
(function () {
    function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }
    function init(w) {
        if (w.dataset.nbReady) return; w.dataset.nbReady = '1';
        var btn = w.querySelector('.nb-btn'), badge = w.querySelector('.nb-count'), list = w.querySelector('.nb-list');
        function setCount(n) { badge.textContent = n > 99 ? '99+' : n; badge.classList.toggle('d-none', !n); btn.setAttribute('aria-label', n ? 'Notifications, ' + n + ' new' : 'Notifications'); }
        function get(url) { return fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' }).then(function (r) { return r.ok ? r.json() : null; }); }
        function poll() { if (document.hidden) return; get(w.dataset.feed + '?count=1').then(function (d) { if (d) setCount(d.unread); }).catch(function () {}); }
        function open() {
            get(w.dataset.feed).then(function (d) {
                if (!d) return;
                list.innerHTML = d.items.length ? d.items.map(function (i) {
                    return '<a class="nb-item' + (i.unread ? ' nb-new' : '') + '" href="' + esc(i.url || '#') + '"><span class="nb-ic"><i class="bi bi-' + esc(i.icon) + '"></i></span><span><span class="nb-t d-block">' + esc(i.title) + '</span>' + (i.body ? '<span class="nb-b d-block">' + esc(i.body) + '</span>' : '') + '<span class="nb-a">' + esc(i.ago) + '</span></span></a>';
                }).join('') : '<div class="nb-empty">No notifications yet.</div>';
                if (d.unread) {
                    var t = document.querySelector('meta[name=csrf-token]'), f = document.querySelector('input[name=_token]');
                    fetch(w.dataset.seen, { method: 'POST', credentials: 'same-origin', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': t ? t.content : (f ? f.value : '') } }).then(function (r) { if (r.ok) setCount(0); });
                }
            }).catch(function () { list.innerHTML = '<div class="nb-empty">Could not load notifications.</div>'; });
        }
        w.addEventListener('show.bs.dropdown', open);
        poll(); setInterval(poll, 60000);
        document.addEventListener('visibilitychange', poll);
    }
    function boot() { document.querySelectorAll('.nb-wrap').forEach(init); }
    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', boot) : boot();
})();
</script>
@endonce
@endif
