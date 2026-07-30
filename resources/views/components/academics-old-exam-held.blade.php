<div class="academics-old-exam-held-view h-100">
    <h5 class="main-font fw-bold mb-3 fze text-capitalize" style="color:#7a0202;">
        <i class="bi bi-calendar-check me-2"></i>Exam Held (Old)
    </h5>
    <form id="academics-old-add-exam-held-form" class="p-3 shadow-sm bg-light rounded-2 mb-4">
        @csrf
        <div class="academics-old-add-exam-held-result mb-3"></div>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">department</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-exam-dept" name="department">
                    <option value="">-- Select --</option>
                    @foreach(\App\Models\ClgDepartmentOld::where('deleted', 0)->where('status', 1)->get() as $dept)
                    <option value="{{ $dept->department }}">{{ $dept->department }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">course</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-exam-course" name="course">
                    <option value="">-- Select Department First --</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">session</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-exam-session" name="session">
                    <option value="">-- Select --</option>
                    @foreach(\App\Models\ClgSessionOld::where('status', 'active')->get() as $s)
                    <option value="{{ $s->session_name }}">{{ $s->session_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fze main-font text-capitalize">batch</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-exam-batch" name="batch">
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
                <label class="form-label fze main-font text-capitalize">exam held</label>
                <select class="form-select shadow-none fze main-font" id="academics-old-exam-held-name" name="exam_held">
                    <option value="">-- Select --</option>
                    <option value="Mid Term">Mid Term</option>
                    <option value="Final Term">Final Term</option>
                    <option value="Pre-Board">Pre-Board</option>
                    <option value="Practical">Practical</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">date of publication</label>
                <input type="date" class="form-control shadow-none fze main-font" id="academics-old-exam-pub-date" name="date_of_publication">
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">date of issue</label>
                <input type="date" class="form-control shadow-none fze main-font" id="academics-old-exam-issue-date" name="date_of_issue">
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">year</label>
                <input type="text" class="form-control shadow-none fze main-font" id="academics-old-exam-year" name="year" placeholder="e.g. 1st Year">
            </div>
            <div class="col-md-3">
                <label class="form-label fze main-font text-capitalize">semester</label>
                <input type="text" class="form-control shadow-none fze main-font" id="academics-old-exam-semester" name="semester" placeholder="e.g. 1st Sem">
            </div>
        </div>
        <button type="submit" class="btn web-btn-2 px-4 py-2 mt-3 fze"><i class="bi bi-plus-circle me-1"></i>Add Exam Held</button>
    </form>
    <div class="table-responsive bg-white p-3 rounded-2 shadow-sm">
        <table class="table table-bordered table-hover table-striped mb-0">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;width:60px;">ID</th>
                    <th class="fze text-capitalize" style="color:#7a0202;">Department</th>
                    <th class="fze text-capitalize" style="color:#7a0202;">Course</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Session</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Batch</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Exam Held</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Pub. Date</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Issue Date</th>
                    <th class="fze text-capitalize text-center" style="color:#7a0202;width:140px;">Actions</th>
                </tr>
            </thead>
            <tbody id="academics-old-exam-tbody">
                <tr><td colspan="9" class="text-center fze text-muted py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>
            </tbody>
        </table>
    </div>
    <div id="academics-old-exam-empty" class="text-center text-muted fze py-4" style="display:none;">
        <i class="bi bi-info-circle me-2"></i>No records found.
    </div>

    {{-- Edit Exam Held Modal --}}
    <div class="modal fade" id="edit-exam-old-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#ffcbc8;">
                    <h5 class="modal-title main-font fw-bold fze" style="color:#7a0202;"><i class="bi bi-pencil-square me-2"></i>Edit Exam Held</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-exam-old-form">
                        @csrf @method('PATCH')
                        <input type="hidden" id="edit-exam-old-id" name="id">
                        <div class="edit-exam-old-result mb-3"></div>
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">department</label><input type="text" class="form-control shadow-none fze main-font" id="edit-exam-old-dept" name="department"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">course</label><input type="text" class="form-control shadow-none fze main-font" id="edit-exam-old-course" name="course"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">session</label><input type="text" class="form-control shadow-none fze main-font" id="edit-exam-old-session" name="session"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">year</label><input type="text" class="form-control shadow-none fze main-font" id="edit-exam-old-year" name="year"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">semester</label><input type="text" class="form-control shadow-none fze main-font" id="edit-exam-old-semester" name="semester"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">batch</label><input type="text" class="form-control shadow-none fze main-font" id="edit-exam-old-batch" name="batch"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">exam held</label>
                                <select class="form-select shadow-none fze main-font" id="edit-exam-old-held" name="exam_held">
                                    <option value="Mid Term">Mid Term</option><option value="Final Term">Final Term</option><option value="Pre-Board">Pre-Board</option><option value="Practical">Practical</option>
                                </select>
                            </div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">date of publication</label><input type="date" class="form-control shadow-none fze main-font" id="edit-exam-old-pub" name="date_of_publication"></div>
                            <div class="col-md-4"><label class="form-label fze main-font text-capitalize">date of issue</label><input type="date" class="form-control shadow-none fze main-font" id="edit-exam-old-issue" name="date_of_issue"></div>
                        </div>
                        <button type="submit" class="btn web-btn-2 px-4 py-2 mt-3 fze"><i class="bi bi-save me-1"></i>Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
