{{-- Styles and script for the DIGITYX credit; printed once per page (see digityx-credit / digityx-auto).
     Hover (or keyboard focus, or a tap on phones) opens a small "Want a website like this?" pop-up.
     The WhatsApp button shows only when DIGITYX_WHATSAPP is set in .env (services.digityx.whatsapp). --}}
@php
    $dgxHost = (string) (parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'globechealth.ac.in');
    $dgxWa = preg_replace('/\D+/', '', (string) config('services.digityx.whatsapp'));
    $dgxCfg = [
        'url' => 'https://digityxindiaa.com/?utm_source=' . urlencode($dgxHost) . '&utm_medium=credit_popup&utm_campaign=client_websites',
        'wa' => $dgxWa !== '' ? 'https://wa.me/' . $dgxWa . '?text=' . rawurlencode('Hi DIGITYX, I saw your work on ' . $dgxHost . ' and I would like a website / app.') : null,
    ];
@endphp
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
    .dgx-pop { position: fixed; z-index: 2147483000; width: min(300px, calc(100vw - 16px)); padding: 14px 16px 13px; border-radius: 14px; text-align: left;
        background: linear-gradient(#14081f, #14081f) padding-box, linear-gradient(120deg, #4fd8ff, #c4a1ff, #ff7ac8) border-box; border: 2px solid transparent;
        color: #f3eefb; font: 400 13px/1.45 system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; box-shadow: 0 14px 40px rgba(20,8,31,.45);
        opacity: 0; transform: translateY(6px) scale(.98); transition: opacity .18s, transform .18s; pointer-events: none; visibility: hidden; }
    .dgx-pop.dgx-show { opacity: 1; transform: none; pointer-events: auto; visibility: visible; }
    .dgx-pop .dgx-pop-k { font-size: 11px; font-weight: 800; letter-spacing: .16em; text-transform: uppercase;
        background: linear-gradient(90deg, #4fd8ff, #c4a1ff, #ff7ac8); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .dgx-pop .dgx-pop-h { font-size: 16px; font-weight: 800; color: #fff; margin: 2px 0 4px; }
    .dgx-pop .dgx-pop-p { margin: 0 0 10px; color: #d6cce6; }
    .dgx-pop .dgx-pop-b { display: flex; gap: 8px; flex-wrap: wrap; }
    .dgx-pop .dgx-pop-b a { flex: 1 1 auto; text-align: center; text-decoration: none !important; font-weight: 700; font-size: 13px; padding: 8px 12px; border-radius: 999px; }
    .dgx-pop .dgx-go { color: #fff !important; background: linear-gradient(90deg, #0057ff, #7b2ff7, #e6007e); }
    .dgx-pop .dgx-wa { color: #fff !important; background: #1f9d55; }
    .dgx-pop .dgx-pop-b a:hover, .dgx-pop .dgx-pop-b a:focus-visible { filter: brightness(1.12); outline: 2px solid #fff; outline-offset: 2px; }
    .dgx-pop .dgx-pop-x { position: absolute; top: 6px; right: 8px; border: 0; background: none; color: #bfb3d4; font-size: 18px; line-height: 1; padding: 4px; cursor: pointer; }
    .dgx-pop .dgx-pop-x:hover, .dgx-pop .dgx-pop-x:focus-visible { color: #fff; }
    @media (prefers-reduced-motion: reduce) { .dgx-pop { transition: none; transform: none; } }
    @media print { .dgx-credit, .dgx-autobar, .dgx-pop { display: none !important; } }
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
    // ---- "Want a website like this?" pop-up (one per page, moved into the credit it belongs to) ----
    var cfg = @json($dgxCfg), pop = null, owner = null, hideT = null, coarse = window.matchMedia && matchMedia('(hover: none)').matches;
    function makePop() {
        pop = document.createElement('div');
        pop.className = 'dgx-pop'; pop.id = 'dgx-pop'; pop.setAttribute('role', 'dialog'); pop.setAttribute('aria-label', 'About DIGITYX');
        var esc = function (t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; };
        pop.innerHTML = '<button type="button" class="dgx-pop-x" aria-label="Close">&times;</button>'
            + '<div class="dgx-pop-k">DIGITYX</div><div class="dgx-pop-h">Want a website like this?</div>'
            + '<p class="dgx-pop-p">Websites, mobile apps, student &amp; institute portals and ERP, designed and built by DIGITYX.</p>'
            + '<div class="dgx-pop-b"><a class="dgx-go" target="_blank" rel="noopener" href="' + esc(cfg.url) + '">Visit DIGITYX</a>'
            + (cfg.wa ? '<a class="dgx-wa" target="_blank" rel="noopener" href="' + esc(cfg.wa) + '">WhatsApp us</a>' : '') + '</div>';
        pop.querySelector('.dgx-pop-x').addEventListener('click', function () { hide(true); });
        pop.addEventListener('mouseenter', function () { clearTimeout(hideT); });
        pop.addEventListener('mouseleave', function () { hideSoon(); });
    }
    function place() {
        if (!owner || !pop) return;
        var r = owner.getBoundingClientRect(), w = pop.offsetWidth, h = pop.offsetHeight, vw = document.documentElement.clientWidth;
        var left = Math.max(8, Math.min(vw - w - 8, r.left + r.width / 2 - w / 2)), top = r.top - h - 10;
        if (top < 8) top = Math.min(r.bottom + 10, window.innerHeight - h - 8);
        pop.style.left = left + 'px'; pop.style.top = Math.max(8, top) + 'px';
    }
    function show(el) {
        clearTimeout(hideT);
        if (!pop) makePop();
        if (owner !== el) { owner = el; el.appendChild(pop); }   // inside the credit: Tab from DIGITYX reaches the buttons
        var b = el.querySelector('.dgx-brand'); if (b) { b.setAttribute('aria-expanded', 'true'); b.setAttribute('aria-controls', 'dgx-pop'); }
        place(); pop.classList.add('dgx-show');
    }
    function hide(returnFocus) {
        clearTimeout(hideT);
        if (!pop || !pop.classList.contains('dgx-show')) return;
        pop.classList.remove('dgx-show');
        var b = owner && owner.querySelector('.dgx-brand'); if (b) { b.setAttribute('aria-expanded', 'false'); if (returnFocus) b.focus(); }
    }
    function hideSoon() { clearTimeout(hideT); hideT = setTimeout(function () { hide(false); }, 280); }
    function wire(el) {
        if (el._dgxPop) return; el._dgxPop = true;
        var brand = el.querySelector('.dgx-brand');
        el.addEventListener('mouseenter', function () { if (!coarse) { clearTimeout(hideT); hideT = setTimeout(function () { show(el); }, 220); } });
        el.addEventListener('mouseleave', function () { if (!coarse) hideSoon(); });
        el.addEventListener('focusin', function (e) { if (e.target === brand && brand.matches(':focus-visible')) show(el); else if (pop && pop.contains(e.target)) clearTimeout(hideT); });
        el.addEventListener('focusout', function (e) { if (!el.contains(e.relatedTarget)) hideSoon(); });
        if (brand) brand.addEventListener('click', function (e) {   // phones: the first tap opens the pop-up, its button opens the site
            if (coarse && !(pop && pop.classList.contains('dgx-show') && owner === el)) { e.preventDefault(); show(el); }
        });
    }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && pop && pop.classList.contains('dgx-show')) hide(true); });
    document.addEventListener('click', function (e) { if (pop && pop.classList.contains('dgx-show') && owner && !owner.contains(e.target)) hide(false); });
    window.addEventListener('scroll', function () { if (pop && pop.classList.contains('dgx-show')) place(); }, true);
    window.addEventListener('resize', function () { if (pop && pop.classList.contains('dgx-show')) place(); });
    var baseSetup = setup;
    setup = function (el) { baseSetup(el); wire(el); };

    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', init) : init();
    window.dgxSetup = function (root) { (root || document).querySelectorAll('[data-dgx]').forEach(setup); };
})();
</script>
