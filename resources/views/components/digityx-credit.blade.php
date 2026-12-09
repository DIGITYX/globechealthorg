{{-- "Designed & Developed by DIGITYX" — the developer's credit on every page and panel.
     variant: dark (on the maroon website footer) | light (white panel bars) | auto (added by script when a page has no credit).
     The animated wordmark and rotating line run in JavaScript; with "reduce motion" they stay still. --}}
@props(['variant' => 'light'])
@php
    $dgxUrl = 'http://digityxindiaa.com/?utm_source=' . urlencode((string) (parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'globechealth.ac.in')) . '&utm_medium=footer_credit&utm_campaign=client_websites';
@endphp
<div class="dgx-credit dgx-{{ $variant }}" data-dgx>
    <span class="dgx-pre">Designed &amp; Developed by</span>
    <a class="dgx-brand" href="{{ $dgxUrl }}" target="_blank" rel="noopener" title="DIGITYX — websites, apps &amp; software" aria-label="DIGITYX (opens in a new tab)"><span class="dgx-word">DIGITYX</span></a>
    <span class="dgx-tag" aria-hidden="true"><span class="dgx-tag-text">Websites</span></span>
</div>
@unless(request()->attributes->get('dgx_assets'))
@php request()->attributes->set('dgx_assets', true); @endphp
@include('components.digityx-assets')
@endunless
