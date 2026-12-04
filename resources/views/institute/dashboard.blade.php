<x-DefaultLayout subheading="Institute Dashboard" :panel="true">



    <main class="w-100">



        <div class="row w-100 m-0 p-0" style="min-height:100vh;">



            <div class="col-md-2 shadow pt-4 d-flex flex-column inst-sidebar" style="min-height:100vh; position:sticky; top:0; height:100vh; overflow-y:auto;">
                <button type="button" class="btn inst-menu-toggle shadow-none" aria-label="Open menu"><i class="bi bi-list"></i></button>



                <div class="d-flex flex-column align-items-center mb-3 px-2">



                    @if($instituteDocuments->institute_logo)



                        <img src="{{ asset('storage/' . $instituteDocuments->institute_logo) }}" alt="logo" class="rounded-circle mb-2" style="height:9vh; width:9vh; object-fit:cover;">



                    @else



                        <img loading="lazy" decoding="async" src="https://img.freepik.com/free-vector/blue-circle-with-white-user_78370-4707.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid&w=740" alt="logo" class="rounded-circle mb-2" style="height:9vh; width:9vh;">



                    @endif



                    <h6 class="fze main-font text-capitalize mb-0 fw-semibold text-center" style="font-size:1.5vh;">{{ $instituteDocuments->institute_name }}</h6>
                    <small class="fze main-font text-muted text-center d-block" style="font-size:1.5vh; line-height:1.2;">Code: {{ $legacyAffiliation && $legacyAffiliation['latest_center_code'] ? $legacyAffiliation['latest_center_code'] : $instituteDocuments->institute_code }}</small>
                    <div class="text-center mt-2 mb-1 px-1"><small class="d-block text-muted" style="font-size:11px;">Study Centre of</small><x-org-name variant="panel" /></div>



                    



                    <!-- Renewal Status Card -->



                    @if($renewalDaysRemaining !== null)



                        <div class="mt-3 px-2 w-100">



                            <div class="card border-0 text-center shadow-sm" style="background-color: #FFF9F9; border-left: 4px solid {{ brand('primary', '#7a0202') }} !important; cursor: pointer;" onclick="document.getElementById('v-pills-renewal-tab').click();">



                                <div class="card-body py-2 px-2">



                                    @if($renewalDaysRemaining > 30)



                                        <small class="main-font font-500" style="color: {{ brand('primary', '#7a0202') }}; font-size: 0.72rem;">



                                            <i class="bi bi-arrow-repeat me-1"></i>{{ $renewalDaysRemaining }} days left



                                        </small>



                                    @elseif($renewalDaysRemaining > 0)



                                        <small class="main-font font-500" style="color: #F59B29; font-size: 0.72rem;">



                                            <i class="bi bi-exclamation-triangle me-1"></i>{{ $renewalDaysRemaining }} days left



                                        </small>



                                    @else



                                        <small class="main-font font-500 text-danger" style="font-size: 0.72rem;">



                                            <i class="bi bi-x-circle me-1"></i>Expired



                                        </small>



                                    @endif



                                </div>



                            </div>



                        </div>



                    @endif



                </div>



                <div class="nav flex-column nav-pills px-4" id="v-pills-tab" role="tablist" aria-orientation="vertical" data-expired="{{ $isExpired ? 'true' : 'false' }}">

                    <button class="nav-link font-500 active text-capitalize main-font fze" id="v-pills-dashboard-tab" data-bs-toggle="pill" data-bs-target="#v-pills-dashboard" type="button" role="tab" aria-controls="v-pills-dashboard" aria-selected="true"><i class="bi bi-speedometer2 me-1"></i>dashboard</button>

                    {{-- NEW STUDENT GROUP --}}
                    <div class="sidebar-group mt-2">
                        <button class="btn btn-link text-decoration-none w-100 text-start sidebar-group-header p-0 border-0 shadow-none d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-group-new" aria-expanded="false">
                            <span class="font-500 text-uppercase main-font fze"><i class="bi bi-mortarboard me-1"></i>New Student</span>
                            <i class="bi bi-chevron-down group-chevron fze"></i>
                        </button>
                        <div class="collapse" id="sidebar-group-new">
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-students-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-students" type="button" role="tab" aria-controls="v-pills-new-students" aria-selected="false">admission form</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-applications-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-applications" type="button" role="tab" aria-controls="v-pills-student-applications" aria-selected="false">application status</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-students-marks-entry-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-students-marks-entry-view" type="button" role="tab" aria-controls="v-pills-new-students-marks-entry-view" aria-selected="false">marks entry</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-students-download-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-students-download-view" type="button" role="tab" aria-controls="v-pills-new-students-download-view" aria-selected="false">results</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-marksheet-review-tab" data-bs-toggle="pill" data-bs-target="#v-pills-marksheet-review" type="button" role="tab" aria-controls="v-pills-marksheet-review" aria-selected="false">rejected marksheet</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-institute-syllabus-tab" data-bs-toggle="pill" data-bs-target="#v-pills-institute-syllabus-view" type="button" role="tab" aria-controls="v-pills-institute-syllabus-view" aria-selected="false"><i class="bi bi-journal-text me-1"></i>syllabus</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-institute-datesheet-tab" data-bs-toggle="pill" data-bs-target="#v-pills-institute-datesheet-view" type="button" role="tab" aria-controls="v-pills-institute-datesheet-view" aria-selected="false"><i class="bi bi-calendar2-week me-1"></i>datesheet</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-admit-card-tab" data-bs-toggle="pill" data-bs-target="#v-pills-admit-card-view" type="button" role="tab" aria-controls="v-pills-admit-card-view" aria-selected="false"><i class="bi bi-person-vcard me-1"></i>admit card</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-id-card-tab" data-bs-toggle="pill" data-bs-target="#v-pills-id-card-view" type="button" role="tab" aria-controls="v-pills-id-card-view" aria-selected="false"><i class="bi bi-person-badge me-1"></i>id card</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-transcript-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-transcript-view" type="button" role="tab" aria-controls="v-pills-new-transcript-view" aria-selected="false">transcript</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-lor-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-lor-view" type="button" role="tab" aria-controls="v-pills-new-lor-view" aria-selected="false">lor</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-moi-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-moi-view" type="button" role="tab" aria-controls="v-pills-new-moi-view" aria-selected="false">moi</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-migration-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-migration-view" type="button" role="tab" aria-controls="v-pills-new-migration-view" aria-selected="false">migration</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-consolidated-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-consolidated-view" type="button" role="tab" aria-controls="v-pills-new-consolidated-view" aria-selected="false">consolidated marksheet</button>
                            @foreach(['provisional' => 'Provisional Certificate', 'character' => 'Character Certificate', 'bonafide' => 'Bonafide Certificate', 'transfer' => 'Transfer Certificate', 'course-completion' => 'Course Completion Certificate', 'attendance' => 'Attendance Record'] as $certKey => $certLabel)
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-cert-{{ $certKey }}-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-cert-{{ $certKey }}-view" type="button" role="tab" aria-controls="v-pills-new-cert-{{ $certKey }}-view" aria-selected="false">{{ $certLabel }}</button>
                            @endforeach
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-new-duplicate-tab" data-bs-toggle="pill" data-bs-target="#v-pills-new-duplicate-view" type="button" role="tab" aria-controls="v-pills-new-duplicate-view" aria-selected="false">duplicate</button>
                        </div>
                    </div>

                    {{-- OLD STUDENT GROUP --}}
                    <div class="sidebar-group mt-2">
                        <button class="btn btn-link text-decoration-none w-100 text-start sidebar-group-header p-0 border-0 shadow-none d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-group-old" aria-expanded="false">
                            <span class="font-500 text-uppercase main-font fze"><i class="bi bi-clock-history me-1"></i>Old Student</span>
                            <i class="bi bi-chevron-down group-chevron fze"></i>
                        </button>
                        <div class="collapse" id="sidebar-group-old">
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-site-old-student-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-site-old-students-view" type="button" role="tab" aria-controls="v-pills-old-site-old-students-view" aria-selected="false">application status</button>
                            @if($clgStudentCount > 0)
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-students-clg-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-students-clg-view" type="button" role="tab" aria-controls="v-pills-old-students-clg-view" aria-selected="false">old students view</button>
                            @endif
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-student-admission-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-students-admisiion-view" type="button" role="tab" aria-controls="v-pills-old-students-admisiion-view" aria-selected="false">admission form</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-student-marks-entry-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-students-marks-entry-table-view" type="button" role="tab" aria-controls="v-pills-old-students-marks-entry-table-view" aria-selected="false">marks entry</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-marksheet-review-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-marksheet-review-view" type="button" role="tab" aria-controls="v-pills-old-marksheet-review-view" aria-selected="false">rejected marksheet</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-result-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-result-view" type="button" role="tab" aria-controls="v-pills-old-result-view" aria-selected="false">results</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-transcript-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-transcript-view" type="button" role="tab" aria-controls="v-pills-old-transcript-view" aria-selected="false">transcript</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-old-duplicate-tab" data-bs-toggle="pill" data-bs-target="#v-pills-old-duplicate-view" type="button" role="tab" aria-controls="v-pills-old-duplicate-view" aria-selected="false">duplicate</button>
                        </div>
                    </div>

                    {{-- OLD STUDENT 22-26 GROUP --}}
                    <div class="sidebar-group mt-2">
                        <button class="btn btn-link text-decoration-none w-100 text-start sidebar-group-header p-0 border-0 shadow-none d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-group-226" aria-expanded="false">
                            <span class="font-500 text-uppercase main-font fze"><i class="bi bi-calendar4-range me-1"></i>Old Student 22-26</span>
                            <i class="bi bi-chevron-down group-chevron fze"></i>
                        </button>
                        <div class="collapse" id="sidebar-group-226">
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-admission-tab" data-bs-toggle="pill" data-bs-target="#v-pills-students-226-admisiion-view" type="button" role="tab" aria-controls="v-pills-students-226-admisiion-view" aria-selected="false">admission form</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-applications-tab" data-bs-toggle="pill" data-bs-target="#v-pills-students-226-applications-view" type="button" role="tab" aria-controls="v-pills-students-226-applications-view" aria-selected="false">application status</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-marks-entry-tab" data-bs-toggle="pill" data-bs-target="#v-pills-students-226-marks-entry-view" type="button" role="tab" aria-controls="v-pills-students-226-marks-entry-view" aria-selected="false">marks entry</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-marksheet-review-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-226-marksheet-review-view" type="button" role="tab" aria-controls="v-pills-student-226-marksheet-review-view" aria-selected="false">rejected marksheet</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-result-tab" data-bs-toggle="pill" data-bs-target="#v-pills-students-226-result-view" type="button" role="tab" aria-controls="v-pills-students-226-result-view" aria-selected="false">results</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-transcript-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-226-transcript-view" type="button" role="tab" aria-controls="v-pills-student-226-transcript-view" aria-selected="false">transcript</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-lor-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-226-lor-view" type="button" role="tab" aria-controls="v-pills-student-226-lor-view" aria-selected="false">lor</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-moi-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-226-moi-view" type="button" role="tab" aria-controls="v-pills-student-226-moi-view" aria-selected="false">moi</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-migration-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-226-migration-view" type="button" role="tab" aria-controls="v-pills-student-226-migration-view" aria-selected="false">migration</button>
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-consolidated-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-226-consolidated-view" type="button" role="tab" aria-controls="v-pills-student-226-consolidated-view" aria-selected="false">consolidated marksheet</button>
                            @foreach(['provisional' => 'provisional', 'character' => 'character', 'bonafide' => 'bonafide', 'transfer' => 'transfer', 'course-completion' => 'course completion', 'attendance' => 'attendance record'] as $certKey => $certLabel)
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-cert-{{ $certKey }}-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-226-cert-{{ $certKey }}-view" type="button" role="tab" aria-controls="v-pills-student-226-cert-{{ $certKey }}-view" aria-selected="false">{{ $certLabel }}</button>
                            @endforeach
                            <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-student-226-duplicate-tab" data-bs-toggle="pill" data-bs-target="#v-pills-student-226-duplicate-view" type="button" role="tab" aria-controls="v-pills-student-226-duplicate-view" aria-selected="false">duplicate</button>
                        </div>
                    </div>

                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-wallet-tab" data-bs-toggle="pill" data-bs-target="#v-pills-wallet-view" type="button" role="tab" aria-controls="v-pills-wallet-view" aria-selected="false">wallet</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-renewal-tab" data-bs-toggle="pill" data-bs-target="#v-pills-renewal-view" type="button" role="tab" aria-controls="v-pills-renewal-view" aria-selected="false"><i class="bi bi-arrow-repeat me-1"></i>renewal</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-center-fee-tab" data-bs-toggle="pill" data-bs-target="#v-pills-center-fee-view" type="button" role="tab" aria-controls="v-pills-center-fee-view" aria-selected="false"><i class="bi bi-currency-rupee me-1"></i>center fee</button>
                    <a href="{{ route('attendance') }}" data-embed class="nav-link font-500 text-capitalize main-font fze"><i class="bi bi-calendar-check me-1"></i>student attendance</a>
                    <a href="{{ route('performance') }}" data-embed class="nav-link font-500 text-capitalize main-font fze"><i class="bi bi-graph-up-arrow me-1"></i>student performance</a>
                    <a href="{{ route('institute-portal-status') }}" data-embed class="nav-link font-500 text-capitalize main-font fze"><i class="bi bi-person-lock me-1"></i>student portal status</a>
                    <a href="{{ route('panel-security') }}" data-embed class="nav-link font-500 text-capitalize main-font fze"><i class="bi bi-shield-lock me-1"></i>security (2-step login)</a>
                    <button class="nav-link d-none" id="v-pills-embed-tab" data-bs-toggle="pill" data-bs-target="#v-pills-embed-view" type="button" role="tab" aria-controls="v-pills-embed-view"></button>
                    <button class="nav-link d-none" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile-view" type="button" role="tab" aria-controls="v-pills-profile-view"></button>



                </div>



                <div class="mt-auto px-4 pb-4 pt-5 inst-sidebar-logout">



                    <a href="{{ route('center-logout') }}" class="btn btn-outline-danger w-100 fze text-capitalize shadow-none"><i class="bi bi-box-arrow-right me-2"></i>logout</a>



                </div>



            </div>



            <script>
            /* Phones: open/close the sidebar menu; picking a page closes it and shows the content. */
            document.addEventListener('click', function (e) {
                var sidebar = document.querySelector('.inst-sidebar');
                if (!sidebar) return;
                if (e.target.closest('.inst-menu-toggle')) {
                    sidebar.classList.toggle('menu-open');
                    return;
                }
                if (window.innerWidth < 768 && e.target.closest('#v-pills-tab [data-bs-toggle="pill"]')) {
                    sidebar.classList.remove('menu-open');
                    var content = sidebar.parentElement.querySelector(':scope > .col-md-10'); if (content) content.scrollIntoView({ block: 'start' });
                }
            });
            </script>
            <div class="col-md-10 p-0" style="display:flex; flex-direction:column; height:100vh; overflow:hidden;">



                <nav class="navbar navbar-expand-lg bg-white shadow sticky-top" style="flex-shrink:0;">



                    <div class="container-fluid">



                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">



                            <li class="nav-item">



                                <div class="btn-group">



                                    <button class="btn border-0 shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">



                                        @if($instituteDocuments->institute_logo)



                                            <img src="{{ asset('storage/' . $instituteDocuments->institute_logo) }}" alt="logo" style="height:5vh; width:5vh; object-fit:cover;" class="rounded-circle shadow-sm">



                                        @else



                                            <img loading="lazy" decoding="async" src="https://img.freepik.com/free-vector/blue-circle-with-white-user_78370-4707.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid&w=740" alt="logo" style="height:5vh; width:5vh;" class="rounded-circle shadow-sm">



                                        @endif



                                    </button>



                                    <ul class="dropdown-menu border-0 shadow-sm no-radius dropdown-menu-lg-end mt-2">



                                        <li><a class="dropdown-item text-capitalize main-font" id="header-profile-dropdown" href="#"><i class="bi bi-person me-2"></i>profile</a></li>



                                        <li><a class="dropdown-item text-capitalize main-font" id="header-password-dropdown" href="#"><i class="bi bi-lock me-2"></i>change password</a></li>



                                        <li><a class="dropdown-item text-capitalize main-font" id="header-logo-dropdown" href="#"><i class="bi bi-image me-2"></i>update logo</a></li>



                                        <li><hr class="dropdown-divider"></li>



                                        <li><a class="dropdown-item text-capitalize main-font text-danger" href="{{ route('center-logout') }}"><i class="bi bi-box-arrow-right me-2"></i>logout</a></li>



                                    </ul>



                                </div>



                            </li>



                        </ul>



                    </div>



                </nav>



                @if($isExpired)



                <div class="alert alert-danger fze main-font rounded-0 mx-3 mt-3 mb-0 py-3 border-0 text-center" role="alert">



                    <i class="bi bi-exclamation-triangle-fill me-2"></i>



                    <strong>Account Expired!</strong> Your institute account has expired.



                    Only <strong>Wallet</strong> and <strong>Renewal</strong> features are available.



                    Please visit the <a href="#" onclick="event.preventDefault(); document.getElementById('v-pills-renewal-tab').click();" class="alert-link fw-bold">Renewal</a> section to submit a renewal request.



                </div>



                @endif



                <div class="tab-content p-3" style="flex:1; overflow-y:auto;">



                    <div class="tab-pane fade show active" id="v-pills-dashboard" role="tabpanel" aria-labelledby="v-pills-dashboard-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <h4 class="main-font fze-4 fw-bold mb-3">Welcome, {{ $instituteDocuments->institute_name }}</h4>



                            <div class="row mb-4 g-4">



                                <div class="col-md-4">



                                    <div class="card border-0 shadow">



                                        <div class="card-body text-center py-4">



                                            <i class="bi bi-wallet2" style="font-size:2rem; color:{{ brand('primary', '#7a0202') }};"></i>



                                            <h6 class="fze main-font text-capitalize text-muted mt-2">wallet balance</h6>



                                            <h2 class="fw-bold main-font mb-0" id="dashboard-wallet-balance" style="color:{{ brand('primary', '#7a0202') }};">--</h2>



                                        </div>



                                    </div>



                                </div>



                                <div class="col-md-4">



                                    <div class="card border-0 shadow">



                                        <div class="card-body py-4">



                                            <div class="text-center">



                                                <i class="bi bi-people" style="font-size:2rem; color:#0d6efd;"></i>



                                                <h6 class="fze main-font text-capitalize text-muted mt-2">total students</h6>



                                                <h4 class="fw-bold main-font mb-0 text-primary">



                                                    {{ $instituteStudents->where('status', 'approved')->count() + $newoldStudents->where('status', 'approved')->count() + $student226Students->where('status', 'approved')->count() }}



                                                </h4>



                                                <small class="d-block text-muted fze" style="font-size:0.75rem;">



                                                    <span class="badge bg-primary me-1">New: {{ $instituteStudents->where('status', 'approved')->count() }}</span>



                                                    <span class="badge bg-success me-1">Old: {{ $newoldStudents->where('status', 'approved')->count() }}</span>



                                                    <span class="badge bg-warning me-1">22-26: {{ $student226Students->where('status', 'approved')->count() }}</span>



                                                </small>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                                <div class="col-md-4">



                                    <div class="card border-0 shadow">



                                        <div class="card-body py-4">



                                            <div class="text-center">



                                                <i class="bi bi-currency-rupee" style="font-size:2rem; color:#198754;"></i>



                                                <h6 class="fze main-font text-capitalize text-muted mt-2">amount due</h6>



                                                <h4 class="fw-bold main-font mb-0 text-danger" id="dashboard-amount-due">



                                                    ₹0



                                                </h4>                                                <small class="d-block text-muted fze" style="font-size:0.75rem;">

                                                    Pending admission fees (cleared on approval)

                                                </small>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                            </div>                            <div class="row mb-4 g-4">



                                <div class="col-md-6">



                                    <div class="card border-0 shadow">



                                        <div class="card-body py-4">



                                            <div class="text-center">



                                                <i class="bi bi-hourglass-split" style="font-size:2rem; color:#fd7e14; cursor:pointer;" onclick="document.getElementById('v-pills-student-applications-tab').click();"></i>



                                                <h6 class="fze main-font text-capitalize text-muted mt-2">pending students</h6>



                                                <h4 class="fw-bold main-font mb-0" style="color:#fd7e14;">



                                                    {{ $instituteStudents->where('status', 'pending')->count() + $newoldStudents->where('status', 'pending')->count() + $student226Students->where('status', 'pending')->count() }}



                                                </h4>



                                                <small class="d-block text-muted fze" style="font-size:0.75rem;">



                                                    <span class="badge bg-primary me-1">New: {{ $instituteStudents->where('status', 'pending')->count() }}</span>



                                                    <span class="badge bg-success me-1">Old: {{ $newoldStudents->where('status', 'pending')->count() }}</span>



                                                    <span class="badge bg-warning me-1">22-26: {{ $student226Students->where('status', 'pending')->count() }}</span>



                                                </small>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                                <div class="col-md-6">



                                    <div class="card border-0 shadow">



                                        <div class="card-body py-4">



                                            <div class="text-center">



                                                <i class="bi bi-x-circle" style="font-size:2rem; color:#dc3545; cursor:pointer;" onclick="document.getElementById('v-pills-student-applications-tab').click();"></i>



                                                <h6 class="fze main-font text-capitalize text-muted mt-2">rejected students</h6>



                                                <h4 class="fw-bold main-font mb-0 text-danger">



                                                    {{ $instituteStudents->where('status', 'rejected')->count() + $newoldStudents->where('status', 'rejected')->count() + $student226Students->where('status', 'rejected')->count() }}



                                                </h4>



                                                <small class="d-block text-muted fze" style="font-size:0.75rem;">



                                                    <span class="badge bg-primary me-1">New: {{ $instituteStudents->where('status', 'rejected')->count() }}</span>



                                                    <span class="badge bg-success me-1">Old: {{ $newoldStudents->where('status', 'rejected')->count() }}</span>



                                                    <span class="badge bg-warning me-1">22-26: {{ $student226Students->where('status', 'rejected')->count() }}</span>



                                                </small>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                            </div>



                            <div class="card border-0 shadow">







                                <div class="card-body">







                                    <h5 class="main-font fw-bold fze mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">student lookup</h5>



                                    <div id="student-lookup-result" class="mb-2"></div>



                                    <div class="row g-2">



                                        <div class="col-md-8">



                                            <input type="text" class="form-control main-font fze shadow-none" id="student-lookup-input" placeholder="Enter Enrollment or Application Number">



                                        </div>



                                        <div class="col-md-4">



                                            <button class="btn web-btn-2 w-100 fze" id="student-lookup-btn">Search</button>



                                        </div>



                                    </div>



                                    <div id="student-lookup-details" class="mt-3" style="display:none;"></div>



                                </div>



                            </div>



                        </div>



                        {{-- Analytics is part of the Dashboard (loaded after the page opens). --}}
                        <div class="container-fluid pb-3">
                            <div id="inst-analytics" class="oe-host" data-oe-src="{{ route('center-analytics') }}" aria-live="polite">
                                <p class="text-muted fze py-4 text-center"><span class="spinner-border spinner-border-sm me-2"></span>Loading analytics…</p>
                            </div>
                        </div>
                    </div>
                    {{-- Panel pages (security, attendance, performance, portal status …) open here, inside the dashboard. --}}
                    <div class="tab-pane fade" id="v-pills-embed-view" role="tabpanel" tabindex="0">
                        <div class="container-fluid py-2"><div id="inst-embed-main" class="oe-host" aria-live="polite"></div></div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-new-students" role="tabpanel" aria-labelledby="v-pills-new-students-tab" tabindex="0">



                        <div class="online-application-view-data">



                            <div class="container-fluid py-3">



                                <div class="card shadow border-0 w-100">



                                    <div class="card-body">



                                        <div class="row h-100">



                                            <div class="col-md-3 pt-3">



                                                <div class="d-flex justify-content-center align-items-center pt-2">



                                                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-vector/blue-circle-with-white-user_78370-4707.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid&w=740" alt="web-site-logo" style="width: 10vh; height: 10vh;">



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



                                                            <div class="col-md-6 ps-1">                                                                <select id="applicant-course" name="applicant-course" class="form-select shadow-none main-font fze">



                                                                    <option value="" class="main-font fze text-capitalize">Choose Department First</option>



                                                                </select>



                                                                <input type="hidden" id="applicant-course-duration" name="applicant-course-duration" value="">

                                                                <small class="fze main-font text-muted" id="course-fees-display" style="display:none;"></small>



                                                            </div>                                                            <div class="col-md-6 ps-1">



                                                                <select id="applicant-session" name="applicant-session" class="form-select shadow-none main-font fze">



                                                                    <option value="" class="main-font fze text-capitalize">Choose Session</option>














