<div class="nav-new-old-students-view h-100">
    <div class="text-center fze py-5 text-muted" id="clg-admission-old-placeholder">
        <i class="bi bi-arrow-right-circle me-2"></i>Click "Old Students View - New" from the left menu to load data.
    </div>
</div>

{{-- View Clg Admission Old Student Details Modal --}}
<div class="modal fade" id="viewClgAdmissionOldModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="background-color:#7a0202;">
                <h5 class="modal-title fze fw-semibold text-white">
                    <i class="bi bi-person-lines-fill me-2"></i>Student Full Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    {{-- Profile Photo --}}
                    <div class="col-12 text-center mb-2">
                        <div id="clg-admission-view-photo-container">
                            <img id="clg-admission-view-photo" src="" alt="Profile" class="border shadow-sm" style="width:120px;height:120px;object-fit:cover;display:none;">
                            <i id="clg-admission-view-photo-placeholder" class="bi bi-person-circle text-secondary" style="font-size:5rem;display:none;"></i>
                        </div>
                    </div>

                    {{-- Personal Information --}}
                    <div class="col-12">
                        <h6 class="fw-bold mb-2 text-capitalize" style="color:#7a0202;border-bottom:2px solid #7a0202;padding-bottom:5px;">
                            <i class="bi bi-person-badge me-1"></i>Personal Information
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Student Name:</strong> <span id="adm-view-name"></span></p>
                                <p class="mb-1 fze"><strong>Father's Name:</strong> <span id="adm-view-father"></span></p>
                                <p class="mb-1 fze"><strong>Mother's Name:</strong> <span id="adm-view-mother"></span></p>
                                <p class="mb-1 fze"><strong>Date of Birth:</strong> <span id="adm-view-dob"></span></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Gender:</strong> <span id="adm-view-gender"></span></p>
                                <p class="mb-1 fze"><strong>Caste:</strong> <span id="adm-view-caste"></span></p>
                                <p class="mb-1 fze"><strong>Religion:</strong> <span id="adm-view-religion"></span></p>
                                <p class="mb-1 fze"><strong>Nationality:</strong> <span id="adm-view-nationality"></span></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Aadhaar No:</strong> <span id="adm-view-aadhaar"></span></p>
                                <p class="mb-1 fze"><strong>Blood Group:</strong> <span id="adm-view-blood"></span></p>
                                <p class="mb-1 fze"><strong>Physically Challenged:</strong> <span id="adm-view-challenged"></span></p>
                                <p class="mb-1 fze"><strong>Qualification:</strong> <span id="adm-view-qualification"></span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Enrollment & Contact --}}
                    <div class="col-12">
                        <h6 class="fw-bold mb-2 text-capitalize" style="color:#7a0202;border-bottom:2px solid #7a0202;padding-bottom:5px;">
                            <i class="bi bi-info-circle me-1"></i>Enrollment & Contact
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Serial No:</strong> <span id="adm-view-serial"></span></p>
                                <p class="mb-1 fze"><strong>Enrollment No:</strong> <span id="adm-view-enrollment"></span></p>
                                <p class="mb-1 fze"><strong>Admission No:</strong> <span id="adm-view-admission-no"></span></p>
                                <p class="mb-1 fze"><strong>Admission Date:</strong> <span id="adm-view-admission-date"></span></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Mobile No:</strong> <span id="adm-view-mobile"></span></p>
                                <p class="mb-1 fze"><strong>Email:</strong> <span id="adm-view-email"></span></p>
                                <p class="mb-1 fze"><strong>WhatsApp No:</strong> <span id="adm-view-whatsapp"></span></p>
                                <p class="mb-1 fze"><strong>Father Mobile:</strong> <span id="adm-view-father-mobile"></span></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Certificate No:</strong> <span id="adm-view-cert-no"></span></p>
                                <p class="mb-1 fze"><strong>Certificate Date:</strong> <span id="adm-view-cert-date"></span></p>
                                <p class="mb-1 fze"><strong>Date of Issue:</strong> <span id="adm-view-date-issue"></span></p>
                                <p class="mb-1 fze"><strong>Grade:</strong> <span id="adm-view-grade"></span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Course & Center --}}
                    <div class="col-12">
                        <h6 class="fw-bold mb-2 text-capitalize" style="color:#7a0202;border-bottom:2px solid #7a0202;padding-bottom:5px;">
                            <i class="bi bi-book me-1"></i>Course & Center Details
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Department:</strong> <span id="adm-view-department"></span></p>
                                <p class="mb-1 fze"><strong>Course:</strong> <span id="adm-view-course"></span></p>
                                <p class="mb-1 fze"><strong>Session:</strong> <span id="adm-view-session"></span></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Duration:</strong> <span id="adm-view-duration"></span></p>
                                <p class="mb-1 fze"><strong>Months:</strong> <span id="adm-view-months"></span></p>
                                <p class="mb-1 fze"><strong>Exam Month:</strong> <span id="adm-view-exam-month"></span></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Center Name:</strong> <span id="adm-view-center"></span></p>
                                <p class="mb-1 fze"><strong>Center Code:</strong> <span id="adm-view-center-code"></span></p>
                                <p class="mb-1 fze"><strong>Result Status:</strong> <span id="adm-view-result-status"></span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Address --}}
                    <div class="col-12">
                        <h6 class="fw-bold mb-2 text-capitalize" style="color:#7a0202;border-bottom:2px solid #7a0202;padding-bottom:5px;">
                            <i class="bi bi-geo-alt me-1"></i>Address Details
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1 fze"><strong>Present Address:</strong> <span id="adm-view-present-addr"></span></p>
                                <p class="mb-1 fze"><strong>Present State:</strong> <span id="adm-view-present-state"></span></p>
                                <p class="mb-1 fze"><strong>Present Pin:</strong> <span id="adm-view-present-pin"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1 fze"><strong>Permanent Address:</strong> <span id="adm-view-permanent-addr"></span></p>
                                <p class="mb-1 fze"><strong>Permanent State:</strong> <span id="adm-view-permanent-state"></span></p>
                                <p class="mb-1 fze"><strong>Permanent Pin:</strong> <span id="adm-view-permanent-pin"></span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="col-12">
                        <h6 class="fw-bold mb-2 text-capitalize" style="color:#7a0202;border-bottom:2px solid #7a0202;padding-bottom:5px;">
                            <i class="bi bi-check-circle me-1"></i>Status
                        </h6>
                        <div class="row">
                            <div class="col-md-3">
                                <p class="mb-1 fze"><strong>Approved:</strong> <span id="adm-view-approved"></span></p>
                            </div>
                            <div class="col-md-3">
                                <p class="mb-1 fze"><strong>Rejected:</strong> <span id="adm-view-rejected"></span></p>
                            </div>
                            <div class="col-md-3">
                                <p class="mb-1 fze"><strong>Pending:</strong> <span id="adm-view-pending"></span></p>
                            </div>
                            <div class="col-md-3">
                                <p class="mb-1 fze"><strong>Status:</strong> <span id="adm-view-status"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var initWhenReady = function() {
        if (typeof jQuery === 'undefined') {
            setTimeout(initWhenReady, 50);
            return;
        }
        jQuery(document).ready(function($) {
            var dataLoaded = false;
            var apiUrl = '{{ route("admin-clg-admission-old") }}';
            var basePhotoUrl = '{{ asset("storage") }}/old_student/';
            var basePhotoUrlNew = '{{ asset("storage") }}/old_student_new/';

            // ── Load data when "old students view - new" nav is clicked ──
            $(document).on('click', '.nav-new-old-students', function() {
                if (!dataLoaded) {
                    dataLoaded = true;
                    setTimeout(function() { loadAdmissionsPage(1); }, 100);
                }
            });

            // ── AJAX Pagination ──
            $(document).on('click', '.adm-old-page-link', function() {
                var page = $(this).data('page');
                if (!page || $(this).parent().hasClass('disabled')) return;
                loadAdmissionsPage(page);
            });

            function loadAdmissionsPage(page) {
                var container = $('.nav-new-old-students-view');
                container.html('<div class="text-center fze py-5"><div class="spinner-border text-primary me-2" role="status"></div>Loading...</div>');

                $.ajax({
                    url: apiUrl,
                    type: 'GET',
                    data: { page: page },
                    success: function(response) {
                        if (response.data) {
                            renderAdmissionsTable(response);
                        }
                    },
                    error: function() {
                        container.html('<div class="alert alert-danger fze text-center m-3"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</div>');
                    }
                });
            }

            function renderAdmissionsTable(response) {
                var students = response.data || [];
                var currentPage = response.current_page;
                var lastPage = response.last_page;
                var total = response.total;
                var from = response.from;
                var to = response.to;

                var html = '<div class="card border-0 shadow bg-light"><div class="card-body">';
                html += '<h5 class="fw-bold main-font fze mb-3 text-uppercase"><i class="bi bi-people-fill me-2"></i>Old Students (clg_admission_old)</h5>';
                html += '<div class="table-responsive">';
                html += '<table class="table table-bordered table-hover table-striped align-middle mb-0">';
                html += '<thead><tr>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:50px;">Sl. No.</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:100px;">Photo</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:140px;">Name</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:140px;">Father\'s Name</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:90px;">DOB</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:120px;">Enrollment</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:100px;">Course</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:80px;">Session</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:80px;">Month</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:70px;">Action</th>';
                html += '</tr></thead><tbody>';

                if (students.length === 0) {
                    html += '<tr><td colspan="10" class="text-center fze text-muted py-4"><i class="bi bi-inbox me-2"></i>No records found.</td></tr>';
                } else {
                    $.each(students, function(i, s) {
                        var serial = from + i;
                        var studentName = s.student_name || s.name || '-';
                        var fatherName = s.father_name || '-';
                        var enrollment = s.enrollment_number || '-';
                        var profileImage = s.profile_image || s.profile || null;

                        var photoHtml = profileImage
                            ? '<img src="' + basePhotoUrl + profileImage + '" alt="Photo" class="border" style="width:80px;height:80px;object-fit:cover;" onerror="fallbackAdmissionImage(this, \'' + basePhotoUrlNew + profileImage + '\')"><i class="bi bi-person-circle text-secondary" style="font-size:2.5rem;display:none;"></i>'
                            : '<i class="bi bi-person-circle text-secondary" style="font-size:2.5rem;"></i>';

                        html += '<tr>';
                        html += '<td class="fze text-center">' + serial + '</td>';
                        html += '<td class="fze text-center">' + photoHtml + '</td>';
                        html += '<td class="fze text-capitalize">' + escHtml(studentName) + '</td>';
                        html += '<td class="fze text-capitalize">' + escHtml(fatherName) + '</td>';
                        html += '<td class="fze text-center">' + (s.dob || '-') + '</td>';
                        html += '<td class="fze text-center">' + escHtml(enrollment) + '</td>';
                        html += '<td class="fze text-capitalize">' + escHtml(s.courseName || s.course || '-') + '</td>';
                        html += '<td class="fze text-center">' + escHtml(s.session || s.session_session || '-') + '</td>';
                        html += '<td class="fze text-center">' + escHtml(s.months || '-') + '</td>';
                        html += '<td class="fze text-center">';
                        html += '<button class="btn btn-sm btn-info fze view-admission-old-btn"';
                        html += ' data-id="' + escAttr(s.id || '') + '"';
                        html += ' data-serial="' + escAttr(s.serial_no || '') + '"';
                        html += ' data-student-name="' + escAttr(studentName) + '"';
                        html += ' data-father-name="' + escAttr(fatherName) + '"';
                        html += ' data-mother-name="' + escAttr(s.mother_name || '') + '"';
                        html += ' data-dob="' + escAttr(s.dob || '') + '"';
                        html += ' data-gender="' + escAttr(s.gender || '') + '"';
                        html += ' data-caste="' + escAttr(s.caste || '') + '"';
                        html += ' data-religion="' + escAttr(s.religion || '') + '"';
                        html += ' data-nationality="' + escAttr(s.nationality || '') + '"';
                        html += ' data-aadhaar="' + escAttr(s.aadhaar_number || '') + '"';
                        html += ' data-blood="' + escAttr(s.blood || '') + '"';
                        html += ' data-challenged="' + escAttr(s.challenged || '') + '"';
                        html += ' data-qualification="' + escAttr(s.qualification || '') + '"';
                        html += ' data-enrollment="' + escAttr(enrollment) + '"';
                        html += ' data-admission-no="' + escAttr(s.admission_no || '') + '"';
                        html += ' data-admission-date="' + escAttr(s.admission_date || '') + '"';
                        html += ' data-mobile="' + escAttr(s.mobile_no || '') + '"';
                        html += ' data-email="' + escAttr(s.email_id || '') + '"';
                        html += ' data-whatsapp="' + escAttr(s.whatsapp_no || '') + '"';
                        html += ' data-father-mobile="' + escAttr(s.father_mobile || '') + '"';
                        html += ' data-cert-no="' + escAttr(s.certificate_no || s.certificate_serial_no || '') + '"';
                        html += ' data-cert-date="' + escAttr(s.certificate_date || '') + '"';
                        html += ' data-date-issue="' + escAttr(s.certificate_exam || '') + '"';
                        html += ' data-grade="' + escAttr(s.grade || '') + '"';
                        html += ' data-department="' + escAttr(s.departmentName || s.department || '') + '"';
                        html += ' data-course="' + escAttr(s.courseName || s.course || '') + '"';
                        html += ' data-session="' + escAttr(s.session || s.session_session || '') + '"';
                        html += ' data-duration="' + escAttr(s.duration || '') + '"';
                        html += ' data-months="' + escAttr(s.months || '') + '"';
                        html += ' data-exam-month="' + escAttr(s.exam_month || '') + '"';
                        html += ' data-center="' + escAttr(s.center_name || s.center || '') + '"';
                        html += ' data-center-code="' + escAttr(s.center_code || '') + '"';
                        html += ' data-result-status="' + escAttr(s.result_status || '') + '"';
                        html += ' data-present-addr="' + escAttr(s.present_address || '') + '"';
                        html += ' data-present-state="' + escAttr(s.present_state || '') + '"';
                        html += ' data-present-pin="' + escAttr(s.present_pin_code || '') + '"';
                        html += ' data-permanent-addr="' + escAttr(s.permanent_address || '') + '"';
                        html += ' data-permanent-state="' + escAttr(s.permanent_state || '') + '"';
                        html += ' data-permanent-pin="' + escAttr(s.permanent_pin_code || '') + '"';
                        html += ' data-approved="' + escAttr(s.approved || '') + '"';
                        html += ' data-rejected="' + escAttr(s.rejected || '') + '"';
                        html += ' data-pending="' + escAttr(s.pending || '') + '"';
                        html += ' data-status="' + escAttr(s.status || '') + '"';
                        html += ' data-profile-image="' + escAttr(profileImage || '') + '"';
                        html += ' title="View Details">';
                        html += '<i class="bi bi-eye"></i></button>';
                        html += '</td></tr>';
                    });
                }

                html += '</tbody></table></div>';

                // Pagination footer
                html += '<div class="d-flex justify-content-between align-items-center mt-3 px-2">';
                html += '<div class="fze text-muted">Showing ' + from + ' to ' + to + ' of ' + total + ' records</div>';
                html += '<nav><ul class="pagination pagination-sm mb-0">';

                // Prev button
                html += '<li class="page-item' + (currentPage <= 1 ? ' disabled' : '') + '">';
                html += '<a class="page-link fze adm-old-page-link" href="javascript:void(0)" data-page="' + (currentPage - 1) + '">&laquo; Prev</a></li>';

                // Smart sliding window
                var maxVisible = 7;
                var startP = Math.max(1, currentPage - Math.floor(maxVisible / 2));
                var endP = Math.min(lastPage, startP + maxVisible - 1);
                if (endP - startP < maxVisible - 1) {
                    startP = Math.max(1, endP - maxVisible + 1);
                }

                if (startP > 1) {
                    html += '<li class="page-item"><a class="page-link fze adm-old-page-link" href="javascript:void(0)" data-page="1">1</a></li>';
                    if (startP > 2) html += '<li class="page-item disabled"><span class="page-link fze">...</span></li>';
                }

                for (var p = startP; p <= endP; p++) {
                    html += '<li class="page-item' + (p === currentPage ? ' active' : '') + '">';
                    html += '<a class="page-link fze adm-old-page-link" href="javascript:void(0)" data-page="' + p + '">' + p + '</a></li>';
                }

                if (endP < lastPage) {
                    if (endP < lastPage - 1) html += '<li class="page-item disabled"><span class="page-link fze">...</span></li>';
                    html += '<li class="page-item"><a class="page-link fze adm-old-page-link" href="javascript:void(0)" data-page="' + lastPage + '">' + lastPage + '</a></li>';
                }

                // Next button
                html += '<li class="page-item' + (currentPage >= lastPage ? ' disabled' : '') + '">';
                html += '<a class="page-link fze adm-old-page-link" href="javascript:void(0)" data-page="' + (currentPage + 1) + '">Next &raquo;</a></li>';

                html += '</ul></nav></div></div></div>';

                $('.nav-new-old-students-view').html(html);
            }

            // ── View Student Details ──
            $(document).on('click', '.view-admission-old-btn', function() {
                var btn = $(this);

                // Personal
                $('#adm-view-name').text(btn.data('student-name') || '-');
                $('#adm-view-father').text(btn.data('father-name') || '-');
                $('#adm-view-mother').text(btn.data('mother-name') || '-');
                $('#adm-view-dob').text(btn.data('dob') || '-');
                $('#adm-view-gender').text(btn.data('gender') || '-');
                $('#adm-view-caste').text(btn.data('caste') || '-');
                $('#adm-view-religion').text(btn.data('religion') || '-');
                $('#adm-view-nationality').text(btn.data('nationality') || '-');
                $('#adm-view-aadhaar').text(btn.data('aadhaar') || '-');
                $('#adm-view-blood').text(btn.data('blood') || '-');
                $('#adm-view-challenged').text(btn.data('challenged') || '-');
                $('#adm-view-qualification').text(btn.data('qualification') || '-');

                // Enrollment & Contact
                $('#adm-view-serial').text(btn.data('serial') || '-');
                $('#adm-view-enrollment').text(btn.data('enrollment') || '-');
                $('#adm-view-admission-no').text(btn.data('admission-no') || '-');
                $('#adm-view-admission-date').text(btn.data('admission-date') || '-');
                $('#adm-view-mobile').text(btn.data('mobile') || '-');
                $('#adm-view-email').text(btn.data('email') || '-');
                $('#adm-view-whatsapp').text(btn.data('whatsapp') || '-');
                $('#adm-view-father-mobile').text(btn.data('father-mobile') || '-');
                $('#adm-view-cert-no').text(btn.data('cert-no') || '-');
                $('#adm-view-cert-date').text(btn.data('cert-date') || '-');
                $('#adm-view-date-issue').text(btn.data('date-issue') || '-');
                $('#adm-view-grade').text(btn.data('grade') || '-');

                // Course & Center
                $('#adm-view-department').text(btn.data('department') || '-');
                $('#adm-view-course').text(btn.data('course') || '-');
                $('#adm-view-session').text(btn.data('session') || '-');
                $('#adm-view-duration').text(btn.data('duration') || '-');
                $('#adm-view-months').text(btn.data('months') || '-');
                $('#adm-view-exam-month').text(btn.data('exam-month') || '-');
                $('#adm-view-center').text(btn.data('center') || '-');
                $('#adm-view-center-code').text(btn.data('center-code') || '-');
                $('#adm-view-result-status').text(btn.data('result-status') || '-');

                // Address
                $('#adm-view-present-addr').text(btn.data('present-addr') || '-');
                $('#adm-view-present-state').text(btn.data('present-state') || '-');
                $('#adm-view-present-pin').text(btn.data('present-pin') || '-');
                $('#adm-view-permanent-addr').text(btn.data('permanent-addr') || '-');
                $('#adm-view-permanent-state').text(btn.data('permanent-state') || '-');
                $('#adm-view-permanent-pin').text(btn.data('permanent-pin') || '-');

                // Status
                $('#adm-view-approved').text(btn.data('approved') !== undefined && btn.data('approved') !== '' ? btn.data('approved') : '-');
                $('#adm-view-rejected').text(btn.data('rejected') !== undefined && btn.data('rejected') !== '' ? btn.data('rejected') : '-');
                $('#adm-view-pending').text(btn.data('pending') !== undefined && btn.data('pending') !== '' ? btn.data('pending') : '-');
                $('#adm-view-status').text(btn.data('status') !== undefined && btn.data('status') !== '' ? btn.data('status') : '-');

                // Profile Photo
                var profile = btn.data('profile-image');
                if (profile) {
                    var profileUrl = basePhotoUrl + profile;
                    var fallbackUrl = basePhotoUrlNew + profile;
                    $('#clg-admission-view-photo').attr('src', profileUrl).show();
                    $('#clg-admission-view-photo-placeholder').hide();
                    $('#clg-admission-view-photo').off('error').on('error', function() {
                        var currentSrc = $(this).attr('src');
                        if (currentSrc.indexOf('old_student_new') === -1 && fallbackUrl) {
                            $(this).attr('src', fallbackUrl);
                        } else {
                            $(this).hide();
                            $('#clg-admission-view-photo-placeholder').show();
                        }
                    });
                } else {
                    $('#clg-admission-view-photo').hide();
                    $('#clg-admission-view-photo-placeholder').show();
                }

                // Show modal
                var modalEl = document.getElementById('viewClgAdmissionOldModal');
                if (modalEl) {
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (!modal) modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            });

            // Helper: fallback image - try old_student_new, then show placeholder
            function fallbackAdmissionImage(img, fallbackSrc) {
                var currentSrc = $(img).attr('src');
                if (currentSrc.indexOf('old_student_new') === -1 && fallbackSrc) {
                    $(img).attr('src', fallbackSrc);
                } else {
                    $(img).hide();
                    $(img).next().show();
                }
            }

            // Helper: escape HTML for display
            function escHtml(str) {
                return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            // Helper: escape HTML attribute values
            function escAttr(str) {
                return String(str).replace(/&/g, '&amp;').replace(/\"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }
        });
    };
    initWhenReady();
})();
</script>
