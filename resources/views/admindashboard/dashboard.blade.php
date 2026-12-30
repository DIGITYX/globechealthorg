<x-DefaultLayout subheading="Admin" :panel="true">
    <section id="dashboard">
        <div class="row h-100">
            <div class="col-md-2">
                <nav class="navbar navbar-expand-lg bg-white shadow flex-column h-100 position-fixed" style="width: 16.6%; overflow-y:auto;">
                    <div class="container-fluid flex-column">
                        <a class="navbar-brand me-0" href="{{ route('admindashboard') }}">
                            <div class="d-flex justify-content-center align-items-center">
                                <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="main-logo" class="main-logo">
                            </div>
                            <div class="text-center mt-2"><x-org-name variant="panel" /></div>
                            <h4 class="text-center mt-2 mb-4 main-font fze fw-bold">Admin Panel</h4>
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse flex-column w-100" id="navbarSupportedContent">
                            <ul class="navbar-nav admin-navigation flex-column w-100">
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item-active mb-2">
                                    <a id="dasboard-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-columns-gap me-2"></i>
                                                dashboard
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="home-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-house-gear me-2"></i>
                                                home
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="footer-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-link-45deg me-2"></i>
                                                footer
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="navbar-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-list-ul me-2"></i>
                                                navbar
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="about-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-file-earmark-person me-2"></i>
                                                about us
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="academics-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-journal-bookmark me-2"></i>
                                                academics
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="academics-old-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-journal-code me-2"></i>
                                                academics old
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="academics-22-26-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-journal-code me-2"></i>
                                                academics 22-26
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="students-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-backpack3 me-2"></i>
                                                online student
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="old-students-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-duffle me-2"></i>
                                                old students
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="student-22-26-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-people me-2"></i>
                                                student 22-26
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="student-new-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-person-badge me-2"></i>
                                                new student documents
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="institutes-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-building-add me-2"></i>
                                                institute
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="pledge-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-hand-thumbs-up me-2"></i>
                                                pledge
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="enrollment-verification-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-patch-check me-2"></i>
                                                enrollment verification
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="students-multiple-courses-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-mortarboard me-2"></i>
                                                students multiple courses
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="wallet-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-wallet2 me-2"></i>
                                                wallet
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="audit-log-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-shield-lock me-2"></i>
                                                security &amp; audit log
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="employer-registration-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-building-add me-2"></i>
                                                employer registration
                                                <span class="badge bg-danger ms-2 d-none" id="employer-registration-nav-badge">0</span>
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="membership-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-people me-2"></i>
                                                membership
                                                <span class="badge bg-danger ms-2 d-none" id="membership-nav-badge">0</span>
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="donate-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-heart-fill me-2"></i>
                                                donate
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="online-exam-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-laptop me-2"></i>
                                                online exam
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="online-class-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-camera-video me-2"></i>
                                                online class
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="erp-fees-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-cash-coin me-2"></i>
                                                fees &amp; accounts
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <script>
            /* Phones/tablets: close the sidebar menu once a page is picked, so the content is visible. */
            document.addEventListener('click', function (e) {
                if (window.innerWidth >= 992) return;
                var picked = e.target.closest('.admin-navsubmenu-panel .list-group-item') ||
                    (function (link) { return link && !link.querySelector('.fa-angle-right') ? link : null; })(e.target.closest('.admin-navigation .nav-link'));
                if (!picked) return;
                var menu = document.querySelector('#dashboard > .row > .col-md-2 .navbar-collapse');
                if (menu && menu.classList.contains('show') && window.bootstrap) {
                    setTimeout(function closeAdminMenu() { bootstrap.Collapse.getOrCreateInstance(menu).hide(); }, 50);
                }
            });
            </script>
            <div class="col-md-10 position-relative" style="display:flex; flex-direction:column; height:100vh; overflow:hidden;">
                <nav class="navbar navbar-expand-lg bg-white shadow sticky-top">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <form class="d-flex" role="search" onsubmit="event.preventDefault(); document.getElementById('ps-open').click();">
                                    <input class="form-control me-2 main-font shadow-none" type="search" placeholder="Search students, centres, pages… (Ctrl+K)" aria-label="Search" readonly onfocus="this.blur(); document.getElementById('ps-open').click();" style="cursor:pointer; min-width:260px;">
                                    <button class="btn btn-outline-success shadow-none" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </form>
                            </ul>
                            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                                <li class="nav-item me-2">
                                    <x-notification-bell tone="plain" />
                                </li>
                                <li class="nav-item me-2">
                                    <div class="btn-group">
                                        <button class="btn border-0 shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-moon-stars-fill fze main-font"></i>
                                        </button>
                                        <ul class="dropdown-menu border-0 shadow-sm no-radius dropdown-menu-lg-end mt-3">
                                            <li><a class="dropdown-item main-font" href="javascript:void(0)" data-panel-theme-set="light"><i class="bi bi-brightness-high me-2"></i>Light</a></li>
                                            <li><a class="dropdown-item main-font" href="javascript:void(0)" data-panel-theme-set="dark"><i class="bi bi-moon-stars-fill me-2"></i>Dark</a></li>
                                            <li><a class="dropdown-item main-font" href="javascript:void(0)" data-panel-theme-set="auto"><i class="bi bi-brilliance me-2"></i>Auto</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <div class="btn-group">
                                        <button class="btn border-0 shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="profile-logo" class="profile-logo shadow-sm rounded-2">
                                        </button>
                                        <ul class="dropdown-menu border-0 shadow-sm no-radius dropdown-menu-lg-end mt-2">
                                            <li><a class="dropdown-item text-capitalize main-font" href="javascript:void(0)"><i class="bi bi-person-bounding-box me-2"></i>Profile setting</a></li>
                                            <li><a class="dropdown-item text-capitalize main-font" href="{{ route('admin-password-change') }}" target="_blank"><i class="bi bi-pass-fill me-2"></i>change password</a></li>
                                            <li>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <p class="dropdown-item">
                                                        <button type="submit" class="btn border-0 shadow-none text-capitalize main-font p-0"><i class="bi bi-power me-2"></i>Logout</button>
                                                    </p>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <div class="p-3" style="flex:1; overflow-y:auto;">
                    <div class="card border-0 no-radius h-100">
                        <div class="card-body">
                            <div class="card border-0 h-100" style="background-color: #FFF9F9;">
                                {{-- Only the overview shows on load; every other section stays hidden
                                     until its menu item opens it (no flash of all sections on refresh). --}}
                                <style>#dashboard .all-details > :not(.dashboard-view-data) { display: none; }</style>
                                <div class="card-body all-details">
                                    <div class="dashboard-view-data">
                                        @include('admindashboard.partials.overview')
                                    </div>
                                    <div class="audit-log-admin-view-data" style="display:none;">
                                        <p class="text-muted text-center fze py-5"><i class="bi bi-hourglass-split me-2"></i>Loading audit logs...</p>
                                    </div>
                                    <div class="audit-log-center-view-data" style="display:none;">
                                        <p class="text-muted text-center fze py-5"><i class="bi bi-hourglass-split me-2"></i>Loading audit logs...</p>
                                    </div>
                                    <div class="about-content-main-view" style="display:none;"></div>
                                    <div class="footer-content-main-view" style="display:none;"></div>
                                    <div class="navbar-content-main-view" style="display:none;"></div>
                                    <div class="landing-content-view-data">
                                        <div class="container-fluid">
                                            <div class="d-flex justify-content-center align-items-center w-100">
                                                <form id="landing-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="landing-content-view-data-form-result"></div>
                                                    <div class="mb-3">
                                                        <label for="website-headline" class="form-label fze main-font font-500">Headline</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="website-headline" name="website-headline">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="website-video-tagline" class="form-label fze main-font font-500">Video Tagline</label>
                                                        <textarea class="form-control shadow-none fze main-font" id="website-video-tagline" rows="3" name="website-video-tagline"></textarea>
                                                    </div>
                                                    <div class="mb-5">
                                                        <label for="website-video" class="form-label fze main-font font-500">Video <small class="text-muted">(mp4 / avi / mkv, max 40 MB)</small></label>
                                                        <input class="form-control shadow-none fze main-font" type="file" id="website-video" name="website-video" accept=".mp4,.avi,.mkv">
                                                    </div>
                                                    <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                                </form>
                                            </div>

                                            {{-- Current Saved Landing Content --}}
                                            <div class="card border-0 shadow-sm mt-4">
                                                <div class="card-header" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-eye me-2"></i>current saved landing content</h5>
                                                </div>
                                                <div class="card-body" id="landing-content-preview-body">
                                                    <p class="text-muted fze text-center mb-0"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="campus-images-content-view-data">
                                        <div class="container-fluid">
                                            <form id="campus-images-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="campus-images-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-campus-images-tagline" class="form-label fze main-font font-500">Campus Images Tagline</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-campus-images-tagline" rows="3" name="website-campus-images-tagline"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-campus-images" class="form-label fze main-font font-500">Campus Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-campus-images" name="website-campus-images" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-result-images-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="campus-images-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-2 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-5" style="color:{{ brand('primary', '#7a0202') }};">Campus img tagline</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">Campus img</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="notices-content-view-data">
                                        <div class="container-fluid">
                                            <form id="notices-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2" enctype="multipart/form-data">
                                                @csrf
                                                <div class="notices-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-notices-content" class="form-label fze main-font font-500">Notices Content</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-notices-content" rows="3" name="website-notices-content"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-notices-file" class="form-label fze main-font font-500">Notices File</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-notices-file" name="website-notices-file" accept=".pdf">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-notices-new-until" class="form-label fze main-font font-500">Show "New" Badge Until <span class="text-danger">*</span></label>
                                                    <input class="form-control shadow-none fze main-font datepicker" type="text" placeholder="dd/mm/yyyy" maxlength="10" id="website-notices-new-until" name="website-notices-new-until" required>
                                                    <small class="text-muted fze">Badge shows until this date. Removed automatically the next day.</small>
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-result-notice-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="notices-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-2 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">Notice content</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">Notice file</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">New Until</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Latest News Section --}}
                                    <div class="latest-news-view-data">
                                        <div class="container-fluid">
                                            <p class="fze main-font text-muted mb-3"><i class="bi bi-info-circle me-2"></i>These notifications also power the landing page strip and the website's Media &rarr; Latest News &amp; Announcements page — add, edit, deactivate or delete them here once.</p>
                                            <form id="latest-news-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="latest-news-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="news-content" class="form-label fze main-font font-500">Latest Notification</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="news-content" rows="3" name="news-content" placeholder="Enter notification text..."></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="news-new-until" class="form-label fze main-font font-500">Show "New" Badge Until</label>
                                                    <input class="form-control shadow-none fze main-font datepicker" type="text" placeholder="dd/mm/yyyy" maxlength="10" id="news-new-until" name="news-new-until">
                                                    <small class="text-muted fze">Badge shows until this date. Removed automatically the next day.</small>
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-result-latest-news-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="latest-news-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-1 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-4" style="color:{{ brand('primary', '#7a0202') }};">Notification</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">New Badge Until</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Update Latest News Modal --}}
                                    <div class="modal fade" id="update-latest-news-modal" tabindex="-1" aria-labelledby="updateLatestNewsModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header" style="background-color:#ffcbc8;">
                                                    <h5 class="modal-title main-font fw-bold fze" id="updateLatestNewsModalLabel"><i class="bi bi-pencil-square me-2"></i>Update Notification</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="update-latest-news-modal-form">
                                                        @csrf
                                                        <input type="hidden" id="update-news-id" name="update-news-id">
                                                        <div class="update-latest-news-modal-result mb-3"></div>
                                                        <div class="mb-3">
                                                            <label for="update-news-content" class="form-label fze main-font font-500">Notification Content</label>
                                                            <textarea class="form-control shadow-none fze main-font" id="update-news-content" name="update-news-content" rows="3" placeholder="Enter notification text..."></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="update-news-new-until" class="form-label fze main-font font-500">Show "New" Badge Until</label>
                                                            <input class="form-control shadow-none fze main-font datepicker" type="text" placeholder="dd/mm/yyyy" maxlength="10" id="update-news-new-until" name="update-news-new-until">
                                                            <small class="text-muted fze">Badge shows until this date. Removed automatically the next day.</small>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fze main-font font-500">Status</label>
                                                            <select class="form-select shadow-none fze main-font" id="update-news-is-active" name="update-news-is-active">
                                                                <option value="1">Active</option>
                                                                <option value="0">Inactive</option>
                                                            </select>
                                                        </div>
                                                        <button type="submit" class="btn web-btn-2 px-3 py-2 fze"><i class="bi bi-save me-2"></i>Update</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="courses-content-view-data">
                                        <div class="container-fluid">
                                            <form id="courses-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2" enctype="multipart/form-data">
                                                @csrf
                                                <div class="courses-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-course-title" class="form-label fze main-font font-500">Card Title <small class="text-muted">(shown on the card and the detail page)</small></label>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="website-course-title" name="website-course-title" maxlength="255">
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="website-course-link" class="form-label fze main-font font-500">Link to Course <small class="text-muted">(fills duration, eligibility, syllabus)</small></label>
                                                        <select class="form-select shadow-none fze main-font" id="website-course-link" name="website-course-link">
                                                            <option value="">Not linked</option>
                                                            @foreach($courseView->sortBy('academic_course_name') as $linkableCourse)
                                                                <option value="{{ $linkableCourse->id }}">{{ $linkableCourse->academic_course_name }}@if($linkableCourse->academic_course_short_name) ({{ $linkableCourse->academic_course_short_name }})@endif</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label for="website-course-order" class="form-label fze main-font font-500">Order</label>
                                                        <input type="number" class="form-control shadow-none fze main-font" id="website-course-order" name="website-course-order" value="0" min="0" max="9999">
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label for="website-course-visible" class="form-label fze main-font font-500">Show on site</label>
                                                        <select class="form-select shadow-none fze main-font" id="website-course-visible" name="website-course-visible">
                                                            <option value="1">Yes</option>
                                                            <option value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-course-about" class="form-label fze main-font font-500">About Course <small class="text-muted">(Header)</small></label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-course-about" rows="2" name="website-course-about"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-course-description" class="form-label fze main-font font-500">Course Description <small class="text-muted">(Detailed)</small></label>
                                                    <div id="website-course-description-editor" style="min-height: 150px;"></div>
                                                    <input type="hidden" id="website-course-description" name="website-course-description">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-course-image-tags" class="form-label fze main-font font-500">Course Image Tags</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-course-image-tags" rows="3" name="website-course-image-tags"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-course-image" class="form-label fze main-font font-500">Course Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-course-image" name="website-course-image" accept=".png,.jpg,.jpeg">
                                                    <small class="text-muted fze">Recommended: 800x400 px | Max size: 2 MB | Formats: PNG, JPG, JPEG</small>
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-result-courses-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="courses-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-1 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-4" style="color:{{ brand('primary', '#7a0202') }};">card title</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">course image</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">course image tags</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="youtube-videos-content-view-data">
                                        <div class="container-fluid">
                                            <form id="youtube-videos-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="youtube-videos-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-youtube-videos-images-tags" class="form-label fze main-font font-500">Videos Image Tags</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-youtube-videos-images-tags" rows="3" name="website-youtube-videos-images-tags"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-youtube-videos-url" class="form-label fze main-font font-500">Videos Url</label>
                                                    <input class="form-control shadow-none fze main-font" id="website-youtube-videos-url" name="website-youtube-videos-url">
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-video-image" class="form-label fze main-font font-500">Videos Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-video-image" name="website-video-image" accept=".png,.jpg,.jpeg">
                                                    <small class="text-muted fze">Max size: 500 KB | Formats: PNG, JPG, JPEG</small>
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-youtube-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="youtube-videos-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-2 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">image tags</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">video URL</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">image</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="placement-partners-content-view-data">
                                        <div class="container-fluid">
                                            <form id="placement-partners-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="placement-partners-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-partner-name" class="form-label fze main-font font-500">Partner name</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-partner-name" rows="3" name="website-partner-name"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-partner-image" class="form-label fze main-font font-500">Partner Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-partner-image" name="website-partner-image" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-placement-partners-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="placement-partners-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-2 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-5" style="color:{{ brand('primary', '#7a0202') }};">partner name</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">partner image</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="membership-images-content-view-data">
                                        <div class="container-fluid">
                                            <form id="membership-images-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="membership-images-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-member-name" class="form-label fze main-font font-500">Member name</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-member-name" rows="3" name="website-member-name"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-member-image" class="form-label fze main-font font-500">Member Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-member-image" name="website-member-image" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-member-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="membership-images-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-2 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-5" style="color:{{ brand('primary', '#7a0202') }};">member name</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">member image</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="testimonials-content-view-data">
                                        <div class="container-fluid">
                                            {{-- Reviews students and centres wrote themselves. They only reach
                                                 the website when the office approves one here. --}}
                                            <div class="card shadow-sm bg-transparent mb-3">
                                                <div class="card-body">
                                                    <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                                        <h3 class="fze main-font fw-bold mb-0 me-auto" style="color:{{ brand('primary', '#7a0202') }};">Reviews from students &amp; centres</h3>
                                                        <select id="review-status-filter" class="form-select form-select-sm w-auto fze">
                                                            <option value="pending">Waiting for approval</option>
                                                            <option value="approved">On the website</option>
                                                            <option value="rejected">Not used</option>
                                                        </select>
                                                        <button type="button" id="reviews-reload" class="btn btn-sm btn-outline-secondary fze"><i class="bi bi-arrow-clockwise"></i></button>
                                                    </div>
                                                    <p class="fze text-muted mb-2" id="reviews-counts"></p>
                                                    <div class="reviews-result"></div>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0 fze">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">From</th>
                                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course / Centre</th>
                                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Review</th>
                                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Rating</th>
                                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="reviews-tbody"><tr><td colspan="6" class="text-center text-muted py-3 fze">Loading…</td></tr></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <form id="testimonials-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2" enctype="multipart/form-data">
                                                @csrf
                                                <div class="testimonials-content-view-data-form-result"></div>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label for="testimonial-name" class="form-label fze main-font font-500">Name</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="testimonial-name" name="testimonial-name">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="testimonial-designation" class="form-label fze main-font font-500">Designation / Course</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="testimonial-designation" name="testimonial-designation">
                                                    </div>
                                                    <div class="col-md-8">
                                                        <label for="testimonial-review" class="form-label fze main-font font-500">Review</label>
                                                        <textarea class="form-control shadow-none fze main-font" id="testimonial-review" name="testimonial-review" rows="3"></textarea>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label for="testimonial-rating" class="form-label fze main-font font-500">Rating</label>
                                                        <select class="form-select shadow-none fze main-font" id="testimonial-rating" name="testimonial-rating">
                                                            <option value="5">5 &#9733;&#9733;&#9733;&#9733;&#9733;</option>
                                                            <option value="4">4 &#9733;&#9733;&#9733;&#9733;&#9734;</option>
                                                            <option value="3">3 &#9733;&#9733;&#9733;&#9734;&#9734;</option>
                                                            <option value="2">2 &#9733;&#9733;&#9734;&#9734;&#9734;</option>
                                                            <option value="1">1 &#9733;&#9734;&#9734;&#9734;&#9734;</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label for="testimonial-image" class="form-label fze main-font font-500">Photo <small class="text-muted">(optional)</small></label>
                                                        <input type="file" class="form-control shadow-none fze main-font" id="testimonial-image" name="testimonial-image" accept=".png,.jpg,.jpeg">
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze mt-3">Add Testimonial</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-testimonials-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="testimonials-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Designation</th>
                                                                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Review</th>
                                                                    <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Rating</th>
                                                                    <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Photo</th>
                                                                    <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="blogs-content-view-data">
                                        <div class="container-fluid">
                                            <form id="blogs-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="blogs-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-blog-title" class="form-label fze main-font font-500">Blog title</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-blog-title" rows="3" name="website-blog-title"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-blog-content" class="form-label fze main-font font-500">Blog Content</label>
                                                    <div id="website-blog-content-editor" style="min-height: 150px;"></div>
                                                    <input type="hidden" id="website-blog-content" name="website-blog-content">
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-blog-image" class="form-label fze main-font font-500">Blog Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-blog-image" name="website-blog-image" accept=".png,.jpg,.jpeg">
                                                    <small class="text-muted fze">Max size: 500 KB | Formats: PNG, JPG, JPEG</small>
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-blogs-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="blogs-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-2 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">blog title</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">blog content</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">blog image</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="academics-old-department-add-view" style="display:none;">
                                        @include('components.academics-old-department-add')
                                    </div>
                                    <div class="academics-old-course-add-view" style="display:none;">
                                        @include('components.academics-old-course-add')
                                    </div>
                                    <div class="academics-old-view-course-view" style="display:none;">
                                        @include('components.academics-old-view-course')
                                    </div>
                                    <div class="academics-old-batch-schedule-view" style="display:none;">
                                        @include('components.academics-old-batch-schedule')
                                    </div>
                                    <div class="academics-old-session-view" style="display:none;">
                                        @include('components.academics-old-session')
                                    </div>
                                    <div class="academics-old-occupied-view" style="display:none;">
                                        @include('components.academics-old-occupied')
                                    </div>
                                    <div class="academics-old-exam-held-view" style="display:none;">
                                        @include('components.academics-old-exam-held')
                                    </div>
                                    <div class="academics-old-center-fee-add-view" style="display:none;">
                                        @include('components.academics-old-center-fee-add')
                                    </div>
                                    <div class="academics-old-center-fee-view-view" style="display:none;">
                                        @include('components.academics-old-center-fee-view')
                                    </div>
                                    <div class="academics-old-document-fee-view" style="display:none;">
                                        @include('components.academics-old-document-fee')
                                    </div>
                                    <div class="academics-22-26-document-fee-view" style="display:none;">
                                        @include('components.academics-22-26-document-fee')
                                    </div>
                                    <div class="academics-new-document-fee-view" style="display:none;">
                                        @include('components.academics-new-document-fee')
                                    </div>
                                    <div class="academics-22-26-department-add-view" style="display:none;">
                                        @include('components.academics-22-26-department-add')
                                    </div>
                                    <div class="academics-22-26-course-add-view" style="display:none;">
                                        @include('components.academics-22-26-course-add')
                                    </div>
                                    <div class="academics-22-26-view-course-view" style="display:none;">
                                        @include('components.academics-22-26-view-course')
                                    </div>
                                    <div class="academics-22-26-batch-schedule-view" style="display:none;">
                                        @include('components.academics-22-26-batch-schedule')
                                    </div>
                                    <div class="academics-22-26-session-view" style="display:none;">
                                        @include('components.academics-22-26-session')
                                    </div>
                                    <div class="academics-22-26-occupied-view" style="display:none;">
                                        @include('components.academics-22-26-occupied')
                                    </div>
                                    <div class="academics-22-26-exam-held-view" style="display:none;">
                                        @include('components.academics-22-26-exam-held')
                                    </div>
                                    <div class="academics-22-26-center-fee-add-view" style="display:none;">
                                        @include('components.academics-22-26-center-fee-add')
                                    </div>
                                    <div class="academics-22-26-center-fee-view-view" style="display:none;">
                                        @include('components.academics-22-26-center-fee-view')
                                    </div>
                                    <div class="career-path-content-view-data">
                                        <div class="container-fluid">
                                            <form id="career-path-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="career-path-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="career-path-title" class="form-label fze main-font font-500">Career Path Title</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="career-path-title" rows="2" name="career-path-title" placeholder="e.g. MEDICAL LABORATORY TECHNOLOGIST"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="career-path-content" class="form-label fze main-font font-500">Full Content <small class="text-muted">(shown when clicked)</small></label>
                                                    <div id="career-path-content-editor" style="min-height: 150px;"></div>
                                                    <input type="hidden" id="career-path-content" name="career-path-content">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-career-path-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="career-path-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-1 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">title</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">content</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">Show on Site</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="aha-edge-content-view-data">
                                        <div class="container-fluid">
                                            {{-- Separate AHA Edge Section Image Upload --}}
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-image me-2"></i>AHA Edge Section Image</h5>
                                                    <small class="text-muted fze">This image appears only on the 2nd box of row 1 on the landing page.</small>
                                                </div>
                                            </div>
                                            <form id="aha-edge-image-form" class="w-100 p-3 border shadow-sm rounded-2 mb-4" enctype="multipart/form-data">
                                                @csrf
                                                <div class="aha-edge-image-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="aha-edge-image-input" class="form-label fze main-font font-500">Upload AHA Edge Image <small class="text-muted">(PNG/JPG, max 2 MB, max 150x180 px)</small></label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="aha-edge-image-input" name="aha-edge-image-input" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <div id="aha-edge-image-preview" class="mb-3"></div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Upload Image</button>
                                            </form>

                                            {{-- AHA Edge Entries (Title + Sub Text + Content) --}}
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-card-text me-2"></i>AHA Edge Entries</h5>
                                                    <small class="text-muted fze">Each entry has a title, short description, and full content (shown when clicked).</small>
                                                </div>
                                            </div>
                                            <form id="aha-edge-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="aha-edge-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="aha-edge-title" class="form-label fze main-font font-500">AHA Edge Title</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="aha-edge-title" rows="2" name="aha-edge-title" placeholder="e.g. 40+ Years of Apollo Legacy"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="aha-edge-short-desc" class="form-label fze main-font font-500">Short Description <small class="text-muted">(sub text)</small></label>
                                                    <textarea class="form-control shadow-none fze main-font" id="aha-edge-short-desc" rows="2" name="aha-edge-short-desc" placeholder="e.g. Backed by Asia's largest integrated healthcare group."></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="aha-edge-content" class="form-label fze main-font font-500">Full Content <small class="text-muted">(shown when clicked)</small></label>
                                                    <div id="aha-edge-content-editor" style="min-height: 150px;"></div>
                                                    <input type="hidden" id="aha-edge-content" name="aha-edge-content">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card shadow-sm bg-transparent mt-3">
                                                <div class="card-body p-0">
                                                    <div class="show-aha-edge-content-view-data px-2"></div>
                                                    <div class="table-responsive">
                                                        <table id="aha-edge-content-view-data-table" class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze col-md-1 text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr. No.</th>
                                                                    <th class="text-capitalize fze text-center col-md-3" style="color:{{ brand('primary', '#7a0202') }};">title</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">content</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">Show on Site</th>
                                                                    <th class="text-capitalize fze text-center col-md-2" style="color:{{ brand('primary', '#7a0202') }};">action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="admin-info-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-info-circle me-2"></i>Admin Info</h5>
                                                    <small class="text-muted fze">Manage contact details, address, social links used across ID cards, admit cards, syllabus, datesheet, certificates and other documents.</small>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="form-check form-switch mb-0 me-3">
                                                    <input class="form-check-input" type="checkbox" id="admin-info-toggle" role="switch" style="width:3rem;height:1.5rem;cursor:pointer;">
                                                    <label class="form-check-label fze main-font ms-2 fw-bold" for="admin-info-toggle">Use dynamic data on documents</label>
                                                </div>
                                                <small class="text-muted fze">When ON, documents will use the data below. When OFF, static/hardcoded defaults will be shown.</small>
                                            </div>
                                            <form id="admin-info-form" class="w-100 p-3 border shadow-sm rounded-2 mb-4">
                                                @csrf
                                                <div class="admin-info-form-result mb-3"></div>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label for="admin-info-address" class="form-label fze main-font font-500">Address <small class="text-muted">(Registered Office)</small></label>
                                                        <textarea class="form-control shadow-none fze main-font" id="admin-info-address" name="address" rows="2" placeholder="Full office address..."></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="admin-info-phone" class="form-label fze main-font font-500">Phone No.</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="admin-info-phone" name="phone" placeholder="+91 12345 67890">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="admin-info-email" class="form-label fze main-font font-500">Email</label>
                                                        <input type="email" class="form-control shadow-none fze main-font" id="admin-info-email" name="email" placeholder="info@example.com">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="admin-info-website" class="form-label fze main-font font-500">Website</label>
                                                        <input type="url" class="form-control shadow-none fze main-font" id="admin-info-website" name="website" placeholder="https://www.example.com">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="admin-info-emergency" class="form-label fze main-font font-500">Emergency Contact</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="admin-info-emergency" name="emergency_contact" placeholder="+91 98765 43210">
                                                    </div>
                                                </div>
                                                <hr>
                                                <h6 class="main-font fw-bold fze text-capitalize mb-3"><i class="bi bi-share me-2"></i>Social Media Links</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-3">
                                                        <label for="admin-info-facebook" class="form-label fze main-font font-500"><i class="bi bi-facebook me-1"></i>Facebook</label>
                                                        <input type="url" class="form-control shadow-none fze main-font" id="admin-info-facebook" name="facebook" placeholder="https://facebook.com/...">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="admin-info-twitter" class="form-label fze main-font font-500"><i class="bi bi-twitter-x me-1"></i>Twitter / X</label>
                                                        <input type="url" class="form-control shadow-none fze main-font" id="admin-info-twitter" name="twitter" placeholder="https://twitter.com/...">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="admin-info-instagram" class="form-label fze main-font font-500"><i class="bi bi-instagram me-1"></i>Instagram</label>
                                                        <input type="url" class="form-control shadow-none fze main-font" id="admin-info-instagram" name="instagram" placeholder="https://instagram.com/...">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="admin-info-linkedin" class="form-label fze main-font font-500"><i class="bi bi-linkedin me-1"></i>LinkedIn</label>
                                                        <input type="url" class="form-control shadow-none fze main-font" id="admin-info-linkedin" name="linkedin" placeholder="https://linkedin.com/...">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="admin-info-youtube" class="form-label fze main-font font-500"><i class="bi bi-youtube me-1"></i>YouTube</label>
                                                        <input type="url" class="form-control shadow-none fze main-font" id="admin-info-youtube" name="youtube" placeholder="https://youtube.com/...">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="admin-info-thread" class="form-label fze main-font font-500"><i class="bi bi-threads me-1"></i>Threads</label>
                                                        <input type="url" class="form-control shadow-none fze main-font" id="admin-info-thread" name="thread" placeholder="https://threads.net/...">
                                                    </div>
                                                </div>
                                                <hr>
                                                <h6 class="main-font fw-bold fze text-capitalize mb-2"><i class="bi bi-clock me-2"></i>Office Hours <small class="text-muted fw-normal text-lowercase">(shown on the Contact Us page — each day can differ. Tick <b class="text-uppercase">closed</b> for a day the office stays shut, e.g. Sunday.)</small></h6>
                                                <style>
                                                    /* One row per day: the day name keeps a fixed width, the two
                                                       time inputs share the rest of the row, and the Closed switch
                                                       sits at the end — nothing can overlap on narrow screens. */
                                                    #admin-info-hours .admin-hours-row { background-color: #fffdf8; }
                                                    #admin-info-hours .admin-hours-day { flex: 0 0 92px; }
                                                    #admin-info-hours .admin-hours-time { flex: 1 1 0; min-width: 0; }
                                                    #admin-info-hours .admin-hours-closed-box { flex: 0 0 auto; }
                                                    #admin-info-hours .admin-hours-row.is-closed { background-color: #f1f1f1; }
                                                    #admin-info-hours .admin-hours-row.is-closed .admin-hours-time { opacity: .5; }
                                                    @media (max-width: 575.98px) {
                                                        #admin-info-hours .admin-hours-day { flex: 1 1 100%; }
                                                    }
                                                </style>
                                                <div class="row g-2" id="admin-info-hours">
                                                    @foreach (\App\Models\AdminInfo::OFFICE_DAYS as $officeDay)
                                                    <div class="col-12 col-lg-6">
                                                        <div class="admin-hours-row d-flex flex-wrap align-items-center gap-2 border rounded-2 px-2 py-2">
                                                            <span class="admin-hours-day fze main-font fw-bold text-capitalize">{{ $officeDay }}</span>
                                                            <div class="d-flex align-items-center gap-1 flex-grow-1" style="min-width:0;">
                                                                <input type="time" class="form-control form-control-sm shadow-none fze main-font admin-hours-time" id="admin-info-hours-{{ $officeDay }}-open" name="office_hours[{{ $officeDay }}][open]" aria-label="{{ $officeDay }} opening time">
                                                                <span class="fze text-muted">to</span>
                                                                <input type="time" class="form-control form-control-sm shadow-none fze main-font admin-hours-time" id="admin-info-hours-{{ $officeDay }}-close" name="office_hours[{{ $officeDay }}][close]" aria-label="{{ $officeDay }} closing time">
                                                            </div>
                                                            <div class="form-check form-switch admin-hours-closed-box d-flex align-items-center gap-1 mb-0 ps-0">
                                                                <input class="form-check-input ms-0 mt-0 admin-hours-closed" type="checkbox" role="switch" id="admin-info-hours-{{ $officeDay }}-closed" name="office_hours[{{ $officeDay }}][closed]" value="1" style="cursor:pointer;">
                                                                <label class="form-check-label fze main-font font-500 mb-0" for="admin-info-hours-{{ $officeDay }}-closed" style="cursor:pointer;">Closed</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>

                                                <hr>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <h6 class="main-font fw-bold fze text-capitalize mb-0"><i class="bi bi-question-circle me-2"></i>FAQ <small class="text-muted fw-normal text-lowercase">(shown on the Contact Us page)</small></h6>
                                                    <button type="button" class="btn web-btn-2 shadow-none btn-sm fze px-3" id="admin-info-add-faq"><i class="bi bi-plus-lg me-1"></i>Add FAQ</button>
                                                </div>
                                                <div id="admin-info-faqs" class="d-flex flex-column gap-2"></div>
                                                <small class="text-muted fze d-block" id="admin-info-faqs-empty">No FAQ added yet.</small>

                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze mt-3"><i class="bi bi-save me-2"></i>Save Admin Info</button>
                                            </form>
                                            {{-- Preview card showing what will be used on documents --}}
                                            <div class="card border-0 shadow-sm mt-3">
                                                <div class="card-header" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-eye me-2"></i>Current Saved Info</h5>
                                                </div>
                                                <div class="card-body" id="admin-info-preview-body">
                                                    <p class="text-muted fze text-center mb-0"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="contact-messages-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                                                    <div>
                                                        <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-envelope me-2"></i>Contact Messages</h5>
                                                        <small class="text-muted fze">Messages submitted through "Send Us a Message" on the Contact Us page.</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge bg-danger fze" id="contact-messages-unread-count">0 unread</span>
                                                        <button type="button" class="btn web-btn-2 shadow-none btn-sm fze px-3" id="contact-messages-refresh"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="contact-messages-result mb-3"></div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Received</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">From</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Topic</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Message</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="contact-messages-body">
                                                        <tr><td colspan="7" class="text-center fze text-muted py-4">Open this menu to load messages.</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            {{-- What people asked the site assistant. The unanswered ones
                                                 are the point: they are what the site keeps failing to
                                                 explain. No name, email or enrollment number is kept. --}}
                                            <div class="card border-0 shadow-sm mt-4">
                                                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color:#ffcbc8;">
                                                    <div>
                                                        <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-chat-dots me-2"></i>Questions asked on the site</h5>
                                                        <small class="text-muted fze">Put to the assistant at the bottom of every public page.</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <select id="assistant-status-filter" class="form-select form-select-sm shadow-none fze" style="width:auto;">
                                                            <option value="unanswered">Not answered</option>
                                                            <option value="">All questions</option>
                                                            <option value="answered">Answered</option>
                                                        </select>
                                                        <button type="button" class="btn web-btn-2 shadow-none btn-sm fze px-3" id="assistant-reload"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <p class="fze text-muted mb-2" id="assistant-counts"></p>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover align-middle mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Asked</th>
                                                                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Question</th>
                                                                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Topic</th>
                                                                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Answered</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="assistant-tbody">
                                                                <tr><td colspan="6" class="text-center fze text-muted py-3">Loading…</td></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="careers-content-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                                                    <div>
                                                        <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-briefcase me-2"></i>Careers</h5>
                                                        <small class="text-muted fze">Job openings shown on the Careers page. Only published jobs are visible to visitors.</small>
                                                    </div>
                                                    <button type="button" class="btn web-btn-2 shadow-none btn-sm fze px-3" id="career-job-reset"><i class="bi bi-plus-lg me-1"></i>New Job</button>
                                                </div>
                                            </div>
                                            <div class="career-job-form-result mb-3"></div>
                                            <form id="career-job-form" class="w-100 p-3 border shadow-sm rounded-2 mb-4">
                                                <input type="hidden" id="career-job-id" value="">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fze main-font font-500" for="career-job-title">Job title <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="career-job-title" maxlength="150" placeholder="e.g. Staff Nurse">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fze main-font font-500" for="career-job-organization">Organization <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="career-job-organization" maxlength="150" placeholder="{{ org_name('Globe Allied Healthcare Skill Council') }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fze main-font font-500" for="career-job-location">Location <span class="text-danger">*</span></label>
                                                        <select class="form-select shadow-none fze main-font" id="career-job-location">
                                                            <option value="">Select location</option>
                                                            @foreach (\App\Models\CareerJob::LOCATIONS as $careerLocation)
                                                            <option value="{{ $careerLocation }}">{{ $careerLocation }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fze main-font font-500" for="career-job-type">Job type <span class="text-danger">*</span></label>
                                                        <select class="form-select shadow-none fze main-font" id="career-job-type">
                                                            <option value="">Select job type</option>
                                                            @foreach (\App\Models\CareerJob::JOB_TYPES as $careerJobType)
                                                            <option value="{{ $careerJobType }}">{{ $careerJobType }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fze main-font font-500" for="career-job-experience">Experience</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="career-job-experience" maxlength="100" placeholder="1–3 years / Fresher welcome">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fze main-font font-500" for="career-job-salary">Salary</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="career-job-salary" maxlength="100" placeholder="₹ 18,000 – 28,000 / As per norms">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fze main-font font-500" for="career-job-posted">Posted on</label>
                                                        <input type="date" class="form-control shadow-none fze main-font" id="career-job-posted">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fze main-font font-500 d-block">Visibility</label>
                                                        <div class="border rounded-2 px-2 py-1" style="background-color:#fffdf8;">
                                                            <div class="form-check form-switch mb-1">
                                                                <input class="form-check-input" type="checkbox" role="switch" id="career-job-own" style="cursor:pointer;">
                                                                <label class="form-check-label fze main-font font-500" for="career-job-own" style="cursor:pointer;">{{ org_short('GAHSC') }} opening</label>
                                                                <div><small class="text-muted fze">Off = posted for a partner organization.</small></div>
                                                            </div>
                                                            <div class="form-check form-switch mb-0">
                                                                <input class="form-check-input" type="checkbox" role="switch" id="career-job-active" checked style="cursor:pointer;">
                                                                <label class="form-check-label fze main-font font-500" for="career-job-active" style="cursor:pointer;">Published</label>
                                                                <div><small class="text-muted fze">Untick to save as a draft — drafts are hidden from the Careers page. You can also publish later from the table.</small></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label fze main-font font-500" for="career-job-description">About the role</label>
                                                        <textarea class="form-control shadow-none fze main-font" id="career-job-description" rows="2" maxlength="2000" placeholder="Short description shown on the job card and details."></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fze main-font font-500" for="career-job-responsibilities">Responsibilities <small class="text-muted">(one per line)</small></label>
                                                        <textarea class="form-control shadow-none fze main-font" id="career-job-responsibilities" rows="3" maxlength="4000" placeholder="Plan and monitor class schedules&#10;Coordinate with study centres"></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fze main-font font-500" for="career-job-requirements">Requirements <small class="text-muted">(one per line)</small></label>
                                                        <textarea class="form-control shadow-none fze main-font" id="career-job-requirements" rows="3" maxlength="4000" placeholder="Graduate in any discipline&#10;Good communication skills"></textarea>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze mt-3"><i class="bi bi-save me-2"></i>Save Job</button>
                                            </form>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <div class="input-group flex-nowrap" style="max-width:320px;">
                                                    <span class="input-group-text bg-white fze"><i class="bi bi-search"></i></span>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="career-jobs-search" placeholder="Search title, organization or location">
                                                </div>
                                                <select class="form-select shadow-none fze main-font" id="career-jobs-status" style="max-width:170px;">
                                                    <option value="all">All statuses</option>
                                                    <option value="published">Published</option>
                                                    <option value="draft">Draft</option>
                                                </select>
                                                <select class="form-select shadow-none fze main-font" id="career-jobs-owner" style="max-width:200px;">
                                                    <option value="all">{{ org_short('GAHSC') }} &amp; partners</option>
                                                    <option value="own">{{ org_short('GAHSC') }} only</option>
                                                    <option value="partner">Partners only</option>
                                                </select>
                                                <button type="button" class="btn btn-outline-secondary btn-sm shadow-none fze" id="career-jobs-clear"><i class="bi bi-x-lg me-1"></i>Clear</button>
                                                <small class="text-muted fze ms-auto" id="career-jobs-filter-count"></small>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Job</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Type / Location</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Posted</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Applications</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="career-jobs-body">
                                                        <tr><td colspan="7" class="text-center fze text-muted py-4">Open this menu to load jobs.</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3" id="career-jobs-pagination"></div>
                                        </div>
                                    </div>
                                    <div class="career-applications-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                                                    <div>
                                                        <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-person me-2"></i>Career Applications</h5>
                                                        <small class="text-muted fze">Applications submitted from the Careers page, with the uploaded resume.</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge bg-danger fze" id="career-applications-unread-count">0 unread</span>
                                                        <button type="button" class="btn web-btn-2 shadow-none btn-sm fze px-3" id="career-applications-refresh"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <div class="input-group flex-nowrap" style="max-width:300px;">
                                                    <span class="input-group-text bg-white fze"><i class="bi bi-search"></i></span>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="career-applications-search" placeholder="Search name, email, phone or role">
                                                </div>
                                                <select class="form-select shadow-none fze main-font" id="career-applications-status" style="max-width:170px;">
                                                    <option value="all">All statuses</option>
                                                    <option value="unread">Unread</option>
                                                    <option value="read">Read</option>
                                                </select>
                                                <select class="form-select shadow-none fze main-font" id="career-applications-job" style="max-width:240px;" title="Filter by the role the applicant applied for">
                                                    <option value="all">All roles applied for</option>
                                                </select>
                                                <button type="button" class="btn btn-outline-secondary btn-sm shadow-none fze" id="career-applications-clear"><i class="bi bi-x-lg me-1"></i>Clear</button>
                                                <small class="text-muted fze ms-auto" id="career-applications-filter-count"></small>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Received</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Applicant</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Applied For</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Resume</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="career-applications-body">
                                                        <tr><td colspan="7" class="text-center fze text-muted py-4">Open this menu to load applications.</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3" id="career-applications-pagination"></div>
                                        </div>
                                    </div>
                                    <div class="employer-registrations-view-data">
                                        <div class="container-fluid">                                                <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                                                    <div>
                                                        <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-building-add me-2"></i>Register Your Organisation</h5>
                                                        <small class="text-muted fze">Employer registrations submitted from Placement → Employer Registration. Review an application, then approve it (an employer ID number is generated) or reject it with a remark.</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge bg-danger fze" id="employer-registrations-unread-count">0 unread</span>
                                                        <button type="button" class="btn web-btn-2 shadow-none btn-sm fze px-3" id="employer-registrations-refresh"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <ul class="nav nav-pills gap-2 mb-3" id="employer-registration-tabs" role="tablist">
                                                <li class="nav-item"><button class="nav-link active fze main-font text-capitalize" data-emp-tab="pending" type="button">pending <span class="badge bg-secondary-emphasis ms-1" id="employer-tab-count-pending">0</span></button></li>
                                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" data-emp-tab="approved" type="button">approved <span class="badge bg-secondary-emphasis ms-1" id="employer-tab-count-approved">0</span></button></li>
                                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" data-emp-tab="rejected" type="button">rejected <span class="badge bg-secondary-emphasis ms-1" id="employer-tab-count-rejected">0</span></button></li>
                                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" data-emp-tab="all" type="button">all <span class="badge bg-secondary-emphasis ms-1" id="employer-tab-count-all">0</span></button></li>
                                            </ul>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <div class="input-group flex-nowrap" style="max-width:320px;">
                                                    <span class="input-group-text bg-white fze"><i class="bi bi-search"></i></span>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="employer-registrations-search" placeholder="Search organisation, contact, email or reference">
                                                </div>
                                                <select class="form-select shadow-none fze main-font" id="employer-registrations-read" style="max-width:180px;">
                                                    <option value="all">Read &amp; unread</option>
                                                    <option value="unread">Unread only</option>
                                                    <option value="read">Read only</option>
                                                </select>
                                                <select class="form-select shadow-none fze main-font" id="employer-registrations-collab" style="max-width:220px;">
                                                    <option value="all">All engagement areas</option>
                                                    @foreach (\App\Models\EmployerRegistration::COLLAB_AREAS as $regCollab)
                                                    <option value="{{ $regCollab }}">{{ $regCollab }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button" class="btn btn-outline-secondary btn-sm shadow-none fze" id="employer-registrations-clear"><i class="bi bi-x-lg me-1"></i>Clear</button>
                                                <small class="text-muted fze ms-auto" id="employer-registrations-filter-count"></small>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Received</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Organisation</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Contact</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Engagement</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="employer-registrations-body">
                                                        <tr><td colspan="7" class="text-center fze text-muted py-4">Open this menu to load registrations.</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3" id="employer-registrations-pagination"></div>
                                        </div>
                                    </div>
                                    <div class="employer-registration-content-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-pencil-square me-2"></i>Employer Registration Page Content</h5>
                                                    <small class="text-muted fze">Every section of the Register Your Organisation page. Saved text replaces the original copy on the website; reset any section to return to the default.</small>
                                                </div>
                                            </div>
                                            <div class="employer-registration-content-body">
                                                <p class="text-muted fze"><i class="bi bi-hourglass-split me-2"></i>Loading page sections...</p>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Membership → applications (Become a Member form) and
                                         engagement interests (Member Engagement form). --}}
                                    <div class="membership-submissions-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                                                    <div>
                                                        <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-text me-2"></i><span id="membership-submissions-title">Membership Application Form</span></h5>
                                                        <small class="text-muted fze">Submissions received from the Membership pages. Review a submission, then approve it (a membership number is generated) or reject it with a remark.</small>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge bg-danger fze" id="membership-submissions-unread-count">0 unread</span>
                                                        <button type="button" class="btn web-btn-2 shadow-none btn-sm fze px-3" id="membership-submissions-refresh"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <ul class="nav nav-pills gap-2 mb-3" id="membership-submission-tabs" role="tablist">
                                                <li class="nav-item"><button class="nav-link active fze main-font text-capitalize" data-mem-tab="pending" type="button">pending <span class="badge bg-secondary-emphasis ms-1" id="membership-tab-count-pending">0</span></button></li>
                                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" data-mem-tab="approved" type="button">approved <span class="badge bg-secondary-emphasis ms-1" id="membership-tab-count-approved">0</span></button></li>
                                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" data-mem-tab="rejected" type="button">rejected <span class="badge bg-secondary-emphasis ms-1" id="membership-tab-count-rejected">0</span></button></li>
                                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" data-mem-tab="all" type="button">all <span class="badge bg-secondary-emphasis ms-1" id="membership-tab-count-all">0</span></button></li>
                                            </ul>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <div class="input-group flex-nowrap" style="max-width:320px;">
                                                    <span class="input-group-text bg-white fze"><i class="bi bi-search"></i></span>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="membership-submissions-search" placeholder="Search name, email, phone, reference or membership no.">
                                                </div>
                                                <select class="form-select shadow-none fze main-font" id="membership-submissions-type" style="max-width:260px;">
                                                    <option value="all">All submission types</option>
                                                    @foreach (\App\Models\MembershipSubmission::TYPES as $memTypeKey => $memTypeLabel)
                                                    <option value="{{ $memTypeKey }}">{{ $memTypeLabel }}</option>
                                                    @endforeach
                                                </select>
                                                <select class="form-select shadow-none fze main-font" id="membership-submissions-read" style="max-width:180px;">
                                                    <option value="all">Read &amp; unread</option>
                                                    <option value="unread">Unread only</option>
                                                    <option value="read">Read only</option>
                                                </select>
                                                <button type="button" class="btn btn-outline-secondary btn-sm shadow-none fze" id="membership-submissions-clear"><i class="bi bi-x-lg me-1"></i>Clear</button>
                                                <small class="text-muted fze ms-auto" id="membership-submissions-filter-count"></small>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Received</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Applicant</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Type</th>
                                                            <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Category</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="membership-submissions-body">
                                                        <tr><td colspan="7" class="text-center fze text-muted py-4">Open this menu to load submissions.</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3" id="membership-submissions-pagination"></div>
                                        </div>
                                    </div>
                                    <div class="membership-content-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-pencil-square me-2"></i><span id="membership-content-title">Page Content</span></h5>
                                                    <small class="text-muted fze">Every section of this Membership page. Edit a section and save — saved text replaces the original copy on the website; reset any section to return to the default.</small>
                                                </div>
                                            </div>
                                            <div class="membership-content-body">
                                                <p class="text-muted fze"><i class="bi bi-hourglass-split me-2"></i>Loading page sections...</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="exam-form-content-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-journal-check me-2"></i>exam form — page content</h5>
                                                    <small class="text-muted fze">Editable text of the Online Examination Form page (hero, notice, five steps, fee cards and FAQ). Edit a section and save — reset any section to return to the default.</small>
                                                </div>
                                            </div>
                                            <div class="exam-form-content-body">
                                                <p class="text-muted fze"><i class="bi bi-hourglass-split me-2"></i>Loading page sections...</p>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Online Exam: each submenu page is loaded here (inside the dashboard). --}}
                                    <div class="online-exam-view-data">
                                        <div class="container-fluid">
                                            <div id="online-exam-main" aria-live="polite"><p class="text-muted fze">Choose an Online Exam item from the menu.</p></div>
                                        </div>
                                    </div>
                                    <div class="donate-content-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-heart-fill me-2"></i>donate — page content</h5>
                                                    <small class="text-muted fze">Every editable block of the Donate page. Edit a section and save — saved text replaces the original copy on the website; reset any section to return to the default.</small>
                                                </div>
                                            </div>
                                            <div class="donate-content-body">
                                                <p class="text-muted fze"><i class="bi bi-hourglass-split me-2"></i>Loading page sections...</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="landing-statistics-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-bar-chart me-2"></i>landing page statistics</h5>
                                                </div>
                                            </div>
                                            <div class="landing-statistics-form-result mb-3"></div>
                                            <div class="table-responsive">
                                                <table id="landing-statistics-table" class="table table-bordered table-striped table-hover mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Stat</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Static Value</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Dynamic (DB Count)</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Displayed On Site</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Use Dynamic?</th>
                                                            <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Bank Details Section --}}
                                    <div class="bank-details-view-data">
                                        <div class="container-fluid">
                                            <div class="d-flex justify-content-center align-items-center w-100">
                                                <form id="bank-details-form" class="w-100 p-3 border shadow-sm rounded-2" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="bank-details-form-result mb-3"></div>                                                        <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="bank-qr-image" class="form-label fze main-font font-500">QR Code Image</label>
                                                                <input class="form-control shadow-none fze main-font" type="file" id="bank-qr-image" name="qr_image" accept=".png,.jpg,.jpeg">
                                                                <small class="text-muted fze">PNG, JPG, JPEG — Max 2 MB</small>
                                                                <div id="bank-qr-preview" class="mt-2"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="bank-account-number" class="form-label fze main-font font-500">A/c Number</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="bank-account-number" name="account_number" placeholder="Enter Account Number">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="bank-ifsc-code" class="form-label fze main-font font-500">IFSC Code</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="bank-ifsc-code" name="ifsc_code" placeholder="Enter IFSC Code">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="bank-holder-name" class="form-label fze main-font font-500">Holder Name</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="bank-holder-name" name="holder_name" placeholder="Enter Holder Name">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="bank-name" class="form-label fze main-font font-500">Bank Name</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="bank-name" name="bank_name" placeholder="Enter Bank Name">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="bank-branch-name" class="form-label fze main-font font-500">Branch Name</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="bank-branch-name" name="branch_name" placeholder="Enter Branch Name">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button type="submit" class="btn web-btn-2 px-3 py-2 fze"><i class="bi bi-save me-2"></i>Save Bank Details</button>
                                                </form>
                                            </div>

                                            {{-- Current Saved Bank Details --}}
                                            <div class="card border-0 shadow-sm mt-4">
                                                <div class="card-header" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-eye me-2"></i>current saved bank details</h5>
                                                </div>
                                                <div class="card-body" id="bank-details-preview-body">
                                                    <p class="text-muted fze text-center mb-0"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="online-application-view-data h-100">
                                        <div class="container-fluid h-100">
                                            <div class="card shadow-sm border-0 h-100">
                                                <div class="card-body">
                                                    <div class="row h-100">
                                                        <div class="col-md-3 pt-3">
                                                            <div class="d-flex justify-content-center align-items-center pt-2">
                                                                <img src="{{ brand_asset('assets/images/logo.png') }}" alt="web-site-logo" class="web-site-logo">
                                                            </div>
                                                            <h5 class="text-uppercase fze-2 fw-bold main-font text-center mt-3">student application</h5>
                                                            <ul class="list-group mt-5 px-3">
                                                                <li class="list-group-item text-capitalize personal-details-li border-0 student-application-list rounded-2 mb-2">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <p class="main-font font-500 fze">personal details</p>
                                                                        <i class="bi bi-plus main-font fze font-500"></i>
                                                                    </div>
                                                                </li>
                                                                <li class="list-group-item text-capitalize border-0 academic-details-li rounded-2 mb-2 bg-transparent">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <p class="main-font font-500 fze">academic details</p>
                                                                        <i class="bi bi-plus main-font fze font-500"></i>
                                                                    </div>
                                                                </li>

                                                            </ul>
                                                        </div>
                                                        <div class="col-md-9 ps-2">
                                                            <div class="personal-details-form">
                                                                <form id="personal-details-form-show" enctype="multipart/form-data" class="pt-2">
                                                                    @csrf
                                                                    <div class="row">
                                                                        <div class="personal-details-form-show-result"></div>
                                                                        <div class="col-md-6 pe-1">
                                                                            <label for="applicant-first-name" class="form-label text-capitalize main-font fze mb-0">first name</label>
                                                                            <input type="text" class="form-control shadow-none main-font fze" id="applicant-first-name" name="applicant-first-name" placeholder="Enter First Name">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-last-name" class="form-label text-capitalize main-font fze mb-0">last name</label>
                                                                            <input type="text" class="form-control shadow-none main-font fze" id="applicant-last-name" name="applicant-last-name" placeholder="Enter Last Name">
                                                                        </div>
                                                                        <div class="col-md-6 pe-1">
                                                                            <label for="applicant-father-name" class="form-label text-capitalize main-font fze mb-0">father's name</label>
                                                                            <input type="text" class="form-control shadow-none main-font fze" id="applicant-father-name" name="applicant-father-name" placeholder="Enter Father's Name">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-mother-name" class="form-label text-capitalize main-font fze mb-0">mother's name</label>
                                                                            <input type="text" class="form-control shadow-none main-font fze" id="applicant-mother-name" name="applicant-mother-name" placeholder="Enter Mother's Name">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-mobile-no" class="form-label text-capitalize main-font fze mb-0">mobile no.</label>
                                                                            <input type="tel" class="form-control shadow-none main-font fze" id="applicant-mobile-no" name="applicant-mobile-no" placeholder="Enter Mobile No." maxlength="10" pattern="[0-9]{10}" inputmode="numeric">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-email-id" class="form-label text-capitalize main-font fze mb-0">email id</label>
                                                                            <input type="email" class="form-control shadow-none main-font fze" id="applicant-email-id" name="applicant-email-id" placeholder="Enter Email Id">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <input type="tel" class="form-control shadow-none main-font fze" id="applicant-aadhaar-no" name="applicant-aadhaar-no" placeholder="Enter Aadhaar Number" maxlength="12" pattern="[0-9]{12}" inputmode="numeric">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-caste" name="applicant-caste" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Category</option>
                                                                                <option value="Unreversed" class="main-font fze">Unreversed</option>
                                                                                <option value="SC" class="main-font fze">SC</option>
                                                                                <option value="ST" class="main-font fze">ST</option>
                                                                                <option value="OBC" class="main-font fze">OBC</option>
                                                                                <option value="Economically Weaker Section" class="main-font fze">Economically Weaker Section</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 my-2">
                                                                            <select id="applicant-gender" name="applicant-gender" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Gender</option>
                                                                                <option value="Male" class="main-font fze">Male</option>
                                                                                <option value="Female" class="main-font fze">Female</option>
                                                                                <option value="Others" class="main-font fze">Others</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 my-2">
                                                                            <select id="applicant-religion" name="applicant-religion" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Religion</option>
                                                                                <option value="Hindu" class="main-font fze">Hindu</option>
                                                                                <option value="Muslim" class="main-font fze">Muslim</option>
                                                                                <option value="Chirstan" class="main-font fze">Chirstan</option>
                                                                                <option value="Sikh" class="main-font fze">Sikh</option>
                                                                                <option value="Jain" class="main-font fze">Jain</option>
                                                                                <option value="Buddhist" class="main-font fze">Buddhist</option>
                                                                                <option value="Parsi" class="main-font fze">Parsi</option>
                                                                                <option value="Jews" class="main-font fze">Jews</option>
                                                                                <option value="Others" class="main-font fze">Others</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <select id="applicant-physicallychallenged" name="applicant-physicallychallenged" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Physically Challenged?</option>
                                                                                <option value="Yes" class="main-font fze">Yes</option>
                                                                                <option value="No" class="main-font fze">No</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <select id="applicant-blood-grp" name="applicant-blood-grp" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Blood Group</option>
                                                                                <option value="A+" class="main-font fze">A+</option>
                                                                                <option value="A-" class="main-font fze">A-</option>
                                                                                <option value="B+" class="main-font fze">B+</option>
                                                                                <option value="B-" class="main-font fze">B-</option>
                                                                                <option value="AB+" class="main-font fze">AB+</option>
                                                                                <option value="AB-" class="main-font fze">AB-</option>
                                                                                <option value="O+" class="main-font fze">O+</option>
                                                                                <option value="O-" class="main-font fze">O-</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-course-department" name="applicant-course-department" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Department</option>
                                                                                @forelse($allDepartments as $department)
                                                                                <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                                                                                @empty
                                                                                <option value="" class="text-capitalize main-font fze">no department found</option>
                                                                                @endforelse
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-course" name="applicant-course" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Department First</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="row w-100 mx-0">
                                                                            <div id="admin-course-info-panel" style="display:none;" class="col-12 px-0 mb-2">
                                                                                <div class="row">
                                                                                    <div class="col-12 mb-1"><small class="fze main-font fw-bold text-uppercase" style="color:{{ brand('primary', '#7a0202') }};">Course Details</small></div>
                                                                                    <div class="col-md-6 mb-2">
                                                                                        <label class="form-label fze main-font text-capitalize small">minimum eligibility</label>
                                                                                        <input type="text" class="form-control shadow-none fze main-font small" id="admin-course-info-panel-eligibility" readonly>
                                                                                    </div>
                                                                                    <div class="col-md-6 mb-2">
                                                                                        <label class="form-label fze main-font text-capitalize small">duration</label>
                                                                                        <input type="text" class="form-control shadow-none fze main-font small" id="admin-course-info-panel-duration" readonly>
                                                                                    </div>
                                                                                    <div class="col-md-6 mb-2">
                                                                                        <label class="form-label fze main-font text-capitalize small">admission fees</label>
                                                                                        <input type="text" class="form-control shadow-none fze main-font small" id="admin-course-info-panel-admission-fees" readonly>
                                                                                    </div>
                                                                                    <div class="col-md-6 mb-2">
                                                                                        <label class="form-label fze main-font text-capitalize small">registration fees</label>
                                                                                        <input type="text" class="form-control shadow-none fze main-font small" id="admin-course-info-panel-registration-fees" readonly>
                                                                                    </div>
                                                                                    <div class="col-md-6 mb-2">
                                                                                        <label class="form-label fze main-font text-capitalize small">semester/yearly fees</label>
                                                                                        <input type="text" class="form-control shadow-none fze main-font small" id="admin-course-info-panel-semyearly-fees" readonly>
                                                                                    </div>
                                                                                    <div class="col-md-6 mb-2">
                                                                                        <label class="form-label fze main-font text-capitalize small">total fees</label>
                                                                                        <input type="text" class="form-control shadow-none fze main-font small" id="admin-course-info-panel-total-fees" readonly style="color: green; font-weight: bold;">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>                        <div class="row">
                                                                            <div class="col-md-6 ps-1">
                                                                                <select id="applicant-session" name="applicant-session" class="form-select shadow-none main-font fze">
                                                                                    <option value="" class="main-font fze text-capitalize">Choose Session</option>

                                                                                    @forelse($allSessions as $session)
                                                                                     <option value="{{ $session->session_name }}" data-is-current="{{ $session->is_current ? 1 : 0 }}" data-start="{{ $session->start_date }}" data-end="{{ $session->end_date }}" class="main-font fze text-capitalize">{{ $session->session_name }}</option>
                                                                                    @empty
                                                                                     <option value="" class="main-font fze text-capitalize">No active sessions found</option>
                                                                                    @endforelse
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-md-6 ps-1">
                                                                                <select id="applicant-year" name="applicant-year" class="form-select shadow-none main-font fze">
                                                                                    <option value="" class="main-font fze text-capitalize">Choose Year</option>
                                                                                </select>
                                                                            </div>
                                                                         </div>
                                                                         <div class="row">
                                                                            <div class="col-md-6 ps-1">
                                                                                <select id="applicant-months" name="applicant-months" class="form-select shadow-none main-font fze">
                                                                                    <option value="" class="main-font fze text-capitalize">Choose Months</option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-md-6 ps-1">
                                                                                <div id="admin-institute-field-container">
                                                                                <select id="applicant-centre" name="applicant-centre" class="form-select shadow-none main-font fze">
                                                                                    <option value="" class="main-font fze text-capitalize">Choose Institute</option>
                                                                                    @foreach($institutesdata as $institute)
                                                                                    <option value="{{ $institute->institute_name }}" class="main-font fze">{{ $institute->institute_name }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                            </div>
                                                                         </div>
                                                                         <div class="row">
                                                                            <div class="col-md-6 ps-1 mb-2">
                                                                                <select id="applicant-nationality" name="applicant-nationality" class="form-select shadow-none main-font fze">
                                                                                    <option value="" class="main-font fze text-capitalize">Choose Nationality</option>
                                                                                    <option value="Indian" class="main-font fze">Indian</option>
                                                                                    <option value="Nepal" class="main-font fze">Nepal</option>
                                                                                    <option value="Bangladesh" class="main-font fze">Bangladesh</option>
                                                                                    <option value="Others" class="main-font fze">Others</option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-md-6 ps-1 mb-2">
                                                                                <div class="input-group">
                                                                                    <span class="input-group-text main-font fze" id="dob">DOB</span>
                                                                                    <input type="date" class="form-control shadow-none main-font" id="applicant-dob" name="applicant-dob" aria-describedby="dob">
                                                                                </div>
                                                                            </div>
                                                                         </div>
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <div class="input-group">
                                                                                <span class="input-group-text main-font fze" id="profile">Profile</span>
                                                                                <input type="file" class="form-control shadow-none main-font" id="applicant-profile-img" name="applicant-profile-img" aria-describedby="profile" accept=".jpg,.jpeg,.png" required>
                                                                            </div>
                                                                            <small class="text-muted fze main-font small">Allowed: JPG, PNG | Max: 300KB (required)</small>
                                                                        </div>
                                                                        <x-admission-documents prefix="applicant" />
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <div class="input-group">
                                                                                <span class="input-group-text main-font fze" id="applicantAadhaar">Aadhaar</span>
                                                                                <input type="file" class="form-control shadow-none main-font" id="applicant-aadhaar-img" accept=".pdf" name="applicant-aadhaar-img" aria-describedby="applicantAadhaar">
                                                                            </div>
                                                                            <small class="text-muted fze main-font small">Allowed: PDF | Max: 300KB</small>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <div class="input-group">
                                                                                <span class="input-group-text main-font fze" id="applicantSignature">Signature</span>
                                                                                <input type="file" class="form-control shadow-none main-font" id="applicant-signature" accept=".jpg,.jpeg,.png" name="applicant-signature" aria-describedby="applicantSignature">
                                                                            </div>
                                                                            <small class="text-muted fze main-font small">Allowed: JPG, PNG | Max: 50KB</small>
                                                                        </div>
                                                                        <div class="col-md-12 ps-1">
                                                                            <div class="row">
                                                                                <div class="col-md-3 pe-1">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Village" aria-label="Village" id="applicant-village" name="applicant-village">
                                                                                </div>
                                                                                <div class="col-md-3 pe-1">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Post" aria-label="Post" id="applicant-post" name="applicant-post">
                                                                                </div>
                                                                                <div class="col-md-3 pe-1">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="City" aria-label="City" id="applicant-city" name="applicant-city">
                                                                                </div>
                                                                                <div class="col-md-3 pe-1">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="District" aria-label="District" id="applicant-district" name="applicant-district">
                                                                                </div>
                                                                                <div class="col-md-4 pe-1 mt-2">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Pin" aria-label="Zip" id="applicant-zip" name="applicant-zip">
                                                                                </div>
                                                                                <div class="col-md-4 pe-1 mt-2">
                                                                                    <select id="applicant-state" name="applicant-state" class="form-select shadow-none main-font fze">
                                                                                        <option value="" class="main-font fze text-capitalize">Choose State</option>
                                                                                        <option value="Andhra Pradesh" class="main-font fze">Andhra Pradesh</option>
                                                                                        <option value="Arunachal Pradesh" class="main-font fze">Arunachal Pradesh</option>
                                                                                        <option value="Assam" class="main-font fze">Assam</option>
                                                                                        <option value="Bihar" class="main-font fze">Bihar</option>
                                                                                        <option value="Chhattisgarh" class="main-font fze">Chhattisgarh</option>
                                                                                        <option value="Goa" class="main-font fze">Goa</option>
                                                                                        <option value="Gujarat" class="main-font fze">Gujarat</option>
                                                                                        <option value="Haryana" class="main-font fze">Haryana</option>
                                                                                        <option value="Himachal Pradesh" class="main-font fze">Himachal Pradesh</option>
                                                                                        <option value="Jharkhand" class="main-font fze">Jharkhand</option>
                                                                                        <option value="Karnataka" class="main-font fze">Karnataka</option>
                                                                                        <option value="Kerala" class="main-font fze">Kerala</option>
                                                                                        <option value="Madhya Pradesh" class="main-font fze">Madhya Pradesh</option>
                                                                                        <option value="Maharashtra" class="main-font fze">Maharashtra</option>
                                                                                        <option value="Manipur" class="main-font fze">Manipur</option>
                                                                                        <option value="Meghalaya" class="main-font fze">Meghalaya</option>
                                                                                        <option value="Mizoram" class="main-font fze">Mizoram</option>
                                                                                        <option value="Nagaland" class="main-font fze">Nagaland</option>
                                                                                        <option value="Odisha" class="main-font fze">Odisha</option>
                                                                                        <option value="Punjab" class="main-font fze">Punjab</option>
                                                                                        <option value="Rajasthan" class="main-font fze">Rajasthan</option>
                                                                                        <option value="Sikkim" class="main-font fze">Sikkim</option>
                                                                                        <option value="Tamil Nadu" class="main-font fze">Tamil Nadu</option>
                                                                                        <option value="Telangana" class="main-font fze">Telangana</option>
                                                                                        <option value="Tripura" class="main-font fze">Tripura</option>
                                                                                        <option value="Uttar Pradesh" class="main-font fze">Uttar Pradesh</option>
                                                                                        <option value="Uttarakhand" class="main-font fze">Uttarakhand</option>
                                                                                        <option value="West Bengal" class="main-font fze">West Bengal</option>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="col-md-4 mt-2">
                                                                                    <button type="submit" class="btn shadow-none btn-outline-success fze text-capitalize w-100">save & next</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                            <div class="academic-details-form">
                                                                <div class="row align-items-baseline">
                                                                    <form id="academic-basic-details-form-view" class="p-2 border rounded-2" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <input type="hidden" name="student_enrollment_no_one" id="student-enrollment-no">
                                                                        <input type="hidden" id="admin-selected-course-name" name="admin-selected-course-name">
                                                                        <input type="hidden" id="admin-selected-course-eligibility" name="admin-selected-course-eligibility">
                                                                        <div class="row mb-3">
                                                                            <div class="col-md-6 pe-1">
                                                                                <label for="admin-last-qualification" class="form-label fze main-font text-capitalize">Last Qualification</label>
                                                                                <select id="admin-last-qualification" name="admin-last-qualification" class="form-select shadow-none main-font fze">
                                                                                    <option value="" class="main-font fze text-capitalize">Choose Your Last Qualification</option>
                                                                                    @forelse(\App\Models\Eligibility::orderBy('name')->get() as $eligibility)
                                                                                    <option value="{{ $eligibility->name }}" class="main-font fze">{{ $eligibility->name }}</option>
                                                                                    @empty
                                                                                    <option value="" class="main-font fze">No eligibility found</option>
                                                                                    @endforelse
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-md-6 ps-1">
                                                                                <div id="admin-academic-eligibility-error" class="alert alert-danger fze small" style="display:none;"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row align-items-baseline">
                                                                            <div class="academic-basic-details-form-view-result"></div>
                                                                            <div class="col-md-12">
                                                                                <div class="card border-top-0 class-tenthdetails-form mb-3" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                                    <div class="card-body">
                                                                                        <h6 class="fze fw-bold mb-3">Class 10 Details</h6>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-tenschoolorinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-tenschoolorinstitution" name="applicant-class-tenschoolorinstitution">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-tenboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-tenboardorcouncil" name="applicant-class-tenboardorcouncil">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-tenfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-tenfullmarks" name="applicant-class-tenfullmarks">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-tenmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-tenmarksobtained" name="applicant-class-tenmarksobtained">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-12">
                                                                                                <label for="applicant-class-tensupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                                <input accept=".pdf" type="file" class="form-control shadow-none" id="applicant-class-tensupporteddocument" name="applicant-class-tensupporteddocument">
                                                                                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="card border-top-0 class-twelvethdetails-form mb-3" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                                    <div class="card-body">
                                                                                        <h6 class="fze fw-bold mb-3">Class 12 Details</h6>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-twschoolinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-twschoolinstitution" name="applicant-class-twschoolinstitution">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-twboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-twboardorcouncil" name="applicant-class-twboardorcouncil">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-twfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-twfullmarks" name="applicant-class-twfullmarks">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-twmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-twmarksobtained" name="applicant-class-twmarksobtained">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-12">
                                                                                                <label for="applicant-class-twsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                        <input accept=".pdf" type="file" class="form-control shadow-none" id="applicant-class-twsupporteddocument" name="applicant-class-twsupporteddocument">
                                                                                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>
                                                                                    </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="card border-top-0 professional-course-form mb-3" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                                    <div class="card-body">
                                                                                        <h6 class="fze fw-bold mb-3" id="admin-professional-heading">Diploma / Professional Details</h6>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-professionalinstitution" class="form-label fze main-font text-capitalize">College/Institution</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-professionalinstitution" name="applicant-class-professionalinstitution">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-professionalboard" class="form-label fze main-font text-capitalize">University/Board/Council</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-professionalboard" name="applicant-class-professionalboard">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-professionalfullmarks" class="form-label fze main-font text-capitalize">Full Marks</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-professionalfullmarks" name="applicant-class-professionalfullmarks">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-professionalmarksobtained" class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-professionalmarksobtained" name="applicant-class-professionalmarksobtained">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-12">
                                                                                                <label for="applicant-class-professionalsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                                <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="applicant-class-professionalsupporteddocument" name="applicant-class-professionalsupporteddocument">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="card border-top-0 master-course-form mb-3" style="border-top-left-radius: 0px; border-top-right-radius: 0px; display:none;">
                                                                                    <div class="card-body">
                                                                                        <h6 class="fze fw-bold mb-3">Master Details</h6>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-masterinstitution" class="form-label fze main-font text-capitalize">College/Institution</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-masterinstitution" name="applicant-class-masterinstitution">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-masterboard" class="form-label fze main-font text-capitalize">University/Board/Council</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-masterboard" name="applicant-class-masterboard">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-masterfullmarks" class="form-label fze main-font text-capitalize">Full Marks</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-masterfullmarks" name="applicant-class-masterfullmarks">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-mastermarksobtained" class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-mastermarksobtained" name="applicant-class-mastermarksobtained">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row mb-2">
                                                                                            <div class="col-md-12">
                                                                                                <label for="applicant-class-mastersupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                                <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="applicant-class-mastersupporteddocument" name="applicant-class-mastersupporteddocument">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <button type="submit" class="btn shadow-none btn-outline-success fze text-capitalize float-end mt-2">save & next</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="academics-timetable-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm p-3">
                                                <div class="tab-content">
                                                    <div class="tab-pane fade show active" id="batch-content" role="tabpanel">
                                                        <form id="academics-batch-form">
                                                            @csrf
                                                            <div class="academics-batch-form-result"></div>
                                                            <div class="row">
                                                                <div class="col-md-3 mb-3">
                                                                    <label class="form-label fze main-font text-capitalize">department</label>
                                                                    <select class="form-select shadow-none fze main-font" name="batch-department" id="batch-department">
                                                                        <option value="">Choose Department</option>
                                                                        @forelse($allDepartments as $dept)
                                                                        @if($dept->has_syllabus)
                                                                        <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                                                        @endif
                                                                        @empty
                                                                        <option value="">No Department Found</option>
                                                                        @endforelse
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3 mb-3">
                                                                    <label class="form-label fze main-font text-capitalize">course</label>
                                                                    <select class="form-select shadow-none fze main-font" name="batch-course" id="batch-course">
                                                                        <option value="">Choose Department First</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3 mb-3">
                                                                    <label class="form-label fze main-font text-capitalize">session</label>
                                                                    <select class="form-select shadow-none fze main-font" name="batch-session" id="batch-session">
                                                                        <option value="">Choose Session</option>
                                                                        @forelse($allSessions as $session)
                                                                        <option value="{{ $session->session_name }}">{{ $session->session_name }}</option>
                                                                        @empty
                                                                        <option value="">No sessions available</option>
                                                                        @endforelse
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3 mb-3">
                                                                    <label class="form-label fze main-font text-capitalize">batch type (auto)</label>
                                                                    <input type="text" class="form-control shadow-none fze main-font" id="batch-type" readonly placeholder="e.g., Quarterly">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12 mb-3">
                                                                    <label class="form-label fze main-font text-capitalize">batch months (check to include)</label>
                                                                    <div id="batch-months-selector" class="border rounded p-2" style="background-color: #f8f9fa; min-height: 50px;">
                                                                        <p class="fze main-font text-muted mb-0">Select department, course, and session first</p>
                                                                    </div>
                                                                    <input type="hidden" id="batch-months-for-form" name="batch-months-for-form" value="[]">
                                                                </div>
                                                            </div>
                                                            <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Save Batch Configuration</button>
                                                        </form>
                                                        <div class="table-responsive mt-4">
                                                            <table class="table table-bordered table-striped table-hover">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">#</th>
                                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">department</th>
                                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">course</th>
                                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">session</th>
                                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">batch type</th>
                                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">batch months</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}">status</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}">action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="batch-schedule-tbody">
                                                                    <tr><td colspan="8" class="text-center fze main-font">No records found</td></tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="academics-session-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm p-3">
                                                <h5 class="text-capitalize main-font fze fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-calendar-range me-2"></i>session</h5>
                                                <form id="academics-session-form">
                                                    @csrf
                                                    <input type="hidden" id="session-id" name="session-id" value="">
                                                    <div class="academics-session-form-result"></div>
                                                    <div class="row">
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label fze main-font text-capitalize">session name</label>
                                                            <input type="text" class="form-control shadow-none fze main-font" name="session-name" placeholder="e.g. 2024-25">
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label fze main-font text-capitalize">start date</label>
                                                            <input type="text" class="form-control shadow-none fze main-font datepicker" name="session-start-date" placeholder="dd/mm/yyyy">
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label fze main-font text-capitalize">end date</label>
                                                            <input type="text" class="form-control shadow-none fze main-font datepicker" name="session-end-date" placeholder="dd/mm/yyyy">
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fze main-font text-capitalize">status</label>            <select class="form-select shadow-none fze main-font" name="session-status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
    </div>
                                                    <button type="submit" class="btn web-btn-2 px-3 py-2 fze" id="session-form-submit">Save Session</button>
                                                    <button type="button" class="btn btn-outline-secondary px-3 py-2 fze d-none" id="session-form-cancel">Cancel</button>
                                                </form>
                                                <div class="table-responsive mt-4">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
