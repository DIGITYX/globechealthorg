{{-- Student portal while it is not active: the same dashboard frame, with the activation page inside it.
     Menu items are shown locked so the student sees what opens after activation. --}}
<x-DefaultLayout subheading="Student Portal">
    @php
        $img = (string) ($profile->profile_image ?? '');
        $imgPath = $img === '' ? asset('assets/images/placeholder.jpg')
            : (str_starts_with($img, 'http') ? $img : (str_starts_with($img, 'studentdetails/') ? asset('storage/' . $img) : asset('storage/old_student/' . $img)));
        $locked = ['dashboard' => 'bi-speedometer2', 'my profile' => 'bi-person-circle', 'course' => 'bi-book', 'syllabus' => 'bi-journal-text', 'results' => 'bi-clipboard-data',
            'id card' => 'bi-person-badge', 'my learning' => 'bi-collection-play', 'my fees' => 'bi-wallet2', 'online exam' => 'bi-laptop', 'online class' => 'bi-camera-video',
            'my attendance' => 'bi-calendar-check', 'my progress' => 'bi-graph-up-arrow', 'ask a doubt' => 'bi-question-circle'];
    @endphp
    <main class="w-100">
        <div class="row w-100 m-0 p-0" style="min-height:100vh;">
            <div class="col-md-2 shadow pt-4 d-flex flex-column sp-side" style="min-height:100vh; position:sticky; top:0; height:100vh; overflow-y:auto;">
                <div class="d-flex flex-column align-items-center mb-3 px-2">
                    <img src="{{ $imgPath }}" alt="" class="rounded-circle mb-2" style="height:9vh; width:9vh; object-fit:cover;">
                    <h6 class="fze main-font text-capitalize mb-0 fw-semibold text-center">{{ $profile->full_name }}</h6>
                    <small class="fze main-font text-muted text-center d-block">{{ $profile->enrollment_no }}</small>
                </div>
                <nav class="nav flex-column nav-pills px-4" aria-label="Student portal">
                    <span class="nav-link active font-500 text-capitalize main-font fze" aria-current="page"><i class="bi bi-unlock me-1" aria-hidden="true"></i>activate portal</span>
                    @foreach($locked as $label => $icon)
                        <span class="nav-link font-500 text-capitalize main-font fze sp-locked" title="Opens after activation"><i class="bi {{ $icon }} me-1" aria-hidden="true"></i>{{ $label }}<i class="bi bi-lock-fill ms-1 small" aria-label="locked"></i></span>
                    @endforeach
                </nav>
                <div class="mt-auto px-4 pb-4 pt-5">
                    <form method="POST" action="{{ route('student-logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 fze text-capitalize shadow-none"><i class="bi bi-box-arrow-right me-2"></i>logout</button>
                    </form>
                    <div class="text-center mt-3 small"><x-digityx-credit variant="light" /></div>
                </div>
            </div>

            <div class="col-md-10 p-0 sp-main" style="display:flex; flex-direction:column; height:100vh; overflow:hidden;">
                <nav class="navbar bg-white shadow sticky-top" style="flex-shrink:0;">
                    <div class="container-fluid justify-content-end"><x-notification-bell /></div>
                </nav>
                <div class="p-3" style="flex:1; overflow-y:auto;">
                    <div class="alert sp-lock-note d-flex align-items-center gap-2" role="status">
                        <i class="bi bi-lock-fill" aria-hidden="true"></i>
                        <div>Your student portal is not active yet. Activate it below to open your learning, exams, classes, results and ID card.</div>
                    </div>
                    <div class="oe-host" id="inst-embed-main" data-oe-src="{{ route('portal-activation') }}" aria-live="polite">
                        <div class="text-muted small"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Loading…</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @section('extracss')
    <style>
        @media (max-width: 767.98px) {
            .sp-side { position: static !important; height: auto !important; min-height: 0 !important; overflow: visible !important; }
            .sp-main { height: auto !important; overflow: visible !important; }
        }
        .sp-side .nav-pills .nav-link { color: {{ brand('primary', '#7a0202') }}; border-radius: 8px; }
        .sp-side .nav-pills .nav-link.active { background: #ffcbc8 !important; color: {{ brand('primary', '#7a0202') }} !important; font-weight: 600; }
        .sp-side .sp-locked { color: #9a8a8a !important; cursor: not-allowed; }
        .sp-lock-note { background: #fff4e5; border: 1px solid #f5c58a; color: #8a3b00; }
        .sp-embed img[src*="admission-form-header"] { display: none; }
        .sp-embed > main > section { padding: 0 !important; }
        .sp-embed > main { background: transparent !important; }
    </style>
    @endsection

    @section('extrajs')
    <x-panel-embed-js />
    @endsection
</x-DefaultLayout>
