@php
    $canonical = route('study-notes');
@endphp
@section('pagemeta')
    <meta name="description" content="Self-study notes for allied healthcare and paramedical subjects – {{ $subjects->count() }} subjects written to international standards, with AI video and audio lectures and PDF notes for admitted students.">
    <meta property="og:title" content="Study notes | {{ config('app.name') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <link rel="canonical" href="{{ $canonical }}">
    {{-- Built in a raw PHP block, not in the echo: Laravel's own @context directive eats a
         literal '@context' written inside {!! !!} and the key comes out as
         compiled PHP. See the blade-traps note. --}}
    @php
        $ld = [
            '@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Study notes',
            'itemListElement' => $subjects->values()->map(fn ($s, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => route('study-notes.show', $s->slug), 'name' => $s->title])->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection
<x-DefaultLayout subheading="Study Notes">
    <x-Navbar />
    <section id="study-notes" class="py-5">
        <div class="container-fluid px-3 px-md-5 py-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h1 class="main-font fw-bold fze-3 mb-1">Study notes</h1>
                    <div class="mb-3" style="height: 4px; width: 80px; background-color: {{ brand('primary', '#7a0202') }};"></div>
                    <p class="mb-0">Full self-study notes for our programmes, written to international standards with India-specific guidance. Each unit comes with an AI video lecture, an audio lecture, a PDF and self-test questions. Below is the outline of each subject; the notes open in <strong>My Learning</strong> after admission.</p>
                </div>
            </div>
            <div class="row g-3">
                @foreach($subjects as $s)
                    <div class="col-md-6 col-xl-4">
                        <a class="sn-card" href="{{ route('study-notes.show', $s->slug) }}">
                            <strong>{{ $s->title }}</strong>
                            <span>{{ $s->units->count() }} units · about {{ round($s->words / 130 / 60, 1) }} h of reading{{ $s->audio_sec ? ' · ' . round($s->audio_sec / 3600, 1) . ' h of lectures' : '' }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #study-notes .sn-card { display: block; height: 100%; border: 1px solid #e6d9d9; border-left: 5px solid {{ brand('primary', '#7a0202') }}; border-radius: 10px; background: #fff; padding: 14px 16px; text-decoration: none; color: #2b1a1a; }
        #study-notes .sn-card:hover, #study-notes .sn-card:focus-visible { box-shadow: 0 4px 14px rgba(122, 2, 2, .12); outline: none; }
        #study-notes .sn-card strong { display: block; font-size: 17px; margin-bottom: 4px; }
        #study-notes .sn-card span { font-size: 13px; color: #6c5a5a; }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>
