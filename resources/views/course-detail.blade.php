@section('pagemeta')
    {{-- SEO meta tags — course_img_tags is keyword/alt-tag data for search engines, not page copy --}}
    <meta name="description" content="{{ \Illuminate\Support\Str::of(strip_tags(html_entity_decode($course->course_description ?: $course->about_course)))->limit(160) }}">
    <meta name="keywords" content="{{ $course->course_img_tags }}">
    <meta property="og:title" content="{{ $course->course_img_tags }} | {{ config('app.name') }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('storage/' . $course->course_img) }}">
    <meta property="og:url" content="{{ url()->current() }}">
@endsection
<x-DefaultLayout>
    <x-Navbar />
    <section id="course-detail" class="py-5">
        <div class="container-fluid p-5">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold fze-4 second-font text-capitalize">course details</h2>
                        <a href="{{ route('all-courses') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1"></i>Back to Courses</a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-lg overflow-hidden">
                <div class="row g-0 align-items-stretch">
                    <div class="col-md-6 d-flex align-items-center">
                        <img src="{{ asset('storage/' . $course->course_img) }}" class="w-100" alt="{{ $course->course_img_tags }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';" style="object-fit: contain; max-height: 350px;">
                    </div>
                    <div class="col-md-6 d-flex align-items-center" style="background-color: #fff3e3;">
                        <div class="card-body p-5">
                            <h3 class="main-font fw-bold fze-3 text-capitalize mb-3">about the course</h3>
                            <div class="mb-4" style="height: 4px; width: 80px; background-color: {{ brand('primary', '#7a0202') }};"></div>
                            <p class="main-font fze-1 mb-4" style="line-height: 1.8;">{{ $course->about_course }}</p>
                            <div class="d-flex gap-3">
                                <a href="{{ route('online-application') }}" class="btn web-btn-3 fze-1 font-500 rounded-2 shadow-sm px-4"><i class="bi bi-pencil-square me-1"></i>Apply Now</a>
                                <a href="{{ url('/') }}" class="btn web-btn-2 fze-1 font-500 rounded-2 shadow-sm px-4"><i class="bi bi-house me-1"></i>Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($course->course_description)
            <div class="card border-0 shadow-sm mt-4" style="background-color: #fff3e3;">
                <div class="card-body p-4">
                    <h4 class="main-font fw-bold fze-2 text-capitalize mb-3"><i class="bi bi-info-circle me-2"></i>About This Course</h4>
                    <div class="main-font fze" style="line-height: 1.8;">{!! html_entity_decode($course->course_description) !!}</div>
                </div>
            </div>
            @elseif($course->about_course)
            <div class="card border-0 shadow-sm mt-4" style="background-color: #fff3e3;">
                <div class="card-body p-4">
                    <h4 class="main-font fw-bold fze-2 text-capitalize mb-3"><i class="bi bi-info-circle me-2"></i>About This Course</h4>
                    <p class="main-font fze" style="line-height: 1.8;">{{ $course->about_course }}</p>
                </div>
            </div>
            @endif
        </div>
    </section>
    @section('extracss')
    <style>
        #course-detail {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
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
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>