<div class="modal fade" id="editInstituteModal" tabindex="-1" aria-labelledby="editInstituteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fze main-font" id="editInstituteModalLabel">Edit Institute</h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update-institute-form" enctype="multipart/form-data">
                    @csrf
                    <div class="result-institute-edit"></div>
                    <input type="hidden" id="edit-institute-id" name="institute-id">

                    <!-- Institute Details -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header" style="background-color: #ffcbc8;">
                            <h6 class="main-font fze mb-0 text-capitalize"><i class="bi bi-building me-2"></i>Institute Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit-institute-name" class="form-label text-capitalize fze main-font">institute name</label>
                                    <input type="text" class="form-control shadow-none fze main-font" id="edit-institute-name" name="institute-name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit-institute-code" class="form-label text-capitalize fze main-font">institute code</label>
                                    <input type="text" class="form-control shadow-none fze main-font bg-light" id="edit-institute-code" name="institute-code" readonly>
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
                            {{-- What the public "Affiliated Institutes"
                                 locator filters on — see institute-add. --}}
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label for="edit-institute-state" class="form-label text-capitalize fze main-font">state / UT</label>
                                    <select class="form-select shadow-none fze main-font" id="edit-institute-state" name="institute-state">
                                        <option value="">Not set</option>
                                        @foreach(\App\Support\IndiaGeo::states() as $stateOption)
                                            <option value="{{ $stateOption }}">{{ $stateOption }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="edit-institute-district" class="form-label text-capitalize fze main-font">district</label>
                                    <input type="text" class="form-control shadow-none fze main-font" id="edit-institute-district" name="institute-district" maxlength="120">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="edit-institute-city" class="form-label text-capitalize fze main-font">city / town</label>
                                    <input type="text" class="form-control shadow-none fze main-font" id="edit-institute-city" name="institute-city" maxlength="120">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="edit-institute-pin" class="form-label text-capitalize fze main-font">PIN code</label>
                                    <input type="text" class="form-control shadow-none fze main-font" id="edit-institute-pin" name="institute-pin" inputmode="numeric" maxlength="6" placeholder="6 digits">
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
                                <div class="col-md-6 mb-3">
                                    <label for="edit-old-fee-type" class="form-label text-capitalize fze main-font">old fee type</label>
                                    <select class="form-select shadow-none fze main-font" id="edit-old-fee-type" name="old-fee-type">
                                        <option value="" class="main-font fze">-- None --</option>
                                        <option value="old_fee1" class="main-font fze">Old Fee 1</option>
                                        <option value="old_fee2" class="main-font fze">Old Fee 2</option>
                                        <option value="old_fee3" class="main-font fze">Old Fee 3</option>
                                    </select>
                                    <small class="text-muted fze main-font small">Old student admissions cut from this tier of the academic old center fee</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit-226-fee-type" class="form-label text-capitalize fze main-font">22-26 fee type</label>
                                    <select class="form-select shadow-none fze main-font" id="edit-226-fee-type" name="fee-226-type">
                                        <option value="" class="main-font fze">-- None --</option>
                                        <option value="old_fee1" class="main-font fze">Old Fee 1</option>
                                        <option value="old_fee2" class="main-font fze">Old Fee 2</option>
                                        <option value="old_fee3" class="main-font fze">Old Fee 3</option>
                                    </select>
                                    <small class="text-muted fze main-font small">22-26 student admissions cut from this tier of the academic 22-26 center fee</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit-new-old-fee-type" class="form-label text-capitalize fze main-font">old fee type (new student)</label>
                                    <select class="form-select shadow-none fze main-font" id="edit-new-old-fee-type" name="new-old-fee-type">
                                        <option value="" class="main-font fze">-- None --</option>
                                        <option value="old_fee1" class="main-font fze">Old Fee 1</option>
                                        <option value="old_fee2" class="main-font fze">Old Fee 2</option>
                                        <option value="old_fee3" class="main-font fze">Old Fee 3</option>
                                    </select>
                                    <small class="text-muted fze main-font small">New-student admissions in a concluded session cut from this tier of the new student center fee</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Head Details -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header" style="background-color: #ffcbc8;">
                            <h6 class="main-font fze mb-0 text-capitalize"><i class="bi bi-person-badge me-2"></i>Institute Head Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit-head-name" class="form-label text-capitalize fze main-font">head name</label>
                                    <input type="text" class="form-control shadow-none fze main-font" id="edit-head-name" name="head-name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit-head-position" class="form-label text-capitalize fze main-font">head position</label>
                                    <input type="text" class="form-control shadow-none fze main-font" id="edit-head-position" name="head-position" placeholder="e.g. Director, Principal">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-capitalize fze main-font">current aadhaar</label>
                                    <div>
                                        <a id="edit-current-head-aadhaar-link" href="#" target="_blank" class="fze main-font d-inline-block" style="display:none;">
                                            <img id="edit-current-head-aadhaar-img" src="" alt="Aadhaar document" class="rounded border mb-1" style="width: 90px; height: 56px; object-fit: cover; border-color:#ffcbc8 !important;">
                                            <span class="d-block"><i class="bi bi-file-earmark me-1"></i>View Aadhaar</span>
                                        </a>
                                        <span id="edit-no-head-aadhaar" class="fze main-font text-muted">Not uploaded</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-capitalize fze main-font">current PAN</label>
                                    <div>
                                        <a id="edit-current-head-pan-link" href="#" target="_blank" class="fze main-font d-inline-block" style="display:none;">
                                            <img id="edit-current-head-pan-img" src="" alt="PAN document" class="rounded border mb-1" style="width: 90px; height: 56px; object-fit: cover; border-color:#ffcbc8 !important;">
                                            <span class="d-block"><i class="bi bi-file-earmark me-1"></i>View PAN</span>
                                        </a>
                                        <span id="edit-no-head-pan" class="fze main-font text-muted">Not uploaded</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit-head-aadhaar" class="form-label text-capitalize fze main-font">change aadhaar</label>
                                    <input type="file" class="form-control shadow-none fze main-font" id="edit-head-aadhaar" name="head-aadhaar" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted fze main-font small">PDF, JPG, PNG | Max: 512KB</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit-head-pan" class="form-label text-capitalize fze main-font">change PAN</label>
                                    <input type="file" class="form-control shadow-none fze main-font" id="edit-head-pan" name="head-pan" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted fze main-font small">PDF, JPG, PNG | Max: 512KB</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-capitalize fze main-font">current photo</label>
                                    <div>
                                        <img id="edit-current-head-pic" src="" alt="Head Photo" width="100" height="100" class="rounded" style="object-fit:cover; display:none; border: 2px solid #dee2e6;">
                                        <span id="edit-no-head-pic" class="fze main-font text-muted">Not uploaded</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit-head-pic" class="form-label text-capitalize fze main-font">change photo</label>
                                    <input type="file" class="form-control shadow-none fze main-font" id="edit-head-pic" name="head-pic" accept=".jpg,.jpeg,.png">
                                    <small class="text-muted fze main-font small">JPG, PNG | Max: 300KB</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Affiliation Details -->
                    @php $affiliationGroups = $affiliationEntitiesByField ?? []; @endphp
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header" style="background-color: #ffcbc8;">
                            <h6 class="main-font fze mb-0 text-capitalize"><i class="bi bi-patch-check me-2"></i>Affiliation Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-capitalize fze main-font d-block">affiliation type</label>
                                    @forelse(($affiliationGroups['affiliation_type'] ?? collect()) as $entity)
                                        <div class="form-check">
                                            <input class="form-check-input shadow-none edit-aff-check" type="checkbox" name="affiliation_types[]" value="{{ $entity->value }}" data-field="affiliation_type" data-value="{{ $entity->value }}" id="edit-aff-type-{{ $entity->id }}">
                                            <label class="form-check-label fze main-font" for="edit-aff-type-{{ $entity->id }}">{{ $entity->value }}</label>
                                        </div>
                                    @empty
                                        <small class="text-muted fze">No options added. Add them in Institute → affiliation details.</small>
                                    @endforelse
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-capitalize fze main-font d-block">scope of affiliation</label>
                                    @forelse(($affiliationGroups['scope_of_affiliation'] ?? collect()) as $entity)
                                        <div class="form-check">
                                            <input class="form-check-input shadow-none edit-aff-check" type="checkbox" name="scope_of_affiliations[]" value="{{ $entity->value }}" data-field="scope_of_affiliation" data-value="{{ $entity->value }}" id="edit-aff-scope-{{ $entity->id }}">
                                            <label class="form-check-label fze main-font" for="edit-aff-scope-{{ $entity->id }}">{{ $entity->value }}</label>
                                        </div>
                                    @empty
                                        <small class="text-muted fze">No options added. Add them in Institute → affiliation details.</small>
                                    @endforelse
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-capitalize fze main-font d-block">level of courses</label>
                                    @forelse(($affiliationGroups['level_of_courses'] ?? collect()) as $entity)
                                        <div class="form-check">
                                            <input class="form-check-input shadow-none edit-aff-check" type="checkbox" name="levels_of_courses[]" value="{{ $entity->value }}" data-field="level_of_courses" data-value="{{ $entity->value }}" id="edit-aff-level-{{ $entity->id }}">
                                            <label class="form-check-label fze main-font" for="edit-aff-level-{{ $entity->id }}">{{ $entity->value }}</label>
                                        </div>
                                    @empty
                                        <small class="text-muted fze">No options added. Add them in Institute → affiliation details.</small>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header" style="background-color: #ffcbc8;">
                            <h6 class="main-font fze mb-0 text-capitalize"><i class="bi bi-key me-2"></i>Password</h6>
                        </div>
                        <div class="card-body">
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
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="update-institute-form" id="update-institute-submit-btn" class="btn btn-success fze">Update Institute</button>
            </div>
        </div>
    </div>
</div>
