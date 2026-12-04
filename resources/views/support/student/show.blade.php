<x-DefaultLayout subheading="Help & Support">
    <main id="hd-student" style="background: {{ brand('primary', '#7a0202') }}21;">
        <section style="padding: 2.5rem clamp(12px, 4vw, 72px);">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-center mb-3">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="d-block mx-auto" style="width:100%;max-width:560px;height:auto" width="1800" height="360">
                    <div class="d-inline-block mt-2 fw-bold px-3 py-1" style="background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-size:18px">HELP &amp; SUPPORT</div>
                </div>
                <x-student-bar />
                @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
                @if(session('failed'))<div class="alert alert-danger" role="alert">{{ session('failed') }}</div>@endif
                @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
                @include('support._thread')
            </div></div>
        </section>
    </main>
    @include('support._style')
</x-DefaultLayout>