@forelse($allSessions as $session)



                                                                         <option value="{{ $session->session_name }}" data-is-current="{{ $session->is_current ? 1 : 0 }}" data-start="{{ $session->start_date }}" data-end="{{ $session->end_date }}" class="main-font fze text-capitalize">{{ $session->session_name }}</option>



                                                                         @empty



                                                                         <option value="" class="main-font fze text-capitalize">No active sessions found</option>



                                                                         @endforelse



                                                                </select>



                                                                {{-- Live fee preview badge — updates when course + session are both selected --}}



                                                                <div id="inst-fee-preview" class="mt-2" style="display:none;">



                                                                    <div class="alert mb-0 py-2 px-3 fze main-font" id="inst-fee-preview-alert" role="alert">



                                                                        <i class="bi bi-currency-rupee me-1"></i>



                                                                        <strong>Course Fee: </strong>



                                                                        <span id="inst-fee-preview-amount"></span>



                                                                        <span class="ms-1 text-muted small" id="inst-fee-preview-label"></span>



                                                                    </div>



                                                                </div>



                                                            </div>



                                                            <div class="col-md-6 ps-1">



                                                                <select id="applicant-year" name="applicant-year" class="form-select shadow-none main-font fze">



                                                                    <option value="" class="main-font fze text-capitalize">Choose Year</option>



                                                                </select>



                                                            </div>



                                                            <div class="col-md-6 ps-1">



                                                                <select id="applicant-months" name="applicant-months" class="form-select shadow-none main-font fze">



                                                                    <option value="" class="main-font fze text-capitalize">Choose Months</option>



                                                                </select>



                                                            </div>



                                                            <div class="col-md-6 ps-1">



                                                                <input type="text" class="form-control shadow-none main-font fze" id="applicant-centre" name="applicant-centre" value="{{ $instituteDocuments->institute_name }}" readonly>



                                                            </div>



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



                                                            <div class="col-md-6 ps-1 mb-2">



                                                                <div class="input-group">



                                                                    <span class="input-group-text main-font fze" id="profile">Profile</span>



                                                                    <input type="file" class="form-control shadow-none main-font" id="applicant-profile-img" name="applicant-profile-img" aria-describedby="profile" accept=".jpg,.jpeg,.png" required>



                                                                </div>



                                                                <small class="text-muted fze main-font">Allowed: JPG, PNG | Max: 300KB (required)</small>



                                                            </div>
                                                            <x-admission-documents prefix="applicant" />



                                                            <div class="col-md-6 ps-1 mb-2">



                                                                <div class="input-group">



                                                                    <span class="input-group-text main-font fze" id="applicantAadhaar">Aadhaar</span>



                                                                    <input type="file" class="form-control shadow-none main-font" id="applicant-aadhaar-img" accept=".pdf" name="applicant-aadhaar-img" aria-describedby="applicantAadhaar">



                                                                </div>



                                                                <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>



                                                            </div>



                                                            <div class="col-md-6 ps-1 mb-2">



                                                                <div class="input-group">



                                                                    <span class="input-group-text main-font fze" id="applicantSignature">Signature</span>



                                                                    <input type="file" class="form-control shadow-none main-font" id="applicant-signature" accept=".jpg,.jpeg,.png" name="applicant-signature" aria-describedby="applicantSignature">



                                                                </div>



                                                                <small class="text-muted fze main-font">Allowed: JPG, PNG | Max: 50KB</small>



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



                                                            <input type="hidden" id="inst-selected-course-eligibility" name="inst-selected-course-eligibility">



                                                            {{-- Minimum criteria banner (same as online admission): shown once



                                                                 the course is known from the personal step --}}



                                                            <div class="alert alert-info fze small mb-3" id="inst-min-criteria-banner" style="display:none;">



                                                                <strong>Selected Course:</strong> <span id="inst-min-criteria-course">—</span><br>



                                                                <strong>Required Minimum Qualification:</strong> <span id="inst-min-criteria-eligibility">N/A</span><br>



                                                                <small class="fze text-muted">Your last qualification must meet or exceed this requirement to continue.</small>



                                                            </div>



                                                            <div class="row mb-3">



                                                                <div class="col-md-6 pe-1">



                                                                    <label for="inst-last-qualification" class="form-label fze main-font text-capitalize">Last Qualification</label>



                                                                    <select id="inst-last-qualification" name="admin-last-qualification" class="form-select shadow-none main-font fze">



                                                                        <option value="" class="main-font fze text-capitalize">Choose Your Last Qualification</option>
                                                                        @forelse(\App\Models\Eligibility::orderBy('name')->get() as $eligibility)
                                                                        <option value="{{ $eligibility->name }}" class="main-font fze">{{ $eligibility->name }}</option>
                                                                        @empty
                                                                        <option value="" class="main-font fze">No eligibility found</option>
                                                                        @endforelse



                                                                    </select>



                                                                </div>



                                                                <div class="col-md-6 ps-1">



                                                                    <div id="inst-academic-eligibility-error" class="alert alert-danger fze small mt-4" style="display:none;"></div>



                                                                </div>



                                                            </div>



                                                            <div class="row align-items-baseline">



                                                                <div class="academic-basic-details-form-view-result"></div>



                                                                <div class="col-md-12">



                                                                    <div class="card border-top-0 class-tenthdetails-form mb-3">



                                                                        <div class="card-body">



                                                                            <h6 class="fze fw-bold mb-3">Class 10 Details</h6>



                                                                            <div class="row mb-2">



                                                                                <div class="col-md-6 pe-1">



                                                                                    <label for="applicant-class-tenschoolorinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>



                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-tenschoolorinstitution" name="applicant-class-tenschoolorinstitution">



                                                                                </div>



                                                                                <div class="col-md-6 ps-1">



                                                                                    <label for="applicant-class-tenboardorcouncil" class="form-label fze main-font text-capitalize">Board/Council</label>



                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-tenboardorcouncil" name="applicant-class-tenboardorcouncil">



                                                                                </div>



                                                                            </div>



                                                                            <div class="row mb-2">



                                                                                <div class="col-md-6 pe-1">



                                                                                    <label for="applicant-class-tenfullmarks" class="form-label fze main-font text-capitalize">Full Marks</label>



                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-tenfullmarks" name="applicant-class-tenfullmarks">



                                                                                </div>



                                                                                <div class="col-md-6 ps-1">



                                                                                    <label for="applicant-class-tenmarksobtained" class="form-label fze main-font text-capitalize">Marks Obtained</label>



                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-tenmarksobtained" name="applicant-class-tenmarksobtained">



                                                                                </div>



                                                                            </div>



                                                                            <div class="row">



                                                                                <div class="col-md-12">



                                                                                    <label for="applicant-class-tensupporteddocument" class="form-label fze main-font text-capitalize">Supported Document</label>



                                                                                    <input accept=".pdf" type="file" class="form-control shadow-none" id="applicant-class-tensupporteddocument" name="applicant-class-tensupporteddocument">



                                                                                    <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>



                                                                                </div>



                                                                            </div>



                                                                        </div>



                                                                    </div>



                                                                    <div class="card border-top-0 class-twelvethdetails-form mb-3">



                                                                        <div class="card-body">



                                                                            <h6 class="fze fw-bold mb-3">Class 12 Details</h6>



                                                                            <div class="row mb-2">



                                                                                <div class="col-md-6 pe-1">



                                                                                    <label for="applicant-class-twschoolinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>



                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-twschoolinstitution" name="applicant-class-twschoolinstitution">



                                                                                </div>



                                                                                <div class="col-md-6 ps-1">



                                                                                    <label for="applicant-class-twboardorcouncil" class="form-label fze main-font text-capitalize">Board/Council</label>



                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-twboardorcouncil" name="applicant-class-twboardorcouncil">



                                                                                </div>



                                                                            </div>



                                                                            <div class="row mb-2">



                                                                                <div class="col-md-6 pe-1">



                                                                                    <label for="applicant-class-twfullmarks" class="form-label fze main-font text-capitalize">Full Marks</label>



                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-twfullmarks" name="applicant-class-twfullmarks">



                                                                                </div>



                                                                                <div class="col-md-6 ps-1">



                                                                                    <label for="applicant-class-twmarksobtained" class="form-label fze main-font text-capitalize">Marks Obtained</label>



                                                                                    <input type="text" class="form-control shadow-none" id="applicant-class-twmarksobtained" name="applicant-class-twmarksobtained">



                                                                                </div>



                                                                            </div>



                                                                            <div class="row">



                                                                                <div class="col-md-12">



                                                                                    <label for="applicant-class-twsupporteddocument" class="form-label fze main-font text-capitalize">Supported Document</label>



                                                                                    <input accept=".pdf" type="file" class="form-control shadow-none" id="applicant-class-twsupporteddocument" name="applicant-class-twsupporteddocument">



                                                                                    <small class="text-muted fze main-font">Allowed: PDF | Max: 300KB</small>



                                                                                </div>



                                                                            </div>



                                                                        </div>



                                                                    </div>



                                                                    <div class="card border-top-0 professional-course-form mb-3">



                                                                        <div class="card-body">



                                                                            <h6 class="fze fw-bold mb-3" id="inst-professional-heading">Diploma / Professional Details</h6>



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



                                                                            <div class="row">



                                                                                <div class="col-md-12">



                                                                                    <label for="applicant-class-professionalsupporteddocument" class="form-label fze main-font text-capitalize">Supported Document</label>



                                                                                    <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control shadow-none" id="applicant-class-professionalsupporteddocument" name="applicant-class-professionalsupporteddocument">



                                                                                </div>



                                                                            </div>






                                                                        </div>



                                                                    </div>
                                                                    <div class="card border-0 master-course-form mt-3" style="display:none;">



                                                                        <div class="card-body p-0">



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



                                                                            <div class="row">



                                                                                <div class="col-md-12">



                                                                                    <label for="applicant-class-mastersupporteddocument" class="form-label fze main-font text-capitalize">Supported Document</label>



                                                                                    <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control shadow-none" id="applicant-class-mastersupporteddocument" name="applicant-class-mastersupporteddocument">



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



                    </div>



                    {{-- ═══ STUDENT APPLICATIONS TAB ═══ --}}



                    <div class="tab-pane fade" id="v-pills-student-applications" role="tabpanel" aria-labelledby="v-pills-student-applications-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <ul class="nav nav-pills mb-3" id="inst-app-tabs" role="tablist">



                                <li class="nav-item me-1">



                                    <button class="nav-link active fze main-font text-capitalize" id="inst-app-pending-tab" data-bs-toggle="pill" data-bs-target="#inst-app-pending" type="button"><i class="bi bi-hourglass-split me-1"></i>Pending <span class="badge bg-warning text-dark ms-1" id="inst-pending-count">0</span></button>



                                </li>



                                <li class="nav-item me-1">



                                    <button class="nav-link fze main-font text-capitalize" id="inst-app-approved-tab" data-bs-toggle="pill" data-bs-target="#inst-app-approved" type="button"><i class="bi bi-check-circle me-1"></i>Approved <span class="badge bg-success ms-1" id="inst-approved-count">0</span></button>



                                </li>



                                <li class="nav-item">



                                    <button class="nav-link fze main-font text-capitalize" id="inst-app-rejected-tab" data-bs-toggle="pill" data-bs-target="#inst-app-rejected" type="button"><i class="bi bi-x-circle me-1"></i>Rejected <span class="badge bg-danger ms-1" id="inst-rejected-count">0</span></button>



                                </li>



                            </ul>



                            <div class="tab-content">



                                <div class="tab-pane fade show active" id="inst-app-pending">



                                    <div class="table-responsive">



                                        <table class="table table-bordered table-hover mb-0">



                                            <thead style="background-color:#ffcbc8;">



                                                <tr>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">App No</th>








                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Name</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>



                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>



                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>



                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:12%;">Action</th>



                                                </tr>



                                            </thead>



                                            <tbody id="inst-pending-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>



                                        </table>



                                    </div>



                                </div>



                                <div class="tab-pane fade" id="inst-app-approved">


                                    <div class="table-responsive">



                                        <table class="table table-bordered table-hover mb-0">



                                            <thead style="background-color:#d1e7dd;">



                                                <tr>



                                                    <th class="fze text-capitalize">#</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">App No</th>



                                                    <th class="fze text-capitalize">Enrollment No</th>



                                                    <th class="fze text-capitalize">Name</th>



                                                    <th class="fze text-capitalize">Course</th>



                                                    <th class="fze text-capitalize">Session</th>



                                                    <th class="fze text-capitalize">Year</th>



                                                    <th class="fze text-capitalize">Batch</th>



                                                    <th class="fze text-capitalize text-center" style="width:10%;">Action</th>



                                                </tr>



                                            </thead>



                                            <tbody id="inst-approved-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>



                                        </table>



                                    </div>



                                </div>



                                <div class="tab-pane fade" id="inst-app-rejected">



                                    <div class="table-responsive">



                                        <table class="table table-bordered table-hover mb-0">



                                            <thead style="background-color:#f8d7da;">



                                                <tr>



                    <th class="fze text-capitalize">#</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">App No</th>



                                                    <th class="fze text-capitalize">Enrollment No</th>



                                                    <th class="fze text-capitalize">Name</th>



                                                    <th class="fze text-capitalize">Course</th>



                                                    <th class="fze text-capitalize">Session</th>



                                                    <th class="fze text-capitalize">Batch</th>



                                                    <th class="fze text-capitalize">Rejection Reason</th>



                                                    <th class="fze text-capitalize text-center">Action</th>



                                                </tr>



                                            </thead>



                                            <tbody id="inst-rejected-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>



                                        </table>



                                    </div>



                                </div>



                            </div>



                        </div>



                    </div>







                    <div class="tab-pane fade" id="v-pills-new-students-marks-entry-view" role="tabpanel" aria-labelledby="v-pills-new-students-marks-entry-tab" tabindex="0">
                        @if($pendingMarksheetWarnings->isNotEmpty())
                        <div class="alert alert-danger fze main-font border-0 rounded-0 shadow-sm mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Pending Marksheet Reminder!</strong>
                            The following students have incomplete/pending marksheets past their course end date:
                            <ul class="mb-0 mt-2">
                                @foreach($pendingMarksheetWarnings as $warn)
                                <li><strong>{{ $warn['student_name'] }}</strong> ({{ $warn['enrollment_no'] }}) — {{ $warn['pending_semesters'] }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <div class="card border-0 bg-light shadow w-100">
                            <div class="card-body">
                                    <table class="table table-bordered table-hover table-striped table-responsive p-2 old-application-student-table">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="fze text-capitalize main-font text-center">sl. no.</th>
                                                <th scope="col" class="fze text-capitalize main-font text-center">enrollment no</th>
                                                <th scope="col" class="fze text-capitalize main-font text-center">name</th>
                                                <th scope="col" class="fze text-capitalize main-font text-center">course</th>
                                                <th scope="col" class="fze text-capitalize main-font text-center">semester statuses</th>
                                                <th scope="col" class="fze text-capitalize main-font text-center">action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="inst-new-marks-entry-tbody">
                                            @forelse($instituteMarksEntryStudents as $student)
                                            @php
                                                $semStatuses = $student->semesterStatuses;
                                            @endphp
                                            <tr>
                                                <th scope="row" class="fze text-capitalize main-font text-center">{{ $loop->iteration }}</th>
                                                <td class="fze text-capitalize main-font text-center">{{ $student->applicant_enrollment_no }}</td>
                                                <td class="fze text-capitalize main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                                                <td class="fze text-capitalize main-font text-center">{{ $student->applicant_course }}</td>
                                                <td class="fze text-capitalize main-font text-center">
                                                    @if($semStatuses->isNotEmpty())
                                                        @foreach($semStatuses as $sem)
                                                            @php
                                                                $semBadge = match($sem->marksheet_status) {
                                                                    'saved' => 'bg-info text-dark',
                                                                    'submitted' => 'bg-warning text-dark',
                                                                    'approved' => 'bg-success',
                                                                    'rejected' => 'bg-danger',
                                                                    default => 'bg-secondary'
                                                                };
                                                                $semIcon = match($sem->marksheet_status) {
                                                                    'saved' => 'bi-save',
                                                                    'submitted' => 'bi-hourglass-split',
                                                                    'approved' => 'bi-check-circle',
                                                                    'rejected' => 'bi-x-circle',
                                                                    default => 'bi-clock'
                                                                };
                                                            @endphp
                                                            <span class="badge {{ $semBadge }} fze me-1 mb-1" title="{{ $sem->marksheet_status }}">
                                                                <i class="bi {{ $semIcon }} me-1"></i>{{ $sem->syllabus_year }}
                                                            </span>
                                                        @endforeach
                                                    @else
                                                        @if(in_array($student->applicant_course_department, $noMarksheetDepts ?? []))
                                                        <span class="badge bg-secondary fze"><i class="bi bi-file-earmark-x me-1"></i>No marksheet needed — certificate issued</span>
                                                        @else
                                                        <span class="badge bg-secondary fze">No semesters yet</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="fze text-capitalize main-font text-center">
                                                    <a href="{{ route('marksheet-edit-institute', $student->applicant_enrollment_no) }}" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Edit Marksheet"><i class="fa-solid fa-file-invoice"></i></a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted fze py-4">No approved students found for marks entry.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-new-students-download-view" role="tabpanel" aria-labelledby="v-pills-new-students-download-tab" tabindex="0">
                        <div class="card border-0 bg-light shadow w-100">
                            <div class="card-body">
                                <table class="table table-bordered table-hover table-striped table-responsive p-2 admin-download-result-table">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">year</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">batch</th>
                                            <th scope="col" class="text-capitalize fze main-font text-center">semester marksheets</th>
                                        </tr>
                                    </thead>
                                    <tbody id="inst-new-result-tbody">
                                        @forelse($instituteResultStudents as $student)
                                        @php
                                            $semStatuses = $student->semesterStatuses;
                                        @endphp
                                        <tr>
                                            <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                                            <td class="text-capitalize fze main-font text-center">{{ $student->applicant_enrollment_no }}</td>
                                            <td class="text-capitalize fze main-font text-center">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>
                                            <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course }}</td>
                                            <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_year }}</td>
                                            <td class="text-capitalize fze main-font text-center">{{ $student->applicant_course_month }}</td>
                                            <td class="text-capitalize fze main-font text-center">
                                                @if($semStatuses->isNotEmpty())
                                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                    @foreach($semStatuses as $sem)
                                                        @php
                                                            $btnClass = match($sem->marksheet_status) {
                                                                'approved' => 'btn-success',
                                                                'submitted' => 'btn-warning',
                                                                'saved' => 'btn-outline-primary',
                                                                default => 'btn-outline-secondary disabled'
                                                            };
                                                            $canView = $sem->marksheet_status === 'approved';
                                                        @endphp
                                                        @if($canView)
                                                        <a href="{{ route('marksheet-show-institute-semester', ['enrollmentno' => $student->applicant_enrollment_no, 'syllabus_year' => $sem->syllabus_year]) }}"
                                                           target="_blank"
                                                           class="btn {{ $btnClass }} shadow-none fze no-radius"
                                                           data-bs-toggle="tooltip"
                                                           data-bs-placement="top"
                                                           title="STATEMENT OF MARKS — {{ $sem->syllabus_year }}">
                                                            <i class="bi bi-file-text me-1"></i> View Result — {{ $sem->syllabus_year }}
                                                        </a>
                                                        @else
                                                        <span class="btn btn-outline-secondary shadow-none fze no-radius disabled" data-bs-toggle="tooltip" title="Not available">
                                                            <i class="bi bi-lock me-1"></i> {{ $sem->syllabus_year }}
                                                        </span>
                                                        @endif
                                                    @endforeach
                                                    </div>
                                                @else
                                                    @if(in_array($student->applicant_course_department, $noMarksheetDepts ?? []))
                                                    <span class="text-muted fze"><i class="bi bi-file-earmark-x me-1"></i>No marksheet needed — certificate issued</span>
                                                    @else
                                                    <span class="text-muted fze">No marksheets yet</span>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted fze py-4">No approved students found.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-old-site-old-students-view" role="tabpanel" aria-labelledby="v-pills-old-site-old-student-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <ul class="nav nav-pills mb-3" id="inst-old-app-tabs" role="tablist">
                                <li class="nav-item me-1">
                                    <button class="nav-link active fze main-font text-capitalize" id="inst-old-app-pending-tab" data-bs-toggle="pill" data-bs-target="#inst-old-app-pending" type="button"><i class="bi bi-hourglass-split me-1"></i>Pending <span class="badge bg-warning text-dark ms-1" id="inst-old-pending-count">0</span></button>
                                </li>
                                <li class="nav-item me-1">
                                    <button class="nav-link fze main-font text-capitalize" id="inst-old-app-approved-tab" data-bs-toggle="pill" data-bs-target="#inst-old-app-approved" type="button"><i class="bi bi-check-circle me-1"></i>Approved <span class="badge bg-success ms-1" id="inst-old-approved-count">0</span></button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link fze main-font text-capitalize" id="inst-old-app-rejected-tab" data-bs-toggle="pill" data-bs-target="#inst-old-app-rejected" type="button"><i class="bi bi-x-circle me-1"></i>Rejected <span class="badge bg-danger ms-1" id="inst-old-rejected-count">0</span></button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-old-app-pending">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">App No</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-old-pending-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="inst-old-app-approved">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                            <thead style="background-color:#d1e7dd;">
                                                <tr>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Sl. No.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Photo</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Father's Name</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">DOB</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Month</th>
                                                    <th class="fze text-capitalize text-center" style="width:10%;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-old-approved-tbody"><tr><td colspan="11" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="inst-old-app-rejected">
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-4">
                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-old-rejected-filter-dept">
                                                <option value="">All Departments</option>
                                                @forelse($oldInstituteDepartments as $dept)
                                                <option value="{{ $dept }}">{{ $dept }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-old-rejected-filter-course">
                                                <option value="">All Courses</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <select class="form-select shadow-none fze main-font" id="inst-old-rejected-filter-session">
                                                <option value="">All Sessions</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover mb-0 old-application-student-table">
                                            <thead style="background-color:#f8d7da;">
                                                <tr>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">App No</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Name</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Year</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Reason</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-old-rejected-tbody"><tr><td colspan="9" class="text-center fze text-muted py-3">Loading...</td></tr></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    @if($clgStudentCount > 0)
                    {{-- ═══ OLD STUDENTS VIEW (clg_certificate + clg_online_verification, view-only) ═══ --}}
                    <div class="tab-pane fade" id="v-pills-old-students-clg-view" role="tabpanel" aria-labelledby="v-pills-old-students-clg-tab" tabindex="0">
                        <x-institute-clg-students-view />
                    </div>
                    @endif



                    <div class="tab-pane fade" id="v-pills-old-students-admisiion-view" role="tabpanel" aria-labelledby="v-pills-old-student-admission-tab" tabindex="0">



                        @include('institute.old-student-admission')



                    </div>



                    <div class="tab-pane fade" id="v-pills-students-226-admisiion-view" role="tabpanel" aria-labelledby="v-pills-student-226-admission-tab" tabindex="0">



                        @include('institute.student-226-admission')



                    </div>



                    <div class="tab-pane fade" id="v-pills-students-226-applications-view" role="tabpanel" aria-labelledby="v-pills-student-226-applications-tab" tabindex="0">



                        @include('institute.student-226-applications')



                    </div>



                    <div class="tab-pane fade" id="v-pills-students-226-marks-entry-view" role="tabpanel" aria-labelledby="v-pills-student-226-marks-entry-tab" tabindex="0">



                        @include('institute.student-226-marks-entry')



                    </div>



                    {{-- ═══ 22-26 MARKSHEET REVIEW TAB ═══ --}}
                    <div class="tab-pane fade" id="v-pills-student-226-marksheet-review-view" role="tabpanel" aria-labelledby="v-pills-student-226-marksheet-review-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header" style="background-color:#ffcbc8;">
                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-arrow-repeat me-2"></i>22-26 Marksheet Review - Rejected by Admin</h5>
                                </div>
                            </div>
                            <div class="alert fze main-font py-2" style="background-color:#f8d7da; border-left:4px solid #721c24;">
                                <i class="bi bi-exclamation-triangle me-2" style="color:#721c24;"></i>
                                <strong>Note:</strong> These 22-26 marksheets were rejected by the admin. Please review the rejection reason, edit your marksheet, and resubmit for approval.
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover mb-0 old-application-student-table">
                                    <thead style="background-color:#ffcbc8;">
                                        <tr>
                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Semester</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Rejection Reason</th>
                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="inst-226-marksheet-review-tbody">
                                        @php $student226RejectedCount = 0; @endphp
                                        @forelse($student226Students as $student226)
                                            @if($student226->status == 'approved')
                                                @php
                                                    $rejected226Sems = $student226->semesterStatuses226->where('marksheet_status', 'rejected');
                                                @endphp
                                                @foreach($rejected226Sems as $rej226Sem)
                                                    @php $student226RejectedCount++; @endphp
                                                    <tr>
                                                        <td class="text-center fze">{{ $student226RejectedCount }}</td>
                                                        <td class="fze">{{ $student226->enrollment_no }}</td>
                                                        <td class="fze">{{ $student226->old_name }}</td>
                                                        <td class="fze">{{ $student226->old_course }}</td>
                                                        <td class="fze">{{ $rej226Sem->syllabus_year }}</td>
                                                        <td class="fze" title="{{ $rej226Sem->rejected_reason }}">
                                                            <span class="text-truncate d-inline-block" style="max-width:200px;">
                                                                {{ $rej226Sem->rejected_reason }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="{{ route('institute-226-marksheet-edit', $student226->enrollment_no) }}" target="_blank" class="btn btn-outline-info shadow-none fze btn-sm">
                                                                <i class="bi bi-pencil me-1"></i> Edit & Resubmit
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        @empty
                                        @endforelse
                                        @if($student226RejectedCount === 0)
                                        <tr>
                                            <td colspan="7" class="text-center fze text-muted py-4">
                                                <i class="bi bi-check-circle me-2"></i>No rejected 22-26 marksheets found.
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>



                    <div class="tab-pane fade" id="v-pills-students-226-result-view" role="tabpanel" aria-labelledby="v-pills-student-226-result-tab" tabindex="0">



                        @include('institute.student-226-result')



                    </div>



                    <div class="tab-pane fade" id="v-pills-old-students-marks-entry-table-view" role="tabpanel" aria-labelledby="v-pills-old-student-marks-entry-tab" tabindex="0">



                        @include('institute.old-students-marks-entry')



                    </div>



                    {{-- ═══ OLD MARKSHEET REVIEW TAB ═══ --}}
                    <div class="tab-pane fade" id="v-pills-old-marksheet-review-view" role="tabpanel" aria-labelledby="v-pills-old-marksheet-review-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header" style="background-color:#ffcbc8;">
                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-arrow-repeat me-2"></i>Old Marksheet Review - Rejected by Admin</h5>
                                </div>
                            </div>
                            <div class="alert fze main-font py-2" style="background-color:#f8d7da; border-left:4px solid #721c24;">
                                <i class="bi bi-exclamation-triangle me-2" style="color:#721c24;"></i>
                                <strong>Note:</strong> These old marksheets were rejected by the admin. Please review the rejection reason, edit your marksheet, and resubmit for approval.
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover mb-0 old-application-student-table">
                                    <thead style="background-color:#ffcbc8;">
                                        <tr>
                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Semester</th>
                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Rejection Reason</th>
                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="inst-old-marksheet-review-tbody">
                                        @php $oldRejectedCount = 0; @endphp
                                        @forelse($newoldStudents as $oldStu)
                                            @if($oldStu->status == 'approved')
                                                @php
                                                    $rejectedSems = $oldStu->semesterStatuses->where('marksheet_status', 'rejected');
                                                @endphp
                                                @foreach($rejectedSems as $rejSem)
                                                    @php $oldRejectedCount++; @endphp
                                                    <tr>
                                                        <td class="text-center fze">{{ $oldRejectedCount }}</td>
                                                        <td class="fze">{{ $oldStu->enrollment_no }}</td>
                                                        <td class="fze">{{ $oldStu->old_name }}</td>
                                                        <td class="fze">{{ $oldStu->old_course }}</td>
                                                        <td class="fze">{{ $rejSem->syllabus_year }}</td>
                                                        <td class="fze" title="{{ $rejSem->rejected_reason }}">
                                                            <span class="text-truncate d-inline-block" style="max-width:200px;">
                                                                {{ $rejSem->rejected_reason }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="{{ route('institute-old-marksheet-edit', $oldStu->enrollment_no) }}" target="_blank" class="btn btn-outline-info shadow-none fze btn-sm">
                                                                <i class="bi bi-pencil me-1"></i> Edit & Resubmit
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        @empty
                                        @endforelse
                                        @if($oldRejectedCount === 0)
                                        <tr>
                                            <td colspan="7" class="text-center fze text-muted py-4">
                                                <i class="bi bi-check-circle me-2"></i>No rejected old marksheets found.
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- ═══ OLD RESULT TAB ═══ --}}
                    <div class="tab-pane fade" id="v-pills-old-result-view" role="tabpanel" aria-labelledby="v-pills-old-result-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 bg-light shadow w-100">
                                <div class="card-body">
                                    <table class="table table-bordered table-hover table-striped table-responsive p-2 old-application-student-table">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-capitalize fze main-font">sl. no.</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">enrollment no</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">name</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">course</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">year</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">batch</th>
                                                <th scope="col" class="text-capitalize fze main-font text-center">semester marksheets</th>
                                            </tr>
                                        </thead>
                                        <tbody id="inst-old-result-tbody">
                                            @forelse($oldResultStudents as $oldStu)
                                            @php
                                                $semStatuses = $oldStu->semesterStatuses;
                                            @endphp
                                            <tr>
                                                <th scope="row" class="text-capitalize fze main-font">{{ $loop->iteration }}</th>
                                                <td class="text-capitalize fze main-font text-center">{{ $oldStu->enrollment_no }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $oldStu->old_name }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $oldStu->old_course }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $oldStu->year }}</td>
                                                <td class="text-capitalize fze main-font text-center">{{ $oldStu->old_months }}</td>
                                                <td class="text-capitalize fze main-font text-center">
                                                    @if($semStatuses->isNotEmpty())
                                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                                        @foreach($semStatuses as $sem)
                                                            @if($sem->marksheet_status === 'approved')
                                                            <a href="{{ route('old-marksheet-show-institute-semester', ['enrollmentno' => $oldStu->enrollment_no, 'syllabus_year' => $sem->syllabus_year]) }}"
                                                               target="_blank"
                                                               class="btn btn-success shadow-none fze no-radius"
                                                               data-bs-toggle="tooltip"
                                                               data-bs-placement="top"
                                                               title="STATEMENT OF MARKS — {{ $sem->syllabus_year }}">
                                                                <i class="bi bi-file-text me-1"></i> View Result — {{ $sem->syllabus_year }}
                                                            </a>
                                                            @else
                                                            <span class="btn btn-outline-secondary shadow-none fze no-radius disabled" data-bs-toggle="tooltip" title="Not available">
                                                                <i class="bi bi-lock me-1"></i> {{ $sem->syllabus_year }}
                                                            </span>
                                                            @endif
                                                        @endforeach
                                                        </div>
                                                    @else
                                                        <span class="text-muted fze">No marksheets yet</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted fze py-4">No approved old students found.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>




                    {{-- ═══ OLD STUDENT TRANSCRIPT TAB ═══ --}}
                    <div class="tab-pane fade" id="v-pills-old-transcript-view" role="tabpanel" aria-labelledby="v-pills-old-transcript-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header" style="background-color:#ffcbc8;">
                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-file-earmark-text me-2"></i>Old Student Transcript</h5>
                                </div>
                                <div class="card-body">
                                    <p class="main-font fze mb-2">Enter the enrollment number of your old student to ask admin permission for a transcript.</p>
                                    <div class="row g-2">
                                        <div class="col-md-8">
                                            <input type="text" class="form-control main-font fze shadow-none" id="inst-old-t-enrollment" placeholder="Enter Enrollment Number">
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn web-btn-2 w-100 fze" id="inst-old-t-request-btn"><i class="bi bi-send me-1"></i>Ask Permission</button>
                                        </div>
                                    </div>
                                    <div class="result-inst-old-t-request mt-2"></div>
                                </div>
                            </div>

                            <ul class="nav nav-tabs mb-2" id="instOldTranscriptTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active fze main-font text-capitalize" id="inst-old-t-request-tab" data-bs-toggle="tab" data-bs-target="#inst-old-t-request-pane" type="button" role="tab">request</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link fze main-font text-capitalize" id="inst-old-t-pending-tab" data-bs-toggle="tab" data-bs-target="#inst-old-t-pending-pane" type="button" role="tab">pending</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link fze main-font text-capitalize" id="inst-old-t-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-old-t-approved-pane" type="button" role="tab">approved</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="instOldTranscriptTabContent">
                                <div class="tab-pane fade show active" id="inst-old-t-request-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-old-t-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-old-t-request-empty" class="text-center text-muted fze py-4" style="display:none;">No transcript requests.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-old-t-pending-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee Paid (₹)</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sent On</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-old-t-pending-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-old-t-pending-empty" class="text-center text-muted fze py-4" style="display:none;">No transcripts pending hours entry.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-old-t-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Transcript No</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-old-t-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-old-t-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved transcripts yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Old Transcript Hours Entry Modal (institute) --}}
                    <div class="modal fade" id="instOldTHoursModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-clock-history me-2"></i>Enter Subject Hours</h5>
                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="result-inst-old-t-hours mb-2"></div>
                                    <input type="hidden" id="inst-old-t-hours-id">
                                    <div class="inst-old-t-hours-info fze main-font mb-2"></div>
                                    <div id="inst-old-t-hours-body"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn web-btn-2 fze px-3" id="inst-old-t-save-hours-btn"><i class="bi bi-save me-1"></i>Save Hours</button>
                                    <button type="button" class="btn text-white fze px-3" id="inst-old-t-send-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Save &amp; Send for Approval</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Student 22-26 Transcript (request / pending / approved) --}}
                    <div class="tab-pane fade" id="v-pills-student-226-transcript-view" role="tabpanel" aria-labelledby="v-pills-student-226-transcript-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-file-earmark-text me-2"></i>Student 22-26 Transcript</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your 22-26 student to request a transcript. After admin approval you will fill the subject hours here, then send it back for final approval.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="inst226TranscriptTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-226-t-request-tab" data-bs-toggle="tab" data-bs-target="#inst-226-t-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-226-t-pending-tab" data-bs-toggle="tab" data-bs-target="#inst-226-t-pending-pane" type="button" role="tab">pending</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-226-t-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-226-t-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-226-t-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-226-t-enrollment" placeholder="e.g. G241000002">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-226-t-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-226-t-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-226-t-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-226-t-request-empty" class="text-center text-muted fze py-4" style="display:none;">No transcript requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-t-pending-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee Paid (₹)</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sent On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-226-t-pending-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-226-t-pending-empty" class="text-center text-muted fze py-4" style="display:none;">No transcripts pending hours entry.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-t-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>                                                            <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-t-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-226-t-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved transcripts yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- 22-26 ATTENDANCE RECORD (transcript flow, hours only — no marks) --}}
                    <div class="tab-pane fade" id="v-pills-student-226-cert-attendance-view" role="tabpanel" aria-labelledby="v-pills-student-226-cert-attendance-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-calendar-check me-2"></i>Student 22-26 Attendance Record</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your 22-26 student to request an attendance record. After admin approval you will fill the subject hours here (up to the total subject hours from the syllabus) and the percentage is calculated automatically, then send it back for final approval.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="inst226AttendanceTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-226-a-request-tab" data-bs-toggle="tab" data-bs-target="#inst-226-a-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-226-a-pending-tab" data-bs-toggle="tab" data-bs-target="#inst-226-a-pending-pane" type="button" role="tab">pending</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-226-a-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-226-a-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-226-a-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-226-a-enrollment" placeholder="e.g. G241000002">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-226-a-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="fze text-muted mt-2" id="inst-226-a-mode-note" style="display:none;"></div>
                                            <div class="result-inst-226-a-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-226-a-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-226-a-request-empty" class="text-center text-muted fze py-4" style="display:none;">No attendance record requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-a-pending-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee Paid (₹)</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Hours Filled</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Overall %</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-226-a-pending-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-226-a-pending-empty" class="text-center text-muted fze py-4" style="display:none;">No attendance records pending hours entry.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-a-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Overall %</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-226-a-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-226-a-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved attendance records yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- NEW STUDENT ATTENDANCE RECORD (same flow, new-student cohort) --}}
                    <div class="tab-pane fade" id="v-pills-new-cert-attendance-view" role="tabpanel" aria-labelledby="v-pills-new-cert-attendance-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-calendar-check me-2"></i>New Student Attendance Record</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your new student to request an attendance record. After admin approval you will fill the subject hours here (up to the total subject hours from the syllabus) and the percentage is calculated automatically, then send it back for final approval.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="instNewAttendanceTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-new-a-request-tab" data-bs-toggle="tab" data-bs-target="#inst-new-a-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-new-a-pending-tab" data-bs-toggle="tab" data-bs-target="#inst-new-a-pending-pane" type="button" role="tab">pending</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-new-a-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-new-a-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-new-a-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-new-a-enrollment" placeholder="e.g. G251000002">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-new-a-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="fze text-muted mt-2" id="inst-new-a-mode-note" style="display:none;"></div>
                                            <div class="result-inst-new-a-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-a-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-a-request-empty" class="text-center text-muted fze py-4" style="display:none;">No attendance record requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-a-pending-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee Paid (₹)</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Hours Filled</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Overall %</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-a-pending-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-a-pending-empty" class="text-center text-muted fze py-4" style="display:none;">No attendance records pending hours entry.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-a-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Overall %</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-a-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-a-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved attendance records yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 22-26 LOR (Letter of Recommendation) --}}
                    <div class="tab-pane fade" id="v-pills-student-226-lor-view" role="tabpanel" aria-labelledby="v-pills-student-226-lor-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-envelope-paper me-2"></i>Student 22-26 LOR (Letter of Recommendation)</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your 22-26 student to request an LOR. Once the admin approves it (eligibility and wallet are checked), it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="inst226LorTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-226-l-request-tab" data-bs-toggle="tab" data-bs-target="#inst-226-l-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-226-l-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-226-l-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-226-l-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-226-l-enrollment" placeholder="e.g. G241000002">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-226-l-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-226-l-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-l-request-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="inst-226-l-request-empty" class="text-center text-muted fze py-4" style="display:none;">No LOR requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-l-approved-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-l-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="inst-226-l-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved LORs yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 22-26 MOI (Medium of Instruction) --}}
                    <div class="tab-pane fade" id="v-pills-student-226-moi-view" role="tabpanel" aria-labelledby="v-pills-student-226-moi-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-translate me-2"></i>Student 22-26 MOI (Medium of Instruction)</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your 22-26 student to request an MOI. Once the admin approves it (eligibility and wallet are checked), it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="inst226MoiTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-226-m-request-tab" data-bs-toggle="tab" data-bs-target="#inst-226-m-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-226-m-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-226-m-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-226-m-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-226-m-enrollment" placeholder="e.g. G241000002">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-226-m-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-226-m-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-m-request-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="inst-226-m-request-empty" class="text-center text-muted fze py-4" style="display:none;">No MOI requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-m-approved-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-m-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="inst-226-m-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved MOIs yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 22-26 Migration Card --}}
                    <div class="tab-pane fade" id="v-pills-student-226-migration-view" role="tabpanel" aria-labelledby="v-pills-student-226-migration-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-box-arrow-right me-2"></i>Student 22-26 Migration Card</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your 22-26 student to request a Migration Card. Once the admin approves it (eligibility and wallet are checked), it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="inst226MigrationTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-226-mig-request-tab" data-bs-toggle="tab" data-bs-target="#inst-226-mig-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-226-mig-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-226-mig-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-226-mig-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-226-mig-enrollment" placeholder="e.g. G241000002">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-226-mig-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-226-mig-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-mig-request-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="inst-226-mig-request-empty" class="text-center text-muted fze py-4" style="display:none;">No Migration Card requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-mig-approved-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-mig-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="inst-226-mig-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved Migration Cards yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 22-26 Consolidated Marksheet --}}
                    <div class="tab-pane fade" id="v-pills-student-226-consolidated-view" role="tabpanel" aria-labelledby="v-pills-student-226-consolidated-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-file-earmark-ruled me-2"></i>Student 22-26 Consolidated Marksheet</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your 22-26 student to request a Consolidated Marksheet combining all approved years' marks. Once the admin approves it (eligibility and wallet are checked), it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="inst226ConsolidatedTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-226-c-request-tab" data-bs-toggle="tab" data-bs-target="#inst-226-c-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-226-c-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-226-c-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-226-c-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-226-c-enrollment" placeholder="e.g. G241000002">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-226-c-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-226-c-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-c-request-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="inst-226-c-request-empty" class="text-center text-muted fze py-4" style="display:none;">No Consolidated Marksheet requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-c-approved-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-226-c-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="inst-226-c-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved Consolidated Marksheets yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 22-26 certificate documents. NOTE: 'attendance' is deliberately excluded here -- that submenu entry now
                                         hosts the subject-wise Attendance Record rendered above as v-pills-student-226-cert-attendance-view. --}}
                    @foreach(['provisional' => 'Provisional Certificate', 'character' => 'Character Certificate', 'bonafide' => 'Bonafide Certificate', 'transfer' => 'Transfer Certificate', 'course-completion' => 'Course Completion Certificate'] as $certKey => $certLabel)
                    @php $certPane = 'inst-226-cert-' . $certKey; @endphp
                    <div class="tab-pane fade" id="v-pills-student-226-cert-{{ $certKey }}-view" role="tabpanel" aria-labelledby="v-pills-student-226-cert-{{ $certKey }}-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-award me-2"></i>Student 22-26 {{ $certLabel }}</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your 22-26 student to request a {{ strtolower($certLabel) }}. Once the admin approves it (eligibility and wallet are checked), it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="{{ $certPane }}Tabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="{{ $certPane }}-request-tab" data-bs-toggle="tab" data-bs-target="#{{ $certPane }}-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="{{ $certPane }}-approved-tab" data-bs-toggle="tab" data-bs-target="#{{ $certPane }}-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="{{ $certPane }}-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="{{ $certPane }}-enrollment" placeholder="e.g. G241000002">
                                                <button class="btn text-white fze px-3 text-nowrap" id="{{ $certPane }}-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-{{ $certPane }}-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="{{ $certPane }}-request-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="{{ $certPane }}-request-empty" class="text-center text-muted fze py-4" style="display:none;">No {{ strtolower($certLabel) }} requests.</div>
                                </div>
                                <div class="tab-pane fade" id="{{ $certPane }}-approved-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="{{ $certPane }}-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="{{ $certPane }}-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved {{ strtolower($certLabel) }}s yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    {{-- 22-26 Duplicate Document --}}
                    <div class="tab-pane fade" id="v-pills-student-226-duplicate-view" role="tabpanel" aria-labelledby="v-pills-student-226-duplicate-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header" style="background-color:#ffcbc8;">
                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-files me-2"></i>Student 22-26 Duplicate Document</h5>
                                </div>
                                <div class="card-body">
                                    <p class="main-font fze mb-2">Enter the enrollment number of your 22-26 student to request duplicate copies of generated documents.</p>
                                    <div class="row g-2">
                                        <div class="col-md-8">
                                            <input type="text" class="form-control main-font fze shadow-none" id="inst-226-d-enrollment" placeholder="Enter Enrollment Number">
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn web-btn-2 w-100 fze" id="inst-226-d-check-btn"><i class="bi bi-search me-1"></i>Check Eligibility</button>
                                        </div>
                                    </div>
                                    <div class="result-inst-226-d-lookup mt-2"></div>
                                    <div id="inst-226-d-docs-wrap" style="display:none;">
                                        <hr>
                                        <p class="main-font fze mb-1"><b>Select the document(s) you want a duplicate of:</b></p>
                                        <div id="inst-226-d-docs-list"></div>
                                        <p class="fze mt-2 mb-1"><b>Total Fee (debited from your wallet on approval): <span id="inst-226-d-total">Rs 0.00</span></b></p>
                                        <div class="result-inst-226-d-apply mt-1"></div>
                                        <button class="btn text-white fze mt-1" id="inst-226-d-apply-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Apply for Duplicate</button>
                                    </div>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="inst226DupTabs" role="tablist">
                                <li class="nav-item"><button class="nav-link active fze main-font text-capitalize" id="inst-226-d-req-tab" data-bs-toggle="tab" data-bs-target="#inst-226-d-req-pane" type="button" role="tab">requested</button></li>
                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" id="inst-226-d-app-tab" data-bs-toggle="tab" data-bs-target="#inst-226-d-app-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content" id="inst226DupTabContent">
                                <div class="tab-pane fade show active" id="inst-226-d-req-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Total Fee</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-226-d-req-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-226-d-req-empty" class="text-center text-muted fze py-4" style="display:none;">No duplicate requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-226-d-app-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-226-d-app-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-226-d-app-empty" class="text-center text-muted fze py-4" style="display:none;">No approved duplicates yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══ NEW STUDENT DOCUMENT FLOWS (mirror of 22-26) ═══ --}}
                    {{-- New Student Transcript --}}
                    <div class="tab-pane fade" id="v-pills-new-transcript-view" role="tabpanel" aria-labelledby="v-pills-new-transcript-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-file-earmark-text me-2"></i>New Student Transcript</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your new student to request a transcript. After admin approval you will fill the subject hours here, then send it back for final approval.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="instNewTranscriptTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-new-t-request-tab" data-bs-toggle="tab" data-bs-target="#inst-new-t-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-new-t-pending-tab" data-bs-toggle="tab" data-bs-target="#inst-new-t-pending-pane" type="button" role="tab">pending</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-new-t-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-new-t-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-new-t-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-new-t-enrollment" placeholder="e.g. G274550387">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-new-t-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-new-t-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-t-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-t-request-empty" class="text-center text-muted fze py-4" style="display:none;">No transcript requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-t-pending-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee Paid (₹)</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sent On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-t-pending-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-t-pending-empty" class="text-center text-muted fze py-4" style="display:none;">No transcripts pending hours entry.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-t-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>                                                            <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                            <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inst-new-t-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-t-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved transcripts yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- New Student LOR --}}
                    <div class="tab-pane fade" id="v-pills-new-lor-view" role="tabpanel" aria-labelledby="v-pills-new-lor-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-envelope-paper me-2"></i>New Student LOR (Letter of Recommendation)</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your new student to request an LOR. Once the admin approves it (eligibility and wallet are checked), it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="instNewLorTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-new-l-request-tab" data-bs-toggle="tab" data-bs-target="#inst-new-l-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-new-l-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-new-l-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-new-l-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-new-l-enrollment" placeholder="e.g. G274550387">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-new-l-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-new-l-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-l-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-l-request-empty" class="text-center text-muted fze py-4" style="display:none;">No LOR requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-l-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-l-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-l-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved LORs yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- New Student MOI --}}
                    <div class="tab-pane fade" id="v-pills-new-moi-view" role="tabpanel" aria-labelledby="v-pills-new-moi-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-translate me-2"></i>New Student MOI (Medium of Instruction)</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your new student to request an MOI. Once the admin approves it, it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="instNewMoiTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-new-m-request-tab" data-bs-toggle="tab" data-bs-target="#inst-new-m-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-new-m-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-new-m-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-new-m-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-new-m-enrollment" placeholder="e.g. G274550387">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-new-m-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-new-m-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-m-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-m-request-empty" class="text-center text-muted fze py-4" style="display:none;">No MOI requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-m-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-m-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-m-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved MOIs yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- New Student Migration --}}
                    <div class="tab-pane fade" id="v-pills-new-migration-view" role="tabpanel" aria-labelledby="v-pills-new-migration-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-box-arrow-right me-2"></i>New Student Migration Card</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your new student to request a Migration Card. Once the admin approves it, it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="instNewMigrationTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-new-mg-request-tab" data-bs-toggle="tab" data-bs-target="#inst-new-mg-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-new-mg-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-new-mg-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-new-mg-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-new-mg-enrollment" placeholder="e.g. G274550387">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-new-mg-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-new-mg-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-mg-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-mg-request-empty" class="text-center text-muted fze py-4" style="display:none;">No Migration Card requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-mg-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-mg-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-mg-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved Migration Cards yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- New Student Consolidated Marksheet --}}
                    <div class="tab-pane fade" id="v-pills-new-consolidated-view" role="tabpanel" aria-labelledby="v-pills-new-consolidated-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-journals me-2"></i>New Student Consolidated Marksheet</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your new student to request a Consolidated Marksheet. Once the admin approves it, it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="instNewConsolidatedTabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="inst-new-c-request-tab" data-bs-toggle="tab" data-bs-target="#inst-new-c-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="inst-new-c-approved-tab" data-bs-toggle="tab" data-bs-target="#inst-new-c-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="inst-new-c-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-new-c-enrollment" placeholder="e.g. G274550387">
                                                <button class="btn text-white fze px-3 text-nowrap" id="inst-new-c-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-inst-new-c-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-c-request-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-c-request-empty" class="text-center text-muted fze py-4" style="display:none;">No Consolidated Marksheet requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-c-approved-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>
                                                    <th class="fze" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Issue Date</th>
                                                    <th class="fze text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-c-approved-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-c-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved Consolidated Marksheets yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- New Student Duplicate Documents --}}
                    <div class="tab-pane fade" id="v-pills-new-duplicate-view" role="tabpanel" aria-labelledby="v-pills-new-duplicate-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header" style="background-color:#ffcbc8;">
                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-files me-2"></i>New Student Duplicate Document</h5>
                                </div>
                                <div class="card-body">
                                    <p class="main-font fze mb-2">Enter the enrollment number of your new student to request duplicate copies of generated documents.</p>
                                    <div class="row g-2">
                                        <div class="col-md-8">
                                            <input type="text" class="form-control main-font fze shadow-none" id="inst-new-d-enrollment" placeholder="Enter Enrollment Number">
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn web-btn-2 w-100 fze" id="inst-new-d-check-btn"><i class="bi bi-search me-1"></i>Check Eligibility</button>
                                        </div>
                                    </div>
                                    <div class="result-inst-new-d-lookup mt-2"></div>
                                    <div id="inst-new-d-docs-wrap" style="display:none;">
                                        <hr>
                                        <p class="main-font fze mb-1"><b>Select the document(s) you want a duplicate of:</b></p>
                                        <div id="inst-new-d-docs-list"></div>
                                        <p class="fze mt-2 mb-1"><b>Total Fee (debited from your wallet on approval): <span id="inst-new-d-total">Rs 0.00</span></b></p>
                                        <div class="result-inst-new-d-apply mt-1"></div>
                                        <button class="btn text-white fze mt-1" id="inst-new-d-apply-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Apply for Duplicate</button>
                                    </div>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="instNewDupTabs" role="tablist">
                                <li class="nav-item"><button class="nav-link active fze main-font text-capitalize" id="inst-new-d-req-tab" data-bs-toggle="tab" data-bs-target="#inst-new-d-req-pane" type="button" role="tab">requested</button></li>
                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" id="inst-new-d-app-tab" data-bs-toggle="tab" data-bs-target="#inst-new-d-app-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content" id="instNewDupTabContent">
                                <div class="tab-pane fade show active" id="inst-new-d-req-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Total Fee</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-d-req-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-d-req-empty" class="text-center text-muted fze py-4" style="display:none;">No duplicate requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-new-d-app-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-new-d-app-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-new-d-app-empty" class="text-center text-muted fze py-4" style="display:none;">No approved duplicates yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 22-26 Transcript Hours Entry Modal (institute) --}}
                    <div class="modal fade" id="inst226THoursModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-clock-history me-2"></i>Enter Subject Hours</h5>
                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="result-inst-226-t-hours mb-2"></div>
                                    <input type="hidden" id="inst-226-t-hours-id">
                                    <div class="inst-226-t-hours-info fze main-font mb-2"></div>
                                    <div id="inst-226-t-hours-body"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn web-btn-2 fze px-3" id="inst-226-t-save-hours-btn"><i class="bi bi-save me-1"></i>Save Hours</button>
                                    <button type="button" class="btn text-white fze px-3" id="inst-226-t-send-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Save &amp; Send for Approval</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- New Student Transcript Hours Entry Modal (institute) --}}
                    <div class="modal fade" id="instNewTHoursModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-clock-history me-2"></i>Enter Subject Hours</h5>
                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="result-inst-new-t-hours mb-2"></div>
                                    <input type="hidden" id="inst-new-t-hours-id">
                                    <div class="inst-new-t-hours-info fze main-font mb-2"></div>
                                    <div id="inst-new-t-hours-body"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn web-btn-2 fze px-3" id="inst-new-t-save-hours-btn"><i class="bi bi-save me-1"></i>Save Hours</button>
                                    <button type="button" class="btn text-white fze px-3" id="inst-new-t-send-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Save &amp; Send for Approval</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 22-26 Attendance Record Hours Entry Modal (hours + auto %, no marks) --}}
                    <div class="modal fade" id="inst226AHoursModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-calendar-check me-2"></i>Enter Subject Attendance Hours</h5>
                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="result-inst-226-a-hours mb-2"></div>
                                    <input type="hidden" id="inst-226-a-hours-id">
                                    <div class="inst-226-a-hours-info fze main-font mb-2"></div>
                                    <div id="inst-226-a-hours-body"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn web-btn-2 fze px-3" id="inst-226-a-save-hours-btn"><i class="bi bi-save me-1"></i>Save Hours</button>
                                    <button type="button" class="btn text-white fze px-3" id="inst-226-a-send-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Save &amp; Send for Approval</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- New Student Attendance Record Hours Entry Modal --}}
                    <div class="modal fade" id="instNewAHoursModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                                    <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-calendar-check me-2"></i>Enter Subject Attendance Hours</h5>
                                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="result-inst-new-a-hours mb-2"></div>
                                    <input type="hidden" id="inst-new-a-hours-id">
                                    <div class="inst-new-a-hours-info fze main-font mb-2"></div>
                                    <div id="inst-new-a-hours-body"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn web-btn-2 fze px-3" id="inst-new-a-save-hours-btn"><i class="bi bi-save me-1"></i>Save Hours</button>
                                    <button type="button" class="btn text-white fze px-3" id="inst-new-a-send-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Save &amp; Send for Approval</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══ NEW STUDENT CERTIFICATE DOCUMENTS (mirror of 22-26) ═══ --}}
                    @foreach(['provisional' => 'Provisional Certificate', 'character' => 'Character Certificate', 'bonafide' => 'Bonafide Certificate', 'transfer' => 'Transfer Certificate', 'course-completion' => 'Course Completion Certificate'] as $certKey => $certLabel)
                    @php $certPane = 'inst-new-cert-' . $certKey; @endphp
                    <div class="tab-pane fade" id="v-pills-new-cert-{{ $certKey }}-view" role="tabpanel" aria-labelledby="v-pills-new-cert-{{ $certKey }}-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold mb-1 fze text-capitalize"><i class="bi bi-award me-2"></i>New Student {{ $certLabel }}</h5>
                                    <p class="fze text-muted mb-0">Enter the enrollment number of your new student to request a {{ strtolower($certLabel) }}. Once the admin approves it (eligibility and wallet are checked), it will appear in the approved tab ready to view, download and print.</p>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="{{ $certPane }}Tabs" role="tablist">
                                <li class="nav-item" role="presentation"><button class="nav-link active fze main-font text-capitalize" id="{{ $certPane }}-request-tab" data-bs-toggle="tab" data-bs-target="#{{ $certPane }}-request-pane" type="button" role="tab">request</button></li>
                                <li class="nav-item" role="presentation"><button class="nav-link fze main-font text-capitalize" id="{{ $certPane }}-approved-tab" data-bs-toggle="tab" data-bs-target="#{{ $certPane }}-approved-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="{{ $certPane }}-request-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm mb-3">
                                        <div class="card-body">
                                            <label class="form-label fze main-font text-capitalize">enrollment number</label>
                                            <div class="d-flex gap-2">
                                                <input type="text" class="form-control shadow-none fze main-font" id="{{ $certPane }}-enrollment" placeholder="e.g. G274550387">
                                                <button class="btn text-white fze px-3 text-nowrap" id="{{ $certPane }}-request-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Request</button>
                                            </div>
                                            <div class="result-{{ $certPane }}-request mt-2"></div>
                                        </div>
                                    </div>
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="{{ $certPane }}-request-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="{{ $certPane }}-request-empty" class="text-center text-muted fze py-4" style="display:none;">No {{ strtolower($certLabel) }} requests.</div>
                                </div>
                                <div class="tab-pane fade" id="{{ $certPane }}-approved-pane" role="tabpanel">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead style="background-color:#ffcbc8;">
                                                        <tr>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">#</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Document Serial No</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="{{ $certPane }}-approved-tbody"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="{{ $certPane }}-approved-empty" class="text-center text-muted fze py-4" style="display:none;">No approved {{ strtolower($certLabel) }}s yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="tab-pane fade" id="v-pills-old-duplicate-view" role="tabpanel" aria-labelledby="v-pills-old-duplicate-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header" style="background-color:#ffcbc8;">
                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-files me-2"></i>Old Student Duplicate Document</h5>
                                </div>
                                <div class="card-body">
                                    <p class="main-font fze mb-2">Enter the enrollment number of your old student to request duplicate copies of generated documents.</p>
                                    <div class="row g-2">
                                        <div class="col-md-8">
                                            <input type="text" class="form-control main-font fze shadow-none" id="inst-old-d-enrollment" placeholder="Enter Enrollment Number">
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn web-btn-2 w-100 fze" id="inst-old-d-check-btn"><i class="bi bi-search me-1"></i>Check Eligibility</button>
                                        </div>
                                    </div>
                                    <div class="result-inst-old-d-lookup mt-2"></div>
                                    <div id="inst-old-d-docs-wrap" style="display:none;">
                                        <hr>
                                        <p class="main-font fze mb-1"><b>Select the document(s) you want a duplicate of:</b></p>
                                        <div id="inst-old-d-docs-list"></div>
                                        <p class="fze mt-2 mb-1"><b>Total Fee (debited from your wallet on approval): <span id="inst-old-d-total">Rs 0.00</span></b></p>
                                        <div class="result-inst-old-d-apply mt-1"></div>
                                        <button class="btn text-white fze mt-1" id="inst-old-d-apply-btn" style="background-color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-send me-1"></i>Apply for Duplicate</button>
                                    </div>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mb-2" id="instOldDupTabs" role="tablist">
                                <li class="nav-item"><button class="nav-link active fze main-font text-capitalize" id="inst-old-d-req-tab" data-bs-toggle="tab" data-bs-target="#inst-old-d-req-pane" type="button" role="tab">requested</button></li>
                                <li class="nav-item"><button class="nav-link fze main-font text-capitalize" id="inst-old-d-app-tab" data-bs-toggle="tab" data-bs-target="#inst-old-d-app-pane" type="button" role="tab">approved</button></li>
                            </ul>
                            <div class="tab-content" id="instOldDupTabContent">
                                <div class="tab-pane fade show active" id="inst-old-d-req-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Documents</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Total Fee</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Requested On</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-old-d-req-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-old-d-req-empty" class="text-center text-muted fze py-4" style="display:none;">No duplicate requests yet.</div>
                                </div>
                                <div class="tab-pane fade" id="inst-old-d-app-pane" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-hover mb-0">
                                            <thead style="background-color:#ffcbc8;">
                                                <tr>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Duplicate No.</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Date of Issue</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="inst-old-d-app-tbody"></tbody>
                                        </table>
                                    </div>
                                    <div id="inst-old-d-app-empty" class="text-center text-muted fze py-4" style="display:none;">No approved duplicates yet.</div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="tab-pane fade" id="v-pills-wallet-view" role="tabpanel" aria-labelledby="v-pills-wallet-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <div id="wallet-loader" class="text-center py-5" style="display:none;">



                                <div class="spinner-border text-primary" role="status">



                                    <span class="visually-hidden">Loading...</span>



                                </div>



                            </div>



                            <div id="wallet-content">



                                <div class="row mb-4">



                                    <div class="col-md-4">



                                        <div class="card border-0 shadow text-center">



                                            <div class="card-body">



                                                <h6 class="fze main-font text-capitalize text-muted">current balance</h6>



                                                <h3 class="fw-bold main-font mb-0" id="wallet-balance" style="color:{{ brand('primary', '#7a0202') }};">--</h3>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="col-md-4">



                                        <div class="card border-0 shadow text-center">



                                            <div class="card-body">



                                                <h6 class="fze main-font text-capitalize text-muted">total credited</h6>



                                                <h4 class="fw-bold main-font mb-0 text-success" id="wallet-credited">--</h4>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="col-md-4">



                                        <div class="card border-0 shadow text-center">



                                            <div class="card-body">



                                                <h6 class="fze main-font text-capitalize text-muted">total debited</h6>



                                                <h4 class="fw-bold main-font mb-0 text-danger" id="wallet-debited">--</h4>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                                <x-razorpay-pay purpose="wallet" />
                                <div class="text-end mb-3">



                                    <button class="btn web-btn-2 fze shadow-none" id="institute-request-topup-btn" data-bs-toggle="modal" data-bs-target="#requestTopupModal">Request Top-Up</button>



                                </div>



                                {{-- Admin payment details — same data as the online admission
                                     payment form, split section-wise: UPI QR + bank transfer --}}

                                {{-- SECTION 1 + 2: UPI QR + Bank Transfer side by side --}}

                                <div class="row g-4 mb-4">

                                    <div class="col-md-6">

                                        <div class="card border-0 shadow h-100">

                                            <div class="card-header" style="background-color:#ffcbc8;">

                                                <h6 class="main-font fw-bold mb-0 fze"><i class="bi bi-qr-code me-2"></i>Scan QR Code to Pay (UPI)</h6>

                                            </div>

                                            <div class="card-body text-center">

                                                @if($bankDetails && $bankDetails->qr_image)

                                                    <img src="{{ asset('storage/' . $bankDetails->qr_image) }}" alt="QR Code" style="max-height:250px; border:2px solid #ddd; padding:10px; border-radius:12px; cursor:zoom-in;" data-bs-toggle="modal" data-bs-target="#instituteUpiQrModal">

                                                    <p class="fze main-font text-muted mt-2 mb-0"><i class="bi bi-phone me-1"></i>Scan with any UPI app to pay</p>

                                                @else

                                                    <div class="alert alert-warning fze mb-0">

                                                        <i class="bi bi-exclamation-triangle me-2"></i>QR code not available. Please use NEFT/RTGS option.

                                                    </div>

                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-6">

                                        <div class="card border-0 shadow h-100">

                                            <div class="card-header" style="background-color:#ffcbc8;">

                                                <h6 class="main-font fw-bold mb-0 fze"><i class="bi bi-bank me-2"></i>Bank Transfer Details (NEFT / RTGS)</h6>

                                            </div>



                                    <div class="card-body">



                                        @if($bankDetails)



                                            <div class="row g-3">



                                                <div class="col-md-4">



                                                    <label class="form-label fze main-font font-500 text-muted">Bank Name</label>



                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->bank_name ?? 'N/A' }}</p>



                                                </div>



                                                <div class="col-md-4">



                                                    <label class="form-label fze main-font font-500 text-muted">Branch Name</label>



                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->branch_name ?? 'N/A' }}</p>



                                                </div>



                                                <div class="col-md-4">



                                                    <label class="form-label fze main-font font-500 text-muted">Account Holder</label>



                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->holder_name ?? 'N/A' }}</p>



                                                </div>



                                                <div class="col-md-4">



                                                    <label class="form-label fze main-font font-500 text-muted">Account Number</label>



                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->account_number ?? 'N/A' }}</p>



                                                </div>



                                                <div class="col-md-4">



                                                    <label class="form-label fze main-font font-500 text-muted">IFSC Code</label>



                                                    <p class="fze main-font fw-bold mb-0">{{ $bankDetails->ifsc_code ?? 'N/A' }}</p>



                                                </div>



                                            </div>



                                        @else



                                            <div class="alert alert-warning fze mb-0">



                                                <i class="bi bi-exclamation-triangle me-2"></i>Bank details not available. Please use QR Code option.



                                            </div>



                                        @endif



                                    </div>



                                </div>



                                </div>



                                <div class="card border-0 shadow mb-4">



                                    <div class="card-body">



                                        <h5 class="main-font fw-bold fze mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">recent transactions</h5>



                                        <div id="wallet-transactions-table">



                                            <p class="fze main-font text-muted text-center">No transactions yet.</p>



                                        </div>



                                    </div>



                                </div>



                                <div class="card border-0 shadow">



                                    <div class="card-body">



                                        <h5 class="main-font fw-bold fze mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }}">credit requests</h5>



                                        <div id="wallet-requests-table">



                                            <p class="fze main-font text-muted text-center">No credit requests yet.</p>



                                        </div>



                                    </div>



                                </div>



                            </div>



                        </div>



                    </div>







                    </div>



                    {{-- ═══ RENEWAL TAB PANE ═══ --}}



                    <div class="tab-pane fade" id="v-pills-renewal-view" role="tabpanel" aria-labelledby="v-pills-renewal-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <x-institute-renewal />



                        </div>



                    </div>







                    {{-- ═══ SYLLABUS TAB PANE ═══ --}}



                    <div class="tab-pane fade" id="v-pills-institute-syllabus-view" role="tabpanel" aria-labelledby="v-pills-institute-syllabus-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <div class="card border-0 shadow">



                                <div class="card-body">



                                    <h4 class="main-font fw-bold fze mb-4 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">



                                        <i class="bi bi-journal-text me-2"></i>Course Syllabus



                                    </h4>



                                    <div class="inst-syllabus-result mb-3"></div>



                                    <div class="row g-3 mb-4">



                                        <div class="col-md-6">



                                            <label class="form-label fze main-font text-capitalize">department <span class="text-danger">*</span></label>



                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-syllabus-department">



                                                <option value="">Select Department</option>



                                                @forelse($allDepartments as $dept)



                                                @if($dept->has_syllabus)



                                                <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>



                                                @endif



                                                @empty



                                                <option value="">No departments found</option>



                                                @endforelse



                                            </select>



                                        </div>



                                        <div class="col-md-6">



                                            <label class="form-label fze main-font text-capitalize">course</label>



                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-syllabus-course">



                                                <option value="">Select Department First</option>



                                            </select>



                                        </div>



                                    </div>



                                    <div class="d-flex justify-content-between align-items-center mb-3">



                                        <h5 class="main-font fze font-500 mb-0 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">



                                            <i class="bi bi-list-columns me-1"></i>syllabus details



                                        </h5>



                                        <div id="inst-syllabus-pdf-actions" style="display:none;">



                                            <button class="btn web-btn-2 fze shadow-none" id="inst-download-syllabus-pdf">



                                                <span id="inst-syllabus-pdf-btn-text"><i class="bi bi-file-earmark-pdf me-1"></i> Download PDF</span>



                                                <span id="inst-syllabus-pdf-btn-loading" style="display:none;"><span class="spinner-border spinner-border-sm me-1" role="status"></span> Generating...</span>



                                        </div>



                                    </div>



                                    <div class="table-responsive"><table class="table table-bordered table-hover table-striped mb-0 table-sm">
    <thead style="background-color:#ffcbc8;">
        <tr>



                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:4%;">#</th><th class="fze text-capitalize text-start" style="color:{{ brand('primary', '#7a0202') }}; width:14%;">subject</th>
                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:9%;">subject code</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }}; width:20%;">course</th>



                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:6%;"><i class="bi bi-file-earmark-pdf"></i></th>



                                                </tr>



                                            </thead>



                                            <tbody id="inst-syllabus-tbody">



                                                <tr>



                                                    <td colspan="5" class="text-center fze text-muted py-4">



                                                        <i class="bi bi-inbox me-2"></i>Select a department to view syllabus



                                                    </td>



                                                </tr>



                                            </tbody>



                                        </table>



                                    </div>



                                </div>



                            </div>



                        </div>
                    </div>

                                            {{-- ═══ CENTER FEE TAB PANE ═══ --}}
                    <div class="tab-pane fade" id="v-pills-center-fee-view" role="tabpanel" aria-labelledby="v-pills-center-fee-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <div id="inst-cf-table-wrapper">
                                <ul class="nav nav-pills mb-3" id="inst-cf-tabs" role="tablist">
                                    <li class="nav-item me-1">
                                        <button class="nav-link active fze main-font text-capitalize" id="inst-cf-new-tab" data-bs-toggle="pill" data-bs-target="#inst-cf-new-pane" type="button"><i class="bi bi-person-plus me-1"></i>New Student</button>
                                    </li>
                                    <li class="nav-item me-1">
                                        <button class="nav-link fze main-font text-capitalize" id="inst-cf-old-tab" data-bs-toggle="pill" data-bs-target="#inst-cf-old-pane" type="button"><i class="bi bi-person-check me-1"></i>Old Student</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link fze main-font text-capitalize" id="inst-cf-s226-tab" data-bs-toggle="pill" data-bs-target="#inst-cf-s226-pane" type="button"><i class="bi bi-person-lines-fill me-1"></i>Student 22-26</button>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="inst-cf-new-pane" role="tabpanel">
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label fze main-font text-capitalize">filter by department</label>
                                                <select class="form-select shadow-none fze main-font" id="inst-cf-dept-new">
                                                    <option value="">-- Select Department --</option>
                                                    @foreach($allDepartments as $dept)
                                                        <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fze main-font text-capitalize">search</label>
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-cf-search-new" placeholder="Search by course / duration...">
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover mb-0">
                                                <thead style="background-color:#ffcbc8;">
                                                    <tr>
                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>
                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Current Session (₹)</th>
                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Session (₹)</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="inst-cf-new-tbody"><tr><td colspan="4" class="text-center fze text-muted py-3">Select a department to view fees</td></tr></tbody>
                                            </table>
                                            <nav class="mt-2 d-flex justify-content-center" id="inst-cf-new-pagination" aria-label="New student fee table pagination"></nav>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="inst-cf-old-pane" role="tabpanel">
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label fze main-font text-capitalize">filter by department</label>
                                                <select class="form-select shadow-none fze main-font" id="inst-cf-dept-old">
                                                    <option value="">-- Select Department --</option>
                                                    @forelse($oldDepartments as $dept)
                                                        <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                                                    @empty
                                                        <option value="">No department found</option>
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fze main-font text-capitalize">search</label>
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-cf-search-old" placeholder="Search by course / duration...">
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover mb-0">
                                                <thead style="background-color:#d1e7dd;">
                                                    <tr>
                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>
                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fee (₹)</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="inst-cf-old-tbody"><tr><td colspan="3" class="text-center fze text-muted py-3">Select a department to view fees</td></tr></tbody>
                                            </table>
                                            <nav class="mt-2 d-flex justify-content-center" id="inst-cf-old-pagination" aria-label="Old student fee table pagination"></nav>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="inst-cf-s226-pane" role="tabpanel">
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label fze main-font text-capitalize">filter by department</label>
                                                <select class="form-select shadow-none fze main-font" id="inst-cf-dept-s226">
                                                    <option value="">-- Select Department --</option>
                                                    @forelse($oldDepartments226 as $dept)
                                                        <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                                                    @empty
                                                        <option value="">No department found</option>
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fze main-font text-capitalize">search</label>
                                                <input type="text" class="form-control shadow-none fze main-font" id="inst-cf-search-s226" placeholder="Search by course / duration...">
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover mb-0">
                                                <thead style="background-color:#fff3cd;">
                                                    <tr>
                                                        <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>
                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Current Session (₹)</th>
                                                        <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Session (₹)</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="inst-cf-s226-tbody"><tr><td colspan="4" class="text-center fze text-muted py-3">Select a department to view fees</td></tr></tbody>
                                            </table>
                                            <nav class="mt-2 d-flex justify-content-center" id="inst-cf-s226-pagination" aria-label="Student 22-26 fee table pagination"></nav>
                                        </div>
                                    </div>
                                </div>
                            </div>







                        </div>



                    </div>







                    {{-- ═══ DATESHEET TAB PANE ═══ --}}



                    <div class="tab-pane fade" id="v-pills-institute-datesheet-view" role="tabpanel" aria-labelledby="v-pills-institute-datesheet-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <div class="card border-0 shadow">



                                <div class="card-body">



                                    <h4 class="main-font fw-bold fze mb-4 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">



                                        <i class="bi bi-calendar2-week me-2"></i>Exam Datesheet



                                    </h4>



                                    <div class="inst-datesheet-result mb-3"></div>



                                    <div class="row g-3 mb-4">



                                        <div class="col-md-3">



                                            <label class="form-label fze main-font text-capitalize">department <span class="text-danger">*</span></label>



                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-ds-department">



                                                <option value="">Select Department</option>



                                                @forelse($allDepartments as $dept)



                                                @if($dept->has_syllabus)



                                                <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>



                                                @endif



                                                @empty



                                                <option value="">No departments found</option>



                                                @endforelse



                                            </select>



                                        </div>



                                        <div class="col-md-3">



                                            <label class="form-label fze main-font text-capitalize">course</label>



                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-ds-course">



                                                <option value="">Select Department First</option>



                                            </select>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">session</label>



                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-ds-session">



                                                <option value="">All Sessions</option>



                                            </select>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">batch</label>



                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-ds-batch">



                                                <option value="">All Batches</option>



                                            </select>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">year / sem</label>



                                            <select class="form-select shadow-none fze main-font text-capitalize" id="inst-ds-year-sem">



                                                <option value="">All</option>



                                            </select>



                                        </div>



                                    </div>



                                    <div class="d-flex justify-content-between align-items-center mb-3">



                                        <h5 class="main-font fze font-500 mb-0 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">



                                            <i class="bi bi-list-columns me-1"></i>datesheet details



                                        </h5>



                                        <div id="inst-ds-pdf-actions" style="display:none;">



                                            <button class="btn web-btn-2 fze shadow-none" id="inst-download-datesheet-pdf">



                                                <span id="inst-ds-pdf-btn-text"><i class="bi bi-file-earmark-pdf me-1"></i> Download PDF</span>



                                                <span id="inst-ds-pdf-btn-loading" style="display:none;"><span class="spinner-border spinner-border-sm me-1" role="status"></span> Generating...</span>



                                        </div>



                                    </div>



                                    <div class="table-responsive"><table class="table table-bordered table-hover table-striped mb-0 table-sm">
    <thead style="background-color:#ffcbc8;">
        <tr>                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:4%;">#</th>

                                                    <th class="fze text-capitalize text-start" style="color:{{ brand('primary', '#7a0202') }}; width:12%;">Department</th>

                                                    <th class="fze text-capitalize text-start" style="color:{{ brand('primary', '#7a0202') }}; width:12%;">Course</th>

                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:8%;">Year/Sem</th>

                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:8%;">Session</th>

                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:10%;">Batch</th>

                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:8%;">Exam Held</th>

                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:10%;">Subjects</th>

                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:15%;" colspan="2">Exam Period</th>

                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:12%;">Action</th>



                                                </tr>



                                            </thead>



                                            <tbody id="inst-ds-tbody">



                                                <tr>



                                                    <td colspan="11" class="text-center fze text-muted py-4">



                                                        <i class="bi bi-inbox me-2"></i>Select a department to view datesheet



                                                    </td>



                                                </tr>



                                            </tbody>



                                        </table>



                                    </div>



                                </div>



                            </div>



                        </div>



                    </div>



                    {{-- ═══ ADMIT CARD TAB PANE ═══ --}}



                    <div class="tab-pane fade" id="v-pills-admit-card-view" role="tabpanel" aria-labelledby="v-pills-admit-card-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <div class="card border-0 shadow">



                                <div class="card-body">



                                    <h4 class="main-font fw-bold fze mb-4 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">



                                        <i class="bi bi-person-vcard me-2"></i>Admit Card



                                    </h4>



                                    <div id="inst-admit-card-result" class="mb-3"></div>







                                    {{-- Filters --}}



                                    <div class="row g-3 mb-4">



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">department</label>



                                            <select class="form-select shadow-none fze main-font" id="inst-ac-dept">



                                                <option value="">-- All Departments --</option>



                                                @forelse($allDepartments ?? [] as $dept)



                                                @if($dept->has_syllabus)



                                                <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>



                                                @endif



                                                @empty



                                                @endforelse



                                            </select>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">course</label>



                                            <select class="form-select shadow-none fze main-font" id="inst-ac-course" disabled>



                                                <option value="">-- Select Department First --</option>



                                            </select>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">session</label>



                                            <select class="form-select shadow-none fze main-font" id="inst-ac-session" disabled>



                                                <option value="">-- Select Course First --</option>



                                            </select>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">year/semester</label>



                                            <select class="form-select shadow-none fze main-font" id="inst-ac-year" disabled>



                                                <option value="">-- Select Session First --</option>



                                            </select>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">batch</label>



                                            <select class="form-select shadow-none fze main-font" id="inst-ac-batch" disabled>



                                                <option value="">-- Select Year/Semester First --</option>



                                            </select>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label fze main-font text-capitalize">search</label>



                                            <input type="text" class="form-control shadow-none fze main-font" id="inst-ac-search" placeholder="Search by name or enrollment...">



                                        </div>



                                    </div>







                                    {{-- Students Table --}}



                                    <div class="table-responsive"><table class="table table-bordered table-hover table-striped mb-0 table-sm">
    <thead style="background-color:#ffcbc8;">
        <tr>



                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:5%;">Sr.</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch</th>



                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:12%;">Action</th>



                                                </tr>



                                            </thead>



                                            <tbody id="inst-admit-card-tbody">



                                                <tr><td colspan="7" class="text-center fze text-muted py-4">Select session and batch to load admit cards...</td></tr>



                                            </tbody>



                                        </table>



                                    </div>



                                    <div id="inst-admit-card-empty" class="text-center text-muted fze py-4" style="display:none;">



                                        <i class="bi bi-info-circle me-2"></i>No admit cards available for selected criteria.



                                    </div>



                                </div>



                            </div>



                        </div>



                    </div>



                    {{-- ═══ MARKSHEET REVIEW TAB PANE ═══ --}}



                    <div class="tab-pane fade" id="v-pills-marksheet-review" role="tabpanel" aria-labelledby="v-pills-marksheet-review-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <div class="card border-0 shadow-sm mb-3">



                                <div class="card-header" style="background-color:#ffcbc8;">



                                    <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-arrow-repeat me-2"></i>Marksheet Review - Rejected by Admin</h5>



                                </div>



                            </div>



                            <div class="alert fze main-font py-2" style="background-color:#f8d7da; border-left:4px solid #721c24;">



                                <i class="bi bi-exclamation-triangle me-2" style="color:#721c24;"></i>



                                <strong>Note:</strong> These marksheets were rejected by the admin. Please review the rejection reason, edit your marksheet, and resubmit for approval.



                            </div>



                            <div class="table-responsive">



                                <table class="table table-bordered table-striped table-hover mb-0">



                                    <thead style="background-color:#ffcbc8;">



                                        <tr>



                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Sr.</th>



                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>



                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Student Name</th>



                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>



                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Semester</th>



                                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Rejection Reason</th>



                                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>



                                        </tr>



                                    </thead>



                                    <tbody id="inst-new-marksheet-review-tbody">



                                        @php



                                            $rejectedCount = 0;



                                        @endphp                                        @forelse($instituteStudents as $student)



                                            @php
                                                $rejectedSems = $student->semesterStatuses->where('marksheet_status', 'rejected');
                                            @endphp



                                            @if($rejectedSems->isNotEmpty())



                                                @foreach($rejectedSems as $sem)



                                                @php



                                                    $rejectedCount++;



                                                @endphp



                                                <tr>



                                                    <td class="text-center fze">{{ $rejectedCount }}</td>



                                                    <td class="fze">{{ $student->applicant_enrollment_no }}</td>



                                                    <td class="fze">{{ $student->applicant_first_name . ' ' . $student->applicant_last_name }}</td>



                                                    <td class="fze">{{ $student->applicant_course }}</td>



                                                    <td class="fze"><span class="badge bg-info text-dark">{{ $sem->syllabus_year }}</span></td>



                                                    <td class="fze" title="{{ $sem->rejected_reason }}">



                                                        <span class="text-truncate d-inline-block" style="max-width: 200px;">




                                                            {{ $sem->rejected_reason }}



                                                        </span>



                                                    </td>



                                                    <td class="text-center">



                                                        <a href="{{ route('marksheet-edit-institute', $student->applicant_enrollment_no) }}" class="btn btn-sm btn-warning fze" target="_blank" rel="noopener noreferrer" title="Edit & Resubmit">



                                                            <i class="bi bi-pencil-square me-1"></i>Edit & Resubmit



                                                        </a>



                                                    </td>



                                                </tr>
                                                @endforeach
                                            @endif



                                        @empty



                                        @endforelse



                                        @if($rejectedCount === 0)



                                            <tr>



                                                <td colspan="7" class="text-center fze text-muted py-4">



                                                    <i class="bi bi-info-circle me-2"></i>No rejected marksheets found.



                                                </td>



                                            </tr>



                                        @endif



                                    </tbody>



                                </table>



                            </div>



                        </div>



                    </div>







                                        <div class="tab-pane fade" id="v-pills-id-card-view" role="tabpanel" aria-labelledby="v-pills-id-card-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <div class="card border-0 shadow">



                                <div class="card-body">



                                    <h4 class="main-font fw-bold fze mb-4 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">



                                        <i class="bi bi-person-badge me-2"></i>Student ID Card



                                    </h4>



                                    <div id="inst-id-card-result" class="mb-3"></div>



                                    <div class="row g-3 mb-4">



                                        <div class="col-md-3">



                                            <label class="form-label fze main-font text-capitalize">department</label>



                                            <select class="form-select shadow-none fze main-font" id="inst-idcard-dept">



                                                <option value="">-- All Departments --</option>



                                                @forelse($allDepartments as $dept)



                                                @if($dept->has_syllabus)



                                                <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>



                                                @endif



                                                @empty



                                                @endforelse



                                            </select>



                                        </div>



                                        <div class="col-md-3">



                                            <label class="form-label fze main-font text-capitalize">course</label>



                                            <select class="form-select shadow-none fze main-font" id="inst-idcard-course" disabled>



                                                <option value="">-- Select Department First --</option>



                                            </select>



                                        </div>



                                        <div class="col-md-3">



                                            <label class="form-label fze main-font">session</label>



                                            <select class="form-select shadow-none fze main-font" id="inst-idcard-session" disabled>



                                                <option value="">-- Select Course First --</option>



                                            </select>



                                        </div>



                                        <div class="col-md-3 d-flex align-items-end">



                                            <button class="btn web-btn-2 w-100 fze shadow-none" id="inst-idcard-load-btn"><i class="bi bi-search me-1"></i>Load ID Cards</button>


                                            <small class="text-muted fze main-font small ms-2"><i class="bi bi-info-circle me-1"></i>Filters above narrow results.</small>



                                        </div>



                                    </div>



                                    <div class="table-responsive">



                                        <table class="table table-bordered table-hover mb-0">



                                            <thead style="background-color:#ffcbc8;">



                                                <tr>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">#</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Enrollment No</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Name</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>



                                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>



                                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }}; width:10%;">ID Card</th>



                                                </tr>



                                            </thead>



                                            <tbody id="inst-id-card-tbody">



                                                <tr><td colspan="7" class="text-center fze text-muted py-3">@forelse($instituteStudents as $student)


                                            @if($student->status == 'approved')


                                            <tr data-department="{{ $student->applicant_course_department }}" data-course="{{ $student->applicant_course }}" data-session="{{ $student->applicant_course_session }}">


                                                <td class="fze text-capitalize">{{ $loop->iteration }}</td>


                                                <td class="fze text-capitalize">{{ $student->applicant_enrollment_no }}</td>


                                                <td class="fze text-capitalize">{{ $student->applicant_first_name }} {{ $student->applicant_last_name }}</td>


                                                <td class="fze text-capitalize">{{ $student->applicant_course_department }}</td>


                                                <td class="fze text-capitalize">{{ $student->applicant_course }}</td>


                                                <td class="fze text-capitalize">{{ $student->applicant_course_session }}</td>


                                                <td class="text-center">


                                                    <a href="{{ url('institute/id-card') }}/{{ $student->applicant_enrollment_no }}" target="_blank" style="background-color:{{ brand('primary', '#7a0202') }}; color:white;" class="btn btn-sm" onmouseover="this.style.backgroundColor='#5a0101'" onmouseout="this.style.backgroundColor='{{ brand('primary', '#7a0202') }}'" title="View ID Card"><i class="bi bi-person-vcard"></i></a>


                                                </td>


                                            </tr>


                                            @endif


                                            @empty


                                            <tr><td colspan="7" class="text-center fze text-muted py-3">No approved students found.</td></tr>


                                            @endforelse



                                            </tbody>



                                        </table>



                                    </div>



                                </div>



                            </div>



                        </div>



                    </div>



