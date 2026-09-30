<x-DefaultLayout subheading="Edit Marksheet">
    <main class="container-fluid p-5 h-100 w-100" style="background-color: #FFF9F9;">
        <div class="card border-0 shadow h-100 w-100 mb-4">
            <div class="card-body">
                <div id="global-msg"></div>
                <h2 class="text-center fze-4 fw-bold main-font text-uppercase mb-4">edit marksheet</h2>
                <table class="table table-bordered table-hover table-striped table-responsive">
                    <thead>
                        <tr>
                            <th class="text-capitalize main-font fze text-center">enrollment no</th>
                            <th class="text-capitalize main-font fze text-center">name</th>
                            <th class="text-capitalize main-font fze text-center">course name</th>
                            <th class="text-capitalize main-font fze text-center">batch</th>
                            <th class="text-capitalize main-font fze text-center">year</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" class="shadow-none fze main-font form-control text-center" id="enrollment-no" value="{{ $data->applicant_enrollment_no }}" readonly></td>
                            <td><input type="text" class="form-control shadow-none fze main-font text-center" id="student-name" value="{{ $data->applicant_first_name . ' ' . $data->applicant_last_name }}" readonly></td>
                            <td><input type="text" class="shadow-none fze main-font form-control text-center" id="course-name" value="{{ $data->applicant_course }}" readonly></td>
                            <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->applicant_course_month ?? '--' }}" readonly></td>
                            <td><input type="text" class="shadow-none fze main-font form-control text-center" value="{{ $data->applicant_course_year ?? '--' }}" readonly></td>
                        </tr>
                    </tbody>
                </table>

                @if(session('success'))
                <div class="alert alert-success fze text-center alert-dismissible fade show" role="alert">
                    <strong>{{ session('success') }}</strong>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                    <strong>{{ session('error') }}</strong>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(!empty($noMarksheet))
                <div class="alert alert-warning fze d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-x fs-5"></i>
                    <div>
                        <strong>This department does not have a marksheet.</strong><br>
                        Students of this department receive a different certificate, so marksheets cannot be entered or submitted for approval.
                    </div>
                </div>
                @endif

                <!-- Bulk Action Buttons -->
                @if(empty($noMarksheet))
                <div class="d-flex gap-2 mb-3 flex-wrap">
                    <button class="btn btn-primary shadow-none px-4 py-2 fze text-capitalize" id="btn-save-all-semesters">
                        <i class="bi bi-save me-1"></i> Save All Semesters
                    </button>
                    <button class="btn btn-success shadow-none px-4 py-2 fze text-capitalize" id="btn-submit-all-semesters">
                        <i class="bi bi-send me-1"></i> Send All for Approval
                    </button>
                    <div id="bulk-action-progress" class="w-100 mt-2" style="display:none;"></div>
                </div>
                @endif

                @forelse($courses as $semester => $subjects)
                @php
                    $status = $semesterStatuses[$semester] ?? null;
                    $statusCode = $status->marksheet_status ?? 'pending';
                    $statusLabels = [
                        'pending' => ['label' => 'Pending', 'class' => 'bg-secondary'],
                        'saved' => ['label' => 'Saved', 'class' => 'bg-info text-dark'],
                        'submitted' => ['label' => 'Submitted', 'class' => 'bg-warning text-dark'],
                        'approved' => ['label' => 'Approved', 'class' => 'bg-success'],
                        'rejected' => ['label' => 'Rejected', 'class' => 'bg-danger'],
                    ];
                    $sLabel = $statusLabels[$statusCode] ?? $statusLabels['pending'];
                    $isApproved = $statusCode === 'approved';
                    $isSubmitted = $statusCode === 'submitted';
                    $isRejected = $statusCode === 'rejected';
                    $canEdit = !$isApproved && !$isSubmitted;
                    // Always show "Send for Approval" when the semester is editable —
                    // clicking it auto-saves the current form data first, then submits.
                    $canSubmit = $canEdit;
                    $semTimeline = $timelineInfo['semesters'][$semester] ?? null;
                    $timelineOk = $semTimeline['can_submit'] ?? true;
                    $noMarksheet = $noMarksheet ?? false;
                @endphp
                <div class="card border-0 shadow-sm mb-4 semester-card" data-semester="{{ $semester }}">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap py-3"
                         style="background-color: {{ $isApproved ? '#d4edda' : ($isRejected ? '#f8d7da' : '#fff3cd') }};">
                        <div>
                            <h5 class="mb-0 fw-bold main-font text-capitalize fze-1">{{ $semester }}</h5>
                            <small class="text-muted">
                                @if($semTimeline)
                                    {{ $semTimeline['start'] }} — {{ $semTimeline['end'] }}
                                @endif
                            </small>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge {{ $sLabel['class'] }} fze px-3 py-2 semester-status-badge">{{ $sLabel['label'] }}</span>
                            @if($isRejected && $status->rejected_reason)
                            <span class="badge bg-dark fze" title="{{ $status->rejected_reason }}"
                                  data-bs-toggle="tooltip" data-bs-placement="top">
                                <i class="bi bi-info-circle"></i> Reason
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="semester-msg-{{ Str::slug($semester) }}"></div>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="text-capitalize fze main-font text-center" style="width:20%;">subject name</th>
                                    <th class="text-capitalize fze main-font text-center">max marks</th>
                                    <th class="text-capitalize fze main-font text-center">practical max</th>
                                    <th class="text-capitalize fze main-font text-center">theory</th>
                                    <th class="text-capitalize fze main-font text-center">practical</th>
                                    <th class="text-capitalize fze main-font text-center">total</th>
                                    <th class="text-capitalize fze main-font text-center">result</th>
                                    <th class="text-capitalize fze main-font text-center">grade</th>
                                    <th class="text-capitalize fze main-font text-center">grade point</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subjects as $subject)
                                @php
                                $existingMark = $previousResult->firstWhere(function ($item) use ($subject, $semester) {
                                    return $item->subject_name == $subject->subject_name && $item->syllabus_year == $semester;
                                });
                                @endphp
                                <tr>
                                    <td><input type="text" class="form-control shadow-none text-capitalize fze main-font text-center subject-name" value="{{ $subject->subject_name }}" readonly></td>
                                    <td><input type="text" class="form-control shadow-none fze main-font text-center theory-max" value="{{ $subject->theory_max_marks }}" readonly></td>
                                    <td><input type="text" class="form-control shadow-none fze main-font text-center practical-max" value="{{ $subject->practical_max_marks }}" readonly></td>
                                    <td><input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="3" class="form-control shadow-none fze main-font text-center theory-marks" value="{{ $existingMark->theory_marks ?? '' }}" {{ ($canEdit && empty($noMarksheet)) ? '' : 'readonly' }}></td>
                                    <td><input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="3" class="form-control shadow-none fze main-font text-center practical-marks" value="{{ $existingMark->practical_marks ?? '' }}" {{ ($canEdit && empty($noMarksheet)) ? '' : 'readonly' }}></td>
                                    <td><input type="text" class="form-control shadow-none fze main-font text-center total-marks" value="{{ $existingMark->total_marks ?? '' }}" readonly></td>
                                    <td><input type="text" class="form-control shadow-none fze main-font text-center result-field" value="{{ $existingMark->result ?? '' }}" readonly></td>
                                    <td><input type="text" class="form-control shadow-none fze main-font text-center grade-field" value="{{ $existingMark->grade ?? '' }}" readonly></td>
                                    <td><input type="text" class="form-control shadow-none fze main-font text-center grade-point-field" value="{{ $existingMark->grade_point ?? '' }}" readonly></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex gap-2 flex-wrap mt-3">
                            @if($canEdit && empty($noMarksheet))
                            <button class="btn btn-outline-success shadow-none px-4 py-2 fze text-capitalize btn-save-semester"
                                    data-semester="{{ $semester }}">
                                <i class="bi bi-save me-1"></i> Save {{ $semester }}
                            </button>
                            @endif
                            @if($canSubmit && empty($noMarksheet))
                            <button class="btn btn-primary shadow-none px-4 py-2 fze text-capitalize btn-submit-semester"
                                    data-semester="{{ $semester }}">
                                <i class="bi bi-send me-1"></i> Send for Approval
                            </button>
                            @endif
                            @if($isSubmitted)
                            <button class="btn btn-warning shadow-none px-4 py-2 fze text-capitalize" disabled>
                                <i class="bi bi-hourglass-split me-1"></i> Awaiting Admin Review
                            </button>
                            @endif
                            @if($isApproved)
                            <a href="{{ route('marksheet-show-institute-semester', ['enrollmentno' => $data->applicant_enrollment_no, 'syllabus_year' => $semester]) }}"
                               target="_blank" class="btn btn-success shadow-none px-4 py-2 fze text-capitalize">
                                <i class="bi bi-file-text me-1"></i> View Marksheet
                            </a>
                            <span class="badge bg-success fze-1 d-flex align-items-center px-3">
                                <i class="bi bi-check-circle me-1"></i> Approved
                                @if($status->exam_held_date) — {{ $status->exam_held_date }} @endif
                            </span>
                            @endif
                            @if(!$timelineOk && $canEdit)
                            <div class="text-warning fze mt-2 w-100">
                                <i class="bi bi-clock me-1"></i>
                                Note: This semester's expected completion is {{ $semTimeline['end'] ?? 'N/A' }}.
                                You can save marks now but submission will be allowed after that date.
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <h4 class="text-muted main-font">No semesters found for this course.</h4>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    @section('extrajs')
    <script>
    // Notify the institute dashboard (open in another tab) that marks were
    // saved/submitted, so its marks-entry tables refresh without a page reload.
    function instNotifyMarksUpdated() {
        try { localStorage.setItem('instMarksUpdated', String(Date.now())); } catch (e) {}
    }
    $(document).ready(function() {
        // Marksheet validation — text fields, NA handling, max-cap and back-side
        // grade/pass logic (50% in BOTH theory and practical separately).
        function marksRowCalc(row) {
            var tMaxRaw = row.find('.theory-max').val();
            var pMaxRaw = row.find('.practical-max').val();
            var tMax = parseFloat(tMaxRaw);
            var pMax = parseFloat(pMaxRaw);
            var tNA = tMaxRaw === '' || tMaxRaw == null || isNaN(tMax) || tMax <= 0 || /^(n\/?a|xx|na)$/i.test(String(tMaxRaw).trim());
            var pNA = pMaxRaw === '' || pMaxRaw == null || isNaN(pMax) || pMax <= 0 || /^(n\/?a|xx|na)$/i.test(String(pMaxRaw).trim());

            // NA component → field is read-only and shows NA
            if (tNA) {
                row.find('.theory-marks').val('NA').prop('readonly', true);
            }
            if (pNA) {
                row.find('.practical-marks').val('NA').prop('readonly', true);
            }

            var tRaw = row.find('.theory-marks').val();
            var pRaw = row.find('.practical-marks').val();
            var theory = (tNA || tRaw === '' || tRaw == null || isNaN(parseFloat(tRaw))) ? 0 : parseFloat(tRaw);
            var practical = (pNA || pRaw === '' || pRaw == null || isNaN(parseFloat(pRaw))) ? 0 : parseFloat(pRaw);

            // Max-cap validation
            var errMsg = '';
            if (!tNA && theory > tMax) errMsg = 'Theory marks cannot exceed ' + tMax;
            else if (!pNA && practical > pMax) errMsg = 'Practical marks cannot exceed ' + pMax;

            if (errMsg) {
                row.find('.result-field').val('Invalid');
                row.find('.grade-field').val('');
                row.find('.grade-point-field').val('');
                row.find('.total-marks').val(theory + practical);
                row.find('.theory-marks, .practical-marks').addClass('is-invalid');
                var err = row.find('.marks-row-error');
                if (!err.length) { err = $('<small class="text-danger d-block fze marks-row-error"></small>'); row.append(err); }
                err.text(errMsg);
                return;
            }
            row.find('.theory-marks, .practical-marks').removeClass('is-invalid');
            row.find('.marks-row-error').remove();

            var total = theory + practical;
            var maxTotal = (tNA ? 0 : tMax) + (pNA ? 0 : pMax);
            row.find('.total-marks').val(total);

            if (maxTotal > 0) {
                // Pass = 50% in theory AND 50% in practical (separately); NA side auto-passes
                var passT = tNA || (theory >= tMax * 0.5);
                var passP = pNA || (practical >= pMax * 0.5);
                var passed = passT && passP;
                var pct = (total / maxTotal) * 100;
                var grade, gradePoint, result;
                if (pct >= 90) { grade = 'A+'; gradePoint = 10; }
                else if (pct >= 80) { grade = 'A'; gradePoint = 9; }
                else if (pct >= 70) { grade = 'B+'; gradePoint = 8; }
                else if (pct >= 60) { grade = 'B'; gradePoint = 7; }
                else if (pct >= 50) { grade = 'C'; gradePoint = 6; }
                else { grade = 'F'; gradePoint = 0; }
                if (!passed) { grade = 'F'; gradePoint = 0; result = 'Fail'; }
                else { result = 'Pass'; }
                row.find('.grade-field').val(grade);
                row.find('.grade-point-field').val(gradePoint);
                row.find('.result-field').val(result);
            } else {
                row.find('.grade-field').val('');
                row.find('.grade-point-field').val('');
                row.find('.result-field').val('');
            }
        }
        $(document).on('input', '.theory-marks, .practical-marks', function() {
            marksRowCalc($(this).closest('tr'));
        });
        // Re-evaluate every row on load (locks NA fields, restores grades)
        $('.semester-card tbody tr').each(function() { marksRowCalc($(this)); });

        // Save semester via AJAX
        $(document).on('click', '.btn-save-semester', function() {
            var btn = $(this);
            var semester = btn.data('semester');
            var card = btn.closest('.semester-card');
            var msgBox = card.find('.semester-msg-' + semester.replace(/\s+/g, '-').toLowerCase());
            if (msgBox.length === 0) {
                msgBox = card.find('[class^="semester-msg-"]');
                if (msgBox.length === 0) {
                    msgBox = $('<div class="mb-2"></div>');
                    card.find('.card-body').prepend(msgBox);
                }
            }

            var rows = card.find('tbody tr');
            var subjects = [];
            var theoryMarks = [];
            var practicalMarks = [];
            var totalMarks = [];
            var results = [];
            var grades = [];
            var gradePoints = [];
            var theoryMax = [];
            var practicalMax = [];

            rows.each(function() {
                var r = $(this);
                var subj = r.find('.subject-name').val();
                if (!subj) return;
                subjects.push(subj);
                theoryMax.push(r.find('.theory-max').val() || 0);
                practicalMax.push(r.find('.practical-max').val() || 0);
                theoryMarks.push(r.find('.theory-marks').val() || '');
                practicalMarks.push(r.find('.practical-marks').val() || '');
                totalMarks.push(r.find('.total-marks').val() || '');
                results.push(r.find('.result-field').val() || '');
                grades.push(r.find('.grade-field').val() || '');
                gradePoints.push(r.find('.grade-point-field').val() || '');
            });

            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

            $.ajax({
                url: '{{ route("institute-marksheet-semester-save") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    enrollment_no: $('#enrollment-no').val(),
                    syllabus_year: semester,
                    student_name: $('#student-name').val(),
                    course_name: $('#course-name').val(),
                    subjects: subjects,
                    theory_max_marks: theoryMax,
                    practical_max_marks: practicalMax,
                    theory_marks: theoryMarks,
                    practical_marks: practicalMarks,
                    total_marks: totalMarks,
                    result: results,
                    grade: grades,
                    grade_point: gradePoints,
                },
                success: function(res) {
                    msgBox.html('<div class="alert alert-success alert-dismissible fade show fze py-2 mb-2"><strong>' + res.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    card.find('.semester-status-badge').removeClass('bg-secondary bg-warning text-dark bg-danger').addClass('bg-info text-dark').text('Saved');
                    instNotifyMarksUpdated();
                    // Update buttons in card-body
                    btn.remove();
                    card.find('.btn-submit-semester').remove();
                    card.find('.card-body > .d-flex.gap-2.flex-wrap').prepend(
                        '<button class="btn btn-outline-success shadow-none px-4 py-2 fze text-capitalize btn-save-semester" data-semester="' + semester + '"><i class="bi bi-save me-1"></i> Save ' + semester + '</button>' +
                        '<button class="btn btn-primary shadow-none px-4 py-2 fze text-capitalize btn-submit-semester" data-semester="' + semester + '"><i class="bi bi-send me-1"></i> Send for Approval</button>'
                    );
                },
                error: function(xhr) {
                    var msg = 'Error saving marks.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    msgBox.html('<div class="alert alert-danger alert-dismissible fade show fze py-2 mb-2"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i> Save ' + semester);
                }
            });
        });

        // ===== Save All Semesters =====
        $(document).on('click', '#btn-save-all-semesters', function() {
            var btn = $(this);
            var semCards = $('.semester-card');
            var progressBox = $('#bulk-action-progress');
            var total = semCards.length;
            var completed = 0;
            var successCount = 0;
            var failCount = 0;

            progressBox.show().html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-hourglass-split me-1"></i> Preparing to save ' + total + ' semester(s)...</div>');
            $('#btn-save-all-semesters, #btn-submit-all-semesters').prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm me-1"></span>Saving All...');

            function processNext(index) {
                if (index >= total) {
                    var msg = '<strong>Bulk Save Complete:</strong> ' + successCount + ' saved, ' + failCount + ' failed.';
                    var cls = failCount > 0 ? 'warning' : 'success';
                    progressBox.html('<div class="alert alert-' + cls + ' fze py-2 mb-0">' + msg + '</div>');
                    $('#btn-save-all-semesters, #btn-submit-all-semesters').prop('disabled', false);
                    btn.html('<i class="bi bi-save me-1"></i> Save All Semesters');
                    // Reload page after short delay
                    setTimeout(function() { location.reload(); }, 2000);
                    return;
                }

                var card = $(semCards[index]);
                var semester = card.data('semester');
                var statusBadge = card.find('.semester-status-badge');
                var statusText = statusBadge.text().trim().toLowerCase();

                // Skip if already approved or submitted
                if (statusText === 'approved' || statusText === 'submitted') {
                    progressBox.html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-hourglass-split me-1"></i> Skipping ' + semester + ' (already ' + statusText + ')... (' + (index+1) + '/' + total + ')</div>');
                    processNext(index + 1);
                    return;
                }

                progressBox.html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-hourglass-split me-1"></i> Saving ' + semester + '... (' + (index+1) + '/' + total + ')</div>');

                // Collect mark data from this card
                var rows = card.find('tbody tr');
                var subjects = [], theoryMarks = [], practicalMarks = [], totalMarks = [];
                var results = [], grades = [], gradePoints = [], theoryMax = [], practicalMax = [];

                rows.each(function() {
                    var r = $(this);
                    var subj = r.find('.subject-name').val();
                    if (!subj) return;
                    subjects.push(subj);
                    theoryMax.push(r.find('.theory-max').val() || 0);
                    practicalMax.push(r.find('.practical-max').val() || 0);
                    theoryMarks.push(r.find('.theory-marks').val() || '');
                    practicalMarks.push(r.find('.practical-marks').val() || '');
                    totalMarks.push(r.find('.total-marks').val() || '');
                    results.push(r.find('.result-field').val() || '');
                    grades.push(r.find('.grade-field').val() || '');
                    gradePoints.push(r.find('.grade-point-field').val() || '');
                });

                $.ajax({
                    url: '{{ route("institute-marksheet-semester-save") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        enrollment_no: $('#enrollment-no').val(),
                        syllabus_year: semester,
                        student_name: $('#student-name').val(),
                        course_name: $('#course-name').val(),
                        subjects: subjects,
                        theory_max_marks: theoryMax,
                        practical_max_marks: practicalMax,
                        theory_marks: theoryMarks,
                        practical_marks: practicalMarks,
                        total_marks: totalMarks,
                        result: results,
                        grade: grades,
                        grade_point: gradePoints,
                    },
                    success: function(res) {
                        successCount++;
                        card.find('.semester-status-badge').removeClass('bg-secondary bg-warning text-dark bg-danger').addClass('bg-info text-dark').text('Saved');
                        instNotifyMarksUpdated();
                        card.find('.card-header').css('background-color', '#fff3cd');
                        processNext(index + 1);
                    },
                    error: function(xhr) {
                        failCount++;
                        failReasons.push(semester + ': ' + (xhr.responseJSON?.message || 'Save failed'));
                        processNext(index + 1);
                    }
                });
            }

            processNext(0);
        });

        // ===== Submit All for Approval =====
        $(document).on('click', '#btn-submit-all-semesters', function() {
            if (!confirm('Submit all saved semesters for admin approval? This cannot be undone.')) return;
            var btn = $(this);
            var semCards = $('.semester-card');
            var progressBox = $('#bulk-action-progress');
            var total = semCards.length;
            var completed = 0;
            var successCount = 0;
            var failCount = 0;
            var failReasons = [];

            progressBox.show().html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-hourglass-split me-1"></i> Preparing to submit ' + total + ' semester(s)...</div>');
            $('#btn-save-all-semesters, #btn-submit-all-semesters').prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm me-1"></span>Submitting All...');

            function processNext(index) {
                if (index >= total) {
                    var msg = '<strong>Bulk Submit Complete:</strong> ' + successCount + ' submitted, ' + failCount + ' failed.';
                    var cls = failCount > 0 ? 'warning' : 'success';
                    if (failReasons.length > 0) {
                        msg += '<br><small>' + failReasons.join('<br>') + '</small>';
                    }
                    progressBox.html('<div class="alert alert-' + cls + ' fze py-2 mb-0">' + msg + '</div>');
                    $('#btn-save-all-semesters, #btn-submit-all-semesters').prop('disabled', false);
                    btn.html('<i class="bi bi-send me-1"></i> Send All for Approval');
                    setTimeout(function() { location.reload(); }, 3000);
                    return;
                }

                var card = $(semCards[index]);
                var semester = card.data('semester');
                var statusBadge = card.find('.semester-status-badge');
                var statusText = statusBadge.text().trim().toLowerCase();

                // Skip semesters already submitted/approved; everything else is
                // auto-saved from the current form values before submitting.
                if (statusText === 'approved' || statusText === 'submitted') {
                    progressBox.html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-hourglass-split me-1"></i> Skipping ' + semester + ' (already ' + statusText + ')... (' + (index+1) + '/' + total + ')</div>');
                    processNext(index + 1);
                    return;
                }

                progressBox.html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-hourglass-split me-1"></i> Saving & Submitting ' + semester + '... (' + (index+1) + '/' + total + ')</div>');

                // Collect CURRENT form values (unsaved edits included)
                var rows = card.find('tbody tr');
                var subjects = [], theoryMarks = [], practicalMarks = [], totalMarks = [];
                var results = [], grades = [], gradePoints = [], theoryMax = [], practicalMax = [];
                rows.each(function() {
                    var r = $(this);
                    var subj = r.find('.subject-name').val();
                    if (!subj) return;
                    subjects.push(subj);
                    theoryMax.push(r.find('.theory-max').val() || 0);
                    practicalMax.push(r.find('.practical-max').val() || 0);
                    theoryMarks.push(r.find('.theory-marks').val() || '');
                    practicalMarks.push(r.find('.practical-marks').val() || '');
                    totalMarks.push(r.find('.total-marks').val() || '');
                    results.push(r.find('.result-field').val() || '');
                    grades.push(r.find('.grade-field').val() || '');
                    gradePoints.push(r.find('.grade-point-field').val() || '');
                });

                // Step 1: save current marks, then submit for approval
                $.ajax({
                    url: '{{ route("institute-marksheet-semester-save") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        enrollment_no: $('#enrollment-no').val(),
                        syllabus_year: semester,
                        student_name: $('#student-name').val(),
                        course_name: $('#course-name').val(),
                        subjects: subjects,
                        theory_max_marks: theoryMax,
                        practical_max_marks: practicalMax,
                        theory_marks: theoryMarks,
                        practical_marks: practicalMarks,
                        total_marks: totalMarks,
                        result: results,
                        grade: grades,
                        grade_point: gradePoints,
                    },
                    success: function() {
                        $.ajax({
                            url: '{{ route("institute-marksheet-semester-submit") }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                enrollment_no: $('#enrollment-no').val(),
                                syllabus_year: semester,
                            },
                            success: function(res) {
                                successCount++;
                                card.find('.semester-status-badge').removeClass('bg-info text-dark bg-secondary bg-danger').addClass('bg-warning text-dark').text('Submitted');
                                instNotifyMarksUpdated();
                                processNext(index + 1);
                            },
                            error: function(xhr) {
                                failCount++;
                                var reason = semester + ': ' + (xhr.responseJSON?.message || 'Error');
                                failReasons.push(reason);
                                processNext(index + 1);
                            }
                        });
                    },
                    error: function(xhr) {
                        failCount++;
                        var reason = semester + ': save failed - ' + (xhr.responseJSON?.message || 'Error');
                        failReasons.push(reason);
                        processNext(index + 1);
                    }
                });
            }

            processNext(0);
        });

        // Original submit semester for approval — saves current marks first so any
        // unsaved edits are persisted before the semester is sent for approval.
        $(document).on('click', '.btn-submit-semester', function() {
            var btn = $(this);
            var semester = btn.data('semester');
            var card = btn.closest('.semester-card');
            var msgBox = card.find('[class^="semester-msg-"]');

            if (!confirm('Submit "' + semester + '" marks for admin approval? This cannot be undone.')) return;

            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving & Submitting...');

            // Collect the CURRENT form values (unsaved edits included)
            var rows = card.find('tbody tr');
            var subjects = [];
            var theoryMarks = [];
            var practicalMarks = [];
            var totalMarks = [];
            var results = [];
            var grades = [];
            var gradePoints = [];
            var theoryMax = [];
            var practicalMax = [];
            rows.each(function() {
                var r = $(this);
                var subj = r.find('.subject-name').val();
                if (!subj) return;
                subjects.push(subj);
                theoryMax.push(r.find('.theory-max').val() || 0);
                practicalMax.push(r.find('.practical-max').val() || 0);
                theoryMarks.push(r.find('.theory-marks').val() || '');
                practicalMarks.push(r.find('.practical-marks').val() || '');
                totalMarks.push(r.find('.total-marks').val() || '');
                results.push(r.find('.result-field').val() || '');
                grades.push(r.find('.grade-field').val() || '');
                gradePoints.push(r.find('.grade-point-field').val() || '');
            });

            // Step 1: save the current marks to the DB
            $.ajax({
                url: '{{ route("institute-marksheet-semester-save") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    enrollment_no: $('#enrollment-no').val(),
                    syllabus_year: semester,
                    student_name: $('#student-name').val(),
                    course_name: $('#course-name').val(),
                    subjects: subjects,
                    theory_max_marks: theoryMax,
                    practical_max_marks: practicalMax,
                    theory_marks: theoryMarks,
                    practical_marks: practicalMarks,
                    total_marks: totalMarks,
                    result: results,
                    grade: grades,
                    grade_point: gradePoints,
                },
                success: function() {
                    // Step 2: send for approval
                    $.ajax({
                        url: '{{ route("institute-marksheet-semester-submit") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            enrollment_no: $('#enrollment-no').val(),
                            syllabus_year: semester,
                        },
                        success: function(res) {
                            msgBox.html('<div class="alert alert-success alert-dismissible fade show fze py-2 mb-2"><strong>' + res.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                            card.find('.semester-status-badge').removeClass('bg-info text-dark bg-secondary bg-danger').addClass('bg-warning text-dark').text('Submitted');
                            instNotifyMarksUpdated();
                            card.find('.btn-save-semester, .btn-submit-semester').remove();
                            card.find('.card-body > .d-flex.gap-2.flex-wrap').append(
                                '<button class="btn btn-warning shadow-none px-4 py-2 fze text-capitalize" disabled><i class="bi bi-hourglass-split me-1"></i> Awaiting Admin Review</button>'
                            );
                        },
                        error: function(xhr) {
                            var msg = 'Error submitting marks.';
                            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                            msgBox.html('<div class="alert alert-danger alert-dismissible fade show fze py-2 mb-2"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                            btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i> Send for Approval');
                        }
                    });
                },
                error: function(xhr) {
                    var msg = 'Marks could not be saved before submit.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    msgBox.html('<div class="alert alert-danger alert-dismissible fade show fze py-2 mb-2"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i> Send for Approval');
                }
            });
        });
    });
    </script>
    @endsection
</x-DefaultLayout>
