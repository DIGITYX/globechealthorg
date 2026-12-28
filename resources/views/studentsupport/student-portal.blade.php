<x-online-admission pgheading="Online Admission - Application Form" :paymentSubmitted="$paymentSubmitted">
    @if(session('error'))
    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <form id="online-application-form" action="{{ route('online-application-data') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @php
            $err = fn ($k) => $errors->first($k);
            $states = ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal'];
        @endphp
        <div class="personal-details paper-form">
            <p class="paper-note fze main-font">Fill in the form exactly as on your Birth Certificate / Class 10 mark sheet. Names are printed in CAPITAL letters on your admission form.</p>

            {{-- ── 1. Course applied for (top of the printed form) ── --}}
            <h2 class="paper-bar">Course Applied For</h2>
            <div class="row g-2">
                <div class="col-md-6">
                    <label for="applicant-CD" class="form-label">Course Department <span class="req">*</span></label>
                    <select id="applicant-CD" class="form-select shadow-none" name="applicant-CD">
                        <option value="">Choose department</option>
                        @forelse($allDepartments as $department)
                            <option value="{{ $department->academic_department_name }}" {{ old('applicant-CD') == $department->academic_department_name ? 'selected' : '' }}>{{ $department->academic_department_name }}</option>
                        @empty
                            <option value="">No department found</option>
                        @endforelse
                    </select>
                    @if($err('applicant-CD'))<p class="field-error">{{ $err('applicant-CD') }}</p>@endif
                </div>
                <div class="col-md-6">
                    <label for="applicant-CHcourse" class="form-label">Course Applied for (Full Form) <span class="req">*</span></label>
                    <select id="applicant-CHcourse" class="form-select shadow-none" name="applicant-CHcourse">
                        <option value="">Choose department first</option>
                    </select>
                    @if($err('applicant-CHcourse'))<p class="field-error">{{ $err('applicant-CHcourse') }}</p>@endif
                </div>
            </div>
            <div id="online-course-info-panel" style="display:none;" class="course-info mt-2">
                <div class="row g-2">
                    <div class="col-6 col-md-4"><label class="form-label small" for="oci-eligibility">Minimum eligibility</label><input type="text" class="form-control form-control-sm shadow-none" id="oci-eligibility" readonly></div>
                    <div class="col-6 col-md-4"><label class="form-label small" for="oci-duration">Duration</label><input type="text" class="form-control form-control-sm shadow-none" id="oci-duration" readonly></div>
                    <div class="col-6 col-md-4"><label class="form-label small" for="oci-total-fees">Total fees</label><input type="text" class="form-control form-control-sm shadow-none fw-bold text-success" id="oci-total-fees" readonly></div>
                    <div class="col-6 col-md-4"><label class="form-label small" for="oci-admission-fees">Admission fees</label><input type="text" class="form-control form-control-sm shadow-none" id="oci-admission-fees" readonly></div>
                    <div class="col-6 col-md-4"><label class="form-label small" for="oci-registration-fees">Registration fees</label><input type="text" class="form-control form-control-sm shadow-none" id="oci-registration-fees" readonly></div>
                    <div class="col-6 col-md-4"><label class="form-label small" for="oci-semyearly-fees">Semester / yearly fees</label><input type="text" class="form-control form-control-sm shadow-none" id="oci-semyearly-fees" readonly></div>
                    <div class="col-12">
                        {{-- Normal departments: first deposit now, rest after approval --}}
                        <div id="oci-deposit-block" class="alert alert-success mb-0 py-2" style="background-color:#e8f5e9; border:1px solid #a5d6a7;">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="fw-bold" style="color:#2e7d32;"><i class="bi bi-cash-stack me-2"></i>First Time Deposit (Admission + Registration)</span>
                                <span class="fw-bold" style="color:#2e7d32; font-size:1.1rem;" id="oci-first-deposit">₹0.00</span>
                            </div>
                            <small class="text-muted">Remaining semester fees to be paid after approval.</small>
                        </div>
                        {{-- Full-payment departments: pay the whole course fee now --}}
                        <div id="oci-fullpay-block" class="alert alert-warning mb-0 py-2" style="display:none; background-color:#fff8e1; border:1px solid #ffe082;">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="fw-bold" style="color:#e65100;"><i class="bi bi-cash-coin me-2"></i>Full Payment (Pay Now)</span>
                                <span class="fw-bold" style="color:#e65100; font-size:1.1rem;" id="oci-fullpay-amount">₹0.00</span>
                            </div>
                            <small class="text-muted">This department requires the full course fee to be paid now. Nothing will be collected after approval.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-2 mt-0">
                <div class="col-md-4">
                    <label for="applicant-semester" class="form-label">Semester / Year Applied for <span class="req">*</span></label>
                    <select id="applicant-semester" class="form-select shadow-none" name="applicant-semester">
                        <option value="">Choose</option>
                    </select>
                    @if($err('applicant-semester'))<p class="field-error">{{ $err('applicant-semester') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="applicant-admission-type" class="form-label">Lateral / Fresh / On Demand <span class="req">*</span></label>
                    <select id="applicant-admission-type" class="form-select shadow-none" name="applicant-admission-type">
                        <option value="">Choose</option>
                        @foreach(\App\Models\OnlineApplication::ADMISSION_TYPES as $at)
                            <option value="{{ $at }}" {{ old('applicant-admission-type', 'Fresh') == $at ? 'selected' : '' }}>{{ $at }}</option>
                        @endforeach
                    </select>
                    @if($err('applicant-admission-type'))<p class="field-error">{{ $err('applicant-admission-type') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="applicant-CSession" class="form-label">Admission Session <span class="req">*</span></label>
                    <select id="applicant-CSession" class="form-select shadow-none" name="applicant-CSession">
                        <option value="">Choose session</option>
                        @forelse($allSessions as $session)
                            <option value="{{ $session->session_name }}" data-start="{{ $session->start_date }}" data-end="{{ $session->end_date }}" {{ old('applicant-CSession') == $session->session_name ? 'selected' : '' }}>{{ $session->session_name }}</option>
                        @empty
                            <option value="">No active sessions found</option>
                        @endforelse
                    </select>
                    @if($err('applicant-CSession'))<p class="field-error">{{ $err('applicant-CSession') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-CYear" class="form-label">Batch Year <span class="req">*</span></label>
                    <select id="applicant-CYear" class="form-select shadow-none" name="applicant-CYear">
                        <option value="">Choose year</option>
                    </select>
                    @if($err('applicant-CYear'))<p class="field-error">{{ $err('applicant-CYear') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-CHMonths" class="form-label">Batch Month <span class="req">*</span></label>
                    <select id="applicant-CHMonths" class="form-select shadow-none" name="applicant-CHMonths">
                        <option value="">Choose month</option>
                    </select>
                    @if($err('applicant-CHMonths'))<p class="field-error">{{ $err('applicant-CHMonths') }}</p>@endif
                </div>
                <div id="institute-field-container" class="col-md-4">
                    <label for="applicant-institute" class="form-label">Study Centre / Branch <span class="req">*</span></label>
                    <select id="applicant-institute" class="form-select shadow-none" name="applicant-institute">
                        <option value="">Choose study centre</option>
                        @forelse($allInstitute as $institute)
                            <option value="{{ $institute->institute_name }}" {{ old('applicant-institute') == $institute->institute_name ? 'selected' : '' }}>{{ $institute->institute_name }}</option>
                        @empty
                            <option value="">No institute found</option>
                        @endforelse
                    </select>
                    @if($err('applicant-institute'))<p class="field-error">{{ $err('applicant-institute') }}</p>@endif
                </div>
            </div>

            {{-- ── 2. Applicant ── --}}
            <h2 class="paper-bar">Applicant Details</h2>
            <div class="row g-2">
                <div class="col-12">
                    <label for="applicant-name" class="form-label">Name of the Applicant (as in Birth Certificate / Class 10 Mark Sheet) <span class="req">*</span></label>
                    <input type="text" class="form-control shadow-none caps" id="applicant-name" name="applicant-name" value="{{ old('applicant-name') }}" autocomplete="name">
                    @if($err('applicant-name'))<p class="field-error">{{ $err('applicant-name') }}</p>@endif
                </div>
                <div class="col-md-6">
                    <label for="applicant-father-name" class="form-label">Father's Name <span class="req">*</span></label>
                    <input type="text" class="form-control shadow-none caps" id="applicant-father-name" name="applicant-father-name" value="{{ old('applicant-father-name') }}">
                    @if($err('applicant-father-name'))<p class="field-error">{{ $err('applicant-father-name') }}</p>@endif
                </div>
                <div class="col-md-6">
                    <label for="applicant-mother-name" class="form-label">Mother's Name <span class="req">*</span></label>
                    <input type="text" class="form-control shadow-none caps" id="applicant-mother-name" name="applicant-mother-name" value="{{ old('applicant-mother-name') }}">
                    @if($err('applicant-mother-name'))<p class="field-error">{{ $err('applicant-mother-name') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-DOB" class="form-label">Date of Birth <span class="req">*</span></label>
                    <input type="date" class="form-control shadow-none" id="applicant-DOB" name="applicant-DOB" value="{{ old('applicant-DOB') }}" max="{{ now()->subYears(10)->toDateString() }}">
                    @if($err('applicant-DOB'))<p class="field-error">{{ $err('applicant-DOB') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <span class="form-label d-block">Sex <span class="req">*</span></span>
                    <div class="pt-1" role="radiogroup" aria-label="Sex">
                        @foreach(['Male', 'Female', 'Others'] as $g)
                        <div class="form-check form-check-inline me-2">
                            <input class="form-check-input shadow-none" type="radio" name="inlineRadioOptions" id="applicant-gender-{{ strtolower($g) }}" value="{{ $g }}" {{ old('inlineRadioOptions') == $g ? 'checked' : '' }}>
                            <label class="form-check-label" for="applicant-gender-{{ strtolower($g) }}">{{ $g }}</label>
                        </div>
                        @endforeach
                    </div>
                    @if($err('inlineRadioOptions'))<p class="field-error">{{ $err('inlineRadioOptions') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-marital" class="form-label">Marital Status <span class="req">*</span></label>
                    <select id="applicant-marital" class="form-select shadow-none" name="applicant-marital">
                        <option value="">Choose</option>
                        @foreach(\App\Models\OnlineApplication::MARITAL_STATUSES as $ms)
                            <option value="{{ $ms }}" {{ old('applicant-marital') == $ms ? 'selected' : '' }}>{{ $ms }}</option>
                        @endforeach
                    </select>
                    @if($err('applicant-marital'))<p class="field-error">{{ $err('applicant-marital') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-caste" class="form-label">Community <span class="req">*</span></label>
                    <select id="applicant-caste" class="form-select shadow-none" name="applicant-caste">
                        <option value="">SC / ST / OBC / GEN</option>
                        @foreach(['Unreserved' => 'General (GEN)', 'SC' => 'SC', 'ST' => 'ST', 'OBC' => 'OBC', 'EWS' => 'General – EWS'] as $v => $l)
                            <option value="{{ $v }}" {{ old('applicant-caste') == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @if($err('applicant-caste'))<p class="field-error">{{ $err('applicant-caste') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-religion" class="form-label">Religion <span class="req">*</span></label>
                    <select id="applicant-religion" class="form-select shadow-none" name="applicant-religion">
                        <option value="">Choose</option>
                        @foreach(['Hindu', 'Muslim', 'Christan' => 'Christian', 'Sikh', 'Jain', 'Buddhist', 'Parsi', 'Jews', 'Others'] as $k => $l)
                            @php $v = is_int($k) ? $l : $k; @endphp
                            <option value="{{ $v }}" {{ old('applicant-religion') == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @if($err('applicant-religion'))<p class="field-error">{{ $err('applicant-religion') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-Nationality" class="form-label">Nationality <span class="req">*</span></label>
                    <select id="applicant-Nationality" class="form-select shadow-none" name="applicant-Nationality">
                        <option value="">Choose</option>
                        @foreach(['India' => 'Indian', 'Bangladesh' => 'Bangladeshi', 'Nepal' => 'Nepali', 'Others' => 'Others'] as $v => $l)
                            <option value="{{ $v }}" {{ old('applicant-Nationality', 'India') == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @if($err('applicant-Nationality'))<p class="field-error">{{ $err('applicant-Nationality') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-physicall" class="form-label">Physically Challenged <span class="req">*</span></label>
                    <select id="applicant-physicall" class="form-select shadow-none" name="applicant-physicall">
                        <option value="">Choose</option>
                        <option value="NO" {{ old('applicant-physicall') == 'NO' ? 'selected' : '' }}>No</option>
                        <option value="YES" {{ old('applicant-physicall') == 'YES' ? 'selected' : '' }}>Yes</option>
                    </select>
                    @if($err('applicant-physicall'))<p class="field-error">{{ $err('applicant-physicall') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-BG" class="form-label">Blood Group <span class="req">*</span></label>
                    <select id="applicant-BG" class="form-select shadow-none" name="applicant-BG">
                        <option value="">Choose</option>
                        @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                            <option value="{{ $bg }}" {{ old('applicant-BG') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                        @endforeach
                    </select>
                    @if($err('applicant-BG'))<p class="field-error">{{ $err('applicant-BG') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="aadhaar-no" class="form-label">Aadhaar No. <span class="req">*</span></label>
                    <input type="text" inputmode="numeric" maxlength="12" class="form-control shadow-none" id="aadhaar-no" name="applicant-Aadhaar" value="{{ old('applicant-Aadhaar') }}">
                    @if($err('applicant-Aadhaar'))<p class="field-error">{{ $err('applicant-Aadhaar') }}</p>@endif
                </div>
                <div class="col-12">
                    <label for="applicant-experience" class="form-label">Experience (if any)</label>
                    <input type="text" maxlength="255" class="form-control shadow-none" id="applicant-experience" name="applicant-experience" value="{{ old('applicant-experience') }}" placeholder="e.g. 2 years as Lab Assistant">
                    @if($err('applicant-experience'))<p class="field-error">{{ $err('applicant-experience') }}</p>@endif
                </div>
            </div>

            {{-- ── 3. Address ── --}}
            <h2 class="paper-bar">Complete Address for Correspondence</h2>
            <div class="row g-2">
                <div class="col-md-4">
                    <label for="online-applicant-village" class="form-label">Village / Locality <span class="req">*</span></label>
                    <input type="text" class="form-control shadow-none" id="online-applicant-village" name="online-applicant-village" value="{{ old('online-applicant-village') }}">
                    @if($err('online-applicant-village'))<p class="field-error">{{ $err('online-applicant-village') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="online-applicant-post" class="form-label">Post Office <span class="req">*</span></label>
                    <input type="text" class="form-control shadow-none" id="online-applicant-post" name="online-applicant-post" value="{{ old('online-applicant-post') }}">
                    @if($err('online-applicant-post'))<p class="field-error">{{ $err('online-applicant-post') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="online-applicant-district" class="form-label">District <span class="req">*</span></label>
                    <input type="text" class="form-control shadow-none" id="online-applicant-district" name="online-applicant-district" value="{{ old('online-applicant-district') }}">
                    @if($err('online-applicant-district'))<p class="field-error">{{ $err('online-applicant-district') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="online-applicant-city" class="form-label">Postal City <span class="req">*</span></label>
                    <input type="text" class="form-control shadow-none" id="online-applicant-city" name="online-applicant-city" value="{{ old('online-applicant-city') }}">
                    @if($err('online-applicant-city'))<p class="field-error">{{ $err('online-applicant-city') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="online-applicant-state" class="form-label">State <span class="req">*</span></label>
                    <select class="form-select shadow-none" id="online-applicant-state" name="online-applicant-state">
                        <option value="">Choose state</option>
                        @foreach($states as $st)
                            <option value="{{ $st }}" {{ old('online-applicant-state') == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    @if($err('online-applicant-state'))<p class="field-error">{{ $err('online-applicant-state') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="online-applicant-zip" class="form-label">Pin Code <span class="req">*</span></label>
                    <input type="text" inputmode="numeric" maxlength="6" class="form-control shadow-none" id="online-applicant-zip" name="online-applicant-zip" value="{{ old('online-applicant-zip') }}">
                    @if($err('online-applicant-zip'))<p class="field-error">{{ $err('online-applicant-zip') }}</p>@endif
                </div>
            </div>

            {{-- ── 4. Contact ── --}}
            <h2 class="paper-bar">Contact</h2>
            <div class="row g-2">
                <div class="col-6 col-md-4">
                    <label for="applicant-mobile-number" class="form-label">Mobile <span class="req">*</span></label>
                    <input type="tel" inputmode="numeric" maxlength="10" class="form-control shadow-none" id="applicant-mobile-number" name="applicant-mobile-number" value="{{ old('applicant-mobile-number') }}" autocomplete="tel-national">
                    @if($err('applicant-mobile-number'))<p class="field-error">{{ $err('applicant-mobile-number') }}</p>@endif
                </div>
                <div class="col-6 col-md-4">
                    <label for="applicant-whatsapp" class="form-label">WhatsApp</label>
                    <input type="tel" inputmode="numeric" maxlength="10" class="form-control shadow-none" id="applicant-whatsapp" name="applicant-whatsapp" value="{{ old('applicant-whatsapp') }}" placeholder="If different">
                    @if($err('applicant-whatsapp'))<p class="field-error">{{ $err('applicant-whatsapp') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="applicant-email-id" class="form-label">E-Mail <span class="req">*</span></label>
                    <input type="email" class="form-control shadow-none" id="applicant-email-id" name="applicant-email-id" value="{{ old('applicant-email-id') }}" autocomplete="email">
                    @if($err('applicant-email-id'))<p class="field-error">{{ $err('applicant-email-id') }}</p>@endif
                </div>
            </div>

            {{-- ── 5. Photo, signature, Aadhaar ── --}}
            <h2 class="paper-bar">Photograph, Signature &amp; Aadhaar</h2>
            <div class="row g-2">
                <div class="col-md-4">
                    <label for="applicant-profile" class="form-label">Passport Size Photograph <span class="req">*</span></label>
                    <input type="file" class="form-control shadow-none" id="applicant-profile" name="applicant-profile" accept=".jpg,.jpeg,.png" aria-describedby="profile-hint">
                    <small id="profile-hint" class="text-muted small">JPG / PNG, max 300 KB</small>
                    @if($err('applicant-profile'))<p class="field-error">{{ $err('applicant-profile') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="applicant-signature" class="form-label">Signature of the Applicant <span class="req">*</span></label>
                    <input type="file" class="form-control shadow-none" id="applicant-signature" name="applicant-signature" accept=".jpg,.jpeg,.png" aria-describedby="sign-hint">
                    <small id="sign-hint" class="text-muted small">JPG / PNG, max 300 KB</small>
                    @if($err('applicant-signature'))<p class="field-error">{{ $err('applicant-signature') }}</p>@endif
                </div>
                <div class="col-md-4">
                    <label for="applicant-aadhaar" class="form-label">Aadhaar Card Copy <span class="req">*</span></label>
                    <input type="file" class="form-control shadow-none" id="applicant-aadhaar" name="applicant-aadhaar" accept=".pdf" aria-describedby="aadhaar-hint">
                    <small id="aadhaar-hint" class="text-muted small">PDF, max 300 KB</small>
                    @if($err('applicant-aadhaar'))<p class="field-error">{{ $err('applicant-aadhaar') }}</p>@endif
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <label for="referral-code" class="form-label">Referral code <span class="text-muted small">(optional)</span></label>
                    <input type="text" class="form-control shadow-none" id="referral-code" name="referral_code" maxlength="100" value="{{ old('referral_code', session('referral_code')) }}" aria-describedby="ref-hint" autocomplete="off">
                    <small id="ref-hint" class="text-muted small">Referred by a student of ours? Enter their enrollment number.</small>
                    @if($err('referral_code'))<p class="field-error">{{ $err('referral_code') }}</p>@endif
                </div>
            </div>

            <button class="btn web-btn-2 shadow-none w-100 next-btn mt-4 py-2 fw-bold" type="submit">Save &amp; Continue to Academic Qualification <i class="bi bi-arrow-right ms-1"></i></button>
        </div>
    </form>
    @section('page-js')
        <script>
            // ── Input restrictions ──
            $(document).on('input', '#applicant-mobile-number', function() { this.value = this.value.replace(/\D/g, '').slice(0, 10); });
            $(document).on('input', '#aadhaar-no', function() { this.value = this.value.replace(/\D/g, '').slice(0, 12); });
            $(document).on('input', '#online-applicant-zip', function() { this.value = this.value.replace(/\D/g, '').slice(0, 6); });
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
                var prefillDept = urlParams.get('department') || $('#applicant-CD').val();
                var prefillCourse = urlParams.get('course') || @json(old('applicant-CHcourse'));
                var prefillMonth = @json(old('applicant-CHMonths'));
                var prefillYear = @json(old('applicant-CYear'));
                if (prefillYear) { $('#applicant-CSession').trigger('change'); $('#applicant-CYear').val(prefillYear); }
                if (prefillMonth) {
                    var monthTries = 0, monthTimer = setInterval(function () {
                        if ($('#applicant-CHMonths option[value="' + prefillMonth + '"]').length) { $('#applicant-CHMonths').val(prefillMonth); clearInterval(monthTimer); }
                        else if (++monthTries > 60) clearInterval(monthTimer);
                    }, 150);
                }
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

            // ── Department → Show/Hide Study Centre ──
            // Departments awarded online (Fellowship) have no study centre.
            var departmentNeedsCentre = {
                @foreach($allDepartments as $dept)
                    "{!! $dept->academic_department_name !!}": {{ $dept->requires_centre ? 'true' : 'false' }},
                @endforeach
            };

            function toggleInstituteField() {
                var selectedDept = $('#applicant-CD').val();
                var needsCentre = selectedDept ? departmentNeedsCentre[selectedDept] : true;
                if (selectedDept && !needsCentre) {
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
