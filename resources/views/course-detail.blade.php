@section('pagemeta')
    {{-- SEO meta tags — course_img_tags is keyword/alt-tag data for search engines, not page copy --}}
    <meta name="description" content="{{ \Illuminate\Support\Str::of(strip_tags(html_entity_decode($course->course_description ?: (($programme->programme_overview ?? '') ?: $course->about_course))))->squish()->limit(160) }}">
    <meta name="keywords" content="{{ $course->course_img_tags }}">
    <meta property="og:title" content="{{ $course->heading }} | {{ config('app.name') }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('storage/' . $course->course_img) }}">
    <meta property="og:url" content="{{ url()->current() }}">
@endsection
{{--
    One trending-course poster, in full.

    When the card is linked to a course master row ($programme), every fact on
    this page — duration, eligibility, fees, overview, objectives, outcomes,
    careers, employers — is read from that row, so the page cannot drift from
    what the Council actually offers. An unlinked poster shows only the poster
    and the short line the office wrote for it.
--}}
<x-DefaultLayout :subheading="$course->heading">
    <x-Navbar />
    <section id="course-detail" class="py-5">
        <div class="container-fluid px-3 px-md-5 py-4">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h2 class="fw-bold fze-4 second-font text-capitalize mb-0">course details</h2>
                        <a href="{{ route('all-courses') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Courses</a>
                    </div>
                </div>
            </div>

            {{-- Poster + headline facts --}}
            <div class="card border-0 shadow-lg overflow-hidden mb-4">
                <div class="row g-0 align-items-stretch">
                    <div class="col-lg-5 d-flex align-items-center justify-content-center" style="background-color: #fff;">
                        <img src="{{ asset('storage/' . $course->course_img) }}" class="w-100"
                            alt="{{ $course->heading }}"
                            onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';"
                            style="object-fit: contain; max-height: 420px;">
                    </div>
                    <div class="col-lg-7 d-flex align-items-center" style="background-color: #fff3e3;">
                        <div class="card-body p-4 p-lg-5">
                            @if($programme && $programme->department)
                                <div class="small text-muted main-font mb-1">{{ $programme->department }}</div>
                            @endif
                            <h1 class="main-font fw-bold fze-3 mb-1">{{ $course->heading }}</h1>
                            <div class="mb-3" style="height: 4px; width: 80px; background-color: {{ brand('primary', '#7a0202') }};"></div>
                            <p class="main-font fze-1 mb-4" style="line-height: 1.8;">{{ $course->about_course }}</p>

                            @if($programme)
                                <div class="row g-3 cd-facts mb-4">
                                    <div class="col-6 col-xl-4"><div class="cd-fact"><span>Duration / Level</span><strong>{{ $programme->course_level ?: $programme->choose_duration }}</strong></div></div>
                                    <div class="col-6 col-xl-8"><div class="cd-fact"><span>Eligibility</span><strong>{{ $programme->choose_eligibility ?: '—' }}</strong></div></div>
                                    @if($programme->course_hours)
                                        <div class="col-6 col-xl-4"><div class="cd-fact"><span>Learning hours</span><strong>{{ $programme->course_hours }}</strong></div></div>
                                    @endif
                                    @if($subjectCount)
                                        <div class="col-6 col-xl-4"><div class="cd-fact"><span>Subjects</span><strong>{{ $subjectCount }}</strong></div></div>
                                    @endif
                                    <div class="col-6 col-xl-4"><div class="cd-fact"><span>Total fees</span><strong>&#8377;{{ number_format((float) $programme->academic_total_fees, 2) }}</strong></div></div>
                                    @php($cdIntl = \App\Support\IntlFee::amount($programme->academic_total_fees))
                                    @if($cdIntl)
                                        <div class="col-6 col-xl-4"><div class="cd-fact"><span>Total fees &mdash; international</span><strong>{{ $cdIntl }}</strong></div></div>
                                        <div class="col-12"><p class="small text-muted main-font mt-3 mb-0">{{ \App\Support\IntlFee::note() }}</p></div>
                                    @endif
                                </div>
                            @endif

                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('online-application') }}@if($programme)?department={{ urlencode((string) $programme->department) }}&course={{ urlencode((string) $programme->academic_course_name) }}@endif"
                                    class="btn web-btn-3 fze-1 font-500 rounded-2 shadow-sm px-4"><i class="bi bi-pencil-square me-1" aria-hidden="true"></i>Apply Now</a>
                                @if($programme)
                                    <a href="{{ route('programme-detail', [$programme->id, \Illuminate\Support\Str::slug($programme->academic_course_name) ?: 'course']) }}"
                                        class="btn web-btn-2 fze-1 font-500 rounded-2 shadow-sm px-4"><i class="bi bi-list-check me-1" aria-hidden="true"></i>Full Syllabus</a>
                                @endif
                                <a href="{{ route('affiliated-institutes') }}" class="btn web-btn-2 fze-1 font-500 rounded-2 shadow-sm px-4"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Find a Centre</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- The course master's own write-up: overview, objectives, outcomes, careers, employers --}}
            @if($programme)
                @foreach([
                    ['Programme Overview', 'info-circle', $programme->programme_overview],
                    ['Programme Objectives', 'bullseye', $programme->programme_objectives],
                    ['Learning Outcomes', 'check2-circle', $programme->learning_outcomes],
                    ['Career Opportunities', 'briefcase', $programme->career_opportunities],
                    ['Employment Sectors', 'building', $programme->employment_sectors],
                ] as [$sectionTitle, $sectionIcon, $sectionHtml])
                    @if(trim(strip_tags((string) $sectionHtml)) !== '')
                        <div class="card border-0 shadow-sm mb-4" style="background-color: #fff3e3;">
                            <div class="card-body p-4">
                                <h2 class="main-font fw-bold fze-2 text-capitalize mb-3"><i class="bi bi-{{ $sectionIcon }} me-2" aria-hidden="true"></i>{{ $sectionTitle }}</h2>
                                <div class="main-font fze" style="line-height: 1.8;">{!! html_entity_decode($sectionHtml) !!}</div>
                            </div>
                        </div>
                    @endif
                @endforeach

                @if($subjectCount)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h2 class="main-font fw-bold fze-2 text-capitalize mb-1"><i class="bi bi-journals me-2" aria-hidden="true"></i>syllabus</h2>
                                <p class="main-font fze mb-0 text-muted">{{ $subjectCount }} {{ \Illuminate\Support\Str::plural('subject', $subjectCount) }}, with unit-wise topics, practicals and reading for each.</p>
                            </div>
                            <a href="{{ route('programme-detail', [$programme->id, \Illuminate\Support\Str::slug($programme->academic_course_name) ?: 'course']) }}"
                                class="btn web-btn fze-1 font-500 rounded-2 px-4">Open the syllabus</a>
                        </div>
                    </div>
                @endif
            @endif

            {{-- Anything the office typed by hand for this card --}}
            @if($course->course_description)
                <div class="card border-0 shadow-sm mb-4" style="background-color: #fff3e3;">
                    <div class="card-body p-4">
                        <h2 class="main-font fw-bold fze-2 text-capitalize mb-3"><i class="bi bi-card-text me-2" aria-hidden="true"></i>about this course</h2>
                        <div class="main-font fze" style="line-height: 1.8;">{!! html_entity_decode($course->course_description) !!}</div>
                    </div>
                </div>
            @endif

            @unless($programme)
                <div class="alert alert-secondary main-font fze">
                    <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                    Full syllabus, eligibility and fees for this programme are not published on the site yet. Please contact the Council or an affiliated centre for them.
                </div>
            @endunless
        </div>
    </section>
    @section('extracss')
    <style>
        #course-detail {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
        }
        #course-detail .cd-fact {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .08);
            border-radius: .5rem;
            padding: .6rem .8rem;
            height: 100%;
        }
        #course-detail .cd-fact span {
            display: block;
            font-size: .72rem;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: #6c757d;
        }
        #course-detail .cd-fact strong {
            display: block;
            font-size: .95rem;
            line-height: 1.35;
        }
        #course-detail .main-font ul,
        #course-detail .main-font ol {
            padding-left: 20px;
            margin-bottom: 1rem;
        }
        #course-detail .main-font ul li,
        #course-detail .main-font ol li {
            list-style-type: disc;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }
        #course-detail .main-font ol li {
            list-style-type: decimal;
        }
        #course-detail .main-font h1,
        #course-detail .main-font h2,
        #course-detail .main-font h3,
        #course-detail .main-font h4,
        #course-detail .main-font h5,
        #course-detail .main-font h6 {
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }
        #course-detail .main-font p {
            margin-bottom: 1rem;
        }
        #course-detail .main-font a {
            color: {{ brand('primary', '#7a0202') }};
        }
        #course-detail .main-font img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }
        #course-detail .btn { min-height: 44px; }
        @media (max-width: 575.98px) {
            #course-detail .container-fluid { padding: 1rem !important; }
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>
