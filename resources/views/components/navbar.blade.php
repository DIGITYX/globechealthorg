<header class="shadow fixed-top bg-light">
    <div id="notification-area">
        <div class="row align-items-center">
            <div class="col-md-2 px-3 py-2" style="background-color: #1B6F1B; clip-path: polygon(0 0, 80% 0, 95% 100%, 0 100%);">
                <h5 class="font-500 fze text-light text-capitalize"><i class="fa-solid fa-bullhorn fa-beat-fade me-2"></i>latest notifications</h5>
            </div>
            <div class="col-md-10">
                <marquee behavior="scroll" direction="left" onmouseover="this.stop()" onmouseleave="this.start()">
                    <ul class="mb-0" id="notification-marquee-list">
                        <li class="font-500" style="color: #1B6F1B;">Loading...</li>
                    </ul>
                </marquee>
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
                    <a href="javascript:void(0)" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-chalkboard-user me-2 fa-beat-fade"></i>online class</a>
                    <a href="javascript:void(0)" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 no-radius"><i class="fa-solid fa-laptop-medical fa-beat me-2"></i>online exam</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end align-items-center">
                    <a href="javascript:void(0)" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-hand-holding-heart me-2 fa-flip"></i>donate</a>
                    <a href="javascript:void(0)" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-certificate me-2 fa-shake"></i>pledge</a>
                    <a href="javascript:void(0)" class="text-capitalize fze btn shadow-none web-btn font-500 no-radius" type="button" data-bs-toggle="modal" data-bs-target="#loginPannel"><i class="fa-solid fa-circle-user fa-fade"></i></a>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg position-relative" style="background-color: #fbd13a42;">
        <div class="container-fluid px-3">
            <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="" class="web-logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" id="_all-courses-dropdown" href="{{ url('/') }}#trending-courses"><i class="bi bi-columns-gap me-2"></i>All courses</a>
                    </li>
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
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'programs & courses', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'govt. approved courses', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'NIOS courses', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'MAKAUT Courses', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'skill development courses', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'university courses', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'NSDC courses', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'admission process', 'linkAddress' => route('online-application')],
                            ['linkName' => 'Internationalization Strategy', 'linkAddress' => route('online-application')],
                            ['linkName' => 'faculty & mentors', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Global Connect ', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'internships & practical training', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Research & Innovation ', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Student Resources  ', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'certifications & examinations', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'alumni network', 'linkAddress' => 'javascript:void(0)'],
                        ]" />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Student Support
                        </a>
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'academic guidance & career advisor', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'earn while you learn', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'internships & placements', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'scholarships & financial aid', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'student portal', 'linkAddress' => route('Studentlogin')],
                            ['linkName' => 'anti ragging policy', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'health & wellbeing services', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'grievances', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'enrollment verification', 'linkAddress' => route('online-application-status-check')],
                            ['linkName' => 'faqs & help center', 'linkAddress' => 'javascript:void(0)'],
                        ]" />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            institute zone
                        </a>
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'accreditations & recognitions', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'online affiliation', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'affiliation process', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'affiliated institutes', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'campus & facilities', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'research & development', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'governance & policies', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'industry collaborations', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'innovation & incubation center', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'events & conferences', 'linkAddress' => 'javascript:void(0)'],
                        ]" />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            placement
                        </a>
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'career opportunities', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'placement process', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Capacity Development & Skill Enhancement Initiatives', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Hiring Partners & Hospitals', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Industries Institute Partnership Cell', 'linkAddress' => 'javascript:void(0)'],  
                            ['linkName' => 'Placement Statistics', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Internship Programs', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Entrepreneurship Development Cell', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Success Stories', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Industry Connect & Networking', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'International Job Opportunities', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Employer Registration', 'linkAddress' => 'javascript:void(0)'],
                        ]" />
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            media
                        </a>
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'Latest News & Announcements', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'video gallery', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'photo gallery', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'press & media coverage', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'live events & webinars', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'public notices & circulars', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'publications & research papers', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'social media highlights', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Infographics & Reports', 'linkAddress' => 'javascript:void(0)'],
                            ['linkName' => 'Student & Alumni Spotlight', 'linkAddress' => 'javascript:void(0)'],
                        ]" />
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="{{ url('/') }}#latest-blogs" role="button">
                            blog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button">
                            career
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="{{ url('/') }}#getintouch" role="button">
                            contact us
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
