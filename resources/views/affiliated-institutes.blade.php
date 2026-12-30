{{--
    Affiliated Institutes — public centre locator.

    Replaces the navbar's dead "affiliated institutes" link. Shows only centres
    whose status is active, and only what a prospective student needs to walk in
    or call: name, centre code, place, full address, phone. Nothing about the
    head of the institute and no login email appears here.

    The State dropdown lists only states that actually hold a listed centre, so
    it can never offer a choice that returns nothing. Choosing a state reloads
    the page to fill the District dropdown (plain GET — no JS needed for the
    filter to work).
--}}
<x-DefaultLayout>
    <x-Navbar />
    <section id="affiliated-institutes" class="py-5">
        <div class="container-fluid p-5 pt-0 py-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 py-2 shadow-sm mt-5" style="background-color: {{ brand('primary', '#7a0202') }}; margin-bottom: 4vh;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <h1 class="fw-bold fze-4 second-font text-capitalize mb-0">affiliated institutes</h1>
                                <a href="{{ url('/') }}" class="btn web-btn-2 fze font-500"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
                            </div>
                        </div>
                    </div>

                    {{-- Search / filter --}}
                    <form method="get" action="{{ route('affiliated-institutes') }}" class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-3">
                                    <label for="locator-state" class="form-label text-capitalize fze main-font font-500">state</label>
                                    {{-- No auto-submit on change: in Firefox a
                                         <select> fires change on every arrow
                                         key, so a keyboard user would reload
                                         the page state by state. The Search
                                         button is the only submit. --}}
                                    <select class="form-select shadow-none fze main-font" id="locator-state" name="state">
                                        <option value="">All states</option>
                                        @foreach($states as $stateOption)
                                            <option value="{{ $stateOption }}" @selected($state === $stateOption)>{{ $stateOption }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="locator-district" class="form-label text-capitalize fze main-font font-500">district</label>
                                    <select class="form-select shadow-none fze main-font" id="locator-district" name="district" @disabled(empty($districts))>
                                        <option value="">{{ $state === null ? 'Pick a state, then Search' : (empty($districts) ? 'No district recorded' : 'All districts') }}</option>
                                        @foreach($districts as $districtOption)
                                            <option value="{{ $districtOption }}" @selected($district === $districtOption)>{{ $districtOption }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="locator-q" class="form-label text-capitalize fze main-font font-500">search</label>
                                    <input type="search" class="form-control shadow-none fze main-font" id="locator-q" name="q" value="{{ $q }}" placeholder="Institute name, centre code, city or PIN">
                                </div>
                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn web-btn fze font-500 py-2"><i class="bi bi-search me-1"></i>Search</button>
                                </div>
                            </div>
                            @if($state !== null || $district !== '' || $q !== '')
                                <div class="mt-3">
                                    <a href="{{ route('affiliated-institutes') }}" class="fze main-font text-decoration-none" style="color: {{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-1"></i>Clear all filters</a>
                                </div>
                            @endif
                        </div>
                    </form>

                    <p class="main-font fze mb-3 text-muted">
                        @if($institutes->count() === $totalListed)
                            Showing all {{ $totalListed }} {{ \Illuminate\Support\Str::plural('affiliated institute', $totalListed) }}.
                        @else
                            {{ $institutes->count() }} of {{ $totalListed }} {{ \Illuminate\Support\Str::plural('affiliated institute', $totalListed) }} {{ $institutes->count() === 1 ? 'matches' : 'match' }} your search.
                        @endif
                    </p>

                    {{-- Results --}}
                    <div class="row g-4">
                        @forelse($institutes as $institute)
                            <div class="col-lg-4 col-md-6">
                                <div class="card rounded-2 shadow-sm h-100 p-3 d-flex flex-column" style="background-color: {{ brand('primary', '#7a0202') }}14; border: 1px solid {{ brand('primary', '#7a0202') }}40;">
                                    <div class="d-flex align-items-center mb-3">
                                        @if($institute->institute_logo)
                                            <img src="{{ asset('storage/' . $institute->institute_logo) }}"
                                                 alt=""
                                                 class="rounded-2 border bg-white me-3 flex-shrink-0"
                                                 width="64" height="64"
                                                 loading="lazy"
                                                 onerror="this.onerror=null;this.style.display='none';"
                                                 style="object-fit: contain; padding: 4px;">
                                        @endif
                                        <div>
                                            <h2 class="main-font fw-bold fze mb-1" style="color: {{ brand('primary', '#7a0202') }};">{{ $institute->institute_name }}</h2>
                                            <span class="badge" style="background-color: {{ brand('primary', '#7a0202') }};">{{ $institute->institute_code }}</span>
                                        </div>
                                    </div>

                                    @if($institute->location_line !== '')
                                        <p class="main-font fze mb-2"><i class="bi bi-geo-alt-fill me-2" style="color: {{ brand('primary', '#7a0202') }};"></i>{{ $institute->location_line }}</p>
                                    @endif

                                    @if($institute->institute_address)
                                        <p class="main-font fze text-muted mb-2">{{ $institute->institute_address }}</p>
                                    @endif

                                    @if($institute->institute_phone)
                                        <p class="main-font fze mb-2">
                                            <i class="bi bi-telephone-fill me-2" style="color: {{ brand('primary', '#7a0202') }};"></i>
                                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $institute->institute_phone) }}" class="text-decoration-none" style="color: inherit;">{{ $institute->institute_phone }}</a>
                                        </p>
                                    @endif

                                    {{-- Affiliation period, straight from the centre's own record. --}}
                                    @if($institute->institute_date || $institute->institute_end_date)
                                        <p class="main-font fze text-muted mb-0 mt-auto pt-2">
                                            <i class="bi bi-patch-check me-2" style="color: {{ brand('primary', '#7a0202') }};"></i>
                                            @if($institute->institute_date)
                                                Affiliated since {{ $institute->institute_date->format('M Y') }}
                                            @endif
                                            @if($institute->institute_end_date)
                                                {{ $institute->institute_date ? '·' : '' }} valid to {{ $institute->institute_end_date->format('d M Y') }}
                                            @endif
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body text-center py-5">
                                        @if($totalListed === 0)
                                            <p class="main-font fze-2 text-muted mb-3">No affiliated institute is listed yet.</p>
                                            <a href="{{ route('institute-zone-online-affiliation') }}" class="btn web-btn fze font-500">Apply for affiliation</a>
                                        @else
                                            <p class="main-font fze-2 text-muted mb-3">No affiliated institute matches your search.</p>
                                            <a href="{{ route('affiliated-institutes') }}" class="btn web-btn fze font-500">Show all institutes</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    {{-- Fraud warning: both the council and a walk-in student are
                         protected by saying plainly that only this list counts. --}}
                    <div class="alert mt-4 mb-0 main-font fze" role="note" style="background-color: {{ brand('soft', '#F9EFC8') }}; border: 1px solid {{ brand('primary', '#7a0202') }}40;">
                        <i class="bi bi-shield-exclamation me-2" style="color: {{ brand('primary', '#7a0202') }};"></i>
                        Only the institutes listed on this page are affiliated with {{ config('organization.name.en') }}. If anyone claims affiliation and is not listed here, please
                        <a href="{{ route('contact-us') }}" class="fw-bold" style="color: {{ brand('primary', '#7a0202') }};">tell us</a>
                        before you pay any fee.
                    </div>
                </div>
            </div>
        </div>
    </section>

    @section('extracss')
    <style>
        #affiliated-institutes {
            background-color: {{ brand('soft', '#F9EFC8') }};
            min-height: 100vh;
        }
        #affiliated-institutes .card {
            transition: transform 0.3s ease;
        }
        #affiliated-institutes .row.g-4 .card:hover {
            transform: translateY(-4px);
        }
        /* A finger needs 44px. The site's .btn / .form-select come out around
           38px, so this page sets its own floor rather than inheriting one. */
        #affiliated-institutes .form-select,
        #affiliated-institutes .form-control,
        #affiliated-institutes .btn {
            min-height: 44px;
        }
        #affiliated-institutes a[href^="tel:"] {
            display: inline-block;
            min-height: 44px;
            line-height: 44px;
        }
        @media (max-width: 575.98px) {
            /* p-5 leaves only 264px of content on a 360px phone. */
            #affiliated-institutes > .container-fluid {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
        }
    </style>
    @endsection
    <x-Footer />
</x-DefaultLayout>
