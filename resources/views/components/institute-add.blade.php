<div class="nav-institute-add-view">
    <div class="card border-0 shadow bg-light">
        <div class="card-header" style="background-color: #7a0202;">
            <h5 class="main-font fw-bold mb-0 fze text-white text-capitalize"><i class="bi bi-building-add me-2"></i>add institute</h5>
        </div>
        <div class="card-body">
            <form id="add-institute" enctype="multipart/form-data">
                @csrf
                <div class="result-institute-add"></div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="institute-name" class="form-label text-capitalize fze main-font">institute name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control shadow-none fze main-font" id="institute-name" name="institute-name">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="institute-code" class="form-label text-capitalize fze main-font">institute code <span class="text-success">(auto-generated)</span></label>
                        <input type="text" class="form-control shadow-none fze main-font bg-light" id="institute-code" name="institute-code" value="{{ $nextInstituteCode ?? 'S10001' }}" readonly>
                        <small class="text-muted fze main-font small">Auto-generated as S10001, S10002, etc.</small>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="institute-email" class="form-label text-capitalize fze main-font">email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control shadow-none fze main-font" id="institute-email" name="institute-email">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="institute-phone" class="form-label text-capitalize fze main-font">phone no.</label>
                        <input type="tel" class="form-control shadow-none fze main-font" id="institute-phone" name="institute-phone" placeholder="Unique phone number">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="institute-address" class="form-label text-capitalize fze main-font">address</label>
                        <textarea class="form-control shadow-none fze main-font" id="institute-address" name="institute-address" rows="2"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="institute-date" class="form-label text-capitalize fze main-font">start date <span class="text-danger">*</span></label>
                        <input type="text" class="form-control shadow-none fze main-font datepicker" id="institute-date" name="institute-date" placeholder="dd/mm/yyyy" maxlength="10">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="institute-years" class="form-label text-capitalize fze main-font">validity (years)</label>
                        <select class="form-select shadow-none fze main-font" id="institute-years" name="institute-years">
                            <option value="" class="main-font fze">-- Select --</option>
                            <option value="1" class="main-font fze">1 Year</option>
                            <option value="2" class="main-font fze">2 Years</option>
                            <option value="3" class="main-font fze">3 Years</option>
                            <option value="5" class="main-font fze">5 Years</option>
                            <option value="10" class="main-font fze">10 Years</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="institute-end-date" class="form-label text-capitalize fze main-font">end date</label>
                        <input type="text" class="form-control shadow-none fze main-font bg-light" id="institute-end-date" name="institute-end-date" readonly placeholder="Auto-calculated">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="institute-logo" class="form-label text-capitalize fze main-font">logo</label>
                        <input type="file" class="form-control shadow-none fze main-font" id="institute-logo" name="institute-logo" accept="image/*">
                        <small class="text-muted fze main-font small">Allowed: JPG, PNG | Max: 1MB</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="institute-password" class="form-label text-capitalize fze main-font">password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control shadow-none fze main-font" id="institute-password" name="institute-password" maxlength="8" placeholder="Min 8 alphanumeric characters" required>
                            <button type="button" class="btn btn-outline-secondary shadow-none fze" id="add-auto-generate-password-btn" title="Auto-Generate">
                                <i class="fa-solid fa-rotate"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary shadow-none fze toggle-password-btn" data-target="institute-password" title="Show/Hide Password">
                                <i class="fa-solid fa-eye" id="toggle-institute-password-icon"></i>
                            </button>
                        </div>
                        <small class="text-muted fze main-font small">Min 8 characters, must contain uppercase, lowercase & digit</small>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="institute-center-fee-type" class="form-label text-capitalize fze main-font">center fee type</label>
                        <select class="form-select shadow-none fze main-font" id="institute-center-fee-type" name="center-fee-type">
                            <option value="" class="main-font fze">-- None --</option>
                            <option value="center1" class="main-font fze">Center Fee 1</option>
                            <option value="center2" class="main-font fze">Center Fee 2</option>
                            <option value="center3" class="main-font fze">Center Fee 3</option>
                        </select>
                        <small class="text-muted fze main-font small">Determines which fee tier applies to students from this institute</small>
                    </div>
                </div>
                <button type="submit" id="add-institute-submit-btn" class="btn web-btn-2 px-4 py-2 fze">
                    <i class="bi bi-check-lg me-2"></i>Submit
                </button>
            </form>
        </div>
    </div>
</div>