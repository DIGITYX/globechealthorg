{{-- Shared fixed-design shell for every footer Quick Links content page
     (Privacy Policy, Student's Welfare, Digital Library, ...) and every
     footer Activities page. One source of truth for the hero / content card /
     optional image gallery, ported 1:1 from the original privacy-policy page.

     Parameterized by:
       $footerSlug — footer link slug (e.g. 'privacy-policy', 'disclaimer');
                     resolves page = 'footer-' . $footerSlug in
                     AboutUsContent::footerPages().
       $pageKey    — full page key override (e.g. 'activity-workshops-training')
                     for the footer Activities / navbar groups; when omitted it
                     falls back to 'footer-' . $footerSlug.
       $heroSub    — the small subtitle line under the hero title (optional;
                     only pages with a meaningful tagline pass one).

     Everything on this page is fixed except the Description (HTML) the admin
     types into Admin Panel → <group> → <page> → Description, and the image
     gallery the admin uploads for Activities pages. See
     AboutUsContent::footerPages()/activityPages() for the starting defaults. --}}
@php($heroSub = $heroSub ?? '')
@php($pageKey = $pageKey ?? ('footer-' . $footerSlug))
@php($fp = \App\Models\AboutUsContent::page($pageKey))
@php($pageTitle = $fp['link']['title'] ?? $footerSlug)
@php($descriptionHtml = $fp['link']['description'] ?? '')
@php($activityImages = $fp['link']['images'] ?? [])

<x-DefaultLayout subheading="{{ $pageTitle }}">
    <x-Navbar />

    {{--Hero Start--}}
    <main id="pp-hero">
        <div class="container-fluid">
            <div class="pp-hero-inner">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="main-font fze fw-bold" href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active fze fw-bold" aria-current="page">{{ $pageTitle }}</li>
                    </ol>
                </nav>
                {{-- No big hero title — the breadcrumb already names the page.
                     Applies to all pages using this shell (footer Quick Links,
                     footer Activities and navbar Academics). --}}
                @if(!empty($heroSub))
                <p class="main-font fze-2 text-center pp-hero-sub mb-0">{{ $heroSub }}</p>
                @endif
            </div>
        </div>
    </main>            {{--Hero End--}}

            {{-- Image Gallery (Activities pages) — shown at the TOP, right under
                 the hero. The grid layout adapts to the number of images
                 (1 → single showcase, 2 / 3 → equal columns, 4+ → responsive
                 grid), driven by the gallery-count-* class below. --}}
            @php($imgCount = count($activityImages))
            @php($countClass = $imgCount >= 4 ? 'gallery-count-many' : 'gallery-count-' . $imgCount)
            @if(!empty($activityImages))
            <section class="activity-gallery-section activity-gallery-top">
                <div class="container">
                    <div class="section-heading">
                        <h2>Gallery</h2>
                        <p>Moments from {{ $pageTitle }}</p>
                    </div>
                    <div class="activity-gallery-grid {{ $countClass }}">
                        @foreach($activityImages as $imgPath)
                        @php($isVideo = \Illuminate\Support\Str::endsWith(strtolower($imgPath), '.mp4'))
                        <button type="button" class="activity-gallery-item" data-full-src="{{ asset('storage/' . $imgPath) }}" data-media="{{ $isVideo ? 'video' : 'image' }}" aria-label="{{ $isVideo ? 'Play video' : 'View larger image' }}">
                            @if($isVideo)
                            <video src="{{ asset('storage/' . $imgPath) }}" muted playsinline preload="metadata"></video>
                            <span class="img-overlay"><i class="fa-solid fa-play"></i></span>
                            @else
                            <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $pageTitle }} image {{ $loop->iteration }}" loading="lazy">
                            <span class="img-overlay"><i class="fa-solid fa-expand"></i></span>
                            @endif
                        </button>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Lightbox overlay (shared, one per page). Supports both images
                 and .mp4 videos (the Video Gallery page). --}}
            <div id="activity-lightbox" class="activity-lightbox" role="dialog" aria-modal="true" aria-label="Media viewer">
                <button type="button" class="activity-lightbox-close" aria-label="Close">&times;</button>
                <img src="" alt="Enlarged activity image" class="activity-lightbox-img">
                <video src="" class="activity-lightbox-video" controls playsinline style="display:none;"></video>
            </div>
            @endif

            {{--Body Start--}}
            <section class="pp-section">
                <div class="container">
                    <div class="pp-card">
                        <article class="pp-article">
                            @if(trim($descriptionHtml) !== '')
                                {!! $descriptionHtml !!}
                            @else
                                <p class="text-muted">Content for this page has not been added yet. Please check back soon.</p>
                            @endif
                        </article>
                        @if(!empty($afterBodyView))@include($afterBodyView)@endif
                    </div>
                </div>
            </section>            {{--Body End--}}

    @section('extracss')
    <style>
        /* ── Hero (same recipe as the Student's Welfare page) ── */
        #pp-hero {
            --bs-text-opacity: 1;
            background-color: {{ brand('primary', '#7A0202') }};
            color: rgba(var(--bs-light-rgb), var(--bs-text-opacity)) !important;
            padding: 12vh 0 8vh;
            position: relative;
            overflow: hidden;
        }

        .pp-hero-inner {
            position: relative;
            z-index: 1;
        }

        #pp-hero .breadcrumb-item a,
        #pp-hero .breadcrumb-item.active {
            color: rgba(var(--bs-light-rgb), var(--bs-text-opacity)) !important;
        }

        #pp-hero h1 {
            font-size: 8vh;
            letter-spacing: 1px;
            color: rgba(var(--bs-light-rgb), var(--bs-text-opacity)) !important;
        }

        .pp-hero-sub {
            color: rgba(var(--bs-light-rgb), var(--bs-text-opacity)) !important;
        }

        /* ── Section ── */
        .pp-section {
            padding: 4.5rem 0;
        }

        /* ── Content card ── */
        .pp-card {
            background: #fff;
            border: 1px solid #f1e8d2;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba({{ brand_rgb('primary', '122, 2, 2') }}, 0.06);
            padding: 2.5rem;
        }

        /* ── Article typography ── */
        /* Deliberately targets plain tags (not custom classes), so ANY HTML
           the admin pastes into the Description box — h2/h3/p/ul/ol/a/strong,
           whatever — is styled consistently without them needing to know
           any special class names. This is the only part of the page that
           admin content flows into; everything above (hero, card) is fixed. */
        .pp-article {
            color: #4b4b4b;
            font-family: "Montserrat", serif;
            line-height: 1.75;
        }

        .pp-article h1,
        .pp-article h2 {
            color: {{ brand('primary', '#7a0202') }};
            font-weight: 800;
            font-size: 1.35rem;
            margin: 2.25rem 0 0.9rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid {{ brand('soft', '#F9EFC8') }};
            scroll-margin-top: 90px;
        }

        .pp-article h1:first-child,
        .pp-article h2:first-child {
            margin-top: 0;
        }

        .pp-article h3,
        .pp-article h4 {
            color: {{ brand('primary', '#7a0202') }};
            font-weight: 700;
            font-size: 1.05rem;
            margin: 1.25rem 0 0.6rem;
            scroll-margin-top: 90px;
        }

        .pp-article p {
            margin: 0 0 0.9rem;
        }

        .pp-article ul,
        .pp-article ol {
            padding-left: 1.25rem;
            margin: 0 0 0.9rem;
        }

        .pp-article ul {
            list-style: none;
            padding-left: 0;
        }

        .pp-article ul li {
            position: relative;
            padding-left: 1.5rem;
            margin-bottom: 0.4rem;
        }

        .pp-article ul li::before {
            content: "\F26E";
            font-family: "bootstrap-icons";
            position: absolute;
            left: 0;
            top: 0.05rem;
            color: #1B6F1A;
            font-size: 0.75rem;
        }

        .pp-article ol li {
            margin-bottom: 0.4rem;
        }

        .pp-article a {
            color: {{ brand('primary', '#7a0202') }};
            font-weight: 600;
            text-decoration: underline;
            text-decoration-color: #FEBCBD;
        }

        .pp-article a:hover {
            color: #1B6F1A;
        }

        .pp-article strong,
        .pp-article b {
            color: #2a2a2a;
        }

        .pp-article blockquote {
            border-left: 4px solid {{ brand('primary', '#7a0202') }};
            background: {{ brand('soft', '#F9EFC8') }};
            padding: 0.75rem 1rem;
            margin: 0 0 0.9rem;
            border-radius: 0 10px 10px 0;
        }

        .pp-article table {
            width: 100%;
            margin: 0 0 0.9rem;
            border-collapse: collapse;
        }

        .pp-article table th,
        .pp-article table td {
            border: 1px solid #f1e8d2;
            padding: 0.5rem 0.75rem;
            text-align: left;
        }

        .pp-article table th {
            background: {{ brand('soft', '#F9EFC8') }};
            color: {{ brand('primary', '#7a0202') }};
        }

        .pp-article img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .pp-article hr {
            border: none;
            border-top: 1px solid #f1e8d2;
            margin: 1.5rem 0;
        }

        /* ── Activity image gallery ── */
        .activity-gallery-section {
            padding: 4rem 0 1rem;
        }

        /* Gallery sits at the top, right under the hero. */
        .activity-gallery-top {
            padding-top: 3.5rem;
        }

        .activity-gallery-section .section-heading {
            text-align: center;
            margin-bottom: 2rem;
        }

        .activity-gallery-section .section-heading h2 {
            font-family: "Montserrat", serif;
            color: {{ brand('primary', '#7A0202') }};
            font-weight: 800;
            font-size: 1.75rem;
            margin: 0 0 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .activity-gallery-section .section-heading p {
            font-family: "Montserrat", serif;
            color: #6b6b6b;
            margin: 0;
            font-size: 0.95rem;
        }

        .activity-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 1.1rem;
        }

        /* ── Layout adapts to the number of images ── */
        /* 1 image: a single centred showcase (wide 16:9 banner). */
        .activity-gallery-grid.gallery-count-1 {
            grid-template-columns: 1fr;
            max-width: 920px;
            margin: 0 auto;
        }
        .activity-gallery-grid.gallery-count-1 .activity-gallery-item {
            aspect-ratio: 16 / 9;
        }

        /* 2 images: two equal columns. */
        .activity-gallery-grid.gallery-count-2 {
            grid-template-columns: repeat(2, 1fr);
            max-width: 980px;
            margin: 0 auto;
        }

        /* 3 images: three equal columns. */
        .activity-gallery-grid.gallery-count-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        /* 4 or more: responsive auto-fill grid (the base rule already does
           this; kept explicit so intent is clear). */
        .activity-gallery-grid.gallery-count-many {
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        }

        .activity-gallery-item {
            position: relative;
            border: 0;
            padding: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba({{ brand_rgb('primary', '122, 2, 2') }}, 0.12);
            cursor: pointer;
            aspect-ratio: 4 / 3;
            background: #f3eadf;
        }

        .activity-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .35s ease;
        }

        /* Videos (.mp4 uploads, Video Gallery page) fill the tile like images. */
        .activity-gallery-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            background: #000;
        }

        .activity-gallery-item:hover img,
        .activity-gallery-item:focus-visible img {
            transform: scale(1.07);
        }

        .activity-gallery-item .img-overlay {
            position: absolute;
            inset: 0;
            background: rgba({{ brand_rgb('primary', '122, 2, 2') }}, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity .25s ease;
            color: #fff;
            font-size: 1.5rem;
        }

        .activity-gallery-item:hover .img-overlay,
        .activity-gallery-item:focus-visible .img-overlay {
            opacity: 1;
        }

        /* ── Lightbox ── */
        .activity-lightbox {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.88);
            padding: 2rem;
        }

        .activity-lightbox.open {
            display: flex;
        }

        .activity-lightbox-img {
            max-width: 92vw;
            max-height: 88vh;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }

        .activity-lightbox-video {
            max-width: 92vw;
            max-height: 88vh;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            background: #000;
        }

        .activity-lightbox-close {
            position: absolute;
            top: 1.1rem;
            right: 1.5rem;
            background: transparent;
            border: 0;
            color: #fff;
            font-size: 2.6rem;
            line-height: 1;
            cursor: pointer;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            #pp-hero {
                padding: 16vh 0 4rem;
            }

            #pp-hero h1 {
                font-size: 6vh !important;
            }

            .pp-section {
                padding: 2.5rem 0;
            }

            .pp-card {
                padding: 1.5rem;
            }

            .activity-gallery-section {
                padding: 2.5rem 0 1rem;
            }

            .activity-gallery-top {
                padding-top: 2.5rem;
            }

            /* On phones every layout collapses to two columns (or one for a
               single image) regardless of the desktop count class. */
            .activity-gallery-grid,
            .activity-gallery-grid.gallery-count-2,
            .activity-gallery-grid.gallery-count-3,
            .activity-gallery-grid.gallery-count-many {
                grid-template-columns: repeat(2, 1fr);
                gap: .7rem;
            }

            .activity-gallery-grid.gallery-count-1 {
                grid-template-columns: 1fr;
            }

            .activity-gallery-section .section-heading h2 {
                font-size: 1.3rem;
            }
        }

        /* ── Print (browser Ctrl+P still works, just no gallery/chrome) ── */
        @media print {
            #pp-hero .breadcrumb,
            .activity-gallery-section,
            .activity-lightbox {
                display: none !important;
            }

            .pp-card {
                box-shadow: none;
                border: none;
                padding: 0;
            }
        }
    </style>
    @endsection

    @if(!empty($activityImages))
    @section('extrajs')
    <script>
        (function () {
            var lightbox = document.getElementById('activity-lightbox');
            if (!lightbox) return;
            var lightboxImg = lightbox.querySelector('.activity-lightbox-img');
            var lightboxVideo = lightbox.querySelector('.activity-lightbox-video');
            var closeBtn = lightbox.querySelector('.activity-lightbox-close');

            function openLightbox(src, isVideo) {
                if (isVideo) {
                    lightboxVideo.setAttribute('src', src);
                    lightboxVideo.style.display = '';
                    lightboxImg.style.display = 'none';
                    lightboxImg.removeAttribute('src');
                } else {
                    lightboxImg.setAttribute('src', src);
                    lightboxImg.style.display = '';
                    lightboxVideo.style.display = 'none';
                    lightboxVideo.removeAttribute('src');
                }
                lightbox.classList.add('open');
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.remove('open');
                lightboxImg.setAttribute('src', '');
                lightboxImg.style.display = '';
                lightboxVideo.removeAttribute('src');
                lightboxVideo.style.display = 'none';
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.activity-gallery-item').forEach(function (item) {
                item.addEventListener('click', function () {
                    openLightbox(item.getAttribute('data-full-src'), item.getAttribute('data-media') === 'video');
                });
            });

            closeBtn.addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && lightbox.classList.contains('open')) closeLightbox();
            });
        })();
    </script>
    @endsection
    @endif

    <x-Footer />
</x-DefaultLayout>
