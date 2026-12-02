<x-DefaultLayout subheading="My Progress">
    <main id="my-prog">
        <section class="mp-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="mp-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="mp-head-img" width="1800" height="360">
                    <div class="mp-head-title">MY PROGRESS</div>
                </div>
                <x-student-bar />
                <p class="small text-muted mb-3"><i class="bi bi-mortarboard me-1"></i>{{ $r['profile']['course'] ?? '' }}@if(!empty($r['profile']['session'])) · {{ $r['profile']['session'] }}@endif</p>
                @include('performance._report')
            </div></div>
        </section>
    </main>
    @section('extracss')
    <style>
        #my-prog { background: {{ brand('primary', '#7a0202') }}21; }
        #my-prog .mp-wrap { padding: 2.5rem clamp(12px, 4vw, 72px); }
        #my-prog .mp-head { text-align: center; margin-bottom: 18px; }
        #my-prog .mp-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
        #my-prog .mp-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
        #my-prog .pf-box, #my-prog .pf-k { background: #fffdf6; }
        @media (max-width: 767.98px) { #my-prog .mp-wrap { padding: 1rem; } }
    </style>
    @endsection
</x-DefaultLayout>