<tr>
                                                                                                                                <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">#</th>
                                                                                                                                <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">session name</th>
                                                                                                                                <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">start date</th>
                                                                                                                                <th class="fze text-center text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">End Date</th>
                                                                                                                                <th class="fze text-center text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Status</th>
                                                                                                                                <th class="fze text-center text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Action</th>
                                                                                                                                <th class="fze text-center text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Current Session</th>
                                                                                                                            </tr>
                                                                                                                        </thead>
                                                                                                                        <tbody id="session-index-tbody">
<tr><td colspan="7" class="text-center fze main-font">No records found</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="academics-occupied-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm p-3">
                                                <h5 class="text-capitalize main-font fze fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-people me-2"></i>seat configuration</h5>
                                                <form id="academics-occupied-form">
                                                    @csrf
                                                    <div class="academics-occupied-form-result mb-2"></div>
                                                    <div class="row">
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label fze main-font text-capitalize">department</label>
                                                            <select class="form-select shadow-none fze main-font" id="occupied-department" name="department">
                                                                <option value="">Choose Department</option>
                                                                @forelse($allDepartments as $dept)
                                                                @if($dept->has_syllabus)
                                                                <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                                                @endif
                                                                @empty
                                                                @endforelse
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label fze main-font text-capitalize">course</label>
                                                            <select class="form-select shadow-none fze main-font" id="occupied-course" name="course">
                                                                <option value="">Choose Department First</option>
                                                            </select>
                                                            <small class="seat-availability-msg fze mt-1 d-block fw-bold"></small>
                                                        </div>    <div class="col-md-4 mb-3">
        <label class="form-label fze main-font text-capitalize">session</label>
        <select class="form-select shadow-none fze main-font" id="occupied-session" name="session">
            <option value="">Choose Department & Course First</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label fze main-font text-capitalize">year</label>
        <select class="form-select shadow-none fze main-font" id="occupied-year" name="year">
            <option value="">Select Session First</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label fze main-font text-capitalize">month</label>
        <select class="form-select shadow-none fze main-font" name="month" id="occupied-month">
            <option value="">Choose Month</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label fze main-font text-capitalize">total seats</label>
        <input type="number" class="form-control shadow-none fze main-font" name="total_seat" id="occupied-total-seat" placeholder="e.g. 60" min="0">
        <small class="text-muted fze main-font">Enter 0 for no limit. A batch with no seat config here cannot accept a new admission.</small>
    </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-success px-4 py-2 fze shadow-none border-0">
                                                        <i class="bi bi-save me-1"></i> Save Seat Config
                                                    </button>
                                                </form>
                                                <hr class="my-3">
                                                <div class="row align-items-end mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label fze main-font text-capitalize">filter by department</label>
                                                        <select class="form-select shadow-none fze main-font" id="occupied-department-filter">
                                                            <option value="">All Departments</option>
                                                            @forelse($allDepartments as $dept)
                                                            @if($dept->has_syllabus)
                                                            <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                                            @endif
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fze main-font text-capitalize">filter by session</label>
                                                        <select class="form-select shadow-none fze main-font" id="occupied-session-filter">
                                                            <option value="">All Sessions</option>
                                                            @foreach(\App\Models\AcademicSession::orderBy('session_name')->get() as $session)
                                                            <option value="{{ $session->session_name }}">{{ $session->session_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <button class="btn btn-outline-secondary fze px-3 py-2 shadow-none" id="occupied-refresh-btn">
                                                            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead style="background-color:#ffcbc8;">
                                                            <tr>            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">#</th>
            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Department</th>
            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Course</th>
            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Session</th>
            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Year</th>
            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">Month</th>
            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Total Seats</th>
            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Occupied</th>
            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Available</th>
            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Status</th>
            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }}">Action</th>
    </tr>
