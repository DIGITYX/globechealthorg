<div class="nav-old-departments-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize" style="color:#7a0202;">
                <i class="bi bi-building me-2"></i>Department Old
            </h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">search by name</label>
                    <input id="old-dept-search" type="text" class="form-control shadow-none fze main-font" placeholder="Search department name...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fze main-font text-capitalize">filter by status</label>
                    <select id="old-dept-status-filter" class="form-select shadow-none fze main-font">
                        <option value="">-- All Status --</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0">
                    <thead style="background-color:#ffcbc8;">
                        <tr>
                            <th class="fze text-capitalize text-center" style="color:#7a0202;width:60px;">ID</th>
                            <th class="fze text-capitalize" style="color:#7a0202;">Department</th>
                            <th class="fze text-capitalize text-center" style="color:#7a0202;">Status</th>
                            <th class="fze text-capitalize text-center" style="color:#7a0202;">Created At</th>
                        </tr>
                    </thead>
                    <tbody id="old-departments-tbody">
                        <tr><td colspan="4" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="old-departments-pagination" class="d-flex justify-content-center mt-3"></div>
            <div id="old-departments-empty" class="text-center text-muted fze py-4" style="display:none;">
                <i class="bi bi-info-circle me-2"></i>No departments found.
            </div>
        </div>
    </div>
</div>
