{{-- Opens panel pages (<x-panel-page>) INSIDE a dashboard instead of as separate pages.
     - A menu link with data-embed opens its page in the #v-pills-embed-view tab.
     - Any element with class "oe-host" and data-oe-src loads that page when the dashboard opens.
     - Links and forms inside a loaded page stay inside it.
     Requests carry X-Embed: 1, so the server sends only the page body (see components/panel-page).
     The admin dashboard has the same loader in admin-js (window.oeLoad). --}}
@once
<script>
(function ($) {
    if (!$) return;
    function load(url, options, host) {
        var $h = $(host), el = $h.get(0);
        if (!el) return Promise.resolve();
        // Only the newest request may fill this host: a slow earlier page must not replace the one clicked later.
        if (el._oeAbort) el._oeAbort.abort();
        var ctrl = window.AbortController ? new AbortController() : null, seq = (el._oeSeq || 0) + 1;
        el._oeSeq = seq; el._oeAbort = ctrl;
        var cacheKey = el._oeCacheKey || null; el._oeCacheKey = null;   // set only by a menu click
        var stale = function () { return el._oeSeq !== seq; };
        options = options || {};
        var quiet = !!options.quiet; delete options.quiet;   // refreshing a page already shown from memory
        if (!quiet) $h.attr('aria-busy', 'true').css('opacity', .55);
        options.headers = Object.assign({ 'X-Embed': '1', 'Accept': 'text/html' }, options.headers || {});
        options.credentials = 'same-origin';
        if (ctrl) options.signal = ctrl.signal;
        var current = $h.find('.oe-embed').first().data('oe-url');
        if (current) options.referrer = current;   // Laravel's back() returns to the page on screen
        return fetch(url, options).then(function (r) {
            var type = r.headers.get('Content-Type') || '';
            if (r.ok && type && !/html|json|text\/plain/i.test(type)) return { r: r, file: true, text: '' };   // a PDF or download
            return r.text().then(function (t) { return { r: r, text: t }; });
        }).then(function (res) {
            if (stale()) return;
            if (res.file) { window.location.href = res.r.url; return; }
            if (/<html[\s>]/i.test(res.text)) {          // a whole page (e.g. the login page, an exam): open it normally
                if (res.r.redirected) { window.location.href = res.r.url; return; }
                if (el.id === 'inst-embed-main' && (options.method || 'GET').toUpperCase() === 'GET') { window.location.href = url; return; }
                $h.html('<div class="alert alert-warning fze">This page opens on its own. <a href="' + $('<div>').text(url).html() + '">Open it</a>.</div>');
                return;
            }
            if (!res.r.ok) {
                var msg = 'Something went wrong (' + res.r.status + ').';
                try { var j = JSON.parse(res.text); if (j.message) msg = j.message; } catch (e) {}
                $h.prepend('<div class="alert alert-danger alert-dismissible fade show fze">' + $('<div>').text(msg).html() + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                return;
            }
            if (cacheKey) recent[cacheKey] = res.text;
            if (quiet && (el._oeTouched || $h.data('oe-shown') === res.text)) return;   // never wipe what the user has started typing
            $h.data('oe-shown', res.text);
            $h.html(res.text);   // jQuery runs the page's scripts
        }).catch(function () {
            if (stale() || quiet) return;
            $h.prepend('<div class="alert alert-danger fze">Could not reach the server. Check the connection and try again.</div>');
        }).finally(function () { if (!stale()) $h.attr('aria-busy', 'false').css('opacity', 1); });
    }
    window.panelEmbed = load;

    // Menu pages seen in this visit: shown at once on the next click, then refreshed from the server.
    var recent = {}, pending = {};

    // Fetch a menu page ahead of the click (pages that only read). A slow or lossy connection then
    // costs nothing at click time: the page is already here and is refreshed in the background.
    function prefetch(url) {
        if (!url || recent[url] || pending[url] || !window.fetch) return Promise.resolve();
        pending[url] = true;
        return fetch(url, { headers: { 'X-Embed': '1', 'Accept': 'text/html' }, credentials: 'same-origin' }).then(function (r) {
            return r.ok && !r.redirected && /html/i.test(r.headers.get('Content-Type') || '') ? r.text() : null;
        }).then(function (t) {
            if (t && !/<html[\s>]/i.test(t) && !recent[url]) recent[url] = t;
        }).catch(function () {}).finally(function () { delete pending[url]; });
    }
    $(document).on('mouseenter focus touchstart', 'a[data-embed]', function () { prefetch(this.href); });
    $(window).on('load', function () {
        var urls = [];
        $('a[data-embed]').each(function () { if (urls.indexOf(this.href) < 0) urls.push(this.href); });
        urls = urls.slice(0, 12);
        var next = function () { if (urls.length) prefetch(urls.shift()).then(function () { setTimeout(next, 150); }); };
        setTimeout(next, 1200);   // after the dashboard itself has settled, one page at a time
    });
    function openMenuPage(url, main) {
        main._oeCacheKey = url;
        main._oeTouched = false;
        if (recent[url]) {
            $(main).data('oe-shown', recent[url]).html(recent[url]);
            load(url, { quiet: true }, main);
        } else {
            load(url, null, main);
        }
    }
    $(document).on('input focusin', '#inst-embed-main', function () { this._oeTouched = true; });

    // Menu links → the embed tab.
    $(document).on('click', 'a[data-embed]', function (e) {
        var tabBtn = document.getElementById('v-pills-embed-tab'), main = document.getElementById('inst-embed-main');
        if (!tabBtn || !main || !window.bootstrap) return;
        e.preventDefault();
        // Not Bootstrap's "active": Bootstrap closes the first .active link in the menu when another
        // tab opens, and these links have no pane of their own, so the embed pane would stay open.
        $('a[data-embed]').removeClass('embed-active').removeAttr('aria-current');
        bootstrap.Tab.getOrCreateInstance(tabBtn).show();
        var href = this.href;   // a dashboard card opens the same page as its menu item: light that item up
        $('a[data-embed]').filter(function () { return this.href === href; }).addClass('embed-active').attr('aria-current', 'page');
        openMenuPage(href, main);
        if (window.innerWidth < 768) document.getElementById('v-pills-embed-view').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    $(document).on('show.bs.tab', '[data-bs-toggle="pill"]', function () {
        if (this.id !== 'v-pills-embed-tab') $('a[data-embed]').removeClass('embed-active').removeAttr('aria-current');
    });

    // Inside a loaded page.
    $(document).on('click', '.oe-host a[href]', function (e) {
        var href = this.getAttribute('href');
        if (!href || href.charAt(0) === '#' || this.target === '_blank' || this.hasAttribute('download') || this.hasAttribute('data-bs-toggle') || this.hasAttribute('data-no-embed') || this.hasAttribute('data-embed')
            || this.origin !== window.location.origin || /\/export|\.csv|\.pdf|[?&]export=/i.test(href)) return;
        e.preventDefault();
        load(this.href, null, $(this).closest('.oe-host'));
    });
    $(document).on('submit', '.oe-host form', function (e) {
        if (e.isDefaultPrevented() || this.target === '_blank' || this.hasAttribute('data-no-embed')) return;   // e.g. confirm() answered "Cancel"; data-no-embed: a normal full-page submit (exam start)
        e.preventDefault();
        var form = this, submitter = e.originalEvent && e.originalEvent.submitter;
        var data = submitter ? new FormData(form, submitter) : new FormData(form);
        var host = $(form).closest('.oe-host');
        if ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET') {
            load(form.action.split('?')[0] + '?' + new URLSearchParams(data).toString(), null, host);
        } else {
            load(form.action, { method: 'POST', body: data }, host);
        }
    });

    // dashboard#open=/path (Ctrl+K search): open that page in the embed tab.
    function openFromHash() {
        var m = /^#open=(.+)$/.exec(window.location.hash || ''), tabBtn = document.getElementById('v-pills-embed-tab'), main = document.getElementById('inst-embed-main');
        if (!m || !tabBtn || !main || !window.bootstrap) return;
        var path = decodeURIComponent(m[1]);
        if (path.charAt(0) !== '/' || path.charAt(1) === '/') return;
        bootstrap.Tab.getOrCreateInstance(tabBtn).show();
        load(path, null, main);
        history.replaceState(null, '', window.location.pathname + window.location.search);
    }
    $(window).on('hashchange', openFromHash);

    // Blocks that load by themselves (e.g. Analytics on the Dashboard).
    $(window).on('load', function () {
        $('.oe-host[data-oe-src]').each(function () { load(this.getAttribute('data-oe-src'), null, this); });
        openFromHash();
    });
})(window.jQuery);
</script>
@endonce