<div class="tab-pane fade" id="v-pills-profile-view" role="tabpanel" aria-labelledby="v-pills-profile-tab" tabindex="0">



                        <div class="container-fluid py-3">



                            <ul class="nav nav-pills mb-4" id="profileSubTabs" role="tablist">



                                <li class="nav-item">



                                    <button class="nav-link active font-500 text-capitalize main-font fze" id="profile-info-tab" data-bs-toggle="tab" data-bs-target="#profile-info" type="button" role="tab">profile</button>



                                </li>



                                <li class="nav-item">



                                    <button class="nav-link font-500 text-capitalize main-font fze" id="profile-password-tab" data-bs-toggle="tab" data-bs-target="#profile-password" type="button" role="tab">change password</button>



                                </li>



                                <li class="nav-item">



                                    <button class="nav-link font-500 text-capitalize main-font fze" id="profile-logo-tab" data-bs-toggle="tab" data-bs-target="#profile-logo" type="button" role="tab">update logo</button>



                                </li>



                            </ul>



                            <div class="tab-content" id="profileSubTabsContent">



                                <div class="tab-pane fade show active" id="profile-info" role="tabpanel" aria-labelledby="profile-info-tab">



                                    <div class="row justify-content-center">



                                        <div class="col-md-8">



                                            <div class="card border-0 shadow">



                                                <div class="card-body">



                                                    <div class="text-center mb-4">



                                                        @if($instituteDocuments->institute_logo)



                                                            <img src="{{ asset('storage/' . $instituteDocuments->institute_logo) }}" alt="logo" id="profile-logo-preview" class="rounded-circle mb-3" style="height: 12vh; width: 12vh; object-fit: cover;">



                                                        @else



                                                            <img loading="lazy" decoding="async" src="https://img.freepik.com/free-vector/blue-circle-with-white-user_78370-4707.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid&w=740" alt="logo" id="profile-logo-preview" class="rounded-circle mb-3" style="height: 12vh; width: 12vh;">



                                                        @endif



                                                        <h5 class="fze main-font text-capitalize mb-1">{{ $instituteDocuments->institute_name }}</h5>



                                                        <p class="fze text-muted mb-0">{{ $instituteDocuments->institute_email }}</p>



                                                    </div>



                                                    <form id="institute-profile-form" enctype="multipart/form-data">



                                                        @csrf



                                                        <div class="profile-form-result mb-3"></div>



                                                        <div class="row">



                                                            <div class="col-md-6 mb-3">



                                                                <label class="form-label fze main-font text-capitalize">institute name (read-only)</label>



                                                                <input type="text" class="form-control shadow-none fze main-font bg-light" value="{{ $instituteDocuments->institute_name }}" readonly>



                                                            </div>



                                                            <div class="col-md-6 mb-3">



                                                                <label class="form-label fze main-font text-capitalize">email (read-only)</label>



                                                                <input type="email" class="form-control shadow-none fze main-font bg-light" value="{{ $instituteDocuments->institute_email }}" readonly>



                                                            </div>



                                                        </div>



                                                        <div class="row">



                                                            <div class="col-md-6 mb-3">



                                                                <label class="form-label fze main-font text-capitalize">phone</label>



                                                                <input type="text" class="form-control shadow-none fze main-font" name="institute_phone" value="{{ $instituteDocuments->institute_phone ?? '' }}" maxlength="20" placeholder="Enter phone number">



                                                            </div>



                                                            <div class="col-md-6 mb-3">



                                                                <label class="form-label fze main-font text-capitalize">institute code (read-only)</label>



                                                                <input type="text" class="form-control shadow-none fze main-font bg-light" value="{{ $legacyAffiliation && $legacyAffiliation['latest_center_code'] ? $legacyAffiliation['latest_center_code'] : $instituteDocuments->institute_code }}" readonly>



                                                            </div>



                                                        </div>



                                                        <div class="mb-3">



                                                            <label class="form-label fze main-font text-capitalize">address</label>



                                                            <textarea class="form-control shadow-none fze main-font" name="institute_address" rows="3" maxlength="500" placeholder="Enter address">{{ $instituteDocuments->institute_address ?? '' }}</textarea>



                                                        </div>



                                                        <button type="submit" class="btn web-btn-2 fze shadow-none text-capitalize w-100">save changes</button>



                                                    </form>



                                                </div>



                                            </div>



                                            <div class="card border-0 shadow mt-4">



                                                <div class="card-body">



                                                    <h5 class="fze main-font fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-patch-check me-2"></i>affiliation details</h5>



                                                    <div class="row">



                                                        <div class="col-md-4 mb-3">



                                                            <label class="form-label fze main-font text-capitalize">affiliation type</label>



                                                            <p class="fze main-font mb-0">



                                                                @if(($instituteAffiliations['affiliation_type'] ?? collect())->count())



                                                                    {{ ($instituteAffiliations['affiliation_type'] ?? collect())->implode(', ') }}



                                                                @else



                                                                    <span class="text-muted fze">Not set</span>



                                                                @endif



                                                            </p>



                                                        </div>



                                                        <div class="col-md-4 mb-3">



                                                            <label class="form-label fze main-font text-capitalize">scope of affiliation</label>



                                                            <p class="fze main-font mb-0">



                                                                @if(($instituteAffiliations['scope_of_affiliation'] ?? collect())->count())



                                                                    {{ ($instituteAffiliations['scope_of_affiliation'] ?? collect())->implode(', ') }}



                                                                @else



                                                                    <span class="text-muted fze">Not set</span>



                                                                @endif



                                                            </p>



                                                        </div>



                                                        <div class="col-md-4 mb-3">



                                                            <label class="form-label fze main-font text-capitalize">level of courses</label>



                                                            <p class="fze main-font mb-0">



                                                                @if(($instituteAffiliations['level_of_courses'] ?? collect())->count())



                                                                    {{ ($instituteAffiliations['level_of_courses'] ?? collect())->implode(', ') }}



                                                                @else



                                                                    <span class="text-muted fze">Not set</span>



                                                                @endif



                                                            </p>



                                                        </div>



                                                    </div>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                </div>







                                <div class="tab-pane fade" id="profile-password" role="tabpanel" aria-labelledby="profile-password-tab">



                                    <div class="row justify-content-center">



                                        <div class="col-md-6">



                                            <div class="card border-0 shadow">



                                                <div class="card-body">



                                                    <h5 class="fze main-font fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">change password</h5>



                                                    <form id="institute-password-form">



                                                        @csrf



                                                        <div class="password-form-result mb-3"></div>



                                                        <div class="mb-3">



                                                            <label class="form-label fze main-font text-capitalize">current password</label>



                                                            <input type="password" class="form-control shadow-none fze main-font" name="current_password" required placeholder="Enter current password">



                                                        </div>



                                                        <div class="mb-3">



                                                            <label class="form-label fze main-font text-capitalize">new password</label>



                                                            <input type="password" class="form-control shadow-none fze main-font" name="new_password" required placeholder="Min 8 chars — uppercase, lowercase & digit required">



                                                        </div>



                                                        <div class="mb-3">



                                                            <label class="form-label fze main-font text-capitalize">confirm new password</label>



                                                            <input type="password" class="form-control shadow-none fze main-font" name="new_password_confirmation" required placeholder="Re-enter new password">



                                                        </div>



                                                        <button type="submit" class="btn web-btn-2 fze shadow-none text-capitalize w-100">change password</button>



                                                    </form>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                </div>







                                <div class="tab-pane fade" id="profile-logo" role="tabpanel" aria-labelledby="profile-logo-tab">



                                    <div class="row justify-content-center">



                                        <div class="col-md-6">



                                            <div class="card border-0 shadow">



                                                <div class="card-body text-center">



                                                    <h5 class="fze main-font fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">update logo</h5>



                                                    <div class="mb-4">



                                                        @if($instituteDocuments->institute_logo)



                                                            <img src="{{ asset('storage/' . $instituteDocuments->institute_logo) }}" alt="logo" id="logo-upload-preview" class="rounded-circle mb-3" style="height: 15vh; width: 15vh; object-fit: cover;">



                                                        @else



                                                            <img loading="lazy" decoding="async" src="https://img.freepik.com/free-vector/blue-circle-with-white-user_78370-4707.jpg?ga=GA1.1.1981373594.1716794213&semt=ais_hybrid&w=740" alt="logo" id="logo-upload-preview" class="rounded-circle mb-3" style="height: 15vh; width: 15vh;">



                                                        @endif



                                                        <p class="fze text-muted">Current Logo</p>



                                                    </div>



                                                    <form id="institute-logo-form" enctype="multipart/form-data">



                                                        @csrf



                                                        <div class="logo-form-result mb-3"></div>



                                                        <div class="mb-3">



                                                            <label class="form-label fze main-font text-capitalize">select new logo (jpg/png — max 1mb)</label>



                                                            <input type="file" class="form-control shadow-none fze main-font" name="logo" id="logo-file-input" accept=".jpg,.jpeg,.png" required onchange="previewLogo(this);">



                                                        </div>



                                                        <button type="submit" class="btn web-btn-2 fze shadow-none text-capitalize w-100">upload logo</button>



                                                    </form>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                            </div>



                        </div>



                    </div>



                </div>
            <!-- Footer Nav -->
            <nav class="navbar navbar-expand-lg bg-white shadow" style="flex-shrink:0; margin-top:auto;">
                <div class="container-fluid">
                    <span class="navbar-text w-100 text-center fze main-font">
                        Developed &amp; Designed by 
                        <a href="https://digityxindiaa.in/" target="_blank" class="fw-bold text-decoration-none" style="color:{{ brand('primary', '#7a0202') }};">DIGITYX</a>
                    </span>
                </div>
            </nav>

            </div>


        </div>


    </main>



        <x-institute-student-view-modal />
        <x-institute-student-edit-modal :allDepartments="$allDepartments" :allSessions="$allSessions" />
        <x-institute-old-student-view-modal />
        <x-institute-old-student-edit-modal :oldDepartments="$oldDepartments" :oldSessions="$oldSessions" />
        <x-institute-226-student-view-modal />
        <x-institute-226-student-edit-modal :old-departments-226="$oldDepartments226" :old-sessions-226="$oldSessions226" />



    @include('institute.institute-popups')







    {{-- QR Code Enlarge Modal --}}

    <div class="modal fade" id="instituteUpiQrModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header" style="background-color:#ffcbc8;">

                    <h5 class="modal-title main-font fw-bold fze"><i class="bi bi-qr-code me-2"></i>Scan QR Code to Pay (UPI)</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>

                <div class="modal-body text-center p-4">

                    <img src="{{ asset('storage/' . $bankDetails->qr_image) }}" alt="QR Code" style="max-width:100%; max-height:900px; border:2px solid #ddd; padding:15px; border-radius:12px;">

                    <p class="fze main-font text-muted mt-3 mb-0"><i class="bi bi-phone me-1"></i>Scan with any UPI app to pay</p>

                </div>

            </div>

        </div>

    </div>



    <div class="modal fade" id="requestTopupModal" tabindex="-1">



        <div class="modal-dialog modal-dialog-centered">



            <div class="modal-content">



                <div class="modal-header">



                    <h5 class="modal-title main-font fze text-capitalize">request top-up</h5>



                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>



                </div>



                <div class="modal-body">



                    <form id="request-topup-form" enctype="multipart/form-data">



                        @csrf



                        <div class="request-topup-result mb-2"></div>



                        <div class="mb-2">



                            <label for="requested-amount" class="form-label main-font fze text-capitalize">amount</label>



                            <input type="number" class="form-control main-font fze shadow-none" id="requested-amount" name="requested_amount" min="1" max="9999999" step="0.01" required>



                        </div>



                        <div class="mb-2">



                            <label for="payment-reference" class="form-label main-font fze text-capitalize">payment reference / UTR number</label>



                            <input type="text" class="form-control main-font fze shadow-none" id="payment-reference" name="payment_reference" maxlength="100" required>



                        </div>



                        <div class="mb-2">



                            <label for="payment-mode" class="form-label main-font fze text-capitalize">payment mode</label>



                            <select class="form-select main-font fze shadow-none" id="payment-mode" name="payment_mode" required>



                                <option value="" class="main-font fze">Choose Payment Mode</option>



                                <option value="NEFT" class="main-font fze">NEFT</option>



                                <option value="RTGS" class="main-font fze">RTGS</option>



                                <option value="IMPS" class="main-font fze">IMPS</option>



                                <option value="UPI" class="main-font fze">UPI</option>



                                <option value="Cheque" class="main-font fze">Cheque</option>



                                <option value="Cash Deposit" class="main-font fze">Cash Deposit</option>



                                <option value="Online Transfer" class="main-font fze">Online Transfer</option>



                                <option value="Other" class="main-font fze">Other</option>



                            </select>



                        </div>



                        <div class="mb-2">



                            <label for="payment-date" class="form-label main-font fze text-capitalize">payment date</label>



                            <input type="date" class="form-control main-font fze shadow-none" id="payment-date" name="payment_date" required>



                        </div>



                        <div class="mb-3">



                            <label for="payment-screenshot" class="form-label main-font fze text-capitalize">payment screenshot <span class="text-danger">*</span></label>



                            <input type="file" class="form-control main-font fze shadow-none" id="payment-screenshot" name="payment_screenshot" accept=".jpg,.jpeg,.png,.pdf" required>



                            <small class="fze main-font text-muted">jpg, jpeg, png, pdf — max 200KB</small>



                        </div>



                        <button type="submit" class="btn web-btn-2 w-100 fze">Submit Request</button>



                    </form>



                </div>



            </div>



        </div>



    </div>







    @section('extracss')



    <style>

        /* ── Phones: the sidebar collapses into a menu button above the content ── */
        .inst-menu-toggle { display: none; }
        @media screen and (max-width: 767.98px) {
            .inst-sidebar {
                position: relative !important;
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                padding-top: 12px !important;
                background: #fff;
            }
            .inst-sidebar > .d-flex.flex-column.align-items-center { margin-bottom: 8px !important; padding-left: 56px !important; padding-right: 56px !important; }
            .inst-sidebar > .d-flex.flex-column.align-items-center > img { height: 48px !important; width: 48px !important; }
            .inst-sidebar > .d-flex.flex-column.align-items-center :is(h6, small) { font-size: 13px !important; }
            .inst-menu-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                position: absolute;
                top: 12px;
                right: 12px;
                z-index: 2;
                width: 44px;
                height: 44px;
                font-size: 26px;
                color: {{ brand('primary', '#7a0202') }};
                border: 1px solid {{ brand('primary', '#7a0202') }}40;
                border-radius: 10px;
            }
            .inst-sidebar:not(.menu-open) #v-pills-tab,
            .inst-sidebar:not(.menu-open) .inst-sidebar-logout { display: none !important; }
            .inst-sidebar .inst-sidebar-logout { padding-top: 12px !important; }
            .inst-sidebar ~ .col-md-10 { height: auto !important; overflow: visible !important; }
        }


        .nav .active {
            background-color: #FFCBC8 !important;
            color: {{ brand('primary', '#7a0202') }} !important;
        }

        /* ── Document mode pickers (Normal/Express) + doc checkboxes ──
           Bootstrap's default float layout inside the duplicate-option cards:
           the input floats left with a small left offset, label text wraps
           beside it with breathing room. */
        #inst-old-d-docs-list .form-check .form-check-input,
        #inst-226-d-docs-list .form-check .form-check-input,
        #inst-new-d-docs-list .form-check .form-check-input,
        #inst-old-d-docs-list .inst-d-mode-group .form-check-input,
        #inst-226-d-docs-list .inst-d-mode-group .form-check-input,
        #inst-new-d-docs-list .inst-d-mode-group .form-check-input,
        .inst-mode-picker .form-check-input {
            float: left;
            margin-left: 0.5em;
            margin-right: 0.5em;
        }
        #inst-old-d-docs-list .form-check,
        #inst-226-d-docs-list .form-check,
        #inst-new-d-docs-list .form-check {
            padding-left: 0;
        }

        /* Sidebar pills — theme colors, no Bootstrap blue */
        #v-pills-tab.nav-pills .nav-link {
            color: {{ brand('primary', '#7a0202') }};
            background-color: transparent !important;
            border-radius: 6px;
            text-align: center;
            transition: all 0.3s ease;
        }
        #v-pills-tab.nav-pills .nav-link:hover {
            background-color: #FFF9F9 !important;
            color: {{ brand('primary', '#7a0202') }} !important;
        }
        #v-pills-tab.nav-pills .nav-link.active {
            background-color: #ffcbc8 !important;
            color: {{ brand('primary', '#7a0202') }} !important;
        }

        .sidebar-group-header {
            color: {{ brand('primary', '#7a0202') }} !important;
            letter-spacing: 0.04em;
            font-size: 0.78rem;
            border-bottom: 1px solid #f0c9c7 !important;
            padding-bottom: 6px !important;
            margin-bottom: 4px !important;
            border-radius: 0 !important;
            transition: color 0.2s ease;
        }
        .sidebar-group-header:hover {
            color: #a51212 !important;
        }
        .sidebar-group-header .group-chevron {
            transition: transform 0.25s ease;
            font-size: 0.7rem;
        }
        .sidebar-group-header[aria-expanded="false"] .group-chevron {
            transform: rotate(-90deg);
        }
        .sidebar-group .collapse.show {
            transition: all 0.2s ease;
        }
        /* Gap between each submenu item inside a group */
        .sidebar-group .collapse .nav-link {
            margin-bottom: 4px;
        }
        .sidebar-group .collapse .nav-link:last-child {
            margin-bottom: 0;
        }
        /* More air between the groups */
        .sidebar-group {
            margin-top: 1.25rem !important;
        }







        .online-application-view-data .list-group .list-group-item {



            cursor: pointer;



        }







        /* When institute is expired, hide non-allowed sidebar tabs */



        .nav-pills[data-expired="true"] .nav-link:not(#v-pills-dashboard-tab):not(#v-pills-wallet-tab):not(#v-pills-renewal-tab) {



            display: none !important;



        }



        .nav-pills[data-expired="true"] .sidebar-group {



            display: none !important;



        }



    </style>



    @endsection



    @section('extrajs')



    @include('institute.institute-js')
    <x-panel-embed-js />







    @if($isExpired)



    <script>



        // Auto-click the renewal tab when account is expired



        document.addEventListener('DOMContentLoaded', function() {



            setTimeout(function() {



                var tab = document.getElementById('v-pills-renewal-tab');



                if (tab) tab.click();



            }, 600);



        });



    </script>



    @endif







    @if(session('expired_warning'))



    <script>



        document.addEventListener('DOMContentLoaded', function() {



            setTimeout(function() {



                if (window.showInstituteRenewalToast) {



                    window.showInstituteRenewalToast("{{ session('expired_warning') }}", 'warning');



                }



            }, 1000);



        });



    </script>



    @endif



    @endsection



    @section('extrajscdns')



    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>



    @endsection



    @section('extracsscdns')



    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">



    @endsection

<x-panel-search />
<x-panel-app />
<style>.pp-topbtn { border:1px solid {{ brand('primary', '#7A0202') }}; color:{{ brand('primary', '#7A0202') }}; background:#fff; font-weight:600; } .pp-topbtn:hover { background:{{ brand('primary', '#7A0202') }}; color:{{ brand('accent', '#FBD13A') }}; }</style>
</x-DefaultLayout>



