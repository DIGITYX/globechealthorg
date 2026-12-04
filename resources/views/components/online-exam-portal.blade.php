{{-- Online Exam Portal shell (header button "Online Exam"), laid out like the Online Admission portal. --}}
@props(['pgheading' => 'Online Exam Portal'])
<x-DefaultLayout :subheading="$pgheading">
    <main id="online-exam-portal">
        <section class="oep-wrap">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-0">
                        <div class="col-lg-3">
                            <div class="oep-side">
                                <div class="text-center d-none d-lg-block">
                                    <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="" class="oep-logo" width="120" height="111">
                                    <h4 class="oep-side-title">online exam</h4>
                                </div>
                                @php
                                    $oepSteps = [
                                        ['online-exam', 'My Exams', 'Start your online exam', 'bi-laptop'],
                                        ['exam-form', 'Exam Form Fill Up', 'Register for the exam', 'bi-ui-checks'],
                                        ['online-exam-results', 'Results', 'Submitted exams', 'bi-award'],
                                    ];
                                @endphp
                                <nav class="oep-steps" aria-label="Online exam portal">
                                    @foreach($oepSteps as $i => [$routeName, $title, $sub, $icon])
                                    <a href="{{ route($routeName) }}" class="oep-step {{ request()->routeIs($routeName) ? 'is-current' : '' }}" @if(request()->routeIs($routeName)) aria-current="page" @endif>
                                        <span class="oep-circle">{{ $i + 1 }}</span>
                                        <span><span class="oep-step-title">{{ $title }}</span><small class="oep-step-sub">{{ $sub }}</small></span>
                                    </a>
                                    @endforeach
                                </nav>
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <div class="oep-main">
                                <div class="oep-head">
                                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="oep-head-img" width="1800" height="360">
                                    <div class="oep-head-title">ONLINE EXAMINATION PORTAL</div>
                                </div>
                                @if(session('error') || session('failed'))<div class="alert alert-danger" role="alert">{{ session('error') ?: session('failed') }}</div>@endif
                                @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
                                @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
                                <x-student-bar />
                                {{ $slot }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @section('extracss')
    <style>
        #online-exam-portal { background: {{ brand('primary', '#7a0202') }}21; }
        #online-exam-portal .oep-wrap { padding: 2.5rem clamp(12px, 3vw, 48px); }
        #online-exam-portal .oep-side { background: #F0FAF9; border-radius: 10px; padding: 18px; height: 100%; }
        #online-exam-portal .oep-logo { height: 12vh; width: auto; }
        #online-exam-portal .oep-side-title { text-transform: uppercase; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 12px 0 16px; font-size: 1.3rem; }
        #online-exam-portal .oep-steps { display: flex; flex-direction: column; gap: 14px; }
        #online-exam-portal .oep-step { display: flex; align-items: flex-start; gap: 12px; padding: 16px 12px; border-radius: 8px; background: {{ brand('accent', '#fbd13a') }}2b; text-decoration: none; color: {{ brand('primary', '#7a0202') }}; }
        #online-exam-portal .oep-step:hover:not(.is-current) { background: {{ brand('accent', '#fbd13a') }}66; }
        #online-exam-portal .oep-step.is-current { background: {{ brand('primary', '#7a0202') }}; color: #fff; }
        #online-exam-portal .oep-circle { width: 30px; height: 30px; flex: 0 0 30px; border-radius: 50%; display: grid; place-items: center; background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 800; }
        #online-exam-portal .oep-step.is-current .oep-circle { background: {{ brand('accent', '#FBD13A') }}; color: {{ brand('primary', '#7a0202') }}; }
        #online-exam-portal .oep-step-title { display: block; font-weight: 700; font-size: 15px; }
        #online-exam-portal .oep-step-sub { display: block; font-size: 12px; opacity: .8; }
        #online-exam-portal .oep-main { padding: 0 0 0 24px; }
        #online-exam-portal .oep-head { text-align: center; margin-bottom: 18px; }
        #online-exam-portal .oep-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
        #online-exam-portal .oep-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
        #online-exam-portal .oep-card { border: 1px solid #f0dfc0; border-radius: 12px; padding: 18px; background: #fffdf6; }
        #online-exam-portal .oep-card + .oep-card { margin-top: 14px; }
        #online-exam-portal .oep-card h3 { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 4px; }
        #online-exam-portal .btn-oep { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; }
        #online-exam-portal .btn-oep:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        @media screen and (max-width: 991.98px) {
            #online-exam-portal .oep-wrap { padding: 1rem; }
            #online-exam-portal .oep-side { padding: 8px; margin-bottom: 14px; }
            #online-exam-portal .oep-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; }
            #online-exam-portal .oep-step { flex-direction: column; align-items: center; text-align: center; padding: 8px 4px; gap: 4px; }
            #online-exam-portal .oep-step-title { font-size: 12px; }
            #online-exam-portal .oep-step-sub { display: none; }
            #online-exam-portal .oep-main { padding: 0; }
            #online-exam-portal .oep-head-title { font-size: 15px; }
        }
    </style>
    @endsection
</x-DefaultLayout>
