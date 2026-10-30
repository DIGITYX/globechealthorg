{{-- Video Gallery — navbar Media page, ported 1:1 from the standalone
     "Globe Health – Video Gallery" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → dark cinematic band with the heading and the card grid
       → each card: 16/10 thumbnail, ▶ overlay, duration badge, title below

     Cards are a CRUD list managed in Admin Panel → About Us → Media → video
     gallery: one text (the title) plus one .mp4 per card. Rows saved before
     the list existed live in `images` and are still shown as cards. --}}
@php($vgPage = \App\Models\AboutUsContent::map('media-video-gallery'))
@php($vgItems = collect($vgPage['link']['items'] ?? [])
    ->filter(fn ($item) => is_array($item) && !empty($item['video']))
    ->map(fn ($item) => ['title' => trim((string) ($item['title'] ?? '')), 'video' => $item['video']])
    ->values())
@php($vgItems = $vgItems->isNotEmpty()
    ? $vgItems
    : collect($vgPage['link']['images'] ?? [])
        ->filter(fn ($path) => is_string($path) && \Illuminate\Support\Str::endsWith(strtolower($path), '.mp4'))
        ->map(fn ($path) => ['title' => '', 'video' => $path])
        ->values())

<x-DefaultLayout subheading="Video Gallery">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the mock, built from the Media pages
         so it can never drift from the navbar dropdown. --}}
    <div class="vg-tabs-wrap">
        <nav class="vg-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $vgKey => $vgCfg)
            @php($vgHref = $vgCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $vgHref !== '' ? $vgHref : 'javascript:void(0)' }}"
               class="{{ $vgKey === 'media-video-gallery' ? 'on' : '' }}"
               @if($vgKey === 'media-video-gallery') aria-current="page" @endif>{{ $vgCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="vg-main">
        <div class="vg-cine">
            <div class="vg-inner">
                <h1 class="vg-h1">Video Gallery</h1>
                <p class="vg-sub">Watch tours, stories and training clips.</p>

                @if($vgItems->isNotEmpty())
                <div class="vg-grid">
                    @foreach($vgItems as $vgItem)
                    {{-- Caption: the admin's title, or a simple "Video N" so a
                         card is never left with no text under it. --}}
                    @php($vgText = $vgItem['title'] !== '' ? $vgItem['title'] : 'Video ' . $loop->iteration)
                    <button type="button" class="vg-card js-vg-play"
                            data-video="{{ asset('storage/' . $vgItem['video']) }}"
                            data-title="{{ $vgText }}"
                            aria-label="Play {{ $vgText }}">
                        <span class="vg-thumb">
                            <video src="{{ asset('storage/' . $vgItem['video']) }}" preload="metadata" muted playsinline aria-hidden="true"></video>
                            <span class="vg-play" aria-hidden="true">&#9654;</span>
                            <span class="vg-dur" hidden></span>
                        </span>
                        <span class="vg-title">{{ $vgText }}</span>
                    </button>
                    @endforeach
                </div>
                @else
                <div class="vg-empty">
                    No video has been uploaded yet. Add them from Admin Panel &rarr; About Us &rarr; Media &rarr; video gallery.
                </div>
                @endif
            </div>
        </div>

        {{-- Lightbox player (the mock's overlay, with a real video here). --}}
        <div class="vg-lightbox" id="vg-lightbox" role="dialog" aria-modal="true" aria-label="Video player">
            <button type="button" class="vg-lightbox-close" id="vg-close" aria-label="Close">&times;</button>
            <video id="vg-player" controls playsinline preload="none"></video>
            <p class="vg-lightbox-title mb-0" id="vg-lightbox-title"></p>
        </div>
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .vg-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .vg-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .vg-tabs a {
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

        .vg-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        .vg-tabs a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        /* ── Page + dark band (mock: main / .cine) ── */
        .vg-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .vg-cine {
            background: #150a0a;
            margin: -22px -16px;
            padding: 24px 16px;
            color: #f6ecd0;
            min-height: 70vh;
        }

        .vg-inner {
            max-width: 1150px;
            margin: auto;
        }

        .vg-h1 {
            color: #f8eec8;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .vg-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Card grid (mock: .vg / .vc / .ph / .dur) ── */
        .vg-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .vg-card {
            background: none;
            border: 0;
            padding: 0;
            color: inherit;
            text-align: left;
            font: inherit;
            cursor: pointer;
        }

        .vg-thumb {
            position: relative;
            display: block;
            border-radius: 8px;
            overflow: hidden;
            background: #f8eec8;
            aspect-ratio: 16 / 10;
        }

        .vg-thumb video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 8px;
            pointer-events: none;
        }

        .vg-play {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            font-size: 34px;
            line-height: 1;
            color: #fff;
            background: rgba(0, 0, 0, .25);
            border-radius: 8px;
            transition: background .2s;
        }

        .vg-card:hover .vg-play,
        .vg-card:focus-visible .vg-play {
            background: rgba(122, 0, 0, .45);
        }

        .vg-dur {
            position: absolute;
            right: 8px;
            bottom: 8px;
            background: rgba(0, 0, 0, .8);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 4px;
        }

        .vg-title {
            display: block;
            margin: 8px 0 0;
            font-family: "Montserrat", serif;
            font-size: 15px;
            font-weight: 700;
            color: #f6ecd0;
        }

        .vg-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #4a3030;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        /* ── Lightbox player ── */
        .vg-lightbox {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .85);
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            padding: 16px;
            color: #fff;
            z-index: 1080;
        }

        .vg-lightbox.is-open {
            display: flex;
        }

        .vg-lightbox video {
            width: min(1000px, 100%);
            max-height: 75vh;
            border-radius: 8px;
            background: #000;
        }

        .vg-lightbox-title {
            font-family: "Montserrat", serif;
            font-size: 15px;
            color: #f8eec8;
        }

        .vg-lightbox-close {
            position: absolute;
            top: 14px;
            right: 20px;
            background: none;
            border: 0;
            color: #fff;
            font-size: 38px;
            line-height: 1;
            cursor: pointer;
        }

        @media (prefers-reduced-motion: reduce) {
            .vg-play {
                transition: none;
            }
        }
    </style>
    @endsection

    @section('extrajs')
    <script>
        (function () {
            var cards = document.querySelectorAll('.js-vg-play');
            var box = document.getElementById('vg-lightbox');
            var player = document.getElementById('vg-player');
            var caption = document.getElementById('vg-lightbox-title');
            var close = document.getElementById('vg-close');

            function two(n) { return String(Math.floor(n)).padStart(2, '0'); }

            // Duration badge on each card, exactly like the mock's "4:12".
            cards.forEach(function (card) {
                var preview = card.querySelector('video');
                var badge = card.querySelector('.vg-dur');
                if (!preview || !badge) return;
                preview.addEventListener('loadedmetadata', function () {
                    if (!isFinite(preview.duration) || preview.duration <= 0) return;
                    var s = Math.round(preview.duration);
                    badge.textContent = two(s / 60) + ':' + two(s % 60);
                    badge.hidden = false;
                });
            });

            function shut() {
                if (!box) return;
                box.classList.remove('is-open');
                if (player) {
                    player.pause();
                    player.removeAttribute('src');
                    player.load();
                }
            }

            cards.forEach(function (card) {
                card.addEventListener('click', function () {
                    if (!box || !player) return;
                    player.src = card.getAttribute('data-video');
                    if (caption) caption.textContent = card.getAttribute('data-title') || '';
                    box.classList.add('is-open');
                    player.play().catch(function () {});
                    if (close) close.focus();
                });
            });

            if (close) close.addEventListener('click', shut);
            if (box) {
                box.addEventListener('click', function (e) {
                    if (e.target === box) shut();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && box && box.classList.contains('is-open')) shut();
            });
        })();
    </script>
    @endsection
</x-DefaultLayout>
