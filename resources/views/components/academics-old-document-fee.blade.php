<div class="academics-old-document-fee-view h-100">
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
                <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-cash-coin me-2"></i>document fee (old academic)</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fze main-font text-capitalize">select department</label>
                        <select class="form-select shadow-none fze main-font" id="docfee-dept">
                            <option value="">-- Select Department --</option>
                        </select>
                    </div>
                </div>
                <div class="alert fze main-font py-2" style="background-color:#fff3cd; border-left:4px solid #856404;">
                    <i class="bi bi-info-circle me-2" style="color:#856404;"></i>
                    <strong>Transcript:</strong> new fee (first issue) &amp; duplicate fee &nbsp;|&nbsp;
                    <strong>Marksheet:</strong> duplicate fee &nbsp;|&nbsp;
                    <strong>Certificate:</strong> duplicate fee. Save each course row individually.
                </div>
                <div id="docfee-table-wrapper" style="display:none;">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead style="background-color:#ffcbc8;">
                                <tr>
                                    <th class="fze text-capitalize text-center" style="color:#7a0202;width:60px;">Sr. No.</th>
                                    <th class="fze text-capitalize" style="color:#7a0202;">Course</th>
                                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Transcript New Fee (₹)</th>
                                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Transcript Duplicate Fee (₹)</th>
                                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Marksheet Duplicate Fee (₹)</th>
                                    <th class="fze text-capitalize text-center" style="color:#7a0202;">Certificate Duplicate Fee (₹)</th>
                                    <th class="fze text-capitalize text-center" style="color:#7a0202;width:120px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="docfee-tbody"></tbody>
                        </table>
                    </div>
                </div>
                <div id="docfee-empty" class="text-center text-muted fze py-4" style="display:none;">
                    <i class="bi bi-info-circle me-2"></i>No courses found for this department.
                </div>
            </div>
        </div>
    </div>
</div>
