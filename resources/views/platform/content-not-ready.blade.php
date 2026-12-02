<x-DefaultLayout :subheading="$label">
    <main id="main-content" style="background: {{ brand('soft', '#F9EFC8') }};">
        <section class="container py-5" style="min-height: 55vh;">
            <div class="mx-auto text-center p-4 p-md-5 bg-white rounded-4 shadow-sm" style="max-width: 640px;">
                <i class="bi bi-pencil-square" style="font-size: 2.6rem; color: {{ brand('primary', '#7A0202') }};" aria-hidden="true"></i>
                <h1 class="main-font fw-bold mt-3 mb-2" style="color: {{ brand('primary', '#7A0202') }}; font-size: 1.7rem;">{{ $label }}</h1>
                <p class="main-font mb-4">{{ config('organization.name.en') }} is preparing this page. Please check back soon.</p>
                @php($info = $adminInfo ?? null)
                @if(($info->email ?? null) || ($info->phone ?? null))
                    <p class="main-font small text-muted mb-4">For any question meanwhile: {{ collect([$info->phone ?? null, $info->email ?? null])->filter()->implode(' · ') }}</p>
                @endif
                <a href="{{ url('/') }}" class="btn px-4 py-2 fw-semibold" style="background: {{ brand('primary', '#7A0202') }}; color: {{ brand('accent', '#FBD13A') }};">Go to the home page</a>
            </div>
        </section>
    </main>
</x-DefaultLayout>
