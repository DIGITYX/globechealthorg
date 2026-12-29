<div class="nav-institute-add-view">
    <div class="card border-0 shadow bg-light">
        <div class="card-header" style="background-color: {{ brand('primary', '#7a0202') }};">
            <h5 class="main-font fw-bold mb-0 fze text-white text-capitalize"><i class="bi bi-building-add me-2"></i>add institute</h5>
        </div>
        @php $affiliationGroups = $affiliationEntitiesByField ?? []; @endphp
        <div class="card-body">
            <form id="add-institute" enctype="multipart/form-data">
                @csrf
                <div class="result-institute-add"></div>
                <!-- Basic Details -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header" style="background-color: #ffcbc8;">
                        <h6 class="main-font fze mb-0 text-capitalize"><i class="bi bi-building me-2"></i>Institute Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="institute-name" class="form-label text-capitalize fze main-font">institute name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control shadow-none fze main-font" id="institute-name" name="institute-name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="institute-code" class="form-label text-capitalize fze main-font">institute code</label>
                                <input type="text" class="form-control shadow-none fze main-font bg-light" id="institute-code" name="institute-code" value="{{ $nextInstituteCode ?? 'SDI10101' }}" readonly>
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
                        {{-- State / district / city / PIN are what the public
                             "Affiliated Institutes" locator filters on. The
                             address textarea above stays the full postal
                             address; these four are the searchable parts of
                             it. Leaving them blank only keeps the centre out
                             of the locator's dropdowns — it is still listed
                             and still found by the search box. --}}
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="institute-state" class="form-label text-capitalize fze main-font">state / UT</label>
                                <select class="form-select shadow-none fze main-font" id="institute-state" name="institute-state">
                                    <option value="">Not set</option>
                                    @foreach(\App\Support\IndiaGeo::states() as $stateOption)
                                        <option value="{{ $stateOption }}">{{ $stateOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="institute-district" class="form-label text-capitalize fze main-font">district</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="institute-district" name="institute-district" maxlength="120">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="institute-city" class="form-label text-capitalize fze main-font">city / town</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="institute-city" name="institute-city" maxlength="120">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="institute-pin" class="form-label text-capitalize fze main-font">PIN code</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="institute-pin" name="institute-pin" inputmode="numeric" maxlength="6" placeholder="6 digits">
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
                            <div class="col-md-6 mb-3">
                                <label for="institute-old-fee-type" class="form-label text-capitalize fze main-font">old fee type</label>
                                <select class="form-select shadow-none fze main-font" id="institute-old-fee-type" name="old-fee-type">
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
                                <label for="institute-226-fee-type" class="form-label text-capitalize fze main-font">22-26 fee type</label>
                                <select class="form-select shadow-none fze main-font" id="institute-226-fee-type" name="fee-226-type">
                                    <option value="" class="main-font fze">-- None --</option>
                                    <option value="old_fee1" class="main-font fze">Old Fee 1</option>
                                    <option value="old_fee2" class="main-font fze">Old Fee 2</option>
                                    <option value="old_fee3" class="main-font fze">Old Fee 3</option>
                                </select>
                                <small class="text-muted fze main-font small">22-26 student admissions cut from this tier of the academic 22-26 center fee</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="institute-new-old-fee-type" class="form-label text-capitalize fze main-font">old fee type (new student)</label>
                                <select class="form-select shadow-none fze main-font" id="institute-new-old-fee-type" name="new-old-fee-type">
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
                                <label for="head-name" class="form-label text-capitalize fze main-font">head name</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="head-name" name="head-name" placeholder="Enter head's full name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="head-position" class="form-label text-capitalize fze main-font">head position</label>
                                <input type="text" class="form-control shadow-none fze main-font" id="head-position" name="head-position" placeholder="e.g. Director, Principal">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="head-aadhaar" class="form-label text-capitalize fze main-font">aadhaar card</label>
                                <input type="file" class="form-control shadow-none fze main-font" id="head-aadhaar" name="head-aadhaar" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted fze main-font small">Allowed: PDF, JPG, PNG | Max: 512KB</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="head-pan" class="form-label text-capitalize fze main-font">PAN card</label>
                                <input type="file" class="form-control shadow-none fze main-font" id="head-pan" name="head-pan" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted fze main-font small">Allowed: PDF, JPG, PNG | Max: 512KB</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="head-pic" class="form-label text-capitalize fze main-font">head photo</label>
                                <input type="file" class="form-control shadow-none fze main-font" id="head-pic" name="head-pic" accept=".jpg,.jpeg,.png">
                                <small class="text-muted fze main-font small">Allowed: JPG, PNG | Max: 300KB</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Affiliation Details -->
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
                                        <input class="form-check-input shadow-none" type="checkbox" name="affiliation_types[]" value="{{ $entity->value }}" id="add-aff-type-{{ $entity->id }}">
                                        <label class="form-check-label fze main-font" for="add-aff-type-{{ $entity->id }}">{{ $entity->value }}</label>
                                    </div>
                                @empty
                                    <small class="text-muted fze">No options added. Add them in Institute → affiliation details.</small>
                                @endforelse
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-capitalize fze main-font d-block">scope of affiliation</label>
                                @forelse(($affiliationGroups['scope_of_affiliation'] ?? collect()) as $entity)
                                    <div class="form-check">
                                        <input class="form-check-input shadow-none" type="checkbox" name="scope_of_affiliations[]" value="{{ $entity->value }}" id="add-aff-scope-{{ $entity->id }}">
                                        <label class="form-check-label fze main-font" for="add-aff-scope-{{ $entity->id }}">{{ $entity->value }}</label>
                                    </div>
                                @empty
                                    <small class="text-muted fze">No options added. Add them in Institute → affiliation details.</small>
                                @endforelse
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-capitalize fze main-font d-block">level of courses</label>
                                @forelse(($affiliationGroups['level_of_courses'] ?? collect()) as $entity)
                                    <div class="form-check">
                                        <input class="form-check-input shadow-none" type="checkbox" name="levels_of_courses[]" value="{{ $entity->value }}" id="add-aff-level-{{ $entity->id }}">
                                        <label class="form-check-label fze main-font" for="add-aff-level-{{ $entity->id }}">{{ $entity->value }}</label>
                                    </div>
                                @empty
                                    <small class="text-muted fze">No options added. Add them in Institute → affiliation details.</small>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" id="add-institute-submit-btn" class="btn web-btn-2 px-4 py-2 fze">
                    <i class="bi bi-check-lg me-2"></i>Submit
                </button>
            </form>
        </div>
    </div>
</div>
