<!-- Institute Old Student Details View Modal -->
<div class="modal fade" id="instOldStudentViewModal" tabindex="-1" aria-labelledby="instOldStudentViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 12px; overflow: hidden;">
            <!-- Header -->
            <div class="modal-header" style="background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }} 0%, #5a0101 100%); border-bottom: none; padding: 1.2rem 1.5rem;">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-person-badge" style="color: {{ brand('primary', '#7a0202') }}; font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fze main-font fw-bold mb-0" id="instOldStudentViewModalLabel" style="color: #fff !important;">Old Student Application Details</h5>
                        <small class="fze text-white" id="inst-old-student-modal-subtitle">Pending Application</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" style="background-color: #FFF9F9; padding: 1.5rem;">
                <!-- Loading Spinner -->
                <div id="inst-old-student-modal-loading" class="text-center py-5" style="display: none;">
                    <div class="spinner-border" style="color: {{ brand('primary', '#7a0202') }}; width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="fze main-font text-muted mt-2 mb-0">Loading student details...</p>
                </div>
                <div id="inst-old-student-modal-body-content">
                <div class="container-fluid px-0">
                    <!-- Student Info Cards Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 10px; border-left: 4px solid {{ brand('primary', '#7a0202') }} !important;">
                                <div class="card-body py-3 text-center">
                                    <div class="mb-2">
                                        <div id="inst-old-view-std-profile-container" class="d-inline-block">
                                            <img id="inst-old-view-std-profile-img" src="" alt="Profile" class="rounded-circle shadow-sm" style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #ffcbc8; display: none;">
                                        </div>
                                    </div>
                                    <h6 class="main-font fw-bold fze mb-1 text-capitalize" id="inst-old-view-std-name" style="color:{{ brand('primary', '#7a0202') }};">—</h6>
                                    <small class="text-muted fze main-font d-block" id="inst-old-view-std-enrollment">—</small>
                                    <span class="badge fze px-3 py-1 mt-2" id="inst-old-view-std-status-badge" style="background-color: #ffc107; color: #333;">Pending</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 8px; border-left: 3px solid {{ brand('primary', '#7a0202') }} !important;">
                                        <div class="card-body py-2 px-3">
                                            <small class="text-muted fze main-font d-block text-capitalize"><i class="bi bi-person me-1" style="color:{{ brand('primary', '#7a0202') }};"></i>father's name</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize" id="inst-old-view-std-father">—</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 8px; border-left: 3px solid #F59B29 !important;">
                                        <div class="card-body py-2 px-3">
                                            <small class="text-muted fze main-font d-block text-capitalize"><i class="bi bi-person me-1" style="color:#F59B29;"></i>mother's name</small>
                                            <p class="fze main-font fw-semibold mb-0 text-capitalize" id="inst-old-view-std-mother">—</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 8px; border-left: 3px solid {{ brand('primary', '#7a0202') }} !important;">
                                        <div class="card-body py-2 px-3">
                                            <small class="text-muted fze main-font d-block text-capitalize"><i class="bi bi-calendar me-1" style="color:{{ brand('primary', '#7a0202') }};"></i>date of birth</small>
                                            <p class="fze main-font fw-semibold mb-0" id="inst-old-view-std-dob">—</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100" style="background-color: white; border-radius: 8px; border-left: 3px solid #F59B29 !important;">
                                        <div class="card-body py-2 px-3">
                                            <small class="text-muted fze main-font d-block text-capitalize"><i class="bi bi-telephone me-1" style="color:#F59B29;"></i>mobile / email</small>
                                            <p class="fze main-font fw-semibold mb-0" id="inst-old-view-std-mobile">—</p>
                                            <small class="text-muted fze main-font d-block text-truncate" id="inst-old-view-std-email">—</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course & Application Details -->
                    <div class="card border-0 shadow-sm mb-3" style="background-color: white; border-radius: 10px; border-left: 4px solid {{ brand('primary', '#7a0202') }} !important;">
                        <div class="card-body py-3">
                            <h6 class="fze main-font fw-bold mb-2 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-book me-1"></i>course &amp; application details</h6>
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block">Application No</small>
                                    <p class="fze main-font fw-semibold mb-0" id="inst-old-view-std-app-no">—</p>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block text-capitalize">Department</small>
                                    <p class="fze main-font fw-semibold mb-0 text-capitalize" id="inst-old-view-std-dept">—</p>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block text-capitalize">Course</small>
                                    <p class="fze main-font fw-semibold mb-0 text-capitalize" id="inst-old-view-std-course">—</p>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block text-capitalize">Session</small>
                                    <p class="fze main-font fw-semibold mb-0" id="inst-old-view-std-session">—</p>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block text-capitalize">Year</small>
                                    <p class="fze main-font fw-semibold mb-0" id="inst-old-view-std-year">—</p>
                                </div>
                            </div>
                            <div class="row g-2 mt-2">
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block text-capitalize">Batch Month</small>
                                    <p class="fze main-font fw-semibold mb-0" id="inst-old-view-std-month">—</p>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block text-capitalize">Nationality</small>
                                    <p class="fze main-font fw-semibold mb-0 text-capitalize" id="inst-old-view-std-nationality">—</p>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted fze main-font d-block text-capitalize">Aadhaar No</small>
                                    <p class="fze main-font fw-semibold mb-0" id="inst-old-view-std-aadhaar">—</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Details -->
                    <div class="card border-0 shadow-sm mb-3" style="background-color: white; border-radius: 10px; border-left: 4px solid #F59B29 !important;">
                        <div class="card-body py-3">
                            <h6 class="fze main-font fw-bold mb-2 text-capitalize" style="color:#F59B29;"><i class="bi bi-geo-alt me-1"></i>address details</h6>
                            <p class="fze main-font mb-0" id="inst-old-view-std-address">—</p>
                        </div>
                    </div>

                    <!-- Personal Details Row -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 8px;">
                                <div class="card-body py-2 px-3 text-center">
                                    <small class="text-muted fze main-font d-block text-capitalize">gender</small>
                                    <p class="fze main-font fw-semibold mb-0 text-capitalize" id="inst-old-view-std-gender">—</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 8px;">
                                <div class="card-body py-2 px-3 text-center">
                                    <small class="text-muted fze main-font d-block text-capitalize">caste</small>
                                    <p class="fze main-font fw-semibold mb-0 text-capitalize" id="inst-old-view-std-caste">—</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 8px;">
                                <div class="card-body py-2 px-3 text-center">
                                    <small class="text-muted fze main-font d-block text-capitalize">religion</small>
                                    <p class="fze main-font fw-semibold mb-0 text-capitalize" id="inst-old-view-std-religion">—</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 8px;">
                                <div class="card-body py-2 px-3 text-center">
                                    <small class="text-muted fze main-font d-block text-capitalize">blood group</small>
                                    <p class="fze main-font fw-semibold mb-0" id="inst-old-view-std-blood">—</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Details Section -->
                    <div class="card border-0 shadow-sm mb-3" style="background-color: white; border-radius: 10px; border-left: 4px solid #0d6efd !important;">
                        <div class="card-body py-3">
                            <h6 class="fze main-font fw-bold mb-2 text-capitalize" style="color:#0d6efd;"><i class="bi bi-mortarboard me-1"></i>academic details</h6>

                            <!-- Class 10th -->
                            <table class="table table-bordered table-sm align-middle mb-3 fze">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center text-capitalize main-font">class 10th school/institution</th>
                                        <th class="text-center text-capitalize main-font">board/council</th>
                                        <th class="text-center text-capitalize main-font">full marks</th>
                                        <th class="text-center text-capitalize main-font">marks obtained</th>
                                        <th class="text-center text-capitalize main-font">document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-capitalize" id="inst-old-view-std-ten-school">—</td>
                                        <td class="text-center text-capitalize" id="inst-old-view-std-ten-board">—</td>
                                        <td class="text-center" id="inst-old-view-std-ten-fullmarks">—</td>
                                        <td class="text-center" id="inst-old-view-std-ten-obtained">—</td>
                                        <td class="text-center">
                                            <a href="#" id="inst-old-view-std-ten-doc-link" target="_blank" class="btn btn-sm fze" style="background-color:#0d6efd; color:white; display:none;" onmouseover="this.style.backgroundColor='#0a58ca'" onmouseout="this.style.backgroundColor='#0d6efd'"><i class="bi bi-eye me-1"></i>View</a>
                                            <span class="fze main-font text-muted small" id="inst-old-view-std-no-ten-doc">Not available</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Class 12th -->
                            <table class="table table-bordered table-sm align-middle mb-3 fze">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center text-capitalize main-font">class 12th school/institution</th>
                                        <th class="text-center text-capitalize main-font">board/council</th>
                                        <th class="text-center text-capitalize main-font">full marks</th>
                                        <th class="text-center text-capitalize main-font">marks obtained</th>
                                        <th class="text-center text-capitalize main-font">document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-capitalize" id="inst-old-view-std-tw-school">—</td>
                                        <td class="text-center text-capitalize" id="inst-old-view-std-tw-board">—</td>
                                        <td class="text-center" id="inst-old-view-std-tw-fullmarks">—</td>
                                        <td class="text-center" id="inst-old-view-std-tw-obtained">—</td>
                                        <td class="text-center">
                                            <a href="#" id="inst-old-view-std-tw-doc-link" target="_blank" class="btn btn-sm fze" style="background-color:#0d6efd; color:white; display:none;" onmouseover="this.style.backgroundColor='#0a58ca'" onmouseout="this.style.backgroundColor='#0d6efd'"><i class="bi bi-eye me-1"></i>View</a>
                                            <span class="fze main-font text-muted small" id="inst-old-view-std-no-tw-doc">Not available</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Graduation / Professional -->
                            <table class="table table-bordered table-sm align-middle mb-0 fze">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center text-capitalize main-font">graduation/professional institution</th>
                                        <th class="text-center text-capitalize main-font">university/board/council</th>
                                        <th class="text-center text-capitalize main-font">full marks</th>
                                        <th class="text-center text-capitalize main-font">marks obtained</th>
                                        <th class="text-center text-capitalize main-font">document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center text-capitalize" id="inst-old-view-std-prof-institution">—</td>
                                        <td class="text-center text-capitalize" id="inst-old-view-std-prof-board">—</td>
                                        <td class="text-center" id="inst-old-view-std-prof-fullmarks">—</td>
                                        <td class="text-center" id="inst-old-view-std-prof-obtained">—</td>
                                        <td class="text-center">
                                            <a href="#" id="inst-old-view-std-prof-doc-link" target="_blank" class="btn btn-sm fze" style="background-color:#0d6efd; color:white; display:none;" onmouseover="this.style.backgroundColor='#0a58ca'" onmouseout="this.style.backgroundColor='#0d6efd'"><i class="bi bi-eye me-1"></i>View</a>
                                            <span class="fze main-font text-muted small" id="inst-old-view-std-no-prof-doc">Not available</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Documents Section -->
                    <div class="card border-0 shadow-sm" style="background-color: white; border-radius: 10px; border-left: 4px solid #28a745 !important;">
                        <div class="card-body py-3">
                            <h6 class="fze main-font fw-bold mb-2 text-capitalize" style="color:#28a745;"><i class="bi bi-file-earmark me-1"></i>documents</h6>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <small class="text-muted fze main-font d-block text-capitalize mb-1">Profile Photo</small>
                                    <div>
                                        <a href="#" id="inst-old-view-std-profile-link" target="_blank" class="btn btn-sm fze" style="background-color:{{ brand('primary', '#7a0202') }}; color:white; display:none;" onmouseover="this.style.backgroundColor='#5a0101'" onmouseout="this.style.backgroundColor='{{ brand('primary', '#7a0202') }}'"><i class="bi bi-eye me-1"></i>View</a>
                                        <span class="fze main-font text-muted small" id="inst-old-view-std-no-profile-doc">Not available</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted fze main-font d-block text-capitalize mb-1">Aadhaar</small>
                                    <div>
                                        <a href="#" id="inst-old-view-std-aadhaar-link" target="_blank" class="btn btn-sm fze" style="background-color:{{ brand('primary', '#7a0202') }}; color:white; display:none;" onmouseover="this.style.backgroundColor='#5a0101'" onmouseout="this.style.backgroundColor='{{ brand('primary', '#7a0202') }}'"><i class="bi bi-eye me-1"></i>View</a>
                                        <span class="fze main-font text-muted small" id="inst-old-view-std-no-aadhaar-doc">Not available</span>
                                    </div>
                                </div>
                                <div class="col-md-4" id="inst-old-view-std-category-doc-wrap">
                                    <small class="text-muted fze main-font d-block text-capitalize mb-1">Category Document</small>
                                    <div>
                                        <a href="#" id="inst-old-view-std-category-doc-link" target="_blank" class="btn btn-sm fze" style="background-color:{{ brand('primary', '#7a0202') }}; color:white; display:none;" onmouseover="this.style.backgroundColor='#5a0101'" onmouseout="this.style.backgroundColor='{{ brand('primary', '#7a0202') }}'"><i class="bi bi-eye me-1"></i>View</a>
                                        <span class="fze main-font text-muted small" id="inst-old-view-std-no-category-doc">Not available</span>
                                    </div>
                                </div>
                                <div class="col-md-4" id="inst-old-view-std-disability-doc-wrap">
                                    <small class="text-muted fze main-font d-block text-capitalize mb-1">Disability Document</small>
                                    <div>
                                        <a href="#" id="inst-old-view-std-disability-doc-link" target="_blank" class="btn btn-sm fze" style="background-color:{{ brand('primary', '#7a0202') }}; color:white; display:none;" onmouseover="this.style.backgroundColor='#5a0101'" onmouseout="this.style.backgroundColor='{{ brand('primary', '#7a0202') }}'"><i class="bi bi-eye me-1"></i>View</a>
                                        <span class="fze main-font text-muted small" id="inst-old-view-std-no-disability-doc">Not available</span>
                                    </div>
                                </div>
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
            </div>
        </div>
    </div>
</div>
