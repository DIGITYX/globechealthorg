<div class="nav-226-departments-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">
                <i class="bi bi-building me-2"></i>Department (22-26)
            </h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">search by name</label>
                    <input id="dept-226-search" type="text" class="form-control shadow-none fze main-font" placeholder="Search department name...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">filter by visibility</label>
                    <select id="dept-226-status-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All --</option>
                        <option value="1">Visible</option>
                        <option value="0">Hidden</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0">
                    <thead style="background-color:#ffcbc8;">
                        <tr>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">SL No.</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Department</th>
                            <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Description</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                            <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                        </tr>
                    </thead>
                    <tbody id="departments-226-tbody">
                        <tr><td colspan="5" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="departments-226-pagination" class="d-flex justify-content-center mt-3"></div>
            <div id="departments-226-empty" class="text-center text-muted fze py-4" style="display:none;">
                <i class="bi bi-info-circle me-2"></i>No departments found.
            </div>
        </div>
    </div>
</div>

{{-- Edit Old Department Modal --}}
<div class="modal fade" id="edit-226-department-modal" tabindex="-1" aria-labelledby="edit-226-department-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 text-capitalize main-font" id="edit-226-department-modalLabel">Edit Old Department</h1>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="edit-226-department-form">
                    @csrf
                    <div class="edit-226-department-result mb-2"></div>
                    <input type="hidden" name="id" id="edit-226-dept-id">
                    <div class="mb-3">
                        <label for="edit-226-dept-name" class="form-label text-capitalize main-font fze">department name</label>
                        <input type="text" class="form-control shadow-none fze main-font" id="edit-226-dept-name" name="department">
                    </div>
                    <div class="mb-3">
                        <label for="edit-226-dept-content" class="form-label text-capitalize main-font fze">department description</label>
                        <textarea class="form-control shadow-none fze main-font" id="edit-226-dept-content" name="department_content" style="height: 120px;"></textarea>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input shadow-none" id="edit-226-dept-visible" name="is_visible" value="1" checked>
                        <label class="form-check-label main-font fze text-capitalize" for="edit-226-dept-visible">
                            <i class="bi bi-eye me-1"></i> Show to Institutes
                        </label>
                    </div>
                    <button type="submit" class="btn btn-success shadow-none border-0 px-4 py-2 fze">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
