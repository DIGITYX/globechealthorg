{{-- Responsive layer for the public site (phones, tablets, laptops). Bump ?v= after editing the file. --}}
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}?v=20270102a">
<a href="#page-content" class="skip-link">Skip to content</a>
<header class="shadow fixed-top bg-light">
    <div id="notification-area">
        <div class="row align-items-center">
            <div class="col-md-2 px-3 py-2" style="background-color: #1B6F1B; clip-path: polygon(0 0, 80% 0, 95% 100%, 0 100%);">
                <h5 class="font-500 fze text-light text-capitalize"><i class="fa-solid fa-bullhorn fa-beat-fade me-2"></i>latest notifications</h5>
            </div>
            <div class="col-md-10">
                <div class="news-ticker" role="region" aria-label="Latest notifications" tabindex="0">
                    <ul class="mb-0 news-ticker-track" id="notification-marquee-list">
                        <li class="font-500" style="color: #1B6F1B;">Loading...</li>
                    </ul>
                </div>
            </div>

<script>
// Wait for jQuery to be ready before running (navbar loads before jQuery CDN)
(function() {
    var retries = 0;
    function initMarquee() {
        if (typeof jQuery === 'undefined') {
            if (++retries < 50) { setTimeout(initMarquee, 100); return; }
            document.getElementById('notification-marquee-list').innerHTML = '<li class="font-500" style="color: #1B6F1B;">Failed to load notifications.</li>';
            return;
        }
        jQuery(document).ready(function($) {
            $.get('{{ route("fetch-landing-latest-news") }}', function(response) {
                var $list = $('#notification-marquee-list');
                if (response && response.length) {
                    var items = response.map(function(item) {
                        var today = new Date(); today.setHours(0, 0, 0, 0);
                        var dateStr = item.new_until ? item.new_until.split('T')[0] : null;
                        var newUntil = dateStr ? new Date(dateStr.replace(/-/g, '/')) : null;
                        var badge = (newUntil && newUntil >= today)
                            ? ' <span class="badge bg-danger" style="font-size:0.6rem;margin-right: 5px;">NEW</span>'
                            : '';
                        return '<li class="font-500 d-inline me-4" style="color: #1B6F1B;">' + badge + item.news_content + '</li>';
                    }).join('');
                    $list.html(items);
                    // Scroll speed stays readable however long the news list is (~60px per second).
                    $list[0].style.setProperty('--ticker-duration', Math.max(20, Math.round($list[0].scrollWidth / 60)) + 's');
                } else {
                    $list.html('<li class="font-500" style="color: #1B6F1B;">No notifications at this time.</li>');
                }
            }).fail(function() {
                $('#notification-marquee-list').html('<li class="font-500" style="color: #1B6F1B;">Failed to load notifications.</li>');
            });
        });
    }
    initMarquee();
})();
</script>
        </div>
    </div>
    <div id="functional-area">
        <div class="row py-2 px-3">
            <div class="col-md-6">
                <div class="d-flex justify-content-start align-items-center">
                    <a href="{{ route('online-application') }}" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-address-book me-2 fa-bounce"></i>online admission</a>
                    <a href="{{ route('fellowship-apply') }}" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-award me-2"></i>fellowship</a>
                    <a href="{{ route('online-class') }}" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-chalkboard-user me-2"></i>online class</a>
                    <a href="{{ route('online-exam') }}" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 no-radius"><i class="fa-solid fa-laptop-medical fa-beat me-2"></i>online exam</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end align-items-center">
                    <a href="{{ route('donate') }}" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-hand-holding-heart me-2 fa-flip"></i>donate</a>
                    <a href="{{ route('pledge') }}" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-certificate me-2 fa-shake"></i>pledge</a>
                    <a href="javascript:void(0)" class="text-capitalize fze btn shadow-none web-btn font-500 no-radius" type="button" data-bs-toggle="modal" data-bs-target="#loginPannel" aria-label="Login"><i class="fa-solid fa-circle-user fa-fade"></i></a>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-xl position-relative" style="background-color: {{ brand('accent', '#fbd13a') }}42;">
        <div class="container-fluid px-3">
            <a class="navbar-brand d-flex align-items-center me-2" href="{{ url('/') }}" aria-label="{{ config('organization.name.en') }} – Home"><img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="" class="web-logo" width="240" height="222"><x-org-name variant="header" /></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            about us
                        </a>
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'Who We Are ', 'linkAddress' => '/who-we-are'],
                            ['linkName' => 'our vision & mission', 'linkAddress' => '/our-vision-mission'],
                            ['linkName' => 'director message', 'linkAddress' => '/director-message'],
                            ['linkName' => 'why choose us?', 'linkAddress' => '/why-choose-us'],
                            ['linkName' => 'accreditations & affiliations', 'linkAddress' => '/accreditations-affiliations'],
                            ['linkName' => 'student success stories', 'linkAddress' => '/students-success-story'],
                            ['linkName' => 'our facilities', 'linkAddress' => '/our-facilites'],
                            ['linkName' => 'quality policy', 'linkAddress' => '/quality-policy'],
                            ['linkName' => 'social responsibility', 'linkAddress' => '/social-responsibility'],
                            ['linkName' => 'careers & opportunities', 'linkAddress' => '/carrier-opportunites'],
                        ]" />

                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            academics
                        </a>
                        @php
                            // Navbar Academics content pages — built from
                            // AboutUsContent::navbarPages() so each dropdown
                            // link targets its admin-editable content page
                            // (same pattern as the footer columns).
                            $navbarAcademics = [];
                            foreach (\App\Models\AboutUsContent::navbarPages() as $navbarPageKey => $navbarCfg) {
                                $navbarLink = \App\Models\AboutUsContent::map($navbarPageKey)['link'] ?? [];
                                $navbarAcademics[] = [
                                    'linkName' => $navbarLink['title'] ?? $navbarCfg['nav'],
                                    'linkAddress' => trim((string) ($navbarLink['body'] ?? '')) !== '' ? $navbarLink['body'] : 'javascript:void(0)',
                                ];
                            }
                        @endphp
                        <x-Navmenu :menuitems="array_merge(
                            $academicDepartments->map(fn($dept) => [
                                'linkName' => $dept->academic_department_name,
                                'linkAddress' => route('department-courses', $dept->academic_department_name),
                            ])->values()->all(),
                            $navbarAcademics
                        )" wide-first-column />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Student Support
                        </a>
                        @php
                            // Navbar Student Support content pages — built from
                            // AboutUsContent::supportPages() so each dropdown
                            // link targets its admin-editable content page
                            // (same pattern as the Academics dropdown above).
                            $studentSupport = [];
                            foreach (\App\Models\AboutUsContent::supportPages() as $supportPageKey => $supportCfg) {
                                $supportLink = \App\Models\AboutUsContent::map($supportPageKey)['link'] ?? [];
                                $studentSupport[] = [
                                    'linkName' => $supportLink['title'] ?? $supportCfg['nav'],
                                    'linkAddress' => trim((string) ($supportLink['body'] ?? '')) !== '' ? $supportLink['body'] : 'javascript:void(0)',
                                ];
                            }
                            $studentSupport[] = ['linkName' => 'check your result', 'linkAddress' => route('public-result')];
                            $studentSupport[] = ['linkName' => 'online exam form fill up', 'linkAddress' => route('exam-form')];
                            $studentSupport[] = ['linkName' => 'enrollment verification', 'linkAddress' => route('enrollment-verification')];
                        @endphp
                        <x-Navmenu :menuitems="$studentSupport" />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            institute zone
                        </a>
                        @php
                            // Navbar Institute Zone dropdown — built from
                            // AboutUsContent::instituteZonePages() so every
                            // link targets its admin-editable content page
                            // (same pattern as the Academics / Student Support
                            // / Media dropdowns). "affiliated institutes" is
                            // the public centre locator and keeps its original
                            // position in the list, after "affiliation
                            // process"; nothing in this dropdown is a dead
                            // placeholder any more.
                            $instituteZoneExtras = [
                                'affiliation-process' => [
                                    'linkName' => 'affiliated institutes',
                                    'linkAddress' => route('affiliated-institutes'),
                                ],
                            ];
                            $instituteZoneItems = [];
                            foreach (\App\Models\AboutUsContent::instituteZonePages() as $zonePageKey => $zonePageCfg) {
                                $zoneLink = \App\Models\AboutUsContent::map($zonePageKey)['link'] ?? [];
                                $instituteZoneItems[] = [
                                    'linkName' => $zoneLink['title'] ?? $zonePageCfg['nav'],
                                    'linkAddress' => trim((string) ($zoneLink['body'] ?? '')) !== '' ? $zoneLink['body'] : 'javascript:void(0)',
                                ];

                                $zoneSlug = preg_replace('/^institute-zone-/', '', $zonePageKey);
                                if (isset($instituteZoneExtras[$zoneSlug])) {
                                    $instituteZoneItems[] = $instituteZoneExtras[$zoneSlug];
                                }
                            }
                        @endphp
                        <x-Navmenu :menuitems="$instituteZoneItems" />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            membership
                        </a>
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'Membership', 'linkAddress' => route('membership')],
                            ['linkName' => 'Become a Member', 'linkAddress' => route('become-a-member')],
                            ['linkName' => 'Membership Benefits', 'linkAddress' => route('membership-benefits')],
                            ['linkName' => 'Member Engagement', 'linkAddress' => route('member-engagement')],
                            ['linkName' => 'Awards & Recognition', 'linkAddress' => route('awards-recognition')],
                            ['linkName' => 'Award Nomination', 'linkAddress' => route('award-nomination')],
                            ['linkName' => 'Honorary Awards', 'linkAddress' => route('honorary-awards')],
                            ['linkName' => 'Volunteer With Us', 'linkAddress' => route('become-a-volunteer')],
                            ['linkName' => 'Social & Community Engagement', 'linkAddress' => route('social-community-engagement')],
                            ['linkName' => 'Join as a Consultant', 'linkAddress' => route('consultant')],
                        ]" />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            placement
                        </a>
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'career opportunities', 'linkAddress' => url('/placement/career-opportunities')],
                            ['linkName' => 'placement process', 'linkAddress' => url('/placement/placement-process')],
                            ['linkName' => 'Capacity Development & Skill Enhancement Initiatives', 'linkAddress' => url('/placement/capacity-development-skill-enhancement')],
                            ['linkName' => 'Hiring Partners & Hospitals', 'linkAddress' => url('/placement/hiring-partners-hospitals')],
                            ['linkName' => 'Industries Institute Partnership Cell', 'linkAddress' => url('/placement/industries-institute-partnership-cell')],
                            ['linkName' => 'Placement Statistics', 'linkAddress' => url('/placement/placement-statistics')],
                            ['linkName' => 'Internship Programs', 'linkAddress' => url('/placement/internship-programs')],
                            ['linkName' => 'Entrepreneurship Development Cell', 'linkAddress' => url('/placement/entrepreneurship-development-cell')],
                            ['linkName' => 'Success Stories', 'linkAddress' => url('/placement/success-stories')],
                            ['linkName' => 'Industry Connect & Networking', 'linkAddress' => url('/placement/industry-connect-networking')],
                            ['linkName' => 'International Job Opportunities', 'linkAddress' => url('/placement/international-job-opportunities')],
                            ['linkName' => 'Employer Registration', 'linkAddress' => route('employer-registration')],
                        ]" />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            media
                        </a>
                        @php
                            // Navbar Media content pages — built from
                            // AboutUsContent::mediaPages() so each dropdown
                            // link targets its admin-editable content page
                            // (same pattern as the Academics dropdown above).
                            $mediaMenuItems = [];
                            foreach (\App\Models\AboutUsContent::mediaPages() as $mediaPageKey => $mediaCfg) {
                                $mediaLink = \App\Models\AboutUsContent::map($mediaPageKey)['link'] ?? [];
                                $mediaMenuItems[] = [
                                    // The menu label is the page's fixed nav name;
                                    // `title` is editable page content (on the
                                    // Video Gallery it is each card's caption),
                                    // so it must not drive the dropdown text.
                                    'linkName' => $mediaCfg['nav'],
                                    'linkAddress' => trim((string) ($mediaLink['body'] ?? '')) !== '' ? $mediaLink['body'] : 'javascript:void(0)',
                                ];
                            }
                        @endphp
                        <x-Navmenu :menuitems="$mediaMenuItems" />
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="{{ route('blogs-listing') }}" role="button">
                            blog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="{{ route('careers') }}" role="button">
                            career
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="{{ route('contact-us') }}" role="button">
                            contact us
                        </a>
                    </li>
                    <li class="nav-item site-language notranslate" translate="no">
                        <label for="site-language" class="visually-hidden">Language</label>
                        <i class="bi bi-translate main-font" aria-hidden="true"></i>
                        <select id="site-language" class="form-select form-select-sm shadow-none main-font">
                            <option value="en">English</option>
                            <option value="bn" lang="bn">বাংলা</option>
                            <option value="hi" lang="hi">हिन्दी</option>
                        </select>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <script>
    /* Keeps page content clear of the fixed header and compacts it on phones/tablets while scrolling. */
    (function () {
        var header = document.currentScript.parentElement;
        var root = document.documentElement;

        // "Skip to content" jumps to the first block after the header.
        document.addEventListener('DOMContentLoaded', function () {
            var target = header.nextElementSibling;
            while (target && /^(SCRIPT|STYLE|LINK)$/.test(target.tagName)) target = target.nextElementSibling;
            var skip = document.querySelector('.skip-link');
            if (!target || !skip) return;
            if (!target.id) target.id = 'page-content';
            if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
            skip.setAttribute('href', '#' + target.id);
        });

        function sync() {
            var small = window.innerWidth < 1200;
            var compact = small && window.scrollY > 40 && !header.querySelector('.navbar-collapse.show');
            header.classList.toggle('is-scrolled', compact);
            if (small) {
                root.style.removeProperty('--site-header-h');
            } else {
                root.style.setProperty('--site-header-h', header.offsetHeight + 'px');
            }
        }

        sync();
        window.addEventListener('scroll', sync, { passive: true });
        window.addEventListener('resize', sync);
        window.addEventListener('load', sync);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(sync);
    })();

    /* Language switch: Google Translate is loaded only when Bangla or Hindi is chosen. */
    (function () {
        var select = document.getElementById('site-language');
        var match = document.cookie.match(/(?:^|; )googtrans=\/en\/(bn|hi)/);
        var current = match ? match[1] : 'en';
        if (select) select.value = current;

        function setLanguage(lang) {
            var host = location.hostname;
            var expire = lang === 'en' ? '; expires=Thu, 01 Jan 1970 00:00:00 GMT' : '';
            var value = lang === 'en' ? '' : '/en/' + lang;
            document.cookie = 'googtrans=' + value + '; path=/' + expire;
            document.cookie = 'googtrans=' + value + '; path=/; domain=.' + host.replace(/^www\./, '') + expire;
            location.reload();
        }
        if (select) select.addEventListener('change', function () { setLanguage(this.value); });

        if (current !== 'en') {
            window.gahscTranslateInit = function () {
                new google.translate.TranslateElement({ pageLanguage: 'en', includedLanguages: 'bn,hi', autoDisplay: false }, 'google_translate_element');
            };
            var holder = document.createElement('div');
            holder.id = 'google_translate_element';
            holder.hidden = true;
            document.body ? document.body.appendChild(holder) : document.addEventListener('DOMContentLoaded', function () { document.body.appendChild(holder); });
            var script = document.createElement('script');
            script.src = 'https://translate.google.com/translate_a/element.js?cb=gahscTranslateInit';
            script.async = true;
            document.head.appendChild(script);
            document.documentElement.setAttribute('lang', current);
        }
    })();
    </script>
</header>
