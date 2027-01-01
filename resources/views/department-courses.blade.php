@php
    // NIOS courses keep NIOS's own fee, so the international column is not just
    // blank for them - it is not there at all. See App\Support\IntlFee.
    $intlApplies = \App\Support\IntlFee::appliesTo($departmentRow->academic_department_name);
@endphp
@section('pagemeta')
    {{-- SEO meta tags — never rendered as page copy --}}
    <meta name="description" content="Courses offered by the {{ $departmentRow->academic_department_name }} department — durations, eligibility, fees and online admission.">
    <meta property="og:title" content="{{ $departmentRow->academic_department_name }} | {{ config('app.name') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
@endsection
<x-DefaultLayout>
    <x-Navbar />
    <section id="department-courses" class="py-5">
        <div class="container-fluid p-5">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold fze-4 second-font text-capitalize">{{ $departmentRow->academic_department_name }}</h2>
                        <a href="{{ route('all-courses') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1"></i>Back to Courses</a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow bg-light w-100 mb-4">
                <div class="card-body">
                    {{-- Course-duration filter — same select styling as the admin view-course screen --}}
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-md-4">
                            <form method="GET" action="{{ route('department-courses', $departmentRow->academic_department_name) }}" id="duration-filter-form">
                                <select class="form-select shadow-none fze main-font text-capitalize" id="duration-filter" name="duration" style="max-width: 260px;">
                                    <option value="">All Durations / Levels</option>
                                    @forelse($durations as $d)
                                        <option value="{{ $d }}" @selected($d === $duration)>{{ $d }}</option>
                                    @empty
                                        <option value="">No durations available</option>
                                    @endforelse
                                </select>
                                <noscript><button type="submit" class="btn web-btn-2 fze font-500">Filter</button></noscript>
                            </form>
                        </div>
                        <div class="col-md-4 ms-auto">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 shadow-none fze"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0 shadow-none fze main-font" id="course-search" placeholder="Search course..." autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-capitalize main-font fze text-center">sl. no.</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">course name</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">short name</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">eligibility</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">duration / level</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">duration (hours)</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">semester/year</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">semester/year count</th>
                                    <th scope="col" class="text-capitalize main-font fze text-center">total fees</th>
                                    @if($intlApplies)
                                    <th scope="col" class="text-capitalize main-font fze text-center">total fees<br><span class="text-lowercase fw-normal">(international students)</span></th>
                                    @endif
                                    <th scope="col" class="text-capitalize main-font fze text-center">action</th>
                                </tr>
                            </thead>
                            <tbody id="department-courses-table">
                                @forelse($courses as $course)
                                    <tr>
                                        <th scope="row" class="text-capitalize main-font fze text-center">{{ $loop->iteration }}</th>
                                        <td class="text-capitalize main-font fze text-center"><a href="{{ route('programme-detail', [$course->id, \Illuminate\Support\Str::slug($course->academic_course_name) ?: 'course']) }}" class="text-reset">{{ $course->academic_course_name }}</a></td>
                                        <td class="text-capitalize main-font fze text-center">{{ $course->academic_course_short_name }}</td>
                                        <td class="text-capitalize main-font fze text-center">{{ $course->choose_eligibility }}</td>
                                        <td class="text-capitalize main-font fze text-center">{{ $course->course_level ?: $course->choose_duration }}</td>
                                        <td class="text-capitalize main-font fze text-center">{{ $course->course_hours ?: '—' }}</td>
                                        <td class="text-capitalize main-font fze text-center">{{ $course->choose_sem_or_year }}</td>
                                        <td class="text-capitalize main-font fze text-center">{{ $course->choose_sem_or_year_count }}</td>
                                        <td class="text-capitalize main-font fze text-center">₹{{ number_format((float) $course->academic_total_fees, 2) }}</td>
                                        @if($intlApplies)
                                        <td class="text-capitalize main-font fze text-center">{{ \App\Support\IntlFee::forCourse($course) ?: '—' }}</td>
                                        @endif
                                        <td class="text-capitalize main-font fze text-center text-nowrap">
                                            <a href="{{ route('programme-detail', [$course->id, \Illuminate\Support\Str::slug($course->academic_course_name) ?: 'course']) }}"
                                                class="btn btn-outline-secondary shadow-none fze font-500 me-1">Details</a>
                                            <a href="{{ route('online-application') }}?department={{ urlencode($course->department) }}&course={{ urlencode($course->academic_course_name) }}"
                                                class="btn btn-primary shadow-none border-0 fze font-500">Apply Now</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $intlApplies ? 11 : 10 }}" class="text-capitalize main-font fze text-center">
                                            {{ $duration ? 'No courses found for the selected duration.' : 'No courses available for this department.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($intlApplies)
                        <p class="small text-muted main-font mt-3 mb-0">{{ \App\Support\IntlFee::note() }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @section('extrajs')
    <script>
        // Auto-submit the duration filter on change (no page reload jank)
        $(document).ready(function() {
            $('#duration-filter').on('change', function() {
                $('#duration-filter-form').submit();
            });

            // Live course search — filters table rows as you type
            $('#course-search').on('input', function() {
                var q = $(this).val().trim().toLowerCase();
                $('#department-courses-table tr').each(function() {
                    var $row = $(this);
                    if ($row.find('td[colspan]').length) return; // keep empty-state row as is
                    $row.toggle($row.text().toLowerCase().indexOf(q) !== -1);
                });
            });
        });
    </script>
    @endsection
    <x-Footer />
</x-DefaultLayout>
