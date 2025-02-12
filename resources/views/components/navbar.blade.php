<header class="shadow fixed-top">
    <div id="notification-area">
        <div class="row align-items-center">
            <div class="col-md-2 px-3 py-2" style="background-color: #1B6F1B; clip-path: polygon(0 0, 80% 0, 95% 100%, 0 100%);">
                <h5 class="font-500 fze text-light text-capitalize"><i class="fa-solid fa-bullhorn me-2"></i>latest notifications</h5>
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
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-4 py-2 me-2 shadow no-radius"><i class="fa-solid fa-address-book me-2"></i>online admission</a>
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-4 py-2 me-2 shadow no-radius"><i class="fa-solid fa-chalkboard-user me-2"></i>online class</a>
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-4 py-2 no-radius"><i class="bi bi-person-workspace me-2"></i>online exam</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end align-items-center">
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-4 py-2 me-2 shadow no-radius"><i class="fa-solid fa-hand-holding-heart me-2"></i>donate</a>
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 px-4 py-2 me-2 shadow no-radius"><i class="fa-regular fa-money-bill-1 me-2"></i>pay now</a>
                    <a href="" class="text-capitalize fze btn shadow-none web-btn font-500 no-radius"><i class="fa-solid fa-circle-user"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div id="contact-area">

    </div>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-3">
            <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="" class="web-logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Link</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Dropdown
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
</header>