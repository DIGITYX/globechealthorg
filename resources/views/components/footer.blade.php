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
    $footAddress   = $useInfo && $useInfo->address ? $useInfo->address : 'Ground Flr Right Side Blk, 4 Debinibas Road, Motijheel, Dumdum, Kolkata-700074';
    $footPhone     = $useInfo && $useInfo->phone ? $useInfo->phone : '+91 9432 719 713';
    $footEmail     = $useInfo && $useInfo->email ? $useInfo->email : 'globechealth@gmail.com';
    $footFacebook  = $useInfo && $useInfo->facebook ? $useInfo->facebook : 'javascript:void(0)';
    $footTwitter   = $useInfo && $useInfo->twitter ? $useInfo->twitter : 'javascript:void(0)';
    $footLinkedin  = $useInfo && $useInfo->linkedin ? $useInfo->linkedin : 'javascript:void(0)';
    $footInstagram = $useInfo && $useInfo->instagram ? $useInfo->instagram : 'javascript:void(0)';
    $footYoutube   = $useInfo && $useInfo->youtube ? $useInfo->youtube : 'javascript:void(0)';
    $footThread    = $useInfo && $useInfo->thread ? $useInfo->thread : 'https://www.threads.net/@globechealth';
    $footTel       = preg_replace('/[^0-9+]/', '', $footPhone);
@endphp
<section id="all-courses-pannel-area">
    <div class="container-fluid">
        <div class="_all-courses-pannel rounded-2 p-1">
            <div class="card position-relative h-100 w-100" style="background-color: #7A0202;">
                <div class="card-body">
                    <button type="button" class="position-absolute top-0 end-0 btn border-0 shadow-none _close fze-1 second-font"><i class="fa-solid fa-xmark "></i></button>
                </div>
            </div>
        </div>
    </div>
</section>
<footer style="background-color: #7A0202;">
    <div class="container-fluid p-3">
        <div class="row">
            <div class="col-md-3">
                <div class="card border-0 bg-transparent">
                    <div class="card-body">
                        <h4 class="web-font-2 text-capitalize fze-1 font-500 mb-4">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('assets/images/footer-office.png') }}" alt="office-img" class="office-img me-2">
                                head office
                            </div>
                        </h4>
                        <h6 class="fze text-capitalize web-font-2 mb-4 d-flex">
                            <i class="bi bi-pin-map-fill me-2"></i>
                            <span class="text-light">{{ $footAddress }}</span>
                        </h6>
                        <a href="tel:{{ $footTel }}">
                            <h6 class="fze text-capitalize web-font-2 mb-4"><i class="bi bi-telephone-plus-fill me-2"></i><span class="text-light">{{ $footPhone }}</span></h6>
                        </a>
                        <a href="mailto:{{ $footEmail }}">
                            <h6 class="fze web-font-2 mb-5"><i class="bi bi-envelope-at-fill me-2"></i><span class="text-light">{{ $footEmail }}</span></h6>
                        </a>
                        <h5 class="text-capitalize fze-1 text-light mb-2">follow us:</h5>
                        <div class="d-flex align-items-center mb-5">
                            <a href="{{ $footFacebook }}" target="_blank" rel="noopener" class="me-2 fze _links rounded-circle" style="background-color: #fbd13a; color: #1877F2;"><i class="bi bi-facebook"></i></a>
                            <a href="{{ $footTwitter }}" target="_blank" rel="noopener" class="me-2 fze _links rounded-circle text-black" style="background-color: #fbd13a;"><i class="bi bi-twitter-x"></i></a>
                            <a href="{{ $footLinkedin }}" target="_blank" rel="noopener" class="me-2 fze _links rounded-circle" style="background-color: #fbd13a; color: #0077B5;"><i class="bi bi-linkedin"></i></a>
                            <a href="{{ $footInstagram }}" target="_blank" rel="noopener" class="me-2 fze _links rounded-circle" style="background-color: #fbd13a; color: rgb(188, 42, 141)"><i class="bi bi-instagram"></i></a>
                            <a href="{{ $footYoutube }}" target="_blank" rel="noopener" class="me-2 fze _links rounded-circle" style="background-color: #fbd13a; color: #FF0000;"><i class="bi bi-youtube"></i></a>
                            <a href="{{ $footThread }}" target="_blank" rel="noopener" class="fze _links rounded-circle text-black" style="background-color: #fbd13a;"><i class="bi bi-threads"></i></a>
                        </div>
                        <div class="d-flex align-items-center" style="margin-top: 4vh;">
                            <h4 class="text-light text-capitalize fze-1 font-500 me-2">website visitors</h4>
                            <div id="visitor-counter" class="d-flex align-items-center">
                                @php
                                    $visitorDigits = str_pad($uniqueVisitors ?? 0, 5, '0', STR_PAD_LEFT);
                                @endphp
                                @foreach(str_split($visitorDigits) as $digit)
                                <button class="btn web-btn-3 border-0 shadow-none me-1 font-500 visitor-digit" type="button">{{ $digit }}</button>
                                @endforeach
                            </div>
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
                                <li class="fze text-capitalize mb-2"><a href="https://ndl.iitkgp.ac.in/" target="_blank" class="text-light">digital library</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Student's Welfare</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Privacy Policy</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Disclaimer</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Certification Verification</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Code of Conduct</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Policies & Guidelines</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Terms & Conditions</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">FAQs & Support</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Latest News & Updates</a></li>
                                <li class="fze text-capitalize"><a href="javascript:void(0)" class="text-light">Refund & Cancellation Policy</a></li>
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
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Workshops & Training</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Seminars & Webinars</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Industry Collaborations</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Research & Innovation</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Community Outreach Programs</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Social Welfare Activities</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Skill Development Camps</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Cultural & Sports Activities</a></li>
                                <li class="fze text-capitalize mb-2"><a href="javascript:void(0)" class="text-light">Awareness Programs</a></li>
                                <li class="fze text-capitalize"><a href="javascript:void(0)" class="text-light">Annual Events & Celebrations</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-transparent d-flex float-end align-items-center">
                    <div class="card-body">
                        <h4 class="web-font-2 text-capitalize fze-1 font-500 mb-4">our location</h4>
                        <div class="card shadow rounded-2 border-0" style="height: 38vh; width: 50vh;">
                            <div class="card-body">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3682.8788119123624!2d88.408240576!3d22.621000231193452!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a02753f09f54a6f%3A0x8914b87f94089b60!2sGLOBE%20ALLIED%20HEALTHCARE%20SKILL%20COUNCIL!5e0!3m2!1sen!2sin!4v1739424644964!5m2!1sen!2sin" class="h-100 w-100 rounded-2" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 d-flex align-items-center justify-content-center">
                <div class="_line rounded-pill my-2"></div>
            </div>
            <div class="col-md-12 d-flex align-items-center justify-content-between my-3 px-3">
                <h6 class="fze text-capitalize text-light">design & developed by <a href="https://digityxindiaa.in/" target="_blank" class="web-font-2 fw-bold">DIGITYX</a></h6>
                <h6 class="fze text-capitalize text-light">copyright @ 2017-{{ date('Y') }}, globe allied healthcare skill council, all rights reserved</h6>
            </div>
        </div>
    </div>
</footer>