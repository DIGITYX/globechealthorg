{{--
    Public pages: discourage copying of text and images (select, copy, cut,
    right-click, image drag, Ctrl/Cmd + C, X, U, S, A, P) and printing, and take the
    download item off every video and audio player. A page that
    must print the visitor's own receipt/acknowledgement opts in with an element
    carrying data-allow-print. Form fields and anything
    inside .allow-copy keep working normally. This is a deterrent only: screenshots,
    view-source and browser tools cannot be blocked by any website, so nothing here
    is a substitute for keeping the real thing behind a login.
--}}
@once
<style>
    body.copy-guard { -webkit-user-select: none; user-select: none; -webkit-touch-callout: none; }
    body.copy-guard :is(input, textarea, select, [contenteditable="true"], .allow-copy, .allow-copy *) { -webkit-user-select: text; user-select: text; -webkit-touch-callout: default; }
    body.copy-guard img { -webkit-user-drag: none; }
    @media print {
        body.copy-guard:not(.allow-print) > * { display: none !important; }
        body.copy-guard:not(.allow-print)::before { content: 'Printing of this page is not permitted.'; display: block; padding: 40px; font: 16px sans-serif; }
    }
</style>
<script>
(function () {
    var editable = function (el) {
        return !!(el && el.closest && el.closest('input, textarea, select, [contenteditable="true"], .allow-copy'));
    };
    var start = function () {
        document.body.classList.add('copy-guard');
        var allowPrint = !!document.querySelector('[data-allow-print]');
        if (allowPrint) document.body.classList.add('allow-print');
        document.addEventListener('contextmenu', function (e) { if (!editable(e.target)) e.preventDefault(); });
        ['copy', 'cut'].forEach(function (type) {
            document.addEventListener(type, function (e) { if (!editable(e.target) && !editable(document.activeElement)) e.preventDefault(); });
        });
        document.addEventListener('dragstart', function (e) { if (e.target && e.target.tagName === 'IMG') e.preventDefault(); });
        // Players: no download item, no picture-in-picture, no casting. A player
        // put on the page later is caught by loadstart, which fires on every one.
        var lockPlayer = function (el) {
            if (!el || (el.tagName !== 'VIDEO' && el.tagName !== 'AUDIO') || editable(el)) return;
            el.setAttribute('controlsList', 'nodownload noplaybackrate noremoteplayback');
            el.setAttribute('disableRemotePlayback', '');
            el.disablePictureInPicture = true;
            el.oncontextmenu = function () { return false; };
        };
        Array.prototype.forEach.call(document.querySelectorAll('video, audio'), lockPlayer);
        document.addEventListener('loadstart', function (e) { lockPlayer(e.target); }, true);
        document.addEventListener('keydown', function (e) {
            if (!(e.ctrlKey || e.metaKey) || editable(e.target)) return;
            var k = (e.key || '').toLowerCase();
            if (['c', 'x', 'u', 's', 'a'].indexOf(k) !== -1 || (k === 'p' && !allowPrint)) e.preventDefault();
        });
        // The keys that open the browser's own tools. A determined visitor opens
        // them from the menu anyway; this only stops the accidental and the casual.
        document.addEventListener('keydown', function (e) {
            var k = (e.key || '').toLowerCase();
            if (k === 'f12') { e.preventDefault(); return; }
            if ((e.ctrlKey || e.metaKey) && e.shiftKey && ['i', 'j', 'c'].indexOf(k) !== -1) e.preventDefault();
        });
    };
    if (document.body) start(); else document.addEventListener('DOMContentLoaded', start);
})();
</script>
@endonce
