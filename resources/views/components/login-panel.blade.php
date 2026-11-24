<div class="modal fade" id="loginPannel" tabindex="-1" aria-labelledby="loginPannelLabel">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <button type="button" class="btn-close border-0 shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex justify-content-center align-items-center">
                <div class="card border-0 bg-transparent">
                    <div class="card-body">
                        <div class="d-flex justify-content-center align-items-center mb-2">
                            <img src="{{ asset('assets/images/logo-web.png') }}" alt="web-logo" class="web-logo">
                        </div>
                        <h2 class="main-font fze-3 text-capitalize fw-bold text-center mb-2">globe allied healthcare skill council</h2>
                        <h4 class="main-font fze-1 fw-bold text-center">Welcome to Login Portal</h4>
                        <div class="row mt-5 px-5 mb-5 mx-5">
                            <div class="col p-2">
                                <div class="card border-0 shadow-sm p-3" style="background-color: #fbd13a9c; min-width: 15vw;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <i class="fa-solid fa-user-tie main-font fze-1 p-3 shadow rounded-circle"></i>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-center text-capitalize fze-2 fw-bold main-font">admin login</p>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ route('Adminlogin') }}" class="btn shadow-none web-btn-3 fze px-4 py-2 mt-3 font-500">Login<i class="fa-solid fa-square-arrow-up-right ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col p-2">
                                <div class="card border-0 shadow-sm p-3" style="background-color: #fbd13a9c; min-width: 15vw;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <i class="fa-solid fa-clipboard-user main-font fze-1 p-3 shadow rounded-circle"></i>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-center text-capitalize fze-2 fw-bold main-font">employee login</p>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ route('Employeelogin') }}" class="btn shadow-none web-btn-3 fze px-4 py-2 mt-3 font-500">Login<i class="fa-solid fa-square-arrow-up-right ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col p-2">
                                <div class="card border-0 shadow-sm p-3" style="background-color: #fbd13a9c; min-width: 15vw;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <i class="fa-solid fa-school-circle-check main-font fze-1 p-3 shadow rounded-circle"></i>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-center text-capitalize fze-2 fw-bold main-font">center login</p>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ route('Centerlogin') }}" class="btn shadow-none web-btn-3 fze px-4 py-2 mt-3 font-500">Login<i class="fa-solid fa-square-arrow-up-right ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col p-2">
                                <div class="card border-0 shadow-sm p-3" style="background-color: #fbd13a9c; min-width: 15vw;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <i class="fa-solid fa-user-doctor main-font fze-1 p-3 shadow rounded-circle"></i>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-center text-capitalize fze-2 fw-bold main-font">student login</p>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ route('Studentlogin') }}" class="btn shadow-none web-btn-3 fze px-4 py-2 mt-3 font-500">Login<i class="fa-solid fa-square-arrow-up-right ms-2"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col p-2">
                                <div class="card border-0 shadow-sm p-3" style="background-color: #fbd13a9c; min-width: 15vw;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <i class="fa-solid fa-user-group main-font fze-1 p-3 shadow rounded-circle"></i>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-center text-capitalize fze-2 fw-bold main-font">member login</p>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ route('Memberlogin') }}" class="btn shadow-none web-btn-3 fze px-4 py-2 mt-3 font-500">Login<i class="fa-solid fa-square-arrow-up-right ms-2"></i></a>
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