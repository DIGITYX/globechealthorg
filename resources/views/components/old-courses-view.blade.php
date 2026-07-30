<div class="nav-old-courses-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize" style="color:#7a0202;">
                <i class="bi bi-book me-2"></i>Course Old
            </h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">search by name or code</label>
                    <input id="old-course-search" type="text" class="form-control shadow-none fze main-font" placeholder="Search course name or short code...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">filter by department</label>
                    <select id="old-course-dept-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All Departments --</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">filter by certification body</label>
                    <select id="old-course-cert-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All Bodies --</option>
                        <option value="GHSC">GHSC</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0">
                    <thead style="background-color:#ffcbc8;">
                        <tr>
                            <th class="fze text-capitalize text-center" style="color:#7a0202;width:60px;">ID</th>
                            <th class="fze text-capitalize" style="color:#7a0202;">Short Name</th>
                            <th class="fze text-capitalize" style="color:#7a0202;">Course</th>
                            <th class="fze text-capitalize" style="color:#7a0202;">Department</th>
                            <th class="fze text-capitalize text-center" style="color:#7a0202;">Duration</th>
                            <th class="fze text-capitalize text-center" style="color:#7a0202;">Eligibility</th>
                            <th class="fze text-capitalize text-center" style="color:#7a0202;">Cert. Body</th>
                            <th class="fze text-capitalize text-center" style="color:#7a0202;">Student Fees</th>
                        </tr>
                    </thead>
                    <tbody id="old-courses-tbody">
                        <tr><td colspan="8" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="old-courses-pagination" class="d-flex justify-content-center mt-3"></div>
            <div id="old-courses-empty" class="text-center text-muted fze py-4" style="display:none;">
                <i class="bi bi-info-circle me-2"></i>No courses found.
            </div>
        </div>
    </div>
</div>
