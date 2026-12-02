<div class="academics-22-26-session-view h-100">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="main-font fw-bold mb-0 fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">
            <i class="bi bi-calendar-range me-2"></i>Session (22-26)
        </h5>
        <button type="button" id="clear-226-current-sessions-btn" class="btn btn-outline-danger fze shadow-none" disabled title="Unset the current session flag on every session. 22-26 admissions will then use the allotted old fee.">
            <i class="bi bi-toggle-off me-1"></i>Disable All Current Sessions
        </button>
    </div>
    <form id="academics-22-26-add-session-form" class="p-3 shadow-sm bg-light rounded-2 mb-4">
        @csrf
        <div class="academics-22-26-add-session-result mb-3"></div>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fze main-font text-capitalize">session name</label>
                <input type="text" class="form-control shadow-none fze main-font" id="academics-22-26-session-name" name="session_name" placeholder="e.g. 2024-2026">
            </div>
            <div class="col-md-4">
                <label class="form-label fze main-font text-capitalize">start date</label>
                <input type="text" class="form-control shadow-none fze main-font datepicker" id="academics-22-26-session-start" name="start_date" placeholder="dd/mm/yyyy" maxlength="10">
            </div>
            <div class="col-md-4">
                <label class="form-label fze main-font text-capitalize">end date</label>
                <input type="text" class="form-control shadow-none fze main-font datepicker" id="academics-22-26-session-end" name="end_date" placeholder="dd/mm/yyyy" maxlength="10">
            </div>
        </div>
        <button type="submit" class="btn web-btn-2 px-4 py-2 mt-3 fze"><i class="bi bi-plus-circle me-1"></i>Add Session</button>
    </form>
    <div class="table-responsive bg-white p-3 rounded-2 shadow-sm">
        <table class="table table-bordered table-hover table-striped mb-0">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:60px;">ID</th>
                    <th class="fze text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">Session Name</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Start Date</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">End Date</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Status</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};">Current</th>
                    <th class="fze text-capitalize text-center" style="color:{{ brand('primary', '#7a0202') }};width:200px;">Actions</th>
                </tr>
            </thead>
            <tbody id="academics-22-26-session-tbody">
                <tr><td colspan="7" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
            </tbody>
        </table>
    </div>
    <div id="academics-22-26-session-empty" class="text-center text-muted fze py-4" style="display:none;">
        <i class="bi bi-info-circle me-2"></i>No sessions found.
    </div>

    {{-- Edit Session Modal --}}
    <div class="modal fade" id="edit-session-226-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#ffcbc8;">
                    <h5 class="modal-title main-font fw-bold fze" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-pencil-square me-2"></i>Edit Session</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-session-226-form">
                        @csrf @method('PATCH')
                        <input type="hidden" id="edit-session-226-id" name="id">
                        <div class="edit-session-226-result mb-3"></div>
                        <div class="mb-3">
                            <label class="form-label fze main-font text-capitalize">session name</label>
                            <input type="text" class="form-control shadow-none fze main-font" id="edit-session-226-name" name="session_name">
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">start date</label>
                                <input type="text" class="form-control shadow-none fze main-font datepicker" id="edit-session-226-start" name="start_date" placeholder="dd/mm/yyyy" maxlength="10">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fze main-font text-capitalize">end date</label>
                                <input type="text" class="form-control shadow-none fze main-font datepicker" id="edit-session-226-end" name="end_date" placeholder="dd/mm/yyyy" maxlength="10">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fze main-font text-capitalize">status</label>
                            <select class="form-select shadow-none fze main-font" id="edit-session-226-status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <button type="submit" class="btn web-btn-2 px-4 py-2 fze"><i class="bi bi-save me-1"></i>Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
