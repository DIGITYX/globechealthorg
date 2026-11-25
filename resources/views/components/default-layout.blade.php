@props(['subheading' => ''])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="Csrf-token" content="{{ csrf_token() }}">
    <title>@if($subheading){{ $subheading }} |@endif {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/images/logo-icon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo-web.png') }}">

    {{--bootstrap css cdn--}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{--bootstrap css cdn--}}

    {{--remix icon cdn--}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css" integrity="sha512-kJlvECunwXftkPwyvHbclArO8wszgBGisiLeuDFwNM8ws+wKIw0sv1os3ClWZOcrEB2eRXULYUsm8OVRGJKwGA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{--remix icon cdn--}}

    {{--fontawesome css cdn--}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{--fontawesome css cdn--}}

    {{--google font cdn--}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    {{--google font cdn--}}

    {{--google font cdn 2--}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    {{--google font cdn 2--}}

    {{--bootstrap icons cdn--}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{--bootstrap icons cdn--}}

    {{--toastr css cdn--}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    {{--toastr css cdn--}}

    {{--page meta tags (description / keywords / open graph) — SEO, never rendered--}}
    @php
        $seoTitle = ($subheading ? $subheading . ' | ' : '') . config('app.name');
        $seoDescription = 'Globe Allied Healthcare Skill Council (GAHSC), Kolkata: allied healthcare and paramedical skill courses with hands-on hospital training. Affiliated to WBSCTVESD, Government of West Bengal. Apply online.';
        $seoImage = asset('assets/images/logo.png');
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
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => config('organization.name.en'),
        'alternateName' => [config('organization.name.hi'), config('organization.name.bn'), config('organization.short')],
        'url' => url('/'),
        'logo' => $seoImage,
        'email' => 'globechealth@gmail.com',
        'telephone' => '+91 9432 719 713',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Ground Flr Right Side Blk, 4 No Debinibas Road, Motijheel, Telipukur, Dumdum',
            'addressLocality' => 'Kolkata',
            'postalCode' => '700074',
            'addressRegion' => 'West Bengal',
            'addressCountry' => 'IN',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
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
            color: #7A0202 !important;
        }

        .second-font {
            color: #FBD13A;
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
            background-color: #7A0202;
            color: #FBD13A;
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        .web-btn:hover {
            background-color: #7A0202;
            color: #FBD13A;
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        .web-btn-2 {
            color: #7A0202;
            background-color: #FBD13A;
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        .web-btn-2:hover {
            color: #FBD13A;
            background-color: #7A0202;
            transition: 0.3s ease-in-out;
            border: 1px solid #FBD13A;
        }

        .web-btn-3 {
            color: #FBD13A;
            background-color: #7A0202;
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        .web-btn-3:hover {
            color: #7A0202;
            background-color: #FBD13A;
            transition: 0.3s ease-in-out;
            border: 1px solid #7A0202;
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
            background-color: #7A0202;
        }

        #functional-area .web-btn {
            background-color: #FBD13A;
            color: #7A0202;
            transition: 0.3s ease-in-out;
            border: 1px solid transparent;
        }

        #functional-area .web-btn:hover {
            color: #FBD13A;
            background-color: #7A0202;
            border: 1px solid #FBD13A;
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
            color: #FBD13A;
        }

        footer .office-img {
            height: 4vh;
            margin-top: -10px;
        }

        footer .web-btn-3 {
            background-color: #FBD13A;
            color: #7A0202;
            transition: 0.3s ease-in-out;
        }

        footer ._line {
            height: .5vh;
            background-color: #FBD13A;
            width: 98%;
        }

        footer ._links {
            padding-inline: 12px;
            padding-block: 8px;
        }

        /* loginPannel start */
        #loginPannel .modal-content {
            background-color: #F9EFC8;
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
           the `.main-font` class whose `color: #7A0202 !important` would
           otherwise paint maroon text on the maroon background (unreadable). ── */
        #liveToast {
            background-color: #7a0202 !important;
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

    {{--jquery js cdn--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    {{--jquery js cdn--}}

    {{--toastr js cdn--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    {{--toastr js cdn--}}

    {{--extra js cdns--}}
    @yield('extrajscdns')
    {{--extra js cdns--}}

    {{--bootstrap js cdns--}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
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

</body>

</html>