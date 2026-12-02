{{--
    Organisation name in English, Hindi and Bengali (config/organization.php).
    variant: header (beside the site logo), footer (on maroon), panel (admin /
    institute sidebar), inline (one line, separated by dots).
--}}
@props(['variant' => 'header'])
@php($org = config('organization.name'))
@once
    {{-- Only the glyphs of the name are downloaded (Google Fonts text= subset). --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@600&family=Noto+Sans+Bengali:wght@600&display=swap&text={{ rawurlencode($org['hi'] . $org['bn']) }}">
    <style>
        .org-name { display: inline-flex; flex-direction: column; line-height: 1.15; text-align: left; white-space: nowrap; }
        .org-name .on-en { font-family: Montserrat, sans-serif; font-weight: 800; letter-spacing: .2px; }
        .org-name .on-hi { font-family: 'Noto Sans Devanagari', 'Nirmala UI', 'Mangal', sans-serif; font-weight: 600; }
        .org-name .on-bn { font-family: 'Noto Sans Bengali', 'Nirmala UI', 'Vrinda', sans-serif; font-weight: 600; }
        .org-name--header { color: {{ brand('primary', '#7A0202') }}; margin-left: 10px; }
        .org-name--header .on-en { font-size: 16px; text-transform: uppercase; }
        .org-name--header .on-hi, .org-name--header .on-bn { font-size: 13px; color: {{ brand('text_alt', '#8a3b00') }}; }
        .org-name--ondark { color: {{ brand('accent', '#FBD13A') }}; margin-left: 10px; }
        .org-name--ondark .on-en { font-size: 16px; text-transform: uppercase; }
        .org-name--ondark .on-hi, .org-name--ondark .on-bn { font-size: 13px; color: #fff; }
        .org-name--footer { color: {{ brand('accent', '#FBD13A') }}; }
        .org-name--footer .on-en { font-size: 17px; text-transform: uppercase; }
        .org-name--footer .on-hi, .org-name--footer .on-bn { font-size: 14px; color: #fff; }
        .org-name--panel { color: {{ brand('primary', '#7A0202') }}; text-align: center; align-items: center; white-space: normal; }
        .org-name--panel .on-en { font-size: 12.5px; text-transform: uppercase; }
        .org-name--panel .on-hi, .org-name--panel .on-bn { font-size: 11.5px; color: {{ brand('text_alt', '#8a3b00') }}; }
        .org-name--inline { flex-direction: row; flex-wrap: wrap; gap: 0 .5em; white-space: normal; }
        .org-name--inline > span + span::before { content: '·'; margin-right: .5em; opacity: .6; }
        /* Laptops: English name on two lines and a tighter menu, so the menu stays on one row */
        @media (min-width: 1200px) and (max-width: 1599.98px) {
            .org-name--header .on-en { font-size: 13px; white-space: normal; max-width: 200px; }
            .org-name--header .on-hi, .org-name--header .on-bn { font-size: 11px; }
            header .navbar-nav .nav-link { padding-left: .45rem !important; padding-right: .45rem !important; font-size: 13.5px; white-space: nowrap; }
        }
        @media (min-width: 1200px) and (max-width: 1299.98px) {
            header .navbar-nav .nav-link { padding-left: .3rem !important; padding-right: .3rem !important; font-size: 12.5px; }
        }
        /* Phones: the name wraps beside the logo and the menu button stays on the same row */
        @media (max-width: 575.98px) {
            header .navbar > .container-fluid { flex-wrap: nowrap; }
            header .navbar-brand { flex: 1 1 auto; min-width: 0; }
            :is(.org-name--header, .org-name--ondark) { margin-left: 6px; min-width: 0; }
            :is(.org-name--header, .org-name--ondark) .on-en { font-size: 11.5px; white-space: normal; }
            :is(.org-name--header, .org-name--ondark) .on-hi, :is(.org-name--header, .org-name--ondark) .on-bn { font-size: 10px; white-space: normal; }
        }
    </style>
@endonce
<span translate="no" {{ $attributes->merge(['class' => 'org-name notranslate org-name--' . $variant]) }}>
    <span class="on-en" lang="en">{{ $org['en'] }}</span>
    <span class="on-hi" lang="hi">{{ $org['hi'] }}</span>
    <span class="on-bn" lang="bn">{{ $org['bn'] }}</span>
</span>
