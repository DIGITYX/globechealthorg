<x-DefaultLayout>
    <x-Navbar />
    <section id="all-partners-listing" class="py-5">
        <div class="container-fluid p-5 pt-0 py-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 py-2 shadow-sm mt-5" style="background-color: {{ brand('primary', '#7a0202') }}; margin-bottom: 4vh;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="fw-bold fze-4 second-font text-capitalize">our training and placement partners</h2>
                                <a href="{{ url('/') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4" style="--bs-gutter-x: 1.5rem;">
                        @forelse($partners as $partner)
                        <div class="col-md-3 mb-3">
                            <div class="card rounded-2 overflow-hidden shadow p-3 h-100" style="background-color: {{ brand('primary', '#7a0202') }}24; border: 1px solid {{ brand('primary', '#7a0202') }}54;">
                                <div class="card-body text-center d-flex flex-column justify-content-center" style="min-height: 25vh;">
                                    <img src="{{ asset('storage/' . $partner->partner_img) }}" alt="{{ $partner->partner_name }}" class="rounded-2 shadow-sm mx-auto partner-logo" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.jpg') }}';" style="height: 18vh; width: 100%; object-fit: contain;">
                                    <h6 class="main-font fze text-center mt-3 text-capitalize fw-bold mb-0" style="color: {{ brand('primary', '#7a0202') }};">{{ $partner->partner_name }}</h6>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center">
                            <p class="main-font fze-2 text-muted py-5">No partners found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #all-partners-listing {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
        }
        #all-partners-listing .card {
            transition: transform 0.3s ease;
        }
        #all-partners-listing .card:hover {
            transform: translateY(-5px);
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>