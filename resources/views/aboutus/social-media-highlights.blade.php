{{-- Social Media Highlights — navbar Media page, ported from the standalone
     "Globe Health – Social Media Highlights" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → platform chips (All / Facebook / Instagram / …) filtering the wall
       → post cards: platform avatar + name, photo, post text, link out

     Posts are a CRUD list managed in Admin Panel → About Us → Media → social
     media highlights: one photo, one platform tag, one text and the post's
     link per card. Clicking a card opens that social post in a new tab. --}}
@php($smPage = \App\Models\AboutUsContent::map('media-social-media-highlights'))
@php($smItems = collect($smPage['link']['items'] ?? [])
    ->filter(fn ($item) => is_array($item))
    ->map(fn ($item) => [
        'platform' => trim((string) ($item['platform'] ?? '')),
        'text' => trim((string) ($item['text'] ?? '')),
        'url' => trim((string) ($item['url'] ?? '')),
        'image' => trim((string) ($item['image'] ?? '')),
    ])
    ->filter(fn ($item) => $item['image'] !== '' || $item['url'] !== '' || $item['text'] !== '')
    ->values())
@php($smItems = $smItems->isNotEmpty()
    ? $smItems
    : collect($smPage['link']['images'] ?? [])
        ->filter(fn ($path) => is_string($path) && !\Illuminate\Support\Str::endsWith(strtolower($path), '.mp4'))
        ->map(fn ($path) => ['platform' => '', 'text' => '', 'url' => '', 'image' => $path])
        ->values())
@php($smPlatforms = $smItems->pluck('platform')->filter()->unique()->sort()->values())

<x-DefaultLayout subheading="Social Media Highlights">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the galleries. --}}
    <div class="sm-tabs-wrap">
        <nav class="sm-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $smKey => $smCfg)
            @php($smHref = $smCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $smHref !== '' ? $smHref : 'javascript:void(0)' }}"
               class="{{ $smKey === 'media-social-media-highlights' ? 'on' : '' }}"
               @if($smKey === 'media-social-media-highlights') aria-current="page" @endif>{{ $smCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="sm-main">
        <h1 class="sm-h1">Social Media Highlights</h1>
        <p class="sm-sub">Latest from our channels.</p>

        @if($smItems->isNotEmpty())
        @if($smPlatforms->isNotEmpty())
        <div class="sm-chips" id="sm-chips">
            <button type="button" class="sm-chip on" data-platform="all">All</button>
            @foreach($smPlatforms as $smPlatform)
            <button type="button" class="sm-chip" data-platform="{{ $smPlatform }}">{{ $smPlatform }}</button>
            @endforeach
        </div>
        @endif

        <div class="sm-grid" id="sm-grid">
            @foreach($smItems as $smItem)
            @php($smLabel = $smItem['platform'] !== '' ? $smItem['platform'] : 'Social Media')
            @php($smIsLink = $smItem['url'] !== '')
            @php($smAttrs = $smIsLink ? 'href="' . e($smItem['url']) . '" target="_blank" rel="noopener"' : '')
            <{{ $smIsLink ? 'a' : 'div' }} class="sm-card" {{ $smAttrs }}
                 data-platform="{{ $smLabel }}"
                 @unless($smIsLink) role="group" @endunless>
                <div class="sm-head">
                    <span class="sm-avatar">{{ strtoupper(mb_substr($smLabel, 0, 1)) }}</span>
                    <span class="sm-platform">{{ $smLabel }}</span>
                </div>
                @if($smItem['image'] !== '')
                <img class="sm-photo" loading="lazy" src="{{ asset('storage/' . $smItem['image']) }}" alt="{{ $smLabel }} post">
                @endif
                @if($smItem['text'] !== '')
                <p class="sm-text">{{ $smItem['text'] }}</p>
                @endif
                @if($smIsLink)
                <span class="sm-open"><i class="bi bi-box-arrow-up-right me-1"></i>Open post</span>
                @endif
            </{{ $smIsLink ? 'a' : 'div' }}>
            @endforeach
        </div>
        @else
        <div class="sm-empty">
            No social post has been added yet. Add them from Admin Panel &rarr; About Us &rarr; Media &rarr; social media highlights.
        </div>
        @endif
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .sm-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .sm-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .sm-tabs a {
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

        .sm-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .sm-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .sm-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .sm-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Platform chips (mock: .chips / .chip) ── */
        .sm-chips {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin: 0 0 16px;
        }

        .sm-chip {
            border: 1.5px solid #7a0000;
            background: none;
            color: #7a0000;
            border-radius: 18px;
            padding: 6px 13px;
            font-family: "Montserrat", serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .sm-chip.on {
            background: #7a0000;
            color: #fff;
        }

        /* ── Post cards (mock: .sg / .sc / .av) ── */
        .sm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 14px;
        }

        .sm-card {
            display: block;
            background: #fff;
            border: 1px solid #f1e8d2;
            border-radius: 14px;
            padding: 12px;
            color: inherit;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(122, 2, 2, .05);
            transition: transform .2s, box-shadow .2s;
        }

        a.sm-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(122, 2, 2, .12);
        }

        .sm-head {
            display: flex;
            gap: 8px;
            align-items: center;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: 13px;
            color: #7a0000;
            margin-bottom: 8px;
        }

        .sm-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #7a0000;
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 13px;
            flex: 0 0 30px;
        }

        .sm-photo {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            background: #f8eec8;
        }

        .sm-text {
            margin: 10px 0 0;
            font-family: "Montserrat", serif;
            font-size: 14px;
            line-height: 1.5;
            color: #2a1a1a;
        }

        .sm-open {
            display: inline-block;
            margin-top: 10px;
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-size: 13px;
            font-weight: 600;
        }

        .sm-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        @media (prefers-reduced-motion: reduce) {
            .sm-card {
                transition: none;
            }
        }
    </style>
    @endsection

    @section('extrajs')
    <script>
        (function () {
            var chips = document.querySelectorAll('#sm-chips .sm-chip');
            var cards = document.querySelectorAll('#sm-grid .sm-card');

            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    chips.forEach(function (c) { c.classList.toggle('on', c === chip); });
                    var wanted = chip.getAttribute('data-platform');
                    cards.forEach(function (card) {
                        card.style.display = (wanted === 'all' || card.getAttribute('data-platform') === wanted)
                            ? ''
                            : 'none';
                    });
                });
            });
        })();
    </script>
    @endsection
</x-DefaultLayout>
