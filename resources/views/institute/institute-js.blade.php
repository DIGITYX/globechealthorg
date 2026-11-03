<style>
    /* Consistent search box across all old-student DataTables in the institute panel */
    .dataTables_filter { margin-bottom: .5rem; }
    .dataTables_filter label { font-size: .8125rem; color: #6c757d; }
    .dataTables_filter input {
        display: inline-block; width: 220px; margin-left: .35rem;
        padding: .375rem .75rem; font-size: .8125rem; font-weight: 400; line-height: 1.5;
        color: #212529; background-color: #fff; border: 1px solid #ced4da; border-radius: .375rem;
    }
    .dataTables_filter input:focus { border-color: #7a0202; box-shadow: 0 0 0 .2rem rgba(122, 2, 2, .12); outline: 0; }
</style>
<script>
    // Global toast helper (declared at top-level scope so all blocks — inside and
    // outside $(document).ready — can use it). Pops the maroon #liveToast at the
    // bottom-right of the page so submit results are visible even when the form
    // itself is scrolled out of view.
    function showLiveToast(type, heading, message) {
        const toastEl = document.getElementById('liveToast');
        if (!toastEl) {
            console.warn('liveToast element not found');
            return;
        }
        const headingEl = toastEl.querySelector('.heading-toast');
        const bodyEl = toastEl.querySelector('.toast-body');
        if (headingEl) headingEl.textContent = heading;
        if (bodyEl) bodyEl.textContent = message;
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    // Double-submit guard for admission forms. A slow upload + repeated clicks
    // used to send the same student 2-3 times in parallel. Call
    // beginAdmissionSubmit(form) right before the AJAX request (returns false
    // when a request from this form is already running) and
    // endAdmissionSubmit(form) in the request's `complete` callback.
    function beginAdmissionSubmit(form) {
        const $form = $(form);
        if ($form.data('submitting')) {
            return false;
        }
        $form.data('submitting', true);
        $form.find('[type="submit"]').each(function() {
            const $btn = $(this);
            // Remember the prior state — other checks (e.g. seat availability)
            // may already have disabled the button on purpose.
            $btn.data('original-html', $btn.html())
                .data('was-disabled', $btn.prop('disabled'))
                .prop('disabled', true);
            if ($btn.is('button')) {
                $btn.html('<span class="spinner-border spinner-border-sm me-1"></span>Submitting...');
            }
        });
        return true;
    }

    function endAdmissionSubmit(form) {
        const $form = $(form);
        $form.data('submitting', false);
        $form.find('[type="submit"]').each(function() {
            const $btn = $(this);
            $btn.prop('disabled', !!$btn.data('was-disabled'));
            if ($btn.is('button') && $btn.data('original-html') !== undefined) {
                $btn.html($btn.data('original-html'));
            }
        });
    }

    // Show the document already on record next to an edit-modal file input
    // (empty path hides the line). The input itself stays optional: leaving it
    // empty keeps the stored file, so each document updates independently.
    function instS226ShowCurrentDoc(selector, path) {
        if (path) {
            $(selector).html('Current: <a href="/storage/' + path + '" target="_blank" class="text-decoration-none"><i class="bi bi-eye me-1"></i>View</a>').show();
        } else {
            $(selector).hide();
        }
    }

    // Make sure a select can SHOW a value that is stored on the record even when
    // the option list no longer offers it — a session that was deactivated, a
    // course/department removed from the master list, or a batch month that is
    // not part of the current schedule. Without this the select silently falls
    // back to its placeholder: the record looks "unselected", a save would send
    // an empty value for a field that IS set in the database, and the create-side
    // required check then refuses the save with "... is required".
    function instEnsureSelectOption(selector, value) {
        var v = (value === null || value === undefined) ? '' : String(value);
        if (v.trim() === '') return;
        var $sel = $(selector);
        var found = false;
        $sel.find('option').each(function () {
            if (String(this.value) === v) { found = true; return false; }
        });
        if (!found) {
            $sel.append($('<option></option>').attr('value', v).text(v));
        }
    }

    // ── Admission supporting documents ───────────────────────────────────────
    // A category other than "Unreversed" needs its certificate, and a physically
    // challenged student needs the disability certificate. The upload only
    // appears — and only becomes required — when the answer calls for it. Both are
    // PDF, max 300KB; the server enforces the same rule.
    function initAdmissionDocuments(prefix) {
        var $category = $('#' + prefix + '-caste');
        var $challenged = $('#' + prefix + '-physicallychallenged');
        if (!$category.length && !$challenged.length) return;

        function toggle(wrapperId, inputId, show) {
            var $wrapper = $('#' + wrapperId);
            var $input = $('#' + inputId);
            $wrapper.toggle(!!show);
            if (show) {
                $input.attr('required', 'required');
            } else {
                $input.removeAttr('required').val('');
            }
        }

        function sync() {
            toggle(prefix + '-category-document-wrapper', prefix + '-category-document',
                   !!$category.val() && $category.val() !== 'Unreversed');
            toggle(prefix + '-disability-document-wrapper', prefix + '-disability-document',
                   $challenged.val() === 'Yes');
        }

        $(document).off('change.admissionDocs-' + prefix, '#' + prefix + '-caste, #' + prefix + '-physicallychallenged')
            .on('change.admissionDocs-' + prefix, '#' + prefix + '-caste, #' + prefix + '-physicallychallenged', sync);

        // A saved form is reset: the selects clear without firing change, so the
        // uploads are re-synced right after the reset.
        $(document).off('reset.admissionDocs-' + prefix, 'form:has(#' + prefix + '-caste)')
            .on('reset.admissionDocs-' + prefix, 'form:has(#' + prefix + '-caste)', function () { setTimeout(sync, 0); });

        sync();
    }

    $(document).ready(function() {
        // Never serve a cached AJAX GET in the institute panel — application
        // pending/approved lists and marks tables must always reflect the current
        // DB state after form submit / admin decisions (fixes stale rows until
        // a manual page refresh).
        $.ajaxSetup({ cache: false });

        // Mobile & Aadhaar inputs — digits only, capped at 10 / 12 digits
        // (works across all admission forms: new, old, 22-26).
        $(document).on('input', '#applicant-mobile-no, #old-mobile-number, #s226-mobile-number', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
        $(document).on('input', '#applicant-aadhaar-no, #old-aadhaar-no, #s226-aadhaar-no', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 12);
        });

        $('.online-application-view-data .col-md-9 .personal-details-form').siblings().hide();

        function studentapplicationBody(StudentListLi, StudentListViewForm) {
            $(StudentListLi).on('click', function() {
                $(StudentListViewForm).siblings().hide();
                $(StudentListViewForm).show();
                $(this).addClass('student-application-list').siblings().removeClass('student-application-list');
            });
        }

        studentapplicationBody('.online-application-view-data .list-group .personal-details-li', '.online-application-view-data .personal-details-form');
        studentapplicationBody('.online-application-view-data .list-group .academic-details-li', '.online-application-view-data .academic-details-form');
        
        function renderInstituteStudentApplications(status, students) {
            var $tbody = $('#inst-' + status + '-tbody');
            var colspan = (status === 'pending') ? 9 : (status === 'rejected') ? 9 : 9;

            if (!students.length) {
                var emptyMessage = status === 'pending'
                    ? 'No pending applications.'
                    : (status === 'approved' ? 'No approved applications.' : 'No rejected applications.');
                $tbody.html('<tr><td colspan="' + colspan + '" class="text-center fze text-muted py-3">' + emptyMessage + '</td></tr>');
                return;
            }

            var rows = '';
            students.forEach(function(student, index) {
                var name = [student.applicant_first_name, student.applicant_last_name].filter(Boolean).join(' ') || '-';
                var course = student.applicant_course || '-';
                var session = student.applicant_course_session || '-';
                var statusLabel = status.charAt(0).toUpperCase() + status.slice(1);
                var statusClass = status === 'approved' ? 'bg-success' : (status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark');
                rows += '<tr>';
                rows += '<td class="fze">' + (index + 1) + '</td>';
                rows += '<td class="fze">' + (student.application_no || '-') + '</td>';
                if (status !== 'pending') {
                    rows += '<td class="fze">' + (student.applicant_enrollment_no || '-') + '</td>';
                }
                rows += '<td class="fze text-capitalize">' + name + (student.is_online ? ' <span class="badge bg-info" style="font-size:0.6em;">online</span>' : '') + '</td>';
                rows += '<td class="fze text-capitalize">' + course + '</td>';
                if (status === 'pending') {
                    rows += '<td class="fze text-center">' + (student.course_duration || '-') + '</td>';
                }
                rows += '<td class="fze">' + session + '</td>';
                if (status !== 'rejected') {
                    rows += '<td class="fze">' + (student.applicant_course_year || '-') + '</td>';
                }
                rows += '<td class="fze">' + (student.applicant_course_month || '-') + '</td>';
                if (status === 'rejected') {
                    rows += '<td class="fze">' + (student.rejected_reason || '-') + '</td>';
                }
                // Action buttons for pending, approved and rejected
                if (status === 'pending' || status === 'rejected') {
                    rows += '<td class="fze text-center">';
                    rows += '<div class="d-flex justify-content-center align-items-center gap-1">';
                    // View button
                    rows += '<button class="btn btn-sm inst-view-std-btn" data-id="' + student.id + '" data-enrollment="' + (student.applicant_enrollment_no || '') + '" data-application="' + (student.application_no || '') + '" title="View Details" style="background-color:#7a0202; color:white;" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'"><i class="bi bi-eye"></i></button>';
                    // ID Card button (for approved students)
                    if (student.status === 'approved') {
                        rows += '<a href="{{ url("institute/id-card") }}/' + student.applicant_enrollment_no + '" target="_blank" style="background-color:#7a0202; color:white; margin-left:4px;" class="btn btn-sm" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'" title="View ID Card"><i class="bi bi-person-vcard"></i></a>';
                    }

                    // Edit button (pending or rejected → resubmission)
                    rows += '<button class="btn btn-sm btn-primary inst-edit-std-btn" data-id="' + student.id + '" data-enrollment="' + (student.applicant_enrollment_no || '') + '" title="' + (status === 'rejected' ? 'Edit & Resubmit' : 'Edit Application') + '"><i class="bi bi-pencil-square"></i></button>';
                    rows += '</div>';
                    rows += '</td>';
                } else if (status === 'approved') {
                    rows += '<td class="fze text-center">';
                    rows += '<div class="d-flex justify-content-center align-items-center gap-1">';
                    // View button only
                    rows += '<button class="btn btn-sm inst-view-std-btn" data-id="' + student.id + '" data-enrollment="' + (student.applicant_enrollment_no || '') + '" data-application="' + (student.application_no || '') + '" title="View Details" style="background-color:#7a0202; color:white;" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'"><i class="bi bi-eye"></i></button>';
                    rows += '</div>';
                    rows += '</td>';
                }
                rows += '</tr>';
            });

            $tbody.html(rows);
        }

        function loadInstituteStudentApplications() {
            // Background tabs must not poll — each request opens a MySQL connection
            // and hammered the shared-hosting max_connections_per_hour quota.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-my-students') }}",
                method: 'GET',
                dataType: 'json',
                cache: false, // never serve a stale list after an add / resubmit
                success: function(data) {
                    var students = Array.isArray(data) ? data : [];
                    var pending = students.filter(function(student) {
                        return student.status === 'pending' || student.status === null || student.status === '';
                    });
                    var approved = students.filter(function(student) { return student.status === 'approved'; });
                    var rejected = students.filter(function(student) {
                        return student.status === 'rejected' || student.status === 'reject';
                    });

                    $('#inst-pending-count').text(pending.length);
                    $('#inst-approved-count').text(approved.length);
                    $('#inst-rejected-count').text(rejected.length);

                    renderInstituteStudentApplications('pending', pending);
                    renderInstituteStudentApplications('approved', approved);
                    renderInstituteStudentApplications('rejected', rejected);
                },
                error: function() {
                    $('#inst-pending-count').text('0');
                    $('#inst-approved-count').text('0');
                    $('#inst-rejected-count').text('0');
                    $('#inst-pending-tbody').html('<tr><td colspan="9" class="text-center fze text-danger py-3">Failed to load applications.</td></tr>');
                    $('#inst-approved-tbody').html('<tr><td colspan="9" class="text-center fze text-danger py-3">Failed to load applications.</td></tr>');
                    $('#inst-rejected-tbody').html('<tr><td colspan="9" class="text-center fze text-danger py-3">Failed to load applications.</td></tr>');
                }
            });
        }

        // Fetch fresh data every time the tab is opened — no background polling
        // (each poll opened a MySQL connection and hit the shared-hosting
        // max_connections_per_hour quota).
        $('#v-pills-student-applications-tab').on('shown.bs.tab', function() {
            loadInstituteStudentApplications();
        });

        loadInstituteStudentApplications();

        // Load dashboard widgets (wallet balance + amount due)
        function loadDashboardWidgets() {
            // Fetch wallet balance
            $.get('{{ route("institute-wallet-dashboard") }}', function(walletData) {
                if (walletData && walletData.balance !== undefined) {
                    $('#dashboard-wallet-balance').text('₹' + parseFloat(walletData.balance).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                }
            }).fail(function() {
                console.error('Failed to load wallet balance');
            });

            // Fetch amount due (total debited + pending uncut fees)
            $.get('{{ route("institute-dashboard-amount-due") }}', function(dueData) {
                if (dueData && dueData.amount_due !== undefined) {
                    var amount = parseFloat(dueData.amount_due);
                    if (amount > 0) {
                        $('#dashboard-amount-due').text('₹' + amount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                        $('#dashboard-amount-due').css('color', '#dc3545');
                    } else {
                        $('#dashboard-amount-due').text('₹0');
                        $('#dashboard-amount-due').css('color', '#198754');
                    }
                }
            }).fail(function() {
                console.error('Failed to load amount due');
                $('#dashboard-amount-due').text('₹0');
            });
        }

        loadDashboardWidgets();

        // ─── Old Student Applications (pending/approved/rejected) ───────
        // Paginate old-student tables to 10 rows per page (destroy + re-init so it
        // works for AJAX-filled tbody tables as well as server-rendered ones).
        // Exposed on window so callers in outer (top-level) scopes can use it too.
        window.paginateOldTables = function() {
            $(document).find('table.old-application-student-table, table.old-admin-application-table').each(function() {
                var $t = $(this);
                if ($.fn.DataTable.isDataTable($t[0])) { $t.DataTable().destroy(); }
                if ($t.find('tbody tr').length && $t.find('tbody tr:first td').length > 1) {
                    $t.DataTable({ pageLength: 10, ordering: false, lengthChange: false });
                }
            });
        }
        $(document).ready(paginateOldTables);
        $(document).on('click', '#v-pills-old-result-tab, #v-pills-old-student-marks-entry-tab, #v-pills-old-student-admission-tab, #v-pills-old-students-clg-tab, #v-pills-old-marksheet-review-tab, #v-pills-student-226-marks-entry-tab, #v-pills-student-226-result-tab', function() {
            setTimeout(paginateOldTables, 100);
        });

        // Legacy image fallback: some imported photos live under old_student_new/
        window.oldStuImgFallback = function(img, filename) {
            if (!img.dataset.fb) {
                img.dataset.fb = '1';
                img.src = '/storage/old_student_new/' + filename;
            } else {
                img.style.display = 'none';
            }
        };
        // Legacy files (images/docs) are bare filenames stored in old_student/;
        // new ones carry a studentdetails/ prefix and live directly under storage/.
        window.oldStuFileUrl = function(file) {
            if (!file) return '';
            return String(file).indexOf('studentdetails/') === 0 ? '/storage/' + file : '/storage/old_student/' + file;
        };

        function renderInstituteOldStudentApplications(status, students) {
            let $tbody = $('#inst-old-' + status + '-tbody');
            let colspan = status === 'approved' ? 11 : (status === 'pending' ? 9 : 9);
            let tableEl = $tbody.closest('table')[0];

            // Destroy any existing DataTable on this table BEFORE replacing the rows.
            // DataTables' destroy() restores the rows it cached at init time, so if we
            // replace the tbody first and let paginateOldTables() destroy afterwards it
            // wipes the fresh data — that was why the count updated but the table kept
            // showing stale rows (old rejected row lingering / new pending row missing)
            // until a manual page refresh.
            if (tableEl && $.fn.DataTable.isDataTable(tableEl)) { $(tableEl).DataTable().destroy(); }

            if (!students.length) {
                let msg = status === 'pending' ? 'No pending old student applications.' :
                          (status === 'approved' ? 'No approved old student applications.' : 'No rejected old student applications.');
                $tbody.html('<tr><td colspan="' + colspan + '" class="text-center fze text-muted py-3">' + msg + '</td></tr>');
                paginateOldTables(); // colspan guard skips re-init for the 1-cell empty row
                return;
            }

            let rows = '';
            students.forEach(function(s, i) {
                var _oldName = (s.old_name || '-');
                if (status === 'approved' && s.legacy_clg_admission_id) {
                    _oldName += ' <span class="badge bg-dark text-white fze ms-1" title="Imported old student">Old</span>';
                }

                if (status === 'approved') {
                    // ── Approved layout matches admin: # Photo Name Father DOB Enrollment Course Session Month Action ──
                    var photoHtml = '';
                    if (s.old_profile_img) {
                        if (String(s.old_profile_img).indexOf('studentdetails/') === 0) {
                            photoHtml = '<img src="/storage/' + s.old_profile_img + '" alt="Photo" class="border" style="width:50px;height:50px;object-fit:cover;" onerror="this.style.display=\'none\';">';
                        } else {
                            photoHtml = '<img src="/storage/old_student/' + s.old_profile_img + '" alt="Photo" class="border" style="width:50px;height:50px;object-fit:cover;" onerror="oldStuImgFallback(this, \'' + s.old_profile_img + '\')">';
                        }
                    } else {
                        photoHtml = '<i class="bi bi-person-circle text-secondary" style="font-size:2.2rem;"></i>';
                    }
                    rows += '<tr>';
                    rows += '<td class="fze text-center">' + (i + 1) + '</td>';
                    rows += '<td class="fze text-center">' + photoHtml + '</td>';
                    rows += '<td class="fze text-capitalize">' + _oldName + '</td>';
                    rows += '<td class="fze text-capitalize">' + (s.old_fathername || '-') + '</td>';
                    rows += '<td class="fze text-center">' + (s.old_dob || '-') + '</td>';
                    rows += '<td class="fze">' + (s.enrollment_no || '-') + '</td>';
                    rows += '<td class="fze text-capitalize">' + (s.old_course || '-') + '</td>';
                    rows += '<td class="fze">' + (s.old_session || '-') + '</td>';
                    rows += '<td class="fze">' + (s.year || '-') + '</td>';
                    rows += '<td class="fze">' + (s.old_months || '-') + '</td>';
                    rows += '<td class="fze text-center">';
                    rows += '<button class="btn btn-sm inst-old-view-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="View Details" style="background-color:#7a0202; color:white;" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'"><i class="bi bi-eye"></i></button>';
                    rows += '</td>';
                    rows += '</tr>';
                } else {
                    // ── pending / rejected layout ──
                    rows += '<tr>';
                    rows += '<td class="fze">' + (i + 1) + '</td>';
                    rows += '<td class="fze">' + (s.application_no || '-') + '</td>';
                    rows += '<td class="fze text-capitalize">' + _oldName + '</td>';
                    rows += '<td class="fze text-capitalize">' + (s.old_course || '-') + '</td>';
                    if (status === 'pending') {
                        rows += '<td class="fze text-center">' + (s.course_duration || '-') + '</td>';
                    }
                    rows += '<td class="fze">' + (s.old_session || '-') + '</td>';
                    rows += '<td class="fze">' + (s.year || '-') + '</td>';
                    rows += '<td class="fze">' + (s.old_months || '-') + '</td>';
                    if (status === 'rejected') {
                        rows += '<td class="fze">' + (s.reject_reason || '-') + '</td>';
                        // Edit & resubmit button for rejected applications
                        rows += '<td class="fze text-center">';
                        rows += '<div class="d-flex justify-content-center align-items-center gap-1">';
                        rows += '<button class="btn btn-sm inst-old-view-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="View Details" style="background-color:#7a0202; color:white;" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'"><i class="bi bi-eye"></i></button>';
                        rows += '<button class="btn btn-sm btn-primary inst-old-edit-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="Edit & Resubmit"><i class="bi bi-pencil-square"></i></button>';
                        rows += '</div>';
                        rows += '</td>';
                    } else {
                        rows += '<td class="fze text-center">';
                        rows += '<div class="d-flex justify-content-center align-items-center gap-1">';
                        rows += '<button class="btn btn-sm inst-old-view-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="View Details" style="background-color:#7a0202; color:white;" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'"><i class="bi bi-eye"></i></button>';
                        if (status === 'pending') {
                            rows += '<button class="btn btn-sm btn-primary inst-old-edit-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="Edit Application"><i class="bi bi-pencil-square"></i></button>';
                        }
                        rows += '</div>';
                        rows += '</td>';
                    }
                    rows += '</tr>';
                }
            });
            $tbody.html(rows);
            paginateOldTables();
        }

        function loadInstituteOldStudentApplications() {
            $.ajax({
                url: "{{ route('institute-old-student-applications') }}",
                method: 'GET',
                dataType: 'json',
                cache: false, // never serve a stale pending/approved list (e.g. after admin approves)
                success: function(data) {
                    let oldStudents = Array.isArray(data) ? data : [];
                    let pending = oldStudents.filter(function(s) {
                        return s.status === 'pending' || s.status === null || s.status === '';
                    });
                    let approved = oldStudents.filter(function(s) { return s.status === 'approved'; });
                    let rejected = oldStudents.filter(function(s) {
                        return s.status === 'rejected' || s.status === 'reject';
                    });

                    $('#inst-old-pending-count').text(pending.length);
                    $('#inst-old-approved-count').text(approved.length);
                    $('#inst-old-rejected-count').text(rejected.length);

                    renderInstituteOldStudentApplications('pending', pending);
                    renderInstituteOldStudentApplications('approved', approved);
                    renderInstituteOldStudentApplications('rejected', rejected);
                },
                error: function() {
                    $('#inst-old-pending-count').text('0');
                    $('#inst-old-approved-count').text('0');
                    $('#inst-old-rejected-count').text('0');
                    $('#inst-old-pending-tbody').html('<tr><td colspan="9" class="text-center fze text-danger py-3">Failed to load.</td></tr>');
                    $('#inst-old-approved-tbody').html('<tr><td colspan="11" class="text-center fze text-danger py-3">Failed to load.</td></tr>');
                    $('#inst-old-rejected-tbody').html('<tr><td colspan="9" class="text-center fze text-danger py-3">Failed to load.</td></tr>');
                }
            });
        }

        // Fetch fresh data every time the old-site old-student view tab is opened —
        // no background polling (each poll opened a MySQL connection and hit the
        // shared-hosting max_connections_per_hour quota).
        $('#v-pills-old-site-old-student-tab').on('shown.bs.tab', function() {
            loadInstituteOldStudentApplications();
        });

        // ─── Old Student Filter logic for Approved / Rejected tables ────
        // Cascading: Department → Course → Session
        function populateInstOldFilterCourse(filterDeptId, filterCourseId) {
            var dept = $(filterDeptId).val();
            if (dept) {
                // Reset course immediately so dependent dropdowns clear synchronously
                $(filterCourseId).html('<option value="">All Courses</option>');
                $.ajax({
                    url: "{{ route('institute-old-student-filter-courses') }}",
                    method: 'GET',
                    data: { department: dept },
                    success: function(response) {
                        if (response.status == 200 && response.course) {
                            $.each(response.course, function(idx, val) {
                                $(filterCourseId).append('<option value="' + val + '">' + val + '</option>');
                            });
                        }
                    }
                });
            } else {
                $(filterCourseId).html('<option value="">All Courses</option>');
            }
        }

        function populateInstOldFilterSession(filterDeptId, filterCourseId, filterSessionId) {
            var dept = $(filterDeptId).val();
            var course = $(filterCourseId).val();
            if (!dept) {
                $(filterSessionId).html('<option value="">All Sessions</option>');
                return;
            }
            $.ajax({
                url: "{{ route('institute-old-student-filter-sessions') }}",
                method: 'GET',
                data: { department: dept, course: course },
                success: function(response) {
                    var $sel = $(filterSessionId);
                    $sel.empty().html('<option value="">All Sessions</option>');
                    if (response.status == 200 && response.session) {
                        $.each(response.session, function(idx, val) {
                            $sel.append('<option value="' + val + '">' + val + '</option>');
                        });
                    }
                }
            });
        }

        $(document).on('change', '#inst-old-rejected-filter-dept', function() {
            populateInstOldFilterCourse('#inst-old-rejected-filter-dept', '#inst-old-rejected-filter-course');
            populateInstOldFilterSession('#inst-old-rejected-filter-dept', '#inst-old-rejected-filter-course', '#inst-old-rejected-filter-session');
            filterInstituteOldAppStudents('rejected');
        });
        $(document).on('change', '#inst-old-rejected-filter-course', function() {
            populateInstOldFilterSession('#inst-old-rejected-filter-dept', '#inst-old-rejected-filter-course', '#inst-old-rejected-filter-session');
            filterInstituteOldAppStudents('rejected');
        });
        $(document).on('change', '#inst-old-rejected-filter-session', function() {
            filterInstituteOldAppStudents('rejected');
        });

        function filterInstituteOldAppStudents(status) {
            var prefix = status === 'approved' ? '#inst-old-approved' : '#inst-old-rejected';
            var dept = $(prefix + '-filter-dept').val();
            var course = $(prefix + '-filter-course').val();
            var session = $(prefix + '-filter-session').val();

            $.ajax({
                url: "{{ route('institute-old-student-applications') }}",
                method: 'GET',
                data: {
                    department: dept,
                    course: course,
                    session: session,
                    legacy: status === 'approved' ? ($(prefix + '-filter-legacy').val() || '') : '',
                    status: status === 'rejected' ? 'rejected' : 'approved'
                },
                dataType: 'json',
                success: function(data) {
                    var students = Array.isArray(data) ? data : [];
                    if (status === 'approved') {
                        $('#inst-old-approved-count').text(students.length);
                    } else {
                        $('#inst-old-rejected-count').text(students.length);
                    }
                    renderInstituteOldStudentApplications(status, students);
                },
                error: function() {
                    $(prefix + '-tbody').html('<tr><td colspan="' + (status === 'approved' ? 11 : 8) + '" class="text-center fze text-danger py-3">Failed to load.</td></tr>');
                }
            });
        }

        // ─── Academic marksheet cards based on qualification level ─────────
        // Shows Class 10 / 12 / Diploma / Master cards according to the level
        // selected in the student's academic details (derived from course
        // eligibility). Falls back to doc-based display when no level is known.
        function renderInstAcademicCards(instAcad) {
            var level = parseInt(instAcad.level, 10) || 0;

            // No level available → old doc-based behaviour
            if (!level) {
                if (instAcad.class_ten_doc) {
                    $('#inst-view-class-10-details').html('<strong>School:</strong> ' + (instAcad.class_ten_school || '—') + '<br><strong>Board:</strong> ' + (instAcad.class_ten_board || '—') + '<br><strong>Marks:</strong> ' + (instAcad.class_ten_marks || '—'));
                    $('#inst-view-class-10-download').attr('href', '/storage/' + instAcad.class_ten_doc).show();
                    $('#inst-view-class-10-card').show();
                } else {
                    $('#inst-view-class-10-card').hide();
                }
                if (instAcad.class_tw_doc) {
                    $('#inst-view-class-12-details').html('<strong>School:</strong> ' + (instAcad.class_tw_school || '—') + '<br><strong>Board:</strong> ' + (instAcad.class_tw_board || '—') + '<br><strong>Marks:</strong> ' + (instAcad.class_tw_marks || '—'));
                    $('#inst-view-class-12-download').attr('href', '/storage/' + instAcad.class_tw_doc).show();
                    $('#inst-view-class-12-card').show();
                } else {
                    $('#inst-view-class-12-card').hide();
                }
                if (instAcad.class_professional_doc) {
                    $('#inst-view-class-professional-details').html('<strong>Institution:</strong> ' + (instAcad.class_professional_institution || '—') + '<br><strong>Board:</strong> ' + (instAcad.class_professional_board || '—') + '<br><strong>Marks:</strong> ' + (instAcad.class_professional_marks || '—'));
                    $('#inst-view-class-professional-download').attr('href', '/storage/' + instAcad.class_professional_doc).show();
                    $('#inst-view-class-professional-card').show();
                } else {
                    $('#inst-view-class-professional-card').hide();
                }
                $('#inst-view-master-card').hide();
                return;
            }

            // Level-based display: 10th always, 12th for levels 2/3/5,
            // Diploma for level >= 3, Master for level 5.
            var showTwelfth = level === 2 || level === 3 || level === 5;
            var showDiploma = level >= 3;
            var showMaster = level === 5;

            $('#inst-view-class-10-card').show();
            if (instAcad.class_ten_doc) {
                $('#inst-view-class-10-details').html('<strong>School:</strong> ' + (instAcad.class_ten_school || '—') + '<br><strong>Board:</strong> ' + (instAcad.class_ten_board || '—') + '<br><strong>Marks:</strong> ' + (instAcad.class_ten_marks || '—'));
                $('#inst-view-class-10-download').attr('href', '/storage/' + instAcad.class_ten_doc).show();
            } else {
                $('#inst-view-class-10-details').html('<span class="text-muted">Not provided</span>');
                $('#inst-view-class-10-download').hide();
            }

            if (showTwelfth) {
                $('#inst-view-class-12-card').show();
                if (instAcad.class_tw_doc) {
                    $('#inst-view-class-12-details').html('<strong>School:</strong> ' + (instAcad.class_tw_school || '—') + '<br><strong>Board:</strong> ' + (instAcad.class_tw_board || '—') + '<br><strong>Marks:</strong> ' + (instAcad.class_tw_marks || '—'));
                    $('#inst-view-class-12-download').attr('href', '/storage/' + instAcad.class_tw_doc).show();
                } else {
                    $('#inst-view-class-12-details').html('<span class="text-muted">Not provided</span>');
                    $('#inst-view-class-12-download').hide();
                }
            } else {
                $('#inst-view-class-12-card').hide();
            }

            if (showDiploma) {
                $('#inst-view-class-professional-card').show();
                if (instAcad.class_professional_doc) {
                    $('#inst-view-class-professional-details').html('<strong>Institution:</strong> ' + (instAcad.class_professional_institution || '—') + '<br><strong>Board:</strong> ' + (instAcad.class_professional_board || '—') + '<br><strong>Marks:</strong> ' + (instAcad.class_professional_marks || '—'));
                    $('#inst-view-class-professional-download').attr('href', '/storage/' + instAcad.class_professional_doc).show();
                } else {
                    $('#inst-view-class-professional-details').html('<span class="text-muted">Not provided</span>');
                    $('#inst-view-class-professional-download').hide();
                }
            } else {
                $('#inst-view-class-professional-card').hide();
            }

            if (showMaster) {
                $('#inst-view-master-card').show();
                if (instAcad.master_doc) {
                    $('#inst-view-master-details').html('<strong>Institution:</strong> ' + (instAcad.master_institution || '—') + '<br><strong>Board:</strong> ' + (instAcad.master_board || '—') + '<br><strong>Marks:</strong> ' + (instAcad.master_marks || '—'));
                    $('#inst-view-master-download').attr('href', '/storage/' + instAcad.master_doc).show();
                } else {
                    $('#inst-view-master-details').html('<span class="text-muted">Not provided</span>');
                    $('#inst-view-master-download').hide();
                }
            } else {
                $('#inst-view-master-card').hide();
            }
        }

        // ─── View Student Details Modal ────────────────────────────────
        $(document).on('click', '.inst-view-std-btn', function() {
            var btn = $(this);
            var id = btn.data('id');
            var enrollment = btn.data('enrollment') || btn.data('application');

            // Show loading state in a container
            $('#instStudentViewModal').modal('show');
            $('#inst-student-modal-body-content').hide();
            $('#inst-student-modal-loading').show();

            // Fetch full details
            $.get('{{ route("institute-student-details", "") }}/' + id, function(response) {
                if (response.status === 200) {
                    var s = response.student;
                    var name = [s.applicant_first_name, s.applicant_last_name].filter(Boolean).join(' ') || '—';

                    // Profile image
                    if (s.applicant_profile) {
                        $('#inst-view-std-profile-img').attr('src', '/storage/' + s.applicant_profile).show();
                    } else {
                        $('#inst-view-std-profile-img').hide();
                    }

                    $('#inst-view-std-name').text(name);
                    $('#inst-view-std-enrollment').text(s.applicant_enrollment_no || '—');
                    $('#inst-view-std-father').text(s.applicant_father_name || '—');
                    $('#inst-view-std-mother').text(s.applicant_mother_name || '—');
                    $('#inst-view-std-dob').text(s.applicant_dob || '—');
                    $('#inst-view-std-mobile').text(s.applicant_mobile_no || '—');
                    $('#inst-view-std-email').text(s.applicant_email_id || '—');
                    $('#inst-view-std-app-no').text(s.application_no || '—');
                    $('#inst-view-std-dept').text(s.applicant_course_department || '—');
                    $('#inst-view-std-course').text(s.applicant_course || '—');
                    $('#inst-view-std-session').text(s.applicant_course_session || '—');
                    $('#inst-view-std-year').text(s.applicant_course_year || '—');
                    $('#inst-view-std-month').text(s.applicant_course_month || '—');
                    $('#inst-view-std-gender').text(s.applicant_gender || '—');
                    $('#inst-view-std-caste').text(s.applicant_caste || '—');
                    $('#inst-view-std-religion').text(s.applicant_religion || '—');
                    $('#inst-view-std-blood').text(s.applicant_blood_grp || '—');

                    // Address
                    var addr = [s.applicant_village, s.applicant_post, s.applicant_city, s.applicant_district, s.applicant_state].filter(Boolean).join(', ');
                    if (s.applicant_zip) addr += ' - ' + s.applicant_zip;
                    $('#inst-view-std-address').text(addr || '—');

                    // Status badge
                    var status = s.status || 'pending';
                    var badgeColor = status === 'approved' ? '#28a745' : (status === 'rejected' || status === 'reject' ? '#dc3545' : '#ffc107');
                    var badgeText = status === 'approved' ? 'Approved' : (status === 'rejected' || status === 'reject' ? 'Rejected' : 'Pending');
                    $('#inst-view-std-status-badge').text(badgeText).css('background-color', badgeColor);

                    // Hide edit button for non-pending students
                    if (status === 'approved' || status === 'rejected' || status === 'reject') {
                        $('#inst-view-std-edit-btn').hide();
                    } else {
                        $('#inst-view-std-edit-btn').show();
                    }

                    // Documents
                    var baseUrl = '/storage/';
                    if (s.applicant_profile) {
                        $('#inst-view-std-profile-link').attr('href', baseUrl + s.applicant_profile).show();
                        
                    } else {
                        $('#inst-view-std-profile-link').hide();
                        
                    }
                    if (s.applicant_aadhaar) {
                        $('#inst-view-std-aadhaar-link').attr('href', baseUrl + s.applicant_aadhaar).show();
                        $('#inst-view-std-no-aadhaar-doc').hide();
                    } else {
                        $('#inst-view-std-aadhaar-link').hide();
                        $('#inst-view-std-no-aadhaar-doc').show();
                    }
                    if (s.applicant_signature) {
                        $('#inst-view-std-signature-link').attr('href', baseUrl + s.applicant_signature).show();
                        $('#inst-view-std-no-signature-doc').hide();
                    } else {
                        $('#inst-view-std-signature-link').hide();
                        $('#inst-view-std-no-signature-doc').show();
                    }
                    // Category / disability certificates. The whole block (label,
                    // link and "Not available" text) is shown only when the student
                    // needs it: an "Unreversed" caste has no category certificate at
                    // all, and the disability proof exists only for a physically
                    // challenged ("Yes") student.
                    var instCaste = String(s.applicant_caste || '').trim().toLowerCase();
                    var instChallenged = String(s.applicant_physicallychallenged || '').trim().toLowerCase();
                    // Required AND uploaded — when the file is missing the block is
                    // hidden, so "Not available" is never rendered for these two.
                    var instNeedsCategory = instCaste !== '' && instCaste !== 'unreversed' && !!s.category_document;
                    var instNeedsDisability = instChallenged === 'yes' && !!s.disability_document;
                    $('#inst-view-std-category-doc-wrap').toggle(instNeedsCategory);
                    $('#inst-view-std-disability-doc-wrap').toggle(instNeedsDisability);
                    if (instNeedsCategory) {
                        if (s.category_document) {
                            $('#inst-view-std-category-doc-link').attr('href', baseUrl + s.category_document).show();
                            $('#inst-view-std-no-category-doc').hide();
                        } else {
                            $('#inst-view-std-category-doc-link').hide();
                            $('#inst-view-std-no-category-doc').show();
                        }
                    }
                    if (instNeedsDisability) {
                        if (s.disability_document) {
                            $('#inst-view-std-disability-doc-link').attr('href', baseUrl + s.disability_document).show();
                            $('#inst-view-std-no-disability-doc').hide();
                        } else {
                            $('#inst-view-std-disability-doc-link').hide();
                            $('#inst-view-std-no-disability-doc').show();
                        }
                    }

                    // Academic details (level-based marksheet cards)
                    var instAcademicEnrollment = enrollment;
                    // Reset cards
                    $('#inst-view-class-10-card, #inst-view-class-12-card, #inst-view-class-professional-card, #inst-view-master-card').hide();
                    // Fetch academic details
                    if (instAcademicEnrollment) {
                        $.get('{{ route("institute-fetch-academic-details", "") }}/' + instAcademicEnrollment, function(instAcadResp) {
                            if (instAcadResp.status === 200 && instAcadResp.academic) {
                                renderInstAcademicCards(instAcadResp.academic);
                            } else {
                                $('#inst-view-class-10-details').text('No academic details found');
                                $('#inst-view-class-12-details').text('No academic details found');
                                $('#inst-view-class-10-card').show();
                                $('#inst-view-class-12-card').show();
                                $('#inst-view-class-10-download').hide();
                                $('#inst-view-class-12-download').hide();
                                $('#inst-view-class-professional-card').hide();
                                $('#inst-view-master-card').hide();
                            }
                        }).fail(function() {
                            $('#inst-view-class-10-details').text('Failed to load');
                            $('#inst-view-class-12-details').text('Failed to load');
                            $('#inst-view-class-10-card').show();
                            $('#inst-view-class-12-card').show();
                            $('#inst-view-class-10-download').hide();
                            $('#inst-view-class-12-download').hide();
                            $('#inst-view-class-professional-card').hide();
                            $('#inst-view-master-card').hide();
                        });
                    } else {
                        $('#inst-view-class-10-details').text('No enrollment/application number');
                        $('#inst-view-class-12-details').text('No enrollment/application number');
                        $('#inst-view-class-10-card').show();
                        $('#inst-view-class-12-card').show();
                        $('#inst-view-class-10-download').hide();
                        $('#inst-view-class-12-download').hide();
                        $('#inst-view-class-professional-card').hide();
                        $('#inst-view-master-card').hide();
                    }

                    // Edit button - store enrollment for later
                    $('#inst-view-std-edit-btn').data('enrollment', s.applicant_enrollment_no);
                    $('#inst-student-modal-subtitle').text('App #' + (s.application_no || '') + ' — ' + (status === 'approved' ? 'Approved' : (status === 'rejected' || status === 'reject' ? 'Rejected' : 'Pending')));

                    // Hide loading, show content
                    $('#inst-student-modal-loading').hide();
                    $('#inst-student-modal-body-content').show();
                } else {
                    $('#inst-student-modal-loading').hide();
                    $('#inst-student-modal-body-content').show();
                }
            }).fail(function() {
                $('#inst-student-modal-loading').html('<div class="alert alert-danger fze text-center m-4">Failed to load student details. <button class="btn btn-sm btn-danger ms-2 mt-2" onclick="$\'#inst-student-modal-loading\').show();location.reload()">Retry</button></div>');
            });
        });
    // Frontend filter on any filter change
    // Reset both forms and show personal details when clicking personal details tab.
    // Also clears the hidden application-no + min-criteria banner so a new
    // application never inherits the previous submission's reference.
    // Exposed on window so the academic submit handler (a deeper, unrelated
    // block in this file) can start a fresh application after a successful post.
    window.resetNewAdmissionForms = function() {
        var personalForm = $('#personal-details-form-show')[0];
        if (personalForm) personalForm.reset();
        $('#personal-details-form-show .personal-details-form-show-result').html('');
        var academicForm = $('#academic-basic-details-form-view')[0];
        if (academicForm) academicForm.reset();
        $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html('');
        $('#student-enrollment-no').val('');
        $('#inst-selected-course-eligibility').val('');
        // Last Qualification must fall back to "Choose Your Last Qualification"
        // on every reset. Set it explicitly (the option carries value=""), then
        // re-run the change handler: a native form reset fires no change event,
        // so the qualification panels would otherwise stay open with their
        // required fields while the dropdown already reads as empty.
        var lastQualification = $('#inst-last-qualification');
        if (lastQualification.length) {
            lastQualification.val('').trigger('change');
        }
        $('#inst-min-criteria-banner').hide();
        $('#inst-course-info-panel').hide();
        $('#inst-academic-eligibility-error').hide();
    };

    // Switching back to the personal step only shows that panel — it must NOT
    // wipe the saved application reference, otherwise the academic step can no
    // longer be linked to the student who was just saved (and the server replies
    // "Please fillup the personal details first"). A truly new application is
    // started by the admission tab handler below / after a successful submit.

    // Reset forms and show personal details when clicking admission form tab
    $('#v-pills-new-students-tab').on('shown.bs.tab', function() {
        // ...unless step 1 was already saved: returning to this tab must resume
        // that application, not blank the form and orphan the saved student. The
        // reference is cleared after a successful submit, so a finished
        // application still starts a clean one next time.
        if ($('#student-enrollment-no').val()) {
            return;
        }
        resetNewAdmissionForms();
        $('.online-application-view-data .col-md-9 .personal-details-form').siblings().hide();
        $('.online-application-view-data .col-md-9 .personal-details-form').show();
        $('.online-application-view-data .list-group .personal-details-li').siblings().removeClass('student-application-list').addClass('bg-transparent');
        $('.online-application-view-data .list-group .personal-details-li').removeClass('bg-transparent').addClass('student-application-list');
    });

    $(document).on('change', '#inst-idcard-dept, #inst-idcard-course, #inst-idcard-session', function() {
        filterIdCardTable();
    });

    // ─── Edit Modal Helper Functions ─────────────────────────────
    function populateInstEditModal(s, academic, pgDetails, storedQualification) {
        $('#inst-edit-student-id').val(s.id);
        $('#inst-edit-first-name').val(s.applicant_first_name || '');
        $('#inst-edit-last-name').val(s.applicant_last_name || '');
        $('#inst-edit-father-name').val(s.applicant_father_name || '');
        $('#inst-edit-mother-name').val(s.applicant_mother_name || '');
        $('#inst-edit-mobile').val(s.applicant_mobile_no || '');
        $('#inst-edit-email').val(s.applicant_email_id || '');
        $('#inst-edit-dob').val(s.applicant_dob || '');
        $('#inst-edit-caste').val(s.applicant_caste || '');
        $('#inst-edit-gender').val(s.applicant_gender || '');
        $('#inst-edit-aadhaar-no').val(s.applicant_aadhaar_no || '');
        $('#inst-edit-religion').val(s.applicant_religion || '');
        $('#inst-edit-physicallychallenged').val(s.applicant_physicallychallenged || '');
        $('#inst-edit-blood-grp').val(s.applicant_blood_grp || '');
        $('#inst-edit-nationality').val(s.applicant_nationality || '');
        $('#inst-edit-village').val(s.applicant_village || '');
        $('#inst-edit-post').val(s.applicant_post || '');
        $('#inst-edit-city').val(s.applicant_city || '');
        $('#inst-edit-district').val(s.applicant_district || '');
        $('#inst-edit-state').val(s.applicant_state || '');
        $('#inst-edit-zip').val(s.applicant_zip || '');

        // Every stored value must be visible, even when the current option lists
        // no longer contain it (inactive session, course/department removed from
        // the master list) — otherwise the modal looks "unselected" and a save
        // would send an empty value for a field that is set in the database.
        var dept = s.applicant_course_department || '';
        instEnsureSelectOption('#inst-edit-department', dept);
        $('#inst-edit-department').val(dept);

        instEnsureSelectOption('#inst-edit-session', s.applicant_course_session);
        $('#inst-edit-session').val(s.applicant_course_session || '');
        // Year mirrors the session (2025-2026 → 2025 / 2026), like the admission form
        populateYearFromSessionSelect('#inst-edit-session', '#inst-edit-year');
        var editCourseYear = s.applicant_course_year || '';
        instEnsureSelectOption('#inst-edit-year', editCourseYear);
        $('#inst-edit-year').val(editCourseYear);
        // Course list must be loaded before the stored batch month is matched,
        // because the months endpoint filters on the selected course.
        loadInstEditCourses(dept, s.applicant_course || '', function() {
            instEnsureSelectOption('#inst-edit-course', s.applicant_course);
            $('#inst-edit-course').val(s.applicant_course || '');
            loadInstEditBatchMonths(s.applicant_course_month || '');
            // Same eligibility knowledge the admission form has for the course,
            // so the check on save is not limited to "course was just changed".
            fetchInstEditCourseEligibility(s.applicant_course || '');
        });

        if (s.applicant_profile) {
            $('#inst-edit-current-profile').html('Current: <a href="/storage/' + s.applicant_profile + '" target="_blank" class="text-decoration-none"><i class="bi bi-eye me-1"></i>View</a>').show();
        } else {
            $('#inst-edit-current-profile').hide();
        }
        if (s.applicant_aadhaar) {
            $('#inst-edit-current-aadhaar').html('Current: <a href="/storage/' + s.applicant_aadhaar + '" target="_blank" class="text-decoration-none"><i class="bi bi-eye me-1"></i>View</a>').show();
        } else {
            $('#inst-edit-current-aadhaar').hide();
        }
        if (s.applicant_signature) {
            $('#inst-edit-current-signature').html('Current: <a href="/storage/' + s.applicant_signature + '" target="_blank" class="text-decoration-none"><i class="bi bi-eye me-1"></i>View</a>').show();
        } else {
            $('#inst-edit-current-signature').hide();
        }

        // Set enrollment/application number for academic lookup
        var enrollmentKey = s.applicant_enrollment_no || s.application_no || '';
        $('#inst-edit-enrollment-no').val(enrollmentKey);

        // Populate academic details if available
        var hasTenData = false, hasTwelveData = false, hasProfessionalData = false;
        var lastQual = '';

        if (academic) {
            if (academic.class_ten_school_institution || academic.class_ten_board_council ||
                academic.class_ten_full_marks || academic.class_ten_marks_obtained ||
                academic.class_ten_supported_document) {
                hasTenData = true;
                $('#inst-edit-class-ten-school').val(academic.class_ten_school_institution || '');
                $('#inst-edit-class-ten-board').val(academic.class_ten_board_council || '');
                $('#inst-edit-class-ten-fullmarks').val(academic.class_ten_full_marks || '');
                $('#inst-edit-class-ten-marksobtained').val(academic.class_ten_marks_obtained || '');
                if (academic.class_ten_supported_document) {
                    $('#inst-edit-current-ten-doc').html('Current: <a href="/storage/' + academic.class_ten_supported_document + '" target="_blank" class="text-decoration-none"><i class="bi bi-eye me-1"></i>View</a>').show();
                }
            }
            if (academic.class_tw_school_institution || academic.class_tw_board_council ||
                academic.class_tw_full_marks || academic.class_tw_marks_obtained ||
                academic.class_tw_supported_document) {
                hasTwelveData = true;
                $('#inst-edit-class-twelve-school').val(academic.class_tw_school_institution || '');
                $('#inst-edit-class-twelve-board').val(academic.class_tw_board_council || '');
                $('#inst-edit-class-twelve-fullmarks').val(academic.class_tw_full_marks || '');
                $('#inst-edit-class-twelve-marksobtained').val(academic.class_tw_marks_obtained || '');
                if (academic.class_tw_supported_document) {
                    $('#inst-edit-current-twelve-doc').html('Current: <a href="/storage/' + academic.class_tw_supported_document + '" target="_blank" class="text-decoration-none"><i class="bi bi-eye me-1"></i>View</a>').show();
                }
            }
        }

        if (pgDetails) {
            if (pgDetails.professionalinstitution || pgDetails.professionalboard ||
                pgDetails.professionalfullmarks || pgDetails.professionalmarksobtained ||
                pgDetails.professionalsupporteddocument) {
                hasProfessionalData = true;
                $('#inst-edit-professional-institution').val(pgDetails.professionalinstitution || '');
                $('#inst-edit-professional-board').val(pgDetails.professionalboard || '');
                $('#inst-edit-professional-fullmarks').val(pgDetails.professionalfullmarks || '');
                $('#inst-edit-professional-marksobtained').val(pgDetails.professionalmarksobtained || '');
                if (pgDetails.professionalsupporteddocument) {
                    $('#inst-edit-current-professional-doc').html('Current: <a href="/storage/' + pgDetails.professionalsupporteddocument + '" target="_blank" class="text-decoration-none"><i class="bi bi-eye me-1"></i>View</a>').show();
                }
            }
            // Master block (Level 5 - Graduation + Master)
            if (pgDetails.masterinstitution || pgDetails.masterboard ||
                pgDetails.masterfullmarks || pgDetails.mastermarksobtained ||
                pgDetails.mastersupporteddocument) {
                $('#inst-edit-master-institution').val(pgDetails.masterinstitution || '');
                $('#inst-edit-master-board').val(pgDetails.masterboard || '');
                $('#inst-edit-master-fullmarks').val(pgDetails.masterfullmarks || '');
                $('#inst-edit-master-marksobtained').val(pgDetails.mastermarksobtained || '');
                if (pgDetails.mastersupporteddocument) {
                    $('#inst-edit-current-master-doc').html('Current: <a href="/storage/' + pgDetails.mastersupporteddocument + '" target="_blank" class="text-decoration-none"><i class="bi bi-eye me-1"></i>View</a>').show();
                }
            }
        }

        // Determine last qualification based on data presence (dynamic from DB)
        function findEligName(lvl) {
            var names = Object.keys(eligibilityLevels);
            for (var i = 0; i < names.length; i++) { if (eligibilityLevels[names[i]] === lvl) return names[i]; }
            return '';
        }
        if (hasProfessionalData && hasTwelveData) {
            // 10th + 12th + Graduation/Master → Level 5, else Level 3/2
            lastQual = findEligName(5) || findEligName(3) || findEligName(2);
        } else if (hasProfessionalData) {
            // Has professional/diploma but no 12th → Level 4 (Diploma skip 12th)
            lastQual = findEligName(4) || findEligName(3);
        } else if (hasTwelveData) {
            lastQual = findEligName(2) || findEligName(1);
        } else if (hasTenData) {
            lastQual = findEligName(1);
        }
        // The qualification recorded on the application (the value the create /
        // admission form captured) is the source of truth and is shown as-is;
        // the value derived above from the academic data on file is only the
        // fallback for records that predate it. That keeps the academic sections
        // below in sync with the qualification the student was admitted against.
        var recordedQualification = (storedQualification || '').trim();
        lastQual = recordedQualification || lastQual;
        instEnsureSelectOption('#inst-edit-last-qualification', lastQual);
        $('#inst-edit-last-qualification').val(lastQual);
        updateInstEditAcademicFields();

        var name = [s.applicant_first_name, s.applicant_last_name].filter(Boolean).join(' ') || '—';
        var _editStatus = (s.status || 'pending');
        var _editStatusText = _editStatus === 'approved' ? 'Approved' : ((_editStatus === 'rejected' || _editStatus === 'reject') ? 'Rejected — save to resubmit for approval' : 'Pending');
        $('#inst-edit-modal-subtitle').text(name + ' — ' + (s.application_no || '') + ' (' + _editStatusText + ')');
        $('#inst-edit-modal-loading').hide();
        $('#inst-edit-modal-body-content').show();
        var course = $('#inst-edit-course').val();
        var session = $('#inst-edit-session').val();
        if (course && session) {
            fetchInstEditFeePreview();
        }

        // Course eligibility is loaded in ONE place (the same helper the course
        // change handler uses), so the eligibility message and the refusal on
        // save can never disagree. The course list may not have arrived yet here,
        // in which case the course callback loads the eligibility for the course
        // actually stored on the record.
        fetchInstEditCourseEligibility(course);
    }

    function loadInstEditCourses(dept, selectedCourse, thenLoadMonths) {
        if (!dept) {
            $('#inst-edit-course').html('<option value="">Select Department First</option>');
            return;
        }
        $.ajax({
            url: "{{ route('course-fetch-institute') }}",
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', department: dept },
            success: function(response) {
                var $sel = $('#inst-edit-course');
                $sel.empty().html('<option value="">Select Course</option>');
                if (response.status == 200 && response.course) {
                    $.each(response.course, function(idx, val) {
                        var selected = val.academic_course_name === selectedCourse ? ' selected' : '';
                        $sel.append('<option value="' + val.academic_course_name + '"' + selected + '>' + val.academic_course_name + '</option>');
                    });
                }
                if (thenLoadMonths) thenLoadMonths();
            }
        });
    }

    // Cascade: department → course → batch, session → year → batch.
    // Changing any parent blanks its dependents RIGHT AWAY (before the AJAX
    // refresh returns), so a submit can never carry the old course/batch with a
    // new parent — and an unselected dependent fails the required check on
    // save, exactly like the create form.
    $(document).on('change', '#inst-edit-department', function() {
        var dept = $(this).val();
        $('#inst-edit-course').html('<option value="">Select Course</option>');
        $('#inst-edit-batch').html('<option value="">Select Batch</option>');
        loadInstEditCourses(dept, '');
        $('#inst-edit-fee-preview').hide();
    });

    // Edit modal: batch months follow course + session + year (same as the
    // admission form) so only months inside the selected year of the session
    // are offered.
    function loadInstEditBatchMonths(selectedMonth) {
        var course  = $('#inst-edit-course').val();
        var session = $('#inst-edit-session').val();
        var year    = $('#inst-edit-year').val();
        if (!course || !session) {
            $('#inst-edit-batch').html('<option value="">Select Batch</option>');
            return;
        }
        $.ajax({
            // Institute-owned route (see loadInstBatchMonths): an admin-guarded URL
            // cannot be read from the centre panel.
            url: "{{ route('institute-batch-months-fetch') }}",
            type: 'GET',
            data: { course: course, session: session, year: year },
            success: function(res) {
                var $sel = $('#inst-edit-batch');
                $sel.empty().html('<option value="">Select Batch</option>');
                if (res.success && res.batches && res.batches.length) {
                    $.each(res.batches, function(idx, val) {
                        var selected = String(val) === String(selectedMonth) ? ' selected' : '';
                        $sel.append('<option value="' + val + '"' + selected + '>' + val + '</option>');
                    });
                }
                // Keep the stored batch visible even when the current schedule
                // (for that session/year) no longer lists it — otherwise the
                // edit looks empty and the required check refuses the save.
                instEnsureSelectOption('#inst-edit-batch', selectedMonth);
                $sel.val(selectedMonth || '');
            },
            error: function() {
                $('#inst-edit-batch').html('<option value="">Select Batch</option>');
                instEnsureSelectOption('#inst-edit-batch', selectedMonth);
                $('#inst-edit-batch').val(selectedMonth || '');
            }
        });
    }

    $(document).on('change', '#inst-edit-session', function() {
        populateYearFromSessionSelect('#inst-edit-session', '#inst-edit-year');
        $('#inst-edit-batch').html('<option value="">Select Batch</option>');
        loadInstEditBatchMonths('');
    });
    $(document).on('change', '#inst-edit-year', function() {
        $('#inst-edit-batch').html('<option value="">Select Batch</option>');
        loadInstEditBatchMonths('');
    });
    $(document).on('change', '#inst-edit-course', function() {
        $('#inst-edit-batch').html('<option value="">Select Batch</option>');
        loadInstEditBatchMonths('');
    });

    function fetchInstEditFeePreview() {
        var course = $('#inst-edit-course').val();
        var session = $('#inst-edit-session').val();
        if (!course || !session) {
            $('#inst-edit-fee-preview').hide();
            return;
        }
        $.get("{{ route('institute-resolve-fee') }}", { course: course, session: session }, function(res) {
            if (res.status === 200) {
                var amount = '₹' + parseFloat(res.fee).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                var alertClass = res.is_current_session ? 'alert-success' : 'alert-warning';
                $('#inst-edit-fee-preview-amount').text(amount);
                $('#inst-edit-fee-preview-label').text('— ' + res.fee_label);
                $('#inst-edit-fee-preview-alert').removeClass('alert-success alert-warning alert-info').addClass(alertClass);
                $('#inst-edit-fee-preview').show();
            }
        }).fail(function() {
            $('#inst-edit-fee-preview').hide();
        });
    }

    $(document).on('change', '#inst-edit-course, #inst-edit-session', function() {
        fetchInstEditFeePreview();
    });


        // ─── Edit Student (Modal) ───────────────────────────────────────
        $(document).on('click', '.inst-edit-std-btn', function() {
            var studentId = $(this).data('id');
            if (!studentId) {
                alert('Cannot edit: Student ID missing.');
                return;
            }
            $('#instStudentEditModal').modal('show');
            $('#inst-edit-modal-body-content').hide();
            $('#inst-edit-modal-loading').show();
            $('.edit-student-result').html('');
            $('#inst-edit-student-submit-btn').prop('disabled', false)
                .html('<i class="bi bi-check-lg me-1"></i> Save Changes');
            $.get('{{ route("institute-student-details", "") }}/' + studentId, function(response) {
                if (response.status === 200) {
                    var s = response.student;
                    populateInstEditModal(s, response.academic, response.pg_details, response.last_qualification);
                } else {
                    alert('Could not load student details.');
                    $('#instStudentEditModal').modal('hide');
                }
            }).fail(function() {
                alert('Failed to load student details.');
                $('#instStudentEditModal').modal('hide');
            });
        });

        // ─── Edit from view modal ────────────────────────────────────────
        $(document).on('click', '#inst-view-std-edit-btn', function() {
            var enrollment = $(this).data('enrollment');
            if (enrollment) {
                $('#instStudentViewModal').modal('hide');
                var btn = $('.inst-edit-std-btn[data-enrollment="' + enrollment + '"]');
                if (btn.length) {
                    btn.click();
                } else {
                    alert('Could not find edit button for this student.');
                }
            }
        });

        // ─── View Old Student Details Modal ──────────────────────────────
        $(document).on('click', '.inst-old-view-std-btn', function() {
            var id = $(this).data('id');
            $('#instOldStudentViewModal').modal('show');
            $('#inst-old-student-modal-body-content').hide();
            $('#inst-old-student-modal-loading').show();

            $.get('{{ route("institute-old-student-details", "") }}/' + id, function(response) {
                if (response.status === 200) {
                    var s = response.student;
                    var name = s.old_name || '—';

                    if (s.old_profile_img) {
                        var _pfImg = $('#inst-old-view-std-profile-img');
                        delete _pfImg[0].dataset.fb; // reset fallback state (persistent modal img reused across opens)
                        _pfImg.attr('src', oldStuFileUrl(s.old_profile_img)).show();
                        _pfImg.off('error').on('error', function() { oldStuImgFallback(this, s.old_profile_img); });
                    } else {
                        $('#inst-old-view-std-profile-img').hide();
                    }

                    $('#inst-old-view-std-name').text(name);
                    $('#inst-old-view-std-enrollment').text(s.enrollment_no || '—');
                    $('#inst-old-view-std-father').text(s.old_fathername || '—');
                    $('#inst-old-view-std-mother').text(s.old_mothername || '—');
                    $('#inst-old-view-std-dob').text(s.old_dob || '—');
                    $('#inst-old-view-std-mobile').text(s.old_mobile_number || '—');
                    $('#inst-old-view-std-email').text(s.old_email || '—');
                    $('#inst-old-view-std-app-no').text(s.application_no || '—');
                    $('#inst-old-view-std-dept').text(s.old_course_department || '—');
                    $('#inst-old-view-std-course').text(s.old_course || '—');
                    $('#inst-old-view-std-session').text(s.old_session || '—');
                    $('#inst-old-view-std-year').text(s.year || s.old_year || '—');
                    $('#inst-old-view-std-month').text(s.old_months || '—');
                    $('#inst-old-view-std-nationality').text(s.old_nationality || '—');
                    $('#inst-old-view-std-aadhaar').text(s.old_aadhaar_no || '—');
                    $('#inst-old-view-std-gender').text(s.old_gender || '—');
                    $('#inst-old-view-std-caste').text(s.old_caste || '—');
                    $('#inst-old-view-std-religion').text(s.old_religion || '—');
                    $('#inst-old-view-std-blood').text(s.old_blood_grp || '—');

                    var addr = [s.old_village, s.old_post, s.old_city, s.old_district, s.old_state].filter(Boolean).join(', ');
                    if (s.old_zip) addr += ' - ' + s.old_zip;
                    $('#inst-old-view-std-address').text(addr || '—');

                    var status = s.status || 'pending';
                    var badgeColor = status === 'approved' ? '#28a745' : (status === 'rejected' || status === 'reject' ? '#dc3545' : '#ffc107');
                    var badgeText = status === 'approved' ? 'Approved' : (status === 'rejected' || status === 'reject' ? 'Rejected' : 'Pending');
                    $('#inst-old-view-std-status-badge').text(badgeText).css('background-color', badgeColor);
                    $('#inst-old-student-modal-subtitle').text('App #' + (s.application_no || '') + ' — ' + badgeText);

                    if (s.old_profile_img) {
                        $('#inst-old-view-std-profile-link').attr('href', oldStuFileUrl(s.old_profile_img)).show();
                        $('#inst-old-view-std-no-profile-doc').hide();
                    } else {
                        $('#inst-old-view-std-profile-link').hide();
                        $('#inst-old-view-std-no-profile-doc').show();
                    }
                    if (s.old_aadhaar_img) {
                        $('#inst-old-view-std-aadhaar-link').attr('href', oldStuFileUrl(s.old_aadhaar_img)).show();
                        $('#inst-old-view-std-no-aadhaar-doc').hide();
                    } else {
                        $('#inst-old-view-std-aadhaar-link').hide();
                        $('#inst-old-view-std-no-aadhaar-doc').show();
                    }

                    // Academic details (Class 10 / 12 / Professional)
                    function fmtOldAcad(v) { return (v === null || v === undefined || v === '') ? '—' : v; }
                    function setOldAcademicDoc(linkSel, noSel, doc) {
                        if (doc) { $(linkSel).attr('href', oldStuFileUrl(doc)).show(); $(noSel).hide(); }
                        else { $(linkSel).hide(); $(noSel).show(); }
                    }
                    $('#inst-old-view-std-ten-school').text(fmtOldAcad(s.old_class_tenschoolorinstitution));
                    $('#inst-old-view-std-ten-board').text(fmtOldAcad(s.old_class_tenboardorcouncil));
                    $('#inst-old-view-std-ten-fullmarks').text(fmtOldAcad(s.old_class_tenfullmarks));
                    $('#inst-old-view-std-ten-obtained').text(fmtOldAcad(s.old_class_tenmarksobtained));
                    setOldAcademicDoc('#inst-old-view-std-ten-doc-link', '#inst-old-view-std-no-ten-doc', s.old_class_tensupporteddocument);
                    $('#inst-old-view-std-tw-school').text(fmtOldAcad(s.old_class_twschoolinstitution));
                    $('#inst-old-view-std-tw-board').text(fmtOldAcad(s.old_class_twboardorcouncil));
                    $('#inst-old-view-std-tw-fullmarks').text(fmtOldAcad(s.old_class_twfullmarks));
                    $('#inst-old-view-std-tw-obtained').text(fmtOldAcad(s.old_class_twmarksobtained));
                    setOldAcademicDoc('#inst-old-view-std-tw-doc-link', '#inst-old-view-std-no-tw-doc', s.old_class_twsupporteddocument);
                    $('#inst-old-view-std-prof-institution').text(fmtOldAcad(s.old_class_professionalinstitution));
                    $('#inst-old-view-std-prof-board').text(fmtOldAcad(s.old_class_professionalboard));
                    $('#inst-old-view-std-prof-fullmarks').text(fmtOldAcad(s.old_class_professionalfullmarks));
                    $('#inst-old-view-std-prof-obtained').text(fmtOldAcad(s.old_class_professionalmarksobtained));
                    setOldAcademicDoc('#inst-old-view-std-prof-doc-link', '#inst-old-view-std-no-prof-doc', s.old_class_professionalsupporteddocument);

                    // Category / disability blocks follow the same rule as the new
                    // student modal: "Unreversed" caste hides the category block
                    // entirely, and the disability block shows only for "Yes".
                    var oldCaste = String(s.old_caste || '').trim().toLowerCase();
                    var oldChallenged = String(s.old_physicallychallenged || '').trim().toLowerCase();
                    // Required AND uploaded — a missing file hides the whole block
                    // instead of printing "Not available".
                    var oldShowCategory = oldCaste !== '' && oldCaste !== 'unreversed' && !!s.category_document;
                    var oldShowDisability = oldChallenged === 'yes' && !!s.disability_document;
                    $('#inst-old-view-std-category-doc-wrap').toggle(oldShowCategory);
                    $('#inst-old-view-std-disability-doc-wrap').toggle(oldShowDisability);
                    if (oldCaste !== '' && oldCaste !== 'unreversed') {
                        setOldAcademicDoc('#inst-old-view-std-category-doc-link', '#inst-old-view-std-no-category-doc', s.category_document);
                    }
                    if (oldChallenged === 'yes') {
                        setOldAcademicDoc('#inst-old-view-std-disability-doc-link', '#inst-old-view-std-no-disability-doc', s.disability_document);
                    }

                    $('#inst-old-student-modal-loading').hide();
                    $('#inst-old-student-modal-body-content').show();
                } else {
                    $('#inst-old-student-modal-loading').hide();
                    $('#inst-old-student-modal-body-content').show();
                }
            }).fail(function() {
                $('#inst-old-student-modal-loading').html('<div class="alert alert-danger fze text-center m-4">Failed to load old student details.</div>');
            });
        });

        // ─── Load courses for old student edit modal ─────────────────────
        function loadInstOldEditCourses(dept, selectedCourse, thenLoadMonths) {
            if (!dept) {
                $('#inst-old-edit-course').html('<option value="">Select Department First</option>');
                return;
            }
            // OLD-student courses live in clg_skill_development (via clg_department_old),
            // NOT create_courses — same endpoint the old-student admission form uses.
            $.ajax({
                url: "{{ route('institute-old-courses-fetch') }}",
                method: 'GET',
                data: { department: dept },
                success: function(response) {
                    var $sel = $('#inst-old-edit-course');
                    $sel.empty().html('<option value="">Select Course</option>');
                    if (response.status == 200 && response.course) {
                        $.each(response.course, function(idx, val) {
                            var name = val.course || val.academic_course_name || '';
                            var selected = name === selectedCourse ? ' selected' : '';
                            $sel.append('<option value="' + name + '"' + selected + '>' + name + '</option>');
                        });
                    }
                    if (thenLoadMonths) thenLoadMonths();
                }
            });
        }

        // Cascade: department → course → batch, session → year → batch.
        // Changing any parent blanks its dependents RIGHT AWAY (before the AJAX
        // refresh returns), so a submit can never carry the old course/batch
        // with a new parent — and an unselected dependent fails the required
        // check on save, exactly like the create form.
        $(document).on('change', '#inst-old-edit-department', function() {
            $('#inst-old-edit-course').html('<option value="">Select Course</option>');
            $('#inst-old-edit-batch').html('<option value="">Select Batch</option>');
            loadInstOldEditCourses($(this).val(), '');
        });

        // Old-student edit modal: batch months follow course + session + year
        function loadInstOldEditMonths(selectedMonth) {
            var dept = $('#inst-old-edit-department').val();
            var course = $('#inst-old-edit-course').val();
            var session = $('#inst-old-edit-session').val();
            var year = $('#inst-old-edit-year').val();
            if (!dept || !course || !session) {
                $('#inst-old-edit-batch').html('<option value="">Select Batch</option>');
                return;
            }
            $.ajax({
                url: "{{ route('institute-old-batch-months-fetch') }}",
                method: 'GET',
                data: { department: dept, course: course, session: session, year: year },
                success: function(response) {
                    var $sel = $('#inst-old-edit-batch');
                    $sel.empty().html('<option value="">Select Batch</option>');
                    if (response.status == 200 && response.month) {
                        $.each(response.month, function(idx, val) {
                            var selected = String(val) === String(selectedMonth) ? ' selected' : '';
                            $sel.append('<option value="' + val + '"' + selected + '>' + val + '</option>');
                        });
                    }
                    // The stored batch must stay visible even when the current
                    // schedule no longer lists it (otherwise the edit looks
                    // empty and the required check refuses the save).
                    instEnsureSelectOption('#inst-old-edit-batch', selectedMonth);
                    $sel.val(selectedMonth || '');
                },
                error: function() {
                    $('#inst-old-edit-batch').html('<option value="">Select Batch</option>');
                    instEnsureSelectOption('#inst-old-edit-batch', selectedMonth);
                    $('#inst-old-edit-batch').val(selectedMonth || '');
                }
            });
        }
        $(document).on('change', '#inst-old-edit-course', function() {
            $('#inst-old-edit-batch').html('<option value="">Select Batch</option>');
            loadInstOldEditMonths('');
        });
        $(document).on('change', '#inst-old-edit-session', function() {
            populateYearFromSessionSelect('#inst-old-edit-session', '#inst-old-edit-year');
            $('#inst-old-edit-batch').html('<option value="">Select Batch</option>');
            loadInstOldEditMonths('');
        });
        $(document).on('change', '#inst-old-edit-year', function() {
            $('#inst-old-edit-batch').html('<option value="">Select Batch</option>');
            loadInstOldEditMonths('');
        });

        // ─── Edit Old Student Application (Modal) ────────────────────────
        $(document).on('click', '.inst-old-edit-std-btn', function() {
            var id = $(this).data('id');
            if (!id) {
                alert('Cannot edit: Student ID missing.');
                return;
            }
            $('#instOldStudentEditModal').modal('show');
            $('#inst-old-edit-modal-body-content').hide();
            $('#inst-old-edit-modal-loading').show();
            $('.edit-old-student-result').html('');
            $('#inst-old-edit-student-submit-btn').prop('disabled', false)
                .html('<i class="bi bi-check-lg me-1"></i> Save Changes');

            $.get('{{ route("institute-old-student-details", "") }}/' + id, function(response) {
                if (response.status === 200) {
                    var s = response.student;
                    $('#inst-old-edit-student-id').val(s.id);
                    $('#inst-old-edit-name').val(s.old_name || '');
                    $('#inst-old-edit-fathername').val(s.old_fathername || '');
                    $('#inst-old-edit-mothername').val(s.old_mothername || '');
                    $('#inst-old-edit-mobile').val(s.old_mobile_number || '');
                    $('#inst-old-edit-email').val(s.old_email || '');
                    $('#inst-old-edit-aadhaar').val(s.old_aadhaar_no || '');
                    $('#inst-old-edit-dob').val(response.dob_raw || '');
                    $('#inst-old-edit-gender').val(s.old_gender || '');
                    $('#inst-old-edit-caste').val(s.old_caste || '');
                    $('#inst-old-edit-religion').val(s.old_religion || '');
                    $('#inst-old-edit-blood').val(s.old_blood_grp || '');
                    $('#inst-old-edit-physicallychallenged').val(s.old_physicallychallenged || '');

                    // Every stored value must be visible, even when the current
                    // option lists no longer contain it (inactive session, course
                    // or department removed from the master list).
                    var dept = s.old_course_department || '';
                    instEnsureSelectOption('#inst-old-edit-department', dept);
                    $('#inst-old-edit-department').val(dept);

                    instEnsureSelectOption('#inst-old-edit-session', s.old_session);
                    $('#inst-old-edit-session').val(s.old_session || '');
                    // Year mirrors the session, batch months follow course+session+year
                    populateYearFromSessionSelect('#inst-old-edit-session', '#inst-old-edit-year');
                    var oldEditYear = s.year || s.old_year || '';
                    instEnsureSelectOption('#inst-old-edit-year', oldEditYear);
                    $('#inst-old-edit-year').val(oldEditYear);
                    loadInstOldEditCourses(dept, s.old_course || '', function() {
                        instEnsureSelectOption('#inst-old-edit-course', s.old_course);
                        $('#inst-old-edit-course').val(s.old_course || '');
                        loadInstOldEditMonths(s.old_months || '');
                    });
                    $('#inst-old-edit-nationality').val(s.old_nationality || '');
                    $('#inst-old-edit-village').val(s.old_village || '');
                    $('#inst-old-edit-post').val(s.old_post || '');
                    $('#inst-old-edit-city').val(s.old_city || '');
                    $('#inst-old-edit-district').val(s.old_district || '');
                    $('#inst-old-edit-state').val(s.old_state || '');
                    $('#inst-old-edit-zip').val(s.old_zip || '');

                    // Academic details (class 10 / 12 / professional)
                    $('#inst-old-edit-ten-school').val(s.old_class_tenschoolorinstitution || '');
                    $('#inst-old-edit-ten-board').val(s.old_class_tenboardorcouncil || '');
                    $('#inst-old-edit-ten-fullmarks').val(s.old_class_tenfullmarks || '');
                    $('#inst-old-edit-ten-obtained').val(s.old_class_tenmarksobtained || '');
                    $('#inst-old-edit-tw-school').val(s.old_class_twschoolinstitution || '');
                    $('#inst-old-edit-tw-board').val(s.old_class_twboardorcouncil || '');
                    $('#inst-old-edit-tw-fullmarks').val(s.old_class_twfullmarks || '');
                    $('#inst-old-edit-tw-obtained').val(s.old_class_twmarksobtained || '');
                    $('#inst-old-edit-prof-institution').val(s.old_class_professionalinstitution || '');
                    $('#inst-old-edit-prof-board').val(s.old_class_professionalboard || '');
                    $('#inst-old-edit-prof-fullmarks').val(s.old_class_professionalfullmarks || '');
                    $('#inst-old-edit-prof-obtained').val(s.old_class_professionalmarksobtained || '');

                    // Show the document already on file — it counts as present, so
                    // saving never forces a re-upload.
                    instS226ShowCurrentDoc('#inst-old-edit-current-profile', s.old_profile_img);
                    instS226ShowCurrentDoc('#inst-old-edit-current-aadhaar', s.old_aadhaar_img);
                    instS226ShowCurrentDoc('#inst-old-edit-current-ten-doc', s.old_class_tensupporteddocument);
                    instS226ShowCurrentDoc('#inst-old-edit-current-tw-doc', s.old_class_twsupporteddocument);
                    instS226ShowCurrentDoc('#inst-old-edit-current-prof-doc', s.old_class_professionalsupporteddocument);
                    $('#inst-old-edit-student-form').data('storedDocs', {
                        ten: s.old_class_tensupporteddocument || '',
                        tw: s.old_class_twsupporteddocument || '',
                        prof: s.old_class_professionalsupporteddocument || ''
                    });

                    var status = s.status || 'pending';
                    var badgeText = status === 'approved' ? 'Approved' : (status === 'rejected' || status === 'reject' ? 'Rejected' : 'Pending');
                    $('#inst-old-edit-modal-subtitle').text((s.old_name || '') + ' — App #' + (s.application_no || '') + ' (' + badgeText + ')');

                    $('#inst-old-edit-modal-loading').hide();
                    $('#inst-old-edit-modal-body-content').show();
                } else {
                    alert('Could not load old student details.');
                    $('#instOldStudentEditModal').modal('hide');
                }
            }).fail(function() {
                alert('Failed to load old student details.');
                $('#instOldStudentEditModal').modal('hide');
            });
        });

        // ─── Save edited old student application ─────────────────────────
        $(document).on('submit', '#inst-old-edit-student-form', function(e) {
            e.preventDefault();
            var btn = $('#inst-old-edit-student-submit-btn');
            var $editResult = $('.edit-old-student-result');
            var showEditError = function (msg) {
                $editResult.html('<div class="alert alert-danger alert-dismissible fade show fze" role="alert"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                if (typeof showLiveToast === 'function') showLiveToast('danger', 'Error', msg);
            };

            // ── Required fields — same rules the create form submits with ──
            // The dependent cascade fields (department → course → batch,
            // session → year → batch) are reset to empty when their parent
            // changes, so they must be re-picked before saving.
            var oldEditRequired = [
                { id: '#inst-old-edit-name', label: 'Student Name' },
                { id: '#inst-old-edit-fathername', label: "Father's Name" },
                { id: '#inst-old-edit-mothername', label: "Mother's Name" },
                { id: '#inst-old-edit-email', label: 'Email' },
                { id: '#inst-old-edit-gender', label: 'Gender' },
                { id: '#inst-old-edit-caste', label: 'Caste' },
                { id: '#inst-old-edit-religion', label: 'Religion' },
                { id: '#inst-old-edit-physicallychallenged', label: 'Physically Challenged' },
                { id: '#inst-old-edit-blood', label: 'Blood Group' },
                { id: '#inst-old-edit-department', label: 'Course Department' },
                { id: '#inst-old-edit-course', label: 'Course' },
                { id: '#inst-old-edit-session', label: 'Session' },
                { id: '#inst-old-edit-year', label: 'Year' },
                { id: '#inst-old-edit-batch', label: 'Batch Month' },
                { id: '#inst-old-edit-nationality', label: 'Nationality' },
                { id: '#inst-old-edit-dob', label: 'Date of Birth' },
                { id: '#inst-old-edit-village', label: 'Village' },
                { id: '#inst-old-edit-post', label: 'Post' },
                { id: '#inst-old-edit-city', label: 'City' },
                { id: '#inst-old-edit-district', label: 'District' },
                { id: '#inst-old-edit-state', label: 'State' },
                { id: '#inst-old-edit-zip', label: 'Zip Code' }
            ];
            for (var rq = 0; rq < oldEditRequired.length; rq++) {
                if (!($(oldEditRequired[rq].id).val() || '').trim()) {
                    showEditError(oldEditRequired[rq].label + ' is required!');
                    return;
                }
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($('#inst-old-edit-email').val() || '')) {
                showEditError('Please enter a valid email address!');
                return;
            }
            if (!/^\d{6}$/.test($('#inst-old-edit-zip').val() || '')) {
                showEditError('Zip code must be 6 digits long!');
                return;
            }

            // ── The same checks the admission (create) form runs ─────────────
            var oldEditNameRegex = /^[A-Za-z.'\s-]+$/;
            var oldEditNameFields = [
                { id: '#inst-old-edit-name', label: 'Student Name' },
                { id: '#inst-old-edit-fathername', label: "Father's Name" },
                { id: '#inst-old-edit-mothername', label: "Mother's Name" }
            ];
            for (var nf = 0; nf < oldEditNameFields.length; nf++) {
                var nameVal = ($(oldEditNameFields[nf].id).val() || '').trim();
                if (!nameVal || !oldEditNameRegex.test(nameVal)) {
                    showEditError(oldEditNameFields[nf].label + ' is required and should contain only letters, spaces, dots, hyphens and apostrophes!');
                    return;
                }
            }
            if (!/^\d{10}$/.test($('#inst-old-edit-mobile').val() || '')) {
                showEditError('Mobile number must be exactly 10 digits!');
                return;
            }
            if (!/^\d{12}$/.test($('#inst-old-edit-aadhaar').val() || '')) {
                showEditError('Aadhaar number must be exactly 12 digits!');
                return;
            }
            var oldEditDobVal = $('#inst-old-edit-dob').val();
            if (oldEditDobVal) {
                var oldEditDob = new Date(oldEditDobVal), oldEditToday = new Date();
                var oldEditAge = oldEditToday.getFullYear() - oldEditDob.getFullYear();
                var oldEditMonthDiff = oldEditToday.getMonth() - oldEditDob.getMonth();
                if (oldEditMonthDiff < 0 || (oldEditMonthDiff === 0 && oldEditToday.getDate() < oldEditDob.getDate())) {
                    oldEditAge--;
                }
                if (oldEditAge < 16) {
                    showEditError('Student must be at least 16 years old. Current age: ' + oldEditAge + ' years!');
                    return;
                }
            }

            // Academic sections — class 10th mandatory, 12th and professional
            // all-or-nothing. A document already on record counts as present, so
            // editing any field never forces a re-upload.
            var oldStoredDocs = $('#inst-old-edit-student-form').data('storedDocs') || {};
            var oldEditSections = [
                { label: 'Class 10th', stored: oldStoredDocs.ten, required: true,
                  fields: ['#inst-old-edit-ten-school', '#inst-old-edit-ten-board', '#inst-old-edit-ten-fullmarks', '#inst-old-edit-ten-obtained'],
                  doc: '#inst-old-edit-ten-doc' },
                { label: 'Class 12th', stored: oldStoredDocs.tw, required: false,
                  fields: ['#inst-old-edit-tw-school', '#inst-old-edit-tw-board', '#inst-old-edit-tw-fullmarks', '#inst-old-edit-tw-obtained'],
                  doc: '#inst-old-edit-tw-doc' },
                { label: 'Graduation/Professional', stored: oldStoredDocs.prof, required: false,
                  fields: ['#inst-old-edit-prof-institution', '#inst-old-edit-prof-board', '#inst-old-edit-prof-fullmarks', '#inst-old-edit-prof-obtained'],
                  doc: '#inst-old-edit-prof-doc' }
            ];
            for (var sec = 0; sec < oldEditSections.length; sec++) {
                var section = oldEditSections[sec];
                var anyFieldFilled = section.fields.some(function (sel) { return ($(sel).val() || '').trim() !== ''; });
                var newDoc = $(section.doc)[0].files[0];
                var hasDoc = !!newDoc || !!section.stored;

                if (!anyFieldFilled && !hasDoc) {
                    if (section.required) {
                        showEditError(section.label + ' details are required. Please fill all Class 10th fields (school, board, full marks, marks obtained, document).');
                        return;
                    }
                    continue; // untouched optional section
                }

                var anyFieldEmpty = section.fields.some(function (sel) { return ($(sel).val() || '').trim() === ''; });
                if (anyFieldEmpty || !hasDoc) {
                    showEditError(section.label + ' details are incomplete. If you start filling this section, all fields are required.');
                    return;
                }
            }

            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

            $.ajax({
                url: "{{ route('institute-update-old-student') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        $('.edit-old-student-result').html('<div class="alert alert-success alert-dismissible fade show fze" role="alert"><strong>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        setTimeout(function() {
                            $('#instOldStudentEditModal').modal('hide');
                            loadInstituteOldStudentApplications();
                        }, 1200);
                    } else {
                        $('.edit-old-student-result').html('<div class="alert alert-danger alert-dismissible fade show fze" role="alert"><strong>' + (response.message || 'Update failed.') + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var errs = Object.values(xhr.responseJSON.errors).flat();
                        msg = errs.join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('.edit-old-student-result').html('<div class="alert alert-danger alert-dismissible fade show fze" role="alert"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                }
            });
        });

                $(document).on('submit', '#personal-details-form-show', function(e) {
            e.preventDefault();
            let applicantName = $('#personal-details-form-show #applicant-first-name').val();
            let applicantFatherName = $('#personal-details-form-show #applicant-father-name').val();
            let applicantMotherName = $('#personal-details-form-show #applicant-mother-name').val();
            let applicantMobileno = $('#personal-details-form-show #applicant-mobile-no').val();
            let applicantEmail = $('#personal-details-form-show #applicant-email-id').val();
            let applicantAAdhaarno = $('#personal-details-form-show #applicant-aadhaar-no').val();
            let applicantCaste = $('#personal-details-form-show #applicant-caste').val();
            let applicantGender = $('#personal-details-form-show #applicant-gender').val();
            let applicantReligion = $('#personal-details-form-show #applicant-religion').val();
            let applicantPhysical = $('#personal-details-form-show #applicant-physicallychallenged').val();
            let applicantBloodGrp = $('#personal-details-form-show #applicant-blood-grp').val();
            let applicantCourseDepartment = $('#personal-details-form-show #applicant-course-department').val();
            let applicantCourse = $('#personal-details-form-show #applicant-course').val();
            let applicantMonth = $('#personal-details-form-show #applicant-months').val();
            let applicantSession = $('#personal-details-form-show #applicant-session').val();
            let applicantNationality = $('#personal-details-form-show #applicant-nationality').val();
            let applicantDistrict = $('#personal-details-form-show #applicant-district').val();
            let applicantVillage = $('#personal-details-form-show #applicant-village').val();
            let applicantCity = $('#personal-details-form-show #applicant-city').val();
            let applicantZip = $('#personal-details-form-show #applicant-zip').val();
            let applicantPost = $('#personal-details-form-show #applicant-post').val();
            let applicantState = $('#personal-details-form-show #applicant-state').val();
            let applicantDob = $('#personal-details-form-show #applicant-dob').val();
            let applicantProfile = $('#personal-details-form-show #applicant-profile-img')[0].files[0];
            let applicantAADHAR = $('#personal-details-form-show #applicant-aadhaar-img')[0].files[0];
            let applicantSignature = $('#personal-details-form-show #applicant-signature')[0].files[0];
            let formData = new FormData(this);
            if (applicantName == '' || applicantFatherName == '' || applicantMotherName == '' || applicantMobileno == '' || applicantEmail == '' || applicantAAdhaarno == '' || applicantCaste == '' || applicantGender == '' || applicantReligion == '' || applicantPhysical == '' || applicantBloodGrp == '' || applicantCourseDepartment == '' || applicantCourse == '' || applicantMonth == '' || applicantSession == '' || applicantNationality == '' || applicantDistrict == '' || applicantVillage == '' || applicantCity == '' || applicantZip == '' || applicantDob == '' || applicantPost == '' || applicantState == '' || !applicantProfile || !applicantAADHAR || !applicantSignature) {
                $('#personal-details-form-show .personal-details-form-show-result').html('<div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert"><strong>All fields are required!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                showLiveToast('danger', 'Error', 'All fields are required!');
                return;
            }
            if (!/^\d{10}$/.test(applicantMobileno)) {
                $('#personal-details-form-show .personal-details-form-show-result').html('<div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert"><strong>Mobile number must be exactly 10 digits!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                showLiveToast('danger', 'Error', 'Mobile number must be exactly 10 digits!');
                return;
            }
            if (!/^\d{12}$/.test(applicantAAdhaarno)) {
                $('#personal-details-form-show .personal-details-form-show-result').html('<div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert"><strong>Aadhaar number must be exactly 12 digits!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                showLiveToast('danger', 'Error', 'Aadhaar number must be exactly 12 digits!');
                return;
            }
            // Name fields: allow only letters, spaces, dots, hyphens and apostrophes
            let nameRegex = /^[A-Za-z.'\s-]+$/;
            let nameFields = [
                { id: '#personal-details-form-show #applicant-first-name', label: 'Student Name' },
                { id: '#personal-details-form-show #applicant-father-name', label: "Father's Name" },
                { id: '#personal-details-form-show #applicant-mother-name', label: "Mother's Name" }
            ];
            for (let field of nameFields) {
                let val = $(field.id).val().trim();
                if (val && !nameRegex.test(val)) {
                    $('#personal-details-form-show .personal-details-form-show-result').html(`<div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert"><strong>${field.label} should contain only letters, spaces, dots, hyphens and apostrophes!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
                    showLiveToast('danger', 'Error', field.label + ' should contain only letters, spaces, dots, hyphens and apostrophes!');
                    return;
                }
            }
            // DOB: minimum age 16 years
            if (applicantDob) {
                let dob = new Date(applicantDob);
                let today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                let m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                if (age < 16) {
                    $('#personal-details-form-show .personal-details-form-show-result').html(`<div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert"><strong>Student must be at least 16 years old. Current age: ${age} years!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
                    showLiveToast('danger', 'Error', 'Student must be at least 16 years old. Current age: ' + age + ' years!');
                    return;
                }
            }
            const submitForm = this;
            // Seat gate: refuse the POST when this batch has no seat limit or is full.
            if (!beginAdmissionSubmit(submitForm)) {
                return;
            }
            $.post({
                    url: "{{ route('add-institute-student-personal-details') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    complete: function() {
                        endAdmissionSubmit(submitForm);
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#personal-details-form-show').find('.personal-details-form-show-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                            showLiveToast('success', 'Success', response.message);
                            // If the institute wallet can't cover this course, warn about it
                            // alongside the success message (submission is still saved).
                            if (response.wallet_warning) {
                                $('#personal-details-form-show').find('.personal-details-form-show-result').append(
                                    '<div class="alert alert-warning fze alert-dismissible fade show mt-2" role="alert">'
                                    + '<strong>⚠ Insufficient Wallet Balance:</strong> ' + response.wallet_warning
                                    + '<button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>'
                                    + '</div>'
                                );
                                showLiveToast('warning', 'Insufficient Wallet', response.wallet_warning);
                            }
                            if (response.enrollment_no) {
                                $('#student-enrollment-no').val(response.enrollment_no);
                                $('#student-enrollment-no-two').val(response.enrollment_no);
                                $('#student-enrollment-no-three').val(response.enrollment_no);
                                $('#student-enrollment-no-four').val(response.enrollment_no);
                            } else if (response.application_no) {
                                $('#student-enrollment-no').val(response.application_no);
                                $('#student-enrollment-no-two').val(response.application_no);
                                $('#student-enrollment-no-three').val(response.application_no);
                                $('#student-enrollment-no-four').val(response.application_no);
                            }
                            // Switch to academic details tab after personal details saved
                            setTimeout(function() {
                                $('.online-application-view-data .col-md-9 .personal-details-form').hide();
                                $('.online-application-view-data .col-md-9 .academic-details-form').show();
                                $('.online-application-view-data .list-group .academic-details-li').siblings().removeClass('student-application-list').addClass('bg-transparent');
                                $('.online-application-view-data .list-group .academic-details-li').removeClass('bg-transparent').addClass('student-application-list');
                            }, 500);
                        }
                        setTimeout(function() {
                            $('#personal-details-form-show .btn-close').click();
                        }, 2000);
                    },
                    error: function(xhr, status, error) {
                        var errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        var errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key];
                            }
                        }
                        if (!errorMessages && xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessages = xhr.responseJSON.message;
                        }
                        if (!errorMessages) {
                            errorMessages = 'Something went wrong. Please try again.';
                        }
                        $('#personal-details-form-show').find('.personal-details-form-show-result').html('<div class="alert alert-info alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-frown me-3"></i>' + errorMessages + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        showLiveToast('danger', 'Error', String(errorMessages).replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim());
                        setTimeout(function() {
                            $('#personal-details-form-show .btn-close').click();
                        }, 4000);
                    }
                });
        });

$(document).on('submit', '#academic-basic-details-form-view', function(e) {
            e.preventDefault();
            let applicantClassTenschoolorinstitution = $('#academic-basic-details-form-view #applicant-class-tenschoolorinstitution').val();
            let applicantClassTenBoardCouncil = $('#academic-basic-details-form-view #applicant-class-tenboardorcouncil').val();
            let applicantClassTenFullMarks = $('#academic-basic-details-form-view #applicant-class-tenfullmarks').val();
            let applicantClassTenMarksObtained = $('#academic-basic-details-form-view #applicant-class-tenmarksobtained').val();
            let applicantClasstenSupportedDocument = $('#academic-basic-details-form-view #applicant-class-tensupporteddocument')[0].files[0];
            let applicantClassTwSchoolorInstitution = $('#academic-basic-details-form-view #applicant-class-twschoolinstitution').val();
            let applicantClasstwBoardorCouncil = $('#academic-basic-details-form-view #applicant-class-twboardorcouncil').val();
            let applicantTwFullmarks = $('#academic-basic-details-form-view #applicant-class-twfullmarks').val();
            let applicantTwMarksObtained = $('#academic-basic-details-form-view #applicant-class-twmarksobtained').val();
            let applicantTwSupporteddocument = $('#academic-basic-details-form-view #applicant-class-twsupporteddocument')[0].files[0];
            let formData = new FormData(this);

            // Determine if 12th is required based on course eligibility level
            var courseEligibility = $('#inst-selected-course-eligibility').val();
            var courseLevel = (typeof eligibilityLevels !== 'undefined' && eligibilityLevels[courseEligibility]) ? eligibilityLevels[courseEligibility] : 0;
            var lastQualification = $('#inst-last-qualification').val();
            var studentLevel = (typeof eligibilityLevels !== 'undefined' && eligibilityLevels[lastQualification]) ? eligibilityLevels[lastQualification] : 0;
            var requireTwelfth = (studentLevel === 2 || studentLevel === 3 || studentLevel === 5);

            // Validate 10th fields (always required)
            if (applicantClassTenschoolorinstitution == "" || applicantClassTenBoardCouncil == "" || applicantClassTenFullMarks == "" || applicantClassTenMarksObtained == "" || !applicantClasstenSupportedDocument) {
                $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html(`

                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All 10th class fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }

            // Validate 12th fields only if required by eligibility level
            if (requireTwelfth && (applicantClassTwSchoolorInstitution == "" || applicantClasstwBoardorCouncil == "" || applicantTwFullmarks == "" || applicantTwMarksObtained == "" || !applicantTwSupporteddocument)) {
                $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html(`

                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All 12th class fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }

            $.post({
                url: "{{ route('add-student-academic-basic-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        var appNo = response.enrollment_no || response.application_no || '';
                        var successMsg = response.message;
                        if (appNo) {
                            successMsg += '<br><strong>Application No: ' + appNo + '</strong>';
                        }
                        $('#academic-basic-details-form-view').find('.academic-basic-details-form-view-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${successMsg}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        showLiveToast('success', 'Success', response.message + (appNo ? ' — Application No: ' + appNo : ''));
                    }

                    setTimeout(() => {
                        $('#academic-basic-details-form-view .btn-close').click();
                    }, 2000);

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#academic-basic-details-form-view').find('.academic-basic-details-form-view-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });
        $(document).on('change', '#inst-last-qualification', function() {
            updateInstAcademicFields();
            validateInstAcademicEligibility($(this).val(), $('#inst-selected-course-eligibility').val());
        });

        // ── Course details panel (same as admin) ─────────────────────────
        $(document).on('change', '#applicant-course', function() {
            const course = $(this).val();
            // The course list already carries each course's eligibility on the
            // option, so the academic step can gate on it immediately instead of
            // waiting for a round trip (that request used to be admin-only).
            const optionEligibility = $(this).find('option:selected').data('eligibility') || '';
            if (course && optionEligibility) {
                $('#inst-selected-course-eligibility').val(optionEligibility);
                $('#inst-min-criteria-course').text(course);
                $('#inst-min-criteria-eligibility').text(optionEligibility);
                $('#inst-min-criteria-banner').show();
            }
            if (!course) {
                $('#inst-course-info-panel').hide();
                $('#inst-selected-course-eligibility').val('');
                $('#inst-min-criteria-banner').hide();
                return;
            }
            $.ajax({
                url: '/academics/course-details',
                type: 'GET',
                data: { course: course },
                success: function(res) {
                    if (res.success) {
                        const c = res.course;
                        const fmt = v => '₹' + Number(v).toLocaleString('en-IN');
                        $('#inst-course-info-panel-eligibility').val(c.eligibility);
                        $('#inst-course-info-panel-duration').val(c.duration);
                        $('#inst-course-info-panel-admission-fees').val(fmt(c.admission_fees));
                        $('#inst-course-info-panel-registration-fees').val(fmt(c.registration_fees));
                        $('#inst-course-info-panel-semyearly-fees').val(fmt(c.semoryearly_fees));
                        $('#inst-course-info-panel-total-fees').val(fmt(c.total_fees));
                        $('#inst-selected-course-eligibility').val(c.eligibility || '');
                        // Minimum criteria banner on the academic step (same as online admission)
                        $('#inst-min-criteria-course').text(course);
                        $('#inst-min-criteria-eligibility').text(c.eligibility || 'N/A');
                        $('#inst-min-criteria-banner').show();
                        validateInstAcademicEligibility($('#inst-last-qualification').val(), c.eligibility || '');
                        $('#inst-course-info-panel').show();
                        if ($('#applicant-session').val()) fetchFeePreview();
                    }
                }
            });
        });

        // Keep the min-criteria banner in sync when the academic step is opened
        // (personal step already saved the course by this point).
        $(document).on('click', '.online-application-view-data .list-group .academic-details-li', function() {
            const course = $('#personal-details-form-show #applicant-course').val();
            if (course) {
                // Restore the eligibility from the selected option if a reset
                // cleared the hidden field — otherwise the academic step would
                // refuse the save with "Please submit personal details first".
                const elig = $('#inst-selected-course-eligibility').val()
                    || ($('#personal-details-form-show #applicant-course option:selected').data('eligibility') || '');
                if (elig) $('#inst-selected-course-eligibility').val(elig);
                $('#inst-min-criteria-course').text(course);
                $('#inst-min-criteria-eligibility').text(elig || 'N/A');
                $('#inst-min-criteria-banner').show();
            }
        });

        // Track session dates for the new student admission form.
        var _instNewSessionDates = {};

        // ── Batch months population (same as admin) ───────────────────────
        function populateInstBatchMonths() {
            // Session change → fetch session start/end dates + populate year
            $(document).on('change', '#applicant-session', function() {
                const session = $(this).val();
                _instNewSessionDates = {};
                if (session) {
                    // The session options already have data-start / data-end attributes
                    // (rendered from AcademicSession.start_date / end_date).
                    const $opt = $('#applicant-session option[value="' + session + '"]');
                    if ($opt.length && $opt.data('start') && $opt.data('end')) {
                        _instNewSessionDates[session] = {
                            start: $opt.data('start'),
                            end:   $opt.data('end')
                        };
                    }
                }
                populateYearFromSessionSelect('#applicant-session', '#applicant-year');
                loadInstBatchMonths();
            });

            // Year change → re-filter months
            $(document).on('change', '#applicant-year', function() {
                loadInstBatchMonths();
            });

            // Course change → reset + reload
            $(document).on('change', '#applicant-course', function() {
                _instNewSessionDates = {};
                loadInstBatchMonths();
            });

            loadInstBatchMonths();
        }

        function loadInstBatchMonths() {
            const course  = $('#applicant-course').val();
            const session = $('#applicant-session').val();
            const year    = $('#applicant-year').val();
            if (!course || !session) {
                $('#applicant-months').html('<option value="">Select Course and Session First</option>');
                return;
            }
            $.ajax({
                // The institute panel's own route: /academics/batches is behind the
                // admin guard, so a centre session gets a login redirect there and
                // the month list never sees the selected year's window.
                url: "{{ route('institute-batch-months-fetch') }}",
                type: 'GET',
                data: {
                    department: $('#applicant-course-department').val(),
                    course: course,
                    session: session,
                    year: year
                },
                success: function(res) {
                    if (res.success && res.batches && res.batches.length > 0) {
                        let opts = '<option value="">Select Month</option>';
                        res.batches.forEach(function(m) { opts += '<option value="' + m + '" class="main-font fze text-capitalize">' + m + '</option>'; });
                        $('#applicant-months').html(opts);
                    } else {
                        $('#applicant-months').html('<option value="">No batch found</option>');
                    }
                },
                error: function() {
                    // Batch months are authoritative — never fall back to a
                    // hard-coded month list (same as the old / 22-26 forms).
                    $('#applicant-months').html('<option value="">No batch found</option>');
                }
            });
        }
        populateInstBatchMonths();
        // Category / disability certificates on the new, old and 22-26 forms.
        initAdmissionDocuments('applicant');
        initAdmissionDocuments('old');
        initAdmissionDocuments('s226');

        // No seat gate on any admission form: the institute can always submit. The
        // student waits as PENDING and only the admin's approval checks the seat
        // (create it / increase the limit in Academics → … → Occupied first).
        // The old-student admission form has NO seat gate: an institute may always
        // submit it. A full / not-yet-created batch is saved as PENDING and the seat
        // is checked by the admin at approval time.

        // ── Academic submit with eligibility gate ────────────────────────
        $(document).off('submit', '#academic-basic-details-form-view').on('submit', '#academic-basic-details-form-view', function(e) {
            e.preventDefault();
            if (!validateInstAcademicEligibility($('#inst-last-qualification').val(), $('#inst-selected-course-eligibility').val())) return;
            const formData = new FormData(this);
            $.post({
                url: "{{ route('add-student-academic-basic-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 'success') {
                        // Reset BOTH steps first (the reset also clears the result
                        // div), then put the confirmation box back — the box stays
                        // exactly as it was, it is the only thing left on screen
                        // once the form is blank again.
                        if (window.resetNewAdmissionForms) window.resetNewAdmissionForms();
                        $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze"><h5 class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-2"></i>Application Submitted!</h5><p class="mb-1 fze-1">Application No: <strong>' + (response.application_no || '') + '</strong></p><p class="mb-0">' + (response.message || 'Student is now in the pending list awaiting admin approval.') + '</p><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        showLiveToast('success', 'Submitted', 'Student moved to pending list for admin approval.');
                        // New application was created — show it in the applications list
                        loadInstituteStudentApplications();
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                    let msg = ''; for (let k in errors) { if (errors.hasOwnProperty(k)) msg += errors[k] + ' '; }
                    if (!msg && xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze"><strong><i class="bi bi-emoji-frown me-3"></i>' + (msg || 'Error saving.') + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                }
            });
        });

        // Admission form session options by department:
        //  - Syllabus department  → all sessions available
        //  - No-syllabus department → only the set current session (no old
        //    sessions), validated against the session start/end dates and
        //    today's world time.
        var noSyllabusDeptList = @json($noSyllabusDepartments ?? []);
        function filterAdmissionSessions(dept) {
            var $sel = $('#applicant-session');
            if (!$sel.length) return;
            if (!dept || noSyllabusDeptList.indexOf(dept) === -1) {
                // No department selected, or a syllabus department → all sessions
                $sel.find('option').show();
                return;
            }
            var today = new Date(); today.setHours(0,0,0,0);
            $sel.find('option').each(function() {
                var $opt = $(this);
                var isCurrent = String($opt.data('is-current') || '') === '1';
                var startRaw = $opt.data('start'), endRaw = $opt.data('end');
                var inRange = true;
                if (startRaw && endRaw) {
                    var start = new Date(startRaw + 'T00:00:00');
                    var end = new Date(endRaw + 'T00:00:00');
                    inRange = today >= start && today <= end;
                }
                $opt.toggle(isCurrent && inRange);
            });
        }

        $(this).on('change', '#applicant-course-department', function() {
            let val = $(this).val();
            // Syllabus departments only offer the set current session (no old sessions),
            // validated against the session start/end dates and today's world time.
            if (typeof filterAdmissionSessions === 'function') filterAdmissionSessions(val);
            // Reset course panel and eligibility when department changes
            $('#inst-course-info-panel').hide();
            $('#inst-selected-course-eligibility').val('');
            $.ajax({
                url: "{{ route('course-fetch-institute') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: val
                },
                success: function(response) {
                    if (response.status == 200) {
                        $('#applicant-course').empty();
                        $('#applicant-course').html('<option value="">Choose Course</option>');
                        $.each(response.course, function(index, value) {
                            var fees = value.academic_total_fees || 0;
                            $('#applicant-course').append('<option value="' + value.academic_course_name + '" data-fees="' + fees + '" data-eligibility="' + (value.choose_eligibility || '') + '" data-duration="' + (value.choose_duration || '') + '" data-admission-fees="' + (value.academic_admission_fees || '') + '" data-registration-fees="' + (value.academic_registration_fees || '') + '" data-semyearly-fees="' + (value.academic_semoryearly_fees || '') + '" class="text-capitalize main-font fze">' + value.academic_course_name + '</option>');
                        });
                    } else {
                        $('#applicant-course').append(`
                                    <option value="" class="text-capitalize main-font fze">Choose Department first!</option>
                                `);
                    }
                }
            });
        });

        $(this).on('change', '#applicant-course', function() {
            var courseValue = $(this).val();
            if (!courseValue) {
                $('#course-fees-display').hide();
            }
            // Track the selected course's duration — fees are unique per course + duration
            $('#applicant-course-duration').val($(this).find('option:selected').data('duration') || '');
            // Fee preview updates when session is also selected
            const session = $('#applicant-session').val();
            if (session) fetchFeePreview();
        });

        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

        paginateOldTables();
        $(this).find('.admin-application-table').each(function() { if ($(this).find('tbody tr').length && $(this).find('tbody tr:first td').length > 1) { $(this).DataTable({ ordering: false }); } });

        $(document).find('.class-tenthdetails-form, .class-twelvethdetails-form, .professional-course-form').hide();
        $(document).on('click', '.class-tenthdetails', function() {
            $('.class-tenthdetails-form').slideToggle();
        });
        $(document).on('click', '.class-twelvethdetails', function() {
            $('.class-twelvethdetails-form').slideToggle();
        });
        $(document).on('click', '.professional-course', function() {
            $('.professional-course-form').slideToggle();
        });

        // OLD academics cascade: department → course (clg_skill_development)
        $(this).on('change', '#old-course-department', function() {
            let val = $(this).val();
            $('#old-course').html('<option value="">Choose Course</option>');
            $('#old-months').html('<option value="">Choose Months</option>');
            $('#old-fee-preview').hide();
            $('#old-course-duration').val('');
            if (!val) return;
            $.ajax({
                url: "{{ route('institute-old-courses-fetch') }}",
                method: 'GET',
                data: { department: val },
                success: function(response) {
                    if (response.status == 200 && response.course && response.course.length) {
                        $('#old-course').html('<option value="">Choose Course</option>');
                        $.each(response.course, function(index, value) {
                            $('#old-course').append(`
                                    <option value="${value.course}" data-duration="${value.duration || ''}" class="text-capitalize main-font fze">${value.course}</option>
                                `);
                        });
                    } else {
                        $('#old-course').html('<option value="" class="text-capitalize main-font fze">No course found</option>');
                    }
                }
            });
        });

        // Track session dates for the old student admission form.
        var _instOldSessionDates = {};

        // OLD academics cascade: session → batch months (batch_schedule_old), dependent on course
        function loadOldBatchMonths() {
            var dept = $('#old-course-department').val();
            var course = $('#old-course').val();
            var session = $('#old-session').val();
            var year = $('#old-year').val();
            if (!dept || !course || !session) {
                $('#old-months').html('<option value="">Choose Months</option>');
                return;
            }
            $.ajax({
                url: "{{ route('institute-old-batch-months-fetch') }}",
                method: 'GET',
                data: { department: dept, course: course, session: session, year: year },
                success: function(response) {
                    if (response.status == 200 && response.month && response.month.length) {
                        $('#old-months').html('<option value="">Choose Months</option>');
                        $.each(response.month, function(index, value) {
                            $('#old-months').append(`
                                    <option value="${value}" class="text-capitalize main-font fze">${value}</option>
                                `);
                        });
                    } else {
                        $('#old-months').html('<option value="" class="text-capitalize main-font fze">No batch found</option>');
                    }
                }
            });
        }

        // OLD academics: live fee preview — shown only after BOTH course and
        // session are chosen (fee depends on the session)
        function fetchOldFeePreview() {
            const course = $('#old-course').val();
            const session = $('#old-session').val();
            const duration = $('#old-course-duration').val() || '';
            if (!course || !session) {
                $('#old-fee-preview').hide();
                return;
            }
            $.get("{{ route('institute-resolve-old-fee') }}", { course: course, session: session, duration: duration }, function(res) {
                if (res.status === 200) {
                    const amount = '\u20B9' + parseFloat(res.fee).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    // Show only the money amount — NOT the allotted fee tier text
                    // (e.g. 'Old Fee 3'). The allotted tier is internal only.
                    const alertClass = res.is_current_session ? 'alert-success' : 'alert-warning';
                    $('#old-fee-preview-amount').text(amount);
                    $('#old-fee-preview-alert').removeClass('alert-success alert-warning alert-info').addClass(alertClass);
                    $('#old-fee-preview').show();
                }
            }).fail(function() {
                $('#old-fee-preview').hide();
            });
        }

        $(document).on('change', '#old-session', function() {
            _instOldSessionDates = {};
            loadOldBatchMonths();
            fetchOldFeePreview();
            populateYearFromSessionSelect('#old-session', '#old-year');
        });
        $(document).on('change', '#old-year', function() {
            loadOldBatchMonths();
        });
        $(document).on('change', '#old-course', function() {
            // Track the selected course's duration — fees are unique per course + duration
            $('#old-course-duration').val($(this).find('option:selected').data('duration') || '');
            _instOldSessionDates = {};
            loadOldBatchMonths();
            fetchOldFeePreview();
        });

        $(this).on('submit', '#old-student-admission', function(e) {
            e.preventDefault();
            let form = $(this);

            // ── Academic details validation ───────────────────────────────
            // Class 10th: if any field is filled, all are required
            const $tenthSchool  = $('#old-class-tenschoolorinstitution').val().trim();
            const $tenthBoard   = $('#old-class-tenboardorcouncil').val().trim();
            const $tenthFull    = $('#old-class-tenfullmarks').val().trim();
            const $tenthMarks   = $('#old-class-tenmarksobtained').val().trim();
            const $tenthDoc     = $('#old-class-tensupporteddocument')[0].files[0];
            const $tenthFilled  = $tenthSchool || $tenthBoard || $tenthFull || $tenthMarks || $tenthDoc;
            if ($tenthFilled) {
                if (!$tenthSchool || !$tenthBoard || !$tenthFull || !$tenthMarks || !$tenthDoc) {
                    form.find('.result-old-student-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>Class 10th details are incomplete.</strong> If you start filling 10th details, all fields are required.
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', 'Class 10th details are incomplete.');
                    return;
                }
            } else {
                form.find('.result-old-student-admission').html(`
                    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                        <strong>Class 10th details are required.</strong> Please fill all Class 10th fields (school, board, full marks, marks obtained, document).
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                showLiveToast('danger', 'Error', 'Class 10th details are required.');
                return;
            }

            // Class 12th: if any field is filled, all are required
            const $twSchool   = $('#old-class-twschoolinstitution').val().trim();
            const $twBoard    = $('#old-class-twboardorcouncil').val().trim();
            const $twFull     = $('#old-class-twfullmarks').val().trim();
            const $twMarks    = $('#old-class-twmarksobtained').val().trim();
            const $twDoc      = $('#old-class-twsupporteddocument')[0].files[0];
            const $twFilled   = $twSchool || $twBoard || $twFull || $twMarks || $twDoc;
            if ($twFilled) {
                if (!$twSchool || !$twBoard || !$twFull || !$twMarks || !$twDoc) {
                    form.find('.result-old-student-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>Class 12th details are incomplete.</strong> If you start filling 12th details, all fields are required.
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', 'Class 12th details are incomplete.');
                    return;
                }
            }

            // Graduation/Professional: if any field is filled, all are required
            const $profInst   = $('#old-class-professionalinstitution').val().trim();
            const $profBoard  = $('#old-class-professionalboard').val().trim();
            const $profFull   = $('#old-class-professionalfullmarks').val().trim();
            const $profMarks  = $('#old-class-professionalmarksobtained').val().trim();
            const $profDoc    = $('#old-class-professionalsupporteddocument')[0].files[0];
            const $profFilled = $profInst || $profBoard || $profFull || $profMarks || $profDoc;
            if ($profFilled) {
                if (!$profInst || !$profBoard || !$profFull || !$profMarks || !$profDoc) {
                    form.find('.result-old-student-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>Graduation/Professional details are incomplete.</strong> If you start filling these fields, all are required.
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', 'Graduation/Professional details are incomplete.');
                    return;
                }
            }

            let oldMobile = $('#old-mobile-number').val();
            let oldAadhaar = $('#old-aadhaar-no').val();
            if (!/^\d{10}$/.test(oldMobile)) {
                form.find('.result-old-student-admission').html(`
                    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                        <strong>Mobile number must be exactly 10 digits!</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                showLiveToast('danger', 'Error', 'Mobile number must be exactly 10 digits!');
                return;
            }
            if (!/^\d{12}$/.test(oldAadhaar)) {
                form.find('.result-old-student-admission').html(`
                    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                        <strong>Aadhaar number must be exactly 12 digits!</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                showLiveToast('danger', 'Error', 'Aadhaar number must be exactly 12 digits!');
                return;
            }
            // Name fields: allow only letters, spaces, dots, hyphens and apostrophes
            let nameRegex = /^[A-Za-z.'\s-]+$/;
            let nameFields = [
                { id: '#old-name', label: 'Student Name' },
                { id: '#old-fathername', label: "Father's Name" },
                { id: '#old-mothername', label: "Mother's Name" }
            ];
            for (let field of nameFields) {
                let val = $(field.id).val().trim();
                if (val && !nameRegex.test(val)) {
                    form.find('.result-old-student-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>${field.label} should contain only letters, spaces, dots, hyphens and apostrophes!</strong>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', field.label + ' should contain only letters, spaces, dots, hyphens and apostrophes!');
                    return;
                }
            }
            // DOB: minimum age 16 years
            let dobVal = $('#old-dob').val();
            if (dobVal) {
                let dob = new Date(dobVal);
                let today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                let m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                if (age < 16) {
                    form.find('.result-old-student-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>Student must be at least 16 years old. Current age: ${age} years!</strong>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', 'Student must be at least 16 years old. Current age: ' + age + ' years!');
                    return;
                }
            }
            const submitForm = this;
            if (!beginAdmissionSubmit(submitForm)) {
                return;
            }
            $.ajax({
                url: "{{ route('institute-old-student-admission') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                complete: function() {
                    endAdmissionSubmit(submitForm);
                },
                success: function(response) {
                    if (response.status == 200) {
                        form.trigger('reset');
                        $('#old-fee-preview').hide();
                        $('#old-months').html('<option value="">Choose Months</option>');
                        form.find('.result-old-student-admission').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                ${response.message}
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        showLiveToast('success', 'Success', response.message);
                        // If the institute wallet can't cover this course, warn about it
                        // alongside the success message (submission is still saved).
                        if (response.wallet_warning) {
                            form.find('.result-old-student-admission').append(`
                                <div class="alert alert-warning fze alert-dismissible fade show mt-2" role="alert">
                                    <strong>⚠ Insufficient Wallet Balance:</strong> ${response.wallet_warning}
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            showLiveToast('warning', 'Insufficient Wallet', response.wallet_warning);
                        }
                        // Re-fetch the applications so the new one appears
                        // in the pending list without a page reload
                        loadInstituteOldStudentApplications();
                        // Admission fees come out of the wallet — refresh its balance too
                        loadDashboardWalletBalance();
                    }
                },
                error: function(xhr) {
                    let message = 'Something went wrong. Please try again.';
                    if (xhr.status === 422) {
                        const errors = (xhr.responseJSON && xhr.responseJSON.errors) ? xhr.responseJSON.errors : null;
                        if (errors) {
                            message = '<ul>';
                            for (const key in errors) {
                                if (errors.hasOwnProperty(key)) {
                                    message += `<li>${errors[key][0]}</li>`;
                                }
                            }
                            message += '</ul>';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    form.find('.result-old-student-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            ${message}
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', String(message).replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim());
                }
            });
        });

        // ─── Passout JS ──────────────────────────────────────────
        (function() {
            function loadPassoutRequests() {
                $.ajax({
                    url: "{{ url('institute/passout') }}",
                    method: 'GET',
                    success: function(data) {
                        if (data.status === 200) {
                            if (data.passout_requests.length === 0) {
                                $('#passout-requests-table').html('<p class="fze main-font text-muted text-center">No passout requests yet.</p>');
                                return;
                            }
                            var html = '<table class="table table-bordered table-striped"><thead><tr><th class="fze main-font text-capitalize">enrollment no</th><th class="fze main-font text-capitalize">name</th><th class="fze main-font text-capitalize">course</th><th class="fze main-font text-capitalize text-center">status</th><th class="fze main-font text-capitalize text-center">date</th><th class="fze main-font text-capitalize text-center">actions</th></tr></thead><tbody>';
                            data.passout_requests.forEach(function(req) {
                                var badge = req.status === 'approved' ? 'bg-success' : (req.status === 'rejected' ? 'bg-danger' : 'bg-warning');
                                html += '<tr><td class="fze main-font">' + req.enrollment_no + '</td><td class="fze main-font text-capitalize">' + req.student_name + '</td><td class="fze main-font text-capitalize">' + req.course_name + '</td><td class="fze main-font text-center"><span class="badge ' + badge + '">' + req.status + '</span></td><td class="fze main-font text-center">' + req.requested_at + '</td>';
                                if (req.status === 'approved') {
                                    html += '<td class="fze main-font text-center"><a href="{{ url("institute/passout/consolidated-marksheet") }}/' + req.enrollment_no + '" target="_blank" class="btn btn-primary btn-sm">Marksheet</a> <a href="{{ url("institute/passout/migration-card") }}/' + req.enrollment_no + '" target="_blank" class="btn btn-info btn-sm">Migration</a> <a href="{{ url("institute/passout/transcript-card") }}/' + req.enrollment_no + '" target="_blank" class="btn btn-secondary btn-sm">Transcript</a></td>';
                                } else if (req.status === 'rejected') {
                                    html += '<td class="fze main-font text-center text-danger">' + (req.rejected_reason || 'N/A') + '</td>';
                                } else {
                                    html += '<td class="fze main-font text-center text-muted">Awaiting Approval</td>';
                                }
                                html += '</tr>';
                            });
                            html += '</tbody></table>';
                            $('#passout-requests-table').html(html);
                        }
                    },
                    error: function() {
                        $('#passout-requests-table').html('<p class="fze main-font text-danger text-center">Failed to load passout requests.</p>');
                    }
                });
            }

            $('#v-pills-passout-students-tab').on('shown.bs.tab', function() {
                loadPassoutRequests();
            });

            $('#check-passout-eligibility-btn').on('click', function() {
                var enroll = $('#passout-enrollment-input').val().trim();
                if (!enroll) {
                    $('.passout-check-result').html('<div class="alert alert-danger fze">Please enter an enrollment number.</div>');
                    return;
                }
                var btn = $(this);
                btn.prop('disabled', true).text('Checking...');
                $.ajax({
                    url: "{{ url('institute/passout/check') }}/" + enroll,
                    method: 'GET',
                    success: function(data) {
                        btn.prop('disabled', false).text('Check Eligibility');
                        if (data.eligible) {
                            var preview = '';
                            if (data.result_preview) {
                                preview = '<hr><p class="mb-1"><strong>Result Preview:</strong> ' + data.result_preview.percentage + '% | ' + data.result_preview.division + ' | ' + data.result_preview.result + '</p>';
                            }
                            $('#eligibility-result').show().html('<div class="alert alert-success fze"><h6 class="fw-bold">Eligible for Passout</h6><p class="mb-1">Name: <strong>' + data.student.name + '</strong></p><p class="mb-1">Course: <strong>' + data.course_name + '</strong></p><p class="mb-1">Years Completed: <strong>' + data.marksheet_years_entered + '/' + data.course_duration_years + '</strong></p>' + preview + '<button class="btn btn-success btn-sm mt-2 submit-passout-btn" data-enrollment="' + enroll + '">Submit Passout Request</button></div>');
                            $('.passout-check-result').html('');
                        } else {
                            var reasons = data.reasons_blocked.map(function(r) { return '<li>' + r + '</li>'; }).join('');
                            $('#eligibility-result').show().html('<div class="alert alert-danger fze"><h6 class="fw-bold">Not Eligible</h6><ul class="mb-0">' + reasons + '</ul></div>');
                            $('.passout-check-result').html('');
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text('Check Eligibility');
                        var msg = 'Eligibility check failed.';
                        try { var r = JSON.parse(xhr.responseText); msg = r.reasons_blocked ? r.reasons_blocked.join('<br>') : (r.message || msg); } catch(e) {}
                        $('#eligibility-result').show().html('<div class="alert alert-danger fze">' + msg + '</div>');
                    }
                });
            });

            $(document).on('click', '.submit-passout-btn', function() {
                var enroll = $(this).data('enrollment');
                var btn = $(this);
                btn.prop('disabled', true).text('Submitting...');
                $.ajax({
                    url: "{{ url('institute/passout/request') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        enrollment_no: enroll
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            $('.passout-check-result').html('<div class="alert alert-success fze">' + response.message + '</div>');
                            $('#eligibility-result').hide();
                            $('#passout-enrollment-input').val('');
                            loadPassoutRequests();
                        }
                        btn.prop('disabled', false).text('Submit Passout Request');
                    },
                    error: function(xhr) {
                        var msg = 'Request failed.';
                        try { var r = JSON.parse(xhr.responseText); msg = r.message || msg; } catch(e) {}
                        $('.passout-check-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                        btn.prop('disabled', false).text('Submit Passout Request');
                    }
                });
            });

            loadPassoutRequests();
        })();

        // ─── Student Lookup ─────────────────────────────────────
        $('#student-lookup-btn').on('click', function() {
            var id = $('#student-lookup-input').val().trim();
            if (!id) {
                $('#student-lookup-result').html('<div class="alert alert-danger fze">Please enter enrollment or application number.</div>');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).text('Searching...');
            $.ajax({            url: "{{ url('institute/student/lookup') }}/" + id,
                    method: 'GET',
                success: function(data) {
                    btn.prop('disabled', false).text('Search');
                    if (data.status === 200) {
                        var s = data.student;
                        $('#student-lookup-result').html('');
                        $('#student-lookup-details').show().html('<div class="card border-0 bg-light"><div class="card-body"><table class="table table-bordered mb-0"><tr><th class="fze main-font" style="width:30%;">Name</th><td class="fze main-font text-capitalize">' + s.name + '</td></tr><tr><th class="fze main-font">Father Name</th><td class="fze main-font text-capitalize">' + s.father_name + '</td></tr><tr><th class="fze main-font">Enrollment No</th><td class="fze main-font">' + s.enrollment_no + '</td></tr><tr><th class="fze main-font">Course</th><td class="fze main-font text-capitalize">' + s.course + '</td></tr><tr><th class="fze main-font">Institute</th><td class="fze main-font text-capitalize">' + s.institute + '</td></tr><tr><th class="fze main-font">Status</th><td><span class="badge ' + (s.status === 'approved' ? 'bg-success' : 'bg-secondary') + '">' + s.status + '</span></td></tr><tr><th class="fze main-font">Student Type</th><td class="fze main-font text-capitalize">' + s.type.replace(/_/g, ' ') + '</td></tr></table></div></div>');
                    } else {
                        $('#student-lookup-details').hide();
                        $('#student-lookup-result').html('<div class="alert alert-warning fze">' + data.message + '</div>');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).text('Search');
                    var msg = 'Lookup failed.';
                    try { var r = JSON.parse(xhr.responseText); msg = r.message || msg; } catch(e) {}
                    $('#student-lookup-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

        // ─── Dashboard wallet balance (fetch on tab open / page load) ─────
        function loadDashboardWalletBalance() {
            if (document.hidden) return;
            $.get("{{ route('institute-wallet-balance') }}", function(data) {
                if (data && data.status === 200) {
                    $('#dashboard-wallet-balance').text('\u20B9' + Number(data.balance).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                }
            });
        }
        $('#v-pills-dashboard-tab').on('shown.bs.tab', loadDashboardWalletBalance);
        loadDashboardWalletBalance();

        // ─── Renewal (fetch fresh info each time the sidebar tab is opened) ─
        $('#v-pills-renewal-tab').on('shown.bs.tab', function() {
            if (typeof window.loadRenewalInfo === 'function') window.loadRenewalInfo();
        });

        // ═══════════════════════════════════════════════════════════════════
        // ATTENDANCE RECORD (22-26 + new) — transcript flow without marks.
        // One generic module; `cfg` supplies the per-cohort routes/ids so the
        // two cohorts can never drift apart.
        // ═══════════════════════════════════════════════════════════════════
        (function () {
            var CSRF = '{{ csrf_token() }}';

            var COHORTS = {
                '22_26': {
                    key: '226',
                    section: '22_26',
                    label: '22-26',
                    listUrl: '{{ route("institute-226-attendance-records") }}',
                    requestUrl: '{{ route("institute-226-attendance-record-request") }}',
                    subjectsUrl: '{{ url("institute/226-attendance-record/subjects") }}',
                    saveUrl: '{{ route("institute-226-attendance-record-hours") }}',
                    submitUrl: '{{ route("institute-226-attendance-record-submit") }}',
                    printUrl: '{{ url("institute/226-attendance-record/print") }}',
                    enrollmentInput: '#inst-226-a-enrollment',
                    modeRadio: 'mode-226-attendance-record-new',
                    requestBtn: '#inst-226-a-request-btn',
                    requestResult: '.result-inst-226-a-request',
                    modeNote: '#inst-226-a-mode-note',
                    hoursModal: 'inst226AHoursModal',
                    hoursId: '#inst-226-a-hours-id',
                    hoursInfo: '.inst-226-a-hours-info',
                    hoursBody: '#inst-226-a-hours-body',
                    hoursResult: '.result-inst-226-a-hours',
                    saveBtn: '#inst-226-a-save-hours-btn',
                    sendBtn: '#inst-226-a-send-btn',
                    tabButton: '#v-pills-student-226-cert-attendance-tab'
                },
                new: {
                    key: 'new',
                    section: 'new',
                    label: 'new student',
                    listUrl: '{{ route("institute-new-attendance-records") }}',
                    requestUrl: '{{ route("institute-new-attendance-record-request") }}',
                    subjectsUrl: '{{ url("institute/new-attendance-record/subjects") }}',
                    saveUrl: '{{ route("institute-new-attendance-record-hours") }}',
                    submitUrl: '{{ route("institute-new-attendance-record-submit") }}',
                    printUrl: '{{ url("institute/new-attendance-record/print") }}',
                    enrollmentInput: '#inst-new-a-enrollment',
                    modeRadio: 'mode-new-attendance-record-new',
                    requestBtn: '#inst-new-a-request-btn',
                    requestResult: '.result-inst-new-a-request',
                    modeNote: '#inst-new-a-mode-note',
                    hoursModal: 'instNewAHoursModal',
                    hoursId: '#inst-new-a-hours-id',
                    hoursInfo: '.inst-new-a-hours-info',
                    hoursBody: '#inst-new-a-hours-body',
                    hoursResult: '.result-inst-new-a-hours',
                    saveBtn: '#inst-new-a-save-hours-btn',
                    sendBtn: '#inst-new-a-send-btn',
                    tabButton: '#v-pills-new-cert-attendance-tab'
                }
            };

            function esc(v) {
                if (v === null || v === undefined) { return '-'; }
                return String(v);
            }

            function pct(v) {
                return (v === null || v === undefined) ? '-' : Number(v).toFixed(2) + '%';
            }

            function hours(v) {
                return (v === null || v === undefined || v === '') ? '-' : String(Number(v));
            }

            function statusBadge(status) {
                var map = {
                    request:   ['bg-warning text-dark', 'Awaiting Admin'],
                    pending:   ['bg-info', 'Enter Hours'],
                    submitted: ['bg-primary', 'With Admin'],
                    approved:  ['bg-success', 'Approved'],
                    rejected:  ['bg-danger', 'Rejected']
                };
                var m = map[status] || ['bg-secondary', status];
                return '<span class="badge ' + m[0] + ' fze">' + m[1] + '</span>';
            }

            function flash(sel, ok, msg) {
                $(sel).html('<div class="alert alert-' + (ok ? 'success' : 'danger') + ' fze py-2">' + msg + '</div>');
            }

            // ── Lists ────────────────────────────────────────────────
            function loadAttendanceList(section, tab) {
                var c = COHORTS[section];
                var k = c.key;
                var $body = $('#inst-' + k + '-a-' + tab + '-tbody');
                if (!$body.length) { return; }

                $.get(c.listUrl, { tab: tab, _t: Date.now() }, function (res) {
                    var rows = res.data || [];
                    $body.html('');
                    $('#inst-' + k + '-a-' + tab + '-empty').toggle(rows.length === 0);
                    if (!rows.length) { return; }

                    rows.forEach(function (r, i) {
                        var actions = '';
                        var pctCell = (r.total_percentage !== null && r.total_percentage !== undefined)
                            ? '<span class="badge bg-success fze">' + Number(r.total_percentage).toFixed(2) + '%</span>'
                            : '<span class="text-muted">-</span>';

                        if (tab === 'request') {
                            actions = r.status === 'rejected'
                                ? '<button class="btn btn-sm text-white fze inst-a-re-request" style="background-color:#7a0202;" data-id="' + r.id + '" data-enrollment="' + esc(r.enrollment_no) + '" data-mode="' + esc(r.mode || 'normal') + '" data-section="' + section + '" ' + (r.status === 'rejected' ? '' : 'disabled') + '>Re-request</button>'
                                : '<span class="text-muted fze">Awaiting admin approval</span>';
                            if (r.rejection_reason) {
                                actions += '<div class="fze text-danger mt-1" style="font-size:11px;">' + r.rejection_reason + '</div>';
                            }
                            var cols = '<td class="fze text-center">' + (i + 1) + '</td>' +
                                '<td class="fze">' + esc(r.enrollment_no) + '</td>' +
                                '<td class="fze">' + esc(r.student_name) + '</td>' +
                                '<td class="fze">' + esc(r.course) + '</td>' +
                                '<td class="fze text-center">' + esc(r.requested_at) + '</td>' +
                                '<td class="fze text-center">' + statusBadge(r.status) + '</td>' +
                                '<td class="fze text-center">' + actions + '</td>';
                            $body.append('<tr>' + cols + '</tr>');
                            return;
                        }

                        if (tab === 'pending') {
                            var canEnter = r.status === 'pending';
                            actions = canEnter
                                ? '<button class="btn btn-sm text-white fze inst-a-enter" style="background-color:#7a0202;" data-id="' + r.id + '" data-section="' + section + '"><i class="bi bi-pencil me-1"></i>Enter Hours</button>'
                                : '<span class="text-muted fze">Awaiting admin approval</span>';
                            var filled = r.subjects_count > 0 ? (r.subjects_count - r.hours_missing) + '/' + r.subjects_count : '0/0';
                            var cols2 = '<td class="fze text-center">' + (i + 1) + '</td>' +
                                '<td class="fze">' + esc(r.enrollment_no) + '</td>' +
                                '<td class="fze">' + esc(r.student_name) + '</td>' +
                                '<td class="fze">' + esc(r.course) + '</td>' +
                                '<td class="fze text-center">' + statusBadge(r.status) + '</td>' +
                                '<td class="fze text-center">' + (r.amount !== null ? Number(r.amount).toFixed(2) : '-') + '</td>' +
                                '<td class="fze text-center">' + filled + '</td>' +
                                '<td class="fze text-center">' + pctCell + '</td>' +
                                '<td class="fze text-center">' + actions + '</td>';
                            $body.append('<tr>' + cols2 + '</tr>');
                            return;
                        }

                        // approved
                        var cols3 = '<td class="fze text-center">' + (i + 1) + '</td>' +
                            '<td class="fze">' + esc(r.enrollment_no) + '</td>' +
                            '<td class="fze">' + esc(r.student_name) + '</td>' +
                            '<td class="fze">' + esc(r.course) + '</td>' +
                            '<td class="fze">' + esc(r.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + pctCell + '</td>' +
                            '<td class="fze text-center">' + esc(r.issue_date) + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td>';
                        $body.append('<tr>' + cols3 + '</tr>');
                    });
                }).fail(function () {
                    $body.html('<tr><td colspan="9" class="text-center text-danger fze">Failed to load attendance records.</td></tr>');
                });
            }

            // ── Request ───────────────────────────────────────────────
            function submitAttendanceRequest(section) {
                var c = COHORTS[section];
                var enrollment = $(c.enrollmentInput).val().trim();
                if (!enrollment) {
                    flash(c.requestResult, false, 'Please enter an enrollment number.');
                    return;
                }
                var btn = $(c.requestBtn).prop('disabled', true);
                // Normal / Express picker lives just after the enrollment input;
                // default to normal so the server always receives a valid mode.
                var mode = $('input[name="' + c.modeRadio + '"]:checked').val() || 'normal';
                $.post(c.requestUrl, { _token: CSRF, enrollment_no: enrollment, mode: mode }, function (res) {
                    flash(c.requestResult, true, res.message || 'Request sent.');
                    $(c.enrollmentInput).val('');
                    loadAttendanceList(section, 'request');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                    flash(c.requestResult, false, msg);
                }).always(function () { btn.prop('disabled', false); });
            }

            // ── Hours entry ──────────────────────────────────────────
            function loadAttendanceHours(section, id) {
                var c = COHORTS[section];
                $(c.hoursId).val(id);
                $(c.hoursResult).html('');
                $(c.hoursBody).html('<p class="text-center text-muted fze py-3"><i class="bi bi-hourglass-split me-2"></i>Loading subjects...</p>');
                $(c.saveBtn, c.sendBtn).prop('disabled', true);
                // Show this cohort's modal only (the instance is cached so repeated
                // clicks reuse it instead of stacking a second backdrop).
                var $m = $('#' + c.hoursModal);
                var inst = bootstrap.Modal.getInstance($m[0]) || new bootstrap.Modal($m[0]);
                inst.show();

                $.get(c.subjectsUrl + '/' + id, { _t: Date.now() }, function (res) {
                    var d = res.data;
                    $(c.hoursInfo).html('<strong>' + esc(d.student_name) + '</strong> — ' + esc(d.enrollment_no)
                        + ' &nbsp;|&nbsp; ' + esc(d.course)
                        + (d.rejection_reason ? ' &nbsp;<span class="text-danger">Note: ' + d.rejection_reason + '</span>' : ''));

                    var body = '';
                    (d.years || []).forEach(function (yr) {
                        body += '<h6 class="main-font fw-bold fze mt-3" style="background-color:#f9f0c9; padding:5px;">' + esc(yr.year) + '</h6>';
                        body += '<div class="table-responsive"><table class="table table-bordered table-sm mb-2">' +
                            '<thead><tr>' +
                            '<th class="fze">Subject Code</th>' +
                            '<th class="fze">Subject</th>' +
                            '<th class="fze text-center">Total Subject Hours (TH/PR)</th>' +
                            '<th class="fze text-center">Hours Conducted (TH/PR)</th>' +
                            '<th class="fze text-center">Percentage (TH/PR)</th>' +
                            '</tr></thead><tbody>';
                        yr.rows.forEach(function (r) {
                            var cth = r.course_theory_hours !== null && r.course_theory_hours !== undefined ? Number(r.course_theory_hours) : null;
                            var cph = r.course_practical_hours !== null && r.course_practical_hours !== undefined ? Number(r.course_practical_hours) : null;
                            // Only the exam parts the subject has are entered: the
                            // other side is disabled and shows "-".
                            var hasTh = r.has_theory !== false && r.has_theory !== 0;
                            var hasPr = r.has_practical !== false && r.has_practical !== 0;
                            var thAttrs = 'type="number" min="0" step="0.5" class="form-control form-control-sm fze text-center inst-a-th" data-sid="' + r.subject_id + '" data-max="' + (cth === null ? '' : cth) + '" value="' + (hasTh ? hours(r.theory_hours) : '') + '"';
                            var phAttrs = 'type="number" min="0" step="0.5" class="form-control form-control-sm fze text-center inst-a-ph" data-sid="' + r.subject_id + '" data-max="' + (cph === null ? '' : cph) + '" value="' + (hasPr ? hours(r.practical_hours) : '') + '"';
                            if (cth !== null) { thAttrs += ' max="' + cth + '"'; }
                            if (cph !== null) { phAttrs += ' max="' + cph + '"'; }
                            if (!hasTh) { thAttrs += ' disabled placeholder="-"'; }
                            if (!hasPr) { phAttrs += ' disabled placeholder="-"'; }
                            if (!d.editable) { thAttrs += ' disabled'; phAttrs += ' disabled'; }

                            body += '<tr>' +
                                '<td class="fze">' + esc(r.subject_code) + '</td>' +
                                '<td class="fze">' + esc(r.subject_name) + '</td>' +
                                '<td class="fze text-center fw-bold">' + (cth === null ? '-' : cth) + ' / ' + (cph === null ? '-' : cph) + '</td>' +
                                '<td class="text-center" style="white-space:nowrap;">' +
                                    '<input ' + thAttrs + ' style="width:80px;display:inline-block;"> / ' +
                                    '<input ' + phAttrs + ' style="width:80px;display:inline-block;">' +
                                '</td>' +
                                '<td class="fze text-center inst-a-pct" data-sid="' + r.subject_id + '">' +
                                    pct(r.theory_percentage) + ' / ' + pct(r.practical_percentage) +
                                '</td>' +
                                '</tr>';
                        });
                        body += '</tbody></table></div>';
                    });

                    if (!(d.years || []).length) {
                        body = '<p class="text-muted fze">No approved-year subjects found for this student.</p>';
                    }
                    $(c.hoursBody).html(body);

                    if (d.editable) {
                        $(c.hoursInfo).append(' <span class="badge bg-secondary fze">Total subject hours come from the syllabus — conducted hours cannot exceed them. Percentages update as you type.</span>');
                    } else {
                        $(c.hoursInfo).append(' <span class="badge bg-primary fze">Sent to admin — read only.</span>');
                    }
                    refreshAttendancePercentages();
                    refreshAttendanceHoursState();
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load subjects.';
                    $(c.hoursBody).html('<div class="alert alert-danger fze">' + msg + '</div>');
                });
            }

            // The attendance-hours modal that is currently open (per cohort).
            function openHoursModal(section) {
                return $('#' + COHORTS[section].hoursModal);
            }

            // Live per-subject percentages, using the same rule as the server.
            function refreshAttendancePercentages() {
                var $modal = $('.modal.show');
                $modal.find('.inst-a-pct').each(function () {
                    var $cell = $(this);
                    var sid = $cell.data('sid');
                    var $row = $cell.closest('tr');
                    var $th = $row.find('.inst-a-th[data-sid="' + sid + '"]');
                    var $ph = $row.find('.inst-a-ph[data-sid="' + sid + '"]');
                    var thMax = $th.data('max'), phMax = $ph.data('max');
                    var thVal = $th.val(), phVal = $ph.val();

                    var calc = function (val, max) {
                        if (val === '' || val === null || val === undefined) { return '-'; }
                        if (max === '' || max === null || max === undefined) { return '-'; }
                        var m = Number(max);
                        if (!(m > 0)) { return '-'; }
                        return (Number(val) / m * 100).toFixed(2) + '%';
                    };
                    $cell.text(calc(thVal, thMax) + ' / ' + calc(phVal, phMax));
                });
                refreshAttendanceHoursState();
            }

            // Frontend validation: first error message ('' when all filled & within course hours).
            // Mirrors the transcript flow so the institute never submits over-ceiling hours.
            function attendanceHoursError(section) {
                var $body = openHoursModal(section).find('.modal-body');
                var err = '';
                var hasEmpty = false;
                $body.find('.inst-a-th').each(function () {
                    var $th = $(this);
                    var sid = $th.data('sid');
                    var $row = $th.closest('tr');
                    var $ph = $row.find('.inst-a-ph[data-sid="' + sid + '"]');
                    var name = $row.find('td').eq(1).text().trim();
                    // A part the subject does not have is disabled — neither
                    // required nor validated.
                    [[$th, 'Theory'], [$ph, 'Practical']].forEach(function (pair) {
                        var $in = pair[0], label = pair[1];
                        if (!$in.length || $in.prop('disabled')) return;
                        var val = $in.val();
                        if (val === '') hasEmpty = true;
                        var max = parseFloat($in.data('max'));
                        if (!err && val !== '' && !isNaN(max) && parseFloat(val) > max) {
                            err = label + ' hours for ' + name + ' cannot exceed the total subject hours (' + max + ').';
                        }
                    });
                });
                if (!err && hasEmpty) err = 'Please fill the hours for every subject.';
                return err;
            }

            function refreshAttendanceHoursState() {
                // Scope to the currently-open attendance-hours modal so both cohorts
                // work without a global 'c' reference.
                var $modal = $('.modal.show').find('#inst226AHoursModal, #instNewAHoursModal');
                if (!$modal.length) return;
                var $body = $modal.find('.modal-body');
                var editable = $body.find('.inst-a-th, .inst-a-ph')
                    .filter(function () { return !$(this).prop('disabled'); }).length > 0;
                $body.find('.inst-a-th, .inst-a-ph').each(function () {
                    var $el = $(this);
                    var max = parseFloat($el.data('max'));
                    var over = !isNaN(max) && $el.val() !== '' && parseFloat($el.val()) > max;
                    $el.toggleClass('is-invalid', over);
                });
                if (editable) {
                    var section = $modal.attr('id') === 'inst226AHoursModal' ? '22_26' : 'new';
                    $modal.find('.modal-footer .btn:not(.btn-secondary)').prop('disabled', attendanceHoursError(section) !== '');
                }
            }

            $(document).on('input', '.inst-a-th, .inst-a-ph', function () {
                refreshAttendancePercentages();
                refreshAttendanceHoursState();
            });

            // (inst-a-enter is bound once with data-section after the wiring loop;
            // re-validation after the modal body renders happens in loadAttendanceHours.)

            // Collect entered hours for the save / save-and-send payload.
            function collectAttendancePayload(section) {
                var c = COHORTS[section];
                var subjects = [];
                $(c.hoursBody).find('.inst-a-th').each(function () {
                    var $th = $(this);
                    var sid = $th.data('sid');
                    var $ph = $(c.hoursBody).find('.inst-a-ph[data-sid="' + sid + '"]');
                    // A disabled side means the subject has no such paper: send
                    // null so the server keeps it NULL and the design prints "-".
                    var pick = function ($in) {
                        if (!$in.length || $in.prop('disabled')) return null;
                        return $in.val() === '' ? 0 : Number($in.val());
                    };
                    subjects.push({
                        subject_id: sid,
                        theory_hours: pick($th),
                        practical_hours: pick($ph)
                    });
                });
                return subjects;
            }

            function saveAttendanceHours(section, thenSend) {
                var c = COHORTS[section];
                var id = $(c.hoursId).val();
                var subjects = collectAttendancePayload(section);
                if (!subjects.length) {
                    flash(c.hoursResult, false, 'There are no subjects to save.');
                    return;
                }

                // Frontend validation (same as the transcript flow): block save /
                // send while any hour is empty or exceeds the subject's total
                // hours, and highlight the offending inputs.
                var overMsg = attendanceHoursError(section);
                if (overMsg) {
                    flash(c.hoursResult, false, overMsg);
                    refreshAttendanceHoursState();
                    return;
                }

                var payload = { _token: CSRF, record_id: id, subjects: subjects };
                if (thenSend) {
                    payload.send = 1;
                }

                $(c.saveBtn, c.sendBtn).prop('disabled', true);
                $.post(c.saveUrl, payload, function (res) {
                    if (!thenSend) {
                        flash(c.hoursResult, true, (res.message || 'Hours saved.')
                            + (res.total_percentage !== null && res.total_percentage !== undefined
                                ? ' Overall attendance: ' + Number(res.total_percentage).toFixed(2) + '%' : ''));
                        loadAttendanceList(section, 'pending');
                        $(c.saveBtn, c.sendBtn).prop('disabled', false);
                        return;
                    }
                    // Save then hand off to the submit endpoint.
                    $.post(c.submitUrl, { _token: CSRF, record_id: id }, function (sub) {
                        flash(c.hoursResult, true, sub.message || 'Sent for approval.');
                        bootstrap.Modal.getInstance(document.getElementById(c.hoursModal)).hide();
                        loadAttendanceList(section, 'pending');
                    }).fail(function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not send for approval.';
                        flash(c.hoursResult, false, msg);
                        $(c.saveBtn, c.sendBtn).prop('disabled', false);
                    });
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not save hours.';
                    flash(c.hoursResult, false, msg);
                    $(c.saveBtn, c.sendBtn).prop('disabled', false);
                });
            }

            // ── Wiring ────────────────────────────────────────────
            Object.keys(COHORTS).forEach(function (section) {
                var c = COHORTS[section];

                $(c.requestBtn).on('click', function () { submitAttendanceRequest(section); });
                $(c.enrollmentInput).on('keyup', function (e) { if (e.key === 'Enter') { submitAttendanceRequest(section); } });

                $(c.saveBtn).on('click', function () { saveAttendanceHours(section, false); });
                $(c.sendBtn).on('click', function () { saveAttendanceHours(section, true); });

                $(c.tabButton).on('shown.bs.tab', function () {
                    loadAttendanceList(section, 'request');
                    loadAttendanceList(section, 'pending');
                    loadAttendanceList(section, 'approved');
                });

                // Row actions are delegated so re-rendered rows keep working.
                // NOTE: inst-a-enter / inst-a-re-request carry data-section and are
                // bound ONCE after this loop — binding them inside the cohort loop
                // would fire the handler once per cohort (two modals / two posts).
            });

            // Row actions carry data-section and are bound ONCE (not per cohort),
            // so a single click opens exactly one modal / posts exactly once.
            $(document).on('click', '.inst-a-enter', function () {
                loadAttendanceHours($(this).data('section'), $(this).data('id'));
            });

            $(document).on('click', '.inst-a-re-request', function () {
                var $btn = $(this);
                var section = $btn.data('section');
                var c = COHORTS[section];
                $btn.prop('disabled', true);
                // Re-request always goes with the mode the original request was
                // made in (normal stays normal, express stays express).
                $.post(c.requestUrl, { _token: CSRF, enrollment_no: $btn.data('enrollment'), mode: $btn.data('mode') || 'normal' }, function (res) {
                    flash(c.requestResult, true, res.message || 'Re-sent for approval.');
                    loadAttendanceList(section, 'request');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not re-send.';
                    flash(c.requestResult, false, msg);
                }).always(function () { $btn.prop('disabled', false); });
            });

            // Live percentage recalculation while typing hours.
            $(document).on('input', '.inst-a-th, .inst-a-ph', refreshAttendancePercentages);

            // Load lists when their inner tab is opened, without refetching on
            // every switch if the tab was already populated.
            ['request', 'pending', 'approved'].forEach(function (tab) {
                $('#inst-226-a-' + tab + '-tab, #inst-new-a-' + tab + '-tab').on('shown.bs.tab', function () {
                    var id = this.id;
                    var section = id.indexOf('226') !== -1 ? '22_26' : 'new';
                    var which = id.indexOf('-request-') !== -1 ? 'request' : (id.indexOf('-pending-') !== -1 ? 'pending' : 'approved');
                    loadAttendanceList(section, which);
                });
            });
        })();

        // ─── Wallet JS ──────────────────────────────────────────
        (function() {
            function loadWalletData() {
                $('#wallet-loader').show();
                $('#wallet-content').hide();
                fetch("{{ route('institute-wallet-dashboard') }}")
                    .then(r => r.json())
                    .then(data => {
                        if (data.status === 200) {
                            let w = data.wallet;
                            $('#wallet-balance').text('\u20B9' + w.balance);
                            $('#wallet-credited').text('\u20B9' + w.total_credited);
                            $('#wallet-debited').text('\u20B9' + w.total_debited);

                            if (data.transactions.length > 0) {
                                // Paginate transactions (5 per page)
                                var txnPerPage = 5;
                                var txnPage = 1;
                                var txnTotal = data.transactions.length;
                                var txnTotalPages = Math.ceil(txnTotal / txnPerPage);

                                function renderTxnTable(page) {
                                    var start = (page - 1) * txnPerPage;
                                    var end = Math.min(start + txnPerPage, txnTotal);
                                    var slice = data.transactions.slice(start, end);

                                    let txnHtml = `<div class="table-responsive"><table class="table table-bordered table-striped table-hover">
                                        <thead><tr>
                                            <th class="fze main-font text-capitalize">date</th>
                                            <th class="fze main-font text-capitalize text-center">type</th>
                                            <th class="fze main-font text-capitalize text-center">amount</th>
                                            <th class="fze main-font text-capitalize text-center">purpose</th>
                                            <th class="fze main-font text-capitalize text-center">reference</th>
                                            <th class="fze main-font text-capitalize text-center">balance after</th>
                                        </tr></thead><tbody>`;
                                    // Purpose labels come resolved from the server so every
                                    // purpose reads correctly (e.g. "22-26 Student Transcript",
                                    // never "student 226 transcript").
                                    slice.forEach(function(txn) {
                                        var typeLabel = txn.type.charAt(0).toUpperCase() + txn.type.slice(1);
                                        var purposeLabel = txn.purpose_label || txn.purpose.replace(/_/g, ' ');
                                        // Normal / Express badge — only single-document debits have
                                        // a mode. Duplicate applications never get one.
                                        var modeBadge = '';
                                        if (txn.shows_mode_badge && txn.document_mode) {
                                            var isExpress = txn.document_mode === 'express';
                                            modeBadge = ' <span class="badge ' + (isExpress ? 'bg-warning text-dark' : 'bg-secondary') + ' fze">' + (isExpress ? 'Express' : 'Normal') + '</span>';
                                        }
                                        txnHtml += `<tr>
                                            <td class="fze main-font">${txn.created_at}</td>
                                            <td class="fze main-font text-center"><span class="badge ${txn.type === 'credit' ? 'bg-success' : 'bg-danger'}">${typeLabel}</span></td>
                                            <td class="fze main-font text-center fw-bold">${txn.amount}</td>
                                            <td class="fze main-font text-center text-capitalize">${purposeLabel}${modeBadge}</td>
                                            <td class="fze main-font text-center">${txn.reference_label || txn.reference_id || 'N/A'}</td>
                                            <td class="fze main-font text-center">${txn.balance_after}</td>
                                        </tr>`;
                                    });
                                    txnHtml += '</tbody></table></div>';

                                    // Pagination footer
                                    txnHtml += '<div class="d-flex justify-content-between align-items-center mt-2">';
                                    txnHtml += '<small class="fze main-font text-muted">Showing ' + (start + 1) + '-' + end + ' of ' + txnTotal + '</small>';
                                    txnHtml += '<div class="btn-group btn-group-sm">';
                                    txnHtml += '<button class="btn btn-outline-secondary fze' + (page === 1 ? ' disabled' : '') + '" onclick="walletTxnPrev()"><i class="bi bi-chevron-left"></i></button>';
                                    txnHtml += '<span class="btn btn-outline-secondary fze disabled">' + page + '/' + txnTotalPages + '</span>';
                                    txnHtml += '<button class="btn btn-outline-secondary fze' + (page === txnTotalPages ? ' disabled' : '') + '" onclick="walletTxnNext()"><i class="bi bi-chevron-right"></i></button>';
                                    txnHtml += '</div></div>';

                                    $('#wallet-transactions-table').html(txnHtml);
                                }

                                window.walletTxnPrev = function() { if (txnPage > 1) { txnPage--; renderTxnTable(txnPage); } };
                                window.walletTxnNext = function() { if (txnPage < txnTotalPages) { txnPage++; renderTxnTable(txnPage); } };

                                renderTxnTable(txnPage);
                            }

                            if (data.credit_requests.length > 0) {
                                var reqPerPage = 5;
                                var reqPage = 1;
                                var reqTotal = data.credit_requests.length;
                                var reqTotalPages = Math.ceil(reqTotal / reqPerPage);

                                function renderReqTable(page) {
                                    var start = (page - 1) * reqPerPage;
                                    var end = Math.min(start + reqPerPage, reqTotal);
                                    var slice = data.credit_requests.slice(start, end);

                                    let reqHtml = `<div class="table-responsive"><table class="table table-bordered table-striped table-hover">
                                        <thead><tr>
                                            <th class="fze main-font text-capitalize">date</th>
                                            <th class="fze main-font text-capitalize text-center">amount</th>
                                            <th class="fze main-font text-capitalize text-center">payment ref</th>
                                            <th class="fze main-font text-capitalize text-center">mode</th>
                                            <th class="fze main-font text-capitalize text-center">payment date</th>
                                            <th class="fze main-font text-capitalize text-center">status</th>
                                            <th class="fze main-font text-capitalize text-center">note / rejection reason</th>
                                        </tr></thead><tbody>`;
                                    slice.forEach(function(req) {
                                        let statusBadge = req.status === 'approved' ? 'bg-success' : (req.status === 'rejected' ? 'bg-danger' : 'bg-warning');
                                        let statusLabel = req.status.charAt(0).toUpperCase() + req.status.slice(1);
                                        // The admin writes a mandatory reason on every rejection and an
                                        // optional note on approval — show whichever came back.
                                        let noteText = req.admin_note || '-';
                                        let noteClass = req.admin_note
                                            ? (req.status === 'rejected' ? 'text-danger' : 'text-muted')
                                            : 'text-muted';
                                        reqHtml += `<tr>
                                            <td class="fze main-font">${req.requested_at}</td>
                                            <td class="fze main-font text-center fw-bold">${req.requested_amount}</td>
                                            <td class="fze main-font text-center">${req.payment_reference || 'N/A'}</td>
                                            <td class="fze main-font text-center">${req.payment_mode || 'N/A'}</td>
                                            <td class="fze main-font text-center">${req.payment_date || 'N/A'}</td>
                                            <td class="fze main-font text-center"><span class="badge ${statusBadge}">${statusLabel}</span></td>
                                            <td class="fze main-font text-center ${noteClass}">${noteText}</td>
                                        </tr>`;
                                    });
                                    reqHtml += '</tbody></table></div>';

                                    reqHtml += '<div class="d-flex justify-content-between align-items-center mt-2">';
                                    reqHtml += '<small class="fze main-font text-muted">Showing ' + (start + 1) + '-' + end + ' of ' + reqTotal + '</small>';
                                    reqHtml += '<div class="btn-group btn-group-sm">';
                                    reqHtml += '<button class="btn btn-outline-secondary fze' + (page === 1 ? ' disabled' : '') + '" onclick="walletReqPrev()"><i class="bi bi-chevron-left"></i></button>';
                                    reqHtml += '<span class="btn btn-outline-secondary fze disabled">' + page + '/' + reqTotalPages + '</span>';
                                    reqHtml += '<button class="btn btn-outline-secondary fze' + (page === reqTotalPages ? ' disabled' : '') + '" onclick="walletReqNext()"><i class="bi bi-chevron-right"></i></button>';
                                    reqHtml += '</div></div>';

                                    $('#wallet-requests-table').html(reqHtml);
                                }

                                window.walletReqPrev = function() { if (reqPage > 1) { reqPage--; renderReqTable(reqPage); } };
                                window.walletReqNext = function() { if (reqPage < reqTotalPages) { reqPage++; renderReqTable(reqPage); } };

                                renderReqTable(reqPage);
                            }
                        }
                        $('#wallet-loader').hide();
                        $('#wallet-content').show();
                    })
                    .catch(function() {
                        $('#wallet-loader').hide();
                        $('#wallet-content').show();
                    });
            }

            $('#v-pills-wallet-tab').on('shown.bs.tab', function() {
                loadWalletData();
            });

            $(document).on('submit', '#request-topup-form', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: "{{ route('institute-wallet-request') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status === 200) {
                            $('.request-topup-result').html(`<div class="alert alert-success fze">${response.message}</div>`);
                            loadWalletData();
                            loadDashboardWalletBalance();
                            setTimeout(function() { $('#requestTopupModal').modal('hide'); }, 2000);
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Something went wrong.';
                        try {
                            let r = JSON.parse(xhr.responseText);
                            msg = r.message || Object.values(r.errors || {}).flat().join('<br>') || msg;
                        } catch(e) {}
                        $('.request-topup-result').html(`<div class="alert alert-danger fze">${msg}</div>`);
                    }
                });
            });

        // ─── Header Dropdown JS ──────────────────────────────────
        $(document).on('click', '#header-profile-dropdown', function() {
            $('#v-pills-profile-tab').tab('show');
            setTimeout(function() {
                $('#profile-info-tab').tab('show');
            }, 100);
        });

        $(document).on('click', '#header-password-dropdown', function() {
            $('#v-pills-profile-tab').tab('show');
            setTimeout(function() {
                $('#profile-password-tab').tab('show');
            }, 100);
        });

        $(document).on('click', '#header-logo-dropdown', function() {
            $('#v-pills-profile-tab').tab('show');
            setTimeout(function() {
                $('#profile-logo-tab').tab('show');
            }, 100);
        });

        function previewLogo(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#logo-upload-preview').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // ─── Profile Form AJAX ─────────────────────────────────
        $(document).on('submit', '#institute-profile-form', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: "{{ route('institute-profile-update') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        $('.profile-form-result').html('<div class="alert alert-success fze">' + response.message + '</div>');
                        setTimeout(function() { $('.profile-form-result').html(''); }, 3000);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    try {
                        var r = JSON.parse(xhr.responseText);
                        msg = r.message || Object.values(r.errors || {}).flat().join('<br>') || msg;
                    } catch(e) {}
                    $('.profile-form-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

        // ─── Password Form AJAX ────────────────────────────────
        $(document).on('submit', '#institute-password-form', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('institute-password-change') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status === 200) {
                        $('.password-form-result').html('<div class="alert alert-success fze">' + response.message + '</div>');
                        $('#institute-password-form')[0].reset();
                        setTimeout(function() { $('.password-form-result').html(''); }, 3000);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    try {
                        var r = JSON.parse(xhr.responseText);
                        msg = r.message || Object.values(r.errors || {}).flat().join('<br>') || msg;
                    } catch(e) {}
                    $('.password-form-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

        // ─── Logo Form AJAX ────────────────────────────────────
        $(document).on('submit', '#institute-logo-form', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: "{{ route('institute-logo-update') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        $('.logo-form-result').html('<div class="alert alert-success fze">' + response.message + '</div>');
                        $('#profile-logo-preview').attr('src', response.logo_url);
                        $('#logo-upload-preview').attr('src', response.logo_url);
                        $('#institute-logo-form')[0].reset();
                        setTimeout(function() { $('.logo-form-result').html(''); }, 3000);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    try {
                        var r = JSON.parse(xhr.responseText);
                        msg = r.message || Object.values(r.errors || {}).flat().join('<br>') || msg;
                    } catch(e) {}
                    $('.logo-form-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

        })();

        // Tab/sub-tab handlers later in this file live outside $(document).ready,
        // so expose the loaders they call on window to avoid ReferenceErrors.
        window.loadInstituteStudentApplications = loadInstituteStudentApplications;
        window.loadInstituteOldStudentApplications = loadInstituteOldStudentApplications;
        window.loadDashboardWalletBalance = loadDashboardWalletBalance;

    });

    // ── Eligibility helpers ──────────────────────────────────────────
    var eligibilityLevels = @json(\App\Models\Eligibility::pluck('qualification_level', 'name'));

    function getInstQualificationLevel(value) {
        return eligibilityLevels[value] || 0;
    }

    function updateInstAcademicFields() {
        const lastQ   = $('#inst-last-qualification').val();
        const $tenth  = $('.class-tenthdetails-form');
        const $twelve = $('.class-twelvethdetails-form');
        const $diplo  = $('.professional-course-form');
        const $master = $('.master-course-form');
        $tenth.hide().find('input').prop('required', false);
        $twelve.hide().find('input').prop('required', false);
        $diplo.hide().find('input').prop('required', false);
        $master.hide().find('input').prop('required', false);
        const lvl = eligibilityLevels[lastQ] || 0;
        if (lvl >= 1) $tenth.show().find('input').prop('required', true);
        if (lvl === 2 || lvl === 3 || lvl === 5) $twelve.show().find('input').prop('required', true);
        // Level 3 → Diploma / Graduate, Level 4 → Diploma, Level 5 → Graduation + Master
        if (lvl === 5) {
            $('#inst-professional-heading').text('Graduation Details');
            $diplo.show().find('input').prop('required', true);
            $master.show().find('input').prop('required', true);
        } else if (lvl >= 3) {
            $('#inst-professional-heading').text(lvl === 3 ? 'Diploma / Graduate Details' : 'Diploma / Professional Details');
            $diplo.show().find('input').prop('required', true);
        }
    }

    function validateInstAcademicEligibility(lastQ, courseEligibility) {
        const err = $('#inst-academic-eligibility-error');
        if (!lastQ) { err.text('Please select your last qualification.').show(); return false; }
        if (!courseEligibility) { err.text('Please submit personal details first.').show(); return false; }
        if (getInstQualificationLevel(lastQ) < getInstQualificationLevel(courseEligibility)) {
            err.text('Your qualification does not meet the minimum eligibility for this course.').show();
            // Hide all academic fields when eligibility doesn't match
            $('.class-tenthdetails-form, .class-twelvethdetails-form, .professional-course-form, .master-course-form').hide().find('input').prop('required', false);
            return false;
        }
        err.hide();
        return true;
    }

    // ── Edit version: update fields based on last qualification ────────
    function updateInstEditAcademicFields() {
        const lastQ   = $('#inst-edit-last-qualification').val();
        const $tenth  = $('.edit-class-tenthdetails-form');
        const $twelve = $('.edit-class-twelvethdetails-form');
        const $diplo  = $('.edit-professional-course-form');
        const $master = $('.edit-master-course-form');
        // Document file inputs are excluded from `required` — when editing, a
        // student already has docs on file, so re-uploading should be optional.
        $tenth.hide().find('input:not([type="file"])').prop('required', false);
        $twelve.hide().find('input:not([type="file"])').prop('required', false);
        $diplo.hide().find('input:not([type="file"])').prop('required', false);
        $master.hide().find('input:not([type="file"])').prop('required', false);
        const lvl = eligibilityLevels[lastQ] || 0;
        if (lvl >= 1) $tenth.show().find('input:not([type="file"])').prop('required', true);
        if (lvl === 2 || lvl === 3 || lvl === 5) $twelve.show().find('input:not([type="file"])').prop('required', true);
        // Level 3 → Diploma / Graduate, Level 4 → Diploma, Level 5 → Graduation + Master
        if (lvl === 5) {
            $('#inst-edit-professional-heading').text('Graduation Details');
            $diplo.show().find('input:not([type="file"])').prop('required', true);
            $master.show().find('input:not([type="file"])').prop('required', true);
        } else if (lvl >= 3) {
            $('#inst-edit-professional-heading').text(lvl === 3 ? 'Diploma / Graduate Details' : 'Diploma / Professional Details');
            $diplo.show().find('input:not([type="file"])').prop('required', true);
        }
    }

    // ── Edit version: validate academic eligibility ────────────────────
    function validateInstEditAcademicEligibility(lastQ, courseEligibility) {
        const err = $('#inst-edit-academic-eligibility-error');
        if (!lastQ) { err.text('Please select your last qualification.').show(); return false; }
        if (!courseEligibility) { err.text('Please select a course first.').show(); return false; }
        if (getInstQualificationLevel(lastQ) < getInstQualificationLevel(courseEligibility)) {
            err.text('Your qualification does not meet the minimum eligibility for this course.').show();
            // Hide all academic fields when eligibility doesn't match
            $('.edit-class-tenthdetails-form, .edit-class-twelvethdetails-form, .edit-professional-course-form, .edit-master-course-form').hide().find('input').prop('required', false);
            return false;
        }
        err.hide();
        return true;
    }

    // ── Edit last qualification change handler ─────────────────────────
    $(document).on('change', '#inst-edit-last-qualification', function() {
        updateInstEditAcademicFields();
        var knownElig = $('#inst-edit-course-eligibility').val();
        var chosenQual = $(this).val();
        // The message and the refusal go together (see the save handler): only a
        // qualification we actually know can be compared with the course
        // requirement. An unknown qualification shows nothing rather than a
        // message for a save that is allowed to go through.
        if (knownElig && chosenQual) {
            validateInstEditAcademicEligibility(chosenQual, knownElig);
        } else {
            $('#inst-edit-academic-eligibility-error').hide();
        }
    });

    // ── Edit course change: update eligibility ─────────────────────────
    // Loads the minimum qualification the course demands and re-checks the
    // student's qualification against it. Also used when the modal opens, so a
    // save that never touches the course is checked the same way.
    function fetchInstEditCourseEligibility(course) {
        $('#inst-edit-course-eligibility').val('');
        if (!course) return;
        $.ajax({
            url: '/academics/course-details',
            type: 'GET',
            data: { course: course },
            success: function(res) {
                if (res.success) {
                    var elig = res.course.eligibility || '';
                    var knownQual = $('#inst-edit-last-qualification').val();
                    $('#inst-edit-course-eligibility').val(elig);
                    // The message and the refusal go together (see the save
                    // handler): only a course that demands a minimum qualification
                    // AND a qualification we actually know can be reported. An
                    // unknown qualification is not a mismatch — clearing the
                    // message keeps the modal from complaining about a save that
                    // is allowed to go through.
                    if (elig && knownQual) {
                        validateInstEditAcademicEligibility(knownQual, elig);
                    } else {
                        $('#inst-edit-academic-eligibility-error').hide();
                    }
                }
            }
        });
    }

    $(document).on('change', '#inst-edit-course', function() {
        fetchInstEditCourseEligibility($(this).val());
    });

    // ═══════════════════════════════════════════════════════════════
    // FEE PREVIEW — fires when course OR session changes in admission form
    // Uses server-side date comparison (immune to client clock spoofing)
    // ═══════════════════════════════════════════════════════════════
    function fetchFeePreview() {
        const course  = $('#applicant-course').val();
        const session = $('#applicant-session').val();
        const duration = $('#applicant-course-duration').val() || '';
        if (!course || !session) {
            $('#inst-fee-preview').hide();
            return;
        }
        $.get("{{ route('institute-resolve-fee') }}", { course: course, session: session, duration: duration }, function (res) {
            if (res.status === 200) {
                const amount = '₹' + parseFloat(res.fee).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                const alertClass = res.is_current_session ? 'alert-success' : 'alert-warning';
                $('#inst-fee-preview-amount').text(amount);
                $('#inst-fee-preview-label').text('— ' + res.fee_label);
                $('#inst-fee-preview-alert').removeClass('alert-success alert-warning alert-info').addClass(alertClass);
                $('#inst-fee-preview').show();
            }
        }).fail(function () {
            $('#inst-fee-preview').hide();
        });
    }

    $(document).on('change', '#applicant-session', function () {
                var sessionVal = $(this).val();
                if (sessionVal) {
                    var parts = sessionVal.split('-');
                    if (parts.length === 2 && parts[0] && parts[1]) {
                        // Expand abbreviated years: "2024-25" → "2024", "2025"
                        var year1 = instExpandSessionYear(parts[0], parts[0]);
                        var year2 = instExpandSessionYear(parts[1], year1);
                        var opts = '<option value="">Choose Year</option>';
                        opts += '<option value="' + year1 + '">' + year1 + '</option>';
                        opts += '<option value="' + year2 + '">' + year2 + '</option>';
                        $('#applicant-year').html(opts);
                    }
                } else {
                    $('#applicant-year').html('<option value="">Choose Year</option>');
                }
        fetchFeePreview();
    });
    // Re-trigger when course changes (session may already be selected)
    $(document).on('change', '#applicant-course', function () {
        const session = $('#applicant-session').val();
        if (session) fetchFeePreview();
    });

    // ═══════════════════════════════════════════════════════════════
    // SYLLABUS TAB — load syllabus data with filters
    // ═══════════════════════════════════════════════════════════════

    function loadInstituteSyllabus() {
        var dept = $('#inst-syllabus-department').val();
        var course = $('#inst-syllabus-course').val();

        if (!dept) {
            $('#inst-syllabus-tbody').html('<tr><td colspan="5" class="text-center fze text-muted py-4"><i class="bi bi-inbox me-2"></i>Select a department to view syllabus</td></tr>');
            $('#inst-syllabus-pdf-actions').hide();
            return;
        }

        $.ajax({
            url: "{{ route('institute-syllabus') }}",
            method: 'GET',
            data: {
                department: dept,
                course: course || ''
            },
            success: function(r) {
                if (r.status == 200) {
                    var html = '';
                    $.each(r.data, function(i, s) {
                        var pdfUrl = "{{ route('institute-subject-syllabus-pdf', '__ID__') }}".replace('__ID__', s.id);
                        html += '<tr>' +
                            '<th scope="row" class="fze text-center" style="color:#7a0202;">' + (i + 1) + '</th>' +'<td class="fze text-capitalize fw-medium">' + s.subject_name + '</td>' +
'<td class="fze text-center">' + (s.subject_code || '—') + '</td>' +
'<td class="fze text-capitalize">' + (s.course || '—') + '</td>' +
                            '<td class="fze text-center"><button class="btn btn-outline-danger shadow-none border-0 fze py-0 px-1 inst-subject-pdf-btn" data-pdf="' + pdfUrl + '" title="Download PDF for ' + s.subject_name + '"><i class="bi bi-file-earmark-pdf fs-6"></i></button></td>' +
                            '</tr>';
                    });
                    $('#inst-syllabus-tbody').html(html);
                    if (course) {
                        $('#inst-syllabus-pdf-actions').show();
                    } else {
                        $('#inst-syllabus-pdf-actions').hide();
                    }
                    $('.inst-syllabus-result').html('<div class="alert alert-info fze main-font py-2 mb-3 text-capitalize"><i class="bi bi-info-circle me-2"></i>Showing syllabus for <strong>' + dept + '</strong>' + (course ? ' — <strong>' + course + '</strong>' : ' — <strong>All Courses</strong>') + ' <small class="text-muted">(' + r.data.length + ' subjects)</small></div>');
                } else {
                    $('#inst-syllabus-tbody').html('<tr><td colspan="5" class="text-center fze text-warning py-4"><i class="bi bi-info-circle me-2"></i>' + r.message + '</td></tr>');
                    $('#inst-syllabus-pdf-actions').hide();
                }
            },
            error: function() {
                $('#inst-syllabus-tbody').html('<tr><td colspan="5" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load syllabus.</td></tr>');
                $('#inst-syllabus-pdf-actions').hide();
            }
        });
    }

    $(document).on('change', '#inst-syllabus-department', function() {
        var dept = $(this).val();
        if (dept) {
            $.ajax({
                url: "{{ route('institute-datesheet-courses') }}",
                method: 'GET',
                data: { department: dept },
                success: function(response) {
                    if (response.status == 200 && response.course && response.course.length > 0) {
                        var $courseSel = $('#inst-syllabus-course');
                        $courseSel.empty().html('<option value="">All Courses</option>');
                        $.each(response.course, function(idx, val) {
                            $courseSel.append('<option value="' + val.academic_course_name + '" class="text-capitalize">' + val.academic_course_name + '</option>');
                        });
                    } else {
                        $('#inst-syllabus-course').html('<option value="">No Courses Found</option>');
                    }
                    loadInstituteSyllabus();
                },
                error: function() {
                    $('#inst-syllabus-course').html('<option value="">Error loading courses</option>');
                    loadInstituteSyllabus();
                }
            });
        } else {
            $('#inst-syllabus-course').html('<option value="">Select Department First</option>');
            loadInstituteSyllabus();
        }
    });

    $(document).on('change', '#inst-syllabus-course', function() {
        loadInstituteSyllabus();
    });

    // Re-run the syllabus query when the tab is opened, so newly published
    // syllabi appear without a page reload. No polling.
    document.getElementById('v-pills-institute-syllabus-tab').addEventListener('shown.bs.tab', function () {
        if (typeof loadInstituteSyllabus === 'function' && $('#inst-syllabus-department').val()) {
            loadInstituteSyllabus();
        }
    });

        // ─── Syllabus PDF download with loading spinner ──────────────────
        $(document).on('click', '#inst-download-syllabus-pdf', function() {
            var btn = $(this);
            var dept = $('#inst-syllabus-department').val();
            var course = $('#inst-syllabus-course').val();
            if (!dept) { return; }
            var origHtml = btn.html();
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Generating...');
            var params = $.param({ department: dept, course: course });
            fetch('{{ route('institute-syllabus-pdf') }}?' + params)
                .then(function(res) {
                    if (!res.ok) throw new Error('Server error');
                    return res.blob();
                })
                .then(function(blob) {
                    var url = URL.createObjectURL(blob);
                    var win = window.open(url, '_blank');
                    setTimeout(function() { URL.revokeObjectURL(url); }, 5000);
                    if (!win || win.closed) {
                        alert('Popup blocked! Please allow popups for this site.');
                    }
                    btn.prop('disabled', false).html(origHtml);
                })
                .catch(function() {
                    alert('Failed to generate PDF.');
                    btn.prop('disabled', false).html(origHtml);
                });
        });

        // Individual subject PDF download — fetch blob first, then open new tab
        $(document).on('click', '.inst-subject-pdf-btn', function() {
            var btn = $(this);
            var pdfUrl = btn.data('pdf');
            var origHtml = btn.html();
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

            fetch(pdfUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(response) {
                if (!response.ok) throw new Error('Failed to generate PDF');
                return response.blob();
            })
            .then(function(blob) {
                var blobUrl = URL.createObjectURL(blob);
                window.open(blobUrl, '_blank');
                setTimeout(function() { URL.revokeObjectURL(blobUrl); }, 10000);
                btn.prop('disabled', false).html(origHtml);
            })
            .catch(function(err) {
                alert('Error: ' + err.message);
                btn.prop('disabled', false).html(origHtml);
            });
        });



        // ─── Cascading Batch filter for approved / rejected tables ──────
        // Sort month names in calendar order (January → December), not alphabetical.
        function calendarMonthSort(months) {
            var order = { 'January':1,'February':2,'March':3,'April':4,'May':5,'June':6,'July':7,'August':8,'September':9,'October':10,'November':11,'December':12,
                          'Jan':1,'Feb':2,'Mar':3,'Apr':4,'Jun':6,'Jul':7,'Aug':8,'Sep':9,'Oct':10,'Nov':11,'Dec':12 };
            return months.sort(function(a, b) {
                return (order[a] || 99) - (order[b] || 99);
            });
        }

    // ═══════════════════════════════════════════════════════════════
    // CENTER FEE TAB — load tier badge + table on tab show
    // ═══════════════════════════════════════════════════════════════
    document.getElementById('v-pills-center-fee-tab').addEventListener('shown.bs.tab', function () {
        // Each student-type section has its own department filter — re-run the
        // fee fetch for any that already have a department selected.
        ['new', 'old', 's226'].forEach(function (type) {
            if ($('#inst-cf-dept-' + type).val()) loadInstCfFees(type);
        });
    });

    // ═══════════════════════════════════════════════════════════════
    // DATESHEET TAB — load datesheet data with filters
    // ═══════════════════════════════════════════════════════════════

    function populateInstDsCourse() {
        var dept = $('#inst-ds-department').val();
        if (dept) {
            $.ajax({
                url: "{{ route('institute-datesheet-courses') }}",
                method: 'GET',
                data: { department: dept },
                success: function(response) {
                    var $sel = $('#inst-ds-course');
                    if (response.status == 200 && response.course && response.course.length > 0) {
                        $sel.empty().html('<option value="">All Courses</option>');
                        $.each(response.course, function(idx, val) {
                            $sel.append('<option value="' + val.academic_course_name + '">' + val.academic_course_name + '</option>');
                        });
                    } else {
                        $sel.html('<option value="">No Courses Found</option>');
                    }
                    loadInstituteDatesheet();
                },
                error: function() {
                    $('#inst-ds-course').html('<option value="">Error loading courses</option>');
                    loadInstituteDatesheet();
                }
            });
        } else {
            $('#inst-ds-course').html('<option value="">Select Department First</option>');
            loadInstituteDatesheet();
        }
    }

    function populateInstDsFilters() {
        var dept = $('#inst-ds-department').val();
        var course = $('#inst-ds-course').val();

        // Populate session
        $.get("{{ route('institute-datesheet-filters') }}", { field: 'session', department: dept, course: course }, function(res) {
            var $sel = $('#inst-ds-session');
            $sel.empty().html('<option value="">All Sessions</option>');
            if (res.status == 200 && res.data) {
                $.each(res.data, function(idx, val) {
                    $sel.append('<option value="' + val + '">' + val + '</option>');
                });
            }
        });

        // Populate batch
        $.get("{{ route('institute-datesheet-filters') }}", { field: 'batch', department: dept, course: course }, function(res) {
            var $sel = $('#inst-ds-batch');
            $sel.empty().html('<option value="">All Batches</option>');
            if (res.status == 200 && res.data) {
                $.each(res.data, function(idx, val) {
                    $sel.append('<option value="' + val + '">' + val + '</option>');
                });
            }
        });

        // Populate year/sem
        $.get("{{ route('institute-datesheet-filters') }}", { field: 'year_sem', department: dept, course: course }, function(res) {
            var $sel = $('#inst-ds-year-sem');
            $sel.empty().html('<option value="">All</option>');
            if (res.status == 200 && res.options) {
                $.each(res.options, function(idx, opt) {
                    $sel.append('<option value="' + opt.label + '" data-year="' + (opt.year || '') + '" data-semester="' + (opt.semester || '') + '">' + opt.label + '</option>');
                });
            }
        });
    }        function dsFmtTime(t) {
            if (!t) return '—';
            // Strip any existing AM/PM first
            t = t.replace(/[APap][Mm]/g, '').trim();
            var parts = t.split(':').map(Number);
            var h = parts[0], m = parts[1] || 0;
            if (isNaN(h)) return '—';
            var ampm = h >= 12 ? 'PM' : 'AM';
            return (h % 12 || 12) + ':' + String(m).padStart(2, '0') + ' ' + ampm;
        }

        function dsFmtDate(d) {
            if (!d) return '—';
            var p = d.substring(0, 10).split('-');
            if (p.length < 3) return d;
            var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            var m = parseInt(p[1], 10) - 1;
            return parseInt(p[2], 10) + ' ' + (months[m] || p[1]) + ' ' + p[0];
        }
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        function loadInstituteDatesheet() {
        var dept = $('#inst-ds-department').val();
        var course = $('#inst-ds-course').val();
        var session = $('#inst-ds-session').val();
        var batch = $('#inst-ds-batch').val();
        var yrSem = $('#inst-ds-year-sem').val();
        var year = $('#inst-ds-year-sem').find(':selected').data('year') || '';
        var semester = $('#inst-ds-year-sem').find(':selected').data('semester') || '';

        if (!dept) {
            $('#inst-ds-tbody').html('<tr><td colspan="11" class="text-center fze text-muted py-4"><i class="bi bi-inbox me-2"></i>Select a department to view datesheet</td></tr>');
            return;
        }

        if (!course) {
            $('#inst-ds-tbody').html('<tr><td colspan="11" class="text-center fze text-muted py-4"><i class="bi bi-inbox me-2"></i>Select a course to view datesheet</td></tr>');
            return;
        }

        $.ajax({
            url: "{{ route('institute-datesheet') }}",
            method: 'GET',
            data: {
                department: dept,
                course: course || '',
                session: session || '',
                batch: batch || '',
                year: year,
                semester: semester
            },
            success: function(r) {
                if (r.status == 200 && r.data && r.data.length) {
                    // Group by course — same as admin panel view
                    var groups = {};
                    $.each(r.data, function(i, d) {
                        var key = d.course || 'Unknown';
                        if (!groups[key]) groups[key] = { dept: d.department || dept, course: d.course, session: d.session, batch: d.batch, exam_held: d.exam_held, year: d.year, semester: d.semester, items: [] };
                        groups[key].items.push(d);
                    });
                    var html = '';
                    var globalIndex = 0;
                    $.each(groups, function(courseName, g) {
                        globalIndex++;
                        var yearSem = (g.year ? g.year : '') + (g.semester ? ' - Sem ' + g.semester : '');
                        var subjectCount = g.items.length;
                        // Calculate exam date range
                        var dates = [];
                        $.each(g.items, function(idx, item) { if (item.exam_date) dates.push(item.exam_date); });
                        dates.sort();
                        var dateRange = dates.length > 0 ? dsFmtDate(dates[0]) + (dates.length > 1 ? ' — ' + dsFmtDate(dates[dates.length-1]) : '') : '—';
                        var downloadBtn = '<button class="btn btn-sm shadow-none fze me-1 inst-ds-download-btn" style="background-color:#F59B29;color:white;" title="Download Datesheet PDF" data-department="' + escapeHtml(g.dept) + '" data-course="' + escapeHtml(g.course || '') + '" data-session="' + escapeHtml(g.session || '') + '" data-batch="' + escapeHtml(g.batch || '') + '" data-year="' + (g.year || '') + '" data-semester="' + (g.semester || '') + '" data-exam-held="' + escapeHtml(g.exam_held || '') + '"><i class="bi bi-download"></i></button>';
                        // Flat row per course — matching admin panel columns
                        html += '<tr>' +
                            '<td class="fze main-font text-center fw-bold" style="color:#7a0202;">' + globalIndex + '</td>' +
                            '<td class="fze main-font">' + escapeHtml(g.dept) + '</td>' +
                            '<td class="fze main-font">' + escapeHtml(courseName) + '</td>' +
                            '<td class="fze main-font text-center">' + (yearSem || '—') + '</td>' +
                            '<td class="fze main-font text-center">' + escapeHtml(g.session) + '</td>' +
                            '<td class="fze main-font text-center">' + escapeHtml(g.batch || '—') + '</td>' +
                            '<td class="fze main-font text-center">' + escapeHtml(g.exam_held || '—') + '</td>' +
                            '<td class="fze main-font text-center fw-bold">' + subjectCount + ' subjects</td>' +
                            '<td class="fze main-font text-center" colspan="2">' + dateRange + '</td>' +
                            '<td class="text-center" style="white-space:nowrap;">' + downloadBtn + '</td>' +
                            '</tr>';
                    });
                    $('#inst-ds-tbody').html(html);

                    var msg = '<i class="bi bi-info-circle me-2"></i>Showing datesheet for <strong>' + dept + '</strong>';
                    if (course) msg += ' — <strong>' + course + '</strong>';
                    if (session) msg += ' — Session: <strong>' + session + '</strong>';
                    msg += ' <small class="text-muted">(' + r.data.length + ' subjects in ' + Object.keys(groups).length + ' courses)</small>';
                    $('.inst-datesheet-result').html('<div class="alert alert-info fze main-font py-2 mb-3">' + msg + '</div>');
                } else {
                    var msg = (r && r.message) ? r.message : 'No datesheet data found.';
                    $('#inst-ds-tbody').html('<tr><td colspan="11" class="text-center fze text-warning py-4"><i class="bi bi-info-circle me-2"></i>' + msg + '</td></tr>');
                }
            },
            error: function() {
                $('#inst-ds-tbody').html('<tr><td colspan="11" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load datesheet.</td></tr>');
            }
        });
    }

    $(document).on('change', '#inst-ds-department', function() {
        populateInstDsCourse();
        populateInstDsFilters();
    });

    // Re-run the datesheet query when the tab is opened, so newly published
    // datesheets appear without a page reload. No polling.
    document.getElementById('v-pills-institute-datesheet-tab').addEventListener('shown.bs.tab', function () {
        if (typeof loadInstituteDatesheet === 'function' && $('#inst-ds-department').val()) {
            loadInstituteDatesheet();
        }
    });

    $(document).on('change', '#inst-ds-course', function() {
        populateInstDsFilters();
        loadInstituteDatesheet();
    });

    $(document).on('change', '#inst-ds-session, #inst-ds-batch, #inst-ds-year-sem', function() {
        loadInstituteDatesheet();
    });

    function instCfMoney(v) {
        return (v !== null && v !== undefined && !isNaN(parseFloat(v)))
            ? '₹' + parseFloat(v).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
            : '<span class="text-muted small">N/A</span>';
    }

    // Center fee client-side pagination state (15 rows per page).
    var instCfData = { 'new': [], 'old': [], 's226': [] };
    var instCfPage = { 'new': 1, 'old': 1, 's226': 1 };
    var INST_CF_PAGE_SIZE = 15;

    function instCfRowHtml(f, useSessionCols) {
        var duration = f.duration ? f.duration : '-';
        if (useSessionCols) {
            return '<tr>'
                + '<td class="fze main-font text-capitalize align-middle">' + f.course + '</td>'
                + '<td class="fze main-font text-center align-middle">' + duration + '</td>'
                + '<td class="fze main-font text-center align-middle fw-bold" style="color:#7a0202;">' + instCfMoney(f.current_fee) + '</td>'
                + '<td class="fze main-font text-center align-middle">' + instCfMoney(f.old_fee) + '</td>'
                + '</tr>';
        }
        return '<tr>'
            + '<td class="fze main-font text-capitalize align-middle">' + f.course + '</td>'
            + '<td class="fze main-font text-center align-middle">' + duration + '</td>'
            + '<td class="fze main-font text-center align-middle fw-bold" style="color:#7a0202;">' + instCfMoney(f.fee) + '</td>'
            + '</tr>';
    }

    // Search term for one student-type fee table (filters course + duration).
    function instCfSearchTerm(type) {
        return ($('#inst-cf-search-' + type).val() || '').trim().toLowerCase();
    }

    // Rows after applying the search box filter (empty term → all rows).
    function instCfFilteredRows(type) {
        var term = instCfSearchTerm(type);
        var rows = instCfData[type] || [];
        if (!term) return rows;
        return rows.filter(function (f) {
            return ((f.course || '') + '').toLowerCase().indexOf(term) !== -1
                || ((f.duration || '') + '').toLowerCase().indexOf(term) !== -1;
        });
    }

    // Render the current page of one student-type fee table (15 rows/page).
    function renderInstCfPage(type) {
        var useSessionCols = type !== 'old';
        var colspan = useSessionCols ? 4 : 3;
        var $tbody = $('#inst-cf-' + type + '-tbody');
        var rows = instCfFilteredRows(type);
        if (!rows.length) {
            var term = instCfSearchTerm(type);
            var emptyMsg = (instCfData[type] || []).length
                ? 'No courses match your search.'
                : 'No fee records found for this student type.';
            $tbody.html('<tr><td colspan="' + colspan + '" class="text-center fze text-muted py-3">' + emptyMsg + '</td></tr>');
            $('#inst-cf-' + type + '-pagination').empty();
            return;
        }
        var totalPages = Math.max(1, Math.ceil(rows.length / INST_CF_PAGE_SIZE));
        if (instCfPage[type] > totalPages) instCfPage[type] = totalPages;
        if (instCfPage[type] < 1) instCfPage[type] = 1;
        var start = (instCfPage[type] - 1) * INST_CF_PAGE_SIZE;
        var html = '';
        rows.slice(start, start + INST_CF_PAGE_SIZE).forEach(function (f) {
            html += instCfRowHtml(f, useSessionCols);
        });
        $tbody.html(html);
        renderInstCfPagination(type, totalPages);
    }

    // Build the pagination nav for one student-type fee table.
    function renderInstCfPagination(type, totalPages) {
        var $nav = $('#inst-cf-' + type + '-pagination');
        if (totalPages <= 1) { $nav.empty(); return; }
        var current = instCfPage[type];
        var html = '<nav><ul class="pagination pagination-sm justify-content-center mb-0">';
        html += '<li class="page-item' + (current <= 1 ? ' disabled' : '') + '">'
            + '<a class="page-link fze inst-cf-page-link" href="javascript:void(0)" data-type="' + type + '" data-page="' + (current - 1) + '">&laquo; Prev</a></li>';
        var maxVisible = 7;
        var startP = Math.max(1, current - Math.floor(maxVisible / 2));
        var endP = Math.min(totalPages, startP + maxVisible - 1);
        if (endP - startP < maxVisible - 1) startP = Math.max(1, endP - maxVisible + 1);
        if (startP > 1) {
            html += '<li class="page-item"><a class="page-link fze inst-cf-page-link" href="javascript:void(0)" data-type="' + type + '" data-page="1">1</a></li>';
            if (startP > 2) html += '<li class="page-item disabled"><span class="page-link fze">...</span></li>';
        }
        for (var p = startP; p <= endP; p++) {
            html += '<li class="page-item' + (p === current ? ' active' : '') + '">'
                + '<a class="page-link fze inst-cf-page-link" href="javascript:void(0)" data-type="' + type + '" data-page="' + p + '">' + p + '</a></li>';
        }
        if (endP < totalPages) {
            if (endP < totalPages - 1) html += '<li class="page-item disabled"><span class="page-link fze">...</span></li>';
            html += '<li class="page-item"><a class="page-link fze inst-cf-page-link" href="javascript:void(0)" data-type="' + type + '" data-page="' + totalPages + '">' + totalPages + '</a></li>';
        }
        html += '<li class="page-item' + (current >= totalPages ? ' disabled' : '') + '">'
            + '<a class="page-link fze inst-cf-page-link" href="javascript:void(0)" data-type="' + type + '" data-page="' + (current + 1) + '">Next &raquo;</a></li>';
        html += '</ul></nav>';
        $nav.html(html);
    }

    // Page-link click handler (delegated — table rows re-render on each page).
    $(document).on('click', '.inst-cf-page-link', function (e) {
        e.preventDefault();
        var type = $(this).data('type');
        var page = parseInt($(this).data('page'), 10);
        if (!type || isNaN(page)) return;
        var totalPages = Math.max(1, Math.ceil(instCfFilteredRows(type).length / INST_CF_PAGE_SIZE));
        if (page < 1 || page > totalPages) return;
        instCfPage[type] = page;
        renderInstCfPage(type);
    });

    // Load fees for one student-type section using its own department filter.
    function loadInstCfFees(type) {
        var $dept = $('#inst-cf-dept-' + type);
        var $tbody = $('#inst-cf-' + type + '-tbody');
        var useSessionCols = type !== 'old';
        var dept = $dept.val();
        if (!dept) {
            $tbody.html('<tr><td colspan="' + (useSessionCols ? 4 : 3) + '" class="text-center fze text-muted py-3">Select a department to view fees</td></tr>');
            $('#inst-cf-' + type + '-pagination').empty();
            return;
        }
        $.get("{{ route('institute-center-fees-fetch') }}", { department: dept }, function (res) {
            instCfData[type] = (res && res.data) ? (res.data[type] || []) : [];
            instCfPage[type] = 1; // reset to page 1 on a fresh department load
            renderInstCfPage(type);
        }).fail(function () {
            $tbody.html('<tr><td colspan="' + (useSessionCols ? 4 : 3) + '" class="text-center fze text-danger py-3">Failed to load fees.</td></tr>');
            $('#inst-cf-' + type + '-pagination').empty();
        });
    }

    $('#inst-cf-dept-new').on('change', function () { loadInstCfFees('new'); });
    $('#inst-cf-dept-old').on('change', function () { loadInstCfFees('old'); });
    $('#inst-cf-dept-s226').on('change', function () { loadInstCfFees('s226'); });

    // Search box filters client-side (course / duration) and resets pagination.
    $('#inst-cf-search-new, #inst-cf-search-old, #inst-cf-search-s226').on('input', function () {
        var type = this.id.replace('inst-cf-search-', '');
        if (!instCfData[type] || !instCfData[type].length) return; // no department loaded yet
        instCfPage[type] = 1;
        renderInstCfPage(type);
    });

    // ========== ADMIT CARD TAB ==========
    document.getElementById('v-pills-admit-card-tab').addEventListener('shown.bs.tab', function () {
        // Fresh fetch on every tab open: if the user already picked filters, reload
        // the admit-card list; otherwise show the filter prompt.
        if (typeof loadInstAdmitCards === 'function') {
            loadInstAdmitCards();
        } else {
            $('#inst-admit-card-tbody').html('<tr><td colspan="7" class="text-center fze text-muted py-4"><i class="bi bi-info-circle me-2"></i>Select department and filters to load admit cards.</td></tr>');
        }
    });

    // Department \u2192 Course cascade
    $('#inst-ac-dept').on('change', function() {
        const dept = $(this).val();
        const courseSelect = $('#inst-ac-course');
        courseSelect.prop('disabled', true).html('<option value="">Loading...</option>');
        // Reset downstream
        $('#inst-ac-session').prop('disabled', true).html('<option value="">-- Select Course First --</option>');
        $('#inst-ac-year').prop('disabled', true).html('<option value="">-- Select Session First --</option>');
        $('#inst-ac-batch').prop('disabled', true).html('<option value="">-- Select Year/Semester First --</option>');

        if (!dept) {
            courseSelect.html('<option value="">-- Select Department First --</option>');
            loadInstAdmitCards();
            return;
        }
        $.get('{{ route("institute-datesheet-courses") }}', { department: dept }, function(res) {
            let html = '<option value="">-- All Courses --</option>';
            if (res.status == 200 && res.course && res.course.length > 0) {
                res.course.forEach(function(c) {
                    html += '<option value="' + c.academic_course_name + '">' + c.academic_course_name + '</option>';
                });
            } else {
                html = '<option value="">-- No Courses Found --</option>';
            }
            courseSelect.html(html).prop('disabled', false);
            loadInstAdmitCards();
        }).fail(function() {
            courseSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
        });
    });

    // Course \u2192 Session cascade
    $(document).on('change', '#inst-ac-course', function() {
        const course = $(this).val();
        const sessionSelect = $('#inst-ac-session');
        // Reset downstream
        $('#inst-ac-year').prop('disabled', true).html('<option value="">-- Select Session First --</option>');
        $('#inst-ac-batch').prop('disabled', true).html('<option value="">-- Select Year/Semester First --</option>');

        if (!course) {
            sessionSelect.prop('disabled', true).html('<option value="">-- Select Course First --</option>');
            loadInstAdmitCards();
            return;
        }
        sessionSelect.prop('disabled', true).html('<option value="">Loading...</option>');
        $.get('{{ route("institute-admit-cards-sessions") }}', { course: course }, function(res) {
            let html = '<option value="">-- All Sessions --</option>';
            if (res.sessions && res.sessions.length > 0) {
                res.sessions.forEach(function(s) {
                    html += '<option value="' + s + '">' + s + '</option>';
                });
            } else {
                html = '<option value="">-- No Sessions Found --</option>';
            }
            sessionSelect.html(html).prop('disabled', false);
            loadInstAdmitCards();
        }).fail(function() {
            sessionSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
        });
    });

    // Session \u2192 Year/Semester cascade
    $(document).on('change', '#inst-ac-session', function() {
        const session = $(this).val();
        const course = $('#inst-ac-course').val();
        const yearSelect = $('#inst-ac-year');
        // Reset downstream
        $('#inst-ac-batch').prop('disabled', true).html('<option value="">-- Select Year/Semester First --</option>');

        if (!session) {
            yearSelect.prop('disabled', true).html('<option value="">-- Select Session First --</option>');
            loadInstAdmitCards();
            return;
        }
        yearSelect.prop('disabled', true).html('<option value="">Loading...</option>');
        $.get('{{ route("institute-admit-cards-years-sems") }}', { course: course, session: session }, function(res) {
            let html = '<option value="">-- All Year/Semester --</option>';
            if (res.options && res.options.length > 0) {
                res.options.forEach(function(o) {
                    html += '<option value="' + o.label + '" data-year="' + (o.year || '') + '" data-semester="' + (o.semester || '') + '">' + o.label + '</option>';
                });
            } else {
                html = '<option value="">-- No Year/Semester Found --</option>';
            }
            yearSelect.html(html).prop('disabled', false);
            loadInstAdmitCards();
        }).fail(function() {
            yearSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
        });
    });

    // Year/Semester \u2192 Batch cascade
    $(document).on('change', '#inst-ac-year', function() {
        const session = $('#inst-ac-session').val();
        const course = $('#inst-ac-course').val();
        const year = $(this).find(':selected').data('year') || '';
        const batchSelect = $('#inst-ac-batch');

        if (!session) {
            batchSelect.prop('disabled', true).html('<option value="">-- Select Session First --</option>');
            loadInstAdmitCards();
            return;
        }
        batchSelect.prop('disabled', true).html('<option value="">Loading...</option>');
        $.get('{{ route("institute-admit-cards-batches") }}', { course: course, session: session, year: year }, function(res) {
            let html = '<option value="">-- All Batches --</option>';
            if (res.batches && res.batches.length > 0) {
                res.batches.forEach(function(b) {
                    html += '<option value="' + b + '">' + b + '</option>';
                });
            } else {
                html = '<option value="">-- No Batches Found --</option>';
            }
            batchSelect.html(html).prop('disabled', false);
            loadInstAdmitCards();
        }).fail(function() {
            batchSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
        });
    });

    function loadInstAdmitCards() {
        const dept = $('#inst-ac-dept').val();
        const course = $('#inst-ac-course').val();
        const session = $('#inst-ac-session').val();
        const search = $('#inst-ac-search').val();
        const batch = $('#inst-ac-batch').val();

        // Do not load until dept, course, and session are all selected
        if (!dept || !course || !session) {
            $('#inst-admit-card-tbody').html('<tr><td colspan="7" class="text-center fze text-muted py-4"><i class="bi bi-info-circle me-2"></i>Select department, course, and session to load admit cards.</td></tr>');
            return;
        }
        const year = $('#inst-ac-year').find(':selected').data('year') || '';
        const semester = $('#inst-ac-year').find(':selected').data('semester') || '';

        $('#inst-admit-card-tbody').html('<tr><td colspan="7" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
        $('#inst-admit-card-empty').hide();

        $.ajax({
            url: '{{ route("institute-admit-cards") }}',
            type: 'GET',
            data: { session, search, department: dept, course, batch, year, semester },
            success: function(res) {
                const tbody = $('#inst-admit-card-tbody');
                tbody.empty();
                const cards = res.data || [];
                if (cards.length === 0) {
                    tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-4"><i class="bi bi-info-circle me-2"></i>No approved admit cards found for selected criteria.</td></tr>');
                    return;
                }
                let html = '';
                cards.forEach(function(card, i) {
                    const name = card.student ? (card.student.applicant_first_name + ' ' + (card.student.applicant_last_name || '')) : '&mdash;';
                    const enr = card.student ? (card.student.applicant_enrollment_no || '&mdash;') : '&mdash;';
                    const courseName = card.student ? (card.student.applicant_course || '&mdash;') : '&mdash;';
                    html += '<tr>' +
                        '<td class="text-center fze">' + (i + 1) + '</td>' +
                        '<td class="fze">' + enr + '</td>' +
                        '<td class="fze text-capitalize">' + name + '</td>' +
                        '<td class="fze text-capitalize">' + courseName + '</td>' +
                        '<td class="fze">' + (card.session || '&mdash;') + '</td>' +
                        '<td class="fze">' + (card.batch || '&mdash;') + '</td>' +
                        '<td class="fze text-center">' +
                            '<button class="btn btn-sm btn-outline-primary shadow-none fze inst-admit-card-view-btn" data-student="' + card.student_id + '" data-card="' + card.id + '">' +
                                '<i class="bi bi-eye me-1"></i>View' +
                            '</button>' +
                        '</td>' +
                        '</tr>';
                });
                tbody.html(html);
            },
            error: function() {
                $('#inst-admit-card-tbody').html('<tr><td colspan="7" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
            }
        });
    }

    // Search timer
    let instAcSearchTimer;
    $(document).on('keyup', '#inst-ac-search', function() {
        clearTimeout(instAcSearchTimer);
        instAcSearchTimer = setTimeout(function() {
            loadInstAdmitCards();
        }, 500);
    });

    // View Admit Card (with loading state)
    $(document).on('click', '.inst-admit-card-view-btn', function() {
        const studentId = $(this).data('student');
        const cardId = $(this).data('card');
        const btn = $(this);
        const originalHtml = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Generating...');
        fetch('{{ url("institute/admit-card/pdf") }}/' + studentId + '?card_id=' + encodeURIComponent(cardId))
            .then(function(res) {
                if (!res.ok) throw new Error('Server error');
                return res.blob();
            })
            .then(function(blob) {
                var url = URL.createObjectURL(blob);
                var win = window.open(url, '_blank');
                setTimeout(function() { URL.revokeObjectURL(url); }, 5000);
                if (!win || win.closed) {
                    alert('Popup blocked! Please allow popups for this site to view admit cards.');
                }
                btn.prop('disabled', false).html(originalHtml);
            })
            .catch(function() {
                alert('Failed to generate PDF.');
                btn.prop('disabled', false).html(originalHtml);
            });
    });

        // ========== ID CARD TAB ==========
    // Show ID card tab event — fetch fresh approved students, then re-apply filters.
    document.getElementById('v-pills-id-card-tab').addEventListener('shown.bs.tab', function () {
        if (typeof loadInstituteIdCardTable === 'function') {
            loadInstituteIdCardTable();
        } else {
            filterIdCardTable();
        }
    });

    // Department -> Course cascade
    $(document).on('change', '#inst-idcard-dept', function() {
        const dept = $(this).val();
        const courseSelect = $('#inst-idcard-course');
        courseSelect.prop('disabled', true).html('<option value="">Loading...</option>');
        $('#inst-idcard-session').prop('disabled', true).html('<option value="">-- Select Course First --</option>');

        if (!dept) {
            courseSelect.html('<option value="">-- Select Department First --</option>');
            filterIdCardTable();
            return;
        }
        $.get('{{ route("institute-datesheet-courses") }}', { department: dept }, function(res) {
            let html = '<option value="">-- All Courses --</option>';
            if (res.status == 200 && res.course && res.course.length > 0) {
                res.course.forEach(function(c) {
                    html += '<option value="' + c.academic_course_name + '">' + c.academic_course_name + '</option>';
                });
            } else {
                html = '<option value="">-- No Courses Found --</option>';
            }
            courseSelect.html(html).prop('disabled', false);
            filterIdCardTable();
        }).fail(function() {
            courseSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
        });
    });

    // Course -> Session cascade
    $(document).on('change', '#inst-idcard-course', function() {
        const course = $(this).val();
        const sessionSelect = $('#inst-idcard-session');

        if (!course) {
            sessionSelect.prop('disabled', true).html('<option value="">-- Select Course First --</option>');
            filterIdCardTable();
            return;
        }
        sessionSelect.prop('disabled', true).html('<option value="">Loading...</option>');
        $.get('{{ route("institute-admit-cards-sessions") }}', { course: course }, function(res) {
            let html = '<option value="">-- All Sessions --</option>';
            if (res.sessions && res.sessions.length > 0) {
                res.sessions.forEach(function(s) {
                    html += '<option value="' + s + '">' + s + '</option>';
                });
            } else {
                html = '<option value="">-- No Sessions Found --</option>';
            }
            sessionSelect.html(html).prop('disabled', false);
            filterIdCardTable();
        }).fail(function() {
            sessionSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
        });
    });
    $(document).on('submit', '#inst-edit-student-form', function(e) {
        e.preventDefault();
        var btn = $('#inst-edit-student-submit-btn');
        var $editResult = $('.edit-student-result');
        var showEditError = function (msg) {
            $editResult.html('<div class="alert alert-danger alert-dismissible fade show fze" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>' + msg + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
            if (typeof showLiveToast === 'function') showLiveToast('danger', 'Error', msg);
        };

        // ── Required fields — same rules the create form submits with ──────
        // The dependent cascade fields (department → course → batch,
        // session → year → batch) are reset to empty when their parent changes,
        // so they must be re-picked before saving.
        var newEditRequired = [
            { id: '#inst-edit-caste', label: 'Caste' },
            { id: '#inst-edit-gender', label: 'Gender' },
            { id: '#inst-edit-religion', label: 'Religion' },
            { id: '#inst-edit-physicallychallenged', label: 'Physically Challenged' },
            { id: '#inst-edit-blood-grp', label: 'Blood Group' },
            { id: '#inst-edit-nationality', label: 'Nationality' },
            { id: '#inst-edit-department', label: 'Course Department' },
            { id: '#inst-edit-course', label: 'Course' },
            { id: '#inst-edit-session', label: 'Session' },
            { id: '#inst-edit-year', label: 'Year' },
            { id: '#inst-edit-batch', label: 'Batch Month' },
            { id: '#inst-edit-dob', label: 'Date of Birth' },
            { id: '#inst-edit-village', label: 'Village' },
            { id: '#inst-edit-post', label: 'Post' },
            { id: '#inst-edit-city', label: 'City' },
            { id: '#inst-edit-district', label: 'District' },
            { id: '#inst-edit-state', label: 'State' },
            { id: '#inst-edit-zip', label: 'Zip Code' }
        ];
        for (var rq = 0; rq < newEditRequired.length; rq++) {
            if (!($(newEditRequired[rq].id).val() || '').trim()) {
                showEditError(newEditRequired[rq].label + ' is required!');
                return;
            }
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($('#inst-edit-email').val() || '')) {
            showEditError('Please enter a valid email address!');
            return;
        }
        if (!/^\d{6}$/.test($('#inst-edit-zip').val() || '')) {
            showEditError('Zip code must be 6 digits long!');
            return;
        }
        if (!/^\d{10}$/.test($('#inst-edit-mobile').val() || '')) {
            showEditError('Mobile number must be exactly 10 digits!');
            return;
        }
        if (!/^\d{12}$/.test($('#inst-edit-aadhaar-no').val() || '')) {
            showEditError('Aadhaar number must be exactly 12 digits!');
            return;
        }
        if ((($('#inst-edit-first-name').val() || '') + ($('#inst-edit-last-name').val() || '')).trim().length < 2) {
            showEditError('Student name should be at least 2 characters!');
            return;
        }

        // Academic eligibility — the same rule the admission (create) form runs.
        // The course's minimum qualification is loaded when the modal opens (and
        // on every course change). The check is only enforced for a qualification
        // we actually know: when the student's qualification is insufficient the
        // message is shown AND the save is refused (it used to show the message
        // and save anyway). A record whose qualification is simply unknown — most
        // of them, because the academic step is separate from the personal one —
        // is not a mismatch and stays editable, which is also why no message is
        // shown for it.
        var lastQ = $('#inst-edit-last-qualification').val();
        var courseElig = $('#inst-edit-course-eligibility').val();
        if (courseElig && lastQ && !validateInstEditAcademicEligibility(lastQ, courseElig)) return;

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');
        $('.edit-student-result').html('');
        $.ajax({
            url: "{{ route('institute-update-student') }}",
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 200) {
                    // Also update academic details via separate endpoint
                    var studentId = $('#inst-edit-student-id').val();
                    var academicFormData = new FormData();
                    academicFormData.append('edit-student-id', studentId);
                    academicFormData.append('_token', $('meta[name="Csrf-token"]').attr('content'));
                    academicFormData.append('edit-class-ten-school', $('#inst-edit-class-ten-school').val());
                    academicFormData.append('edit-class-ten-board', $('#inst-edit-class-ten-board').val());
                    academicFormData.append('edit-class-ten-fullmarks', $('#inst-edit-class-ten-fullmarks').val());
                    academicFormData.append('edit-class-ten-marksobtained', $('#inst-edit-class-ten-marksobtained').val());
                    academicFormData.append('edit-class-twelve-school', $('#inst-edit-class-twelve-school').val());
                    academicFormData.append('edit-class-twelve-board', $('#inst-edit-class-twelve-board').val());
                    academicFormData.append('edit-class-twelve-fullmarks', $('#inst-edit-class-twelve-fullmarks').val());
                    academicFormData.append('edit-class-twelve-marksobtained', $('#inst-edit-class-twelve-marksobtained').val());
                    academicFormData.append('edit-professional-institution', $('#inst-edit-professional-institution').val());
                    academicFormData.append('edit-professional-board', $('#inst-edit-professional-board').val());
                    academicFormData.append('edit-professional-fullmarks', $('#inst-edit-professional-fullmarks').val());
                    academicFormData.append('edit-professional-marksobtained', $('#inst-edit-professional-marksobtained').val());
                    academicFormData.append('edit-master-institution', $('#inst-edit-master-institution').val());
                    academicFormData.append('edit-master-board', $('#inst-edit-master-board').val());
                    academicFormData.append('edit-master-fullmarks', $('#inst-edit-master-fullmarks').val());
                    academicFormData.append('edit-master-marksobtained', $('#inst-edit-master-marksobtained').val());
                    // Keep the qualification the modal shows, so it is filled in
                    // next time the modal opens (same store the create form uses).
                    academicFormData.append('edit-last-qualification', $('#inst-edit-last-qualification').val() || '');

                    // Append file inputs
                    var tenDoc = $('#inst-edit-class-ten-doc')[0].files[0];
                    if (tenDoc) academicFormData.append('edit-class-ten-doc', tenDoc);
                    var twelveDoc = $('#inst-edit-class-twelve-doc')[0].files[0];
                    if (twelveDoc) academicFormData.append('edit-class-twelve-doc', twelveDoc);
                    var profDoc = $('#inst-edit-professional-doc')[0].files[0];
                    if (profDoc) academicFormData.append('edit-professional-doc', profDoc);
                    var masterDoc = $('#inst-edit-master-doc')[0].files[0];
                    if (masterDoc) academicFormData.append('edit-master-doc', masterDoc);

                    $.ajax({
                        url: "{{ route('institute-update-student-academic-details') }}",
                        method: 'POST',
                        data: academicFormData,
                        processData: false,
                        contentType: false,
                        success: function(acadResp) {
                            var combinedMsg = response.message;
                            if (acadResp.status === 200) {
                                combinedMsg += ' ' + acadResp.message;
                            }
                            $('.edit-student-result').html('<div class="alert alert-success fze text-center" role="alert"><i class="bi bi-check-circle me-2"></i>' + combinedMsg + '</div>');
                            btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                            setTimeout(function() {
                                $('#instStudentEditModal').modal('hide');
                                loadInstituteStudentApplications();
                            }, 1200);
                        },
                        error: function() {
                            $('.edit-student-result').html('<div class="alert alert-success fze text-center" role="alert"><i class="bi bi-check-circle me-2"></i>' + response.message + ' (Academic details save may have failed)</div>');
                            btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                            setTimeout(function() {
                                $('#instStudentEditModal').modal('hide');
                                loadInstituteStudentApplications();
                            }, 1200);
                        }
                    });
                } else {
                    $('.edit-student-result').html('<div class="alert alert-danger fze" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>' + response.message + '</div>');
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                }
            },
            error: function(xhr) {
                var msg = 'Something went wrong.';
                try {
                    var r = JSON.parse(xhr.responseText);
                    if (r.errors) {
                        msg = Object.values(r.errors).flat().join('<br>');
                    } else if (r.message) {
                        msg = r.message;
                    }
                } catch(e) {}
                $('.edit-student-result').html('<div class="alert alert-danger fze" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>' + msg + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
            }
        });
    });

    function filterIdCardTable() {
        const dept = ($('#inst-idcard-dept').val() || '').toLowerCase();
        const course = ($('#inst-idcard-course').val() || '').toLowerCase();
        const session = ($('#inst-idcard-session').val() || '').toLowerCase();

        let visibleCount = 0;
        $('#inst-id-card-tbody tr').each(function() {
            const row = $(this);
            if (row.find('td[colspan]').length > 0) return;

            const rowDept = (row.data('department') || row.find('td:eq(2)').text() || '').toLowerCase();
            const rowCourse = (row.data('course') || row.find('td:eq(3)').text() || '').toLowerCase();
            const rowSession = (row.data('session') || row.find('td:eq(4)').text() || '').toLowerCase();

            const matchDept = !dept || rowDept.indexOf(dept) >= 0;
            const matchCourse = !course || rowCourse.indexOf(course) >= 0;
            const matchSession = !session || rowSession.indexOf(session) >= 0;

            if (matchDept && matchCourse && matchSession) {
                row.show();
                visibleCount++;
            } else {
                row.hide();
            }
        });

        const emptyRow = $('#inst-id-card-tbody tr.empty-state');
        if (visibleCount === 0) {
            if (emptyRow.length === 0) {
                $('#inst-id-card-tbody').append('<tr class="empty-state"><td colspan="6" class="text-center fze text-muted py-3">No students match the selected filters.</td></tr>');
            } else {
                emptyRow.show();
            }
        } else {
            emptyRow.hide();
        }
    }



        // Download PDF for a datesheet in institute panel
        $(document).on('click', '.inst-ds-download-btn', function() {
            var btn = $(this);
            var dept = btn.data('department');
            var course = btn.data('course');
            var session = btn.data('session');
            var batch = btn.data('batch');
            var year = btn.data('year') || '';
            var semester = btn.data('semester') || '';
            var examHeld = btn.data('examHeld') || '';
            if (!dept) {
                alert('Incomplete datesheet data.');
                return;
            }
            var subjectId = btn.data('subject-id') || '';
            var params = $.param({
                department: dept, course: course, session: session,
                batch: batch, year: year, semester: semester,
                exam_held: examHeld, subject_id: subjectId
            });
            window.open('{{ route("institute-datesheet-pdf") }}?' + params, '_blank');
        });

        // ═══════════════════════════════════════════════════════════════════
        // STUDENT 22-26 (institute panel) — admission form + applications
        // ═══════════════════════════════════════════════════════════════════

        // Expand abbreviated years in a session: "2024-25" → "2024", "2025"
        // (also handles the full "2024-2025" format). The century is taken from
        // the first full 4-digit year in the session.
        function instExpandSessionYear(p, baseYear) {
            p = String(p || '').trim();
            if (/^\d{2}$/.test(p)) {
                var century = (/^\d{4}$/.test(String(baseYear || ''))) ? String(baseYear).slice(0, 2) : '20';
                return century + p;
            }
            return p;
        }

        // Year dropdown mirrors the session (2025-2026 → 2025, 2026) — like the new admission form.
        // Defined at top level (outside $(document).ready) so both the old-student handler
        // inside ready and the 22-26 handler below can call it.
        function populateYearFromSessionSelect(sessionSelector, yearSelector) {
            const session = $(sessionSelector).val();
            if (!session) {
                $(yearSelector).html('<option value="" class="main-font fze text-capitalize">Choose Year</option>');
                return;
            }
            const parts = session.split('-');
            let opts = '<option value="" class="main-font fze text-capitalize">Choose Year</option>';
            if (parts.length === 2 && parts[0] && parts[1]) {
                var year1 = instExpandSessionYear(parts[0], parts[0]);
                var year2 = instExpandSessionYear(parts[1], year1);
                opts += '<option value="' + year1 + '" class="main-font fze text-capitalize">' + year1 + '</option>';
                opts += '<option value="' + year2 + '" class="main-font fze text-capitalize">' + year2 + '</option>';
            }
            $(yearSelector).html(opts);
        }

        // Department → Course cascade (clg_skill_development_22_26)
        $(document).on('change', '#s226-course-department', function() {
            let val = $(this).val();
            $('#s226-course').html('<option value="">Choose Course</option>');
            $('#s226-months').html('<option value="">Choose Months</option>');
            $('#s226-fee-preview').hide();
            if (!val) return;
            $.ajax({
                url: "{{ route('institute-226-courses-fetch') }}",
                method: 'GET',
                data: { department: val },
                success: function(response) {
                    if (response.status == 200 && response.course && response.course.length) {
                        $('#s226-course').html('<option value="">Choose Course</option>');
                        $.each(response.course, function(index, value) {
                            $('#s226-course').append(`
                                    <option value="${value.course}" data-duration="${value.duration || ''}" class="text-capitalize main-font fze">${value.course}</option>
                                `);
                        });
                    } else {
                        $('#s226-course').html('<option value="" class="text-capitalize main-font fze">No course found</option>');
                    }
                    $('#s226-course-duration').val('');
                }
            });
        });

        // Track session dates for the 22-6 student admission form.
        var _instS226SessionDates = {};

        // Session → batch months cascade (batch_schedule_22_26)
        function loadS226BatchMonths() {
            var dept = $('#s226-course-department').val();
            var course = $('#s226-course').val();
            var session = $('#s226-session').val();
            var year = $('#s226-year').val();
            if (!dept || !course || !session) {
                $('#s226-months').html('<option value="">Choose Months</option>');
                return;
            }
            $.ajax({
                url: "{{ route('institute-226-batch-months-fetch') }}",
                method: 'GET',
                data: { department: dept, course: course, session: session, year: year },
                success: function(response) {
                    if (response.status == 200 && response.month && response.month.length) {
                        $('#s226-months').html('<option value="">Choose Months</option>');
                        $.each(response.month, function(index, value) {
                            $('#s226-months').append(`
                                    <option value="${value}" class="text-capitalize main-font fze">${value}</option>
                                `);
                        });
                    } else {
                        $('#s226-months').html('<option value="" class="text-capitalize main-font fze">No batch found</option>');
                    }
                }
            });
        }

        // Fee preview (22-26: current session → new fee, else allotted old tier) —
        // shown only after BOTH course and session are chosen (fee depends on the session)
        function fetchS226FeePreview() {
            const course = $('#s226-course').val();
            const session = $('#s226-session').val();
            const duration = $('#s226-course-duration').val() || '';
            if (!course || !session) {
                $('#s226-fee-preview').hide();
                return;
            }
            $.get("{{ route('institute-resolve-226-fee') }}", { course: course, session: session, duration: duration }, function(res) {
                if (res.status === 200) {
                    const amount = '\u20B9' + parseFloat(res.fee).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    // Show only the money amount — NOT the allotted fee tier text
                    // (e.g. 'Old Fee 3' / 'New Fee'). The tier is internal only.
                    const alertClass = res.is_current_session ? 'alert-success' : 'alert-warning';
                    $('#s226-fee-preview-amount').text(amount);
                    $('#s226-fee-preview-alert').removeClass('alert-success alert-warning alert-info').addClass(alertClass);
                    $('#s226-fee-preview').show();
                }
            }).fail(function() {
                $('#s226-fee-preview').hide();
            });
        }

        $(document).on('change', '#s226-session', function() {
            _instS226SessionDates = {};
            loadS226BatchMonths();
            fetchS226FeePreview();
            populateYearFromSessionSelect('#s226-session', '#s226-year');
        });
        $(document).on('change', '#s226-year', function() {
            loadS226BatchMonths();
        });
        $(document).on('change', '#s226-course', function() {
            // Track the selected course's duration — fees are unique per course + duration
            $('#s226-course-duration').val($(this).find('option:selected').data('duration') || '');
            _instS226SessionDates = {};
            loadS226BatchMonths();
            fetchS226FeePreview();
        });

        // Submit 22-26 admission form
        $(document).on('submit', '#student-226-admission', function(e) {
            e.preventDefault();
            let form = $(this);

            // ── Academic details validation ───────────────────────────────
            // Class 10th: mandatory — and if any field is filled, all are required
            const $tenthSchool  = $('#s226-class-tenschoolorinstitution').val().trim();
            const $tenthBoard   = $('#s226-class-tenboardorcouncil').val().trim();
            const $tenthFull    = $('#s226-class-tenfullmarks').val().trim();
            const $tenthMarks   = $('#s226-class-tenmarksobtained').val().trim();
            const $tenthDoc     = $('#s226-class-tensupporteddocument')[0].files[0];
            const $tenthFilled  = $tenthSchool || $tenthBoard || $tenthFull || $tenthMarks || $tenthDoc;
            if ($tenthFilled) {
                if (!$tenthSchool || !$tenthBoard || !$tenthFull || !$tenthMarks || !$tenthDoc) {
                    form.find('.result-student-226-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>Class 10th details are incomplete.</strong> If you start filling 10th details, all fields are required.
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', 'Class 10th details are incomplete.');
                    return;
                }
            } else {
                form.find('.result-student-226-admission').html(`
                    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                        <strong>Class 10th details are required.</strong> Please fill all Class 10th fields (school, board, full marks, marks obtained, document).
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                showLiveToast('danger', 'Error', 'Class 10th details are required.');
                return;
            }

            // Class 12th: if any field is filled, all are required
            const $twSchool   = $('#s226-class-twschoolinstitution').val().trim();
            const $twBoard    = $('#s226-class-twboardorcouncil').val().trim();
            const $twFull     = $('#s226-class-twfullmarks').val().trim();
            const $twMarks    = $('#s226-class-twmarksobtained').val().trim();
            const $twDoc      = $('#s226-class-twsupporteddocument')[0].files[0];
            const $twFilled   = $twSchool || $twBoard || $twFull || $twMarks || $twDoc;
            if ($twFilled) {
                if (!$twSchool || !$twBoard || !$twFull || !$twMarks || !$twDoc) {
                    form.find('.result-student-226-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>Class 12th details are incomplete.</strong> If you start filling 12th details, all fields are required.
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', 'Class 12th details are incomplete.');
                    return;
                }
            }

            // Graduation/Professional: if any field is filled, all are required
            const $profInst   = $('#s226-class-professionalinstitution').val().trim();
            const $profBoard  = $('#s226-class-professionalboard').val().trim();
            const $profFull   = $('#s226-class-professionalfullmarks').val().trim();
            const $profMarks  = $('#s226-class-professionalmarksobtained').val().trim();
            const $profDoc    = $('#s226-class-professionalsupporteddocument')[0].files[0];
            const $profFilled = $profInst || $profBoard || $profFull || $profMarks || $profDoc;
            if ($profFilled) {
                if (!$profInst || !$profBoard || !$profFull || !$profMarks || !$profDoc) {
                    form.find('.result-student-226-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>Graduation/Professional details are incomplete.</strong> If you start filling these fields, all are required.
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', 'Graduation/Professional details are incomplete.');
                    return;
                }
            }

            let s226Mobile = $('#s226-mobile-number').val();
            let s226Aadhaar = $('#s226-aadhaar-no').val();
            if (!/^\d{10}$/.test(s226Mobile)) {
                form.find('.result-student-226-admission').html(`
                    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                        <strong>Mobile number must be exactly 10 digits!</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                showLiveToast('danger', 'Error', 'Mobile number must be exactly 10 digits!');
                return;
            }
            if (!/^\d{12}$/.test(s226Aadhaar)) {
                form.find('.result-student-226-admission').html(`
                    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                        <strong>Aadhaar number must be exactly 12 digits!</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                showLiveToast('danger', 'Error', 'Aadhaar number must be exactly 12 digits!');
                return;
            }
            // Name fields: allow only letters, spaces, dots, hyphens and apostrophes
            var s226NameRegex = /^[A-Za-z.'\s-]+$/;
            var s226NameFields = [
                { id: '#s226-name', label: 'Student Name' },
                { id: '#s226-fathername', label: "Father's Name" },
                { id: '#s226-mothername', label: "Mother's Name" }
            ];
            for (var i = 0; i < s226NameFields.length; i++) {
                var val = $(s226NameFields[i].id).val().trim();
                if (val && !s226NameRegex.test(val)) {
                    form.find('.result-student-226-admission').html(`<div class="alert alert-danger fze alert-dismissible fade show" role="alert"><strong>${s226NameFields[i].label} should contain only letters, spaces, dots, hyphens and apostrophes!</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
                    showLiveToast('danger', 'Error', s226NameFields[i].label + ' should contain only letters, spaces, dots, hyphens and apostrophes!');
                    return;
                }
            }
            // DOB: minimum age 16 years
            var s226DobVal = $('#s226-dob').val();
            if (s226DobVal) {
                var s226Dob = new Date(s226DobVal);
                var s226Today = new Date();
                var s226Age = s226Today.getFullYear() - s226Dob.getFullYear();
                var s226M = s226Today.getMonth() - s226Dob.getMonth();
                if (s226M < 0 || (s226M === 0 && s226Today.getDate() < s226Dob.getDate())) {
                    s226Age--;
                }
                if (s226Age < 16) {
                    form.find('.result-student-226-admission').html(`<div class="alert alert-danger fze alert-dismissible fade show" role="alert"><strong>Student must be at least 16 years old. Current age: ${s226Age} years!</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
                    showLiveToast('danger', 'Error', 'Student must be at least 16 years old. Current age: ' + s226Age + ' years!');
                    return;
                }
            }
            const submitForm = this;
            if (!beginAdmissionSubmit(submitForm)) {
                return;
            }
            $.ajax({
                url: "{{ route('institute-226-student-admission') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                complete: function() {
                    endAdmissionSubmit(submitForm);
                },
                success: function(response) {
                    if (response.status == 200) {
                        form.trigger('reset');
                        $('#s226-fee-preview').hide();
                        $('#s226-months').html('<option value="">Choose Months</option>');
                        $('#s226-course').html('<option value="">Choose Department First</option>');
                        form.find('.result-student-226-admission').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                ${response.message}
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        showLiveToast('success', 'Success', response.message);
                        // If the institute wallet can't cover this course, warn about it
                        // alongside the success message (submission is still saved).
                        if (response.wallet_warning) {
                            form.find('.result-student-226-admission').append(`
                                <div class="alert alert-warning fze alert-dismissible fade show mt-2" role="alert">
                                    <strong>⚠ Insufficient Wallet Balance:</strong> ${response.wallet_warning}
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                            showLiveToast('warning', 'Insufficient Wallet', response.wallet_warning);
                        }
                        // Re-fetch the applications so the new one appears
                        // in the pending list without a page reload
                        loadInstituteS226StudentApplications();
                        // Admission fees come out of the wallet — refresh its balance too
                        window.loadDashboardWalletBalance();
                    }
                },
                error: function(xhr) {
                    let message = 'Something went wrong. Please try again.';
                    if (xhr.status === 422) {
                        const errors = (xhr.responseJSON && xhr.responseJSON.errors) ? xhr.responseJSON.errors : null;
                        if (errors) {
                            message = '<ul>';
                            for (const key in errors) {
                                if (errors.hasOwnProperty(key)) {
                                    message += `<li>${errors[key][0]}</li>`;
                                }
                            }
                            message += '</ul>';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    form.find('.result-student-226-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            ${message}
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    showLiveToast('danger', 'Error', String(message).replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim());
                }
            });
        });

        // ─── 22-26 Applications (pending / approved / rejected) ────────────
        function renderInstituteS226Applications(status, students) {
            var $tbody = $('#inst-s226-' + status + '-tbody');
            var tableEl = $tbody.closest('table')[0];

            // Destroy any existing DataTable BEFORE replacing rows (same reason as
            // renderInstituteOldStudentApplications) — otherwise destroy() restores the
            // old cached rows and the table shows stale data (lingering rejected row /
            // missing new pending row) until a manual refresh.
            if (tableEl && $.fn.DataTable.isDataTable(tableEl)) { $(tableEl).DataTable().destroy(); }

            if (!students.length) {
                var emptyColspan = status === 'pending' ? 9 : (status === 'approved' ? 11 : 8);
                $tbody.html('<tr><td colspan="' + emptyColspan + '" class="text-center fze text-muted py-3">No ' + status + ' applications.</td></tr>');
                paginateOldTables(); // colspan guard skips re-init for the 1-cell empty row
                return;
            }
            var rows = '';
            $.each(students, function(i, s) {
                var _oldName = (s.old_name || '—');
                if (s.legacy_clg_admission_id) {
                    _oldName += ' <span class="badge bg-dark text-white fze ms-1" title="Imported old student">Old</span>';
                }
                var photoHtml = '';
                if (s.old_profile_img) {
                    photoHtml = '<img src="' + oldStuFileUrl(s.old_profile_img) + '" alt="Photo" class="border" style="width:50px;height:50px;object-fit:cover;" onerror="oldStuImgFallback(this, \'' + s.old_profile_img + '\')">';
                } else {
                    photoHtml = '<i class="bi bi-person-circle text-secondary" style="font-size:2.2rem;"></i>';
                }

                if (status === 'approved') {
                    rows += '<tr>';
                    rows += '<td class="fze text-center">' + (i + 1) + '</td>';
                    rows += '<td class="fze text-center">' + photoHtml + '</td>';
                    rows += '<td class="fze text-capitalize">' + _oldName + '</td>';
                    rows += '<td class="fze text-capitalize">' + (s.old_fathername || '-') + '</td>';
                    rows += '<td class="fze text-center">' + (s.old_dob || '-') + '</td>';
                    rows += '<td class="fze">' + (s.enrollment_no || '-') + '</td>';
                    rows += '<td class="fze text-capitalize">' + (s.old_course || '-') + '</td>';
                    rows += '<td class="fze">' + (s.old_session || '-') + '</td>';
                    rows += '<td class="fze">' + (s.year || '-') + '</td>';
                    rows += '<td class="fze">' + (s.old_months || '-') + '</td>';
                    rows += '<td class="fze text-center">';
                    rows += '<button class="btn btn-sm inst-s226-view-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="View Details" style="background-color:#7a0202; color:white;" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'"><i class="bi bi-eye"></i></button>';
                    rows += '</td>';
                    rows += '</tr>';
                } else {
                    rows += '<tr>';
                    rows += '<td class="fze">' + (i + 1) + '</td>';
                    rows += '<td class="fze">' + (s.application_no || '-') + '</td>';
                    rows += '<td class="fze text-capitalize">' + _oldName + '</td>';
                    rows += '<td class="fze text-capitalize">' + (s.old_course || '-') + '</td>';
                    if (status === 'pending') {
                        rows += '<td class="fze text-center">' + (s.course_duration || '-') + '</td>';
                    }
                    rows += '<td class="fze">' + (s.old_session || '-') + '</td>';
                    if (status !== 'rejected') {
                        rows += '<td class="fze">' + (s.year || '-') + '</td>';
                    }
                    rows += '<td class="fze">' + (s.old_months || '-') + '</td>';
                    if (status === 'rejected') {
                        rows += '<td class="fze">' + (s.reject_reason || '-') + '</td>';
                        // Edit & resubmit button for rejected applications
                        rows += '<td class="fze text-center">';
                        rows += '<div class="d-flex justify-content-center align-items-center gap-1">';
                        rows += '<button class="btn btn-sm inst-s226-view-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="View Details" style="background-color:#7a0202; color:white;" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'"><i class="bi bi-eye"></i></button>';
                        rows += '<button class="btn btn-sm btn-primary inst-s226-edit-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="Edit & Resubmit"><i class="bi bi-pencil-square"></i></button>';
                        rows += '</div>';
                        rows += '</td>';
                    } else {
                        rows += '<td class="fze text-center">';
                        rows += '<div class="d-flex justify-content-center align-items-center gap-1">';
                        rows += '<button class="btn btn-sm inst-s226-view-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="View Details" style="background-color:#7a0202; color:white;" onmouseover="this.style.backgroundColor=\'#5a0101\'" onmouseout="this.style.backgroundColor=\'#7a0202\'"><i class="bi bi-eye"></i></button>';
                        if (status === 'pending') {
                            rows += '<button class="btn btn-sm btn-primary inst-s226-edit-std-btn" data-id="' + s.id + '" data-enrollment="' + (s.enrollment_no || '') + '" title="Edit Application"><i class="bi bi-pencil-square"></i></button>';
                        }
                        rows += '</div>';
                        rows += '</td>';
                    }
                    rows += '</tr>';
                }
            });
            $tbody.html(rows);
            paginateOldTables();
        }

        function loadInstituteS226StudentApplications() {
            // Background tabs must not poll — see loadInstituteStudentApplications.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-226-student-applications') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    let students = Array.isArray(data) ? data : [];
                    let pending = students.filter(function(s) {
                        return s.status === 'pending' || s.status === null || s.status === '';
                    });
                    let approved = students.filter(function(s) { return s.status === 'approved'; });
                    let rejected = students.filter(function(s) {
                        return s.status === 'rejected' || s.status === 'reject';
                    });

                    $('#inst-s226-pending-count').text(pending.length);
                    $('#inst-s226-approved-count').text(approved.length);
                    $('#inst-s226-rejected-count').text(rejected.length);

                    renderInstituteS226Applications('pending', pending);
                    renderInstituteS226Applications('approved', approved);
                    renderInstituteS226Applications('rejected', rejected);
                },
                error: function() {
                    $('#inst-s226-pending-count').text('0');
                    $('#inst-s226-approved-count').text('0');
                    $('#inst-s226-rejected-count').text('0');
                    $('#inst-s226-pending-tbody').html('<tr><td colspan="9" class="text-center fze text-danger py-3">Failed to load.</td></tr>');
                    $('#inst-s226-approved-tbody').html('<tr><td colspan="11" class="text-center fze text-danger py-3">Failed to load.</td></tr>');
                    $('#inst-s226-rejected-tbody').html('<tr><td colspan="8" class="text-center fze text-danger py-3">Failed to load.</td></tr>');
                }
            });
        }

        // Fetch fresh data every time the 22-26 applications tab is opened — no
        // background polling (each poll opened a MySQL connection and hit the
        // shared-hosting max_connections_per_hour quota).
        $('#v-pills-student-226-applications-tab').on('shown.bs.tab', function() {
            loadInstituteS226StudentApplications();
        });

        // Also refresh approved/rejected lists the moment their sub-tab is opened,
        // so an admin decision made moments ago shows up immediately.
        $('#inst-s226-app-approved-tab, #inst-s226-app-rejected-tab').on('shown.bs.tab', function() {
            loadInstituteS226StudentApplications();
        });
        $('#inst-old-app-approved-tab, #inst-old-app-rejected-tab').on('shown.bs.tab', function() {
            loadInstituteOldStudentApplications();
        });

        // ─── Old Student Marks Entry table (AJAX refresh) ───────────────────
        function loadInstituteOldMarksEntryTable() {
            // Background tabs must not poll — see loadInstituteStudentApplications.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-old-marks-entry-list') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = (data && data.students) ? data.students : [];
                    var $tbody = $('#inst-old-marks-entry-tbody');
                    if (!students.length) {
                        $tbody.html('<tr><td colspan="6" class="text-center text-muted fze py-4">No old students pending marks entry — all marksheets approved.</td></tr>');
                        paginateOldTables();
                        return;
                    }
                    var html = '';
                    students.forEach(function(s, i) {
                        html += '<tr>';
                        html += '<th scope="row" class="fze text-capitalize main-font text-center">' + (i + 1) + '</th>';
                        html += '<td class="fze text-capitalize main-font text-center">' + (s.enrollment_no || '-') + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">' + (s.old_name || '-') + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">' + (s.old_course || '-') + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">';
                        if (s.semester_statuses && s.semester_statuses.length) {
                            s.semester_statuses.forEach(function(sem) {
                                var st = sem.marksheet_status || '';
                                var badge = st === 'saved' ? 'bg-info text-dark' : (st === 'submitted' ? 'bg-warning text-dark' : (st === 'approved' ? 'bg-success' : (st === 'rejected' ? 'bg-danger' : 'bg-secondary')));
                                var icon = st === 'saved' ? 'bi-save' : (st === 'submitted' ? 'bi-hourglass-split' : (st === 'approved' ? 'bi-check-circle' : (st === 'rejected' ? 'bi-x-circle' : 'bi-clock')));
                                html += '<span class="badge ' + badge + ' fze me-1 mb-1" title="' + st + '"><i class="bi ' + icon + ' me-1"></i>' + (sem.syllabus_year || '') + '</span>';
                            });
                        } else {
                            html += '<span class="badge bg-secondary fze">No semesters yet</span>';
                        }
                        html += '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">';
                        html += '<a href="{{ route("institute-old-marksheet-edit", "") }}/' + s.enrollment_no + '" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Edit Marksheet"><i class="fa-solid fa-file-invoice"></i></a>';
                        html += '</td></tr>';
                    });
                    $tbody.html(html);
                    paginateOldTables();
                }
            });
        }

        // ─── 22-26 Marks Entry table (AJAX refresh) ─────────────────────────
        function loadInstitute226MarksEntryTable() {
            // Background tabs must not poll — see loadInstituteStudentApplications.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-226-marks-entry-list') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = (data && data.students) ? data.students : [];
                    var $tbody = $('#inst-s226-marks-entry-tbody');
                    if (!students.length) {
                        $tbody.html('<tr><td colspan="6" class="text-center text-muted fze py-4">No 22-26 students pending marks entry — all marksheets approved.</td></tr>');
                        paginateOldTables();
                        return;
                    }
                    var html = '';
                    students.forEach(function(s, i) {
                        html += '<tr>';
                        html += '<th scope="row" class="fze text-capitalize main-font text-center">' + (i + 1) + '</th>';
                        html += '<td class="fze text-capitalize main-font text-center">' + (s.enrollment_no || '-') + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">' + (s.old_name || '-') + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">' + (s.old_course || '-') + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">';
                        if (s.semester_statuses && s.semester_statuses.length) {
                            s.semester_statuses.forEach(function(sem) {
                                var st = sem.marksheet_status || '';
                                var badge = st === 'saved' ? 'bg-info text-dark' : (st === 'submitted' ? 'bg-warning text-dark' : (st === 'approved' ? 'bg-success' : (st === 'rejected' ? 'bg-danger' : 'bg-secondary')));
                                var icon = st === 'saved' ? 'bi-save' : (st === 'submitted' ? 'bi-hourglass-split' : (st === 'approved' ? 'bi-check-circle' : (st === 'rejected' ? 'bi-x-circle' : 'bi-clock')));
                                html += '<span class="badge ' + badge + ' fze me-1 mb-1" title="' + st + '"><i class="bi ' + icon + ' me-1"></i>' + (sem.syllabus_year || '') + '</span>';
                            });
                        } else {
                            html += '<span class="badge bg-secondary fze">No semesters yet</span>';
                        }
                        html += '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">';
                        html += '<a href="{{ route("institute-226-marksheet-edit", "") }}/' + s.enrollment_no + '" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Edit Marksheet"><i class="fa-solid fa-file-invoice"></i></a>';
                        html += '</td></tr>';
                    });
                    $tbody.html(html);
                    paginateOldTables();
                }
            });
        }

        // ─── Old Student Result table (AJAX refresh) ────────────────────────
        function loadInstituteOldResultTable() {
            // Background tabs must not poll — see loadInstituteStudentApplications.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-old-result-list') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = (data && data.students) ? data.students : [];
                    var $tbody = $('#inst-old-result-tbody');
                    if (!students.length) {
                        $tbody.html('<tr><td colspan="7" class="text-center text-muted fze py-4">No approved old students found.</td></tr>');
                        paginateOldTables();
                        return;
                    }
                    var html = '';
                    students.forEach(function(s, i) {
                        html += '<tr>';
                        html += '<th scope="row" class="text-capitalize fze main-font">' + (i + 1) + '</th>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.enrollment_no || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.old_name || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.old_course || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.year || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.batch || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">';
                        if (s.semester_statuses && s.semester_statuses.length) {
                            html += '<div class="d-flex justify-content-center gap-2 flex-wrap">';
                            s.semester_statuses.forEach(function(sem) {
                                if (sem.marksheet_status === 'approved') {
                                    html += '<a href="{{ route("old-marksheet-show-institute-semester", ["", ""]) }}/' + s.enrollment_no + '/semester/' + encodeURIComponent(sem.syllabus_year || '') + '" target="_blank" class="btn btn-success shadow-none fze no-radius" title="STATEMENT OF MARKS — ' + (sem.syllabus_year || '') + '"><i class="bi bi-file-text me-1"></i> View Result — ' + (sem.syllabus_year || '') + '</a>';
                                } else {
                                    html += '<span class="btn btn-outline-secondary shadow-none fze no-radius disabled" title="Not available"><i class="bi bi-lock me-1"></i> ' + (sem.syllabus_year || '') + '</span>';
                                }
                            });
                            html += '</div>';
                        } else {
                            html += '<span class="text-muted fze">No marksheets yet</span>';
                        }
                        html += '</td></tr>';
                    });
                    $tbody.html(html);
                    paginateOldTables();
                }
            });
        }

        // ─── 22-26 Result table (AJAX refresh) ──────────────────────────────
        function loadInstitute226ResultTable() {
            // Background tabs must not poll — see loadInstituteStudentApplications.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-226-result-list') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = (data && data.students) ? data.students : [];
                    var $tbody = $('#inst-s226-result-tbody');
                    if (!students.length) {
                        $tbody.html('<tr><td colspan="7" class="text-center text-muted fze py-4">No approved 22-26 students found.</td></tr>');
                        paginateOldTables();
                        return;
                    }
                    var html = '';
                    students.forEach(function(s, i) {
                        html += '<tr>';
                        html += '<th scope="row" class="text-capitalize fze main-font">' + (i + 1) + '</th>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.enrollment_no || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.old_name || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.old_course || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.year || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.batch || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">';
                        if (s.semester_statuses && s.semester_statuses.length) {
                            html += '<div class="d-flex justify-content-center gap-2 flex-wrap">';
                            s.semester_statuses.forEach(function(sem) {
                                if (sem.marksheet_status === 'approved') {
                                    html += '<a href="{{ route("226-marksheet-show-institute-semester", ["", ""]) }}/' + s.enrollment_no + '/semester/' + encodeURIComponent(sem.syllabus_year || '') + '" target="_blank" class="btn btn-success shadow-none fze no-radius" title="STATEMENT OF MARKS — ' + (sem.syllabus_year || '') + '"><i class="bi bi-file-text me-1"></i> View Result — ' + (sem.syllabus_year || '') + '</a>';
                                } else {
                                    html += '<span class="btn btn-outline-secondary shadow-none fze no-radius disabled" title="Not available"><i class="bi bi-lock me-1"></i> ' + (sem.syllabus_year || '') + '</span>';
                                }
                            });
                            html += '</div>';
                        } else {
                            html += '<span class="text-muted fze">No marksheets yet</span>';
                        }
                        html += '</td></tr>';
                    });
                    $tbody.html(html);
                    paginateOldTables();
                }
            });
        }

        // Fetch fresh data every time a marks-entry / result tab is opened — no
        // background polling (each poll opened a MySQL connection and hit the
        // shared-hosting max_connections_per_hour quota).
        $('#v-pills-old-student-marks-entry-tab').on('shown.bs.tab', function() { loadInstituteOldMarksEntryTable(); });
        $('#v-pills-student-226-marks-entry-tab').on('shown.bs.tab', function() { loadInstitute226MarksEntryTable(); });
        $('#v-pills-old-result-tab').on('shown.bs.tab', function() { loadInstituteOldResultTable(); });
        $('#v-pills-student-226-result-tab').on('shown.bs.tab', function() { loadInstitute226ResultTable(); });

        // ─── New Student Marks Entry table (AJAX refresh) ──────────────────
        function loadInstituteNewMarksEntryTable() {
            // Fetch only when the tab is actually opened — no background polling.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-new-marks-entry-list') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = (data && data.students) ? data.students : [];
                    var $tbody = $('#inst-new-marks-entry-tbody');
                    if (!students.length) {
                        $tbody.html('<tr><td colspan="6" class="text-center text-muted fze py-4">No approved students found for marks entry.</td></tr>');
                        paginateOldTables();
                        return;
                    }
                    var html = '';
                    students.forEach(function(s, i) {
                        var name = [s.name].filter(Boolean).join(' ') || '-';
                        html += '<tr>';
                        html += '<th scope="row" class="fze text-capitalize main-font text-center">' + (i + 1) + '</th>';
                        html += '<td class="fze text-capitalize main-font text-center">' + (s.applicant_enrollment_no || '-') + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">' + name + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">' + (s.applicant_course || '-') + '</td>';
                        html += '<td class="fze text-capitalize main-font text-center">';
                        if (s.semester_statuses && s.semester_statuses.length) {
                            s.semester_statuses.forEach(function(sem) {
                                var st = sem.marksheet_status || '';
                                var badge = st === 'saved' ? 'bg-info text-dark' : (st === 'submitted' ? 'bg-warning text-dark' : (st === 'approved' ? 'bg-success' : (st === 'rejected' ? 'bg-danger' : 'bg-secondary')));
                                var icon = st === 'saved' ? 'bi-save' : (st === 'submitted' ? 'bi-hourglass-split' : (st === 'approved' ? 'bi-check-circle' : (st === 'rejected' ? 'bi-x-circle' : 'bi-clock')));
                                html += '<span class="badge ' + badge + ' fze me-1 mb-1" title="' + st + '"><i class="bi ' + icon + ' me-1"></i>' + (sem.syllabus_year || '') + '</span>';
                            });
                        } else {
                            html += '<span class="badge bg-secondary fze">No semesters yet</span>';
                        }
                        html += '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">';
                        html += '<a href="{{ route("marksheet-edit-institute", "") }}/' + s.applicant_enrollment_no + '" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Edit Marksheet"><i class="fa-solid fa-file-invoice"></i></a>';
                        html += '</td></tr>';
                    });
                    $tbody.html(html);
                    paginateOldTables();
                }
            });
        }
        $('#v-pills-new-students-marks-entry-tab').on('shown.bs.tab', function() { loadInstituteNewMarksEntryTable(); });

        // ─── New Student Results table (AJAX refresh) ──────────────────────
        function loadInstituteNewResultTable() {
            // Fetch only when the tab is actually opened — no background polling.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-new-result-list') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = (data && data.students) ? data.students : [];
                    var $tbody = $('#inst-new-result-tbody');
                    if (!students.length) {
                        $tbody.html('<tr><td colspan="7" class="text-center text-muted fze py-4">No approved students found.</td></tr>');
                        return;
                    }
                    var html = '';
                    students.forEach(function(s, i) {
                        html += '<tr>';
                        html += '<th scope="row" class="text-capitalize fze main-font">' + (i + 1) + '</th>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.applicant_enrollment_no || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.name || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.applicant_course || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.applicant_course_year || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (s.applicant_course_month || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">';
                        if (s.semester_statuses && s.semester_statuses.length) {
                            html += '<div class="d-flex justify-content-center gap-2 flex-wrap">';
                            s.semester_statuses.forEach(function(sem) {
                                if (sem.marksheet_status === 'approved') {
                                    var rsUrl = '{{ url("marksheet-institute") }}/' + s.applicant_enrollment_no + '/semester/' + encodeURIComponent(sem.syllabus_year || '');
                                    html += '<a href="' + rsUrl + '" target="_blank" class="btn btn-success shadow-none fze no-radius" title="STATEMENT OF MARKS — ' + (sem.syllabus_year || '') + '"><i class="bi bi-file-text me-1"></i> View Result — ' + (sem.syllabus_year || '') + '</a>';
                                } else {
                                    html += '<span class="btn btn-outline-secondary shadow-none fze no-radius disabled" title="Not available"><i class="bi bi-lock me-1"></i> ' + (sem.syllabus_year || '') + '</span>';
                                }
                            });
                            html += '</div>';
                        } else if (s.no_marksheet) {
                            html += '<span class="text-muted fze"><i class="bi bi-file-earmark-x me-1"></i>No marksheet needed — certificate issued</span>';
                        } else {
                            html += '<span class="text-muted fze">No marksheets yet</span>';
                        }
                        html += '</td></tr>';
                    });
                    $tbody.html(html);
                }
            });
        }
        $('#v-pills-new-students-download-tab').on('shown.bs.tab', function() { loadInstituteNewResultTable(); });

        // ─── New Student Rejected Marksheet review (AJAX refresh) ──────────
        function loadInstituteNewMarksheetReview() {
            // Fetch only when the tab is actually opened — no background polling.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-new-marksheet-review-list') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = (data && data.students) ? data.students : [];
                    var $tbody = $('#inst-new-marksheet-review-tbody');
                    var rows = '';
                    var count = 0;
                    students.forEach(function(s) {
                        (s.rejected_semesters || []).forEach(function(sem) {
                            count++;
                            var name = [s.first_name, s.last_name].filter(Boolean).join(' ') || '-';
                            rows += '<tr>';
                            rows += '<td class="text-center fze">' + count + '</td>';
                            rows += '<td class="fze">' + (s.enrollment_no || '-') + '</td>';
                            rows += '<td class="fze">' + name + '</td>';
                            rows += '<td class="fze">' + (s.course || '-') + '</td>';
                            rows += '<td class="fze"><span class="badge bg-info text-dark">' + (sem.syllabus_year || '-') + '</span></td>';
                            rows += '<td class="fze" title="' + (sem.rejected_reason || '') + '"><span class="text-truncate d-inline-block" style="max-width:200px;">' + (sem.rejected_reason || '-') + '</span></td>';
                            rows += '<td class="text-center"><a href="{{ route("marksheet-edit-institute", "") }}/' + s.enrollment_no + '" class="btn btn-sm btn-warning fze" target="_blank" rel="noopener noreferrer" title="Edit & Resubmit"><i class="bi bi-pencil-square me-1"></i>Edit & Resubmit</a></td>';
                            rows += '</tr>';
                        });
                    });
                    if (count === 0) {
                        $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-4"><i class="bi bi-check-circle me-2"></i>No rejected marksheets found.</td></tr>');
                    } else {
                        $tbody.html(rows);
                    }
                }
            });
        }
        $('#v-pills-marksheet-review-tab').on('shown.bs.tab', function() { loadInstituteNewMarksheetReview(); });

        // ─── Old Student Rejected Marksheet review (AJAX refresh) ──────────
        function loadInstituteOldMarksheetReview() {
            // Fetch only when the tab is actually opened — no background polling.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-old-marksheet-review-list') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = (data && data.students) ? data.students : [];
                    var $tbody = $('#inst-old-marksheet-review-tbody');
                    var rows = '';
                    var count = 0;
                    students.forEach(function(s) {
                        (s.rejected_semesters || []).forEach(function(sem) {
                            count++;
                            rows += '<tr>';
                            rows += '<td class="text-center fze">' + count + '</td>';
                            rows += '<td class="fze">' + (s.enrollment_no || '-') + '</td>';
                            rows += '<td class="fze">' + (s.old_name || '-') + '</td>';
                            rows += '<td class="fze">' + (s.old_course || '-') + '</td>';
                            rows += '<td class="fze">' + (sem.syllabus_year || '-') + '</td>';
                            rows += '<td class="fze" title="' + (sem.rejected_reason || '') + '"><span class="text-truncate d-inline-block" style="max-width:200px;">' + (sem.rejected_reason || '-') + '</span></td>';
                            rows += '<td class="text-center"><a href="{{ route("institute-old-marksheet-edit", "") }}/' + s.enrollment_no + '" target="_blank" class="btn btn-outline-info shadow-none fze btn-sm"><i class="bi bi-pencil me-1"></i> Edit & Resubmit</a></td>';
                            rows += '</tr>';
                        });
                    });
                    if (!count) {
                        $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-4"><i class="bi bi-check-circle me-2"></i>No rejected old marksheets found.</td></tr>');
                    } else {
                        $tbody.html(rows);
                    }
                    // Re-init DataTable pagination after the AJAX re-render.
                    paginateOldTables();
                }
            });
        }
        $('#v-pills-old-marksheet-review-tab').on('shown.bs.tab', function() { loadInstituteOldMarksheetReview(); });

        // ─── ID Card table (AJAX refresh) ──────────────────────────────────
        function loadInstituteIdCardTable() {
            // Fetch only when the tab is actually opened — no background polling.
            if (document.hidden) return;
            $.ajax({
                url: "{{ route('institute-my-students') }}",
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function(data) {
                    var students = Array.isArray(data) ? data : [];
                    // No-syllabus departments have no id card flow — exclude them
                    var approved = students.filter(function(s) { return s.status === 'approved' && s.has_syllabus !== false; });
                    var $tbody = $('#inst-id-card-tbody');
                    if (!approved.length) {
                        $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3">No approved students found.</td></tr>');
                        return;
                    }
                    var html = '';
                    approved.forEach(function(s, i) {
                        var name = [s.applicant_first_name, s.applicant_last_name].filter(Boolean).join(' ') || '-';
                        html += '<tr data-department="' + (s.applicant_course_department || '') + '" data-course="' + (s.applicant_course || '') + '" data-session="' + (s.applicant_course_session || '') + '">';
                        html += '<td class="fze text-capitalize">' + (i + 1) + '</td>';
                        html += '<td class="fze text-capitalize">' + (s.applicant_enrollment_no || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + name + '</td>';
                        html += '<td class="fze text-capitalize">' + (s.applicant_course_department || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + (s.applicant_course || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + (s.applicant_course_session || '-') + '</td>';
                        html += '<td class="text-center"><a href="{{ url('institute/id-card') }}/' + s.applicant_enrollment_no + '" target="_blank" style="background-color:#7a0202; color:white;" class="btn btn-sm" title="View ID Card"><i class="bi bi-person-vcard"></i></a></td>';
                        html += '</tr>';
                    });
                    $tbody.html(html);
                    // Re-apply the client-side filters after the fresh rows load.
                    filterIdCardTable();
                }
            });
        }

        // ─── View 22-26 Student Details Modal ─────────────────────────────
        $(document).on('click', '.inst-s226-view-std-btn', function() {
            var id = $(this).data('id');
            $('#instS226StudentViewModal').modal('show');
            $('#inst-s226-student-modal-body-content').hide();
            $('#inst-s226-student-modal-loading').show();

            $.get('{{ route("institute-226-student-details", "") }}/' + id, function(response) {
                if (response.status === 200) {
                    var s = response.student;
                    var name = s.old_name || '—';

                    if (s.old_profile_img) {
                        var _pfImg = $('#inst-s226-view-std-profile-img');
                        delete _pfImg[0].dataset.fb;
                        _pfImg.attr('src', oldStuFileUrl(s.old_profile_img)).show();
                        _pfImg.off('error').on('error', function() { oldStuImgFallback(this, s.old_profile_img); });
                    } else {
                        $('#inst-s226-view-std-profile-img').hide();
                    }

                    $('#inst-s226-view-std-name').text(name);
                    $('#inst-s226-view-std-enrollment').text(s.enrollment_no || '—');
                    $('#inst-s226-view-std-father').text(s.old_fathername || '—');
                    $('#inst-s226-view-std-mother').text(s.old_mothername || '—');
                    $('#inst-s226-view-std-dob').text(s.old_dob || '—');
                    $('#inst-s226-view-std-mobile').text(s.old_mobile_number || '—');
                    $('#inst-s226-view-std-email').text(s.old_email || '—');
                    $('#inst-s226-view-std-app-no').text(s.application_no || '—');
                    $('#inst-s226-view-std-dept').text(s.old_course_department || '—');
                    $('#inst-s226-view-std-course').text(s.old_course || '—');
                    $('#inst-s226-view-std-session').text(s.old_session || '—');
                    $('#inst-s226-view-std-year').text(s.year || '—');
                    $('#inst-s226-view-std-month').text(s.old_months || '—');
                    $('#inst-s226-view-std-nationality').text(s.old_nationality || '—');
                    $('#inst-s226-view-std-aadhaar').text(s.old_aadhaar_no || '—');
                    $('#inst-s226-view-std-gender').text(s.old_gender || '—');
                    $('#inst-s226-view-std-caste').text(s.old_caste || '—');
                    $('#inst-s226-view-std-religion').text(s.old_religion || '—');
                    $('#inst-s226-view-std-blood').text(s.old_blood_grp || '—');
                    $('#inst-s226-view-std-centre').text(s.old_centre || '—');
                    $('#inst-s226-view-std-phy').text(s.old_physicallychallenged || '—');

                    if (s.legacy_clg_admission_id) {
                        $('#inst-s226-view-std-legacy-badge').show();
                    } else {
                        $('#inst-s226-view-std-legacy-badge').hide();
                    }

                    var addr = [s.old_village, s.old_post, s.old_city, s.old_district, s.old_state].filter(Boolean).join(', ');
                    if (s.old_zip) addr += ' - ' + s.old_zip;
                    $('#inst-s226-view-std-address').text(addr || '—');

                    var status = s.status || 'pending';
                    var badgeColor = status === 'approved' ? '#28a745' : (status === 'rejected' || status === 'reject' ? '#dc3545' : '#ffc107');
                    var badgeText = status === 'approved' ? 'Approved' : (status === 'rejected' || status === 'reject' ? 'Rejected' : 'Pending');
                    $('#inst-s226-view-std-status-badge').text(badgeText).css('background-color', badgeColor);
                    $('#inst-s226-student-modal-subtitle').text('App #' + (s.application_no || '') + ' — ' + badgeText);

                    if (status === 'rejected' || status === 'reject') {
                        $('#inst-s226-view-std-reject-card').show();
                        $('#inst-s226-view-std-reject-reason').text(s.reject_reason || '—');
                    } else {
                        $('#inst-s226-view-std-reject-card').hide();
                    }

                    if (s.old_profile_img) {
                        $('#inst-s226-view-std-profile-link').attr('href', oldStuFileUrl(s.old_profile_img)).show();
                        $('#inst-s226-view-std-no-profile-doc').hide();
                    } else {
                        $('#inst-s226-view-std-profile-link').hide();
                        $('#inst-s226-view-std-no-profile-doc').show();
                    }
                    if (s.old_aadhaar_img) {
                        $('#inst-s226-view-std-aadhaar-link').attr('href', oldStuFileUrl(s.old_aadhaar_img)).show();
                        $('#inst-s226-view-std-no-aadhaar-doc').hide();
                    } else {
                        $('#inst-s226-view-std-aadhaar-link').hide();
                        $('#inst-s226-view-std-no-aadhaar-doc').show();
                    }

                    // Academic details (Class 10 / 12 / Professional) — same as old student modal.
                    // Docs are bare filenames in old_student/ (extracted from student.zip).
                    function fmtS226Acad(v) { return (v === null || v === undefined || v === '') ? '—' : v; }
                    function setS226AcademicDoc(linkSel, noSel, doc) {
                        if (doc) { $(linkSel).attr('href', oldStuFileUrl(doc)).show(); $(noSel).hide(); }
                        else { $(linkSel).hide(); $(noSel).show(); }
                    }
                    $('#inst-s226-view-std-ten-school').text(fmtS226Acad(s.old_class_tenschoolorinstitution));
                    $('#inst-s226-view-std-ten-board').text(fmtS226Acad(s.old_class_tenboardorcouncil));
                    $('#inst-s226-view-std-ten-fullmarks').text(fmtS226Acad(s.old_class_tenfullmarks));
                    $('#inst-s226-view-std-ten-obtained').text(fmtS226Acad(s.old_class_tenmarksobtained));
                    setS226AcademicDoc('#inst-s226-view-std-ten-doc-link', '#inst-s226-view-std-no-ten-doc', s.old_class_tensupporteddocument);
                    $('#inst-s226-view-std-tw-school').text(fmtS226Acad(s.old_class_twschoolinstitution));
                    $('#inst-s226-view-std-tw-board').text(fmtS226Acad(s.old_class_twboardorcouncil));
                    $('#inst-s226-view-std-tw-fullmarks').text(fmtS226Acad(s.old_class_twfullmarks));
                    $('#inst-s226-view-std-tw-obtained').text(fmtS226Acad(s.old_class_twmarksobtained));
                    setS226AcademicDoc('#inst-s226-view-std-tw-doc-link', '#inst-s226-view-std-no-tw-doc', s.old_class_twsupporteddocument);
                    $('#inst-s226-view-std-prof-institution').text(fmtS226Acad(s.old_class_professionalinstitution));
                    $('#inst-s226-view-std-prof-board').text(fmtS226Acad(s.old_class_professionalboard));
                    $('#inst-s226-view-std-prof-fullmarks').text(fmtS226Acad(s.old_class_professionalfullmarks));
                    $('#inst-s226-view-std-prof-obtained').text(fmtS226Acad(s.old_class_professionalmarksobtained));
                    setS226AcademicDoc('#inst-s226-view-std-prof-doc-link', '#inst-s226-view-std-no-prof-doc', s.old_class_professionalsupporteddocument);

                    // Category / disability blocks follow the same rule as the new
                    // student modal: "Unreversed" caste hides the category block
                    // entirely, and the disability block shows only for "Yes".
                    var s226Caste = String(s.old_caste || '').trim().toLowerCase();
                    var s226Challenged = String(s.old_physicallychallenged || '').trim().toLowerCase();
                    // Required AND uploaded — a missing file hides the whole block
                    // instead of printing "Not available".
                    var s226ShowCategory = s226Caste !== '' && s226Caste !== 'unreversed' && !!s.category_document;
                    var s226ShowDisability = s226Challenged === 'yes' && !!s.disability_document;
                    $('#inst-s226-view-std-category-doc-wrap').toggle(s226ShowCategory);
                    $('#inst-s226-view-std-disability-doc-wrap').toggle(s226ShowDisability);
                    if (s226Caste !== '' && s226Caste !== 'unreversed') {
                        setS226AcademicDoc('#inst-s226-view-std-category-doc-link', '#inst-s226-view-std-no-category-doc', s.category_document);
                    }
                    if (s226Challenged === 'yes') {
                        setS226AcademicDoc('#inst-s226-view-std-disability-doc-link', '#inst-s226-view-std-no-disability-doc', s.disability_document);
                    }

                    $('#inst-s226-student-modal-loading').hide();
                    $('#inst-s226-student-modal-body-content').show();
                } else {
                    $('#inst-s226-student-modal-loading').hide();
                    $('#inst-s226-student-modal-body-content').show();
                }
            }).fail(function() {
                $('#inst-s226-student-modal-loading').html('<div class="alert alert-danger fze text-center m-4">Failed to load student details.</div>');
            });
        });

        // ─── Edit 22-26 Application (Modal) ───────────────────────────────
        function loadInstS226EditCourses(dept, selectedCourse, thenLoadMonths) {
            if (!dept) {
                $('#inst-s226-edit-course').html('<option value="">Select Department First</option>');
                return;
            }
            $.ajax({
                url: "{{ route('institute-226-courses-fetch') }}",
                method: 'GET',
                data: { department: dept },
                success: function(response) {
                    var $sel = $('#inst-s226-edit-course');
                    $sel.empty().html('<option value="">Select Course</option>');
                    if (response.status == 200 && response.course) {
                        $.each(response.course, function(idx, val) {
                            var selected = val.course === selectedCourse ? ' selected' : '';
                            $sel.append('<option value="' + val.course + '"' + selected + '>' + val.course + '</option>');
                        });
                    }
                    if (thenLoadMonths) thenLoadMonths();
                }
            });
        }

        function loadInstS226EditMonths(selectedMonth) {
            var dept = $('#inst-s226-edit-department').val();
            var course = $('#inst-s226-edit-course').val();
            var session = $('#inst-s226-edit-session').val();
            var year = $('#inst-s226-edit-year').val();
            if (!dept || !course || !session) {
                $('#inst-s226-edit-batch').html('<option value="">Select Batch</option>');
                return;
            }
            $.ajax({
                url: "{{ route('institute-226-batch-months-fetch') }}",
                method: 'GET',
                data: { department: dept, course: course, session: session, year: year },
                success: function(response) {
                    var $sel = $('#inst-s226-edit-batch');
                    $sel.empty().html('<option value="">Select Batch</option>');
                    if (response.status == 200 && response.month) {
                        $.each(response.month, function(idx, val) {
                            var selected = String(val) === String(selectedMonth) ? ' selected' : '';
                            $sel.append('<option value="' + val + '"' + selected + '>' + val + '</option>');
                        });
                    }
                    instEnsureSelectOption('#inst-s226-edit-batch', selectedMonth);
                    $sel.val(selectedMonth || '');
                },
                error: function() {
                    $('#inst-s226-edit-batch').html('<option value="">Select Batch</option>');
                    instEnsureSelectOption('#inst-s226-edit-batch', selectedMonth);
                    $('#inst-s226-edit-batch').val(selectedMonth || '');
                }
            });
        }

        // Cascade: department → course → batch, session → year → batch.
        // Changing any parent blanks its dependents RIGHT AWAY (before the AJAX
        // refresh returns), so a submit can never carry the old course/batch
        // with a new parent — and an unselected dependent fails the required
        // check on save, exactly like the create form.
        $(document).on('change', '#inst-s226-edit-department', function() {
            $('#inst-s226-edit-course').html('<option value="">Select Course</option>');
            $('#inst-s226-edit-batch').html('<option value="">Select Batch</option>');
            loadInstS226EditCourses($(this).val(), '');
        });
        $(document).on('change', '#inst-s226-edit-course', function() {
            $('#inst-s226-edit-batch').html('<option value="">Select Batch</option>');
            loadInstS226EditMonths();
        });
        $(document).on('change', '#inst-s226-edit-session', function() {
            populateYearFromSessionSelect('#inst-s226-edit-session', '#inst-s226-edit-year');
            $('#inst-s226-edit-batch').html('<option value="">Select Batch</option>');
            loadInstS226EditMonths();
        });
        $(document).on('change', '#inst-s226-edit-year', function() {
            $('#inst-s226-edit-batch').html('<option value="">Select Batch</option>');
            loadInstS226EditMonths();
        });

        $(document).on('click', '.inst-s226-edit-std-btn', function() {
            var id = $(this).data('id');
            if (!id) {
                alert('Cannot edit: Student ID missing.');
                return;
            }
            $('#instS226StudentEditModal').modal('show');
            $('#inst-s226-edit-modal-body-content').hide();
            $('#inst-s226-edit-modal-loading').show();
            $('.edit-s226-student-result').html('');
            $('#inst-s226-edit-student-submit-btn').prop('disabled', false)
                .html('<i class="bi bi-check-lg me-1"></i> Save Changes');

            $.get('{{ route("institute-226-student-details", "") }}/' + id, function(response) {
                if (response.status === 200) {
                    var s = response.student;
                    $('#inst-s226-edit-student-id').val(s.id);
                    $('#inst-s226-edit-name').val(s.old_name || '');
                    $('#inst-s226-edit-fathername').val(s.old_fathername || '');
                    $('#inst-s226-edit-mothername').val(s.old_mothername || '');
                    $('#inst-s226-edit-mobile').val(s.old_mobile_number || '');
                    $('#inst-s226-edit-email').val(s.old_email || '');
                    $('#inst-s226-edit-aadhaar').val(s.old_aadhaar_no || '');
                    $('#inst-s226-edit-dob').val(response.dob_raw || '');
                    $('#inst-s226-edit-gender').val(s.old_gender || '');
                    $('#inst-s226-edit-caste').val(s.old_caste || '');
                    $('#inst-s226-edit-religion').val(s.old_religion || '');
                    $('#inst-s226-edit-blood').val(s.old_blood_grp || '');

                    var dept = s.old_course_department || '';
                    instEnsureSelectOption('#inst-s226-edit-department', dept);
                    $('#inst-s226-edit-department').val(dept);

                    instEnsureSelectOption('#inst-s226-edit-session', s.old_session);
                    $('#inst-s226-edit-session').val(s.old_session || '');
                    // Year mirrors the session, batch months follow course+session+year
                    populateYearFromSessionSelect('#inst-s226-edit-session', '#inst-s226-edit-year');
                    var s226EditYear = s.year || s.old_year || '';
                    instEnsureSelectOption('#inst-s226-edit-year', s226EditYear);
                    $('#inst-s226-edit-year').val(s226EditYear);
                    loadInstS226EditCourses(dept, s.old_course || '', function() {
                        instEnsureSelectOption('#inst-s226-edit-course', s.old_course);
                        $('#inst-s226-edit-course').val(s.old_course || '');
                        loadInstS226EditMonths(s.old_months || '');
                    });
                    $('#inst-s226-edit-nationality').val(s.old_nationality || '');
                    $('#inst-s226-edit-village').val(s.old_village || '');
                    $('#inst-s226-edit-post').val(s.old_post || '');
                    $('#inst-s226-edit-city').val(s.old_city || '');
                    $('#inst-s226-edit-district').val(s.old_district || '');
                    $('#inst-s226-edit-state').val(s.old_state || '');
                    $('#inst-s226-edit-zip').val(s.old_zip || '');

                    // Academic details (class 10 / 12 / professional)
                    $('#inst-s226-edit-ten-school').val(s.old_class_tenschoolorinstitution || '');
                    $('#inst-s226-edit-ten-board').val(s.old_class_tenboardorcouncil || '');
                    $('#inst-s226-edit-ten-fullmarks').val(s.old_class_tenfullmarks || '');
                    $('#inst-s226-edit-ten-obtained').val(s.old_class_tenmarksobtained || '');
                    $('#inst-s226-edit-tw-school').val(s.old_class_twschoolinstitution || '');
                    $('#inst-s226-edit-tw-board').val(s.old_class_twboardorcouncil || '');
                    $('#inst-s226-edit-tw-fullmarks').val(s.old_class_twfullmarks || '');
                    $('#inst-s226-edit-tw-obtained').val(s.old_class_twmarksobtained || '');
                    $('#inst-s226-edit-prof-institution').val(s.old_class_professionalinstitution || '');
                    $('#inst-s226-edit-prof-board').val(s.old_class_professionalboard || '');
                    $('#inst-s226-edit-prof-fullmarks').val(s.old_class_professionalfullmarks || '');
                    $('#inst-s226-edit-prof-obtained').val(s.old_class_professionalmarksobtained || '');

                    // Documents already on record — shown beside each input; an
                    // input only replaces its own file when a new one is picked.
                    instS226ShowCurrentDoc('#inst-s226-edit-current-profile', s.old_profile_img);
                    instS226ShowCurrentDoc('#inst-s226-edit-current-aadhaar', s.old_aadhaar_img);
                    instS226ShowCurrentDoc('#inst-s226-edit-current-ten-doc', s.old_class_tensupporteddocument);
                    instS226ShowCurrentDoc('#inst-s226-edit-current-tw-doc', s.old_class_twsupporteddocument);
                    instS226ShowCurrentDoc('#inst-s226-edit-current-prof-doc', s.old_class_professionalsupporteddocument);
                    // Remember the stored files so the academic checks below know a
                    // section does not have to be re-uploaded to be saved.
                    $('#inst-s226-edit-student-form').data('storedDocs', {
                        profile: s.old_profile_img || '',
                        aadhaar: s.old_aadhaar_img || '',
                        ten: s.old_class_tensupporteddocument || '',
                        tw: s.old_class_twsupporteddocument || '',
                        prof: s.old_class_professionalsupporteddocument || ''
                    });

                    var status = s.status || 'pending';
                    var badgeText = status === 'approved' ? 'Approved' : (status === 'rejected' || status === 'reject' ? 'Rejected' : 'Pending');
                    $('#inst-s226-edit-modal-subtitle').text((s.old_name || '') + ' — App #' + (s.application_no || '') + ' (' + badgeText + ')');

                    $('#inst-s226-edit-modal-loading').hide();
                    $('#inst-s226-edit-modal-body-content').show();
                } else {
                    alert('Could not load student details.');
                    $('#instS226StudentEditModal').modal('hide');
                }
            }).fail(function() {
                alert('Failed to load student details.');
                $('#instS226StudentEditModal').modal('hide');
            });
        });

        // ─── Save edited 22-26 application ────────────────────────────────
        $(document).on('submit', '#inst-s226-edit-student-form', function(e) {
            e.preventDefault();
            var btn = $('#inst-s226-edit-student-submit-btn');
            var $editResult = $('.edit-s226-student-result');
            var showEditError = function (msg) {
                $editResult.html('<div class="alert alert-danger alert-dismissible fade show fze" role="alert"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                if (typeof showLiveToast === 'function') showLiveToast('danger', 'Error', msg);
            };

            // ── Required fields — same rules the create form submits with ──
            // The dependent cascade fields (department → course → batch,
            // session → year → batch) are reset to empty when their parent
            // changes, so they must be re-picked before saving.
            var s226EditRequired = [
                { id: '#inst-s226-edit-department', label: 'Course Department' },
                { id: '#inst-s226-edit-course', label: 'Course' },
                { id: '#inst-s226-edit-session', label: 'Session' },
                { id: '#inst-s226-edit-year', label: 'Year' },
                { id: '#inst-s226-edit-batch', label: 'Batch Month' },
                { id: '#inst-s226-edit-email', label: 'Email' },
                { id: '#inst-s226-edit-gender', label: 'Gender' },
                { id: '#inst-s226-edit-caste', label: 'Caste' },
                { id: '#inst-s226-edit-religion', label: 'Religion' },
                { id: '#inst-s226-edit-blood', label: 'Blood Group' },
                { id: '#inst-s226-edit-nationality', label: 'Nationality' },
                { id: '#inst-s226-edit-dob', label: 'Date of Birth' },
                { id: '#inst-s226-edit-village', label: 'Village' },
                { id: '#inst-s226-edit-post', label: 'Post' },
                { id: '#inst-s226-edit-city', label: 'City' },
                { id: '#inst-s226-edit-district', label: 'District' },
                { id: '#inst-s226-edit-state', label: 'State' },
                { id: '#inst-s226-edit-zip', label: 'Zip Code' }
            ];
            for (var rq = 0; rq < s226EditRequired.length; rq++) {
                if (!($(s226EditRequired[rq].id).val() || '').trim()) {
                    showEditError(s226EditRequired[rq].label + ' is required!');
                    return;
                }
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($('#inst-s226-edit-email').val() || '')) {
                showEditError('Please enter a valid email address!');
                return;
            }
            if (!/^\d{6}$/.test($('#inst-s226-edit-zip').val() || '')) {
                showEditError('Zip code must be 6 digits long!');
                return;
            }

            // ── The same checks the admission (create) form runs ─────────────
            var s226EditNameRegex = /^[A-Za-z.'\s-]+$/;
            var s226EditNameFields = [
                { id: '#inst-s226-edit-name', label: 'Student Name' },
                { id: '#inst-s226-edit-fathername', label: "Father's Name" },
                { id: '#inst-s226-edit-mothername', label: "Mother's Name" }
            ];
            for (var nf = 0; nf < s226EditNameFields.length; nf++) {
                var nameVal = ($(s226EditNameFields[nf].id).val() || '').trim();
                if (!nameVal || !s226EditNameRegex.test(nameVal)) {
                    showEditError(s226EditNameFields[nf].label + ' is required and should contain only letters, spaces, dots, hyphens and apostrophes!');
                    return;
                }
            }
            if (!/^\d{10}$/.test($('#inst-s226-edit-mobile').val() || '')) {
                showEditError('Mobile number must be exactly 10 digits!');
                return;
            }
            if (!/^\d{12}$/.test($('#inst-s226-edit-aadhaar').val() || '')) {
                showEditError('Aadhaar number must be exactly 12 digits!');
                return;
            }
            var s226EditDobVal = $('#inst-s226-edit-dob').val();
            if (s226EditDobVal) {
                var s226EditDob = new Date(s226EditDobVal), s226EditToday = new Date();
                var s226EditAge = s226EditToday.getFullYear() - s226EditDob.getFullYear();
                var s226EditMonthDiff = s226EditToday.getMonth() - s226EditDob.getMonth();
                if (s226EditMonthDiff < 0 || (s226EditMonthDiff === 0 && s226EditToday.getDate() < s226EditDob.getDate())) {
                    s226EditAge--;
                }
                if (s226EditAge < 16) {
                    showEditError('Student must be at least 16 years old. Current age: ' + s226EditAge + ' years!');
                    return;
                }
            }

            // Academic sections — class 10th mandatory, 12th and professional
            // all-or-nothing. A document already on record counts as present, so
            // editing any field never forces a re-upload.
            var s226StoredDocs = $('#inst-s226-edit-student-form').data('storedDocs') || {};
            var s226EditSections = [
                { label: 'Class 10th', prefix: 'ten', stored: s226StoredDocs.ten, required: true,
                  fields: ['#inst-s226-edit-ten-school', '#inst-s226-edit-ten-board', '#inst-s226-edit-ten-fullmarks', '#inst-s226-edit-ten-obtained'],
                  doc: '#inst-s226-edit-ten-doc' },
                { label: 'Class 12th', prefix: 'tw', stored: s226StoredDocs.tw, required: false,
                  fields: ['#inst-s226-edit-tw-school', '#inst-s226-edit-tw-board', '#inst-s226-edit-tw-fullmarks', '#inst-s226-edit-tw-obtained'],
                  doc: '#inst-s226-edit-tw-doc' },
                { label: 'Graduation/Professional', prefix: 'prof', stored: s226StoredDocs.prof, required: false,
                  fields: ['#inst-s226-edit-prof-institution', '#inst-s226-edit-prof-board', '#inst-s226-edit-prof-fullmarks', '#inst-s226-edit-prof-obtained'],
                  doc: '#inst-s226-edit-prof-doc' }
            ];
            for (var sec = 0; sec < s226EditSections.length; sec++) {
                var section = s226EditSections[sec];
                var anyFieldFilled = section.fields.some(function (sel) { return ($(sel).val() || '').trim() !== ''; });
                var newDoc = $(section.doc)[0].files[0];
                var hasDoc = !!newDoc || !!section.stored;

                if (!anyFieldFilled && !hasDoc) {
                    if (section.required) {
                        showEditError(section.label + ' details are required. Please fill all Class 10th fields (school, board, full marks, marks obtained, document).');
                        return;
                    }
                    continue; // untouched optional section
                }

                var anyFieldEmpty = section.fields.some(function (sel) { return ($(sel).val() || '').trim() === ''; });
                if (anyFieldEmpty || !hasDoc) {
                    showEditError(section.label + ' details are incomplete. If you start filling this section, all fields are required.');
                    return;
                }
            }

            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

            $.ajax({
                url: "{{ route('institute-update-226-student') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        $('.edit-s226-student-result').html('<div class="alert alert-success alert-dismissible fade show fze" role="alert"><strong>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        setTimeout(function() {
                            $('#instS226StudentEditModal').modal('hide');
                            loadInstituteS226StudentApplications();
                        }, 1200);
                    } else {
                        $('.edit-s226-student-result').html('<div class="alert alert-danger alert-dismissible fade show fze" role="alert"><strong>' + (response.message || 'Update failed.') + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var errs = Object.values(xhr.responseJSON.errors).flat();
                        msg = errs.join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('.edit-s226-student-result').html('<div class="alert alert-danger alert-dismissible fade show fze" role="alert"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                }
            });
        });

        // ─── Cross-tab marks-entry refresh ────────────────────────────────
        // The marksheet edit pages open in a separate browser tab (target=_blank).
        // When the institute saves/sends marks there, that page writes to
        // localStorage, which fires a 'storage' event in THIS dashboard tab.
        // We then re-fetch the marks-entry / result tables so the live status
        // (saved / submitted / approved) shows up without a page reload or
        // clicking any tab. No polling — it only fires when marks actually change.
        var instMarksRefreshPending = false;

        function instRefreshMarksEntryTables() {
            if (document.hidden) return; // keep the flag; refresh when tab is visible again
            instMarksRefreshPending = false;
            loadInstituteOldMarksEntryTable();
            loadInstitute226MarksEntryTable();
            loadInstituteNewMarksEntryTable();
            loadInstituteOldResultTable();
            loadInstitute226ResultTable();
            loadInstituteNewResultTable();
            loadInstituteNewMarksheetReview();
            loadInstituteOldMarksheetReview();
        }

        window.addEventListener('storage', function(e) {
            if (e.key === 'instMarksUpdated') {
                instMarksRefreshPending = true;
                instRefreshMarksEntryTables();
            }
        });

        // Fallback: when the user closes the marks-entry tab and comes back to
        // this dashboard tab, refresh if a save happened in the meantime.
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden && instMarksRefreshPending) instRefreshMarksEntryTables();
        });
        window.addEventListener('focus', function() {
            if (instMarksRefreshPending) instRefreshMarksEntryTables();
        });

        // Shared table pager (10 rows per page) — renders Prev/Next controls
        // after a table and re-invokes the loader for the requested page.
        function renderTablePager(tbodySel, pg, onPage) {
            var $table = $(tbodySel).closest('.table-responsive');
            var $pager = $table.next('.fz-table-pager');
            if (!$pager.length) {
                $pager = $('<div class="fz-table-pager d-flex justify-content-between align-items-center fze mt-2"></div>');
                $table.after($pager);
            }
            if (!pg || !pg.total) { $pager.html(''); return; }
            if (pg.last_page <= 1) {
                $pager.html('<span class="text-muted fze">Total: ' + pg.total + '</span>');
                return;
            }
            var from = (pg.current_page - 1) * pg.per_page + 1;
            var to = Math.min(pg.current_page * pg.per_page, pg.total);
            $pager.html(
                '<span class="text-muted fze">Showing ' + from + '\u2013' + to + ' of ' + pg.total + '</span>' +
                '<div class="d-flex align-items-center">' +
                '<button class="btn btn-sm btn-outline-secondary fze me-1 fz-pg-prev" ' + (pg.current_page <= 1 ? 'disabled' : '') + '><i class="bi bi-chevron-left me-1"></i>Prev</button>' +
                '<span class="fze mx-2">Page ' + pg.current_page + ' of ' + pg.last_page + '</span>' +
                '<button class="btn btn-sm btn-outline-secondary fze fz-pg-next" ' + (pg.current_page >= pg.last_page ? 'disabled' : '') + '>Next<i class="bi bi-chevron-right ms-1"></i></button>' +
                '</div>'
            );
            $pager.find('.fz-pg-prev').off('click').on('click', function () { if (pg.current_page > 1) onPage(pg.current_page - 1); });
            $pager.find('.fz-pg-next').off('click').on('click', function () { if (pg.current_page < pg.last_page) onPage(pg.current_page + 1); });
        }

        // ═══════════════════════════════════════════════════════════
        // OLD STUDENT TRANSCRIPT (institute) — request / pending / approved
        // ═══════════════════════════════════════════════════════════
        var instOldTActiveTab = 'request';

        function instOldTMsg(selector, type, text) {
            $(selector).html('<div class="alert alert-' + type + ' alert-dismissible fade show fze py-2 mb-0"><strong>' + text + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
        }

        function instOldTRenderTab(tab, page) {
            page = page || 1;
            instOldTActiveTab = tab;
            var tbodyMap = { request: '#inst-old-t-request-tbody', pending: '#inst-old-t-pending-tbody', approved: '#inst-old-t-approved-tbody' };
            var emptyMap = { request: '#inst-old-t-request-empty', pending: '#inst-old-t-pending-empty', approved: '#inst-old-t-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="9" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();
            $.get('{{ route("institute-old-transcripts") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { instOldTRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (t, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (t.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (t.rejection_reason || '') + '">Rejected</span> ' +
                                '<small class="text-danger fze d-block">' + (t.rejection_reason || '') + '</small>';
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-old-t-retry" data-enrollment="' + t.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Waiting for admin approval</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (t.requested_at || '-') + '</td>' +
                            '<td class="fze">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else if (tab === 'pending') {
                        var pStatus, pAction;
                        if (t.status === 'submitted') {
                            pStatus = '<span class="badge bg-primary fze">Sent for approval</span>';
                            pAction = '<span class="text-muted fze">Waiting for admin</span>';
                        } else {
                            pStatus = '<span class="badge bg-info text-dark fze">Enter subject hours</span>';
                            pAction = '<button class="btn btn-sm btn-success fze inst-old-t-hours" data-id="' + t.id + '"><i class="bi bi-clock-history me-1"></i>Enter Hours</button>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="fze">' + pStatus + '</td>' +
                            '<td class="fze text-center">' + (t.amount !== null && t.amount !== undefined ? Number(t.amount).toFixed(2) : '-') + '</td>' +
                            '<td class="fze text-center">' + (t.hours_submitted_at || '-') + '</td>' +
                            '<td class="text-center">' + pAction + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="fze">' + (t.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (t.issue_date || '-') + '</td>' +
                            '<td class="text-center"><a href="{{ url("institute/old-transcript/view") }}/' + t.id + '" target="_blank" class="btn btn-sm btn-info fze"><i class="bi bi-eye me-1"></i>View</a></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        // Transcript sidebar tab opened → load request list
        $('#v-pills-old-transcript-tab').on('shown.bs.tab', function () {
            instOldTRenderTab('request');
        });
        $('button[data-bs-target="#inst-old-t-request-pane"]').on('shown.bs.tab', function () { instOldTRenderTab('request'); });
        $('button[data-bs-target="#inst-old-t-pending-pane"]').on('shown.bs.tab', function () { instOldTRenderTab('pending'); });
        $('button[data-bs-target="#inst-old-t-approved-pane"]').on('shown.bs.tab', function () { instOldTRenderTab('approved'); });

        // ═══════════════════════════════════════════════════════════════
        // DOCUMENT MODE PICKERS (Normal / Express) for all first-issue
        // request forms. Express fee 0 = express not offered for that doc.
        // ═══════════════════════════════════════════════════════════════
        var instModeFees = null;
        $.get('{{ route("institute-document-mode-fees") }}', { _t: Date.now() }, function (res) {
            if (res.status === 200) {
                instModeFees = res.data;
            }
        });

        function instModePickerHtml(section, docKey, radioName) {
            var fees = (instModeFees || {})[section] || {};
            // docKey arrives as the full endpoint key, e.g. 'transcript_new' —
            // the express pair is the same key + '_express' (transcript_new_express).
            var normal = Number(fees[docKey] || 0);
            var express = Number(fees[docKey + '_express'] || 0);
            var offered = express > 0;
            var html = '<div class="inst-mode-picker ms-1 mt-2 mb-1 d-flex align-items-center gap-3 flex-wrap">' +
                '<span class="fze text-muted main-font">Processing mode:</span>' +
                '<label class="fze main-font mb-0"><input class="form-check-input position-static me-2" type="radio" name="' + radioName + '" value="normal" checked> Normal' + (normal > 0 ? ' — Rs ' + normal.toFixed(2) : '') + '</label>' +
                '<label class="fze main-font mb-0' + (offered ? '' : ' text-muted') + '">';
            if (offered) {
                html += '<input class="form-check-input position-static me-2" type="radio" name="' + radioName + '" value="express"> Express — Rs ' + express.toFixed(2);
            } else {
                html += '<input class="form-check-input position-static me-2" type="radio" disabled> Express — not offered';
            }
            html += '</label></div>';
            return html;
        }

        // Inject a mode picker after each first-request enrollment input.
        // radioName must match the one read in the request handler.
        (function () {
            var pickers = [
                // [input id, section, doc key, radio name]
                ['#inst-old-t-enrollment',  'old', 'transcript_new', 'mode-old-transcript-new'],
                ['#inst-226-t-enrollment',  '226', 'transcript_new', 'mode-226-transcript-new'],
                ['#inst-226-l-enrollment',  '226', 'lor_new',        'mode-226-lor-new'],
                ['#inst-226-m-enrollment',  '226', 'moi_new',        'mode-226-moi-new'],
                ['#inst-226-mig-enrollment','226', 'migration_new',  'mode-226-migration-new'],
                ['#inst-226-c-enrollment',  '226', 'consolidated_new','mode-226-consolidated-new'],
                ['#inst-226-cert-provisional-enrollment',       '226', 'provisional_new',      'mode-226-cert-provisional-new'],
                ['#inst-226-cert-character-enrollment',         '226', 'character_new',        'mode-226-cert-character-new'],
                ['#inst-226-cert-bonafide-enrollment',          '226', 'bonafide_new',         'mode-226-cert-bonafide-new'],
                ['#inst-226-cert-transfer-enrollment',          '226', 'transfer_new',         'mode-226-cert-transfer-new'],
                ['#inst-226-cert-course-completion-enrollment', '226', 'course_completion_new','mode-226-cert-course-completion-new'],
                // Subject-wise attendance RECORD — same normal/express picker
                // as every other document, reading its own fee columns.
                ['#inst-226-a-enrollment',  '226', 'attendance_record_new_fee', 'mode-226-attendance-record-new'],
                ['#inst-new-t-enrollment',  'new', 'transcript_new', 'mode-new-transcript-new'],
                ['#inst-new-l-enrollment',  'new', 'lor_new',        'mode-new-lor-new'],
                ['#inst-new-m-enrollment',  'new', 'moi_new',        'mode-new-moi-new'],
                ['#inst-new-mg-enrollment', 'new', 'migration_new',  'mode-new-migration-new'],
                ['#inst-new-c-enrollment',  'new', 'consolidated_new','mode-new-consolidated-new'],
                ['#inst-new-cert-provisional-enrollment',       'new', 'provisional_new',      'mode-new-cert-provisional-new'],
                ['#inst-new-cert-character-enrollment',         'new', 'character_new',        'mode-new-cert-character-new'],
                ['#inst-new-cert-bonafide-enrollment',          'new', 'bonafide_new',         'mode-new-cert-bonafide-new'],
                ['#inst-new-cert-transfer-enrollment',          'new', 'transfer_new',         'mode-new-cert-transfer-new'],
                ['#inst-new-cert-course-completion-enrollment', 'new', 'course_completion_new','mode-new-cert-course-completion-new'],
                // New-student twin of the attendance record picker.
                ['#inst-new-a-enrollment',  'new', 'attendance_record_new_fee', 'mode-new-attendance-record-new'],
            ];
            function inject() {
                if (!instModeFees) { setTimeout(inject, 400); return; }
                pickers.forEach(function (p) {
                    var $input = $(p[0]);
                    if (!$input.length || $input.closest('.row, .d-flex').find('.inst-mode-picker').length) return;
                    var $row = $input.closest('.col-md-8, .col, div').first();
                    $row.after(instModePickerHtml(p[1], p[2], p[3]));
                });
            }
            $(inject);
        })();

        // Ask permission — creates the transcript request
        $('#inst-old-t-request-btn').on('click', function () {
            var btn = $(this);
            var enrollment = $('#inst-old-t-enrollment').val().trim();
            if (!enrollment) {
                instOldTMsg('.result-inst-old-t-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var mode = $('input[name="mode-old-transcript-new"]:checked').val() || 'normal';
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-old-transcript-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment, mode: mode }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Ask Permission');
                $('#inst-old-t-enrollment').val('');
                instOldTMsg('.result-inst-old-t-request', 'success', res.message || 'Request sent.');
                instOldTRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Ask Permission');
                instOldTMsg('.result-inst-old-t-request', 'danger', msg);
            });
        });

        // Retry a rejected request
        $(document).on('click', '.inst-old-t-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            var mode = $(this).data('mode') || 'normal';
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-old-transcript-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment, mode: mode }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instOldTMsg('.result-inst-old-t-request', 'success', res.message || 'Request sent.');
                instOldTRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instOldTMsg('.result-inst-old-t-request', 'danger', msg);
            });
        });

        // Open the hours-entry modal for a pending transcript
        function instOldTLoadHoursModal(id) {
            $('#inst-old-t-hours-id').val(id);
            $('.result-inst-old-t-hours').html('');
            $('#inst-old-t-hours-body').html('<p class="text-center text-muted fze py-3"><i class="bi bi-hourglass-split me-2"></i>Loading subjects...</p>');
            $('#inst-old-t-save-hours-btn').prop('disabled', true);
            $('#inst-old-t-send-btn').prop('disabled', true);
            new bootstrap.Modal(document.getElementById('instOldTHoursModal')).show();

            $.get('{{ url("institute/old-transcript/subjects") }}/' + id, { _t: Date.now() }, function (res) {
                var data = res.data;
                $('#inst-old-t-hours-info').html('<strong>' + data.student_name + '</strong> — ' + data.enrollment_no + ' &nbsp;|&nbsp; ' + data.course +
                    (data.rejection_reason ? ' &nbsp;<span class="text-danger">Note: ' + data.rejection_reason + '</span>' : ''));
                var body = '';
                data.years.forEach(function (yr) {
                    body += '<h6 class="main-font fw-bold fze mt-3" style="background-color:#f9f0c9; padding:5px;">' + yr.year + '</h6>';
                    body += '<div class="table-responsive"><table class="table table-bordered table-sm mb-2">' +
                        '<thead><tr>' +
                        '<th class="fze">Subject Code</th>' +
                        '<th class="fze">Subject</th>' +
                        '<th class="fze text-center">Max Marks (TH/PR)</th>' +
                        '<th class="fze text-center">Obtained (TH/PR)</th>' +
                        '<th class="fze text-center">Grade</th>' +
                        '<th class="fze text-center">Course Hours (TH/PR)</th>' +
                        '<th class="fze text-center">Theory Hours</th>' +
                        '<th class="fze text-center">Practical Hours</th>' +
                        '</tr></thead><tbody>';
                    yr.rows.forEach(function (r) {
                        var maxT = r.theory_max_marks != null ? r.theory_max_marks : 0;
                        var maxP = r.practical_max_marks != null ? r.practical_max_marks : 0;
                        var obtT = r.theory_marks != null ? r.theory_marks : 0;
                        var obtP = r.practical_marks != null ? r.practical_marks : 0;
                        var thVal = r.theory_hours != null ? r.theory_hours : '';
                        var phVal = r.practical_hours != null ? r.practical_hours : '';
                        var cth = r.course_theory_hours != null ? parseInt(r.course_theory_hours, 10) : null;
                        var cph = r.course_practical_hours != null ? parseInt(r.course_practical_hours, 10) : null;
                        var chTxt = (cth != null ? cth : '-') + ' / ' + (cph != null ? cph : '-');
                        var thAttrs = 'type="number" min="0" class="form-control form-control-sm fze text-center inst-old-t-th" data-sid="' + r.subject_id + '" value="' + thVal + '"';
                        var phAttrs = 'type="number" min="0" class="form-control form-control-sm fze text-center inst-old-t-ph" data-sid="' + r.subject_id + '" value="' + phVal + '"';
                        if (cth != null) thAttrs += ' max="' + cth + '"';
                        if (cph != null) phAttrs += ' max="' + cph + '"';
                        if (!data.editable) { thAttrs += ' disabled'; phAttrs += ' disabled'; }
                        body += '<tr>' +
                            '<td class="fze">' + (r.subject_code || '-') + '</td>' +
                            '<td class="fze">' + r.subject_name + '</td>' +
                            '<td class="fze text-center">' + maxT + ' / ' + maxP + '</td>' +
                            '<td class="fze text-center">' + obtT + ' / ' + obtP + '</td>' +
                            '<td class="fze text-center">' + (r.grade || '-') + '</td>' +
                            '<td class="fze text-center fw-bold">' + chTxt + '</td>' +
                            '<td class="text-center"><input ' + thAttrs + '></td>' +
                            '<td class="text-center"><input ' + phAttrs + '></td>' +
                            '</tr>';
                    });
                    body += '</tbody></table></div>';
                });
                if (!data.years.length) body = '<p class="text-muted fze">No approved-year subjects found for this student.</p>';
                $('#inst-old-t-hours-body').html(body);
                if (data.editable) {
                    $('#inst-old-t-hours-info').append(' <span class="badge bg-secondary fze">Course hours are shown from the syllabus — entered hours cannot exceed them.</span>');
                }
                if (!data.editable) {
                    $('#inst-old-t-save-hours-btn').prop('disabled', true);
                    $('#inst-old-t-send-btn').prop('disabled', true);
                    $('#inst-old-t-hours-info').append(' &nbsp;<span class="badge bg-primary fze">Sent for approval — read only</span>');
                } else {
                    $('#inst-old-t-save-hours-btn').prop('disabled', false);
                    $('#inst-old-t-send-btn').prop('disabled', false);
                }
                // Empty fields start as invalid — send stays disabled until all filled.
                instOldTRefreshHoursState();
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load subjects.';
                $('#inst-old-t-hours-body').html('<div class="alert alert-danger fze py-2">' + msg + '</div>');
            });
        }

        // Frontend validation for the hours modal: returns the first error
        // message ('' when every subject is filled and within course hours).
        function instOldTHoursError() {
            var err = '';
            var hasEmpty = false;
            $('#inst-old-t-hours-body tr').each(function () {
                var $tr = $(this);
                var $th = $tr.find('.inst-old-t-th');
                var $ph = $tr.find('.inst-old-t-ph');
                if (!$th.length || $th.prop('disabled')) return;
                var name = $tr.find('td').eq(1).text().trim();
                var thVal = $th.val();
                var phVal = $ph.val();
                if (thVal === '' || phVal === '') hasEmpty = true;
                var thMax = parseFloat($th.attr('max'));
                var phMax = parseFloat($ph.attr('max'));
                if (!err && thVal !== '' && !isNaN(thMax) && parseFloat(thVal) > thMax) {
                    err = 'Theory hours for ' + name + ' cannot exceed the course hours (' + thMax + ').';
                }
                if (!err && phVal !== '' && !isNaN(phMax) && parseFloat(phVal) > phMax) {
                    err = 'Practical hours for ' + name + ' cannot exceed the course hours (' + phMax + ').';
                }
            });
            if (!err && hasEmpty) err = 'Please fill theory and practical hours for every subject.';
            return err;
        }

        // Red-highlight exceeding inputs + keep the send button disabled while
        // any validation error exists (re-enables as soon as inputs are fixed).
        function instOldTRefreshHoursState() {
            var $first = $('#inst-old-t-hours-body .inst-old-t-th').first();
            var editable = $first.length && !$first.prop('disabled');
            $('#inst-old-t-hours-body .inst-old-t-th, #inst-old-t-hours-body .inst-old-t-ph').each(function () {
                var max = parseFloat($(this).attr('max'));
                var over = !isNaN(max) && $(this).val() !== '' && parseFloat($(this).val()) > max;
                $(this).toggleClass('is-invalid', over);
            });
            if (editable) {
                $('#inst-old-t-send-btn').prop('disabled', instOldTHoursError() !== '');
            }
        }

        $(document).on('input', '.inst-old-t-th, .inst-old-t-ph', function () {
            instOldTRefreshHoursState();
        });

        $(document).on('click', '.inst-old-t-hours', function () {
            instOldTLoadHoursModal($(this).data('id'));
        });

        function instOldTCollectHours() {
            var id = $('#inst-old-t-hours-id').val();
            var subjects = [];
            $('#inst-old-t-hours-body .inst-old-t-th').each(function () {
                var sid = $(this).data('sid');
                var ph = $(this).closest('tr').find('.inst-old-t-ph').val();
                subjects.push({ subject_id: sid, theory_hours: $(this).val(), practical_hours: ph });
            });
            return { transcript_id: id, subjects: subjects };
        }

        function instOldTSaveHours(cb, cbErr) {
            var payload = instOldTCollectHours();
            if (!payload.subjects.length) {
                instOldTMsg('.result-inst-old-t-hours', 'danger', 'No subjects to save.');
                return;
            }
            var invalid = payload.subjects.some(function (s) { return s.theory_hours === '' || s.practical_hours === ''; });
            if (invalid) {
                instOldTMsg('.result-inst-old-t-hours', 'danger', 'Please fill theory and practical hours for every subject.');
                instOldTRefreshHoursState(); // keep the send button disabled until fixed
                if (cbErr) cbErr();
                return;
            }
            // Client-side course-hour ceiling check.
            var overMsg = instOldTHoursError();
            if (overMsg) {
                instOldTMsg('.result-inst-old-t-hours', 'danger', overMsg);
                instOldTRefreshHoursState();
                if (cbErr) cbErr();
                return;
            }
            $.post('{{ route("institute-old-transcript-hours") }}', $.extend({ _token: '{{ csrf_token() }}' }, payload), function (res) {
                instOldTMsg('.result-inst-old-t-hours', 'success', res.message || 'Hours saved.');
                if (cb) cb();
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed.';
                instOldTMsg('.result-inst-old-t-hours', 'danger', msg);
                if (cbErr) cbErr();
            });
        }

        $('#inst-old-t-save-hours-btn').on('click', function () {
            instOldTSaveHours(null, null);
        });

        $('#inst-old-t-send-btn').on('click', function () {
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            instOldTSaveHours(function () {
                var id = $('#inst-old-t-hours-id').val();
                $.post('{{ route("institute-old-transcript-submit") }}', { _token: '{{ csrf_token() }}', transcript_id: id }, function (res) {
                    instOldTMsg('.result-inst-old-t-hours', 'success', res.message || 'Sent for approval.');
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                    bootstrap.Modal.getInstance(document.getElementById('instOldTHoursModal')).hide();
                    instOldTRenderTab('pending');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Submit failed.';
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                    instOldTMsg('.result-inst-old-t-hours', 'danger', msg);
                });
            }, function () {
                // Restore the label; stay disabled while a validation error exists.
                btn.html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                btn.prop('disabled', instOldTHoursError() !== '');
            });
        });

        // ═══════════════════════════════════════════════════════════
        // OLD STUDENT DUPLICATE DOCUMENT (institute)
        // ═══════════════════════════════════════════════════════════
        var instOldDupEnrollment = '';

        function instOldDMsg(sel, type, msg) {
            var icon = type === 'success' ? 'bi-check-circle' : (type === 'warning' ? 'bi-exclamation-triangle' : 'bi-x-circle');
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-2"><i class="bi ' + icon + ' me-2"></i>' + msg + '</div>');
        }

        $('#inst-old-d-check-btn').on('click', function () {
            var enroll = $('#inst-old-d-enrollment').val().trim();
            instOldDMsg('.result-inst-old-d-lookup', 'warning', '');
            if (!enroll) {
                instOldDMsg('.result-inst-old-d-lookup', 'danger', 'Please enter an enrollment number.');
                return;
            }
            $('#inst-old-d-docs-wrap').hide();
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Checking...');
            $.get('{{ route("institute-old-duplicate-lookup") }}', { enrollment_no: enroll, _t: Date.now() }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i>Check Eligibility');
                instOldDMsg('.result-inst-old-d-lookup', '', '');
                if (res.status !== 200) {
                    instOldDMsg('.result-inst-old-d-lookup', 'danger', res.message || 'Lookup failed.');
                    return;
                }
                var d = res.data;
                instOldDEnrollment = d.enrollment_no;
                var list = '';
                (d.options || []).forEach(function (opt) {
                    var genTxt = opt.generated > 0 ? '<small class="text-muted fze d-block mt-1">Duplicate generated ' + opt.generated + ' time' + (opt.generated > 1 ? 's' : '') + ' so far.</small>' : '';
                    // Normal + Express fee pair shown beside EVERY document — the
                    // institute must pick one mode per selected document.
                    var feeNormal = Number(opt.fee || 0);
                    var feeExpress = Number(opt.fee_express || 0);
                    var expressOffered = feeExpress > 0;
                    var modeHtml = '';
                    if (opt.enabled) {
                        modeHtml =
                            '<div class="inst-d-mode-group d-flex flex-wrap align-items-center gap-3 mt-2 ps-1" data-type="' + opt.type + '">' +
                            '<label class="fze mb-0"><input class="form-check-input position-static me-2 inst-d-mode" type="radio" name="mode-old-' + opt.type + '" value="normal" data-type="' + opt.type + '" checked> Normal — Rs ' + feeNormal.toFixed(2) + '</label>' +
                            '<label class="fze mb-0' + (expressOffered ? '' : ' text-muted') + '">';
                        if (expressOffered) {
                            modeHtml += '<input class="form-check-input position-static me-2 inst-d-mode" type="radio" name="mode-old-' + opt.type + '" value="express" data-type="' + opt.type + '"> Express — Rs ' + feeExpress.toFixed(2);
                        } else {
                            modeHtml += '<input class="form-check-input position-static me-2" type="radio" disabled> Express — not offered';
                        }
                        modeHtml += '</label></div>';
                    }
                    if (opt.type === 'marksheet' && opt.enabled && (opt.semesters || []).length) {
                        // One selectable row PER semester marksheet — no parent checkbox.
                        // Mode applies to ALL selected semester copies.
                        list += '<div class="border rounded p-2 mb-2 bg-light">' +
                            '<div class="d-flex align-items-start justify-content-between">' +
                            '<label class="form-check-label fze main-font mb-0"><b>Marksheet</b></label>' +
                            '<small class="fze">Rs ' + feeNormal.toFixed(2) + ' / Rs ' + feeExpress.toFixed(2) + ' (N/E) per marksheet — ' +
                            '<a href="javascript:void(0)" class="inst-old-d-sem-all">Select all</a> / ' +
                            '<a href="javascript:void(0)" class="inst-old-d-sem-none">Clear</a>' +
                            '</small>' +
                            '</div>';
                        if (genTxt) { list += genTxt; }
                        opt.semesters.forEach(function (s) {
                            list += '<div class="form-check border-top pt-2 mt-2">' +
                                '<label class="form-check-label fze d-flex justify-content-between align-items-center">' +
                                '<span><input class="form-check-input position-static me-2 inst-old-d-chk" type="checkbox" data-type="marksheet" data-fee="' + feeNormal + '" data-fee-express="' + feeExpress + '" data-copies="1" data-sem-id="' + s.id + '">' +
                                (s.label || ('Semester #' + s.id)) + '</span>' +
                                '<small class="fze text-muted">N Rs ' + feeNormal.toFixed(2) + ' / E Rs ' + feeExpress.toFixed(2) + '</small>' +
                                '</label></div>';
                        });
                        list += modeHtml;
                        list += '</div>';
                        return;
                    }
                    var check = opt.enabled
                        ? '<input class="form-check-input position-static me-2 inst-old-d-chk" type="checkbox" data-type="' + opt.type + '" data-fee="' + feeNormal + '" data-fee-express="' + feeExpress + '" data-copies="' + (opt.copies || 1) + '" data-label="' + opt.label + '">'
                        : '<input class="form-check-input me-2" type="checkbox" disabled>';
                    var helper = opt.enabled
                        ? 'Normal Rs ' + feeNormal.toFixed(2) + (expressOffered ? ' / Express Rs ' + feeExpress.toFixed(2) : '')
                        : '<span class="text-danger">' + (opt.reason || 'Not eligible') + '</span>';
                    list += '<div class="form-check border rounded p-2 mb-2 bg-light">' +
                        '<div class="d-flex align-items-start justify-content-between">' +
                        '<label class="form-check-label fze main-font">' + check + '<b>' + opt.label + '</b>' + genTxt + '</label>' +
                        '<small class="fze">' + helper + '</small>' +
                        '</div>' + modeHtml +
                        '</div>';
                });
                $('#inst-old-d-docs-list').html(list);
                $(document).off('change.dupdoc').on('change.dupdoc', '.inst-old-d-chk, .inst-d-mode', instOldDTotal);
                $('.inst-old-d-sem-all').off('click').on('click', function () { $('.inst-old-d-chk[data-type="marksheet"]').prop('checked', true); instOldDTotal(); });
                $('.inst-old-d-sem-none').off('click').on('click', function () { $('.inst-old-d-chk[data-type="marksheet"]').prop('checked', false); instOldDTotal(); });
                $('.result-inst-old-d-lookup').html('<div class="alert alert-success fze py-2 mb-2"><i class="bi bi-check-circle me-2"></i>Student: <b>' + (d.student_name || '') + '</b> (' + d.enrollment_no + ') — Course: <b>' + (d.course || '') + '</b></div>');
                $('#inst-old-d-docs-wrap').show();
                $('#inst-old-d-total').text('Rs 0.00');
                $('.result-inst-old-d-apply').html('');
            }).fail(function (xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i>Check Eligibility');
                instOldDMsg('.result-inst-old-d-lookup', 'danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Lookup failed.');
            });
        });

        function instOldDTotal() {
            var total = 0;
            $('.inst-old-d-chk:checked').each(function () {
                var express = $('.inst-d-mode[data-type="' + $(this).data('type') + '"][value="express"]').is(':checked');
                var fee = express ? Number($(this).data('fee-express') || 0) : Number($(this).data('fee') || 0);
                total += fee * Number($(this).data('copies'));
            });
            $('#inst-old-d-total').text('Rs ' + total.toFixed(2));
        }

        $('#inst-old-d-apply-btn').on('click', function () {
            var docTypes = [];
            var semIds = [];
            var modes = {};
            $('.inst-old-d-chk:checked').each(function () {
                var type = $(this).data('type');
                docTypes.push(type);
                if (type === 'marksheet') { semIds.push(String($(this).data('sem-id'))); }
                // Mode chosen per document (Normal default) — one value per type.
                var m = $('.inst-d-mode[data-type="' + type + '"]:checked').val() || 'normal';
                modes[type] = m;
            });
            docTypes = docTypes.filter(function (v, i, a) { return a.indexOf(v) === i; });
            if (!docTypes.length) {
                instOldDMsg('.result-inst-old-d-apply', 'danger', 'Select at least one document to request a duplicate of.');
                return;
            }
            var payload = { _token: '{{ csrf_token() }}', enrollment_no: instOldDEnrollment, doc_types: docTypes, modes: modes };
            if (semIds.length) {
                payload.marksheet_ids = semIds;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Applying...');
            $.post('{{ route("institute-old-duplicate-apply") }}', payload, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Apply for Duplicate');
                instOldDMsg('.result-inst-old-d-apply', 'success', res.message || 'Application submitted.');
                $('#inst-old-d-docs-wrap').hide();
                $('#inst-old-d-enrollment').val('');
                loadInstOldDuplicates('request');
            }).fail(function (xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Apply for Duplicate');
                instOldDMsg('.result-inst-old-d-apply', 'danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Apply failed.');
            });
        });

        function loadInstOldDuplicates(tab, page) {
            page = page || 1;
            var tbody = tab === 'approved' ? '#inst-old-d-app-tbody' : '#inst-old-d-req-tbody';
            var empty = tab === 'approved' ? '#inst-old-d-app-empty' : '#inst-old-d-req-empty';
            $(tbody).html('<tr><td colspan="9" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(empty).hide();
            $.get('{{ route("institute-old-duplicates") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbody, pg, function (p) { loadInstOldDuplicates(tab, p); });
                if (!rows.length) {
                    $(tbody).html('');
                    $(empty).show();
                    return;
                }
                var html = '';
                rows.forEach(function (a, i) {
                    var sr = srBase + i + 1;
                    var badges = (a.documents || []).map(function (d) {
                        return '<span class="badge ' + (d.mode === 'express' ? 'bg-warning text-dark' : 'bg-secondary') + ' fze me-1">' + d.label + (d.mode === 'express' ? ' — Express' : ' — Normal') + '</span>';
                    }).join('');
                    if (tab === 'approved') {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + a.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (a.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (a.course || '-') + '</td>' +
                            '<td class="fze">' + badges + '</td>' +
                            '<td class="fze text-center">' + (a.documents && a.documents[0] && a.documents[0].document_serial_no ? a.documents[0].document_serial_no : '-') + '</td>' +
                            '<td class="fze text-center">' + (a.documents && a.documents[0] && a.documents[0].date_of_issue ? a.documents[0].date_of_issue : '-') + '</td>' +
                            '<td class="text-center"><span class="badge bg-success fze"><i class="bi bi-check-circle me-1"></i>Approved</span></td></tr>';
                    } else {
                        var statusBadge = a.status === 'rejected'
                            ? '<span class="badge bg-danger fze">Rejected</span>'
                            : '<span class="badge bg-warning text-dark fze">Waiting for admin</span>';
                        var reasonLine = a.status === 'rejected' && a.rejection_reason
                            ? '<div class="text-danger fze mt-1" style="max-width:260px;"><i class="bi bi-x-circle me-1"></i>' + a.rejection_reason + '</div>'
                            : '';
                        // Request Again — re-apply the SAME document set; the apply
                        // endpoint revalidates eligibility and (22-26) revives the
                        // same rejected application row.
                        var retryTypes = [];
                        var retryMarksheetIds = [];
                        (a.documents || []).forEach(function (d) {
                            if (retryTypes.indexOf(d.doc_type) === -1) { retryTypes.push(d.doc_type); }
                            if (d.doc_type === 'marksheet' && d.source_id) { retryMarksheetIds.push(String(d.source_id)); }
                        });
                        var retryBtn = a.status === 'rejected'
                            ? '<button type="button" class="btn btn-sm btn-outline-warning fze mt-1 inst-old-dup-retry" data-enroll="' + a.enrollment_no + '" data-types=\'' + JSON.stringify(retryTypes) + '\' data-msids=\'' + JSON.stringify(retryMarksheetIds) + '\'><i class="bi bi-arrow-clockwise me-1"></i>Request Again</button>'
                            : '';
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + a.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (a.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (a.course || '-') + '</td>' +
                            '<td class="fze">' + badges + '</td>' +
                            '<td class="fze text-center">' + (a.total_amount !== null && a.total_amount !== undefined ? 'Rs ' + Number(a.total_amount).toFixed(2) : '-') + '</td>' +
                            '<td class="fze text-center">' + statusBadge + reasonLine + '</td>' +
                            '<td class="fze text-center">' + (a.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + (retryBtn || '<span class="badge bg-secondary fze">Pending with admin</span>') + '</td></tr>';
                    }
                });
                $(tbody).html(html);
                $(empty).hide();
            }).fail(function () {
                $(tbody).html('');
                $(empty).show();
            });
        }

        $('#v-pills-old-duplicate-tab').on('shown.bs.tab', function () {
            loadInstOldDuplicates('request');
            loadInstOldDuplicates('approved');
        });
        $('button[data-bs-target="#inst-old-d-req-pane"]').on('shown.bs.tab', function () { loadInstOldDuplicates('request'); });
        $('button[data-bs-target="#inst-old-d-app-pane"]').on('shown.bs.tab', function () { loadInstOldDuplicates('approved'); });

        // ═════════════════════════════════════════════════════════
        // STUDENT 22-26 TRANSCRIPT (institute) — request / pending / approved
        // Same flow as old students; course hours come from the 22-26 syllabus.
        // ═════════════════════════════════════════════════════════
        var inst226TActiveTab = 'request';

        function inst226TMsg(sel, type, msg) {
            var icon = type === 'success' ? 'bi-check-circle' : (type === 'warning' ? 'bi-exclamation-triangle' : 'bi-x-circle');
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-2"><i class="bi ' + icon + ' me-2"></i>' + msg + '</div>');
        }

        function inst226TRenderTab(tab, page) {
            page = page || 1;
            inst226TActiveTab = tab;
            var tbodyMap = { request: '#inst-226-t-request-tbody', pending: '#inst-226-t-pending-tbody', approved: '#inst-226-t-approved-tbody' };
            var emptyMap = { request: '#inst-226-t-request-empty', pending: '#inst-226-t-pending-empty', approved: '#inst-226-t-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();
            $.get('{{ route("institute-226-transcripts") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { inst226TRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (t, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusBadge, actionHtml = '—';
                        if (t.status === 'rejected') {
                            statusBadge = '<span class="badge bg-danger fze" title="' + (t.rejection_reason || '') + '">Rejected</span> ' +
                                '<small class="text-danger fze d-block">' + (t.rejection_reason || '') + '</small>';
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-226-t-retry" data-enrollment="' + t.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusBadge = '<span class="badge bg-warning text-dark fze">Waiting for admin approval</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (t.requested_at || '-') + '</td>' +
                            '<td class="fze">' + statusBadge + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else if (tab === 'pending') {
                        var isSubmitted = t.status === 'submitted';
                        var pStatus, pAction;
                        if (isSubmitted) {
                            pStatus = '<span class="badge bg-primary fze">Sent for approval</span>' +
                                (t.rejection_reason ? ' <small class="text-danger fze d-block">' + t.rejection_reason + '</small>' : '');
                            pAction = '<span class="text-muted fze">Waiting for admin</span>';
                        } else {
                            pStatus = '<span class="badge bg-info text-dark fze">Enter subject hours</span>' +
                                (t.rejection_reason ? ' <small class="text-danger fze d-block">Admin: ' + t.rejection_reason + '</small>' : '');
                            pAction = '<button class="btn btn-sm btn-success fze inst-226-t-hours" data-id="' + t.id + '"><i class="bi bi-clock-history me-1"></i>Enter Hours</button>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="text-center">' + pStatus + '</td>' +
                            '<td class="fze text-center">' + (t.amount !== null && t.amount !== undefined ? Number(t.amount).toFixed(2) : '-') + '</td>' +
                            '<td class="fze text-center">' + (t.hours_submitted_at || '-') + '</td>' +
                            '<td class="text-center">' + pAction + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="fze">' + (t.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (t.issue_date || '-') + '</td>' +
                            '<td class="text-center"><a href="{{ url("institute/226-transcript/view") }}/' + t.id + '" target="_blank" class="btn btn-sm btn-info fze"><i class="bi bi-eye me-1"></i>View</a></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $('#v-pills-student-226-transcript-tab').on('shown.bs.tab', function () {
            inst226TRenderTab('request');
        });
        $('button[data-bs-target="#inst-226-t-request-pane"]').on('shown.bs.tab', function () { inst226TRenderTab('request'); });
        $('button[data-bs-target="#inst-226-t-pending-pane"]').on('shown.bs.tab', function () { inst226TRenderTab('pending'); });
        $('button[data-bs-target="#inst-226-t-approved-pane"]').on('shown.bs.tab', function () { inst226TRenderTab('approved'); });

        // Retry a rejected 22-26 transcript request — revives the SAME row
        $(document).on('click', '.inst-226-t-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-transcript-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226TMsg('.result-inst-226-t-request', 'success', res.message || 'Request re-sent.');
                inst226TRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226TMsg('.result-inst-226-t-request', 'danger', msg);
            });
        });

        // Send transcript request to admin
        $('#inst-226-t-request-btn').on('click', function () {
            var enroll = $('#inst-226-t-enrollment').val().trim();
            if (!enroll) {
                inst226TMsg('.result-inst-226-t-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var mode = $('input[name="mode-226-transcript-new"]:checked').val() || 'normal';
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-transcript-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: mode }, function (res) {
                inst226TMsg('.result-inst-226-t-request', 'success', res.message || 'Request sent.');
                $('#inst-226-t-enrollment').val('');
                inst226TRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                inst226TMsg('.result-inst-226-t-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // Open the hours-entry modal for a pending 22-26 transcript
        function inst226TLoadHoursModal(id) {
            $('#inst-226-t-hours-id').val(id);
            $('.result-inst-226-t-hours').html('');
            $('#inst-226-t-hours-body').html('<p class="text-center text-muted fze py-3"><i class="bi bi-hourglass-split me-2"></i>Loading subjects...</p>');
            $('#inst-226-t-save-hours-btn').prop('disabled', true);
            $('#inst-226-t-send-btn').prop('disabled', true);
            new bootstrap.Modal(document.getElementById('inst226THoursModal')).show();

            $.get('{{ url("institute/226-transcript/subjects") }}/' + id, { _t: Date.now() }, function (res) {
                var data = res.data;
                $('#inst-226-t-hours-info').html('<strong>' + data.student_name + '</strong> — ' + data.enrollment_no + ' &nbsp;|&nbsp; ' + data.course +
                    (data.rejection_reason ? ' &nbsp;<span class="text-danger">Note: ' + data.rejection_reason + '</span>' : ''));
                var body = '';
                data.years.forEach(function (yr) {
                    body += '<h6 class="main-font fw-bold fze mt-3" style="background-color:#f9f0c9; padding:5px;">' + yr.year + '</h6>';
                    body += '<div class="table-responsive"><table class="table table-bordered table-sm mb-2">' +
                        '<thead><tr>' +
                        '<th class="fze">Subject Code</th>' +
                        '<th class="fze">Subject</th>' +
                        '<th class="fze text-center">Max Marks (TH/PR)</th>' +
                        '<th class="fze text-center">Obtained (TH/PR)</th>' +
                        '<th class="fze text-center">Grade</th>' +
                        '<th class="fze text-center">Course Hours (TH/PR)</th>' +
                        '<th class="fze text-center">Theory Hours</th>' +
                        '<th class="fze text-center">Practical Hours</th>' +
                        '</tr></thead><tbody>';
                    yr.rows.forEach(function (r) {
                        var thVal = r.theory_hours != null ? r.theory_hours : '';
                        var phVal = r.practical_hours != null ? r.practical_hours : '';
                        var cth = r.course_theory_hours != null ? parseInt(r.course_theory_hours, 10) : null;
                        var cph = r.course_practical_hours != null ? parseInt(r.course_practical_hours, 10) : null;
                        var chTxt = (cth != null ? cth : '-') + ' / ' + (cph != null ? cph : '-');
                        var thAttrs = 'type="number" min="0" class="form-control form-control-sm fze text-center inst-226-t-th" data-sid="' + r.subject_id + '" value="' + thVal + '"';
                        var phAttrs = 'type="number" min="0" class="form-control form-control-sm fze text-center inst-226-t-ph" data-sid="' + r.subject_id + '" value="' + phVal + '"';
                        if (cth != null) thAttrs += ' max="' + cth + '"';
                        if (cph != null) phAttrs += ' max="' + cph + '"';
                        if (!data.editable) { thAttrs += ' disabled'; phAttrs += ' disabled'; }
                        body += '<tr>' +
                            '<td class="fze">' + (r.subject_code || '-') + '</td>' +
                            '<td class="fze">' + r.subject_name + '</td>' +
                            '<td class="fze text-center">' + (r.theory_max_marks || 0) + ' / ' + (r.practical_max_marks || 0) + '</td>' +
                            '<td class="fze text-center">' + (r.theory_marks || 0) + ' / ' + (r.practical_marks || 0) + '</td>' +
                            '<td class="fze text-center">' + (r.grade || '-') + '</td>' +
                            '<td class="fze text-center fw-bold">' + chTxt + '</td>' +
                            '<td class="text-center"><input ' + thAttrs + '></td>' +
                            '<td class="text-center"><input ' + phAttrs + '></td>' +
                            '</tr>';
                    });
                    body += '</tbody></table></div>';
                });
                if (!data.years.length) body = '<p class="text-muted fze">No approved-year subjects found for this student.</p>';
                $('#inst-226-t-hours-body').html(body);
                if (data.editable) {
                    $('#inst-226-t-hours-info').append(' <span class="badge bg-secondary fze">Course hours are shown from the syllabus — entered hours cannot exceed them.</span>');
                }
                if (!data.editable) {
                    $('#inst-226-t-save-hours-btn').prop('disabled', true);
                    $('#inst-226-t-send-btn').prop('disabled', true);
                    $('#inst-226-t-hours-info').append(' &nbsp;<span class="badge bg-primary fze">Sent for approval — read only</span>');
                }
                // Empty fields start as invalid — send stays disabled until all filled.
                inst226TRefreshHoursState();
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load subjects.';
                $('#inst-226-t-hours-body').html('<div class="alert alert-danger fze py-2">' + msg + '</div>');
            });
        }

        // Frontend validation: first error message ('' when all filled & within course hours)
        function inst226THoursError() {
            var err = '';
            var hasEmpty = false;
            $('#inst-226-t-hours-body tr').each(function () {
                var $tr = $(this);
                var $th = $tr.find('.inst-226-t-th');
                var $ph = $tr.find('.inst-226-t-ph');
                if (!$th.length || $th.prop('disabled')) return;
                var name = $tr.find('td').eq(1).text().trim();
                var thVal = $th.val();
                var phVal = $ph.val();
                if (thVal === '' || phVal === '') hasEmpty = true;
                var thMax = parseFloat($th.attr('max'));
                var phMax = parseFloat($ph.attr('max'));
                if (!err && thVal !== '' && !isNaN(thMax) && parseFloat(thVal) > thMax) {
                    err = 'Theory hours for ' + name + ' cannot exceed the course hours (' + thMax + ').';
                }
                if (!err && phVal !== '' && !isNaN(phMax) && parseFloat(phVal) > phMax) {
                    err = 'Practical hours for ' + name + ' cannot exceed the course hours (' + phMax + ').';
                }
            });
            if (!err && hasEmpty) err = 'Please fill theory and practical hours for every subject.';
            return err;
        }

        function inst226TRefreshHoursState() {
            var $first = $('#inst-226-t-hours-body .inst-226-t-th').first();
            var editable = $first.length && !$first.prop('disabled');
            $('#inst-226-t-hours-body .inst-226-t-th, #inst-226-t-hours-body .inst-226-t-ph').each(function () {
                var max = parseFloat($(this).attr('max'));
                var over = !isNaN(max) && $(this).val() !== '' && parseFloat($(this).val()) > max;
                $(this).toggleClass('is-invalid', over);
            });
            if (editable) {
                $('#inst-226-t-send-btn').prop('disabled', inst226THoursError() !== '');
            }
        }

        $(document).on('input', '.inst-226-t-th, .inst-226-t-ph', function () {
            inst226TRefreshHoursState();
        });

        $(document).on('click', '.inst-226-t-hours', function () {
            inst226TLoadHoursModal($(this).data('id'));
        });

        function inst226TCollectHours() {
            var id = $('#inst-226-t-hours-id').val();
            var subjects = [];
            $('#inst-226-t-hours-body .inst-226-t-th').each(function () {
                var sid = $(this).data('sid');
                var ph = $(this).closest('tr').find('.inst-226-t-ph').val();
                subjects.push({ subject_id: sid, theory_hours: $(this).val(), practical_hours: ph });
            });
            return { transcript_id: id, subjects: subjects };
        }

        function inst226TSaveHours(cb, cbErr) {
            var payload = inst226TCollectHours();
            if (!payload.subjects.length) {
                inst226TMsg('.result-inst-226-t-hours', 'danger', 'No subjects to save.');
                return;
            }
            var overMsg = inst226THoursError();
            if (overMsg) {
                inst226TMsg('.result-inst-226-t-hours', 'danger', overMsg);
                inst226TRefreshHoursState();
                if (cbErr) cbErr();
                return;
            }
            $.post('{{ route("institute-226-transcript-hours") }}', $.extend({ _token: '{{ csrf_token() }}' }, payload), function (res) {
                inst226TMsg('.result-inst-226-t-hours', 'success', res.message || 'Hours saved.');
                if (cb) cb();
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed.';
                inst226TMsg('.result-inst-226-t-hours', 'danger', msg);
                if (cbErr) cbErr();
            });
        }

        $('#inst-226-t-save-hours-btn').on('click', function () {
            inst226TSaveHours(null, null);
        });

        $('#inst-226-t-send-btn').on('click', function () {
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            inst226TSaveHours(function () {
                var id = $('#inst-226-t-hours-id').val();
                $.post('{{ route("institute-226-transcript-submit") }}', { _token: '{{ csrf_token() }}', transcript_id: id }, function (res) {
                    inst226TMsg('.result-inst-226-t-hours', 'success', res.message || 'Sent for approval.');
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                    bootstrap.Modal.getInstance(document.getElementById('inst226THoursModal')).hide();
                    inst226TRenderTab('pending');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Submit failed.';
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                    inst226TMsg('.result-inst-226-t-hours', 'danger', msg);
                });
            }, function () {
                btn.html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                btn.prop('disabled', inst226THoursError() !== '');
            });
        });

        // ═══════════════════════════════════════════════════════════════════════
        // STUDENT 22-26 — LOR (Letter of Recommendation)
        // ═══════════════════════════════════════════════════════════════════════
        var inst226LActiveTab = 'request';

        function inst226LMsg(sel, type, msg) {
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
            setTimeout(function () { $(sel).html(''); }, 8000);
        }

        function inst226LRenderTab(tab, page) {
            page = page || 1;
            inst226LActiveTab = tab;
            var tbodyMap = { request: '#inst-226-l-request-tbody', approved: '#inst-226-l-approved-tbody' };
            var emptyMap = { request: '#inst-226-l-request-empty', approved: '#inst-226-l-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();

            $.get('{{ route("institute-226-lors") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { inst226LRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (l, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (l.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (l.rejection_reason || '') + '">Rejected</span>' +
                                (l.rejection_reason ? ' <small class="text-danger fze d-block">' + l.rejection_reason + '</small>' : '');
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-226-l-retry" data-enrollment="' + l.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Pending with admin</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + l.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (l.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (l.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (l.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + l.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (l.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (l.course || '-') + '</td>' +
                            '<td class="fze">' + (l.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (l.issue_date || '-') + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $(document).on('click', '#v-pills-student-226-lor-tab', function () {
            inst226LRenderTab('request');
        });
        $('button[data-bs-target="#inst-226-l-request-pane"]').on('shown.bs.tab', function () { inst226LRenderTab('request'); });
        $('button[data-bs-target="#inst-226-l-approved-pane"]').on('shown.bs.tab', function () { inst226LRenderTab('approved'); });

        // Retry a rejected LOR request — revives the SAME row
        $(document).on('click', '.inst-226-l-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-lor-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226LMsg('.result-inst-226-l-request', 'success', res.message || 'Request re-sent.');
                inst226LRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226LMsg('.result-inst-226-l-request', 'danger', msg);
            });
        });

        $('#inst-226-l-request-btn').on('click', function () {
            var enroll = $('#inst-226-l-enrollment').val().trim();
            if (!enroll) {
                inst226LMsg('.result-inst-226-l-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var mode = $('input[name="mode-226-lor-new"]:checked').val() || 'normal';
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-lor-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: mode }, function (res) {
                inst226LMsg('.result-inst-226-l-request', 'success', res.message || 'Request sent.');
                $('#inst-226-l-enrollment').val('');
                inst226LRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                inst226LMsg('.result-inst-226-l-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // ═══════════════════════════════════════════════════════════════════
        // STUDENT 22-26 — MOI (Medium of Instruction)
        // ═══════════════════════════════════════════════════════════════════
        var inst226MActiveTab = 'request';

        function inst226MMsg(sel, type, msg) {
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
            setTimeout(function () { $(sel).html(''); }, 8000);
        }

        function inst226MRenderTab(tab, page) {
            page = page || 1;
            inst226MActiveTab = tab;
            var tbodyMap = { request: '#inst-226-m-request-tbody', approved: '#inst-226-m-approved-tbody' };
            var emptyMap = { request: '#inst-226-m-request-empty', approved: '#inst-226-m-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();

            $.get('{{ route("institute-226-mois") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { inst226MRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (m, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (m.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (m.rejection_reason || '') + '">Rejected</span>' +
                                (m.rejection_reason ? ' <small class="text-danger fze d-block">' + m.rejection_reason + '</small>' : '');
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-226-m-retry" data-enrollment="' + m.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Pending with admin</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze">' + (m.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.issue_date || '-') + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $(document).on('click', '#v-pills-student-226-moi-tab', function () {
            inst226MRenderTab('request');
        });
        $('button[data-bs-target="#inst-226-m-request-pane"]').on('shown.bs.tab', function () { inst226MRenderTab('request'); });
        $('button[data-bs-target="#inst-226-m-approved-pane"]').on('shown.bs.tab', function () { inst226MRenderTab('approved'); });

        // Retry a rejected MOI request — revives the SAME row
        $(document).on('click', '.inst-226-m-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-moi-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226MMsg('.result-inst-226-m-request', 'success', res.message || 'Request re-sent.');
                inst226MRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226MMsg('.result-inst-226-m-request', 'danger', msg);
            });
        });

        $('#inst-226-m-request-btn').on('click', function () {
            var enroll = $('#inst-226-m-enrollment').val().trim();
            if (!enroll) {
                inst226MMsg('.result-inst-226-m-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-moi-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: $('input[name="mode-226-moi-new"]:checked').val() || 'normal' }, function (res) {
                inst226MMsg('.result-inst-226-m-request', 'success', res.message || 'Request sent.');
                $('#inst-226-m-enrollment').val('');
                inst226MRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                inst226MMsg('.result-inst-226-m-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // ═══════════════════════════════════════════════════════════════════
        // STUDENT 22-26 — MIGRATION CARD
        // ═══════════════════════════════════════════════════════════════════
        var inst226MigActiveTab = 'request';

        function inst226MigMsg(sel, type, msg) {
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
            setTimeout(function () { $(sel).html(''); }, 8000);
        }

        function inst226MigRenderTab(tab, page) {
            page = page || 1;
            inst226MigActiveTab = tab;
            var tbodyMap = { request: '#inst-226-mig-request-tbody', approved: '#inst-226-mig-approved-tbody' };
            var emptyMap = { request: '#inst-226-mig-request-empty', approved: '#inst-226-mig-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();

            $.get('{{ route("institute-226-migrations") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { inst226MigRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (m, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (m.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (m.rejection_reason || '') + '">Rejected</span>' +
                                (m.rejection_reason ? ' <small class="text-danger fze d-block">' + m.rejection_reason + '</small>' : '');
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-226-mig-retry" data-enrollment="' + m.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Pending with admin</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze">' + (m.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.issue_date || '-') + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $(document).on('click', '#v-pills-student-226-migration-tab', function () {
            inst226MigRenderTab('request');
        });
        $('button[data-bs-target="#inst-226-mig-request-pane"]').on('shown.bs.tab', function () { inst226MigRenderTab('request'); });
        $('button[data-bs-target="#inst-226-mig-approved-pane"]').on('shown.bs.tab', function () { inst226MigRenderTab('approved'); });

        // Retry a rejected Migration request — revives the SAME row
        $(document).on('click', '.inst-226-mig-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-migration-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226MigMsg('.result-inst-226-mig-request', 'success', res.message || 'Request re-sent.');
                inst226MigRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226MigMsg('.result-inst-226-mig-request', 'danger', msg);
            });
        });

        $('#inst-226-mig-request-btn').on('click', function () {
            var enroll = $('#inst-226-mig-enrollment').val().trim();
            if (!enroll) {
                inst226MigMsg('.result-inst-226-mig-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-migration-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: $('input[name="mode-226-migration-new"]:checked').val() || 'normal' }, function (res) {
                inst226MigMsg('.result-inst-226-mig-request', 'success', res.message || 'Request sent.');
                $('#inst-226-mig-enrollment').val('');
                inst226MigRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                inst226MigMsg('.result-inst-226-mig-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // ═══════════════════════════════════════════════════════════════════
        // STUDENT 22-26 — CONSOLIDATED MARKSHEET
        // ═══════════════════════════════════════════════════════════════════
        var inst226CActiveTab = 'request';

        function inst226CMsg(sel, type, msg) {
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
            setTimeout(function () { $(sel).html(''); }, 8000);
        }

        function inst226CRenderTab(tab, page) {
            page = page || 1;
            inst226CActiveTab = tab;
            var tbodyMap = { request: '#inst-226-c-request-tbody', approved: '#inst-226-c-approved-tbody' };
            var emptyMap = { request: '#inst-226-c-request-empty', approved: '#inst-226-c-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();

            $.get('{{ route("institute-226-consolidateds") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { inst226CRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (m, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (m.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (m.rejection_reason || '') + '">Rejected</span>' +
                                (m.rejection_reason ? ' <small class="text-danger fze d-block">' + m.rejection_reason + '</small>' : '');
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-226-c-retry" data-enrollment="' + m.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Pending with admin</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze">' + (m.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.issue_date || '-') + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $(document).on('click', '#v-pills-student-226-consolidated-tab', function () {
            inst226CRenderTab('request');
        });
        $('button[data-bs-target="#inst-226-c-request-pane"]').on('shown.bs.tab', function () { inst226CRenderTab('request'); });
        $('button[data-bs-target="#inst-226-c-approved-pane"]').on('shown.bs.tab', function () { inst226CRenderTab('approved'); });

        // Retry a rejected Consolidated request — revives the SAME row
        $(document).on('click', '.inst-226-c-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-consolidated-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226CMsg('.result-inst-226-c-request', 'success', res.message || 'Request re-sent.');
                inst226CRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                inst226CMsg('.result-inst-226-c-request', 'danger', msg);
            });
        });

        $('#inst-226-c-request-btn').on('click', function () {
            var enroll = $('#inst-226-c-enrollment').val().trim();
            if (!enroll) {
                inst226CMsg('.result-inst-226-c-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-226-consolidated-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: $('input[name="mode-226-consolidated-new"]:checked').val() || 'normal' }, function (res) {
                inst226CMsg('.result-inst-226-c-request', 'success', res.message || 'Request sent.');
                $('#inst-226-c-enrollment').val('');
                inst226CRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                inst226CMsg('.result-inst-226-c-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // ═══════════════════════════════════════════════════════════
        // STUDENT 22-26 DUPLICATE DOCUMENT (institute)
        // ═══════════════════════════════════════════════════════════
        // ═══════════════════════════════════════════════════
        // STUDENT 22-26 — CERTIFICATE DOCUMENTS (institute)
        // Provisional / Character / Bonafide / Transfer / Course Completion /
        // Attendance — one config-driven implementation for all six.
        // ═══════════════════════════════════════════════════
        var cert226Docs = [
            { key: 'provisional',       pane: 'inst-226-cert-provisional' },
            { key: 'character',         pane: 'inst-226-cert-character' },
            { key: 'bonafide',          pane: 'inst-226-cert-bonafide' },
            { key: 'transfer',          pane: 'inst-226-cert-transfer' },
            { key: 'course-completion', pane: 'inst-226-cert-course-completion' },
        ];

        cert226Docs.forEach(function (cd) {
            var pane = cd.pane;

            function certMsg(sel, type, msg) {
                $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
                setTimeout(function () { $(sel).html(''); }, 8000);
            }

            function certRenderTab(tab, page) {
                page = page || 1;
                var tbodyMap = { request: '#' + pane + '-request-tbody', approved: '#' + pane + '-approved-tbody' };
                var emptyMap = { request: '#' + pane + '-request-empty', approved: '#' + pane + '-approved-empty' };
                var $tbody = $(tbodyMap[tab]);
                $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
                $(emptyMap[tab]).hide();

                $.get('{{ url("institute/226-") }}' + cd.key + 's', { tab: tab, page: page, _t: Date.now() }, function (res) {
                    var rows = res.data || [];
                    var pg = res.pagination || null;
                    var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                    renderTablePager(tbodyMap[tab], pg, function (p) { certRenderTab(tab, p); });
                    if (!rows.length) {
                        $tbody.html('');
                        $(emptyMap[tab]).show();
                        return;
                    }
                    var html = '';
                    rows.forEach(function (c, i) {
                        var sr = srBase + i + 1;
                        var statusHtml = c.status === 'approved'
                            ? '<span class="badge bg-success fze">approved</span>'
                            : (c.status === 'rejected'
                                ? '<span class="badge bg-danger fze" title="' + (c.rejection_reason || '') + '">rejected</span>'
                                : '<span class="badge bg-warning text-dark fze">request</span>');
                        var actionHtml = '';
                        if (tab === 'request') {
                            if (c.status === 'rejected') {
                                actionHtml = '<button class="btn btn-sm btn-outline-primary fze ' + pane + '-retry" data-enrollment="' + c.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                            } else {
                                actionHtml = '<span class="text-muted fze">Waiting for admin approval</span>';
                            }
                        } else {
                            actionHtml = '<span class="badge bg-success fze">Approved</span>';
                        }
                        if (tab === 'request') {
                            html += '<tr>' +
                                '<td class="text-center fze">' + sr + '</td>' +
                                '<td class="fze">' + c.enrollment_no + '</td>' +
                                '<td class="fze text-capitalize">' + (c.student_name || '-') + '</td>' +
                                '<td class="fze text-capitalize">' + (c.course || '-') + '</td>' +
                                '<td class="fze text-center">' + (c.requested_at || '-') + '</td>' +
                                '<td class="fze text-center">' + statusHtml + '</td>' +
                                '<td class="text-center">' + actionHtml + '</td></tr>';
                        } else {
                            html += '<tr>' +
                                '<td class="text-center fze">' + sr + '</td>' +
                                '<td class="fze">' + c.enrollment_no + '</td>' +
                                '<td class="fze text-capitalize">' + (c.student_name || '-') + '</td>' +
                                '<td class="fze text-capitalize">' + (c.course || '-') + '</td>' +
                                '<td class="fze">' + (c.document_serial_no || '-') + '</td>' +
                                '<td class="fze text-center">' + (c.issue_date || '-') + '</td>' +
                                '<td class="text-center">' + actionHtml + '</td></tr>';
                        }
                    });
                    $tbody.html(html);
                    $(emptyMap[tab]).hide();
                }).fail(function () {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                });
            }

            $('button[data-bs-target="#' + pane + '-request-pane"]').on('shown.bs.tab', function () { certRenderTab('request'); });
            $('button[data-bs-target="#' + pane + '-approved-pane"]').on('shown.bs.tab', function () { certRenderTab('approved'); });
            $(document).on('click', '#v-pills-student-226-cert-' + cd.key + '-tab', function () { certRenderTab('request'); });

            // Retry a rejected request — revives the SAME row
            $(document).on('click', '.' + pane + '-retry', function () {
                var enrollment = $(this).data('enrollment');
                var btn = $(this);
                var mode = $('input[name="mode-226-cert-' + cd.key + '-new"]:checked').val() || 'normal';
                btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
                $.post('{{ url("institute/226-") }}' + cd.key + '/request', { _token: '{{ csrf_token() }}', enrollment_no: enrollment, mode: mode }, function (res) {
                    btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                    certMsg('.result-' + pane + '-request', 'success', res.message || 'Request re-sent.');
                    certRenderTab('request');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                    btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                    certMsg('.result-' + pane + '-request', 'danger', msg);
                });
            });

            // Send request to admin
            $('#' + pane + '-request-btn').on('click', function () {
                var enroll = $('#' + pane + '-enrollment').val().trim();
                if (!enroll) {
                    certMsg('.result-' + pane + '-request', 'danger', 'Please enter an enrollment number.');
                    return;
                }
                var mode = $('input[name="mode-226-cert-' + cd.key + '-new"]:checked').val() || 'normal';
                var btn = $(this);
                btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
                $.post('{{ url("institute/226-") }}' + cd.key + '/request', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: mode }, function (res) {
                    certMsg('.result-' + pane + '-request', 'success', res.message || 'Request sent.');
                    $('#' + pane + '-enrollment').val('');
                    certRenderTab('request');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                    certMsg('.result-' + pane + '-request', 'danger', msg);
                }).always(function () {
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
                });
            });
        });

        var inst226DEnrollment = '';

        function inst226DMsg(sel, type, msg) {
            var icon = type === 'success' ? 'bi-check-circle' : (type === 'warning' ? 'bi-exclamation-triangle' : 'bi-x-circle');
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-2"><i class="bi ' + icon + ' me-2"></i>' + msg + '</div>');
        }

        $('#inst-226-d-check-btn').on('click', function () {
            var enroll = $('#inst-226-d-enrollment').val().trim();
            inst226DMsg('.result-inst-226-d-lookup', 'warning', '');
            if (!enroll) {
                inst226DMsg('.result-inst-226-d-lookup', 'danger', 'Please enter an enrollment number.');
                return;
            }
            $('#inst-226-d-docs-wrap').hide();
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Checking...');
            $.get('{{ route("institute-226-duplicate-lookup") }}', { enrollment_no: enroll, _t: Date.now() }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i>Check Eligibility');
                inst226DMsg('.result-inst-226-d-lookup', '', '');
                if (res.status !== 200) {
                    inst226DMsg('.result-inst-226-d-lookup', 'danger', res.message || 'Lookup failed.');
                    return;
                }
                var d = res.data;
                inst226DEnrollment = d.enrollment_no;
                var list = '';
                (d.options || []).forEach(function (opt) {
                    var genTxt = opt.generated > 0 ? '<small class="text-muted fze d-block mt-1">Duplicate generated ' + opt.generated + ' time' + (opt.generated > 1 ? 's' : '') + ' so far.</small>' : '';
                    // Normal + Express fee pair shown beside EVERY document — the
                    // institute must pick one mode per selected document.
                    var feeNormal = Number(opt.fee || 0);
                    var feeExpress = Number(opt.fee_express || 0);
                    var expressOffered = feeExpress > 0;
                    var modeHtml = '';
                    if (opt.enabled) {
                        modeHtml =
                            '<div class="inst-d-mode-group d-flex flex-wrap align-items-center gap-3 mt-2 ps-1" data-type="' + opt.type + '">' +
                            '<label class="fze mb-0"><input class="form-check-input position-static me-2 inst-d-mode226" type="radio" name="mode-226-' + opt.type + '" value="normal" data-type="' + opt.type + '" checked> Normal — Rs ' + feeNormal.toFixed(2) + '</label>' +
                            '<label class="fze mb-0' + (expressOffered ? '' : ' text-muted') + '">';
                        if (expressOffered) {
                            modeHtml += '<input class="form-check-input position-static me-2 inst-d-mode226" type="radio" name="mode-226-' + opt.type + '" value="express" data-type="' + opt.type + '"> Express — Rs ' + feeExpress.toFixed(2);
                        } else {
                            modeHtml += '<input class="form-check-input position-static me-2" type="radio" disabled> Express — not offered';
                        }
                        modeHtml += '</label></div>';
                    }
                    if (opt.type === 'marksheet' && opt.enabled && (opt.semesters || []).length) {
                        // One selectable row PER semester marksheet — no parent checkbox.
                        // Mode applies to ALL selected semester copies.
                        list += '<div class="border rounded p-2 mb-2 bg-light">' +
                            '<div class="d-flex align-items-start justify-content-between">' +
                            '<label class="form-check-label fze main-font mb-0"><b>Marksheet</b></label>' +
                            '<small class="fze">Rs ' + feeNormal.toFixed(2) + ' / Rs ' + feeExpress.toFixed(2) + ' (N/E) per marksheet — ' +
                            '<a href="javascript:void(0)" class="inst-226-d-sem-all">Select all</a> / ' +
                            '<a href="javascript:void(0)" class="inst-226-d-sem-none">Clear</a>' +
                            '</small>' +
                            '</div>';
                        if (genTxt) { list += genTxt; }
                        opt.semesters.forEach(function (s) {
                            list += '<div class="form-check border-top pt-2 mt-2">' +
                                '<label class="form-check-label fze d-flex justify-content-between align-items-center">' +
                                '<span><input class="form-check-input position-static me-2 inst-226-d-chk" type="checkbox" data-type="marksheet" data-fee="' + feeNormal + '" data-fee-express="' + feeExpress + '" data-copies="1" data-sem-id="' + s.id + '">' +
                                (s.label || ('Semester #' + s.id)) + '</span>' +
                                '<small class="fze text-muted">N Rs ' + feeNormal.toFixed(2) + ' / E Rs ' + feeExpress.toFixed(2) + '</small>' +
                                '</label></div>';
                        });
                        list += modeHtml;
                        list += '</div>';
                        return;
                    }
                    var check = opt.enabled
                        ? '<input class="form-check-input position-static me-2 inst-226-d-chk" type="checkbox" data-type="' + opt.type + '" data-fee="' + feeNormal + '" data-fee-express="' + feeExpress + '" data-copies="' + (opt.copies || 1) + '" data-label="' + opt.label + '">'
                        : '<input class="form-check-input position-static me-2" type="checkbox" disabled>';
                    var helper = opt.enabled
                        ? 'Normal Rs ' + feeNormal.toFixed(2) + (expressOffered ? ' / Express Rs ' + feeExpress.toFixed(2) : '')
                        : '<span class="text-danger">' + (opt.reason || 'Not eligible') + '</span>';
                    list += '<div class="form-check border rounded p-2 mb-2 bg-light">' +
                        '<div class="d-flex align-items-start justify-content-between">' +
                        '<label class="form-check-label fze main-font">' + check + '<b>' + opt.label + '</b>' + genTxt + '</label>' +
                        '<small class="fze">' + helper + '</small>' +
                        '</div>' + modeHtml +
                        '</div>';
                });
                $('#inst-226-d-docs-list').html(list);
                $(document).off('change.dupdoc226').on('change.dupdoc226', '.inst-226-d-chk, .inst-d-mode226', inst226DTotal);
                $('.inst-226-d-sem-all').off('click').on('click', function () { $('.inst-226-d-chk[data-type="marksheet"]').prop('checked', true); inst226DTotal(); });
                $('.inst-226-d-sem-none').off('click').on('click', function () { $('.inst-226-d-chk[data-type="marksheet"]').prop('checked', false); inst226DTotal(); });
                $('.result-inst-226-d-lookup').html('<div class="alert alert-success fze py-2 mb-2"><i class="bi bi-check-circle me-2"></i>Student: <b>' + (d.student_name || '') + '</b> (' + d.enrollment_no + ') — Course: <b>' + (d.course || '') + '</b></div>');
                $('#inst-226-d-docs-wrap').show();
                $('#inst-226-d-total').text('Rs 0.00');
                $('.result-inst-226-d-apply').html('');
            }).fail(function (xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i>Check Eligibility');
                inst226DMsg('.result-inst-226-d-lookup', 'danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Lookup failed.');
            });
        });

        function inst226DTotal() {
            var total = 0;
            $('.inst-226-d-chk:checked').each(function () {
                var express = $('.inst-d-mode226[data-type="' + $(this).data('type') + '"][value="express"]').is(':checked');
                var fee = express ? Number($(this).data('fee-express') || 0) : Number($(this).data('fee') || 0);
                total += fee * Number($(this).data('copies'));
            });
            $('#inst-226-d-total').text('Rs ' + total.toFixed(2));
        }

        $('#inst-226-d-apply-btn').on('click', function () {
            var docTypes = [];
            var semIds = [];
            var modes = {};
            $('.inst-226-d-chk:checked').each(function () {
                var type = $(this).data('type');
                docTypes.push(type);
                if (type === 'marksheet') { semIds.push(String($(this).data('sem-id'))); }
                // Mode chosen per document (Normal default) — one value per type.
                var m = $('.inst-d-mode226[data-type="' + type + '"]:checked').val() || 'normal';
                modes[type] = m;
            });
            docTypes = docTypes.filter(function (v, i, a) { return a.indexOf(v) === i; });
            if (!docTypes.length) {
                inst226DMsg('.result-inst-226-d-apply', 'danger', 'Select at least one document to request a duplicate of.');
                return;
            }
            var payload = { _token: '{{ csrf_token() }}', enrollment_no: inst226DEnrollment, doc_types: docTypes, modes: modes };
            if (semIds.length) {
                payload.marksheet_ids = semIds;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Applying...');
            $.post('{{ route("institute-226-duplicate-apply") }}', payload, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Apply for Duplicate');
                inst226DMsg('.result-inst-226-d-apply', 'success', res.message || 'Application submitted.');
                $('#inst-226-d-docs-wrap').hide();
                $('#inst-226-d-enrollment').val('');
                loadInst226Duplicates('request');
            }).fail(function (xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Apply for Duplicate');
                inst226DMsg('.result-inst-226-d-apply', 'danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Apply failed.');
            });
        });

        function loadInst226Duplicates(tab, page) {
            page = page || 1;
            var tbody = tab === 'approved' ? '#inst-226-d-app-tbody' : '#inst-226-d-req-tbody';
            var empty = tab === 'approved' ? '#inst-226-d-app-empty' : '#inst-226-d-req-empty';
            $(tbody).html('<tr><td colspan="9" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(empty).hide();
            $.get('{{ route("institute-226-duplicates") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbody, pg, function (p) { loadInst226Duplicates(tab, p); });
                if (!rows.length) {
                    $(tbody).html('');
                    $(empty).show();
                    return;
                }
                var html = '';
                rows.forEach(function (a, i) {
                    var sr = srBase + i + 1;
                    var badges = (a.documents || []).map(function (d) {
                        return '<span class="badge ' + (d.mode === 'express' ? 'bg-warning text-dark' : 'bg-secondary') + ' fze me-1">' + d.label + (d.mode === 'express' ? ' — Express' : ' — Normal') + '</span>';
                    }).join('');
                    if (tab === 'approved') {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + a.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (a.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (a.course || '-') + '</td>' +
                            '<td class="fze">' + badges + '</td>' +
                            '<td class="fze">' + ((a.documents || []).map(function (d) { return d.document_serial_no || '-'; }).join('<br>') || '-') + '</td>' +
                            '<td class="fze text-center">' + (a.documents && a.documents[0] && a.documents[0].date_of_issue ? a.documents[0].date_of_issue : '-') + '</td>' +
                            '<td class="text-center"><span class="badge bg-success fze"><i class="bi bi-check-circle me-1"></i>Approved</span></td></tr>';
                    } else {
                        var statusBadge = a.status === 'rejected'
                            ? '<span class="badge bg-danger fze">Rejected</span>'
                            : '<span class="badge bg-warning text-dark fze">Waiting for admin</span>';
                        var reasonLine = a.status === 'rejected' && a.rejection_reason
                            ? '<div class="text-danger fze mt-1" style="max-width:260px;"><i class="bi bi-x-circle me-1"></i>' + a.rejection_reason + '</div>'
                            : '';
                        // Request Again — re-apply the SAME document set on the SAME
                        // application row (backend revives it, no duplicate stacking).
                        var retryTypes = [];
                        var retryMarksheetIds = [];
                        (a.documents || []).forEach(function (d) {
                            if (retryTypes.indexOf(d.doc_type) === -1) { retryTypes.push(d.doc_type); }
                            if (d.doc_type === 'marksheet' && d.source_id) { retryMarksheetIds.push(d.source_id); }
                        });
                        var retryBtn = a.status === 'rejected'
                            ? '<button type="button" class="btn btn-sm btn-outline-warning fze mt-1 inst-226-dup-retry" data-enroll="' + a.enrollment_no + '" data-types=\'' + JSON.stringify(retryTypes) + '\' data-msids=\'' + JSON.stringify(retryMarksheetIds) + '\'><i class="bi bi-arrow-clockwise me-1"></i>Request Again</button>'
                            : '';
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + a.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (a.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (a.course || '-') + '</td>' +
                            '<td class="fze">' + badges + '</td>' +
                            '<td class="fze text-center">' + (a.total_amount !== null && a.total_amount !== undefined ? 'Rs ' + Number(a.total_amount).toFixed(2) : '-') + '</td>' +
                            '<td class="fze text-center">' + statusBadge + reasonLine + '</td>' +
                            '<td class="fze text-center">' + (a.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + (retryBtn || '<span class="badge bg-secondary fze">Pending with admin</span>') + '</td></tr>';
                    }
                });
                $(tbody).html(html);
                $(empty).hide();
            }).fail(function () {
                $(tbody).html('');
                $(empty).show();
            });
        }

        $('#v-pills-student-226-duplicate-tab').on('shown.bs.tab', function () {
            loadInst226Duplicates('request');
            loadInst226Duplicates('approved');
        });
        $('button[data-bs-target="#inst-226-d-req-pane"]').on('shown.bs.tab', function () { loadInst226Duplicates('request'); });
        $('button[data-bs-target="#inst-226-d-app-pane"]').on('shown.bs.tab', function () { loadInst226Duplicates('approved'); });

        // Request Again — resubmit the SAME document set; the backend revives the
        // SAME rejected application row (no duplicate stacking).
        $(document).on('click', '.inst-226-dup-retry', function () {
            var btn = $(this);
            var payload = {
                _token: '{{ csrf_token() }}',
                enrollment_no: btn.data('enroll'),
                doc_types: btn.data('types') || [],
                _t: Date.now()
            };
            var msIds = btn.data('msids') || [];
            if (msIds.length) { payload.marksheet_ids = msIds; }
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Sending...');
            $.post('{{ route("institute-226-duplicate-apply") }}', payload, function (res) {
                if (window.showToast) { showToast(res.message || 'Request resubmitted.', 'success'); }
                loadInst226Duplicates('request');
            }).fail(function (xhr) {
                var msg = 'Could not resubmit the request.';
                try { msg = xhr.responseJSON.message || msg; } catch (e) {}
                if (window.showToast) { showToast(msg, 'danger'); }
                btn.prop('disabled', false).html('<i class="bi bi-arrow-clockwise me-1"></i>Request Again');
            });
        });

        // Old-student duplicate Request Again — same UX; the apply endpoint
        // revalidates every document's eligibility on resubmit.
        $(document).on('click', '.inst-old-dup-retry', function () {
            var btn = $(this);
            var payload = {
                _token: '{{ csrf_token() }}',
                enrollment_no: btn.data('enroll'),
                doc_types: btn.data('types') || [],
                _t: Date.now()
            };
            var msIds = btn.data('msids') || [];
            if (msIds.length) { payload.marksheet_ids = msIds; }
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Sending...');
            $.post('{{ route("institute-old-duplicate-apply") }}', payload, function (res) {
                if (window.showToast) { showToast(res.message || 'Request resubmitted.', 'success'); }
                loadInstOldDuplicates('request');
            }).fail(function (xhr) {
                var msg = 'Could not resubmit the request.';
                try { msg = xhr.responseJSON.message || msg; } catch (e) {}
                if (window.showToast) { showToast(msg, 'danger'); }
                btn.prop('disabled', false).html('<i class="bi bi-arrow-clockwise me-1"></i>Request Again');
            });
        });

        // ═════════════════════════════════════════════════════════════════
        // NEW STUDENT TRANSCRIPT (institute) — request / pending / approved
        // Mirror of the 22-26 flow; course hours come from clg_subject
        // (matched by course name only).
        // ═════════════════════════════════════════════════════════════════
        var instNewTActiveTab = 'request';

        function instNewTMsg(sel, type, msg) {
            var icon = type === 'success' ? 'bi-check-circle' : (type === 'warning' ? 'bi-exclamation-triangle' : 'bi-x-circle');
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-2"><i class="bi ' + icon + ' me-2"></i>' + msg + '</div>');
        }

        function instNewTRenderTab(tab, page) {
            page = page || 1;
            instNewTActiveTab = tab;
            var tbodyMap = { request: '#inst-new-t-request-tbody', pending: '#inst-new-t-pending-tbody', approved: '#inst-new-t-approved-tbody' };
            var emptyMap = { request: '#inst-new-t-request-empty', pending: '#inst-new-t-pending-empty', approved: '#inst-new-t-approved-empty' };
            var spanMap = { request: 7, pending: 8, approved: 7 };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="' + spanMap[tab] + '" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();
            $.get('{{ route("institute-new-transcripts") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { instNewTRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (t, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusBadge, actionHtml = '—';
                        if (t.status === 'rejected') {
                            statusBadge = '<span class="badge bg-danger fze" title="' + (t.rejection_reason || '') + '">Rejected</span> ' +
                                '<small class="text-danger fze d-block">' + (t.rejection_reason || '') + '</small>';
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-new-t-retry" data-enrollment="' + t.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusBadge = '<span class="badge bg-warning text-dark fze">Waiting for admin approval</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (t.requested_at || '-') + '</td>' +
                            '<td class="fze">' + statusBadge + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else if (tab === 'pending') {
                        var isSubmitted = t.status === 'submitted';
                        var pStatus, pAction;
                        if (isSubmitted) {
                            pStatus = '<span class="badge bg-primary fze">Sent for approval</span>' +
                                (t.rejection_reason ? ' <small class="text-danger fze d-block">' + t.rejection_reason + '</small>' : '');
                            pAction = '<span class="text-muted fze">Waiting for admin</span>';
                        } else {
                            pStatus = '<span class="badge bg-info text-dark fze">Enter subject hours</span>' +
                                (t.rejection_reason ? ' <small class="text-danger fze d-block">Admin: ' + t.rejection_reason + '</small>' : '');
                            pAction = '<button class="btn btn-sm btn-success fze inst-new-t-hours" data-id="' + t.id + '"><i class="bi bi-clock-history me-1"></i>Enter Hours</button>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="text-center">' + pStatus + '</td>' +
                            '<td class="fze text-center">' + (t.amount !== null && t.amount !== undefined ? Number(t.amount).toFixed(2) : '-') + '</td>' +
                            '<td class="fze text-center">' + (t.hours_submitted_at || '-') + '</td>' +
                            '<td class="text-center">' + pAction + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + t.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (t.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (t.course || '-') + '</td>' +
                            '<td class="fze">' + (t.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (t.issue_date || '-') + '</td>' +
                            '<td class="text-center"><a href="{{ url("institute/new-transcript/view") }}/' + t.id + '" target="_blank" class="btn btn-sm btn-info fze"><i class="bi bi-eye me-1"></i>View</a></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $('#v-pills-new-transcript-tab').on('shown.bs.tab', function () {
            instNewTRenderTab('request');
        });
        $('button[data-bs-target="#inst-new-t-request-pane"]').on('shown.bs.tab', function () { instNewTRenderTab('request'); });
        $('button[data-bs-target="#inst-new-t-pending-pane"]').on('shown.bs.tab', function () { instNewTRenderTab('pending'); });
        $('button[data-bs-target="#inst-new-t-approved-pane"]').on('shown.bs.tab', function () { instNewTRenderTab('approved'); });

        // Retry a rejected new-student transcript request — revives the SAME row
        $(document).on('click', '.inst-new-t-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-transcript-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewTMsg('.result-inst-new-t-request', 'success', res.message || 'Request re-sent.');
                instNewTRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewTMsg('.result-inst-new-t-request', 'danger', msg);
            });
        });

        // Send transcript request to admin
        $('#inst-new-t-request-btn').on('click', function () {
            var enroll = $('#inst-new-t-enrollment').val().trim();
            if (!enroll) {
                instNewTMsg('.result-inst-new-t-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-transcript-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: $('input[name="mode-new-transcript-new"]:checked').val() || 'normal' }, function (res) {
                instNewTMsg('.result-inst-new-t-request', 'success', res.message || 'Request sent.');
                $('#inst-new-t-enrollment').val('');
                instNewTRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                instNewTMsg('.result-inst-new-t-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // Open the hours-entry modal for a pending new-student transcript
        function instNewTLoadHoursModal(id) {
            $('#inst-new-t-hours-id').val(id);
            $('.result-inst-new-t-hours').html('');
            $('#inst-new-t-hours-body').html('<p class="text-center text-muted fze py-3"><i class="bi bi-hourglass-split me-2"></i>Loading subjects...</p>');
            $('#inst-new-t-save-hours-btn').prop('disabled', true);
            $('#inst-new-t-send-btn').prop('disabled', true);
            new bootstrap.Modal(document.getElementById('instNewTHoursModal')).show();

            $.get('{{ url("institute/new-transcript/subjects") }}/' + id, { _t: Date.now() }, function (res) {
                var data = res.data;
                $('#inst-new-t-hours-info').html('<strong>' + data.student_name + '</strong> — ' + data.enrollment_no + ' &nbsp;|&nbsp; ' + data.course +
                    (data.rejection_reason ? ' &nbsp;<span class="text-danger">Note: ' + data.rejection_reason + '</span>' : ''));
                var body = '';
                data.years.forEach(function (yr) {
                    body += '<h6 class="main-font fw-bold fze mt-3" style="background-color:#f9f0c9; padding:5px;">' + yr.year + '</h6>';
                    body += '<div class="table-responsive"><table class="table table-bordered table-sm mb-2">' +
                        '<thead><tr>' +
                        '<th class="fze">Subject Code</th>' +
                        '<th class="fze">Subject</th>' +
                        '<th class="fze text-center">Max Marks (TH/PR)</th>' +
                        '<th class="fze text-center">Obtained (TH/PR)</th>' +
                        '<th class="fze text-center">Grade</th>' +
                        '<th class="fze text-center">Course Hours (TH/PR)</th>' +
                        '<th class="fze text-center">Theory Hours</th>' +
                        '<th class="fze text-center">Practical Hours</th>' +
                        '</tr></thead><tbody>';
                    yr.rows.forEach(function (r) {
                        // A subject only has the parts its marksheet has: when the
                        // theory (or practical) marks are empty its hour box is
                        // disabled and prints "-", exactly like the design.
                        var hasTh = (r.theory_marks !== null && r.theory_marks !== undefined) || (r.theory_max_marks !== null && r.theory_max_marks !== undefined);
                        var hasPr = (r.practical_marks !== null && r.practical_marks !== undefined) || (r.practical_max_marks !== null && r.practical_max_marks !== undefined);
                        var thVal = hasTh && r.theory_hours != null ? r.theory_hours : '';
                        var phVal = hasPr && r.practical_hours != null ? r.practical_hours : '';
                        var cth = r.course_theory_hours != null ? parseInt(r.course_theory_hours, 10) : null;
                        var cph = r.course_practical_hours != null ? parseInt(r.course_practical_hours, 10) : null;
                        var chTxt = (cth != null ? cth : '-') + ' / ' + (cph != null ? cph : '-');
                        var thAttrs = 'type="number" min="0" class="form-control form-control-sm fze text-center inst-new-t-th" data-sid="' + r.subject_id + '" value="' + thVal + '"';
                        var phAttrs = 'type="number" min="0" class="form-control form-control-sm fze text-center inst-new-t-ph" data-sid="' + r.subject_id + '" value="' + phVal + '"';
                        if (cth != null) thAttrs += ' max="' + cth + '"';
                        if (cph != null) phAttrs += ' max="' + cph + '"';
                        if (!hasTh) thAttrs += ' disabled placeholder="-"';
                        if (!hasPr) phAttrs += ' disabled placeholder="-"';
                        if (!data.editable) { thAttrs += ' disabled'; phAttrs += ' disabled'; }
                        body += '<tr>' +
                            '<td class="fze">' + (r.subject_code || '-') + '</td>' +
                            '<td class="fze">' + r.subject_name + '</td>' +
                            '<td class="fze text-center">' + (r.theory_max_marks || 0) + ' / ' + (r.practical_max_marks || 0) + '</td>' +
                            '<td class="fze text-center">' + (r.theory_marks || 0) + ' / ' + (r.practical_marks || 0) + '</td>' +
                            '<td class="fze text-center">' + (r.grade || '-') + '</td>' +
                            '<td class="fze text-center fw-bold">' + chTxt + '</td>' +
                            '<td class="text-center"><input ' + thAttrs + '></td>' +
                            '<td class="text-center"><input ' + phAttrs + '></td>' +
                            '</tr>';
                    });
                    body += '</tbody></table></div>';
                });
                if (!data.years.length) body = '<p class="text-muted fze">No approved-year subjects found for this student.</p>';
                $('#inst-new-t-hours-body').html(body);
                if (data.editable) {
                    $('#inst-new-t-hours-info').append(' <span class="badge bg-secondary fze">Course hours are shown from the syllabus — entered hours cannot exceed them.</span>');
                }
                if (!data.editable) {
                    $('#inst-new-t-save-hours-btn').prop('disabled', true);
                    $('#inst-new-t-send-btn').prop('disabled', true);
                    $('#inst-new-t-hours-info').append(' &nbsp;<span class="badge bg-primary fze">Sent for approval — read only</span>');
                }
                // Empty fields start as invalid — send stays disabled until all filled.
                instNewTRefreshHoursState();
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load subjects.';
                $('#inst-new-t-hours-body').html('<div class="alert alert-danger fze py-2">' + msg + '</div>');
            });
        }

        // Frontend validation: first error message ('' when all filled & within course hours)
        function instNewTHoursError() {
            var err = '';
            var hasEmpty = false;
            $('#inst-new-t-hours-body tr').each(function () {
                var $tr = $(this);
                var name = $tr.find('td').eq(1).text().trim();
                // Only the parts the subject actually has are required: a
                // practical-only subject never asks for theory hours.
                [[$tr.find('.inst-new-t-th'), 'Theory'], [$tr.find('.inst-new-t-ph'), 'Practical']].forEach(function (pair) {
                    var $in = pair[0], label = pair[1];
                    if (!$in.length || $in.prop('disabled')) return;
                    var val = $in.val();
                    if (val === '') hasEmpty = true;
                    var max = parseFloat($in.attr('max'));
                    if (!err && val !== '' && !isNaN(max) && parseFloat(val) > max) {
                        err = label + ' hours for ' + name + ' cannot exceed the course hours (' + max + ').';
                    }
                });
            });
            if (!err && hasEmpty) err = 'Please fill the hours for every subject.';
            return err;
        }

        function instNewTRefreshHoursState() {
            // Any enabled box means the table is still editable (the first row
            // may be a practical-only subject whose theory box is disabled).
            var editable = $('#inst-new-t-hours-body .inst-new-t-th, #inst-new-t-hours-body .inst-new-t-ph')
                .filter(function () { return !$(this).prop('disabled'); }).length > 0;
            $('#inst-new-t-hours-body .inst-new-t-th, #inst-new-t-hours-body .inst-new-t-ph').each(function () {
                var max = parseFloat($(this).attr('max'));
                var over = !isNaN(max) && $(this).val() !== '' && parseFloat($(this).val()) > max;
                $(this).toggleClass('is-invalid', over);
            });
            if (editable) {
                $('#inst-new-t-send-btn').prop('disabled', instNewTHoursError() !== '');
            }
        }

        $(document).on('input', '.inst-new-t-th, .inst-new-t-ph', function () {
            instNewTRefreshHoursState();
        });

        $(document).on('click', '.inst-new-t-hours', function () {
            instNewTLoadHoursModal($(this).data('id'));
        });

        function instNewTCollectHours() {
            var id = $('#inst-new-t-hours-id').val();
            var subjects = [];
            $('#inst-new-t-hours-body .inst-new-t-th').each(function () {
                var $th = $(this);
                var $ph = $th.closest('tr').find('.inst-new-t-ph');
                // A disabled side (no such paper) is sent as null and stored as
                // NULL — the design then prints "-" for it.
                subjects.push({
                    subject_id: $th.data('sid'),
                    theory_hours: $th.prop('disabled') ? null : $th.val(),
                    practical_hours: $ph.prop('disabled') ? null : $ph.val()
                });
            });
            return { transcript_id: id, subjects: subjects };
        }

        function instNewTSaveHours(cb, cbErr) {
            var payload = instNewTCollectHours();
            if (!payload.subjects.length) {
                instNewTMsg('.result-inst-new-t-hours', 'danger', 'No subjects to save.');
                return;
            }
            var overMsg = instNewTHoursError();
            if (overMsg) {
                instNewTMsg('.result-inst-new-t-hours', 'danger', overMsg);
                instNewTRefreshHoursState();
                if (cbErr) cbErr();
                return;
            }
            $.post('{{ route("institute-new-transcript-hours") }}', $.extend({ _token: '{{ csrf_token() }}' }, payload), function (res) {
                instNewTMsg('.result-inst-new-t-hours', 'success', res.message || 'Hours saved.');
                if (cb) cb();
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed.';
                instNewTMsg('.result-inst-new-t-hours', 'danger', msg);
                if (cbErr) cbErr();
            });
        }

        $('#inst-new-t-save-hours-btn').on('click', function () {
            instNewTSaveHours(null, null);
        });

        $('#inst-new-t-send-btn').on('click', function () {
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            instNewTSaveHours(function () {
                var id = $('#inst-new-t-hours-id').val();
                $.post('{{ route("institute-new-transcript-submit") }}', { _token: '{{ csrf_token() }}', transcript_id: id }, function (res) {
                    instNewTMsg('.result-inst-new-t-hours', 'success', res.message || 'Sent for approval.');
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                    bootstrap.Modal.getInstance(document.getElementById('instNewTHoursModal')).hide();
                    instNewTRenderTab('pending');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Submit failed.';
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                    instNewTMsg('.result-inst-new-t-hours', 'danger', msg);
                });
            }, function () {
                btn.html('<i class="bi bi-send me-1"></i>Save &amp; Send for Approval');
                btn.prop('disabled', instNewTHoursError() !== '');
            });
        });

        // ═════════════════════════════════════════════════════════════════
        // NEW STUDENT — LOR (Letter of Recommendation)
        // ═════════════════════════════════════════════════════════════════
        var instNewLActiveTab = 'request';

        function instNewLMsg(sel, type, msg) {
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
            setTimeout(function () { $(sel).html(''); }, 8000);
        }

        function instNewLRenderTab(tab, page) {
            page = page || 1;
            instNewLActiveTab = tab;
            var tbodyMap = { request: '#inst-new-l-request-tbody', approved: '#inst-new-l-approved-tbody' };
            var emptyMap = { request: '#inst-new-l-request-empty', approved: '#inst-new-l-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();

            $.get('{{ route("institute-new-lors") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { instNewLRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (l, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (l.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (l.rejection_reason || '') + '">Rejected</span>' +
                                (l.rejection_reason ? ' <small class="text-danger fze d-block">' + l.rejection_reason + '</small>' : '');
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-new-l-retry" data-enrollment="' + l.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Pending with admin</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + l.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (l.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (l.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (l.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + l.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (l.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (l.course || '-') + '</td>' +
                            '<td class="fze">' + (l.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (l.issue_date || '-') + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $('#v-pills-new-lor-tab').on('shown.bs.tab', function () {
            instNewLRenderTab('request');
        });
        $('button[data-bs-target="#inst-new-l-request-pane"]').on('shown.bs.tab', function () { instNewLRenderTab('request'); });
        $('button[data-bs-target="#inst-new-l-approved-pane"]').on('shown.bs.tab', function () { instNewLRenderTab('approved'); });

        // Retry a rejected LOR request — revives the SAME row
        $(document).on('click', '.inst-new-l-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-lor-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewLMsg('.result-inst-new-l-request', 'success', res.message || 'Request re-sent.');
                instNewLRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewLMsg('.result-inst-new-l-request', 'danger', msg);
            });
        });

        $('#inst-new-l-request-btn').on('click', function () {
            var enroll = $('#inst-new-l-enrollment').val().trim();
            if (!enroll) {
                instNewLMsg('.result-inst-new-l-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-lor-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: $('input[name="mode-new-lor-new"]:checked').val() || 'normal' }, function (res) {
                instNewLMsg('.result-inst-new-l-request', 'success', res.message || 'Request sent.');
                $('#inst-new-l-enrollment').val('');
                instNewLRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                instNewLMsg('.result-inst-new-l-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // ═════════════════════════════════════════════════════════════════
        // NEW STUDENT — MOI (Medium of Instruction)
        // ═════════════════════════════════════════════════════════════════
        var instNewMActiveTab = 'request';

        function instNewMMsg(sel, type, msg) {
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
            setTimeout(function () { $(sel).html(''); }, 8000);
        }

        function instNewMRenderTab(tab, page) {
            page = page || 1;
            instNewMActiveTab = tab;
            var tbodyMap = { request: '#inst-new-m-request-tbody', approved: '#inst-new-m-approved-tbody' };
            var emptyMap = { request: '#inst-new-m-request-empty', approved: '#inst-new-m-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();

            $.get('{{ route("institute-new-mois") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { instNewMRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (m, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (m.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (m.rejection_reason || '') + '">Rejected</span>' +
                                (m.rejection_reason ? ' <small class="text-danger fze d-block">' + m.rejection_reason + '</small>' : '');
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-new-m-retry" data-enrollment="' + m.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Pending with admin</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze">' + (m.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.issue_date || '-') + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $('#v-pills-new-moi-tab').on('shown.bs.tab', function () {
            instNewMRenderTab('request');
        });
        $('button[data-bs-target="#inst-new-m-request-pane"]').on('shown.bs.tab', function () { instNewMRenderTab('request'); });
        $('button[data-bs-target="#inst-new-m-approved-pane"]').on('shown.bs.tab', function () { instNewMRenderTab('approved'); });

        // Retry a rejected MOI request — revives the SAME row
        $(document).on('click', '.inst-new-m-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-moi-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewMMsg('.result-inst-new-m-request', 'success', res.message || 'Request re-sent.');
                instNewMRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewMMsg('.result-inst-new-m-request', 'danger', msg);
            });
        });

        $('#inst-new-m-request-btn').on('click', function () {
            var enroll = $('#inst-new-m-enrollment').val().trim();
            if (!enroll) {
                instNewMMsg('.result-inst-new-m-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-moi-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: $('input[name="mode-new-moi-new"]:checked').val() || 'normal' }, function (res) {
                instNewMMsg('.result-inst-new-m-request', 'success', res.message || 'Request sent.');
                $('#inst-new-m-enrollment').val('');
                instNewMRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                instNewMMsg('.result-inst-new-m-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // ═════════════════════════════════════════════════════════════════
        // NEW STUDENT — MIGRATION CARD
        // ═════════════════════════════════════════════════════════════════
        var instNewMgActiveTab = 'request';

        function instNewMgMsg(sel, type, msg) {
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
            setTimeout(function () { $(sel).html(''); }, 8000);
        }

        function instNewMgRenderTab(tab, page) {
            page = page || 1;
            instNewMgActiveTab = tab;
            var tbodyMap = { request: '#inst-new-mg-request-tbody', approved: '#inst-new-mg-approved-tbody' };
            var emptyMap = { request: '#inst-new-mg-request-empty', approved: '#inst-new-mg-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();

            $.get('{{ route("institute-new-migrations") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { instNewMgRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (m, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (m.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (m.rejection_reason || '') + '">Rejected</span>' +
                                (m.rejection_reason ? ' <small class="text-danger fze d-block">' + m.rejection_reason + '</small>' : '');
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-new-mg-retry" data-enrollment="' + m.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Pending with admin</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze">' + (m.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.issue_date || '-') + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $('#v-pills-new-migration-tab').on('shown.bs.tab', function () {
            instNewMgRenderTab('request');
        });
        $('button[data-bs-target="#inst-new-mg-request-pane"]').on('shown.bs.tab', function () { instNewMgRenderTab('request'); });
        $('button[data-bs-target="#inst-new-mg-approved-pane"]').on('shown.bs.tab', function () { instNewMgRenderTab('approved'); });

        // Retry a rejected Migration request — revives the SAME row
        $(document).on('click', '.inst-new-mg-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-migration-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewMgMsg('.result-inst-new-mg-request', 'success', res.message || 'Request re-sent.');
                instNewMgRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewMgMsg('.result-inst-new-mg-request', 'danger', msg);
            });
        });

        $('#inst-new-mg-request-btn').on('click', function () {
            var enroll = $('#inst-new-mg-enrollment').val().trim();
            if (!enroll) {
                instNewMgMsg('.result-inst-new-mg-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-migration-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: $('input[name="mode-new-migration-new"]:checked').val() || 'normal' }, function (res) {
                instNewMgMsg('.result-inst-new-mg-request', 'success', res.message || 'Request sent.');
                $('#inst-new-mg-enrollment').val('');
                instNewMgRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                instNewMgMsg('.result-inst-new-mg-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // ═════════════════════════════════════════════════════════════════
        // NEW STUDENT — CONSOLIDATED MARKSHEET
        // ═════════════════════════════════════════════════════════════════
        var instNewCActiveTab = 'request';

        function instNewCMsg(sel, type, msg) {
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
            setTimeout(function () { $(sel).html(''); }, 8000);
        }

        function instNewCRenderTab(tab, page) {
            page = page || 1;
            instNewCActiveTab = tab;
            var tbodyMap = { request: '#inst-new-c-request-tbody', approved: '#inst-new-c-approved-tbody' };
            var emptyMap = { request: '#inst-new-c-request-empty', approved: '#inst-new-c-approved-empty' };
            var $tbody = $(tbodyMap[tab]);
            $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(emptyMap[tab]).hide();

            $.get('{{ route("institute-new-consolidateds") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbodyMap[tab], pg, function (p) { instNewCRenderTab(tab, p); });
                if (!rows.length) {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                    return;
                }
                var html = '';
                rows.forEach(function (m, i) {
                    var sr = srBase + i + 1;
                    if (tab === 'request') {
                        var statusHtml, actionHtml = '—';
                        if (m.status === 'rejected') {
                            statusHtml = '<span class="badge bg-danger fze" title="' + (m.rejection_reason || '') + '">Rejected</span>' +
                                (m.rejection_reason ? ' <small class="text-danger fze d-block">' + m.rejection_reason + '</small>' : '');
                            actionHtml = '<button class="btn btn-sm btn-outline-primary fze inst-new-c-retry" data-enrollment="' + m.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                        } else {
                            statusHtml = '<span class="badge bg-warning text-dark fze">Pending with admin</span>';
                        }
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + statusHtml + '</td>' +
                            '<td class="text-center">' + actionHtml + '</td></tr>';
                    } else {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + m.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (m.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (m.course || '-') + '</td>' +
                            '<td class="fze">' + (m.document_serial_no || '-') + '</td>' +
                            '<td class="fze text-center">' + (m.issue_date || '-') + '</td>' +
                            '<td class="fze text-center"><span class="badge bg-success fze">Approved</span></td></tr>';
                    }
                });
                $tbody.html(html);
                $(emptyMap[tab]).hide();
            }).fail(function () {
                $tbody.html('');
                $(emptyMap[tab]).show();
            });
        }

        $('#v-pills-new-consolidated-tab').on('shown.bs.tab', function () {
            instNewCRenderTab('request');
        });
        $('button[data-bs-target="#inst-new-c-request-pane"]').on('shown.bs.tab', function () { instNewCRenderTab('request'); });
        $('button[data-bs-target="#inst-new-c-approved-pane"]').on('shown.bs.tab', function () { instNewCRenderTab('approved'); });

        // Retry a rejected Consolidated request — revives the SAME row
        $(document).on('click', '.inst-new-c-retry', function () {
            var enrollment = $(this).data('enrollment');
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-consolidated-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enrollment }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewCMsg('.result-inst-new-c-request', 'success', res.message || 'Request re-sent.');
                instNewCRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                instNewCMsg('.result-inst-new-c-request', 'danger', msg);
            });
        });

        $('#inst-new-c-request-btn').on('click', function () {
            var enroll = $('#inst-new-c-enrollment').val().trim();
            if (!enroll) {
                instNewCMsg('.result-inst-new-c-request', 'danger', 'Please enter an enrollment number.');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
            $.post('{{ route("institute-new-consolidated-request") }}', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: $('input[name="mode-new-consolidated-new"]:checked').val() || 'normal' }, function (res) {
                instNewCMsg('.result-inst-new-c-request', 'success', res.message || 'Request sent.');
                $('#inst-new-c-enrollment').val('');
                instNewCRenderTab('request');
            }).fail(function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                instNewCMsg('.result-inst-new-c-request', 'danger', msg);
            }).always(function () {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
            });
        });

        // ═══════════════════════════════════════════════════════════
        // NEW STUDENT DUPLICATE DOCUMENT (institute)
        // ═══════════════════════════════════════════════════════════
        // ═══════════════════════════════════════════════════
        // NEW STUDENT — CERTIFICATE DOCUMENTS (institute)
        // Provisional / Character / Bonafide / Transfer / Course Completion /
        // Attendance — one config-driven implementation for all six. Mirror
        // of the 22-26 cert block; mode comes from the shared mode picker.
        // ═══════════════════════════════════════════════════
        var certNewDocs = [
            { key: 'provisional',       pane: 'inst-new-cert-provisional' },
            { key: 'character',         pane: 'inst-new-cert-character' },
            { key: 'bonafide',          pane: 'inst-new-cert-bonafide' },
            { key: 'transfer',          pane: 'inst-new-cert-transfer' },
            { key: 'course-completion', pane: 'inst-new-cert-course-completion' },
        ];

        certNewDocs.forEach(function (cd) {
            var pane = cd.pane;

            function certNewMsg(sel, type, msg) {
                $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-1">' + msg + '</div>');
                setTimeout(function () { $(sel).html(''); }, 8000);
            }

            function certNewRenderTab(tab, page) {
                page = page || 1;
                var tbodyMap = { request: '#' + pane + '-request-tbody', approved: '#' + pane + '-approved-tbody' };
                var emptyMap = { request: '#' + pane + '-request-empty', approved: '#' + pane + '-approved-empty' };
                var $tbody = $(tbodyMap[tab]);
                $tbody.html('<tr><td colspan="7" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
                $(emptyMap[tab]).hide();

                $.get('{{ url("institute/new-") }}' + cd.key + 's', { tab: tab, page: page, _t: Date.now() }, function (res) {
                    var rows = res.data || [];
                    var pg = res.pagination || null;
                    var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                    renderTablePager(tbodyMap[tab], pg, function (p) { certNewRenderTab(tab, p); });
                    if (!rows.length) {
                        $tbody.html('');
                        $(emptyMap[tab]).show();
                        return;
                    }
                    var html = '';
                    rows.forEach(function (c, i) {
                        var sr = srBase + i + 1;
                        var statusHtml = c.status === 'approved'
                            ? '<span class="badge bg-success fze">approved</span>'
                            : (c.status === 'rejected'
                                ? '<span class="badge bg-danger fze" title="' + (c.rejection_reason || '') + '">rejected</span>'
                                : '<span class="badge bg-warning text-dark fze">request</span>');
                        var actionHtml = '';
                        if (tab === 'request') {
                            if (c.status === 'rejected') {
                                actionHtml = '<button class="btn btn-sm btn-outline-primary fze ' + pane + '-retry" data-enrollment="' + c.enrollment_no + '"><i class="bi bi-arrow-repeat me-1"></i>Request Again</button>';
                            } else {
                                actionHtml = '<span class="text-muted fze">Waiting for admin approval</span>';
                            }
                        } else {
                            actionHtml = '<span class="badge bg-success fze">Approved</span>';
                        }
                        if (tab === 'request') {
                            html += '<tr>' +
                                '<td class="text-center fze">' + sr + '</td>' +
                                '<td class="fze">' + c.enrollment_no + '</td>' +
                                '<td class="fze text-capitalize">' + (c.student_name || '-') + '</td>' +
                                '<td class="fze text-capitalize">' + (c.course || '-') + '</td>' +
                                '<td class="fze text-center">' + (c.requested_at || '-') + '</td>' +
                                '<td class="fze text-center">' + statusHtml + '</td>' +
                                '<td class="text-center">' + actionHtml + '</td></tr>';
                        } else {
                            html += '<tr>' +
                                '<td class="text-center fze">' + sr + '</td>' +
                                '<td class="fze">' + c.enrollment_no + '</td>' +
                                '<td class="fze text-capitalize">' + (c.student_name || '-') + '</td>' +
                                '<td class="fze text-capitalize">' + (c.course || '-') + '</td>' +
                                '<td class="fze">' + (c.document_serial_no || '-') + '</td>' +
                                '<td class="fze text-center">' + (c.issue_date || '-') + '</td>' +
                                '<td class="text-center">' + actionHtml + '</td></tr>';
                        }
                    });
                    $tbody.html(html);
                    $(emptyMap[tab]).hide();
                }).fail(function () {
                    $tbody.html('');
                    $(emptyMap[tab]).show();
                });
            }

            $('button[data-bs-target="#' + pane + '-request-pane"]').on('shown.bs.tab', function () { certNewRenderTab('request'); });
            $('button[data-bs-target="#' + pane + '-approved-pane"]').on('shown.bs.tab', function () { certNewRenderTab('approved'); });
            $(document).on('click', '#v-pills-new-cert-' + cd.key + '-tab', function () { certNewRenderTab('request'); });

            // Retry a rejected request — revives the SAME row
            $(document).on('click', '.' + pane + '-retry', function () {
                var enrollment = $(this).data('enrollment');
                var btn = $(this);
                var mode = $('input[name="mode-new-cert-' + cd.key + '-new"]:checked').val() || 'normal';
                btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
                $.post('{{ url("institute/new-") }}' + cd.key + '/request', { _token: '{{ csrf_token() }}', enrollment_no: enrollment, mode: mode }, function (res) {
                    btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                    certNewMsg('.result-' + pane + '-request', 'success', res.message || 'Request re-sent.');
                    certNewRenderTab('request');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                    btn.prop('disabled', false).html('<i class="bi bi-arrow-repeat me-1"></i>Request Again');
                    certNewMsg('.result-' + pane + '-request', 'danger', msg);
                });
            });

            // Send request to admin
            $('#' + pane + '-request-btn').on('click', function () {
                var enroll = $('#' + pane + '-enrollment').val().trim();
                if (!enroll) {
                    certNewMsg('.result-' + pane + '-request', 'danger', 'Please enter an enrollment number.');
                    return;
                }
                var mode = $('input[name="mode-new-cert-' + cd.key + '-new"]:checked').val() || 'normal';
                var btn = $(this);
                btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Sending...');
                $.post('{{ url("institute/new-") }}' + cd.key + '/request', { _token: '{{ csrf_token() }}', enrollment_no: enroll, mode: mode }, function (res) {
                    certNewMsg('.result-' + pane + '-request', 'success', res.message || 'Request sent.');
                    $('#' + pane + '-enrollment').val('');
                    certNewRenderTab('request');
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Request failed.';
                    certNewMsg('.result-' + pane + '-request', 'danger', msg);
                }).always(function () {
                    btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Request');
                });
            });
        });

        var instNewDEnrollment = '';

        function instNewDMsg(sel, type, msg) {
            var icon = type === 'success' ? 'bi-check-circle' : (type === 'warning' ? 'bi-exclamation-triangle' : 'bi-x-circle');
            $(sel).html('<div class="alert alert-' + type + ' fze py-2 mb-2"><i class="bi ' + icon + ' me-2"></i>' + msg + '</div>');
        }

        $('#inst-new-d-check-btn').on('click', function () {
            var enroll = $('#inst-new-d-enrollment').val().trim();
            instNewDMsg('.result-inst-new-d-lookup', 'warning', '');
            if (!enroll) {
                instNewDMsg('.result-inst-new-d-lookup', 'danger', 'Please enter an enrollment number.');
                return;
            }
            $('#inst-new-d-docs-wrap').hide();
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Checking...');
            $.get('{{ route("institute-new-duplicate-lookup") }}', { enrollment_no: enroll, _t: Date.now() }, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i>Check Eligibility');
                instNewDMsg('.result-inst-new-d-lookup', '', '');
                if (res.status !== 200) {
                    instNewDMsg('.result-inst-new-d-lookup', 'danger', res.message || 'Lookup failed.');
                    return;
                }
                var d = res.data;
                instNewDEnrollment = d.enrollment_no;
                // Options arrive as a keyed object — keep the canonical order.
                var optKeys = ['transcript', 'marksheet', 'certificate', 'lor', 'moi', 'migration', 'consolidated', 'provisional', 'character', 'bonafide', 'transfer', 'course_completion', 'attendance', 'attendance_record'];
                var list = '';
                optKeys.forEach(function (k) {
                    var opt = (d.options || {})[k];
                    if (!opt) return;
                    var genTxt = opt.count > 0 ? '<small class="text-muted fze d-block mt-1">Duplicate generated ' + opt.count + ' time' + (opt.count > 1 ? 's' : '') + ' so far.</small>' : '';
                    // Normal + Express fee pair shown beside EVERY document — the
                    // institute must pick one mode per selected document.
                    var feeNormal = Number(opt.fee || 0);
                    var feeExpress = Number(opt.fee_express || 0);
                    var expressOffered = feeExpress > 0;
                    var modeHtml = '';
                    if (opt.enabled) {
                        modeHtml =
                            '<div class="inst-d-mode-group d-flex flex-wrap align-items-center gap-3 mt-2 ps-1" data-type="' + opt.type + '">' +
                            '<label class="fze mb-0"><input class="form-check-input position-static me-2 inst-d-modeNew" type="radio" name="mode-new-' + opt.type + '" value="normal" data-type="' + opt.type + '" checked> Normal — Rs ' + feeNormal.toFixed(2) + '</label>' +
                            '<label class="fze mb-0' + (expressOffered ? '' : ' text-muted') + '">';
                        if (expressOffered) {
                            modeHtml += '<input class="form-check-input position-static me-2 inst-d-modeNew" type="radio" name="mode-new-' + opt.type + '" value="express" data-type="' + opt.type + '"> Express — Rs ' + feeExpress.toFixed(2);
                        } else {
                            modeHtml += '<input class="form-check-input position-static me-2" type="radio" disabled> Express — not offered';
                        }
                        modeHtml += '</label></div>';
                    }
                    if (opt.type === 'marksheet' && opt.enabled && (opt.semesters || []).length) {
                        // One selectable row PER semester marksheet — no parent checkbox.
                        // Mode applies to ALL selected semester copies.
                        list += '<div class="border rounded p-2 mb-2 bg-light">' +
                            '<div class="d-flex align-items-start justify-content-between">' +
                            '<label class="form-check-label fze main-font mb-0"><b>Marksheet</b></label>' +
                            '<small class="fze">Rs ' + feeNormal.toFixed(2) + ' / Rs ' + feeExpress.toFixed(2) + ' (N/E) per marksheet — ' +
                            '<a href="javascript:void(0)" class="inst-new-d-sem-all">Select all</a> / ' +
                            '<a href="javascript:void(0)" class="inst-new-d-sem-none">Clear</a>' +
                            '</small>' +
                            '</div>';
                        if (genTxt) { list += genTxt; }
                        opt.semesters.forEach(function (s) {
                            list += '<div class="form-check border-top pt-2 mt-2">' +
                                '<label class="form-check-label fze d-flex justify-content-between align-items-center">' +
                                '<span><input class="form-check-input position-static me-2 inst-new-d-chk" type="checkbox" data-type="marksheet" data-fee="' + Number(s.fee || 0) + '" data-fee-express="' + Number(opt.fee_express || 0) + '" data-copies="1" data-sem-id="' + s.id + '">' +
                                (s.label || ('Semester #' + s.id)) + '</span>' +
                                '<small class="fze text-muted">N Rs ' + Number(s.fee || 0).toFixed(2) + ' / E Rs ' + Number(opt.fee_express || 0).toFixed(2) + '</small>' +
                                '</label></div>';
                        });
                        list += modeHtml;
                        list += '</div>';
                        return;
                    }
                    var check = opt.enabled
                        ? '<input class="form-check-input position-static me-2 inst-new-d-chk" type="checkbox" data-type="' + opt.type + '" data-fee="' + Number(opt.fee || 0) + '" data-fee-express="' + Number(opt.fee_express || 0) + '" data-copies="1" data-label="' + opt.type + '">'
                        : '<input class="form-check-input position-static me-2" type="checkbox" disabled>';
                    var helper = opt.enabled
                        ? 'Normal Rs ' + Number(opt.fee || 0).toFixed(2) + (feeExpress > 0 ? ' / Express Rs ' + feeExpress.toFixed(2) : '')
                        : '<span class="text-danger">' + (opt.reason || 'Not eligible') + '</span>';
                    var labelMap = { transcript: 'Transcript', certificate: 'Certificate', lor: 'LOR', moi: 'MOI', migration: 'Migration Card', consolidated: 'Consolidated Marksheet', provisional: 'Provisional Certificate', character: 'Character Certificate', bonafide: 'Bonafide Certificate', transfer: 'Transfer Certificate', course_completion: 'Course Completion Certificate', attendance: 'Attendance Certificate', attendance_record: 'Attendance Record' };
                    var optLabel = labelMap[opt.type] || opt.type;
                    list += '<div class="form-check border rounded p-2 mb-2 bg-light">' +
                        '<div class="d-flex align-items-start justify-content-between">' +
                        '<label class="form-check-label fze main-font">' + check + '<b>' + optLabel + '</b>' + genTxt + '</label>' +
                        '<small class="fze">' + helper + '</small>' +
                        '</div>' + modeHtml +
                        '</div>';
                });
                $('#inst-new-d-docs-list').html(list);
                $(document).off('change.dupdocNew').on('change.dupdocNew', '.inst-new-d-chk, .inst-d-modeNew', instNewDTotal);
                $('.inst-new-d-sem-all').off('click').on('click', function () { $('.inst-new-d-chk[data-type="marksheet"]').prop('checked', true); instNewDTotal(); });
                $('.inst-new-d-sem-none').off('click').on('click', function () { $('.inst-new-d-chk[data-type="marksheet"]').prop('checked', false); instNewDTotal(); });
                $('.result-inst-new-d-lookup').html('<div class="alert alert-success fze py-2 mb-2"><i class="bi bi-check-circle me-2"></i>Student: <b>' + (d.student_name || '') + '</b> (' + d.enrollment_no + ') — Course: <b>' + (d.course || '') + '</b></div>');
                $('#inst-new-d-docs-wrap').show();
                $('#inst-new-d-total').text('Rs 0.00');
                $('.result-inst-new-d-apply').html('');
            }).fail(function (xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i>Check Eligibility');
                instNewDMsg('.result-inst-new-d-lookup', 'danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Lookup failed.');
            });
        });

        function instNewDTotal() {
            var total = 0;
            $('.inst-new-d-chk:checked').each(function () {
                var express = $('.inst-d-modeNew[data-type="' + $(this).data('type') + '"][value="express"]').is(':checked');
                var fee = express ? Number($(this).data('fee-express') || 0) : Number($(this).data('fee') || 0);
                total += fee * Number($(this).data('copies'));
            });
            $('#inst-new-d-total').text('Rs ' + total.toFixed(2));
        }

        $('#inst-new-d-apply-btn').on('click', function () {
            var docTypes = [];
            var semIds = [];
            var modes = {};
            $('.inst-new-d-chk:checked').each(function () {
                var type = $(this).data('type');
                docTypes.push(type);
                if (type === 'marksheet') { semIds.push(String($(this).data('sem-id'))); }
                // Mode chosen per document (Normal default) — one value per type.
                var m = $('.inst-d-modeNew[data-type="' + type + '"]:checked').val() || 'normal';
                modes[type] = m;
            });
            docTypes = docTypes.filter(function (v, i, a) { return a.indexOf(v) === i; });
            if (!docTypes.length) {
                instNewDMsg('.result-inst-new-d-apply', 'danger', 'Select at least one document to request a duplicate of.');
                return;
            }
            var payload = { _token: '{{ csrf_token() }}', enrollment_no: instNewDEnrollment, doc_types: docTypes, modes: modes };
            if (semIds.length) {
                payload.marksheet_ids = semIds;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Applying...');
            $.post('{{ route("institute-new-duplicate-apply") }}', payload, function (res) {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Apply for Duplicate');
                instNewDMsg('.result-inst-new-d-apply', 'success', res.message || 'Application submitted.');
                $('#inst-new-d-docs-wrap').hide();
                $('#inst-new-d-enrollment').val('');
                loadInstNewDuplicates('request');
            }).fail(function (xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Apply for Duplicate');
                instNewDMsg('.result-inst-new-d-apply', 'danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Apply failed.');
            });
        });

        function loadInstNewDuplicates(tab, page) {
            page = page || 1;
            var tbody = tab === 'approved' ? '#inst-new-d-app-tbody' : '#inst-new-d-req-tbody';
            var empty = tab === 'approved' ? '#inst-new-d-app-empty' : '#inst-new-d-req-empty';
            $(tbody).html('<tr><td colspan="9" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $(empty).hide();
            $.get('{{ route("institute-new-duplicates") }}', { tab: tab, page: page, _t: Date.now() }, function (res) {
                var rows = res.data || [];
                var pg = res.pagination || null;
                var srBase = pg ? (pg.current_page - 1) * pg.per_page : 0;
                renderTablePager(tbody, pg, function (p) { loadInstNewDuplicates(tab, p); });
                if (!rows.length) {
                    $(tbody).html('');
                    $(empty).show();
                    return;
                }
                var html = '';
                rows.forEach(function (a, i) {
                    var sr = srBase + i + 1;
                    var badges = (a.documents || []).map(function (d) {
                        return '<span class="badge ' + (d.mode === 'express' ? 'bg-warning text-dark' : 'bg-secondary') + ' fze me-1">' + d.label + (d.mode === 'express' ? ' — Express' : ' — Normal') + '</span>';
                    }).join('');
                    if (tab === 'approved') {
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + a.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (a.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (a.course || '-') + '</td>' +
                            '<td class="fze">' + badges + '</td>' +
                            '<td class="fze">' + ((a.documents || []).map(function (d) { return d.document_serial_no || '-'; }).join('<br>') || '-') + '</td>' +
                            '<td class="fze text-center">' + (a.documents && a.documents[0] && a.documents[0].date_of_issue ? a.documents[0].date_of_issue : '-') + '</td>' +
                            '<td class="text-center"><span class="badge bg-success fze"><i class="bi bi-check-circle me-1"></i>Approved</span></td></tr>';
                    } else {
                        var statusBadge = a.status === 'rejected'
                            ? '<span class="badge bg-danger fze">Rejected</span>'
                            : '<span class="badge bg-warning text-dark fze">Waiting for admin</span>';
                        var reasonLine = a.status === 'rejected' && a.rejection_reason
                            ? '<div class="text-danger fze mt-1" style="max-width:260px;"><i class="bi bi-x-circle me-1"></i>' + a.rejection_reason + '</div>'
                            : '';
                        // Request Again — re-apply the SAME document set on the SAME
                        // application row (backend revives it, no duplicate stacking).
                        var retryTypes = [];
                        var retryMarksheetIds = [];
                        (a.documents || []).forEach(function (d) {
                            if (retryTypes.indexOf(d.doc_type) === -1) { retryTypes.push(d.doc_type); }
                            if (d.doc_type === 'marksheet' && d.source_id) { retryMarksheetIds.push(d.source_id); }
                        });
                        var retryBtn = a.status === 'rejected'
                            ? '<button type="button" class="btn btn-sm btn-outline-warning fze mt-1 inst-new-dup-retry" data-enroll="' + a.enrollment_no + '" data-types=\'' + JSON.stringify(retryTypes) + '\' data-msids=\'' + JSON.stringify(retryMarksheetIds) + '\'><i class="bi bi-arrow-clockwise me-1"></i>Request Again</button>'
                            : '';
                        html += '<tr>' +
                            '<td class="text-center fze">' + sr + '</td>' +
                            '<td class="fze">' + a.enrollment_no + '</td>' +
                            '<td class="fze text-capitalize">' + (a.student_name || '-') + '</td>' +
                            '<td class="fze text-capitalize">' + (a.course || '-') + '</td>' +
                            '<td class="fze">' + badges + '</td>' +
                            '<td class="fze text-center">' + (a.total_amount !== null && a.total_amount !== undefined ? 'Rs ' + Number(a.total_amount).toFixed(2) : '-') + '</td>' +
                            '<td class="fze text-center">' + statusBadge + reasonLine + '</td>' +
                            '<td class="fze text-center">' + (a.requested_at || '-') + '</td>' +
                            '<td class="fze text-center">' + (retryBtn || '<span class="badge bg-secondary fze">Pending with admin</span>') + '</td></tr>';
                    }
                });
                $(tbody).html(html);
                $(empty).hide();
            }).fail(function () {
                $(tbody).html('');
                $(empty).show();
            });
        }

        $('#v-pills-new-duplicate-tab').on('shown.bs.tab', function () {
            loadInstNewDuplicates('request');
            loadInstNewDuplicates('approved');
        });
        $('button[data-bs-target="#inst-new-d-req-pane"]').on('shown.bs.tab', function () { loadInstNewDuplicates('request'); });
        $('button[data-bs-target="#inst-new-d-app-pane"]').on('shown.bs.tab', function () { loadInstNewDuplicates('approved'); });

        // Request Again — resubmit the SAME document set; the backend revives the
        // SAME rejected application row (no duplicate stacking).
        $(document).on('click', '.inst-new-dup-retry', function () {
            var btn = $(this);
            var payload = {
                _token: '{{ csrf_token() }}',
                enrollment_no: btn.data('enroll'),
                doc_types: btn.data('types') || [],
                _t: Date.now()
            };
            var msIds = btn.data('msids') || [];
            if (msIds.length) { payload.marksheet_ids = msIds; }
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Sending...');
            $.post('{{ route("institute-new-duplicate-apply") }}', payload, function (res) {
                if (window.showToast) { showToast(res.message || 'Request resubmitted.', 'success'); }
                loadInstNewDuplicates('request');
            }).fail(function (xhr) {
                var msg = 'Could not resubmit the request.';
                try { msg = xhr.responseJSON.message || msg; } catch (e) {}
                if (window.showToast) { showToast(msg, 'danger'); }
                btn.prop('disabled', false).html('<i class="bi bi-arrow-clockwise me-1"></i>Request Again');
            });
        });
</script>
