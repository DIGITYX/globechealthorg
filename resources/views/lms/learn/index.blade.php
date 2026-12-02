<x-DefaultLayout subheading="My Learning">
    <main id="lms-learn">
        <section class="lm-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="lm-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="lm-head-img" width="1800" height="360">
                    <div class="lm-head-title">MY LEARNING</div>
                </div>
                <x-student-bar />
                <p class="small text-muted mb-3"><i class="bi bi-mortarboard me-1"></i>{{ $student['course'] }}</p>
                @forelse($courses as $c)
                    <div class="lm-course">
                        <div class="flex-grow-1">
                            <h2>{{ $c['title'] }}</h2>
                            @if($c['summary'])<p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit(strip_tags($c['summary']), 220) }}</p>@endif
                            <div class="lm-bar" role="progressbar" aria-valuenow="{{ $c['pct'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Course progress"><span style="width: {{ $c['pct'] }}%"></span></div>
                            <div class="small mt-1"><strong>{{ $c['pct'] }}%</strong> complete · {{ $c['done'] }} of {{ $c['total'] }} lessons</div>
                        </div>
                        @if($c['total'] && $c['done'] >= $c['total'])<a href="{{ route('learn-certificate', $c['id']) }}" class="btn btn-outline-warning text-dark px-3 align-self-center"><i class="bi bi-award me-1"></i>Certificate</a>@endif
                        <a href="{{ route('learn-course', $c['id']) }}" class="btn btn-lm px-4 align-self-center">{{ $c['done'] ? ($c['done'] >= $c['total'] ? 'Review' : 'Continue') : 'Start' }} <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                @empty
                    <div class="lm-course text-center d-block">
                        <h2 class="mb-1">No learning course yet</h2>
                        <p class="small text-muted mb-0">Lessons for your course will appear here once your teachers publish them. Meanwhile, see your <a href="{{ route('online-class') }}">online classes</a> and our <a href="{{ route('youtube-videos') }}">videos</a>.</p>
                    </div>
                @endforelse
            </div></div>
        </section>
    </main>
    @section('extracss')
    <style>
        #lms-learn { background: {{ brand('primary', '#7a0202') }}21; }
        #lms-learn .lm-wrap { padding: 2.5rem clamp(12px, 4vw, 72px); }
        #lms-learn .lm-head { text-align: center; margin-bottom: 18px; }
        #lms-learn .lm-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
        #lms-learn .lm-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
        #lms-learn .lm-course { display: flex; flex-wrap: wrap; gap: 16px; border: 1px solid #f0dfc0; border-radius: 14px; padding: 18px; background: #fffdf6; margin-bottom: 14px; }
        #lms-learn .lm-course h2 { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 4px; }
        #lms-learn .lm-bar { height: 10px; background: #f1e6c8; border-radius: 10px; overflow: hidden; max-width: 520px; }
        #lms-learn .lm-bar span { display: block; height: 100%; background: linear-gradient(90deg, #1B6F1B, #3fa34d); border-radius: 10px; }
        #lms-learn .btn-lm { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; border-radius: 30px; }
        #lms-learn .btn-lm:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        @media (max-width: 767.98px) { #lms-learn .lm-wrap { padding: 1rem; } #lms-learn .btn-lm { width: 100%; } }
    </style>
    @endsection
</x-DefaultLayout>
