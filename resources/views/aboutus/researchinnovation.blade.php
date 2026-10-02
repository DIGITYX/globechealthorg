{{-- Research & Innovation — navbar Academics content page (shared shell).
     NOTE: the footer Activities group already owns /research-innovation, so
     this navbar page uses the free route path /researchinnovation instead.
     Body content is added by the admin via Description (HTML). --}}
@php($footerSlug = 'researchinnovation')
@php($pageKey = 'navbar-researchinnovation')

@include('aboutus.footer-content-page')
