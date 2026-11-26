{{--
    Public pages: discourage copying of text and images (select, copy, cut,
    right-click, image drag, Ctrl/Cmd + C, X, U, S, A). Form fields and anything
    inside .allow-copy keep working normally. This is a deterrent only: screenshots,
    view-source and browser tools cannot be blocked by any website.
--}}
@once
<style>
    body.copy-guard { -webkit-user-select: none; user-select: none; -webkit-touch-callout: none; }
    body.copy-guard :is(input, textarea, select, [contenteditable="true"], .allow-copy, .allow-copy *) { -webkit-user-select: text; user-select: text; -webkit-touch-callout: default; }
    body.copy-guard img { -webkit-user-drag: none; }
</style>
<script>
(function () {
    var editable = function (el) {
        return !!(el && el.closest && el.closest('input, textarea, select, [contenteditable="true"], .allow-copy'));
    };
    var start = function () {
        document.body.classList.add('copy-guard');
        document.addEventListener('contextmenu', function (e) { if (!editable(e.target)) e.preventDefault(); });
        ['copy', 'cut'].forEach(function (type) {
            document.addEventListener(type, function (e) { if (!editable(e.target) && !editable(document.activeElement)) e.preventDefault(); });
        });
        document.addEventListener('dragstart', function (e) { if (e.target && e.target.tagName === 'IMG') e.preventDefault(); });
        document.addEventListener('keydown', function (e) {
            if (!(e.ctrlKey || e.metaKey) || editable(e.target)) return;
            var k = (e.key || '').toLowerCase();
            if (['c', 'x', 'u', 's', 'a'].indexOf(k) !== -1) e.preventDefault();
        });
    };
    if (document.body) start(); else document.addEventListener('DOMContentLoaded', start);
})();
</script>
@endonce
