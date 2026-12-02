{{-- Photo Gallery — navbar Media page, ported 1:1 from the standalone
     "Globe Health – Photo Gallery" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → masonry photo wall (columns: 3 220px), each photo with its caption
       → lightbox with Prev / Next / Close and arrow-key browsing

     Photos are a CRUD list managed in Admin Panel → About Us → Media → photo
     gallery: one text (the caption) plus one image per card. Rows saved before
     the list existed live in `images` and are still shown. --}}
@php($pgPage = \App\Models\AboutUsContent::page('media-photo-gallery'))
@php($pgItems = collect($pgPage['link']['items'] ?? [])
    ->filter(fn ($item) => is_array($item) && !empty($item['image']))
    ->map(fn ($item) => ['title' => trim((string) ($item['title'] ?? '')), 'image' => $item['image']])
    ->values())
@php($pgItems = $pgItems->isNotEmpty()
    ? $pgItems
    : collect($pgPage['link']['images'] ?? [])
        ->filter(fn ($path) => is_string($path) && !\Illuminate\Support\Str::endsWith(strtolower($path), '.mp4'))
        ->map(fn ($path) => ['title' => '', 'image' => $path])
        ->values())

<x-DefaultLayout subheading="Photo Gallery">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the mock, built from the Media pages. --}}
    <div class="pg-tabs-wrap">
        <nav class="pg-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $pgKey => $pgCfg)
            @php($pgHref = $pgCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $pgHref !== '' ? $pgHref : 'javascript:void(0)' }}"
               class="{{ $pgKey === 'media-photo-gallery' ? 'on' : '' }}"
               @if($pgKey === 'media-photo-gallery') aria-current="page" @endif>{{ $pgCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="pg-main">
        <h1 class="pg-h1">Photo Gallery</h1>
        <p class="pg-sub">Tap a photo to view full size. Use arrow keys to browse.</p>

        @if($pgItems->isNotEmpty())
        <div class="pg-grid">
            @foreach($pgItems as $pgItem)
            @php($pgCaption = $pgItem['title'] !== '' ? $pgItem['title'] : 'Photo ' . $loop->iteration)
            <button type="button" class="pg-photo js-pg-open"
                    data-index="{{ $loop->index }}"
                    data-src="{{ asset('storage/' . $pgItem['image']) }}"
                    data-caption="{{ $pgCaption }}"
                    aria-label="Open {{ $pgCaption }}">
                <span class="pg-photo-media">
                    <img loading="lazy" src="{{ asset('storage/' . $pgItem['image']) }}" alt="{{ $pgCaption }}">
                    <span class="pg-photo-zoom" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
                </span>
                <span class="pg-photo-caption">{{ $pgCaption }}</span>
            </button>
            @endforeach
        </div>
        @else
        <div class="pg-empty">
            No photo has been uploaded yet. Please check back soon.
        </div>
        @endif
    </main>

    {{-- Lightbox (mock: .lb) — prev / next / close like the original. --}}
    <div class="pg-lightbox" id="pg-lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer">
        <img id="pg-lightbox-img" src="" alt="">
        <p class="pg-lightbox-caption mb-0" id="pg-lightbox-caption"></p>
        <div class="pg-lightbox-actions">
            <button type="button" class="pg-lb-btn" id="pg-prev">Prev</button>
            <button type="button" class="pg-lb-btn pg-lb-solid" id="pg-next">Next</button>
            <button type="button" class="pg-lb-btn" id="pg-close">Close</button>
        </div>
    </div>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .pg-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .pg-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .pg-tabs a {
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

        .pg-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        .pg-tabs a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .pg-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .pg-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .pg-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Photo cards: one uniform card per photo (4/3 crop), so the wall
              stays tidy however the uploads are shaped. ── */
        .pg-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 16px;
        }

        .pg-photo {
            display: flex;
            flex-direction: column;
            width: 100%;
            border: 1px solid #f1e8d2;
            border-radius: 12px;
            padding: 0;
            margin: 0;
            background: #fff;
            box-shadow: 0 6px 18px rgba({{ brand_rgb('primary', '122, 2, 2') }}, .06);
            overflow: hidden;
            cursor: zoom-in;
            text-align: left;
            transition: transform .2s, box-shadow .2s;
        }

        .pg-photo:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba({{ brand_rgb('primary', '122, 2, 2') }}, .12);
        }

        .pg-photo-media {
            position: relative;
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: #f8eec8;
        }

        .pg-photo-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .3s;
        }

        .pg-photo:hover .pg-photo-media img {
            transform: scale(1.05);
        }

        .pg-photo-zoom {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 26px;
            background: rgba(0, 0, 0, .18);
            opacity: 0;
            transition: opacity .2s;
        }

        .pg-photo:hover .pg-photo-zoom,
        .pg-photo:focus-visible .pg-photo-zoom {
            opacity: 1;
        }

        .pg-photo-caption {
            display: block;
            padding: 10px 12px;
            font-family: "Montserrat", serif;
            font-size: 13px;
            font-weight: 700;
            color: #7a0000;
            line-height: 1.35;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pg-photo:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            .pg-photo,
            .pg-photo-media img,
            .pg-photo-zoom {
                transition: none;
            }
        }

        .pg-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        /* ── Lightbox (mock: .lb) ── */
        .pg-lightbox {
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

        .pg-lightbox.is-open {
            display: flex;
        }

        .pg-lightbox img {
            max-height: 75vh;
            max-width: 100%;
            border-radius: 8px;
        }

        .pg-lightbox-caption {
            font-family: "Montserrat", serif;
            font-size: 14px;
        }

        .pg-lightbox-actions {
            display: flex;
            gap: 8px;
        }

        .pg-lb-btn {
            border: 1.5px solid #fff;
            background: none;
            color: #fff;
            padding: 9px 16px;
            border-radius: 7px;
            font-family: "Montserrat", serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .pg-lb-solid {
            background: #7a0000;
            border-color: #7a0000;
        }
    </style>
    @endsection

    @section('extrajs')
    <script>
        (function () {
            var photos = Array.prototype.slice.call(document.querySelectorAll('.js-pg-open'));
            var box = document.getElementById('pg-lightbox');
            var image = document.getElementById('pg-lightbox-img');
            var caption = document.getElementById('pg-lightbox-caption');
            var current = 0;

            function show(index) {
                if (!photos.length) return;
                current = (index + photos.length) % photos.length;
                var photo = photos[current];
                image.src = photo.getAttribute('data-src');
                image.alt = photo.getAttribute('data-caption') || '';
                caption.textContent = photo.getAttribute('data-caption') || '';
                box.classList.add('is-open');
                document.getElementById('pg-close').focus();
            }

            function shut() {
                box.classList.remove('is-open');
                image.src = '';
            }

            photos.forEach(function (photo) {
                photo.addEventListener('click', function () {
                    show(parseInt(photo.getAttribute('data-index'), 10) || 0);
                });
            });

            document.getElementById('pg-prev').addEventListener('click', function () { show(current - 1); });
            document.getElementById('pg-next').addEventListener('click', function () { show(current + 1); });
            document.getElementById('pg-close').addEventListener('click', shut);
            box.addEventListener('click', function (e) {
                if (e.target === box) shut();
            });
            document.addEventListener('keydown', function (e) {
                if (!box.classList.contains('is-open')) return;
                if (e.key === 'Escape') shut();
                if (e.key === 'ArrowLeft') show(current - 1);
                if (e.key === 'ArrowRight') show(current + 1);
            });
        })();
    </script>
    @endsection
</x-DefaultLayout>
