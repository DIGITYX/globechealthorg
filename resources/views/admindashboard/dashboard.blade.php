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
                                                student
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
                                            <li><a class="dropdown-item text-capitalize main-font" href="javascript:void(0)"><i class="bi bi-pass-fill me-2"></i>change password</a></li>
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
                                                                            <label for="applicant-aadhaar-no" class="form-label text-capitalize main-font fze mb-0">aadhaar number</label>
                                                                            <input type="number" class="form-control shadow-none main-font fze" id="applicant-aadhaar-no" name="applicant-aadhaar-no" placeholder="Enter Aadhaar Number">
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
                                                                            <label for="applicant-caste" class="form-label text-capitalize main-font fze mb-0">caste</label>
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
                                                                                <option value="" class="main-font fze text-capitalize">Choose Course</option>
                                                                                <option value="example" class="main-font fze text-capitalize">example</option>
                                                                                <option value="example" class="main-font fze text-capitalize">example</option>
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
                                                                        <div class="col-md-6 ps-1">
                                                                            <select id="applicant-nationality" name="applicant-nationality" class="form-select shadow-none main-font fze">
                                                                                <option value="" class="main-font fze text-capitalize">Choose Nationality</option>
                                                                                <option value="Indian" class="main-font fze">Indian</option>
                                                                                <option value="Nepal" class="main-font fze">Nepal</option>
                                                                                <option value="Bangladesh" class="main-font fze">Bangladesh</option>
                                                                                <option value="Others" class="main-font fze">Others</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 ps-1">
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
                                    <x-view-id-card />
                                    <x-online-application :online-application="$onlineApplications" />
                                    <x-courses-add :department-view="$allDepartments" />
                                    <x-department-add :department-view="$allDepartments" />
                                    <x-add-syllabus :department-view="$allDepartments" />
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
    <script>
        $(document).ready(function() {
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
            let logoutMessage = "{{ session('adminLoginSuccess') }}";
            if (logoutMessage) {
                let toastElement = new bootstrap.Toast(document.getElementById('login-toast'));
                toastElement.show();
            }

            $('.admin-navigation').on('click', '.nav-item', function() {
                $(this).removeClass('admin-nav-item').addClass('admin-nav-item-active');
                $(this).siblings().removeClass('admin-nav-item-active').addClass('admin-nav-item');
            });

            $('#home-navsubmenu, #about-navsubmenu, #academics-navsubmenu, #students-navsubmenu, #institutes-navsubmenu').hide();

            function Shownavsubmenubar(navMenu, navsubmenuBar) {
                $(navMenu).on('click', function() {
                    $(navsubmenuBar).toggle("slide", {
                        direction: "right"
                    }).siblings().hide();
                });
            }

            Shownavsubmenubar('#home-nav', '#home-navsubmenu');
            Shownavsubmenubar('#about-nav', '#about-navsubmenu');
            Shownavsubmenubar('#academics-nav', '#academics-navsubmenu');
            Shownavsubmenubar('#students-nav', '#students-navsubmenu');
            Shownavsubmenubar('#institutes-nav', '#institutes-navsubmenu');

            function Hideonclick(navsubmenuName) {
                $(navsubmenuName).on('click', '.list-group-item', function() {
                    $(navsubmenuName).hide();
                });
            }

            Hideonclick('#home-navsubmenu');

            $('#dashboard #admin-submenus .list-group-item').on('mouseover', function() {
                $(this).css({
                    'margin-left': '4px',
                    'transition': '0.5s ease'
                });
            });
            $('#dashboard #admin-submenus .list-group-item').on('mouseleave', function() {
                $(this).css({
                    'margin-left': '0px',
                    'transition': '0.5s ease'
                });
            });

            $('#dashboard .col-md-10 .all-details .dashboard-view-data').siblings().hide();

            function Viewdashboarddata(AdminNavsubmenuclass, Admincontentview) {
                $(AdminNavsubmenuclass).on('click', function() {
                    $('#dashboard .col-md-10 .all-details').find(Admincontentview).siblings().hide();
                    $('#dashboard .col-md-10 .all-details').find(Admincontentview).show();
                });
            }

            const navItems = [{
                    nav: '#dasboard-nav',
                    view: '.dashboard-view-data'
                },
                {
                    nav: '.nav-landing-content',
                    view: '.landing-content-view-data'
                },
                {
                    nav: '.nav-campus-images-content',
                    view: '.campus-images-content-view-data'
                },
                {
                    nav: '.nav-notices-content',
                    view: '.notices-content-view-data'
                },
                {
                    nav: '.nav-courses-content',
                    view: '.courses-content-view-data'
                },
                {
                    nav: '.nav-youtube-videos-content',
                    view: '.youtube-videos-content-view-data'
                },
                {
                    nav: '.nav-placement-partners-content',
                    view: '.placement-partners-content-view-data'
                },
                {
                    nav: '.nav-membership-images-content',
                    view: '.membership-images-content-view-data'
                },
                {
                    nav: '.nav-testimonials-content',
                    view: '.testimonials-content-view-data'
                },
                {
                    nav: '.nav-blogs-content',
                    view: '.blogs-content-view-data'
                },
                {
                    nav: '.nav-online-application',
                    view: '.online-application-view-data'
                },
                {
                    nav: '.nav-id-card',
                    view: '.id-card-view-data'
                },
                {
                    nav: '.nav-online-application-from-website',
                    view: '.online-application-from-website-view'
                },
                {
                    nav: '.nav-academics-add-course',
                    view: '.course-add-view'
                },
                {
                    nav: '.nav-academics-add-department',
                    view: '.department-add-view'
                },
                {
                    nav: '.nav-academics-add-syllabus',
                    view: '.add-syllabus-view'
                }
            ];
            navItems.forEach(item => {
                Viewdashboarddata(item.nav, item.view);
            });

            $('#landing-content-view-data-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const Headline = $(this).find('#website-headline').val();
                const VideoTagline = $(this).find('#website-video-tagline').val();
                const Video = $(this).find('#website-video')[0].files[0];
                if (Headline == '' || VideoTagline == '' || !Video) {
                    $(this).find('.landing-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                    return;

                }
                if (Video.size > 1000000) {
                    $(this).find('.landing-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Video size should be less than 1MB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                    return;
                }
                $.post({
                    url: "{{ route('update-landing-content') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#landing-content-view-data-form').find('.landing-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#landing-content-view-data-form').find('.landing-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            $('#campus-images-content-view-data-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const campusimgTagline = $(this).find('#website-campus-images-tagline').val();
                const campusImg = $(this).find('#website-campus-images')[0].files[0];
                if (campusimgTagline == '' || !campusImg) {
                    $(this).find('.campus-images-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                    return;

                }
                if (campusImg.size > 307200) {
                    $(this).find('.campus-images-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Campus image size should be less than 300KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                    return;
                }
                $.post({
                    url: "{{ route('create-campus-content') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#campus-images-content-view-data-form').find('.campus-images-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            fetchCampusContent();
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#campus-images-content-view-data-form').find('.campus-images-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            $('#notices-content-view-data-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const Noticecontent = $(this).find('#website-notices-content').val();
                const Noticefile = $(this).find('#website-notices-file')[0].files[0];
                if (Noticecontent == '' || !Noticefile) {
                    $(this).find('.notices-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                    return;

                }
                $.post({
                    url: "{{ route('create-notice-content') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#notices-content-view-data-form').find('.notices-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            fetchNoticesContent();
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#notices-content-view-data-form').find('.notices-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            $('#courses-content-view-data-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const Coursecontent = $(this).find('#website-course-about').val();
                const CourseImgTags = $(this).find('#website-course-image-tags').val();
                const CourseImg = $(this).find('#website-course-image')[0].files[0];
                if (Coursecontent == '' || CourseImgTags == '' || !CourseImg) {
                    $(this).find('.courses-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                    return;

                }
                if (CourseImg.size > 256000) {
                    $(this).find('.courses-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Course image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                    return;
                }
                $.post({
                    url: "{{ route('create-course-content') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#courses-content-view-data-form').find('.courses-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            fetchCoursesContent();
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#courses-content-view-data-form').find('.courses-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            $('#youtube-videos-content-view-data-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const Videostags = $(this).find('#website-youtube-videos-images-tags').val();
                const VideosUrl = $(this).find('#website-youtube-videos-url').val();
                const Videosimg = $(this).find('#website-video-image')[0].files[0];
                if (Videostags == '' || VideosUrl == '' || !Videosimg) {
                    $(this).find('.youtube-videos-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                    return;

                }
                if (Videosimg.size > 307200) {
                    $(this).find('.youtube-videos-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Video image file size should be less than 300KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                    return;
                }
                $.post({
                    url: "{{ route('create-video-content') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#youtube-videos-content-view-data-form').find('.youtube-videos-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            fetchVideoContent();
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#youtube-videos-content-view-data-form').find('.youtube-videos-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            $('#placement-partners-content-view-data-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const Partnername = $(this).find('#website-partner-name').val();
                const Partnerimg = $(this).find('#website-partner-image')[0].files[0];
                if (Partnername == '' || !Partnerimg) {
                    $(this).find('.placement-partners-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                    return;

                }
                if (Partnerimg.size > 256000) {
                    $(this).find('.placement-partners-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Partner image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                    return;
                }
                $.post({
                    url: "{{ route('create-partner-content') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#placement-partners-content-view-data-form').find('.placement-partners-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            fetchPlacementPartnerContent();
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#placement-partners-content-view-data-form').find('.placement-partners-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            $('#membership-images-content-view-data-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const Membername = $(this).find('#website-member-name').val();
                const Memberimg = $(this).find('#website-member-image')[0].files[0];
                if (Membername == '' || !Memberimg) {
                    $(this).find('.membership-images-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                    return;

                }
                if (Memberimg.size > 256000) {
                    $(this).find('.membership-images-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Member image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                    return;
                }
                $.post({
                    url: "{{ route('create-member-content') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#membership-images-content-view-data-form').find('.membership-images-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            fetchMemberContent();
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#membership-images-content-view-data-form').find('.membership-images-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            $('#blogs-content-view-data-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const Blogtitle = $(this).find('#website-blog-title').val();
                const Blogcontent = $(this).find('#website-blog-content').val();
                const Blogimg = $(this).find('#website-blog-image')[0].files[0];
                if (Blogtitle == '' || Blogcontent == '' || !Blogimg) {
                    $(this).find('.blogs-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                    return;

                }
                if (Blogimg.size > 256000) {
                    $(this).find('.blogs-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Blog image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                    return;
                }
                $.post({
                    url: "{{ route('create-blog-content') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#blogs-content-view-data-form').find('.blogs-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            fetchBlogsContent();
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#blogs-content-view-data-form').find('.blogs-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            function fetchCampusContent() {
                $.get('{{ route("fetch-campus-content") }}', (response) => {
                    const content = response.length ?
                        response.map((item, index) => {
                            const campusImgUrl = '{{ url("storage/app/public") }}/' + item.campus_img;
                            const deleteUrl = '{{ route("delete-campus-content", ":id") }}'.replace(':id', item.id);
                            return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.img_tag}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${campusImgUrl}" alt="${item.img_tag}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-campus-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-campus-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="campus-img-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                        }).join('') :
                        '<p>No content found.</p>';

                    $('#campus-images-content-view-data-table tbody').html(content);
                }).fail(() => alert('An error occurred while fetching data.'));
            }

            function fetchNoticesContent() {
                $.get('{{ route("fetch-notice-content") }}', (response) => {
                    const content = response.length ?
                        response.map((item, index) => {
                            const NoticeFileUrl = '{{ url("storage/app/public") }}/' + item.notice_file;
                            const deleteUrl = '{{ route("delete-notice-content", ":id") }}'.replace(':id', item.id);
                            return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.notice_content}</td>
                                    <td class="text-capitalize fze col-md-3 text-center" style="color: #7a0202 !important;">
                                         <a href="${NoticeFileUrl}" target="_blank" class="fze main-font"><i class="bi bi-filetype-pdf"></i></a>
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-notice-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-notice-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="notice-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                        }).join('') :
                        '<p>No content found.</p>';

                    $('#notices-content-view-data-table tbody').html(content);
                }).fail(() => alert('An error occurred while fetching data.'));
            }

            function fetchCoursesContent() {
                $.get('{{ route("fetch-course-content") }}', (response) => {
                    const content = response.length ?
                        response.map((item, index) => {
                            const CourseImg = '{{ url("storage/app/public") }}/' + item.course_img;
                            const deleteUrl = '{{ route("delete-course-content", ":id") }}'.replace(':id', item.id);
                            return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-4 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.about_course}</td>
                                    <td class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">
                                         <a href="${CourseImg}" target="_blank" class="fze main-font"><i class="bi bi-images"></i></a>
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                         ${item.course_img_tags}
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-course-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-course-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="course-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                        }).join('') :
                        '<p>No content found.</p>';

                    $('#courses-content-view-data-table tbody').html(content);
                }).fail(() => alert('An error occurred while fetching data.'));
            }

            function fetchVideoContent() {
                $.get('{{ route("fetch-video-content") }}', (response) => {
                    const content = response.length ?
                        response.map((item, index) => {
                            const VideoImg = '{{ url("storage/app/public") }}/' + item.video_img;
                            const deleteUrl = '{{ route("delete-video-content", ":id") }}'.replace(':id', item.id);
                            return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-2 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.video_img_tag}</td>
                                    <td class="fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.video_url}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${VideoImg}" alt="${item.video_img_tag}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-youtube-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-youtube-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="youtube-video-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                        }).join('') :
                        '<p>No content found.</p>';

                    $('#youtube-videos-content-view-data-table tbody').html(content);
                }).fail(() => alert('An error occurred while fetching data.'));
            }

            function fetchPlacementPartnerContent() {
                $.get('{{ route("fetch-partner-content") }}', (response) => {
                    const content = response.length ?
                        response.map((item, index) => {
                            const PartnerImg = '{{ url("storage/app/public") }}/' + item.partner_img;
                            const deleteUrl = '{{ route("delete-placement-content", ":id") }}'.replace(':id', item.id);
                            return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.partner_name}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${PartnerImg}" alt="${item.partner_name}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-placement-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-placement-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="placement-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                        }).join('') :
                        '<p>No content found.</p>';

                    $('#placement-partners-content-view-data-table tbody').html(content);
                }).fail(() => alert('An error occurred while fetching data.'));
            }

            function fetchMemberContent() {
                $.get('{{ route("fetch-member-content") }}', (response) => {
                    const content = response.length ?
                        response.map((item, index) => {
                            const MemberImg = '{{ url("storage/app/public") }}/' + item.member_img;
                            const deleteUrl = '{{ route("delete-member-content", ":id") }}'.replace(':id', item.id);
                            return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.member_name}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${MemberImg}" alt="${item.member_name}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-member-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-member-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="member-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                        }).join('') :
                        '<p>No content found.</p>';

                    $('#membership-images-content-view-data-table tbody').html(content);
                }).fail(() => alert('An error occurred while fetching data.'));
            }

            function fetchBlogsContent() {
                $.get('{{ route("fetch-blog-content") }}', (response) => {
                    const content = response.length ?
                        response.map((item, index) => {
                            const BlogImg = '{{ url("storage/app/public") }}/' + item.blog_image;
                            const deleteUrl = '{{ route("delete-blogs-content", ":id") }}'.replace(':id', item.id);
                            return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.blog_title}</td>
                                    <td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.blog_content}</td>
                                    <td class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">
                                         <a href="${BlogImg}" target="_blank" class="fze main-font"><i class="bi bi-images"></i></a>
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-blogs-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-blog-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="blogs-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                        }).join('') :
                        '<p>No content found.</p>';

                    $('#blogs-content-view-data-table tbody').html(content);
                }).fail(() => alert('An error occurred while fetching data.'));
            }

            function fetchIdCard() {
                $.get('{{ route("fetch-id-card") }}', (response) => {
                    const content = response.length ?
                        response.map((item) => {
                            const studentId = '{{ route("student-id-card", ":id") }}'.replace(':id', item.id);
                            const StudentProfile = '{{ url("storage/app/public") }}/' + item.applicant_profile;
                            return `
                                <div class="col-md-6 p-1">
                                    <div class="card border-0 shadow-sm">
                                        <div class="row g-0">
                                            <div class="col-md-4">
                                                <img src="${StudentProfile}" class="rounded-start" style="height: 150px; width: 100%;" alt="student-profile">
                                            </div>
                                            <div class="col-md-8">
                                                <div class="card-body">
                                                    <h5 class="card-title main-font fze-2 text-capitalize font-500">${item.applicant_first_name}</h5>
                                                    <p class="card-text fze main-font my-2 text-capitalize">${item.applicant_course_department}</p>
                                                    <a href="${studentId}" target="_blank" class="btn web-btn-2 shadow-none text-capitalize fze">
                                                        <i class="fa-solid fa-id-card-clip me-2"></i>View ID Card
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }).join('') :
                        '<p class="text-center fw-bold my-3 fze-1 main-font">No content found.</p>';

                    $('#id-card-view-data-show').html(content);
                }).fail(() => alert('An error occurred while fetching id card data.'));
            }

            setTimeout(() => {
                fetchCampusContent();
                fetchNoticesContent();
                fetchCoursesContent();
                fetchVideoContent();
                fetchPlacementPartnerContent();
                fetchMemberContent();
                fetchBlogsContent();
                fetchIdCard();
            }, 1000);

            $(document).on('submit', '.campus-img-delete', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: form.serialize(),
                    success: function(response) {
                        $('.show-result-images-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        fetchCampusContent();
                    },
                    error: function(response) {
                        $('.show-result-images-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                });
            });

            $(document).on('click', '.update-campus-tr', function() {
                const Imgtagline = $(this).closest('tr').find('td').eq(0).text().trim();
                $('#update-campus-modal-firstinput').val(Imgtagline);
                const campusId = $(this).data('id');
                $('#update-campus-modal').data('id', campusId);
            });

            $('#update-campus-modal-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const campusId = $('#update-campus-modal').data('id');
                $.ajax({
                    url: "{{ route('update-campus-content', ['id' => '__ID__']) }}".replace('__ID__', campusId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#update-campus-modal-form').find('.update-campus-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            fetchCampusContent();
                            setTimeout(() => {
                                $('#update-campus-modal .btn-close').click();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#update-campus-modal-form').find('.update-campus-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        setTimeout(() => {
                            $('#update-campus-modal .btn-close').click();
                        }, 2000);
                    }
                });
            });

            $(document).on('submit', '.notice-delete', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: form.serialize(),
                    success: function(response) {
                        $('.show-result-notice-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        fetchNoticesContent();
                    },
                    error: function(response) {
                        $('.show-result-notice-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                });
            });

            $(document).on('click', '.update-notice-tr', function() {
                const noticeContent = $(this).closest('tr').find('td').eq(0).text().trim();
                $('#update-notice-modal-firstinput').val(noticeContent);
                const noticeId = $(this).data('id');
                $('#update-notice-modal').data('id', noticeId);
            });

            $('#update-notice-modal-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const noticeId = $('#update-notice-modal').data('id');
                $.ajax({
                    url: "{{ route('update-notice-content', ['id' => '__ID__']) }}".replace('__ID__', noticeId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#update-notice-modal').find('.update-notice-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            fetchNoticesContent();
                            setTimeout(() => {
                                $('#update-notice-modal .btn-close').click();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#update-notice-modal').find('.update-notice-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        setTimeout(() => {
                            $('#update-notice-modal .btn-close').click();
                        }, 2000);
                    }
                });
            });

            $(document).on('submit', '.course-delete', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: form.serialize(),
                    success: function(response) {
                        $('.show-result-courses-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        fetchCoursesContent();
                    },
                    error: function(response) {
                        $('.show-result-courses-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                });
            });

            $(document).on('click', '.update-course-tr', function() {
                const CourseContent = $(this).closest('tr').find('td').eq(0).text().trim();
                $('#update-course-modal-firstinput').val(CourseContent);
                const CourseImgtags = $(this).closest('tr').find('td').eq(2).text().trim();
                $('#update-course-modal-thirdinput').val(CourseImgtags);
                const courseId = $(this).data('id');
                $('#update-course-modal').data('id', courseId);
            });

            $('#update-course-modal-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const courseId = $('#update-course-modal').data('id');
                $.ajax({
                    url: "{{ route('update-course-content', ['id' => '__ID__']) }}".replace('__ID__', courseId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#update-course-modal').find('.update-course-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            fetchCoursesContent();
                            setTimeout(() => {
                                $('#update-course-modal .btn-close').click();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#update-course-modal').find('.update-course-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        setTimeout(() => {
                            $('#update-course-modal .btn-close').click();
                        }, 2000);
                    }
                });
            });

            $(document).on('submit', '.youtube-video-delete', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: form.serialize(),
                    success: function(response) {
                        $('.show-youtube-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        fetchVideoContent();
                    },
                    error: function(response) {
                        $('.show-youtube-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                });
            });

            $(document).on('click', '.update-youtube-tr', function() {
                const VideoimgTags = $(this).closest('tr').find('td').eq(0).text().trim();
                $('#update-youtube-modal-firstinput').val(VideoimgTags);
                const VideoUrl = $(this).closest('tr').find('td').eq(1).text().trim();
                $('#update-youtube-modal-thirdinput').val(VideoUrl);
                const videoId = $(this).data('id');
                $('#update-youtube-modal').data('id', videoId);
            });

            $('#update-youtube-modal-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const videoId = $('#update-youtube-modal').data('id');
                $.ajax({
                    url: "{{ route('update-youtube-content', ['id' => '__ID__']) }}".replace('__ID__', videoId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#update-youtube-modal').find('.update-youtube-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            fetchVideoContent();
                            setTimeout(() => {
                                $('#update-youtube-modal .btn-close').click();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#update-youtube-modal').find('.update-youtube-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        setTimeout(() => {
                            $('#update-youtube-modal .btn-close').click();
                        }, 2000);
                    }
                });
            });

            $(document).on('submit', '.placement-delete', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: form.serialize(),
                    success: function(response) {
                        $('.show-placement-partners-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        fetchPlacementPartnerContent();
                    },
                    error: function(response) {
                        $('.show-placement-partners-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                });
            });

            $(document).on('click', '.update-placement-tr', function() {
                const partnerName = $(this).closest('tr').find('td').eq(0).text().trim();
                $('#update-placement-modal-firstinput').val(partnerName);
                const PartnerId = $(this).data('id');
                $('#update-placement-modal').data('id', PartnerId);
            });

            $('#update-placement-modal-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const partnerId = $('#update-placement-modal').data('id');
                $.ajax({
                    url: "{{ route('update-partner-content', ['id' => '__ID__']) }}".replace('__ID__', partnerId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#update-placement-modal').find('.update-placement-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            fetchPlacementPartnerContent();
                            setTimeout(() => {
                                $('#update-placement-modal .btn-close').click();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#update-placement-modal').find('.update-placement-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        setTimeout(() => {
                            $('#update-placement-modal .btn-close').click();
                        }, 2000);
                    }
                });
            });

            $(document).on('submit', '.member-delete', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: form.serialize(),
                    success: function(response) {
                        $('.show-member-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        fetchMemberContent();
                    },
                    error: function(response) {
                        $('.show-member-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                });
            });

            $(document).on('click', '.update-member-tr', function() {
                const memberName = $(this).closest('tr').find('td').eq(0).text().trim();
                $('#update-member-modal-firstinput').val(memberName);
                const MemberId = $(this).data('id');
                $('#update-member-modal').data('id', MemberId);
            });

            $('#update-member-modal-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const MemberId = $('#update-member-modal').data('id');
                $.ajax({
                    url: "{{ route('update-member-content', ['id' => '__ID__']) }}".replace('__ID__', MemberId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#update-member-modal').find('.update-member-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            fetchMemberContent();
                            setTimeout(() => {
                                $('#update-member-modal .btn-close').click();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#update-member-modal').find('.update-member-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        setTimeout(() => {
                            $('#update-member-modal .btn-close').click();
                        }, 2000);
                    }
                });
            });

            $(document).on('submit', '.blogs-delete', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: form.serialize(),
                    success: function(response) {
                        $('.show-blogs-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        fetchBlogsContent();
                    },
                    error: function(response) {
                        $('.show-blogs-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                });
            });

            $(document).on('click', '.update-blogs-tr', function() {
                const BlogTitle = $(this).closest('tr').find('td').eq(0).text().trim();
                $('#update-blog-modal-firstinput').val(BlogTitle);
                const BlogContent = $(this).closest('tr').find('td').eq(1).text().trim();
                $('#update-blog-modal-thirdinput').val(BlogContent);
                const BlogImg = $(this).data('id');
                $('#update-blog-modal').data('id', BlogImg);
            });

            $('#update-blog-modal-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const MemberId = $('#update-blog-modal').data('id');
                $.ajax({
                    url: "{{ route('update-blog-content', ['id' => '__ID__']) }}".replace('__ID__', MemberId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#update-blog-modal').find('.update-blog-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            fetchBlogsContent();
                            setTimeout(() => {
                                $('#update-blog-modal .btn-close').click();
                            }, 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#update-blog-modal').find('.update-blog-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        setTimeout(() => {
                            $('#update-blog-modal .btn-close').click();
                        }, 2000);
                    }
                });
            });

            $('#students-navsubmenu').on('click', '.list-group-item', function() {
                $('#students-navsubmenu').hide();
            });
            $('#academics-navsubmenu').on('click', '.list-group-item', function() {
                $('#academics-navsubmenu').hide();
            });

            $('.online-application-view-data .list-group').find('.list-group-item').on('click', function() {
                $(this).siblings().removeClass('student-application-list').addClass('bg-transparent');
                $(this).removeClass('bg-transparent').addClass('student-application-list');
            });

            $('.online-application-view-data .col-md-9 .personal-details-form').siblings().hide();

            function studentapplicationBody(StudentListLi, StudentListViewForm) {
                $(StudentListLi).on('click', function() {
                    $(StudentListViewForm).siblings().hide();
                    $(StudentListViewForm).show();
                });
            }

            studentapplicationBody('.online-application-view-data .list-group .personal-details-li', '.online-application-view-data .personal-details-form');
            studentapplicationBody('.online-application-view-data .list-group .academic-details-li', '.online-application-view-data .academic-details-form');
            studentapplicationBody('.online-application-view-data .list-group .payment-details-li', '.online-application-view-data .payment-details-form');

            $(document).find('.class-tenthdetails-form, .class-twelvethdetails-form, .professional-course-form').hide();
            $(document).on('click', '.class-tenthdetails', function() {
                $('.class-tenthdetails-form').slideToggle();
            });
            $(document).on('click', '.class-twelvethdetails', function() {
                $('.class-twelvethdetails-form').slideToggle();
            });
            $(document).on('click', '.professional-course', function() {
                $('.professional-course-form').slideToggle();
            });

            $('.online-application-view-data .payment-details-form .applicant-payment-mode').hide();
            $('.online-application-view-data .payment-details-form .applicant-payment-mode-online').hide();
            $('.online-application-view-data .payment-details-form .applicant-payment-mode-offline').hide();
            $(document).on('click', '.applicant-payment-done', function() {
                $('.online-application-view-data .payment-details-form .applicant-payment-mode').slideToggle();
                $('.online-application-view-data .payment-details-form .applicant-payment-mode-online').hide();
                $('.online-application-view-data .payment-details-form .applicant-payment-mode-offline').hide();
            });
            $(document).on('click', '.applicant-payment-mode-online-form', function() {
                $('.online-application-view-data .payment-details-form .applicant-payment-mode-offline').hide();
                $('.online-application-view-data .payment-details-form .applicant-payment-mode-online').slideToggle();
            });
            $(document).on('click', '.applicant-payment-mode-offline-form', function() {
                $('.online-application-view-data .payment-details-form .applicant-payment-mode-online').hide();
                $('.online-application-view-data .payment-details-form .applicant-payment-mode-offline').slideToggle();
            });
            $(document).on('submit', '#academic-pg-details-form-view', function(e) {
                e.preventDefault();
                let PgCollegeorInstitution = $('#academic-pg-details-form-view #applicant-class-professionalinstitution').val();
                let PgUniversityorBoardorCouncil = $('#academic-pg-details-form-view #applicant-class-professionalboard').val();
                let PgFullmarks = $('#academic-pg-details-form-view #applicant-class-professionalfullmarks').val();
                let PgMarksObtained = $('#academic-pg-details-form-view #applicant-class-professionalmarksobtained').val();
                let PgSupportedDocument = $('#academic-pg-details-form-view #applicant-class-professionalsupporteddocument')[0].files[0];
                let formData = new FormData(this);

                if (PgCollegeorInstitution == '' || PgUniversityorBoardorCouncil == "" || PgFullmarks == '' || PgMarksObtained == '' || !PgSupportedDocument) {
                    $('#academic-pg-details-form-view .academic-pg-details-form-view-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);

                    setTimeout(() => {
                        $('#academic-pg-details-form-view .btn-close').click();
                    }, 2000);
                }

                $.post({
                    url: "{{ route('add-student-academic-pg-details') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#academic-pg-details-form-view').find('.academic-pg-details-form-view-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);

                            setTimeout(() => {
                                $('#academic-pg-details-form-view .btn-close').click();
                            }, 2000);
                        }

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#academic-pg-details-form-view').find('.academic-pg-details-form-view-result').html(`
                        
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        
                        `);

                        setTimeout(() => {
                            $('#academic-pg-details-form-view .btn-close').click();
                        }, 2000);
                    }
                });
            });
            $(document).on('submit', '#personal-details-form-show', function(e) {
                e.preventDefault();
                let applicantName = $('#personal-details-form-show #applicant-first-name').val();
                let applicantFatherName = $('#personal-details-form-show #applicant-father-name').val();
                let applicantMotherName = $('#personal-details-form-show #applicant-mother-name').val();
                let applicantMobileno = $('#personal-details-form-show #applicant-mobile-no').val();
                let applicantEmail = $('#personal-details-form-show #applicant-email-id').val();
                let applicantAAdhaarno = $('#personal-details-form-show #applicant-aadhaar-no').val();
                let applicantCaste = $('#personal-details-form-show #applicant-caste').val();
                let applicantGender = $('#personal-details-form-show #applicant-gender').val();
                let applicantReligion = $('#personal-details-form-show #applicant-religion').val();
                let applicantPhysical = $('#personal-details-form-show #applicant-physicallychallenged').val();
                let applicantBloodGrp = $('#personal-details-form-show #applicant-blood-grp').val();
                let applicantCourseDepartment = $('#personal-details-form-show #applicant-course-department').val();
                let applicantCourse = $('#personal-details-form-show #applicant-course').val();
                let applicantMonth = $('#personal-details-form-show #applicant-months').val();
                let applicantSession = $('#personal-details-form-show #applicant-session').val();
                let applicantNationality = $('#personal-details-form-show #applicant-nationality').val();
                let applicantDistrict = $('#personal-details-form-show #applicant-district').val();
                let applicantVillage = $('#personal-details-form-show #applicant-village').val();
                let applicantCity = $('#personal-details-form-show #applicant-city').val();
                let applicantZip = $('#personal-details-form-show #applicant-zip').val();
                let applicantPost = $('#personal-details-form-show #applicant-post').val();
                let applicantState = $('#personal-details-form-show #applicant-state').val();
                let applicantDob = $('#personal-details-form-show #applicant-dob').val();
                let applicantProfile = $('#personal-details-form-show #applicant-profile-img')[0].files[0];
                let applicantAADHAR = $('#personal-details-form-show #applicant-aadhaar-img')[0].files[0];
                let formData = new FormData(this);

                if (applicantName == "" || applicantFatherName == "" || applicantMotherName == "" || applicantMobileno == "" || applicantEmail == "" || applicantAAdhaarno == "" || applicantCaste == "" || applicantGender == "" || applicantReligion == "" || applicantPhysical == "" || applicantBloodGrp == "" || applicantCourseDepartment == "" || applicantCourse == "" || applicantMonth == "" || applicantSession == "" || applicantNationality == "" || applicantDistrict == "" || applicantVillage == "" || applicantCity == "" || applicantZip == "" || applicantDob == "" || applicantPost == "" || applicantState == "" || !applicantProfile || !applicantAADHAR) {
                    $('#personal-details-form-show .personal-details-form-show-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);
                    return;
                }

                $.post({
                    url: "{{ route('add-student-personal-details') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#personal-details-form-show').find('.personal-details-form-show-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        }

                        fetchIdCard();

                        setTimeout(() => {
                            $('#personal-details-form-show .btn-close').click();
                        }, 2000);

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#personal-details-form-show').find('.personal-details-form-show-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);

                        setTimeout(() => {
                            $('#personal-details-form-show .btn-close').click();
                        }, 2000);
                    }
                });
            });
            $(document).on('submit', '#academic-basic-details-form-view', function(e) {
                e.preventDefault();
                let applicantClassTenschoolorinstitution = $('#academic-basic-details-form-view #applicant-class-tenschoolorinstitution').val();
                let applicantClassTenBoardCouncil = $('#academic-basic-details-form-view #applicant-class-tenboardorcouncil').val();
                let applicantClassTenFullMarks = $('#academic-basic-details-form-view #applicant-class-tenfullmarks').val();
                let applicantClassTenMarksObtained = $('#academic-basic-details-form-view #applicant-class-tenmarksobtained').val();
                let applicantClasstenSupportedDocument = $('#academic-basic-details-form-view #applicant-class-tensupporteddocument')[0].files[0];
                let applicantClassTwSchoolorInstitution = $('#academic-basic-details-form-view #applicant-class-twschoolinstitution').val();
                let applicantClasstwBoardorCouncil = $('#academic-basic-details-form-view #applicant-class-twboardorcouncil').val();
                let applicantTwFullmarks = $('#academic-basic-details-form-view #applicant-class-twfullmarks').val();
                let applicantTwMarksObtained = $('#academic-basic-details-form-view #applicant-class-twmarksobtained').val();
                let applicantTwSupporteddocument = $('#academic-basic-details-form-view #applicant-class-twsupporteddocument')[0].files[0];
                let formData = new FormData(this);

                if (applicantClassTenschoolorinstitution == "" || applicantClassTenBoardCouncil == "" || applicantClassTenFullMarks == "" || applicantClassTenMarksObtained == "" || !applicantClasstenSupportedDocument || applicantClassTwSchoolorInstitution == "" || applicantClasstwBoardorCouncil == "" || applicantTwFullmarks == "" || applicantTwMarksObtained == "" || !applicantTwSupporteddocument) {
                    $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);
                    return;

                    setTimeout(() => {
                        $('#academic-basic-details-form-view .btn-close').click();
                    }, 2000);
                }

                $.post({
                    url: "{{ route('add-student-academic-basic-details') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#academic-basic-details-form-view').find('.academic-basic-details-form-view-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        }

                        setTimeout(() => {
                            $('#academic-basic-details-form-view .btn-close').click();
                        }, 2000);

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#academic-basic-details-form-view').find('.academic-basic-details-form-view-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });
            $(document).on('submit', '#applicant-payment-online', function(e) {
                e.preventDefault();
                let applicantTransactionId = $('#applicant-payment-online #applicant-transaction-id').val();
                let applicantTwSupporteddocument = $('#applicant-payment-online #applicant-transaction-supported-document')[0].files[0];
                let formData = new FormData(this);

                if (applicantTransactionId == "" || !applicantTwSupporteddocument) {
                    $('#applicant-payment-online .applicant-transaction-online-show-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);
                    return;

                    setTimeout(() => {
                        $('#applicant-payment-online .btn-close').click();
                    }, 2000);
                }

                $.post({
                    url: "{{ route('add-applicant-online-payment-details') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#applicant-payment-online').find('.applicant-transaction-online-show-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        }

                        setTimeout(() => {
                            $('#applicant-payment-online .btn-close').click();
                        }, 2000);

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#applicant-payment-online').find('.applicant-transaction-online-show-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });
            $(document).on('submit', '#applicant-payment-offline', function(e) {
                e.preventDefault();
                let applicantTwSupporteddocument = $('#applicant-payment-offline #applicant-transaction-supported-document-offline')[0].files[0];
                let formData = new FormData(this);
                if (!applicantTwSupporteddocument) {
                    $('#applicant-payment-offline .applicant-payment-offline-show-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);
                    return;

                    setTimeout(() => {
                        $('#applicant-payment-offline .btn-close').click();
                    }, 2000);
                }

                $.post({
                    url: "{{ route('add-applicant-offline-payment-details') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#applicant-payment-offline').find('.applicant-payment-offline-show-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        }

                        setTimeout(() => {
                            $('#applicant-payment-offline .btn-close').click();
                        }, 2000);

                    },
                    error: function(xhr, status, error) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        $('#applicant-payment-offline').find('.applicant-payment-offline-show-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                });
            });

            $(this).on('click', '.approved-btn', function() {
                let id = $(this).data('id');
                $.post({
                    url: "{{ route('approved-online-admission') }}",
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            $(document).find('.result-online-application-from-website-view').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        }
                    }

                });
            });
            $(this).on('click', '.reject-btn', function() {
                let id = $(this).data('id');
                $(document).find('#student-online-id').val(id);
            });
            $(this).on('click', '.delete-btn', function() {
                let id = $(this).data('id');
                $.post({
                    url: "{{ route('delete-online-admission') }}",
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            $(document).find('.result-online-application-from-website-view').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        }
                    }

                });
            });

            $(this).find('.online-application-student-table').DataTable();
            $(this).find('.department-view-table').DataTable();

            $('#reject-online-studentmodal .save-online-reject-reason').on('click', function() {
                const val = $('#reject-online-studentmodal #reject-online-studentreason').val();
                const id = $('#reject-online-studentmodal #student-online-id').val();

                $.ajax({
                    url: "{{ route('reject-online-admission') }}",
                    method: "POST",
                    data: {
                        id: id,
                        val: val,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            $('.show-result-online-application').html(`
                                <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                    <strong>${response.message}</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        }
                    },
                    error: function(xhr) {
                        try {
                            let response = JSON.parse(xhr.responseText);
                            $('.show-result-online-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${response.message ?? response.error}</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        } catch (e) {
                            $('.show-result-online-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        }
                    }
                });
            });

            $(this).on('submit', '#add-course-admin', function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ route('add-course-admin') }}",
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.status == 200) {
                            $('.course-add-view .result-course-add').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        }
                    },
                    error: function(xhr) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            let errorMessage = '';

                            if (response.errors) {
                                errorMessage = Object.values(response.errors).flat().join('<br>');
                            } else {
                                errorMessage = response.message || 'Something went wrong.';
                            }

                            $('.course-add-view .result-course-add').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        } catch (e) {
                            $('.course-add-view .result-course-add').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        }
                    }
                });
            });
            $('input').on('input', function() {
                let admissionFees = parseFloat($('#academic-admission-fees').val()) || 0;
                let semesterFees = parseFloat($('#academic-semoryearly-fees').val()) || 0;
                let registrationFees = parseFloat($('#academic-registration-fees').val()) || 0;
                let SemorYearCount = parseFloat($('#choose-sem-or-year-count').val()) || 0;
                let totalFees = (admissionFees + (semesterFees * SemorYearCount) + registrationFees);
                $('#academic-total-fees').val(totalFees);
            });

            $(this).on('submit', '#add-department-admin', function(e) {
                e.preventDefault();
                let form = $(this);
                $.ajax({
                    url: "{{ route('add-course-department') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.status == 200) {
                            $('.department-add-view .department-result-view').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            form.trigger('reset');
                        }
                    },
                    error: function(xhr) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            let errorMessage = '';

                            if (response.errors) {
                                errorMessage = Object.values(response.errors).flat().join('<br>');
                            } else {
                                errorMessage = response.message || 'Something went wrong.';
                            }

                            $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        } catch (e) {
                            $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        }
                    }
                });
            });

            $(this).on('click', '.edit-department', function() {
                let departmentName = $(this).closest('tr').find('td').eq(0).text();
                let departmentDes = $(this).closest('tr').find('td').eq(1).text();
                let id = $(this).data('id');

                $(document).find('#edit-department-form #department-name').val(departmentName);
                $(document).find('#edit-department-form #department-description').val(departmentDes);
                $(document).find('#edit-department-form #id').val(id);
            });

            $(this).on('submit', '#edit-department-form', function(e) {
                e.preventDefault();
                let form = $(this);
                $.ajax({
                    url: "{{ route('update-department') }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.status == 200) {
                            $('#edit-department-form .view-result-edit-department').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            form.trigger('reset');
                        }
                    },
                    error: function(xhr) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            let errorMessage = '';

                            if (response.errors) {
                                errorMessage = Object.values(response.errors).flat().join('<br>');
                            } else {
                                errorMessage = response.message || 'Something went wrong.';
                            }

                            $('#edit-department-form .view-result-edit-department').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        } catch (e) {
                            $('#edit-department-form .view-result-edit-department').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        }
                    }
                });
            });

            $(this).on('click', '.delete-department', function() {
                let id = $(this).data('id');
                $.ajax({
                    url: "{{ route('delete-department') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            $('.department-add-view .department-result-view').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                            form.trigger('reset');
                        }
                    },
                    error: function(xhr) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            let errorMessage = '';

                            if (response.errors) {
                                errorMessage = Object.values(response.errors).flat().join('<br>');
                            } else {
                                errorMessage = response.message || 'Something went wrong.';
                            }

                            $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        } catch (e) {
                            $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        }
                    }
                });
            });

            $(this).on('change', '#choose-syllabus-department', function() {
                let val = $(this).val();
                $.ajax({
                    url: "{{ route('course-fetch') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        department: val
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            $('#choose-syllabus-course').html('<option value="">Choose Course</option>');
                            $.each(response.course, function(index, value) {
                                $('#choose-syllabus-course').append(`
                                    <option value="${value.academic_course_name}" class="text-capitalize main-font fze">${value.academic_course_name}</option>
                                `);
                            });
                        }
                    }
                });
            });

            $(this).on('change', '#choose-syllabus-course', function() {
                let val = $(this).val();
                $.ajax({
                    url: "{{ route('duration-fetch') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        department: val
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            $.each(response.course, function(index, value) {
                                $(document).find('#choose-course-duration').val(value.choose_duration);
                                $(document).find('#choose-course-yearorsemester').val(value.choose_sem_or_year);

                                if (value.choose_sem_or_year === 'Semester') {
                                    $('#add-syllabus-admin .choose-syllabus-details').append(`
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6 pe-1">
                                                        <select class="form-select shadow-none text-capitalize main-font fze" id="choose-syllabus-count-year" name="choose-syllabus-count-year">
                                                            
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 pe-1">
                                                        <select class="form-select shadow-none text-capitalize main-font fze" id="choose-syllabus-count-semester" name="choose-syllabus-count-semester">
                                                            
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label for="choose-course-subject-name" class="form-label text-capitalize main-font fze">subject name</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-subject-name" name="choose-course-subject-name">
                                                    </div>
                                                    <div class="col-md-6 mb-2 pe-1">
                                                        <label for="choose-course-theory-maximum-marks" class="form-label text-capitalize main-font fze">theory maximum marks</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-theory-maximum-marks" name="choose-course-theory-maximum-marks">
                                                    </div>
                                                    <div class="col-md-6 mb-2 ps-1">
                                                        <label for="choose-course-theory-maximum-hours" class="form-label text-capitalize main-font fze">theory maximum hours</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-theory-maximum-hours" name="choose-course-theory-maximum-hours">
                                                    </div>
                                                    <div class="col-md-6 mb-2 pe-1">
                                                        <label for="choose-course-practical-maximum-marks" class="form-label text-capitalize main-font fze">practical maximum marks</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-practical-maximum-marks" name="choose-course-practical-maximum-marks">
                                                    </div>
                                                    <div class="col-md-6 mb-2 ps-1">
                                                        <label for="choose-course-practical-maximum-hours" class="form-label text-capitalize main-font fze">practical maximum hours</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-practical-maximum-hours" name="choose-course-practical-maximum-hours">
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label for="choose-course-topics" class="form-label text-capitalize main-font fze">topic</label>
                                                        <textarea class="form-control main-font fze shadow-none" id="choose-course-topics" name="choose-course-topics" style="height: 150px;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    `);
                                    let duration = value.choose_duration;
                                    let semester = value.choose_sem_or_year_count;
                                    let semestercount = parseInt(semester);
                                    let yearCount = parseInt(duration);

                                    if (!isNaN(yearCount)) {
                                        let options = '<option value="">Choose Year</option>';

                                        for (let i = 1; i <= yearCount; i++) {
                                            let label = `${i}${getOrdinalSuffix(i)} Year`;
                                            options += `<option value="${label}">${label}</option>`;
                                        }

                                        $('#choose-syllabus-count-year').append(options);
                                    }

                                    if (!isNaN(semestercount)) {
                                        let options = '<option value="">Choose Semester</option>';

                                        for (let i = 1; i <= semestercount; i++) {
                                            let label = `${i}${getOrdinalSuffix(i)} Semester`;
                                            options += `<option value="${label}">${label}</option>`;
                                        }

                                        $('#choose-syllabus-count-semester').append(options);
                                    }

                                    function getOrdinalSuffix(i) {
                                        if (i % 10 === 1 && i % 100 !== 11) return 'st';
                                        if (i % 10 === 2 && i % 100 !== 12) return 'nd';
                                        if (i % 10 === 3 && i % 100 !== 13) return 'rd';
                                        return 'th';
                                    }
                                } else if (value.choose_sem_or_year === 'Year') {
                                    $('#add-syllabus-admin .choose-syllabus-details').append(`
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6 pe-1">
                                                        <select class="form-select shadow-none text-capitalize main-font fze" id="choose-syllabus-count-year" name="choose-syllabus-count-year">
                                                            
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 pe-1">
                                                        <select class="form-select shadow-none text-capitalize main-font fze" id="choose-syllabus-count-semester" name="choose-syllabus-count-semester">
                                                            
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label for="choose-course-subject-name" class="form-label text-capitalize main-font fze">subject name</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-subject-name" name="choose-course-subject-name">
                                                    </div>
                                                    <div class="col-md-6 mb-2 pe-1">
                                                        <label for="choose-course-theory-maximum-marks" class="form-label text-capitalize main-font fze">theory maximum marks</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-theory-maximum-marks" name="choose-course-theory-maximum-marks">
                                                    </div>
                                                    <div class="col-md-6 mb-2 ps-1">
                                                        <label for="choose-course-theory-maximum-hours" class="form-label text-capitalize main-font fze">theory maximum hours</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-theory-maximum-hours" name="choose-course-theory-maximum-hours">
                                                    </div>
                                                    <div class="col-md-6 mb-2 pe-1">
                                                        <label for="choose-course-practical-maximum-marks" class="form-label text-capitalize main-font fze">practical maximum marks</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-practical-maximum-marks" name="choose-course-practical-maximum-marks">
                                                    </div>
                                                    <div class="col-md-6 mb-2 ps-1">
                                                        <label for="choose-course-practical-maximum-hours" class="form-label text-capitalize main-font fze">practical maximum hours</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-practical-maximum-hours" name="choose-course-practical-maximum-hours">
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label for="choose-course-topics" class="form-label text-capitalize main-font fze">topic</label>
                                                        <textarea class="form-control main-font fze shadow-none" id="choose-course-topics" name="choose-course-topics" style="height: 150px;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    `);
                                    let duration = value.choose_duration;
                                    let semester = value.choose_sem_or_year_count;
                                    let semestercount = parseInt(semester);
                                    let yearCount = parseInt(duration);

                                    if (!isNaN(yearCount)) {
                                        let options = '<option value="">Choose Year</option>';

                                        for (let i = 1; i <= yearCount; i++) {
                                            let label = `${i}${getOrdinalSuffix(i)} Year`;
                                            options += `<option value="${label}">${label}</option>`;
                                        }

                                        $('#choose-syllabus-count-year').append(options);
                                    }

                                    if (!isNaN(semestercount)) {
                                        let options = '<option value="">Choose Semester</option>';

                                        for (let i = 1; i <= semestercount; i++) {
                                            let label = `${i}${getOrdinalSuffix(i)} Semester`;
                                            options += `<option value="${label}">${label}</option>`;
                                        }

                                        $('#choose-syllabus-count-semester').append(options);
                                    }

                                    function getOrdinalSuffix(i) {
                                        if (i % 10 === 1 && i % 100 !== 11) return 'st';
                                        if (i % 10 === 2 && i % 100 !== 12) return 'nd';
                                        if (i % 10 === 3 && i % 100 !== 13) return 'rd';
                                        return 'th';
                                    }
                                } else {
                                    $('#add-syllabus-admin .choose-syllabus-details').append(`
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12 mb-2">
                                                        <label for="choose-course-subject-name" class="form-label text-capitalize main-font fze">subject name</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-subject-name" name="choose-course-subject-name">
                                                    </div>
                                                    <div class="col-md-6 mb-2 pe-1">
                                                        <label for="choose-course-theory-maximum-marks" class="form-label text-capitalize main-font fze">theory maximum marks</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-theory-maximum-marks" name="choose-course-theory-maximum-marks">
                                                    </div>
                                                    <div class="col-md-6 mb-2 ps-1">
                                                        <label for="choose-course-theory-maximum-hours" class="form-label text-capitalize main-font fze">theory maximum hours</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-theory-maximum-hours" name="choose-course-theory-maximum-hours">
                                                    </div>
                                                    <div class="col-md-6 mb-2 pe-1">
                                                        <label for="choose-course-practical-maximum-marks" class="form-label text-capitalize main-font fze">practical maximum marks</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-practical-maximum-marks" name="choose-course-practical-maximum-marks">
                                                    </div>
                                                    <div class="col-md-6 mb-2 ps-1">
                                                        <label for="choose-course-practical-maximum-hours" class="form-label text-capitalize main-font fze">practical maximum hours</label>
                                                        <input type="text" class="form-control main-font fze shadow-none" id="choose-course-practical-maximum-hours" name="choose-course-practical-maximum-hours">
                                                    </div>
                                                    <div class="col-md-12 mb-2">
                                                        <label for="choose-course-topics" class="form-label text-capitalize main-font fze">topic</label>
                                                        <textarea class="form-control main-font fze shadow-none" id="choose-course-topics" name="choose-course-topics" style="height: 150px;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    `);
                                }

                            });
                        }
                    }
                });
            });


        });
    </script>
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