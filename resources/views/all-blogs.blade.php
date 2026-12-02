<x-DefaultLayout>
    <x-Navbar />
    <section id="all-blogs-listing" class="py-5">
        <div class="container-fluid p-5 pt-0 py-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 py-2 shadow-sm mt-5" style="background-color: {{ brand('primary', '#7a0202') }}; margin-bottom: 4vh;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="fw-bold fze-4 second-font text-capitalize">all blogs</h2>
                                <a href="{{ url('/') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4" style="--bs-gutter-x: 1.5rem;">
                        @forelse($blogs as $blog)
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('blog-detail', $blog->id) }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm mx-2 rounded-2 overflow-hidden h-100" style="background-color: #fff3e3;">
                                    <img src="{{ asset('storage/' . $blog->blog_image) }}" class="card-img-top blogs-img" alt="{{ $blog->blog_title }}" title="{{ $blog->blog_content }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';" style="height: 30vh; width: 100%; object-fit: cover;">
                                    <div class="card-body">
                                        <h5 class="card-title font-500 main-font text-capitalize text-truncate" style="color: {{ brand('primary', '#7a0202') }};">{{ $blog->blog_title }}</h5>
                                        <p class="card-text main-font text-capitalize">{{ $blog->truncated_text }}</p>
                                    </div>
                                    <div class="card-footer">
                                        <small class="opacity-50 main-font">{{ $blog->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @empty
                        <div class="col-12 text-center">
                            <p class="main-font fze-2 text-muted py-5">No blogs found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #all-blogs-listing {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
        }
        #all-blogs-listing .card {
            transition: transform 0.3s ease;
        }
        #all-blogs-listing .card:hover {
            transform: translateY(-5px);
        }
        #all-blogs-listing .blogs-img {
            height: 30vh;
            width: 100%;
            object-fit: cover;
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>