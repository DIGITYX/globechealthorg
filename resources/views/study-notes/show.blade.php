@php
    $hours = round($subject->words / 130 / 60, 1);
    $lecHours = $subject->audio_sec ? round($subject->audio_sec / 3600, 1) : null;
    $desc = \Illuminate\Support\Str::limit($subject->title . ': ' . $units->count() . '-unit self-study course notes to international standards (WHO and global guidelines) — '
        . $units->pluck('title')->map(fn ($t) => preg_replace('/^Unit \d+\s*[–-]\s*/u', '', $t))->take(4)->implode(', ') . '. With AI video and audio lectures and PDF notes.', 160);
@endphp
@section('pagemeta')
    <meta name="description" content="{{ $desc }}">
    <meta property="og:title" content="{{ $subject->title }} – study notes outline | {{ config('app.name') }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <link rel="canonical" href="{{ $canonical }}">
    {{-- Built in a raw PHP block, not in the echo: Laravel's own @context directive eats a
         literal '@context' written inside {!! !!} and the key comes out as
         compiled PHP. See the blade-traps note. --}}
    @php
        $ld = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Course',
                'name' => $subject->title,
                'description' => $desc,
                'url' => $canonical,
                'inLanguage' => 'en',
                'isAccessibleForFree' => false,
                'educationalLevel' => 'Vocational',
                'teaches' => $units->flatMap(fn ($u) => $u->goals)->take(20)->values()->all(),
                'syllabusSections' => $units->map(fn ($u) => ['@type' => 'Syllabus', 'name' => $u->title, 'description' => \Illuminate\Support\Str::limit(implode('; ', $u->goals), 300), 'timeRequired' => 'PT' . $u->minutes . 'M'])->values()->all(),
                'provider' => ['@type' => 'EducationalOrganization', 'name' => 'Globe Allied Healthcare Skill Council', 'sameAs' => url('/')],
                'hasCourseInstance' => ['@type' => 'CourseInstance', 'courseMode' => 'Online', 'courseWorkload' => 'PT' . max(1, (int) round($hours)) . 'H'],
                'offers' => ['@type' => 'Offer', 'category' => 'Paid', 'url' => route('online-application')],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Study notes', 'item' => route('study-notes')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $subject->title, 'item' => $canonical],
                ],
            ],
        ],
    ];
    @endphp
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection
<x-DefaultLayout :subheading="$subject->title . ' – Study Notes'">
    <x-Navbar />
    <section id="study-notes" class="py-5">
        <div class="container-fluid px-3 px-md-5 py-4">
            <nav aria-label="Breadcrumb" class="small mb-3"><a href="{{ url('/') }}">Home</a> › <a href="{{ route('study-notes') }}">Study notes</a> › <span aria-current="page">{{ $subject->title }}</span></nav>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="small text-muted main-font mb-1">Self-study notes · outline</div>
                    <h1 class="main-font fw-bold fze-3 mb-1">{{ $subject->title }}</h1>
                    <div class="mb-3" style="height: 4px; width: 80px; background-color: {{ brand('primary', '#7a0202') }};"></div>
                    <p class="mb-3">Full self-study notes written to international standards (WHO and current global guidelines), with India-specific guidance in separate boxes. Every unit has notes with tables and key points, an AI-narrated video lecture, an audio lecture, a PDF, a summary and self-test questions.</p>
                    <div class="row g-3 sn-facts">
                        <div class="col-6 col-lg-3"><div class="sn-fact"><span>Units</span><strong>{{ $units->count() }}</strong></div></div>
                        <div class="col-6 col-lg-3"><div class="sn-fact"><span>Reading time</span><strong>about {{ $hours }} h</strong></div></div>
                        <div class="col-6 col-lg-3"><div class="sn-fact"><span>AI lectures</span><strong>{{ $lecHours ? 'about ' . $lecHours . ' h video + audio' : 'Video + audio' }}</strong></div></div>
                        <div class="col-6 col-lg-3"><div class="sn-fact"><span>Access</span><strong>Admitted students</strong></div></div>
                    </div>
                    <div class="sn-lock mt-4"><i class="bi bi-lock me-1" aria-hidden="true"></i>The full notes, PDF and lectures open in <strong>My Learning</strong> after admission to a programme that includes this subject.</div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="{{ route('online-application') }}" class="btn web-btn-3 fze-1 font-500 rounded-2 shadow-sm px-4"><i class="bi bi-pencil-square me-1"></i>Apply for admission</a>
                        <a href="{{ route('Studentlogin') }}" class="btn btn-outline-secondary rounded-2 px-4"><i class="bi bi-box-arrow-in-right me-1"></i>Student sign in</a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="main-font fw-bold fze-4 mb-3">What the notes cover</h2>
                    @foreach($units as $i => $u)
                        <details class="sn-unit" @if($i === 0) open @endif>
                            <summary><span class="sn-name">{{ $u->title }}</span><span class="sn-meta">about {{ $u->minutes }} min</span></summary>
                            <div class="sn-in">
                                @if($u->why)<p class="sn-why">{{ $u->why }}</p>@endif
                                @if($u->goals)
                                    <h3 class="h6 fw-bold mt-2">You will learn</h3>
                                    <ul>@foreach($u->goals as $g)<li>{{ $g }}</li>@endforeach</ul>
                                @endif
                                @if($u->sections)
                                    <h3 class="h6 fw-bold mt-2">Topics</h3>
                                    <p class="small text-muted mb-0">{{ implode(' · ', $u->sections) }}</p>
                                @endif
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>

            @if($programmes)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h2 class="main-font fw-bold fze-4 mb-3">Programmes that include this subject</h2>
                        <ul class="sn-progs">
                            @foreach($programmes as [$pid, $pname])
                                <li><a href="{{ route('programme-detail', [$pid, \Illuminate\Support\Str::slug($pname) ?: 'course']) }}">{{ $pname }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </section>
    @section('extracss')
    <style>
        #study-notes .sn-fact { border: 1px solid #eadada; border-radius: 10px; padding: 10px 14px; background: #fffdfb; height: 100%; }
        #study-notes .sn-fact span { display: block; font-size: 12px; color: #6c5a5a; text-transform: uppercase; letter-spacing: .04em; }
        #study-notes .sn-fact strong { font-size: 16px; }
        #study-notes .sn-lock { background: #fff8e1; border-left: 5px solid {{ brand('accent', '#FBD13A') }}; border-radius: 6px; padding: 10px 14px; }
        #study-notes .sn-unit { border: 1px solid #e6d9d9; border-radius: 8px; margin-bottom: 8px; background: #fff; }
        #study-notes .sn-unit summary { cursor: pointer; padding: 12px 14px; display: flex; flex-wrap: wrap; gap: 4px 12px; align-items: baseline; list-style: none; }
        #study-notes .sn-unit summary::-webkit-details-marker { display: none; }
        #study-notes .sn-unit summary::before { content: '\25B8'; color: {{ brand('primary', '#7a0202') }}; }
        #study-notes .sn-unit[open] summary::before { content: '\25BE'; }
        #study-notes .sn-unit summary:focus-visible { outline: 3px solid {{ brand('accent', '#FBD13A') }}; outline-offset: 2px; }
        #study-notes .sn-name { font-weight: 600; flex: 1 1 260px; }
        #study-notes .sn-meta { font-size: 13px; color: #6c5a5a; }
        #study-notes .sn-in { padding: 4px 18px 14px; border-top: 1px solid #eee; }
        #study-notes .sn-why { font-style: italic; color: #4a3434; margin: 10px 0 6px; }
        #study-notes .sn-progs { columns: 2 280px; padding-left: 1.2em; }
        #study-notes .sn-progs li { margin-bottom: 6px; break-inside: avoid; }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>
