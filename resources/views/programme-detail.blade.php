@section('pagemeta')
    {{-- SEO meta tags — never rendered as page copy --}}
    <meta name="description" content="{{ \Illuminate\Support\Str::of(strip_tags(html_entity_decode((string) $course->programme_overview)))->squish()->limit(160) ?: $course->academic_course_name . ' — duration, eligibility, syllabus and career options.' }}">
    <meta property="og:title" content="{{ $course->academic_course_name }} | {{ config('app.name') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <link rel="canonical" href="{{ $canonical }}">
    {{--
        Course + Offer structured data, so an agent or a search engine can read
        the fee without parsing the fee table. Built in a raw PHP block, never
        in the echo: Laravel's own @context directive eats a literal '@context'
        written inside a {!! !!} echo. Do not write the raw-block directive
        name with its @ in here either - see the blade-traps note.

        Only what the course row actually records goes in. No courseMode and no
        courseWorkload are asserted, because the row does not say whether a
        course is taught online or at a centre.
    --}}
    @php
        $pdFee = (float) preg_replace('/[^0-9.]/', '', (string) $course->academic_total_fees);
        $pdOffers = [];
        if ($pdFee > 0) {
            $pdOffers[] = [
                '@type' => 'Offer',
                'category' => 'Tuition',
                'price' => number_format($pdFee, 2, '.', ''),
                'priceCurrency' => 'INR',
                'url' => $canonical,
                'availability' => 'https://schema.org/InStock',
            ];
            $pdUsd = \App\Support\IntlFee::appliesTo($course->department)
                ? \App\Support\IntlFee::dollars($course->academic_total_fees)
                : null;
            if ($pdUsd !== null) {
                $pdOffers[] = [
                    '@type' => 'Offer',
                    'category' => 'Tuition',
                    'name' => 'Students outside India',
                    'price' => (string) $pdUsd,
                    'priceCurrency' => 'USD',
                    'url' => $canonical,
                    'availability' => 'https://schema.org/InStock',
                    'ineligibleRegion' => ['@type' => 'Country', 'name' => 'India'],
                ];
            }
        }
        $pdLd = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => (string) $course->academic_course_name,
            'alternateName' => (string) ($course->academic_course_short_name ?: ''),
            'courseCode' => (string) ($course->academic_course_short_name ?: ''),
            'description' => (string) \Illuminate\Support\Str::of(strip_tags(html_entity_decode((string) $course->programme_overview)))->squish()->limit(300),
            'url' => $canonical,
            'inLanguage' => 'en-IN',
            'coursePrerequisites' => (string) ($course->choose_eligibility ?: ''),
            'provider' => [
                '@type' => 'EducationalOrganization',
                '@id' => url('/') . '#organization',
                'name' => config('app.name'),
                'url' => url('/'),
            ],
            'offers' => $pdOffers,
        ], fn ($v) => $v !== '' && $v !== [] && $v !== null);
    @endphp
    <script type="application/ld+json">{!! json_encode($pdLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection
<x-DefaultLayout :subheading="$course->academic_course_name">
    <x-Navbar />
    <section id="programme-detail" class="py-5">
        <div class="container-fluid px-3 px-md-5 py-4">
            <div class="card border-0 py-2 shadow-sm mb-4 no-print" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <h2 class="fw-bold fze-4 second-font text-capitalize mb-0">programme details</h2>
                        <a href="{{ route('department-courses', $course->department) }}" class="btn web-btn-2 fze font-500 pd-back"><i class="bi bi-arrow-left me-1"></i>All {{ $course->department }}</a>
                    </div>
                </div>
            </div>

            {{-- Title + key facts --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="small text-muted main-font mb-1">{{ $course->department }}</div>
                    <h1 class="main-font fw-bold fze-3 mb-1">{{ $course->academic_course_name }}@if($course->academic_course_short_name) <span class="text-muted fw-normal">({{ $course->academic_course_short_name }})</span>@endif</h1>
                    <div class="mb-3" style="height: 4px; width: 80px; background-color: {{ brand('primary', '#7a0202') }};"></div>
                    <div class="row g-3 pd-facts">
                        <div class="col-6 col-lg-2"><div class="pd-fact"><span>Duration / Level</span><strong>{{ $course->course_level ?: $course->choose_duration }}</strong></div></div>
                        <div class="col-6 col-lg-3"><div class="pd-fact"><span>Eligibility</span><strong>{{ $course->choose_eligibility ?: '—' }}</strong></div></div>
                        <div class="col-6 col-lg-2"><div class="pd-fact"><span>Learning hours</span><strong>{{ $hours ?: ($course->course_hours ?: '—') }}</strong></div></div>
                        @if(stripos((string) $course->choose_sem_or_year, 'sem') !== false && (int) $course->choose_sem_or_year_count > 0)
                            <div class="col-6 col-lg-2"><div class="pd-fact"><span>Semesters</span><strong>{{ (int) $course->choose_sem_or_year_count }}</strong></div></div>
                        @else
                            <div class="col-6 col-lg-2"><div class="pd-fact"><span>Subjects</span><strong>{{ $subjects->count() ?: '—' }}</strong></div></div>
                        @endif
                        <div class="col-12 col-lg-3"><div class="pd-fact"><span>Total fees</span><strong>₹{{ number_format((float) $course->academic_total_fees, 2) }}</strong></div></div>
                        @php
                            $pdIntl = \App\Support\IntlFee::forCourse($course);
                        @endphp
                        @if($pdIntl)
                            <div class="col-12 col-lg-3"><div class="pd-fact"><span>Total fees &mdash; international students</span><strong>{{ $pdIntl }}</strong></div></div>
                        @endif
                    </div>
                    @if($pdIntl)
                        <p class="small text-muted main-font mt-3 mb-0">{{ \App\Support\IntlFee::note() }}</p>
                    @endif
                    <div class="d-flex flex-wrap gap-2 mt-4 no-print">
                        <a href="{{ route('online-application') }}?department={{ urlencode($course->department) }}&course={{ urlencode($course->academic_course_name) }}" class="btn web-btn-3 fze-1 font-500 rounded-2 shadow-sm px-4"><i class="bi bi-pencil-square me-1"></i>Apply Now</a>
                    </div>
                    @php
                        $sections = array_filter([
                            'overview' => $course->programme_overview ? 'Overview' : null,
                            'objectives' => $course->programme_objectives ? 'Objectives' : null,
                            'outcomes' => $course->learning_outcomes ? 'Learning Outcomes' : null,
                            'syllabus' => $terms->isNotEmpty() ? 'Syllabus' : null,
                            'careers' => $course->career_opportunities ? 'Careers' : null,
                            'sectors' => $course->employment_sectors ? 'Employers' : null,
                        ]);
                    @endphp
                    @if(count($sections) > 1)
                        <nav class="pd-nav mt-4 no-print">
                            @foreach($sections as $anchor => $label)
                                <a href="#pd-{{ $anchor }}">{{ $label }}</a>
                            @endforeach
                        </nav>
                    @endif
                </div>
            </div>

            @foreach(['overview' => ['Programme Overview', 'info-circle', $course->programme_overview],
                      'objectives' => ['Programme Objectives', 'bullseye', $course->programme_objectives],
                      'outcomes' => ['Learning Outcomes', 'check2-circle', $course->learning_outcomes]] as $anchor => [$title, $icon, $html])
                @if($html)
                    <div class="card border-0 shadow-sm mb-4 pd-block" id="pd-{{ $anchor }}">
                        <div class="card-body p-4">
                            <h2 class="main-font fw-bold fze-2 mb-3"><i class="bi bi-{{ $icon }} me-2"></i>{{ $title }}</h2>
                            <div class="main-font fze pd-html">{!! $html !!}</div>
                        </div>
                    </div>
                @endif
            @endforeach

            @if($terms->isNotEmpty())
                <div class="card border-0 shadow-sm mb-4 pd-block" id="pd-syllabus">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h2 class="main-font fw-bold fze-2 mb-0"><i class="bi bi-journal-text me-2"></i>Syllabus</h2>
                            <button type="button" class="btn btn-sm btn-outline-secondary fze no-print" id="pd-toggle-all">Expand all</button>
                        </div>
                        <p class="main-font fze text-muted">Click a subject to see its learning outcomes, unit-wise topics, practicals and recommended reading.</p>
                        @foreach($terms as $term => $subjects)
                            @if($term !== '')<h3 class="main-font fw-bold fze-1 mt-4 mb-2 pd-term">{{ $term }}</h3>@endif
                            @foreach($subjects as $s)
                                <details class="pd-subject">
                                    <summary>
                                        <span class="pd-code">{{ $s->subject_code }}</span>
                                        <span class="pd-name">{{ $s->subject_name }}</span>
                                        <span class="pd-meta">
                                            @if(is_numeric($s->theory_max_hours))Theory {{ $s->theory_max_hours }} h · @endif Practical {{ $s->practical_max_hours }} h
                                            · Marks {{ is_numeric($s->theory_max_marks) ? $s->theory_max_marks . ' + ' : '' }}{{ $s->practical_max_marks }}
                                        </span>
                                    </summary>
                                    <div class="main-font fze pd-html pd-topic">{!! $s->topic !!}</div>
                                    @if($notesUrl = ($notesMap ??= \App\Http\Controllers\StudyNotesController::linkMap())[\App\Support\LmsMaterials::key((string) $s->subject_name)] ?? null)
                                        <div class="pd-topic pt-0 no-print"><a href="{{ $notesUrl }}" class="fze"><i class="bi bi-journal-text me-1" aria-hidden="true"></i>Study notes outline, AI lectures and PDF for this subject</a></div>
                                    @endif
                                </details>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @endif

            @foreach(['careers' => ['Career Opportunities', 'briefcase', $course->career_opportunities],
                      'sectors' => ['Employment Sectors', 'building', $course->employment_sectors]] as $anchor => [$title, $icon, $html])
                @if($html)
                    <div class="card border-0 shadow-sm mb-4 pd-block" id="pd-{{ $anchor }}">
                        <div class="card-body p-4">
                            <h2 class="main-font fw-bold fze-2 mb-3"><i class="bi bi-{{ $icon }} me-2"></i>{{ $title }}</h2>
                            <div class="main-font fze pd-html">{!! $html !!}</div>
                        </div>
                    </div>
                @endif
            @endforeach

            <div class="text-center no-print">
                <a href="{{ route('online-application') }}?department={{ urlencode($course->department) }}&course={{ urlencode($course->academic_course_name) }}" class="btn web-btn-3 fze-1 font-500 rounded-2 shadow-sm px-4"><i class="bi bi-pencil-square me-1"></i>Apply Now</a>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #programme-detail .pd-back { white-space: normal; text-align: left; max-width: 100%; }
        #programme-detail .card, #programme-detail .card-body { min-width: 0; }
        #programme-detail .pd-html, #programme-detail h1 { overflow-wrap: anywhere; }
        #programme-detail .pd-subject summary .pd-name { min-width: 0; }
        #programme-detail { background-color: {{ brand('soft', '#F9EFC8') }}; min-height: 100vh; }
        #programme-detail .pd-fact { background: #fff3e3; border-radius: 8px; padding: 10px 14px; height: 100%; }
        #programme-detail .pd-fact span { display: block; font-size: 12px; color: #6c5a5a; text-transform: uppercase; letter-spacing: .03em; }
        #programme-detail .pd-fact strong { font-size: 15px; }
        #programme-detail .pd-nav { display: flex; flex-wrap: wrap; gap: 8px; }
        #programme-detail .pd-nav a { padding: 6px 14px; border-radius: 20px; border: 1px solid {{ brand('primary', '#7a0202') }}; color: {{ brand('primary', '#7a0202') }}; text-decoration: none; font-size: 14px; }
        #programme-detail .pd-nav a:hover { background: {{ brand('primary', '#7a0202') }}; color: #fff; }
        #programme-detail .pd-block { scroll-margin-top: 90px; }
        #programme-detail .pd-html ul, #programme-detail .pd-html ol { padding-left: 22px; margin-bottom: 1rem; }
        #programme-detail .pd-html ul li { list-style-type: disc; margin-bottom: .35rem; line-height: 1.6; }
        #programme-detail .pd-html ol li { list-style-type: decimal; margin-bottom: .35rem; line-height: 1.6; }
        #programme-detail .pd-html h2 { font-size: 1.1rem; font-weight: 700; margin-top: 1rem; }
        #programme-detail .pd-html h3 { font-size: 1rem; font-weight: 700; margin-top: 1rem; }
        #programme-detail .pd-html blockquote { border-left: 4px solid {{ brand('primary', '#7a0202') }}; background: #fff3e3; padding: 10px 14px; margin: 1rem 0; }
        #programme-detail .pd-html p { margin-bottom: .75rem; }
        #programme-detail .pd-subject { border: 1px solid #e6d9d9; border-radius: 8px; margin-bottom: 8px; background: #fff; }
        #programme-detail .pd-subject summary { cursor: pointer; padding: 10px 14px; display: flex; flex-wrap: wrap; gap: 4px 12px; align-items: baseline; list-style: none; }
        #programme-detail .pd-subject summary::-webkit-details-marker { display: none; }
        #programme-detail .pd-subject summary::before { content: '\25B8'; color: {{ brand('primary', '#7a0202') }}; }
        #programme-detail .pd-subject[open] summary::before { content: '\25BE'; }
        #programme-detail .pd-subject[open] summary { border-bottom: 1px solid #eee; }
        #programme-detail .pd-code { font-size: 12px; color: #fff; background: {{ brand('primary', '#7a0202') }}; border-radius: 4px; padding: 1px 6px; }
        #programme-detail .pd-name { font-weight: 600; flex: 1 1 260px; }
        #programme-detail .pd-meta { font-size: 13px; color: #6c5a5a; }
        #programme-detail .pd-topic { padding: 6px 16px 10px; }
    </style>
    @endsection
    @section('extrajs')
    <script>
        (function () {
            var all = function () { return document.querySelectorAll('#programme-detail details.pd-subject'); };
            var btn = document.getElementById('pd-toggle-all');
            if (btn) btn.addEventListener('click', function () {
                var open = btn.textContent === 'Expand all';
                all().forEach(function (d) { d.open = open; });
                btn.textContent = open ? 'Collapse all' : 'Expand all';
            });
        })();
    </script>
    @endsection
    <x-Footer />
</x-DefaultLayout>
