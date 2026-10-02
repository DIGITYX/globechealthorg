{{-- Student's Welfare — footer Quick Links content page (shared shell).
     The former bespoke page (hero/quick-nav/masonry services grid/grievance
     stepper/contact card) was retired; all of its content lives on as the
     seeded Description default in AboutUsContent::footerPages() and is now
     admin-editable like every other footer page. --}}
@php($footerSlug = 'students-welfare')
@php($heroSub = 'Empowering Students Beyond Education')

@include('aboutus.footer-content-page')
