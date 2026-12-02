<x-DefaultLayout subheading="Popular Stories — Videos">
    <x-Navbar />
    @php
        $cats = \App\Support\YoutubeChannel::CATEGORIES;
        $counts = $stories->countBy('category');
        $shorts = $counts['shorts'] ?? 0;
        $ld = [
            '@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => ('' . org_name('Globe Allied Healthcare Skill Council') . ' — videos'),
            'itemListElement' => $stories->filter(fn ($v) => $v['id'] && $v['date'])->values()->map(fn ($v, $i) => array_filter([
                '@type' => 'VideoObject', 'position' => $i + 1, 'name' => $v['title'],
                'description' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $v['description'])) ?: $v['title'], 300),
                'thumbnailUrl' => [$v['thumb_hq']], 'uploadDate' => $v['date']->toDateString(),
                'duration' => $v['iso_duration'], 'embedUrl' => 'https://www.youtube.com/embed/' . $v['id'], 'contentUrl' => $v['url'],
            ]))->all(),
        ];
    @endphp

    <main id="yt-page">
        <header class="ytg-hero">
            <div class="ytg-wrap">
                <p class="ytg-eyebrow"><i class="fa-brands fa-youtube me-1"></i>Our YouTube channel</p>
                <h1 class="ytg-h1">Popular Stories</h1>
                <p class="ytg-sub">Classes, practical training, course guides and campus moments from {{ org_name('Globe Allied Healthcare Skill Council') }}.</p>
                <div class="ytg-stats">
                    <span><strong>{{ $stories->count() - $shorts }}</strong> videos</span>
                    <span><strong>{{ $shorts }}</strong> shorts</span>
                    <a href="{{ \App\Support\YoutubeChannel::CHANNEL_URL }}?sub_confirmation=1" target="_blank" rel="noopener" class="ytg-subscribe"><i class="fa-brands fa-youtube me-1"></i>Subscribe</a>
                </div>
            </div>
        </header>

        <div class="ytg-bar">
            <div class="ytg-wrap ytg-bar-in">
                <div class="ytg-chips" role="group" aria-label="Filter videos">
                    <button type="button" class="ytg-chip on" data-filter="all" aria-pressed="true">All <span>{{ $stories->count() }}</span></button>
                    @foreach($cats as $key => $label)
                        @if($counts[$key] ?? 0)
                        <button type="button" class="ytg-chip" data-filter="{{ $key }}" aria-pressed="false">{{ $label }} <span>{{ $counts[$key] }}</span></button>
                        @endif
                    @endforeach
                </div>
                <label class="ytg-search">
                    <span class="visually-hidden">Search videos</span>
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" id="ytg-q" placeholder="Search videos, e.g. DMLT" autocomplete="off">
                </label>
            </div>
        </div>

        <section class="ytg-wrap ytg-list" aria-live="polite">
            @if($stories->isEmpty())
                <p class="ytg-empty">Videos will appear here soon. Meanwhile, visit our <a href="{{ \App\Support\YoutubeChannel::CHANNEL_URL }}" target="_blank" rel="noopener">YouTube channel</a>.</p>
            @else
            <div class="ytg-grid" id="ytg-grid">
                @foreach($stories as $v)
                    <x-yt-card :v="$v" />
                @endforeach
            </div>
            <p class="ytg-empty" id="ytg-none" hidden>No video matches. Try another word or filter.</p>
            <div class="text-center mt-4"><button type="button" class="ytg-more" id="ytg-more" hidden>Show more videos</button></div>
            @endif
        </section>
        {{-- Structured data for search engines (kept inside main: the element right after the fixed header gets its top margin). --}}
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    </main>
    <x-yt-player />
    <x-Footer />

    @section('extracss')
    <style>
        #yt-page { background: {{ brand('soft', '#F9EFC8') }}; padding-bottom: 3rem; }
        .ytg-wrap { max-width: 1280px; margin: 0 auto; padding: 0 16px; }
        .ytg-hero { background: radial-gradient(1200px 400px at 85% -20%, rgba({{ brand_rgb('accent', '251, 209, 58') }}, .28), transparent 60%), linear-gradient(135deg, {{ brand('primary', '#7a0202') }}, #4d0101); color: #fff; padding: 3rem 0 2.6rem; }
        .ytg-eyebrow { color: {{ brand('accent', '#FBD13A') }}; font: 700 13px Montserrat, sans-serif; letter-spacing: .5px; text-transform: uppercase; margin: 0 0 .4rem; }
        .ytg-h1 { font: 800 clamp(28px, 4.5vw, 46px)/1.1 Montserrat, sans-serif; margin: 0 0 .6rem; color: #fff; }
        .ytg-sub { max-width: 720px; font: 500 clamp(14px, 1.6vw, 17px)/1.6 Montserrat, sans-serif; color: rgba(255, 255, 255, .86); margin: 0 0 1.2rem; }
        .ytg-stats { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .ytg-stats > span { background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .18); padding: 7px 14px; border-radius: 30px; font: 500 13px Montserrat, sans-serif; }
        .ytg-stats strong { color: {{ brand('accent', '#FBD13A') }}; }
        .ytg-subscribe { background: #e21b1b; color: #fff; padding: 8px 18px; border-radius: 30px; font: 700 13px Montserrat, sans-serif; text-decoration: none; }
        .ytg-subscribe:hover { background: #b81414; color: #fff; }
        .ytg-bar { position: relative; z-index: 1; background: rgba(249, 239, 200, .95); backdrop-filter: blur(6px); border-bottom: 1px solid #ecdcae; }
        .ytg-bar-in { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; padding-top: 12px; padding-bottom: 12px; }
        .ytg-chips { display: flex; gap: 8px; overflow-x: auto; scrollbar-width: none; padding-bottom: 2px; }
        .ytg-chips::-webkit-scrollbar { display: none; }
        .ytg-chip { flex: 0 0 auto; border: 1.5px solid {{ brand('primary', '#7a0202') }}; background: #fff; color: {{ brand('primary', '#7a0202') }}; font: 600 13px Montserrat, sans-serif; padding: 7px 14px; border-radius: 30px; cursor: pointer; white-space: nowrap; }
        .ytg-chip span { display: inline-block; margin-left: 4px; background: {{ brand('soft', '#F9EFC8') }}; color: {{ brand('primary', '#7a0202') }}; border-radius: 10px; padding: 1px 7px; font-size: 11.5px; }
        .ytg-chip.on, .ytg-chip:hover { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; }
        .ytg-chip.on span { background: {{ brand('accent', '#FBD13A') }}; color: {{ brand('primary', '#7a0202') }}; }
        .ytg-search { position: relative; flex: 0 1 300px; margin: 0; }
        .ytg-search i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: {{ brand('primary', '#7a0202') }}; font-size: 13px; }
        .ytg-search input { width: 100%; border: 1.5px solid #e2cf9c; border-radius: 30px; padding: 8px 14px 8px 34px; font: 500 14px Montserrat, sans-serif; background: #fff; }
        .ytg-search input:focus { outline: none; border-color: {{ brand('primary', '#7a0202') }}; box-shadow: 0 0 0 3px rgba({{ brand_rgb('primary', '122, 2, 2') }}, .12); }
        .ytg-list { padding-top: 1.6rem; }
        .ytg-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .ytg-grid .ytc[hidden] { display: none; }
        .ytg-empty { text-align: center; color: #6b5b5b; font: 500 15px Montserrat, sans-serif; padding: 2rem 0; }
        .ytg-more { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; border: 0; font: 700 14px Montserrat, sans-serif; padding: 11px 26px; border-radius: 30px; }
        .ytg-more:hover { background: {{ brand('primary_dark', '#5c0101') }}; }
        @media (max-width: 575.98px) {
            .ytg-hero { padding: 2rem 0 1.8rem; }
            .ytg-bar-in { flex-direction: column; align-items: stretch; }
            .ytg-search { flex: 1 1 auto; }
            .ytg-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .ytg-grid .ytc-title { font-size: 12.5px; }
            .ytg-grid .ytc-body { padding: 9px 10px 11px; }
            .ytg-grid .ytc-cat { display: none; }
        }
        @media (max-width: 359.98px) { .ytg-grid { grid-template-columns: 1fr; } }
    </style>
    @endsection
    @section('extrajs')
    <script>
    (function () {
        var cards = [].slice.call(document.querySelectorAll('#ytg-grid .ytc')); if (!cards.length) return;
        var PAGE = 24, shown = PAGE, filter = 'all', q = '';
        var more = document.getElementById('ytg-more'), none = document.getElementById('ytg-none');
        function apply() {
            var match = cards.filter(function (c) { return (filter === 'all' || c.dataset.cat === filter) && (!q || c.dataset.text.indexOf(q) !== -1); });
            cards.forEach(function (c) { c.hidden = true; });
            match.slice(0, shown).forEach(function (c) { c.hidden = false; });
            more.hidden = match.length <= shown; none.hidden = match.length > 0;
        }
        document.querySelectorAll('.ytg-chip').forEach(function (b) {
            b.addEventListener('click', function () {
                document.querySelectorAll('.ytg-chip').forEach(function (x) { x.classList.remove('on'); x.setAttribute('aria-pressed', 'false'); });
                b.classList.add('on'); b.setAttribute('aria-pressed', 'true'); filter = b.dataset.filter; shown = PAGE; apply();
            });
        });
        var t; document.getElementById('ytg-q').addEventListener('input', function (e) { clearTimeout(t); t = setTimeout(function () { q = e.target.value.trim().toLowerCase(); shown = PAGE; apply(); }, 150); });
        more.addEventListener('click', function () { shown += PAGE; apply(); });
        apply();
    })();
    </script>
    @endsection
</x-DefaultLayout>
