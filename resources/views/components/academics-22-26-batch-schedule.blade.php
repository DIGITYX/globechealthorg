<div class="academics-22-26-batch-schedule-view h-100">
    <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
        <div class="card-body">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">
                <i class="bi bi-collection me-2"></i>Batch Schedule (22-26)
            </h5>
        </div>
    </div>

    <form id="academics-22-26-add-batch-form" class="p-3 shadow-sm bg-light rounded-2 mb-4">
        @csrf
        <div class="academics-22-26-add-batch-result mb-3"></div>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">department</label>
                <select class="form-select shadow-none fze main-font" id="academics-22-26-batch-dept" name="department">
                    <option value="">-- Select Department --</option>
                    @foreach(\App\Models\ClgDepartment226::where('deleted', 0)->get() as $dept)
                    <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">course</label>
                <select class="form-select shadow-none fze main-font" id="academics-22-26-batch-course" name="course">
                    <option value="">-- Select Department First --</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">session</label>
                <select class="form-select shadow-none fze main-font" id="academics-22-26-batch-session" name="session">
                    <option value="">Choose Session</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">batch type (auto)</label>
                <input type="text" class="form-control shadow-none fze main-font" id="academics-22-26-batch-type" readonly placeholder="e.g., Quarterly">
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12 mb-3">
                <label class="form-label fze main-font text-capitalize">batch months (check to include)</label>
                <div id="academics-22-26-batch-months-selector" class="border rounded p-2" style="background-color: #f8f9fa; min-height: 50px;">
                    <p class="fze main-font text-muted mb-0">Select department, course, and session first</p>
                </div>
                <input type="hidden" id="academics-22-26-batch-months-for-form" name="batch-months-for-form" value="[]">
            </div>
        </div>
        <button type="submit" class="btn web-btn-2 px-4 py-2 mt-2 fze"><i class="bi bi-plus-circle me-1"></i>Save Batch Configuration</button>
    </form>

    <div class="table-responsive bg-white p-3 rounded-2 shadow-sm">
        <table class="table table-bordered table-hover table-striped mb-0">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">#</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Department</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Course</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Batch Type</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Batch Months</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:200px;">Actions</th>
                </tr>
            </thead>
            <tbody id="academics-22-26-batch-tbody">
                <tr><td colspan="8" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>No data loaded yet.</td></tr>
            </tbody>
        </table>
    </div>
    <div id="academics-22-26-batch-empty" class="text-center text-muted fze py-4" style="display:none;">
        <i class="bi bi-info-circle me-2"></i>No batches found.
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade" id="edit-batch-226-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#ffcbc8;">
                    <h5 class="modal-title main-font fw-bold fze" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-pencil-square me-2"></i>Edit Batch Schedule</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-batch-226-form">
                        @csrf @method('PATCH')
                        <input type="hidden" id="edit-batch-226-id" name="id">
                        <div class="edit-batch-226-result mb-3"></div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">department</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="edit-batch-226-dept" name="department" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">course</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="edit-batch-226-course" name="course">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">session</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="edit-batch-226-session" name="session">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">batch month</label>
                                <select class="form-select shadow-none fze main-font" id="edit-batch-226-month" name="batch_month">
                                    <option value="January">January</option><option value="February">February</option><option value="March">March</option><option value="April">April</option><option value="May">May</option><option value="June">June</option><option value="July">July</option><option value="August">August</option><option value="September">September</option><option value="October">October</option><option value="November">November</option><option value="December">December</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">status</label>
                                <select class="form-select shadow-none fze main-font" id="edit-batch-226-status" name="status">
                                    <option value="active">Active</option><option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn web-btn-2 px-4 py-2 mt-3 fze"><i class="bi bi-save me-1"></i>Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
