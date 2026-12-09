{{-- In every page shell: if the page shows no DIGITYX credit of its own, the script adds this slim bar at the bottom. --}}
@unless(request()->attributes->get('dgx_assets'))
@php request()->attributes->set('dgx_assets', true); @endphp
@include('components.digityx-assets')
@endunless
@php $dgxUrl = 'http://digityxindiaa.com/?utm_source=' . urlencode((string) (parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'globechealth.ac.in')) . '&utm_medium=footer_credit&utm_campaign=client_websites'; @endphp
<template id="dgx-auto-tpl"><div class="dgx-autobar"><div class="dgx-credit dgx-auto" data-dgx><span class="dgx-pre">Designed &amp; Developed by</span><a class="dgx-brand" href="{{ $dgxUrl }}" target="_blank" rel="noopener" title="DIGITYX — websites, apps &amp; software" aria-label="DIGITYX (opens in a new tab)"><span class="dgx-word">DIGITYX</span></a><span class="dgx-tag" aria-hidden="true"><span class="dgx-tag-text">Websites</span></span></div></div></template>
