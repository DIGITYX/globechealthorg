<div class="academics-22-26-view-course-view h-100">
    <h5 class="main-font fw-bold mb-3 fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">
        <i class="bi bi-eye me-2"></i>View Courses (22-26)
    </h5>
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fze main-font text-capitalize">search by name or code</label>
            <input id="view-course-226-search" type="text" class="form-control shadow-none fze main-font" placeholder="Search course name or short code...">
        </div>
        <div class="col-md-6">
            <label class="form-label fze main-font text-capitalize">filter by department</label>
            <select id="view-course-226-dept-filter" class="form-select shadow-none fze main-font">
                <option value="">-- All Departments --</option>
            </select>
        </div>
    </div>
    <div class="table-responsive bg-white p-3 rounded-2 shadow-sm">
        <table class="table table-bordered table-hover table-striped mb-0">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">ID</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Short Name</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Department</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Fees</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                        </tr>
                    </thead>
                    <tbody id="academics-22-26-view-course-tbody">
                        <tr><td colspan="9" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
                    </tbody>
        </table>
    </div>
    <div id="academics-22-26-view-course-pagination" class="d-flex justify-content-center mt-3"></div>
    <div id="academics-22-26-view-course-empty" class="text-center text-muted fze py-4" style="display:none;">
        <i class="bi bi-info-circle me-2"></i>No courses found.
    </div>
</div>

{{-- View Old Course Modal --}}
<div class="modal fade" id="view-226-course-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 text-capitalize main-font"><i class="bi bi-eye me-2"></i>Course Details</h1>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Course ID</label>
                        <p class="fze main-font" id="view-course-226-id"></p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Short Name</label>
                        <p class="fze main-font" id="view-course-226-short"></p>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Course Full Name</label>
                        <p class="fze main-font" id="view-course-226-name"></p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Department</label>
                        <p class="fze main-font" id="view-course-226-dept"></p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Duration</label>
                        <p class="fze main-font" id="view-course-226-duration"></p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Eligibility</label>
                        <p class="fze main-font" id="view-course-226-eligibility"></p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Student Fees</label>
                        <p class="fze main-font" id="view-course-226-sfees"></p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Center New Student Fees</label>
                        <p class="fze main-font" id="view-course-226-cnfees"></p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Center Old Student Fees</label>
                        <p class="fze main-font" id="view-course-226-cofees"></p>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label text-capitalize main-font fze fw-bold" style="color:{{ brand('primary', '#7a0202') }};">Consultant Fees</label>
                        <p class="fze main-font" id="view-course-226-consfees"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
