<div class="academics-old-occupied-view h-100">
    <h5 class="main-font fw-bold mb-3 fze text-capitalize" style="color:#7a0202;">
        <i class="bi bi-people me-2"></i>Occupied (Old)
    </h5>
    <form id="academics-old-add-occupied-form" class="p-3 shadow-sm bg-light rounded-2 mb-4">
        @csrf
        <div class="academics-old-add-occupied-result mb-3"></div>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">department</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-occ-dept" name="department">
                    <option value="">-- Select --</option>
                    @foreach(\App\Models\ClgDepartmentOld::where('deleted', 0)->where('status', 1)->get() as $dept)
                    <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">course</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-occ-course" name="course">
                    <option value="">-- Select Department First --</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">session</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-occ-session" name="session">
                    <option value="">-- Select --</option>
                    @foreach(\App\Models\ClgSessionOld::where('status', 'active')->get() as $s)
                    <option value="{{ $s->session_name }}">{{ $s->session_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">month</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-occ-month" name="month">
                    <option value="">-- Select --</option>
                    <option value="January">January</option>
                    <option value="February">February</option>
                    <option value="March">March</option>
                    <option value="April">April</option>
                    <option value="May">May</option>
                    <option value="June">June</option>
                    <option value="July">July</option>
                    <option value="August">August</option>
                    <option value="September">September</option>
                    <option value="October">October</option>
                    <option value="November">November</option>
                    <option value="December">December</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">total seats</label>
                <input type="number" class="form-control shadow-none fze main-font" id="academics-old-occ-total" name="total_seats" min="1" placeholder="Total">
            </div>
        </div>
        <button type="submit" class="btn web-btn-2 px-4 py-2 mt-3 fze"><i class="bi bi-plus-circle me-1"></i>Add Occupied</button>
    </form>
    <div class="table-responsive bg-white p-3 rounded-2 shadow-sm">
        <table class="table table-bordered table-hover table-striped mb-0">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;width:60px;">ID</th>
                    <th class="fze text-capitalize" style="color:#7a0202;">Department</th>
                    <th class="fze text-capitalize" style="color:#7a0202;">Course</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Session</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Month</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Total Seats</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Filled</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Available</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;width:140px;">Actions</th>
                </tr>
            </thead>
            <tbody id="academics-old-occ-tbody">
                <tr><td colspan="9" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
            </tbody>
        </table>
    </div>
    <div id="academics-old-occ-empty" class="text-center text-muted fze py-4" style="display:none;">
        <i class="bi bi-info-circle me-2"></i>No records found.
    </div>

    {{-- Edit Occupied Modal --}}
    <div class="modal fade" id="edit-occupied-old-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#ffcbc8;">
                    <h5 class="modal-title main-font fw-bold fze" style="color:#7a0202;"><i class="bi bi-pencil-square me-2"></i>Edit Occupied</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-occupied-old-form">
                        @csrf @method('PATCH')
                        <input type="hidden" id="edit-occupied-old-id" name="id">
                        <div class="edit-occupied-old-result mb-3"></div>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fze main-font text-capitalize">department</label><input type="text" class="form-control shadow-none fze main-font" id="edit-occupied-old-dept" name="department"></div>
                            <div class="col-md-6"><label class="form-label fze main-font text-capitalize">course</label><input type="text" class="form-control shadow-none fze main-font" id="edit-occupied-old-course" name="course"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">session</label><input type="text" class="form-control shadow-none fze main-font" id="edit-occupied-old-session" name="session"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">month</label>
                                <select class="form-select shadow-none fze main-font" id="edit-occupied-old-month" name="month">
                                    <option value="January">January</option><option value="February">February</option><option value="March">March</option><option value="April">April</option><option value="May">May</option><option value="June">June</option><option value="July">July</option><option value="August">August</option><option value="September">September</option><option value="October">October</option><option value="November">November</option><option value="December">December</option>
                                </select>
                            </div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">total seats</label><input type="number" class="form-control shadow-none fze main-font" id="edit-occupied-old-total" name="total_seats" min="0"></div>
                        </div>
                        <button type="submit" class="btn web-btn-2 px-4 py-2 mt-3 fze"><i class="bi bi-save me-1"></i>Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
