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
        var $h = $(host);
        $h.attr('aria-busy', 'true').css('opacity', .55);
        options = options || {};
        options.headers = Object.assign({ 'X-Embed': '1', 'Accept': 'text/html' }, options.headers || {});
        options.credentials = 'same-origin';
        var current = $h.find('.oe-embed').first().data('oe-url');
        if (current) options.referrer = current;   // Laravel's back() returns to the page on screen
        return fetch(url, options).then(function (r) {
            return r.text().then(function (t) { return { r: r, text: t }; });
        }).then(function (res) {
            if (/<html[\s>]/i.test(res.text)) {          // a whole page (e.g. the login page): open it normally
                if (res.r.redirected) { window.location.href = res.r.url; return; }
                $h.html('<div class="alert alert-warning fze">This page opens on its own. <a href="' + $('<div>').text(url).html() + '">Open it</a>.</div>');
                return;
            }
            if (!res.r.ok) {
                var msg = 'Something went wrong (' + res.r.status + ').';
                try { var j = JSON.parse(res.text); if (j.message) msg = j.message; } catch (e) {}
                $h.prepend('<div class="alert alert-danger alert-dismissible fade show fze">' + $('<div>').text(msg).html() + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                return;
            }
            $h.html(res.text);   // jQuery runs the page's scripts
        }).catch(function () {
            $h.prepend('<div class="alert alert-danger fze">Could not reach the server. Check the connection and try again.</div>');
        }).finally(function () { $h.attr('aria-busy', 'false').css('opacity', 1); });
    }
    window.panelEmbed = load;

    // Menu links → the embed tab.
    $(document).on('click', 'a[data-embed]', function (e) {
        var tabBtn = document.getElementById('v-pills-embed-tab'), main = document.getElementById('inst-embed-main');
        if (!tabBtn || !main || !window.bootstrap) return;
        e.preventDefault();
        // Not Bootstrap's "active": Bootstrap closes the first .active link in the menu when another
        // tab opens, and these links have no pane of their own, so the embed pane would stay open.
        $('a[data-embed]').removeClass('embed-active').removeAttr('aria-current');
        bootstrap.Tab.getOrCreateInstance(tabBtn).show();
        $(this).addClass('embed-active').attr('aria-current', 'page');
        load(this.href, null, main);
    });
    $(document).on('show.bs.tab', '[data-bs-toggle="pill"]', function () {
        if (this.id !== 'v-pills-embed-tab') $('a[data-embed]').removeClass('embed-active').removeAttr('aria-current');
    });

    // Inside a loaded page.
    $(document).on('click', '.oe-host a[href]', function (e) {
        var href = this.getAttribute('href');
        if (!href || href.charAt(0) === '#' || this.target === '_blank' || this.hasAttribute('download') || this.hasAttribute('data-bs-toggle')
            || this.origin !== window.location.origin || /\/export|\.csv|\.pdf|[?&]export=/i.test(href)) return;
        e.preventDefault();
        load(this.href, null, $(this).closest('.oe-host'));
    });
    $(document).on('submit', '.oe-host form', function (e) {
        if (e.isDefaultPrevented() || this.target === '_blank') return;   // e.g. confirm() answered "Cancel"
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
