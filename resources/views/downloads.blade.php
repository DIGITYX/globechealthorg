@section('pagemeta')
    <meta name="description" content="Prospectus, admission forms, examination forms, circulars and policies published by {{ config('app.name') }}.">
    <link rel="canonical" href="{{ route('downloads') }}">
@endsection
<x-DefaultLayout subheading="Downloads">
    <x-Navbar />
    <section id="downloads" class="py-5">
        <div class="container-fluid px-3 px-md-5 py-4">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <h1 class="fw-bold fze-4 second-font text-capitalize mb-0">downloads</h1>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <p class="main-font fze mb-0">
                        Everything the Council publishes for students and study centres, in one place.
                        Only files put here by the Council office are genuine &mdash; if a file reached you
                        from anywhere else, check it here first, and
                        <a href="{{ route('report-fraud') }}">tell us</a> if it does not appear.
                    </p>
                </div>
            </div>

            @forelse($groups as $category => $files)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h2 class="main-font fw-bold fze-2 mb-1">{{ $category }}</h2>
                        <div class="mb-3" style="height: 3px; width: 60px; background-color: {{ brand('primary', '#7a0202') }};"></div>
                        <div class="list-group list-group-flush">
                            @foreach($files as $file)
                                <div class="list-group-item px-0 d-flex flex-wrap gap-3 justify-content-between align-items-start">
                                    <div>
                                        <div class="main-font fze-1 font-500">{{ $file->title }}</div>
                                        @if($file->description)
                                            <div class="small text-muted main-font">{{ $file->description }}</div>
                                        @endif
                                        <div class="small text-muted main-font">
                                            {{ $file->kind() }}@if($file->sizeText()) &middot; {{ $file->sizeText() }}@endif
                                            &middot; published {{ $file->created_at?->timezone('Asia/Kolkata')->format('d M Y') }}
                                        </div>
                                    </div>
                                    <a href="{{ route('download-file', $file->id) }}"
                                       class="btn web-btn-3 fze font-500 rounded-2 px-3 text-nowrap">
                                        <i class="bi bi-download me-1"></i>Download
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <p class="main-font fze mb-2">The Council has not published any files here yet.</p>
                        <a href="{{ route('contact-us') }}" class="btn web-btn-2 fze font-500 px-4">Ask the office for a form</a>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
    <x-Footer />
</x-DefaultLayout>
