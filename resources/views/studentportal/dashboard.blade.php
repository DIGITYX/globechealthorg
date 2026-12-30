<x-DefaultLayout subheading="Student Portal">

    <style>
        @media (max-width: 767.98px) {
            .sp-side { position: static !important; height: auto !important; min-height: 0 !important; overflow: visible !important; }
            .sp-side .mt-auto { padding-top: 1rem !important; }
            .sp-main { height: auto !important; overflow: visible !important; }
        }
    </style>
    <main class="w-100">
        <div class="row w-100 m-0 p-0" style="min-height:100vh;">

            {{-- ═══════ SIDEBAR ═══════ --}}
            <div class="col-md-2 shadow pt-4 d-flex flex-column sp-side" style="min-height:100vh; position:sticky; top:0; height:100vh; overflow-y:auto;">
                <div class="d-flex flex-column align-items-center mb-3 px-2">
                    @php
                        $profileImg = $profile->profile_image ?? '';
                        if ($profileImg) {
                            $imgPath = str_starts_with($profileImg, 'http')
                                ? $profileImg
                                : (str_starts_with($profileImg, 'studentdetails/')
                                    ? asset('storage/' . $profileImg)
                                    : asset('storage/old_student/' . $profileImg));
                        } else {
                            $imgPath = '';
                        }
                    @endphp
                    @if($imgPath)
                        <img src="{{ $imgPath }}" alt="photo" class="rounded-circle mb-2" style="height:9vh; width:9vh; object-fit:cover;">
                    @else
                        <img src="{{ asset('assets/images/placeholder.jpg') }}" alt="photo" class="rounded-circle mb-2" style="height:9vh; width:9vh; object-fit:cover;">
                    @endif
                    <h6 class="fze main-font text-capitalize mb-0 fw-semibold text-center">{{ $profile->full_name }}</h6>
                    <small class="fze main-font text-muted text-center d-block">{{ $profile->enrollment_no }}</small>
                </div>

                <div class="nav flex-column nav-pills px-4" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link font-500 active text-capitalize main-font fze" id="v-pills-dashboard-tab" data-bs-toggle="pill" data-bs-target="#v-pills-dashboard" type="button" role="tab" aria-controls="v-pills-dashboard" aria-selected="true"><i class="bi bi-speedometer2 me-1"></i>dashboard</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile-view" type="button" role="tab" aria-controls="v-pills-profile-view" aria-selected="false"><i class="bi bi-person-circle me-1"></i>my profile</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-course-tab" data-bs-toggle="pill" data-bs-target="#v-pills-course-view" type="button" role="tab" aria-controls="v-pills-course-view" aria-selected="false"><i class="bi bi-book me-1"></i>course</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-syllabus-tab" data-bs-toggle="pill" data-bs-target="#v-pills-syllabus-view" type="button" role="tab" aria-controls="v-pills-syllabus-view" aria-selected="false"><i class="bi bi-journal-text me-1"></i>syllabus</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-results-tab" data-bs-toggle="pill" data-bs-target="#v-pills-results-view" type="button" role="tab" aria-controls="v-pills-results-view" aria-selected="false"><i class="bi bi-clipboard-data me-1"></i>results</button>
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-idcard-tab" data-bs-toggle="pill" data-bs-target="#v-pills-idcard-view" type="button" role="tab" aria-controls="v-pills-idcard-view" aria-selected="false"><i class="bi bi-person-badge me-1"></i>id card</button>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('learn') }}" data-embed><i class="bi bi-collection-play me-1"></i>my learning</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('my-fees') }}" data-embed><i class="bi bi-wallet2 me-1"></i>my fees</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('online-exam') }}" data-embed><i class="bi bi-laptop me-1"></i>online exam</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('online-class') }}" data-embed><i class="bi bi-camera-video me-1"></i>online class</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('my-attendance') }}" data-embed><i class="bi bi-calendar-check me-1"></i>my attendance</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('my-progress') }}" data-embed><i class="bi bi-graph-up-arrow me-1"></i>my progress</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('doubts') }}" data-embed><i class="bi bi-question-circle me-1"></i>ask a doubt</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('refer') }}" data-embed><i class="bi bi-gift me-1"></i>refer a friend</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('student-review') }}" data-embed><i class="bi bi-chat-quote me-1"></i>write a review</a>
                    <a class="nav-link font-500 text-capitalize main-font fze" href="{{ route('support') }}" data-embed><i class="bi bi-life-preserver me-1"></i>help &amp; support</a>
                    <button class="nav-link d-none" id="v-pills-embed-tab" data-bs-toggle="pill" data-bs-target="#v-pills-embed-view" type="button" role="tab" aria-controls="v-pills-embed-view" aria-selected="false"></button>
                    @if($profile->student_type === 'online' || $offlinePayment)
                    <button class="nav-link font-500 text-capitalize main-font fze" id="v-pills-fee-tab" data-bs-toggle="pill" data-bs-target="#v-pills-fee-view" type="button" role="tab" aria-controls="v-pills-fee-view" aria-selected="false"><i class="bi bi-wallet2 me-1"></i>fee / due</button>
                    @endif
                </div>

                <div class="mt-auto px-4 pb-4 pt-5">
                    <form method="POST" action="{{ route('student-logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 fze text-capitalize shadow-none"><i class="bi bi-box-arrow-right me-2"></i>logout</button>
                    </form>
                    <div class="text-center mt-3 small"><x-digityx-credit variant="light" /></div>
                </div>
            </div>

            {{-- ═══════ MAIN CONTENT ═══════ --}}
            <div class="col-md-10 p-0 sp-main" style="display:flex; flex-direction:column; height:100vh; overflow:hidden;">

                {{-- Top Navbar --}}
                <nav class="navbar navbar-expand-lg bg-white shadow sticky-top" style="flex-shrink:0;">
                    <div class="container-fluid">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center flex-row gap-2">
                            <li class="nav-item"><x-notification-bell /></li>
                            <li class="nav-item">
                                <div class="btn-group">
                                    <button class="btn border-0 shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        @if($imgPath)
                                            <img src="{{ $imgPath }}" alt="photo" style="height:5vh; width:5vh; object-fit:cover;" class="rounded-circle shadow-sm">
                                        @else
                                            <img src="{{ asset('assets/images/placeholder.jpg') }}" alt="photo" style="height:5vh; width:5vh;" class="rounded-circle shadow-sm">
                                        @endif
                                    </button>
                                    <ul class="dropdown-menu border-0 shadow-sm no-radius dropdown-menu-lg-end mt-2">
                                        <li><a class="dropdown-item text-capitalize main-font" href="#" onclick="event.preventDefault(); document.getElementById('v-pills-profile-tab').click();"><i class="bi bi-person me-2"></i>profile</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('student-logout') }}">
                                                @csrf
                                                <button class="dropdown-item text-capitalize main-font text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>logout</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>

                {{-- Tab Content --}}
                @php $isOld = in_array($profile->student_type, ['old_institute', 'old_admin']); @endphp
                <div class="tab-content p-3" style="flex:1; overflow-y:auto;">

                    {{-- ═══════ DASHBOARD TAB ═══════ --}}
                    <div class="tab-pane fade show active" id="v-pills-dashboard" role="tabpanel" aria-labelledby="v-pills-dashboard-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <h4 class="main-font fze-4 fw-bold mb-3">Welcome, {{ $profile->full_name }}</h4>

                            <div class="oe-host mb-4" data-oe-src="{{ route('student-portal-overview') }}" aria-live="polite">
                                <div class="spo-loading text-muted small"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Loading your summary…</div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="card border-0 shadow">
                                        <div class="card-body text-center py-4">
                                            <i class="bi bi-calendar-check"></i>
                                            <h6 class="fze main-font text-capitalize text-muted mt-2">completed semesters</h6>
                                            <h2 class="fw-bold main-font mb-0" style="color:{{ brand('primary', '#7a0202') }};">{{ $semesters->count() }}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-0 shadow">
                                        <div class="card-body text-center py-4">
                                            <i class="bi bi-check-circle"></i>
                                            <h6 class="fze main-font text-capitalize text-muted mt-2">approved results</h6>
                                            <h2 class="fw-bold mb-0" style="color:#198754;">{{ $semesters->where('marksheet_status', 'approved')->count() }}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-0 shadow">
                                        <div class="card-body text-center py-4">
                                            <i class="bi bi-hourglass-split"></i>
                                            <h6 class="fze main-font text-capitalize text-muted mt-2">pending results</h6>
                                            <h2 class="fw-bold mb-0" style="color:#F59B29;">{{ $semesters->where('marksheet_status', 'submitted')->count() }}</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Profile + Application Status --}}
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <div class="card border-0 shadow">
                                        <div class="card-body text-center py-4">
                                            @if($imgPath)
                                                <img src="{{ $imgPath }}" alt="Photo" class="rounded-circle mb-3" style="width:80px; height:80px; object-fit:cover; border:3px solid {{ brand('primary', '#7a0202') }};">
                                            @else
                                                <img src="{{ asset('assets/images/placeholder.jpg') }}" alt="Photo" class="rounded-circle mb-3" style="width:80px; height:80px;">
                                            @endif
                                            <h5 class="main-font fw-bold mb-1">{{ $profile->full_name }}</h5>
                                            <p class="text-muted mb-2">{{ $profile->enrollment_no }}</p>
                                            <span class="badge bg-success">{{ ucfirst($profile->status) }}</span>
                                            <div class="mt-3 text-start px-3">
                                                <div class="mb-2">
                                                    <span class="main-font font-500">Course</span><br>
                                                    <span>{{ $profile->course }}</span>
                                                </div>
                                                <div class="mb-2">
                                                    <span class="main-font font-500">Session</span><br>
                                                    <span>{{ $profile->session }}</span>
                                                </div>
                                                <div>
                                                    <span class="main-font font-500">Center</span><br>
                                                    <span>{{ $profile->institute ?: 'Online Admission' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8 mb-4">
                                    <div class="card border-0 shadow">
                                        <div class="card-body">
                                            <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};">Application Status</h5>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <span class="main-font font-500">Enrollment No</span><br>
                                                    <span class="fw-bold">{{ $profile->enrollment_no }}</span>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <span class="main-font font-500">Admission Status</span><br>
                                                    @if($profile->status === 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                    @elseif($profile->status === 'rejected')
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @else
                                                        <span class="badge bg-warning">Pending</span>
                                                    @endif
                                                </div>
                                                @if($profile->institute)
                                                <div class="col-md-6 mb-3">
                                                    <span class="main-font font-500">Center / Institute</span><br>
                                                    <span>{{ $profile->institute }}</span>
                                                </div>
                                                @endif
                                            </div>

                                            {{-- Recent Results --}}
                                            <h6 class="main-font fw-bold fze mt-3 mb-2" style="color:{{ brand('primary', '#7a0202') }};">Recent Results</h6>
                                            @if($semesters->isNotEmpty())
                                            <div class="table-responsive">
                                                <table class="table table-bordered fze mb-0">
                                                    <thead>
                                                        <tr style="background:{{ brand('primary', '#7a0202') }}; color:#fff;">
                                                            <th>Semester/Year</th>
                                                            <th class="text-center">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($semesters->take(5) as $sem)
                                                        <tr>
                                                            <td>{{ $sem->syllabus_year }}</td>
                                                            <td class="text-center">
                                                                @if($sem->marksheet_status === 'approved')
                                                                    <span class="badge bg-success">Approved</span>
                                                                @elseif($sem->marksheet_status === 'submitted')
                                                                    <span class="badge bg-warning">Submitted</span>
                                                                @else
                                                                    <span class="badge bg-secondary">{{ ucfirst($sem->marksheet_status) }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            @else
                                            <p class="text-center text-muted mb-0">No results available yet.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══════ PROFILE TAB ═══════ --}}
                    <div class="tab-pane fade" id="v-pills-profile-view" role="tabpanel" aria-labelledby="v-pills-profile-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            {{-- Student Info + Personal Details --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <div class="card border-0 shadow-sm h-100" style="background-color:white; border-radius:10px; border-left:4px solid {{ brand('primary', '#7a0202') }} !important;">
                                        <div class="card-body py-3 text-center">
                                            <div class="mb-2">
                                                @if($imgPath)
                                                    <img src="{{ $imgPath }}" alt="Profile" class="rounded-circle shadow-sm" style="width:80px; height:80px; object-fit:cover; border:3px solid #ffcbc8;">
                                                @endif
                                            </div>
                                            <h6 class="main-font fw-bold fze mb-1 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">{{ $profile->full_name }}</h6>
                                            <small class="text-muted fze main-font d-block">{{ $profile->enrollment_no }}</small>
                                            @php
                                                $statusColor = ($profile->status ?? 'pending') === 'approved' ? '#28a745' : (($profile->status ?? '') === 'rejected' ? '#dc3545' : '#ffc107');
                                                $statusText = ucfirst($profile->status ?? 'pending');
                                            @endphp
                                            <span class="badge fze px-3 py-1 mt-2" style="background-color:{{ $statusColor }}; color:#333;">{{ $statusText }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="card border-0 shadow-sm h-100" style="background-color:white; border-radius:8px; border-left:3px solid {{ brand('primary', '#7a0202') }} !important;">
                                                <div class="card-body py-2 px-3">
                                                    <small class="text-muted fze main-font d-block text-capitalize"><i class="bi bi-person me-1" style="color:{{ brand('primary', '#7a0202') }};"></i>father's name</small>
                                                    <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $profile->father_name ?: '—' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border-0 shadow-sm h-100" style="background-color:white; border-radius:8px; border-left:3px solid #F59B29 !important;">
                                                <div class="card-body py-2 px-3">
                                                    <small class="text-muted fze main-font d-block text-capitalize"><i class="bi bi-person me-1" style="color:#F59B29;"></i>mother's name</small>
                                                    <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $student->old_mothername ?? $student->applicant_mother_name ?? '—' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border-0 shadow-sm h-100" style="background-color:white; border-radius:8px; border-left:3px solid {{ brand('primary', '#7a0202') }} !important;">
                                                <div class="card-body py-2 px-3">
                                                    <small class="text-muted fze main-font d-block text-capitalize"><i class="bi bi-calendar me-1" style="color:{{ brand('primary', '#7a0202') }};"></i>date of birth</small>
                                                    <p class="fze main-font fw-semibold mb-0">{{ $profile->dob ? date('d-m-Y', strtotime($profile->dob)) : '—' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border-0 shadow-sm h-100" style="background-color:white; border-radius:8px; border-left:3px solid #F59B29 !important;">
                                                <div class="card-body py-2 px-3">
                                                    <small class="text-muted fze main-font d-block text-capitalize"><i class="bi bi-telephone me-1" style="color:#F59B29;"></i>mobile / email</small>
                                                    <p class="fze main-font fw-semibold mb-0">{{ $profile->mobile ?: '—' }}</p>
                                                    <small class="text-muted fze main-font d-block text-truncate">{{ $profile->email ?: '—' }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Course & Application Details --}}
                            <div class="card border-0 shadow-sm mb-3" style="background-color:white; border-radius:10px; border-left:4px solid {{ brand('primary', '#7a0202') }} !important;">
                                <div class="card-body py-3">
                                    <h6 class="fze main-font fw-bold mb-2 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-book me-1"></i>course &amp; application details</h6>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <small class="text-muted fze main-font d-block">Application No</small>
                                            <p class="fze main-font fw-semibold mb-0">{{ $student->application_no ?? '—' }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted fze main-font d-block text-capitalize">Department</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $student->old_course_department ?? $student->applicant_course_department ?? '—' }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted fze main-font d-block text-capitalize">Course</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $profile->course }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted fze main-font d-block text-capitalize">Session</small>
                                            <p class="fze main-font fw-semibold mb-0">{{ $profile->session }}</p>
                                        </div>
                                    </div>
                                    <div class="row g-2 mt-2">
                                        <div class="col-md-3">
                                            <small class="text-muted fze main-font d-block text-capitalize">Batch Month</small>
                                            <p class="fze main-font fw-semibold mb-0">{{ $student->old_months ?? $student->applicant_months ?? '—' }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted fze main-font d-block text-capitalize">Nationality</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $student->old_nationality ?? $student->applicant_nationality ?? '—' }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted fze main-font d-block text-capitalize">Aadhaar No</small>
                                            <p class="fze main-font fw-semibold mb-0">{{ $student->old_aadhaar_no ?? $student->applicant_aadhaar_no ?? '—' }}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted fze main-font d-block text-capitalize">Center</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $profile->institute ?: 'Online Admission' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Address Details --}}
                            <div class="card border-0 shadow-sm mb-3" style="background-color:white; border-radius:10px; border-left:4px solid #F59B29 !important;">
                                <div class="card-body py-3">
                                    <h6 class="fze main-font fw-bold mb-2 text-capitalize" style="color:#F59B29;"><i class="bi bi-geo-alt me-1"></i>address details</h6>
                                    <p class="fze main-font mb-0">{{ $profile->address ?: '—' }}</p>
                                </div>
                            </div>

                            {{-- Personal Details Row --}}
                            <div class="row g-2 mb-3">
                                <div class="col-md-3">
                                    <div class="card border-0 shadow-sm" style="background-color:white; border-radius:8px;">
                                        <div class="card-body py-2 px-3 text-center">
                                            <small class="text-muted fze main-font d-block text-capitalize">gender</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $student->old_gender ?? $student->applicant_gender ?? '—' }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-0 shadow-sm" style="background-color:white; border-radius:8px;">
                                        <div class="card-body py-2 px-3 text-center">
                                            <small class="text-muted fze main-font d-block text-capitalize">caste</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $student->old_caste ?? $student->applicant_caste ?? '—' }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-0 shadow-sm" style="background-color:white; border-radius:8px;">
                                        <div class="card-body py-2 px-3 text-center">
                                            <small class="text-muted fze main-font d-block text-capitalize">religion</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $student->old_religion ?? $student->applicant_religion ?? '—' }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-0 shadow-sm" style="background-color:white; border-radius:8px;">
                                        <div class="card-body py-2 px-3 text-center">
                                            <small class="text-muted fze main-font d-block text-capitalize">blood group</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize">{{ $student->old_blood_grp ?? $student->applicant_blood_grp ?? '—' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Academic Details Section --}}
                            @php
                                $hasClass10 = !empty($student->old_class_tenschoolorinstitution) || !empty($student->applicant_class_tenschool);
                                $hasClass12 = !empty($student->old_class_twschoolinstitution) || !empty($student->applicant_class_twschool);
                                $hasClassProf = !empty($student->old_class_professionalinstitution) || !empty($student->applicant_class_professionalschool);
                            @endphp
                            @if($hasClass10 || $hasClass12 || $hasClassProf)
                            <div class="card border-0 shadow-sm mb-3" style="background-color:white; border-radius:10px; border-left:4px solid #0d6efd !important;">
                                <div class="card-body py-3">
                                    <h6 class="fze main-font fw-bold mb-2 text-capitalize" style="color:#0d6efd;"><i class="bi bi-mortarboard me-1"></i>academic details</h6>

                                    @if($hasClass10)
                                    <table class="table table-bordered table-sm align-middle mb-3 fze">
                                        <thead class="table-light"><tr>
                                            <th class="text-center text-capitalize main-font">class 10th school/institution</th>
                                            <th class="text-center text-capitalize main-font">board/council</th>
                                            <th class="text-center text-capitalize main-font">full marks</th>
                                            <th class="text-center text-capitalize main-font">marks obtained</th>
                                        </tr></thead>
                                        <tbody><tr>
                                            <td class="text-center text-capitalize">{{ $student->old_class_tenschoolorinstitution ?? $student->applicant_class_tenschool ?? '—' }}</td>
                                            <td class="text-center text-capitalize">{{ $student->old_class_tenboardorcouncil ?? $student->applicant_class_tenboard ?? '—' }}</td>
                                            <td class="text-center">{{ $student->old_class_tenfullmarks ?? $student->applicant_class_tenfullmarks ?? '—' }}</td>
                                            <td class="text-center">{{ $student->old_class_tenmarksobtained ?? $student->applicant_class_tenmarksobtained ?? '—' }}</td>
                                        </tr></tbody>
                                    </table>
                                    @endif

                                    @if($hasClass12)
                                    <table class="table table-bordered table-sm align-middle mb-3 fze">
                                        <thead class="table-light"><tr>
                                            <th class="text-center text-capitalize main-font">class 12th school/institution</th>
                                            <th class="text-center text-capitalize main-font">board/council</th>
                                            <th class="text-center text-capitalize main-font">full marks</th>
                                            <th class="text-center text-capitalize main-font">marks obtained</th>
                                        </tr></thead>
                                        <tbody><tr>
                                            <td class="text-center text-capitalize">{{ $student->old_class_twschoolinstitution ?? $student->applicant_class_twschool ?? '—' }}</td>
                                            <td class="text-center text-capitalize">{{ $student->old_class_twboardorcouncil ?? $student->applicant_class_twboard ?? '—' }}</td>
                                            <td class="text-center">{{ $student->old_class_twfullmarks ?? $student->applicant_class_twfullmarks ?? '—' }}</td>
                                            <td class="text-center">{{ $student->old_class_twmarksobtained ?? $student->applicant_class_twmarksobtained ?? '—' }}</td>
                                        </tr></tbody>
                                    </table>
                                    @endif

                                    @if($hasClassProf)
                                    <table class="table table-bordered table-sm align-middle mb-0 fze">
                                        <thead class="table-light"><tr>
                                            <th class="text-center text-capitalize main-font">graduation/professional institution</th>
                                            <th class="text-center text-capitalize main-font">university/board/council</th>
                                            <th class="text-center text-capitalize main-font">full marks</th>
                                            <th class="text-center text-capitalize main-font">marks obtained</th>
                                        </tr></thead>
                                        <tbody><tr>
                                            <td class="text-center text-capitalize">{{ $student->old_class_professionalinstitution ?? $student->applicant_class_professionalschool ?? '—' }}</td>
                                            <td class="text-center text-capitalize">{{ $student->old_class_professionalboard ?? $student->applicant_class_professionalboard ?? '—' }}</td>
                                            <td class="text-center">{{ $student->old_class_professionalfullmarks ?? $student->applicant_class_professionalfullmarks ?? '—' }}</td>
                                            <td class="text-center">{{ $student->old_class_professionalmarksobtained ?? $student->applicant_class_professionalmarksobtained ?? '—' }}</td>
                                        </tr></tbody>
                                    </table>
                                    @endif
                                </div>
                            </div>
                            @endif

                            {{-- Documents Section --}}
                            <div class="card border-0 shadow-sm mb-3" style="background-color:white; border-radius:10px; border-left:4px solid #28a745 !important;">
                                <div class="card-body py-3">
                                    <h6 class="fze main-font fw-bold mb-2 text-capitalize" style="color:#28a745;"><i class="bi bi-file-earmark me-1"></i>documents</h6>
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <small class="text-muted fze main-font d-block text-capitalize mb-1">Profile Photo</small>
                                            @php
                                                $profileImgUrl = $student->old_profile_img ?? $student->applicant_profile ?? '';
                                                if ($profileImgUrl) {
                                                    $profileUrl = str_starts_with($profileImgUrl, 'http')
                                                        ? $profileImgUrl
                                                        : (str_starts_with($profileImgUrl, 'studentdetails/')
                                                            ? asset('storage/' . $profileImgUrl)
                                                            : asset('storage/old_student/' . $profileImgUrl));
                                                } else {
                                                    $profileUrl = '';
                                                }
                                            @endphp
                                            @if($profileUrl)
                                                <a href="{{ $profileUrl }}" target="_blank" class="btn btn-sm fze" style="background-color:{{ brand('primary', '#7a0202') }}; color:white;"><i class="bi bi-eye me-1"></i>View</a>
                                            @else
                                                <span class="fze main-font text-muted small">Not available</span>
                                            @endif
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted fze main-font d-block text-capitalize mb-1">Aadhaar</small>
                                            @php
                                                $aadhaarImg = $student->old_aadhaar_img ?? $student->applicant_aadhaar_img ?? '';
                                                if ($aadhaarImg) {
                                                    $aadhaarUrl = str_starts_with($aadhaarImg, 'http')
                                                        ? $aadhaarImg
                                                        : (str_starts_with($aadhaarImg, 'studentdetails/')
                                                            ? asset('storage/' . $aadhaarImg)
                                                            : asset('storage/old_student/' . $aadhaarImg));
                                                } else {
                                                    $aadhaarUrl = '';
                                                }
                                            @endphp
                                            @if($aadhaarUrl)
                                                <a href="{{ $aadhaarUrl }}" target="_blank" class="btn btn-sm fze" style="background-color:{{ brand('primary', '#7a0202') }}; color:white;"><i class="bi bi-eye me-1"></i>View</a>
                                            @else
                                                <span class="fze main-font text-muted small">Not available</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Edit Profile Form --}}
                            <div class="card border-0 shadow-sm" style="background-color:white; border-radius:10px; border-left:4px solid {{ brand('primary', '#7a0202') }} !important;">
                                <div class="card-body py-3">
                                    <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-pencil-square me-1"></i>edit profile</h6>
                                    <form action="{{ route('student-portal.profile.update') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fze main-font font-500">Full Name</label>
                                                <input type="text" class="form-control shadow-none fze main-font" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fze main-font font-500">Father's Name</label>
                                                <input type="text" class="form-control shadow-none fze main-font" name="father_name" value="{{ old('father_name', $profile->father_name) }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fze main-font font-500">Email</label>
                                                <input type="email" class="form-control shadow-none fze main-font" name="email" value="{{ old('email', $profile->email) }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fze main-font font-500">Mobile</label>
                                                <input type="text" class="form-control shadow-none fze main-font" name="mobile" value="{{ old('mobile', $profile->mobile) }}" maxlength="10" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fze main-font font-500">Date of Birth</label>
                                                <input type="date" class="form-control shadow-none fze main-font" name="dob" value="{{ old('dob', $profile->dob ? date('Y-m-d', strtotime($profile->dob)) : '') }}" required>
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label fze main-font font-500">Address</label>
                                                <textarea class="form-control shadow-none fze main-font" name="address" rows="2">{{ old('address', $profile->address) }}</textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <button type="submit" class="btn web-btn-2 fze"><i class="bi bi-check-circle me-1"></i> Update Profile</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══════ COURSE TAB ═══════ --}}
                    <div class="tab-pane fade" id="v-pills-course-view" role="tabpanel" aria-labelledby="v-pills-course-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-book me-1"></i> My Course</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Course Name</span><br>
                                            <span class="fw-bold">{{ $profile->course }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Duration</span><br>
                                            <span>{{ $duration ?: 'N/A' }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Session</span><br>
                                            <span>{{ $profile->session }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Center / Institute</span><br>
                                            <span>{{ $profile->institute ?: 'Online Admission' }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Admission Status</span><br>
                                            @if($profile->status === 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($profile->status === 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Semester Timeline --}}
                                    <h6 class="main-font fw-bold fze mt-3 mb-2" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-calendar3 me-1"></i> Semester Timeline</h6>
                                    @if($semesters->isNotEmpty())
                                        @foreach($semesters as $sem)
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="me-3">
                                                @if($sem->marksheet_status === 'approved')
                                                    <div style="width:14px;height:14px;border-radius:50%;background:#198754;"></div>
                                                @elseif($sem->marksheet_status === 'submitted')
                                                    <div style="width:14px;height:14px;border-radius:50%;background:#ffc107;"></div>
                                                @else
                                                    <div style="width:14px;height:14px;border-radius:50%;background:#dee2e6;"></div>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="fw-bold">{{ $sem->syllabus_year }}</span><br>
                                                <span class="text-muted">
                                                    {{ ucfirst($sem->marksheet_status ?? 'not started') }}
                                                </span>
                                            </div>
                                        </div>
                                        @endforeach
                                    @else
                                        <p class="text-center text-muted mb-0">No semester data available.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══════ SYLLABUS TAB ═══════ --}}
                    <div class="tab-pane fade" id="v-pills-syllabus-view" role="tabpanel" aria-labelledby="v-pills-syllabus-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-journal-text me-1"></i> Syllabus — {{ $profile->course }}</h5>
                                    @if($subjects->isNotEmpty())
                                        <p class="text-muted small mb-3">Open a subject to read its full syllabus: learning outcomes, unit-wise topics, practicals and reading.</p>
                                        @foreach($subjects as $term => $termSubjects)
                                        <div class="mb-4">
                                            <h6 class="main-font fw-bold fze mb-2 sy-term">{{ $term }} <span class="text-muted fw-normal small">· {{ $termSubjects->count() }} {{ $termSubjects->count() === 1 ? 'subject' : 'subjects' }}</span></h6>
                                            <div class="accordion sy-acc" id="sy-{{ $loop->index }}">
                                                @foreach($termSubjects as $i => $subj)
                                                @php $syId = 'sy-' . $loop->parent->index . '-' . $i; $hasTopic = trim(strip_tags($subj->topic)) !== ''; @endphp
                                                <div class="accordion-item">
                                                    <h3 class="accordion-header">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $syId }}" aria-expanded="false" aria-controls="{{ $syId }}" @unless($hasTopic) disabled @endunless>
                                                            <span class="me-auto"><span class="sy-num">{{ $i + 1 }}</span>{{ $subj->subject }} @if($subj->code)<span class="text-muted small ms-1">({{ $subj->code }})</span>@endif</span>
                                                            @if($subj->theory_hours || $subj->practical_hours)
                                                            <span class="sy-hours small text-muted me-2">@if($subj->theory_hours)Theory {{ $subj->theory_hours }}h @endif @if($subj->practical_hours)· Practical {{ $subj->practical_hours }}h @endif</span>
                                                            @endif
                                                        </button>
                                                    </h3>
                                                    @if($hasTopic)
                                                    <div id="{{ $syId }}" class="accordion-collapse collapse">
                                                        <div class="accordion-body sy-topic">{!! \App\Http\Controllers\StudentPortalController::syllabusHtml($subj->topic) !!}</div>
                                                    </div>
                                                    @endif
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endforeach
                                        <style>
                                            .sy-acc .accordion-button { font-weight: 600; color: {{ brand('primary', '#7a0202') }}; font-size: 15px; gap: 8px; }
                                            .sy-acc .accordion-button:not(.collapsed) { background: #fff4f3; box-shadow: none; }
                                            .sy-acc .accordion-button:disabled { opacity: .75; }
                                            .sy-acc .sy-num { display: inline-grid; place-items: center; width: 24px; height: 24px; border-radius: 50%; background: #f6e3e2; font-size: 12px; margin-right: 8px; }
                                            .sy-topic { font-size: 14px; line-height: 1.6; }
                                            .sy-topic h2, .sy-topic h3 { font-size: 15px; font-weight: 700; color: {{ brand('primary', '#7a0202') }}; margin: 14px 0 6px; }
                                            .sy-topic h2:first-child, .sy-topic h3:first-child { margin-top: 0; }
                                            .sy-topic ul, .sy-topic ol { padding-left: 1.25rem; margin-bottom: .5rem; }
                                            @media (max-width: 575.98px) { .sy-acc .sy-hours { display: none; } }
                                        </style>
                                    @else
                                        <p class="text-center text-muted mb-0">No syllabus available for this course.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══════ RESULTS TAB ═══════ --}}
                    <div class="tab-pane fade" id="v-pills-results-view" role="tabpanel" aria-labelledby="v-pills-results-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-clipboard-data me-1"></i> Results</h5>
                                    @if($semestersWithMarks->isNotEmpty())
                                        @foreach($semestersWithMarks as $sem)
                                        <div class="card border-0 shadow-sm mb-4">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="main-font fw-bold fze mb-0" style="color:{{ brand('primary', '#7a0202') }};">{{ $sem->syllabus_year }}</h6>
                                                    @if($sem->marksheet_status === 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                    @elseif($sem->marksheet_status === 'submitted')
                                                        <span class="badge bg-warning">Submitted</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ ucfirst($sem->marksheet_status) }}</span>
                                                    @endif
                                                </div>
                                                @if($sem->marks && $sem->marks->isNotEmpty())
                                                    @php
                                                        $sortedMarks = $sem->marks;
                                                    @endphp
                                                    @php
                                                        $hasTheory = $sortedMarks->contains(fn($m) => filled($m->theory_marks));
                                                        $hasPractical = $sortedMarks->contains(fn($m) => filled($m->practical_marks));
                                                        $showTheoryMax = !$isOld && $sortedMarks->contains(fn($m) => filled($m->theory_max_marks));
                                                        $showPracMax = !$isOld && $sortedMarks->contains(fn($m) => filled($m->practical_max_marks));
                                                        $showFullMarks = $isOld && ($sortedMarks->contains(fn($m) => filled($m->theory_max_marks)) || $sortedMarks->contains(fn($m) => filled($m->practical_max_marks)));
                                                        $hasResult = $sortedMarks->contains(fn($m) => filled($m->result));
                                                        $hasGrade = $sortedMarks->contains(fn($m) => filled($m->grade));
                                                        $hasGradePoint = $sortedMarks->contains(fn($m) => filled($m->grade_point));
                                                    @endphp
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered fze mb-0">
                                                            <thead>
                                                                <tr style="background:{{ brand('primary', '#7a0202') }}; color:#fff;">
                                                                    <th class="fze text-center">#</th>
                                                                    <th class="fze text-center">Code</th>
                                                                    <th class="fze">Subject</th>
                                                                    @if($showFullMarks)
                                                                    <th class="fze text-center">Full Marks</th>
                                                                    @endif
                                                                    @if($showTheoryMax)
                                                                    <th class="fze text-center">Theory Max</th>
                                                                    @endif
                                                                    @if($showPracMax)
                                                                    <th class="fze text-center">Practical Max</th>
                                                                    @endif
                                                                    @if($hasTheory)
                                                                    <th class="fze text-center">Theory Marks</th>
                                                                    @endif
                                                                    @if($hasPractical)
                                                                    <th class="fze text-center">Practical Marks</th>
                                                                    @endif
                                                                    <th class="fze text-center">Total</th>
                                                                    @if($hasResult)
                                                                    <th class="fze text-center">Result</th>
                                                                    @endif
                                                                    @if($hasGrade)
                                                                    <th class="fze text-center">Grade</th>
                                                                    @endif
                                                                    @if($hasGradePoint)
                                                                    <th class="fze text-center">Grade Point</th>
                                                                    @endif
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $tTheoryMax = 0; $tTheory = 0;
                                                                    $tPracMax = 0; $tPrac = 0;
                                                                @endphp
                                                                @foreach($sortedMarks as $i => $m)
                                                                @php
                                                                    $tTheoryMax += $m->theory_max_marks ?? 0;
                                                                    $tTheory += $m->theory_marks ?? 0;
                                                                    $tPracMax += $m->practical_max_marks ?? 0;
                                                                    $tPrac += $m->practical_marks ?? 0;
                                                                @endphp
                                                                <tr>
                                                                    <td class="fze text-center">{{ $i + 1 }}</td>
                                                                    <td class="fze text-center">{{ $m->subject_code ?? '—' }}</td>
                                                                    <td class="fze text-capitalize">{{ $m->subject_name }}</td>
                                                                    @if($showFullMarks)
                                                                    <td class="fze text-center">{{ ($m->theory_max_marks ?? 0) + ($m->practical_max_marks ?? 0) }}</td>
                                                                    @endif
                                                                    @if($showTheoryMax)
                                                                    <td class="fze text-center">{{ $m->theory_max_marks ?? '—' }}</td>
                                                                    @endif
                                                                    @if($showPracMax)
                                                                    <td class="fze text-center">{{ $m->practical_max_marks ?? '—' }}</td>
                                                                    @endif
                                                                    @if($hasTheory)
                                                                    <td class="fze text-center">{{ $m->theory_marks ?? '—' }}</td>
                                                                    @endif
                                                                    @if($hasPractical)
                                                                    <td class="fze text-center">{{ $m->practical_marks ?? '—' }}</td>
                                                                    @endif
                                                                    <td class="fze text-center">{{ $m->total_marks ?? (($m->theory_marks ?? 0) + ($m->practical_marks ?? 0)) }}</td>
                                                                    @if($hasResult)
                                                                    <td class="fze text-center">{{ $m->result ?? '—' }}</td>
                                                                    @endif
                                                                    @if($hasGrade)
                                                                    <td class="fze text-center text-capitalize">{{ $m->grade ?? '—' }}</td>
                                                                    @endif
                                                                    @if($hasGradePoint)
                                                                    <td class="fze text-center">{{ $m->grade_point ?? '—' }}</td>
                                                                    @endif
                                                                </tr>
                                                                @endforeach
                                                                <tr style="background:#f8f9fa;">
                                                                    <td colspan="3" class="fw-bold main-font">Grand Total</td>
                                                                    @if($showFullMarks)
                                                                    <td class="fze text-center fw-bold">{{ $tTheoryMax + $tPracMax }}</td>
                                                                    @endif
                                                                    @if($showTheoryMax)
                                                                    <td class="fze text-center fw-bold">{{ $tTheoryMax }}</td>
                                                                    @endif
                                                                    @if($showPracMax)
                                                                    <td class="fze text-center fw-bold">{{ $tPracMax }}</td>
                                                                    @endif
                                                                    @if($hasTheory)
                                                                    <td class="fze text-center fw-bold">{{ $tTheory }}</td>
                                                                    @endif
                                                                    @if($hasPractical)
                                                                    <td class="fze text-center fw-bold">{{ $tPrac }}</td>
                                                                    @endif
                                                                    <td class="fze text-center fw-bold">{{ $tTheory + $tPrac }}</td>
                                                                    @if($hasResult)
                                                                    <td></td>
                                                                    @endif
                                                                    @if($hasGrade)
                                                                    <td></td>
                                                                    @endif
                                                                    @if($hasGradePoint)
                                                                    <td></td>
                                                                    @endif
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    @if($sem->date_of_issue || $sem->exam_held_date)
                                                    <div class="mt-2">
                                                        @if($sem->date_of_issue) <span class="text-muted">Date of Issue: <strong>{{ $sem->date_of_issue }}</strong></span> @endif
                                                        @if($sem->exam_held_date) <span class="text-muted ms-3">Exam Held: <strong>{{ $sem->exam_held_date }}</strong></span> @endif
                                                    </div>
                                                    @endif
                                                @else
                                                    <p class="text-muted mb-0">No marks data available for this semester.</p>
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    @else
                                        <p class="text-center text-muted mb-0">No results available yet.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                    // Phones: the menu sits above the content, so bring the chosen section into view.
                    document.querySelectorAll('#v-pills-tab [data-bs-toggle="pill"]').forEach(function (b) {
                        b.addEventListener('shown.bs.tab', function () {
                            if (window.innerWidth < 768) {
                                var pane = document.querySelector(b.getAttribute('data-bs-target'));
                                if (pane) pane.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        });
                    });
                    </script>

                    {{-- ═══════ PAGES OPENED FROM THE MENU (My Learning, Fees, Exams…) ═══════ --}}
                    <div class="tab-pane fade" id="v-pills-embed-view" role="tabpanel" tabindex="0">
                        <div id="inst-embed-main" class="oe-host" aria-live="polite"></div>
                    </div>

                    {{-- ═══════ ID CARD TAB ═══════ --}}
                    <div class="tab-pane fade" id="v-pills-idcard-view" role="tabpanel" aria-labelledby="v-pills-idcard-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-person-badge me-1"></i> Student ID Card</h5>
                                    @if($student && ($cardLayout = \App\Http\Controllers\StudentPortalController::idCardLayout($profile->student_type)))
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <a href="{{ route('student-portal.id-card', ['download' => 1]) }}" target="_blank" rel="noopener" class="btn btn-sm text-white" style="background:{{ brand('primary', '#7a0202') }};"><i class="bi bi-download me-1"></i>Download ID Card (PNG)</a>
                                        <a href="{{ route('student-portal.id-card') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i>Open &amp; Print</a>
                                    </div>
                                    <div id="idc-wrap" class="mx-auto" style="max-width:100%; overflow:hidden;" data-w="{{ $cardLayout === 'portrait' ? 455 : 1020 }}" data-h="{{ $cardLayout === 'portrait' ? 700 : 650 }}">
                                        <iframe id="idc-frame" title="Your ID card" data-src="{{ route('student-portal.id-card', ['embed' => 1]) }}" width="{{ $cardLayout === 'portrait' ? 455 : 1020 }}" height="{{ $cardLayout === 'portrait' ? 700 : 650 }}" style="border:0; display:block; transform-origin:0 0;"></iframe>
                                    </div>
                                    <p class="small text-muted text-center mt-2 mb-0">This is your official ID card. The QR code on it lets anyone verify it on our website.</p>
                                    {{-- Asking right after the card is downloaded is when a student is most
                                         likely to write something; the review still waits for the office. --}}
                                    <p class="small text-center mt-2 mb-0"><i class="bi bi-chat-quote me-1"></i>Happy with your course? <a href="{{ route('student-review') }}" data-embed>Write a short review</a> &mdash; it helps other students choose.</p>
                                    <script>
                                    (function () {
                                        var wrap = document.getElementById('idc-wrap'), frame = document.getElementById('idc-frame');
                                        var W = +wrap.dataset.w, H = +wrap.dataset.h;
                                        function fit() {
                                            var host = wrap.parentElement, cs = getComputedStyle(host);
                                            var avail = (host.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight)) || W;
                                            var k = Math.min(1, avail / W);
                                            frame.style.transform = 'scale(' + k + ')';
                                            wrap.style.width = Math.round(W * k) + 'px';
                                            wrap.style.height = Math.round(H * k) + 'px';
                                        }
                                        function load() { if (!frame.src) frame.src = frame.dataset.src; fit(); }
                                        var tab = document.getElementById('v-pills-idcard-tab');
                                        if (tab) tab.addEventListener('shown.bs.tab', load);
                                        if (document.getElementById('v-pills-idcard-view').classList.contains('active')) load();
                                        window.addEventListener('resize', fit);
                                    })();
                                    </script>
                                    @elseif($student)
                                    @php
                                        // Calculate issue date and valid upto
                                        $oldMonths = $student->old_months ?? $student->applicant_months ?? null;
                                        $oldSession = $student->old_session ?? $student->applicant_course_session ?? $student->session ?? null;
                                        $issueDate = null;
                                        if ($oldMonths && $oldSession) {
                                            $issueDate = \Carbon\Carbon::parse(trim($oldMonths . ' ' . $oldSession));
                                        } elseif ($profile->dob) {
                                            $issueDate = \Carbon\Carbon::parse($profile->dob);
                                        }
                                        $courseDuration = $duration;
                                        $validUpto = null;
                                        if ($issueDate && $courseDuration) {
                                            if (preg_match('/(\d+)\s*Month/i', $courseDuration, $m)) {
                                                $validUpto = $issueDate->copy()->addMonths((int)$m[1]);
                                            } elseif (preg_match('/(\d+)\s*Year/i', $courseDuration, $m)) {
                                                $validUpto = $issueDate->copy()->addYears((int)$m[1]);
                                            }
                                        }
                                    @endphp
                                    <div class="row justify-content-center">
                                        <div class="col-md-6">
                                            <div class="card border-0 shadow" style="border-left:4px solid {{ brand('primary', '#7a0202') }};">
                                                <div class="card-body py-4">
                                                    <div class="text-center mb-3">
                                                        @if($isOld)
                                                            @if(!empty($sign->old_logo))
                                                                <img src="{{ asset('storage/' . $sign->old_logo) }}" alt="Logo" style="height:50px;">
                                                            @else
                                                                <img src="{{ brand_asset('assets/images/old-logo.webp') }}" alt="Logo" style="height:50px;">
                                                            @endif
                                                            <h6 class="main-font fw-bold mt-2">RURAL ALLIED HEALTHCARE SKILL COUNCIL OF INDIA</h6>
                                                        @else
                                                            <img src="{{ brand_asset('assets/images/logo.png') }}" alt="Logo" style="height:50px;">
                                                            <h6 class="main-font fw-bold mt-2">GLOBE ALLIED HEALTH SCIENCES COUNCIL</h6>
                                                        @endif
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-4 text-center">
                                                            @if($imgPath)
                                                                <img src="{{ $imgPath }}" alt="Photo" class="rounded-circle" style="width:70px; height:70px; object-fit:cover; border:2px solid {{ brand('primary', '#7a0202') }};">
                                                            @else
                                                                <img src="{{ asset('assets/images/placeholder.jpg') }}" alt="Photo" class="rounded-circle" style="width:70px; height:70px;">
                                                            @endif
                                                        </div>
                                                        <div class="col-8">
                                                            <h6 class="fw-bold main-font mb-1">{{ $profile->full_name }}</h6>
                                                            <p class="mb-1"><strong>Enrollment:</strong> {{ $profile->enrollment_no }}</p>
                                                            <p class="mb-1"><strong>DOB:</strong> {{ $profile->dob ? date('d-m-Y', strtotime($profile->dob)) : '—' }}</p>
                                                            <p class="mb-1"><strong>Course:</strong> {{ $profile->course }}</p>
                                                            <p class="mb-0"><strong>Center:</strong> {{ $profile->institute ?: 'Online' }}</p>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <strong>Issue Date:</strong> {{ $issueDate ? $issueDate->format('M Y') : '—' }}
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <strong>Valid Upto:</strong> {{ $validUpto ? $validUpto->format('M Y') : '—' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <p class="text-center text-muted">Student data not found.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══════ FEE / DUE TAB ═══════ --}}
                    @if($profile->student_type === 'online' || $offlinePayment)
                    <div class="tab-pane fade" id="v-pills-fee-view" role="tabpanel" aria-labelledby="v-pills-fee-tab" tabindex="0">
                        <div class="container-fluid py-3">
                            <div class="card border-0 shadow">
                                <div class="card-body">
                                    <h5 class="main-font fw-bold fze mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-wallet2 me-1"></i> Fee / Payment Details</h5>
                                    @if($payment)
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Total Fee</span><br>
                                            <span class="fw-bold">₹{{ number_format($payment->total_fees ?? 0, 2) }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Amount Paid</span><br>
                                            <span class="fw-bold">₹{{ number_format($payment->amount_paid ?? 0, 2) }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Payment Status</span><br>
                                            <span class="badge {{ ($payment->payment_status ?? '') === 'completed' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($payment->payment_status ?? 'pending') }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Transaction ID</span><br>
                                            <span>{{ $payment->transaction_id ?? '—' }}</span>
                                        </div>
                                    </div>
                                    @elseif($offlinePayment)
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Total Fee</span><br>
                                            <span class="fw-bold">₹{{ number_format($offlinePayment->total_fees ?? 0, 2) }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Amount Paid</span><br>
                                            <span class="fw-bold">₹{{ number_format($offlinePayment->amount_paid ?? 0, 2) }}</span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <span class="main-font font-500">Payment Type</span><br>
                                            <span class="badge bg-info">Offline</span>
                                        </div>
                                    </div>
                                    @else
                                    <p class="text-center text-muted mb-0">No payment records found.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </main>

    @section('extracss')
    <style>
        /* Menu: the chosen item (a tab or a page opened inside) */
        .sp-side .nav-pills .nav-link { color: {{ brand('primary', '#7a0202') }}; border-radius: 8px; text-align: left; }
        .sp-side .nav-pills .nav-link:hover { background: #FFF5F5; }
        .sp-side .nav-pills .nav-link.active, .sp-side .nav-pills .nav-link.embed-active { background: #ffcbc8 !important; color: {{ brand('primary', '#7a0202') }} !important; font-weight: 600; }
        /* Pages opened inside: no second page header, less padding */
        .sp-embed img[src*="admission-form-header"] { display: none; }
        .sp-embed > main > section, .sp-embed > main > .container, .sp-embed section[class$="-wrap"] { padding: 0 !important; }
        .sp-embed > main { background: transparent !important; }
        #inst-embed-main[aria-busy="true"] { min-height: 40vh; }
        /* At a glance */
        .spo-alert { background: #fff4e5; border: 1px solid #f5c58a; border-radius: 10px; padding: 10px 14px; font-size: 14px; color: #8a3b00; }
        .spo-chip { display: inline-block; background: #fff; border: 1px solid #f5c58a; border-radius: 20px; padding: 1px 10px; margin: 2px 4px; font-size: 13px; }
        .spo-card { display: flex; align-items: center; gap: 14px; background: #fff; border-radius: 14px; padding: 16px; box-shadow: 0 6px 20px rgba(122,2,2,.08); text-decoration: none; color: inherit; height: 100%; transition: transform .15s, box-shadow .15s; }
        .spo-card:hover, .spo-panel-link:hover { transform: translateY(-2px); box-shadow: 0 10px 26px rgba(122,2,2,.14); color: inherit; }
        .spo-ring { flex: 0 0 64px; width: 64px; height: 64px; border-radius: 50%; display: grid; place-items: center; }
        .spo-ring span { width: 50px; height: 50px; border-radius: 50%; background: #fff; display: grid; place-items: center; font-weight: 800; font-size: 14px; color: #2b1a1a; }
        .spo-icon { flex: 0 0 64px; width: 64px; height: 64px; border-radius: 50%; display: grid; place-items: center; background: #f6eded; color: {{ brand('primary', '#7a0202') }}; font-size: 26px; }
        .spo-icon.spo-hot { background: #c0392b; color: #fff; }
        .spo-label { font-weight: 700; color: {{ brand('primary', '#7a0202') }}; }
        .spo-sub { font-size: 13px; color: #6b5b5b; }
        .spo-panel { background: #fff; border-radius: 14px; padding: 16px; box-shadow: 0 6px 20px rgba(122,2,2,.08); text-decoration: none; color: inherit; transition: transform .15s, box-shadow .15s; }
        .spo-panel-head { font-weight: 700; color: {{ brand('primary', '#7a0202') }}; margin-bottom: 8px; }
        .spo-big { font-size: 1.5rem; font-weight: 800; line-height: 1.2; }
        .spo-btn { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 600; }
        .spo-btn:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        @media (prefers-reduced-motion: reduce) { .spo-card, .spo-panel { transition: none; } .spo-card:hover, .spo-panel-link:hover { transform: none; } }
    </style>
    @endsection

    @section('extrajs')
    <x-panel-embed-js />
    @endsection

</x-DefaultLayout>
