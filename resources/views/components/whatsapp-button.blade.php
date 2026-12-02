{{-- Floating WhatsApp chat button. Uses the phone number from Admin Panel → Admin Info
     (same number as the footer). Self-contained so it also works on pages with their own design. --}}
@php
    $waInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active && $adminInfo->phone) ? $adminInfo->phone : org_contact('phone', '+91 9432 719 713');
    $waNumber = ltrim(preg_replace('/[^0-9+]/', '', $waInfo), '+');
    if (strlen($waNumber) === 10) {
        $waNumber = '91' . $waNumber;
    }
@endphp
<a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode(('Hello, I would like to know more about ' . org_name('Globe Allied Healthcare Skill Council') . ' courses.')) }}"
   class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
    <svg viewBox="0 0 32 32" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M16.04 3C9 3 3.3 8.7 3.3 15.74c0 2.25.6 4.45 1.72 6.39L3.2 29l7.06-1.79a12.7 12.7 0 0 0 5.78 1.38h.01c7.03 0 12.75-5.71 12.75-12.75S23.08 3 16.04 3Zm0 23.4h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-4.19 1.06 1.12-4.08-.25-.42a10.6 10.6 0 1 1 9.12 5.15Zm5.81-7.94c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.18.21-.37.24-.69.08-.32-.16-1.34-.49-2.55-1.57-.94-.84-1.58-1.88-1.76-2.2-.18-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.71-1.71-.97-2.34-.26-.62-.52-.53-.71-.54h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65 0 1.57 1.14 3.08 1.3 3.29.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.45.21 2 .13.61-.09 1.88-.77 2.14-1.51.27-.74.27-1.38.19-1.51-.08-.13-.29-.21-.61-.37Z"/></svg>
    <span class="whatsapp-float-text">Chat with us</span>
</a>
<style>
    .whatsapp-float {
        position: fixed;
        right: 18px;
        bottom: 18px;
        z-index: 1040;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 16px;
        border-radius: 999px;
        background: #1B6F1B;
        color: #fff !important;
        font: 600 15px/1 Montserrat, Arial, sans-serif;
        text-decoration: none !important;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .25);
        transition: transform .15s ease, background-color .15s ease;
    }
    .whatsapp-float:hover { background: #145514; transform: translateY(-2px); }
    .whatsapp-float:focus-visible { outline: 3px solid {{ brand('accent', '#FBD13A') }}; outline-offset: 2px; }
    @media screen and (max-width: 767.98px) {
        .whatsapp-float { right: 12px; bottom: 12px; padding: 12px; }
        .whatsapp-float-text { display: none; }
    }
    @media print { .whatsapp-float { display: none; } }
</style>

{{-- Every public page that shows this button also gets the copy guard. --}}
<x-copy-guard />
