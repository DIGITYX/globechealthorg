<x-DefaultLayout>
    <x-Navbar />
    <section id="career-path-detail">
        <div class="container-fluid p-5">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold fze-4 second-font text-capitalize text-white">{{ $careerPath->title }}</h2>
                        <a href="{{ url('/') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-lg overflow-hidden" style="background-color: #fff3e3;">
                <div class="card-body p-4">
                    <div class="main-font fze" style="line-height: 1.8;">{!! $careerPath->content !!}</div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #career-path-detail {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
            padding-top: 175px;
        }
        #career-path-detail .main-font ul,
        #career-path-detail .main-font ol {
            padding-left: 20px;
            margin-bottom: 1rem;
        }
        #career-path-detail .main-font ul li {
            list-style-type: disc;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }
        #career-path-detail .main-font ol li {
            list-style-type: decimal;
        }
        #career-path-detail .main-font h1,
        #career-path-detail .main-font h2,
        #career-path-detail .main-font h3,
        #career-path-detail .main-font h4,
        #career-path-detail .main-font h5,
        #career-path-detail .main-font h6 {
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            color: {{ brand('primary', '#7a0202') }};
        }
        #career-path-detail .main-font p {
            margin-bottom: 1rem;
        }
        #career-path-detail .main-font a {
            color: {{ brand('primary', '#7a0202') }};
        }
        #career-path-detail .main-font img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>
