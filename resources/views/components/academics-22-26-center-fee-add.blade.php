<div class="academics-22-26-center-fee-add-view h-100">
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-currency-rupee me-2"></i>add center fee (22-26 academic)</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fze main-font text-capitalize">select department</label>
                        <select class="form-select shadow-none fze main-font" id="ocf226-add-department">
                            <option value="">-- Select Department --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fze main-font text-capitalize">search</label>
                        <input type="text" class="form-control shadow-none fze main-font" id="ocf226-add-search" placeholder="Search by course / duration...">
                    </div>
                </div>
                <div id="ocf226-add-table-wrapper" style="display:none;">
                    <div class="d-flex justify-content-end mb-2">
                        <button class="btn web-btn-2 fze px-4 py-2" id="ocf226-save-all-btn">
                            <i class="bi bi-save me-2"></i>Save All
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0" id="ocf226-add-table">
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
                            <tbody id="ocf226-add-tbody"></tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        <nav id="ocf226-add-pagination" aria-label="Old center fee table pagination"></nav>
                    </div>
                </div>
                <div id="ocf226-add-empty" class="text-center text-muted fze py-4" style="display:none;">
                    <i class="bi bi-info-circle me-2"></i>No courses found for this department.
                </div>
            </div>
        </div>
    </div>
</div>
