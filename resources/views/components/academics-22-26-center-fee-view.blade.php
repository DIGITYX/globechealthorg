<div class="academics-22-26-center-fee-view-view h-100">
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-table me-2"></i>view center fee (22-26 academic)</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fze main-font text-capitalize">filter by department</label>
                        <select class="form-select shadow-none fze main-font" id="ocf226-view-department">
                            <option value="">-- Select Department --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fze main-font text-capitalize">search</label>
                        <input type="text" class="form-control shadow-none fze main-font" id="ocf226-view-search" placeholder="Search by course / duration...">
                    </div>
                </div>
                <div id="ocf226-view-table-wrapper" style="display:none;">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead style="background-color:#ffcbc8;">
                                <tr>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">Sr. No.</th>
                                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Course Duration</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 1</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 2</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Old Fee 3</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">New Fee</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Consultant Fee</th>
                                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                                </tr>
                            </thead>
                            <tbody id="ocf226-view-tbody"></tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        <nav id="ocf226-view-pagination" aria-label="Old center fee table pagination"></nav>
                    </div>
                </div>
                <div id="ocf226-view-empty" class="text-center text-muted fze py-4" style="display:none;">
                    <i class="bi bi-info-circle me-2"></i>No courses found for this department.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Old Center Fee Modal --}}
<div class="modal fade" id="edit226CenterFeeModal" tabindex="-1" aria-labelledby="edit226CenterFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze main-font text-white text-capitalize" id="edit226CenterFeeModalLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Old Center Fee
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="result-ocf226-edit mb-2"></div>
                <input type="hidden" id="ocf226-edit-id">
                <input type="hidden" id="ocf226-edit-duration">
                <div class="mb-3">
                    <label class="form-label fze main-font text-capitalize fw-bold">Course</label>
                    <p class="fze main-font mb-0 text-capitalize" id="ocf226-edit-course-name" style="font-size:1rem; color:{{ brand('primary', '#7a0202') }};"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fze main-font text-capitalize fw-bold">Course Duration</label>
                    <p class="fze main-font mb-0" id="ocf226-edit-course-duration" style="font-size:1rem; color:{{ brand('primary', '#7a0202') }};"></p>
                </div>
                <hr>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Old Fee 1 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="ocf226-edit-old-fee1" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Old Fee 2 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="ocf226-edit-old-fee2" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Old Fee 3 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="ocf226-edit-old-fee3" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">New Fee (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="ocf226-edit-new-fee" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Consultant Fee (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="ocf226-edit-consultant-fee" min="0" step="0.01">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn fze text-white px-4" id="ocf226-edit-save-btn" style="background-color:{{ brand('primary', '#7a0202') }};">
                    <i class="bi bi-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
