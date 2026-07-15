<div class="modal fade" id="editInstituteModal" tabindex="-1" aria-labelledby="editInstituteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fze main-font" id="editInstituteModalLabel">Edit Institute</h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="update-institute-form" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="result-institute-edit"></div>
                    <input type="hidden" id="edit-institute-id" name="institute-id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit-institute-name" class="form-label text-capitalize fze main-font">institute name</label>
                            <input type="text" class="form-control shadow-none fze main-font" id="edit-institute-name" name="institute-name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit-institute-code" class="form-label text-capitalize fze main-font">institute code</label>
                            <input type="text" class="form-control shadow-none fze main-font bg-light" id="edit-institute-code" name="institute-code" readonly>
                            <small class="text-muted fze main-font small">Auto-generated code (read-only)</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit-institute-email" class="form-label text-capitalize fze main-font">email</label>
                            <input type="email" class="form-control shadow-none fze main-font" id="edit-institute-email" name="institute-email" readonly style="background-color: #f5f5f5; cursor: not-allowed;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit-institute-phone" class="form-label text-capitalize fze main-font">phone no.</label>
                            <input type="tel" class="form-control shadow-none fze main-font" id="edit-institute-phone" name="institute-phone">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="edit-institute-address" class="form-label text-capitalize fze main-font">address</label>
                            <textarea class="form-control shadow-none fze main-font" id="edit-institute-address" name="institute-address" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="edit-institute-date" class="form-label text-capitalize fze main-font">start date</label>
                            <input type="text" class="form-control shadow-none fze main-font datepicker" id="edit-institute-date" name="institute-date" placeholder="dd/mm/yyyy" maxlength="10">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="edit-institute-years" class="form-label text-capitalize fze main-font">validity (years)</label>
                            <select class="form-select shadow-none fze main-font" id="edit-institute-years" name="institute-years">
                                <option value="" class="main-font fze">-- Select --</option>
                                <option value="1" class="main-font fze">1 Year</option>
                                <option value="2" class="main-font fze">2 Years</option>
                                <option value="3" class="main-font fze">3 Years</option>
                                <option value="5" class="main-font fze">5 Years</option>
                                <option value="10" class="main-font fze">10 Years</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="edit-institute-end-date" class="form-label text-capitalize fze main-font">end date</label>
                            <input type="text" class="form-control shadow-none fze main-font bg-light" id="edit-institute-end-date" name="institute-end-date" readonly placeholder="Auto-calculated">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-capitalize fze main-font">current logo</label>
                            <div>
                                <img id="edit-current-logo" src="" alt="Current Logo" width="150" height="150" class="rounded" style="object-fit:cover; display:none; border: 2px solid #dee2e6;">
                                <span id="edit-no-logo" class="fze main-font text-muted">No logo uploaded</span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="edit-institute-logo" class="form-label text-capitalize fze main-font">change logo</label>
                            <input type="file" class="form-control shadow-none fze main-font" id="edit-institute-logo" name="institute-logo" accept="image/*">
                            <small class="text-muted fze main-font small">Allowed: JPG, PNG | Max: 1MB</small>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit-center-fee-type" class="form-label text-capitalize fze main-font">center fee type</label>
                            <select class="form-select shadow-none fze main-font" id="edit-center-fee-type" name="center-fee-type">
                                <option value="" class="main-font fze">-- None --</option>
                                <option value="center1" class="main-font fze">Center Fee 1</option>
                                <option value="center2" class="main-font fze">Center Fee 2</option>
                                <option value="center3" class="main-font fze">Center Fee 3</option>
                            </select>
                            <small class="text-muted fze main-font small">Determines which fee tier applies to this institute's students</small>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit-password" class="form-label text-capitalize fze main-font">new password <span class="text-muted small fze">(leave blank to keep current)</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control shadow-none fze main-font" id="edit-password" name="password" autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary shadow-none fze" id="auto-generate-password-btn" title="Auto-Generate">
                                    <i class="fa-solid fa-rotate"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary shadow-none fze toggle-password-btn" data-target="edit-password" title="Show/Hide Password">
                                    <i class="fa-solid fa-eye" id="toggle-edit-password-icon"></i>
                                </button>
                            </div>
                            <small class="text-muted fze main-font small">Min 8 characters, must contain uppercase, lowercase & digit</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit-password-confirm" class="form-label text-capitalize fze main-font">confirm password</label>
                            <div class="input-group">
                                <input type="password" class="form-control shadow-none fze main-font" id="edit-password-confirm" name="password-confirm" autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary shadow-none fze toggle-password-btn" data-target="edit-password-confirm" title="Show/Hide Password">
                                    <i class="fa-solid fa-eye" id="toggle-edit-password-confirm-icon"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="update-institute-submit-btn" class="btn btn-success fze">Update Institute</button>
                </div>
            </form>
        </div>
    </div>
</div>