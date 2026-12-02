{{-- Lightweight YouTube player: the iframe (youtube-nocookie) is created only when a card is pressed and removed on close. --}}
<div class="ytp" id="ytp" role="dialog" aria-modal="true" aria-labelledby="ytp-title" hidden>
    <div class="ytp-backdrop" data-ytp-close></div>
    <div class="ytp-box">
        <div class="ytp-head">
            <h2 class="ytp-title" id="ytp-title"></h2>
            <button type="button" class="ytp-close" data-ytp-close aria-label="Close video">&times;</button>
        </div>
        <div class="ytp-frame" id="ytp-frame"></div>
        <div class="ytp-foot">
            <a id="ytp-yt" href="{{ \App\Support\YoutubeChannel::CHANNEL_URL }}" target="_blank" rel="noopener" class="ytp-link"><i class="fa-brands fa-youtube me-1"></i>Watch on YouTube</a>
            <a href="{{ \App\Support\YoutubeChannel::CHANNEL_URL }}?sub_confirmation=1" target="_blank" rel="noopener" class="ytp-sub">Subscribe</a>
        </div>
    </div>
</div>
<style>
    .ytp[hidden] { display: none; }
    .ytp { position: fixed; inset: 0; z-index: 2000; display: grid; place-items: center; padding: 16px; }
    .ytp-backdrop { position: absolute; inset: 0; background: rgba(20, 6, 6, .82); backdrop-filter: blur(3px); }
    .ytp-box { position: relative; width: min(960px, 100%); background: #1c1010; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, .5); }
    .ytp-box.is-short { width: min(400px, 100%); }
    .ytp-head { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: {{ brand('primary', '#7a0202') }}; }
    .ytp-title { flex: 1; margin: 0; color: #fff; font: 700 14px/1.35 Montserrat, sans-serif; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ytp-close { border: 0; background: rgba(255, 255, 255, .15); color: #fff; width: 34px; height: 34px; border-radius: 50%; font-size: 22px; line-height: 1; cursor: pointer; }
    .ytp-close:hover, .ytp-close:focus-visible { background: {{ brand('accent', '#FBD13A') }}; color: {{ brand('primary', '#7a0202') }}; outline: none; }
    .ytp-frame { position: relative; aspect-ratio: 16 / 9; background: #000; }
    .ytp-box.is-short .ytp-frame { aspect-ratio: 9 / 16; max-height: 72vh; margin: 0 auto; }
    .ytp-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .ytp-foot { display: flex; flex-wrap: wrap; gap: 8px; justify-content: space-between; align-items: center; padding: 10px 14px; }
    .ytp-link { color: {{ brand('accent', '#FBD13A') }}; font: 600 13px Montserrat, sans-serif; text-decoration: none; }
    .ytp-sub { background: #e21b1b; color: #fff; font: 700 13px Montserrat, sans-serif; padding: 7px 16px; border-radius: 20px; text-decoration: none; }
    .ytp-sub:hover { background: #b81414; color: #fff; }
    body.ytp-open { overflow: hidden; }
</style>
<script>
(function () {
    var box = document.getElementById('ytp'); if (!box || box.dataset.ready) return; box.dataset.ready = '1';
    var frame = document.getElementById('ytp-frame'), title = document.getElementById('ytp-title'), link = document.getElementById('ytp-yt'), last = null;
    function open(btn) {
        var id = btn.getAttribute('data-yt'); if (!/^[A-Za-z0-9_-]{11}$/.test(id)) return;
        last = btn;
        box.querySelector('.ytp-box').classList.toggle('is-short', btn.getAttribute('data-short') === '1');
        title.textContent = btn.getAttribute('data-title') || 'Video';
        link.href = btn.getAttribute('data-url') || link.href;
        var f = document.createElement('iframe');
        f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
        f.title = title.textContent; f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share'; f.allowFullscreen = true; f.referrerPolicy = 'strict-origin-when-cross-origin';
        frame.innerHTML = ''; frame.appendChild(f);
        box.hidden = false; document.body.classList.add('ytp-open');
        box.querySelector('.ytp-close').focus();
    }
    function close() {
        if (box.hidden) return;
        frame.innerHTML = ''; box.hidden = true; document.body.classList.remove('ytp-open');
        if (last) last.focus();
    }
    document.addEventListener('click', function (e) {
        var b = e.target.closest('.js-yt-play'); if (b) { e.preventDefault(); open(b); return; }
        if (e.target.closest('[data-ytp-close]')) close();
    });
    document.addEventListener('keydown', function (e) {
        if (box.hidden) return;
        if (e.key === 'Escape') close();
        if (e.key === 'Tab') {            // keep focus inside the dialog
            var f = box.querySelectorAll('button, a[href], iframe'); var first = f[0], lastEl = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); lastEl.focus(); }
            else if (!e.shiftKey && document.activeElement === lastEl) { e.preventDefault(); first.focus(); }
        }
    });
})();
</script>
