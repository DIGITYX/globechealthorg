<x-DefaultLayout>
    <section id="blogs-listing" class="py-5">
        <div class="container-fluid p-5">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold fze-4 second-font text-capitalize text-white">all blogs</h2>
                        <a href="{{ url('/') }}" class="btn web-btn-2 fze font-500">Back to Home</a>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse($blogs as $blog)
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm mx-2 rounded-2 overflow-hidden h-100" style="background-color: #fff3e3;">
                        <img src="{{ asset('storage/' . $blog->blog_image) }}" class="card-img-top blogs-img" alt="{{ $blog->blog_title }}" title="{{ $blog->blog_content }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';" style="height: 30vh; width: 100%; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title font-500 main-font text-capitalize text-truncate">{{ $blog->blog_title }}</h5>
                            <p class="card-text main-font text-capitalize">{{ $blog->truncated_text }}</p>
                        </div>
                        <div class="card-footer">
                            <small class="opacity-50 main-font">Last updated {{ $blog->updated_at ? $blog->updated_at->diffForHumans() : 'recently' }}</small>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="main-font fze">No blogs found.</p>
                </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $blogs->links() }}
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #blogs-listing {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
        }
    </style>
    @endsection
</x-DefaultLayout>
