<x-DefaultLayout>
    <x-Navbar />
    <section id="all-courses-listing" class="py-5">
        <div class="container-fluid p-5 pt-0 py-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 py-2 shadow-sm mt-5" style="background-color: {{ brand('primary', '#7a0202') }}; margin-bottom: 4vh;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="fw-bold fze-4 second-font text-capitalize">all trending courses</h2>
                                <a href="{{ url('/') }}" class="btn web-btn-2 fze font-500"><i
                                        class="bi bi-arrow-left me-1"></i>Back to Home</a>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="--bs-gutter-x: 1rem;">
                        @forelse($courses as $course)
                            <div class="col-md-3 mb-3">
                                <div class="card rounded-2 overflow-hidden shadow p-2"
                                    style="height: 55vh; background-color: {{ brand('primary', '#7a0202') }}24; border: 1px solid {{ brand('primary', '#7a0202') }}54;">
                                    <img src="{{ asset('storage/' . $course->course_img) }}"
                                        class="courses-img mb-2 shadow-sm overflow-hidden rounded-2"
                                        alt="{{ $course->course_img_tags }}"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';"
                                        style="height: 35vh; width: 100%; object-fit: cover;">
                                    <div class="card-body px-2 py-1 text-center" style="background-color: #fff3e3;">
                                        <h6 class="main-font fw-bold fze text-capitalize mb-1" style="color: {{ brand('primary', '#7a0202') }};">
                                            {{ $course->course_img_tags }}</h6>
                                    </div>
                                    <div class="card-body d-flex align-items-center rounded-2 w-100"
                                        style="background-color: {{ brand('primary', '#7a0202') }};">
                                        <a href="{{ route('course-detail', $course->id) }}"
                                            class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 me-1">Explore</a>
                                        <a href="{{ route('online-application') }}"
                                            class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-50 ms-1">Apply
                                            Now</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-md-3 mb-3">
                                <div class="card rounded-2 overflow-hidden shadow p-2"
                                    style="height: 55vh; background-color: {{ brand('primary', '#7a0202') }}24; border: 1px solid {{ brand('primary', '#7a0202') }}54;">
                                    <img src="{{ asset('assets/images/placeholder.jpg') }}"
                                        class="courses-img mb-2 shadow-sm overflow-hidden rounded-2" alt="No course"
                                        style="height: 35vh; width: 100%; object-fit: cover;">
                                    <div class="card-body px-2 py-1 text-center" style="background-color: #fff3e3;">
                                        <h6 class="main-font fw-bold fze text-capitalize mb-1" style="color: {{ brand('primary', '#7a0202') }};">
                                            No courses available</h6>
                                    </div>
                                    <div class="card-body d-flex align-items-center rounded-2 w-100"
                                        style="background-color: {{ brand('primary', '#7a0202') }};">
                                        <span
                                            class="btn shadow-none web-btn-2 rounded-2 fze font-500 w-100 text-center">No
                                            courses available</span>
                                    </div>
                                </div>
                            </div>
                        @endforelse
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

            #all-courses-listing .courses-img {
                height: 35vh;
                width: 100%;
                object-fit: cover;
            }
        </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>
