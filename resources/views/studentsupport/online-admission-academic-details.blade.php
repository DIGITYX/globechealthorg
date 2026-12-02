<x-online-admission pgheading="Online Admission - Academic Qualification" :paymentSubmitted="$paymentSubmitted">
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
    @php
        // One block per row of the printed form's "Academic Qualification"
        // table. key => [field prefix, board input name, percentage input
        // name, document input name, heading].
        $qualRows = [
            'tenth' => ['class_tenth', 'class-tenth-board', 'class-tenth-percentage', 'class-tenth-document', 'Std. 10th (Madhyamik / Matric)'],
            'twelfth' => ['class_twelveth', 'class-twelveth-board', 'class-twelveth-percentage', 'class-twelveth-document', 'Std. 12th (Higher Secondary / Intermediate)'],
            'diploma' => ['diploma', 'diploma-board', 'diploma-percentage', 'diploma-document', 'Diploma / Graduation'],
            'master' => ['master', 'master-board', 'master-percentage', 'master-document', 'Post Graduation'],
        ];
        $optRows = [
            'professional' => 'Professional Qualification (if any)',
            'others' => 'Other Qualification (if any)',
        ];
        $maxMonth = now()->format('Y-m');
    @endphp
    <form id="upload-academic-details-form" action="{{ route('upload-academic-details') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="application_no" id="application_no" value="{{ session('applicationo') }}">
        <h2 class="paper-bar mt-0">Academic Qualification</h2>
        <div class="mb-3">
            <label for="last-qualification" class="form-label text-capitalize main-font fze">Last Qualification</label>
            <select class="text-capitalize form-select shadow-none fze main-font" id="last-qualification" name="last-qualification">
                <option class="text-capitalize main-font fze" value="">Choose Your Last Qualification</option>
                @forelse(\App\Models\Eligibility::orderBy('name')->get() as $eligibility)
                <option value="{{ $eligibility->name }}" class="text-capitalize main-font fze" {{ old('last-qualification') === $eligibility->name ? 'selected' : '' }}>{{ $eligibility->name }}</option>
                @empty
                <option value="" class="text-capitalize main-font fze">No eligibility found</option>
                @endforelse
            </select>
            @error('last-qualification')
            <span class="text-danger fze">{{ $message }}</span>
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
        <p class="fze main-font text-muted small mb-2">Marks must match your original mark sheets.</p>

        @foreach($qualRows as $key => [$p, $boardName, $pctName, $docName, $heading])
        <fieldset class="qualification-block {{ $key }}-block border rounded-2 p-3 mb-3" style="display:none;">
            <legend class="float-none w-auto px-2 mb-0 fze main-font fw-bold" style="color:{{ brand('primary', '#7a0202') }};font-size:15px;" id="{{ $key }}-heading">{{ $heading }}</legend>
            <div class="row g-2">
                <div class="col-md-6">
                    <label for="{{ $p }}-school" class="form-label main-font fze small mb-1">Name of the School / College</label>
                    <input type="text" maxlength="255" class="form-control shadow-none fze main-font" id="{{ $p }}-school" name="{{ $p }}_school" value="{{ old($p . '_school') }}">
                    @error($p . '_school')<span class="text-danger fze small">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label for="{{ $boardName }}" class="form-label main-font fze small mb-1">Name of the Board / University</label>
                    <input type="text" maxlength="255" class="form-control shadow-none fze main-font" id="{{ $boardName }}" name="{{ $boardName }}" value="{{ old($boardName) }}">
                    @error($boardName)<span class="text-danger fze small">{{ $message }}</span>@enderror
                </div>
                <div class="col-6 col-md-3">
                    <label for="{{ $p }}-passing" class="form-label main-font fze small mb-1">Month &amp; Year of Passing</label>
                    <input type="month" max="{{ $maxMonth }}" class="form-control shadow-none fze main-font" id="{{ $p }}-passing" name="{{ $p }}_passing" value="{{ old($p . '_passing') }}">
                    @error($p . '_passing')<span class="text-danger fze small">{{ $message }}</span>@enderror
                </div>
                <div class="col-6 col-md-3">
                    <label for="{{ $p }}-marks-obtained" class="form-label main-font fze small mb-1">Marks Obtained / Total</label>
                    <div class="input-group">
                        <input type="number" min="0" step="0.01" class="form-control shadow-none fze main-font marks-obtained" id="{{ $p }}-marks-obtained" name="{{ $p }}_marks_obtained" value="{{ old($p . '_marks_obtained') }}" aria-label="Marks obtained" data-pct="#{{ $pctName }}">
                        <span class="input-group-text fze px-2">/</span>
                        <input type="number" min="1" step="0.01" class="form-control shadow-none fze main-font marks-total" id="{{ $p }}-marks-total" name="{{ $p }}_marks_total" value="{{ old($p . '_marks_total') }}" aria-label="Total marks" data-pct="#{{ $pctName }}">
                    </div>
                    @error($p . '_marks_obtained')<span class="text-danger fze small">{{ $message }}</span>@enderror
                    @error($p . '_marks_total')<span class="text-danger fze small">{{ $message }}</span>@enderror
                </div>
                <div class="col-6 col-md-3">
                    <label for="{{ $pctName }}" class="form-label main-font fze small mb-1">Percentage / Grade Point</label>
                    <input type="number" step="0.01" min="0" max="100" class="form-control shadow-none fze main-font" id="{{ $pctName }}" name="{{ $pctName }}" value="{{ old($pctName) }}" placeholder="%">
                    @error($pctName)<span class="text-danger fze small">{{ $message }}</span>@enderror
                </div>
                <div class="col-6 col-md-3">
                    <label for="{{ $docName }}" class="form-label main-font fze small mb-1">Mark Sheet &amp; Certificate</label>
                    <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="{{ $docName }}" name="{{ $docName }}">
                    <small class="text-muted fze small">PDF, max 300 KB</small>
                    @error($docName)<span class="text-danger fze small d-block">{{ $message }}</span>@enderror
                </div>
            </div>
        </fieldset>
        @endforeach

        @foreach($optRows as $p => $heading)
        <details class="border rounded-2 p-3 mb-3" {{ old($p . '_name') || old($p . '_school') ? 'open' : '' }}>
            <summary class="fze main-font fw-bold" style="color:{{ brand('primary', '#7a0202') }};">{{ $heading }}</summary>
            <div class="row g-2 mt-1">
                <div class="col-md-4">
                    <label for="{{ $p }}-name" class="form-label main-font fze small mb-1">Examination / Course Passed</label>
                    <input type="text" maxlength="255" class="form-control shadow-none fze main-font" id="{{ $p }}-name" name="{{ $p }}_name" value="{{ old($p . '_name') }}" placeholder="{{ $p === 'professional' ? 'e.g. GNM, DMLT' : 'e.g. Computer course' }}">
                </div>
                <div class="col-md-4">
                    <label for="{{ $p }}-school" class="form-label main-font fze small mb-1">Name of the School / College</label>
                    <input type="text" maxlength="255" class="form-control shadow-none fze main-font" id="{{ $p }}-school" name="{{ $p }}_school" value="{{ old($p . '_school') }}">
                </div>
                <div class="col-md-4">
                    <label for="{{ $p }}-board" class="form-label main-font fze small mb-1">Name of the Board / University</label>
                    <input type="text" maxlength="255" class="form-control shadow-none fze main-font" id="{{ $p }}-board" name="{{ $p }}_board_council" value="{{ old($p . '_board_council') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="{{ $p }}-passing" class="form-label main-font fze small mb-1">Month &amp; Year of Passing</label>
                    <input type="month" max="{{ $maxMonth }}" class="form-control shadow-none fze main-font" id="{{ $p }}-passing" name="{{ $p }}_passing" value="{{ old($p . '_passing') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="{{ $p }}-marks-obtained" class="form-label main-font fze small mb-1">Marks Obtained / Total</label>
                    <div class="input-group">
                        <input type="number" min="0" step="0.01" class="form-control shadow-none fze main-font marks-obtained" id="{{ $p }}-marks-obtained" name="{{ $p }}_marks_obtained" value="{{ old($p . '_marks_obtained') }}" aria-label="Marks obtained" data-pct="#{{ $p }}-percentage">
                        <span class="input-group-text fze px-2">/</span>
                        <input type="number" min="1" step="0.01" class="form-control shadow-none fze main-font marks-total" id="{{ $p }}-marks-total" name="{{ $p }}_marks_total" value="{{ old($p . '_marks_total') }}" aria-label="Total marks" data-pct="#{{ $p }}-percentage">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <label for="{{ $p }}-percentage" class="form-label main-font fze small mb-1">Percentage / Grade Point</label>
                    <input type="number" step="0.01" min="0" max="100" class="form-control shadow-none fze main-font" id="{{ $p }}-percentage" name="{{ $p }}_percentage" value="{{ old($p . '_percentage') }}" placeholder="%">
                </div>
                @if($p === 'professional')
                <div class="col-6 col-md-3">
                    <label for="professional-document" class="form-label main-font fze small mb-1">Mark Sheet &amp; Certificate</label>
                    <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="professional-document" name="professional-document">
                    <small class="text-muted fze small">PDF, max 300 KB</small>
                </div>
                @endif
            </div>
            @foreach([$p . '_name', $p . '_school', $p . '_board_council', $p . '_passing', $p . '_marks_obtained', $p . '_marks_total', $p . '_percentage', 'professional-document'] as $f)
                @if($f !== 'professional-document' || $p === 'professional')
                @error($f)<span class="text-danger fze small d-block">{{ $message }}</span>@enderror
                @endif
            @endforeach
        </details>
        @endforeach

        <h2 class="paper-bar">Documents &amp; Reference</h2>
        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label for="experience-document" class="form-label main-font fze small mb-1">Experience Certificate (if any)</label>
                <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="experience-document" name="experience-document">
                <small class="text-muted fze small">PDF, max 300 KB</small>
                @error('experience-document')<span class="text-danger fze small d-block">{{ $message }}</span>@enderror
            </div>
            <div class="col-md-3 col-6">
                <label for="reference-through" class="form-label main-font fze small mb-1">Reference Through (if any)</label>
                <input type="text" maxlength="255" class="form-control shadow-none fze main-font" id="reference-through" name="reference-through" value="{{ old('reference-through') }}">
                @error('reference-through')<span class="text-danger fze small d-block">{{ $message }}</span>@enderror
            </div>
            <div class="col-md-3 col-6">
                <label for="reference-contact" class="form-label main-font fze small mb-1">Reference Contact No.</label>
                <input type="tel" inputmode="numeric" maxlength="10" class="form-control shadow-none fze main-font" id="reference-contact" name="reference-contact" value="{{ old('reference-contact') }}">
                @error('reference-contact')<span class="text-danger fze small d-block">{{ $message }}</span>@enderror
            </div>
        </div>

        <h2 class="paper-bar">Declaration by the Student</h2>
        <fieldset class="border rounded-2 p-3 mb-3" style="background:#fffaf0;">
            <legend class="visually-hidden">Declaration by the Student</legend>
            <ul class="fze main-font small mb-2 ps-3" style="color:#5a1a1a;">
                @foreach(\App\Models\OnlineApplication::DECLARATION as $line)
                <li class="mb-1">{{ org_text($line) }}</li>
                @endforeach
            </ul>
            <p class="fze main-font small mb-2 text-muted">The admission granted by the Institute is provisional and subject to scrutiny. If any statement in the application form is found incorrect or some important information concealed or misrepresented, the admission is liable to be cancelled without refund of fee.</p>
            <div class="form-check">
                <input class="form-check-input shadow-none" type="checkbox" value="1" id="declaration" name="declaration" {{ old('declaration') ? 'checked' : '' }}>
                <label class="form-check-label fze main-font fw-bold" for="declaration">I have read and accept the declaration above.</label>
            </div>
            @error('declaration')<span class="text-danger fze small d-block">{{ $message }}</span>@enderror
        </fieldset>

        <button type="submit" class="btn web-btn-2 shadow-none w-100 fze mt-1 py-2 fw-bold">Save &amp; Continue to Payment <i class="bi bi-arrow-right ms-1"></i></button>
    </form>
    @section('page-js')
    <script>
        $(document).ready(function() {
            var appNo = $('#application_no').val();
            var hasSuccess = {{ session('success') ? 'true' : 'false' }};
            var hasError = {{ session('error') ? 'true' : 'false' }};

            var eligibilityLevels = @json(\App\Models\Eligibility::pluck('qualification_level', 'name'));

            function getQualificationLevel(value) {
                return eligibilityLevels[value] || 0;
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

            // Inputs that must be filled whenever their block is shown; marks
            // and the PDF are checked by the server (some boards give grades).
            var requiredInBlock = 'input[name$="_school"], input[name$="-board"], input[name$="_passing"], input[name$="-percentage"], input[type="file"]';

            function setBlock($block, show) {
                $block.toggle(show).find('input').prop('required', false);
                if (show) $block.find(requiredInBlock).prop('required', true);
            }

            function updateAcademicDetailsFields() {
                var last = $('#last-qualification').val();
                var level = eligibilityLevels[last] || 0;

                setBlock($('.tenth-block'), level >= 1);
                setBlock($('.twelfth-block'), level === 2 || level === 3 || level === 5);
                setBlock($('.diploma-block'), level >= 3);
                setBlock($('.master-block'), level === 5);

                // Level 3 → Diploma / Graduate, Level 4 → Diploma, Level 5 → Graduation + Master
                $('#diploma-heading').text(level === 5 ? 'Graduation (10+2+3)' : (level === 3 ? 'Diploma / Graduation' : 'Diploma'));

                validateAcademicEligibility();
            }

            // Percentage from marks obtained / total (still editable for grade points).
            $(document).on('input', '.marks-obtained, .marks-total', function () {
                var $group = $(this).closest('.input-group');
                var got = parseFloat($group.find('.marks-obtained').val());
                var total = parseFloat($group.find('.marks-total').val());
                if (got >= 0 && total > 0 && got <= total) {
                    $($(this).data('pct')).val((got / total * 100).toFixed(2));
                }
            });
            $(document).on('input', '#reference-contact', function () { this.value = this.value.replace(/\D/g, '').slice(0, 10); });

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
