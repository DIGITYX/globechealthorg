{{-- Privacy Policy — footer Quick Links content page. All markup/CSS/JS
     lives in the shared footer-content-page.blade.php shell; this wrapper
     only supplies the footer slug (include shares scope). Admin edits the
     body content in Admin Panel → Footer → Privacy Policy → Description
     (HTML); see AboutUsContent::footerPages() for the starting/default HTML. --}}
@php($footerSlug = 'privacy-policy')

@include('aboutus.footer-content-page')
