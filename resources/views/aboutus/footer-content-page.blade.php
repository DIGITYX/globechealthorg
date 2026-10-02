{{-- Shared fixed-design shell for every footer Quick Links content page
     (Privacy Policy, Student's Welfare, Digital Library, ...). One source of
     truth for the hero / sticky TOC / mobile jump dropdown / content card /
     print button, ported 1:1 from the original privacy-policy page.

     Parameterized by:
       $footerSlug — footer link slug (e.g. 'privacy-policy', 'disclaimer');
                     resolves page = 'footer-' . $footerSlug in
                     AboutUsContent::footerPages().
       $heroSub    — the small subtitle line under the hero title (optional;
                     only pages with a meaningful tagline pass one).

     Everything on this page is fixed except the Description (HTML) the admin
     types into Admin Panel → Footer → <page> → Description. See
     AboutUsContent::footerPages() for the starting/default HTML of each page. --}}
@php($heroSub = $heroSub ?? '')
@php($pageKey = $pageKey ?? ('footer-' . $footerSlug))
@php($fp = \App\Models\AboutUsContent::map($pageKey))
@php($pageTitle = $fp['link']['title'] ?? $footerSlug)
@php($descriptionHtml = $fp['link']['description'] ?? '')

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
                <h1 class="main-font fw-bold text-uppercase text-center">{{ $pageTitle }}</h1>
                @if(!empty($heroSub))
                <p class="main-font fze-2 text-center pp-hero-sub mb-0">{{ $heroSub }}</p>
                @endif
            </div>
        </div>
    </main>
    {{--Hero End--}}

    {{--Body Start--}}
    <section class="pp-section">
        <div class="container">
            <div class="pp-card">
                <article class="pp-article">
                    @if(trim($descriptionHtml) !== '')
                        {!! $descriptionHtml !!}
                    @else
                        <p class="text-muted">Content for this page has not been added yet. Add it from Admin Panel &rarr; Footer &rarr; {{ $pageTitle }} &rarr; Description (HTML).</p>
                    @endif
                </article>
            </div>
        </div>
    </section>
    {{--Body End--}}

    @section('extracss')
    <style>
        /* ── Hero (same recipe as the Student's Welfare page) ── */
        #pp-hero {
            --bs-text-opacity: 1;
            background-color: #7A0202;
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
            box-shadow: 0 6px 24px rgba(122, 2, 2, 0.06);
            padding: 2.5rem;
        }

        /* ── Article typography ── */
        /* Deliberately targets plain tags (not custom classes), so ANY HTML
           the admin pastes into the Description box — h2/h3/p/ul/ol/a/strong,
           whatever — is styled consistently without them needing to know
           any special class names. This is the only part of the page that
           admin content flows into; everything above (hero, TOC, card,
           print button) is fixed and never changes. */
        .pp-article {
            color: #4b4b4b;
            font-family: "Montserrat", serif;
            line-height: 1.75;
        }

        .pp-article h1,
        .pp-article h2 {
            color: #7a0202;
            font-weight: 800;
            font-size: 1.35rem;
            margin: 2.25rem 0 0.9rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #F9EFC8;
            scroll-margin-top: 90px;
        }

        .pp-article h1:first-child,
        .pp-article h2:first-child {
            margin-top: 0;
        }

        .pp-article h3,
        .pp-article h4 {
            color: #7a0202;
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
            color: #7a0202;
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
            border-left: 4px solid #7a0202;
            background: #F9EFC8;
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
            background: #F9EFC8;
            color: #7a0202;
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
        }

        /* ── Print (browser Ctrl+P still works, just no on-page button) ── */
        @media print {
            #pp-hero .breadcrumb {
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

    <x-Footer />
</x-DefaultLayout>
