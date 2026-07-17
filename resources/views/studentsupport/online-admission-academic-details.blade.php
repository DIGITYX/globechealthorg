<x-online-admission pgheading="Online Admission - Academic Details">
    @if(session('success'))
    <div class="alert alert-success fze alert-dismissible fade show" role="alert">
        <strong>{{ session('success') }} & Application number is: {{ session('new-applicationno') }}, Keep it for future reference.</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <form id="upload-academic-details-form" action="{{ route('upload-academic-details') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="application_no" id="application_no" value="{{ session('applicationo') }}">
        <div class="mb-3">
            <label class="form-label text-capitalize main-font fze">Last Qualification</label>
            <select class="text-capitalize form-select shadow-none fze main-font" id="last-qualification" name="last-qualification">
                <option class="text-capitalize main-font fze" value="">Choose Your Last Qualification</option>
                <option value="10th Pass Or Equivalent" class="text-capitalize main-font fze" {{ old('last-qualification') === '10th Pass Or Equivalent' ? 'selected' : '' }}>10th Pass Or Equivalent</option>
                <option value="12th Any Stream" class="text-capitalize main-font fze" {{ old('last-qualification') === '12th Any Stream' ? 'selected' : '' }}>12th Any Stream</option>
                <option value="12th (Science)" class="text-capitalize main-font fze" {{ old('last-qualification') === '12th (Science)' ? 'selected' : '' }}>12th (Science)</option>
                <option value="MBBS / MD / DM / MS / MCh / DNB / BAMS / BUMS / BHMS / BNYS" class="text-capitalize main-font fze" {{ old('last-qualification') === 'MBBS / MD / DM / MS / MCh / DNB / BAMS / BUMS / BHMS / BNYS' ? 'selected' : '' }}>MBBS / MD / DM / MS / MCh / DNB / BAMS / BUMS / BHMS / BNYS</option>
                <option value="All medical graduates and professionals" class="text-capitalize main-font fze" {{ old('last-qualification') === 'All medical graduates and professionals' ? 'selected' : '' }}>All medical graduates and professionals</option>
            </select>
            @error('last-qualification')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <input type="hidden" id="selected-course-name" value="{{ $selectedCourseName ?? '' }}">
        <input type="hidden" id="selected-course-eligibility" value="{{ $selectedCourseEligibility ?? '' }}">
        @if(!empty($selectedCourseName))
            <div class="alert alert-info fze small mb-3" id="selected-course-eligibility-info">
                <strong>Selected Course:</strong> {{ $selectedCourseName }}<br>
                <strong>Required Minimum Qualification:</strong> {{ $selectedCourseEligibility ?: 'N/A' }}
            </div>
        @endif
        <div class="alert alert-danger fze small mb-3" id="academic-eligibility-error" style="display:none;"></div>
        <div class="qualification-block tenth-block row mb-2" style="display:none;">
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">10th board / council / university</label>
                <input type="text" class="form-control shadow-none fze main-font" id="class-tenth-board" name="class-tenth-board" value="{{ old('class-tenth-board') }}" placeholder="Enter board / university">
                @error('class-tenth-board')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">10th Percentage (%)</label>
                <input type="number" step="0.01" min="0" max="100" class="form-control shadow-none fze main-font" id="class-tenth-percentage" name="class-tenth-percentage" value="{{ old('class-tenth-percentage') }}" placeholder="Enter %">
                @error('class-tenth-percentage')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">10th Document (Marksheet/Certificate)</label>
                <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="class-tenth-document-1" name="class-tenth-document">
                <small class="text-muted fze main-font small">Allowed: PDF | Max: 300KB</small>
                @error('class-tenth-document')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="qualification-block twelfth-block row mb-2" style="display:none;">
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">12th board / council / university</label>
                <input type="text" class="form-control shadow-none fze main-font" id="class-twelveth-board" name="class-twelveth-board" value="{{ old('class-twelveth-board') }}" placeholder="Enter board / university">
                @error('class-twelveth-board')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">12th Percentage (%)</label>
                <input type="number" step="0.01" min="0" max="100" class="form-control shadow-none fze main-font" id="class-twelveth-percentage" name="class-twelveth-percentage" value="{{ old('class-twelveth-percentage') }}" placeholder="Enter %">
                @error('class-twelveth-percentage')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">12th Document (Marksheet/Certificate)</label>
                <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="class-twelveth-document" name="class-twelveth-document">
                <small class="text-muted fze main-font small">Allowed: PDF | Max: 300KB</small>
                @error('class-twelveth-document')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="qualification-block diploma-block row mb-2" style="display:none;">
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">Diploma board / council / university</label>
                <input type="text" class="form-control shadow-none fze main-font" id="diploma-board" name="diploma-board" value="{{ old('diploma-board') }}" placeholder="Enter board / university">
                @error('diploma-board')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">Diploma Percentage (%)</label>
                <input type="number" step="0.01" min="0" max="100" class="form-control shadow-none fze main-font" id="diploma-percentage" name="diploma-percentage" value="{{ old('diploma-percentage') }}" placeholder="Enter %">
                @error('diploma-percentage')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label text-capitalize main-font fze small">Diploma Document (Marksheet/Certificate)</label>
                <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="diploma-document" name="diploma-document">
                <small class="text-muted fze main-font small">Allowed: PDF | Max: 300KB</small>
                @error('diploma-document')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-outline-success w-100 fze mt-3">Submit</button>
    </form>
    @section('page-js')
    <script>
        $(document).ready(function() {
            var appNo = $('#application_no').val();
            var hasSuccess = {{ session('success') ? 'true' : 'false' }};
            var hasError = {{ session('error') ? 'true' : 'false' }};

            var eligibilityMap = {
                '10th Pass Or Equivalent': 1,
                '12th Any Stream': 2,
                '12th (Science)': 2,
                'MBBS / MD / DM / MS / MCh / DNB / BAMS / BUMS / BHMS / BNYS': 3,
                'All medical graduates and professionals': 3,
            };

            function getQualificationLevel(value) {
                return eligibilityMap[value] || 0;
            }

            function validateAcademicEligibility() {
                var selectedCourse = $('#selected-course-name').val();
                var requiredEligibility = $('#selected-course-eligibility').val();
                var selectedQualification = $('#last-qualification').val();
                var $error = $('#academic-eligibility-error');

                if (!selectedCourse || !requiredEligibility || !selectedQualification) {
                    $error.hide();
                    return true;
                }

                var requiredLevel = getQualificationLevel(requiredEligibility);
                var selectedLevel = getQualificationLevel(selectedQualification);

                if (selectedLevel < requiredLevel) {
                    $error.text('Your selected qualification does not meet the minimum eligibility for the chosen course. Please choose a higher qualification or change the course.');
                    $error.show();
                    return false;
                }

                $error.hide();
                return true;
            }

            function updateAcademicDetailsFields() {
                var last = $('#last-qualification').val();
                var $tenth = $('.tenth-block');
                var $twelfth = $('.twelfth-block');
                var $diploma = $('.diploma-block');

                $tenth.hide().find('input').prop('required', false);
                $twelfth.hide().find('input').prop('required', false);
                $diploma.hide().find('input').prop('required', false);

                if (last === '10th Pass Or Equivalent') {
                    $tenth.show().find('input').prop('required', true);
                } else if (last === '12th Any Stream' || last === '12th (Science)') {
                    $tenth.show().find('input').prop('required', true);
                    $twelfth.show().find('input').prop('required', true);
                } else if (last === 'MBBS / MD / DM / MS / MCh / DNB / BAMS / BUMS / BHMS / BNYS' || last === 'All medical graduates and professionals') {
                    $tenth.show().find('input').prop('required', true);
                    $twelfth.show().find('input').prop('required', true);
                    $diploma.show().find('input').prop('required', true);
                }

                validateAcademicEligibility();
            }

            $('#last-qualification').on('change', updateAcademicDetailsFields);
            $('#upload-academic-details-form').on('submit', function(event) {
                if (!validateAcademicEligibility()) {
                    event.preventDefault();
                    $('html, body').animate({ scrollTop: $('#academic-eligibility-error').offset().top - 120 }, 300);
                }
            });

            updateAcademicDetailsFields();

            if (appNo == '' && !hasSuccess && !hasError) {
                $(document).find('#show-onlineapplicationfromresult').html('<div class="alert alert-danger fze alert-dismissible fade show" role="alert"><strong>Please submit the personal details first!</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            }
        });
    </script>
    @endsection
</x-online-admission>