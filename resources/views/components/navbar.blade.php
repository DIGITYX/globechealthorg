<header class="shadow fixed-top bg-light">
    <div id="notification-area">
        <div class="row align-items-center">
            <div class="col-md-2 px-3 py-2" style="background-color: #1B6F1B; clip-path: polygon(0 0, 80% 0, 95% 100%, 0 100%);">
                <h5 class="font-500 fze text-light text-capitalize"><i class="fa-solid fa-bullhorn fa-beat-fade me-2"></i>latest notifications</h5>
            </div>
            <div class="col-md-10">
                <marquee behavior="scroll" direction="left" onmouseover="this.stop()" onmouseleave="this.start()">
                    <ul class="mb-0">
                        <li class="font-500" style="color: #1B6F1B;">example</li>
                    </ul>
                </marquee>
            </div>
        </div>
    </div>
    <div id="functional-area">
        <div class="row py-2 px-3">
            <div class="col-md-6">
                <div class="d-flex justify-content-start align-items-center">
                    <a href="{{ route('online-application') }}" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-address-book me-2 fa-bounce"></i>online admission</a>
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-chalkboard-user me-2 fa-beat-fade"></i>online class</a>
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 no-radius"><i class="fa-solid fa-laptop-medical fa-beat me-2"></i>online exam</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end align-items-center">
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-solid fa-hand-holding-heart me-2 fa-flip"></i>donate</a>
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-3 py-2 me-2 shadow no-radius"><i class="fa-regular fa-money-bill-1 me-2 fa-shake"></i>pay now</a>
                    <a href="javascript:void(0)" class="text-capitalize fze btn shadow-none web-btn font-500 no-radius" type="button" data-bs-toggle="modal" data-bs-target="#loginPannel"><i class="fa-solid fa-circle-user fa-fade"></i></a>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg position-relative" style="background-color: #fbd13a42;">
        <div class="container-fluid px-3">
            <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="" class="web-logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" id="_all-courses-dropdown" href="javascript:void(0)"><i class="bi bi-columns-gap me-2"></i>All courses</a>
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            about us
                        </a>
                        <x-Navmenu :menuitems="[
                            ['linkName' => 'who we are', 'linkAddress' => '{{ route('why-choose-us') }}'],
                            ['linkName' => 'our vission & mission', 'linkAddress' => 'vendor-manage-products'],
                            ['linkName' => 'director message', 'linkAddress' => 'vendor-manage-products'],
                            ['linkName' => 'why choose us?', 'linkAddress' => 'vendor-manage-products'],
                            ['linkName' => 'accreditations & affiliations', 'linkAddress' => 'vendor-manage-products'],
                            ['linkName' => 'student success stories', 'linkAddress' => 'vendor-manage-products'],
                            ['linkName' => 'our facilities', 'linkAddress' => 'vendor-manage-products'],
                            ['linkName' => 'quality policy', 'linkAddress' => 'vendor-manage-products'],
                            ['linkName' => 'social responsibility', 'linkAddress' => 'vendor-manage-products'],
                            ['linkName' => 'career & opportunities', 'linkAddress' => 'vendor-manage-products'],
                        ]" />

                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            academics
                        </a>
                        
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Student Support
                        </a>
                        
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            institute zone
                        </a>
                        
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            placement
                        </a>
                        
                    </li>
                    <li class="nav-item _customdropdown">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            media
                        </a>
                        
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button">
                            blog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button">
                            career
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link main-font font-500 text-capitalize fze" href="javascript:void(0)" role="button">
                            contact us
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>