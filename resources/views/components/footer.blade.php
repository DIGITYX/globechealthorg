@php
    // Self-contained so the counter is correct on every page that renders the
    // footer, honouring the static/dynamic toggle from landing_statistics.
    $__visitorStat = \App\Models\LandingStatistic::where('stat_key', 'unique_visitors')->first();        $uniqueVisitors = $__visitorStat
        ? ($__visitorStat->use_dynamic ? \App\Models\VisitorLog::count() : $__visitorStat->stat_value)
        : \App\Models\VisitorLog::count();

    // Admin info (address / phone / email / social links) comes from the admin
    // panel "Home → Admin Info" section when it is active; otherwise fall back
    // to the static defaults below.
    $useInfo = (isset($adminInfo) && $adminInfo && $adminInfo->is_active) ? $adminInfo : null;
    $footAddress   = $useInfo && $useInfo->address ? $useInfo->address : org_contact('address', ('' . org_contact('address', 'Ground Flr Right Side Blk, 4 Debinibas Road, Motijheel, Dumdum') . ', Kolkata-700074'));
    $footPhone     = $useInfo && $useInfo->phone ? $useInfo->phone : org_contact('phone', '+91 9432 719 713');
    $footEmail     = $useInfo && $useInfo->email ? $useInfo->email : org_contact('email', 'globechealth@gmail.com');
    $footFacebook  = $useInfo && $useInfo->facebook ? $useInfo->facebook : 'javascript:void(0)';
    $footTwitter   = $useInfo && $useInfo->twitter ? $useInfo->twitter : 'javascript:void(0)';
    $footLinkedin  = $useInfo && $useInfo->linkedin ? $useInfo->linkedin : 'javascript:void(0)';
    $footInstagram = $useInfo && $useInfo->instagram ? $useInfo->instagram : 'javascript:void(0)';
    $footYoutube   = $useInfo && $useInfo->youtube ? $useInfo->youtube : 'javascript:void(0)';
    $footThread    = $useInfo && $useInfo->thread ? $useInfo->thread : 'https://www.threads.net/@globechealth';
    $footTel       = preg_replace('/[^0-9+]/', '', $footPhone);
    $visitorDigits = str_pad($uniqueVisitors ?? 0, 5, '0', STR_PAD_LEFT);
