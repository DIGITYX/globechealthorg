{{-- Styles and script for the DIGITYX credit; printed once per page (see digityx-credit / digityx-auto). --}}
<style>
    .dgx-credit { display: inline-flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: .25rem .55rem; font-family: inherit; line-height: 1.2; }
    .dgx-credit .dgx-pre { font-size: .82rem; font-weight: 600; letter-spacing: .02em; opacity: .9; text-transform: none; }
    .dgx-credit .dgx-brand { text-decoration: none !important; display: inline-block; padding: .05rem .1rem; border-radius: .35rem; outline-offset: 3px; }
    .dgx-credit .dgx-word { display: inline-block; font-size: 1.45rem; font-weight: 900; letter-spacing: .14em; text-transform: uppercase;
        background: linear-gradient(90deg, var(--dgx-a), var(--dgx-b), var(--dgx-c), var(--dgx-a)); background-size: 300% 100%;
        -webkit-background-clip: text; background-clip: text; color: transparent; -webkit-text-fill-color: transparent;
        filter: drop-shadow(0 1px 0 rgba(0,0,0,.08)); }
    .dgx-credit .dgx-word.dgx-run { animation: dgx-flow 6s linear infinite; }
    .dgx-credit .dgx-ch { display: inline-block; -webkit-text-fill-color: transparent; background: inherit; background-size: inherit; -webkit-background-clip: text; background-clip: text; }
    .dgx-credit .dgx-ch.dgx-hop { animation: dgx-hop .55s cubic-bezier(.3,1.6,.5,1) both; }
    .dgx-credit .dgx-brand:hover .dgx-word, .dgx-credit .dgx-brand:focus-visible .dgx-word { filter: drop-shadow(0 0 6px var(--dgx-glow)); }
    .dgx-credit .dgx-tag { font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; padding: .18rem .55rem; border-radius: 999px; border: 1px solid var(--dgx-pill); color: var(--dgx-tagc); min-width: 8.5rem; text-align: center; }
    .dgx-credit .dgx-tag-text { display: inline-block; transition: opacity .35s, transform .35s; }
    .dgx-credit .dgx-tag-text.dgx-out { opacity: 0; transform: translateY(-6px); }
    .dgx-light { --dgx-a: #0057ff; --dgx-b: #7b2ff7; --dgx-c: #e6007e; --dgx-glow: rgba(123,47,247,.45); --dgx-pill: rgba(123,47,247,.35); --dgx-tagc: #5a1fc0; color: #333; }
    .dgx-dark, .dgx-auto { --dgx-a: #4fd8ff; --dgx-b: #c4a1ff; --dgx-c: #ff7ac8; --dgx-glow: rgba(196,161,255,.7); --dgx-pill: rgba(255,255,255,.35); --dgx-tagc: #ffe27a; color: #fff; }
    .dgx-autobar { background: #14081f; padding: .6rem 1rem; text-align: center; }
    @keyframes dgx-flow { to { background-position: 300% 0; } }
    @keyframes dgx-hop { 40% { transform: translateY(-.32em) scale(1.12); } 100% { transform: none; } }
    @media (max-width: 575.98px) { .dgx-credit .dgx-word { font-size: 1.25rem; } .dgx-credit .dgx-tag { min-width: 0; } }
    @media (prefers-reduced-motion: reduce) { .dgx-credit .dgx-word.dgx-run, .dgx-credit .dgx-ch.dgx-hop { animation: none; } .dgx-credit .dgx-tag-text { transition: none; } }
    @media print { .dgx-credit, .dgx-autobar { display: none !important; } }
</style>
<script>
(function () {
    var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    var lines = ['Websites', 'Mobile Apps', 'Web Software', 'Portals & ERP', 'Branding'];
    function wave(word) {
        word.querySelectorAll('.dgx-ch').forEach(function (ch, i) {
            ch.classList.remove('dgx-hop'); void ch.offsetWidth;
            ch.style.animationDelay = (i * 0.07) + 's'; ch.classList.add('dgx-hop');
        });
    }
    function setup(el) {
        if (el._dgx) return; el._dgx = true;
        var word = el.querySelector('.dgx-word'), tag = el.querySelector('.dgx-tag-text'), brand = el.querySelector('.dgx-brand');
        if (!word) return;
        word.innerHTML = word.textContent.split('').map(function (c) { return '<span class="dgx-ch">' + c + '</span>'; }).join('');
        word.setAttribute('aria-label', 'DIGITYX');
        if (still) return;
        word.classList.add('dgx-run');
        var n = 0, timer = null;
        function tick() {
            wave(word);
            if (tag) { tag.classList.add('dgx-out'); setTimeout(function () { n = (n + 1) % lines.length; tag.textContent = lines[n]; tag.classList.remove('dgx-out'); }, 350); }
        }
        function start() { if (!timer) { tick(); timer = setInterval(tick, 3200); } }
        function stop() { clearInterval(timer); timer = null; }
        brand && brand.addEventListener('mouseenter', function () { wave(word); });
        if ('IntersectionObserver' in window) {   // animate only while it is on screen
            new IntersectionObserver(function (es) { es.forEach(function (e) { e.isIntersecting ? start() : stop(); }); }).observe(el);
        } else { start(); }
    }
    function init() {
        document.querySelectorAll('[data-dgx]').forEach(setup);
        // A page that has no credit of its own (login, verify and other short pages) gets a slim bar at the bottom.
        if (!document.querySelector('[data-dgx]') && !document.querySelector('.oe-embed') && window.self === window.top) {
            var tpl = document.getElementById('dgx-auto-tpl');
            if (tpl) { document.body.appendChild(tpl.content.cloneNode(true)); document.querySelectorAll('[data-dgx]').forEach(setup); }
        }
    }
    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', init) : init();
    window.dgxSetup = function (root) { (root || document).querySelectorAll('[data-dgx]').forEach(setup); };
})();
</script>
