<!-- View Institute Modal -->
<div class="modal fade" id="viewInstituteModal" tabindex="-1" aria-labelledby="viewInstituteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <!-- Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }} 0%, #5a0101 100%); border-bottom: none; padding: 1.2rem 1.5rem;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-building" style="color: {{ brand('primary', '#7a0202') }}; font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fze main-font fw-bold text-white mb-0" id="viewInstituteModalLabel">Institute Details</h5>
                        <small class="text-white-50 fze">Complete information about the institute</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="background-color: #FFF9F9; padding: 1.5rem;">
                <div class="container-fluid px-0">
                    <!-- Logo & Basic Info Row -->
                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 12px;">
                                <div class="card-body py-4">
                                    <div id="view-inst-logo-container" class="mb-3 d-flex justify-content-center">
                                        <img id="view-inst-logo" src="" alt="Institute Logo" 
                                            class="rounded-circle shadow-sm" 
                                            style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #ffcbc8; display: none;">
                                        <div id="view-inst-no-logo" class="rounded-circle bg-light shadow-sm" 
                                            style="width: 120px; height: 120px; border: 4px solid #ffcbc8; display: none; align-items: center; justify-content: center;">
                                            <i class="bi bi-building" style="font-size: 3rem; color: #ccc;"></i>
                                        </div>
                                    </div>
                                    <h5 class="main-font fw-bold fze mb-1 text-capitalize" id="view-inst-name" style="color: {{ brand('primary', '#7a0202') }};">—</h5>
                                    <span class="badge fze px-3 py-1" id="view-inst-status-badge" style="background-color: #28a745; color:white;">active</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 10px; border-left: 3px solid {{ brand('primary', '#7a0202') }} !important;">
                                        <div class="card-body py-3">
                                            <small class="text-muted fze text-capitalize main-font d-block mb-1">
                                                <i class="bi bi-envelope me-1" style="color: {{ brand('primary', '#7a0202') }};"></i>email
                                            </small>
                                            <p class="fze main-font fw-semibold mb-0" id="view-inst-email">—</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 10px; border-left: 3px solid #F59B29 !important;">
                                        <div class="card-body py-3">
                                            <small class="text-muted fze text-capitalize main-font d-block mb-1">
                                                <i class="bi bi-telephone me-1" style="color: #F59B29;"></i>phone
                                            </small>
                                            <p class="fze main-font fw-semibold mb-0" id="view-inst-phone">—</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 10px; border-left: 3px solid {{ brand('primary', '#7a0202') }} !important;">
                                        <div class="card-body py-3">
                                            <small class="text-muted fze text-capitalize main-font d-block mb-1">
                                                <i class="bi bi-upc-scan me-1" style="color: {{ brand('primary', '#7a0202') }};"></i>institute code
                                            </small>
                                            <p class="fze main-font fw-semibold mb-0 text-uppercase" id="view-inst-code">—</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 10px; border-left: 3px solid #F59B29 !important;">
                                        <div class="card-body py-3">
                                            <small class="text-muted fze text-capitalize main-font d-block mb-1">
                                                <i class="bi bi-currency-rupee me-1" style="color: #F59B29;"></i>center fee
                                            </small>
                                            <p class="fze main-font fw-semibold mb-0" id="view-inst-fee">—</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Card -->
                    <div class="card border-0 shadow-sm mb-3" style="background-color: white; border-radius: 10px; border-left: 3px solid {{ brand('primary', '#7a0202') }} !important;">
                        <div class="card-body py-3">
                            <small class="text-muted fze text-capitalize main-font d-block mb-1">
                                <i class="bi bi-geo-alt me-1" style="color: {{ brand('primary', '#7a0202') }};"></i>address
                            </small>
                            <p class="fze main-font mb-0" id="view-inst-address">—</p>
                        </div>
                    </div>

                    <!-- Date Details Row -->
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 10px; border-left: 3px solid #28a745 !important;">
                                <div class="card-body py-3">
                                    <small class="text-muted fze text-capitalize main-font d-block mb-1">
                                        <i class="bi bi-calendar-plus me-1" style="color: #28a745;"></i>start date
                                    </small>
                                    <p class="fze main-font fw-semibold mb-0" id="view-inst-start">—</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 10px; border-left: 3px solid #dc3545 !important;">
                                <div class="card-body py-3">
                                    <small class="text-muted fze text-capitalize main-font d-block mb-1">
                                        <i class="bi bi-calendar-x me-1" style="color: #dc3545;"></i>end date
                                    </small>
                                    <p class="fze main-font fw-semibold mb-0" id="view-inst-end">—</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 10px; border-left: 3px solid #F59B29 !important;">
                                <div class="card-body py-3">
                                    <small class="text-muted fze text-capitalize main-font d-block mb-1">
                                        <i class="bi bi-clock me-1" style="color: #F59B29;"></i>validity
                                    </small>
                                    <p class="fze main-font fw-semibold mb-0" id="view-inst-years">—</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Head Details Card -->
                    <div class="card border-0 shadow-sm mt-3" style="background-color: white; border-radius: 10px; overflow: hidden;">
                        <div class="card-header py-2" style="background-color: #ffcbc8; border-bottom: none;">
                            <h6 class="main-font fze mb-0 fw-semibold" style="color: {{ brand('primary', '#7a0202') }};">
                                <i class="bi bi-person-badge me-2"></i>Institute Head Details
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div id="view-head-pic-container" class="me-3">
                                            <img id="view-head-pic" src="" alt="Head Photo" 
                                                class="rounded-circle shadow-sm" 
                                                style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #ffcbc8; display: none;">
                                            <div id="view-no-head-pic" class="rounded-circle bg-light" 
                                                style="width: 80px; height: 80px; display: none; align-items: center; justify-content: center;">
                                                <i class="bi bi-person" style="font-size: 2rem; color: #ccc;"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="fze main-font fw-bold mb-0 text-capitalize" id="view-head-name" style="color: {{ brand('primary', '#7a0202') }};">—</p>
                                            <small class="fze main-font text-muted text-capitalize" id="view-head-position">—</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block mb-1"><i class="bi bi-credit-card me-1" style="color: {{ brand('primary', '#7a0202') }};"></i>Aadhaar</small>
                                    <a id="view-head-aadhaar-link" href="#" target="_blank" class="fze main-font d-inline-block" style="display:none;">
                                        <img id="view-head-aadhaar-img" src="" alt="Aadhaar document" class="rounded border mb-1" style="width: 90px; height: 56px; object-fit: cover; border-color:#ffcbc8 !important;">
                                        <span class="d-block"><i class="bi bi-file-earmark me-1"></i>View Document</span>
                                    </a>
                                    <span id="view-no-head-aadhaar" class="fze main-font text-muted">Not uploaded</span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block mb-1"><i class="bi bi-credit-card-2-front me-1" style="color: #F59B29;"></i>PAN</small>
                                    <a id="view-head-pan-link" href="#" target="_blank" class="fze main-font d-inline-block" style="display:none;">
                                        <img id="view-head-pan-img" src="" alt="PAN document" class="rounded border mb-1" style="width: 90px; height: 56px; object-fit: cover; border-color:#ffcbc8 !important;">
                                        <span class="d-block"><i class="bi bi-file-earmark me-1"></i>View Document</span>
                                    </a>
                                    <span id="view-no-head-pan" class="fze main-font text-muted">Not uploaded</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Affiliation Details Card -->
                    <div class="card border-0 shadow-sm mt-3" style="background-color: white; border-radius: 10px; overflow: hidden;">
                        <div class="card-header py-2" style="background-color: #ffcbc8; border-bottom: none;">
                            <h6 class="main-font fze mb-0 fw-semibold" style="color: {{ brand('primary', '#7a0202') }};">
                                <i class="bi bi-patch-check me-2"></i>Affiliation Details
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <small class="text-muted fze main-font text-capitalize d-block mb-1"><i class="bi bi-tag me-1" style="color: {{ brand('primary', '#7a0202') }};"></i>affiliation type</small>
                                    <p class="fze main-font fw-semibold mb-0" id="view-inst-aff-type">—</p>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted fze main-font text-capitalize d-block mb-1"><i class="bi bi-globe me-1" style="color: #F59B29;"></i>scope of affiliation</small>
                                    <p class="fze main-font fw-semibold mb-0" id="view-inst-aff-scope">—</p>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted fze main-font text-capitalize d-block mb-1"><i class="bi bi-mortarboard me-1" style="color: #28a745;"></i>level of courses</small>
                                    <p class="fze main-font fw-semibold mb-0" id="view-inst-aff-level">—</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="background-color: #FFF9F9; border-top: 1px solid #ffcbc8; padding: 1rem 1.5rem;">
                <button type="button" class="btn fze main-font shadow-none" data-bs-dismiss="modal" 
                    style="background-color: #6c757d; color:white; padding: 0.5rem 1.5rem;">
                    <i class="bi bi-x-lg me-1"></i>Close
                </button>
                <button type="button" class="btn fze main-font shadow-none" id="view-inst-edit-btn"
                    style="background-color: #0d6efd; color:white; padding: 0.5rem 1.5rem;">
                    <i class="bi bi-pencil-square me-1"></i>Edit Institute
                </button>
            </div>
        </div>
    </div>
</div>
