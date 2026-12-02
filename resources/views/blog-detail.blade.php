<x-DefaultLayout>
    <x-Navbar />
    <section id="blog-detail" class="py-5">
        <div class="container-fluid p-5">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold fze-4 second-font text-capitalize text-white">{{ $blog->blog_title }}</h2>
                        <a href="{{ route('blogs-listing') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1"></i>Back to Blogs</a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-lg overflow-hidden" style="background-color: #fff3e3;">
                <img src="{{ asset('storage/' . $blog->blog_image) }}" class="card-img-top w-100" alt="{{ $blog->blog_title }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';" style="height: 50vh; object-fit: cover;">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="main-font opacity-50">{{ $blog->created_at->diffForHumans() }}</small>
                    </div>
                    <div class="main-font fze" style="line-height: 1.8;">{!! $blog->blog_content !!}</div>
                </div>
            </div>

            @if($relatedBlogs->count() > 0)
            <div class="mt-5">
                <h3 class="fw-bold fze-3 main-font text-capitalize mb-4" style="color: {{ brand('primary', '#7a0202') }};">related blogs</h3>
                <div class="row g-4" style="--bs-gutter-x: 1.5rem;">
                    @foreach($relatedBlogs as $related)
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('blog-detail', $related->id) }}" class="text-decoration-none">
                            <div class="card border-0 shadow-sm rounded-2 overflow-hidden h-100" style="background-color: #fff3e3;">
                                <img src="{{ asset('storage/' . $related->blog_image) }}" class="card-img-top" alt="{{ $related->blog_title }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';" style="height: 20vh; width: 100%; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="card-title font-500 main-font text-capitalize text-truncate" style="color: {{ brand('primary', '#7a0202') }};">{{ $related->blog_title }}</h6>
                                    <small class="main-font opacity-50">{{ $related->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
    @section('extracss')
    <style>
        #blog-detail {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
        }
        #blog-detail .main-font ul,
        #blog-detail .main-font ol {
            padding-left: 20px;
            margin-bottom: 1rem;
        }
        #blog-detail .main-font ul li,
        #blog-detail .main-font ol li {
            list-style-type: disc;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }
        #blog-detail .main-font ol li {
            list-style-type: decimal;
        }
        #blog-detail .main-font h1,
        #blog-detail .main-font h2,
        #blog-detail .main-font h3,
        #blog-detail .main-font h4,
        #blog-detail .main-font h5,
        #blog-detail .main-font h6 {
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            color: {{ brand('primary', '#7a0202') }};
        }
        #blog-detail .main-font p {
            margin-bottom: 1rem;
        }
        #blog-detail .main-font a {
            color: {{ brand('primary', '#7a0202') }};
        }
        #blog-detail .main-font img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>