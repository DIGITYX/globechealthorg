<div class="nav-institute-clg-students-view h-100">
    {{-- Persistent search bar (kept outside the re-rendered results so it never disappears during a reload) --}}
    <div class="card border-0 shadow bg-light mb-3" id="inst-clg-cert-searchbar" style="display:none;">
        <div class="card-body py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="fw-bold main-font fze mb-0 text-uppercase"><i class="bi bi-people-fill me-2"></i>Old Students</h6>
            <div class="input-group" style="max-width:340px;">
                <span class="input-group-text bg-white shadow-none fze"><i class="bi bi-search"></i></span>
                <input type="text" id="inst-clg-cert-search" class="form-control shadow-none fze main-font" placeholder="Search name / enrollment / course / cert no...">
                <span class="input-group-text bg-white shadow-none fze" id="inst-clg-cert-search-loading" style="display:none;"><span class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span></span>
            </div>
        </div>
    </div>
    <div id="inst-clg-cert-results">
        <div class="text-center fze py-5 text-muted" id="inst-clg-certificate-placeholder">
            <i class="bi bi-arrow-right-circle me-2"></i>Click "Old Students View" from the left menu to load data.
        </div>
    </div>
</div>

{{-- Institute: View Clg Certificate Student Details Modal (view-only) --}}
<div class="modal fade" id="instClgCertViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze fw-semibold text-white">
                    <i class="bi bi-person-lines-fill me-2"></i>Student Certificate Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 text-center mb-2">
                        <div id="inst-clg-cert-view-photo-container">
                            <img id="inst-clg-cert-view-photo" src="" alt="Profile" class="border shadow-sm" style="width:120px;height:120px;object-fit:cover;display:none;">
                            <i id="inst-clg-cert-view-photo-placeholder" class="bi bi-person-circle text-secondary" style="font-size:5rem;display:none;"></i>
                        </div>
                    </div>
                    <div class="col-12">
                        <h6 class="fw-bold mb-2 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};border-bottom:2px solid {{ brand('primary', '#7a0202') }};padding-bottom:5px;">
                            <i class="bi bi-person-badge me-1"></i>Personal Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1 fze"><strong>Student Name:</strong> <span id="inst-clg-cert-view-name"></span></p>
                                <p class="mb-1 fze"><strong>Father's Name:</strong> <span id="inst-clg-cert-view-father"></span></p>
                                <p class="mb-1 fze"><strong>Date of Birth:</strong> <span id="inst-clg-cert-view-dob"></span></p>
                                <p class="mb-1 fze"><strong>Result Status:</strong> <span id="inst-clg-cert-view-result-status"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1 fze"><strong>Enrollment No:</strong> <span id="inst-clg-cert-view-enrollment"></span></p>
                                <p class="mb-1 fze"><strong>Certificate No:</strong> <span id="inst-clg-cert-view-cert-no"></span></p>
                                <p class="mb-1 fze"><strong>Date of Issue:</strong> <span id="inst-clg-cert-view-date-issue"></span></p>
                                <p class="mb-1 fze"><strong>Grade:</strong> <span id="inst-clg-cert-view-grade"></span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <h6 class="fw-bold mb-2 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};border-bottom:2px solid {{ brand('primary', '#7a0202') }};padding-bottom:5px;">
                            <i class="bi bi-book me-1"></i>Course & Center Details
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Course:</strong> <span id="inst-clg-cert-view-course"></span></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Duration:</strong> <span id="inst-clg-cert-view-duration"></span></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1 fze"><strong>Exam Month:</strong> <span id="inst-clg-cert-view-exam-month"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1 fze"><strong>Center Name:</strong> <span id="inst-clg-cert-view-center"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1 fze"><strong>Center Code:</strong> <span id="inst-clg-cert-view-center-code"></span></p>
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
            var currentSearch = '';
            var apiUrl = '{{ route("institute-clg-certificates") }}';
            var baseUrl = '{{ asset("storage") }}/old_student/';
            var baseUrlNew = '{{ asset("storage") }}/old_student_new/';

            // ── Load data every time the "old students view" tab is opened ──
            // (fresh API call per click — no background polling)
            $(document).on('shown.bs.tab', '#v-pills-old-students-clg-tab', function() {
                setTimeout(function() { loadInstClgCertificatesPage(1, true); }, 100);
            });

            // ── AJAX Pagination ──
            $(document).on('click', '.inst-clg-cert-page-link', function() {
                var page = $(this).data('page');
                if (!page || $(this).parent().hasClass('disabled')) return;
                loadInstClgCertificatesPage(page);
            });

            // ── Debounced server-side search ──
            $(document).on('keyup', '#inst-clg-cert-search', function() {
                clearTimeout(window.__instClgCertSearchTimer);
                window.__instClgCertSearchTimer = setTimeout(function() {
                    loadInstClgCertificatesPage(1);
                }, 400);
            });

            function loadInstClgCertificatesPage(page, showFullSpinner) {
                var results = $('#inst-clg-cert-results');
                var searchInput = $('#inst-clg-cert-search').val();
                if (typeof searchInput !== 'undefined') { currentSearch = searchInput; }
                $('#inst-clg-cert-searchbar').show();

                // First load → full-area spinner. While typing/paging → keep the
                // current table visible and show a small spinner in the search box.
                if (showFullSpinner) {
                    results.html('<div class="text-center fze py-5"><div class="spinner-border text-primary me-2" role="status"></div>Loading...</div>');
                } else {
                    $('#inst-clg-cert-search-loading').show();
                    results.addClass('opacity-50');
                }

                $.ajax({
                    url: apiUrl,
                    type: 'GET',
                    data: { page: page, search: currentSearch },
                    success: function(response) {
                        if (response.data) {
                            renderInstClgCertificatesTable(response);
                        }
                    },
                    error: function() {
                        results.html('<div class="alert alert-danger fze text-center m-3"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</div>');
                    },
                    complete: function() {
                        $('#inst-clg-cert-search-loading').hide();
                        results.removeClass('opacity-50');
                    }
                });
            }

            function renderInstClgCertificatesTable(response) {
                var students = response.data || [];
                var currentPage = response.current_page;
                var lastPage = response.last_page;
                var total = response.total;
                var from = response.from;
                var to = response.to;

                var html = '<div class="card border-0 shadow bg-light"><div class="card-body">';
                html += '<div class="table-responsive">';
                html += '<table class="table table-bordered table-hover table-striped align-middle mb-0">';
                html += '<thead><tr>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:50px;">Sl. No.</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:110px;">Photo</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:130px;">Name</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:130px;">Father\'s Name</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:90px;">DOB</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:110px;">Enrollment</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:100px;">Course</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:110px;">Certificate No.</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:95px;">Date of Issue</th>';
                html += '<th class="fze text-capitalize main-font text-center" style="width:60px;">Action</th>';
                html += '</tr></thead><tbody>';

                if (students.length === 0) {
                    html += '<tr><td colspan="10" class="text-center fze text-muted py-4"><i class="bi bi-inbox me-2"></i>No records found.</td></tr>';
                } else {
                    $.each(students, function(i, s) {
                        var serial = from + i;
                        var profileHtml = s.profile_image
                            ? '<img src="' + baseUrl + s.profile_image + '" alt="Profile" class="border" style="width:90px;height:90px;object-fit:fill;" onerror="instClgFallbackImage(this, \'' + baseUrlNew + s.profile_image + '\')"><i class="bi bi-person-circle text-secondary" style="font-size:3rem;display:none;"></i>'
                            : '<i class="bi bi-person-circle text-secondary" style="font-size:3rem;"></i>';

                        html += '<tr>';
                        html += '<td class="fze text-center">' + serial + '</td>';
                        html += '<td class="fze text-center">' + profileHtml + '</td>';
                        html += '<td class="fze text-capitalize">' + (s.student_name || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + (s.father_name || '-') + '</td>';
                        html += '<td class="fze text-center">' + (s.dob || '-') + '</td>';
                        html += '<td class="fze text-center">' + (s.enrollment_no || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + (s.course || '-') + '</td>';
                        html += '<td class="fze text-center">' + (s.serial_no || '-') + '</td>';
                        html += '<td class="fze text-center">' + (s.date_of_issue || '-') + '</td>';
                        html += '<td class="fze text-center">';
                        html += '<button class="btn btn-sm btn-info fze inst-view-clg-certificate-btn"';
                        html += ' data-id="' + escAttr(s.id || '') + '"';
                        html += ' data-student-name="' + escAttr(s.student_name || '') + '"';
                        html += ' data-father-name="' + escAttr(s.father_name || '') + '"';
                        html += ' data-dob="' + escAttr(s.dob || '') + '"';
                        html += ' data-result-status="' + escAttr(s.result_status || '') + '"';
                        html += ' data-enrollment-no="' + escAttr(s.enrollment_no || '') + '"';
                        html += ' data-course="' + escAttr(s.course || '') + '"';
                        html += ' data-duration="' + escAttr(s.duration || '') + '"';
                        html += ' data-center-name="' + escAttr(s.center_name || '') + '"';
                        html += ' data-center-code="' + escAttr(s.center_code || '') + '"';
                        html += ' data-exam-month="' + escAttr(s.exam_month || '') + '"';
                        html += ' data-date-of-issue="' + escAttr(s.date_of_issue || '') + '"';
                        html += ' data-grade="' + escAttr(s.grade || '') + '"';
                        html += ' data-serial-no="' + escAttr(s.serial_no || '') + '"';
                        html += ' data-profile-image="' + escAttr(s.profile_image || '') + '"';
                        html += ' title="View Details">';
                        html += '<i class="bi bi-eye"></i></button>';
                        html += '</td></tr>';
                    });
                }

                html += '</tbody></table></div>';

                // Pagination footer with smart sliding window
                html += '<div class="d-flex justify-content-between align-items-center mt-3 px-2">';
                html += '<div class="fze text-muted">Showing ' + from + ' to ' + to + ' of ' + total + ' records</div>';
                html += '<nav><ul class="pagination pagination-sm mb-0">';

                // Prev button
                html += '<li class="page-item' + (currentPage <= 1 ? ' disabled' : '') + '">';
                html += '<a class="page-link fze inst-clg-cert-page-link" href="javascript:void(0)" data-page="' + (currentPage - 1) + '">&laquo; Prev</a></li>';

                // Smart sliding window
                var maxVisible = 7;
                var startP = Math.max(1, currentPage - Math.floor(maxVisible / 2));
                var endP = Math.min(lastPage, startP + maxVisible - 1);
                if (endP - startP < maxVisible - 1) {
                    startP = Math.max(1, endP - maxVisible + 1);
                }

                if (startP > 1) {
                    html += '<li class="page-item"><a class="page-link fze inst-clg-cert-page-link" href="javascript:void(0)" data-page="1">1</a></li>';
                    if (startP > 2) html += '<li class="page-item disabled"><span class="page-link fze">...</span></li>';
                }

                for (var p = startP; p <= endP; p++) {
                    html += '<li class="page-item' + (p === currentPage ? ' active' : '') + '">';
                    html += '<a class="page-link fze inst-clg-cert-page-link" href="javascript:void(0)" data-page="' + p + '">' + p + '</a></li>';
                }

                if (endP < lastPage) {
                    if (endP < lastPage - 1) html += '<li class="page-item disabled"><span class="page-link fze">...</span></li>';
                    html += '<li class="page-item"><a class="page-link fze inst-clg-cert-page-link" href="javascript:void(0)" data-page="' + lastPage + '">' + lastPage + '</a></li>';
                }

                // Next button
                html += '<li class="page-item' + (currentPage >= lastPage ? ' disabled' : '') + '">';
                html += '<a class="page-link fze inst-clg-cert-page-link" href="javascript:void(0)" data-page="' + (currentPage + 1) + '">Next &raquo;</a></li>';

                html += '</ul></nav></div></div></div>';

                $('#inst-clg-cert-results').html(html);
            }

            // ── View Clg Certificate Student Details (view-only) ──
            $(document).on('click', '.inst-view-clg-certificate-btn', function() {
                var btn = $(this);

                $('#inst-clg-cert-view-name').text(btn.data('student-name') || '-');
                $('#inst-clg-cert-view-father').text(btn.data('father-name') || '-');
                $('#inst-clg-cert-view-dob').text(btn.data('dob') || '-');
                $('#inst-clg-cert-view-result-status').text(btn.data('result-status') || '-');
                $('#inst-clg-cert-view-enrollment').text(btn.data('enrollment-no') || '-');
                $('#inst-clg-cert-view-cert-no').text(btn.data('serial-no') || '-');
                $('#inst-clg-cert-view-date-issue').text(btn.data('date-of-issue') || '-');
                $('#inst-clg-cert-view-grade').text(btn.data('grade') || '-');
                $('#inst-clg-cert-view-course').text(btn.data('course') || '-');
                $('#inst-clg-cert-view-duration').text(btn.data('duration') || '-');
                $('#inst-clg-cert-view-exam-month').text(btn.data('exam-month') || '-');
                $('#inst-clg-cert-view-center').text(btn.data('center-name') || '-');
                $('#inst-clg-cert-view-center-code').text(btn.data('center-code') || '-');

                // ── Profile Photo ──
                var profile = btn.data('profile-image');
                if (profile) {
                    var profileUrl = baseUrl + profile;
                    var fallbackUrl = baseUrlNew + profile;
                    $('#inst-clg-cert-view-photo').attr('src', profileUrl).show();
                    $('#inst-clg-cert-view-photo-placeholder').hide();
                    $('#inst-clg-cert-view-photo').off('error').on('error', function() {
                        var currentSrc = $(this).attr('src');
                        if (currentSrc.indexOf('old_student_new') === -1 && fallbackUrl) {
                            $(this).attr('src', fallbackUrl);
                        } else {
                            $(this).hide();
                            $('#inst-clg-cert-view-photo-placeholder').show();
                        }
                    });
                } else {
                    $('#inst-clg-cert-view-photo').hide();
                    $('#inst-clg-cert-view-photo-placeholder').show();
                }

                // Show modal using Bootstrap API (avoid double-backdrop bug)
                var modalEl = document.getElementById('instClgCertViewModal');
                if (modalEl) {
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    if (!modal) modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            });

            // Helper: fallback image - try old_student_new, then show placeholder
            window.instClgFallbackImage = function(img, fallbackSrc) {
                var currentSrc = $(img).attr('src');
                if (currentSrc.indexOf('old_student_new') === -1 && fallbackSrc) {
                    $(img).attr('src', fallbackSrc);
                } else {
                    $(img).hide();
                    $(img).next().show();
                }
            };

            // Helper: escape HTML attribute values
            function escAttr(str) {
                return String(str).replace(/&/g, '&amp;').replace(/\"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }
        });
    };
    initWhenReady();
})();
</script>
