<div class="nav-old-subjects-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">
                <i class="bi bi-journal-text me-2"></i>Syllabus Old
            </h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label fze main-font text-capitalize">search by subject name</label>
                    <input id="old-subject-search" type="text" class="form-control shadow-none fze main-font" placeholder="Search subject...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fze main-font text-capitalize">filter by department</label>
                    <select id="old-subject-dept-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All Departments --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fze main-font text-capitalize">filter by course</label>
                    <select id="old-subject-course-filter" class="form-select shadow-none fze main-font" disabled>
                        <option value="">-- Select Department First --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fze main-font text-capitalize">filter by term</label>
                    <select id="old-subject-term-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All Terms --</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0">
                    <thead style="background-color:#ffcbc8;">
                        <tr>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">ID</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Subject</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Subject Code</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Department</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course Name</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Duration</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Term</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                        </tr>
                    </thead>
                    <tbody id="old-subjects-tbody">
                        <tr><td colspan="8" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="old-subjects-pagination" class="d-flex justify-content-center mt-3"></div>
            <div id="old-subjects-empty" class="text-center text-muted fze py-4" style="display:none;">
                <i class="bi bi-info-circle me-2"></i>No subjects found.
            </div>
        </div>
    </div>
</div>

{{-- View Subject (topic) Modal --}}
<div class="modal fade" id="old-subject-topic-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze fw-semibold text-white"><i class="bi bi-journal-text me-2"></i>Subject Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="old-subject-topic-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
