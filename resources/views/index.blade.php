<x-DefaultLayout>
    <x-Navbar />
    @section('extracsscdns')
    <link rel="stylesheet" href="/lib/slick/1.9.0/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/lib/slick/1.9.0/slick.min.css" integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/lib/swiper/11/swiper-bundle.min.css" />
    @endsection
    @section('extracss')
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}?v=20261202a">
    <style>
        /* main-content */
        #main-content {
            height: 100vh;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        /* main-content */

        /* welcome start */
        #welcome {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        /* welcome end */

        /* welcome-class start */
        .welcome {
            background-color: #1B6F1B;
        }

        /* welcome-class end */

        /* social start */
        #social {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        #social .gallery {
            height: 50vh !important;
        }

        #social .gallery .col {
            height: 50vh !important;
        }

        #social .gallery .col .gallery-img {
            height: 20vh;
            width: 100%;
        }

        /* social end */

        /* tranding-courses start */

        #trending-courses {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        #trending-courses .slick-next {
            top: -9.5vh;
            right: 3vh;
            height: 35px;
            width: 35px;
            background-color: {{ brand('primary', '#7a0202') }};
            border: 1px solid {{ brand('accent', '#fbd13a') }};
        }

        #trending-courses .slick-prev {
            top: -9.5vh;
            left: 88vw;
            height: 35px;
            width: 35px;
            background-color: {{ brand('primary', '#7a0202') }};
            border: 1px solid {{ brand('accent', '#fbd13a') }};
        }

        #trending-courses .trending-courses {
            height: 50vh;
            width: 100%;
        }

        /* Course posters are artwork, not photos: they come in different shapes and
           every one of them must be readable, so the whole poster is fitted inside
           the box instead of being cropped to fill it. */
        #trending-courses .courses-img {
            height: 50vh;
            width: 100%;
            object-fit: contain;
            background-color: #fff;
        }

        /* tranding-courses end */

        /* videos start */

        #videos {
            height: 19.5vh;
        }

        #videos .videos .card {
            height: 19.5vh;
            overflow: hidden;
        }

        #videos .videos .card img {
            height: 19.5vh;
            width: 100%;
        }

        /* videos end */

        /* training-placement start */
        #training-placement {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        #training-placement #carouselExampleFade .carousel-item img {
            height: 15vh;
            width: 100%;
        }


        /* training-placement end */

        /* recognition-membership start */
        #recognition-membership {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        #recognition-membership .recognition .card img {
            height: 19.5vh;
            width: 100%;
        }

        #recognition-membership .recognition .card {
            height: 19.5vh;
            overflow: hidden;
        }

        /* recognition-membership end */

        /* testimonials start */
        #testimonials {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        #testimonials .swiper {
            width: 100%;
            padding-top: 50px;
            padding-bottom: 50px;
        }

        #testimonials .swiper-slide {
            background-position: center;
            background-size: cover;
            width: 30rem;
        }

        #testimonials .swiper-slide img {
            display: block;
            width: 100%;
            height: 20rem;
        }

        .testimonials .swiper-slide-shadow-left,
        .testimonials .swiper-slide-shadow-right {
            display: none;
        }


        #testimonials .swiper-button-next {
            color: {{ brand('accent', '#fbd13a') }};
            background-color: {{ brand('primary', '#7a0202') }};
            padding: 30px 28px 30px 34px;
            border-radius: 50%;
            border: 1px solid {{ brand('accent', '#fbd13a') }};
        }

        #testimonials .swiper-button-prev {
            color: {{ brand('accent', '#fbd13a') }};
            background-color: {{ brand('primary', '#7a0202') }};
            padding: 30px 31px 30px 30px;
            border-radius: 50%;
            border: 1px solid {{ brand('accent', '#fbd13a') }};
        }

        #testimonials .testimonials .review-person-image {
            height: 10vh;
            width: 10vh;
            border-radius: 50%;
        }

        #testimonials .testimonials .swiper-slide .card {
            background-color: #fff3e3bd;
        }

        /* testimonials end */
        /* getintouch start */
        #getintouch {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        /* getintouch end */

        /* latest-blogs start */
        #latest-blogs {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        #latest-blogs .blogs-img {
            height: 30vh;
            width: 100%;
            object-fit: cover;
        }

        /* latest-blogs end */

        /* latest-notifications start */
        #latest-notifications .latest-news-item {
            transition: background-color 0.3s ease;
        }
        #latest-notifications .latest-news-item:hover {
            background-color: {{ brand('accent', '#fbd13a') }}33;
        }
        #latest-notifications .latest-news-item:last-child {
            border-bottom: none !important;
        }
        /* latest-notifications end */

        /* Important-notices ticker: seamless upward auto-scroll. Replaces <marquee>,
           which scrolled the notices off the top and left the box empty for a few
           seconds before looping (the "notices vanish" bug). The track holds two
           identical copies of the notices and animates to translateY(-50%), so a
           copy is always on screen — no empty gap. */
        /* Make the notice card-body a flex column so the viewport fills the card's
           fixed 50vh height (height:100% doesn't resolve against a flex-sized parent,
           which left the viewport as tall as its content — so it never clipped or
           scrolled). flex + min-height:0 clamps it correctly. */
        .notice-card-body { display: flex; flex-direction: column; min-height: 0; }
        .notice-scroll-viewport { flex: 1 1 auto; min-height: 0; overflow: hidden; position: relative; }
        .notice-scroll-track.is-animated { animation: noticeScrollUp linear infinite; }
        .notice-scroll-viewport:hover .notice-scroll-track.is-animated { animation-play-state: paused; }
        @keyframes noticeScrollUp {
            from { transform: translateY(0); }
            to   { transform: translateY(-50%); }
        }
    </style>
    @endsection
    {{--main content start--}}
    <main id="main-content" class="home-hero">
        {{-- The admin-managed landing video plays behind the hero (filled by the script below). --}}
        <div class="hero-media" id="hero-media" aria-hidden="true"></div>
        <div class="hero-inner">
            <div class="hero-copy">
                <span class="hero-chip"><i class="bi bi-patch-check-fill"></i> {{ org_tagline('An Autonomous Council Registered by Government of India') }}</span>
                <h1 id="hero-headline">Career-Oriented Skill Development Courses for the <span class="hl">Modern Workforce</span></h1>
                <p class="hero-lead">Allied healthcare and skill development programmes built for today's hospitals, labs and care settings. Apply online, study at a study centre near you, and verify every certificate instantly.</p>
                <div class="hero-ctas">
                    <a href="{{ route('online-application') }}" class="hbtn hbtn-primary"><i class="bi bi-pencil-square"></i> Apply Online</a>
                    <a href="{{ route('all-courses') }}" class="hbtn hbtn-ghost"><i class="bi bi-grid-3x3-gap"></i> Explore Courses</a>
                    <a href="{{ route('verify-landing') }}" class="hbtn hbtn-text"><i class="bi bi-qr-code-scan"></i> Verify a Certificate</a>
                </div>
                <div class="hero-trust" aria-label="At a glance">
                    <div><b>{{ $statsCourses }}</b><span>Courses</span></div>
                    <div><b>{{ $statsCenters }}</b><span>Study Centres</span></div>
                    <div><b>{{ $statsStudents }}</b><span>Students</span></div>
                </div>
            </div>
        </div>
        <a href="#welcome" class="hero-scroll" aria-label="Scroll to more"><i class="bi bi-chevron-double-down"></i></a>
    </main>
    {{--main content end--}}

    {{--welcome section--}}
    <section class="welcome">
    </section>
    {{--welcome section--}}

    {{--details section--}}
    <section id="welcome">
        <div class="container-fluid p-5">
            <div class="card border-0 bg-transparent">
                <div class="card-body px-0">
                    <div class="row">
                            <div class="col me-4">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: {{ brand('accent', '#fbd13a') }};">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-book-open-reader" style="border: 1px solid {{ brand('primary', '#7a0202') }}36;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">{{ $statsCourses }}</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">courses</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: {{ brand('accent', '#fbd13a') }};">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-user-doctor" style="border: 1px solid {{ brand('primary', '#7a0202') }}36;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">{{ $statsStudents }}</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">students</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: {{ brand('accent', '#fbd13a') }};">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-graduation-cap" style="border: 1px solid {{ brand('primary', '#7a0202') }}36;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">{{ $statsPlacements }}</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">placements</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col me-4">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: {{ brand('accent', '#fbd13a') }};">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-user-group" style="border: 1px solid {{ brand('primary', '#7a0202') }}36;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">{{ $statsMembers }}</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">members</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 d-flex justify-content-center rounded-2 align-items-center shadow-sm" style="background-color: {{ brand('accent', '#fbd13a') }};">
                                <div class="card-body">
                                    <p class="text-center"><i class="fa-solid p-3 rounded-circle shadow fze-1 main-font fa-school-circle-check" style="border: 1px solid {{ brand('primary', '#7a0202') }}36;"></i></p>
                                    <h2 class="text-center fze-3 main-font mt-3 fw-bold">{{ $statsCenters }}</h2>
                                    <h3 class="text-center fze-1 text-capitalize my-2 main-font fw-bold">study centers</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--details section--}}

    {{--social section--}}
    {{-- Who is visiting: the most-used actions for each audience --}}
    <section id="pathways" class="home-section white" aria-labelledby="pathways-title">
        <div class="sec-head">
            <span class="sec-eyebrow">Get started</span>
            <h2 class="sec-title" id="pathways-title">What would you like to do <span class="hl">today?</span></h2>
            <p class="sec-lead">Everything you need, one click away — for students, study centres, employers and anyone verifying our documents.</p>
        </div>
        <div class="path-grid">
            <div class="path-card">
                <div class="pc-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <h3>Students</h3>
                <p>Apply for a course, fill your exam form and track your application.</p>
                <ul>
                    <li><a href="{{ route('online-application') }}">Apply for admission <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('exam-form') }}">Online exam form <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('online-application-status-check') }}">Admission status &amp; form <i class="bi bi-arrow-right"></i></a></li>
                </ul>
            </div>
            <div class="path-card">
                <div class="pc-icon"><i class="bi bi-building-fill-check"></i></div>
                <h3>Institutes</h3>
                <p>Become a study centre of the Council or manage your students.</p>
                <ul>
                    <li><a href="{{ route('institute-zone-online-affiliation') }}">Apply for affiliation <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#loginPannel">Institute login <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('all-courses') }}">Courses you can offer <i class="bi bi-arrow-right"></i></a></li>
                </ul>
            </div>
            <div class="path-card">
                <div class="pc-icon"><i class="bi bi-briefcase-fill"></i></div>
                <h3>Employers</h3>
                <p>Hire trained allied healthcare professionals from our network.</p>
                <ul>
                    <li><a href="{{ route('employer-registration') }}">Register as an employer <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('placement-hiring-partners-hospitals') }}">Hiring partners <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('careers') }}">Careers at {{ org_short('GAHSC') }} <i class="bi bi-arrow-right"></i></a></li>
                </ul>
            </div>
            <div class="path-card">
                <div class="pc-icon"><i class="bi bi-shield-check"></i></div>
                <h3>Verify</h3>
                <p>Check that a certificate, mark sheet, result, enrollment, Fellowship or study centre is genuine.</p>
                <ul>
                    {{-- Every check the Council publishes, gathered in one place. An
                         employer or an embassy should not have to hunt through the menu. --}}
                    <li><a href="{{ route('verify-landing') }}">Certificate or mark sheet <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('enrollment-verification') }}">Enrollment number <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('public-result') }}">Examination result <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('fellowship-verify') }}">Fellowship <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('membership-verify') }}">Membership <i class="bi bi-arrow-right"></i></a></li>
                    <li><a href="{{ route('affiliated-institutes') }}">Study centre <i class="bi bi-arrow-right"></i></a></li>
                </ul>
            </div>
        </div>
    </section>

    <section id="social">
        <div class="container-fluid p-5 pt-0">
            <div class="row">
                <div class="col-md-6 pe-3">
                    <div class="card border-0 py-2 mb-5 no-radius" style="background-color: {{ brand('accent', '#fbd13a') }}; clip-path: polygon(0% 0%, 95% 0%, 100% 55%, 0% 985%);">
                        <div class="card-body">
                            <h2 class="fw-bold fze-4 main-font text-capitalize">take a campus tour<i class="fa-solid fa-angles-right ms-2"></i></h2>
                        </div>
                    </div>
                    <div class="row gallery">
                        @foreach(collect($socialComponents)->chunk(6) as $chunk)
                        <div class="col">
                            <div class="card h-100 bg-transparent border-0">
                                <div class="card-body p-0">
                                    <div class="row">
                                        @foreach($chunk as $item)
                                        <div class="col-md-4 p-2">
                                            <div class="card border-0 bg-transparent">
                                                <div class="card-body">
                                                    <img loading="lazy" decoding="async" src="{{ asset('storage/' . $item->campus_img) }}" alt="logo" class="gallery-img rounded-2 shadow-sm" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';">
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-6 ps-2">
                    <div class="card border-0 py-2 mb-5 no-radius" style="background-color: {{ brand('accent', '#fbd13a') }}; clip-path: polygon(0% 0%, 95% 0%, 100% 55%, 0% 985%);">
                        <div class="card-body">
                            <h2 class="fw-bold fze-4 main-font text-capitalize">important notices<i class="fa-solid fa-angles-right ms-2"></i></h2>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm rounded-2 overflow-hidden" style="height: 50vh !important; background-color: {{ brand('accent', '#fbd13a') }};">
                        {{-- notice-card-body is a flex column (see extracss) so the
                             viewport fills the card's fixed 50vh via flex:1 and clips
                             the notices — height:100% won't resolve against a
                             flex-sized parent, which let the box grow to fit every
                             notice so it never scrolled. --}}
                        <div class="card-body notice-card-body">
                            <div class="notice-scroll-viewport w-100">
                                <div class="notice-body notice-scroll-track"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{--social section--}}

    {{--trending courses--}}
    <section id="trending-courses">
        <div class="container-fluid p-5 py-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 py-2 shadow-sm" style="background-color: {{ brand('primary', '#7a0202') }}; margin-bottom: 4vh;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="fw-bold fze-4 second-font text-capitalize">trending courses</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row our-courses">
                        @forelse($landingCourses as $course)
                        <div class="col p-2 pb-4">
                            <div class="card rounded-2 overflow-hidden shadow p-2" style="height: 55vh; background-color: {{ brand('primary', '#7a0202') }}24; border: 1px solid {{ brand('primary', '#7a0202') }}54;">
                                <img loading="lazy" decoding="async" src="{{ asset('storage/' . $course->cardImage) }}" class="courses-img mb-2 shadow-sm overflow-hidden rounded-2" alt="{{ $course->heading }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';">
                                <h3 class="fze font-500 main-font text-center mb-2 px-1" style="color: {{ brand('primary', '#7a0202') }};">{{ $course->heading }}</h3>
                                <div class="card-body d-flex align-items-center rounded-2 w-100 mt-auto" style="background-color: {{ brand('primary', '#7a0202') }};">
                                    <a href="{{ route('course-detail', $course->id) }}" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 me-1">Explore</a>
                                    <a href="{{ route('online-application', array_filter(['department' => $course->academicCourse->department ?? null, 'course' => $course->academicCourse->academic_course_name ?? null])) }}" class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 ms-1">Apply Now</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @if($totalCourses > 4)
                    <div class="text-center mt-4">
                        <a href="{{ route('all-courses') }}" class="btn web-btn-2 fze-1 font-500 text-capitalize rounded-2 shadow-sm px-5">View More Courses</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    {{--trending courses--}}

    {{--videos start--}}
    {{-- Future-ready careers: where allied healthcare skills are needed --}}
    <section id="future-careers" class="home-section cream-2" aria-labelledby="future-title">
        <div class="future-wrap">
            <div class="future-intro">
                <span class="sec-eyebrow">Future-ready skills</span>
                <h2 id="future-title">Healthcare needs skilled hands — now and in the years ahead</h2>
                <p>Hospitals, diagnostic labs, emergency services, home care and digital health all depend on trained allied healthcare professionals. Our programmes focus on practical, job-ready skills for these growing areas.</p>
                <a href="{{ route('placement-career-opportunities') }}" class="hbtn hbtn-primary"><i class="bi bi-graph-up-arrow"></i> Career opportunities</a>
            </div>
            <div class="future-grid">
                <div class="future-card"><i class="bi bi-hospital fc-icon"></i><h3>Hospitals &amp; Critical Care</h3><p>OT, ICU, ward and patient-care roles in hospitals and nursing homes.</p></div>
                <div class="future-card"><i class="bi bi-droplet-half fc-icon"></i><h3>Diagnostics &amp; Laboratory</h3><p>Pathology, radiology and imaging technicians for labs and diagnostic centres.</p></div>
                <div class="future-card"><i class="bi bi-truck-front fc-icon"></i><h3>Emergency &amp; Trauma Care</h3><p>Emergency medical technicians and first responders for ambulances and ERs.</p></div>
                <div class="future-card"><i class="bi bi-house-heart fc-icon"></i><h3>Home &amp; Elderly Care</h3><p>Caregivers and home-health aides for an ageing population.</p></div>
                <div class="future-card"><i class="bi bi-laptop fc-icon"></i><h3>Digital Health</h3><p>Medical records, health IT and telemedicine support roles.</p></div>
                <div class="future-card"><i class="bi bi-globe2 fc-icon"></i><h3>Global Careers</h3><p>Skills that open doors to healthcare work in India and abroad.</p></div>
            </div>
        </div>
    </section>

    {{-- Online admission in four steps (same steps as the admission portal) --}}
    <section id="admission-steps" class="home-section cream" aria-labelledby="steps-title">
        <div class="sec-head">
            <span class="sec-eyebrow">Online admission</span>
            <h2 class="sec-title" id="steps-title">Apply in <span class="hl">4 simple steps</span></h2>
            <p class="sec-lead">No queues, no paperwork to post. Fill the same application form online and download it as a PDF.</p>
        </div>
        <div class="steps">
            <a class="step-card" href="{{ route('online-application') }}"><div class="sn">1</div><h3>Application Form</h3><p>Choose your course and study centre, then fill your personal details.</p><span class="go">Start now <i class="bi bi-arrow-right"></i></span></a>
            <a class="step-card" href="{{ route('online-application') }}"><div class="sn">2</div><h3>Academic Qualification</h3><p>Add your marks and upload your mark sheets, then accept the declaration.</p><span class="go">Continue <i class="bi bi-arrow-right"></i></span></a>
            <a class="step-card" href="{{ route('online-application') }}"><div class="sn">3</div><h3>Payment</h3><p>Pay by UPI/QR or bank transfer and upload the receipt.</p><span class="go">Fee details <i class="bi bi-arrow-right"></i></span></a>
            <a class="step-card" href="{{ route('online-application-status-check') }}"><div class="sn">4</div><h3>Status &amp; Form</h3><p>Track approval and download your filled admission form.</p><span class="go">Check status <i class="bi bi-arrow-right"></i></span></a>
        </div>
        <div class="steps-cta">
            <a href="{{ route('online-application') }}" class="hbtn hbtn-primary"><i class="bi bi-pencil-square"></i> Apply Online</a>
            <a href="{{ route('contact-us') }}" class="hbtn hbtn-ghost ms-2"><i class="bi bi-headset"></i> Talk to us</a>
        </div>
    </section>

    <section id="yt-stories" aria-labelledby="yts-title">
        <div class="yts-in">
            <div class="yts-head">
                <div>
                    <p class="yts-eyebrow"><i class="fa-brands fa-youtube me-1" aria-hidden="true"></i>From our YouTube channel</p>
                    <h2 class="yts-h2" id="yts-title">Popular Stories</h2>
                    <p class="yts-sub">Classes, practical training, course guides and campus moments.</p>
                </div>
                <div class="yts-actions">
                    <button type="button" class="yts-nav" data-dir="-1" aria-label="Previous videos" aria-controls="yts-rail"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" class="yts-nav" data-dir="1" aria-label="Next videos" aria-controls="yts-rail"><i class="fa-solid fa-chevron-right"></i></button>
                    <a href="{{ route('youtube-videos') }}" class="yts-all">View all videos <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            @if($landingStories->isNotEmpty())
            <div class="yts-rail" id="yts-rail" tabindex="0" aria-label="Latest videos">
                @foreach($landingStories as $v)
                    <div class="yts-item"><x-yt-card :v="$v" /></div>
                @endforeach
                <div class="yts-item">
                    <a class="yts-more" href="{{ route('youtube-videos') }}">
                        <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                        <strong>See all our videos</strong>
                        <span>Classes, courses &amp; shorts</span>
                    </a>
                </div>
            </div>
            @else
            <p class="yts-sub">Videos are on our <a href="https://www.youtube.com/@globechealth" target="_blank" rel="noopener">YouTube channel</a>.</p>
            @endif
        </div>
        <style>
            #yt-stories { background: {{ brand('soft', '#F9EFC8') }}; padding: 2.5rem 0 2.8rem; }
            #yt-stories .yts-in { max-width: 1320px; margin: 0 auto; padding: 0 16px; }
            #yt-stories .yts-head { display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end; justify-content: space-between; margin-bottom: 1.2rem; }
            #yt-stories .yts-eyebrow { margin: 0 0 4px; color: #e21b1b; font: 700 12.5px Montserrat, sans-serif; letter-spacing: .5px; text-transform: uppercase; }
            #yt-stories .yts-h2 { margin: 0; font: 800 clamp(24px, 3.2vw, 36px)/1.1 Montserrat, sans-serif; color: {{ brand('primary', '#7a0202') }}; position: relative; padding-bottom: 8px; }
            #yt-stories .yts-h2::after { content: ""; position: absolute; left: 0; bottom: 0; width: 64px; height: 4px; border-radius: 4px; background: {{ brand('accent', '#FBD13A') }}; }
            #yt-stories .yts-sub { margin: 8px 0 0; color: #5b4a3a; font: 500 14.5px Montserrat, sans-serif; }
            #yt-stories .yts-actions { display: flex; gap: 8px; align-items: center; }
            #yt-stories .yts-nav { width: 40px; height: 40px; border-radius: 50%; border: 1.5px solid {{ brand('primary', '#7a0202') }}; background: #fff; color: {{ brand('primary', '#7a0202') }}; }
            #yt-stories .yts-nav:hover, #yt-stories .yts-nav:focus-visible { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; outline: none; }
            #yt-stories .yts-nav:disabled { opacity: .35; }
            #yt-stories .yts-all { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font: 700 13.5px Montserrat, sans-serif; padding: 10px 18px; border-radius: 30px; text-decoration: none; white-space: nowrap; }
            #yt-stories .yts-all:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
            #yt-stories .yts-rail { display: grid; grid-auto-flow: column; grid-auto-columns: calc((100% - 3 * 18px) / 4); gap: 18px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; padding: 4px 2px 14px; scrollbar-width: thin; scrollbar-color: #d8c48f transparent; }
            #yt-stories .yts-rail:focus-visible { outline: 3px solid {{ brand('accent', '#FBD13A') }}; outline-offset: 4px; border-radius: 8px; }
            #yt-stories .yts-item { scroll-snap-align: start; min-width: 0; }
            #yt-stories .yts-more { height: 100%; min-height: 220px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; text-align: center; border-radius: 14px; background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }}, #4d0101); color: #fff; text-decoration: none; padding: 18px; }
            #yt-stories .yts-more i { font-size: 44px; color: #e21b1b; background: #fff; border-radius: 12px; padding: 2px 8px; }
            #yt-stories .yts-more strong { font: 800 17px Montserrat, sans-serif; color: {{ brand('accent', '#FBD13A') }}; }
            #yt-stories .yts-more span { font: 500 13px Montserrat, sans-serif; color: rgba(255,255,255,.85); }
            @media (max-width: 1199.98px) { #yt-stories .yts-rail { grid-auto-columns: calc((100% - 2 * 18px) / 3); } }
            @media (max-width: 991.98px) { #yt-stories .yts-rail { grid-auto-columns: 42%; } }
            @media (max-width: 575.98px) {
                #yt-stories { padding: 1.8rem 0 2rem; }
                #yt-stories .yts-rail { grid-auto-columns: 78%; gap: 12px; }
                #yt-stories .yts-nav { display: none; }
                #yt-stories .yts-head { align-items: flex-start; }
                #yt-stories .yts-actions { width: 100%; }
                #yt-stories .yts-all { width: 100%; text-align: center; }
            }
        </style>
        <script>
        (function () {
            var rail = document.getElementById('yts-rail'); if (!rail) return;
            var navs = document.querySelectorAll('#yt-stories .yts-nav');
            function step() { var it = rail.querySelector('.yts-item'); return it ? it.getBoundingClientRect().width + 18 : 300; }
            function sync() { navs[0].disabled = rail.scrollLeft < 8; navs[1].disabled = rail.scrollLeft + rail.clientWidth > rail.scrollWidth - 8; }
            navs.forEach(function (b) { b.addEventListener('click', function () { rail.scrollBy({ left: step() * (+b.dataset.dir) * (window.innerWidth >= 1200 ? 2 : 1), behavior: 'smooth' }); }); });
            rail.addEventListener('scroll', function () { window.requestAnimationFrame(sync); }, { passive: true });
            window.addEventListener('resize', sync); sync();
        })();
        </script>
    </section>
    <x-yt-player />
    {{--videos end--}}

    {{--training and placement partners--}}
    <section id="training-placement">
        <div class="container-fluid p-5">
            <div class="card border-0 py-2 shadow-sm" style="background-color: {{ brand('primary', '#7a0202') }}; margin-bottom: 4vh;">
                <div class="card-body">
                    <div class="d-flex justify-content-center align-items-center">
                        <h2 class="fw-bold fze-4 second-font text-capitalize">Our Training and Placement Partners</h2>
                    </div>
                </div>
            </div>
            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach(collect($landingTraingpartner)->chunk(8) as $index => $chunk)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <div class="row g-3" style="--bs-gutter-x: 1rem;">
                            @foreach($chunk as $partner)
                            <div class="col-md-3">
                                <div class="card border-0 bg-transparent h-100">
                                    <div class="card-body text-center d-flex flex-column justify-content-center" style="min-height: 28vh;">
                                        <img loading="lazy" decoding="async" src="{{ asset('storage/' . $partner->partner_img) }}" alt="{{ $partner->partner_name }}" class="rounded-2 shadow-sm mx-auto partner-logo" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';" style="height: 16vh; width: 100%; object-fit: contain;">
                                        <p class="main-font fze text-center mt-2 text-capitalize fw-bold mb-0" style="color: {{ brand('primary', '#7a0202') }}; font-size: 0.85rem;">{{ $partner->partner_name }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="d-flex justify-content-center align-items-center mt-5">
                @if($totalPartners > 8)
                <a href="{{ route('all-partners') }}" class="btn shadow-none border-0 web-btn-2 px-4 py-2 fze font-500">View All Partners<i class="fa-solid fa-plus ms-2"></i></a>
                @endif
            </div>
        </div>
    </section>
    {{--training and placement partners--}}

    {{--recognitionmembership start--}}
    <section id="recognition-membership">
        <div class="container-fluid pt-3 p-5 position-relative">
            <div class="card border-0 position-absolute z-1 no-radius w-25" style="background-color: {{ brand('accent', '#fbd13a') }}; top: 11%; left: 2.5%; clip-path: polygon(0% 0%, 80% 0%, 100% 0%, -135% 847%); height: 20vh;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <h2 class="font-500 fze-4 main-font font-s-2 text-capitalize"><span class="fw-bold">recognition</span>, <span class="fw-bold">membership</span> & <span class="fw-bold">approvals</span></h2>
                </div>
            </div>
            <div class="row recognition">
                @forelse($landingmember as $member)
                <div class="col p-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <img loading="lazy" decoding="async" src="{{ asset('storage/' . $member->member_img) }}" alt="{{ $member->member_name }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';">
                        </div>
                    </div>
                </div>
                @empty
                <div class="col p-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <img loading="lazy" decoding="async" src="{{ asset('assets/images/U7ju9Noy5tI-MQ.jpg') }}" alt="recognition-images">
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>
    {{--recognitionmembership end--}}

    {{--testimonials start--}}
    <section id="testimonials">
        <div class="container-fluid p-5 pt-3">
            <h2 class="fw-bold fze-4 main-font text-capitalize text-center mb-2">testimonials</h2>
            <div class="d-flex justify-content-center align-items-center">
                <p class="font-500 fze-3 main-font w-50 text-center">What our students say</p>
            </div>
            @if($landingTestimonials->isEmpty())
                {{-- No review has been approved yet. A carousel holding one card,
                     with arrows and a pager for nothing, is what made this part of
                     the page look broken; so until a student's own words are here,
                     the section says plainly how a review gets here. Nothing is
                     written on a student's behalf. --}}
                <div class="card border-0 shadow-sm mt-4 mx-auto" style="max-width:720px;background-color:{{ brand('primary', '#7a0202') }}0f;">
                    <div class="card-body p-4 text-center">
                        <i class="fa-solid fa-quote-left fze-4 third-font opacity-25"></i>
                        <p class="main-font fze-2 font-500 mb-2 mt-2">The first reviews are on their way</p>
                        <p class="main-font fze mb-3">Every review in this section is a student's own words. The Council checks each one before it appears here, and writes none of them itself.</p>
                        <div class="d-flex justify-content-center align-items-center flex-wrap gap-2">
                            <a href="{{ route('Studentlogin') }}" class="btn web-btn fze font-500 px-4 py-2">Studied with us? Write a review</a>
                            <a href="{{ route('affiliated-institutes') }}" class="btn web-btn-2 fze font-500 px-4 py-2">Find your study centre</a>
                        </div>
                    </div>
                </div>
            @else
            <div class="swiper testimonials mt-4">
                <div class="swiper-wrapper">
                    @foreach($landingTestimonials as $testimonial)
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                @if($testimonial->testimonial_image)
                                <img loading="lazy" decoding="async" src="{{ asset('storage/' . $testimonial->testimonial_image) }}" alt="{{ $testimonial->testimonial_name }}" class="review-person-image p-2 border shadow-sm me-2" style="border-color: {{ brand('primary', '#7a0202') }}36 !important;" onerror="this.src='{{ asset('assets/images/placeholder.jpg') }}'">
                                @else
                                <div class="review-person-image p-2 border shadow-sm me-2 d-flex justify-content-center align-items-center" style="border-color:{{ brand('primary', '#7a0202') }}36;background-color:#ffcbc8;">
                                    <i class="fa-solid fa-user-circle fa-2x" style="color:{{ brand('primary', '#7a0202') }};"></i>
                                </div>
                                @endif
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">{{ $testimonial->testimonial_name }}</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">{{ $testimonial->testimonial_designation }}</h5>
                                </div>
                            </div>
                            <div class="card-body py-0 px-2">
                                <i class="fa-solid fa-quote-left fze-3 third-font opacity-25"></i>
                                <p class="card-text text-center fze main-font">{{ $testimonial->testimonial_review }}</p>
                                <div class="d-flex justify-content-center align-items-center my-2">
                                    @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-{{ $i <= $testimonial->testimonial_rating ? 'solid' : 'regular' }} fa-star second-font fze-1 me-2"></i>
                                    @endfor
                                </div>
                                <i class="fa-solid fa-quote-right fze-3 third-font float-end opacity-25"></i>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-3 pt-4">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <div class="review-person-image p-2 border shadow-sm me-2 d-flex justify-content-center align-items-center" style="border-color:{{ brand('primary', '#7a0202') }}36;background-color:#ffcbc8;">
                                    <i class="fa-solid fa-user-circle fa-2x" style="color:{{ brand('primary', '#7a0202') }};"></i>
                                </div>
                                <div>
                                    <h4 class="text-capitalize fze font-500 main-font mb-1">Reviews are on the way</h4>
                                    <h5 class="text-capitalize fze font-500 main-font">From our own students</h5>
                                </div>
                            </div>
                            {{-- Nothing is written here on the students' behalf, and no figure
                                 is repeated either: the counters above are the office's own
                                 editable numbers, and a second set in prose would contradict
                                 them. Just the invitation. --}}
                            <div class="card-body py-0 px-2">
                                <p class="card-text text-center fze main-font mb-2">Every review in this section is a student's own words, published only after the Council has checked it.</p>
                                <p class="card-text text-center fze main-font mb-0"><a href="{{ route('Studentlogin') }}">Studied with us?</a> Sign in to your student portal and write a review &mdash; every review here is a real student's own words.</p>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
            @endif
        </div>
    </section>
    {{--testimonials end--}}

    {{-- Google reviews: the cards are loaded when this part scrolls into view (see GoogleReviewsController). --}}
    @unless(brand_tenant())
    <section id="google-reviews">
        <div class="container p-4 pt-2 pb-5">
            <h2 class="fw-bold fze-4 main-font text-center mb-2">Reviews on Google</h2>
            <p class="font-500 fze-3 main-font text-center mb-4">What students and visitors say about us on Google Maps</p>
            <div id="gr-body" data-src="{{ route('google-reviews') }}" aria-live="polite"></div>
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                <a class="btn gr-btn" href="{{ \App\Support\GoogleReviews::mapsUrl() }}" target="_blank" rel="noopener"><i class="fa-brands fa-google me-2"></i>See all reviews on Google</a>
                <a class="btn gr-btn-alt" href="{{ \App\Support\GoogleReviews::writeUrl() }}" target="_blank" rel="noopener"><i class="fa-solid fa-pen me-2"></i>Write a review</a>
            </div>
        </div>
        <style>
            #google-reviews .gr-card { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.07); padding:18px; }
            #google-reviews .gr-author { font-weight:700; color:#222; text-decoration:none; }
            #google-reviews .gr-avatar { width:40px; height:40px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; background:{{ brand('primary', '#7a0202') }}; color:#fff; font-weight:700; }
            #google-reviews .gr-stars { color:#f4b400; }
            #google-reviews .gr-text { font-size:15px; line-height:1.55; white-space:pre-line; }
            #google-reviews .gr-score { font-size:2rem; font-weight:800; }
            #google-reviews .gr-g { width:38px; height:38px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:800; color:#fff; background:conic-gradient(#4285f4 0 25%, #34a853 0 50%, #fbbc05 0 75%, #ea4335 0); }
            #google-reviews .gr-btn { background:{{ brand('primary', '#7a0202') }}; color:{{ brand('accent', '#FBD13A') }}; font-weight:600; }
            #google-reviews .gr-btn-alt { border:2px solid {{ brand('primary', '#7a0202') }}; color:{{ brand('primary', '#7a0202') }}; font-weight:600; }
        </style>
        <script>
        (function () {
            var box = document.getElementById('gr-body');
            if (!box) return;
            function load() {
                fetch(box.getAttribute('data-src'), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { return r.ok ? r.text() : ''; })
                    .then(function (html) { box.innerHTML = html; })
                    .catch(function () {});
            }
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (es) { if (es.some(function (e) { return e.isIntersecting; })) { io.disconnect(); load(); } }, { rootMargin: '400px' });
                io.observe(box);
            } else { load(); }
        })();
        </script>
    </section>
    @endunless

    {{-- The AHA Edge --}}
    <section id="aha-edge" style="background-color: {{ brand('soft', '#F9EFC8') }};">
        <div class="container-fluid p-5 pt-3">
            <style>
                #aha-edge .aha-header {
                    text-align: center;
                    margin-bottom: 35px;
                }
                #aha-edge .aha-main-title {
                    font-size: 42px;
                    font-weight: bold;
                    color: {{ brand('primary', '#7a0202') }};
                    letter-spacing: 2px;
                    margin-bottom: 10px;
                    text-transform: uppercase;
                }
                #aha-edge .aha-subtitle {
                    font-size: 18px;
                    color: {{ brand('primary', '#7a0202') }};
                    font-weight: 600;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                }
                #aha-edge .aha-row-1 {
                    display: flex;
                    gap: 15px;
                    margin-bottom: 15px;
                }
                #aha-edge .aha-row-2 {
                    display: flex;
                    gap: 15px;
                }
                #aha-edge .aha-card {
                    padding: 30px 25px;
                    border: 3px solid transparent;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    min-height: 200px;
                    transition: transform 0.2s ease, box-shadow 0.2s ease;
                    cursor: pointer;
                }
                #aha-edge .aha-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
                }
                #aha-edge .aha-card-primary {
                    background-color: {{ brand('primary', '#7a0202') }};
                    color: #ffffff;
                }
                #aha-edge .aha-card-secondary {
                    background-color: {{ brand('accent', '#fbd13a') }};
                    color: #2c3e50;
                }
                #aha-edge .aha-card-light {
                    background-color: #ffffff;
                    color: #2c3e50;
                    border-color: {{ brand('accent', '#fbd13a') }};
                }
                #aha-edge .aha-card-title {
                    font-size: 24px;
                    font-weight: bold;
                    line-height: 1.3;
                    margin-bottom: 12px;
                }
                #aha-edge .aha-card-desc {
                    font-size: 14px;
                    line-height: 1.5;
                    opacity: 0.95;
                }
                #aha-edge .aha-row-1 .aha-card-left {
                    flex: 1.2;
                    position: relative;
                }
                #aha-edge .aha-row-1 .aha-card-right {
                    flex: 1;
                    position: relative;
                }
                #aha-edge .aha-doctor-img {
                    position: absolute;
                    right: 15px;
                    bottom: 10px;
                    width: 150px;
                    height: 180px;
                    object-fit: cover;
                    object-position: top center;
                    border-radius: 8px;
                    box-shadow: 0 3px 12px rgba(0,0,0,0.15);
                }
                #aha-edge .aha-card-right .aha-card-title,
                #aha-edge .aha-card-right .aha-card-desc {
                    padding-right: 160px;
                }
                #aha-edge .aha-badge-container {
                    position: absolute;
                    right: 20px;
                    top: 50%;
                    transform: translateY(-50%);
                    width: 110px;
                    height: 140px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                }
                #aha-edge .aha-badge-img {
                    position: absolute;
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    filter: drop-shadow(0 4px 10px rgba(0,0,0,0.2));
                }
                #aha-edge .aha-badge-text {
                    position: relative;
                    z-index: 2;
                    font-size: 22px;
                    font-weight: bold;
                    color: #ffffff;
                    text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
                    text-align: center;
                    line-height: 1.2;
                    margin-top: -8px;
                }
                #aha-edge .aha-badge-excellence {
                    font-size: 9px;
                    letter-spacing: 0.5px;
                }
                #aha-edge .aha-card-left .aha-card-title,
                #aha-edge .aha-card-left .aha-card-desc {
                    padding-right: 130px;
                }
                #aha-edge .aha-row-2 .aha-card {
                    flex: 1;
                }
                @media (max-width: 700px) {
                    #aha-edge .aha-row-1,
                    #aha-edge .aha-row-2 {
                        flex-direction: column;
                    }
                    #aha-edge .aha-badge-container {
                        display: none;
                    }
                    #aha-edge .aha-main-title {
                        font-size: 28px;
                    }
                }
            </style>

            <div class="aha-header">
                {{-- h2, not h1: one h1 per page. The page's h1 is the hero
                     headline above; this is a section heading. The CSS selects
                     on #aha-edge .aha-main-title, never on the tag, so nothing
                     about the look changes. --}}
                <h2 class="aha-main-title">THE {{ org_short('GAHSC') }} EDGE</h2>
                <p class="aha-subtitle">Why We Are The Gold Standard In Allied Health</p>
            </div>

            @php
                $ahaItems = $ahaEdgeItems ?? collect();
                $ahaImg = $ahaEdgeImage ?? '';
            @endphp

            <div class="aha-row-1">
                <div class="aha-card aha-card-primary aha-card-left" onclick="{{ $ahaItems->get(0) ? 'viewAhaEdge('.$ahaItems->get(0)->id.')' : '' }}" title="{{ $ahaItems->get(0) ? 'Click to view details' : '' }}">
                    <div class="aha-card-title">{!! $ahaItems->get(0) ? nl2br(e($ahaItems->get(0)->title)) : '40+ Years of<br>Apollo Legacy' !!}</div>
                    <div class="aha-card-desc">{{ $ahaItems->get(0) ? $ahaItems->get(0)->short_desc : 'Backed by Asia\'s largest integrated healthcare group.' }}</div>
                </div>
                <div class="aha-card aha-card-light aha-card-right" onclick="{{ $ahaItems->get(1) ? 'viewAhaEdge('.$ahaItems->get(1)->id.')' : '' }}" title="{{ $ahaItems->get(1) ? 'Click to view details' : '' }}">
                    <div class="aha-card-title">{!! $ahaItems->get(1) ? nl2br(e($ahaItems->get(1)->title)) : 'Industry-aligned<br>Curriculum' !!}</div>
                    <div class="aha-card-desc">{{ $ahaItems->get(1) ? $ahaItems->get(1)->short_desc : 'Designed around hospital practices, protocols and medical technologies.' }}</div>
                    @if($ahaImg)
                    <img loading="lazy" decoding="async" src="{{ asset('storage/' . $ahaImg) }}" alt="Healthcare Professional" class="aha-doctor-img" onerror="this.style.display='none'">
                    @else
                    <img loading="lazy" decoding="async" src="{{ asset('assets/images/ai-generative-portrait-of-confident-male-doctor-in-white-coat-and-stethoscope-standing-with-arms-crossed-and-looking-at-camera-photo.jpg.jpeg') }}" alt="Healthcare Professional" class="aha-doctor-img">
                    @endif
                </div>
            </div>

            <div class="aha-row-2">
                <div class="aha-card aha-card-primary" onclick="{{ $ahaItems->get(2) ? 'viewAhaEdge('.$ahaItems->get(2)->id.')' : '' }}" title="{{ $ahaItems->get(2) ? 'Click to view details' : '' }}">
                    <div class="aha-card-title">{!! $ahaItems->get(2) ? nl2br(e($ahaItems->get(2)->title)) : '60% Hospital-based<br>Clinical Training' !!}</div>
                    <div class="aha-card-desc">{{ $ahaItems->get(2) ? $ahaItems->get(2)->short_desc : 'Get real-world clinical exposure from day one' }}</div>
                </div>
                <div class="aha-card aha-card-secondary" onclick="{{ $ahaItems->get(3) ? 'viewAhaEdge('.$ahaItems->get(3)->id.')' : '' }}" title="{{ $ahaItems->get(3) ? 'Click to view details' : '' }}">
                    <div class="aha-card-title">{!! $ahaItems->get(3) ? nl2br(e($ahaItems->get(3)->title)) : '100% Placement<br>Support' !!}</div>
                    <div class="aha-card-desc">{{ $ahaItems->get(3) ? $ahaItems->get(3)->short_desc : 'Dedicated placement cell with connections to leading healthcare providers.' }}</div>
                </div>
                <div class="aha-card aha-card-primary" onclick="{{ $ahaItems->get(4) ? 'viewAhaEdge('.$ahaItems->get(4)->id.')' : '' }}" title="{{ $ahaItems->get(4) ? 'Click to view details' : '' }}">
                    <div class="aha-card-title">{!! $ahaItems->get(4) ? nl2br(e($ahaItems->get(4)->title)) : 'Earn While You<br>Learn' !!}</div>
                    <div class="aha-card-desc">{{ $ahaItems->get(4) ? $ahaItems->get(4)->short_desc : 'Paid final-year internship within Apollo & other corporate hospitals' }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Careers After Allied Health --}}
    <section id="careers-allied-health" style="background-color: {{ brand('soft', '#F9EFC8') }};">
        <div class="container-fluid p-5 pt-3">
            <style>
                #careers-allied-health .cah-header {
                    text-align: center;
                    margin-bottom: 30px;
                }
                #careers-allied-health .cah-main-title {
                    font-size: 42px;
                    font-weight: bold;
                    color: {{ brand('primary', '#7a0202') }};
                    letter-spacing: 1px;
                    margin-bottom: 15px;
                    text-transform: uppercase;
                }
                #careers-allied-health .cah-subtitle {
                    font-size: 18px;
                    color: #2c3e50;
                    font-weight: 400;
                }
                #careers-allied-health .cah-row {
                    display: flex;
                    gap: 12px;
                    margin-bottom: 12px;
                }
                #careers-allied-health .cah-card {
                    padding: 18px 15px;
                    border: 2px solid transparent;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    text-align: center;
                    min-height: 80px;
                    font-weight: 600;
                    font-size: 14px;
                    line-height: 1.4;
                    transition: transform 0.2s ease, box-shadow 0.2s ease;
                    cursor: pointer;
                }
                #careers-allied-health .cah-card:hover {
                    transform: translateY(-3px);
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                }
                #careers-allied-health .cah-primary {
                    background-color: {{ brand('primary', '#7a0202') }};
                    color: #ffffff;
                }
                #careers-allied-health .cah-secondary {
                    background-color: {{ brand('accent', '#fbd13a') }};
                    color: #2c3e50;
                }
                #careers-allied-health .cah-light {
                    background-color: #ffffff;
                    color: #2c3e50;
                    border-color: {{ brand('primary', '#7a0202') }};
                }
                #careers-allied-health .cah-big {
                    flex: 3.5;
                }
                #careers-allied-health .cah-normal {
                    flex: 2.16;
                }
                #careers-allied-health .cah-row-3-inner {
                    display: flex;
                    gap: 12px;
                    width: 70%;
                    margin: 0 auto;
                }
                #careers-allied-health .cah-loading {
                    text-align: center;
                    padding: 40px 0;
                    color: {{ brand('primary', '#7a0202') }};
                }
                @media (max-width: 700px) {
                    #careers-allied-health .cah-row {
                        flex-wrap: wrap;
                    }
                    #careers-allied-health .cah-big,
                    #careers-allied-health .cah-normal {
                        flex: 1 1 calc(50% - 8px);
                        min-width: 150px;
                    }
                    #careers-allied-health .cah-row-3-inner {
                        flex-direction: column;
                        width: 90%;
                    }
                    #careers-allied-health .cah-main-title {
                        font-size: 26px;
                    }
                }
            </style>

            <div class="cah-header">
                {{-- h2 for the same reason as the GAHSC EDGE heading above. --}}
                <h2 class="cah-main-title">Careers After Allied Health</h2>
                <p class="cah-subtitle">Explore diverse career opportunities across the healthcare ecosystem.</p>
            </div>

            <div id="career-paths-container">
                <div class="cah-loading"><i class="bi bi-hourglass-split me-2"></i>Loading career paths...</div>
            </div>
        </div>
    </section>



    {{--latest-blogs--}}
    <section id="latest-blogs">
        <div class="container-fluid p-5 pt-3">
            <h2 class="fw-bold fze-4 main-font text-center text-capitalize">latest blogs</h2>
            {{-- A card-group stretches its cards to fill the row, so one or two posts
                 came out as a single enormous card. A grid keeps every post the same
                 readable width however many there are. --}}
            <div class="row g-3 justify-content-center mt-4 px-lg-5">
                @forelse($landingblogs as $blog)
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                <div class="card border-0 shadow-sm rounded-2 overflow-hidden w-100" style="background-color: #fff3e3;">
                    <a href="{{ route('blog-detail', $blog->id) }}" class="text-decoration-none">
                        <img loading="lazy" decoding="async" src="{{ asset('storage/' . $blog->blog_image) }}" class="card-img-top blogs-img" alt="{{ $blog->blog_title }}" title="{{ $blog->blog_content }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';" style="height: 25vh; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title font-500 main-font text-capitalize text-truncate">{{ $blog->blog_title }}</h5>
                            <p class="card-text main-font text-capitalize">{{ $blog->truncated_text }}</p>
                        </div>
                        <div class="card-footer">
                            <small class="opacity-75 main-font">{{ $blog->created_at->diffForHumans() }}</small>
                        </div>
                    </a>
                </div>
                </div>
                @empty
                {{-- Was a Bootstrap sample card with stock artwork and "Card title"
                     placeholder text, sitting on the live home page. Nothing
                     invented goes here: if there is no post yet, the section says so. --}}
                <div class="col-12 col-lg-8">
                    <div class="card border-0 shadow-sm rounded-2 text-center" style="background-color: #fff3e3;">
                        <div class="card-body p-4">
                            <p class="main-font fze-2 font-500 mb-2">No post yet</p>
                            <p class="main-font fze mb-0">Council news and guidance for students will appear here.</p>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
            <div class="d-flex justify-content-center align-items-center mt-5">
                @if($totalBlogs > 3)
                <a href="{{ route('blogs-listing') }}" class="btn shadow-none border-0 web-btn-2 px-4 py-2 fze font-500">View more<i class="fa-solid fa-plus ms-2"></i></a>
                @endif
            </div>
        </div>
    </section>

    {{--latest-blogs--}}

    <x-Footer />
    @section('extrajscdns')
    <script src="/lib/slick/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="/lib/swiper/11/swiper-bundle.min.js"></script>
    @endsection
    @section('extrajs')
    <script>
        function viewCareerPath(id) {
            window.location.href = '{{ route("career-path-detail", ["id" => "__ID__"]) }}'.replace('__ID__', id);
        }
        function viewAhaEdge(id) {
            window.location.href = '{{ route("aha-edge-path-detail", ["id" => "__ID__"]) }}'.replace('__ID__', id);
        }

        $(document).ready(function() {
            $('.gallery').slick({
                dots: false,
                infinite: true,
                speed: 300,
                arrows: false,
                autoplay: true,
                autoplaySpeed: 2000,
                slidesToShow: 1,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1,
                            infinite: true,
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
            $('.our-courses').slick({
                arrows: true,
                infinite: true,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            $('#trending-courses').find('.slick-next, .slick-prev').addClass('shadow-sm rounded-2');
            $(document).on('click', '#trending-courses .slick-arrow', function() {
                $(this).css({
                    'background-color': '{{ brand('accent', '#fbd13a') }}',
                    'border-color': '{{ brand('primary', '#7a0202') }}'
                }).siblings('.slick-arrow').css({
                    'background-color': '{{ brand('primary', '#7a0202') }}',
                    'border-color': '{{ brand('accent', '#fbd13a') }}'
                });
            });

            $('.videos').slick({
                dots: false,
                arrows: false,
                infinite: true,
                speed: 300,
                autoplay: true,
                autoplaySpeed: 2000,
                slidesToShow: 4,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: false
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            $('.recognition').slick({
                dots: false,
                arrows: false,
                infinite: true,
                speed: 300,
                autoplay: true,
                autoplaySpeed: 2000,
                slidesToShow: 4,
                slidesToScroll: 1,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: false
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            var swiper = new Swiper(".testimonials", {
                effect: "coverflow",
                grabCursor: true,
                slidesPerView: 1,
                breakpoints: { 576: { slidesPerView: 2 }, 992: { slidesPerView: 3 }, 1200: { slidesPerView: 4 } },
                loop: true,
                coverflowEffect: {
                    rotate: 50,
                    stretch: 0,
                    depth: 100,
                    modifier: 1,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
            });

            // The hero video is several megabytes. Download it only when the
            // visitor is on a screen and a connection that can take it;
            // otherwise show the still and leave their data alone.
            const heroVideoWanted = (() => {
                const c = navigator.connection || {};
                if (c.saveData) return false;
                if (/2g|slow-2g|3g/.test(c.effectiveType || '')) return false;
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return false;
                return window.matchMedia('(min-width: 768px)').matches;
            })();

            $.get('{{ route("fetch-landing-content") }}', (response) => {
                const content = response.length ?
                    response.map((item) => {
                        const LandingImg = '{{ asset("storage") }}/' + item.landing_videofile;
                        const poster = item.landing_poster ? '{{ asset("storage") }}/' + item.landing_poster : '';
                        const posterAttr = poster ? ` poster="${poster}"` : '';
                        const tagline = item.landing_videotagline || '';

                        // No poster and no video would leave the hero empty, so
                        // fall back to the video when there is no still to show.
                        if (!heroVideoWanted && poster) {
                            return `
                                <div class="card position-absolute top-0 start-0 w-100 h-100 border-0">
                                    <div class="card-body p-0">
                                        <img src="${poster}" class="w-100" alt="${tagline}" fetchpriority="high" decoding="async">
                                    </div>
                                </div>
                            `;
                        }

                        return `
                                <div class="card position-absolute top-0 start-0 w-100 h-100 border-0">
                                    <div class="card-body p-0">
                                        <video autoplay muted loop playsinline preload="metadata" id="main-video" class="w-100"${posterAttr}>
                                            <source src="${LandingImg}" type="video/mp4" title="${tagline}">
                                        </video>
                                    </div>
                                </div>
                            `;
                    }).join('') :
                    {!! brand_tenant() ? "''" : "'<p>No content found.</p>'" !!};

                $('#hero-media').html(content);
            }).fail(() => console.warn('Landing video could not be loaded.'));

            $.get('{{ route("fetch-landing-content") }}', (response) => {
                const content = response.length ?
                    response.map((item) => {

                        return `
                               <div class="container-fluid py-3">
                                    <h2 class="text-center second-font fw-bold fze-4 text-uppercase">${item.landing_headline}</h2>
                                </div>
                            `;
                    }).join('') :
                    {!! brand_tenant() ? "''" : "'<p>No content found.</p>'" !!};

                $('.welcome').html(content);
                // The admin's headline becomes the hero title.
                if (response.length && response[0].landing_headline) {
                    $('#hero-headline').text(response[0].landing_headline);
                }
            }).fail(() => console.warn('Landing headline could not be loaded.'));

            $.get('{{ route("fetch-landing-notice") }}', (response) => {
                const content = response.length ?
                    response.map((item) => {
                        const NoticeFile = '{{ asset("storage") }}/' + item.notice_file;
                        const badge = item.is_new
                            ? '<span class="badge bg-danger ms-2" style="font-size: 0.6rem;">NEW</span>'
                            : '';
                        return `
                                    <p class="py-2 px-2 rounded-2 mb-3 text-center" style="background-color: {{ brand('primary', '#7a0202') }};"><a href="${NoticeFile}" target="_blank" class="second-font fze">${item.notice_content}${badge}</a></p>
                            `;
                    }).join('') :
                    {!! brand_tenant() ? "''" : "'<p>No content found.</p>'" !!};

                const $track = $('.notice-body');
                const $viewport = $track.closest('.notice-scroll-viewport');
                // Reset, render one copy, then measure.
                $track.removeClass('is-animated').css('animation-duration', '').html(content);
                // Only auto-scroll when the notices actually overflow the box; otherwise
                // leave them static and fully visible (never vanishing). When they do
                // overflow, duplicate the content so the -50% loop is seamless.
                if (response.length && $track.prop('scrollHeight') > $viewport.height() + 4) {
                    const copyHeight = $track.prop('scrollHeight');
                    $track.html(content + content);
                    const seconds = Math.max(12, Math.round(copyHeight / 30)); // ~30px/sec
                    $track.css('animation-duration', seconds + 's').addClass('is-animated');
                }
            }).fail(() => {
                $('.notice-body').html('<p class="text-center main-font fze py-3 mb-0">Notices could not be loaded right now. Please refresh the page.</p>');
            });

            // Fetch and display latest notifications section (from latest_news table)
            // The header marquee ticker is populated by navbar.blade.php itself
            // Fetch and display career paths
            $.get('{{ route("fetch-career-paths") }}', (response) => {
                const container = $('#career-paths-container');
                if (response.length) {
                    const colors = ['cah-light', 'cah-secondary', 'cah-primary', 'cah-secondary', 'cah-secondary', 'cah-primary', 'cah-light', 'cah-primary', 'cah-light', 'cah-secondary'];
                    const sizes = ['cah-big', 'cah-normal', 'cah-normal', 'cah-normal', 'cah-normal', 'cah-big', 'cah-normal', 'cah-normal', 'cah-normal', 'cah-normal'];
                    let html = '';
                    let rowCards = [];
                    response.forEach((item, index) => {
                        const colorClass = colors[index % colors.length];
                        const sizeClass = sizes[index % sizes.length];
                        rowCards.push(`<div class="cah-card ${colorClass} ${sizeClass}" onclick="viewCareerPath(${item.id})" title="Click to view details">${item.title}</div>`);
                        if (rowCards.length === 4 || index === response.length - 1) {
                            const isLastRow = (index === response.length - 1);
                            const isShortRow = isLastRow && rowCards.length < 4;
                            const rowStyle = isShortRow ? ' style="justify-content: center;"' : '';
                            const innerWrapper = isShortRow
                                ? `<div class="cah-row-3-inner">${rowCards.join('')}</div>`
                                : rowCards.join('');
                            html += `<div class="cah-row"${rowStyle}>${innerWrapper}</div>`;
                            rowCards = [];
                        }
                    });
                    container.html(html);
                } else {
                    container.html('<p class="text-center text-muted fze py-4">No career paths available at this time.</p>');
                }
            }).fail(() => {
                $('#career-paths-container').html('<p class="text-center text-danger fze py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load career paths.</p>');
            });



            $.get('{{ route("fetch-landing-latest-news") }}', (response) => {
                const sectionContent = response.length ?
                    response.map((item) => {
                        const today = new Date(); today.setHours(0, 0, 0, 0);
                        const dateStr = item.new_until ? item.new_until.split('T')[0] : null;
                        const newUntil = dateStr ? new Date(dateStr.replace(/-/g, '/')) : null;
                        const showBadge = newUntil && newUntil >= today;
                        const badgeHtml = showBadge ? '<span class="badge bg-danger ms-2" style="font-size: 0.6rem;">NEW</span>' : '';
                        return `
                            <div class="d-flex align-items-center py-3 border-bottom latest-news-item">
                                <div class="me-3">
                                    <i class="fa-regular fa-bell fze-2" style="color: {{ brand('primary', '#7a0202') }};"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0 fze main-font">${badgeHtml}${item.news_content}</p>
                                    <small class="text-muted fze">${item.created_at ? new Date(item.created_at).toLocaleDateString('en-GB') : ''}</small>
                                </div>
                            </div>
                        `;
                    }).join('') :
                    '<p class="text-center text-muted fze py-3 mb-0"><i class="bi bi-info-circle me-2"></i>No notifications at this time.</p>';

                $('#latest-notifications-body').html(sectionContent);
            }).fail(() => {
                $('#latest-notifications-body').html('<p class="text-center text-muted fze py-3 mb-0">Notifications could not be loaded right now. Please refresh the page.</p>');
            });

            // ── Unique Visitor Tracking ──
            if (!getCookie('gahsc_visitor')) {
                $.get('{{ route("track-visitor") }}', function(response) {
                    if (response.status === 'success') {
                        setCookie('gahsc_visitor', '1', 1); // 1 day expiry
                        // Update the visitor counter in the footer
                        var count = response.count;
                        var digits = String(count).padStart(5, '0').split('');
                        $('#visitor-counter .visitor-digit').each(function(i) {
                            $(this).text(digits[i] || '0');
                        });
                    }
                }).fail(function() {
                    // Silently fail
                });
            }

            function setCookie(name, value, days) {
                var expires = '';
                if (days) {
                    var date = new Date();
                    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                    expires = '; expires=' + date.toUTCString();
                }
                document.cookie = name + '=' + (value || '') + expires + '; path=/; SameSite=Lax';
            }

            function getCookie(name) {
                var nameEQ = name + '=';
                var ca = document.cookie.split(';');
                for (var i = 0; i < ca.length; i++) {
                    var c = ca[i];
                    while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                    if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
                }
                return null;
            }

        });
    </script>
    @endsection
</x-DefaultLayout>
