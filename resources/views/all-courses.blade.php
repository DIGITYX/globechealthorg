{{--
    All Courses — the public catalogue.

    Top: the hand-picked "trending" cards from course_contents, unchanged.
    Below: every course in create_courses, searchable by keyword and
    filterable by department and duration. The filter options are built from
    the courses themselves, so a dropdown can never offer a choice that
    returns nothing, and the duration facet is the same one the department
    pages use (CreateCourse::DURATION_FACET).

    The filter is on duration ALONE. It used to fall back to the NSQF level,
    which quietly dropped the 28 levelled courses out of their own bucket -
    "6 Months" returned 26 of 45. The level is still printed beside the
    duration (CreateCourse::durationLabel), just not filtered on.
--}}
<x-DefaultLayout>
    <x-Navbar />
    <section id="all-courses-listing" class="py-5">
        <div class="container-fluid p-5 pt-0 py-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 py-2 shadow-sm mt-5" style="background-color: {{ brand('primary', '#7a0202') }}; margin-bottom: 4vh;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <h1 class="fw-bold fze-4 second-font text-capitalize mb-0">all courses</h1>
                                <a href="{{ url('/') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
                            </div>
                        </div>
                    </div>

                    {{-- Featured / trending cards --}}
                    @if($featured->isNotEmpty())
                        <h2 class="fw-bold fze-2 second-font text-capitalize mb-3" style="color: {{ brand('primary', '#7a0202') }};">trending courses</h2>
                        <div class="row mb-5" style="--bs-gutter-x: 1rem;">
                            @foreach($featured as $course)
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <div class="card rounded-2 overflow-hidden shadow p-2 h-100"
                                        style="background-color: {{ brand('primary', '#7a0202') }}24; border: 1px solid {{ brand('primary', '#7a0202') }}54;">
                                        <img src="{{ asset('storage/' . $course->cardImage) }}"
                                            class="courses-img mb-2 shadow-sm overflow-hidden rounded-2"
                                            alt="{{ $course->heading }}"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';">
                                        <div class="card-body px-2 py-2 text-center flex-grow-1" style="background-color: #fff3e3;">
                                            <h3 class="main-font fw-bold fze text-capitalize mb-1" style="color: {{ brand('primary', '#7a0202') }};">
                                                {{ $course->heading }}</h3>
                                            @if($course->academicCourse)
                                                <p class="main-font mb-0 text-muted" style="font-size: .8rem;">
                                                    {{ $course->academicCourse->durationLabel }}
                                                    @if($course->academicCourse->choose_eligibility)
                                                        &middot; {{ $course->academicCourse->choose_eligibility }}
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                        <div class="card-body d-flex align-items-center rounded-2 w-100"
                                            style="background-color: {{ brand('primary', '#7a0202') }};">
                                            <a href="{{ route('course-detail', $course->id) }}"
                                                class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 me-1">Explore</a>
                                            <a href="{{ route('online-application') }}@if($course->academicCourse)?department={{ urlencode((string) $course->academicCourse->department) }}&course={{ urlencode((string) $course->academicCourse->academic_course_name) }}@endif"
                                                class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 ms-1">Apply Now</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Searchable catalogue --}}
                    <h2 class="fw-bold fze-2 second-font text-capitalize mb-3" style="color: {{ brand('primary', '#7a0202') }};">course catalogue</h2>

                    <form method="get" action="{{ route('all-courses') }}" class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label for="course-q" class="form-label text-capitalize fze main-font font-500">search</label>
                                    <input type="search" class="form-control shadow-none fze main-font" id="course-q" name="q" value="{{ $q }}" placeholder="Course name, short name or subject">
                                </div>
                                <div class="col-md-4">
                                    <label for="course-department" class="form-label text-capitalize fze main-font font-500">department</label>
                                    <select class="form-select shadow-none fze main-font" id="course-department" name="department">
                                        <option value="">All departments</option>
                                        @foreach($departments as $departmentOption)
                                            <option value="{{ $departmentOption }}" @selected($department === $departmentOption)>{{ $departmentOption }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="course-duration" class="form-label text-capitalize fze main-font font-500">duration</label>
                                    <select class="form-select shadow-none fze main-font" id="course-duration" name="duration">
                                        <option value="">Any length</option>
                                        @foreach($durations as $durationOption)
                                            <option value="{{ $durationOption }}" @selected($duration === $durationOption)>{{ $durationOption }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn web-btn fze font-500 py-2"><i class="bi bi-search me-1"></i>Search</button>
                                </div>
                            </div>
                            @if($q !== '' || $department !== '' || $duration !== '')
                                <div class="mt-3">
                                    <a href="{{ route('all-courses') }}" class="fze main-font text-decoration-none" style="color: {{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-1"></i>Clear all filters</a>
                                </div>
                            @endif
                        </div>
                    </form>

                    <p class="main-font fze mb-3 text-muted">
                        @if($courses->count() === $totalCourses)
                            Showing all {{ $totalCourses }} {{ \Illuminate\Support\Str::plural('course', $totalCourses) }}.
                        @else
                            {{ $courses->count() }} of {{ $totalCourses }} courses {{ $courses->count() === 1 ? 'matches' : 'match' }} your search.
                        @endif
                    </p>

                    <div class="table-responsive bg-white rounded-2 shadow-sm">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr style="background-color: {{ brand('primary', '#7a0202') }}1f;">
                                    <th scope="col" class="text-capitalize main-font fze">course name</th>
                                    <th scope="col" class="text-capitalize main-font fze col-secondary">department</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">duration / level</th>
                                    <th scope="col" class="text-capitalize main-font fze col-secondary">eligibility</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    @php $slug = \Illuminate\Support\Str::slug($course->academic_course_name) ?: 'course'; @endphp
                                    <tr>
                                        <td class="main-font fze">
                                            <a href="{{ route('programme-detail', [$course->id, $slug]) }}" class="text-reset fw-bold">{{ $course->academic_course_name }}</a>
                                            @if($course->academic_course_short_name)
                                                <div class="text-muted">{{ $course->academic_course_short_name }}</div>
                                            @endif
                                            <div class="text-muted only-phone">{{ $course->department }}</div>
                                        </td>
                                        <td class="main-font fze col-secondary">{{ $course->department }}</td>
                                        <td class="main-font fze text-center">{{ $course->durationLabel }}</td>
                                        <td class="main-font fze col-secondary">{{ $course->choose_eligibility }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('programme-detail', [$course->id, $slug]) }}" class="btn btn-sm web-btn fze font-500 mb-1">Details</a>
                                            <a href="{{ route('online-application') }}?department={{ urlencode($course->department) }}&course={{ urlencode($course->academic_course_name) }}" class="btn btn-sm web-btn fze font-500 mb-1">Apply</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <p class="main-font fze-2 text-muted mb-3">No course matches your search.</p>
                                            <a href="{{ route('all-courses') }}" class="btn web-btn fze font-500">Show all courses</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
        <style>
            #all-courses-listing {
                background-color: {{ brand('soft', '#F9EFC8') }};
                min-height: 100vh;
            }

            /* The whole poster, never a cropped one: they are artwork in many shapes. */
            #all-courses-listing .courses-img {
                height: 30vh;
                width: 100%;
                object-fit: contain;
                background-color: #fff;
            }

            /* A finger needs 44px; the shared .btn / .form-select come out near 38. */
            #all-courses-listing .form-select,
            #all-courses-listing .form-control,
            #all-courses-listing form .btn {
                min-height: 44px;
            }

            /* The department is repeated under the course name on a phone,
               where its own column is dropped. */
            #all-courses-listing .only-phone {
                display: none;
            }

            @media (max-width: 767.98px) {
                /* Drop the two secondary columns so course name, length and
                   the buttons fit a 360px screen without sideways scrolling. */
                #all-courses-listing .col-secondary {
                    display: none;
                }

                #all-courses-listing .only-phone {
                    display: block;
                }
            }

            @media (max-width: 575.98px) {
                #all-courses-listing > .container-fluid {
                    padding-left: 1rem !important;
                    padding-right: 1rem !important;
                }
            }
        </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>