</thead>
<tbody id="occupied-table-body">
    <tr><td colspan="11" class="text-center fze main-font py-3">Select filters to view data</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    

                                    {{-- Passout Sub-view: Apply for Passout --}}
                                    <div class="passout-apply-view">
                                        <div class="container-fluid py-3">
                                            <h2 class="main-font fw-bold fze-4 mb-1" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-person-check me-2"></i>Apply for Passout</h2>
                                            <p class="text-muted fze mb-4">Search a student by enrollment number or name, then confirm passout.</p>
                                            <div class="passout-direct-result mb-2"></div>
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                            <select id="passout-institute-filter" class="form-select shadow-none fze main-font">
                                                                <option value="">All Institutes / Admin-Direct Students</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fze main-font text-capitalize">search student</label>
                                                            <input type="text" id="passout-search-input" class="form-control shadow-none fze main-font" placeholder="Enrollment No. or Name (min 2 chars)">
                                                        </div>
                                                    </div>
                                                    <div id="passout-search-results" class="mt-2"></div>
                                                    <div id="eligibility-result" class="mt-3" style="display:none;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Passout Sub-view: Pending Applications --}}
                                    <div class="passout-pending-view">
                                        <div class="container-fluid py-3">
                                            <h2 class="main-font fw-bold fze-4 mb-1" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-hourglass-split me-2"></i>Pending Passout Applications</h2>
                                            <p class="text-muted fze mb-4">Review and approve or reject pending passout requests.</p>
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-header" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-clock-history me-2"></i>Pending Applications</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped fze">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr><th>Enrollment No</th><th>Student Name</th><th>Course</th><th>Institute</th><th>Type</th><th>Applied Date</th><th>Actions</th></tr>
                                                            </thead>
                                                            <tbody id="passout-pending-body"><tr><td colspan="7" class="text-center text-muted fze">Loading...</td></tr></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Passout Sub-view: Approved Students --}}
                                    <div class="passout-approved-view">
                                        <div class="container-fluid py-3">
                                            <h2 class="main-font fw-bold fze-4 mb-1" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-check-circle me-2"></i>Approved Passout Students</h2>
                                            <p class="text-muted fze mb-4">Download documents for approved passout students.</p>
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-header" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-person-check me-2"></i>Approved Students &amp; Documents</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped fze">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr><th>Enrollment No</th><th>Student Name</th><th>Course</th><th>Passout Date</th><th>Documents</th></tr>
                                                            </thead>
                                                            <tbody id="passout-approved-body"><tr><td colspan="5" class="text-center text-muted fze">Loading...</td></tr></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Passout Sub-view: Rejected Applications --}}
                                    <div class="passout-rejected-view">
                                        <div class="container-fluid py-3">
                                            <h2 class="main-font fw-bold fze-4 mb-1" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-x-circle me-2"></i>Rejected Passout Applications</h2>
                                            <p class="text-muted fze mb-4">View all rejected passout applications and their reasons.</p>
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-header" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-slash-circle me-2"></i>Rejected Applications</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped fze">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr><th>Enrollment No</th><th>Student Name</th><th>Course</th><th>Reason</th><th>Rejected Date</th></tr>
                                                            </thead>
                                                            <tbody id="passout-rejected-body"><tr><td colspan="5" class="text-center text-muted fze">Loading...</td></tr></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    

                                    {{-- Online Admission: Pending (no-institute students) --}}
                                    <div class="nav-online-admission-pending-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-hourglass-split me-2"></i>Online Admission Pending</h5>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <select id="online-pending-filter" class="form-select shadow-none fze main-font" style="width:180px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                            <option value="__no_institute__">-- No Institute --</option>
                                                        </select>
                                                        <input id="online-pending-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name / app no">
                                                    </div>
                                                </div>
                                                <div class="result-online-pending mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#ffcbc8;">
                                                            <tr>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">App No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                                                                <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="online-pending-tbody"><tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Online Admission: Approved --}}
                                    <div class="nav-online-admission-approved-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-circle me-2"></i>Online Admission Approved</h5>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <select id="online-approved-filter" class="form-select shadow-none fze main-font" style="width:180px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                            <option value="__no_institute__">-- No Institute --</option>
                                                        </select>
                                                        <input id="online-approved-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name / enrollment">
                                                    </div>
                                                </div>
                                                <div class="result-online-approved mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#d1e7dd;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">App No</th>
                                                                <th class="fze">Enrollment</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Institute</th>
                                                                <th class="fze">Course</th>
                                                                <th class="fze">Session</th>
                                                                <th class="fze text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="online-approved-tbody"><tr><td colspan="8" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Online Admission: Rejected --}}
                                    <div class="nav-online-admission-rejected-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-2"></i>Online Admission Rejected</h5>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <select id="online-rejected-filter" class="form-select shadow-none fze main-font" style="width:180px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                            <option value="__no_institute__">-- No Institute --</option>
                                                        </select>
                                                        <input id="online-rejected-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name / app no">
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#f8d7da;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">App No</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Institute</th>
                                                                <th class="fze">Course</th>
                                                                <th class="fze">Session</th>
                                                                <th class="fze">Reason</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="online-rejected-tbody"><tr><td colspan="7" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Pledge: Pending --}}
                                    <div class="nav-pledge-pending-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-hourglass-split me-2"></i>Pledge Pending</h5>
                                                    <input id="pledge-pending-search" type="text" class="form-control shadow-none fze main-font" style="width:220px;" placeholder="Search name / pledge no / mobile">
                                                </div>
                                                <div class="result-pledge-pending mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#ffcbc8;">
                                                            <tr>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Pledge No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Mobile</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Pledge Field</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Payment</th>
                                                                <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="pledge-pending-tbody"><tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Pledge: Approved --}}
                                    <div class="nav-pledge-approved-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-patch-check me-2"></i>Pledge Approved</h5>
                                                    <input id="pledge-approved-search" type="text" class="form-control shadow-none fze main-font" style="width:220px;" placeholder="Search name / pledge no / mobile">
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#d1e7dd;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">Pledge No</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Mobile</th>
                                                                <th class="fze">Pledge Field</th>
                                                                <th class="fze">Approved On</th>
                                                                <th class="fze text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="pledge-approved-tbody"><tr><td colspan="7" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Pledge: Rejected --}}
                                    <div class="nav-pledge-rejected-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-2"></i>Pledge Rejected</h5>
                                                    <input id="pledge-rejected-search" type="text" class="form-control shadow-none fze main-font" style="width:220px;" placeholder="Search name / pledge no / mobile">
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#f8d7da;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">Pledge No</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Mobile</th>
                                                                <th class="fze">Reason</th>
                                                                <th class="fze text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="pledge-rejected-tbody"><tr><td colspan="6" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Pledge: Amount setting --}}
                                    <div class="nav-pledge-amount-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-currency-rupee me-2"></i>Pledge Amount</h5>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="card border-0 shadow-sm">
                                                            <div class="card-body">
                                                                <div class="show-result-pledge-amount mb-2"></div>
                                                                <label class="form-label fze main-font font-500">Amount to Pay (₹) <span class="text-danger">*</span></label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text shadow-none fze main-font">₹</span>
                                                                    <input type="number" class="form-control shadow-none fze main-font" id="pledge-amount-input" min="0" step="0.01" placeholder="Enter pledge amount">
                                                                </div>
                                                                <small class="text-muted fze main-font small">This amount is displayed on the public pledge form as the amount the pledger has to pay.</small>
                                                                <div class="mt-3">
                                                                    <button type="button" class="btn web-btn-2 fze font-500 px-4" id="save-pledge-amount-btn"><i class="bi bi-check2 me-1"></i>Save Amount</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Enrollment Verification: Pending --}}
                                    <div class="nav-verification-pending-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-hourglass-split me-2"></i>Enrollment Verification Pending</h5>
                                                    <input id="verification-pending-search" type="text" class="form-control shadow-none fze main-font" style="width:240px;" placeholder="Search ref no / name / enrollment">
                                                </div>
                                                <div class="result-verification-pending mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#ffcbc8;">
                                                            <tr>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Application No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Ref No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Applicant</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Candidate</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Required For</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Payment</th>
                                                                <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="verification-pending-tbody"><tr><td colspan="8" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Enrollment Verification: Approved --}}
                                    <div class="nav-verification-approved-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-patch-check me-2"></i>Enrollment Verification Approved</h5>
                                                    <input id="verification-approved-search" type="text" class="form-control shadow-none fze main-font" style="width:240px;" placeholder="Search ref no / name / enrollment">
                                                </div>
                                                <div class="result-verification-approved mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#d1e7dd;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">Application No</th>
                                                                <th class="fze">Ref No</th>
                                                                <th class="fze">Applicant</th>
                                                                <th class="fze">Candidate</th>
                                                                <th class="fze">Required For</th>
                                                                <th class="fze">Approved On</th>
                                                                <th class="fze text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="verification-approved-tbody"><tr><td colspan="8" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Enrollment Verification: Rejected --}}
                                    <div class="nav-verification-rejected-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-2"></i>Enrollment Verification Rejected</h5>
                                                    <input id="verification-rejected-search" type="text" class="form-control shadow-none fze main-font" style="width:240px;" placeholder="Search ref no / name / enrollment">
                                                </div>
                                                <div class="result-verification-rejected mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#f8d7da;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">Application No</th>
                                                                <th class="fze">Ref No</th>
                                                                <th class="fze">Applicant</th>
                                                                <th class="fze">Candidate</th>
                                                                <th class="fze">Reason</th>
                                                                <th class="fze text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="verification-rejected-tbody"><tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Enrollment Verification: Fee setting --}}
                                    <div class="nav-verification-fee-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-currency-rupee me-2"></i>Enrollment Verification Fee</h5>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="card border-0 shadow-sm">
                                                            <div class="card-body">
                                                                <div class="show-result-verification-fee mb-2"></div>
                                                                <label class="form-label fze main-font font-500">Fee to Pay (₹) <span class="text-danger">*</span></label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text shadow-none fze main-font">₹</span>
                                                                    <input type="number" class="form-control shadow-none fze main-font" id="verification-fee-input" min="0" step="0.01" placeholder="Enter verification fee">
                                                                </div>
                                                                <small class="text-muted fze main-font small">Shown on the public enrollment verification form. Government applicants are never charged, whatever this fee is.</small>
                                                                <div class="mt-3">
                                                                    <button type="button" class="btn web-btn-2 fze font-500 px-4" id="save-verification-fee-btn"><i class="bi bi-check2 me-1"></i>Save Fee</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <x-courses-add :department-view="$allDepartments" :course-view="$courseView" />
                                    <x-department-add :department-view="$allDepartments" />
                                    <x-add-eligibility />
                                    <x-view-eligibility />
                                    <x-add-syllabus :department-view="$visibleDepartments" />
                                    <x-datesheet :department-view="$allDepartments" />
                                    <x-exam-held :department-view="$allDepartments" />

                                    {{-- University Courses View --}}
                                    <div class="academics-university-courses-view-data" style="display:none;">
                                        <div class="container-fluid py-3">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-book me-2"></i>university courses</h5>
                                                    <small class="text-muted fze">View and manage university courses imported from SQL</small>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font font-500">filter by code</label>
                                                    <select class="form-select shadow-none fze main-font" id="uni-course-code-filter">
                                                        <option value="">-- All --</option>
                                                        <option value="UG">UG</option>
                                                        <option value="PG">PG</option>
                                                        <option value="AD">AD</option>
                                                        <option value="DIPLOMA">DIPLOMA</option>
                                                        <option value="CERTIFICATE">CERTIFICATE</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font font-500">filter by department</label>
                                                    <select class="form-select shadow-none fze main-font" id="uni-course-dept-filter">
                                                        <option value="">-- All (Unassigned) --</option>
                                                        @forelse($allDepartments as $dept)
                                                        <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="col-md-4 d-flex align-items-end">
                                                    <button class="btn web-btn-2 fze main-font" onclick="loadUniversityCourses()"><i class="bi bi-search me-1"></i> Search</button>
                                                </div>
                                            </div>
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped fze">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th>Sr. No</th>
                                                                    <th>Code</th>
                                                                    <th>Course Name</th>
                                                                    <th>Duration</th>
                                                                    <th>Eligibility</th>
                                                                    <th>Certification Body</th>
                                                                    <th>Student Fees</th>
                                                                    <th>New Center Fees</th>
                                                                    <th>Old Center Fees</th>
                                                                    <th>Admission Fees</th>
                                                                    <th>Department</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="uni-courses-body">
                                                                <tr><td colspan="12" class="text-center text-muted fze">Click Search to load courses.</td></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center mt-3" id="uni-courses-pagination"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- University Course Edit Modal --}}
                                    <div class="modal fade" id="uniCourseEditModal" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header" style="background-color:#ffcbc8;">
                                                    <h5 class="modal-title main-font fw-bold fze"><i class="bi bi-pencil-square me-2"></i>Edit University Course</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="uni-course-edit-form">
                                                        @csrf
                                                        <input type="hidden" id="uce-id" name="id">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Code</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="uce-code" name="code" readonly>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Course Name</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="uce-course" name="course" readonly>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Duration</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="uce-duration" name="duration" readonly>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Certification Body</label>
                                                                <input type="text" class="form-control shadow-none fze main-font" id="uce-cert-body" name="certification_body" readonly>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Student Fees</label>
                                                                <input type="number" class="form-control shadow-none fze main-font" id="uce-student-fees" name="student_fees">
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Center New Student Fees</label>
                                                                <input type="number" class="form-control shadow-none fze main-font" id="uce-new-fees" name="center_new_student_fees">
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Center Old Student Fees</label>
                                                                <input type="number" class="form-control shadow-none fze main-font" id="uce-old-fees" name="center_old_student_fees">
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Admission Fees</label>
                                                                <input type="number" class="form-control shadow-none fze main-font" id="uce-admission-fees" name="admission_fees">
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Department</label>
                                                                <select class="form-select shadow-none fze main-font" id="uce-department" name="department">
                                                                    <option value="">-- No Department --</option>
                                                                    @forelse($allDepartments as $dept)
                                                                    <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label fze main-font">Eligibility</label>
                                                                <select class="form-select shadow-none fze main-font" id="uce-eligibility" name="eligibility">
                                                                    <option value="">-- No Eligibility --</option>
                                                                    @forelse($allEligibilities as $elig)
                                                                    <option value="{{ $elig->name }}">{{ $elig->name }}</option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div id="uni-course-edit-result"></div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-success fze" onclick="saveUniversityCourse()"><i class="bi bi-save me-1"></i> Save Changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <x-institute-add :institute-view="$institutesdata" :affiliation-entities-by-field="$affiliationEntitiesByField" />
                                    <x-institute-view-table :institute-view="$institutesdata" />
                                    <x-institute-edit-modal :affiliation-entities-by-field="$affiliationEntitiesByField" />
                                    <x-view-course :department-view="$allDepartments" />
                                    <x-view-syllabus :view-syllabuses="$allSyllabuses" :departments="$allDepartments" />
                                    <x-old-marksentry-certificategenerate :newold-students="$adminOldMarksEntryStudents" />
                                    <x-wallet-overview />
                                    <x-admin-renewal-management />
                                    <div class="admin-renewal-certificates-view-data">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
                                                <div class="card-body">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-check me-2"></i>renewal certificates</h5>
                                                    <small class="text-muted fze">View and generate renewal certificates for approved institutes</small>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font font-500">Filter by Year</label>
                                                    <select class="form-select shadow-none fze main-font" id="renewal-cert-year-filter">
                                                        <option value="">-- All Years --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 d-flex align-items-end">
                                                    <button class="btn web-btn-2 fze main-font" onclick="loadRenewalCertificates()"><i class="bi bi-search me-1"></i> Search</button>
                                                </div>
                                            </div>
                                            <div id="renewal-certificates-container" class="table-responsive">
                                                <p class="text-muted fze text-center py-4"><i class="bi bi-hourglass-split me-2"></i>Select filters and click Search to load renewal certificates.</p>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- old admin-id-card-generate removed - admit card now only under Institutes section --}}
                                    <x-consolidated-marksheet-card :admin-students="$approvedPassouts" />
                                    <x-migration-card :admin-students="$approvedPassouts" />
                                    <x-transcript-card :admin-students="$approvedPassouts" />
                                    <x-add-sign :sign-data="$signdata" />
                                    <x-online-all-download :online-applications="$onlineApplications" :submisson-marks="$submittedEnrollments" />
                                    <x-online-marks-entry :onlinemarksentry-applications="$onlineApplications" />
                                    <x-old-student-view :old-studentsview="$oldstudents" :clg-admissions="$clgAdmissions" />
                                    <x-old-student-addmission :department-view="$oldDepartments" :session-view="$oldSessions" :institute-view="$institutesdata" />
                                    <!-- Old Department / Course / Subject views -->
                                    <div class="nav-old-departments-view" style="display:none;">
                                        <x-old-departments-view />
                                    </div>
                                    <div class="nav-old-courses-view" style="display:none;">
                                        <x-old-courses-view />
                                    </div>
                                    <div class="nav-old-subjects-view" style="display:none;">
                                        <x-old-subjects-view />
                                    </div>
                                    {{-- Student 22-26: Admission Form --}}
                                    <div class="nav-student-226-admission-view" style="display:none;">
                                        <x-student-226-admission :department-view="$student226Departments" :session-view="$student226Sessions" :institute-view="$institutesdata" />
                                    </div>
                                    {{-- Student 22-26: Syllabus --}}
                                    <div class="nav-student-226-syllabus-view" style="display:none;">
                                        <x-student-226-syllabus-view />
                                    </div>
                                    {{-- Institute Admission: Pending --}}
                                    <div class="nav-institute-admission-pending-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-hourglass-split me-2"></i>Admission Pending</h5>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <select id="admin-inst-pending-filter" class="form-select shadow-none fze main-font" style="width:180px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <select id="admin-inst-pending-session" class="form-select shadow-none fze main-font" style="width:150px;">
                                                            <option value="">-- All Sessions --</option>
                                                            @foreach(\App\Models\AcademicSession::where('status','active')->get() as $sess)
                                                            <option value="{{ $sess->session_name }}">{{ $sess->session_name }}</option>
                                                            @endforeach
                                                        </select>

                                                        <input id="admin-inst-pending-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name / app no">
                                                    </div>
                                                </div>
                                                <div class="result-centre-admission-table mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#ffcbc8;">
                                                            <tr>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">App No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                                <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="admin-inst-pending-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Institute Admission: Approved --}}
                                    <div class="nav-institute-admission-approved-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-circle me-2"></i>Admission Approved</h5>
                                                    <div class="d-flex gap-2">
                                                        <select id="admin-inst-approved-month-filter" class="form-select shadow-none fze main-font" style="width:160px;">
                                                            <option value="">-- Current Month --</option>
                                                            <option value="all">-- All Months --</option>
                                                        </select>
                                                        <select id="admin-inst-approved-filter" class="form-select shadow-none fze main-font" style="width:200px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input id="admin-inst-approved-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name / enrollment">
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#d1e7dd;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">App No</th>
                                                                <th class="fze">Enrollment No</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Institute</th>
                                                                <th class="fze">Course</th>
                                                                <th class="fze">Session</th>
                                                                <th class="fze">Year</th>
                                                                <th class="fze">Batch</th>
                                                                <th class="fze text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="admin-inst-approved-tbody"><tr><td colspan="10" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Institute Admission: Rejected --}}
                                    <div class="nav-institute-admission-rejected-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-2"></i>Admission Rejected</h5>
                                                    <div class="d-flex gap-2">
                                                        <select id="admin-inst-rejected-filter" class="form-select shadow-none fze main-font" style="width:200px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input id="admin-inst-rejected-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name / app no">
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#f8d7da;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">App No</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Institute</th>
                                                                <th class="fze">Course</th>
                                                                <th class="fze">Session</th>
                                                                <th class="fze">Reason</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="admin-inst-rejected-tbody"><tr><td colspan="7" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <x-admin-institute-marksentry :institute-students="$institutestudents" />
                                    {{-- Students Multiple Courses --}}
                                    <div class="students-multiple-courses-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-mortarboard me-2"></i>Students Multiple Courses</h5>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0">
                                                        <thead style="background-color:#ffcbc8;">
                                                            <tr>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Aadhaar No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Sr.No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                                <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="students-multiple-courses-tbody"><tr><td colspan="10" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                                <div id="students-multiple-courses-pagination" class="d-flex justify-content-end align-items-center mt-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Old Student Institute Admission: Pending --}}
                                    <div class="nav-old-student-admission-pending-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-hourglass-split me-2"></i>Old Student Admission Pending</h5>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <select id="old-inst-pending-filter" class="form-select shadow-none fze main-font" style="width:180px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input id="old-inst-pending-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name / app no">
                                                    </div>
                                                </div>
                                                <div class="result-old-centre-admission-table mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                                        <thead style="background-color:#ffcbc8;">
                                                            <tr>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">App No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Month</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                                                                <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="old-inst-pending-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Student Institute Admission: Approved --}}
                                    <div class="nav-old-student-admission-approved-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-circle me-2"></i>Old Student Admission Approved</h5>
                                                    <div class="d-flex gap-2">
                                                        <select id="old-inst-approved-filter" class="form-select shadow-none fze main-font" style="width:200px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <select id="old-inst-approved-legacy" class="form-select shadow-none fze main-font" style="width:170px;">
                                                            <option value="">All Students</option>
                                                            <option value="1">Old Data</option>
                                                            <option value="0">New (Admissions)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                                        <thead style="background-color:#d1e7dd;">
                                                            <tr>
                                                                <th class="fze text-center">Sl. No.</th>
                                                                <th class="fze text-center">Photo</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Father's Name</th>
                                                                <th class="fze text-center">DOB</th>
                                                                <th class="fze">Enrollment</th>
                                                                <th class="fze">Course</th>
                                                                <th class="fze text-center">Session</th>
                                                                <th class="fze text-center">Year</th>
                                                                <th class="fze text-center">Month</th>
                                                                <th class="fze text-center">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="old-inst-approved-tbody"><tr><td colspan="11" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Student Institute Admission: Rejected --}}
                                    <div class="nav-old-student-admission-rejected-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-2"></i>Old Student Admission Rejected</h5>
                                                    <div class="d-flex gap-2">
                                                        <select id="old-inst-rejected-filter" class="form-select shadow-none fze main-font" style="width:200px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input id="old-inst-rejected-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name">
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                                        <thead style="background-color:#f8d7da;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">App No</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Institute</th>
                                                                <th class="fze">Course</th>
                                                                <th class="fze">Session</th>
                                                                <th class="fze">Reason</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="old-inst-rejected-tbody"><tr><td colspan="7" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 Admission: Pending --}}
                                    <div class="nav-student-226-admission-pending-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-hourglass-split me-2"></i>Student 22-26 Admission Pending</h5>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <select id="s226-inst-pending-filter" class="form-select shadow-none fze main-font" style="width:180px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input id="s226-inst-pending-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name / app no">
                                                    </div>
                                                </div>
                                                <div class="result-s226-centre-admission-table mb-2"></div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                                        <thead style="background-color:#ffcbc8;">
                                                            <tr>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">App No</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Month</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                                <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                                                                <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="s226-inst-pending-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 Admission: Approved --}}
                                    <div class="nav-student-226-admission-approved-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-circle me-2"></i>Student 22-26 Admission Approved</h5>
                                                    <div class="d-flex gap-2">
                                                        <select id="s226-inst-approved-filter" class="form-select shadow-none fze main-font" style="width:200px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <select id="s226-inst-approved-legacy" class="form-select shadow-none fze main-font" style="width:170px;">
                                                            <option value="">All Students</option>
                                                            <option value="1">Old Data</option>
                                                            <option value="0">New (Admissions)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                                        <thead style="background-color:#d1e7dd;">
                                                            <tr>
                                                                <th class="fze text-center">Sl. No.</th>
                                                                <th class="fze text-center">Photo</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Father's Name</th>
                                                                <th class="fze text-center">DOB</th>
                                                                <th class="fze">Enrollment</th>
                                                                <th class="fze">Course</th>
                                                                <th class="fze text-center">Session</th>
                                                                <th class="fze text-center">Year</th>
                                                                <th class="fze text-center">Month</th>
                                                                <th class="fze text-center">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="s226-inst-approved-tbody"><tr><td colspan="11" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 Admission: Rejected --}}
                                    <div class="nav-student-226-admission-rejected-view h-100">
                                        <div class="card border-0 bg-light shadow w-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-2"></i>Student 22-26 Admission Rejected</h5>
                                                    <div class="d-flex gap-2">
                                                        <select id="s226-inst-rejected-filter" class="form-select shadow-none fze main-font" style="width:200px;">
                                                            <option value="">-- All Institutes --</option>
                                                            @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input id="s226-inst-rejected-search" type="text" class="form-control shadow-none fze main-font" style="width:200px;" placeholder="Search name">
                                                    </div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                                        <thead style="background-color:#f8d7da;">
                                                            <tr>
                                                                <th class="fze">#</th>
                                                                <th class="fze">App No</th>
                                                                <th class="fze">Name</th>
                                                                <th class="fze">Institute</th>
                                                                <th class="fze">Course</th>
                                                                <th class="fze">Session</th>
                                                                <th class="fze">Reason</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="s226-inst-rejected-tbody"><tr><td colspan="7" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Student View Details Modal — full detail view (shared with institute panel) --}}
                                    <x-institute-old-student-view-modal />

                                    {{-- Student 22-26 View Details Modal — full detail view (shared with institute panel) --}}
                                    <x-institute-226-student-view-modal />

                                    {{-- Students Multiple Courses View Details Modal --}}
                                    <div class="modal fade" id="studentsMultipleCoursesViewModal" tabindex="-1" aria-labelledby="studentsMultipleCoursesViewModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                            <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
                                                <div class="modal-header" style="background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }} 0%, #5a0101 100%); border-bottom: none; padding: 1.2rem 1.5rem;">
                                                    <div class="d-flex align-items-center">
                                                        <div class="rounded-circle bg-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                            <i class="bi bi-mortarboard" style="color: {{ brand('primary', '#7a0202') }}; font-size: 1.2rem;"></i>
                                                        </div>
                                                        <div>
                                                            <h5 class="modal-title fze main-font fw-bold text-white mb-0" id="studentsMultipleCoursesViewModalLabel">Student Multiple Courses Details</h5>
                                                            <small class="text-white-50 fze" id="students-multiple-courses-modal-subtitle">Student Admissions</small>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body" style="background-color: #FFF9F9; padding: 1.5rem;">
                                                    <div class="container-fluid px-0">
                                                        <div class="row g-3 mb-3">
                                                            <div class="col-12">
                                                                <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 10px; border-left: 4px solid {{ brand('primary', '#7a0202') }} !important;">
                                                                    <div class="card-body py-3">
                                                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                                            <div class="d-flex align-items-center">
                                                                                <i class="bi bi-person-circle me-2" style="color: {{ brand('primary', '#7a0202') }}; font-size: 2.4rem;"></i>
                                                                                <div>
                                                                                    <h6 class="main-font fw-bold fze mb-0 text-capitalize" id="smc-view-std-name" style="color:{{ brand('primary', '#7a0202') }};">—</h6>
                                                                                    <small class="text-muted fze main-font d-block">Aadhaar: <span id="smc-view-std-aadhaar">—</span></small>
                                                                                </div>
                                                                            </div>
                                                                            <span class="badge fze px-3 py-1" id="smc-view-std-count" style="background-color: {{ brand('primary', '#7a0202') }}; color: #fff;">0 Admissions</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div id="smc-view-admissions-container"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Center Fee: Add --}}
                                    <div class="nav-institute-center-fee-add-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-currency-rupee me-2"></i>add center fee</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label fze main-font text-capitalize">select department</label>
                                                            <select class="form-select shadow-none fze main-font" id="cf-add-department">
                                                                <option value="">-- Select Department --</option>
                                                                {{-- Only departments visible to institutes appear here --}}
                                                                @foreach($visibleDepartments as $dept)
                                                                    <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label fze main-font text-capitalize">search</label>
                                                            <input type="text" class="form-control shadow-none fze main-font" id="cf-add-search" placeholder="Search by course name...">
                                                        </div>
                                                    </div>
                                                    <div id="cf-add-table-wrapper" style="display:none;">
                                                        <div class="d-flex justify-content-end mb-2">
                                                            <button class="btn web-btn-2 fze px-4 py-2" id="cf-save-all-btn">
                                                                <i class="bi bi-save me-2"></i>Save All
                                                            </button>
                                                        </div>
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-hover mb-0" id="cf-add-table">
                                                                <thead style="background-color:#ffcbc8;">
                                                                    <tr>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">Sr. No.</th>
                                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Course Duration</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Center Fee 1</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Center Fee 2</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Center Fee 3</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 1</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 2</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 3</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Consultant Fee</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="cf-add-tbody"></tbody>
                                                            </table>
                                                        </div>
                                                        <div id="cf-add-pagination"></div>
                                                    </div>
                                                    <div id="cf-add-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No courses found for this department.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Center Fee: View --}}
                                    <div class="nav-institute-center-fee-view-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-table me-2"></i>view center fee</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label fze main-font text-capitalize">filter by department</label>
                                                            <select class="form-select shadow-none fze main-font" id="cf-view-department">
                                                                <option value="">-- Select Department --</option>
                                                                {{-- Only departments visible to institutes appear here --}}
                                                                @foreach($visibleDepartments as $dept)
                                                                    <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label fze main-font text-capitalize">search</label>
                                                            <input type="text" class="form-control shadow-none fze main-font" id="cf-view-search" placeholder="Search by course name...">
                                                        </div>
                                                    </div>
                                                    <div id="cf-view-table-wrapper" style="display:none;">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-striped table-hover mb-0">
                                                                <thead style="background-color:#ffcbc8;">
                                                                    <tr>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">Sr. No.</th>
                                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Course Duration</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Center Fee 1</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Center Fee 2</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Center Fee 3</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 1</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 2</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 3</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Consultant Fee</th>
                                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="cf-view-tbody"></tbody>
                                                            </table>
                                                        </div>
                                                        <div id="cf-view-pagination"></div>
                                                    </div>
                                                    <div id="cf-view-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No courses found for this department.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Institute Affiliation Options (master entities) --}}
                                    <div class="nav-institute-affiliation-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-patch-check me-2"></i>add affiliation option</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p class="fze main-font text-muted small mb-3">
                                                        These options appear as checkboxes in the <strong>Add Institute</strong> / <strong>Edit Institute</strong>
                                                        form (Affiliation Details section) and on the affiliation certificate. Add 3-4 values per field.
                                                    </p>
                                                    <form id="institute-affiliation-form" class="row g-3">
                                                        @csrf
                                                        <div class="col-md-4">
                                                            <label class="form-label fze main-font text-capitalize">field <span class="text-danger">*</span></label>
                                                            <select class="form-select shadow-none fze main-font" id="affiliation-field" name="field_type" required>
                                                                <option value="">-- Select Field --</option>
                                                                @foreach(\App\Models\AffiliationEntity::FIELD_TYPES as $fType => $fLabel)
                                                                    <option value="{{ $fType }}">{{ $fLabel }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fze main-font text-capitalize">option value <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control shadow-none fze main-font" id="affiliation-value" name="value" placeholder="e.g. Permanent, State, Diploma" required>
                                                        </div>
                                                        <div class="col-md-2 d-flex align-items-end">
                                                            <button type="submit" class="btn web-btn-2 fze px-4 py-2 w-100" id="affiliation-save-btn">
                                                                <i class="bi bi-plus-lg me-2"></i>Add
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="card border-0 shadow-sm">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-table me-2"></i>affiliation options list</h5>
                                                    <button class="btn btn-sm fze" style="background-color:{{ brand('primary', '#7a0202') }}; color:white;" id="affiliation-refresh-btn">
                                                        <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                                                    </button>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">Sr. No.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Field</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Option Value</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="affiliation-list-tbody">
                                                                <tr>
                                                                    <td colspan="4" class="text-center text-muted fze py-4">
                                                                        <i class="bi bi-arrow-clockwise me-2"></i>Loading affiliation options...
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Marksheet Pending Review (per-semester) --}}
                                    <div class="nav-institute-marksheet-pending-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-hourglass-split me-2"></i>Marksheet Pending Review</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="marksheet-pending-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">search by enrollment/name</label>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="marksheet-pending-search-input" placeholder="Enter enrollment no or name...">
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0 old-admin-application-table" id="marksheet-pending-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Semester</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Month</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Submitted At</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Exam Held</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="marksheet-pending-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="marksheet-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No marksheets pending review.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Marksheet Approved (per-semester) --}}
                                    <div class="nav-institute-marksheet-approved-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-check-circle me-2"></i>Marksheet Approved</h5>
                                                    <a href="{{ route('admin-marksheet-back') }}" target="_blank" class="btn btn-sm btn-secondary fze shadow-none"><i class="bi bi-file-earmark me-1"></i>Back Side</a>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by month</label>
                                                    <select class="form-select shadow-none fze main-font" id="marksheet-approved-month-filter">
                                                        <option value="">-- Current Month --</option>
                                                        <option value="all">-- All Months --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="marksheet-approved-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">search by enrollment/name</label>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="marksheet-approved-search-input" placeholder="Enter enrollment no or name...">
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0 old-admin-application-table" id="marksheet-approved-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Semester</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Exam Held</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="marksheet-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="marksheet-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No approved marksheets yet.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Marksheet Pending Review (per-semester) --}}
                                    <div class="nav-old-student-marksheet-pending-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-hourglass-split me-2"></i>Old Marksheet Pending Review</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="old-stu-marksheet-pending-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">search by enrollment/name</label>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="old-stu-marksheet-pending-search-input" placeholder="Enter enrollment no or name...">
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0 old-admin-application-table" id="old-stu-marksheet-pending-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Month</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action (per semester)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="old-stu-marksheet-pending-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="old-stu-marksheet-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No old marksheets pending review.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Marksheet Approved (per-semester) --}}
                                    <div class="nav-old-student-marksheet-approved-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-check-circle me-2"></i>Old Marksheet Approved</h5>
                                                    <a href="{{ route('admin-old-marksheet-back') }}" target="_blank" class="btn btn-sm btn-secondary fze shadow-none"><i class="bi bi-file-earmark me-1"></i>Back Side</a>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="old-stu-marksheet-approved-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by month</label>
                                                    <select class="form-select shadow-none fze main-font" id="old-stu-marksheet-approved-month-filter">
                                                        <option value="this" selected>this month</option>
                                                        <option value="all">all</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0 old-admin-application-table" id="old-stu-marksheet-approved-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action (per semester)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="old-stu-marksheet-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="old-stu-marksheet-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No approved old marksheets yet.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- 22-26 Admin Marks Entry (auto-approve) --}}
                                    <x-admin-226-marks-entry :newold-students="$admin226MarksEntryStudents" />

                                    {{-- 22-26 Marksheet Pending Review (per-semester) --}}
                                    <div class="nav-student-226-marksheet-pending-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-hourglass-split me-2"></i>22-26 Marksheet Pending Review</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="stu226-marksheet-pending-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">search by enrollment/name</label>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="stu226-marksheet-pending-search-input" placeholder="Enter enrollment no or name...">
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0 old-admin-application-table" id="stu226-marksheet-pending-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Month</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action (per semester)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="stu226-marksheet-pending-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="stu226-marksheet-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No 22-26 marksheets pending review.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- 22-26 Marksheet Approved (per-semester) --}}
                                    <div class="nav-student-226-marksheet-approved-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-check-circle me-2"></i>22-26 Marksheet Approved</h5>
                                                    <a href="{{ route('admin-226-marksheet-back') }}" target="_blank" class="btn btn-sm btn-secondary fze shadow-none"><i class="bi bi-file-earmark me-1"></i>Back Side</a>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="stu226-marksheet-approved-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by month</label>
                                                    <select class="form-select shadow-none fze main-font" id="stu226-marksheet-approved-month-filter">
                                                        <option value="this" selected>this month</option>
                                                        <option value="all">all</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0 old-admin-application-table" id="stu226-marksheet-approved-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action (per semester)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="stu226-marksheet-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="stu226-marksheet-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No approved 22-26 marksheets yet.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 Certificate (all course marksheets approved by admin) --}}
                                    <div class="nav-student-226-certificate-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-medical me-2"></i>Student 22-26 Certificate</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="stu226-certificate-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by month</label>
                                                    <select class="form-select shadow-none fze main-font" id="stu226-certificate-month-filter">
                                                        <option value="this" selected>this month</option>
                                                        <option value="all">all</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 d-flex align-items-end">
                                                    <small class="text-muted fze">Only students whose <strong>every</strong> course marksheet (year/semester-wise) is approved by admin are shown here.</small>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0 old-application-student-table" id="stu226-certificate-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Marksheets Approved</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Certificate</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="stu226-certificate-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="stu226-certificate-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No 22-26 students ready for certificate yet. All course marksheets must be approved by admin first.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Student Certificate (all course marksheets approved by admin) --}}
                                    <div class="nav-old-student-certificate-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-medical me-2"></i>Old Student Certificate</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="old-certificate-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by month</label>
                                                    <select class="form-select shadow-none fze main-font" id="old-certificate-month-filter">
                                                        <option value="this" selected>this month</option>
                                                        <option value="all">all</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 d-flex align-items-end">
                                                    <small class="text-muted fze">Only students whose <strong>every</strong> course marksheet (year/semester-wise) is approved by admin are shown here.</small>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0 old-application-student-table" id="old-certificate-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Marksheets Approved</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Certificate</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="old-certificate-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="old-certificate-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No old students ready for certificate yet. All course marksheets must be approved by admin first.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 Transcript (request / pending / approved) --}}
                                    <div class="nav-student-226-transcript-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-text me-2"></i>Student 22-26 Transcript</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="t226-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="t226TranscriptTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="t226-request-tab" data-bs-toggle="tab" data-bs-target="#t226-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="t226-pending-tab" data-bs-toggle="tab" data-bs-target="#t226-pending-pane" type="button" role="tab">pending</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="t226-approved-tab" data-bs-toggle="tab" data-bs-target="#t226-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="t226-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No 22-26 transcript requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="t226-pending-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Hours Filled</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sent On</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-pending-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No transcripts awaiting review.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="t226-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved 22-26 transcripts yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 LOR (request / approved) --}}
                                    <div class="nav-student-226-lor-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-envelope-paper me-2"></i>Student 22-26 LOR (Letter of Recommendation)</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="t226-lor-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="t226LorTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="t226-lor-request-tab" data-bs-toggle="tab" data-bs-target="#t226-lor-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="t226-lor-approved-tab" data-bs-toggle="tab" data-bs-target="#t226-lor-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="t226-lor-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-lor-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-lor-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No 22-26 LOR requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="t226-lor-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-lor-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-lor-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved 22-26 LORs yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 MOI (request / approved) --}}
                                    <div class="nav-student-226-moi-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-translate me-2"></i>Student 22-26 MOI (Medium of Instruction)</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="t226-moi-institute-filter">
                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="t226MoiTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="t226-moi-request-tab" data-bs-toggle="tab" data-bs-target="#t226-moi-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="t226-moi-approved-tab" data-bs-toggle="tab" data-bs-target="#t226-moi-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="t226-moi-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-moi-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-moi-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No 22-26 MOI requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="t226-moi-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-moi-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-moi-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved 22-26 MOIs yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 Migration Card (request / approved) --}}
                                    <div class="nav-student-226-migration-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-box-arrow-right me-2"></i>Student 22-26 Migration Card</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="t226-migration-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="t226MigrationTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="t226-migration-request-tab" data-bs-toggle="tab" data-bs-target="#t226-migration-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="t226-migration-approved-tab" data-bs-toggle="tab" data-bs-target="#t226-migration-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="t226-migration-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-migration-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-migration-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No 22-26 Migration Card requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="t226-migration-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-migration-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-migration-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved 22-26 Migration Cards yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Student 22-26 Consolidated Marksheet (request / approved) --}}
                                    <div class="nav-student-226-consolidated-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-ruled me-2"></i>Student 22-26 Consolidated Marksheet</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="t226-consolidated-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="t226ConsolidatedTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="t226-consolidated-request-tab" data-bs-toggle="tab" data-bs-target="#t226-consolidated-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="t226-consolidated-approved-tab" data-bs-toggle="tab" data-bs-target="#t226-consolidated-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="t226-consolidated-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-consolidated-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-consolidated-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No 22-26 Consolidated Marksheet requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="t226-consolidated-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-consolidated-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-consolidated-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved 22-26 Consolidated Marksheets yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- 22-26 certificate documents (provisional/character/bonafide/transfer/course-completion).
                                         NOTE: 'attendance' is deliberately excluded — that submenu entry now hosts the
                                         subject-wise Attendance Record rendered further down as .nav-attendance-record-view. --}}
                                    @foreach(['provisional' => 'Provisional Certificate', 'character' => 'Character Certificate', 'bonafide' => 'Bonafide Certificate', 'transfer' => 'Transfer Certificate', 'course-completion' => 'Course Completion Certificate'] as $certKey => $certLabel)
                                    @php $certPane = 't226-cert-' . $certKey; @endphp
                                    <div class="nav-student-226-cert-{{ $certKey }}-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-award me-2"></i>Student 22-26 {{ $certLabel }}</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="{{ $certPane }}-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="{{ $certPane }}Tabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="{{ $certPane }}-request-tab" data-bs-toggle="tab" data-bs-target="#{{ $certPane }}-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="{{ $certPane }}-approved-tab" data-bs-toggle="tab" data-bs-target="#{{ $certPane }}-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="{{ $certPane }}-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="{{ $certPane }}-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="{{ $certPane }}-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No 22-26 {{ strtolower($certLabel) }} requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="{{ $certPane }}-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="{{ $certPane }}-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="{{ $certPane }}-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved 22-26 {{ strtolower($certLabel) }}s yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                    {{-- Student 22-26 Duplicate Applications (pending / approved) --}}
                                    <div class="nav-student-226-duplicate-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-files me-2"></i>Student 22-26 Duplicate Documents</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="t226-dup-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="t226DupTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="t226-dup-pending-tab" data-bs-toggle="tab" data-bs-target="#t226-dup-pending-pane" type="button" role="tab">pending</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="t226-dup-approved-tab" data-bs-toggle="tab" data-bs-target="#t226-dup-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="t226-dup-pending-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Total Fee</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-dup-pending-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-dup-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No 22-26 duplicate applications pending.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="t226-dup-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="t226-dup-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="t226-dup-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved 22-26 duplicate applications yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ═══ NEW STUDENT DOCUMENT FLOWS (mirror of 22-26) ═══ --}}
                                    {{-- New Student Transcript (request / pending / approved) --}}
                                    <div class="nav-student-new-transcript-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-text me-2"></i>New Student Transcript</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="tnew-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="tnewTranscriptTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="tnew-request-tab" data-bs-toggle="tab" data-bs-target="#tnew-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="tnew-pending-tab" data-bs-toggle="tab" data-bs-target="#tnew-pending-pane" type="button" role="tab">pending</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="tnew-approved-tab" data-bs-toggle="tab" data-bs-target="#tnew-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="tnew-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No new-student transcript requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="tnew-pending-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Hours Filled</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sent On</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-pending-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No transcripts awaiting review.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="tnew-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved new-student transcripts yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- New Student LOR (request / approved) --}}
                                    <div class="nav-student-new-lor-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-envelope-paper me-2"></i>New Student LOR (Letter of Recommendation)</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="tnew-lor-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="tnewLorTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="tnew-lor-request-tab" data-bs-toggle="tab" data-bs-target="#tnew-lor-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="tnew-lor-approved-tab" data-bs-toggle="tab" data-bs-target="#tnew-lor-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="tnew-lor-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-lor-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-lor-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No new-student LOR requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="tnew-lor-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-lor-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-lor-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved new-student LORs yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- New Student MOI (request / approved) --}}
                                    <div class="nav-student-new-moi-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-translate me-2"></i>New Student MOI (Medium of Instruction)</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="tnew-moi-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="tnewMoiTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="tnew-moi-request-tab" data-bs-toggle="tab" data-bs-target="#tnew-moi-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="tnew-moi-approved-tab" data-bs-toggle="tab" data-bs-target="#tnew-moi-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="tnew-moi-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-moi-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-moi-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No new-student MOI requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="tnew-moi-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-moi-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-moi-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved new-student MOIs yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- New Student Migration Card (request / approved) --}}
                                    <div class="nav-student-new-migration-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-box-arrow-right me-2"></i>New Student Migration Card</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="tnew-mig-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="tnewMigTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="tnew-mig-request-tab" data-bs-toggle="tab" data-bs-target="#tnew-mig-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="tnew-mig-approved-tab" data-bs-toggle="tab" data-bs-target="#tnew-mig-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="tnew-mig-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-mig-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-mig-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No new-student Migration Card requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="tnew-mig-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-mig-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-mig-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved new-student Migration Cards yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- New Student Consolidated Marksheet (request / approved) --}}
                                    <div class="nav-student-new-consolidated-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-ruled me-2"></i>New Student Consolidated Marksheet</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="tnew-cons-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="tnewConsTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="tnew-cons-request-tab" data-bs-toggle="tab" data-bs-target="#tnew-cons-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="tnew-cons-approved-tab" data-bs-toggle="tab" data-bs-target="#tnew-cons-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="tnew-cons-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-cons-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-cons-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No new-student Consolidated Marksheet requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="tnew-cons-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-cons-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-cons-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved new-student Consolidated Marksheets yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- New Student Duplicate Documents (pending / approved) --}}
                                    {{-- New-student certificate documents. Same exclusion as 22-26: the attendance entry is the record. --}}
                                    @foreach(['provisional' => 'Provisional Certificate', 'character' => 'Character Certificate', 'bonafide' => 'Bonafide Certificate', 'transfer' => 'Transfer Certificate', 'course-completion' => 'Course Completion Certificate'] as $certKey => $certLabel)
                                    @php $certPane = 'tnew-cert-' . $certKey; @endphp
                                    <div class="nav-student-new-cert-{{ $certKey }}-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-award me-2"></i>New Student {{ $certLabel }}</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="{{ $certPane }}-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="{{ $certPane }}Tabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="{{ $certPane }}-request-tab" data-bs-toggle="tab" data-bs-target="#{{ $certPane }}-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="{{ $certPane }}-approved-tab" data-bs-toggle="tab" data-bs-target="#{{ $certPane }}-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="{{ $certPane }}-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="{{ $certPane }}-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="{{ $certPane }}-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No new-student {{ strtolower($certLabel) }} requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="{{ $certPane }}-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="{{ $certPane }}-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="{{ $certPane }}-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved new-student {{ strtolower($certLabel) }}s yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                    <div class="nav-student-new-duplicate-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-files me-2"></i>New Student Duplicate Documents</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="tnew-dup-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="tnewDupTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="tnew-dup-pending-tab" data-bs-toggle="tab" data-bs-target="#tnew-dup-pending-pane" type="button" role="tab">pending</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="tnew-dup-approved-tab" data-bs-toggle="tab" data-bs-target="#tnew-dup-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="tnew-dup-pending-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Total Fee</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-dup-pending-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-dup-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No new-student duplicate applications pending.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="tnew-dup-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tnew-dup-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="tnew-dup-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved new-student duplicate applications yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Student Transcript (request / pending / approved) --}}
                                    <div class="nav-old-student-transcript-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-text me-2"></i>Old Student Transcript</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="old-transcript-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="oldTranscriptTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="old-transcript-request-tab" data-bs-toggle="tab" data-bs-target="#old-transcript-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="old-transcript-pending-tab" data-bs-toggle="tab" data-bs-target="#old-transcript-pending-pane" type="button" role="tab">pending</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="old-transcript-approved-tab" data-bs-toggle="tab" data-bs-target="#old-transcript-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content" id="oldTranscriptTabContent">
                                                <div class="tab-pane fade show active" id="old-transcript-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="old-transcript-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="old-transcript-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No transcript requests yet.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="old-transcript-pending-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Hours Filled</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sent On</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="old-transcript-pending-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="old-transcript-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No transcripts awaiting review.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="old-transcript-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Transcript No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Fee Paid (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="old-transcript-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="old-transcript-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved transcripts yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Student Duplicate Application (pending / approved) --}}
                                    <div class="nav-old-student-duplicate-view" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-files me-2"></i>Old Student Duplicate Application</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="old-duplicate-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-8 d-flex align-items-end">
                                                    <small class="text-muted fze">Institutes request duplicate copies of <strong>transcript / marksheet / certificate</strong>. Approval re-checks eligibility, takes the date of issue for each document and debits the document fee from the institute wallet.</small>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="oldDuplicateTabs" role="tablist">
                                                <li class="nav-item">
                                                    <button class="nav-link active fze main-font text-capitalize" id="old-dup-pending-tab" data-bs-toggle="tab" data-bs-target="#old-dup-pending-pane" type="button" role="tab">pending</button>
                                                </li>
                                                <li class="nav-item">
                                                    <button class="nav-link fze main-font text-capitalize" id="old-dup-approved-tab" data-bs-toggle="tab" data-bs-target="#old-dup-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content" id="oldDuplicateTabContent">
                                                <div class="tab-pane fade show active" id="old-dup-pending-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0 old-application-student-table">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Total Fee</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="old-dup-pending-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="old-dup-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No duplicate applications pending.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="old-dup-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0 old-application-student-table">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Duplicate No.</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="old-dup-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="old-dup-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved duplicates yet.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Duplicate Approve Modal --}}
                                    {{-- 22-26 Duplicate Approve Modal --}}
                                    <div class="modal fade" id="t226DupApproveModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-check-circle me-2"></i>Approve 22-26 Duplicate Application</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-t226dup-approve mb-2"></div>
                                                    <p class="fze text-muted mb-2">Eligibility and the institute wallet are re-checked before approval. Enter the <b>date of issue</b> for each individual duplicate document (dd/mm/yyyy).</p>
                                                    <table class="table table-bordered mb-0">
                                                        <thead>
                                                            <tr><th class="fze">Document</th><th class="fze">Fee</th><th class="fze">Date of Issue</th></tr>
                                                        </thead>
                                                        <tbody id="t226dup-approve-docs"></tbody>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn fze text-white" id="t226dup-approve-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-lg me-1"></i>Approve & Issue Duplicates</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="oldDupApproveModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-check-circle me-2"></i>Approve Duplicate Application</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-olddup-approve mb-2"></div>
                                                    <p class="fze text-muted mb-2">Eligibility and the institute wallet are re-checked before approval. Enter the <b>date of issue</b> for each individual duplicate document (dd/mm/yyyy).</p>
                                                    <table class="table table-bordered mb-0">
                                                        <thead>
                                                            <tr><th class="fze">Document</th><th class="fze">Fee</th><th class="fze">Date of Issue</th></tr>
                                                        </thead>
                                                        <tbody id="olddup-approve-docs"></tbody>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn fze text-white" id="olddup-approve-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-lg me-1"></i>Approve & Issue Duplicates</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Transcript Reject Modal --}}
                                    <div class="modal fade" id="oldTRejectModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-x-circle me-2"></i>Reject / Send Back Transcript</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-oldt-reject mb-2"></div>
                                                    <input type="hidden" id="oldt-reject-id">
                                                    <div class="mb-2">
                                                        <label class="form-label fze main-font text-capitalize">Reason <span class="text-danger">*</span></label>
                                                        <textarea class="form-control shadow-none fze main-font" id="oldt-reject-reason" rows="3" placeholder="Enter the reason..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn text-white fze px-4" id="oldt-reject-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};">Confirm</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- 22-26 Transcript Hours View Modal (admin, read-only) --}}
                                    <div class="modal fade" id="t226HoursViewModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-clock-history me-2"></i>Subject Hours Entered by Institute</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="t226-hours-view-info fze main-font mb-2"></div>
                                                    <div id="t226-hours-view-body"></div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ═══ ATTENDANCE RECORD (22-26 + new) — one view, reached from the existing
                                         "attendance" submenu entry in each cohort. Hours only, no marks. ═══ --}}
                                    <div class="nav-attendance-record-view" data-att-section="22_26" style="display:none;">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-calendar-check me-2"></i>Attendance Record</h5>
                                                </div>
                                                <div class="card-body fze text-muted">
                                                    Approve the institute's attendance record request (eligibility and the institute wallet are checked), then review the subject hours and overall percentage they entered and give final approval.
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">student group</label>
                                                    <select class="form-select shadow-none fze main-font" id="att-rec-section">
                                                        <option value="22_26">Student 22-26</option>
                                                        <option value="new">New Student</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="att-rec-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <ul class="nav nav-tabs mb-2" id="attRecTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active fze main-font text-capitalize" id="att-rec-request-tab" data-bs-toggle="tab" data-bs-target="#att-rec-request-pane" type="button" role="tab">request</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="att-rec-pending-tab" data-bs-toggle="tab" data-bs-target="#att-rec-pending-pane" type="button" role="tab">pending</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link fze main-font text-capitalize" id="att-rec-approved-tab" data-bs-toggle="tab" data-bs-target="#att-rec-approved-pane" type="button" role="tab">approved</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane fade show active" id="att-rec-request-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="att-rec-request-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="att-rec-request-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No attendance record requests.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="att-rec-pending-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Hours Filled</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Overall %</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sent On</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="att-rec-pending-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="att-rec-pending-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No attendance records awaiting review.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="att-rec-approved-pane" role="tabpanel">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped table-hover mb-0">
                                                            <thead style="background-color:#ffcbc8;">
                                                                <tr>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Overall %</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="att-rec-approved-tbody"></tbody>
                                                        </table>
                                                    </div>
                                                    <div id="att-rec-approved-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                        <i class="bi bi-info-circle me-2"></i>No approved attendance records.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Attendance Record Hours View Modal (admin, read-only) --}}
                                    <div class="modal fade" id="attRecHoursViewModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-clock-history me-2"></i>Subject Hours Entered by Institute</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="att-rec-hours-info fze main-font mb-2"></div>
                                                    <div id="att-rec-hours-body"></div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Attendance Record Final Approve Modal (date of issue) --}}
                                    <div class="modal fade" id="attRecApproveModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-check-circle me-2"></i>Approve Attendance Record</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-att-rec-approve mb-2"></div>
                                                    <small class="text-muted fze">A Document Serial No. and Authentication No. will be issued on approval.</small>
                                                    <label class="form-label fze main-font text-capitalize">date of issue</label>
                                                    <input type="text" class="form-control fze main-font" id="att-rec-approve-date" placeholder="dd/mm/yyyy">
                                                    <input type="hidden" id="att-rec-approve-id">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn fze text-white px-4" id="att-rec-approve-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-lg me-1"></i>Approve &amp; Issue</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Shared Document Approve Modal (date of issue) — LOR / MOI /
                                         Migration / Consolidated Marksheet / Provisional / Character /
                                         Bonafide / Transfer / Course Completion, for both the 22-26
                                         and the new-student cohorts. --}}
                                    <div class="modal fade" id="docApproveModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-check-circle me-2"></i><span id="doc-approve-title">Approve Document</span></h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-doc-approve mb-2"></div>
                                                    <p class="fze text-muted mb-2" id="doc-approve-note"></p>
                                                    <label class="form-label fze main-font text-capitalize">date of issue</label>
                                                    <input type="text" class="form-control fze main-font datepicker" id="doc-approve-date" placeholder="dd/mm/yyyy" maxlength="10" value="{{ date('d/m/Y') }}">
                                                    <small class="text-muted fze">A Document Serial No. and Authentication No. will be issued on approval.</small>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn fze text-white px-4" id="doc-approve-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-lg me-1"></i>Approve &amp; Issue</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- New Student Duplicate Approve Modal --}}
                                    <div class="modal fade" id="tnewDupApproveModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-check-circle me-2"></i>Approve New-Student Duplicate Application</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-tnewdup-approve mb-2"></div>
                                                    <p class="fze text-muted mb-2">Eligibility and the institute wallet are re-checked before approval. Enter the <b>date of issue</b> for each individual duplicate document (dd/mm/yyyy).</p>
                                                    <table class="table table-bordered mb-0">
                                                        <thead>
                                                            <tr><th class="fze">Document</th><th class="fze">Fee</th><th class="fze">Date of Issue</th></tr>
                                                        </thead>
                                                        <tbody id="tnewdup-approve-docs"></tbody>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn fze text-white" id="tnewdup-approve-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-lg me-1"></i>Approve & Issue Duplicates</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- New Student Transcript Hours View Modal (admin, read-only) --}}
                                    <div class="modal fade" id="tnewHoursViewModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-clock-history me-2"></i>Subject Hours Entered by Institute</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="tnew-hours-view-info fze main-font mb-2"></div>
                                                    <div id="tnew-hours-view-body"></div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- New Student Transcript Final Approve Modal --}}
                                    <div class="modal fade" id="tnewFinalModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-check-circle me-2"></i>Approve Transcript</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-tnew-final mb-2"></div>
                                                    <input type="hidden" id="tnew-final-id">
                                                    <div class="mb-2">
                                                        <label class="form-label fze main-font text-capitalize">Date of Issue (dd/mm/yyyy) <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control shadow-none fze main-font datepicker" id="tnew-final-date" placeholder="dd/mm/yyyy" maxlength="10" value="{{ date('d/m/Y') }}">
                                                        <small class="text-muted fze">A Document Serial No. (GAHSC/GN/TR/{year}/{6 digits}) and Authentication No. will be issued on approval.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn text-white fze px-4" id="tnew-final-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-lg me-1"></i>Approve</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- 22-26 Transcript Final Approve Modal --}}
                                    <div class="modal fade" id="t226FinalModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-check-circle me-2"></i>Approve Transcript</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-t226-final mb-2"></div>
                                                    <input type="hidden" id="t226-final-id">
                                                    <div class="mb-2">
                                                        <label class="form-label fze main-font text-capitalize">Date of Issue (dd/mm/yyyy) <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control shadow-none fze main-font datepicker" id="t226-final-date" placeholder="dd/mm/yyyy" maxlength="10" value="{{ date('d/m/Y') }}">
                                                        <small class="text-muted fze">A Document Serial No. (GAHSC/G2/TR/{year}/{6 digits}) and Authentication No. will be issued on approval.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn text-white fze px-4" id="t226-final-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-lg me-1"></i>Approve</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Transcript Hours View Modal (admin, read-only) --}}
                                    <div class="modal fade" id="oldTHoursViewModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-clock-history me-2"></i>Subject Hours Entered by Institute</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                                <div class="modal-body">
                                                    <div class="old-t-hours-view-info fze main-font mb-2"></div>
                                                    <div id="old-t-hours-view-body"></div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Old Transcript Final Approve Modal --}}
                                    <div class="modal fade" id="oldTFinalModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-check-circle me-2"></i>Approve Transcript</h5>
                                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="result-oldt-final mb-2"></div>
                                                    <input type="hidden" id="oldt-final-id">
                                                    <div class="mb-2">
                                                        <label class="form-label fze main-font text-capitalize">Date of Issue (dd/mm/yyyy) <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control shadow-none fze main-font datepicker" id="oldt-final-date" placeholder="dd/mm/yyyy" maxlength="10" value="{{ date('d/m/Y') }}">
                                                        <small class="text-muted fze">Transcript No will be generated as TR/{year of admission}/{5 random digits}.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="button" class="btn text-white fze px-4" id="oldt-final-confirm-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-lg me-1"></i>Approve</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Certificate (all semesters approved) --}}
                                    <div class="nav-institute-certificate-view">
                                        <div class="container-fluid">
                                            <div class="card border-0 shadow-sm mb-3">
                                                <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-medical me-2"></i>Certificate</h5>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                                    <select class="form-select shadow-none fze main-font" id="certificate-institute-filter">
                                                        <option value="">-- All Institutes --</option>
                                                        @foreach($institutesdata as $inst)
                                                            <option value="{{ $inst->institute_name }}">{{ $inst->institute_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fze main-font text-capitalize">filter by month</label>
                                                    <select class="form-select shadow-none fze main-font" id="certificate-month-filter">
                                                        <option value="this" selected>this month</option>
                                                        <option value="all">all</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fze main-font text-capitalize">search by enrollment/name</label>
                                                    <input type="text" class="form-control shadow-none fze main-font" id="certificate-search-input" placeholder="Enter enrollment no or name...">
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover mb-0" id="certificate-table">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Institute</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Semesters Approved</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Certificate</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="certificate-tbody"></tbody>
                                                </table>
                                            </div>
                                            <div id="certificate-empty" class="text-center text-muted fze py-4" style="display:none;">
                                                <i class="bi bi-info-circle me-2"></i>No students ready for certificate yet. All semester marksheets must be approved first.
                                            </div>
                                        </div>
                                    </div>

                                <x-admin-institute-admit-card :allSessions="$allSessions" :institutesdata="$institutesdata" :allDepartments="$allDepartments" />
                                </div>
                                                @include('admindashboard.admin-navsubmenu')
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Nav -->
                <nav class="navbar navbar-expand-lg bg-white shadow" style="flex-shrink:0; margin-top:auto;">
                    <div class="container-fluid">
                        <span class="navbar-text w-100 text-center fze main-font">
                            <x-digityx-credit variant="light" />
                        </span>
                    </div>
                </nav>
            </div>
        </div>
    </section>
    @include('admindashboard.admin-popups')
    <x-institute-view-modal />
    @section('extracss')
    <style>
        #dashboard {
            min-height: 100vh;
        }

        #dashboard .main-logo {
            height: 10vh;
        }

        #dashboard .profile-logo {
            height: 5vh;
        }

        #dashboard .admin-nav-item {
            border: 1px solid #FCEBEE;
            background-color: #f7f7f740;
        }

        #dashboard .admin-nav-item-active {
            border: 1px solid transparent;
            background-color: #ffcbc8;
        }

        #dashboard .nav-link {
            color: {{ brand('primary', '#7a0202') }} !important;
        }

        #dashboard #admin-submenus .list-group-item {
            border: none;
            cursor: pointer;
        }

        /* Nav submenus stay vertically centered on screen no matter where the page is scrolled.
           Each panel is fixed to the viewport (right of the fixed sidebar) and vertically
           centered, so it is always visible while scrolling the main content area. */
        #dashboard .admin-navsubmenu-panel {
            position: fixed;
            top: 50%;
            left: 16.6%;
            transform: translateY(-50%);
            z-index: 1050;
            height: calc(100vh - 60px);
            max-height: 80vh;
            overflow-y: auto;
        }

        @media (max-width: 991.98px) {
            #dashboard .admin-navsubmenu-panel {
                left: 10px;
                width: calc(100vw - 20px) !important;
            }

            /* Phones and tablets: the sidebar becomes a top bar with a menu button. */
            #dashboard > .row { flex-direction: column; flex-wrap: nowrap; }
            #dashboard > .row > .col-md-2 {
                position: sticky;
                top: 0;
                z-index: 1045;
                flex: 0 0 auto;
                width: 100%;
                padding: 0;
            }
            #dashboard > .row > .col-md-2 > .navbar {
                position: relative !important;
                width: 100% !important;
                height: auto !important;
                max-height: 100vh;
                max-height: 100dvh;
                padding: 6px 12px;
            }
            #dashboard > .row > .col-md-2 > .navbar > .container-fluid {
                flex-direction: row !important;
                flex-wrap: wrap;
                justify-content: space-between;
                align-items: center;
                padding: 0;
            }
            #dashboard > .row > .col-md-2 .navbar-brand { display: flex; align-items: center; gap: 8px; }
            #dashboard .main-logo { height: 40px; }
            #dashboard > .row > .col-md-2 .navbar-brand h4 { margin: 0 !important; }
            #dashboard > .row > .col-md-2 .navbar-collapse {
                flex-basis: 100%;
                max-height: calc(100vh - 70px);
                max-height: calc(100dvh - 70px);
                overflow-y: auto;
                padding-top: 8px;
            }
            #dashboard > .row > .col-md-10 {
                flex: 1 1 auto;
                width: 100%;
                height: auto !important;
                min-height: calc(100vh - 60px);
                overflow: visible !important;
            }
            /* The top bar keeps notifications and the profile menu (logout) visible. */
            #dashboard > .row > .col-md-10 > .navbar .navbar-toggler { display: none; }
            #dashboard > .row > .col-md-10 > .navbar .navbar-collapse { display: flex !important; flex-basis: auto; align-items: center; }
            #dashboard > .row > .col-md-10 > .navbar .navbar-collapse > ul:first-child { display: none; }
            #dashboard > .row > .col-md-10 > .navbar .navbar-nav.ms-auto { flex-direction: row; margin: 0 0 0 auto !important; }
            #dashboard .admin-navsubmenu-panel { top: 72px; transform: none; height: auto; max-height: calc(100vh - 84px); }
        }

        #dashboard .__data::-webkit-scrollbar {
            display: none;
        }

        #dashboard .__data {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }

        /* application-form */
        #dashboard .online-application-view-data .col-md-3 {
            background-color: #F0FAF9;
        }

        #dashboard .online-application-view-data .col-md-9 {
            background-color: #FCFCFC;
        }

        #dashboard .online-application-view-data .col-md-3 .web-site-logo {
            height: 10vh;
        }

        #dashboard .online-application-view-data .list-group .student-application-list {
            background-color: {{ brand('primary', '#7a0202') }}14;
        }

        #dashboard .online-application-view-data .list-group .list-group-item {
            cursor: pointer;
        }

        #dashboard .online-application-view-data .col-md-6 {
            margin-bottom: .5vh;
        }

        /* application-form */
    </style>
    @endsection
    @section('extrajs')
    <script>
        // ── Department Visibility → Show/Hide Institute (Admin Form) ──
        var adminDepartmentVisibility = {
            @foreach($allDepartments as $dept)
                "{!! $dept->academic_department_name !!}": {{ $dept->is_visible ? 'true' : 'false' }},
            @endforeach
        };

        function toggleAdminInstituteField() {
            var selectedDept = $('#applicant-course-department').val();
            var isVisible = selectedDept ? adminDepartmentVisibility[selectedDept] : true;
            if (selectedDept && !isVisible) {
                $('#admin-institute-field-container').hide();
                $('#applicant-centre').val('');
                $('#applicant-centre').prop('required', false);
            } else {
                $('#admin-institute-field-container').show();
                $('#applicant-centre').prop('required', true);
            }
        }
        $(document).on('change', '#applicant-course-department', toggleAdminInstituteField);
        // Apply visibility state on initial load too (e.g. after a validation error)
        toggleAdminInstituteField();
    </script>
    @include('admindashboard.admin-css')
    <script>
        window.gahscCsrf = function () { var m = document.querySelector('meta[name="csrf-token"],meta[name="Csrf-token"]'); return m ? m.getAttribute('content') : ''; };
        window.gahscCsrfInput = function () { return '<input type="hidden" name="_token" value="' + gahscCsrf() + '" autocomplete="off">'; };
        window.gahscAdminData = {!! json_encode(['eligibility' => \App\Models\Eligibility::pluck('qualification_level', 'name'), 'noSyllabus' => $noSyllabusDepartments ?? [], 'membershipTitles' => \App\Models\MembershipSubmission::TYPES], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    </script>
    {{-- The big admin script is a separate file the browser keeps until it changes (App\Support\AdminScript). --}}
    <script src="{{ \App\Support\AdminScript::url() }}"></script>
    @endsection
    @section('extrajscdns')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/jquery-ui.min.js" integrity="sha512-MSOo1aY+3pXCOCdGAYoBZ6YGI0aragoQsg1mKKBHXCYPIWxamwOE7Drh+N5CPgGI5SA9IEKJiPjdfqWFWmZtRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    @endsection
    @section('extracsscdns')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/themes/base/jquery-ui.min.css" integrity="sha512-TFee0335YRJoyiqz8hA8KV3P0tXa5CpRBSoM0Wnkn7JoJx1kaq1yXL/rb8YFpWXkMOjRcv5txv+C6UluttluCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/lib/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    @endsection

    {{-- View Institute Pending Student Details Modal --}}
    <div class="modal fade" id="viewInstPendingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                    <h5 class="modal-title fze fw-semibold text-white">
                        <i class="bi bi-person-lines-fill me-2"></i>Admission Pending - Student Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <h6 class="fw-bold mb-2 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Personal Information</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Name:</strong> <span id="view-name"></span></p>
                                    <p class="mb-1"><strong>Father's Name:</strong> <span id="view-father"></span></p>
                                    <p class="mb-1"><strong>Mother's Name:</strong> <span id="view-mother"></span></p>
                                    <p class="mb-1"><strong>Date of Birth:</strong> <span id="view-dob"></span></p>
                                    <p class="mb-1"><strong>Gender:</strong> <span id="view-gender"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Religion:</strong> <span id="view-religion"></span></p>
                                    <p class="mb-1"><strong>Caste:</strong> <span id="view-caste"></span></p>
                                    <p class="mb-1"><strong>Blood Group:</strong> <span id="view-blood"></span></p>
                                    <p class="mb-1"><strong>Physical Status:</strong> <span id="view-physical"></span></p>
                                    <p class="mb-1"><strong>Aadhaar No:</strong> <span id="view-aadhaar-no"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <h6 class="fw-bold mb-2 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Contact Information</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Mobile:</strong> <span id="view-mobile"></span></p>
                                    <p class="mb-1"><strong>Email:</strong> <span id="view-email"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Address:</strong> <span id="view-address"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <h6 class="fw-bold mb-2 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course Details</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <p class="mb-1"><strong>Course:</strong> <span id="view-course"></span></p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1"><strong>Session:</strong> <span id="view-session"></span></p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1"><strong>Batch:</strong> <span id="view-batch"></span></p>
<div class="col-md-4">
<p class="mb-1"><strong>Year:</strong> <span id="view-year"></span></p>
</div>
                                </div>
                                <div class="col-12">
                                    <p class="mb-1"><strong>Institute:</strong> <span id="view-institute"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <h6 class="fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Documents</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6 class="card-title fze mb-2">Photo</h6>
                                            <div id="view-photo-preview">
                                                <img id="view-photo" src="" alt="Photo" class="img-fluid rounded" style="max-height:200px;">
                                            </div>
                                            <a id="view-photo-download" href="#" target="_blank" class="btn btn-sm btn-primary fze mt-2"><i class="bi bi-download"></i> Download</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6 class="card-title fze mb-2">Signature</h6>
                                            <div id="view-signature-preview">
                                                <img id="view-signature" src="" alt="Signature" class="img-fluid rounded" style="max-height:100px;">
                                            </div>
                                            <a id="view-signature-download" href="#" target="_blank" class="btn btn-sm btn-primary fze mt-2"><i class="bi bi-download"></i> Download</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6 class="card-title fze mb-2">Aadhaar Card</h6>
                                            <p class="text-muted fze mb-2">Identity Proof</p>
                                            <a id="view-aadhaar-download" href="#" target="_blank" class="btn btn-sm btn-warning fze"><i class="bi bi-file-earmark-pdf me-1"></i> View/Download</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4" id="view-category-card">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6 class="card-title fze mb-2">Category Certificate</h6>
                                            <p class="text-muted fze mb-2">Caste / Category proof</p>
                                            <a id="view-category-download" href="#" target="_blank" class="btn btn-sm btn-warning fze" style="display:none;"><i class="bi bi-file-earmark-pdf me-1"></i> View/Download</a>
                                            <p id="view-category-unavail" class="text-muted fze mb-0">Not available</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4" id="view-disability-card">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6 class="card-title fze mb-2">Disability Certificate</h6>
                                            <p class="text-muted fze mb-2">Disability proof</p>
                                            <a id="view-disability-download" href="#" target="_blank" class="btn btn-sm btn-warning fze" style="display:none;"><i class="bi bi-file-earmark-pdf me-1"></i> View/Download</a>
                                            <p id="view-disability-unavail" class="text-muted fze mb-0">Not available</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" id="view-class-10-card" style="display:none;">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title fze mb-2">Class 10th Marksheet</h6>
                                            <p id="view-class-10-details" class="mb-2 fze"></p>
                                            <a id="view-class-10-download" href="#" target="_blank" class="btn btn-sm btn-info fze"><i class="bi bi-file-earmark-text me-1"></i> View/Download</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" id="view-class-12-card" style="display:none;">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title fze mb-2">Class 12th Marksheet</h6>
                                            <p id="view-class-12-details" class="mb-2 fze"></p>
                                            <a id="view-class-12-download" href="#" target="_blank" class="btn btn-sm btn-info fze"><i class="bi bi-file-earmark-text me-1"></i> View/Download</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" id="view-class-professional-card" style="display:none;">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title fze mb-2">Diploma / Professional</h6>
                                            <p id="view-class-professional-details" class="mb-2 fze"></p>
                                            <a id="view-class-professional-download" href="#" target="_blank" class="btn btn-sm btn-info fze"><i class="bi bi-file-earmark-text me-1"></i> View/Download</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" id="view-master-card" style="display:none;">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title fze mb-2">Master / PG Marksheet</h6>
                                            <p id="view-master-details" class="mb-2 fze"></p>
                                            <a id="view-master-download" href="#" target="_blank" class="btn btn-sm btn-info fze"><i class="bi bi-file-earmark-text me-1"></i> View/Download</a>
                                        </div>
                                    </div>
                                </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Employer Registration details (Placement → Register Your Organisation) --}}
    <div class="modal fade" id="employerRegistrationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                    <h5 class="modal-title fze fw-semibold text-white">
                        <i class="bi bi-building me-2"></i>Employer Registration <span id="employer-registration-modal-ref" class="fw-normal"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="employer-registration-detail">
                    <p class="text-muted fze text-center mb-0"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>
                </div>
                <div class="modal-footer d-block">
                    {{-- Decisions are final: approved / rejected registrations open read-only. --}}
                    <div class="alert alert-secondary fze d-none mb-3" id="employer-registration-modal-locked">
                        <i class="bi bi-lock me-2"></i>This registration is already <b id="employer-registration-modal-locked-status">decided</b>. Approved and rejected registrations are read-only and can no longer be edited.
                    </div>
                    <div class="row g-2 align-items-start">
                        <div class="col-md-4">
                            <label class="form-label fze main-font font-500" for="employer-registration-modal-status">Status</label>
                            <select class="form-select shadow-none fze main-font" id="employer-registration-modal-status">
                                @foreach (\App\Models\EmployerRegistration::STATUSES as $regStatusKey => $regStatusLabel)
                                <option value="{{ $regStatusKey }}">{{ $regStatusLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fze main-font font-500" for="employer-registration-modal-note">Admin note <small class="text-muted">(internal only)</small></label>
                            <textarea class="form-control shadow-none fze main-font" id="employer-registration-modal-note" rows="2" maxlength="2000" placeholder="Verification remarks, follow-up, decision reason..."></textarea>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <div class="fze" id="employer-registration-modal-result"></div>
                        <div class="ms-auto">
                            <button type="button" class="btn btn-outline-secondary btn-sm shadow-none fze px-3" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn web-btn-2 btn-sm shadow-none fze px-3" id="employer-registration-save-status"><i class="bi bi-save me-2"></i>Save Status</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Membership submission details / review (applications + engagement). --}}
    <div class="modal fade" id="membershipSubmissionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                    <h5 class="modal-title fze fw-semibold text-white">
                        <i class="bi bi-people me-2"></i>Membership Submission <span id="membership-modal-ref" class="fw-normal"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="membership-modal-detail">
                    <p class="text-muted fze text-center mb-0"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>
                </div>
                <div class="modal-footer d-block">
                    {{-- Decisions are final: approved / rejected submissions open read-only. --}}
                    <div class="alert alert-secondary fze d-none mb-3" id="membership-modal-locked">
                        <i class="bi bi-lock me-2"></i>This submission is already <b id="membership-modal-locked-status">decided</b>. Approved and rejected submissions are read-only and can no longer be edited.
                    </div>
                    <div class="row g-2 align-items-start">
                        <div class="col-md-4">
                            <label class="form-label fze main-font font-500" for="membership-modal-status">Status</label>
                            <select class="form-select shadow-none fze main-font" id="membership-modal-status">
                                @foreach (\App\Models\MembershipSubmission::STATUSES as $memStatusKey => $memStatusLabel)
                                <option value="{{ $memStatusKey }}">{{ $memStatusLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fze main-font font-500" for="membership-modal-note">Admin note <small class="text-muted">(internal only)</small></label>
                            <textarea class="form-control shadow-none fze main-font" id="membership-modal-note" rows="2" maxlength="2000" placeholder="Verification remarks, follow-up, decision reason..."></textarea>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <div class="fze" id="membership-modal-result"></div>
                        <div class="ms-auto">
                            <button type="button" class="btn btn-outline-secondary btn-sm shadow-none fze px-3" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn web-btn-2 btn-sm shadow-none fze px-3" id="membership-save-status"><i class="bi bi-save me-2"></i>Save Status</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-panel-search />
    <x-panel-app :theme-button="false" />
</x-DefaultLayout>
