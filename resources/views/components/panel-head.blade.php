{{-- In the <head> of every panel page: installable app (PWA) tags, the saved light/dark theme
     (applied before the page is drawn, so it does not flash), dark-mode and phone layout rules. --}}
<link rel="manifest" href="{{ route('pwa-manifest') }}">
<meta name="theme-color" content="{{ brand('primary', '#7A0202') }}">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="{{ brand_tenant()?->short_name ?: config('organization.short', 'GAHSC') }}">
<link rel="apple-touch-icon" href="{{ route('pwa-icon', [192, 'any']) }}">
<script>
(function () {
    try {
        var t = localStorage.getItem('panel-theme') || 'light';
        var dark = t === 'dark' || (t === 'auto' && window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches);
        if (dark) document.documentElement.setAttribute('data-panel-theme', 'dark');
    } catch (e) {}
})();
</script>
<style>
    /* Dark mode: the whole panel is turned dark in one step (old pages have hundreds of fixed
       colours), photos, logos and videos are turned back so they look normal. */
    html[data-panel-theme=dark] { filter: invert(.9) hue-rotate(180deg); background: #fff; color-scheme: light; }
    html[data-panel-theme=dark] img, html[data-panel-theme=dark] video, html[data-panel-theme=dark] picture,
    html[data-panel-theme=dark] iframe, html[data-panel-theme=dark] svg image, html[data-panel-theme=dark] .no-invert,
    html[data-panel-theme=dark] [style*="background-image"] { filter: invert(1) hue-rotate(180deg); }
    html[data-panel-theme=dark] picture img { filter: none; }
    html[data-panel-theme=dark] body, html[data-panel-theme=dark] .pp-top { background: #fff !important; }
    html[data-panel-theme=dark] .modal-backdrop { opacity: .25 !important; }
    html[data-panel-theme=dark] .shadow, html[data-panel-theme=dark] .shadow-sm, html[data-panel-theme=dark] .shadow-lg { box-shadow: 0 0 0 1px rgba(0,0,0,.12) !important; }

    /* Phones */
    @media (max-width: 767.98px) {
        /* Wide tables scroll sideways instead of pushing the page wider. */
        .table:not(.table-responsive > .table):not(.table-responsive .table) { display: block; max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        /* 16px inputs: iPhones do not zoom in when a field is tapped. */
        input.form-control, select.form-select, textarea.form-control, input.form-control-sm, select.form-select-sm { font-size: 16px; }
        .modal-dialog { margin: .5rem; }
        .dropdown-item { min-height: 40px; display: flex; align-items: center; }
        img { max-width: 100%; height: auto; }
    }
    /* Installed app: keep clear of the phone's notch and home bar. */
    @media (display-mode: standalone) {
        body { padding-bottom: env(safe-area-inset-bottom); }
    }
</style>
