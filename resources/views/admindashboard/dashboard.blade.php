<x-DefaultLayout subheading="Admin">
    <section id="dashboard">
        <div class="row h-100">
            <div class="col-md-2">
                <nav class="navbar navbar-expand-lg bg-white shadow flex-column h-100 position-fixed" style="width: 16.6%;">
                    <div class="container-fluid flex-column">
                        <a class="navbar-brand me-0" href="{{ route('admindashboard') }}">
                            <div class="d-flex justify-content-center align-items-center">
                                <img src="{{ asset('assets/images/logo.png') }}" alt="main-logo" class="main-logo">
                            </div>
                            <h4 class="text-center mt-2 mb-4 main-font fze fw-bold">Admin Panel</h4>
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse flex-column w-100" id="navbarSupportedContent">
                            <ul class="navbar-nav admin-navigation flex-column w-100">
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item-active mb-2">
                                    <a id="dasboard-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-columns-gap me-2"></i>
                                                dashboard
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="home-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-house-gear me-2"></i>
                                                home
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="about-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-file-earmark-person me-2"></i>
                                                about us
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="academics-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-journal-bookmark me-2"></i>
                                                academics
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="students-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-backpack3 me-2"></i>
                                                new students
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="old-students-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-duffle me-2"></i>
                                                old students
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="institutes-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-building-add me-2"></i>
                                                institute
                                            </div>
                                            <i class="fa-solid fa-angle-right"></i>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="placements-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-award me-2"></i>
                                                placement
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="media-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-image me-2"></i>
                                                media
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item w-100 rounded-3 px-2 admin-nav-item mb-2">
                                    <a id="blogs-nav" class="nav-link fze font-500 main-font fze text-capitalize" href="javascript:void(0)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="align-items-center d-flex justify-content-start">
                                                <i class="bi bi-substack me-2"></i>
                                                blog
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="col-md-10 position-relative">
                <nav class="navbar navbar-expand-lg bg-white shadow sticky-top">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <form class="d-flex" role="search">
                                    <input class="form-control me-2 main-font shadow-none" type="search" placeholder="Search" aria-label="Search">
                                    <button class="btn btn-outline-success shadow-none" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </form>
                            </ul>
                            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                                <li class="nav-item me-2">
                                    <a class="nav-link fze main-font" href="javascript:void(0)"><i class="fa-regular fa-bell"></i></a>
                                </li>
                                <li class="nav-item me-2">
                                    <div class="btn-group">
                                        <button class="btn border-0 shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-moon-stars-fill fze main-font"></i>
                                        </button>
                                        <ul class="dropdown-menu border-0 shadow-sm no-radius dropdown-menu-lg-end mt-3">
                                            <li><a class="dropdown-item main-font" href="javascript:void(0)"><i class="bi bi-brightness-high me-2"></i>Light</a></li>
                                            <li><a class="dropdown-item main-font" href="javascript:void(0)"><i class="bi bi-moon-stars-fill me-2"></i>Dark</a></li>
                                            <li><a class="dropdown-item main-font" href="javascript:void(0)"><i class="bi bi-brilliance me-2"></i>Auto</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <div class="btn-group">
                                        <button class="btn border-0 shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <img src="{{ asset('assets/images/logo.png') }}" alt="profile-logo" class="profile-logo shadow-sm rounded-2">
                                        </button>
                                        <ul class="dropdown-menu border-0 shadow-sm no-radius dropdown-menu-lg-end mt-2">
                                            <li><a class="dropdown-item text-capitalize main-font" href="javascript:void(0)"><i class="bi bi-person-bounding-box me-2"></i>Profile setting</a></li>
                                            <li><a class="dropdown-item text-capitalize main-font" href="{{ route('admin-password-change') }}" target="_blank"><i class="bi bi-pass-fill me-2"></i>change password</a></li>
                                            <li>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <p class="dropdown-item">
                                                        <button type="submit" class="btn border-0 shadow-none text-capitalize main-font p-0"><i class="bi bi-power me-2"></i>Logout</button>
                                                    </p>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <div class="p-3" style="height: 90vh;">
                    <div class="card border-0 no-radius h-100">
                        <div class="card-body">
                            <div class="card border-0 h-100" style="background-color: #FFF9F9;">
                                <div class="card-body all-details">
                                    <div class="dashboard-view-data">
                                    </div>
                                    <div class="landing-content-view-data">
                                        <div class="container-fluid">
                                            <div class="d-flex justify-content-center align-items-center w-100">
                                                <form id="landing-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="landing-content-view-data-form-result"></div>
                                                    <div class="mb-3">
                                                        <label for="website-headline" class="form-label fze main-font font-500">Headline</label>
                                                        <input type="text" class="form-control shadow-none fze main-font" id="website-headline" name="website-headline">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="website-video-tagline" class="form-label fze main-font font-500">Video Tagline</label>
                                                        <textarea class="form-control shadow-none fze main-font" id="website-video-tagline" rows="3" name="website-video-tagline"></textarea>
                                                    </div>
                                                    <div class="mb-5">
                                                        <label for="website-video" class="form-label fze main-font font-500">Video</label>
                                                        <input class="form-control shadow-none fze main-font" type="file" id="website-video" name="website-video" accept=".mp4,.avi,.mkv">
                                                    </div>
                                                    <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="campus-images-content-view-data">
                                        <div class="container-fluid">
                                            <form id="campus-images-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="campus-images-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-campus-images-tagline" class="form-label fze main-font font-500">Campus Images Tagline</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-campus-images-tagline" rows="3" name="website-campus-images-tagline"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-campus-images" class="form-label fze main-font font-500">Campus Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-campus-images" name="website-campus-images" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card border-bottom-0 mt-3 bg-transparent">
                                                <div class="card-body pb-0">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">Sr. No.</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-5" style="color: #7a0202 !important;">Campus img tagline</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-3" style="color: #7a0202 !important;">Campus img</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">action</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card shadow-sm bg-transparent border-top-0 __data" style="height: 35vh; overflow-y: scroll;">
                                                <div class="card-body">
                                                    <table id="campus-images-content-view-data-table" class="table table-bordered table-striped table-hover">
                                                        <div class="show-result-images-content-view-data"></div>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="notices-content-view-data">
                                        <div class="container-fluid">
                                            <form id="notices-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2" enctype="multipart/form-data">
                                                @csrf
                                                <div class="notices-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-notices-content" class="form-label fze main-font font-500">Notices Content</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-notices-content" rows="3" name="website-notices-content"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-notices-file" class="form-label fze main-font font-500">Notices File</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-notices-file" name="website-notices-file" accept=".pdf">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card border-bottom-0 mt-3 bg-transparent">
                                                <div class="card-body pb-0">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">Sr. No.</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-5" style="color: #7a0202 !important;">Notice content</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-3" style="color: #7a0202 !important;">notice file</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">action</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card shadow-sm bg-transparent border-top-0 __data" style="height: 35vh; overflow-y: scroll;">
                                                <div class="card-body">
                                                    <table id="notices-content-view-data-table" class="table table-bordered table-striped table-hover">
                                                        <div class="show-result-notice-content-view-data"></div>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="courses-content-view-data">
                                        <div class="container-fluid">
                                            <form id="courses-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2" enctype="multipart/form-data">
                                                @csrf
                                                <div class="courses-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-course-about" class="form-label fze main-font font-500">About Course</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-course-about" rows="3" name="website-course-about"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-course-image-tags" class="form-label fze main-font font-500">Course Image Tags</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-course-image-tags" rows="3" name="website-course-image-tags"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-course-image" class="form-label fze main-font font-500">Course Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-course-image" name="website-course-image" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card border-bottom-0 mt-3 bg-transparent">
                                                <div class="card-body pb-0">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">Sr. No.</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-4" style="color: #7a0202 !important;">about course</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">course image</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">course image tags</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">action</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card shadow-sm bg-transparent border-top-0 __data" style="height: 18vh; overflow-y: scroll;">
                                                <div class="card-body">
                                                    <table id="courses-content-view-data-table" class="table table-bordered table-striped table-hover">
                                                        <div class="show-result-courses-content-view-data"></div>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="youtube-videos-content-view-data">
                                        <div class="container-fluid">
                                            <form id="youtube-videos-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="youtube-videos-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-youtube-videos-images-tags" class="form-label fze main-font font-500">Videos Image Tags</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-youtube-videos-images-tags" rows="3" name="website-youtube-videos-images-tags"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-youtube-videos-url" class="form-label fze main-font font-500">Videos Url</label>
                                                    <input class="form-control shadow-none fze main-font" id="website-youtube-videos-url" name="website-youtube-videos-url">
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-video-image" class="form-label fze main-font font-500">Videos Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-video-image" name="website-video-image" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card border-bottom-0 mt-3 bg-transparent">
                                                <div class="card-body pb-0">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">Sr. No.</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">video image tags</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-3" style="color: #7a0202 !important;">video image urls</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-3" style="color: #7a0202 !important;">image</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">action</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card shadow-sm bg-transparent border-top-0 __data" style="height: 25vh; overflow-y: scroll;">
                                                <div class="card-body">
                                                    <table id="youtube-videos-content-view-data-table" class="table table-bordered table-striped table-hover">
                                                        <div class="show-youtube-content-view-data"></div>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="placement-partners-content-view-data">
                                        <div class="container-fluid">
                                            <form id="placement-partners-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="placement-partners-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-partner-name" class="form-label fze main-font font-500">Partner name</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-partner-name" rows="3" name="website-partner-name"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-partner-image" class="form-label fze main-font font-500">Partner Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-partner-image" name="website-partner-image" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card border-bottom-0 mt-3 bg-transparent">
                                                <div class="card-body pb-0">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">Sr. No.</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-5" style="color: #7a0202 !important;">partners name</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-3" style="color: #7a0202 !important;">partners image</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">action</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card shadow-sm bg-transparent border-top-0 __data" style="height: 35vh; overflow-y: scroll;">
                                                <div class="card-body">
                                                    <table id="placement-partners-content-view-data-table" class="table table-bordered table-striped table-hover">
                                                        <div class="show-placement-partners-content-view-data"></div>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="membership-images-content-view-data">
                                        <div class="container-fluid">
                                            <form id="membership-images-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="membership-images-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-member-name" class="form-label fze main-font font-500">Member name</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-member-name" rows="3" name="website-member-name"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-member-image" class="form-label fze main-font font-500">Member Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-member-image" name="website-member-image" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card border-bottom-0 mt-3 bg-transparent">
                                                <div class="card-body pb-0">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">Sr. No.</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-5" style="color: #7a0202 !important;">members name</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-3" style="color: #7a0202 !important;">members image</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">action</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card shadow-sm bg-transparent border-top-0 __data" style="height: 35vh; overflow-y: scroll;">
                                                <div class="card-body">
                                                    <table id="membership-images-content-view-data-table" class="table table-bordered table-striped table-hover">
                                                        <div class="show-member-content-view-data"></div>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="testimonials-content-view-data">
                                        <div class="container-fluid">
                                            <div class="d-flex justify-content-center align-items-center w-100">
                                                <form class="w-100 p-3 border shadow-sm rounded-2">
                                                    @csrf
                                                    <div class="card mb-3">
                                                        <div class="row g-0 align-items-center">
                                                            <div class="col-md-2">
                                                                <img src="..." class="img-fluid rounded-start" alt="...">
                                                            </div>
                                                            <div class="col-md-9">
                                                                <div class="card-body">
                                                                    <h5 class="card-title main-font fze text-capitalize font-500">Card title</h5>
                                                                    <p class="card-text main-font fze text-capitalize">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-1 d-flex justify-content-center align-items-center">
                                                                <div class="form-check">
                                                                    <input type="checkbox" class="form-check-input shadow-none" id="testimonials-check">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="blogs-content-view-data">
                                        <div class="container-fluid">
                                            <form id="blogs-content-view-data-form" class="w-100 p-3 border shadow-sm rounded-2">
                                                @csrf
                                                <div class="blogs-content-view-data-form-result"></div>
                                                <div class="mb-3">
                                                    <label for="website-blog-title" class="form-label fze main-font font-500">Blog title</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-blog-title" rows="3" name="website-blog-title"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="website-blog-content" class="form-label fze main-font font-500">Blog Content</label>
                                                    <textarea class="form-control shadow-none fze main-font" id="website-blog-content" rows="5" name="website-blog-content"></textarea>
                                                </div>
                                                <div class="mb-5">
                                                    <label for="website-blog-image" class="form-label fze main-font font-500">Blog Image</label>
                                                    <input class="form-control shadow-none fze main-font" type="file" id="website-blog-image" name="website-blog-image" accept=".png,.jpg,.jpeg">
                                                </div>
                                                <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Submit</button>
                                            </form>
                                            <div class="card border-bottom-0 mt-3 bg-transparent">
                                                <div class="card-body pb-0">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">Sr. No.</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-3" style="color: #7a0202 !important;">blog title</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-3" style="color: #7a0202 !important;">blog content</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">blog image</th>
                                                                <th scope="col" class="text-capitalize fze text-center col-md-2" style="color: #7a0202 !important;">action</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card shadow-sm bg-transparent border-top-0 __data" style="height: 12vh; overflow-y: scroll;">
                                                <div class="card-body">
                                                    <table id="blogs-content-view-data-table" class="table table-bordered table-striped table-hover">
                                                        <div class="show-blogs-content-view-data"></div>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="online-application-view-data h-100">
                                        <div class="container-fluid h-100">
                                            <div class="card shadow-sm border-0 h-100">
                                                <div class="card-body">
                                                    <div class="row h-100">
                                                        <div class="col-md-3 pt-3">
                                                            <div class="d-flex justify-content-center align-items-center pt-2">
                                                                <img src="{{ asset('assets/images/logo.png') }}" alt="web-site-logo" class="web-site-logo">
                                                            </div>
                                                            <h5 class="text-uppercase fze-2 fw-bold main-font text-center mt-3">student application</h5>
                                                            <ul class="list-group mt-5 px-3">
                                                                <li class="list-group-item text-capitalize personal-details-li border-0 student-application-list rounded-2 mb-2">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <p class="main-font font-500 fze">personal details</p>
                                                                        <i class="bi bi-plus main-font fze font-500"></i>
                                                                    </div>
                                                                </li>
                                                                <li class="list-group-item text-capitalize border-0 academic-details-li rounded-2 mb-2 bg-transparent">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <p class="main-font font-500 fze">academic details</p>
                                                                        <i class="bi bi-plus main-font fze font-500"></i>
                                                                    </div>
                                                                </li>
                                                                <li class="list-group-item text-capitalize border-0 payment-details-li rounded-2 mb-2 bg-transparent">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <p class="main-font font-500 fze">payment details</p>
                                                                        <i class="bi bi-plus main-font fze font-500"></i>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <div class="col-md-9 ps-2">
                                                            <div class="personal-details-form">
                                                                <form id="personal-details-form-show" enctype="multipart/form-data" class="pt-2">
                                                                    @csrf
                                                                    <div class="row">
                                                                        <div class="personal-details-form-show-result"></div>
                                                                        <div class="col-md-6 pe-1">
                                                                            <label for="applicant-first-name" class="form-label text-capitalize main-font fze mb-0">first name</label>
                                                                            <input type="text" class="form-control shadow-none main-font fze" id="applicant-first-name" name="applicant-first-name" placeholder="Enter First Name">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-last-name" class="form-label text-capitalize main-font fze mb-0">last name</label>
                                                                            <input type="text" class="form-control shadow-none main-font fze" id="applicant-last-name" name="applicant-last-name" placeholder="Enter Last Name">
                                                                        </div>
                                                                        <div class="col-md-6 pe-1">
                                                                            <label for="applicant-father-name" class="form-label text-capitalize main-font fze mb-0">father's name</label>
                                                                            <input type="text" class="form-control shadow-none main-font fze" id="applicant-father-name" name="applicant-father-name" placeholder="Enter Father's Name">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-mother-name" class="form-label text-capitalize main-font fze mb-0">mother's name</label>
                                                                            <input type="text" class="form-control shadow-none main-font fze" id="applicant-mother-name" name="applicant-mother-name" placeholder="Enter Mother's Name">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-mobile-no" class="form-label text-capitalize main-font fze mb-0">mobile no.</label>
                                                                            <input type="number" class="form-control shadow-none main-font fze" id="applicant-mobile-no" name="applicant-mobile-no" placeholder="Enter Mobile No.">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-email-id" class="form-label text-capitalize main-font fze mb-0">email id</label>
                                                                            <input type="email" class="form-control shadow-none main-font fze" id="applicant-email-id" name="applicant-email-id" placeholder="Enter Email Id">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <input type="number" class="form-control shadow-none main-font fze" id="applicant-aadhaar-no" name="applicant-aadhaar-no" placeholder="Enter Aadhaar Number">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-caste" name="applicant-caste" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Category</option>
                                                                                <option value="Unreversed" class="main-font fze">Unreversed</option>
                                                                                <option value="SC" class="main-font fze">SC</option>
                                                                                <option value="ST" class="main-font fze">ST</option>
                                                                                <option value="OBC" class="main-font fze">OBC</option>
                                                                                <option value="Economically Weaker Section" class="main-font fze">Economically Weaker Section</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 my-2">
                                                                            <select id="applicant-gender" name="applicant-gender" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Gender</option>
                                                                                <option value="Male" class="main-font fze">Male</option>
                                                                                <option value="Female" class="main-font fze">Female</option>
                                                                                <option value="Others" class="main-font fze">Others</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 my-2">
                                                                            <select id="applicant-religion" name="applicant-religion" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Religion</option>
                                                                                <option value="Hindu" class="main-font fze">Hindu</option>
                                                                                <option value="Muslim" class="main-font fze">Muslim</option>
                                                                                <option value="Chirstan" class="main-font fze">Chirstan</option>
                                                                                <option value="Sikh" class="main-font fze">Sikh</option>
                                                                                <option value="Jain" class="main-font fze">Jain</option>
                                                                                <option value="Buddhist" class="main-font fze">Buddhist</option>
                                                                                <option value="Parsi" class="main-font fze">Parsi</option>
                                                                                <option value="Jews" class="main-font fze">Jews</option>
                                                                                <option value="Others" class="main-font fze">Others</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <select id="applicant-physicallychallenged" name="applicant-physicallychallenged" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Physically Challenged?</option>
                                                                                <option value="Yes" class="main-font fze">Yes</option>
                                                                                <option value="No" class="main-font fze">No</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <select id="applicant-blood-grp" name="applicant-blood-grp" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Blood Group</option>
                                                                                <option value="A+" class="main-font fze">A+</option>
                                                                                <option value="A-" class="main-font fze">A-</option>
                                                                                <option value="B+" class="main-font fze">B+</option>
                                                                                <option value="B-" class="main-font fze">B-</option>
                                                                                <option value="AB+" class="main-font fze">AB+</option>
                                                                                <option value="AB-" class="main-font fze">AB-</option>
                                                                                <option value="O+" class="main-font fze">O+</option>
                                                                                <option value="O-" class="main-font fze">O-</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-course-department" name="applicant-course-department" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Department</option>
                                                                                @forelse($allDepartments as $department)
                                                                                <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                                                                                @empty
                                                                                <option value="" class="text-capitalize main-font fze">no department found</option>
                                                                                @endforelse
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-course" name="applicant-course" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Department First</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-session" name="applicant-session" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Session</option>

                                                                                @php
                                                                                $currentYear = \Carbon\Carbon::now()->year;
                                                                                $years = [];

                                                                                for ($year = 2022; $year <= $currentYear; $year++) {
                                                                                    $years[]=$year;
                                                                                    }
                                                                                    @endphp

                                                                                    @foreach($years as $year)
                                                                                    <option value="{{ $year }}" class="main-font fze text-capitalize">{{ $year }}</option>
                                                                                    @endforeach
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-months" name="applicant-months" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Months</option>
                                                                                <option value="January" class="main-font fze text-capitalize">January</option>
                                                                                <option value="February" class="main-font fze text-capitalize">February</option>
                                                                                <option value="March" class="main-font fze text-capitalize">March</option>
                                                                                <option value="April" class="main-font fze text-capitalize">April</option>
                                                                                <option value="May" class="main-font fze text-capitalize">May</option>
                                                                                <option value="June" class="main-font fze text-capitalize">June</option>
                                                                                <option value="July" class="main-font fze text-capitalize">July</option>
                                                                                <option value="August" class="main-font fze text-capitalize">August</option>
                                                                                <option value="September" class="main-font fze text-capitalize">September</option>
                                                                                <option value="October" class="main-font fze text-capitalize">October</option>
                                                                                <option value="November" class="main-font fze text-capitalize">November</option>
                                                                                <option value="December" class="main-font fze text-capitalize">December</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4 mb-2">
                                                                            <select id="applicant-nationality" name="applicant-nationality" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Nationality</option>
                                                                                <option value="Indian" class="main-font fze">Indian</option>
                                                                                <option value="Nepal" class="main-font fze">Nepal</option>
                                                                                <option value="Bangladesh" class="main-font fze">Bangladesh</option>
                                                                                <option value="Others" class="main-font fze">Others</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4 px-2 mb-2">
                                                                            <select id="applicant-centre" name="applicant-centre" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Institute</option>
                                                                                @foreach($institutesdata as $institute)
                                                                                <option value="{{ $institute->institute_name }}" class="main-font fze">{{ $institute->institute_name }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4 mb-2">
                                                                            <div class="input-group">
                                                                                <span class="input-group-text main-font fze" id="dob">DOB</span>
                                                                                <input type="date" class="form-control shadow-none main-font" id="applicant-dob" name="applicant-dob" aria-describedby="dob">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <div class="input-group">
                                                                                <span class="input-group-text main-font fze" id="profile">Profile</span>
                                                                                <input type="file" class="form-control shadow-none main-font" id="applicant-profile-img" name="applicant-profile-img" aria-describedby="profile">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1 mb-2">
                                                                            <div class="input-group">
                                                                                <span class="input-group-text main-font fze" id="applicantAadhaar">Aadhaar</span>
                                                                                <input type="file" class="form-control shadow-none main-font" id="applicant-aadhaar-img" accept=".pdf" name="applicant-aadhaar-img" aria-describedby="applicantAadhaar">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 ps-1">
                                                                            <div class="row">
                                                                                <div class="col-md-3 pe-1">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Village" aria-label="Village" id="applicant-village" name="applicant-village">
                                                                                </div>
                                                                                <div class="col-md-3 pe-1">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Post" aria-label="Post" id="applicant-post" name="applicant-post">
                                                                                </div>
                                                                                <div class="col-md-3 pe-1">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="City" aria-label="City" id="applicant-city" name="applicant-city">
                                                                                </div>
                                                                                <div class="col-md-3 pe-1">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="District" aria-label="District" id="applicant-district" name="applicant-district">
                                                                                </div>
                                                                                <div class="col-md-4 pe-1 mt-2">
                                                                                    <input type="text" class="form-control shadow-none fze main-font" placeholder="Pin" aria-label="Zip" id="applicant-zip" name="applicant-zip">
                                                                                </div>
                                                                                <div class="col-md-4 pe-1 mt-2">
                                                                                    <select id="applicant-state" name="applicant-state" class="form-select shadow-none main-font fze">
                                                                                        <option value="" class="main-font fze text-capitalize">Choose State</option>
                                                                                        <option value="Andhra Pradesh" class="main-font fze">Andhra Pradesh</option>
                                                                                        <option value="Arunachal Pradesh" class="main-font fze">Arunachal Pradesh</option>
                                                                                        <option value="Assam" class="main-font fze">Assam</option>
                                                                                        <option value="Bihar" class="main-font fze">Bihar</option>
                                                                                        <option value="Chhattisgarh" class="main-font fze">Chhattisgarh</option>
                                                                                        <option value="Goa" class="main-font fze">Goa</option>
                                                                                        <option value="Gujarat" class="main-font fze">Gujarat</option>
                                                                                        <option value="Haryana" class="main-font fze">Haryana</option>
                                                                                        <option value="Himachal Pradesh" class="main-font fze">Himachal Pradesh</option>
                                                                                        <option value="Jharkhand" class="main-font fze">Jharkhand</option>
                                                                                        <option value="Karnataka" class="main-font fze">Karnataka</option>
                                                                                        <option value="Kerala" class="main-font fze">Kerala</option>
                                                                                        <option value="Madhya Pradesh" class="main-font fze">Madhya Pradesh</option>
                                                                                        <option value="Maharashtra" class="main-font fze">Maharashtra</option>
                                                                                        <option value="Manipur" class="main-font fze">Manipur</option>
                                                                                        <option value="Meghalaya" class="main-font fze">Meghalaya</option>
                                                                                        <option value="Mizoram" class="main-font fze">Mizoram</option>
                                                                                        <option value="Nagaland" class="main-font fze">Nagaland</option>
                                                                                        <option value="Odisha" class="main-font fze">Odisha</option>
                                                                                        <option value="Punjab" class="main-font fze">Punjab</option>
                                                                                        <option value="Rajasthan" class="main-font fze">Rajasthan</option>
                                                                                        <option value="Sikkim" class="main-font fze">Sikkim</option>
                                                                                        <option value="Tamil Nadu" class="main-font fze">Tamil Nadu</option>
                                                                                        <option value="Telangana" class="main-font fze">Telangana</option>
                                                                                        <option value="Tripura" class="main-font fze">Tripura</option>
                                                                                        <option value="Uttar Pradesh" class="main-font fze">Uttar Pradesh</option>
                                                                                        <option value="Uttarakhand" class="main-font fze">Uttarakhand</option>
                                                                                        <option value="West Bengal" class="main-font fze">West Bengal</option>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="col-md-4 mt-2">
                                                                                    <button type="submit" class="btn shadow-none btn-outline-success fze text-capitalize w-100">save & next</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                            <div class="academic-details-form">
                                                                <div class="row align-items-baseline">
                                                                    <form id="academic-basic-details-form-view" class="p-2 border rounded-2" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <input type="hidden" name="student_enrollment_no_one" id="student-enrollment-no">
                                                                        <div class="row align-items-baseline">
                                                                            <div class="academic-basic-details-form-view-result"></div>
                                                                            <div class="col-md-6 pe-1">
                                                                                <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center class-tenthdetails">
                                                                                    class 10th details
                                                                                    <i class="fa-solid fa-plus ms-2"></i>
                                                                                </button>
                                                                                <div class="card border-top-0 class-tenthdetails-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                                    <div class="card-body">
                                                                                        <div class="row">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-tenschoolorinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-tenschoolorinstitution" name="applicant-class-tenschoolorinstitution">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-tenboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-tenboardorcouncil" name="applicant-class-tenboardorcouncil">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-tenfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-tenfullmarks" name="applicant-class-tenfullmarks">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-tenmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-tenmarksobtained" name="applicant-class-tenmarksobtained">
                                                                                            </div>
                                                                                            <div class="col-md-12">
                                                                                                <label for="applicant-class-tensupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                                <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="applicant-class-tensupporteddocument" name="applicant-class-tensupporteddocument">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6 ps-1">
                                                                                <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center  class-twelvethdetails">
                                                                                    class 12th details
                                                                                    <i class="fa-solid fa-plus ms-2"></i>
                                                                                </button>
                                                                                <div class="card border-top-0 class-twelvethdetails-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                                    <div class="card-body">
                                                                                        <div class="row">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-twschoolinstitution" class="form-label fze main-font text-capitalize">School/Institution</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-twschoolinstitution" name="applicant-class-twschoolinstitution">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-twboardorcouncil" class="form-label fze main-font text-capitalize">board/council</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-twboardorcouncil" name="applicant-class-twboardorcouncil">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row">
                                                                                            <div class="col-md-6 pe-1">
                                                                                                <label for="applicant-class-twfullmarks" class="form-label fze main-font text-capitalize">full marks</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-twfullmarks" name="applicant-class-twfullmarks">
                                                                                            </div>
                                                                                            <div class="col-md-6 ps-1">
                                                                                                <label for="applicant-class-twmarksobtained" class="form-label fze main-font text-capitalize">marks obtained</label>
                                                                                                <input type="text" class="form-control shadow-none" id="applicant-class-twmarksobtained" name="applicant-class-twmarksobtained">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="row">
                                                                                            <div class="col-md-12">
                                                                                                <label for="applicant-class-twsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                                <input accept=".pdf, .jpg, .jpeg, .png" type="file" class="form-control shadow-none" id="applicant-class-twsupporteddocument" name="applicant-class-twsupporteddocument">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <button type="submit" class="btn shadow-none btn-outline-success fze text-capitalize float-end mt-2">save & next</button>
                                                                        </div>
                                                                    </form>
                                                                    <form id="academic-pg-details-form-view" class="p-2 border rounded-2" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <input type="hidden" name="student_enrollment_no_two" id="student-enrollment-no-two">
                                                                        <div class="academic-pg-details-form-view-result"></div>
                                                                        <div class="col-md-12 mt-2">
                                                                            <button type="button" class="btn w-100 py-2 border shadow-none text-capitalize fze main-font d-flex justify-content-between align-items-center professional-course">
                                                                                For Graduation/Professional Diploma/PG Diploma
                                                                                <i class="fa-solid fa-plus ms-2"></i>
                                                                            </button>
                                                                            <div class="card border-top-0 professional-course-form" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                                <div class="card-body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6 pe-1">
                                                                                            <label for="applicant-class-professionalinstitution" class="form-label fze main-font text-capitalize">College/Institution</label>
                                                                                            <input type="text" class="form-control shadow-none" id="applicant-class-professionalinstitution" name="applicant-class-professionalinstitution">
                                                                                        </div>
                                                                                        <div class="col-md-6 ps-1">
                                                                                            <label for="applicant-class-professionalboard" class="form-label fze main-font text-capitalize">University/Board/Council</label>
                                                                                            <input type="text" class="form-control shadow-none" id="applicant-class-professionalboard" name="applicant-class-professionalboard">
                                                                                        </div>
                                                                                        <div class="col-md-6 pe-1">
                                                                                            <label for="applicant-class-professionalfullmarks" class="form-label fze main-font text-capitalize">Full Marks</label>
                                                                                            <input type="text" class="form-control shadow-none" id="applicant-class-professionalfullmarks" name="applicant-class-professionalfullmarks">
                                                                                        </div>
                                                                                        <div class="col-md-6 ps-1">
                                                                                            <label for="applicant-class-professionalmarksobtained" class="form-label fze main-font text-capitalize">Marks Obtained</label>
                                                                                            <input type="text" class="form-control shadow-none" id="applicant-class-professionalmarksobtained" name="applicant-class-professionalmarksobtained">
                                                                                        </div>
                                                                                        <div class="col-md-12">
                                                                                            <label for="applicant-class-professionalsupporteddocument" class="form-label fze main-font text-capitalize">supported document</label>
                                                                                            <input type="file" accept=".pdf, .jpg, .jpeg, .png" class="form-control shadow-none" id="applicant-class-professionalsupporteddocument" name="applicant-class-professionalsupporteddocument">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <button type="submit" class="btn shadow-none btn-outline-success fze text-capitalize w-100 mt-2">save & next</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                            <div class="payment-details-form">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="card bg-transparent w-100">
                                                                            <div class="card-body d-flex justify-content-between align-items-center">
                                                                                <p class="text-capitalize fze main-font">payment status</p>
                                                                                <div class="d-flex justify-content-end align-items-center">
                                                                                    <button type="button" class="btn btn-success applicant-payment-done text-capitalize fze px-2 me-2 border-0 shadow-none">done</button>
                                                                                    <a href="javascript:void(0)" class="btn btn-warning text-capitalize fze px-2">pending</a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="card applicant-payment-mode border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                            <div class="card-body">
                                                                                <div class="row align-items-center">
                                                                                    <div class="col-md-6 pe-1">
                                                                                        <p class="text-capitalize fze main-font">payment mode</p>
                                                                                    </div>
                                                                                    <div class="col-md-6 ps-1">
                                                                                        <div class="float-end">
                                                                                            <button type="button" class="btn btn-info text-capitalize shadow-none border-0 fze me-2 applicant-payment-mode-online-form">online</button>
                                                                                            <button type="button" class="btn btn-primary shadow-none text-capitalize border-0 fze applicant-payment-mode-offline-form">offline</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="card applicant-payment-mode-online border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                            <div class="card-body">
                                                                                <form id="applicant-payment-online" enctype="multipart/form-data">
                                                                                    @csrf
                                                                                    <input type="hidden" name="student_enrollment_no_three" id="student-enrollment-no-three">
                                                                                    <div class="applicant-transaction-online-show-result"></div>
                                                                                    <div class="mb-3">
                                                                                        <label for="applicant-transaction-id" class="form-label text-capitalize fze main-font">transaction id</label>
                                                                                        <input type="text" class="form-control shadow-none" id="applicant-transaction-id" name="applicant-transaction-id">
                                                                                    </div>
                                                                                    <div>
                                                                                        <label for="applicant-transaction-supported-document" class="form-label text-capitalize fze main-font">supported document</label>
                                                                                        <input type="file" class="form-control" id="applicant-transaction-supported-document" name="applicant-transaction-supported-document">
                                                                                    </div>
                                                                                    <button type="submit" class="text-capitalize fze w-100 mt-2 btn btn-outline-success shadow-none">save</button>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                        <div class="card applicant-payment-mode-offline border-top-0" style="border-top-left-radius: 0px; border-top-right-radius: 0px;">
                                                                            <div class="card-body">
                                                                                <form id="applicant-payment-offline" enctype="multipart/form-data">
                                                                                    @csrf
                                                                                    <input type="hidden" name="student_enrollment_no_four" id="student-enrollment-no-four">
                                                                                    <div class="applicant-payment-offline-show-result"></div>
                                                                                    <label for="applicant-transaction-supported-document-offline" class="form-label text-capitalize fze main-font">supported document</label>
                                                                                    <input type="file" class="form-control" id="applicant-transaction-supported-document-offline" name="applicant-transaction-supported-document-offline">
                                                                                    <button type="submit" class="text-capitalize fze w-100 mt-2 btn btn-outline-success shadow-none">save</button>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <x-view-id-card :admin-students="$adminStudents" />
                                    <x-online-application :online-application="$onlineApplications" />
                                    <x-courses-add :department-view="$allDepartments" />
                                    <x-department-add :department-view="$allDepartments" />
                                    <x-add-syllabus :department-view="$allDepartments" />
                                    <x-institute-add :institute-view="$institutesdata" />
                                    <x-view-course :department-view="$allDepartments" />
                                    <x-view-syllabus :view-syllabuses="$allSyllabuses" />
                                    <x-marksentry-certificategenerate :admin-students="$adminStudents" />
                                    <x-admin-all-download :admin-students="$adminStudents" />
                                    <x-add-sign :sign-data="$signdata" />
                                    <x-online-all-download :online-applications="$onlineApplications" :submisson-marks="$submittedEnrollments" />
                                    <x-online-marks-entry :onlinemarksentry-applications="$onlineApplications" />
                                    <x-old-student-view :old-studentsview="$oldstudents" />
                                    <x-old-student-addmission :department-view="$allDepartments" :institute-view="$institutesdata" />
                                    <x-new-old-students-view :newold-studentsview="$newoldStudents" />
                                    <x-new-old-students-marks-entry :newold-studentsview="$newoldStudents" />
                                    <x-new-old-students-all-download :newold-studentsview="$newoldStudents" />
                                    <x-institute-admission :institute-students="$institutestudents" />
                                    <x-institute-date-entry :institute-students="$institutestudents" />
                                    <x-institute-all-download :institute-students="$institutestudents" />
                                    <x-old-student-admission-view :new-oldstudents="$instituteOldStudents" />
                                    <x-nav-institute-old-student-date-entry :new-oldstudents="$instituteOldStudents" />
                                    <x-nav-institute-old-student-all-download :new-oldstudents="$instituteOldStudents" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @include('admindashboard.admin-navsubmenu')
            </div>
        </div>
    </section>
    @include('admindashboard.admin-popups')
    @section('extracss')
    <style>
        #dashboard {
            height: 100vh;
        }

        #dashboard .main-logo {
            height: 10vh;
        }

        #dashboard .profile-logo {
            height: 5vh;
        }

        #dashboard .admin-nav-item {
            border: 1px solid #FCEBEE;
            background-color: #f7f7f740;
        }

        #dashboard .admin-nav-item-active {
            border: 1px solid transparent;
            background-color: #ffcbc8;
        }

        #dashboard .nav-link {
            color: #7a0202 !important;
        }

        #dashboard #admin-submenus .list-group-item {
            border: none;
            cursor: pointer;
        }

        #dashboard .__data::-webkit-scrollbar {
            display: none;
        }

        #dashboard .__data {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }

        /* application-form */
        #dashboard .online-application-view-data .col-md-3 {
            background-color: #F0FAF9;
        }

        #dashboard .online-application-view-data .col-md-9 {
            background-color: #FCFCFC;
        }

        #dashboard .online-application-view-data .col-md-3 .web-site-logo {
            height: 10vh;
        }

        #dashboard .online-application-view-data .list-group .student-application-list {
            background-color: #7a020214;
        }

        #dashboard .online-application-view-data .list-group .list-group-item {
            cursor: pointer;
        }

        #dashboard .online-application-view-data .col-md-6 {
            margin-bottom: .5vh;
        }

        /* application-form */
    </style>
    @endsection
    @section('extrajs')
    @include('admindashboard.admin-js')
    @endsection
    @section('extrajscdns')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/jquery-ui.min.js" integrity="sha512-MSOo1aY+3pXCOCdGAYoBZ6YGI0aragoQsg1mKKBHXCYPIWxamwOE7Drh+N5CPgGI5SA9IEKJiPjdfqWFWmZtRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    @endsection
    @section('extracsscdns')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.1/themes/base/jquery-ui.min.css" integrity="sha512-TFee0335YRJoyiqz8hA8KV3P0tXa5CpRBSoM0Wnkn7JoJx1kaq1yXL/rb8YFpWXkMOjRcv5txv+C6UluttluCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    @endsection
</x-DefaultLayout>