@endphp
<footer style="background-color: {{ brand('primary', '#7A0202') }};">
    <style>
        footer .footer-map { width: 100%; max-width: 340px; height: 190px; }
        footer .footer-visitors { max-width: 340px; }
        footer .footer-visitors .visitor-digit { min-width: 40px; font-size: 18px; }
    </style>
    <div class="container-fluid p-3">
        <div class="row">
            <div class="col-md-3">
                <div class="card border-0 bg-transparent">
                    <div class="card-body">
                        <div class="footer-brand d-flex align-items-center gap-3 mb-3">
                            <img loading="lazy" decoding="async" src="{{ brand_asset('assets/images/logo-web.png') }}" alt="" width="60" height="55" style="width:60px;height:auto;background:#fff;border-radius:50%;padding:3px;flex:0 0 auto;">
                            <x-org-name variant="footer" style="white-space:normal;" />
                        </div>
                        <h4 class="web-font-2 text-capitalize fze-1 font-500 mb-3">
                            <div class="d-flex align-items-center">
                                <img loading="lazy" decoding="async" src="{{ asset('assets/images/footer-office.png') }}" alt="office-img" class="office-img me-2">
                                head office
                            </div>
                        </h4>
                        <h6 class="fze text-capitalize web-font-2 mb-2 d-flex">
                            <i class="bi bi-pin-map-fill me-2"></i>
                            <span class="text-light">{{ $footAddress }}</span>
                        </h6>
                        <a href="tel:{{ $footTel }}">
                            <h6 class="fze text-capitalize web-font-2 mb-2"><i class="bi bi-telephone-plus-fill me-2"></i><span class="text-light">{{ $footPhone }}</span></h6>
                        </a>
                        <a href="mailto:{{ $footEmail }}">
                            <h6 class="fze web-font-2 mb-3"><i class="bi bi-envelope-at-fill me-2"></i><span class="text-light">{{ $footEmail }}</span></h6>
                        </a>
                        <h5 class="text-capitalize fze-1 text-light mb-2">follow us:</h5>
                        <div class="d-flex align-items-center mb-3">
                            <a href="{{ $footFacebook }}" target="_blank" rel="noopener" aria-label="Facebook" class="me-2 fze _links rounded-circle" style="background-color: {{ brand('accent', '#fbd13a') }}; color: #1877F2;"><i class="bi bi-facebook"></i></a>
                            <a href="{{ $footTwitter }}" target="_blank" rel="noopener" aria-label="X (Twitter)" class="me-2 fze _links rounded-circle text-black" style="background-color: {{ brand('accent', '#fbd13a') }};"><i class="bi bi-twitter-x"></i></a>
                            <a href="{{ $footLinkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn" class="me-2 fze _links rounded-circle" style="background-color: {{ brand('accent', '#fbd13a') }}; color: #0077B5;"><i class="bi bi-linkedin"></i></a>
                            <a href="{{ $footInstagram }}" target="_blank" rel="noopener" aria-label="Instagram" class="me-2 fze _links rounded-circle" style="background-color: {{ brand('accent', '#fbd13a') }}; color: rgb(188, 42, 141)"><i class="bi bi-instagram"></i></a>
                            <a href="{{ $footYoutube }}" target="_blank" rel="noopener" aria-label="YouTube" class="me-2 fze _links rounded-circle" style="background-color: {{ brand('accent', '#fbd13a') }}; color: #FF0000;"><i class="bi bi-youtube"></i></a>
                            <a href="{{ $footThread }}" target="_blank" rel="noopener" aria-label="Threads" class="fze _links rounded-circle text-black" style="background-color: {{ brand('accent', '#fbd13a') }};"><i class="bi bi-threads"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-transparent">
                    <div class="card-body d-flex justify-content-center align-items-start w-100">
                        <div>
                            <h4 class="web-font-2 text-capitalize fze-1 font-500 mb-4">Quick Links</h4>
                            <ul class="ps-0">
                                @php($footerLinkPages = \App\Models\AboutUsContent::footerPages())
                                @foreach($footerLinkPages as $footerSlug => $footerCfg)
                                @php($footerLink = \App\Models\AboutUsContent::map($footerSlug)['link'] ?? [])
                                <li class="fze text-capitalize {{ $loop->last ? '' : 'mb-2' }}">
                                    <a href="{{ trim((string) ($footerLink['body'] ?? '')) !== '' ? $footerLink['body'] : 'javascript:void(0)' }}" @if(trim((string) ($footerLink['body'] ?? '')) !== '') target="_blank" @endif class="text-light">{{ $footerLink['title'] ?? $footerCfg['nav'] }}</a>
                                </li>
                                @endforeach
                                {{-- Fixed, not office-managed: these two are services of the
                                     Council, not pages whose wording changes. --}}
                                <li class="fze text-capitalize mt-2"><a href="{{ route('pay-online') }}" class="text-light">Pay online &amp; bank details</a></li>
                                <li class="fze text-capitalize"><a href="{{ route('downloads') }}" class="text-light">Downloads</a></li>
                                <li class="fze text-capitalize"><a href="{{ route('report-fraud') }}" class="text-light">Report fraud</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-transparent d-flex justify-content-center align-items-start">
                    <div class="card-body">
                        <div>
                            <h4 class="web-font-2 text-capitalize fze-1 font-500 mb-4">Activities</h4>
                            <ul class="ps-0">
                                @php($activityPages = \App\Models\AboutUsContent::activityPages())
                                @foreach($activityPages as $activityPageKey => $activityCfg)
                                @php($activityLink = \App\Models\AboutUsContent::map($activityPageKey)['link'] ?? [])
                                <li class="fze text-capitalize {{ $loop->last ? '' : 'mb-2' }}">
                                    <a href="{{ trim((string) ($activityLink['body'] ?? '')) !== '' ? $activityLink['body'] : 'javascript:void(0)' }}" @if(trim((string) ($activityLink['body'] ?? '')) !== '') target="_blank" @endif class="text-light">{{ $activityLink['title'] ?? $activityCfg['nav'] }}</a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-transparent d-flex float-end align-items-center">
                    <div class="card-body">
                        <h4 class="web-font-2 text-capitalize fze-1 font-500 mb-3">our location</h4>
                        <div class="card shadow rounded-2 border-0 footer-map">
                            <div class="card-body p-2">
                                <iframe title="Our location on Google Maps" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3682.8788119123624!2d88.408240576!3d22.621000231193452!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a02753f09f54a6f%3A0x8914b87f94089b60!2sGLOBE%20ALLIED%20HEALTHCARE%20SKILL%20COUNCIL!5e0!3m2!1sen!2sin!4v1739424644964!5m2!1sen!2sin" class="h-100 w-100 rounded-2" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                        <div class="footer-visitors mt-3">
                            <h4 class="text-light text-capitalize fze-1 font-500 mb-2">website visitors</h4>
                            <div id="visitor-counter" class="d-flex align-items-center">
                                @foreach(str_split($visitorDigits) as $digit)
                                <button class="btn web-btn-3 border-0 shadow-none me-1 font-500 visitor-digit" type="button">{{ $digit }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 d-flex align-items-center justify-content-center">
                <div class="_line rounded-pill my-2"></div>
            </div>
            <div class="col-md-12 d-flex align-items-center justify-content-between my-3 px-3">
                <x-digityx-credit variant="dark" />
                <h6 class="fze text-capitalize text-light">copyright @ 2017-{{ date('Y') }}, {{ org_name('globe allied healthcare skill council') }}, all rights reserved</h6>
            </div>
            {{-- Freepik's Free Licence asks for a credit wherever its images are
                 used. The stock photographs on the About-us pages are ours to
                 serve but not ours to own, so the credit belongs here, on every
                 page, rather than on one page a reader may never open. No
                 text-capitalize: the name is Freepik, not FreePik. --}}
            <div class="col-md-12 text-center pb-3 px-3">
                <small class="text-light opacity-75" style="font-size: .72rem;">
                    Some photographs on this site are stock images from
                    <a href="https://www.freepik.com" class="text-light" rel="noopener nofollow" target="_blank">Freepik</a>.
                </small>
            </div>
        </div>
    </div>
</footer>

<x-whatsapp-button />