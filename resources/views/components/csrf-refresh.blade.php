{{--
  Keeps a long-open public form submittable.

  A form left open past the session lifetime posts a stale CSRF token and the
  submit fails. This quietly fetches a fresh token every so often, and again
  when the tab is brought back after a while, and writes it into the page.

  Only for login pages and public forms. It is deliberately NOT used inside the
  admin, centre or student panels: there it would hold a privileged session open
  for as long as a tab is left sitting, which is a different decision.
--}}
<script>
(function () {
    var URL = @json(route('csrf-token'));
    var EVERY = 15 * 60 * 1000;   // well inside the session lifetime
    var STALE = 10 * 60 * 1000;   // a tab hidden this long gets a fresh token on return
    var hiddenAt = 0;

    function apply(token) {
        if (!token) return;
        var meta = document.querySelector('meta[name="csrf-token"], meta[name="Csrf-token"]');
        if (meta) meta.setAttribute('content', token);
        document.querySelectorAll('input[name="_token"]').forEach(function (input) {
            input.value = token;
        });
    }

    function refresh() {
        fetch(URL, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) { apply(d && d.token); })
            .catch(function () { /* offline or blocked: the form still works until it expires */ });
    }

    setInterval(refresh, EVERY);
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            hiddenAt = Date.now();
        } else if (hiddenAt && Date.now() - hiddenAt > STALE) {
            hiddenAt = 0;
            refresh();
        }
    });
})();
</script>
