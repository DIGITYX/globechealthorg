<x-online-admission pgheading="Online Admission - Personal Details" :paymentSubmitted="$paymentSubmitted">
    @if(session('error'))
    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <form id="online-application-form" action="{{ route('online-application-data') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="personal-details">
            <div class="row">
                <div class="col-md-12 mb-1">
                    <div class="form-floating">
                        <input type="text" class="form-control shadow-none main-font fze" id="applicant-name"
                            placeholder="name" name="applicant-name" value="{{ old('applicant-name') }}">
                        <label for="applicant-name" class="main-font fze">Applicant's Name</label>
                    </div>
                    @error('applicant-name')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col me-1 mb-1">
                    <div class="form-floating">
                        <input type="text" class="form-control shadow-none main-font fze" id="applicant-father-name"
                            name="applicant-father-name" placeholder="name" value="{{ old('applicant-father-name') }}">
                        <label for="applicant-father-name" class="main-font fze">Father's Name</label>
                    </div>
                    @error('applicant-father-name')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col ms-1 mb-1">
                    <div class="form-floating">
                        <input type="text" class="form-control shadow-none main-font fze" id="applicant-mother-name"
                            name="applicant-mother-name" placeholder="name" value="{{ old('applicant-mother-name') }}">
                        <label for="applicant-mother-name" class="main-font fze">Mother's Name</label>
                    </div>
                    @error('applicant-mother-name')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col me-1 mb-1">
                    <div class="form-floating">
                        <input type="tel" class="form-control shadow-none main-font fze"
                            id="applicant-mobile-number" name="applicant-mobile-number" placeholder="name"
                            value="{{ old('applicant-mobile-number') }}">
                        <label for="applicant-mobile-number" class="main-font fze">Mobile Number</label>
                    </div>
                    @error('applicant-mobile-number')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col ms-1 mb-1">
                    <div class="form-floating">
                        <input type="email" class="form-control shadow-none main-font fze" id="applicant-email-id"
                            name="applicant-email-id" placeholder="name" value="{{ old('applicant-email-id') }}">
                        <label for="applicant-email-id" class="main-font fze">Email Id</label>
                    </div>
                    @error('applicant-email-id')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 pe-md-1 mb-1">
                    <div class="form-floating">
                        <input type="tel" inputmode="numeric" class="form-control shadow-none main-font fze" id="applicant-whatsapp"
                            name="applicant-whatsapp" placeholder="WhatsApp number" value="{{ old('applicant-whatsapp') }}">
                        <label for="applicant-whatsapp" class="main-font fze">WhatsApp No. (if different)</label>
                    </div>
                    @error('applicant-whatsapp')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-md-6 ps-md-1 mb-1">
                    <select aria-label="Marital Status" id="applicant-marital" class="form-select py-3 shadow-none main-font fze" name="applicant-marital">
                        <option class="fze main-font" value="">Marital Status</option>
                        @foreach(\App\Models\OnlineApplication::MARITAL_STATUSES as $ms)
                            <option class="fze main-font" value="{{ $ms }}" {{ old('applicant-marital') == $ms ? 'selected' : '' }}>{{ $ms }}</option>
                        @endforeach
                    </select>
                    @error('applicant-marital')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col me-1 mb-1">
                    <div class="form-floating">
                        <input type="number" class="form-control shadow-none main-font fze" id="aadhaar-no"
                            name="applicant-Aadhaar" placeholder="name" value="{{ old('applicant-Aadhaar') }}">
                        <label for="aadhaar-no" class="main-font fze">Aadhaar No.</label>
                    </div>
                    @error('applicant-Aadhaar')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col ms-1 mb-1">
                    <select aria-label="Category" id="applicant-caste" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-caste" value="{{ old('applicant-caste') }}">
                        <option class="fze main-font" value="">Community / Category</option>
                        <option class="fze main-font" value="Unreserved"
                            {{ old('applicant-caste') == 'Unreserved' ? 'selected' : '' }}>General (Unreserved)</option>
                        <option class="fze main-font" value="ST"
                            {{ old('applicant-caste') == 'ST' ? 'selected' : '' }}>ST</option>
                        <option class="fze main-font" value="SC"
                            {{ old('applicant-caste') == 'SC' ? 'selected' : '' }}>SC</option>
                        <option class="fze main-font" value="OBC"
                            {{ old('applicant-caste') == 'OBC' ? 'selected' : '' }}>OBC</option>
                        <option class="fze main-font" value="EWS"
                            {{ old('applicant-caste') == 'EWS' ? 'selected' : '' }}>Economically Weaker Section</option>
                    </select>
                    @error('applicant-caste')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col me-1 mb-1">
                    <p class="text-capitalize main-font fze mb-1">Sex</p>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input shadow-none main-font fze" type="radio"
                            name="inlineRadioOptions" id="applicant-gender-male" value="Male"
                            {{ old('inlineRadioOptions') == 'Male' ? 'checked' : '' }}>
                        <label class="form-check-label main-font fze" for="applicant-gender-male">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input shadow-none main-font fze" type="radio"
                            name="inlineRadioOptions" id="applicant-gender-female" value="Female"
                            {{ old('inlineRadioOptions') == 'Female' ? 'checked' : '' }}>
                        <label class="form-check-label main-font fze" for="applicant-gender-female">Female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input shadow-none main-font fze" type="radio"
                            name="inlineRadioOptions" id="applicant-gender-others" value="Others"
                            {{ old('inlineRadioOptions') == 'Others' ? 'checked' : '' }}>
                        <label class="form-check-label main-font fze" for="applicant-gender-others">Others</label>
                    </div>
                    @error('inlineRadioOptions')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col ms-1 mb-1">
                    <select aria-label="Religion" id="applicant-religion" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-religion" value="{{ old('applicant-religion') }}">
                        <option class="fze main-font" value="">Religion</option>
                        <option class="fze main-font" value="Hindu"
                            {{ old('applicant-religion') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                        <option class="fze main-font" value="Muslim"
                            {{ old('applicant-religion') == 'Muslim' ? 'selected' : '' }}>Muslim</option>
                        <option class="fze main-font" value="Christan"
                            {{ old('applicant-religion') == 'Christan' ? 'selected' : '' }}>Christan</option>
                        <option class="fze main-font" value="Sikh"
                            {{ old('applicant-religion') == 'Sikh' ? 'selected' : '' }}>Sikh</option>
                        <option class="fze main-font" value="Jain"
                            {{ old('applicant-religion') == 'Jain' ? 'selected' : '' }}>Jain</option>
                        <option class="fze main-font" value="Buddhist"
                            {{ old('applicant-religion') == 'Buddhist' ? 'selected' : '' }}>Buddhist</option>
                        <option class="fze main-font" value="Parsi"
                            {{ old('applicant-religion') == 'Parsi' ? 'selected' : '' }}>Parsi</option>
                        <option class="fze main-font" value="Jews"
                            {{ old('applicant-religion') == 'Jews' ? 'selected' : '' }}>Jews</option>
                        <option class="fze main-font" value="Others"
                            {{ old('applicant-religion') == 'Others' ? 'selected' : '' }}>Others</option>
                    </select>
                    @error('applicant-religion')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col me-1 mb-1">
                    <select aria-label="Are you Physically Challenged?" id="applicant-physicall" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-physicall" value="{{ old('applicant-physicall') }}">
                        <option class="fze main-font" value="">Are you Physically Challenged?</option>
                        <option class="fze main-font" value="NO"
                            {{ old('applicant-physicall') == 'NO' ? 'selected' : '' }}>NO</option>
                        <option class="fze main-font" value="YES"
                            {{ old('applicant-physicall') == 'YES' ? 'selected' : '' }}>YES</option>
                    </select>
                    @error('applicant-physicall')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col ms-1 mb-1">
                    <select aria-label="Blood Group" id="applicant-BG" class="form-select py-3 shadow-none main-font fze" name="applicant-BG"
                        value="{{ old('applicant-BG') }}">
                        <option class="fze main-font" value="">Blood Group</option>
                        <option class="fze main-font" value="A+"
                            {{ old('applicant-BG') == 'A+' ? 'selected' : '' }}>A+</option>
                        <option class="fze main-font" value="A-"
                            {{ old('applicant-BG') == 'A-' ? 'selected' : '' }}>A-</option>
                        <option class="fze main-font" value="B+"
                            {{ old('applicant-BG') == 'B+' ? 'selected' : '' }}>B+</option>
                        <option class="fze main-font" value="B-"
                            {{ old('applicant-BG') == 'B-' ? 'selected' : '' }}>B-</option>
                        <option class="fze main-font" value="AB+"
                            {{ old('applicant-BG') == 'AB+' ? 'selected' : '' }}>AB+</option>
                        <option class="fze main-font" value="AB-"
                            {{ old('applicant-BG') == 'AB-' ? 'selected' : '' }}>AB-</option>
                        <option class="fze main-font" value="O+"
                            {{ old('applicant-BG') == 'O+' ? 'selected' : '' }}>O+</option>
                        <option class="fze main-font" value="O-"
                            {{ old('applicant-BG') == 'O-' ? 'selected' : '' }}>O-</option>
                    </select>
                    @error('applicant-BG')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-1">
                    <div class="form-floating">
                        <input type="text" class="form-control shadow-none main-font fze" id="applicant-experience" maxlength="255"
                            name="applicant-experience" placeholder="Experience" value="{{ old('applicant-experience') }}">
                        <label for="applicant-experience" class="main-font fze">Work Experience (if any)</label>
                    </div>
                    @error('applicant-experience')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 pe-1 mb-1">
                    <select aria-label="Course Department" id="applicant-CD" class="form-select py-3 shadow-none main-font fze" name="applicant-CD"
                        value="{{ old('applicant-CD') }}">
                        <option class="fze main-font" value="">Course Department</option>
                        @forelse($allDepartments as $department)
                            <option value="{{ $department->academic_department_name }}"
                                class="text-capitalize main-font fze">{{ $department->academic_department_name }}
                            </option>
                        @empty
                            <option value="" class="text-capitalize main-font fze">no department found</option>
                        @endforelse
                    </select>
                    @error('applicant-CD')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-md-6 ps-1 mb-1">
                    <select aria-label="Course" id="applicant-CHcourse" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-CHcourse" value="{{ old('applicant-CHcourse') }}">
                        <option class="fze main-font" value="">Choose Course</option>
                    </select>
                </div>
            </div>
            <div id="online-course-info-panel" style="display:none;" class="row w-100 mx-0 mb-2">
                <div class="col-12 px-0">
                    <div class="row">
                        <div class="col-12 mb-1"><small class="fze main-font fw-bold text-uppercase"
                                style="color:#7a0202;">Course Details</small></div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label fze main-font text-capitalize small">minimum eligibility</label>
                            <input type="text" class="form-control shadow-none fze main-font small"
                                id="oci-eligibility" readonly>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label fze main-font text-capitalize small">duration</label>
                            <input type="text" class="form-control shadow-none fze main-font small"
                                id="oci-duration" readonly>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label fze main-font text-capitalize small">admission fees</label>
                            <input type="text" class="form-control shadow-none fze main-font small"
                                id="oci-admission-fees" readonly>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label fze main-font text-capitalize small">registration fees</label>
                            <input type="text" class="form-control shadow-none fze main-font small"
                                id="oci-registration-fees" readonly>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label fze main-font text-capitalize small">semester/yearly fees</label>
                            <input type="text" class="form-control shadow-none fze main-font small"
                                id="oci-semyearly-fees" readonly>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label fze main-font text-capitalize small">total fees</label>
                            <input type="text" class="form-control shadow-none fze main-font small"
                                id="oci-total-fees" readonly style="color: green; font-weight: bold;">
                        </div>
                        <div class="col-12 mb-2">
                            {{-- Normal departments: first deposit now, rest after approval --}}
                            <div id="oci-deposit-block" class="alert alert-success mb-0 py-2" style="background-color:#e8f5e9; border:1px solid #a5d6a7;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fze main-font fw-bold" style="color:#2e7d32;"><i class="bi bi-cash-stack me-2"></i>First Time Deposit (Admission + Registration)</span>
                                    <span class="fze main-font fw-bold" style="color:#2e7d32; font-size:1.1rem;" id="oci-first-deposit">₹0.00</span>
                                </div>
                                <small class="fze main-font text-muted">Remaining semester fees to be paid after admin approval.</small>
                            </div>
                            {{-- Full-payment departments: pay the whole course fee now --}}
                            <div id="oci-fullpay-block" class="alert alert-warning mb-0 py-2" style="display:none; background-color:#fff8e1; border:1px solid #ffe082;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fze main-font fw-bold" style="color:#e65100;"><i class="bi bi-cash-coin me-2"></i>Full Payment (Pay Now)</span>
                                    <span class="fze main-font fw-bold" style="color:#e65100; font-size:1.1rem;" id="oci-fullpay-amount">₹0.00</span>
                                </div>
                                <small class="fze main-font text-muted">This department requires the full course fee to be paid now. Nothing will be collected after admin approval.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 pe-1 mb-1">
                    <select aria-label="Course Session" id="applicant-CSession" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-CSession" value="{{ old('applicant-CSession') }}">
                        <option class="fze main-font" value="">Course Session</option>
                        @forelse($allSessions as $session)
                            <option value="{{ $session->session_name }}" data-start="{{ $session->start_date }}" data-end="{{ $session->end_date }}" class="main-font fze text-capitalize">
                                {{ $session->session_name }}</option>
                        @empty
                            <option value="" class="main-font fze text-capitalize">No active sessions found
                            </option>
                        @endforelse
                    </select>
                    @error('applicant-CSession')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-md-6 ps-1 mb-1">
                    <select aria-label="Year" id="applicant-CYear" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-CYear">
                        <option class="fze main-font" value="">Choose Year</option>
                    </select>
                    @error('applicant-CYear')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 pe-1 mb-1">
                    <select aria-label="Admission Type" id="applicant-admission-type" class="form-select py-3 shadow-none main-font fze" name="applicant-admission-type">
                        <option class="fze main-font" value="">Admission Type (Fresh / Lateral / On Demand)</option>
                        @foreach(\App\Models\OnlineApplication::ADMISSION_TYPES as $at)
                            <option class="fze main-font" value="{{ $at }}" {{ old('applicant-admission-type', 'Fresh') == $at ? 'selected' : '' }}>{{ $at }}</option>
                        @endforeach
                    </select>
                    @error('applicant-admission-type')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-md-6 ps-1 mb-1">
                    <select aria-label="Semester / Year Applied For" id="applicant-semester" class="form-select py-3 shadow-none main-font fze" name="applicant-semester">
                        <option class="fze main-font" value="">Semester / Year Applied For</option>
                    </select>
                    @error('applicant-semester')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 pe-1 mb-1">
                    <select aria-label="Month" id="applicant-CHMonths" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-CHMonths" value="{{ old('applicant-CHMonths') }}">
                        <option class="fze main-font" value="">Choose Month</option>
                    </select>
                    @error('applicant-CHMonths')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div id="institute-field-container" class="col-md-6 ps-1 mb-1">
                    <select aria-label="Institute" id="applicant-institute" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-institute" value="{{ old('applicant-institute') }}">
                        <option class="fze main-font" value="">Choose Institute</option>
                        @forelse($allInstitute as $institute)
                            <option value="{{ $institute->institute_name }}" class="text-capitalize main-font fze">
                                {{ $institute->institute_name }}</option>
                        @empty
                            <option value="" class="text-capitalize main-font fze">no institute found</option>
                        @endforelse
                    </select>
                    @error('applicant-institute')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 pe-1 mb-1">
                    <select aria-label="Nationality" id="applicant-Nationality" class="form-select py-3 shadow-none main-font fze"
                        name="applicant-Nationality" value="{{ old('applicant-Nationality') }}">
                        <option class="fze main-font" value="">Nationality</option>
                        <option class="fze main-font" value="India"
                            {{ old('applicant-Nationality') == 'India' ? 'selected' : '' }}>India</option>
                        <option class="fze main-font" value="Bangladesh"
                            {{ old('applicant-Nationality') == 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                        <option class="fze main-font" value="Nepal"
                            {{ old('applicant-Nationality') == 'Nepal' ? 'selected' : '' }}>Nepal</option>
                        <option class="fze main-font" value="Others"
                            {{ old('applicant-Nationality') == 'Others' ? 'selected' : '' }}>Others</option>
                    </select>
                    @error('applicant-Nationality')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-md-6 ps-1 mb-1">
                    <div class="input-group">
                        <span class="input-group-text fze main-font" id="DOB_input">DOB</span>
                        <input type="date" class="form-control shadow-none main-font fze" id="applicant-DOB"
                            name="applicant-DOB" placeholder="DOB" aria-label="DOB" aria-describedby="DOB_input">
                    </div>
                    @error('applicant-DOB')
                        <p class="text-danger fst-italic fze">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6 mb-1 pe-1">
                            <div class="input-group">
                                <span class="input-group-text fze main-font" id="basic-addon99">Profile</span>
                                <input type="file" class="form-control shadow-none fze main-font"
                                    placeholder="Choose Your Profile" aria-label="Choose Your Profile"
                                    id="applicant-profile" name="applicant-profile" aria-describedby="basic-addon99">
                            </div>
                            <small class="text-muted fze main-font small">Allowed: JPG, PNG, GIF | Max: 100KB</small>
                            @error('applicant-profile')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-1 ps-1">
                            <div class="input-group">
                                <span class="input-group-text fze main-font" id="basic-addon">Aadhaar</span>
                                <input type="file" class="form-control shadow-none fze main-font"
                                    placeholder="Choose Your Aadhaar" aria-label="Choose Your Aadhaar"
                                    id="applicant-aadhaar" accept=".pdf" name="applicant-aadhaar"
                                    aria-describedby="basic-addon">
                            </div>
                            <small class="text-muted fze main-font small">Allowed: PDF | Max: 300KB</small>
                            @error('applicant-aadhaar')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-1 ps-1">
                            <div class="input-group">
                                <span class="input-group-text fze main-font" id="basic-addon-sig">Signature</span>
                                <input type="file" class="form-control shadow-none fze main-font"
                                    placeholder="Choose Your Signature" aria-label="Choose Your Signature"
                                    id="applicant-signature" name="applicant-signature"
                                    aria-describedby="basic-addon-sig">
                            </div>
                            <small class="text-muted fze main-font small">Allowed: JPG, PNG | Max: 50KB</small>
                            @error('applicant-signature')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-3 pe-1 mb-1">
                            <input type="text" class="form-control shadow-none fze main-font"
                                placeholder="Village" aria-label="Village" id="online-applicant-village"
                                name="online-applicant-village">
                            @error('online-applicant-village')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-3 pe-1 mb-1">
                            <input type="text" class="form-control shadow-none fze main-font" placeholder="Post"
                                aria-label="post" id="online-applicant-post" name="online-applicant-post">
                            @error('online-applicant-post')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-3 pe-1 mb-1">
                            <input type="text" class="form-control shadow-none fze main-font" placeholder="City"
                                aria-label="City" id="online-applicant-city" name="online-applicant-city">
                            @error('online-applicant-city')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" class="form-control shadow-none fze main-font"
                                placeholder="District" aria-label="District" id="online-applicant-district"
                                name="online-applicant-district">
                            @error('online-applicant-district')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-4 pe-1 mb-1">
                            <input type="text" class="form-control shadow-none fze main-font" placeholder="Pin"
                                aria-label="Pin" id="online-applicant-zip" name="online-applicant-zip">
                            @error('online-applicant-zip')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-4 pe-1 mb-1">
                            <select aria-label="State" class="form-select shadow-none fze main-font" id="online-applicant-state"
                                name="online-applicant-state">
                                <option value="" class="main-font fze text-capitalize">Choose State</option>
                                <option value="Andhra Pradesh" class="main-font fze">Andhra Pradesh</option>
                                <option value="Arunachal Pradesh" class="main-font fze">Arunachal Pradesh</option>
                                <option value="Assam" class="main-font fze">Assam</option>
                                <option value="Bihar" class="main-font fze">Bihar</option>
                                <option value="Chhattisgarh" class="main-font fze">Chhattisgarh</option>
                                <option value="Goa" class="main-font fze">Goa</option>
                                <option value="Gujarat" class="main-font fze">Gujarat</option>
                                <option value="Haryana" class="main-font fze">Haryana</option>
                                <option value="Himachal Pradesh" class="main-font fze">Himachal Pradesh</option>
                                <option value="Jharkhand" class="main-font fze">Jharkhand</option>
                                <option value="Karnataka" class="main-font fze">Karnataka</option>
                                <option value="Kerala" class="main-font fze">Kerala</option>
                                <option value="Madhya Pradesh" class="main-font fze">Madhya Pradesh</option>
                                <option value="Maharashtra" class="main-font fze">Maharashtra</option>
                                <option value="Manipur" class="main-font fze">Manipur</option>
                                <option value="Meghalaya" class="main-font fze">Meghalaya</option>
                                <option value="Mizoram" class="main-font fze">Mizoram</option>
                                <option value="Nagaland" class="main-font fze">Nagaland</option>
                                <option value="Odisha" class="main-font fze">Odisha</option>
                                <option value="Punjab" class="main-font fze">Punjab</option>
                                <option value="Rajasthan" class="main-font fze">Rajasthan</option>
                                <option value="Sikkim" class="main-font fze">Sikkim</option>
                                <option value="Tamil Nadu" class="main-font fze">Tamil Nadu</option>
                                <option value="Telangana" class="main-font fze">Telangana</option>
                                <option value="Tripura" class="main-font fze">Tripura</option>
                                <option value="Uttar Pradesh" class="main-font fze">Uttar Pradesh</option>
                                <option value="Uttarakhand" class="main-font fze">Uttarakhand</option>
                                <option value="West Bengal" class="main-font fze">West Bengal</option>
                            </select>
                            @error('online-applicant-state')
                                <p class="text-danger fst-italic fze">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col">
                            <button class="btn btn-outline-success fze shadow-none w-100 next-btn"
                                type="submit">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @section('page-js')
        <script>
            // ── Input restrictions ──
            $(document).on('input', '#applicant-mobile-number', function() { this.value = this.value.replace(/\D/g, '').slice(0, 10); });
            $(document).on('input', '#aadhaar-no', function() { this.value = this.value.replace(/\D/g, '').slice(0, 12); });
            $(document).on('input', '#applicant-whatsapp', function() { this.value = this.value.replace(/\D/g, '').slice(0, 10); });

            // ── Name validation: only letters, spaces, dots, hyphens, apostrophes ──
            var nameRegex = /^[A-Za-z.'\s-]+$/;

            $('#online-application-form').on('submit', function(e) {
                var name = $('#applicant-name').val().trim();
                var fatherName = $('#applicant-father-name').val().trim();
                var motherName = $('#applicant-mother-name').val().trim();
                var mobile = $('#applicant-mobile-number').val().trim();
                var aadhaar = $('#aadhaar-no').val().trim();

                // Name fields
                var nameFields = [
                    { val: name, label: 'Applicant Name' },
                    { val: fatherName, label: "Father's Name" },
                    { val: motherName, label: "Mother's Name" }
                ];
                for (var i = 0; i < nameFields.length; i++) {
                    if (!nameFields[i].val) {
                        e.preventDefault();
                        alert(nameFields[i].label + ' is required.');
                        return;
                    }
                    if (!nameRegex.test(nameFields[i].val)) {
                        e.preventDefault();
                        alert(nameFields[i].label + ' should contain only letters, spaces, dots, hyphens and apostrophes.');
                        return;
                    }
                }

                // Mobile validation
                if (!mobile) {
                    e.preventDefault();
                    alert('Mobile number is required.');
                    return;
                }
                if (!/^\d{10}$/.test(mobile)) {
                    e.preventDefault();
                    alert('Mobile number must be exactly 10 digits.');
                    return;
                }

                // Aadhaar validation
                if (!aadhaar) {
                    e.preventDefault();
                    alert('Aadhaar number is required.');
                    return;
                }
                if (!/^\d{12}$/.test(aadhaar)) {
                    e.preventDefault();
                    alert('Aadhaar number must be exactly 12 digits.');
                    return;
                }
            });

            function populateBatchMonths(courseSelector, sessionSelector, monthSelector) {
                function populateYearFromSession() {
                    const sessionVal = $(sessionSelector).val();
                    if (!sessionVal) {
                        $("#applicant-CYear").html('<option value="">Choose Year</option>');
                        return;
                    }
                    const parts = sessionVal.split('-');
                    if (parts.length === 2 && parts[0] && parts[1]) {
                        function expandSessionYear(p, base) {
                            p = String(p || '').trim();
                            if (/^\d{2}$/.test(p)) {
                                var century = (/^\d{4}$/.test(String(base || ''))) ? String(base).slice(0, 2) : '20';
                                return century + p;
                            }
                            return p;
                        }
                        const year1 = expandSessionYear(parts[0], parts[0]);
                        const year2 = expandSessionYear(parts[1], year1);
                        let opts = '<option value="">Choose Year</option>';
                        opts += '<option value="' + year1 + '">' + year1 + '</option>';
                        opts += '<option value="' + year2 + '">' + year2 + '</option>';
                        $("#applicant-CYear").html(opts);
                    }
                }

                populateYearFromSession();

                function loadMonths() {
                    const course = $(courseSelector).val();
                    const session = $(sessionSelector).val();
                    const year = $("#applicant-CYear").val();

                    if (!course || !session) {
                        $(monthSelector).html('<option value="">Select Course and Session First</option>');
                        return;
                    }

                    $.ajax({
                        url: '/batch-months',
                        type: 'GET',
                        data: {
                            course: course,
                            session: session,
                            year: year
                        },
                        success: function(response) {
                            if (response.success) {
                                let options = '<option value="">Choose Month</option>';
                                response.batches.forEach(function(month) {
                                    options += '<option value="' + month +
                                        '" class="main-font fze text-capitalize">' + month +
                                        '</option>';
                                });
                                $(monthSelector).html(options);
                            }
                        },
                        error: function() {
                            let allMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July',
                                'August', 'September', 'October', 'November', 'December'
                            ];
                            let options = '<option value="">Choose Month</option>';
                            allMonths.forEach(function(month) {
                                options += '<option value="' + month +
                                    '" class="main-font fze text-capitalize">' + month +
                                    '</option>';
                            });
                            $(monthSelector).html(options);
                        }
                    });
                }

                $(courseSelector).on('change', loadMonths);
                $(sessionSelector).on('change', function() { populateYearFromSession(); loadMonths(); });
                $("#applicant-CYear").on('change', loadMonths);
            }

            // ── Department Full Payment → show "pay full course fee now" block ──
            // Declared before the ready block so the course-change handler can use it.
            var departmentFullPaymentMap = {
                @foreach($allDepartments as $dept)
                    "{!! $dept->academic_department_name !!}": {{ $dept->full_payment ? 'true' : 'false' }},
                @endforeach
            };

            $(document).ready(function() {
                $(this).on('change', '#applicant-CD', function() {
                    var val = $(this).val();
                    // Carry the selected department's full-payment flag onto every
                    // course option so the course change handler can read it.
                    var deptFullPay = departmentFullPaymentMap[val] ? 1 : 0;
                    $.ajax({
                        url: "{{ route('course-fetch') }}",
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            department: val
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                $('#applicant-CHcourse').html(
                                    '<option value="">Choose Course</option>');
                                $.each(response.course, function(index, value) {
                                    var fees = value.academic_total_fees || 0;
                                    $('#applicant-CHcourse').append('<option value="' +
                                        value.academic_course_name + '" data-fees="' +
                                        fees + '" data-eligibility="' + (value
                                            .choose_eligibility || '') +
                                        '" data-duration="' + (value.choose_duration ||
                                            '') + '" data-admission-fees="' + (value
                                            .academic_admission_fees || '') +
                                        '" data-registration-fees="' + (value
                                            .academic_registration_fees || '') +
                                        '" data-semyearly-fees="' + (value
                                            .academic_semoryearly_fees || '') +
                                        '" data-full-payment="' + deptFullPay + '"' +
                                        ' data-sem-or-year="' + (value.choose_sem_or_year || '') + '" data-sem-count="' + (value.choose_sem_or_year_count || '') + '"' +
                                        ' class="text-capitalize main-font fze">' +
                                        value.academic_course_name + '</option>');
                                });
                            } else {
                                $('#applicant-CHcourse').append(
                                    '<option value="" class="text-capitalize main-font fze">Choose Department first!</option>'
                                    );
                            }
                        }
                    });
                });

                $(this).on('change', '#applicant-CHcourse', function() {
                    var selected = $(this).find('option:selected');
                    var courseValue = $(this).val();
                    var fees = selected.data('fees');
                    var eligibility = selected.data('eligibility');
                    var duration = selected.data('duration');
                    var admissionFees = selected.data('admission-fees');
                    var registrationFees = selected.data('registration-fees');
                    var semyearlyFees = selected.data('semyearly-fees');

                    if (courseValue) {
                        $('#online-course-info-panel').show();
                        $('#oci-eligibility').val(eligibility || 'N/A');
                        $('#oci-duration').val(duration || 'N/A');
                        $('#oci-admission-fees').val(admissionFees ? '\u20B9' + parseFloat(admissionFees)
                            .toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) : 'N/A');
                        $('#oci-registration-fees').val(registrationFees ? '\u20B9' + parseFloat(
                            registrationFees).toLocaleString('en-IN', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }) : 'N/A');
                        $('#oci-semyearly-fees').val(semyearlyFees ? '\u20B9' + parseFloat(semyearlyFees)
                            .toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) : 'N/A');
                        $('#oci-total-fees').val(fees ? '\u20B9' + parseFloat(fees).toLocaleString('en-IN', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }) : 'N/A');
                        // Calculate first time deposit = admission + registration
                        var firstDeposit = (parseFloat(admissionFees) || 0) + (parseFloat(registrationFees) || 0);
                        $('#oci-first-deposit').text('\u20B9' + firstDeposit.toLocaleString('en-IN', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }));
                        // Full-payment departments: show the total as "pay now" instead
                        var totalFeesNum = parseFloat(fees) || 0;
                        $('#oci-fullpay-amount').text('\u20B9' + totalFeesNum.toLocaleString('en-IN', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }));
                        // Full-payment departments: pay the whole course fee now.
                        // Flag rides on the selected option (set from the dept map).
                        var isFullPay = selected.data('full-payment') == 1;
                        if (isFullPay) {
                            $('#oci-deposit-block').hide();
                            $('#oci-fullpay-block').show();
                        } else {
                            $('#oci-fullpay-block').hide();
                            $('#oci-deposit-block').show();
                        }
                        $('#course-fees-display').hide();
                    } else {
                        $('#online-course-info-panel').hide();
                        $('#course-fees-display').hide();
                    }
                });

                populateBatchMonths('#applicant-CHcourse', '#applicant-CSession', '#applicant-CHMonths');

                // Semester / Year applied for: from the chosen course ("Semester" × 4 →
                // 1st … 4th Semester). Fresh admission starts at the first one.
                var oldSemester = @json(old('applicant-semester'));
                function ordinal(n) { var s = ['th', 'st', 'nd', 'rd'], v = n % 100; return n + (s[(v - 20) % 10] || s[v] || s[0]); }
                function populateSemesters() {
                    var $opt = $('#applicant-CHcourse option:selected');
                    var unit = String($opt.data('sem-or-year') || '').toLowerCase().indexOf('year') !== -1 ? 'Year' : 'Semester';
                    var count = parseInt($opt.data('sem-count'), 10);
                    if (!count || count < 1 || count > 12) count = unit === 'Year' ? 5 : 8;
                    var html = '<option value="">Semester / Year Applied For</option>';
                    for (var i = 1; i <= count; i++) {
                        var label = ordinal(i) + ' ' + unit;
                        html += '<option value="' + label + '">' + label + '</option>';
                    }
                    $('#applicant-semester').html(html);
                    var type = $('#applicant-admission-type').val();
                    if (oldSemester) { $('#applicant-semester').val(oldSemester); oldSemester = null; }
                    else if (type === 'Fresh' || !type) { $('#applicant-semester').val(ordinal(1) + ' ' + unit); }
                }
                $(this).on('change', '#applicant-CHcourse', populateSemesters);
                $(this).on('change', '#applicant-admission-type', function () {
                    if ($(this).val() === 'Fresh') { $('#applicant-semester option').eq(1).prop('selected', true); }
                });
                populateSemesters();

                // ── Deep-link prefill (department-courses page → Apply Now) ──
                // ?department=…&course=… select the department (which AJAX-loads
                // its courses), then select the course and fire its change handler
                // so the fee/eligibility panel renders immediately.
                var urlParams = new URLSearchParams(window.location.search);
                var prefillDept = urlParams.get('department');
                var prefillCourse = urlParams.get('course');
                if (prefillDept) {
                    $('#applicant-CD').val(prefillDept).trigger('change');
                    if (prefillCourse) {
                        // Wait for the department's AJAX course list to populate first.
                        var prefillAttempts = 0;
                        var prefillTimer = setInterval(function() {
                            prefillAttempts++;
                            var $opt = $('#applicant-CHcourse option').filter(function() {
                                return $(this).val() === prefillCourse;
                            });
                            if ($opt.length) {
                                clearInterval(prefillTimer);
                                $('#applicant-CHcourse').val(prefillCourse).trigger('change');
                            } else if (prefillAttempts > 50) {
                                clearInterval(prefillTimer); // give up after ~5s
                            }
                        }, 100);
                    }
                }

            // ── Department Visibility → Show/Hide Institute ──
            var departmentVisibility = {
                @foreach($allDepartments as $dept)
                    "{!! $dept->academic_department_name !!}": {{ $dept->is_visible ? 'true' : 'false' }},
                @endforeach
            };

            function toggleInstituteField() {
                var selectedDept = $('#applicant-CD').val();
                var isVisible = selectedDept ? departmentVisibility[selectedDept] : true;
                if (selectedDept && !isVisible) {
                    $('#institute-field-container').hide();
                    $('#applicant-institute').val('');
                    $('#applicant-institute').prop('required', false);
                } else {
                    $('#institute-field-container').show();
                    $('#applicant-institute').prop('required', true);
                }
            }

            $(this).on('change', '#applicant-CD', toggleInstituteField);
            // Apply visibility state on initial load too (e.g. after a validation error)
            toggleInstituteField();
            });
        </script>
    @endsection
</x-online-admission>
