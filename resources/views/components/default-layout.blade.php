@props(['subheading' => '', 'panel' => false])
@if(request()->header('X-Embed') === '1' && !preg_match('/dashboard|login|^student-portal$/i', (string) request()->route()?->getName()))
{{-- Loaded inside a dashboard (student portal menu): only the page body, its CSS and scripts.
     Dashboards and login pages always come whole, so the loader opens them as a normal page. --}}
<div class="oe-embed sp-embed" data-oe-url="{{ url()->full() }}">
    @yield('extracsscdns')
    @yield('extracss')
    {{ $slot }}
    @yield('extrajscdns')
    @yield('extrajs')
</div>
@else
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    @if(brand_tenant())<style>:root{--brand-primary:{{ brand('primary', '#7A0202') }};--brand-accent:{{ brand('accent', '#FBD13A') }};--brand-primary-dark:{{ brand('primary_dark', '#5c0101') }};--brand-soft:{{ brand('soft', '#F9EFC8') }};--brand-orange:{{ brand('orange', '#F39A2B') }};--brand-text-alt:{{ brand('text_alt', '#8a3b00') }};--brand-primary-rgb:{{ brand_rgb('primary', '122, 2, 2') }};--brand-accent-rgb:{{ brand_rgb('accent', '251, 209, 58') }};--brand-primary-light:{{ brand_mix(brand('primary', '#7A0202'), '#FFFFFF', 0.18) }};--brand-primary-deep-rgb:{{ brand_rgb('primary_dark', '60, 0, 0') }}}</style>@endif<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="Csrf-token" content="{{ csrf_token() }}">
    <title>@if($subheading){{ $subheading }} |@endif {{ config('app.name') }}</title>
    <link rel="icon" href="{{ brand_asset('assets/images/logo-icon.png') }}" type="image/png">
    @if($panel)
    <x-panel-head />
    @else
    <link rel="apple-touch-icon" href="{{ brand_asset('assets/images/logo-web.png') }}">
    @endif

    {{--bootstrap css cdn--}}
    <link href="/lib/bootstrap/5.3.3/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{--bootstrap css cdn--}}

    {{--remix icon cdn--}}
    <link rel="stylesheet" href="/lib/remixicon/4.6.0/remixicon.css" integrity="sha512-kJlvECunwXftkPwyvHbclArO8wszgBGisiLeuDFwNM8ws+wKIw0sv1os3ClWZOcrEB2eRXULYUsm8OVRGJKwGA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{--remix icon cdn--}}

    {{--fontawesome css cdn--}}
    <link rel="stylesheet" href="/lib/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{--fontawesome css cdn--}}

    {{-- Fonts are self-hosted. The two preconnect hints to fonts.googleapis.com and
         fonts.gstatic.com were left behind when the fonts moved local: nothing is ever
         fetched from either host now, so they only cost two handshakes. The stylesheet
         was also linked twice. --}}
    <link href="/lib/fonts/fonts.css" rel="stylesheet">


    {{--bootstrap icons cdn--}}
    <link rel="stylesheet" href="/lib/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    {{--bootstrap icons cdn--}}

    {{--toastr css cdn--}}
    <link rel="stylesheet" href="/lib/toastr/latest/toastr.min.css">
    {{--toastr css cdn--}}

    {{--page meta tags (description / keywords / open graph) — SEO, never rendered--}}
    @php
        $seoTitle = ($subheading ? $subheading . ' | ' : '') . config('app.name');
        $seoDescription = ('' . org_name('Globe Allied Healthcare Skill Council') . ' (' . org_short('GAHSC') . '), Kolkata: allied healthcare and paramedical skill courses with hands-on hospital training. Affiliated to WBSCTVESD, Government of West Bengal. Apply online.');
        $seoImage = brand_asset('assets/images/logo.png');
        // Only the real site is indexed; the test copy (deploy.*) stays out of search engines.
        $seoIndexable = parse_url((string) config('app.url'), PHP_URL_HOST) === 'globechealth.ac.in'
            && !request()->is('admin*', 'institute*', 'login-verify', 'student-portal*', '*-dashboard');
    @endphp
    @hasSection('pagemeta')
    @yield('pagemeta')
    @else
    <meta name="description" content="{{ $seoDescription }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @endif
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary">
    <link rel="canonical" href="{{ url()->current() }}">
    @unless($seoIndexable)
    <meta name="robots" content="noindex, nofollow">
    @endunless
    @if(request()->is('/'))
    {{--
        The whole graph is built in a raw PHP block below ON PURPOSE. Written in a
        {!! !!} echo, the literal '@context' was eaten by Laravel's own @context
        Blade directive - the quote before @ satisfies Blade's \B@ - and the key
        came out as compiled PHP source:
            "<?php $__contextArgs = []; if (context()->has(...)) ... ?>": "https://schema.org"
        Valid JSON, but with no @context at all, so every schema.org reader saw
        no Organization on this site. Raw PHP blocks are stored uncompiled before
        directives run, which is why the literal is safe in there.
        NEVER write the raw-block directive name with its @ inside a Blade
        comment: storeUncompiledBlocks() scans the file before comments are
        stripped, so the word in here opens a block that swallows real code.
        See the blade-traps note.
    --}}
    @php
        $ldSocial = array_values(array_filter([
            $adminInfo->facebook ?? null, $adminInfo->twitter ?? null,
            $adminInfo->instagram ?? null, $adminInfo->linkedin ?? null,
            $adminInfo->youtube ?? null, $adminInfo->thread ?? null,
        ], fn ($u) => is_string($u) && str_starts_with($u, 'http')));

        $ldGraph = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'EducationalOrganization',
                    '@id' => url('/') . '#organization',
                    'name' => config('organization.name.en'),
                    'alternateName' => [config('organization.name.hi'), config('organization.name.bn'), config('organization.short')],
                    'url' => url('/'),
                    'logo' => $seoImage,
                    'image' => $seoImage,
                    'email' => org_contact('email', 'globechealth@gmail.com'),
                    'telephone' => org_contact('phone', '+91 9432 719 713'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => org_contact('address', 'Ground Flr Right Side Blk, 4 No Debinibas Road, Motijheel, Telipukur, Dumdum'),
                        'addressLocality' => brand_tenant() ? '' : 'Kolkata',
                        'postalCode' => brand_tenant() ? '' : '700074',
                        'addressRegion' => brand_tenant() ? '' : 'West Bengal',
                        'addressCountry' => 'IN',
                    ],
                    'areaServed' => ['@type' => 'Country', 'name' => 'India'],
                    // Only profiles the office actually filled in under
                    // Home -> Admin Info. An invented profile is worse than none:
                    // sameAs is how an agent decides two accounts are one body.
                    'sameAs' => $ldSocial,
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'url' => url('/'),
                    'name' => config('organization.name.en'),
                    'inLanguage' => 'en-IN',
                    'publisher' => ['@id' => url('/') . '#organization'],
                    // A real search: /courses?q= is the course finder.
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => ['@type' => 'EntryPoint', 'urlTemplate' => route('all-courses') . '?q={search_term_string}'],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
        if ($ldSocial === []) {
            unset($ldGraph['@graph'][0]['sameAs']);
        }
    @endphp
    <script type="application/ld+json">
    {!! json_encode($ldGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    @endif
    {{--page meta tags--}}

    {{--extra css cdns--}}
    @yield('extracsscdns')
    {{--extra css cdns--}}

    {{--pagecss--}}
    <style>
        * {
            font-family: "Montserrat", serif;
            font-optical-sizing: auto;
            font-style: normal;
        }

        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }

        .font-s-2 {
            font-family: "Poppins", serif;
            font-weight: 400;
            font-style: normal;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        a,
        li,
        ul {
            margin: 0;
            list-style: none;
            text-decoration: none;
        }

        .row {
            --bs-gutter-x: 0rem;
        }

        .no-radius {
            border-radius: 0px;
        }

        .font-500 {
            font-weight: 500;
        }

        .font-600 {
            font-weight: 600;
        }

        .main-font {
            color: {{ brand('primary', '#7A0202') }} !important;
        }

        .second-font {
            color: {{ brand('accent', '#FBD13A') }};
        }

        .third-font {
            color: #1B6F1B;
        }

        .content-center {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .web-btn {
            background-color: {{ brand('primary', '#7A0202') }};
            color: {{ brand('accent', '#FBD13A') }};
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        .web-btn:hover {
            background-color: {{ brand('primary', '#7A0202') }};
            color: {{ brand('accent', '#FBD13A') }};
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        .web-btn-2 {
            color: {{ brand('primary', '#7A0202') }};
            background-color: {{ brand('accent', '#FBD13A') }};
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        .web-btn-2:hover {
            color: {{ brand('accent', '#FBD13A') }};
            background-color: {{ brand('primary', '#7A0202') }};
            transition: 0.3s ease-in-out;
            border: 1px solid {{ brand('accent', '#FBD13A') }};
        }

        .web-btn-3 {
            color: {{ brand('accent', '#FBD13A') }};
            background-color: {{ brand('primary', '#7A0202') }};
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        .web-btn-3:hover {
            color: {{ brand('primary', '#7A0202') }};
            background-color: {{ brand('accent', '#FBD13A') }};
            transition: 0.3s ease-in-out;
            border: 1px solid {{ brand('primary', '#7A0202') }};
        }

        .fze {
            font-size: 2vh;
        }

        .fze-1 {
            font-size: 3vh;
        }

        .fze-2 {
            font-size: 2.5vh;
        }

        .fze-3 {
            font-size: 3.5vh;
        }

        .fze-4 {
            font-size: 4vh;
        }

        .fze-5 {
            font-size: 7vh;
        }

        #functional-area {
            background-color: {{ brand('primary', '#7A0202') }};
        }

        #functional-area .web-btn {
            background-color: {{ brand('accent', '#FBD13A') }};
            color: {{ brand('primary', '#7A0202') }};
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        #functional-area .web-btn:hover {
            color: {{ brand('accent', '#FBD13A') }};
            background-color: {{ brand('primary', '#7A0202') }};
            border: 1px solid {{ brand('accent', '#FBD13A') }};
        }

        .navbar .web-logo {
            height: 10vh;
        }

        .navbar .menu-img {
            height: 27vh;
            width: 100%;
            object-fit: cover;
        }

        /* Widens the first link column of a nav dropdown (used by academics) */
        .navbar .nav-menu-first-col {
            flex: 1.5 1 0%;
        }

        footer .web-font-2 {
            color: {{ brand('accent', '#FBD13A') }};
        }

        footer .office-img {
            height: 4vh;
            margin-top: -10px;
        }

        footer .web-btn-3 {
            background-color: {{ brand('accent', '#FBD13A') }};
            color: {{ brand('primary', '#7A0202') }};
            transition: 0.3s ease-in-out;
        }

        footer ._line {
            height: .5vh;
            background-color: {{ brand('accent', '#FBD13A') }};
            width: 98%;
        }

        footer ._links {
            padding-inline: 12px;
            padding-block: 8px;
        }

        /* loginPannel start */
        #loginPannel .modal-content {
            background-color: {{ brand('soft', '#F9EFC8') }};
        }

        #loginPannel .web-logo {
            height: 20vh;
        }

        /* loginPannel end */

        /* ── Toast (#liveToast) — project theme color. toastr.min.css is loaded
           after Bootstrap and its `.toast { background-color:#030303 }` rule
           overrides Bootstrap's white toast, making it render black. The ID
           selector below pins the theme maroon background with white text on
           every page. `!important` is required because the toast markup carries
           the `.main-font` class whose `color: {{ brand('primary', '#7A0202') }} !important` would
           otherwise paint maroon text on the maroon background (unreadable). ── */
        #liveToast {
            background-color: {{ brand('primary', '#7a0202') }} !important;
            color: #fff !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
        }
        #liveToast .toast-header {
            background-color: rgba(255, 255, 255, 0.08) !important;
            color: #fff !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
        }
        #liveToast .toast-header .heading-toast,
        #liveToast .toast-header small {
            color: #fff !important;
        }
        #liveToast .toast-body {
            color: #fff !important;
        }
        #liveToast .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%) !important;
        }

        /* ── Phones and tablets: login cards and the admission / pledge forms ── */
        @media screen and (max-width: 991.98px) {
            .card[style*="width: 35%"] { width: min(460px, calc(100% - 24px)) !important; }
            :is(#online-admission-portal, #pledge-portal) .portal-form { padding: 1rem !important; height: auto !important; }
            :is(#online-admission-portal, #pledge-portal) .portal-form .row > .col-md-3:has(+ .col-md-9),
            :is(#online-admission-portal, #pledge-portal) .portal-form .row > .col-md-9 {
                flex: 0 0 100%;
                width: 100%;
                max-width: 100%;
                height: auto !important;
            }
        }
        /* Institute panel on tablets: the sidebar keeps a readable width */
        @media screen and (min-width: 768px) and (max-width: 1199.98px) {
            main.w-100 > .row > .col-md-2.shadow.pt-4.flex-column { flex: 0 0 210px; width: 210px; max-width: 210px; }
            main.w-100 > .row > .col-md-2.shadow.pt-4.flex-column ~ .col-md-10 { flex: 1 1 0; width: auto; max-width: none; min-width: 0; }
        }
        @media screen and (max-width: 575.98px) {
            :is(#online-admission-portal, #pledge-portal) form .row > .col,
            :is(#online-admission-portal, #pledge-portal) form .row > .col-md-3 {
                flex: 0 0 100%;
                width: 100%;
                max-width: 100%;
                margin-left: 0 !important;
                margin-right: 0 !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
        }
    </style>
    {{--pagecss--}}

    {{--extra css--}}
    @yield('extracss')
    {{--extra css--}}

</head>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-R6V09G7H29"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-R6V09G7H29');
</script>

<body>

    {{ $slot }}

    {{--login-pannel modal--}}
    <x-login-panel />
    {{--login-pannel modal--}}

    {{--site assistant: hidden on the login chooser and inside a dashboard--}}
    @unless($panel)
    <x-site-assistant />
    {{--copying, printing and player downloads: every page of the site, not only the
        ones that happen to include the footer. @once in the component means a page
        that already asked for it does not get it twice. Dashboards are left out:
        the office has to be able to copy.--}}
    <x-copy-guard />
    @endunless

    {{--jquery js cdn--}}
    <script src="/lib/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    {{--jquery js cdn--}}

    {{--toastr js cdn--}}
    <script src="/lib/toastr/latest/toastr.min.js"></script>
    {{--toastr js cdn--}}

    {{--extra js cdns--}}
    @yield('extrajscdns')
    {{--extra js cdns--}}

    {{--bootstrap js cdns--}}
    <script src="/lib/bootstrap/5.3.3/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    {{--bootstrap js cdns--}}

    {{--js--}}
    <script>
        $(document).ready(function() {
            $('._customdropdown-menu').hide();
            $(document).on('click', '._customdropdown', function() {
                $(this).find('._customdropdown-menu').toggle();
                $(this).siblings('._customdropdown').find('._customdropdown-menu').hide();
            });

        });
    </script>
    {{--js--}}

    {{--extra js--}}
    @yield('extrajs')
    {{--extra js--}}

<x-digityx-auto />
</body>

</html>
@endif
