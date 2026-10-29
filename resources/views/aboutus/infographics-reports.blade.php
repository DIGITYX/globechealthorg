{{-- Infographics & Reports — navbar Media page, ported from the standalone
     "Globe Health – Infographics & Reports" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → impact stat tiles that count up when scrolled into view
       → progress bars, animated to their width
       → "Download annual report" button

     The stat tiles are the SAME landing statistics the admin home menu
     manages (Landing Statistics: static value or live DB count, per stat),
     so the website and the admin panel can never disagree. The bars and the
     annual report PDF are edited on this page in the admin panel. --}}
@php($irPage = \App\Models\AboutUsContent::map('media-infographics-reports'))
@php($irReport = collect($irPage['link']['images'] ?? [])
    ->first(fn ($p) => is_string($p) && \Illuminate\Support\Str::endsWith(strtolower($p), '.pdf')))
@php($irBars = collect($irPage['link']['items'] ?? [])
    ->filter(fn ($i) => is_array($i) && trim((string) ($i['title'] ?? '')) !== '')
    ->map(fn ($i) => [
        'label' => trim((string) $i['title']),
        'percent' => max(0, min(100, (int) ($i['value'] ?? 0))),
    ])
    ->values())

{{-- Same source as the admin home → Landing Statistics: a stored static value
     or the live DB count, decided per stat by the Use Dynamic? toggle. --}}
@php($irTiles = [
    ['label' => 'Courses', 'key' => 'courses'],
    ['label' => 'Students', 'key' => 'students'],
    ['label' => 'Placements', 'key' => 'placements'],
    ['label' => 'Study Centers', 'key' => 'study_centers'],
])
{{-- Same source as the home menu's Landing Statistics and the admin panel:
     App\Support\LandingStats honours each stat's static/dynamic toggle, so
     this page, the home page and the admin table always agree. --}}
@php($irValues = \App\Support\LandingStats::values(array_column($irTiles, 'key')))

<x-DefaultLayout subheading="Infographics & Reports">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the galleries. --}}
    <div class="ir-tabs-wrap">
        <nav class="ir-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $irKey => $irCfg)
            @php($irHref = $irCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $irHref !== '' ? $irHref : 'javascript:void(0)' }}"
               class="{{ $irKey === 'media-infographics-reports' ? 'on' : '' }}"
               @if($irKey === 'media-infographics-reports') aria-current="page" @endif>{{ $irCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="ir-main">
        <h1 class="ir-h1">Infographics &amp; Reports</h1>
        <p class="ir-sub">Our impact in numbers.</p>

        <div class="ir-stats">
            @foreach($irTiles as $irTile)
            <div>
                <b class="js-ir-count" data-count="{{ $irValues[$irTile['key']] ?? 0 }}">0</b>
                {{ $irTile['label'] }}
            </div>
            @endforeach
        </div>

        @if($irBars->isNotEmpty())
        <div class="ir-bars">
            @foreach($irBars as $irBar)
            <div class="ir-bar">
                <span class="ir-bar-label">{{ $irBar['label'] }}</span>
                <span class="ir-bar-track"><i class="js-ir-fill" data-width="{{ $irBar['percent'] }}"></i></span>
                <b class="ir-bar-value">{{ $irBar['percent'] }}%</b>
            </div>
            @endforeach
        </div>
        @else
        <div class="ir-empty">
            No progress bar has been added yet. Add them from Admin Panel &rarr; About Us &rarr; Media &rarr; infographics &amp; reports.
        </div>
        @endif

        @if($irReport)
        <p class="ir-report">
            <a class="ir-btn" href="{{ asset('storage/' . $irReport) }}" target="_blank" rel="noopener">Download annual report</a>
        </p>
        @endif
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .ir-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .ir-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .ir-tabs a {
            white-space: nowrap;
            text-decoration: none;
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 600;
            font-size: 13px;
            padding: 6px 12px;
            border-radius: 16px;
            border: 1px solid #e6d9a8;
            background: #fffdf6;
        }

        .ir-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .ir-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .ir-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .ir-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Stat tiles (mock: .st) ── */
        .ir-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .ir-stats div {
            background: #7a0000;
            color: #fff;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
            font-family: "Montserrat", serif;
            font-size: 14px;
        }

        .ir-stats b {
            font-size: 34px;
            display: block;
        }

        /* ── Progress bars (mock: .bars / .bar) ── */
        .ir-bars {
            background: #fff;
            border: 1px solid #f1e8d2;
            border-radius: 12px;
            padding: 18px;
            display: grid;
            gap: 12px;
            box-shadow: 0 6px 18px rgba(122, 2, 2, .05);
        }

        .ir-bar {
            display: grid;
            grid-template-columns: 130px 1fr 44px;
            gap: 10px;
            align-items: center;
            font-size: 13px;
            font-family: "Montserrat", serif;
        }

        .ir-bar-label {
            color: #2a1a1a;
        }

        .ir-bar-track {
            display: block;
            background: #f8eec8;
            border-radius: 7px;
        }

        .ir-bar-track i {
            display: block;
            height: 14px;
            border-radius: 7px;
            background: #7a0000;
            width: 0;
            transition: width 1.2s;
        }

        .ir-bar-value {
            color: #7a0000;
            text-align: right;
        }

        .ir-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        /* ── Report button (mock: .btn) ── */
        .ir-report {
            margin-top: 16px;
        }

        .ir-btn {
            display: inline-block;
            border: 0;
            background: #7a0000;
            color: #fff;
            padding: 9px 16px;
            border-radius: 7px;
            font-family: "Montserrat", serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .ir-bar-track i {
                transition: none;
            }
        }
    </style>
    @endsection

    @section('extrajs')
    <script>
        (function () {
            // Count-up numbers and bar fills only start once the block is
            // actually seen, exactly like the mock.
            var numbers = document.querySelectorAll('.js-ir-count');
            var fills = document.querySelectorAll('.js-ir-fill');

            function fill() {
                fills.forEach(function (bar) {
                    bar.style.width = Math.max(0, Math.min(100, parseInt(bar.getAttribute('data-width'), 10) || 0)) + '%';
                });
            }

            function count() {
                numbers.forEach(function (el) {
                    var target = parseInt(el.getAttribute('data-count'), 10) || 0;
                    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    if (reduce) { el.textContent = target.toLocaleString(); return; }

                    var start = null;
                    function step(now) {
                        if (start === null) start = now;
                        var progress = Math.min(1, (now - start) / 1200);
                        el.textContent = Math.round(target * progress).toLocaleString();
                        if (progress < 1) requestAnimationFrame(step);
                    }
                    requestAnimationFrame(step);
                });
            }

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        observer.unobserve(entry.target);
                        if (entry.target.classList.contains('ir-stats')) count();
                        else fill();
                    });
                }, { threshold: 0.3 });

                var statsBlock = document.querySelector('.ir-stats');
                var barsBlock = document.querySelector('.ir-bars');
                if (statsBlock) observer.observe(statsBlock);
                if (barsBlock) observer.observe(barsBlock);
            } else {
                count();
                fill();
            }
        })();
    </script>
    @endsection
</x-DefaultLayout>
