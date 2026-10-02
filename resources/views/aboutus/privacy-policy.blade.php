{{-- Privacy Policy — footer Quick Links content page. All markup/CSS/JS
     lives in the shared footer-content-page.blade.php shell; this wrapper
     only supplies the footer slug + hero tagline (include shares scope, so
     the shell picks up $footerSlug/$heroSub directly). Admin edits the body
     content in Admin Panel → Footer → Privacy Policy → Description (HTML);
     see AboutUsContent::footerPages() for the starting/default HTML. --}}
@php($footerSlug = 'privacy-policy')
@php($heroSub = 'How We Protect & Handle Your Information')

@include('aboutus.footer-content-page')
